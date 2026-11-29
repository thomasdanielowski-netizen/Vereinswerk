<?php
/**
 * Daten der Übersicht (Cockpit, Plan §10, A08).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\Manifest;

defined( 'ABSPATH' ) || exit;

/**
 * Zähler, letzte Inhalte, Einrichtungsstand und die Liste „Fehlt noch“.
 *
 * Jede Prüfung liefert `id`, `group` (setup|content|system), `status` (ok|todo|info), `title`,
 * `description` und optional `action` ({label, url}). Weitere Prüfungen (z. B. aus dem Plugin)
 * kommen über den Filter `wir_mittendrin_cockpit_checks`. Persönliche Einstellungen (ausgeblendete
 * Hinweise und Bereiche) liegen im Benutzer-Meta `wir_mittendrin_cockpit`; nichts davon ist Werbung.
 */
final class Cockpit {

	public const META = 'wir_mittendrin_cockpit';

	/**
	 * Empfohlene PHP-Version (Hinweis, keine Voraussetzung).
	 */
	public const PHP_RECOMMENDED = '8.4';

	/**
	 * Bekannte SMTP-Plugins bzw. deren Klassen/Konstanten.
	 */
	private const SMTP_SIGNS = array( 'WPMailSMTP\\Core', 'PostmanOptions', 'FluentMail\\App\\App', 'EasyWPSMTP', 'SendGrid_Plugin', 'Mailgun', 'BREVO_SMTP' );

	/**
	 * Persönliche Einstellungen des aktuellen Benutzers.
	 *
	 * @return array{hiddenChecks: string[], hiddenSections: string[]}
	 */
	public static function preferences(): array {
		$prefs = get_user_meta( get_current_user_id(), self::META, true );
		$prefs = is_array( $prefs ) ? $prefs : array();
		return array(
			'hiddenChecks'   => array_values( array_map( 'sanitize_key', (array) ( $prefs['hiddenChecks'] ?? array() ) ) ),
			'hiddenSections' => array_values( array_map( 'sanitize_key', (array) ( $prefs['hiddenSections'] ?? array() ) ) ),
		);
	}

	/**
	 * Persönliche Einstellungen speichern.
	 *
	 * @param array<string,mixed> $prefs Werte.
	 * @return array{hiddenChecks: string[], hiddenSections: string[]}
	 */
	public static function save_preferences( array $prefs ): array {
		$clean = array(
			'hiddenChecks'   => array_values( array_unique( array_map( 'sanitize_key', (array) ( $prefs['hiddenChecks'] ?? array() ) ) ) ),
			'hiddenSections' => array_values( array_unique( array_map( 'sanitize_key', (array) ( $prefs['hiddenSections'] ?? array() ) ) ) ),
		);
		update_user_meta( get_current_user_id(), self::META, $clean );
		return $clean;
	}

	/**
	 * Alle Daten der Übersicht für den aktuellen Benutzer.
	 *
	 * @return array<string,mixed>
	 */
	public static function data(): array {
		$can_design = Capabilities::can( 'design' );
		$can_manage = Capabilities::can( 'manage' );
		$checks     = self::checks();
		$setup      = array_values( array_filter( $checks, static fn( array $c ): bool => 'setup' === $c['group'] ) );
		$done       = count( array_filter( $setup, static fn( array $c ): bool => 'ok' === $c['status'] ) );
		$active     = DesignManager::active();
		$manifest   = $can_design ? Manifest::get( $active ) : null;

		$data = array(
			'design'      => $can_design && $manifest ? array(
				'slug'       => $active,
				'title'      => $manifest['title'],
				'image'      => $manifest['image'],
				'previewUrl' => DesignManager::preview_url( $active ),
			) : null,
			'counts'      => self::counts(),
			'recent'      => self::recent( array( 'publish', 'future', 'private' ) ),
			'drafts'      => self::recent( array( 'draft', 'pending' ) ),
			'setup'       => array(
				'done'      => $done,
				'total'     => count( $setup ),
				'assistant' => Capabilities::can( 'manage' ) ? Assistant::progress() : null,
			),
			'checks'      => array_values(
				array_filter(
					$checks,
					// Systemhinweise nur für die Verwaltung.
					static fn( array $c ): bool => 'system' !== $c['group'] || $can_manage
				)
			),
			'preferences' => self::preferences(),
			'links'       => array(
				'newPage'   => admin_url( 'post-new.php?post_type=page' ),
				'newPost'   => admin_url( 'post-new.php' ),
				'upload'    => current_user_can( 'upload_files' ) ? admin_url( 'media-new.php' ) : '',
				'frontPage' => self::front_page_edit_url(),
				'site'      => home_url( '/' ),
			),
			'modules'     => self::modules(),
		);
		/**
		 * Daten der Übersicht (Erweiterungspunkt für das Begleitplugin und andere Plugins).
		 *
		 * @param array<string,mixed> $data Daten.
		 */
		return (array) apply_filters( 'wir_mittendrin_cockpit_data', $data );
	}

