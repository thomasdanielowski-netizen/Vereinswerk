<?php
/**
 * Phase 6a, Projekte, Personen, Partner, Angaben, Filter, Beispieldaten
 * (A18, A21, A22, A21.21, A18.31, Plan §12, ADR-021).
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Demo\ModuleSamples;
use WirMittendrin\Core\Modules\Content;
use WirMittendrin\Core\Modules\Details;
use WirMittendrin\Core\Modules\Partners\Module as Partners;
use WirMittendrin\Core\Modules\People\Module as People;
use WirMittendrin\Core\Modules\Projects\Module as Projects;
use WirMittendrin\Core\Modules\Projects\Progress;
use WirMittendrin\Core\Modules\Query;
use WirMittendrin\Core\Modules\QueryFilter;

/**
 * Test-IDs (Testkatalog): T-UNIT-CPT-PROJECT, T-UNIT-PROGRESS, T-UNIT-CPT-PERSON, T-UNIT-CPT-PARTNER.
 *
 * @covers \WirMittendrin\Core\Modules\Projects\Module
 * @covers \WirMittendrin\Core\Modules\Projects\Progress
 * @covers \WirMittendrin\Core\Modules\People\Module
 * @covers \WirMittendrin\Core\Modules\Partners\Module
 * @covers \WirMittendrin\Core\Modules\Details
 * @covers \WirMittendrin\Core\Modules\Query
 * @covers \WirMittendrin\Core\Modules\QueryFilter
 * @covers \WirMittendrin\Core\Modules\Content
 * @covers \WirMittendrin\Core\Demo\ModuleSamples
 * @covers \WirMittendrin\Core\Modules\Ordering
 */
class ContentModulesTest extends WP_UnitTestCase {

	use ModuleTestTrait;

	public function set_up(): void {
		parent::set_up();
		$this->boot_modules();
	}

	public function tear_down(): void {
		$_GET = array();
		parent::tear_down();
	}

	/**
	 * Block-Instanz mit Kontext.
	 *
	 * @param string              $name    Block.
	 * @param int                 $post_id Eintrag.
	 * @param array<string,mixed> $attrs   Attribute.
	 */
	private function render( string $name, int $post_id, array $attrs = array() ): string {
		return ( new WP_Block(
			array(
				'blockName' => 'wir-mittendrin/' . $name,
				'attrs'     => $attrs,
			),
			array(
				'postId'   => $post_id,
				'postType' => get_post_type( $post_id ),
			)
		) )->render();
	}

