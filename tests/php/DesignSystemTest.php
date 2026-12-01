<?php
/**
 * Design-System (Phase 3, ADR-025): Block-Styles, Section Styles, Kopf-/Fußbereich-Varianten,
 * Design-Optionen, Template Parts in Snapshots, leere Vereinsdaten-Bindungen.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\BlockStyles;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\Layout;

/**
 * Test-IDs (Testkatalog): T-UNIT-DESIGN-SNAPSHOT.
 *
 * @covers \WirMittendrin\Theme\Design\Layout
 * @covers \WirMittendrin\Theme\Design\BlockStyles
 * @covers \WirMittendrin\Theme\Design\DesignManager
 */
class DesignSystemTest extends WP_UnitTestCase {

	public function set_up(): void {
		parent::set_up();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		delete_option( DesignManager::OPTION );
		delete_option( 'wir_mittendrin_settings_layout' );
		$this->publish( 'layout', array() );
		$this->publish( 'organization', array() );
		DesignManager::reset( DesignManager::DEFAULT );
		wp_clean_theme_json_cache();
	}

	/**
	 * Werte eines Einstellungsbereichs veröffentlichen.
	 *
	 * @param string              $section Bereich.
	 * @param array<string,mixed> $values  Werte.
	 */
	private function publish( string $section, array $values ): void {
		$store  = Kernel::instance()->store;
		$values = array_merge( Kernel::instance()->registry->defaults( $section ), $values );
		$etag   = $store->save_draft( $section, $values, $store->etag( $section ) );
		$store->publish( $section, $etag );
	}

	public function test_block_styles_are_registered_for_all_designs(): void {
		$registry = WP_Block_Styles_Registry::get_instance();
		foreach ( BlockStyles::definitions() as $block => $styles ) {
			foreach ( $styles as $style ) {
				$this->assertTrue( $registry->is_registered( $block, $style['name'] ), "{$block}: {$style['name']}" );
			}
		}
	}

	public function test_section_styles_are_registered_from_partials(): void {
		$registry = WP_Block_Styles_Registry::get_instance();
		wp_get_global_stylesheet(); // Registriert die Teil-Variationen aus styles/sections.
		$expected = array( 'abschnitt-hell', 'abschnitt-alternativ', 'abschnitt-dunkel', 'abschnitt-akzent', 'karte', 'karte-rahmen', 'karte-schatten', 'karte-flaeche', 'hinweis-info', 'hinweis-warnung', 'hinweis-erfolg' );
		foreach ( $expected as $slug ) {
			$this->assertTrue( $registry->is_registered( 'core/group', $slug ), $slug );
		}
	}

	public function test_every_design_has_a_manifest_and_valid_variants(): void {
		foreach ( array_keys( DesignManager::designs() ) as $slug ) {
			$manifest = Layout::manifest( $slug );
			$this->assertContains( $manifest['header'] ?? '', Layout::HEADERS, $slug );
			$this->assertContains( $manifest['footer'] ?? '', Layout::FOOTERS, $slug );
		}
	}

	public function test_header_and_footer_follow_the_design_and_the_setting(): void {
		$this->assertTrue( DesignManager::switch_to( 'tradition' ) );
		$this->assertSame( 'klassisch', Layout::header_variant() );
		$this->assertStringContainsString( 'vw-header--klassisch', Layout::variant_markup( 'header' ) );
		$this->assertStringContainsString( 'vw-footer--klassisch', Layout::variant_markup( 'footer' ) );

		$this->publish( 'layout', array( 'header_variant' => 'zentriert' ) );
		$this->assertSame( 'zentriert', Layout::header_variant() );

		// Gespeichert pro Design: Wechsel weg und zurück stellt die Wahl wieder her.
		$this->assertTrue( DesignManager::switch_to( 'klarheit' ) );
		$this->assertSame( 'zweizeilig', Layout::header_variant(), 'Klarheit nutzt seinen eigenen Standard.' );
		$this->assertTrue( DesignManager::switch_to( 'tradition' ) );
		$this->assertSame( 'zentriert', Layout::header_variant(), 'Die Wahl für Tradition wurde wiederhergestellt.' );
	}

	public function test_header_button_is_kept_across_designs_and_only_shown_with_target(): void {
		$this->assertSame( '', Layout::header_button() );
		$this->publish(
			'layout',
			array(
				'header_button_label' => 'Spenden',
				'header_button_url'   => '/spenden/',
			)
		);
		$this->assertStringContainsString( 'href="/spenden/"', Layout::header_button() );
		$this->assertTrue( DesignManager::switch_to( 'lebensfreude' ) );
		$this->assertStringContainsString( '>Spenden<', Layout::header_button(), 'Der Button ist Inhalt und wechselt mit.' );
	}

	public function test_design_option_overlays_palette_by_slug(): void {
		$this->assertTrue( DesignManager::switch_to( 'tradition' ) );
		$palette = static fn(): array => array_map( 'strtoupper', wp_list_pluck( wp_get_global_settings( array( 'color', 'palette', 'theme' ) ), 'color', 'slug' ) );
		$this->assertSame( '#B9520A', $palette()['footer-bg'], 'Standard A3.' );
		$this->publish( 'layout', array( 'design_options' => array( 'originalfarbe' ) ) );
		wp_clean_theme_json_cache();
		$colors = $palette();
		$this->assertSame( '#EA670C', $colors['footer-bg'], 'Option „Originalfarbe“.' );
		$this->assertCount( 22, $colors, 'Die übrigen Farben bleiben erhalten.' );

		// Unbekannte Optionen werden ignoriert.
		$this->publish( 'layout', array( 'design_options' => array( 'gibt-es-nicht' ) ) );
		wp_clean_theme_json_cache();
		$this->assertSame( '#B9520A', $palette()['footer-bg'] );
	}

