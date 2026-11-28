<?php
/**
 * Daten der Übersicht (Cockpit, Plan §10, A08).
 *
 * @package Vereinswerk
 */

namespace Vereinswerk\Theme\Admin;

use Vereinswerk\Kernel\V1\Kernel;
use Vereinswerk\Theme\Design\DesignManager;
use Vereinswerk\Theme\Design\Manifest;

defined( 'ABSPATH' ) || exit;

/**
 * Zähler, letzte Inhalte, Einrichtungsstand und die Liste „Fehlt noch“.
 *
 * Jede Prüfung liefert `id`, `group` (setup|content|system), `status` (ok|todo|info), `title`,
 * `description` und optional `action` ({label, url}). Weitere Prüfungen (z. B. aus dem Plugin)
 * kommen über den Filter `vereinswerk_cockpit_checks`. Persönliche Einstellungen (ausgeblendete
 * Hinweise und Bereiche) liegen im Benutzer-Meta `vereinswerk_cockpit`; nichts davon ist Werbung.
 */
final class Cockpit {

	public const META = 'vereinswerk_cockpit';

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

		return array(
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
		);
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
				'title'    => '' !== $post->post_title ? get_the_title( $post ) : __( '(no title)', 'vereinswerk' ),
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
		$checks = (array) apply_filters( 'vereinswerk_cockpit_checks', array_values( array_filter( $checks ) ) );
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
			__( 'Legal notice (imprint)', 'vereinswerk' ),
			$found ? __( 'Your website has a published legal notice page.', 'vereinswerk' ) : __( 'Websites of clubs in Germany usually need a legal notice. Create a page called “Impressum”.', 'vereinswerk' ),
			array(
				'label' => __( 'Create page', 'vereinswerk' ),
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
			__( 'Privacy policy', 'vereinswerk' ),
			$ok ? __( 'A privacy policy page is published.', 'vereinswerk' ) : __( 'Choose or publish the page with your privacy policy. WordPress links to it in forms and comments.', 'vereinswerk' ),
			array(
				'label' => __( 'Open privacy settings', 'vereinswerk' ),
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
			__( 'Logo', 'vereinswerk' ),
			$ok ? __( 'Your logo is shown in the header.', 'vereinswerk' ) : __( 'Add your club’s logo. Until then, the name of the club is shown in the header.', 'vereinswerk' ),
			array(
				'label' => __( 'Add logo', 'vereinswerk' ),
				'url'   => Capabilities::can( 'design' ) ? admin_url( 'admin.php?page=vereinswerk-design#/gestalten/kopfbereich' ) : '',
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
			__( 'Contact details', 'vereinswerk' ),
			$ok ? __( 'Visitors can see how to reach you.', 'vereinswerk' ) : __( 'Enter an email address or phone number so visitors can reach you.', 'vereinswerk' ),
			array(
				'label' => __( 'Enter contact details', 'vereinswerk' ),
				'url'   => Capabilities::can( 'manage' ) ? admin_url( 'admin.php?page=vereinswerk-manage#/verwalten/vereinsdaten' ) : '',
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
			__( 'Image descriptions', 'vereinswerk' ),
			0 === $missing
				? __( 'All images have a description for people who cannot see them.', 'vereinswerk' )
				/* translators: %d: number of images. */
				: sprintf( _n( '%d image has no description yet. Descriptions help people who cannot see the image.', '%d images have no description yet. Descriptions help people who cannot see the images.', $missing, 'vereinswerk' ), $missing ),
			array(
				'label' => __( 'Show images', 'vereinswerk' ),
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
			__( 'Readability of colours', 'vereinswerk' ),
			array() === $warn
				? __( 'All colours of the design are easy to read.', 'vereinswerk' )
				/* translators: %s: name of the design option, e.g. "Original colour". */
				: sprintf( __( 'The option “%s” is switched on. Some text on it is harder to read.', 'vereinswerk' ), $warn[0]['label'] ),
			array(
				'label' => __( 'Check design', 'vereinswerk' ),
				'url'   => admin_url( 'admin.php?page=vereinswerk-design#/gestalten/designs' ),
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
			__( 'PHP version', 'vereinswerk' ),
			$ok
				/* translators: %s: PHP version. */
				? sprintf( __( 'Your server uses PHP %s.', 'vereinswerk' ), PHP_VERSION )
				/* translators: 1: installed PHP version, 2: recommended version. */
				: sprintf( __( 'Your server uses PHP %1$s. PHP %2$s or newer is recommended; your hosting provider can usually change this in the customer area.', 'vereinswerk' ), PHP_VERSION, self::PHP_RECOMMENDED ),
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
		foreach ( (array) apply_filters( 'vereinswerk_smtp_signs', self::SMTP_SIGNS ) as $sign ) {
			$ok = $ok || ( is_string( $sign ) && ( class_exists( $sign ) || defined( $sign ) ) );
		}
		return self::item(
			'smtp',
			'system',
			$ok,
			__( 'Sending emails', 'vereinswerk' ),
			$ok ? __( 'Emails are sent through a configured mail service.', 'vereinswerk' ) : __( 'No mail service (SMTP) is set up. Messages from contact forms may end up in spam. An SMTP plugin helps.', 'vereinswerk' ),
			array(
				'label' => __( 'Find SMTP plugins', 'vereinswerk' ),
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
			__( 'Visible to search engines', 'vereinswerk' ),
			$ok ? __( 'Search engines may show your website.', 'vereinswerk' ) : __( 'Search engines are asked not to show your website. Switch this off when the website is ready.', 'vereinswerk' ),
			array(
				'label' => __( 'Open reading settings', 'vereinswerk' ),
				'url'   => current_user_can( 'manage_options' ) ? admin_url( 'options-reading.php' ) : '',
			),
			'info'
		);
	}
}
