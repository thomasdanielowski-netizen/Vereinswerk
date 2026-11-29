<?php
/**
 * Einsteiger- und Expertenmodus (Spike S3, ADR-013).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Editor;

use WP_Block_Editor_Context;
use WP_Theme_JSON_Data;

defined( 'ABSPATH' ) || exit;

/**
 * Der Modus wird pro Benutzer gespeichert (Benutzer-Meta `wir_mittendrin_mode`,
 * Standard „beginner“). Im Einsteigermodus werden **nur Bedienelemente im Editor**
 * eingeschränkt; gespeicherte Werte und die Ausgabe im Frontend bleiben unverändert.
 * Ein Wechsel des Modus löscht nichts.
 */
final class UserMode {

	public const META     = 'wir_mittendrin_mode';
	public const BEGINNER = 'beginner';
	public const EXPERT   = 'expert';

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_meta' ) );
		add_filter( 'wp_theme_json_data_theme', array( self::class, 'restrict_theme_json' ) );
		add_filter( 'allowed_block_types_all', array( self::class, 'allowed_blocks' ), 10, 2 );
		add_filter( 'block_editor_settings_all', array( self::class, 'editor_settings' ) );
	}

	/**
	 * Responsive Einstellungen je Gerät und Zustände (Hover, Fokus) aus WordPress 7.1 nur im
	 * Expertenmodus bearbeiten (A06.15). Gespeicherte Werte wirken weiter im Frontend.
	 *
	 * @param array<string,mixed> $settings Editor-Einstellungen.
	 * @return array<string,mixed>
	 */
	public static function editor_settings( array $settings ): array {
		if ( ! self::applies() ) {
			return $settings;
		}
		$settings['responsiveEditingEnabled']  = false;
		$settings['blockStatesEditingEnabled'] = false;
		return $settings;
	}

	/**
	 * Benutzer-Meta registrieren (über /wp/v2/users/me änderbar, nur durch den Nutzer selbst
	 * bzw. Personen, die ihn bearbeiten dürfen).
	 */
	public static function register_meta(): void {
		register_meta(
			'user',
			self::META,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => self::BEGINNER,
				'sanitize_callback' => static fn( $value ) => self::EXPERT === $value ? self::EXPERT : self::BEGINNER,
				'auth_callback'     => static fn( $allowed, $meta_key, $user_id ) => current_user_can( 'edit_user', $user_id ),
				'show_in_rest'      => array(
					'schema' => array(
						'type' => 'string',
						'enum' => array( self::BEGINNER, self::EXPERT ),
					),
				),
			)
		);
	}

	/**
	 * Modus eines Nutzers.
	 *
	 * @param int $user_id Benutzer-ID (0 = aktueller Nutzer).
	 */
	public static function get( int $user_id = 0 ): string {
		$user_id = $user_id ? $user_id : get_current_user_id();
		$mode    = $user_id ? get_user_meta( $user_id, self::META, true ) : '';
		/**
		 * Modus eines Nutzers (z. B. für feste Vorgaben je Rolle, Phase 4).
		 *
		 * @param string $mode    beginner|expert.
		 * @param int    $user_id Benutzer-ID.
		 */
		return (string) apply_filters( 'wir_mittendrin_user_mode', self::EXPERT === $mode ? self::EXPERT : self::BEGINNER, $user_id );
	}

	/**
	 * Gilt der Einsteigermodus im aktuellen Editor-Kontext?
	 * Nie im Frontend: die Ausgabe gespeicherter Werte darf sich nicht ändern.
	 */
	public static function applies(): bool {
		if ( ! is_user_logged_in() ) {
			return false;
		}
		$editor_context = is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST );
		return $editor_context && self::BEGINNER === self::get();
	}

	/**
	 * Einstellungen, die im Einsteigermodus ausgeblendet werden.
	 *
	 * @return array<string,mixed>
	 */
	public static function beginner_settings(): array {
		return array(
			'color'      => array(
				'custom'         => false,
				'customGradient' => false,
				'customDuotone'  => false,
			),
			'typography' => array(
				'customFontSize' => false,
				'letterSpacing'  => false,
				'lineHeight'     => false,
			),
			'spacing'    => array(
				'customSpacingSize' => false,
				'margin'            => false,
				'padding'           => false,
			),
			'dimensions' => array(
				'minHeight' => false,
			),
		);
	}

	/**
	 * Einstellungen aus theme.json im Editor einschränken.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Daten.
	 */
	public static function restrict_theme_json( WP_Theme_JSON_Data $theme_json ): WP_Theme_JSON_Data {
		if ( ! self::applies() ) {
			return $theme_json;
		}
		return $theme_json->update_with(
			array(
				'version'  => 3,
				'settings' => self::beginner_settings(),
			)
		);
	}

	/**
	 * Kuratierter Inserter für Seiten und Beiträge im Einsteigermodus.
	 *
	 * @param bool|string[]           $allowed Erlaubte Blöcke.
	 * @param WP_Block_Editor_Context $context Kontext.
	 * @return bool|string[]
	 */
	public static function allowed_blocks( $allowed, $context ) {
		if ( ! self::applies() || ! $context instanceof WP_Block_Editor_Context || 'core/edit-post' !== $context->name ) {
			return $allowed;
		}
		$curated    = array(
			'core/paragraph',
			'core/heading',
			'core/list',
			'core/list-item',
			'core/quote',
			'core/image',
			'core/gallery',
			'core/cover',
			'core/media-text',
			'core/buttons',
			'core/button',
			'core/columns',
			'core/column',
			'core/group',
			'core/separator',
			'core/spacer',
			'core/details',
			'core/accordion',
			'core/accordion-item',
			'core/accordion-heading',
			'core/accordion-panel',
			'core/tabs',
			'core/tab-list',
			'core/tab-panels',
			'core/tab-panel',
			'core/table',
			'core/file',
			'core/video',
			'core/audio',
			'core/embed',
			'core/block',
			'core/pattern',
			'core/icon',
			// Beitragsübersichten aus der Vorlagenbibliothek (Phase 5a).
			'core/query',
			'core/post-template',
			'core/post-title',
			'core/post-date',
			'core/post-excerpt',
			'core/post-featured-image',
			'core/query-no-results',
			'core/query-pagination',
			'core/query-pagination-next',
			'core/query-pagination-previous',
			'core/query-pagination-numbers',
		);
		$registered = array_keys( \WP_Block_Type_Registry::get_instance()->get_all_registered() );
		$own        = array_values( array_filter( $registered, static fn( string $name ) => str_starts_with( $name, 'wir-mittendrin/' ) ) );
		$list       = array_values( array_intersect( array_merge( $curated, $own ), $registered ) );
		/**
		 * Erlaubte Blöcke im Einsteigermodus.
		 *
		 * @param string[]                $list    Blöcke.
		 * @param WP_Block_Editor_Context $context Kontext.
		 */
		return (array) apply_filters( 'wir_mittendrin_beginner_blocks', $list, $context );
	}
}