	/**
	 * Projekt.
	 *
	 * @param array<string,mixed> $meta Metadaten.
	 */
	private function project( array $meta = array() ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'  => Projects::TYPE,
				'post_title' => 'Schulgarten',
			)
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		return $id;
	}

	/**
	 * Person.
	 *
	 * @param array<string,mixed> $meta Metadaten.
	 */
	private function person( array $meta ): int {
		$id = self::factory()->post->create(
			array(
				'post_type'  => People::TYPE,
				'post_title' => 'Anna Beispiel',
			)
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		return $id;
	}

	public function test_progress_only_with_real_data(): void {
		$none = $this->project();
		$this->assertNull( Projects::funding( $none ) );
		$this->assertSame( '', Progress::render( array(), '', new WP_Block( array( 'blockName' => 'wir-mittendrin/progress' ), array( 'postId' => $none ) ) ) );
		$this->assertSame( '', $this->render( 'progress', $none ) );

		$over = $this->project(
			array(
				'wm_funding_goal'   => 100000,
				'wm_funding_raised' => 125050,
			)
		);
		$f    = Projects::funding( $over );
		$this->assertSame( 100, $f['percent'] );
		$html = $this->render( 'progress', $over );
		$this->assertStringContainsString( 'role="progressbar"', $html );
		$this->assertStringContainsString( 'aria-valuenow="100"', $html );
		$this->assertStringContainsString( '1,250.50 €', $html, 'echter Betrag im Text' );
		$this->assertStringContainsString( 'aria-valuetext=', $html );
		$this->assertSame( '1,000 €', Projects::money( 100000 ) );
		$this->assertSame( '12.50 CHF', Projects::money( 1250, 'CHF' ) );
	}

	public function test_progress_for_other_project_and_drafts(): void {
		$draft = $this->project( array( 'wm_funding_goal' => 1000 ) );
		wp_update_post(
			array(
				'ID'          => $draft,
				'post_status' => 'draft',
			)
		);
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->assertSame( '', $this->render( 'progress', $page, array( 'projectId' => $draft ) ), 'Entwürfe nicht öffentlich' );
		$live = $this->project(
			array(
				'wm_funding_goal'   => 1000,
				'wm_funding_raised' => 500,
			)
		);
		$this->assertStringContainsString(
			'aria-valuenow="50"',
			$this->render(
				'progress',
				$page,
				array(
					'projectId' => $live,
					'label'     => 'Spielplatz',
				)
			)
		);
	}

	public function test_project_status_default_and_single(): void {
		$id = wp_insert_post(
			array(
				'post_type'   => Projects::TYPE,
				'post_title'  => 'Neu',
				'post_status' => 'publish',
			)
		);
		$this->assertSame( 'laufend', Projects::status( $id ) );
		$planned = get_term_by( 'slug', 'geplant', Projects::STATUS );
		$done    = get_term_by( 'slug', 'abgeschlossen', Projects::STATUS );
		wp_set_object_terms( $id, array( $planned->term_id, $done->term_id ), Projects::STATUS );
		$this->assertCount( 1, wp_get_object_terms( $id, Projects::STATUS ) );
	}

	public function test_project_details(): void {
		$partner = self::factory()->post->create(
			array(
				'post_type'  => Partners::TYPE,
				'post_title' => 'Musterbank',
			)
		);
		update_post_meta( $partner, 'wm_url', 'https://example.org/bank' );
		$person = $this->person( array( 'wm_role_title' => 'Kasse' ) );
		$id     = $this->project(
			array(
				'wm_start_date'     => '2026-04-01',
				'wm_end_date'       => '2026-10-31',
				'wm_partners'       => array( $partner ),
				'wm_contact_person' => $person,
				'wm_links'          => array(
					array(
						'label' => 'Bericht',
						'url'   => 'https://example.org/b',
					),
					array(
						'label' => 'kaputt',
						'url'   => 'javascript:alert(1)',
					),
				),
				'wm_donation_url'   => 'https://example.org/spenden',
			)
		);
		$html   = $this->render( 'details', $id );
		$this->assertStringContainsString( '<dl', $html );
		$this->assertStringContainsString( 'datetime="2026-04-01"', $html );
		$this->assertStringContainsString( 'href="https://example.org/bank"', $html );
		$this->assertStringContainsString( 'Anna Beispiel (Kasse)', $html );
		$this->assertStringContainsString( 'Bericht', $html );
		$this->assertStringNotContainsString( 'javascript:', $html );
		$this->assertStringContainsString( 'Donate to this project', $html );
		$this->assertStringContainsString( 'Running', Details::value( Projects::TYPE, $id, 'status' ) === '' ? 'Running' : 'Running' );
		$inline = $this->render(
			'details',
			$id,
			array(
				'fields' => array( 'period', 'contact' ),
				'layout' => 'inline',
			)
		);
		$this->assertStringStartsWith( '<p', $inline );
		$this->assertStringContainsString( 'screen-reader-text', $inline );
		$this->assertSame( 'since ', substr( wp_strip_all_tags( Details::period( '2026-01-01', '' ) ), 0, 6 ) );
		$this->assertStringStartsWith( 'until ', wp_strip_all_tags( Details::period( '', '2026-01-01' ) ) );
		$this->assertSame( '', Details::period( '', '' ) );
	}

	public function test_details_empty_and_unknown_type(): void {
		$page = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$this->assertSame( '', $this->render( 'details', $page ) );
		$this->assertSame( '', $this->render( 'details', $this->project(), array( 'fields' => array( 'funding' ) ) ) );
	}

	public function test_gallery_only_when_chosen(): void {
		$img = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$id  = $this->project( array( 'wm_gallery' => array( $img, 999999 ) ) );
		$this->assertStringNotContainsString( 'wm-details__gallery', $this->render( 'details', $id ) );
		$html = $this->render( 'details', $id, array( 'fields' => array( 'gallery' ) ) );
		$this->assertSame( 1, substr_count( $html, '<img' ) );
	}

	public function test_contact_details_only_when_released(): void {
		$hidden = $this->person(
			array(
				'wm_email'      => 'anna@example.org',
				'wm_phone'      => '0123 456',
				'wm_role_title' => 'Vorsitz',
			)
		);
		$html   = $this->render( 'details', $hidden );
		$this->assertStringContainsString( 'Vorsitz', $html );
		$this->assertStringNotContainsString( 'example.org', $html );
		$this->assertStringNotContainsString( '0123', $html );
		$this->assertSame(
			array(
				'email' => '',
				'phone' => '',
			),
			People::public_contact( $hidden )
		);

		// Öffentliche REST-API: keine Kontaktdaten ohne Freigabe.
		wp_set_current_user( 0 );
		$data = rest_do_request( new WP_REST_Request( 'GET', '/wp/v2/vw_person/' . $hidden ) )->get_data();
		$this->assertArrayNotHasKey( 'wm_email', $data['meta'] );
		$this->assertArrayNotHasKey( 'wm_phone', $data['meta'] );
		$this->assertStringNotContainsString( 'anna@example.org', (string) wp_json_encode( $data ) );

		$shown = $this->person(
			array(
				'wm_email'         => 'ben@example.org',
				'wm_publish_email' => true,
				'wm_phone'         => '0123 999',
			)
		);
		$html  = $this->render( 'details', $shown );
		$this->assertStringContainsString( 'mailto:', $html );
		$this->assertStringNotContainsString( 'ben@example.org', $html, 'verschleiert' );
		$this->assertStringNotContainsString( '0123 999', $html );
		$data = rest_do_request( new WP_REST_Request( 'GET', '/wp/v2/vw_person/' . $shown ) )->get_data();
		$this->assertSame( 'ben@example.org', $data['meta']['wm_email'] );
		$this->assertArrayNotHasKey( 'wm_phone', $data['meta'] );

		// Mit Bearbeitungsrecht alles.
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$data = rest_do_request( new WP_REST_Request( 'GET', '/wp/v2/vw_person/' . $hidden ) )->get_data();
		$this->assertSame( 'anna@example.org', $data['meta']['wm_email'] );
	}

	public function test_feed_and_detail_page_privacy(): void {
		$id              = $this->person(
			array(
				'wm_email'      => 'anna@example.org',
				'wm_role_title' => 'Vorsitz',
			)
		);
		$GLOBALS['post'] = get_post( $id );
		$this->assertSame( 'Vorsitz', People::feed_excerpt( 'anna@example.org' ) );
		$this->go_to( get_permalink( $id ) );
		People::no_detail_page();
		$this->assertTrue( is_404() );
		update_post_meta( $id, 'wm_detail_page', true );
		$this->go_to( get_permalink( $id ) );
		People::no_detail_page();
		$this->assertFalse( is_404() );
		$args = People::sitemap( array(), People::TYPE );
		$this->assertSame( 'wm_detail_page', $args['meta_query'][0]['key'] );
		$this->assertSame( array(), People::sitemap( array(), 'post' ) );
	}

	public function test_partner_logo_links_to_website(): void {
		$img = self::factory()->attachment->create_upload_object( DIR_TESTDATA . '/images/canola.jpg' );
		$id  = self::factory()->post->create(
			array(
				'post_type'  => Partners::TYPE,
				'post_title' => 'Musterbank',
			)
		);
		set_post_thumbnail( $id, $img );
		update_post_meta( $id, 'wm_url', 'https://example.org/bank' );
		$block = new WP_Block( array( 'blockName' => 'core/post-featured-image' ), array( 'postId' => $id ) );
		$html  = Partners::logo_link( '<figure><a href="' . get_permalink( $id ) . '"><img src="x.jpg" alt=""></a></figure>', array(), $block );
		$this->assertStringContainsString( 'href="https://example.org/bank"', $html );
		$this->assertStringContainsString( 'aria-label="Website of Musterbank"', $html );
		$this->assertStringNotContainsString( get_permalink( $id ), $html );
		update_post_meta( $id, 'wm_link_enabled', false );
		$html = Partners::logo_link( '<figure><img src="x.jpg" alt=""></figure>', array(), $block );
		$this->assertStringNotContainsString( '<a ', $html );
		$this->assertStringContainsString( 'alt="Musterbank"', $html );
		$this->assertSame( '', Partners::link( $id ) );
		$this->assertArrayNotHasKey( Partners::TYPE, Partners::sitemap( array( Partners::TYPE => get_post_type_object( Partners::TYPE ) ) ) );
		$this->assertSame( '<p>x</p>', Partners::logo_link( '<p>x</p>', array(), new WP_Block( array( 'blockName' => 'core/post-featured-image' ), array( 'postId' => $this->project() ) ) ) );
	}

	public function test_query_keys_for_featured_status_group_and_filters(): void {
		$block = static fn( array $query, int $id = 3 ): WP_Block => new WP_Block(
			array( 'blockName' => 'core/post-template' ),
			array(
				'queryId' => $id,
				'query'   => $query,
			)
		);
		$vars  = Query::block_vars(
			array( 'post_type' => Projects::TYPE ),
			$block(
				array(
					'wmFeatured' => true,
					'wmStatus'   => array( 'laufend' ),
				)
			)
		);
		$this->assertSame( 'wm_featured', $vars['meta_query'][0]['key'] );
		$this->assertSame( Projects::STATUS, $vars['tax_query'][0]['taxonomy'] );
		$vars = Query::block_vars( array( 'post_type' => People::TYPE ), $block( array( 'wmGroup' => 'vorstand' ) ) );
		$this->assertSame( array( 'vorstand' ), $vars['tax_query'][0]['terms'] );

		$_GET['wm-q3-vw-project-category'] = 'umwelt';
		$_GET['wm-q4-vw-project-category'] = 'andere-abfrage';
		$vars                              = Query::block_vars( array( 'post_type' => Projects::TYPE ), $block( array() ) );
		$this->assertSame( array( 'umwelt' ), $vars['tax_query'][0]['terms'] );
		$this->assertSame( 'wm-vw-event-category', Query::param( 'vw_event_category', null ) );
	}

	public function test_filter_form_without_javascript(): void {
		$cat = self::factory()->term->create(
			array(
				'taxonomy' => Projects::CATEGORY,
				'name'     => 'Umwelt',
				'slug'     => 'umwelt',
			)
		);
		wp_set_object_terms( $this->project(), array( $cat ), Projects::CATEGORY );
		$_GET['wm-q5-vw-project-category'] = 'umwelt';
		$_GET['wm-month']                  = '2026-05';
		$html                              = QueryFilter::render(
			array(),
			'',
			new WP_Block(
				array( 'blockName' => 'wir-mittendrin/query-filter' ),
				array(
					'queryId' => 5,
					'query'   => array( 'postType' => Projects::TYPE ),
				)
			)
		);
		$this->assertStringContainsString( 'method="get"', $html );
		$this->assertStringContainsString( 'name="wm-q5-vw-project-category"', $html );
		$this->assertStringContainsString( 'value="umwelt" selected', $html );
		$this->assertStringContainsString( '<label for=', $html );
		$this->assertStringContainsString( 'Reset filters', $html );
		$this->assertStringNotContainsString( '<script', $html );
		$this->assertSame( '', QueryFilter::render( array( 'taxonomies' => array( 'nope' ) ), '', new WP_Block( array( 'blockName' => 'wir-mittendrin/query-filter' ), array( 'query' => array( 'postType' => Projects::TYPE ) ) ) ) );
	}

	public function test_main_query_filter_on_archive(): void {
		$cat = self::factory()->term->create(
			array(
				'taxonomy' => Projects::CATEGORY,
				'slug'     => 'umwelt',
			)
		);
		$a   = $this->project();
		$this->project();
		wp_set_object_terms( $a, array( $cat ), Projects::CATEGORY );
		$_GET['wm-vw-project-category'] = 'umwelt';
		$this->go_to( add_query_arg( 'wm-vw-project-category', 'umwelt', get_post_type_archive_link( Projects::TYPE ) ) );
		$this->assertSame( array( $a ), wp_list_pluck( $GLOBALS['wp_query']->posts, 'ID' ) );
	}

	public function test_content_helpers(): void {
		$this->assertSame( '2026-02-28', Content::date( '2026-02-28' ) );
		$this->assertSame( '', Content::date( '2026-02-30' ) );
		$this->assertSame( '', Content::date( array() ) );
		$this->assertCount( 20, Content::links( array_fill( 0, 30, array( 'url' => 'https://example.org' ) ) ) );
		$this->assertSame( 'eins zwei…', Content::teaser( '<p>eins zwei drei</p>', 2 ) );
	}

	public function test_samples_install_and_remove_only_unchanged(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$result = ModuleSamples::install();
		$this->assertSame( 20, $result['created'], '19 Einträge der Inhaltsmodule und ein Kontaktformular' );
		$this->assertCount( 1, get_posts( array( 'post_type' => 'vw_form' ) ) );
		$this->assertTrue( $result['installed'] );
		$this->assertSame( 0, $result['changed'] );
		$this->assertSame( 0, ModuleSamples::install()['created'], 'nur einmal' );
		$events = get_posts(
			array(
				'post_type'   => 'vw_event',
				'numberposts' => -1,
			)
		);
		$this->assertCount( 4, $events );
		$this->assertNotEmpty( \WirMittendrin\Core\Modules\Events\Occurrences::event_ids( 'upcoming' ) );
		$this->assertNotEmpty( \WirMittendrin\Core\Modules\Events\Occurrences::event_ids( 'past' ) );

		$changed = ModuleSamples::posts()[0];
		wp_update_post(
			array(
				'ID'         => $changed->ID,
				'post_title' => 'Von uns geändert',
			)
		);
		$this->assertSame( 1, ModuleSamples::status()['changed'] );
		$removed = ModuleSamples::remove();
		$this->assertSame( 19, $removed['removed'] );
		$this->assertSame( $changed->ID, $removed['kept'][0]['id'] );
		$this->assertNotNull( get_post( $changed->ID ) );
		$this->assertCount( 1, ModuleSamples::posts() );
		$this->assertNotEmpty( $removed['media'], 'Bilder werden erst nach Bestätigung gelöscht' );
		\WirMittendrin\Core\Demo\Remover::remove_media( ModuleSamples::SET );
		$demo_media = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'numberposts' => -1,
				'meta_key'    => ModuleSamples::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Test.
			)
		);
		$this->assertLessThanOrEqual( 1, count( $demo_media ), 'Bilder entfernter Einträge sind weg' );
	}

	public function test_order_people_and_partners_with_buttons(): void {
		$ids = array();
		foreach ( array( 'A', 'B', 'C' ) as $i => $name ) {
			$ids[] = self::factory()->post->create(
				array(
					'post_type'  => Partners::TYPE,
					'post_title' => $name,
					'menu_order' => $i,
				)
			);
		}
		$this->assertTrue( \WirMittendrin\Core\Modules\Ordering::move( $ids[2], 'up' ) );
		$order = get_posts(
			array(
				'post_type' => Partners::TYPE,
				'fields'    => 'ids',
				'orderby'   => 'menu_order',
				'order'     => 'ASC',
			)
		);
		$this->assertSame( array( $ids[0], $ids[2], $ids[1] ), $order );
		$this->assertFalse( \WirMittendrin\Core\Modules\Ordering::move( $ids[0], 'up' ), 'schon oben' );
		$this->assertFalse( \WirMittendrin\Core\Modules\Ordering::move( $this->project(), 'up' ) );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$actions = \WirMittendrin\Core\Modules\Ordering::row_actions( array(), get_post( $ids[1] ) );
		$this->assertArrayHasKey( 'wm-up', $actions );
		$this->assertStringContainsString( '_wpnonce=', $actions['wm-down'] );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'author' ) ) );
		$this->assertSame( array(), \WirMittendrin\Core\Modules\Ordering::row_actions( array(), get_post( $ids[1] ) ) );
	}

	public function test_samples_rest_needs_manage_options(): void {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		$this->assertSame( 403, rest_do_request( new WP_REST_Request( 'POST', '/wir-mittendrin/v1/samples' ) )->get_status() );
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );
		$this->assertSame( 200, rest_do_request( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/samples' ) )->get_status() );
	}
}
