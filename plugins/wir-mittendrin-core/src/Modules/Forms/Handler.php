<?php
/**
 * Absenden eines Formulars (normaler POST an die eigene Seite; ADR-006, Plan §13.3).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

defined( 'ABSPATH' ) || exit;

/**
 * Das Formular wird – mit und ohne JavaScript – per POST an die Seite geschickt, auf der es steht.
 * Bei Fehlern zeigt dieselbe Seite die Meldungen und die Eingaben wieder an (nichts geht
 * verloren, nichts wird zwischengespeichert). Nach Erfolg folgt eine Weiterleitung (POST →
 * Redirect → GET), damit Neuladen nicht erneut sendet. Antworten auf POST und die
 * Bestätigungsseite werden nicht gecacht.
 */
final class Handler {

	/**
	 * Ergebnisse dieser Anfrage je Formular.
	 *
	 * @var array<int,array{status:string,message:string,errors:array<string,string>,values:array<string,mixed>}>
	 */
	private static array $results = array();

	/**
	 * Ergebnis für ein Formular (für die Ausgabe).
	 *
	 * @param int $form_id Formular.
	 * @return array{status:string,message:string,errors:array<string,string>,values:array<string,mixed>}|null
	 */
	public static function result( int $form_id ): ?array {
		if ( isset( self::$results[ $form_id ] ) ) {
			return self::$results[ $form_id ];
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige der Bestätigung.
		if ( isset( $_GET['wm-sent'] ) && absint( $_GET['wm-sent'] ) === $form_id ) {
			return array(
				'status'  => 'sent',
				'message' => self::confirmation( $form_id ),
				'errors'  => array(),
				'values'  => array(),
			);
		}
		return null;
	}

	/**
	 * Ergebnis setzen (Tests).
	 *
	 * @param int                                                                                             $form_id Formular.
	 * @param array{status:string,message:string,errors:array<string,string>,values:array<string,mixed>}|null $result  Ergebnis.
	 */
	public static function set_result( int $form_id, ?array $result ): void {
		if ( null === $result ) {
			unset( self::$results[ $form_id ] );
			return;
		}
		self::$results[ $form_id ] = $result;
	}

	/**
	 * Vor der Ausgabe: POST verarbeiten, Bestätigungsseite nicht cachen.
	 */
	public static function template_redirect(): void {
		// phpcs:disable WordPress.Security.NonceVerification -- eigenes, cachefestes Token (Token::verify()).
		if ( isset( $_GET['wm-sent'] ) ) {
			\WirMittendrin\Core\Modules\Integrations::no_cache();
		}
		$method = isset( $_SERVER['REQUEST_METHOD'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) ) : 'GET';
		if ( 'POST' !== $method || ! isset( $_POST['wm_form'] ) ) {
			return;
		}
		\WirMittendrin\Core\Modules\Integrations::no_cache();
		$form_id = absint( $_POST['wm_form'] );
		$result  = self::process( $form_id, $_POST, $_SERVER );
		// phpcs:enable
		if ( 'sent' === $result['status'] ) {
			wp_safe_redirect( add_query_arg( 'wm-sent', $form_id, self::current_url() ) . '#wm-form-' . $form_id, 303 );
			exit;
		}
		self::$results[ $form_id ] = $result;
	}

	/**
	 * Einsendung verarbeiten.
	 *
	 * @param int                 $form_id Formular.
	 * @param array<string,mixed> $post    Formulardaten (ungefiltert).
	 * @param array<string,mixed> $server  Server-Angaben.
	 * @param int|null            $now     Zeitpunkt (Tests).
	 * @return array{status:string,message:string,errors:array<string,string>,values:array<string,mixed>,stored?:bool}
	 */
	public static function process( int $form_id, array $post, array $server, ?int $now = null ): array {
		$form = get_post( $form_id );
		if ( ! $form instanceof \WP_Post || Module::TYPE !== $form->post_type || 'publish' !== $form->post_status ) {
			return self::fail( __( 'This form is not available.', 'wir-mittendrin-core' ), array(), array() );
		}
		$fields = Definition::fields( $form_id );
		$input  = isset( $post['wm'] ) && is_array( $post['wm'] ) ? $post['wm'] : array();
		$check  = Validator::validate( $fields, $input );
		$guard  = Guard::check( $form_id, $post, $server, $now );
		if ( ! $guard['ok'] ) {
			if ( $guard['silent'] ) {
				return self::sent( $form_id, false );
			}
			return self::fail( Guard::message( $guard['code'] ), array(), $check['values'], 'blocked' );
		}
		if ( $check['errors'] ) {
			return self::fail( __( 'Please check the marked fields.', 'wir-mittendrin-core' ), $check['errors'], $check['values'], 'invalid' );
		}
		Guard::count( $form_id, $server, $now );
		Token::consume( (string) $guard['token']['nonce'] );

		$stored = false;
		if ( get_post_meta( $form_id, 'wm_store', true ) ) {
			$stored = ! is_wp_error( Submissions::store( $form, $fields, $check['values'], $now ) );
		}
		$mailed = Mailer::notify( $form, $fields, $check['values'], $stored );
		if ( ! $mailed && ! $stored ) {
			return self::fail( __( 'Your message could not be sent because of a technical problem. Your entries are still here – please try again later or contact us another way.', 'wir-mittendrin-core' ), array(), $check['values'], 'error' );
		}
		Mailer::confirm( $form, $fields, $check['values'] );
		/**
		 * Nach dem Absenden (z. B. für eine Mitgliederverwaltung). Enthält personenbezogene Daten.
		 *
		 * @param int                 $form_id Formular.
		 * @param array<string,mixed> $values  Bereinigte Werte.
		 * @param bool                $stored  Gespeichert.
		 */
		do_action( 'wir_mittendrin_form_submitted', $form_id, $check['values'], $stored );
		return self::sent( $form_id, $stored );
	}

	/**
	 * Bestätigungstext eines Formulars.
	 *
	 * @param int $form_id Formular.
	 */
	public static function confirmation( int $form_id ): string {
		$text = trim( (string) get_post_meta( $form_id, 'wm_confirmation_message', true ) );
		return '' !== $text ? $text : __( 'Thank you! Your message has been sent.', 'wir-mittendrin-core' );
	}

	/**
	 * Erfolg.
	 *
	 * @param int  $form_id Formular.
	 * @param bool $stored  Gespeichert.
	 * @return array{status:string,message:string,errors:array<string,string>,values:array<string,mixed>,stored:bool}
	 */
	private static function sent( int $form_id, bool $stored ): array {
		return array(
			'status'  => 'sent',
			'message' => self::confirmation( $form_id ),
			'errors'  => array(),
			'values'  => array(),
			'stored'  => $stored,
		);
	}

	/**
	 * Misserfolg (Eingaben bleiben erhalten).
	 *
	 * @param string               $message Meldung.
	 * @param array<string,string> $errors  Fehler je Feld.
	 * @param array<string,mixed>  $values  Eingaben.
	 * @param string               $status  Status.
	 * @return array{status:string,message:string,errors:array<string,string>,values:array<string,mixed>}
	 */
	private static function fail( string $message, array $errors, array $values, string $status = 'error' ): array {
		return array(
			'status'  => $status,
			'message' => $message,
			'errors'  => $errors,
			'values'  => $values,
		);
	}

	/**
	 * Adresse der aktuellen Seite ohne Formular-Parameter.
	 */
	private static function current_url(): string {
		$uri  = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
		$base = rtrim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
		if ( '' !== $base && str_starts_with( $uri, $base ) ) {
			$uri = substr( $uri, strlen( $base ) );
		}
		$url = remove_query_arg( 'wm-sent', home_url( $uri ) );
		return (string) wp_validate_redirect( $url, home_url( '/' ) );
	}
}
