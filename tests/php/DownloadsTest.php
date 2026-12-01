<?php
/**
 * Phase 5b, Block „Downloads“ (A26.05–16, ADR-031): Angaben aus der Mediathek, einzeln
 * abschaltbar, zugängliche Schaltfläche; gespeichert bleibt eine Linkliste.
 *
 * @package WirMittendrin
 */

use WirMittendrin\Core\Blocks\Blocks;

/**
 * @covers \WirMittendrin\Core\Blocks\Blocks
 */
class DownloadsTest extends WP_UnitTestCase {

	/**
	 * Anhang mit einer kleinen PDF-Datei.
	 */
	private function attachment(): int {
		$upload = wp_upload_bits( 'satzung.pdf', null, str_repeat( 'x', 2048 ) );
		$id     = self::factory()->attachment->create(
			array(
				'file'           => $upload['file'],
				'post_mime_type' => 'application/pdf',
				'post_title'     => 'Satzung',
				'post_content'   => 'Fassung vom März 2026',
			)
		);
		update_attached_file( $id, $upload['file'] );
		return $id;
	}

	/**
	 * Block-Markup wie vom Editor gespeichert.
	 *
	 * @param array<string,mixed> $attrs Attribute.
	 */
	private function markup( array $attrs ): string {
		$files = '';
		foreach ( $attrs['files'] as $file ) {
			$files .= '<li class="wp-block-wir-mittendrin-downloads__item"><a class="wp-block-wir-mittendrin-downloads__link" href="' . esc_url( $file['url'] ) . '">' . esc_html( $file['title'] ) . '</a></li>';
		}
		return '<!-- wp:wir-mittendrin/downloads ' . wp_json_encode( $attrs ) . ' --><div class="wp-block-wir-mittendrin-downloads"><ul class="wp-block-wir-mittendrin-downloads__list">' . $files . '</ul></div><!-- /wp:wir-mittendrin/downloads -->';
	}

	public function test_block_is_registered(): void {
		$this->assertTrue( WP_Block_Type_Registry::get_instance()->is_registered( 'wir-mittendrin/downloads' ) );
	}

	public function test_details_come_from_the_media_library(): void {
		$id   = $this->attachment();
		$html = do_blocks(
			$this->markup(
				array(
					'files' => array(
						array(
							'id'    => $id,
							'url'   => wp_get_attachment_url( $id ),
							'title' => 'Satzung',
						),
					),
				)
			)
		);
		$this->assertStringContainsString( 'PDF · 2 KB', $html );
		$this->assertStringContainsString( 'Fassung vom März 2026', $html );
		$this->assertStringContainsString( 'wp-block-wir-mittendrin-downloads__button', $html );
		$this->assertStringContainsString( 'aria-label="Download: Satzung (PDF · 2 KB)"', $html );
		$this->assertStringContainsString( ' download ', $html );
		$this->assertStringNotContainsString( 'updated', $html, 'Datum standardmäßig aus' );
	}

	public function test_each_detail_can_be_switched_off(): void {
		$id = $this->attachment();
		// Datum aus der Mediathek (T-UNIT-DOWNLOADS, 8-1): Änderungsdatum des Anhangs.
		global $wpdb;
		// WordPress setzt das Änderungsdatum beim Speichern neu; deshalb direkt in der Tabelle.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->update(
			$wpdb->posts,
			array(
				'post_modified'     => '2026-03-14 10:00:00',
				'post_modified_gmt' => '2026-03-14 09:00:00',
			),
			array( 'ID' => $id )
		);
		clean_post_cache( $id );
		$html = do_blocks(
			$this->markup(
				array(
					'files'           => array(
						array(
							'id'    => $id,
							'url'   => wp_get_attachment_url( $id ),
							'title' => 'Satzung',
						),
					),
					'showFormat'      => false,
					'showSize'        => false,
					'showDescription' => false,
					'showDate'        => true,
					'showButton'      => false,
				)
			)
		);
		$this->assertStringNotContainsString( 'PDF', $html );
		$this->assertStringNotContainsString( 'Fassung', $html );
		$this->assertStringContainsString( 'updated ', $html );
		$this->assertStringContainsString( date_i18n( get_option( 'date_format' ), strtotime( '2026-03-14 10:00:00' ) ), $html, 'Datum aus der Mediathek' );
		$this->assertStringNotContainsString( '__button', $html );
		$this->assertMatchesRegularExpression( '#<a class="wp-block-wir-mittendrin-downloads__title" href="[^"]+">Satzung</a>#', $html, 'ohne Schaltfläche ist der Titel der Link' );
	}

	public function test_entries_without_file_keep_their_link_and_empty_block_disappears(): void {
		$html = do_blocks(
			$this->markup(
				array(
					'files' => array(
						array(
							'id'    => 0,
							'url'   => 'https://example.org/flyer.pdf',
							'title' => 'Flyer',
						),
					),
				)
			)
		);
		$this->assertStringContainsString( 'href="https://example.org/flyer.pdf"', $html );
		$this->assertStringNotContainsString( '__meta', $html );
		$this->assertSame( '', Blocks::render_downloads( '<div class="wp-block-wir-mittendrin-downloads"></div>', array( 'attrs' => array( 'files' => array() ) ) ) );
	}
}
