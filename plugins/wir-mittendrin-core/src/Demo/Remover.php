<?php
/**
 * Demo- und Beispielinhalte sicher entfernen (ADR-021, Q2.01–Q2.06).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Demo;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Ablauf:
 *
 * 1. Vorschau: was wird entfernt, was bleibt (geändert oder anderswo verwendet).
 * 2. Entfernen: Inhalte wandern in den Papierkorb; Startseite, Logo, Design und
 *    übernommene Einstellungen gehen auf den Stand vor dem Import zurück, sofern sie
 *    seitdem nicht geändert wurden.
 * 3. Bilder werden erst nach einer zweiten Bestätigung gelöscht – und nur, wenn sie
 *    unverändert sind und nirgends mehr verwendet werden.
 *
 * Geänderte oder verwendete Einträge lassen sich „als eigenen Inhalt übernehmen“: Dann
 * verlieren sie die Demo-Kennzeichnung und werden nie mehr angefasst.
 */
final class Remover {

	/**
	 * Vorschau.
	 *
	 * @param string $set Set-Kennung.
	 * @return array{remove:list<array<string,mixed>>,kept:list<array<string,mixed>>,media:list<array<string,mixed>>,keptMedia:list<array<string,mixed>>}
	 */
	public static function preview( string $set ): array {
		$plan  = self::plan( $set );
		$media = self::media_plan( $set, array_column( $plan['remove'], 'id' ) );
		return array(
			'remove'    => $plan['remove'],
			'kept'      => $plan['kept'],
			'media'     => $media['remove'],
			'keptMedia' => $media['kept'],
		);
	}

	/**
	 * Inhalte entfernen (Papierkorb) und Zustand zurücknehmen.
	 *
	 * @param string $set Set-Kennung.
	 * @return array{removed:int,kept:list<array<string,mixed>>,media:list<array<string,mixed>>,restored:string[]}
	 */
	public static function remove( string $set ): array {
		$plan    = self::plan( $set );
		$removed = 0;
		foreach ( $plan['remove'] as $item ) {
			if ( wp_trash_post( (int) $item['id'] ) ) {
				++$removed;
			}
		}
		self::remove_terms( $set );
		$restored = self::restore_state( $set );
		$media    = self::media_plan( $set, array() );
		if ( array() === $plan['kept'] && array() === $media['remove'] && array() === $media['kept'] ) {
			DemoSets::save_state( $set, null );
		}

		/**
		 * Demo- oder Beispielinhalte wurden entfernt.
		 *
		 * @param string $set     Set-Kennung.
		 * @param int    $removed Anzahl (Papierkorb).
		 */
		do_action( 'wir_mittendrin_demo_removed', $set, $removed );

		return array(
			'removed'  => $removed,
			'kept'     => $plan['kept'],
			'media'    => $media['remove'],
			'restored' => $restored,
		);
	}

	/**
	 * Bilder endgültig löschen (zweite Bestätigung).
	 *
	 * @param string $set Set-Kennung.
	 * @return array{removed:int,kept:list<array<string,mixed>>}
	 */
	public static function remove_media( string $set ): array {
		$media   = self::media_plan( $set, array() );
		$removed = 0;
		$before  = (int) ( DemoSets::state( $set )['previous']['site_logo'] ?? 0 );
		foreach ( $media['remove'] as $item ) {
			if ( (int) get_option( 'site_logo' ) === (int) $item['id'] ) {
				if ( $before && $before !== (int) $item['id'] && get_post( $before ) ) {
					update_option( 'site_logo', $before );
				} else {
					delete_option( 'site_logo' );
				}
			}
			if ( wp_delete_attachment( (int) $item['id'], true ) ) {
				++$removed;
			}
		}
		if ( array() === DemoSets::items( $set ) ) {
			DemoSets::save_state( $set, null );
		}
		return array(
			'removed' => $removed,
			'kept'    => $media['kept'],
		);
	}

