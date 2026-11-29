<?php
/**
 * Versand über wp_mail (A25.28–30, A25.32, A25.36).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Benachrichtigung an die Empfänger, optionale Bestätigung an die einsendende Person und
 * Testversand. Versand immer über `wp_mail()`, damit SMTP-Plugins greifen. Kopfzeilen werden nur
 * aus geprüften Werten ohne Zeilenumbrüche gebildet (keine Header-Injection). Die Bestätigung
 * enthält nur den eingestellten Text, keine Eingaben – sonst ließe sich das Formular als
 * Spam-Verteiler missbrauchen.
 */
final class Mailer {

	public const FAILED = 'wir_mittendrin_form_mail_failed';

	/**
	 * Empfänger eines Formulars: eigene Angabe, sonst Standard, sonst Vereins- bzw. Webseitenadresse.
	 *
	 * @param int $form_id Formular.
	 * @return list<string>
	 */
	public static function recipients( int $form_id ): array {
		$out = self::parse_addresses( (string) get_post_meta( $form_id, 'wm_recipients', true ) );
		if ( ! $out ) {
			$out = self::parse_addresses( (string) Settings::get( 'default_recipient' ) );
		}
		if ( ! $out ) {
			$org = class_exists( Kernel::class ) ? (string) Kernel::instance()->store->get( 'organization', 'email' ) : '';
			$out = self::parse_addresses( '' !== $org ? $org : (string) get_option( 'admin_email' ) );
		}
		return $out;
	}

	/**
	 * Adressliste prüfen (Komma, Semikolon oder Zeilen).
	 *
	 * @param string $value Eingabe.
	 * @return list<string>
	 */
	public static function parse_addresses( string $value ): array {
		$out = array();
		foreach ( (array) preg_split( '/[\s,;]+/', $value ) as $address ) {
			$address = sanitize_email( (string) $address );
			if ( '' !== $address && is_email( $address ) && ! in_array( $address, $out, true ) ) {
				$out[] = $address;
			}
		}
		return array_slice( $out, 0, 10 );
	}

	/**
	 * Wert für eine Kopfzeile: leer, wenn er Zeilenumbrüche oder Steuerzeichen enthält.
	 *
	 * @param string $value Wert.
	 */
	public static function header_value( string $value ): string {
		if ( 1 === preg_match( '/[\r\n\0]|%0[ad]/i', $value ) ) {
			return '';
		}
		return trim( preg_replace( '/[\x00-\x1f\x7f]/', '', $value ) );
	}

	/**
	 * Benachrichtigung an die Empfänger.
	 *
	 * @param \WP_Post                          $form   Formular.
	 * @param list<array<string,mixed>>         $fields Felder.
	 * @param array<string,string|list<string>> $values Werte.
	 * @param bool                              $stored Gespeichert (Hinweis im Text).
	 */
	public static function notify( \WP_Post $form, array $fields, array $values, bool $stored ): bool {
		$site    = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		$subject = self::header_value(
			/* translators: 1: website name, 2: form title. */
			sprintf( __( '[%1$s] New message via “%2$s”', 'wir-mittendrin-core' ), $site, wp_strip_all_tags( get_the_title( $form ) ) )
		);
		$lines = array();
		foreach ( $fields as $field ) {
			if ( 'privacy' === $field['type'] ) {
				continue;
			}
			$value   = $values[ $field['name'] ] ?? '';
			$value   = is_array( $value ) ? implode( ', ', $value ) : $value;
			$value   = in_array( $field['type'], array( 'checkbox' ), true ) ? ( '1' === $value ? __( 'yes', 'wir-mittendrin-core' ) : __( 'no', 'wir-mittendrin-core' ) ) : $value;
			$lines[] = ( '' !== $field['label'] ? $field['label'] : $field['name'] ) . ":\n" . ( '' === $value ? '–' : $value ) . "\n";
		}
		$lines[] = '—';
		/* translators: %s: page address. */
		$lines[] = sprintf( __( 'Sent from: %s', 'wir-mittendrin-core' ), self::source_url() );
		$lines[] = $stored
			? __( 'A copy is stored encrypted in the administration of the website (Manage website › Forms).', 'wir-mittendrin-core' )
			: __( 'This message is not stored on the website.', 'wir-mittendrin-core' );
		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
		$email   = Definition::email_field( $fields );
		$reply   = null === $email ? '' : self::header_value( (string) ( $values[ $email ] ?? '' ) );
		if ( '' !== $reply && is_email( $reply ) ) {
			$headers[] = 'Reply-To: ' . $reply;
		}
		return self::send( self::recipients( $form->ID ), $subject, implode( "\n", $lines ), $headers );
	}

