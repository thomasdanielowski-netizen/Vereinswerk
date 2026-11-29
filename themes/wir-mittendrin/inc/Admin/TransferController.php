<?php
/**
 * REST: Export und Import (`wir-mittendrin/v1/transfer`), E02.23, A36.
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Kernel\V1\Transfer\Envelope;
use WirMittendrin\Kernel\V1\Transfer\SettingsTransfer;
use WirMittendrin\Theme\Design\DesignManager;
use WP_Error;
use WP_REST_Request;
use WP_REST_Response;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Bildschirm „Webseite verwalten › Import und Export“ (ADR-020: nur „Webseite verwalten“).
 * Einzelne Bereiche prüfen zusätzlich ihre eigene Berechtigung.
 */
final class TransferController {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
	}

	/**
	 * Routen.
	 */
	public static function routes(): void {
		$perm = static fn() => Capabilities::can( 'manage' );
		register_rest_route(
			'wir-mittendrin/v1',
			'/transfer',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'index' ),
				'permission_callback' => $perm,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/transfer/export',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( self::class, 'export' ),
				'permission_callback' => $perm,
				'args'                => array(
					'type'     => array(
						'type'     => 'string',
						'enum'     => array( 'settings', 'design', 'patterns' ),
						'required' => true,
					),
					'sections' => array(
						'type'    => 'array',
						'items'   => array(
							'type'    => 'string',
							'pattern' => '^[a-z0-9-]{2,40}$',
						),
						'default' => array(),
					),
					'design'   => array(
						'type'    => 'string',
						'pattern' => '^[a-z0-9-]*$',
						'default' => '',
					),
				),
			)
		);
		foreach ( array( 'preview', 'import' ) as $action ) {
			register_rest_route(
				'wir-mittendrin/v1',
				'/transfer/' . $action,
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( self::class, $action ),
					'permission_callback' => $perm,
					'args'                => array(
						'file'    => array(
							'type'      => 'string',
							'required'  => true,
							'maxLength' => Envelope::MAX_BYTES,
						),
						'choices' => array(
							'type'                 => 'object',
							'default'              => array(),
							'additionalProperties' => array(
								'type' => 'string',
								'enum' => array( SettingsTransfer::APPLY, SettingsTransfer::MERGE, SettingsTransfer::SKIP ),
							),
						),
					),
				)
			);
		}//end foreach
	}

	/**
	 * Was lässt sich exportieren?
	 */
	public static function index(): WP_REST_Response {
		$designs = array();
		foreach ( DesignManager::designs() as $slug => $design ) {
			$designs[] = array(
				'slug'   => $slug,
				'title'  => $design['title'],
				'active' => DesignManager::active() === $slug,
			);
		}
		$patterns = wp_count_posts( 'wp_block' );
		return self::no_store(
			new WP_REST_Response(
				array(
					'sections' => self::settings()->sections(),
					'designs'  => Capabilities::can( 'design' ) ? $designs : array(),
					'patterns' => (int) ( $patterns->publish ?? 0 ),
				)
			)
		);
	}

	/**
	 * Export-Datei erzeugen.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function export( WP_REST_Request $request ) {
		switch ( (string) $request['type'] ) {
			case 'design':
				if ( ! Capabilities::can( 'design' ) ) {
					return self::forbidden();
				}
				$slug   = '' === (string) $request['design'] ? DesignManager::active() : (string) $request['design'];
				$design = DesignManager::export( $slug );
				if ( is_wp_error( $design ) ) {
					return $design;
				}
				$file = Envelope::create( Envelope::DESIGN, $design );
				break;
			case 'patterns':
				$file = Envelope::create( Envelope::PATTERNS, array( 'patterns' => PatternTransfer::export() ) );
				break;
			default:
				$file = self::settings()->export( array_map( 'strval', (array) $request['sections'] ) );
		}
		return self::no_store( new WP_REST_Response( $file ) );
	}

	/**
	 * Vorschau eines Imports.
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function preview( WP_REST_Request $request ) {
		$file = Envelope::parse( (string) $request['file'] );
		if ( is_wp_error( $file ) ) {
			return $file;
		}
		switch ( $file['format'] ) {
			case Envelope::DESIGN:
				$items = array(
					'design' => Capabilities::can( 'design' )
						? DesignManager::import_preview( $file['payload'] )
						: array(
							'label'  => __( 'Design', 'wir-mittendrin' ),
							'status' => 'error',
							'errors' => array( __( 'You are not allowed to change the design.', 'wir-mittendrin' ) ),
						),
				);
				break;
			case Envelope::PATTERNS:
				$items = array( 'patterns' => PatternTransfer::preview( $file['payload'] ) );
				break;
			default:
				$items = self::settings()->preview( $file['payload'] )['sections'];
		}
		return self::no_store(
			new WP_REST_Response(
				array(
					'format'     => $file['format'],
					'generator'  => $file['generator'],
					'exportedAt' => $file['exported_at'],
					'siteLocale' => $file['site_locale'],
					'items'      => $items,
				)
			)
		);
	}

	/**
	 * Import ausführen (Auswahl je Bereich).
	 *
	 * @param WP_REST_Request $request Anfrage.
	 * @return WP_REST_Response|WP_Error
	 */
	public static function import( WP_REST_Request $request ) {
		$file = Envelope::parse( (string) $request['file'] );
		if ( is_wp_error( $file ) ) {
			return $file;
		}
		$choices = array_map( 'strval', (array) $request['choices'] );
		switch ( $file['format'] ) {
			case Envelope::DESIGN:
				if ( SettingsTransfer::SKIP === ( $choices['design'] ?? SettingsTransfer::SKIP ) ) {
					$results = array( 'design' => self::result( 'skipped', __( 'Skipped.', 'wir-mittendrin' ) ) );
					break;
				}
				if ( ! Capabilities::can( 'design' ) ) {
					return self::forbidden();
				}
				$done    = DesignManager::import( $file['payload'] );
				$results = array(
					'design' => is_wp_error( $done )
						? self::result( 'error', $done->get_error_message() )
						: self::result( 'applied', __( 'Imported. The previous state was saved and can be restored.', 'wir-mittendrin' ) ),
				);
				break;
			case Envelope::PATTERNS:
				$results = array(
					'patterns' => SettingsTransfer::SKIP === ( $choices['patterns'] ?? SettingsTransfer::SKIP )
						? self::result( 'skipped', __( 'Skipped.', 'wir-mittendrin' ) )
						: PatternTransfer::import( $file['payload'] ),
				);
				break;
			default:
				$results = self::settings()->import( $file['payload'], $choices );
		}//end switch
		/**
		 * Ein Import wurde ausgeführt.
		 *
		 * @param string                          $format  Format der Datei.
		 * @param array<string,array<string,mixed>> $results Ergebnis je Bereich.
		 */
		do_action( 'wir_mittendrin_imported', $file['format'], $results );
		return self::no_store( new WP_REST_Response( array( 'results' => $results ) ) );
	}

	/**
	 * Einstellungs-Übertragung des Kerns.
	 */
	private static function settings(): SettingsTransfer {
		$kernel = Kernel::instance();
		return new SettingsTransfer( $kernel->registry, $kernel->store );
	}

	/**
	 * Ergebnis.
	 *
	 * @param string $status  Status.
	 * @param string $message Meldung.
	 * @return array{status:string,message:string,changed:int}
	 */
	private static function result( string $status, string $message ): array {
		return array(
			'status'  => $status,
			'message' => $message,
			'changed' => 0,
		);
	}

	/**
	 * Keine Berechtigung.
	 */
	private static function forbidden(): WP_Error {
		return new WP_Error( 'rest_forbidden', __( 'You are not allowed to change the design.', 'wir-mittendrin' ), array( 'status' => 403 ) );
	}

	/**
	 * Antworten nicht zwischenspeichern (enthalten Einstellungen).
	 *
	 * @param WP_REST_Response $response Antwort.
	 */
	private static function no_store( WP_REST_Response $response ): WP_REST_Response {
		$response->header( 'Cache-Control', 'private, no-store' );
		return $response;
	}
}