	/**
	 * Als eigenen Inhalt übernehmen: Demo-Kennzeichnung entfernen.
	 *
	 * @param int[] $ids Beiträge oder Bilder.
	 * @return int Anzahl.
	 */
	public static function adopt( array $ids ): int {
		$count = 0;
		foreach ( array_map( 'intval', $ids ) as $id ) {
			if ( '' === (string) get_post_meta( $id, Fingerprint::META, true ) || ! current_user_can( 'edit_post', $id ) ) {
				continue;
			}
			delete_post_meta( $id, Fingerprint::META );
			delete_post_meta( $id, Fingerprint::HASH );
			++$count;
		}
		return $count;
	}

	/**
	 * Was wird entfernt, was bleibt?
	 *
	 * Unveränderte Einträge sind Kandidaten. Wird ein Kandidat außerhalb der Kandidaten
	 * verwendet (auch von einem geänderten Demo-Eintrag), bleibt er – bis sich nichts
	 * mehr ändert.
	 *
	 * @param string $set Set-Kennung.
	 * @return array{remove:list<array<string,mixed>>,kept:list<array<string,mixed>>}
	 */
	private static function plan( string $set ): array {
		$remove = array();
		$kept   = array();
		foreach ( DemoSets::items( $set, false ) as $post ) {
			if ( Fingerprint::unchanged( $post ) ) {
				$remove[ $post->ID ] = $post;
			} else {
				$kept[ $post->ID ] = self::item( $post, 'changed' );
			}
		}
		$ignore = self::own_settings( $set );
		do {
			$usage = UsageCheck::find( array_keys( $remove ), array_keys( $remove ), $ignore );
			foreach ( $usage as $id => $where ) {
				$kept[ $id ] = self::item( $remove[ $id ], 'used', $where );
				unset( $remove[ $id ] );
			}
		} while ( $usage && $remove );
		return array(
			'remove' => array_values( array_map( static fn( \WP_Post $post ): array => self::item( $post, 'remove' ), $remove ) ),
			'kept'   => array_values( $kept ),
		);
	}

	/**
	 * Bilder: unverändert und nirgends verwendet (Einträge in `$gone` zählen nicht).
	 *
	 * @param string $set  Set-Kennung.
	 * @param int[]  $gone Beiträge, die (gleich) entfernt werden.
	 * @return array{remove:list<array<string,mixed>>,kept:list<array<string,mixed>>}
	 */
	private static function media_plan( string $set, array $gone ): array {
		$remove = array();
		$kept   = array();
		$media  = array_filter( DemoSets::items( $set ), static fn( \WP_Post $post ): bool => 'attachment' === $post->post_type );
		$usage  = UsageCheck::find( array_map( static fn( \WP_Post $post ): int => $post->ID, $media ), $gone, self::own_settings( $set ) );
		foreach ( $media as $post ) {
			if ( ! Fingerprint::unchanged( $post ) ) {
				$kept[] = self::item( $post, 'changed' );
			} elseif ( isset( $usage[ $post->ID ] ) ) {
				$kept[] = self::item( $post, 'used', $usage[ $post->ID ] );
			} else {
				$remove[] = self::item( $post, 'remove' );
			}
		}
		return array(
			'remove' => $remove,
			'kept'   => $kept,
		);
	}