	/**
	 * Bestätigung an die einsendende Person (nur der eingestellte Text).
	 *
	 * @param \WP_Post                          $form   Formular.
	 * @param list<array<string,mixed>>         $fields Felder.
	 * @param array<string,string|list<string>> $values Werte.
	 */
	public static function confirm( \WP_Post $form, array $fields, array $values ): bool {
		if ( ! get_post_meta( $form->ID, 'wm_confirmation_mail', true ) ) {
			return true;
		}
		$email = Definition::email_field( $fields );
		$to    = null === $email ? '' : self::header_value( (string) ( $values[ $email ] ?? '' ) );
		if ( '' === $to || ! is_email( $to ) ) {
			return true;
		}
		$site = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		$text = trim( (string) get_post_meta( $form->ID, 'wm_confirmation_text', true ) );
		if ( '' === $text ) {
			/* translators: %s: website name. */
			$text = sprintf( __( "Thank you for your message. We have received it and will get back to you as soon as possible.\n\nKind regards\n%s", 'wir-mittendrin-core' ), $site );
		}
		/* translators: %s: website name. */
		$subject = self::header_value( sprintf( __( 'Your message to %s', 'wir-mittendrin-core' ), $site ) );
		return self::send( array( $to ), $subject, wp_strip_all_tags( $text ), array( 'Content-Type: text/plain; charset=UTF-8' ) );
	}

	/**
	 * Testversand an die Empfänger (aus dem Editor).
	 *
	 * @param \WP_Post $form Formular.
	 * @return array{sent:bool,recipients:list<string>}
	 */
	public static function test( \WP_Post $form ): array {
		$to   = self::recipients( $form->ID );
		$site = wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
		/* translators: 1: website name, 2: form title. */
		$subject = self::header_value( sprintf( __( '[%1$s] Test message for “%2$s”', 'wir-mittendrin-core' ), $site, wp_strip_all_tags( get_the_title( $form ) ) ) );
		$body    = __( 'This is a test message. If you can read it, messages from this form reach you.', 'wir-mittendrin-core' );
		return array(
			'sent'       => self::send( $to, $subject, $body, array( 'Content-Type: text/plain; charset=UTF-8' ) ),
			'recipients' => $to,
		);
	}

	/**
	 * Senden und Fehlschläge vermerken (Hinweis im Cockpit).
	 *
	 * @param string[] $to      Empfänger.
	 * @param string   $subject Betreff.
	 * @param string   $body    Text.
	 * @param string[] $headers Kopfzeilen.
	 */
	private static function send( array $to, string $subject, string $body, array $headers ): bool {
		if ( ! $to || '' === $subject ) {
			return false;
		}
		$ok = (bool) wp_mail( $to, $subject, $body, $headers );
		if ( $ok ) {
			delete_option( self::FAILED );
		} else {
			update_option( self::FAILED, time(), false );
		}
		return $ok;
	}

	/**
	 * Adresse der Seite, von der gesendet wurde.
	 */
	private static function source_url(): string {
		$url = wp_get_referer();
		return is_string( $url ) && '' !== $url ? esc_url_raw( $url ) : home_url( '/' );
	}
}
