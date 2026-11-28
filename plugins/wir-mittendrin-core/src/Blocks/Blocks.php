<?php
/**
 * Eigene Blöcke des Plugins (ADR-031).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Blocks;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert die gebauten Blöcke aus `build/blocks` über das Block-Manifest.
 *
 * Grundsätze (ADR-031):
 * - Inhalte werden statisch gespeichert und bleiben ohne Plugin und ohne JavaScript sichtbar.
 * - Frontend-Logik als Skript-Modul (Interactivity API), nur auf Seiten mit dem Block.
 * - Bewegung nur, wenn die Webseite sie erlaubt (Filter `wir_mittendrin_motion_allowed`).
 */
final class Blocks {

	public const CATEGORY = 'wir-mittendrin';

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_blocks' ) );
		add_filter( 'block_categories_all', array( self::class, 'category' ) );
		add_filter( 'render_block_wir-mittendrin/counter', array( self::class, 'counter_motion' ) );
	}

	/**
	 * Verzeichnis der gebauten Blöcke.
	 */
	public static function build_dir(): string {
		return dirname( WIR_MITTENDRIN_CORE_FILE ) . '/build/blocks';
	}

	/**
	 * Blöcke registrieren (ohne Build: nichts, z. B. in einer Entwicklungsumgebung ohne `npm run build`).
	 */
	public static function register_blocks(): void {
		$dir      = self::build_dir();
		$manifest = $dir . '/blocks-manifest.php';
		if ( ! is_readable( $manifest ) ) {
			return;
		}
		wp_register_block_types_from_metadata_collection( $dir, $manifest );
		$blocks = require $manifest;
		foreach ( array_keys( (array) $blocks ) as $folder ) {
			$name   = 'wir-mittendrin/' . $folder;
			$handle = generate_block_asset_handle( $name, 'editorScript' );
			wp_set_script_translations( $handle, 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages' );
		}
	}

	/**
	 * Eigene Kategorie im Block-Inserter.
	 *
	 * @param array<int,array<string,mixed>> $categories Kategorien.
	 * @return array<int,array<string,mixed>>
	 */
	public static function category( array $categories ): array {
		foreach ( $categories as $category ) {
			if ( self::CATEGORY === ( $category['slug'] ?? '' ) ) {
				return $categories;
			}
		}
		$categories[] = array(
			'slug'  => self::CATEGORY,
			'title' => __( 'Wir-mittendrin', 'wir-mittendrin-core' ),
			'icon'  => null,
		);
		return $categories;
	}

	/**
	 * Darf sich etwas bewegen? Das Theme schaltet Animationen global ab (Gestalten › Bewegung);
	 * andere Themes können denselben Filter nutzen.
	 */
	public static function motion_allowed(): bool {
		/**
		 * Filtert, ob Blöcke von Wir-mittendrin Bewegung zeigen dürfen.
		 *
		 * @param bool $allowed Standard true.
		 */
		return (bool) apply_filters( 'wir_mittendrin_motion_allowed', true );
	}

	/**
	 * Kennzahl ohne Hochzählen ausgeben, wenn Bewegung global abgeschaltet ist.
	 *
	 * @param string $content HTML.
	 */
	public static function counter_motion( string $content ): string {
		if ( self::motion_allowed() ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( $tags->next_tag() ) {
			$tags->remove_attribute( 'data-wp-interactive' );
			$tags->remove_attribute( 'data-wp-init' );
		}
		return $tags->get_updated_html();
	}
}