	/**
	 * Optionen und Einstellungen, die der Import selbst gesetzt hat und die noch diesen
	 * Wert haben: Sie zählen nicht als Verwendung (sonst bliebe die Demo-Startseite immer
	 * stehen). Beim Entfernen setzt `restore_state()` sie zurück.
	 *
	 * @param string $set Set-Kennung.
	 * @return string[]
	 */
	private static function own_settings( string $set ): array {
		$state = DemoSets::state( $set );
		if ( array() === $state ) {
			return array();
		}
		$own      = array();
		$previous = (array) ( $state['previous'] ?? array() );
		foreach ( array( 'page_on_front', 'page_for_posts', 'wp_page_for_privacy_policy', 'site_logo' ) as $option ) {
			$value  = (int) get_option( $option );
			$before = (int) ( $previous[ $option ] ?? 0 );
			$mine   = (string) get_post_meta( $value, Fingerprint::META, true );
			if ( $value && $before !== $value && $mine === $set ) {
				$own[] = $option;
			}
		}
		try {
			$store = Kernel::instance()->store;
		} catch ( \LogicException $e ) {
			return $own;
		}
		foreach ( (array) ( $state['settings'] ?? array() ) as $section => $values ) {
			$current = $store->published( (string) $section );
			foreach ( (array) $values as $key => $value ) {
				if ( ( $current[ $key ] ?? null ) === $value ) {
					$own[] = $section . '.' . $key;
				}
			}
		}
		return $own;
	}

