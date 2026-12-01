<?php
/**
 * Demo-Webseiten: Import, Fingerabdruck, Verwendungsprüfung, Entfernen in Schritten,
 * Übernehmen, Rechte (T-UNIT-DEMO-FINGERPRINT, T-UNIT-DEMO-USAGE, ADR-021, Q2.01–06,
 * A37.19–21). P-5 (Freigabe 20): geringere Bildqualität nur beim Demo-Import.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Demo\DemoSets;
use WirMittendrin\Core\Demo\Fingerprint;
use WirMittendrin\Core\Demo\Importer;
use WirMittendrin\Core\Demo\Remover;
use WirMittendrin\Core\Demo\UsageCheck;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\DesignManager;

/**
 * @covers \WirMittendrin\Core\Demo\Importer
 * @covers \WirMittendrin\Core\Demo\Remover
 * @covers \WirMittendrin\Core\Demo\UsageCheck
 * @covers \WirMittendrin\Core\Demo\Fingerprint
 * @covers \WirMittendrin\Core\Demo\DemoSets
 * @covers \WirMittendrin\Core\Demo\DemoRest
 */
class DemoTest extends WP_Test_REST_TestCase {

	private const SET = 'demo-test';

	private int $admin;

	public static function dirs( array $dirs ): array {
		$dirs[ self::SET ] = dirname( __DIR__ ) . '/fixtures/demo-test';
		return $dirs;
	}

	public function set_up(): void {
		parent::set_up();
		add_filter( 'wir_mittendrin_demo_set_dirs', array( self::class, 'dirs' ) );
		$this->admin = self::factory()->user->create( array( 'role' => 'administrator' ) );
		wp_set_current_user( $this->admin );
		DesignManager::switch_to( 'gemeinschaft' );
		do_action( 'rest_api_init' );
	}

	public function tear_down(): void {
		remove_filter( 'wir_mittendrin_demo_set_dirs', array( self::class, 'dirs' ) );
		DemoSets::save_state( self::SET, null );
		parent::tear_down();
	}

	private function import(): array {
		$result = Importer::run( self::SET );
		$this->assertIsArray( $result, is_wp_error( $result ) ? $result->get_error_message() : '' );
		return $result;
	}

	private function page( string $slug ): ?WP_Post {
		return get_page_by_path( $slug, OBJECT, 'page' );
	}

	public function test_import_creates_marked_content_with_resolved_links(): void {
		$own_front = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_option( 'show_on_front', 'posts' );
		$this->publish( 'organization', array( 'phone' => '0123' ) );

		$result = $this->import();
		$this->assertSame( 3, $result['pages'] );
		$this->assertSame( 2, $result['media'] );
		$this->assertSame( 3, $result['entries'] );

		$start = $this->page( 'demo-start' );
		$this->assertSame( self::SET, get_post_meta( $start->ID, Fingerprint::META, true ) );
		$this->assertTrue( Fingerprint::unchanged( $start ) );
		$this->assertStringNotContainsString( '{{', $start->post_content );
		// Banner ohne Bild-ID: beim Import mit dem Anhang verknüpft (srcset, Laden nach Bedarf, Phase 8-3).
		$cover = array_values( array_filter( parse_blocks( $start->post_content ), static fn( $b ) => 'core/cover' === $b['blockName'] ) )[0] ?? array();
		$this->assertGreaterThan( 0, (int) ( $cover['attrs']['id'] ?? 0 ), 'Cover mit Anhang' );
		$this->assertStringContainsString( 'wp-image-' . $cover['attrs']['id'], (string) $cover['innerHTML'] );
		$this->assertStringContainsString( 'href="' . get_permalink( $this->page( 'demo-ueber-uns' ) ) . '"', $start->post_content, 'Link auf eine später angelegte Seite' );
		$this->assertSame( 'page', get_option( 'show_on_front' ) );
		$this->assertSame( $start->ID, (int) get_option( 'page_on_front' ) );
		$this->assertSame( 'klarheit', DesignManager::active() );

		$project = get_posts(
			array(
				'post_type' => 'vw_project',
				'title'     => 'Gemeinschaftsgarten',
			)
		)[0];
		$anna    = get_posts(
			array(
				'post_type' => 'vw_person',
				'title'     => 'Anna Demo',
			)
		)[0];
		$this->assertSame( $anna->ID, (int) get_post_meta( $project->ID, 'wm_contact_person', true ), '@key wird aufgelöst' );
		$this->assertMatchesRegularExpression( '/^\d{4}-\d{2}-\d{2}$/', (string) get_post_meta( $project->ID, 'wm_start_date', true ) );
		$this->assertNotEmpty( \WirMittendrin\Core\Modules\Events\Occurrences::event_ids( 'upcoming' ) );

		$org = Kernel::instance()->store->published( 'organization' );
		$this->assertSame( 'Testverein Demo e. V.', $org['name'], 'leerer Name wird gefüllt' );
		$this->assertSame( '0123', $org['phone'], 'eigene Werte bleiben' );
		$this->assertGreaterThan( 0, $org['logo_dark'], 'freies Verweisfeld zeigt auf das Demo-Bild' );

		$this->assertSame( 'wir_mittendrin_demo_installed', Importer::run( self::SET )->get_error_code(), 'nur einmal' );
		$this->assertArrayHasKey( 'wir_mittendrin_demo', apply_filters( 'display_post_states', array(), $start ), 'Kennzeichnung „Beispiel“ in der Liste (A37.19)' );
		$this->assertNotNull( get_post( $own_front ) );
	}

