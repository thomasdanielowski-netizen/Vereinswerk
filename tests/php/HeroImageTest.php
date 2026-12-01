<?php
/**
 * T-PERF-HERO-IMAGE (Phase 8-3): Das erste Cover-Bild der Seite lädt mit hoher Priorität und
 * nie verzögert; Cover-Bilder ohne `srcset` bekommen es aus der Mediathek. Ohne Banner bekommt
 * nur ein Bild im ersten Abschnitt des Seiteninhalts hohe Priorität (P-6, Freigabe 20).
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
	/**
	 * Seiteninhalt wie im Frontend ausgeben (Hauptabfrage, in der Schleife).
	 *
	 * @param string $content Blockmarkup.
	 */
	private function render_page( string $content ): string {
		$id = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => $content,
			)
		);
		$this->go_to( get_permalink( $id ) );
		$GLOBALS['wp_query']->the_post();
		( new ReflectionProperty( Media::class, 'hero_done' ) )->setValue( null, false );
		wp_high_priority_element_flag( true );
		wp_omit_loading_attr_threshold( true );
		wp_increase_content_media_count( - wp_increase_content_media_count( 0 ) );
		$html = apply_filters( 'the_content', get_the_content() );
		wp_reset_postdata();
		return $html;
	}

	/**
	 * Ein Abschnitt (Gruppe) mit Text und optional einem großen Bild.
	 *
	 * @param string $name  Bildname.
	 * @param bool   $image Mit Bild.
	 */
	private function section( string $name, bool $image = true ): string {
		$img = $image ? '<!-- wp:image --><figure class="wp-block-image"><img src="https://example.org/' . $name . '.jpg" alt="" width="1200" height="800"/></figure><!-- /wp:image -->' : '';
		return '<!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph --><p>Text ' . $name . '</p><!-- /wp:paragraph -->' . $img . '</div><!-- /wp:group -->';
	}

	/**
	 * Attribut fetchpriority des Bildes mit diesem Namen (null: nicht gesetzt).
	 *
	 * @param string $html HTML.
	 * @param string $name Bildname.
	 */
	private function priority( string $html, string $name ): ?string {
		$tags = new WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( 'IMG' ) ) {
			if ( str_contains( (string) $tags->get_attribute( 'src' ), '/' . $name . '.jpg' ) ) {
				$value = $tags->get_attribute( 'fetchpriority' );
				return null === $value ? null : (string) $value;
			}
		}
		$this->fail( "Bild {$name} fehlt" );
	}

	public function test_p6_image_in_first_section_keeps_high_priority(): void {
		$html = $this->render_page( $this->section( 'oben' ) . "\n\n" . $this->section( 'unten' ) );
		$this->assertSame( 'high', $this->priority( $html, 'oben' ), 'WordPress-Standard im ersten Abschnitt' );
		$this->assertNull( $this->priority( $html, 'unten' ) );
		$this->assertSame( 1, substr_count( $html, 'fetchpriority="high"' ) );
	}

	public function test_p6_no_high_priority_for_images_further_down(): void {
		$html = $this->render_page( $this->section( 'text', false ) . "\n\n" . $this->section( 'zwei' ) . "\n\n" . $this->section( 'drei' ) );
		$this->assertStringNotContainsString( 'fetchpriority="high"', $html, 'Text-Banner: kein Bild weiter unten vorgezogen (Klarheit-Startseite)' );
		$this->assertNull( $this->priority( $html, 'zwei' ) );
		$this->assertNull( $this->priority( $html, 'drei' ) );
		$this->assertStringNotContainsString( 'data-wm-later', $html, 'Markierung entfernt' );
	}

	public function test_p6_nested_image_in_first_section_counts_as_first(): void {
		$first = '<!-- wp:group --><div class="wp-block-group"><!-- wp:columns --><div class="wp-block-columns"><!-- wp:column --><div class="wp-block-column">' . $this->section( 'tief' ) . '</div><!-- /wp:column --></div><!-- /wp:columns --></div><!-- /wp:group -->';
		$html  = $this->render_page( $first . "\n\n" . $this->section( 'unten' ) );
		$this->assertSame( 'high', $this->priority( $html, 'tief' ) );
		$this->assertNull( $this->priority( $html, 'unten' ) );
	}

	public function test_p6_with_hero_only_the_banner_is_prioritised(): void {
		$hero = '<!-- wp:cover {"url":"https://example.org/banner.jpg","dimRatio":50} --><div class="wp-block-cover"><img class="wp-block-cover__image-background" alt="" src="https://example.org/banner.jpg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph --><p>Hallo</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->';
		$html = $this->render_page( $hero . "\n\n" . $this->section( 'unten' ) );
		$this->assertSame( 'high', $this->priority( $html, 'banner' ) );
		$this->assertSame( 1, substr_count( $html, 'fetchpriority="high"' ) );
	}

	public function test_p6_blocks_outside_the_page_content_stay_unchanged(): void {
		$html = do_blocks( $this->section( 'eins' ) . $this->section( 'zwei' ) );
		$this->assertStringNotContainsString( 'fetchpriority', $html, 'Template-Ebene (Kopf, Fuß) ohne Eingriff' );
	}
	public function test_p6_images_further_down_still_load_lazily(): void {
		$sections = array( $this->section( 'text', false ) );
		foreach ( range( 1, 6 ) as $n ) {
			$sections[] = $this->section( "bild{$n}" );
		}
		$html = $this->render_page( implode( "\n\n", $sections ) );
		$this->assertStringNotContainsString( 'fetchpriority="high"', $html );
		// WordPress lädt die ersten drei Bilder sofort, alle weiteren bei Bedarf (Befund CI-Lauf 46644345438).
		$this->assertSame( 3, preg_match_all( '/<img(?![^>]*loading="lazy")[^>]*>/', $html ) );
		$this->assertSame( 3, substr_count( $html, 'loading="lazy"' ) );
	}

	/**
	 * Seite mit einer Abfrage-Schleife über vier Beiträge mit Beitragsbild (Kartenliste).
	 */
	private function card_list_page(): string {
		foreach ( range( 1, 4 ) as $n ) {
			$post = self::factory()->post->create(
				array(
					'post_title' => "Karte {$n}",
					'post_date'  => "2026-11-0{$n} 10:00:00",
				)
			);
			set_post_thumbnail( $post, $this->attachment() );
		}
		return $this->render_page(
			$this->section( 'text', false ) . "\n\n" .
			'<!-- wp:query {"queryId":7,"query":{"perPage":4,"postType":"post","order":"asc","orderBy":"date","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template --><!-- wp:post-featured-image /--><!-- wp:post-title /--><!-- /wp:post-template --></div><!-- /wp:query -->'
		);
	}

	/**
	 * Beitragsbilder (img mit Klasse wp-post-image) mit loading und fetchpriority.
	 *
	 * @param string $html HTML.
	 * @return array<int, array{loading: ?string, priority: ?string}>
	 */
	private function card_images( string $html ): array {
		$found = array();
		$tags  = new WP_HTML_Tag_Processor( $html );
		while ( $tags->next_tag( 'IMG' ) ) {
			if ( str_contains( (string) $tags->get_attribute( 'class' ), 'wp-post-image' ) ) {
				$loading  = $tags->get_attribute( 'loading' );
				$priority = $tags->get_attribute( 'fetchpriority' );
				$found[]  = array(
					'loading'  => null === $loading ? null : (string) $loading,
					'priority' => null === $priority ? null : (string) $priority,
				);
			}
		}
		return $found;
	}

	public function test_card_lists_load_only_the_first_image_immediately(): void {
		$cards = $this->card_images( $this->card_list_page() );
		$this->assertCount( 4, $cards );
		$this->assertNotSame( 'lazy', $cards[0]['loading'], 'erstes Kartenbild sofort' );
		foreach ( array_slice( $cards, 1 ) as $i => $card ) {
			$this->assertSame( 'lazy', $card['loading'], 'Kartenbild ' . ( $i + 2 ) . ' bei Bedarf' );
			$this->assertNotSame( 'high', $card['priority'] );
		}
	}

	public function test_card_lists_counter_check_without_the_change(): void {
		remove_filter( 'render_block_core/post-featured-image', array( Media::class, 'later_card' ), 10 );
		try {
			$cards = $this->card_images( $this->card_list_page() );
		} finally {
			add_filter( 'render_block_core/post-featured-image', array( Media::class, 'later_card' ) );
		}
		$eager = array_filter( $cards, static fn( array $card ): bool => 'lazy' !== $card['loading'] );
		$this->assertGreaterThan( 1, count( $eager ), 'Gegenprobe: WordPress lädt ohne die Änderung mehrere Kartenbilder sofort' );
	}
}