	/**
	 * Demo-Begriffe ohne verbleibende Einträge löschen.
	 *
	 * @param string $set Set-Kennung.
	 */
	private static function remove_terms( string $set ): void {
		$terms = get_terms(
			array(
				'taxonomy'   => array_values( get_taxonomies() ),
				'hide_empty' => false,
				'meta_key'   => Fingerprint::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Verwaltung.
				'meta_value' => $set, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Verwaltung.
			)
		);
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			if ( ! $term instanceof \WP_Term ) {
				continue;
			}
			$objects = get_objects_in_term( $term->term_id, $term->taxonomy );
			$live    = array_filter( is_array( $objects ) ? $objects : array(), static fn( $id ): bool => 'trash' !== get_post_status( (int) $id ) );
			if ( array() === $live ) {
				wp_delete_term( $term->term_id, $term->taxonomy );
			}
		}
	}

	/**
	 * Optionen, Design und Einstellungen zurücknehmen, soweit sie noch den Stand des
	 * Imports haben.
	 *
	 * @param string $set Set-Kennung.
	 * @return string[] Was zurückgenommen wurde (lesbar).
	 */
	private static function restore_state( string $set ): array {
		$state = DemoSets::state( $set );
		if ( array() === $state ) {
			return array();
		}
		$done     = array();
		$previous = (array) ( $state['previous'] ?? array() );
		$gone     = static fn( int $id ): bool => ! $id || ! get_post( $id ) || 'trash' === get_post_status( $id );
		$valid    = static fn( int $id ): bool => $id && get_post( $id ) && 'trash' !== get_post_status( $id );

		if ( 'page' === get_option( 'show_on_front' ) && $gone( (int) get_option( 'page_on_front' ) ) ) {
			$before = (int) ( $previous['page_on_front'] ?? 0 );
			if ( 'page' === ( $previous['show_on_front'] ?? '' ) && $valid( $before ) ) {
				update_option( 'page_on_front', $before );
			} else {
				update_option( 'show_on_front', 'posts' );
				update_option( 'page_on_front', 0 );
			}
			$done[] = __( 'Front page', 'wir-mittendrin-core' );
		}
		foreach ( array( 'page_for_posts', 'wp_page_for_privacy_policy' ) as $option ) {
			if ( (int) get_option( $option ) && $gone( (int) get_option( $option ) ) ) {
				$before = (int) ( $previous[ $option ] ?? 0 );
				update_option( $option, $valid( $before ) ? $before : 0 );
			}
		}

		// Beispielbeitrag („Hello world!“), den der Import auf Entwurf gesetzt hat: wieder
		// veröffentlichen, solange ihn seitdem niemand bearbeitet hat (Freigabe 15).
		foreach ( (array) ( $state['drafted'] ?? array() ) as $id => $times ) {
			$times = (array) $times;
			$post  = get_post( (int) $id );
			if ( ! $post instanceof \WP_Post || 'draft' !== $post->post_status || (string) ( $times['after'] ?? '' ) !== (string) $post->post_modified_gmt ) {
				continue;
			}
			$result = wp_update_post(
				array(
					'ID'          => (int) $id,
					'post_status' => 'publish',
				),
				true
			);
			if ( is_wp_error( $result ) || ! $result ) {
				continue;
			}
			// Ursprüngliche Änderungszeit zurück: Der Beitrag gilt wieder als unverändert.
			if ( ! empty( $times['modified_gmt'] ) ) {
				global $wpdb;
				$wpdb->update( // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- wp_update_post() setzt die Änderungszeit immer neu.
					$wpdb->posts,
					array(
						'post_modified'     => (string) $times['modified'],
						'post_modified_gmt' => (string) $times['modified_gmt'],
					),
					array( 'ID' => (int) $id )
				);
				clean_post_cache( (int) $id );
			}
			$done[] = get_the_title( (int) $id );
		}//end foreach
		unset( $state['drafted'] );

		// Optionen, die der Import gesetzt hat (z. B. Titel der Webseite): zurück, solange unverändert.
		foreach ( (array) ( $state['options_after'] ?? array() ) as $option => $after ) {
			if ( array_key_exists( $option, $previous ) && get_option( (string) $option ) === $after ) {
				update_option( (string) $option, $previous[ $option ] );
				$done[] = (string) $option;
			}
		}
		unset( $state['options_after'] );

		$design = (string) ( $state['design_switched'] ?? '' );
		$before = (string) ( $previous['design'] ?? '' );
		if ( '' !== $design && '' !== $before && class_exists( '\WirMittendrin\Theme\Design\DesignManager' )
			&& \WirMittendrin\Theme\Design\DesignManager::active() === $design && $before !== $design ) {
			if ( true === \WirMittendrin\Theme\Design\DesignManager::switch_to( $before ) ) {
				$done[] = __( 'Design', 'wir-mittendrin-core' );
			}
		}

		try {
			$kernel = Kernel::instance();
		} catch ( \LogicException $e ) {
			return $done;
		}
		foreach ( (array) ( $state['settings'] ?? array() ) as $section => $values ) {
			if ( ! $kernel->registry->has_section( (string) $section ) || array() !== ( $kernel->store->draft( $section )['changes'] ?? array() ) ) {
				continue;
			}
			$current  = $kernel->store->published( $section );
			$defaults = $kernel->registry->defaults( $section );
			$before   = (array) ( $state['settings_previous'][ $section ] ?? array() );
			$reset    = array();
			foreach ( (array) $values as $key => $value ) {
				// Nur Werte, die seit dem Import niemand geändert hat; zurück auf den Stand davor.
				if ( array_key_exists( $key, $current ) && $current[ $key ] === $value ) {
					$reset[ $key ] = array_key_exists( $key, $before ) ? $before[ $key ] : $defaults[ $key ];
				}
			}
			if ( $reset ) {
				$kernel->store->publish( $section, $kernel->store->save_draft( $section, $reset, $kernel->store->etag( $section ) ) );
				$done[] = (string) ( $kernel->registry->section( $section )['label'] ?? $section );
			}
		}
		$state['settings'] = array();
		unset( $state['design_switched'], $state['settings_previous'] );
		DemoSets::save_state( $set, $state );
		return $done;
	}

	/**
	 * Eintrag für die Liste.
	 *
	 * @param \WP_Post $post   Eintrag.
	 * @param string   $reason remove|changed|used.
	 * @param string[] $where  Fundstellen.
	 * @return array<string,mixed>
	 */
	private static function item( \WP_Post $post, string $reason, array $where = array() ): array {
		$type = get_post_type_object( $post->post_type );
		return array(
			'id'     => $post->ID,
			'title'  => '' !== $post->post_title ? html_entity_decode( get_the_title( $post ), ENT_QUOTES ) : basename( (string) get_attached_file( $post->ID ) ),
			'type'   => $type ? (string) $type->labels->singular_name : $post->post_type,
			'reason' => $reason,
			'usedIn' => $where,
			'edit'   => (string) get_edit_post_link( $post->ID, 'raw' ),
		);
	}
}
