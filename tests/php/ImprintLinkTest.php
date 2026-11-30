<?php
/**
 * Impressum-Link im Fußbereich (A16.15, Korrektur 0.8.1): Bindung `imprint_link`, Feld
 * `imprint_page` in den Vereinsdaten, automatische Erkennung von /impressum/, alle
 * Fußbereich-Varianten, Cockpit.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Kernel\V1\Organization\Organization;
use WirMittendrin\Theme\Admin\Cockpit;
use WirMittendrin\Theme\Design\FooterElements;
use WirMittendrin\Theme\Design\Layout;

/**
 * @covers \WirMittendrin\Kernel\V1\Organization\Organization
 */
class ImprintLinkTest extends WP_UnitTestCase {

	/**
	 * Vereinsdaten veröffentlichen.
	 *
	 * @param array<string,mixed> $values Werte.
	 * @return array<string,mixed>|WP_Error Ergebnis des Speicherns.
	 */
	private function publish( array $values ) {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft( 'organization', array_merge( $store->effective( 'organization' ), $values ), $store->etag( 'organization' ) );
		if ( is_wp_error( $etag ) ) {
			return $etag;
		}
		$store->publish( 'organization', $etag );
		return $store->effective( 'organization' );
	}

	/**
	 * Seite anlegen.
	 *
	 * @param string $slug   Adresse.
	 * @param string $status Status.
	 */
	private function page( string $slug, string $status = 'publish' ): int {
		return self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_name'   => $slug,
				'post_title'  => ucfirst( $slug ),
				'post_status' => $status,
			)
		);
	}

	public function set_up(): void {
		parent::set_up();
		$this->publish( array( 'imprint_page' => 0 ) );
	}

	public function test_no_link_without_published_page(): void {
		$this->assertContains( 'imprint_link', Organization::DERIVED_KEYS );
		$this->assertNull( Organization::binding_value( array( 'key' => 'imprint_link' ) ) );
		$this->page( 'impressum', 'draft' );
		$this->assertNull( Organization::binding_value( array( 'key' => 'imprint_link' ) ), 'Entwurf zählt nicht' );
	}

	public function test_page_impressum_is_found_automatically(): void {
		$id   = $this->page( 'impressum' );
		$link = (string) Organization::binding_value( array( 'key' => 'imprint_link' ) );
		$this->assertStringContainsString( 'href="' . get_permalink( $id ) . '"', $link );
		$this->assertStringContainsString( '>Legal notice</a>', $link );
	}

	public function test_chosen_page_wins_and_invalid_ids_become_automatic(): void {
		$imprint = $this->page( 'impressum' );
		$chosen  = $this->page( 'rechtliches' );
		$values  = $this->publish( array( 'imprint_page' => $chosen ) );
		$this->assertSame( $chosen, $values['imprint_page'] );
		$this->assertSame( get_permalink( $chosen ), Organization::imprint_url() );

		// Speichern über die Verwaltung (REST) bereinigt: nur vorhandene Seiten, sonst automatisch.
		$post = self::factory()->post->create();
		$this->assertSame( 0, Organization::sanitize( array( 'imprint_page' => $post ), 'organization' )['imprint_page'], 'Nur Seiten' );
		$this->assertSame( 0, Organization::sanitize( array( 'imprint_page' => 999999 ), 'organization' )['imprint_page'], 'Nur vorhandene Seiten' );
		$this->assertSame( $chosen, Organization::sanitize( array( 'imprint_page' => (string) $chosen ), 'organization' )['imprint_page'] );
		// Auch ohne Bereinigung zählt nur eine veröffentlichte Seite.
		$this->publish( array( 'imprint_page' => $post ) );
		$this->assertSame( get_permalink( $imprint ), Organization::imprint_url() );

		// Gewählte Seite noch Entwurf: zurück zur automatischen Erkennung.
		$draft = $this->page( 'neu', 'draft' );
		$this->publish( array( 'imprint_page' => $draft ) );
		$this->assertSame( get_permalink( $imprint ), Organization::imprint_url() );
	}

	public function test_filter_can_point_elsewhere(): void {
		$filter = static fn(): string => 'https://example.org/impressum';
		add_filter( 'wir_mittendrin_imprint_url', $filter );
		$this->assertStringContainsString( 'href="https://example.org/impressum"', (string) Organization::binding_value( array( 'key' => 'imprint_link' ) ) );
		remove_filter( 'wir_mittendrin_imprint_url', $filter );
	}

	public function test_every_footer_variant_links_the_imprint(): void {
		$files = glob( get_template_directory() . '/patterns/footer-*.php' );
		$this->assertNotEmpty( $files );
		foreach ( $files as $file ) {
			if ( str_ends_with( $file, 'footer-auto.php' ) ) {
				continue;
			}
			$code = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
			$this->assertStringContainsString( "Layout::bound( 'imprint_link'", $code, basename( $file ) );
			$this->assertLessThan( strpos( $code, "'privacy_link'" ), strpos( $code, "'imprint_link'" ), basename( $file ) . ': Impressum vor Datenschutz' );
		}
		$css = (string) file_get_contents( get_template_directory() . '/assets/css/base.css' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- lokale Datei.
		$this->assertStringContainsString( '.vw-fh-legal .vw-site-footer :is(.vw-bound-privacy_link, .vw-bound-imprint_link)', $css, 'Schalter „Rechtliche Links“ blendet beide aus' );
	}

	public function test_extra_footer_row_goes_before_the_legal_row_not_into_it(): void {
		$store = Kernel::instance()->store;
		$etag  = $store->save_draft(
			'layout',
			array_merge(
				$store->effective( 'layout' ),
				array(
					'footer_show_donation' => true,
					'footer_donation_text' => 'Spenden hilft.',
				)
			),
			$store->etag( 'layout' )
		);
		$store->publish( 'layout', $etag );
		$footer = '<footer class="wp-block-template-part"><div class="vw-site-footer"><div class="wp-block-group vw-footer-legal is-layout-flex"><p>©</p>'
			. '<div class="wp-block-group vw-footer-legal-links is-layout-flex"><p class="vw-bound-imprint_link">I</p></div></div></div></footer>';
		$out    = FooterElements::render_footer( $footer, array( 'attrs' => array( 'slug' => 'footer' ) ) );
		$this->assertLessThan( strpos( $out, 'vw-footer-legal is-layout-flex' ), strpos( $out, 'vw-footer-extras' ) );
		$this->assertGreaterThan( strpos( $out, 'vw-footer-extras' ), strpos( $out, 'vw-footer-legal-links' ) );
		$this->assertNotEmpty( Layout::settings() );
	}

	public function test_cockpit_uses_the_same_detection(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$find = static function (): array {
			$method = new ReflectionMethod( Cockpit::class, 'check_imprint' );
			return $method->invoke( null );
		};
		$this->assertSame( 'todo', $find()['status'] );
		$chosen = $this->page( 'rechtliches' );
		$this->publish( array( 'imprint_page' => $chosen ) );
		$this->assertSame( 'ok', $find()['status'], 'gewählte Seite mit anderer Adresse zählt' );
	}
}
