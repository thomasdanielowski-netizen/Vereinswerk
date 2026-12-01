<?php
/**
 * Zusammenarbeit mit verbreiteten Plugins (A42, A41.11, ADR-015).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * Erkennt SEO-, Einwilligungs-, Cache-, Mehrsprachigkeits- und SMTP-Plugins, damit sich
 * Wir-mittendrin zurücknimmt (keine doppelten Meta-Angaben, Einbettungen an das
 * Einwilligungs-Plugin, Seiten-Cache aus für persönliche Antworten) und Inhalte übersetzbar
 * sind. Jede Erkennung lässt sich über einen Filter ergänzen.
 */
final class Integrations {

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'pll_get_post_types', array( self::class, 'polylang_post_types' ), 10, 2 );
		add_filter( 'pll_get_taxonomies', array( self::class, 'polylang_taxonomies' ), 10, 2 );
	}

	/**
	 * Erkanntes SEO-Plugin (ADR-014).
	 */
	public static function seo_plugin(): string {
		$found = '';
		if ( defined( 'WPSEO_VERSION' ) ) {
			$found = 'Yoast SEO';
		} elseif ( defined( 'RANK_MATH_VERSION' ) ) {
			$found = 'Rank Math';
		} elseif ( defined( 'SEOPRESS_VERSION' ) ) {
			$found = 'SEOPress';
		} elseif ( defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
			$found = 'The SEO Framework';
		} elseif ( defined( 'AIOSEO_VERSION' ) || class_exists( 'AIOSEO\\Plugin\\AIOSEO' ) ) {
			$found = 'All in One SEO';
		}
		/**
		 * Name eines SEO-Plugins, das Meta-Angaben und strukturierte Daten übernimmt (leer: keins).
		 *
		 * @param string $found Erkanntes Plugin.
		 */
		return (string) apply_filters( 'wir_mittendrin_seo_plugin', $found );
	}

	/**
	 * Erkanntes Einwilligungs-Plugin (A30.15).
	 */
	public static function consent_plugin(): string {
		$found = '';
		if ( defined( 'CMPLZ_VERSION' ) || defined( 'cmplz_free' ) ) {
			$found = 'Complianz';
		} elseif ( defined( 'RCB_VERSION' ) ) {
			$found = 'Real Cookie Banner';
		} elseif ( defined( 'BORLABS_COOKIE_VERSION' ) ) {
			$found = 'Borlabs Cookie';
		}
		/**
		 * Name eines Einwilligungs-Plugins, an das Einbettungen übergeben werden (leer: keins).
		 *
		 * @param string $found Erkanntes Plugin.
		 */
		return (string) apply_filters( 'wir_mittendrin_consent_plugin', $found );
	}

	/**
	 * Erkanntes Cache-Plugin.
	 */
	public static function cache_plugin(): string {
		$found = '';
		if ( defined( 'WPCACHEHOME' ) ) {
			$found = 'WP Super Cache';
		} elseif ( defined( 'LSCWP_V' ) ) {
			$found = 'LiteSpeed Cache';
		} elseif ( defined( 'W3TC' ) ) {
			$found = 'W3 Total Cache';
		} elseif ( defined( 'WP_ROCKET_VERSION' ) ) {
			$found = 'WP Rocket';
		}
		/**
		 * Name des erkannten Plugins für Seiten-Cache, für Hinweise in Cockpit und Werkzeugen (A44).
		 *
		 * @param string $found Erkannter Name oder leer.
		 */
		return (string) apply_filters( 'wir_mittendrin_cache_plugin', $found );
	}

	/**
	 * Erkanntes Mehrsprachigkeits-Plugin.
	 */
	public static function multilingual_plugin(): string {
		$found = '';
		if ( defined( 'POLYLANG_VERSION' ) ) {
			$found = 'Polylang';
		} elseif ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
			$found = 'WPML';
		}
		/**
		 * Name des erkannten Plugins für Mehrsprachigkeit, für Hinweise in Cockpit und Werkzeugen (A44).
		 *
		 * @param string $found Erkannter Name oder leer.
		 */
		return (string) apply_filters( 'wir_mittendrin_multilingual_plugin', $found );
	}

	/**
	 * Erkanntes Plugin für den E-Mail-Versand.
	 */
	public static function smtp_plugin(): string {
		$found = '';
		if ( defined( 'WPMS_PLUGIN_VER' ) ) {
			$found = 'WP Mail SMTP';
		} elseif ( defined( 'POST_SMTP_VER' ) ) {
			$found = 'Post SMTP';
		} elseif ( class_exists( 'FluentMail\\App\\App' ) ) {
			$found = 'FluentSMTP';
		}
		/**
		 * Name des erkannten Plugins für E-Mail-Versand (SMTP), für Hinweise in Cockpit und Werkzeugen (A44).
		 *
		 * @param string $found Erkannter Name oder leer.
		 */
		return (string) apply_filters( 'wir_mittendrin_smtp_plugin', $found );
	}

	/**
	 * Alle Erkennungen (für die Datenschutz-Checkliste und das Cockpit).
	 *
	 * @return array{seo:string,consent:string,cache:string,multilingual:string,smtp:string}
	 */
	public static function all(): array {
		return array(
			'seo'          => self::seo_plugin(),
			'consent'      => self::consent_plugin(),
			'cache'        => self::cache_plugin(),
			'multilingual' => self::multilingual_plugin(),
			'smtp'         => self::smtp_plugin(),
		);
	}

	/**
	 * Diese Antwort nicht im Seiten-Cache ablegen (Formular-Antworten, Bestätigungen).
	 */
	public static function no_cache(): void {
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Konvention der Cache-Plugins.
		}
		do_action( 'litespeed_control_set_nocache', 'wir-mittendrin form' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Schnittstelle von LiteSpeed Cache.
		nocache_headers();
	}

	/**
	 * Inhaltstypen für Polylang übersetzbar machen.
	 *
	 * @param array<string,string> $types       Typen.
	 * @param bool                 $is_settings Aufruf aus den Polylang-Einstellungen.
	 * @return array<string,string>
	 */
	public static function polylang_post_types( $types, $is_settings ): array {
		$types = is_array( $types ) ? $types : array();
		foreach ( array( 'vw_project', 'vw_event', 'vw_person', 'vw_partner', 'vw_form' ) as $type ) {
			if ( post_type_exists( $type ) ) {
				$types[ $type ] = $type;
			}
		}
		unset( $is_settings );
		return $types;
	}

	/**
	 * Taxonomien für Polylang übersetzbar machen.
	 *
	 * @param array<string,string> $taxonomies  Taxonomien.
	 * @param bool                 $is_settings Aufruf aus den Polylang-Einstellungen.
	 * @return array<string,string>
	 */
	public static function polylang_taxonomies( $taxonomies, $is_settings ): array {
		$taxonomies = is_array( $taxonomies ) ? $taxonomies : array();
		foreach ( array( 'vw_project_category', 'vw_project_status', 'vw_event_category', 'vw_person_group', 'vw_partner_category' ) as $taxonomy ) {
			if ( taxonomy_exists( $taxonomy ) ) {
				$taxonomies[ $taxonomy ] = $taxonomy;
			}
		}
		unset( $is_settings );
		return $taxonomies;
	}
}
