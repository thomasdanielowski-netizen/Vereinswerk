<?php
/**
 * Export und Import der Einstellungen (A36.01–12): Bereiche wählbar, Vorschau je
 * Bereich, „Übernehmen / Überspringen / Zusammenführen“, Sicherung vor jedem Import.
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Transfer;

use WirMittendrin\Kernel\V1\Settings\ConflictException;
use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;
use WP_Error;

defined( 'ABSPATH' ) || exit;

/**
 * Einstellungen aus der Registry übertragen.
 *
 * - Nur Bereiche, für die die Person das Recht hat.
 * - Unbekannte Schlüssel (andere Version) werden gemeldet und nicht übernommen.
 * - Werte mit Verweis auf Inhalte dieser Installation (`ref`) bleiben unverändert.
 * - Geschrieben wird über den Store (Entwurf, Veröffentlichen): Vorher sichert der
 *   Store automatisch den bisherigen Stand (letzte 10, A36.05).
 */
final class SettingsTransfer {

	public const APPLY = 'apply';
	public const MERGE = 'merge';
	public const SKIP  = 'skip';

	/**
	 * Konstruktor.
	 *
	 * @param Registry $registry Registry.
	 * @param Store    $store    Speicher.
	 */
	public function __construct( private readonly Registry $registry, private readonly Store $store ) {}

	/**
	 * Bereiche, die die aktuelle Person übertragen darf.
	 *
	 * @return array<string,string> Bereich => Bezeichnung.
	 */
	public function sections(): array {
		$out = array();
		foreach ( $this->registry->sections() as $id => $section ) {
			if ( current_user_can( $section['capability'] ) ) {
				$out[ $id ] = (string) $section['label'];
			}
		}
		return $out;
	}

	/**
	 * Export der veröffentlichten Werte.
	 *
	 * @param string[] $sections Gewünschte Bereiche (leer = alle erlaubten).
	 * @return array<string,mixed> Hülle (Envelope::SETTINGS).
	 */
	public function export( array $sections = array() ): array {
		$allowed = $this->sections();
		$ids     = array() === $sections ? array_keys( $allowed ) : array_values( array_intersect( $sections, array_keys( $allowed ) ) );
		$out     = array();
		foreach ( $ids as $id ) {
			$out[ $id ] = $this->store->published( $id );
		}
		return Envelope::create( Envelope::SETTINGS, array( 'sections' => $out ) );
	}

	/**
	 * Vorschau: was würde sich je Bereich ändern?
	 *
	 * @param array<string,mixed> $payload Payload einer geprüften Hülle.
	 * @return array<string,mixed>
	 */
	public function preview( array $payload ): array {
		$out = array();
		foreach ( $this->incoming_sections( $payload ) as $id => $values ) {
			$out[ $id ] = $this->section_preview( $id, $values );
		}
		return array( 'sections' => $out );
	}

	/**
	 * Import mit Wahl je Bereich.
	 *
	 * @param array<string,mixed>  $payload Payload einer geprüften Hülle.
	 * @param array<string,string> $choices Bereich => apply|merge|skip (fehlend = skip).
	 * @return array<string,array{status:string,message:string,changed:int}>
	 */
	public function import( array $payload, array $choices ): array {
		$results = array();
		foreach ( $this->incoming_sections( $payload ) as $id => $values ) {
			$mode = $choices[ $id ] ?? self::SKIP;
			if ( ! in_array( $mode, array( self::APPLY, self::MERGE ), true ) ) {
				$results[ $id ] = $this->result( 'skipped', __( 'Skipped.', 'wir-mittendrin-kernel' ) );
				continue;
			}
			$results[ $id ] = $this->import_section( $id, $values, $mode );
		}
		return $results;
	}

