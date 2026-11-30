<?php
/**
 * Design-Steckbriefe für die Verwaltung (übersetzt, Phase 4b).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Design;

use WirMittendrin\Theme\Theme;

defined( 'ABSPATH' ) || exit;

/**
 * Liest `designs/{slug}/design.json` und gibt die Texte übersetzt zurück.
 *
 * Die Texte der Manifeste sind englische Quelltexte. Damit sie in die Übersetzungsvorlage
 * gelangen, erzeugt `tools/gen-manifest-strings.mjs` die Datei `manifest-strings.php` mit
 * `__()`-Aufrufen (in der CI geprüft). Zur Laufzeit übersetzt `translate()` dieselben Texte.
 */
final class Manifest {

	/**
	 * Text eines Manifests übersetzen.
	 *
	 * @param string $text Englischer Quelltext.
	 */
	public static function t( string $text ): string {
		// phpcs:ignore WordPress.WP.I18n.LowLevelTranslationFunction, WordPress.WP.I18n.NonSingularStringLiteralText -- Texte stehen in manifest-strings.php als Literale für die Übersetzungsvorlage.
		return '' === $text ? '' : translate( $text, 'wir-mittendrin' );
	}

	/**
	 * Bezeichnungen der Kopfbereich-Varianten.
	 *
	 * @return array<string,string>
	 */
	public static function header_labels(): array {
		return array(
			'links'       => __( 'Logo left, menu right', 'wir-mittendrin' ),
			'zentriert'   => __( 'Logo centred, menu below', 'wir-mittendrin' ),
			'geteilt'     => __( 'Menu left, logo centred, button right', 'wir-mittendrin' ),
			'zweizeilig'  => __( 'Two rows with info bar', 'wir-mittendrin' ),
			'kompakt'     => __( 'Compact', 'wir-mittendrin' ),
			'transparent' => __( 'Transparent over the banner', 'wir-mittendrin' ),
			'klassisch'   => __( 'Classic (transparent, white when scrolling)', 'wir-mittendrin' ),
		);
	}

	/**
	 * Bezeichnungen der Fußbereich-Varianten.
	 *
	 * @return array<string,string>
	 */
	public static function footer_labels(): array {
		return array(
			'1sp'         => __( 'One column', 'wir-mittendrin' ),
			'2sp'         => __( 'Two columns', 'wir-mittendrin' ),
			'3sp'         => __( 'Three columns', 'wir-mittendrin' ),
			'4sp'         => __( 'Four columns', 'wir-mittendrin' ),
			'kompakt'     => __( 'Compact', 'wir-mittendrin' ),
			'umfangreich' => __( 'Extensive', 'wir-mittendrin' ),
			'klassisch'   => __( 'Classic with wave', 'wir-mittendrin' ),
		);
	}

	/**
	 * Übersetzter Steckbrief eines Designs.
	 *
	 * @param string $slug Design.
	 * @return array<string,mixed>|null
	 */
	public static function get( string $slug ): ?array {
		$designs = DesignManager::designs();
		if ( ! isset( $designs[ $slug ] ) ) {
			return null;
		}
		$data    = Layout::manifest( $slug );
		$enabled = DesignManager::active() === $slug
			? array_keys( Layout::enabled_options( $slug ) )
			: (array) ( DesignManager::state()['snapshots'][ $slug ]['layout']['design_options'] ?? array() );
		$options = array();
		foreach ( (array) ( $data['options'] ?? array() ) as $id => $option ) {
			if ( ! is_array( $option ) ) {
				continue;
			}
			$options[] = array(
				'slug'            => (string) $id,
				'label'           => self::t( (string) ( $option['label'] ?? $id ) ),
				'description'     => self::t( (string) ( $option['description'] ?? '' ) ),
				'contrastWarning' => ! empty( $option['contrastWarning'] ),
				'sample'          => is_array( $option['sample'] ?? null ) ? $option['sample'] : null,
				'enabled'         => in_array( (string) $id, $enabled, true ),
			);
		}
		$header = (string) ( $data['header'] ?? 'links' );
		$footer = (string) ( $data['footer'] ?? '4sp' );
		$image  = is_readable( $designs[ $slug ]['dir'] . '/preview.jpg' ) ? Theme::url( 'designs/' . $slug . '/preview.jpg' ) : '';
		return array(
			'slug'         => $slug,
			'title'        => self::t( (string) ( $data['title'] ?? $designs[ $slug ]['title'] ) ),
			'description'  => self::t( (string) ( $data['description'] ?? '' ) ),
			'suitableFor'  => array_map( static fn( $s ): string => self::t( (string) $s ), (array) ( $data['suitableFor'] ?? array() ) ),
			'recommended'  => ! empty( $data['recommended'] ),
			'header'       => array(
				'slug'  => $header,
				'label' => self::header_labels()[ $header ] ?? $header,
			),
			'footer'       => array(
				'slug'  => $footer,
				'label' => self::footer_labels()[ $footer ] ?? $footer,
			),
			'options'      => $options,
			'colorSets'    => self::color_sets( $data, $slug ),
			'fontPairs'    => self::font_pairs( $slug ),
			'palette'      => self::palette( $slug ),
			'paletteNames' => self::palette_names( $slug ),
			'image'        => $image,
		);
	}

