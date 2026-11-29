<?php
/**
 * Verwendungsprüfung vor dem Entfernen von Demo-Inhalten (ADR-021, Q2.02).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Demo;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Sucht bei Bedarf, wo ein Beitrag oder Bild außerhalb einer gegebenen Menge noch
 * verwendet wird. Absichtlich keine Nutzung des Verwendungsindex (ADR-019): Er zählt
 * nur Blocknamen und Stile, keine IDs; eine einmalige Abfrage beim Entfernen ist
 * genauer und braucht keine laufende Pflege.
 *
 * Geprüft werden:
 * - Blockverweise in allen Beiträgen, Seiten, Mustern, Menüs, Templates und
 *   Template-Teilen (`"id":N`, `"ref":N`, `"mediaId":N`, `"ids":[…N…]`, `wp-image-N`,
 *   `"postId":N`, Datei-URL, Link auf die Adresse),
 * - Metadaten: Beitragsbild, Menüeinträge, `wm_*`-Verweise der Module,
 * - Optionen: Logo, Website-Symbol, Startseite, Beitragsseite, Datenschutzseite,
 * - Wir-mittendrin-Einstellungen mit Verweis (`ref`), z. B. Logo für dunkle Flächen.
 */
final class UsageCheck {

	private const OPTIONS = array( 'site_logo', 'site_icon', 'page_on_front', 'page_for_posts', 'wp_page_for_privacy_policy' );

	/**
	 * Fundstellen je ID.
	 *
	 * @param int[]    $ids     Zu prüfende Beiträge oder Anhänge.
	 * @param int[]    $exclude Beiträge, die nicht zählen (die selbst entfernt werden).
	 * @param string[] $ignore  Optionen bzw. Einstellungen (`bereich.schlüssel`), die nicht
	 *                          zählen – z. B. die Startseite, die der Demo-Import selbst gesetzt hat.
	 * @return array<int,string[]> ID => Fundstellen (lesbar); fehlende IDs werden nirgends verwendet.
	 */
	public static function find( array $ids, array $exclude, array $ignore = array() ): array {
		$ids = array_values( array_unique( array_filter( array_map( 'intval', $ids ) ) ) );
		if ( array() === $ids ) {
			return array();
		}
		$exclude = array_flip( array_map( 'intval', $exclude ) );
		$found   = array();
		$add     = static function ( int $id, string $where ) use ( &$found ): void {
			$found[ $id ]   = $found[ $id ] ?? array();
			$found[ $id ][] = $where;
		};

		self::scan_content( $ids, $exclude, $add );
		self::scan_meta( $ids, $exclude, $add );
		self::scan_options( $ids, $add, $ignore );
		self::scan_settings( $ids, $add, $ignore );

		return array_map( static fn( array $list ): array => array_values( array_unique( $list ) ), $found );
	}

	/**
	 * Inhalte nach Verweisen durchsuchen.
	 *
	 * @param int[]                     $ids     IDs.
	 * @param array<int,int>            $exclude Ausgenommene Beiträge (als Schlüssel).
	 * @param callable(int,string):void $add Fundstelle melden.
	 */
	private static function scan_content( array $ids, array $exclude, callable $add ): void {
		global $wpdb;
		$needles = array();
		foreach ( $ids as $id ) {
			$post = get_post( $id );
			if ( ! $post ) {
				continue;
			}
			$list = array();
			if ( 'attachment' === $post->post_type ) {
				$url = (string) wp_get_attachment_url( $id );
				if ( '' !== $url ) {
					// Auch verkleinerte Fassungen (name-300x200.jpg) zählen.
					$list[] = preg_replace( '/\.[a-z0-9]+$/i', '', (string) wp_parse_url( $url, PHP_URL_PATH ) );
				}
			} else {
				$link = (string) get_permalink( $id );
				if ( '' !== $link && 'publish' === $post->post_status ) {
					$list[] = untrailingslashit( (string) wp_parse_url( $link, PHP_URL_PATH ) ) . '/';
				}
			}
			$needles[ $id ] = $list;
		}
		$types = array_diff( get_post_types(), array( 'revision', 'attachment', 'customize_changeset', 'oembed_cache', 'user_request', 'wp_global_styles' ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- einmalige Prüfung beim Entfernen.
		$rows   = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID, post_title, post_type, post_content FROM {$wpdb->posts} WHERE post_status NOT IN ('trash','auto-draft','inherit') AND post_type IN (" . implode( ',', array_fill( 0, count( $types ), '%s' ) ) . ") AND post_content <> ''", // phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare -- Platzhalter dynamisch.
				...array_values( $types )
			)
		);
		$lookup = array_flip( $ids );
		foreach ( (array) $rows as $row ) {
			if ( isset( $exclude[ (int) $row->ID ] ) ) {
				continue;
			}
			$content = (string) $row->post_content;
			// Alle in Blöcken genannten IDs in einem Durchgang sammeln.
			$refs = array();
			if ( preg_match_all( '/"(?:id|ref|mediaId|postId|attachmentId)":(\d+)|wp-image-(\d+)|"ids":\[([^\]]*)\]/', $content, $matches, PREG_SET_ORDER ) ) {
				foreach ( $matches as $match ) {
					foreach ( array_filter( array( $match[1] ?? '', $match[2] ?? '' ), static fn( string $n ): bool => '' !== $n ) as $number ) {
						$refs[ (int) $number ] = true;
					}
					if ( ! empty( $match[3] ) && preg_match_all( '/\d+/', $match[3], $list ) ) {
						foreach ( $list[0] as $number ) {
							$refs[ (int) $number ] = true;
						}
					}
				}
			}
			foreach ( $ids as $id ) {
				if ( (int) $row->ID === $id ) {
					continue;
				}
				$hit = isset( $refs[ $id ] ) && isset( $lookup[ $id ] );
				foreach ( $hit ? array() : $needles[ $id ] ?? array() as $needle ) {
					if ( '' !== $needle && '/' !== $needle && str_contains( $content, $needle ) ) {
						$hit = true;
						break;
					}
				}
				if ( $hit ) {
					$add( $id, self::label( (string) $row->post_type, (string) $row->post_title ) );
				}
			}
		}//end foreach
	}