	public function test_p5_lower_image_quality_only_during_demo_import(): void {
		$seen    = array();
		$capture = static function ( $metadata ) use ( &$seen ) {
			$seen[] = apply_filters( 'wp_editor_set_quality', 86, 'image/webp' );
			return $metadata;
		};
		add_filter( 'wp_generate_attachment_metadata', $capture );
		$this->import();
		remove_filter( 'wp_generate_attachment_metadata', $capture );

		$this->assertNotEmpty( $seen, 'Demo-Bilder werden verarbeitet' );
		$this->assertSame( array( Importer::IMAGE_QUALITY ), array_values( array_unique( $seen ) ), 'Zwischengrößen der Demo-Bilder mit geringerer Qualität (P-5)' );
		$this->assertGreaterThanOrEqual( 60, Importer::IMAGE_QUALITY );
		$this->assertLessThanOrEqual( 75, Importer::IMAGE_QUALITY );
		$this->assertSame( 86, apply_filters( 'wp_editor_set_quality', 86, 'image/webp' ), 'eigene Uploads danach unverändert' );
		$this->assertFalse( has_filter( 'wp_editor_set_quality', array( Importer::class, 'image_quality' ) ) );
	}

	public function test_existing_pages_and_choices_are_never_overwritten(): void {
		$own   = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_name'    => 'demo-ueber-uns',
				'post_title'   => 'Unsere eigene Seite',
				'post_content' => 'Eigen',
			)
		);
		$front = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front );

		$result = $this->import();
		$this->assertSame( 2, $result['pages'] );
		$this->assertNotEmpty( $result['notes'] );
		$this->assertSame( 'Eigen', get_post( $own )->post_content );
		$this->assertSame( '', get_post_meta( $own, Fingerprint::META, true ) );
		$this->assertSame( $front, (int) get_option( 'page_on_front' ), 'gewählte Startseite bleibt' );
		$this->assertStringContainsString( get_permalink( $own ), $this->page( 'demo-start' )->post_content, 'Link zeigt auf die vorhandene Seite' );
	}

	public function test_fingerprint_detects_changes_and_old_hashes_are_accepted(): void {
		$this->import();
		$page = $this->page( 'demo-kontakt' );
		$this->assertTrue( Fingerprint::unchanged( $page ) );
		wp_update_post(
			array(
				'ID'           => $page->ID,
				'post_content' => 'Geändert',
			)
		);
		$this->assertFalse( Fingerprint::unchanged( get_post( $page->ID ) ) );

		// Fingerabdruck aus 0.7/0.8 (ohne Änderungszeit) gilt weiter.
		$legacy = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$post   = get_post( $legacy );
		$terms  = array();
		update_post_meta(
			$legacy,
			Fingerprint::HASH,
			md5( (string) wp_json_encode( array( $post->post_title, $post->post_content, $post->post_excerpt, $post->post_status, 0, 0, array(), $terms ) ) )
		);
		$this->assertTrue( Fingerprint::unchanged( get_post( $legacy ) ) );

		$media = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'meta_key'    => Fingerprint::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Test.
				'meta_value'  => self::SET, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Test.
			)
		)[0];
		$this->assertTrue( Fingerprint::unchanged( $media ) );
		update_post_meta( $media->ID, '_wp_attachment_image_alt', 'Neuer Alternativtext' );
		$this->assertFalse( Fingerprint::unchanged( $media ), 'geänderter Alternativtext zählt' );
	}

	public function test_usage_check_finds_every_kind_of_reference(): void {
		$target = self::factory()->post->create( array( 'post_type' => 'page' ) );
		$image  = self::factory()->attachment->create_object(
			array(
				'file'           => 'bild.jpg',
				'post_mime_type' => 'image/jpeg',
			)
		);
		$find   = static fn( int $id ): array => UsageCheck::find( array( $id ), array() )[ $id ] ?? array();

		$this->assertSame( array(), $find( $target ) );
		$block = self::factory()->post->create( array( 'post_content' => '<!-- wp:block {"ref":' . $target . '} /-->' ) );
		$this->assertCount( 1, $find( $target ), 'Blockverweis (ref)' );
		wp_delete_post( $block, true );

		$nav = self::factory()->post->create(
			array(
				'post_type'    => 'wp_navigation',
				'post_content' => '<!-- wp:navigation-link {"id":' . $target . ',"kind":"post-type"} /-->',
			)
		);
		$this->assertCount( 1, $find( $target ), 'Menü (id)' );
		wp_delete_post( $nav, true );

		$gallery = self::factory()->post->create( array( 'post_content' => '<!-- wp:gallery {"ids":[1,' . $image . ',3]} /-->' ) );
		$this->assertCount( 1, $find( $image ), 'Galerie (ids)' );
		wp_delete_post( $gallery, true );

		$inline = self::factory()->post->create( array( 'post_content' => '<img class="wp-image-' . $image . '" />' ) );
		$this->assertCount( 1, $find( $image ), 'Bild im Text (wp-image-N)' );
		wp_trash_post( $inline );
		$this->assertSame( array(), $find( $image ), 'Papierkorb zählt nicht' );

		$thumb = self::factory()->post->create();
		set_post_thumbnail( $thumb, $image );
		$this->assertCount( 1, $find( $image ), 'Beitragsbild' );
		$this->assertSame( array(), UsageCheck::find( array( $image ), array( $thumb ) ), 'ausgenommene Beiträge zählen nicht' );
		wp_delete_post( $thumb, true );

		$project = self::factory()->post->create( array( 'post_type' => 'vw_project' ) );
		update_post_meta( $project, 'wm_partners', array( 5, $target ) );
		$this->assertCount( 1, $find( $target ), 'Modul-Verweis (wm_*)' );
		wp_delete_post( $project, true );

		$part = self::factory()->post->create(
			array(
				'post_type'    => 'wp_template_part',
				'post_content' => '<!-- wp:image {"id":' . $image . '} /-->',
			)
		);
		$this->assertCount( 1, $find( $image ), 'Template-Teil' );
		wp_delete_post( $part, true );

		update_option( 'site_logo', $image );
		$this->assertCount( 1, $find( $image ), 'Logo' );
		$this->assertSame( array(), UsageCheck::find( array( $image ), array(), array( 'site_logo' ) ), 'eigene Einstellung des Imports' );
		delete_option( 'site_logo' );

		$this->publish( 'organization', array( 'logo_dark' => $image ) );
		$this->assertCount( 1, $find( $image ), 'Einstellung mit Verweis' );
		$this->publish( 'organization', array( 'logo_dark' => 0 ) );

		$link = self::factory()->post->create( array( 'post_content' => '<a href="' . get_permalink( $target ) . '">x</a>' ) );
		$this->assertCount( 1, $find( $target ), 'Link auf die Adresse' );
		wp_delete_post( $link, true );
	}

	public function test_removal_in_steps_restores_previous_state(): void {
		$own_front = self::factory()->post->create( array( 'post_type' => 'page' ) );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $own_front );
		wp_trash_post( $own_front );
		$this->import();
		$this->assertSame( 'klarheit', DesignManager::active() );

		// Eigene Seite verlinkt die Demo-Seite „Über uns“; die Kontaktseite wurde geändert.
		$about   = $this->page( 'demo-ueber-uns' );
		$contact = $this->page( 'demo-kontakt' );
		$start   = $this->page( 'demo-start' );
		$mine    = self::factory()->post->create(
			array(
				'post_type'    => 'page',
				'post_content' => '<a href="' . get_permalink( $about ) . '">Über uns</a>',
			)
		);
		wp_update_post(
			array(
				'ID'         => $contact->ID,
				'post_title' => 'Kontakt (von uns geändert)',
			)
		);
		// Ein Vereinsname, den jemand nach dem Import geändert hat, bleibt.
		$this->publish( 'organization', array( 'email' => 'neu@example.org' ) );

		$preview = Remover::preview( self::SET );
		$kept    = array_column( $preview['kept'], 'reason', 'id' );
		$this->assertSame( 'changed', $kept[ $contact->ID ] );
		$this->assertSame( 'used', $kept[ $about->ID ] );
		$this->assertContains( $start->ID, array_column( $preview['remove'], 'id' ), 'eigene Startseite des Imports zählt nicht als Verwendung' );
		$this->assertNotEmpty( $preview['media'] );

		$result = Remover::remove( self::SET );
		$this->assertSame( 'trash', get_post_status( $start->ID ) );
		$this->assertSame( 'publish', get_post_status( $about->ID ) );
		$this->assertSame( 'publish', get_post_status( $contact->ID ) );
		$this->assertSame( 'posts', get_option( 'show_on_front' ), 'frühere Startseite liegt im Papierkorb' );
		$this->assertSame( 'gemeinschaft', DesignManager::active(), 'Design zurück' );
		$org = Kernel::instance()->store->published( 'organization' );
		$this->assertSame( '', $org['name'], 'unveränderter Demo-Wert zurückgesetzt' );
		$this->assertSame( 'neu@example.org', $org['email'], 'geänderter Wert bleibt' );
		$this->assertSame( 0, $org['logo_dark'] );
		$this->assertFalse( get_term_by( 'slug', 'demo-neuigkeiten', 'category' ), 'leere Demo-Begriffe weg' );
		$this->assertContains( 'Design', $result['restored'] );

		// Bilder erst im zweiten Schritt.
		$media = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'meta_key'    => Fingerprint::META, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Test.
				'meta_value'  => self::SET, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Test.
				'fields'      => 'ids',
			)
		);
		$this->assertCount( 2, $media );
		$after = Remover::remove_media( self::SET );
		$this->assertSame( 2, $after['removed'] );
		$this->assertSame( 0, (int) get_option( 'site_logo' ) );

		// Übernehmen: geänderte Kontaktseite verliert die Kennzeichnung.
		$this->assertSame( 2, Remover::adopt( array( $contact->ID, $about->ID ) ) );
		$this->assertSame( array(), DemoSets::items( self::SET ) );
		$this->assertNotNull( get_post( $mine ) );
	}

	/**
	 * Freigabe 15: Der unveränderte Beispielbeitrag einer frischen Installation wird beim
	 * Import Entwurf und beim Entfernen wieder veröffentlicht; bearbeitete bleiben unberührt.
	 */
	public function test_sample_post_hidden_on_import_and_restored(): void {
		$date   = '2026-11-01 10:00:00';
		$sample = self::factory()->post->create(
			array(
				'post_name'         => 'hello-world',
				'post_title'        => 'Hello world!',
				'post_status'       => 'publish',
				'post_date'         => $date,
				'post_date_gmt'     => $date,
				'post_modified'     => $date,
				'post_modified_gmt' => $date,
			)
		);
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_modified_gmt' => $date ), array( 'ID' => $sample ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Test: unveränderter Zustand einer frischen Installation.
		clean_post_cache( $sample );
		$this->import();
		$this->assertSame( 'draft', get_post_status( $sample ) );
		$this->assertSame( $date, get_post( $sample )->post_date_gmt, 'Datum bleibt' );
		$result = Remover::remove( self::SET );
		$this->assertSame( 'publish', get_post_status( $sample ) );
		$this->assertContains( 'Hello world!', $result['restored'] );
		$this->assertSame( $date, get_post( $sample )->post_modified_gmt, 'gilt wieder als unverändert' );
	}

	public function test_edited_sample_post_is_never_touched(): void {
		$sample = self::factory()->post->create(
			array(
				'post_name'     => 'hello-world',
				'post_status'   => 'publish',
				'post_date'     => '2026-11-01 10:00:00',
				'post_date_gmt' => '2026-11-01 10:00:00',
			)
		);
		// Bearbeitet: Änderungszeit nach dem Erscheinen.
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_modified_gmt' => '2026-11-20 08:00:00' ), array( 'ID' => $sample ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Test.
		clean_post_cache( $sample );
		$this->import();
		$this->assertSame( 'publish', get_post_status( $sample ) );
		$this->assertSame( array(), DemoSets::state( self::SET )['drafted'] ?? array() );
	}

	public function test_rest_permissions_and_confirmation(): void {
		$get = rest_get_server()->dispatch( new WP_REST_Request( 'GET', '/wir-mittendrin/v1/demo' ) );
		$this->assertSame( 200, $get->get_status() );
		$this->assertContains( self::SET, array_column( $get->get_data()['sets'], 'id' ) );

		$post = rest_get_server()->dispatch( new WP_REST_Request( 'POST', '/wir-mittendrin/v1/demo/' . self::SET ) );
		$this->assertSame( 201, $post->get_status() );
		$this->assertSame( 409, rest_get_server()->dispatch( new WP_REST_Request( 'POST', '/wir-mittendrin/v1/demo/' . self::SET ) )->get_status() );
		$this->assertSame( 404, rest_get_server()->dispatch( new WP_REST_Request( 'POST', '/wir-mittendrin/v1/demo/gibt-es-nicht' ) )->get_status() );

		$adopt = new WP_REST_Request( 'POST', '/wir-mittendrin/v1/demo/entries/adopt' );
		$adopt->set_body_params( array( 'ids' => array( 1 ) ) );
		$this->assertSame( 200, rest_get_server()->dispatch( $adopt )->get_status(), 'nicht mit einem Set namens „entries“ verwechselt' );
		$this->assertArrayHasKey( 'adopted', rest_get_server()->dispatch( $adopt )->get_data() );

		$media = new WP_REST_Request( 'POST', '/wir-mittendrin/v1/demo/' . self::SET . '/remove-media' );
		$this->assertSame( 400, rest_get_server()->dispatch( $media )->get_status(), 'ohne Bestätigung' );

		wp_set_current_user( self::factory()->user->create( array( 'role' => 'editor' ) ) );
		foreach ( array( array( 'GET', '' ), array( 'GET', '/' . self::SET . '/removal' ), array( 'POST', '/' . self::SET . '/remove' ) ) as $route ) {
			$this->assertSame( 403, rest_get_server()->dispatch( new WP_REST_Request( $route[0], '/wir-mittendrin/v1/demo' . $route[1] ) )->get_status(), $route[1] );
		}
		$this->assertSame( 403, rest_get_server()->dispatch( $adopt )->get_status(), 'Übernehmen nur mit Recht' );
	}

	private function publish( string $section, array $values ): void {
		$store = Kernel::instance()->store;
		$store->publish( $section, $store->save_draft( $section, $values, $store->etag( $section ) ) );
	}
}