	/**
	 * Bereiche der Datei, gefiltert auf bekannte.
	 *
	 * @param array<string,mixed> $payload Payload.
	 * @return array<string,array<string,mixed>> Bereich => Werte (unbekannte Bereiche mit Wert null).
	 */
	private function incoming_sections( array $payload ): array {
		$out = array();
		foreach ( (array) ( $payload['sections'] ?? array() ) as $id => $values ) {
			$id = (string) $id;
			if ( preg_match( '/^[a-z0-9-]{2,40}$/', $id ) ) {
				$out[ $id ] = is_array( $values ) ? $values : array();
			}
		}
		return $out;
	}

	/**
	 * Vorschau eines Bereichs.
	 *
	 * @param string              $id     Bereich.
	 * @param array<string,mixed> $values Werte aus der Datei.
	 * @return array<string,mixed>
	 */
	private function section_preview( string $id, array $values ): array {
		$section = $this->registry->section( $id );
		if ( null === $section ) {
			return array(
				'label'    => $id,
				'status'   => 'unknown',
				'allowed'  => false,
				'changes'  => array(),
				'warnings' => array( __( 'This area does not exist here (for example a module of the companion plugin that is not installed). It is skipped.', 'wir-mittendrin-kernel' ) ),
				'errors'   => array(),
			);
		}
		$allowed  = current_user_can( $section['capability'] );
		$settings = $this->registry->settings( $id );
		$current  = $this->store->published( $id );
		$warnings = array();
		$errors   = array();
		$unknown  = array_diff( array_keys( $values ), array_keys( $settings ) );
		if ( $unknown ) {
			/* translators: %s: list of setting keys. */
			$warnings[] = sprintf( __( 'Not known in this version and therefore not imported: %s', 'wir-mittendrin-kernel' ), implode( ', ', $unknown ) );
		}
		foreach ( $this->registry->references( $id ) as $key => $ref ) {
			if ( array_key_exists( $key, $values ) && $values[ $key ] !== $settings[ $key ]['default'] && $values[ $key ] !== $current[ $key ] ) {
				$warnings[] = sprintf(
					/* translators: %s: setting label. */
					'attachment' === $ref ? __( '“%s” refers to an image of the other website and is not imported. Choose the image here again.', 'wir-mittendrin-kernel' ) : __( '“%s” refers to a page of the other website and is not imported. Choose the page here again.', 'wir-mittendrin-kernel' ),
					$settings[ $key ]['label']
				);
			}
		}
		if ( $this->has_draft( $id ) ) {
			$errors[] = __( 'There is an unpublished draft in this area. Publish or discard it first.', 'wir-mittendrin-kernel' );
		}
		$changes = array();
		foreach ( array( self::APPLY, self::MERGE ) as $mode ) {
			$target = $this->target( $id, $values, $mode );
			if ( is_wp_error( $target ) ) {
				$errors[] = $target->get_error_message();
				break;
			}
			$changes[ $mode ] = array();
			foreach ( $target as $key => $value ) {
				if ( $value !== $current[ $key ] ) {
					$changes[ $mode ][] = array(
						'key'      => $key,
						'label'    => (string) $settings[ $key ]['label'],
						'current'  => $current[ $key ],
						'incoming' => $value,
					);
				}
			}
		}
		$count = count( $changes[ self::APPLY ] ?? array() );
		return array(
			'label'    => (string) $section['label'],
			'status'   => $errors ? 'error' : ( 0 === $count ? 'same' : 'changed' ),
			'allowed'  => $allowed,
			'changes'  => $changes,
			'warnings' => $warnings,
			'errors'   => $allowed ? $errors : array( __( 'You are not allowed to change this area.', 'wir-mittendrin-kernel' ) ),
		);
	}

