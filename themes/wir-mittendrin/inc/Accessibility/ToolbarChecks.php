<?php
/**
 * Hinweise des Barrierefreiheits-Assistenten zur Werkzeugleiste (Ergänzung W10, Konzept §13).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Accessibility;

use WirMittendrin\Theme\Admin\Capabilities;

defined( 'ABSPATH' ) || exit;

/**
 * Übersicht (Cockpit): Leiste an/aus und aktive Funktionen, fehlende Sprachfassungen,
 * schwache Farben der Leiste, Vorlesen abhängig vom Browser. Jede Meldung sagt dazu, dass die
 * Hilfen kein Nachweis der WCAG-Konformität sind (W10.08).
 */
final class ToolbarChecks {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'wir_mittendrin_cockpit_checks', array( self::class, 'checks' ) );
	}

	/**
	 * Relative Leuchtdichte eines Hex-Werts (WCAG 2.2).
	 *
	 * @param string $hex Farbe „#rrggbb“.
	 */
	public static function luminance( string $hex ): ?float {
		if ( ! preg_match( '/^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i', $hex, $m ) ) {
			return null;
		}
		$channel = static function ( string $part ): float {
			$c = hexdec( $part ) / 255;
			return $c <= 0.04045 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4;
		};
		return 0.2126 * $channel( $m[1] ) + 0.7152 * $channel( $m[2] ) + 0.0722 * $channel( $m[3] );
	}

	/**
	 * Kontrastverhältnis zweier Hex-Farben, sonst null.
	 *
	 * @param string $a Farbe.
	 * @param string $b Farbe.
	 */
	public static function contrast( string $a, string $b ): ?float {
		$la = self::luminance( $a );
		$lb = self::luminance( $b );
		if ( null === $la || null === $lb ) {
			return null;
		}
		return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
	}

	/**
	 * Farbwerte der Palette (Design und eigene Farben).
	 *
	 * @return array<string,string> Slug => Hex.
	 */
	public static function palette(): array {
		$palette = function_exists( 'wp_get_global_settings' ) ? (array) wp_get_global_settings( array( 'color', 'palette' ) ) : array();
		$out     = array();
		foreach ( array( 'theme', 'custom' ) as $origin ) {
			foreach ( (array) ( $palette[ $origin ] ?? array() ) as $entry ) {
				if ( is_array( $entry ) && isset( $entry['slug'], $entry['color'] ) ) {
					$out[ (string) $entry['slug'] ] = (string) $entry['color'];
				}
			}
		}
		return $out;
	}

	/**
	 * Kontraste der Leiste: Text zu Hintergrund und Symbole zu Hintergrund (W02.08).
	 *
	 * @param array<string,mixed> $settings Einstellungen.
	 * @return array{text:?float,icon:?float,own:bool}
	 */
	public static function color_contrasts( array $settings ): array {
		$palette = self::palette();
		$resolve = static function ( string $value, string $fallback ) use ( $palette ): string {
			if ( preg_match( '/^#[0-9a-fA-F]{6}$/', $value ) ) {
				return $value;
			}
			return (string) ( $palette[ $value ] ?? $palette[ $fallback ] ?? '' );
		};
		$bg      = $resolve( (string) $settings['color_bg'], 'base-alt' );
		$text    = $resolve( (string) $settings['color_text'], 'text' );
		$icon    = $resolve( (string) $settings['color_icon'], 'primary-strong' );
		return array(
			'text' => self::contrast( $text, $bg ),
			'icon' => self::contrast( $icon, $bg ),
			'own'  => '' !== $settings['color_bg'] . $settings['color_text'] . $settings['color_icon'],
		);
	}

	/**
	 * Eintrag im Format der Übersicht.
	 *
	 * @param string $id          Kennung.
	 * @param string $group       setup|content|system.
	 * @param string $status      ok|todo|info.
	 * @param string $title       Titel.
	 * @param string $description Erklärung.
	 * @return array<string,mixed>
	 */
	private static function item( string $id, string $group, string $status, string $title, string $description ): array {
		return array(
			'id'          => $id,
			'group'       => $group,
			'status'      => $status,
			'title'       => $title,
			'description' => $description,
			'action'      => 'ok' === $status ? null : array(
				'label' => __( 'Open toolbar settings', 'wir-mittendrin' ),
				'url'   => admin_url( 'admin.php?page=wir-mittendrin-design#/gestalten/werkzeugleiste' ),
			),
		);
	}

	/**
	 * Prüfungen für die Übersicht.
	 *
	 * @param array<int,array<string,mixed>> $checks Bisherige Prüfungen.
	 * @return array<int,array<string,mixed>>
	 */
	public static function checks( $checks ): array {
		$checks = is_array( $checks ) ? $checks : array();
		if ( ! Capabilities::can( 'design' ) ) {
			return $checks;
		}
		$settings = Toolbar::settings();
		$no_proof = __( 'The aids are no proof that the website meets the WCAG – that needs the checks in the editor and tests with real people.', 'wir-mittendrin' );
		if ( empty( $settings['enabled'] ) ) {
			$checks[] = self::item(
				'toolbar',
				'content',
				'info',
				__( 'Accessibility aids for visitors are off', 'wir-mittendrin' ),
				__( 'With one click visitors get a toolbar for larger text, more contrast, more spacing and reading aloud.', 'wir-mittendrin' )
			);
			return $checks;
		}
		$labels   = array(
			'text'     => __( 'text size', 'wir-mittendrin' ),
			'contrast' => __( 'contrast', 'wir-mittendrin' ),
			'spacing'  => __( 'spacing', 'wir-mittendrin' ),
			'links'    => __( 'links', 'wir-mittendrin' ),
			'motion'   => __( 'motion', 'wir-mittendrin' ),
			'guide'    => __( 'reading guide', 'wir-mittendrin' ),
			'speech'   => __( 'reading aloud', 'wir-mittendrin' ),
			'language' => __( 'plain and easy-to-read language', 'wir-mittendrin' ),
		);
		$active   = array_map( static fn( string $f ): string => $labels[ $f ], Toolbar::features( $settings ) );
		$checks[] = self::item(
			'toolbar',
			'setup',
			'ok',
			__( 'Accessibility aids for visitors', 'wir-mittendrin' ),
			/* translators: %s: list of active functions. */
			sprintf( __( 'The toolbar is on with: %s.', 'wir-mittendrin' ), implode( ', ', $active ) ) . ' ' . $no_proof
		);
		if ( ! empty( $settings['f_language'] ) ) {
			/**
			 * Zahl der Seiten mit zugeordneter Sprachfassung (liefert das Plugin, Modul Sprachfassungen).
			 *
			 * @param int $count Zahl der Seiten, ohne Plugin 0.
			 */
			$assigned = (int) apply_filters( 'wir_mittendrin_language_versions_count', 0 );
			$site     = (int) $settings['simple_page'] + (int) $settings['easy_page'];
			if ( 0 === $assigned && 0 === $site ) {
				$checks[] = self::item(
					'toolbar-language',
					'content',
					'todo',
					__( 'No version in plain or easy-to-read language yet', 'wir-mittendrin' ),
					__( 'The toolbar can link to versions in plain or easy-to-read language, but none exists yet. Create a page from the template “Plain-language page” or “Easy-to-read page” and assign it – or switch the function off.', 'wir-mittendrin' )
				);
			}
		}
		$contrast = self::color_contrasts( $settings );
		if ( $contrast['own'] && ( ( null !== $contrast['text'] && $contrast['text'] < 4.5 ) || ( null !== $contrast['icon'] && $contrast['icon'] < 3 ) ) ) {
			$checks[] = self::item(
				'toolbar-colors',
				'content',
				'todo',
				__( 'Colours of the toolbar are hard to see', 'wir-mittendrin' ),
				sprintf(
					/* translators: 1: contrast of text, 2: contrast of symbols. */
					__( 'Text %1$s : 1 (needed: 4.5 : 1), symbols %2$s : 1 (needed: 3 : 1). Choose stronger colours or use the colours of the design.', 'wir-mittendrin' ),
					number_format_i18n( (float) $contrast['text'], 1 ),
					number_format_i18n( (float) $contrast['icon'], 1 )
				)
			);
		}
		if ( ! empty( $settings['f_speech'] ) ) {
			$checks[] = self::item(
				'toolbar-speech',
				'system',
				'info',
				__( 'Reading aloud depends on the browser', 'wir-mittendrin' ),
				! empty( $settings['speech_online'] )
					? __( 'Visitors hear the voices of their browser. Where there is no voice on the device, the toolbar asks before an online voice is used.', 'wir-mittendrin' )
					: __( 'Visitors hear the voices of their browser. Where there is no voice on the device, the toolbar shows a note instead – for example in some browsers on Linux.', 'wir-mittendrin' )
			);
		}
		return $checks;
	}
}
