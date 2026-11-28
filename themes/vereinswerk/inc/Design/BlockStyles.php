<?php
/**
 * Block-Styles der Komponentenbibliothek (Phase 3, ADR-025).
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme\Design;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert die gemeinsamen Block-Styles für Core-Blöcke.
 *
 * Alle Designs nutzen dieselben Style-Namen; das Aussehen kommt aus Design-Tokens
 * (`settings.custom`) oder aus `styles.blocks.<block>.variations.<name>` eines Designs.
 * Was theme.json nicht abbilden kann (::marker, Masken, Spalten), steht in
 * `assets/css/blocks/<block>.css` und wird nur geladen, wenn der Block auf der Seite vorkommt.
 */
final class BlockStyles {

	/**
	 * Hooks registrieren.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_styles' ) );
	}

	/**
	 * Definition aller Block-Styles.
	 *
	 * @return array<string, array<int, array{name: string, label: string, style_data?: array<string,mixed>}>>
	 */
	public static function definitions(): array {
		return array(
			'core/button'    => array(
				array(
					'name'       => 'text',
					'label'      => __( 'Text', 'vereinswerk' ),
					'style_data' => array(
						'color'      => array(
							'background' => 'transparent',
							'text'       => 'var(--vw-link-color, var(--wp--preset--color--link))',
						),
						'border'     => array( 'color' => 'transparent' ),
						'spacing'    => array(
							'padding' => array(
								'left'  => '0',
								'right' => '0',
							),
						),
						'typography' => array( 'textDecoration' => 'underline' ),
					),
				),
			),
			'core/image'     => array(
				array(
					'name'       => 'abgerundet',
					'label'      => __( 'Rounded corners', 'vereinswerk' ),
					'style_data' => array( 'border' => array( 'radius' => 'var(--wp--custom--radius--large)' ) ),
				),
				array(
					'name'       => 'versetzter-schatten',
					'label'      => __( 'Offset shadow', 'vereinswerk' ),
					'style_data' => array(
						'border' => array( 'radius' => 'var(--wp--custom--image--radius)' ),
						'shadow' => 'var(--wp--preset--shadow--offset)',
					),
				),
				array(
					'name'       => 'randlos',
					'label'      => __( 'Square edges', 'vereinswerk' ),
					'style_data' => array( 'border' => array( 'radius' => '0' ) ),
				),
			),
			'core/list'      => array(
				array(
					'name'  => 'punkte-marke',
					'label' => __( 'Brand bullets', 'vereinswerk' ),
				),
			),
			'core/paragraph' => array(
				array(
					'name'  => 'zwei-spalten',
					'label' => __( 'Two columns', 'vereinswerk' ),
				),
				array(
					'name'       => 'grosser-text',
					'label'      => __( 'Large text', 'vereinswerk' ),
					'style_data' => array(
						'typography' => array(
							'fontSize'   => 'var(--wp--preset--font-size--large)',
							'lineHeight' => '1.45',
						),
					),
				),
				array(
					'name'  => 'markenwort',
					'label' => __( 'Brand word', 'vereinswerk' ),
				),
			),
			'core/heading'   => array(
				array(
					'name'  => 'markenwort',
					'label' => __( 'Brand word', 'vereinswerk' ),
				),
			),
			'core/separator' => array(
				array(
					'name'  => 'welle',
					'label' => __( 'Wave', 'vereinswerk' ),
				),
			),
			'core/group'     => array(
				array(
					'name'  => 'welle-unten',
					'label' => __( 'Wave at the bottom', 'vereinswerk' ),
				),
			),
			'core/cover'     => array(
				array(
					'name'  => 'welle-unten',
					'label' => __( 'Wave at the bottom', 'vereinswerk' ),
				),
			),
		);
	}

	/**
	 * Block-Styles registrieren.
	 */
	public static function register_styles(): void {
		foreach ( self::definitions() as $block => $styles ) {
			foreach ( $styles as $style ) {
				register_block_style( $block, $style );
			}
		}
	}
}
