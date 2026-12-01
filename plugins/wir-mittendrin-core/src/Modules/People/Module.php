<?php
/**
 * Modul Team, Vorstand und Ansprechpartner (A21).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\People;

use WirMittendrin\Core\Modules\Content;
use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Personen mit Funktion, Foto, Kurz- und Langbeschreibung, Reihenfolge und Gruppen.
 * E-Mail-Adresse und Telefonnummer werden **nur** nach ausdrücklicher Freigabe veröffentlicht
 * (A21.21): nicht in der Ausgabe, nicht in der öffentlichen REST-API, nicht im Feed.
 */
final class Module implements ModuleInterface {

	public const TYPE  = 'vw_person';
	public const GROUP = 'vw_person_group';

	/**
	 * Inhaltstypen.
	 *
	 * @return list<string>
	 */
	public static function post_types(): array {
		return array( self::TYPE );
	}

	/**
	 * Blöcke.
	 *
	 * @return list<string>
	 */
	public static function blocks(): array {
		return array();
	}

	/**
	 * Vorgegebene Gruppen (A21.11–14; weitere frei anlegbar).
	 *
	 * @return array<string,string>
	 */
	public static function groups(): array {
		return array(
			'vorstand'        => __( 'Board', 'wir-mittendrin-core' ),
			'team'            => __( 'Team', 'wir-mittendrin-core' ),
			'ehrenamtliche'   => __( 'Volunteers', 'wir-mittendrin-core' ),
			'ansprechpartner' => __( 'Contact persons', 'wir-mittendrin-core' ),
		);
	}

	/**
	 * Start.
	 */
	public static function boot(): void {
		Content::register_type(
			self::TYPE,
			array(
				'labels'              => array(
					'name'                   => __( 'People', 'wir-mittendrin-core' ),
					'singular_name'          => __( 'Person', 'wir-mittendrin-core' ),
					'add_new'                => __( 'Add person', 'wir-mittendrin-core' ),
					'add_new_item'           => __( 'Add person', 'wir-mittendrin-core' ),
					'edit_item'              => __( 'Edit person', 'wir-mittendrin-core' ),
					'new_item'               => __( 'New person', 'wir-mittendrin-core' ),
					'view_item'              => __( 'View person', 'wir-mittendrin-core' ),
					'search_items'           => __( 'Search people', 'wir-mittendrin-core' ),
					'not_found'              => __( 'No people yet.', 'wir-mittendrin-core' ),
					'not_found_in_trash'     => __( 'No people in the trash.', 'wir-mittendrin-core' ),
					'all_items'              => __( 'All people', 'wir-mittendrin-core' ),
					'item_published'         => __( 'Person published.', 'wir-mittendrin-core' ),
					'item_updated'           => __( 'Person updated.', 'wir-mittendrin-core' ),
					'item_reverted_to_draft' => __( 'Person reverted to draft.', 'wir-mittendrin-core' ),
					'item_scheduled'         => __( 'Person scheduled.', 'wir-mittendrin-core' ),
					'menu_name'              => __( 'Team', 'wir-mittendrin-core' ),
					'featured_image'         => __( 'Photo', 'wir-mittendrin-core' ),
					'set_featured_image'     => __( 'Set photo', 'wir-mittendrin-core' ),
				),
				'menu_icon'           => 'dashicons-groups',
				'has_archive'         => false,
				'exclude_from_search' => true,
				'rewrite'             => array(
					'slug'       => Content::slug( 'person', 'URL slug' ),
					'with_front' => false,
				),
				'template'            => array(
					array( 'core/paragraph', array( 'placeholder' => __( 'Optional: a few sentences about the person (only shown on the detail page).', 'wir-mittendrin-core' ) ) ),
				),
				'menu_position'       => 8,
			)
		);
		Content::register_taxonomy(
			self::GROUP,
			self::TYPE,
			array(
				'labels'  => array(
					'name'          => __( 'Groups', 'wir-mittendrin-core' ),
					'singular_name' => __( 'Group', 'wir-mittendrin-core' ),
				),
				'public'  => false,
				'show_ui' => true,
				'rewrite' => false,
			)
		);
		Content::fixed_terms( self::GROUP, self::groups() );
		$meta = array(
			'wm_role_title'    => array( 'type' => 'string' ),
			'wm_email'         => array(
				'type'   => 'string',
				'format' => 'email',
			),
			'wm_phone'         => array(
				'type'     => 'string',
				'sanitize' => static fn( $v ): string => preg_replace( '/[^0-9+()\/ .-]/', '', (string) $v ),
			),
			'wm_publish_email' => array( 'type' => 'boolean' ),
			'wm_publish_phone' => array( 'type' => 'boolean' ),
			'wm_detail_page'   => array( 'type' => 'boolean' ),
		);
		foreach ( $meta as $key => $schema ) {
			Content::register_meta( self::TYPE, $key, $schema );
		}
		add_filter( 'rest_prepare_' . self::TYPE, array( self::class, 'rest_privacy' ), 10, 3 );
		add_filter( 'block_bindings_source_value', array( self::class, 'binding_privacy' ), 10, 4 );
		add_action( 'template_redirect', array( self::class, 'no_detail_page' ) );
		add_filter( 'wp_sitemaps_posts_query_args', array( self::class, 'sitemap' ), 10, 2 );
		add_filter( 'the_excerpt_rss', array( self::class, 'feed_excerpt' ) );
	}

