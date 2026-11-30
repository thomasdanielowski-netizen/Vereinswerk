<?php
/**
 * Nur Testumgebung: E-Mails an den SMTP-Testempfänger (tools/local-env/smtp-sink.mjs) auf
 * 127.0.0.1:2525 schicken, wenn er läuft. Sonst bleibt der normale Versand unverändert.
 *
 * @package WirMittendrin
 */

add_action(
	'phpmailer_init',
	static function ( $phpmailer ): void {
		if ( defined( 'WPMS_ON' ) || class_exists( 'WPMailSMTP\\Core' ) ) {
			return;
			// WP Mail SMTP richtet den Versand selbst ein (Kompatibilitätstest).
		}
		$port = (int) ( getenv( 'WM_SMTP_PORT' ) ? getenv( 'WM_SMTP_PORT' ) : 2525 );
		$sock = @fsockopen( '127.0.0.1', $port, $errno, $errstr, 0.2 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged,WordPress.WP.AlternativeFunctions.file_system_operations_fsockopen -- nur Testumgebung.
		if ( ! $sock ) {
			return;
		}
		fclose( $sock ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- nur Testumgebung.
		$phpmailer->isSMTP();
		$phpmailer->Host        = '127.0.0.1'; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer.
		$phpmailer->Port        = $port; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer.
		$phpmailer->SMTPAuth    = false; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer.
		$phpmailer->SMTPAutoTLS = false; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- PHPMailer.
	}
);

// „wordpress@localhost“ lehnt PHPMailer als ungültig ab; die Testumgebung hat keine Domain.
add_filter(
	'wp_mail_from',
	static fn( string $from ): string => str_ends_with( $from, '@localhost' ) ? 'wordpress@localhost.test' : $from
);
