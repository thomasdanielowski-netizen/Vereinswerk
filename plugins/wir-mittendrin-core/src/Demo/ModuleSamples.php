<?php
/**
 * Beispieldaten der Inhaltsmodule (Freigabe 12, ADR-021).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Demo;

use DateTimeImmutable;
use WirMittendrin\Core\Modules\Events\Occurrences;
use WirMittendrin\Core\Modules\ModuleRegistry;

defined( 'ABSPATH' ) || exit;

/**
 * Legt auf Wunsch Beispielinhalte an: 3 Projekte, 4 Veranstaltungen (eine wiederkehrend),
 * 6 Personen, 6 Partner, mit selbst erstellten Bildern (CC0). Alles trägt die Kennzeichnung
 * `_wir_mittendrin_demo = modules-v1` und einen Fingerabdruck. Beim Entfernen werden nur
 * **unveränderte** Einträge gelöscht; geänderte bleiben und werden genannt (ADR-021).
 */
final class ModuleSamples {

	public const SET  = 'modules-v1';
	public const META = '_wir_mittendrin_demo';
	public const HASH = '_wir_mittendrin_demo_hash';

	/**
	 * REST-Routen.
	 */
	public static function register(): void {
		add_action(
			'rest_api_init',
			static function (): void {
				register_rest_route(
					'wir-mittendrin/v1',
					'/samples',
					array(
						array(
							'methods'             => 'GET',
							'callback'            => static fn(): \WP_REST_Response => new \WP_REST_Response( self::status() ),
							'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
						),
						array(
							'methods'             => 'POST',
							'callback'            => static fn(): \WP_REST_Response => new \WP_REST_Response( self::install(), 201 ),
							'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
						),
						array(
							'methods'             => 'DELETE',
							'callback'            => static fn(): \WP_REST_Response => new \WP_REST_Response( self::remove() ),
							'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
						),
					)
				);
			}
		);
	}

	/**
	 * Alle Beispiel-Einträge (alle Status außer Papierkorb).
	 *
	 * @return list<\WP_Post>
	 */
	public static function posts(): array {
		return get_posts(
			array(
				'post_type'      => array( 'vw_project', 'vw_event', 'vw_person', 'vw_partner', 'vw_form' ),
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 100,
				'meta_key'       => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Verwaltung.
				'meta_value'     => self::SET, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Verwaltung.
				'orderby'        => 'ID',
				'order'          => 'ASC',
			)
		);
	}

	/**
	 * Stand.
	 *
	 * @return array{installed:bool,count:int,changed:int,modules:list<string>}
	 */
	public static function status(): array {
		$posts   = self::posts();
		$changed = 0;
		foreach ( $posts as $post ) {
			if ( ! self::unchanged( $post ) ) {
				++$changed;
			}
		}
		return array(
			'installed' => (bool) $posts,
			'count'     => count( $posts ),
			'changed'   => $changed,
			'modules'   => array_values( array_intersect( array_keys( ModuleRegistry::active() ), array( 'projects', 'events', 'people', 'partners', 'forms' ) ) ),
		);
	}

	/**
	 * Fingerabdruck eines Eintrags (Titel, Texte, Reihenfolge, Status, Bild, Metadaten, Begriffe).
	 *
	 * @param \WP_Post $post Eintrag.
	 */
	public static function fingerprint( \WP_Post $post ): string {
		$meta = array();
		foreach ( get_post_meta( $post->ID ) as $key => $values ) {
			if ( str_starts_with( (string) $key, 'wm_' ) ) {
				$meta[ $key ] = maybe_unserialize( $values[0] );
			}
		}
		ksort( $meta );
		$terms = wp_get_object_terms( $post->ID, get_object_taxonomies( $post->post_type ), array( 'fields' => 'ids' ) );
		$terms = is_array( $terms ) ? $terms : array();
		sort( $terms );
		return md5(
			(string) wp_json_encode(
				array(
					$post->post_title,
					$post->post_content,
					$post->post_excerpt,
					$post->post_status,
					(int) $post->menu_order,
					(int) get_post_thumbnail_id( $post ),
					$meta,
					$terms,
				)
			)
		);
	}