	/**
	 * Veröffentlichte Kontaktangaben einer Person (leer, wenn nicht freigegeben).
	 *
	 * @param int $post_id Person.
	 * @return array{email:string,phone:string}
	 */
	public static function public_contact( int $post_id ): array {
		$email = (bool) get_post_meta( $post_id, 'wm_publish_email', true ) ? (string) get_post_meta( $post_id, 'wm_email', true ) : '';
		$phone = (bool) get_post_meta( $post_id, 'wm_publish_phone', true ) ? (string) get_post_meta( $post_id, 'wm_phone', true ) : '';
		return array(
			'email' => is_email( $email ) ? $email : '',
			'phone' => $phone,
		);
	}

	/**
	 * REST: Kontaktangaben nur für Personen mit Bearbeitungsrecht.
	 *
	 * @param \WP_REST_Response $response Antwort.
	 * @param \WP_Post          $post     Person.
	 * @param \WP_REST_Request  $request  Anfrage.
	 */
	public static function rest_privacy( \WP_REST_Response $response, \WP_Post $post, \WP_REST_Request $request ): \WP_REST_Response {
		unset( $request );
		if ( current_user_can( 'edit_post', $post->ID ) ) {
			return $response;
		}
		$data = $response->get_data();
		if ( isset( $data['meta'] ) && is_array( $data['meta'] ) ) {
			unset( $data['meta']['wm_email'], $data['meta']['wm_phone'] );
			$contact = self::public_contact( $post->ID );
			if ( '' !== $contact['email'] ) {
				$data['meta']['wm_email'] = $contact['email'];
			}
			if ( '' !== $contact['phone'] ) {
				$data['meta']['wm_phone'] = $contact['phone'];
			}
		}
		$response->set_data( $data );
		return $response;
	}

	/**
	 * Blockbindung „core/post-meta“: E-Mail und Telefon nur mit Freigabe (Sicherheitsaudit Phase 8-2).
	 * WordPress gibt sonst jedes Meta-Feld mit `show_in_rest` einer öffentlichen Person aus – etwa in
	 * einer Abfrage-Schleife, die ein Mitarbeiter anlegt. Wer die Person bearbeiten darf, sieht alles.
	 *
	 * @param mixed               $value          Wert der Quelle.
	 * @param string              $source         Name der Quelle.
	 * @param array<string,mixed> $source_args    Argumente der Bindung.
	 * @param \WP_Block|null      $block_instance Block.
	 * @return mixed
	 */
	public static function binding_privacy( $value, $source, $source_args, $block_instance ) {
		$key = is_array( $source_args ) ? (string) ( $source_args['key'] ?? '' ) : '';
		if ( 'core/post-meta' !== $source || ! in_array( $key, array( 'wm_email', 'wm_phone' ), true ) || ! $block_instance instanceof \WP_Block ) {
			return $value;
		}
		$post_id = (int) ( $block_instance->context['postId'] ?? 0 );
		if ( self::TYPE !== get_post_type( $post_id ) || current_user_can( 'edit_post', $post_id ) ) {
			return $value;
		}
		$contact = self::public_contact( $post_id );
		return 'wm_email' === $key ? $contact['email'] : $contact['phone'];
	}

	/**
	 * Personen ohne eigene Seite (Standard) haben keine öffentliche Detailseite (A21.20).
	 */
	public static function no_detail_page(): void {
		if ( ! is_singular( self::TYPE ) ) {
			return;
		}
		$post = get_queried_object();
		if ( $post instanceof \WP_Post && ! get_post_meta( $post->ID, 'wm_detail_page', true ) && ! current_user_can( 'edit_post', $post->ID ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
		}
	}

	/**
	 * Sitemap: nur Personen mit eigener Seite.
	 *
	 * @param array<string,mixed> $args      Abfrage.
	 * @param string              $post_type Typ.
	 * @return array<string,mixed>
	 */
	public static function sitemap( array $args, string $post_type ): array {
		if ( self::TYPE === $post_type ) {
			$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Sitemap.
				array(
					'key'   => 'wm_detail_page',
					'value' => '1',
				),
			);
		}
		return $args;
	}

	/**
	 * Feed: keine Kontaktangaben (der Feed enthält ohnehin nur Beiträge; Absicherung, falls ein
	 * Plugin Personen in Feeds aufnimmt).
	 *
	 * @param string $excerpt Auszug.
	 */
	public static function feed_excerpt( string $excerpt ): string {
		$post = get_post();
		if ( $post && self::TYPE === $post->post_type ) {
			return (string) get_post_meta( $post->ID, 'wm_role_title', true );
		}
		return $excerpt;
	}

	/**
	 * E-Mail-Adresse für die Ausgabe verschleiern (HTML-Entities, ohne JavaScript).
	 *
	 * @param string $email Adresse.
	 */
	public static function email_link( string $email ): string {
		$enc = antispambot( $email );
		return '<a href="' . esc_attr( 'mailto:' . antispambot( $email, 1 ) ) . '">' . $enc . '</a>';
	}
}
