<?php
/**
 * Datenschutz-Checkliste und Hinweise für die Übersicht (Plan §14).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Privacy;

use WirMittendrin\Core\Modules\Capabilities;
use WirMittendrin\Core\Modules\Forms\Crypto\Keyring;
use WirMittendrin\Core\Modules\Forms\Mailer;
use WirMittendrin\Core\Modules\Forms\Submissions;
use WirMittendrin\Core\Modules\Integrations;
use WirMittendrin\Core\Modules\ModuleRegistry;

defined( 'ABSPATH' ) || exit;

/**
 * Zeigt, was die Webseite lädt, versendet und speichert – als Orientierung, ausdrücklich keine
 * Rechtsberatung. Ergänzt die Übersicht um Hinweise zur Verschlüsselung, zum Mailversand und zu
 * neuen Einsendungen.
 */
final class Checklist {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
		add_filter( 'wir_mittendrin_cockpit_checks', array( self::class, 'cockpit_checks' ) );
		add_filter( 'wir_mittendrin_cockpit_data', array( self::class, 'cockpit_data' ) );
	}

	/**
	 * REST-Route.
	 */
	public static function routes(): void {
		register_rest_route(
			'wir-mittendrin/v1',
			'/privacy/checklist',
			array(
				'methods'             => 'GET',
				'callback'            => static function (): \WP_REST_Response {
					$response = new \WP_REST_Response(
						array(
							'items'        => self::items(),
							'integrations' => Integrations::all(),
						)
					);
					$response->header( 'Cache-Control', 'no-store, private, max-age=0' );
					return $response;
				},
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
			)
		);
	}

	/**
	 * Punkte der Checkliste.
	 *
	 * @return list<array{id:string,status:string,title:string,text:string}>
	 */
	public static function items(): array {
		$items   = array();
		$items[] = self::item(
			'fonts',
			'wir-mittendrin' === get_stylesheet() || 'wir-mittendrin' === get_template(),
			__( 'Fonts', 'wir-mittendrin-core' ),
			__( 'The fonts of the Wir-mittendrin theme are loaded from your own website, not from Google or other services.', 'wir-mittendrin-core' ),
			__( 'Another theme is active. Please check whether it loads fonts from external services.', 'wir-mittendrin-core' ),
			'info'
		);
		$mode    = Embeds::effective_mode();
		$items[] = self::item(
			'embeds',
			'direct' !== $mode,
			__( 'Videos, maps and posts from other services', 'wir-mittendrin-core' ),
			'consent' === $mode
				/* translators: %s: name of the consent plugin. */
				? sprintf( __( 'Embedded content is handled by %s.', 'wir-mittendrin-core' ), Integrations::consent_plugin() )
				: __( 'Embedded content is only loaded after a click (two-click solution).', 'wir-mittendrin-core' ),
			__( 'Embedded content is loaded immediately. Data is sent to the services without asking the visitors.', 'wir-mittendrin-core' )
		);
		$items[] = self::item(
			'privacy-page',
			'' !== get_privacy_policy_url(),
			__( 'Privacy policy', 'wir-mittendrin-core' ),
			__( 'A privacy policy page is set (Settings › Privacy). Forms and placeholders link to it.', 'wir-mittendrin-core' ),
			__( 'No privacy policy page is set. Create one under Settings › Privacy – WordPress offers suggested text, including text for Wir-mittendrin forms.', 'wir-mittendrin-core' )
		);
		if ( ModuleRegistry::enabled( 'forms' ) ) {
			$stored  = self::forms_with_storage();
			$status  = Keyring::status();
			$items[] = self::item(
				'form-storage',
				0 === $stored || ( $status['unlocked'] && 'constant' === $status['source'] ),
				__( 'Stored form messages', 'wir-mittendrin-core' ),
				0 === $stored
					? __( 'No form stores messages on the website; they are only sent by email.', 'wir-mittendrin-core' )
					/* translators: %d: number of forms. */
					: sprintf( _n( '%d form stores messages – encrypted and deleted automatically after the set period.', '%d forms store messages – encrypted and deleted automatically after the set period.', $stored, 'wir-mittendrin-core' ), $stored ),
				/* translators: %d: number of forms. */
				sprintf( _n( '%d form stores messages, but the encryption key is not yet in wp-config.php. See “Manage website › Forms”.', '%d forms store messages, but the encryption key is not yet in wp-config.php. See “Manage website › Forms”.', $stored, 'wir-mittendrin-core' ), $stored )
			);
		}
		$items[] = self::item(
			'spam',
			true,
			__( 'Spam protection', 'wir-mittendrin-core' ),
			__( 'Forms are protected without external services (no reCAPTCHA). Only a short-lived, encrypted fingerprint of the connection is kept for up to 10 minutes.', 'wir-mittendrin-core' ),
			''
		);
		$items[] = self::item(
			'mail',
			'' !== Integrations::smtp_plugin(),
			__( 'Sending emails', 'wir-mittendrin-core' ),
			/* translators: %s: name of the plugin. */
			sprintf( __( 'Emails are sent through %s.', 'wir-mittendrin-core' ), Integrations::smtp_plugin() ),
			__( 'Emails are sent by the web server. With an SMTP plugin (for example WP Mail SMTP) they arrive more reliably – mention the mail provider in your privacy policy.', 'wir-mittendrin-core' ),
			'info'
		);
		if ( ModuleRegistry::enabled( 'people' ) ) {
			$public  = self::people_with_public_contact();
			$items[] = self::item(
				'people',
				true,
				__( 'Contact details of people', 'wir-mittendrin-core' ),
				/* translators: %d: number of people. */
				sprintf( _n( 'Email address or phone number of %d person is published. Only publish them with consent.', 'Email addresses or phone numbers of %d people are published. Only publish them with consent.', $public, 'wir-mittendrin-core' ), $public ),
				''
			);
		}
		$toolbar = self::toolbar();
		if ( null !== $toolbar && ! empty( $toolbar['enabled'] ) ) {
			$items[] = self::item(
				'toolbar',
				true,
				__( 'Accessibility toolbar', 'wir-mittendrin-core' ),
				__( 'The accessibility toolbar stores the choices of visitors only in their browser (for the session, or permanently only if they tick “Remember settings on this device”). Nothing is sent to the server, no cookie is set. WordPress offers suggested text for your privacy policy.', 'wir-mittendrin-core' ),
				''
			);
			if ( ! empty( $toolbar['speech_online'] ) ) {
				$items[] = self::item(
					'toolbar-online-voices',
					false,
					__( 'Online voices for reading aloud', 'wir-mittendrin-core' ),
					'',
					__( 'You allow online voices. Visitors are asked first; if they agree, their browser sends the text of the page to the provider of the voice (for example Google or Microsoft). Mention this in your privacy policy.', 'wir-mittendrin-core' ),
					'info'
				);
			}
		}
		$items[] = self::item(
			'comments',
			'open' !== get_option( 'default_comment_status' ),
			__( 'Comments', 'wir-mittendrin-core' ),
			__( 'Comments are switched off for new posts.', 'wir-mittendrin-core' ),
			__( 'Comments are open for new posts. WordPress then stores name, email address and IP address of commenters.', 'wir-mittendrin-core' ),
			'info'
		);
		return $items;
	}

	/**
	 * Einstellungen der Werkzeugleiste des Themes, falls der Abschnitt existiert.
	 *
	 * @return array<string,mixed>|null
	 */
	private static function toolbar(): ?array {
		try {
			$kernel = \WirMittendrin\Kernel\V1\Kernel::instance();
			return $kernel->registry->has_section( 'toolbar' ) ? $kernel->store->published( 'toolbar' ) : null;
		} catch ( \Throwable $e ) {
			return null;
		}
	}

	/**
	 * Hinweise für die Übersicht (nur Verwaltung, Gruppe „system“).
	 *
	 * @param array<int,array<string,mixed>> $checks Prüfungen.
	 * @return array<int,array<string,mixed>>
	 */
	public static function cockpit_checks( array $checks ): array {
		if ( ! ModuleRegistry::enabled( 'forms' ) ) {
			return $checks;
		}
		$url    = admin_url( 'admin.php?page=wir-mittendrin-manage#/verwalten/formulare' );
		$status = Keyring::status();
		if ( self::forms_with_storage() > 0 ) {
			if ( ! $status['supported'] ) {
				$checks[] = self::check( 'keyring-sodium', __( 'Encryption not available', 'wir-mittendrin-core' ), __( 'The PHP extension “sodium” is missing. Form messages are only sent by email, not stored. Ask your hosting provider.', 'wir-mittendrin-core' ), $url );
			} elseif ( ! $status['unlocked'] ) {
				$checks[] = self::check( 'keyring-locked', __( 'Encryption key does not match', 'wir-mittendrin-core' ), __( 'Stored form messages cannot be read and new ones are not stored. Restore the previous key or use the recovery key. Nothing has been deleted.', 'wir-mittendrin-core' ), $url );
			} elseif ( 'constant' !== $status['source'] ) {
				$checks[] = self::check( 'keyring-constant', __( 'Store the encryption key in wp-config.php', 'wir-mittendrin-core' ), __( 'Form messages are encrypted, but the key is stored in the database. It is safer in wp-config.php – the forms page shows how.', 'wir-mittendrin-core' ), $url, 'info' );
			}
			if ( $status['initialized'] && ! $status['recovery'] ) {
				$checks[] = self::check( 'keyring-recovery', __( 'Create a recovery key', 'wir-mittendrin-core' ), __( 'Without a recovery key, stored messages cannot be read again if the encryption key is lost.', 'wir-mittendrin-core' ), $url, 'info' );
			}
		}
		$failed = (int) get_option( Mailer::FAILED, 0 );
		if ( $failed > 0 ) {
			$checks[] = self::check( 'mail-failed', __( 'A form message could not be sent', 'wir-mittendrin-core' ), __( 'The last attempt to send a form message by email failed. Please check the email settings (for example with an SMTP plugin) and send a test message from the form.', 'wir-mittendrin-core' ), $url );
		}
		return $checks;
	}

	/**
	 * Karte „Neue Einsendungen“ (nur mit Recht).
	 *
	 * @param array<string,mixed> $data Daten.
	 * @return array<string,mixed>
	 */
	public static function cockpit_data( array $data ): array {
		if ( ! ModuleRegistry::enabled( 'forms' ) || ! current_user_can( Capabilities::SUBMISSIONS ) || ! post_type_exists( Submissions::TYPE ) ) {
			return $data;
		}
		$recent              = get_posts(
			array(
				'post_type'      => Submissions::TYPE,
				'post_status'    => 'private',
				'fields'         => 'ids',
				'posts_per_page' => 100,
				'date_query'     => array( array( 'after' => '-7 days' ) ),
			)
		);
		$data['submissions'] = array(
			'week'  => count( $recent ),
			'total' => (int) wp_count_posts( Submissions::TYPE )->private,
			'url'   => admin_url( 'admin.php?page=wir-mittendrin-manage#/verwalten/formulare' ),
		);
		return $data;
	}

	/**
	 * Anzahl Formulare mit eingeschalteter Speicherung.
	 */
	public static function forms_with_storage(): int {
		return count(
			get_posts(
				array(
					'post_type'      => 'vw_form',
					'post_status'    => 'publish',
					'fields'         => 'ids',
					'posts_per_page' => 100,
					'meta_key'       => 'wm_store', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- wenige Formulare.
					'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- wenige Formulare.
				)
			)
		);
	}

	/**
	 * Anzahl Personen mit veröffentlichten Kontaktdaten.
	 */
	private static function people_with_public_contact(): int {
		return count(
			get_posts(
				array(
					'post_type'      => 'vw_person',
					'post_status'    => 'publish',
					'fields'         => 'ids',
					'posts_per_page' => 200, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Zählung für die Checkliste.
					'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Checkliste der Verwaltung.
						'relation' => 'OR',
						array(
							'key'   => 'wm_publish_email',
							'value' => '1',
						),
						array(
							'key'   => 'wm_publish_phone',
							'value' => '1',
						),
					),
				)
			)
		);
	}

	/**
	 * Punkt der Checkliste.
	 *
	 * @param string $id      Kennung.
	 * @param bool   $ok      In Ordnung.
	 * @param string $title   Titel.
	 * @param string $ok_text Text, wenn in Ordnung.
	 * @param string $todo    Text, wenn nicht.
	 * @param string $level   Status, wenn nicht (warn|info).
	 * @return array{id:string,status:string,title:string,text:string}
	 */
	private static function item( string $id, bool $ok, string $title, string $ok_text, string $todo, string $level = 'warn' ): array {
		return array(
			'id'     => $id,
			'status' => $ok ? 'ok' : $level,
			'title'  => $title,
			'text'   => $ok ? $ok_text : $todo,
		);
	}

	/**
	 * Hinweis für die Übersicht.
	 *
	 * @param string $id     Kennung.
	 * @param string $title  Titel.
	 * @param string $text   Erklärung.
	 * @param string $url    Ziel.
	 * @param string $status todo|info.
	 * @return array<string,mixed>
	 */
	private static function check( string $id, string $title, string $text, string $url, string $status = 'todo' ): array {
		return array(
			'id'          => $id,
			'group'       => 'system',
			'status'      => $status,
			'title'       => $title,
			'description' => $text,
			'action'      => array(
				'label' => __( 'Open forms', 'wir-mittendrin-core' ),
				'url'   => current_user_can( 'manage_options' ) ? $url : '',
			),
		);
	}
}
