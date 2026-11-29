<?php
/**
 * Datenschutz-Einbettungen, SEO-Basis und Integrationen (T-E2E-PRIVACY-EMBED serverseitig,
 * T-UNIT-SEO-DETECT, T-UNIT-SCHEMA-JSONLD, T-SEC-DEFAULTS).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Modules\Integrations;
use WirMittendrin\Core\Modules\Privacy\Embeds;
use WirMittendrin\Core\Modules\Seo\Seo;

/**
 * Einbettungen, SEO, Integrationen.
 */
class PrivacySeoTest extends WP_UnitTestCase {

	/**
	 * Ausgabe einer YouTube-Einbettung wie vom Core.
	 */
	private function youtube(): string {
		return '<figure class="wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube wp-embed-aspect-4-3 wp-has-aspect-ratio"><div class="wp-block-embed__wrapper">'
			. '<iframe title="Film" width="500" height="375" src="https://www.youtube.com/embed/abc123?feature=oembed" frameborder="0" allowfullscreen></iframe>'
			. '</div><figcaption class="wp-element-caption">Unser Film</figcaption></figure>';
	}

	public function tear_down(): void {
		delete_option( 'wir_mittendrin_settings_privacy' );
		delete_option( 'wir_mittendrin_settings_seo' );
		delete_option( 'wir_mittendrin_settings_organization' );
		parent::tear_down();
	}

	public function test_embed_is_replaced_by_local_placeholder(): void {
		$this->assertSame( 'two-click', Embeds::mode(), 'Standard: zwei Klicks' );
		$html   = Embeds::filter(
			$this->youtube(),
			array(
				'blockName' => 'core/embed',
				'attrs'     => array(
					'url'              => 'https://www.youtube.com/watch?v=abc123',
					'providerNameSlug' => 'youtube',
				),
			)
		);
		$before = (string) preg_replace( '#<template.*</template>#s', '', $html );
		$this->assertStringNotContainsString( '<iframe', $before, 'Vor dem Klick kein iframe' );
		$this->assertDoesNotMatchRegularExpression( '#(src|srcset|poster)="https?://[^"]*(youtube|ytimg)#', $before, 'Kein Bild vom Dienst' );
		$this->assertStringContainsString( 'Content from YouTube', $html );
		$this->assertStringContainsString( 'href="https://www.youtube.com/watch?v=abc123"', $html, 'Ohne JavaScript: Link zum Dienst' );
		$this->assertStringContainsString( '<button type="button" class="wp-element-button wm-embed__load" hidden', $html );
		$this->assertStringContainsString( '<template class="wm-embed__content"><iframe', $html );
		$this->assertStringContainsString( 'https://www.youtube-nocookie.com/embed/abc123', $html );
		$this->assertStringContainsString( 'aspect-ratio:4 / 3', $html );
		$this->assertStringContainsString( '<figcaption class="wp-element-caption">Unser Film</figcaption>', $html, 'Bildunterschrift bleibt' );
		$queue = ( fn() => $this->queue )->call( wp_script_modules() );
		$this->assertContains( 'wir-mittendrin/embed', $queue, 'Skript nur bei Platzhaltern' );
		$this->assertTrue( wp_style_is( 'wir-mittendrin-embed', 'enqueued' ) );
	}

	public function test_script_embeds_only_link_and_plain_urls_stay(): void {
		// phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedScript -- Testinhalt einer fremden Einbettung.
		$tweet = '<figure class="wp-block-embed is-provider-x"><div class="wp-block-embed__wrapper"><blockquote class="twitter-tweet"><a href="https://x.com/a/status/1">Beitrag</a></blockquote><script async src="https://platform.twitter.com/widgets.js"></script></div></figure>';
		$html  = Embeds::embed( $tweet, 'https://x.com/a/status/1', 'twitter' );
		$this->assertStringNotContainsString( '<script', $html );
		$this->assertStringNotContainsString( '<template', $html );
		$this->assertStringContainsString( 'Open on X', $html );
		$link = '<figure class="wp-block-embed"><div class="wp-block-embed__wrapper">https://example.org/x</div></figure>';
		$this->assertSame( $link, Embeds::embed( $link, 'https://example.org/x' ), 'Ohne Einbettung unverändert' );
		$this->assertSame( 'Vimeo', Embeds::service( 'https://player.vimeo.com/video/1' ) );
		$this->assertSame( 'Google Maps', Embeds::service( 'https://www.google.com/maps/embed?pb=1' ) );
		$this->assertSame( 'Peertube', Embeds::service( 'https://video.example/1', 'peertube' ) );
		$this->assertSame( 'video.example', Embeds::service( 'https://www.video.example/1' ) );
	}

