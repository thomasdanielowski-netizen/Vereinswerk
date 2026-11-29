<?php
/**
 * Modul Förderprojekte (A18).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Projects;

use WirMittendrin\Core\Modules\Content;
use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Förderprojekte als strukturierte Inhalte (A18.02): Titel, Kurz- und Langbeschreibung,
 * Titelbild, Galerie, Kategorie, Status, Zeitraum, optionale Finanzierung, Partner,
 * Ansprechperson, Links, Spendenlink, Hervorhebung.
 */
final class Module implements ModuleInterface {

	public const TYPE     = 'vw_project';
	public const CATEGORY = 'vw_project_category';
	public const STATUS   = 'vw_project_status';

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
		return array( 'progress' );
	}

	/**
	 * Feste Status (A18.19–22; nicht löschbar).
	 *
	 * @return array<string,string>
	 */
	public static function statuses(): array {
		return array(
			'geplant'         => __( 'Planned', 'wir-mittendrin-core' ),
			'in-vorbereitung' => __( 'In preparation', 'wir-mittendrin-core' ),
			'laufend'         => __( 'Ongoing', 'wir-mittendrin-core' ),
			'abgeschlossen'   => __( 'Completed', 'wir-mittendrin-core' ),
		);
	}

	/**
	 * Start.
	 */
	public static function boot(): void {
		Content::register_type(
			self::TYPE,
			array(
				'labels'        => array(
					'name'                   => __( 'Projects', 'wir-mittendrin-core' ),
					'singular_name'          => __( 'Project', 'wir-mittendrin-core' ),
					'add_new'                => __( 'Add project', 'wir-mittendrin-core' ),
					'add_new_item'           => __( 'Add project', 'wir-mittendrin-core' ),
					'edit_item'              => __( 'Edit project', 'wir-mittendrin-core' ),
					'new_item'               => __( 'New project', 'wir-mittendrin-core' ),
					'view_item'              => __( 'View project', 'wir-mittendrin-core' ),
					'search_items'           => __( 'Search projects', 'wir-mittendrin-core' ),
					'not_found'              => __( 'No projects yet.', 'wir-mittendrin-core' ),
					'not_found_in_trash'     => __( 'No projects in the trash.', 'wir-mittendrin-core' ),
					'all_items'              => __( 'All projects', 'wir-mittendrin-core' ),
					'item_published'         => __( 'Project published.', 'wir-mittendrin-core' ),
					'item_updated'           => __( 'Project updated.', 'wir-mittendrin-core' ),
					'item_reverted_to_draft' => __( 'Project reverted to draft.', 'wir-mittendrin-core' ),
					'item_scheduled'         => __( 'Project scheduled.', 'wir-mittendrin-core' ),
					'archives'               => __( 'Projects', 'wir-mittendrin-core' ),
					'menu_name'              => __( 'Projects', 'wir-mittendrin-core' ),
				),
				'menu_icon'     => 'dashicons-heart',
				'has_archive'   => Content::slug( 'projects', 'URL slug of the project archive' ),
				'rewrite'       => array(
					'slug'       => Content::slug( 'projects', 'URL slug of the project archive' ),
					'with_front' => false,
				),
				'template'      => self::template(),
				'menu_position' => 6,
			)
		);
		Content::register_taxonomy(
			self::CATEGORY,
			self::TYPE,
			array(
				'labels'  => array(
					'name'          => __( 'Project categories', 'wir-mittendrin-core' ),
					'singular_name' => __( 'Project category', 'wir-mittendrin-core' ),
					'menu_name'     => __( 'Categories', 'wir-mittendrin-core' ),
				),
				'rewrite' => array(
					'slug'       => Content::slug( 'project-category', 'URL slug' ),
					'with_front' => false,
				),
			)
		);
		Content::register_taxonomy(
			self::STATUS,
			self::TYPE,
			array(
				'labels'       => array(
					'name'          => __( 'Project status', 'wir-mittendrin-core' ),
					'singular_name' => __( 'Project status', 'wir-mittendrin-core' ),
					'menu_name'     => __( 'Status', 'wir-mittendrin-core' ),
				),
				'hierarchical' => true,
				'show_ui'      => false,
				'rewrite'      => array(
					'slug'       => Content::slug( 'project-status', 'URL slug' ),
					'with_front' => false,
				),
			)
		);
		Content::fixed_terms( self::STATUS, self::statuses() );

		$meta = array(
			'wm_gallery'        => array(
				'type'  => 'array',
				'items' => array( 'type' => 'integer' ),
			),
			'wm_start_date'     => array(
				'type'     => 'string',
				'sanitize' => array( Content::class, 'date' ),
			),
			'wm_end_date'       => array(
				'type'     => 'string',
				'sanitize' => array( Content::class, 'date' ),
			),
			'wm_funding_goal'   => array( 'type' => 'integer' ),
			'wm_funding_raised' => array( 'type' => 'integer' ),
			'wm_currency'       => array(
				'type'    => 'string',
				'default' => 'EUR',
				'enum'    => array( 'EUR', 'CHF' ),
			),
			'wm_partners'       => array(
				'type'  => 'array',
				'items' => array( 'type' => 'integer' ),
			),
			'wm_contact_person' => array( 'type' => 'integer' ),
			'wm_links'          => array(
				'type'     => 'array',
				'items'    => array(
					'type'       => 'object',
					'properties' => array(
						'label' => array( 'type' => 'string' ),
						'url'   => array( 'type' => 'string' ),
					),
				),
				'sanitize' => array( Content::class, 'links' ),
			),
			'wm_donation_url'   => array(
				'type'   => 'string',
				'format' => 'uri',
			),
			'wm_featured'       => array( 'type' => 'boolean' ),
		);
		foreach ( $meta as $key => $schema ) {
			Content::register_meta( self::TYPE, $key, $schema );
		}
		add_filter( 'wp_insert_post_data', array( self::class, 'default_status' ), 10, 2 );
		add_action( 'set_object_terms', array( self::class, 'single_status' ), 10, 6 );
	}

	/**
	 * Vorlage im Editor (A18.05: ausführliche Beschreibung).
	 *
	 * @return array<int,array<int,mixed>>
	 */
	public static function template(): array {
		return array(
			array(
				'core/paragraph',
				array( 'placeholder' => __( 'Describe the project: what is it about, who benefits, how can people help?', 'wir-mittendrin-core' ) ),
			),
		);
	}

	/**
	 * Neue Projekte ohne Status bekommen „laufend“ (nachträglich, damit Übersichten sie finden).
	 *
	 * @param array<string,mixed> $data    Daten.
	 * @param array<string,mixed> $postarr Eingabe.
	 * @return array<string,mixed>
	 */
	public static function default_status( array $data, array $postarr ): array {
		if ( self::TYPE === ( $data['post_type'] ?? '' ) && empty( $postarr['ID'] ) ) {
			add_action(
				'wp_after_insert_post',
				static function ( int $post_id ): void {
					if ( self::TYPE === get_post_type( $post_id ) && ! wp_get_object_terms( $post_id, self::STATUS, array( 'fields' => 'ids' ) ) ) {
						wp_set_object_terms( $post_id, 'laufend', self::STATUS );
					}
				},
				20
			);
		}
		return $data;
	}

	/**
	 * Ein Projekt hat genau einen Status: der zuletzt gesetzte gilt.
	 *
	 * @param int          $object_id Objekt.
	 * @param array<mixed> $terms     Begriffe.
	 * @param array<int>   $tt_ids    Term-Taxonomie-IDs.
	 * @param string       $taxonomy  Taxonomie.
	 * @param bool         $append    Anhängen.
	 * @param array<int>   $old_ids   Vorherige IDs.
	 */
	public static function single_status( int $object_id, array $terms, array $tt_ids, string $taxonomy, bool $append, array $old_ids ): void {
		if ( self::STATUS !== $taxonomy || count( $tt_ids ) < 2 ) {
			return;
		}
		$new  = array_values( array_diff( $tt_ids, $old_ids ) );
		$keep = $new ? end( $new ) : end( $tt_ids );
		$term = get_term_by( 'term_taxonomy_id', (int) $keep, self::STATUS );
		if ( $term instanceof \WP_Term ) {
			wp_set_object_terms( $object_id, array( $term->term_id ), self::STATUS );
		}
	}

	/**
	 * Status-Slug eines Projekts.
	 *
	 * @param int $post_id Projekt.
	 */
	public static function status( int $post_id ): string {
		$terms = get_the_terms( $post_id, self::STATUS );
		return is_array( $terms ) && $terms ? $terms[0]->slug : '';
	}

	/**
	 * Finanzierung (nur echte Daten, A18.31): null ohne Ziel.
	 *
	 * @param int $post_id Projekt.
	 * @return array{goal:int,raised:int,currency:string,percent:int}|null
	 */
	public static function funding( int $post_id ): ?array {
		$goal = (int) get_post_meta( $post_id, 'wm_funding_goal', true );
		if ( $goal <= 0 ) {
			return null;
		}
		$raised = max( 0, (int) get_post_meta( $post_id, 'wm_funding_raised', true ) );
		$cur    = (string) get_post_meta( $post_id, 'wm_currency', true );
		return array(
			'goal'     => $goal,
			'raised'   => $raised,
			'currency' => '' !== $cur ? $cur : 'EUR',
			'percent'  => (int) min( 100, floor( $raised * 100 / $goal ) ),
		);
	}

	/**
	 * Betrag in Cent als Text („1.250 €“).
	 *
	 * @param int    $cents    Cent.
	 * @param string $currency Währung.
	 */
	public static function money( int $cents, string $currency = 'EUR' ): string {
		$decimals = 0 === $cents % 100 ? 0 : 2;
		$number   = number_format_i18n( $cents / 100, $decimals );
		return 'EUR' === $currency ? $number . ' €' : $number . ' ' . $currency;
	}
}
