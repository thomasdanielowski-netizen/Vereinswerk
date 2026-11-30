<?php
/**
 * Modul Formulare (A25, ADR-006, ADR-017).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

use WirMittendrin\Core\Modules\Content;
use WirMittendrin\Core\Modules\ModuleInterface;

defined( 'ABSPATH' ) || exit;

/**
 * Formulare sind nicht öffentliche Einträge vom Typ `vw_form`, deren Inhalt aus Feldblöcken
 * besteht; Seiten binden sie mit dem Block „Formular“ ein. Bearbeiten dürfen Administration und
 * Redaktion (Formulare legen Empfänger fest). Die REST-API gibt Formulare nur an Personen mit
 * Bearbeitungsrecht heraus. Einsendungen werden nur auf Wunsch gespeichert – verschlüsselt.
 */
final class Module implements ModuleInterface {

	public const TYPE = 'vw_form';

	/**
	 * Inhaltstypen.
	 *
	 * @return list<string>
	 */
	public static function post_types(): array {
		return array( self::TYPE, Submissions::TYPE );
	}

	/**
	 * Blöcke.
	 *
	 * @return list<string>
	 */
	public static function blocks(): array {
		return array( 'form', 'form-field' );
	}

	/**
	 * Start.
	 */
	public static function boot(): void {
		Content::register_type(
			self::TYPE,
			array(
				'labels'                => array(
					'name'                   => __( 'Forms', 'wir-mittendrin-core' ),
					'singular_name'          => __( 'Form', 'wir-mittendrin-core' ),
					'add_new'                => __( 'Add form', 'wir-mittendrin-core' ),
					'add_new_item'           => __( 'Add form', 'wir-mittendrin-core' ),
					'edit_item'              => __( 'Edit form', 'wir-mittendrin-core' ),
					'new_item'               => __( 'New form', 'wir-mittendrin-core' ),
					'search_items'           => __( 'Search forms', 'wir-mittendrin-core' ),
					'not_found'              => __( 'No forms yet.', 'wir-mittendrin-core' ),
					'not_found_in_trash'     => __( 'No forms in the trash.', 'wir-mittendrin-core' ),
					'all_items'              => __( 'All forms', 'wir-mittendrin-core' ),
					'item_published'         => __( 'Form published.', 'wir-mittendrin-core' ),
					'item_updated'           => __( 'Form updated.', 'wir-mittendrin-core' ),
					'item_reverted_to_draft' => __( 'Form reverted to draft.', 'wir-mittendrin-core' ),
					'item_scheduled'         => __( 'Form scheduled.', 'wir-mittendrin-core' ),
					'menu_name'              => __( 'Forms', 'wir-mittendrin-core' ),
				),
				'public'                => false,
				'publicly_queryable'    => false,
				'show_ui'               => true,
				'show_in_menu'          => true,
				'show_in_nav_menus'     => false,
				'show_in_admin_bar'     => false,
				'exclude_from_search'   => true,
				'has_archive'           => false,
				'rewrite'               => false,
				'query_var'             => false,
				'menu_icon'             => 'dashicons-feedback',
				'menu_position'         => 9,
				'supports'              => array( 'title', 'editor', 'revisions', 'custom-fields' ),
				'rest_controller_class' => FormsController::class,
			)
		);
		$meta = array(
			'wm_form_kind'            => array(
				'type'    => 'string',
				'enum'    => Kinds::IDS,
				'default' => 'contact',
			),
			'wm_recipients'           => array(
				'type'     => 'string',
				'sanitize' => static fn( $v ): string => implode( ', ', Mailer::parse_addresses( (string) $v ) ),
			),
			'wm_confirmation_message' => array(
				'type'   => 'string',
				'format' => 'textarea',
			),
			'wm_confirmation_mail'    => array( 'type' => 'boolean' ),
			'wm_confirmation_text'    => array(
				'type'   => 'string',
				'format' => 'textarea',
			),
			'wm_store'                => array( 'type' => 'boolean' ),
			'wm_retention_days'       => array(
				'type'     => 'integer',
				'sanitize' => static fn( $v ): int => max( 0, min( 730, (int) $v ) ),
			),
			'wm_submit_label'         => array( 'type' => 'string' ),
		);
		foreach ( $meta as $key => $schema ) {
			Content::register_meta( self::TYPE, $key, $schema );
		}
		Submissions::register();
		add_filter( 'default_content', array( self::class, 'default_content' ), 10, 2 );
		add_filter( 'allowed_block_types_all', array( self::class, 'allowed_blocks' ), 20, 2 );
		add_action( 'template_redirect', array( Handler::class, 'template_redirect' ), 1 );
		add_action( 'rest_api_init', array( Rest::class, 'routes' ) );
		if ( defined( 'WP_CLI' ) && WP_CLI && class_exists( '\WP_CLI' ) ) {
			\WP_CLI::add_command( 'wir-mittendrin keys', Cli::class );
		}
	}

	/**
	 * Neues Formular beginnt als Kontaktformular.
	 *
	 * @param string   $content Inhalt.
	 * @param \WP_Post $post    Eintrag.
	 */
	public static function default_content( string $content, \WP_Post $post ): string {
		return self::TYPE === $post->post_type && '' === $content ? Kinds::content( 'contact' ) : $content;
	}

	/**
	 * Im Formular nur Felder, Überschriften und Texte; Felder nur im Formular.
	 *
	 * @param bool|list<string>        $allowed Erlaubte Blöcke.
	 * @param \WP_Block_Editor_Context $context Kontext.
	 * @return bool|list<string>
	 */
	public static function allowed_blocks( $allowed, \WP_Block_Editor_Context $context ) {
		$type = $context->post instanceof \WP_Post ? $context->post->post_type : '';
		if ( self::TYPE === $type ) {
			return array( Definition::BLOCK, 'core/heading', 'core/paragraph', 'core/list', 'core/list-item', 'core/separator' );
		}
		if ( true === $allowed ) {
			$allowed = array_keys( \WP_Block_Type_Registry::get_instance()->get_all_registered() );
		}
		return is_array( $allowed ) ? array_values( array_diff( $allowed, array( Definition::BLOCK ) ) ) : $allowed;
	}
}