	public function test_external_video_and_html_iframes(): void {
		$video = '<figure class="wp-block-video"><video controls src="https://cdn.example/film.mp4"></video></figure>';
		$html  = Embeds::filter( $video, array( 'blockName' => 'core/video' ) );
		$this->assertStringContainsString( '<template class="wm-embed__content"><video', $html );
		$own = '<figure class="wp-block-video"><video controls src="' . home_url( '/wp-content/uploads/film.mp4' ) . '"></video></figure>';
		$this->assertSame( $own, Embeds::filter( $own, array( 'blockName' => 'core/video' ) ), 'Eigene Videos bleiben' );
		$map  = '<p>Anfahrt</p><iframe src="https://www.openstreetmap.org/export/embed.html?bbox=1" width="400" height="300"></iframe>';
		$html = Embeds::filter( $map, array( 'blockName' => 'core/html' ) );
		$this->assertStringContainsString( 'Content from OpenStreetMap', $html );
		$this->assertStringContainsString( '<p>Anfahrt</p>', $html );
		$this->assertSame( '<p>x</p>', Embeds::filter( '<p>x</p>', array( 'blockName' => 'core/paragraph' ) ) );
	}

	public function test_modes_and_consent_plugin(): void {
		update_option( 'wir_mittendrin_settings_privacy', array( 'values' => array( 'embed_mode' => 'direct' ) ) );
		$this->assertSame( 'direct', Embeds::mode() );
		$this->assertSame(
			$this->youtube(),
			Embeds::filter(
				$this->youtube(),
				array(
					'blockName' => 'core/embed',
					'attrs'     => array( 'url' => 'https://youtu.be/abc123' ),
				)
			)
		);

		update_option( 'wir_mittendrin_settings_privacy', array( 'values' => array( 'embed_mode' => 'consent' ) ) );
		$this->assertSame( 'two-click', Embeds::effective_mode(), 'Ohne Einwilligungs-Plugin: zwei Klicks' );
		add_filter( 'wir_mittendrin_consent_plugin', static fn() => 'Complianz' );
		$this->assertSame( 'consent', Embeds::effective_mode() );
		$this->assertSame(
			$this->youtube(),
			Embeds::filter(
				$this->youtube(),
				array(
					'blockName' => 'core/embed',
					'attrs'     => array( 'url' => 'https://youtu.be/abc123' ),
				)
			),
			'Übergabe an das Plugin'
		);
		update_option( 'wir_mittendrin_settings_privacy', array( 'values' => array( 'embed_mode' => 'kaputt' ) ) );
		$this->assertSame( 'two-click', Embeds::mode() );
	}

	public function test_integrations_detection_and_polylang(): void {
		$this->assertSame(
			array(
				'seo'          => '',
				'consent'      => '',
				'cache'        => '',
				'multilingual' => '',
				'smtp'         => '',
			),
			Integrations::all()
		);
		add_filter( 'wir_mittendrin_seo_plugin', static fn() => 'Yoast SEO' );
		$this->assertSame( 'Yoast SEO', Integrations::seo_plugin() );
		$types = Integrations::polylang_post_types( array( 'post' => 'post' ), false );
		foreach ( array( 'vw_project', 'vw_event', 'vw_person', 'vw_partner', 'vw_form' ) as $type ) {
			$this->assertArrayHasKey( $type, $types );
		}
		$this->assertArrayNotHasKey( 'vw_submission', $types, 'Einsendungen nie übersetzbar' );
		$this->assertArrayHasKey( 'vw_project_category', Integrations::polylang_taxonomies( array(), true ) );
		$xml = simplexml_load_file( dirname( __DIR__, 2 ) . '/plugins/wir-mittendrin-core/wpml-config.xml' );
		$this->assertNotFalse( $xml );
		$this->assertStringContainsString( 'vw_submission', (string) $xml->asXML() );
	}

