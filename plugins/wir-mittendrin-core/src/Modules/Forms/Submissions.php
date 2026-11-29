<?php
/**
 * Gespeicherte Einsendungen (optional, verschlüsselt; ADR-006, ADR-017, E07.08–14, A30.10/11).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

use WirMittendrin\Core\Modules\Capabilities;
use WirMittendrin\Core\Modules\Forms\Crypto\Keyring;

defined( 'ABSPATH' ) || exit;

/**
 * Einsendungen sind private Einträge vom Typ `vw_submission`: nicht öffentlich, nicht in der
 * REST-API, nicht im Export, in keiner Suche, keinem Feed und keiner Sitemap. Die Eingaben stehen
 * verschlüsselt in einem Metafeld (AAD: Formular- und Einsendungs-ID), dazu Schlüssel-ID,
 * Ablaufdatum und ein HMAC der E-Mail-Adresse (für Auskunft und Löschung nach DSGVO).
 */
final class Submissions {

	public const TYPE      = 'vw_submission';
	public const CRON      = 'wir_mittendrin_form_retention';
	public const REENCRYPT = 'wir_mittendrin_form_reencrypt';
	public const SCHEMA    = 1;
	public const BATCH     = 50;

	/**
	 * Inhaltstyp registrieren (Argumente laut ADR-017).
	 */
	public static function register(): void {
		register_post_type(
			self::TYPE,
			array(
				'labels'              => array(
					'name'          => __( 'Form submissions', 'wir-mittendrin-core' ),
					'singular_name' => __( 'Form submission', 'wir-mittendrin-core' ),
				),
				'public'              => false,
				'publicly_queryable'  => false,
				'show_ui'             => false,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'show_in_admin_bar'   => false,
				'show_in_rest'        => false,
				'exclude_from_search' => true,
				'has_archive'         => false,
				'rewrite'             => false,
				'query_var'           => false,
				'can_export'          => false,
				'delete_with_user'    => false,
				'supports'            => array( 'title' ),
				'map_meta_cap'        => false,
				'capabilities'        => array(
					'edit_post'              => Capabilities::SUBMISSIONS,
					'read_post'              => Capabilities::SUBMISSIONS,
					'delete_post'            => Capabilities::SUBMISSIONS,
					'edit_posts'             => Capabilities::SUBMISSIONS,
					'edit_others_posts'      => Capabilities::SUBMISSIONS,
					'delete_posts'           => Capabilities::SUBMISSIONS,
					'publish_posts'          => 'do_not_allow',
					'read_private_posts'     => Capabilities::SUBMISSIONS,
					'create_posts'           => 'do_not_allow',
					'delete_private_posts'   => Capabilities::SUBMISSIONS,
					'delete_published_posts' => Capabilities::SUBMISSIONS,
					'delete_others_posts'    => Capabilities::SUBMISSIONS,
					'edit_private_posts'     => Capabilities::SUBMISSIONS,
					'edit_published_posts'   => Capabilities::SUBMISSIONS,
				),
			)
		);
		add_action(
			self::CRON,
			static function (): void {
				self::purge_expired();
			}
		);
		add_action(
			self::REENCRYPT,
			static function (): void {
				self::reencrypt_batch();
			}
		);
		if ( ! wp_next_scheduled( self::CRON ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', self::CRON );
		}
		add_filter( 'wp_privacy_personal_data_exporters', array( self::class, 'exporters' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( self::class, 'erasers' ) );
		add_action( 'admin_init', array( self::class, 'privacy_policy' ) );
	}

	/**
	 * Kann gespeichert werden (Verschlüsselung verfügbar und entsperrt)?
	 */
	public static function can_store(): bool {
		$status = Keyring::status();
		return $status['supported'] && $status['unlocked'];
	}

	/**
	 * Einsendung speichern.
	 *
	 * @param \WP_Post                          $form   Formular.
	 * @param list<array<string,mixed>>         $fields Felder.
	 * @param array<string,string|list<string>> $values Werte.
	 * @param int|null                          $now    Zeitpunkt (Tests).
	 * @return int|\WP_Error ID.
	 */
	public static function store( \WP_Post $form, array $fields, array $values, ?int $now = null ) {
		$now = $now ?? time();
		if ( ! self::can_store() ) {
			return new \WP_Error( 'wir_mittendrin_storage_locked', __( 'Submissions cannot be stored because the encryption key is not available.', 'wir-mittendrin-core' ) );
		}
		$id = wp_insert_post(
			array(
				'post_type'   => self::TYPE,
				'post_status' => 'private',
				'post_parent' => $form->ID,
				'post_title'  => __( 'Form submission', 'wir-mittendrin-core' ),
				'post_author' => 0,
				'post_date'   => wp_date( 'Y-m-d H:i:s', $now ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$payload = array();
		foreach ( $fields as $field ) {
			if ( 'privacy' === $field['type'] ) {
				continue;
			}
			$payload[] = array(
				'name'  => (string) $field['name'],
				'label' => (string) $field['label'],
				'type'  => (string) $field['type'],
				'value' => $values[ $field['name'] ] ?? '',
			);
		}
		$blob = Keyring::encrypt( (string) wp_json_encode( $payload ), self::aad( $form->ID, (int) $id ) );
		if ( null === $blob ) {
			wp_delete_post( (int) $id, true );
			return new \WP_Error( 'wir_mittendrin_storage_locked', __( 'Submissions cannot be stored because the encryption key is not available.', 'wir-mittendrin-core' ) );
		}
		$days = (int) get_post_meta( $form->ID, 'wm_retention_days', true );
		$days = $days > 0 ? $days : (int) Settings::get( 'retention_days' );
		update_post_meta( (int) $id, '_wm_payload', $blob );
		update_post_meta( (int) $id, '_wm_key', Keyring::key_id( $blob ) );
		update_post_meta( (int) $id, '_wm_expires', $now + max( 1, $days ) * DAY_IN_SECONDS );
		update_post_meta( (int) $id, '_wm_schema', self::SCHEMA );
		$email = Definition::email_field( $fields );
		if ( null !== $email && is_string( $values[ $email ] ?? null ) && '' !== $values[ $email ] ) {
			update_post_meta( (int) $id, '_wm_email', self::email_hash( (string) $values[ $email ] ) );
		}
		return (int) $id;
	}

	/**
	 * Eingaben einer Einsendung (entschlüsselt).
	 *
	 * @param int $id Einsendung.
	 * @return list<array{name:string,label:string,type:string,value:string|list<string>}>|null Null, wenn nicht lesbar.
	 */
	public static function read( int $id ): ?array {
		$post = get_post( $id );
		if ( ! $post instanceof \WP_Post || self::TYPE !== $post->post_type ) {
			return null;
		}
		$plain = Keyring::decrypt( (string) get_post_meta( $id, '_wm_payload', true ), self::aad( (int) $post->post_parent, $id ) );
		$data  = null === $plain ? null : json_decode( $plain, true );
		return is_array( $data ) ? $data : null;
	}

	/**
	 * Einsendungen für die Verwaltung.
	 *
	 * @param int $form_id Formular (0 = alle).
	 * @param int $page    Seite.
	 * @return array{items:list<array<string,mixed>>,total:int}
	 */
	public static function list( int $form_id = 0, int $page = 1 ): array {
		$query = new \WP_Query(
			array(
				'post_type'      => self::TYPE,
				'post_status'    => 'private',
				'post_parent'    => $form_id > 0 ? $form_id : null,
				'posts_per_page' => 20,
				'paged'          => max( 1, $page ),
				'orderby'        => 'date',
				'order'          => 'DESC',
				'no_found_rows'  => false,
			)
		);
		$items = array();
		foreach ( $query->posts as $post ) {
			if ( ! $post instanceof \WP_Post ) {
				continue;
			}
			$items[] = self::item( $post );
		}
		return array(
			'items' => $items,
			'total' => (int) $query->found_posts,
		);
	}

	/**
	 * Darstellung einer Einsendung.
	 *
	 * @param \WP_Post $post Einsendung.
	 * @return array<string,mixed>
	 */
	public static function item( \WP_Post $post ): array {
		$fields = self::read( $post->ID );
		return array(
			'id'       => $post->ID,
			'form'     => (int) $post->post_parent,
			'formName' => wp_strip_all_tags( get_the_title( (int) $post->post_parent ) ),
			'date'     => get_post_time( 'c', true, $post ),
			'expires'  => gmdate( 'c', (int) get_post_meta( $post->ID, '_wm_expires', true ) ),
			'readable' => null !== $fields,
			'fields'   => $fields ?? array(),
		);
	}

	/**
	 * Abgelaufene Einsendungen löschen (täglich, A30.10).
	 *
	 * @param int|null $now Zeitpunkt (Tests).
	 * @return int Anzahl gelöschter Einsendungen.
	 */
	public static function purge_expired( ?int $now = null ): int {
		$now = $now ?? time();
		$ids = get_posts(
			array(
				'post_type'      => self::TYPE,
				'post_status'    => 'any',
				'fields'         => 'ids',
				'posts_per_page' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- täglicher Stapel.
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- täglich, eigener Typ.
					array(
						'key'     => '_wm_expires',
						'value'   => $now,
						'compare' => '<',
						'type'    => 'NUMERIC',
					),
				),
			)
		);
		foreach ( $ids as $id ) {
			wp_delete_post( (int) $id, true );
		}
		return count( $ids );
	}

	/**
	 * Nach einer Rotation des Datenschlüssels: einen Stapel neu verschlüsseln und bei Bedarf den
	 * nächsten Stapel planen. Ist nichts mehr übrig, werden unbenutzte Schlüssel entfernt.
	 *
	 * @return int Anzahl neu verschlüsselter Einsendungen.
	 */
	public static function reencrypt_batch(): int {
		$active = Keyring::active();
		$ids    = get_posts(
			array(
				'post_type'      => self::TYPE,
				'post_status'    => 'any',
				'fields'         => 'ids',
				'posts_per_page' => self::BATCH,
				'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Stapel nach Rotation.
					'relation' => 'AND',
					array(
						'key'     => '_wm_key',
						'value'   => $active,
						'compare' => '!=',
					),
					array(
						'key'     => '_wm_key',
						'value'   => '!',
						'compare' => 'NOT LIKE',
					),
				),
			)
		);
		$done   = 0;
		foreach ( $ids as $id ) {
			$post  = get_post( (int) $id );
			$plain = $post ? Keyring::decrypt( (string) get_post_meta( (int) $id, '_wm_payload', true ), self::aad( (int) $post->post_parent, (int) $id ) ) : null;
			if ( null === $plain || ! $post ) {
				// Nicht lesbar: unverändert lassen (nie löschen), markieren; der alte Schlüssel bleibt.
				update_post_meta( (int) $id, '_wm_key', (string) get_post_meta( (int) $id, '_wm_key', true ) . '!' );
				continue;
			}
			$blob = Keyring::encrypt( $plain, self::aad( (int) $post->post_parent, (int) $id ) );
			if ( null !== $blob ) {
				update_post_meta( (int) $id, '_wm_payload', $blob );
				update_post_meta( (int) $id, '_wm_key', Keyring::key_id( $blob ) );
				++$done;
			}
		}
		$finished = count( $ids ) < self::BATCH;
		Keyring::rotation_progress( $done, $finished );
		if ( $finished ) {
			Keyring::prune( self::used_keys() );
		} else {
			wp_schedule_single_event( time() + 30, self::REENCRYPT );
		}
		return $done;
	}

	/**
	 * Schlüssel-IDs, die in Einsendungen noch vorkommen.
	 *
	 * @return list<string>
	 */
	public static function used_keys(): array {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- nur nach einer Rotation.
		$ids = (array) $wpdb->get_col( $wpdb->prepare( 'SELECT DISTINCT meta_value FROM %i WHERE meta_key = %s', $wpdb->postmeta, '_wm_key' ) );
		$out = array();
		foreach ( $ids as $id ) {
			$out[] = rtrim( (string) $id, '!' );
		}
		return array_values( array_unique( $out ) );
	}

	/**
	 * Zusätzliche Daten der Verschlüsselung.
	 *
	 * @param int $form_id Formular.
	 * @param int $id      Einsendung.
	 */
	public static function aad( int $form_id, int $id ): string {
		return 'form:' . $form_id . '|submission:' . $id;
	}

	/**
	 * HMAC einer E-Mail-Adresse (Suche ohne Klartext).
	 *
	 * @param string $email Adresse.
	 */
	public static function email_hash( string $email ): string {
		return hash_hmac( 'sha256', strtolower( trim( $email ) ), Token::secret() . '|privacy' );
	}

	/**
	 * Einsendungen zu einer E-Mail-Adresse.
	 *
	 * @param string $email Adresse.
	 * @return list<int>
	 */
	public static function by_email( string $email ): array {
		return array_map(
			'intval',
			get_posts(
				array(
					'post_type'      => self::TYPE,
					'post_status'    => 'any',
					'fields'         => 'ids',
					'posts_per_page' => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Datenschutz-Auskunft.
					'meta_key'       => '_wm_email', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Datenschutz-Auskunft.
					'meta_value'     => self::email_hash( $email ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Datenschutz-Auskunft.
				)
			)
		);
	}

	/**
	 * Datenschutz-Export registrieren.
	 *
	 * @param array<string,array<string,mixed>> $exporters Exporter.
	 * @return array<string,array<string,mixed>>
	 */
	public static function exporters( array $exporters ): array {
		$exporters['wir-mittendrin-forms'] = array(
			'exporter_friendly_name' => __( 'Form submissions (Wir-mittendrin)', 'wir-mittendrin-core' ),
			'callback'               => array( self::class, 'export' ),
		);
		return $exporters;
	}

	/**
	 * Datenschutz-Löschung registrieren.
	 *
	 * @param array<string,array<string,mixed>> $erasers Löscher.
	 * @return array<string,array<string,mixed>>
	 */
	public static function erasers( array $erasers ): array {
		$erasers['wir-mittendrin-forms'] = array(
			'eraser_friendly_name' => __( 'Form submissions (Wir-mittendrin)', 'wir-mittendrin-core' ),
			'callback'             => array( self::class, 'erase' ),
		);
		return $erasers;
	}

	/**
	 * Export für die Datenschutz-Auskunft.
	 *
	 * @param string $email Adresse.
	 * @return array{data:list<array<string,mixed>>,done:bool}
	 */
	public static function export( string $email ): array {
		$data = array();
		foreach ( self::by_email( $email ) as $id ) {
			$fields = self::read( $id );
			$items  = array(
				array(
					'name'  => __( 'Form', 'wir-mittendrin-core' ),
					'value' => wp_strip_all_tags( get_the_title( (int) wp_get_post_parent_id( $id ) ) ),
				),
				array(
					'name'  => __( 'Date', 'wir-mittendrin-core' ),
					'value' => (string) get_the_date( '', $id ),
				),
			);
			foreach ( $fields ?? array() as $field ) {
				$items[] = array(
					'name'  => '' !== $field['label'] ? $field['label'] : $field['name'],
					'value' => is_array( $field['value'] ) ? implode( ', ', $field['value'] ) : (string) $field['value'],
				);
			}
			if ( null === $fields ) {
				$items[] = array(
					'name'  => __( 'Note', 'wir-mittendrin-core' ),
					'value' => __( 'The content cannot be decrypted at the moment (encryption key not available).', 'wir-mittendrin-core' ),
				);
			}
			$data[] = array(
				'group_id'    => 'wir-mittendrin-forms',
				'group_label' => __( 'Form submissions', 'wir-mittendrin-core' ),
				'item_id'     => 'submission-' . $id,
				'data'        => $items,
			);
		}//end foreach
		return array(
			'data' => $data,
			'done' => true,
		);
	}

	/**
	 * Löschung für die Datenschutz-Anfrage.
	 *
	 * @param string $email Adresse.
	 * @return array{items_removed:bool,items_retained:bool,messages:list<string>,done:bool}
	 */
	public static function erase( string $email ): array {
		$ids = self::by_email( $email );
		foreach ( $ids as $id ) {
			wp_delete_post( $id, true );
		}
		return array(
			'items_removed'  => (bool) $ids,
			'items_retained' => false,
			'messages'       => array(),
			'done'           => true,
		);
	}

	/**
	 * Textbaustein für die Datenschutzerklärung (A30.11).
	 */
	public static function privacy_policy(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		$text = '<p>' . esc_html__( 'If you send us a message using a form on this website, we use your details to answer your request. The message is sent to us by email. Forms ask only for what is needed to answer you; required fields are marked.', 'wir-mittendrin-core' ) . '</p>'
			. '<p>' . esc_html__( 'Storing messages on the website is switched off by default. If it is switched on for a form, the message is stored encrypted and deleted automatically after the period set for that form (90 days by default).', 'wir-mittendrin-core' ) . '</p>'
			. '<p>' . esc_html__( 'To protect against spam, a short-lived, encrypted fingerprint of your connection is kept for up to 10 minutes; your IP address itself is not stored. No external services are used for spam protection.', 'wir-mittendrin-core' ) . '</p>'
			. '<p><em>' . esc_html__( 'Suggested text – not legal advice. Please check and adapt it to your organisation.', 'wir-mittendrin-core' ) . '</em></p>';
		wp_add_privacy_policy_content( __( 'Wir-mittendrin forms', 'wir-mittendrin-core' ), wp_kses_post( $text ) );
	}
}