	public function test_customised_template_parts_are_stored_per_design(): void {
		$part = self::factory()->post->create(
			array(
				'post_type'    => 'wp_template_part',
				'post_name'    => 'header',
				'post_title'   => 'Header',
				'post_status'  => 'publish',
				'post_content' => '<!-- wp:paragraph --><p>Eigener Kopfbereich</p><!-- /wp:paragraph -->',
			)
		);
		wp_set_post_terms( $part, array( get_stylesheet() ), 'wp_theme' );
		wp_set_post_terms( $part, array( 'header' ), 'wp_template_part_area' );
		$this->assertCount( 1, DesignManager::custom_parts() );

		$this->assertTrue( DesignManager::switch_to( 'klarheit' ) );
		$this->assertSame( array(), DesignManager::custom_parts(), 'Im neuen Design gilt die Theme-Datei.' );

		$this->assertTrue( DesignManager::switch_to( DesignManager::DEFAULT ) );
		$parts = DesignManager::custom_parts();
		$this->assertCount( 1, $parts );
		$this->assertSame( 'header', $parts[0]['slug'] );
		$this->assertStringContainsString( 'Eigener Kopfbereich', $parts[0]['content'], 'Die Anpassung wurde wiederhergestellt.' );
		$this->assertStringContainsString( 'Eigener Kopfbereich', (string) get_block_template( get_stylesheet() . '//header', 'wp_template_part' )->content );
	}

	public function test_reset_reverts_customised_template_parts(): void {
		$part = self::factory()->post->create(
			array(
				'post_type'    => 'wp_template_part',
				'post_name'    => 'footer',
				'post_status'  => 'publish',
				'post_content' => '<!-- wp:paragraph --><p>Eigener Fuß</p><!-- /wp:paragraph -->',
			)
		);
		wp_set_post_terms( $part, array( get_stylesheet() ), 'wp_theme' );
		wp_set_post_terms( $part, array( 'footer' ), 'wp_template_part_area' );
		$this->assertTrue( DesignManager::reset( DesignManager::DEFAULT ) );
		$this->assertSame( array(), DesignManager::custom_parts() );
	}

	public function test_empty_organization_bindings_render_nothing(): void {
		$markup = Layout::bound( 'phone' );
		$this->assertSame( '', trim( do_blocks( $markup ) ), 'Leere Bindung: kein leerer Absatz.' );

		$this->publish(
			'organization',
			array(
				'name'        => 'Testverein',
				'phone'       => '01234 5678',
				'email'       => 'info@example.org',
				'postal_code' => '12345',
				'city'        => 'Musterstadt',
				'iban'        => 'DE02120300000000202051',
			)
		);
		$this->assertStringContainsString( '01234 5678', do_blocks( Layout::bound( 'phone' ) ) );
		$this->assertStringContainsString( 'href="tel:012345678"', do_blocks( Layout::bound( 'phone_link' ) ) );
		$this->assertStringContainsString( 'href="mailto:', do_blocks( Layout::bound( 'email_link' ) ) );
		$this->assertStringContainsString( '12345 Musterstadt', do_blocks( Layout::bound( 'postal_city' ) ) );
		$this->assertStringContainsString( 'IBAN DE02 1203 0000 0000 2020 51', do_blocks( Layout::bound( 'iban_line' ) ) );
		$this->assertStringContainsString( '© ' . wp_date( 'Y' ) . ' Testverein', do_blocks( Layout::bound( 'copyright' ) ) );
		$this->assertSame( '', trim( do_blocks( Layout::bound( 'bic_line' ) ) ) );
	}

	public function test_merge_design_data_merges_presets_by_slug(): void {
		$merged = DesignManager::merge_design_data(
			array(
				'settings' => array(
					'color'  => array(
						'palette' => array(
							array(
								'slug'  => 'a',
								'color' => '#000',
							),
							array(
								'slug'  => 'b',
								'color' => '#111',
							),
						),
					),
					'custom' => array( 'x' => array( 'y' => '1' ) ),
				),
			),
			array(
				'settings' => array(
					'color'  => array(
						'palette' => array(
							array(
								'slug'  => 'b',
								'color' => '#fff',
							),
						),
					),
					'custom' => array( 'x' => array( 'z' => '2' ) ),
				),
			)
		);
		$this->assertSame(
			array(
				'a' => '#000',
				'b' => '#fff',
			),
			wp_list_pluck( $merged['settings']['color']['palette'], 'color', 'slug' )
		);
		$this->assertSame(
			array(
				'y' => '1',
				'z' => '2',
			),
			$merged['settings']['custom']['x']
		);
	}

	public function test_body_class_marks_hero_pages(): void {
		$page = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => '<!-- wp:cover {"align":"full","className":"vw-hero"} --><div class="wp-block-cover alignfull vw-hero"><div class="wp-block-cover__inner-container"></div></div><!-- /wp:cover -->',
			)
		);
		$this->go_to( get_permalink( $page ) );
		$this->assertContains( 'vw-has-hero', Layout::body_class( array() ) );
	}
}
