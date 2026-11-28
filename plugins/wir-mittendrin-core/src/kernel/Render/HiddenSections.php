<?php
/**
 * Ausgeblendete Abschnitte (Seitenaufbau, ADR-016).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Render;

defined( 'ABSPATH' ) || exit;

/**
 * Ausgeblendete Abschnitte bleiben im Inhalt (kein Datenverlust, Undo und Revisionen
 * funktionieren), werden im Frontend aber nicht ausgegeben – auch nicht als verstecktes
 * Markup (Unterschied zur CSS-basierten Core-Blocksichtbarkeit, siehe Phase 1b).
 *
 * Speicherort (Spike S1, Variante b): `metadata.wir-mittendrin.hidden = true`.
 * `metadata` ist ein Core-Attribut aller Blöcke; zusätzliche Schlüssel darin werden
 * vom Editor beibehalten, ohne dass ein eigenes Attribut registriert werden muss.
 */
final class HiddenSections {

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_filter( 'render_block', array( self::class, 'filter' ), 5, 2 );
	}

	/**
	 * Gibt für ausgeblendete Blöcke nichts aus.
	 *
	 * @param string              $content Gerendertes Markup.
	 * @param array<string,mixed> $block   Geparster Block.
	 */
	public static function filter( string $content, array $block ): string {
		return self::is_hidden( $block ) ? '' : $content;
	}

	/**
	 * Ist der Block ausgeblendet?
	 *
	 * @param array<string,mixed> $block Geparster Block.
	 */
	public static function is_hidden( array $block ): bool {
		return ! empty( $block['attrs']['metadata']['wir-mittendrin']['hidden'] );
	}
}