	public function test_seo_tags_without_and_with_seo_plugin(): void {
		update_option(
			'wir_mittendrin_settings_organization',
			array(
				'values' => array(
					'name'            => 'Förderverein <Test>',
					'description'     => 'Wir helfen Kindern im Viertel.',
					'email'           => 'info@example.org',
					'street'          => 'Lindenstraße 12',
					'postal_code'     => '12345',
					'city'            => 'Musterstadt',
					'social_facebook' => 'https://facebook.com/verein',
				),
			)
		);
		$post = self::factory()->post->create(
			array(
				'post_title'   => 'Sommerfest',
				'post_excerpt' => '',
				'post_content' => str_repeat( 'Ein schönes Fest für alle. ', 20 ),
			)
		);
		$this->go_to( get_permalink( $post ) );
		$this->assertTrue( Seo::active() );
		$tags = implode( "\n", Seo::tags() );
		$this->assertStringContainsString( '<meta name="description" content="Ein schönes Fest', $tags );
		$this->assertLessThanOrEqual( 160, mb_strlen( Seo::description() ) );
		$this->assertStringContainsString( '<meta property="og:type" content="article">', $tags );
		$this->assertStringContainsString( '<meta property="og:url" content="' . get_permalink( $post ) . '">', $tags );
		$data = Seo::structured_data();
		$this->assertSame( 'BlogPosting', $data[0]['@type'] );
		$this->assertSame( 'Sommerfest', $data[0]['headline'] );
		$this->assertSame( 'Förderverein <Test>', $data[0]['publisher']['name'] );
		$this->assertSame( 'BreadcrumbList', $data[1]['@type'] );

		update_post_meta( $post, Seo::META, 'Eigene Beschreibung' );
		$this->assertSame( 'Eigene Beschreibung', Seo::description() );
		ob_start();
		Seo::head();
		$head = (string) ob_get_clean();
		$this->assertStringContainsString( '"name":"Förderverein \u003CTest\u003E"', $head, 'JSON-LD mit JSON_HEX_TAG' );
		$this->assertStringNotContainsString( '<Test>', $head );

		add_filter( 'wir_mittendrin_seo_plugin', static fn() => 'Rank Math' );
		$this->assertFalse( Seo::active() );
		ob_start();
		Seo::head();
		$this->assertSame( '', ob_get_clean(), 'Mit SEO-Plugin keine eigenen Angaben' );
	}

	public function test_front_page_organization_and_switch(): void {
		update_option(
			'wir_mittendrin_settings_organization',
			array(
				'values' => array(
					'name'             => 'Verein',
					'description'      => 'Kurz und gut.',
					'email'            => 'info@example.org',
					'city'             => 'Musterstadt',
					'social_instagram' => 'https://instagram.com/verein',
					'social_youtube'   => 'http://unsicher.example',
				),
			)
		);
		$this->go_to( home_url( '/' ) );
		$this->assertSame( 'Kurz und gut.', Seo::description() );
		$this->assertStringContainsString( '<link rel="canonical" href="' . home_url( '/' ) . '">', implode( "\n", Seo::tags() ) );
		$org = Seo::organization_schema();
		$this->assertSame( 'Organization', $org['@type'] );
		$this->assertSame( array( 'https://instagram.com/verein' ), $org['sameAs'] );
		$this->assertSame( 'Musterstadt', $org['address']['addressLocality'] );
		$this->assertSame( array(), Seo::breadcrumbs() );

		$parent = self::factory()->post->create(
			array(
				'post_type'  => 'page',
				'post_title' => 'Über uns',
			)
		);
		$child  = self::factory()->post->create(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Vorstand',
				'post_parent' => $parent,
			)
		);
		$this->go_to( get_permalink( $child ) );
		$this->assertSame( array( 'Home', 'Über uns', 'Vorstand' ), array_column( Seo::breadcrumbs(), 0 ) );

		update_option( 'wir_mittendrin_settings_seo', array( 'values' => array( 'enabled' => false ) ) );
		$this->assertFalse( Seo::active(), 'Abschaltbar' );
	}

	public function test_meta_description_field_is_registered(): void {
		Seo::register_meta();
		$this->assertTrue( registered_meta_key_exists( 'post', Seo::META, 'post' ) );
		$this->assertTrue( registered_meta_key_exists( 'post', Seo::META, 'page' ) );
		$post = self::factory()->post->create();
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'subscriber' ) ) );
		$this->assertFalse( current_user_can( 'edit_post_meta', $post, Seo::META ) );
	}
}