	/**
	 * Aktuelle Förderprojekte und kommende Veranstaltungen (A08.06/07) mit Schnellaktionen
	 * (A08.16/17), nur wenn das jeweilige Modul eingeschaltet ist und die Person Einträge anlegen darf.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function modules(): array {
		$out = array();
		$map = array(
			'projects' => 'vw_project',
			'events'   => 'vw_event',
		);
		foreach ( $map as $id => $type ) {
			$object = get_post_type_object( $type );
			if ( ! $object || ! current_user_can( (string) $object->cap->edit_posts ) ) {
				continue;
			}
			$args = array(
				'post_type'      => $type,
				'post_status'    => 'publish',
				'posts_per_page' => 5,
				'no_found_rows'  => true,
			);
			if ( 'events' === $id && class_exists( '\\WirMittendrin\\Core\\Modules\\Events\\Occurrences' ) ) {
				$ids              = array_slice( \WirMittendrin\Core\Modules\Events\Occurrences::event_ids( 'upcoming' ), 0, 5 );
				$args['post__in'] = $ids ? $ids : array( 0 );
				$args['orderby']  = 'post__in';
			} else {
				$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- fünf Einträge.
					array(
						'taxonomy' => 'vw_project_status',
						'field'    => 'slug',
						'terms'    => array( 'laufend', 'in-vorbereitung' ),
					),
				);
			}
			$items = array();
			foreach ( get_posts( $args ) as $post ) {
				$meta = '';
				if ( 'events' === $id && class_exists( '\\WirMittendrin\\Core\\Modules\\Events\\Occurrences' ) ) {
					$next = \WirMittendrin\Core\Modules\Events\Occurrences::next( $post->ID );
					$meta = $next ? implode( ', ', array_slice( \WirMittendrin\Core\Modules\Events\Module::when( $post->ID, $next ), 0, 2 ) ) : '';
				} else {
					$terms = get_the_terms( $post->ID, 'vw_project_status' );
					$meta  = is_array( $terms ) && $terms ? $terms[0]->name : '';
				}
				$items[] = array(
					'id'      => $post->ID,
					'title'   => get_the_title( $post ),
					'meta'    => $meta,
					'editUrl' => current_user_can( 'edit_post', $post->ID ) ? (string) get_edit_post_link( $post->ID, 'raw' ) : '',
					'viewUrl' => (string) get_permalink( $post ),
				);
			}
			$out[ $id ] = array(
				'items'  => $items,
				'newUrl' => current_user_can( (string) $object->cap->create_posts ) ? admin_url( 'post-new.php?post_type=' . $type ) : '',
				'allUrl' => admin_url( 'edit.php?post_type=' . $type ),
			);
		}//end foreach
		return $out;
	}

	/**
	 * Zähler (nur Inhalte, die der Benutzer bearbeiten darf, sind verlinkt).
	 *
	 * @return array<string,int>
	 */
	public static function counts(): array {
		$pages = wp_count_posts( 'page' );
		$posts = wp_count_posts( 'post' );
		$media = wp_count_attachments( 'image' );
		$image = 0;
		foreach ( (array) $media as $mime => $count ) {
			if ( str_starts_with( (string) $mime, 'image/' ) ) {
				$image += (int) $count;
			}
		}
		return array(
			'pages'  => (int) ( $pages->publish ?? 0 ),
			'posts'  => (int) ( $posts->publish ?? 0 ),
			'drafts' => (int) ( $pages->draft ?? 0 ) + (int) ( $posts->draft ?? 0 ) + (int) ( $pages->pending ?? 0 ) + (int) ( $posts->pending ?? 0 ),
			'images' => $image,
		);
	}

