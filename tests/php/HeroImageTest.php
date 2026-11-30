<?php
/**
 * T-PERF-HERO-IMAGE (Phase 8-3): Das erste Cover-Bild der Seite lädt mit hoher Priorität und
 * nie verzögert; Cover-Bilder ohne `srcset` bekommen es aus der Mediathek.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Theme\Design\Media;

/**
 * Banner und Cover-Bilder.
 */
class HeroImageTest extends WP_UnitTestCase {

	/**
	 * Anhang mit Zwischengrößen (nur Metadaten, ohne Dateien).
	 */
	private function attachment(): int {
		$id = self::factory()->attachment->create(
			array(
				'post_mime_type' => 'image/webp',
				'file'           => '2026/11/fest-2.webp',
			)
		);
		update_post_meta( $id, '_wp_attached_file', '2026/11/fest-2.webp' );
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => 1600,
				'height' => 1200,
				'file'   => '2026/11/fest-2.webp',
				'sizes'  => array(
					'medium'       => array(
						'file'      => 'fest-2-300x225.webp',
						'width'     => 300,
						'height'    => 225,
						'mime-type' => 'image/webp',
					),
					'medium_large' => array(
						'file'      => 'fest-2-768x576.webp',
						'width'     => 768,
						'height'    => 576,
						'mime-type' => 'image/webp',
					),
					'large'        => array(
						'file'      => 'fest-2-1024x768.webp',
						'width'     => 1024,
						'height'    => 768,
						'mime-type' => 'image/webp',
					),
				),
			)
		);
		return $id;
	}

	/**
	 * Cover-Markup wie aus einer Vorlage (nur Bildadresse, keine ID).
	 *
	 * @param string $url Bildadresse.
	 */
	private function cover( string $url ): string {
		return '<div class="wp-block-cover alignfull vw-hero"><img class="wp-block-cover__image-background" alt="" src="' . esc_url( $url ) . '" data-object-fit="cover" loading="lazy"/><div class="wp-block-cover__inner-container"><p>Hallo</p></div></div>';
	}

	public function test_first_cover_image_is_prioritised_and_gets_srcset(): void {
		$this->attachment();
		$url = wp_get_upload_dir()['baseurl'] . '/2026/11/fest-2-1024x768.webp';

		$reset = new ReflectionProperty( Media::class, 'hero_done' );
		$reset->setValue( null, false );

		$first = Media::cover( $this->cover( $url ) );
		$this->assertStringContainsString( 'fetchpriority="high"', $first );
		$this->assertStringNotContainsString( 'loading=', $first, 'nie verzögert' );
		$this->assertMatchesRegularExpression( '/srcset="[^"]*fest-2-768x576\.webp 768w/', $first );
		$this->assertStringContainsString( 'sizes="100vw"', $first );

		$second = Media::cover( $this->cover( $url ) );
		$this->assertStringNotContainsString( 'fetchpriority', $second, 'nur das erste Bild' );
		$this->assertStringContainsString( 'loading="lazy"', $second );
		$this->assertStringContainsString( 'srcset=', $second );
	}

	public function test_foreign_images_stay_unchanged(): void {
		$html = $this->cover( 'https://example.org/bild.jpg' );
		$out  = Media::cover( $html );
		$this->assertStringNotContainsString( 'srcset', $out );
		$this->assertSame( '<p>kein Cover</p>', Media::cover( '<p>kein Cover</p>' ) );
	}

	public function test_images_after_a_hero_are_lazy(): void {
		$reset = new ReflectionProperty( Media::class, 'hero_done' );
		$reset->setValue( null, false );
		wp_omit_loading_attr_threshold( true );
		$this->assertSame( 3, wp_omit_loading_attr_threshold(), 'ohne Banner: WordPress-Standard' );
		Media::cover( $this->cover( 'https://example.org/bild.jpg' ) );
		$this->assertSame( 0, wp_omit_loading_attr_threshold(), 'nach dem Banner: alles weitere bei Bedarf' );
		$this->assertFalse( wp_high_priority_element_flag(), 'hohe Priorität nur für das Banner' );
		$reset->setValue( null, false );
		wp_high_priority_element_flag( true );
		wp_omit_loading_attr_threshold( true );
	}
}
