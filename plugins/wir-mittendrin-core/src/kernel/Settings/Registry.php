<?php
/**
 * Einstellungs-Registry: einzige Quelle für alle Wir-mittendrin-Einstellungen (Plan §4 Nr. 4).
 *
 * @package WirMittendrin\Kernel
 */

namespace WirMittendrin\Kernel\V1\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Hält Bereiche (Sections) und deren Einstellungen samt Schema, Standardwert,
 * Eigentümer, Modus, Berechtigung und Hilfetexten.
 *
 * Aus den Deklarationen entstehen REST-Schema, Validierung, Admin-Oberfläche,
 * Suche, Zurücksetzen, Import/Export und Hilfe-Index.
 *
 * @phpstan-type SettingArgs array{
 *   type: string,
 *   default: mixed,
 *   label: string,
 *   help?: string,
 *   keywords?: string[],
 *   mode?: string,
 *   owner?: string,
 *   help_anchor?: string,
 *   schema?: array<string,mixed>,
 *   visible_on?: string,
 *   ref?: string
 * }
 *
 * `ref` kennzeichnet Werte, die auf Inhalte dieser Installation verweisen
 * (`attachment`, `page`, `post`). Sie werden beim Import nicht übernommen,
 * weil die IDs auf einer anderen Webseite etwas anderes bedeuten (A36).
 */
final class Registry {

	public const MODE_BEGINNER = 'beginner';
	public const MODE_EXPERT   = 'expert';

	/**
	 * Bereiche.
	 *
	 * @var array<string,array<string,mixed>>
	 */
	private array $sections = array();

	/**
	 * Einstellungen je Bereich.
	 *
	 * @var array<string,array<string,array<string,mixed>>>
	 */
	private array $settings = array();

	/**
	 * Registriert einen Bereich, der als eine Option gespeichert wird.
	 *
	 * @param string              $id   Bereichskennung (a-z, 0-9, Bindestrich).
	 * @param array<string,mixed> $args label, description, capability, owner, area.
	 *
	 * @throws \InvalidArgumentException Bei ungültiger Kennung.
	 */
	public function register_section( string $id, array $args ): void {
		if ( ! preg_match( '/^[a-z0-9-]{2,40}$/', $id ) ) {
			throw new \InvalidArgumentException( sprintf( 'Invalid settings section id "%s".', esc_html( $id ) ) );
		}
		if ( isset( $this->sections[ $id ] ) ) {
			$this->duplicate( sprintf( 'Settings section "%s" is already registered.', $id ) );
			return;
		}
		$this->sections[ $id ] = wp_parse_args(
			$args,
			array(
				'label'       => $id,
				'description' => '',
				'capability'  => 'manage_options',
				'owner'       => 'kernel',
				'area'        => 'manage',
			)
		);
		$this->settings[ $id ] = array();
	}

	/**
	 * Registriert eine Einstellung in einem Bereich.
	 *
	 * Jede Eigenschaft hat genau einen Ort (E5): ein doppelt registrierter
	 * Schlüssel ist ein Programmierfehler.
	 *
	 * @param string              $section Bereich.
	 * @param string              $key     Schlüssel (a-z, 0-9, Unterstrich).
	 * @param array<string,mixed> $args    Deklaration (siehe Klassenbeschreibung).
	 *
	 * @throws \InvalidArgumentException Bei unbekanntem Bereich oder ungültigem Schlüssel.
	 */
	public function register( string $section, string $key, array $args ): void {
		if ( ! isset( $this->sections[ $section ] ) ) {
			throw new \InvalidArgumentException( sprintf( 'Unknown settings section "%s".', esc_html( $section ) ) );
		}
		if ( ! preg_match( '/^[a-z0-9_]{1,60}$/', $key ) ) {
			throw new \InvalidArgumentException( sprintf( 'Invalid setting key "%s".', esc_html( $key ) ) );
		}
		if ( isset( $this->settings[ $section ][ $key ] ) ) {
			$this->duplicate( sprintf( 'Setting "%s.%s" is already registered (one place per property, E5).', $section, $key ) );
			return;
		}
		$args = wp_parse_args(
			$args,
			array(
				'type'        => 'string',
				'default'     => null,
				'label'       => $key,
				'help'        => '',
				'keywords'    => array(),
				'mode'        => self::MODE_BEGINNER,
				'owner'       => $this->sections[ $section ]['owner'],
				'help_anchor' => '',
				'schema'      => array(),
				'visible_on'  => '',
				'ref'         => '',
			)
		);
		if ( '' !== $args['ref'] && ! in_array( $args['ref'], array( 'attachment', 'page', 'post' ), true ) ) {
			throw new \InvalidArgumentException( sprintf( 'Invalid ref for "%s.%s".', esc_html( $section ), esc_html( $key ) ) );
		}
		if ( ! in_array( $args['mode'], array( self::MODE_BEGINNER, self::MODE_EXPERT ), true ) ) {
			throw new \InvalidArgumentException( sprintf( 'Invalid mode for "%s.%s".', esc_html( $section ), esc_html( $key ) ) );
		}
		$this->settings[ $section ][ $key ] = $args;
	}