	/**
	 * Zuletzt geänderte Seiten und Beiträge.
	 *
	 * @param string[] $statuses Status.
	 * @return array<int,array<string,mixed>>
	 */
	public static function recent( array $statuses ): array {
		$posts = get_posts(
			array(
				'post_type'      => array( 'page', 'post' ),
				'post_status'    => $statuses,
				'posts_per_page' => 5,
				'orderby'        => 'modified',
				'order'          => 'DESC',
				'no_found_rows'  => true,
			)
		);
		$items = array();
		foreach ( $posts as $post ) {
			if ( ! current_user_can( 'edit_post', $post->ID ) ) {
				continue;
			}
			$items[] = array(
				'id'       => $post->ID,
				'type'     => $post->post_type,
				'title'    => '' !== $post->post_title ? get_the_title( $post ) : __( '(no title)', 'wir-mittendrin' ),
				'status'   => $post->post_status,
				'modified' => mysql_to_rfc3339( $post->post_modified_gmt ),
				'editUrl'  => (string) get_edit_post_link( $post->ID, 'raw' ),
			);
		}
		return $items;
	}

	/**
	 * Bearbeitungslink der Startseite (statische Seite) oder des Startseiten-Templates.
	 */
	private static function front_page_edit_url(): string {
		$front = (int) get_option( 'page_on_front' );
		if ( 'page' === get_option( 'show_on_front' ) && $front && current_user_can( 'edit_post', $front ) ) {
			return (string) get_edit_post_link( $front, 'raw' );
		}
		return current_user_can( 'edit_theme_options' ) ? admin_url( 'site-editor.php?p=%2Ftemplate&postType=wp_template' ) : '';
	}

