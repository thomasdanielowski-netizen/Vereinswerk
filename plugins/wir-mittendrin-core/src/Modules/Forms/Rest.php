<?php
/**
 * REST-Routen der Formulare und der Schlüsselverwaltung.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

use WirMittendrin\Core\Modules\Capabilities;
use WirMittendrin\Core\Modules\Forms\Crypto\Keyring;

defined( 'ABSPATH' ) || exit;

/**
 * - `GET  /forms/{id}/token` (öffentlich, nur veröffentlichte Formulare): frisches Token.
 * - `GET  /forms`, `POST /forms` (Formulare auflisten bzw. aus einer Art anlegen).
 * - `POST /forms/{id}/test` (Testversand, Recht zum Bearbeiten des Formulars).
 * - `GET|DELETE /forms/submissions[/{id}]` (nur mit `wir_mittendrin_manage_submissions`).
 * - `GET /keys`, `POST /keys/{action}` (nur Administration).
 *
 * Alle Antworten mit `Cache-Control: no-store, private`.
 */
final class Rest {

	public const NS = 'wir-mittendrin/v1';

	/**
	 * Routen registrieren.
	 */
	public static function routes(): void {
		$id = array(
			'id' => array(
				'type'     => 'integer',
				'required' => true,
				'minimum'  => 1,
			),
		);
		register_rest_route(
			self::NS,
			'/forms/(?P<id>\d+)/token',
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'token' ),
				'permission_callback' => array( self::class, 'published_form' ),
				'args'                => $id,
			)
		);
		register_rest_route(
			self::NS,
			'/forms',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( self::class, 'list_forms' ),
					'permission_callback' => static fn(): bool => current_user_can( 'edit_posts' ),
				),
				array(
					'methods'             => 'POST',
					'callback'            => array( self::class, 'create' ),
					'permission_callback' => static fn(): bool => current_user_can( 'publish_vw_forms' ), // phpcs:ignore WordPress.WP.Capabilities.Unknown -- Recht des Inhaltstyps (Modules\Capabilities).
					'args'                => array(
						'kind'  => array(
							'type'    => 'string',
							'enum'    => array_keys( Kinds::all() ),
							'default' => 'contact',
						),
						'title' => array(
							'type'      => 'string',
							'default'   => '',
							'maxLength' => 200,
						),
					),
				),
			)
		);
		register_rest_route(
			self::NS,
			'/forms/(?P<id>\d+)/test',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'test' ),
				'permission_callback' => static fn( \WP_REST_Request $r ): bool => current_user_can( 'edit_post', (int) $r['id'] ) && Module::TYPE === get_post_type( (int) $r['id'] ),
				'args'                => $id,
			)
		);
		register_rest_route(
			self::NS,
			'/forms/submissions',
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'submissions' ),
				'permission_callback' => array( self::class, 'can_manage_submissions' ),
				'args'                => array(
					'form' => array(
						'type'    => 'integer',
						'default' => 0,
					),
					'page' => array(
						'type'    => 'integer',
						'default' => 1,
						'minimum' => 1,
					),
				),
			)
		);
		register_rest_route(
			self::NS,
			'/forms/submissions/(?P<id>\d+)',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( self::class, 'submission' ),
					'permission_callback' => array( self::class, 'can_manage_submissions' ),
					'args'                => $id,
				),
				array(
					'methods'             => 'DELETE',
					'callback'            => array( self::class, 'delete_submission' ),
					'permission_callback' => array( self::class, 'can_manage_submissions' ),
					'args'                => $id,
				),
			)
		);
		register_rest_route(
			self::NS,
			'/keys',
			array(
				'methods'             => 'GET',
				'callback'            => array( self::class, 'keys' ),
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
			)
		);
		register_rest_route(
			self::NS,
			'/keys/(?P<action>rotate-dek|rotate-kek|recovery|restore)',
			array(
				'methods'             => 'POST',
				'callback'            => array( self::class, 'key_action' ),
				'permission_callback' => static fn(): bool => current_user_can( 'manage_options' ),
				'args'                => array(
					'key' => array(
						'type'      => 'string',
						'default'   => '',
						'maxLength' => 200,
					),
				),
			)
		);
	}

	/**
	 * Öffentlich nur für veröffentlichte Formulare.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function published_form( \WP_REST_Request $request ): bool {
		$post = get_post( (int) $request['id'] );
		return $post instanceof \WP_Post && Module::TYPE === $post->post_type && 'publish' === $post->post_status;
	}

	/**
	 * Recht für Einsendungen.
	 */
	public static function can_manage_submissions(): bool {
		return current_user_can( Capabilities::SUBMISSIONS );
	}

	/**
	 * Frisches Token.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function token( \WP_REST_Request $request ): \WP_REST_Response {
		return self::respond(
			array(
				'token' => Token::issue( (int) $request['id'], true ),
				'pow'   => Settings::pow_bits(),
			)
		);
	}

	/**
	 * Formulare zur Auswahl im Block.
	 */
	public static function list_forms(): \WP_REST_Response {
		$out = array();
		foreach ( get_posts(
			array(
				'post_type'      => Module::TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		) as $post ) {
			$out[] = array(
				'id'    => $post->ID,
				'title' => wp_strip_all_tags( get_the_title( $post ) ),
				'kind'  => (string) get_post_meta( $post->ID, 'wm_form_kind', true ),
				'edit'  => current_user_can( 'edit_post', $post->ID ) ? get_edit_post_link( $post->ID, 'raw' ) : '',
			);
		}
		$kinds = array();
		foreach ( Kinds::all() as $key => $kind ) {
			$kinds[] = array( 'id' => $key ) + $kind;
		}
		return self::respond(
			array(
				'forms' => $out,
				'kinds' => $kinds,
			)
		);
	}

	/**
	 * Formular aus einer Art anlegen.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function create( \WP_REST_Request $request ) {
		$id = Kinds::create( (string) $request['kind'], (string) $request['title'] );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		return self::respond(
			array(
				'id'      => (int) $id,
				'title'   => get_the_title( (int) $id ),
				'editUrl' => get_edit_post_link( (int) $id, 'raw' ),
			),
			201
		);
	}

	/**
	 * Testversand.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function test( \WP_REST_Request $request ): \WP_REST_Response {
		$form = get_post( (int) $request['id'] );
		return self::respond( $form instanceof \WP_Post ? Mailer::test( $form ) : array( 'sent' => false ) );
	}

	/**
	 * Einsendungen auflisten.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 */
	public static function submissions( \WP_REST_Request $request ): \WP_REST_Response {
		return self::respond( Submissions::list( (int) $request['form'], (int) $request['page'] ) + array( 'storage' => Keyring::status() ) );
	}

	/**
	 * Eine Einsendung.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function submission( \WP_REST_Request $request ) {
		$post = get_post( (int) $request['id'] );
		if ( ! $post instanceof \WP_Post || Submissions::TYPE !== $post->post_type ) {
			return new \WP_Error( 'wir_mittendrin_not_found', __( 'Submission not found.', 'wir-mittendrin-core' ), array( 'status' => 404 ) );
		}
		return self::respond( Submissions::item( $post ) );
	}

	/**
	 * Eine Einsendung löschen.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function delete_submission( \WP_REST_Request $request ) {
		$post = get_post( (int) $request['id'] );
		if ( ! $post instanceof \WP_Post || Submissions::TYPE !== $post->post_type ) {
			return new \WP_Error( 'wir_mittendrin_not_found', __( 'Submission not found.', 'wir-mittendrin-core' ), array( 'status' => 404 ) );
		}
		wp_delete_post( $post->ID, true );
		return self::respond( array( 'deleted' => true ) );
	}

	/**
	 * Status der Schlüssel.
	 */
	public static function keys(): \WP_REST_Response {
		return self::respond( Keyring::status() + array( 'stored' => (int) wp_count_posts( Submissions::TYPE )->private ) );
	}

	/**
	 * Aktion der Schlüsselverwaltung.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 * @return \WP_REST_Response|\WP_Error
	 */
	public static function key_action( \WP_REST_Request $request ) {
		switch ( (string) $request['action'] ) {
			case 'rotate-dek':
				$id = Keyring::rotate_dek();
				if ( null === $id ) {
					return self::locked();
				}
				Submissions::reencrypt_batch();
				return self::respond( Keyring::status() );
			case 'rotate-kek':
				return Keyring::rotate_kek() ? self::respond( Keyring::status() ) : self::locked();
			case 'recovery':
				$key = Keyring::create_recovery_key();
				return null === $key ? self::locked() : self::respond( array( 'recoveryKey' => $key ) + Keyring::status() );
			default:
				$result = Keyring::restore( (string) $request['key'] );
				if ( is_wp_error( $result ) ) {
					$result->add_data( array( 'status' => 400 ) );
					return $result;
				}
				return self::respond( array( 'restored' => $result ) + Keyring::status() );
		}//end switch
	}

	/**
	 * Fehler „gesperrt“.
	 */
	private static function locked(): \WP_Error {
		return new \WP_Error( 'wir_mittendrin_keyring_locked', __( 'The encryption key does not match the stored data. Nothing was changed. Restore the previous key or use the recovery key.', 'wir-mittendrin-core' ), array( 'status' => 409 ) );
	}

	/**
	 * Antwort, die nicht gecacht wird.
	 *
	 * @param array<string,mixed> $data   Daten.
	 * @param int                 $status Status.
	 */
	private static function respond( array $data, int $status = 200 ): \WP_REST_Response {
		$response = new \WP_REST_Response( $data, $status );
		$response->header( 'Cache-Control', 'no-store, private, max-age=0' );
		$response->header( 'X-Robots-Tag', 'noindex' );
		return $response;
	}
}