	/**
	 * Metadaten nach Verweisen durchsuchen (Beitragsbild, Menüeinträge, Modul-Verweise).
	 *
	 * @param int[]                     $ids     IDs.
	 * @param array<int,int>            $exclude Ausgenommene Beiträge.
	 * @param callable(int,string):void $add Fundstelle melden.
	 */
	private static function scan_meta( array $ids, array $exclude, callable $add ): void {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- einmalige Prüfung beim Entfernen.
		$rows   = $wpdb->get_results(
			"SELECT m.post_id, m.meta_key, m.meta_value, p.post_title, p.post_type FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id
			WHERE p.post_status NOT IN ('trash','auto-draft') AND ( m.meta_key IN ('_thumbnail_id','_menu_item_object_id') OR m.meta_key LIKE 'wm\\_%' )"
		);
		$lookup = array_flip( $ids );
		foreach ( (array) $rows as $row ) {
			if ( isset( $exclude[ (int) $row->post_id ] ) ) {
				continue;
			}
			$value  = maybe_unserialize( $row->meta_value );
			$values = is_array( $value ) ? $value : array( $value );
			array_walk_recursive(
				$values,
				static function ( $item ) use ( $lookup, $row, $add ): void {
					if ( is_numeric( $item ) && isset( $lookup[ (int) $item ] ) && (int) $item !== (int) $row->post_id ) {
						$add( (int) $item, self::label( (string) $row->post_type, (string) $row->post_title ) );
					}
				}
			);
		}
	}

	/**
	 * WordPress-Optionen.
	 *
	 * @param int[]                     $ids    IDs.
	 * @param callable(int,string):void $add    Fundstelle melden.
	 * @param string[]                  $ignore Nicht zählende Optionen.
	 */
	private static function scan_options( array $ids, callable $add, array $ignore ): void {
		$labels = array(
			'site_logo'                  => __( 'Logo of the website', 'wir-mittendrin-core' ),
			'site_icon'                  => __( 'Site icon', 'wir-mittendrin-core' ),
			'page_on_front'              => __( 'Front page', 'wir-mittendrin-core' ),
			'page_for_posts'             => __( 'Page for posts', 'wir-mittendrin-core' ),
			'wp_page_for_privacy_policy' => __( 'Privacy policy page', 'wir-mittendrin-core' ),
		);
		foreach ( array_diff( self::OPTIONS, $ignore ) as $option ) {
			$value = (int) get_option( $option );
			if ( 'page_on_front' === $option && 'page' !== get_option( 'show_on_front' ) ) {
				continue;
			}
			if ( $value && in_array( $value, $ids, true ) ) {
				$add( $value, $labels[ $option ] );
			}
		}
	}

	/**
	 * Wir-mittendrin-Einstellungen mit Verweis (`ref`).
	 *
	 * @param int[]                     $ids    IDs.
	 * @param callable(int,string):void $add    Fundstelle melden.
	 * @param string[]                  $ignore Nicht zählende Einstellungen (`bereich.schlüssel`).
	 */
	private static function scan_settings( array $ids, callable $add, array $ignore ): void {
		try {
			$kernel = Kernel::instance();
		} catch ( \LogicException $e ) {
			return;
		}
		foreach ( array_keys( $kernel->registry->sections() ) as $section ) {
			$refs = $kernel->registry->references( $section );
			if ( ! $refs ) {
				continue;
			}
			$values   = $kernel->store->published( $section );
			$settings = $kernel->registry->settings( $section );
			foreach ( $refs as $key => $ref ) {
				if ( in_array( $section . '.' . $key, $ignore, true ) ) {
					continue;
				}
				foreach ( (array) ( $values[ $key ] ?? array() ) as $value ) {
					if ( in_array( (int) $value, $ids, true ) ) {
						/* translators: %s: name of a setting. */
						$add( (int) $value, sprintf( __( 'Setting “%s”', 'wir-mittendrin-core' ), (string) $settings[ $key ]['label'] ) );
					}
				}
			}
		}
	}

	/**
	 * Lesbare Fundstelle.
	 *
	 * @param string $type  Inhaltstyp.
	 * @param string $title Titel.
	 */
	private static function label( string $type, string $title ): string {
		$object = get_post_type_object( $type );
		$name   = $object ? (string) $object->labels->singular_name : $type;
		/* translators: 1: kind of content (page, menu …), 2: its title. */
		return '' === trim( $title ) ? $name : sprintf( __( '%1$s “%2$s”', 'wir-mittendrin-core' ), $name, $title );
	}
}