	/**
	 * Prüfungen „Fehlt noch“ und Systemhinweise.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function checks(): array {
		$checks = array(
			self::check_imprint(),
			self::check_privacy(),
			self::check_logo(),
			self::check_contact(),
			self::check_alt_texts(),
			self::check_contrast(),
			self::check_php(),
			self::check_smtp(),
			self::check_public(),
		);
		/**
		 * Weitere Prüfungen der Übersicht.
		 *
		 * @param array<int,array<string,mixed>> $checks Prüfungen.
		 */
		$checks = (array) apply_filters( 'wir_mittendrin_cockpit_checks', array_values( array_filter( $checks ) ) );
		return array_values(
			array_filter(
				$checks,
				static fn( $c ): bool => is_array( $c ) && isset( $c['id'], $c['status'], $c['title'] ) && in_array( $c['group'] ?? '', array( 'setup', 'content', 'system' ), true )
			)
		);
	}

	/**
	 * Eintrag bauen.
	 *
	 * @param string                              $id          Kennung.
	 * @param string                              $group       setup|content|system.
	 * @param bool                                $ok          Erfüllt.
	 * @param string                              $title       Titel.
	 * @param string                              $description Erklärung.
	 * @param array{label:string,url:string}|null $action Aktion.
	 * @param string                              $status_todo Status, wenn nicht erfüllt (todo|info).
	 * @return array<string,mixed>
	 */
	private static function item( string $id, string $group, bool $ok, string $title, string $description, ?array $action = null, string $status_todo = 'todo' ): array {
		return array(
			'id'          => $id,
			'group'       => $group,
			'status'      => $ok ? 'ok' : $status_todo,
			'title'       => $title,
			'description' => $description,
			'action'      => $ok || ! $action || '' === $action['url'] ? null : $action,
		);
	}

	/**
	 * Impressum: veröffentlichte Seite mit üblichem Namen.
	 *
	 * @return array<string,mixed>
	 */
	private static function check_imprint(): array {
		$found = false;
		foreach ( array( 'impressum', 'imprint', 'legal-notice' ) as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page && 'publish' === $page->post_status ) {
				$found = true;
				break;
			}
		}
		return self::item(
			'imprint',
			'setup',
			$found,
			__( 'Legal notice (imprint)', 'wir-mittendrin' ),
			$found ? __( 'Your website has a published legal notice page.', 'wir-mittendrin' ) : __( 'Websites of clubs in Germany usually need a legal notice. Create a page called “Impressum”.', 'wir-mittendrin' ),
			array(
				'label' => __( 'Create page', 'wir-mittendrin' ),
				'url'   => current_user_can( 'publish_pages' ) ? admin_url( 'post-new.php?post_type=page' ) : '',
			)
		);
	}

	/**
	 * Datenschutzerklärung (WordPress-Einstellung).
	 *
	 * @return array<string,mixed>
	 */
	private static function check_privacy(): array {
		$id   = (int) get_option( 'wp_page_for_privacy_policy' );
		$page = $id ? get_post( $id ) : null;
		$ok   = $page && 'publish' === $page->post_status;
		return self::item(
			'privacy',
			'setup',
			$ok,
			__( 'Privacy policy', 'wir-mittendrin' ),
			$ok ? __( 'A privacy policy page is published.', 'wir-mittendrin' ) : __( 'Choose or publish the page with your privacy policy. WordPress links to it in forms and comments.', 'wir-mittendrin' ),
			array(
				'label' => __( 'Open privacy settings', 'wir-mittendrin' ),
				'url'   => current_user_can( 'manage_privacy_options' ) ? admin_url( 'options-privacy.php' ) : '',
			)
		);
	}

	/**
	 * Logo.
	 *
	 * @return array<string,mixed>
	 */
	private static function check_logo(): array {
		$ok = (int) get_theme_mod( 'custom_logo', (int) get_option( 'site_logo', 0 ) ) > 0;
		return self::item(
			'logo',
			'setup',
			$ok,
			__( 'Logo', 'wir-mittendrin' ),
			$ok ? __( 'Your logo is shown in the header.', 'wir-mittendrin' ) : __( 'Add your club’s logo. Until then, the name of the club is shown in the header.', 'wir-mittendrin' ),
			array(
				'label' => __( 'Add logo', 'wir-mittendrin' ),
				'url'   => Capabilities::can( 'design' ) ? admin_url( 'admin.php?page=wir-mittendrin-design#/gestalten/kopfbereich' ) : '',
			)
		);
	}

	/**
	 * Kontaktangaben in den Vereinsdaten.
	 *
	 * @return array<string,mixed>
	 */
	private static function check_contact(): array {
		try {
			$values = Kernel::instance()->store->effective( 'organization', false );
		} catch ( \LogicException $e ) {
			$values = array();
		}
		$ok = '' !== trim( (string) ( $values['email'] ?? '' ) ) || '' !== trim( (string) ( $values['phone'] ?? '' ) );
		return self::item(
			'contact',
			'setup',
			$ok,
			__( 'Contact details', 'wir-mittendrin' ),
			$ok ? __( 'Visitors can see how to reach you.', 'wir-mittendrin' ) : __( 'Enter an email address or phone number so visitors can reach you.', 'wir-mittendrin' ),
			array(
				'label' => __( 'Enter contact details', 'wir-mittendrin' ),
				'url'   => Capabilities::can( 'manage' ) ? admin_url( 'admin.php?page=wir-mittendrin-manage#/verwalten/vereinsdaten' ) : '',
			)
		);
	}

	/**
	 * Bilder ohne Alternativtext.
	 *
	 * @return array<string,mixed>
	 */
	private static function check_alt_texts(): array {
		$missing = MediaFilter::missing_alt_count();
		return self::item(
			'alt-texts',
			'content',
			0 === $missing,
			__( 'Image descriptions', 'wir-mittendrin' ),
			0 === $missing
				? __( 'All images have a description for people who cannot see them.', 'wir-mittendrin' )
				/* translators: %d: number of images. */
				: sprintf( _n( '%d image has no description yet. Descriptions help people who cannot see the image.', '%d images have no description yet. Descriptions help people who cannot see the images.', $missing, 'wir-mittendrin' ), $missing ),
			array(
				'label' => __( 'Show images', 'wir-mittendrin' ),
				'url'   => current_user_can( 'upload_files' ) ? admin_url( 'upload.php?mode=list&' . MediaFilter::QUERY_VAR . '=1' ) : '',
			)
		);
	}

	/**
	 * Aktive Design-Optionen mit Kontrastwarnung.
	 *
	 * @return array<string,mixed>|null
	 */
	private static function check_contrast(): ?array {
		if ( ! Capabilities::can( 'design' ) ) {
			return null;
		}
		$manifest = Manifest::get( DesignManager::active() );
		$warn     = array_values( array_filter( (array) ( $manifest['options'] ?? array() ), static fn( array $o ): bool => $o['enabled'] && $o['contrastWarning'] ) );
		return self::item(
			'contrast',
			'content',
			array() === $warn,
			__( 'Readability of colours', 'wir-mittendrin' ),
			array() === $warn
				? __( 'All colours of the design are easy to read.', 'wir-mittendrin' )
				/* translators: %s: name of the design option, e.g. "Original colour". */
				: sprintf( __( 'The option “%s” is switched on. Some text on it is harder to read.', 'wir-mittendrin' ), $warn[0]['label'] ),
			array(
				'label' => __( 'Check design', 'wir-mittendrin' ),
				'url'   => admin_url( 'admin.php?page=wir-mittendrin-design#/gestalten/designs' ),
			),
			'info'
		);
	}

	/**
	 * PHP-Version (Hinweis).
	 *
	 * @return array<string,mixed>
	 */
	private static function check_php(): array {
		$ok = version_compare( PHP_VERSION, self::PHP_RECOMMENDED, '>=' );
		return self::item(
			'php',
			'system',
			$ok,
			__( 'PHP version', 'wir-mittendrin' ),
			$ok
				/* translators: %s: PHP version. */
				? sprintf( __( 'Your server uses PHP %s.', 'wir-mittendrin' ), PHP_VERSION )
				/* translators: 1: installed PHP version, 2: recommended version. */
				: sprintf( __( 'Your server uses PHP %1$s. PHP %2$s or newer is recommended; your hosting provider can usually change this in the customer area.', 'wir-mittendrin' ), PHP_VERSION, self::PHP_RECOMMENDED ),
			null,
			'info'
		);
	}

	/**
	 * E-Mail-Versand über SMTP (Hinweis).
	 *
	 * @return array<string,mixed>
	 */
	private static function check_smtp(): array {
		$ok = (bool) has_action( 'phpmailer_init' ) || (bool) has_filter( 'pre_wp_mail' );
		/**
		 * Klassen oder Konstanten, an denen ein eingerichteter Maildienst erkannt wird.
		 *
		 * @param string[] $signs Klassen-/Konstantennamen.
		 */
		foreach ( (array) apply_filters( 'wir_mittendrin_smtp_signs', self::SMTP_SIGNS ) as $sign ) {
			$ok = $ok || ( is_string( $sign ) && ( class_exists( $sign ) || defined( $sign ) ) );
		}
		return self::item(
			'smtp',
			'system',
			$ok,
			__( 'Sending emails', 'wir-mittendrin' ),
			$ok ? __( 'Emails are sent through a configured mail service.', 'wir-mittendrin' ) : __( 'No mail service (SMTP) is set up. Messages from contact forms may end up in spam. An SMTP plugin helps.', 'wir-mittendrin' ),
			array(
				'label' => __( 'Find SMTP plugins', 'wir-mittendrin' ),
				'url'   => current_user_can( 'install_plugins' ) ? admin_url( 'plugin-install.php?s=smtp&tab=search&type=term' ) : '',
			),
			'info'
		);
	}

	/**
	 * Sichtbarkeit für Suchmaschinen.
	 *
	 * @return array<string,mixed>
	 */
	private static function check_public(): array {
		$ok = '0' !== (string) get_option( 'blog_public', '1' );
		return self::item(
			'public',
			'system',
			$ok,
			__( 'Visible to search engines', 'wir-mittendrin' ),
			$ok ? __( 'Search engines may show your website.', 'wir-mittendrin' ) : __( 'Search engines are asked not to show your website. Switch this off when the website is ready.', 'wir-mittendrin' ),
			array(
				'label' => __( 'Open reading settings', 'wir-mittendrin' ),
				'url'   => current_user_can( 'manage_options' ) ? admin_url( 'options-reading.php' ) : '',
			),
			'info'
		);
	}
}