	/**
	 * Unverändert seit dem Anlegen?
	 *
	 * @param \WP_Post $post Eintrag.
	 */
	public static function unchanged( \WP_Post $post ): bool {
		return get_post_meta( $post->ID, self::HASH, true ) === self::fingerprint( $post );
	}

	/**
	 * Beispieldaten anlegen (nur für eingeschaltete Module; einmalig).
	 *
	 * @return array{created:int,installed:bool,count:int,changed:int,modules:list<string>}
	 */
	public static function install(): array {
		if ( self::posts() ) {
			return array( 'created' => 0 ) + self::status();
		}
		// Inhalte in der Sprache der Webseite, nicht in der Sprache der Verwaltung der Person.
		$switched = switch_to_locale( get_locale() );
		if ( $switched ) {
			unload_textdomain( 'wir-mittendrin-core' );
			load_textdomain( 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages/wir-mittendrin-core-' . get_locale() . '.mo' );
		}
		$on      = ModuleRegistry::active();
		$created = array();
		$people  = isset( $on['people'] ) ? self::people() : array();
		$partner = isset( $on['partners'] ) ? self::partners() : array();
		if ( isset( $on['projects'] ) ) {
			$created = array_merge( $created, self::projects( $people, $partner ) );
		}
		if ( isset( $on['events'] ) ) {
			$created = array_merge( $created, self::events( $people ) );
		}
		if ( isset( $on['forms'] ) ) {
			// Ein Kontaktformular (Teilphase 6b); Nachrichten gehen an die Vereinsadresse.
			$form = \WirMittendrin\Core\Modules\Forms\Kinds::create( 'contact' );
			if ( is_int( $form ) ) {
				update_post_meta( $form, self::META, self::SET );
				$created[] = $form;
			}
		}
		$created = array_merge( $created, $people, $partner );
		foreach ( $created as $id ) {
			clean_post_cache( $id );
			update_post_meta( $id, self::HASH, self::fingerprint( get_post( $id ) ) );
		}
		if ( $switched ) {
			restore_previous_locale();
			unload_textdomain( 'wir-mittendrin-core' );
			load_textdomain( 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages/wir-mittendrin-core-' . determine_locale() . '.mo' );
		}
		return array( 'created' => count( $created ) ) + self::status();
	}

	/**
	 * Unveränderte Beispieldaten entfernen; geänderte bleiben.
	 *
	 * @return array{removed:int,kept:list<array{id:int,title:string,type:string,edit:string}>}
	 */
	public static function remove(): array {
		$removed = 0;
		$kept    = array();
		foreach ( self::posts() as $post ) {
			if ( ! self::unchanged( $post ) ) {
				$kept[] = array(
					'id'    => $post->ID,
					'title' => get_the_title( $post ),
					'type'  => $post->post_type,
					'edit'  => (string) get_edit_post_link( $post->ID, 'raw' ),
				);
				continue;
			}
			$thumb = (int) get_post_thumbnail_id( $post );
			if ( 'vw_event' === $post->post_type ) {
				Occurrences::delete( $post->ID );
			}
			wp_delete_post( $post->ID, true );
			++$removed;
			if ( $thumb && self::SET === get_post_meta( $thumb, self::META, true ) && ! self::attachment_in_use( $thumb ) ) {
				wp_delete_attachment( $thumb, true );
			}
		}
		// Beispiel-Begriffe ohne Einträge.
		foreach ( get_terms(
			array(
				'taxonomy'   => array_filter( array( 'vw_project_category', 'vw_event_category', 'vw_partner_category' ), 'taxonomy_exists' ),
				'hide_empty' => false,
				'meta_key'   => self::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Verwaltung.
				'meta_value' => self::SET, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Verwaltung.
			)
		) as $term ) {
			if ( $term instanceof \WP_Term && 0 === (int) $term->count ) {
				wp_delete_term( $term->term_id, $term->taxonomy );
			}
		}
		return array(
			'removed' => $removed,
			'kept'    => $kept,
		);
	}

	/**
	 * Wird ein Beispielbild noch als Beitragsbild verwendet?
	 *
	 * @param int $attachment Anhang.
	 */
	private static function attachment_in_use( int $attachment ): bool {
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- einmalige Prüfung beim Entfernen.
		return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_thumbnail_id' AND meta_value = %d", $attachment ) );
	}

	/**
	 * Bild aus dem Plugin in die Mediathek übernehmen.
	 *
	 * @param string $file Dateiname in assets/samples.
	 * @param string $alt  Alternativtext.
	 */
	private static function image( string $file, string $alt ): int {
		$path = dirname( WIR_MITTENDRIN_CORE_FILE ) . '/assets/samples/' . $file;
		if ( ! is_readable( $path ) ) {
			return 0;
		}
		$upload = wp_upload_bits( 'wir-mittendrin-beispiel-' . $file, null, (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		if ( ! empty( $upload['error'] ) ) {
			return 0;
		}
		$type = wp_check_filetype( $upload['file'] );
		$id   = wp_insert_attachment(
			array(
				'post_mime_type' => (string) $type['type'],
				'post_title'     => $alt,
				'post_status'    => 'inherit',
			),
			$upload['file']
		);
		if ( ! $id || is_wp_error( $id ) ) {
			return 0;
		}
		require_once ABSPATH . 'wp-admin/includes/image.php';
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		update_post_meta( $id, self::META, self::SET );
		return (int) $id;
	}

	/**
	 * Eintrag anlegen.
	 *
	 * @param string              $type  Typ.
	 * @param array<string,mixed> $data  title, content, excerpt, order, image, alt, meta, terms.
	 */
	private static function insert( string $type, array $data ): int {
		$id = wp_insert_post(
			array(
				'post_type'    => $type,
				'post_status'  => 'publish',
				'post_title'   => (string) $data['title'],
				'post_content' => isset( $data['content'] ) ? '<!-- wp:paragraph --><p>' . esc_html( (string) $data['content'] ) . '</p><!-- /wp:paragraph -->' : '',
				'post_excerpt' => (string) ( $data['excerpt'] ?? '' ),
				'menu_order'   => (int) ( $data['order'] ?? 0 ),
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, self::META, self::SET );
		foreach ( (array) ( $data['meta'] ?? array() ) as $key => $value ) {
			update_post_meta( $id, $key, $value );
		}
		foreach ( (array) ( $data['terms'] ?? array() ) as $taxonomy => $names ) {
			$ids = array();
			foreach ( (array) $names as $slug => $name ) {
				$term = is_string( $slug ) ? get_term_by( 'slug', $slug, $taxonomy ) : get_term_by( 'name', $name, $taxonomy );
				if ( ! $term ) {
					$new = wp_insert_term( $name, $taxonomy );
					if ( is_wp_error( $new ) ) {
						continue;
					}
					update_term_meta( (int) $new['term_id'], self::META, self::SET );
					$ids[] = (int) $new['term_id'];
				} else {
					$ids[] = (int) $term->term_id;
				}
			}
			wp_set_object_terms( $id, $ids, $taxonomy );
		}
		if ( ! empty( $data['image'] ) ) {
			$att = self::image( (string) $data['image'], (string) ( $data['alt'] ?? $data['title'] ) );
			if ( $att ) {
				set_post_thumbnail( $id, $att );
			}
		}
		if ( 'vw_event' === $type ) {
			Occurrences::sync( $id );
		}
		return (int) $id;
	}

	/**
	 * Personen.
	 *
	 * @return list<int>
	 */
	private static function people(): array {
		$rows = array(
			array( __( 'Anna Beispiel', 'wir-mittendrin-core' ), __( 'Chair', 'wir-mittendrin-core' ), array( 'vorstand', 'ansprechpartner' ), true, __( 'Anna has been leading the club since 2019 and is the first point of contact for partners and the press.', 'wir-mittendrin-core' ) ),
			array( __( 'Ben Muster', 'wir-mittendrin-core' ), __( 'Deputy chair', 'wir-mittendrin-core' ), array( 'vorstand' ), false, __( 'Ben looks after the projects and the volunteers.', 'wir-mittendrin-core' ) ),
			array( __( 'Clara Probe', 'wir-mittendrin-core' ), __( 'Treasurer', 'wir-mittendrin-core' ), array( 'vorstand', 'ansprechpartner' ), true, __( 'Clara keeps an eye on the money and answers questions about donations and membership fees.', 'wir-mittendrin-core' ) ),
			array( __( 'David Vorlage', 'wir-mittendrin-core' ), __( 'Garden project', 'wir-mittendrin-core' ), array( 'team' ), false, __( 'David coordinates the school garden together with the pupils.', 'wir-mittendrin-core' ) ),
			array( __( 'Emma Entwurf', 'wir-mittendrin-core' ), __( 'Events', 'wir-mittendrin-core' ), array( 'team' ), true, __( 'Emma plans the festivals and the regular get-togethers.', 'wir-mittendrin-core' ) ),
			array( __( 'Finn Platzhalter', 'wir-mittendrin-core' ), __( 'Neighbourhood help', 'wir-mittendrin-core' ), array( 'ehrenamtliche' ), false, __( 'Finn helps out wherever a hand is needed.', 'wir-mittendrin-core' ) ),
		);
		$ids  = array();
		foreach ( $rows as $i => $row ) {
			$slug  = sanitize_title( remove_accents( $row[0] ) );
			$ids[] = self::insert(
				'vw_person',
				array(
					'title'   => $row[0],
					'excerpt' => $row[4],
					'order'   => $i + 1,
					'image'   => 'avatar-' . ( $i + 1 ) . '.jpg',
					/* translators: %s: Name. */
					'alt'     => sprintf( __( 'Sample picture for %s (no real person)', 'wir-mittendrin-core' ), $row[0] ),
					'meta'    => array(
						'wm_role_title'    => $row[1],
						'wm_email'         => $slug . '@example.org',
						'wm_phone'         => '0123 45678-' . ( 10 + $i ),
						'wm_publish_email' => $row[3],
						'wm_publish_phone' => $row[3] && $i < 1,
						'wm_detail_page'   => 0 === $i,
					),
					'terms'   => array( 'vw_person_group' => array_combine( $row[2], $row[2] ) ),
				)
			);
		}//end foreach
		return array_values( array_filter( $ids ) );
	}

	/**
	 * Partner.
	 *
	 * @return list<int>
	 */
	private static function partners(): array {
		$rows = array(
			array( __( 'Bakery Example', 'wir-mittendrin-core' ), __( 'Sponsors', 'wir-mittendrin-core' ), true, __( 'Provides bread and cakes for our festivals.', 'wir-mittendrin-core' ) ),
			array( __( 'Sample Savings Bank', 'wir-mittendrin-core' ), __( 'Sponsors', 'wir-mittendrin-core' ), true, __( 'Supports the school garden with a donation.', 'wir-mittendrin-core' ) ),
			array( __( 'Sample Town Utilities', 'wir-mittendrin-core' ), __( 'Sponsors', 'wir-mittendrin-core' ), false, __( 'Pays the water for the garden.', 'wir-mittendrin-core' ) ),
			array( __( 'Greenfinch Garden Centre', 'wir-mittendrin-core' ), __( 'Partners', 'wir-mittendrin-core' ), false, __( 'Advises us on plants and seeds.', 'wir-mittendrin-core' ) ),
			array( __( 'Paper Plane Print Shop', 'wir-mittendrin-core' ), __( 'Partners', 'wir-mittendrin-core' ), false, __( 'Prints our flyers at a reduced price.', 'wir-mittendrin-core' ) ),
			array( __( 'Sample Village Sports Club', 'wir-mittendrin-core' ), __( 'Partners', 'wir-mittendrin-core' ), false, __( 'Organises the children’s games at the summer festival with us.', 'wir-mittendrin-core' ) ),
		);
		$ids  = array();
		foreach ( $rows as $i => $row ) {
			$ids[] = self::insert(
				'vw_partner',
				array(
					'title'   => $row[0],
					'excerpt' => $row[3],
					'order'   => $i + 1,
					'image'   => 'logo-' . ( $i + 1 ) . '.png',
					/* translators: %s: Name. */
					'alt'     => sprintf( __( 'Sample logo of %s', 'wir-mittendrin-core' ), $row[0] ),
					'meta'    => array(
						'wm_url'          => 'https://example.org/partner-' . ( $i + 1 ),
						'wm_link_enabled' => true,
						'wm_featured'     => $row[2],
					),
					'terms'   => array( 'vw_partner_category' => array( $row[1] ) ),
				)
			);
		}
		return array_values( array_filter( $ids ) );
	}

	/**
	 * Projekte.
	 *
	 * @param int[] $people   Personen.
	 * @param int[] $partners Partner.
	 * @return list<int>
	 */
	private static function projects( array $people, array $partners ): array {
		$year = (int) gmdate( 'Y' );
		$rows = array(
			array(
				__( 'School garden', 'wir-mittendrin-core' ),
				__( 'Pupils plant a garden and learn where food comes from.', 'wir-mittendrin-core' ),
				__( 'Together with the primary school we are creating a garden with raised beds, a herb spiral and a small greenhouse. The children sow, water and harvest – and cook together at the end of the season.', 'wir-mittendrin-core' ),
				'laufend',
				__( 'Environment', 'wir-mittendrin-core' ),
				'projekt-1.jpg',
				array(
					'wm_start_date'     => ( $year - 1 ) . '-04-01',
					'wm_funding_goal'   => 500000,
					'wm_funding_raised' => 320000,
					'wm_featured'       => true,
					'wm_partners'       => array_slice( $partners, 1, 3 ),
					'wm_contact_person' => $people[3] ?? 0,
					'wm_links'          => array(
						array(
							'label' => __( 'Report in the local newspaper', 'wir-mittendrin-core' ),
							'url'   => 'https://example.org/zeitung/schulgarten',
						),
					),
					'wm_donation_url'   => home_url( '/spenden/' ),
				),
			),
			array(
				__( 'Neighbourhood help', 'wir-mittendrin-core' ),
				__( 'Volunteers help older neighbours with shopping and small errands.', 'wir-mittendrin-core' ),
				__( 'Our volunteers go shopping, accompany people to the doctor or simply come by for a chat. Anyone who needs help or wants to help can contact us.', 'wir-mittendrin-core' ),
				'laufend',
				__( 'Social', 'wir-mittendrin-core' ),
				'projekt-2.jpg',
				array(
					'wm_start_date'     => ( $year - 2 ) . '-09-01',
					'wm_contact_person' => $people[0] ?? 0,
				),
			),
			array(
				__( 'Playground on Linden Street', 'wir-mittendrin-core' ),
				__( 'A new, accessible playground for the neighbourhood.', 'wir-mittendrin-core' ),
				__( 'The old playground is to be replaced by a new one that children with and without disabilities can use together. Planning is under way with the town.', 'wir-mittendrin-core' ),
				'in-vorbereitung',
				__( 'Children and young people', 'wir-mittendrin-core' ),
				'projekt-3.jpg',
				array(
					'wm_start_date'     => ( $year + 1 ) . '-03-01',
					'wm_end_date'       => ( $year + 1 ) . '-10-31',
					'wm_funding_goal'   => 1200000,
					'wm_funding_raised' => 150000,
					'wm_partners'       => array_slice( $partners, 0, 1 ),
					'wm_contact_person' => $people[1] ?? 0,
				),
			),
		);
		$ids  = array();
		foreach ( $rows as $row ) {
			$ids[] = self::insert(
				'vw_project',
				array(
					'title'   => $row[0],
					'excerpt' => $row[1],
					'content' => $row[2],
					'image'   => $row[5],
					/* translators: %s: Projekt. */
					'alt'     => sprintf( __( 'Sample picture for the project “%s”', 'wir-mittendrin-core' ), $row[0] ),
					'meta'    => array_filter( $row[6] ),
					'terms'   => array(
						'vw_project_status'   => array( $row[3] => $row[3] ),
						'vw_project_category' => array( $row[4] ),
					),
				)
			);
		}
		return array_values( array_filter( $ids ) );
	}

	/**
	 * Veranstaltungen (Daten relativ zu heute, eine wöchentliche Serie, eine vergangene).
	 *
	 * @param int[] $people Personen.
	 * @return list<int>
	 */
	private static function events( array $people ): array {
		$tz    = wp_timezone();
		$today = new DateTimeImmutable( 'today', $tz );
		$sat   = $today->modify( '+5 weeks' )->modify( 'saturday this week' );
		$tue   = $today->modify( 'next tuesday' );
		$agm   = $today->modify( '+8 weeks' )->modify( 'thursday this week' );
		$past  = $today->modify( '-3 weeks' )->modify( 'saturday this week' );
		$rows  = array(
			array(
				__( 'Summer festival', 'wir-mittendrin-core' ),
				__( 'Music, games for children, cake and a lot of good company.', 'wir-mittendrin-core' ),
				__( 'Our big summer festival on the meadow behind the club house. There is live music, a children’s programme and a cake buffet. Everyone is welcome.', 'wir-mittendrin-core' ),
				'termin-1.jpg',
				__( 'Festivals', 'wir-mittendrin-core' ),
				array(
					'wm_start'             => $sat->format( 'Y-m-d' ) . 'T14:00',
					'wm_end'               => $sat->format( 'Y-m-d' ) . 'T20:00',
					'wm_venue_name'        => __( 'Meadow behind the club house', 'wir-mittendrin-core' ),
					'wm_venue_address'     => __( "Sample Street 1\n12345 Sample Town", 'wir-mittendrin-core' ),
					'wm_cost'              => __( 'Free admission', 'wir-mittendrin-core' ),
					'wm_registration_info' => __( 'No registration needed. If you would like to bring a cake, please let us know.', 'wir-mittendrin-core' ),
					'wm_featured'          => true,
					'wm_contact_person'    => $people[4] ?? 0,
				),
			),
			array(
				__( 'Open get-together', 'wir-mittendrin-core' ),
				__( 'Every Tuesday evening: meet, talk, plan.', 'wir-mittendrin-core' ),
				__( 'Members and everyone interested meet every Tuesday in the club house. No registration, just drop by.', 'wir-mittendrin-core' ),
				'',
				__( 'Meetings', 'wir-mittendrin-core' ),
				array(
					'wm_start'         => $tue->format( 'Y-m-d' ) . 'T19:00',
					'wm_end'           => $tue->format( 'Y-m-d' ) . 'T21:00',
					'wm_venue_name'    => __( 'Club house', 'wir-mittendrin-core' ),
					'wm_venue_address' => __( "Sample Street 1\n12345 Sample Town", 'wir-mittendrin-core' ),
					'wm_cost'          => __( 'Free', 'wir-mittendrin-core' ),
					'wm_recurrence'    => array(
						'freq'     => 'weekly',
						'interval' => 1,
						'byday'    => array( 'TU' ),
						'end'      => 'never',
					),
				),
			),
			array(
				__( 'Annual general meeting', 'wir-mittendrin-core' ),
				__( 'Review of the year, report of the board, elections.', 'wir-mittendrin-core' ),
				__( 'All members are cordially invited. The agenda will be sent by email two weeks in advance.', 'wir-mittendrin-core' ),
				'',
				__( 'Meetings', 'wir-mittendrin-core' ),
				array(
					'wm_start'             => $agm->format( 'Y-m-d' ) . 'T18:30',
					'wm_end'               => $agm->format( 'Y-m-d' ) . 'T20:30',
					'wm_venue_name'        => __( 'Club house', 'wir-mittendrin-core' ),
					'wm_venue_address'     => __( "Sample Street 1\n12345 Sample Town", 'wir-mittendrin-core' ),
					'wm_registration_info' => __( 'Only members are entitled to vote.', 'wir-mittendrin-core' ),
					'wm_contact_person'    => $people[0] ?? 0,
				),
			),
			array(
				__( 'Autumn clean-up in the school garden', 'wir-mittendrin-core' ),
				__( 'We prepared the beds for the winter together.', 'wir-mittendrin-core' ),
				__( 'Thank you to the 25 helpers who came along!', 'wir-mittendrin-core' ),
				'termin-2.jpg',
				__( 'Projects', 'wir-mittendrin-core' ),
				array(
					'wm_start'      => $past->format( 'Y-m-d' ) . 'T10:00',
					'wm_end'        => $past->format( 'Y-m-d' ) . 'T14:00',
					'wm_venue_name' => __( 'School garden', 'wir-mittendrin-core' ),
				),
			),
		);
		$ids   = array();
		foreach ( $rows as $row ) {
			$ids[] = self::insert(
				'vw_event',
				array(
					'title'   => $row[0],
					'excerpt' => $row[1],
					'content' => $row[2],
					'image'   => $row[3],
					/* translators: %s: Veranstaltung. */
					'alt'     => sprintf( __( 'Sample picture for “%s”', 'wir-mittendrin-core' ), $row[0] ),
					'meta'    => $row[5],
					'terms'   => array( 'vw_event_category' => array( $row[4] ) ),
				)
			);
		}
		return array_values( array_filter( $ids ) );
	}
}