	/**
	 * Wirksame Theme-Palette eines Designs (Werkswerte + aktivierte Optionen), Slug => Farbe.
	 *
	 * @param string $slug Design.
	 * @return array<string,string>
	 */
	public static function palette( string $slug ): array {
		$data = DesignManager::factory_data( $slug );
		if ( null === $data ) {
			return array();
		}
		if ( DesignManager::active() === $slug ) {
			foreach ( Layout::enabled_options( $slug ) as $option ) {
				$data = DesignManager::merge_design_data( $data, (array) ( $option['theme'] ?? array() ) );
			}
		}
		$palette = array();
		foreach ( (array) ( $data['settings']['color']['palette'] ?? array() ) as $entry ) {
			if ( is_array( $entry ) && isset( $entry['slug'], $entry['color'] ) ) {
				$palette[ (string) $entry['slug'] ] = (string) $entry['color'];
			}
		}
		return $palette;
	}

	/**
	 * Namen der Paletten-Einträge (für die Benutzerebene, die die vollständige Liste braucht).
	 *
	 * @param string $slug Design.
	 * @return array<string,string>
	 */
	public static function palette_names( string $slug ): array {
		$names = array();
		foreach ( (array) ( DesignManager::factory_data( $slug )['settings']['color']['palette'] ?? array() ) as $entry ) {
			if ( is_array( $entry ) && isset( $entry['slug'] ) ) {
				$names[ (string) $entry['slug'] ] = (string) ( $entry['name'] ?? $entry['slug'] );
			}
		}
		return $names;
	}

	/**
	 * Farbsets eines Designs (Einsteigermodus). „standard“ entspricht den Werkswerten.
	 * `colors` enthält nur die abweichenden Farben (Slug => Farbe), `swatches` vier Farben für
	 * die Kachel (Fläche, Markenfarbe, Akzent, Text).
	 *
	 * @param array<string,mixed> $data Manifest.
	 * @param string              $slug Design.
	 * @return array<int,array<string,mixed>>
	 */
	private static function color_sets( array $data, string $slug ): array {
		$palette = self::palette( $slug );
		$swatch  = static fn( array $colors ): array => array_map(
			static fn( string $role ): string => (string) ( $colors[ $role ] ?? $palette[ $role ] ?? '' ),
			array( 'base-alt', 'primary', 'accent', 'text' )
		);
		$sets    = array(
			array(
				'slug'        => 'standard',
				'label'       => __( 'Original colours', 'wir-mittendrin' ),
				'description' => __( 'The original colours of the design', 'wir-mittendrin' ),
				'colors'      => array(),
				'swatches'    => $swatch( array() ),
			),
		);
		foreach ( (array) ( $data['colorSets'] ?? array() ) as $id => $set ) {
			if ( ! is_array( $set ) ) {
				continue;
			}
			$colors = array_map( 'strval', (array) ( $set['colors'] ?? array() ) );
			$sets[] = array(
				'slug'        => (string) $id,
				'label'       => self::t( (string) ( $set['label'] ?? $id ) ),
				'description' => self::t( (string) ( $set['description'] ?? '' ) ),
				'colors'      => $colors,
				'swatches'    => $swatch( $colors ),
			);
		}
		return $sets;
	}

	/**
	 * Schriftpaare: die Schriften aller Designs (nur lokal mitgelieferte Dateien, ADR-010).
	 * Das Paar des Designs selbst steht als „standard“ vorn.
	 *
	 * @param string $slug Design.
	 * @return array<int,array<string,mixed>>
	 */
	private static function font_pairs( string $slug ): array {
		$pairs = array();
		foreach ( array_keys( DesignManager::designs() ) as $source ) {
			$manifest = Layout::manifest( $source );
			$factory  = DesignManager::factory_data( $source );
			$families = (array) ( $factory['settings']['typography']['fontFamilies'] ?? array() );
			$stacks   = array();
			foreach ( $families as $family ) {
				if ( is_array( $family ) && isset( $family['slug'], $family['fontFamily'] ) ) {
					$stacks[ (string) $family['slug'] ] = (string) $family['fontFamily'];
				}
			}
			$entry = array(
				'slug'        => $source === $slug ? 'standard' : $source,
				'source'      => $source,
				'label'       => self::t( (string) ( $manifest['fontPair']['label'] ?? $source ) ),
				'description' => self::t( (string) ( $manifest['fontPair']['description'] ?? '' ) ),
				'heading'     => $stacks['heading'] ?? '',
				'body'        => $stacks['body'] ?? '',
				'families'    => $families,
			);
			if ( $source === $slug ) {
				array_unshift( $pairs, $entry );
			} else {
				$pairs[] = $entry;
			}
		}//end foreach
		return $pairs;
	}
}