	/**
	 * Einen Bereich importieren.
	 *
	 * @param string              $id     Bereich.
	 * @param array<string,mixed> $values Werte aus der Datei.
	 * @param string              $mode   apply|merge.
	 * @return array{status:string,message:string,changed:int}
	 */
	private function import_section( string $id, array $values, string $mode ): array {
		$section = $this->registry->section( $id );
		if ( null === $section ) {
			return $this->result( 'skipped', __( 'This area does not exist here.', 'wir-mittendrin-kernel' ) );
		}
		if ( ! current_user_can( $section['capability'] ) ) {
			return $this->result( 'error', __( 'You are not allowed to change this area.', 'wir-mittendrin-kernel' ) );
		}
		if ( $this->has_draft( $id ) ) {
			return $this->result( 'error', __( 'There is an unpublished draft in this area. Publish or discard it first.', 'wir-mittendrin-kernel' ) );
		}
		$target = $this->target( $id, $values, $mode );
		if ( is_wp_error( $target ) ) {
			return $this->result( 'error', $target->get_error_message() );
		}
		$current = $this->store->published( $id );
		$changes = array_filter( $target, static fn( $value, $key ) => $value !== $current[ $key ], ARRAY_FILTER_USE_BOTH );
		if ( array() === $changes ) {
			return $this->result( 'same', __( 'Already identical – nothing to do.', 'wir-mittendrin-kernel' ) );
		}
		try {
			$etag = $this->store->save_draft( $id, $changes, $this->store->etag( $id ) );
			$this->store->publish( $id, $etag );
		} catch ( ConflictException $e ) {
			return $this->result( 'error', __( 'Someone changed this area at the same moment. Please try again.', 'wir-mittendrin-kernel' ) );
		}
		return $this->result( self::MERGE === $mode ? 'merged' : 'applied', __( 'Imported. The previous state was saved and can be restored.', 'wir-mittendrin-kernel' ), count( $changes ) );
	}

	/**
	 * Zielwerte nach dem Import (bereinigt).
	 *
	 * Übernehmen: Werte der Datei, fehlende Schlüssel auf den Standard.
	 * Zusammenführen: Werte der Datei nur dort, wo hier noch der Standard gilt.
	 * Verweise auf Inhalte bleiben in beiden Fällen unverändert.
	 *
	 * @param string              $id     Bereich.
	 * @param array<string,mixed> $values Werte aus der Datei.
	 * @param string              $mode   apply|merge.
	 * @return array<string,mixed>|WP_Error
	 */
	private function target( string $id, array $values, string $mode ) {
		$defaults = $this->registry->defaults( $id );
		$current  = $this->store->published( $id );
		$refs     = $this->registry->references( $id );
		$values   = array_intersect_key( $values, $defaults );
		$target   = array();
		foreach ( $defaults as $key => $default ) {
			if ( isset( $refs[ $key ] ) ) {
				$target[ $key ] = $current[ $key ];
			} elseif ( self::MERGE === $mode ) {
				$target[ $key ] = ( $current[ $key ] === $default && array_key_exists( $key, $values ) ) ? $values[ $key ] : $current[ $key ];
			} else {
				$target[ $key ] = array_key_exists( $key, $values ) ? $values[ $key ] : $default;
			}
		}
		$clean = $this->registry->validate( $id, $target );
		if ( is_wp_error( $clean ) ) {
			return new WP_Error(
				'wir_mittendrin_import_invalid',
				/* translators: %s: technical validation message. */
				sprintf( __( 'The values in the file are not valid: %s', 'wir-mittendrin-kernel' ), $clean->get_error_message() ),
				array( 'status' => 400 )
			);
		}
		return array_merge( $target, $clean );
	}

	/**
	 * Offener Entwurf im Bereich?
	 *
	 * @param string $id Bereich.
	 */
	private function has_draft( string $id ): bool {
		return array() !== ( $this->store->draft( $id )['changes'] ?? array() );
	}

	/**
	 * Ergebnis eines Bereichs.
	 *
	 * @param string $status  Status.
	 * @param string $message Meldung.
	 * @param int    $changed Anzahl geänderter Werte.
	 * @return array{status:string,message:string,changed:int}
	 */
	private function result( string $status, string $message, int $changed = 0 ): array {
		return array(
			'status'  => $status,
			'message' => $message,
			'changed' => $changed,
		);
	}
}