	/**
	 * Gibt an, ob ein Bereich existiert.
	 *
	 * @param string $section Bereich.
	 */
	public function has_section( string $section ): bool {
		return isset( $this->sections[ $section ] );
	}

	/**
	 * Bereichsdefinition.
	 *
	 * @param string $section Bereich.
	 * @return array<string,mixed>|null
	 */
	public function section( string $section ): ?array {
		return $this->sections[ $section ] ?? null;
	}

	/**
	 * Alle Bereiche.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public function sections(): array {
		return $this->sections;
	}

	/**
	 * Einstellungen eines Bereichs.
	 *
	 * @param string $section Bereich.
	 * @return array<string,array<string,mixed>>
	 */
	public function settings( string $section ): array {
		return $this->settings[ $section ] ?? array();
	}

	/**
	 * Standardwerte eines Bereichs.
	 *
	 * @param string $section Bereich.
	 * @return array<string,mixed>
	 */
	public function defaults( string $section ): array {
		return array_map(
			static fn( array $setting ) => $setting['default'],
			$this->settings( $section )
		);
	}

	/**
	 * JSON-Schema eines Bereichs (für REST-Validierung und -Bereinigung).
	 *
	 * @param string $section Bereich.
	 * @return array<string,mixed>
	 */
	public function schema( string $section ): array {
		$properties = array();
		foreach ( $this->settings( $section ) as $key => $setting ) {
			$properties[ $key ] = array_merge(
				array(
					'type'        => $setting['type'],
					'description' => $setting['label'],
					'default'     => $setting['default'],
				),
				$setting['schema']
			);
		}
		return array(
			'$schema'              => 'http://json-schema.org/draft-04/schema#',
			'title'                => 'wir-mittendrin-settings-' . $section,
			'type'                 => 'object',
			'properties'           => $properties,
			'additionalProperties' => false,
		);
	}

	/**
	 * Werte gegen das Schema eines Bereichs prüfen und bereinigen.
	 *
	 * Einziger Prüfweg für REST, Import und Demo-Inhalte.
	 *
	 * @param string              $section Bereich.
	 * @param array<string,mixed> $values  Werte.
	 * @return array<string,mixed>|\WP_Error
	 */
	public function validate( string $section, array $values ) {
		$schema = $this->schema( $section );
		$valid  = rest_validate_value_from_schema( $values, $schema, 'values' );
		if ( is_wp_error( $valid ) ) {
			$valid->add_data( array( 'status' => 400 ) );
			return $valid;
		}
		$clean = rest_sanitize_value_from_schema( $values, $schema, 'values' );
		if ( is_wp_error( $clean ) ) {
			return $clean;
		}
		/**
		 * Zusätzliche, bereichsspezifische Bereinigung bzw. Prüfung.
		 *
		 * @param array<string,mixed>|\WP_Error $clean   Bereinigte Werte.
		 * @param string                        $section Bereich.
		 */
		return apply_filters( 'wir_mittendrin_settings_sanitize', $clean, $section );
	}

	/**
	 * Schlüssel eines Bereichs, die auf Inhalte dieser Installation verweisen.
	 *
	 * @param string $section Bereich.
	 * @return array<string,string> Schlüssel => attachment|page|post.
	 */
	public function references( string $section ): array {
		$refs = array();
		foreach ( $this->settings( $section ) as $key => $setting ) {
			if ( '' !== ( $setting['ref'] ?? '' ) ) {
				$refs[ $key ] = $setting['ref'];
			}
		}
		return $refs;
	}

	/**
	 * Index für Suche und Hilfe: nur Bereiche, die der aktuelle Nutzer sehen darf.
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public function search_index(): array {
		$index = array();
		foreach ( $this->sections as $id => $section ) {
			if ( ! current_user_can( $section['capability'] ) ) {
				continue;
			}
			foreach ( $this->settings( $id ) as $key => $setting ) {
				$index[] = array(
					'section'      => $id,
					'sectionLabel' => $section['label'],
					'area'         => $section['area'],
					'key'          => $key,
					'label'        => $setting['label'],
					'help'         => $setting['help'],
					'keywords'     => array_values( $setting['keywords'] ),
					'mode'         => $setting['mode'],
					'helpAnchor'   => $setting['help_anchor'],
					'visibleOn'    => $setting['visible_on'],
				);
			}
		}
		return $index;
	}

	/**
	 * Behandelt eine doppelte Registrierung.
	 *
	 * @param string $message Meldung.
	 *
	 * @throws \LogicException Im Debug-Modus.
	 */
	private function duplicate( string $message ): void {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			throw new \LogicException( esc_html( $message ) );
		}
		_doing_it_wrong( __METHOD__, esc_html( $message ), '0.1.0' );
	}
}
