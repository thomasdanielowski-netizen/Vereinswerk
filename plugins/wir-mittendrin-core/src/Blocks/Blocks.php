<?php
/**
 * Eigene Blöcke des Plugins (ADR-031).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Blocks;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Registriert die gebauten Blöcke aus `build/blocks` über das Block-Manifest.
 *
 * Grundsätze (ADR-031):
 * - Inhalte werden statisch gespeichert und bleiben ohne Plugin und ohne JavaScript sichtbar.
 * - Frontend-Logik als Skript-Modul (Interactivity API), nur auf Seiten mit dem Block.
 * - Bewegung nur, wenn die Webseite sie erlaubt (Filter `wir_mittendrin_motion_allowed`).
 */
final class Blocks {

	public const CATEGORY = 'wir-mittendrin';

	/** Bereich der globalen Slider-Standards (E06.08). */
	public const SLIDER_SECTION = 'slider';

	/**
	 * Rückfallwerte des Sliders (wie `src-js/blocks/slider/state.js`; A12.37: Autoplay aus).
	 *
	 * @var array<string,mixed>
	 */
	public const SLIDER_FALLBACK = array(
		'perView'       => 1,
		'perViewTablet' => 1,
		'perViewMobile' => 1,
		'gap'           => '1.5rem',
		'aspectRatio'   => '',
		'height'        => '',
		'autoplay'      => false,
		'interval'      => 6000,
		'duration'      => 450,
		'effect'        => 'slide',
		'loop'          => true,
		'arrows'        => true,
		'dots'          => true,
	);

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_blocks' ) );
		add_filter( 'block_categories_all', array( self::class, 'category' ) );
		add_filter( 'render_block_wir-mittendrin/counter', array( self::class, 'counter_motion' ) );
		add_filter( 'render_block_wir-mittendrin/slider', array( self::class, 'render_slider' ), 10, 2 );
		add_filter( 'render_block_wir-mittendrin/slide', array( self::class, 'render_slide' ), 10, 2 );
		add_filter( 'render_block_wir-mittendrin/before-after', array( self::class, 'render_before_after' ) );
		add_filter( 'render_block_wir-mittendrin/gallery-filter', array( self::class, 'render_gallery_filter' ) );
		add_filter( 'render_block_wir-mittendrin/downloads', array( self::class, 'render_downloads' ), 10, 2 );
		add_action( 'wir_mittendrin_kernel_loaded', array( self::class, 'register_settings' ) );
		add_filter( 'register_block_type_args', array( self::class, 'dynamic' ), 10, 2 );
	}

	/**
	 * Dynamische Blöcke der Module (Phase 6a): Ausgabe auf dem Server.
	 *
	 * @return array<string,callable>
	 */
	public static function renderers(): array {
		return array(
			'wir-mittendrin/details'          => array( \WirMittendrin\Core\Modules\Details::class, 'render' ),
			'wir-mittendrin/progress'         => array( \WirMittendrin\Core\Modules\Projects\Progress::class, 'render' ),
			'wir-mittendrin/event-calendar'   => array( \WirMittendrin\Core\Modules\Events\Calendar::class, 'render' ),
			'wir-mittendrin/query-filter'     => array( \WirMittendrin\Core\Modules\QueryFilter::class, 'render' ),
			'wir-mittendrin/form'             => array( \WirMittendrin\Core\Modules\Forms\Render::class, 'form' ),
			'wir-mittendrin/form-field'       => array( \WirMittendrin\Core\Modules\Forms\Render::class, 'field' ),
			'wir-mittendrin/donation'         => array( \WirMittendrin\Core\Modules\Donations\Render::class, 'render' ),
			'wir-mittendrin/original-version' => array( \WirMittendrin\Core\Modules\LanguageVersions::class, 'render_original' ),
		);
	}

	/**
	 * Render-Funktion setzen.
	 *
	 * @param array<string,mixed> $args Argumente.
	 * @param string              $name Blockname.
	 * @return array<string,mixed>
	 */
	public static function dynamic( array $args, string $name ): array {
		$renderers = self::renderers();
		if ( isset( $renderers[ $name ] ) ) {
			$args['render_callback'] = $renderers[ $name ];
		}
		return $args;
	}

	/**
	 * Verzeichnis der gebauten Blöcke.
	 */
	public static function build_dir(): string {
		return dirname( WIR_MITTENDRIN_CORE_FILE ) . '/build/blocks';
	}

	/**
	 * Blöcke registrieren (ohne Build: nichts, z. B. in einer Entwicklungsumgebung ohne `npm run build`).
	 */
	public static function register_blocks(): void {
		$dir      = self::build_dir();
		$manifest = $dir . '/blocks-manifest.php';
		if ( ! is_readable( $manifest ) ) {
			return;
		}
		wp_register_block_types_from_metadata_collection( $dir, $manifest );
		// Blöcke ausgeschalteter Module werden nicht angeboten (ihre Inhalte bleiben gespeichert).
		$registry = \WP_Block_Type_Registry::get_instance();
		foreach ( \WirMittendrin\Core\Modules\ModuleRegistry::disabled_blocks() as $off ) {
			if ( $registry->is_registered( $off ) ) {
				unregister_block_type( $off );
			}
		}
		$blocks = require $manifest;
		foreach ( array_keys( (array) $blocks ) as $folder ) {
			$name = 'wir-mittendrin/' . $folder;
			if ( ! $registry->is_registered( $name ) ) {
				continue;
			}
			$handle = generate_block_asset_handle( $name, 'editorScript' );
			wp_set_script_translations( $handle, 'wir-mittendrin-core', dirname( WIR_MITTENDRIN_CORE_FILE ) . '/languages' );
		}
		$slider = generate_block_asset_handle( 'wir-mittendrin/slider', 'editorScript' );
		if ( wp_script_is( $slider, 'registered' ) ) {
			wp_add_inline_script( $slider, 'window.wirMittendrinSlider = ' . wp_json_encode( array( 'defaults' => self::slider_globals() ) ) . ';', 'before' );
		}
	}

	/**
	 * Eigene Kategorie im Block-Inserter.
	 *
	 * @param array<int,array<string,mixed>> $categories Kategorien.
	 * @return array<int,array<string,mixed>>
	 */
	public static function category( array $categories ): array {
		foreach ( $categories as $category ) {
			if ( self::CATEGORY === ( $category['slug'] ?? '' ) ) {
				return $categories;
			}
		}
		$categories[] = array(
			'slug'  => self::CATEGORY,
			'title' => __( 'Wir-mittendrin', 'wir-mittendrin-core' ),
			'icon'  => null,
		);
		return $categories;
	}

	/**
	 * Darf sich etwas bewegen? Das Theme schaltet Animationen global ab (Gestalten › Bewegung);
	 * andere Themes können denselben Filter nutzen.
	 */
	public static function motion_allowed(): bool {
		/**
		 * Filtert, ob Blöcke von Wir-mittendrin Bewegung zeigen dürfen.
		 *
		 * @param bool $allowed Standard true.
		 */
		return (bool) apply_filters( 'wir_mittendrin_motion_allowed', true );
	}

	/**
	 * Kennzahl ohne Hochzählen ausgeben, wenn Bewegung global abgeschaltet ist.
	 *
	 * @param string $content HTML.
	 */
	public static function counter_motion( string $content ): string {
		if ( self::motion_allowed() ) {
			return $content;
		}
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( $tags->next_tag() ) {
			$tags->remove_attribute( 'data-wp-interactive' );
			$tags->remove_attribute( 'data-wp-init' );
		}
		return $tags->get_updated_html();
	}

	/**
	 * Globale Slider-Standards in der Einstellungs-Registry (E06.08; Bildschirm in Gestalten).
	 *
	 * @param Kernel $kernel Kern.
	 */
	public static function register_settings( Kernel $kernel ): void {
		$registry = $kernel->registry;
		if ( $registry->has_section( self::SLIDER_SECTION ) ) {
			return;
		}
		$registry->register_section(
			self::SLIDER_SECTION,
			array(
				'label'       => __( 'Sliders', 'wir-mittendrin-core' ),
				'description' => __( 'Standard settings for all slideshows and carousels. Each slider can deviate individually.', 'wir-mittendrin-core' ),
				'capability'  => 'edit_theme_options',
				'owner'       => 'plugin',
				'area'        => 'design',
			)
		);
		$int  = static fn( int $min, int $max ): array => array(
			'type'    => 'integer',
			'minimum' => $min,
			'maximum' => $max,
		);
		$enum = static fn( array $values ): array => array( 'enum' => $values );
		$defs = array(
			'perView'       => array( 'integer', __( 'Visible slides on large screens', 'wir-mittendrin-core' ), $int( 1, 5 ), __( 'How many slides are visible next to each other on large screens.', 'wir-mittendrin-core' ) ),
			'perViewTablet' => array( 'integer', __( 'Visible slides on tablets', 'wir-mittendrin-core' ), $int( 1, 3 ), __( 'How many slides are visible next to each other on tablets.', 'wir-mittendrin-core' ) ),
			'perViewMobile' => array( 'integer', __( 'Visible slides on smartphones', 'wir-mittendrin-core' ), $int( 1, 2 ), __( 'How many slides are visible next to each other on smartphones.', 'wir-mittendrin-core' ) ),
			'gap'           => array( 'string', __( 'Space between slides', 'wir-mittendrin-core' ), $enum( array( '0', '1rem', '1.5rem', '2.5rem' ) ), __( 'Space between two slides that are visible at the same time.', 'wir-mittendrin-core' ) ),
			'aspectRatio'   => array( 'string', __( 'Image aspect ratio', 'wir-mittendrin-core' ), $enum( array( '', '16/9', '3/2', '4/3', '1', '3/4' ) ), __( 'Width to height of the images. If nothing is chosen, each image keeps its own format.', 'wir-mittendrin-core' ) ),
			'height'        => array( 'string', __( 'Height', 'wir-mittendrin-core' ), $enum( array( '', '40vh', '60vh', '80vh' ) ), __( 'Fixed height as a share of the screen height. If nothing is chosen, the height follows the content.', 'wir-mittendrin-core' ) ),
			'autoplay'      => array( 'boolean', __( 'Play automatically', 'wir-mittendrin-core' ), array(), __( 'Off by default. If it is on, visitors can always pause the slider.', 'wir-mittendrin-core' ) ),
			'interval'      => array( 'integer', __( 'Milliseconds per slide', 'wir-mittendrin-core' ), $int( 3000, 15000 ), __( 'How long a slide is shown before the next one appears (1000 ms = 1 second).', 'wir-mittendrin-core' ) ),
			'duration'      => array( 'integer', __( 'Duration of the transition (ms)', 'wir-mittendrin-core' ), $int( 200, 1200 ), __( 'How long the change to the next slide takes. With reduced motion there is no animation.', 'wir-mittendrin-core' ) ),
			'effect'        => array( 'string', __( 'Transition', 'wir-mittendrin-core' ), $enum( array( 'slide', 'fade' ) ), __( 'Slide sideways or fade over to the next slide.', 'wir-mittendrin-core' ) ),
			'loop'          => array( 'boolean', __( 'Start again after the last slide', 'wir-mittendrin-core' ), array(), __( 'After the last slide, the first one follows.', 'wir-mittendrin-core' ) ),
			'arrows'        => array( 'boolean', __( 'Previous and next buttons', 'wir-mittendrin-core' ), array(), __( 'Buttons to go back and forward. Recommended, so that everyone can operate the slider.', 'wir-mittendrin-core' ) ),
			'dots'          => array( 'boolean', __( 'Position dots', 'wir-mittendrin-core' ), array(), __( 'Small dots below the slider show the position and lead directly to a slide.', 'wir-mittendrin-core' ) ),
		);
		foreach ( $defs as $key => list( $type, $label, $schema, $help ) ) {
			$registry->register(
				self::SLIDER_SECTION,
				self::setting_key( $key ),
				array(
					'type'     => $type,
					'default'  => self::SLIDER_FALLBACK[ $key ],
					'label'    => $label,
					'help'     => $help,
					'keywords' => array( 'slider', 'slideshow', 'carousel' ),
					'schema'   => $schema,
				)
			);
		}
	}

	/**
	 * Schlüssel in der Registry (Kleinbuchstaben mit Unterstrich): `perView` → `per_view`.
	 *
	 * @param string $attribute Block-Attribut.
	 */
	public static function setting_key( string $attribute ): string {
		return strtolower( (string) preg_replace( '/([A-Z])/', '_$1', $attribute ) );
	}

	/**
	 * Veröffentlichte globale Slider-Standards (mit den Namen der Block-Attribute).
	 *
	 * @return array<string,mixed>
	 */
	public static function slider_globals(): array {
		try {
			$values = (array) Kernel::instance()->store->published( self::SLIDER_SECTION );
		} catch ( \Throwable $e ) {
			$values = array();
		}
		$out = self::SLIDER_FALLBACK;
		foreach ( array_keys( self::SLIDER_FALLBACK ) as $key ) {
			if ( array_key_exists( self::setting_key( $key ), $values ) ) {
				$out[ $key ] = $values[ self::setting_key( $key ) ];
			}
		}
		return $out;
	}

	/**
	 * Wirksame Einstellungen eines Sliders: Block vor global vor Rückfall.
	 *
	 * @param array<string,mixed> $attrs Block-Attribute.
	 * @return array<string,mixed>
	 */
	public static function slider_settings( array $attrs ): array {
		$out = self::slider_globals();
		foreach ( self::SLIDER_FALLBACK as $key => $fallback ) {
			if ( array_key_exists( $key, $attrs ) && null !== $attrs[ $key ] ) {
				$out[ $key ] = is_bool( $fallback ) ? (bool) $attrs[ $key ] : ( is_int( $fallback ) ? (int) $attrs[ $key ] : (string) $attrs[ $key ] );
			}
		}
		$out['perView']       = max( 1, min( 5, (int) $out['perView'] ) );
		$out['perViewTablet'] = max( 1, min( 3, (int) $out['perViewTablet'] ) );
		$out['perViewMobile'] = max( 1, min( 2, (int) $out['perViewMobile'] ) );
		$out['effect']        = in_array( $out['effect'], array( 'slide', 'fade' ), true ) ? $out['effect'] : 'slide';
		if ( ! self::motion_allowed() ) {
			$out['autoplay'] = false;
			$out['effect']   = 'slide';
		}
		return $out;
	}

	/**
	 * Ausgeblendete Slides nicht ausgeben.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render_slide( string $content, array $block ): string {
		return empty( $block['attrs']['isHidden'] ) ? $content : '';
	}

	/**
	 * Slider ausgeben: ARIA-Angaben (WAI-ARIA-Karussellmuster), wirksame Einstellungen und
	 * Bedienelemente in der Sprache der Webseite. Ohne JavaScript bleibt eine bedienbare Liste.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render_slider( string $content, array $block ): string {
		$attrs    = is_array( $block['attrs'] ?? null ) ? $block['attrs'] : array();
		$settings = self::slider_settings( $attrs );
		$is_slide = static fn( \WP_HTML_Tag_Processor $t ): bool => (bool) ( $t->has_class( 'wp-block-wir-mittendrin-slide' ) || $t->has_class( 'wp-block-post' ) );

		$count = 0;
		$scan  = new \WP_HTML_Tag_Processor( $content );
		while ( $scan->next_tag() ) {
			if ( $is_slide( $scan ) ) {
				++$count;
			}
		}
		if ( 0 === $count ) {
			return $content;
		}

		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag() ) {
			return $content;
		}
		$label = trim( (string) ( $attrs['label'] ?? '' ) );
		$tags->set_attribute( 'role', 'region' );
		$tags->set_attribute( 'aria-roledescription', __( 'carousel', 'wir-mittendrin-core' ) );
		$tags->set_attribute( 'aria-label', '' !== $label ? $label : __( 'Slideshow', 'wir-mittendrin-core' ) );
		$tags->set_attribute( 'data-wp-interactive', 'wir-mittendrin/slider' );
		$tags->set_attribute( 'data-wp-init', 'callbacks.init' );
		$tags->set_attribute(
			'data-wm-settings',
			(string) wp_json_encode(
				array(
					'autoplay' => $settings['autoplay'],
					'interval' => $settings['interval'],
					'effect'   => $settings['effect'],
					'loop'     => $settings['loop'],
				)
			)
		);
		$vars = array(
			'--wm-per-view'        => (string) $settings['perView'],
			'--wm-per-view-tablet' => (string) $settings['perViewTablet'],
			'--wm-per-view-mobile' => (string) $settings['perViewMobile'],
			'--wm-gap'             => (string) $settings['gap'],
			'--wm-duration'        => $settings['duration'] . 'ms',
		);
		if ( '' !== $settings['aspectRatio'] ) {
			$vars['--wm-ratio'] = (string) $settings['aspectRatio'];
		}
		if ( '' !== $settings['height'] ) {
			$vars['--wm-height'] = (string) $settings['height'];
		}
		$style = rtrim( (string) $tags->get_attribute( 'style' ), '; ' );
		foreach ( $vars as $name => $value ) {
			$style .= ( '' === $style ? '' : ';' ) . $name . ':' . preg_replace( '/[^a-z0-9.\/%-]/i', '', $value );
		}
		$tags->set_attribute( 'style', $style );

		$index = 0;
		while ( $tags->next_tag() ) {
			if ( $tags->has_class( 'wp-block-wir-mittendrin-slider__track' ) ) {
				// Scrollbarer Bereich: per Tastatur erreichbar (auch ohne JavaScript).
				$tags->set_attribute( 'tabindex', '0' );
				$tags->set_attribute( 'aria-label', __( 'Slides', 'wir-mittendrin-core' ) );
			} elseif ( $tags->has_class( 'wp-block-post-template' ) ) {
				// Beitragskarussell: Die Liste wird zur reinen Spur, die Einträge sind Slides
				// (Rolle „group“ nach dem Karussell-Muster). Sonst enthielte die Liste keine Listeneinträge.
				$tags->set_attribute( 'role', 'none' );
			} elseif ( $is_slide( $tags ) ) {
				++$index;
				$tags->set_attribute( 'role', 'group' );
				$tags->set_attribute( 'aria-roledescription', __( 'slide', 'wir-mittendrin-core' ) );
				/* translators: 1: Nummer der Slide, 2: Anzahl. */
				$tags->set_attribute( 'aria-label', sprintf( __( '%1$d of %2$d', 'wir-mittendrin-core' ), $index, $count ) );
			}
		}
		$html = $tags->get_updated_html();
		$pos  = strrpos( $html, '</div>' );
		if ( false === $pos ) {
			return $html;
		}
		return substr_replace( $html, self::slider_controls( $settings, $count ), $pos, 0 );
	}

	/**
	 * Bedienelemente (ohne JavaScript verborgen).
	 *
	 * @param array<string,mixed> $settings Einstellungen.
	 * @param int                 $count    Slides.
	 */
	private static function slider_controls( array $settings, int $count ): string {
		$arrow = static fn( string $d ): string => '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . $d . '"/></svg>';
		$out   = '<div class="wp-block-wir-mittendrin-slider__controls" hidden>';
		if ( $settings['autoplay'] ) {
			$out .= sprintf(
				'<button type="button" class="wp-block-wir-mittendrin-slider__pause" aria-pressed="false" data-label-pause="%1$s" data-label-play="%2$s">%1$s</button>',
				esc_attr__( 'Pause', 'wir-mittendrin-core' ),
				esc_attr__( 'Play', 'wir-mittendrin-core' )
			);
		}
		if ( $settings['arrows'] ) {
			$out .= sprintf( '<button type="button" class="wp-block-wir-mittendrin-slider__prev" aria-label="%s">%s</button>', esc_attr__( 'Previous slide', 'wir-mittendrin-core' ), $arrow( 'M14.6 7 9.6 12l5 5-1.1 1.1L7.4 12l6.1-6.1z' ) );
		}
		if ( $settings['dots'] && $count > 1 ) {
			$out .= '<div class="wp-block-wir-mittendrin-slider__dots" role="group" aria-label="' . esc_attr__( 'Choose a slide', 'wir-mittendrin-core' ) . '">';
			for ( $i = 1; $i <= $count; $i++ ) {
				/* translators: %d: Nummer der Slide. */
				$out .= '<button type="button" class="wp-block-wir-mittendrin-slider__dot" aria-label="' . esc_attr( sprintf( __( 'Show slide %d', 'wir-mittendrin-core' ), $i ) ) . '"' . ( 1 === $i ? ' aria-current="true"' : '' ) . '></button>';
			}
			$out .= '</div>';
		}
		if ( $settings['arrows'] ) {
			$out .= sprintf( '<button type="button" class="wp-block-wir-mittendrin-slider__next" aria-label="%s">%s</button>', esc_attr__( 'Next slide', 'wir-mittendrin-core' ), $arrow( 'M9.4 17l5-5-5-5 1.1-1.1 6.1 6.1-6.1 6.1z' ) );
		}
		$out .= '</div>';
		/* translators: 1: Nummer der Position, 2: Anzahl. Wird von JavaScript eingesetzt. */
		$out .= '<div class="wp-block-wir-mittendrin-slider__live" aria-live="polite" aria-atomic="true" data-template="' . esc_attr__( 'Slide %1$d of %2$d', 'wir-mittendrin-core' ) . '"></div>';
		return $out;
	}

	/**
	 * Vorher-Nachher: Standardbeschriftungen in der Sprache der Webseite und Regler (ohne
	 * JavaScript verborgen).
	 *
	 * @param string $content HTML.
	 */
	public static function render_before_after( string $content ): string {
		$labels  = array( __( 'Before', 'wir-mittendrin-core' ), __( 'After', 'wir-mittendrin-core' ) );
		$i       = 0;
		$content = (string) preg_replace_callback(
			'#<span class="wp-block-wir-mittendrin-before-after__label"></span>#',
			static function () use ( &$i, $labels ): string {
				$label = $labels[ min( $i++, 1 ) ];
				return '<span class="wp-block-wir-mittendrin-before-after__label">' . esc_html( $label ) . '</span>';
			},
			$content
		);
		$tags    = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag() ) {
			return $content;
		}
		$tags->set_attribute( 'data-wp-interactive', 'wir-mittendrin/before-after' );
		$tags->set_attribute( 'data-wp-init', 'callbacks.init' );
		$style    = (string) $tags->get_attribute( 'style' );
		$position = preg_match( '/--wm-position:\s*(\d+)%/', $style, $m ) ? (int) $m[1] : 50;
		$html     = $tags->get_updated_html();
		$range    = sprintf(
			'<input type="range" class="wp-block-wir-mittendrin-before-after__range" min="0" max="100" value="%1$d" aria-label="%2$s" data-valuetext="%3$s" hidden>',
			$position,
			esc_attr__( 'Comparison: move to show more of the first or the second image', 'wir-mittendrin-core' ),
			/* translators: %s: Anteil des ersten Bildes in Prozent. */
			esc_attr__( '%s % of the first image', 'wir-mittendrin-core' )
		);
		$pos = strrpos( $html, '</div>' );
		return false === $pos ? $html : substr_replace( $html, $range, $pos, 0 );
	}

	/**
	 * Downloads (A26.05–16): aus der gespeicherten Linkliste wird je Datei ein Eintrag mit Name,
	 * Format, Größe, Aktualisierungsdatum und Beschreibung aus der Mediathek (je Angabe
	 * abschaltbar) und einer Schaltfläche mit eindeutigem zugänglichem Namen.
	 *
	 * @param string              $content HTML.
	 * @param array<string,mixed> $block   Block.
	 */
	public static function render_downloads( string $content, array $block ): string {
		$attrs = (array) ( $block['attrs'] ?? array() );
		$files = array_values( array_filter( (array) ( $attrs['files'] ?? array() ), 'is_array' ) );
		if ( array() === $files ) {
			return '';
		}
		$show = static fn( string $key, bool $fallback ): bool => (bool) ( $attrs[ $key ] ?? $fallback );

		// Äußeres Element mit den Block-Klassen (Ausrichtung, Farben) übernehmen.
		$end = strpos( $content, '>' );
		if ( false === $end ) {
			return $content;
		}
		$open = substr( $content, 0, $end + 1 );
		$out  = '';
		foreach ( $files as $file ) {
			$out .= self::download_item( $file, $show );
		}
		return $open . '<ul class="wp-block-wir-mittendrin-downloads__list">' . $out . '</ul></div>';
	}

	/**
	 * Ein Eintrag der Downloads.
	 *
	 * @param array<string,mixed>         $file Datei (id, url, title).
	 * @param callable(string,bool): bool $show Schalter einer Angabe (eingeschaltet oder nicht).
	 */
	private static function download_item( array $file, callable $show ): string {
		$id    = (int) ( $file['id'] ?? 0 );
		$post  = $id ? get_post( $id ) : null;
		$valid = $post instanceof \WP_Post && 'attachment' === $post->post_type;
		$url   = $valid ? (string) wp_get_attachment_url( $id ) : (string) ( $file['url'] ?? '' );
		$title = trim( (string) ( $file['title'] ?? '' ) );
		if ( '' === $title && $valid ) {
			$title = get_the_title( $post );
		}
		if ( '' === $url ) {
			return '';
		}
		$meta = array();
		if ( $valid && $show( 'showFormat', true ) ) {
			$ext = strtoupper( (string) pathinfo( (string) get_attached_file( $id ), PATHINFO_EXTENSION ) );
			if ( '' !== $ext ) {
				$meta[] = $ext;
			}
		}
		if ( $valid && $show( 'showSize', true ) ) {
			$path = (string) get_attached_file( $id );
			$size = '' !== $path && is_readable( $path ) ? (int) filesize( $path ) : (int) ( wp_get_attachment_metadata( $id )['filesize'] ?? 0 );
			if ( $size > 0 ) {
				$meta[] = size_format( $size, $size >= MB_IN_BYTES ? 1 : 0 );
			}
		}
		if ( $valid && $show( 'showDate', false ) ) {
			/* translators: %s: Datum der letzten Änderung. */
			$meta[] = sprintf( __( 'updated %s', 'wir-mittendrin-core' ), get_the_modified_date( '', $post ) );
		}
		$description = '';
		if ( $valid && $show( 'showDescription', true ) ) {
			$description = trim( wp_strip_all_tags( '' !== trim( $post->post_content ) ? $post->post_content : $post->post_excerpt ) );
		}
		$details = implode( ' · ', $meta );
		$html    = '<li class="wp-block-wir-mittendrin-downloads__item"><span class="wp-block-wir-mittendrin-downloads__text">';
		// Ohne Schaltfläche ist der Titel der Link; ohne Titel bleibt er im Namen der Schaltfläche.
		if ( $show( 'showButton', true ) ) {
			if ( $show( 'showTitle', true ) ) {
				$html .= '<span class="wp-block-wir-mittendrin-downloads__title">' . esc_html( $title ) . '</span>';
			}
		} else {
			$html .= '<a class="wp-block-wir-mittendrin-downloads__title" href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>';
		}
		if ( '' !== $details ) {
			$html .= '<span class="wp-block-wir-mittendrin-downloads__meta">' . esc_html( $details ) . '</span>';
		}
		if ( '' !== $description ) {
			$html .= '<span class="wp-block-wir-mittendrin-downloads__description">' . esc_html( $description ) . '</span>';
		}
		$html .= '</span>';
		if ( $show( 'showButton', true ) ) {
			$label = '' !== $details
				/* translators: 1: Name der Datei, 2: Format und Größe. */
				? sprintf( __( 'Download: %1$s (%2$s)', 'wir-mittendrin-core' ), $title, $details )
				/* translators: %s: Name der Datei. */
				: sprintf( __( 'Download: %s', 'wir-mittendrin-core' ), $title );
			$html .= '<a class="wp-block-wir-mittendrin-downloads__button wp-element-button" href="' . esc_url( $url ) . '" download aria-label="' . esc_attr( $label ) . '">'
				. esc_html__( 'Download', 'wir-mittendrin-core' ) . '</a>';
		}
		return $html . '</li>';
	}

	/**
	 * Galerie mit Filter: Kategorien je Bild und Filterleiste (ohne JavaScript verborgen).
	 *
	 * @param string $content HTML.
	 */
	public static function render_gallery_filter( string $content ): string {
		$tags = new \WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag() ) {
			return $content;
		}
		$tags->set_attribute( 'data-wp-interactive', 'wir-mittendrin/gallery-filter' );
		$tags->set_attribute( 'data-wp-init', 'callbacks.init' );
		$all    = array();
		$figure = false;
		while ( $tags->next_tag() ) {
			if ( 'FIGURE' === $tags->get_tag() && $tags->has_class( 'wp-block-image' ) ) {
				$figure = true;
				$tags->set_bookmark( 'figure' );
				continue;
			}
			if ( $figure && 'IMG' === $tags->get_tag() ) {
				$figure = false;
				$id     = preg_match( '/wp-image-(\d+)/', (string) $tags->get_attribute( 'class' ), $m ) ? (int) $m[1] : 0;
				$cats   = $id ? \WirMittendrin\Core\Media\Media::categories( $id ) : array();
				$all    = array_merge( $all, $cats );
				if ( array() !== $cats && $tags->seek( 'figure' ) ) {
					$tags->set_attribute( 'data-wm-cats', implode( ' ', array_keys( $cats ) ) );
					$tags->next_tag( array( 'tag_name' => 'img' ) );
				}
			}
		}
		$html = $tags->get_updated_html();
		if ( array() === $all ) {
			return $html;
		}
		asort( $all );
		$bar  = '<div class="wp-block-wir-mittendrin-gallery-filter__filters" role="group" aria-label="' . esc_attr__( 'Filter images', 'wir-mittendrin-core' ) . '" hidden>';
		$bar .= '<button type="button" aria-pressed="true" data-filter="">' . esc_html__( 'All', 'wir-mittendrin-core' ) . '</button>';
		foreach ( $all as $slug => $name ) {
			$bar .= '<button type="button" aria-pressed="false" data-filter="' . esc_attr( $slug ) . '">' . esc_html( $name ) . '</button>';
		}
		$bar .= '</div>';
		/* translators: %d: Anzahl der gezeigten Bilder. Wird von JavaScript eingesetzt. */
		$bar  .= '<div class="wp-block-wir-mittendrin-gallery-filter__live" aria-live="polite" data-template="' . esc_attr__( '%d images shown', 'wir-mittendrin-core' ) . '"></div>';
		$start = strpos( $html, '>' );
		return false === $start ? $html : substr_replace( $html, $bar, $start + 1, 0 );
	}
}
