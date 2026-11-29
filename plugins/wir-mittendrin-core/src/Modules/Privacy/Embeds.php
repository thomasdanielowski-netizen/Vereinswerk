<?php
/**
 * Datenschutzfreundliche Einbettungen (A30.12–15, ADR-015, Plan §14).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Privacy;

use WirMittendrin\Core\Modules\Integrations;
use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Inhalte fremder Dienste (Einbettungen aus YouTube, Vimeo, Karten u. a., externe Videos,
 * iframes in eigenem HTML) erscheinen zuerst als lokaler Platzhalter: Name des Dienstes, Hinweis
 * zur Datenübertragung, Link zur Datenschutzerklärung, Schaltfläche „Inhalt laden“ und ein Link
 * zum Dienst. Bis zum Klick gibt es **keine** Anfrage an den Dienst – auch kein Vorschaubild.
 * Der eigentliche Inhalt steht in einem `<template>` (wird vom Browser nicht geladen).
 *
 * Einstellung „Einbettungen“: Zwei-Klick (Standard), Übergabe an ein erkanntes
 * Einwilligungs-Plugin (Complianz, Real Cookie Banner, Borlabs) oder direkt (nicht empfohlen).
 * Ein eigenes Cookie-Banner gibt es nicht.
 */
final class Embeds {

	public const SECTION = 'privacy';
	public const MODES   = array( 'two-click', 'consent', 'direct' );

	/**
	 * Speicher.
	 *
	 * @var Store|null
	 */
	private static ?Store $store = null;

	/**
	 * Bekannte Dienste (Host-Endung → Name).
	 *
	 * @var array<string,string>
	 */
	private const SERVICES = array(
		'youtube.com'           => 'YouTube',
		'youtube-nocookie.com'  => 'YouTube',
		'youtu.be'              => 'YouTube',
		'vimeo.com'             => 'Vimeo',
		'google.com'            => 'Google Maps',
		'openstreetmap.org'     => 'OpenStreetMap',
		'spotify.com'           => 'Spotify',
		'soundcloud.com'        => 'SoundCloud',
		'instagram.com'         => 'Instagram',
		'facebook.com'          => 'Facebook',
		'x.com'                 => 'X',
		'twitter.com'           => 'X',
		'tiktok.com'            => 'TikTok',
		'dailymotion.com'       => 'Dailymotion',
		'komoot.com'            => 'komoot',
		'flickr.com'            => 'Flickr',
		'mastodon.social'       => 'Mastodon',
		'umap.openstreetmap.fr' => 'uMap',
	);

	/**
	 * Einstellung registrieren.
	 *
	 * @param Registry $registry Registry.
	 * @param Store    $store    Speicher.
	 */
	public static function register_settings( Registry $registry, Store $store ): void {
		self::$store = $store;
		$registry->register_section(
			self::SECTION,
			array(
				'label'       => __( 'Privacy', 'wir-mittendrin-core' ),
				'description' => __( 'How content from other services (videos, maps, social media) is embedded, and what your website loads and stores.', 'wir-mittendrin-core' ),
				'capability'  => 'manage_options',
				'owner'       => 'plugin',
				'area'        => 'manage',
			)
		);
		$registry->register(
			self::SECTION,
			'embed_mode',
			array(
				'type'     => 'string',
				'default'  => 'two-click',
				'label'    => __( 'Embedded videos, maps and posts', 'wir-mittendrin-core' ),
				'help'     => __( '“Two clicks” (recommended): visitors first see a placeholder and decide themselves whether content is loaded from the other service. “Cookie plugin”: an installed consent plugin (Complianz, Real Cookie Banner, Borlabs) takes over. “Directly”: content loads immediately – data is sent to the service without being asked.', 'wir-mittendrin-core' ),
				'keywords' => array( 'YouTube', 'Vimeo', __( 'map', 'wir-mittendrin-core' ), __( 'cookies', 'wir-mittendrin-core' ), __( 'consent', 'wir-mittendrin-core' ) ),
				'schema'   => array( 'enum' => self::MODES ),
			)
		);
	}

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'render_block', array( self::class, 'filter' ), 20, 2 );
	}

	/**
	 * Gewählter Modus.
	 */
	public static function mode(): string {
		$mode = null === self::$store ? 'two-click' : (string) self::$store->get( self::SECTION, 'embed_mode' );
		return in_array( $mode, self::MODES, true ) ? $mode : 'two-click';
	}

	/**
	 * Wirksamer Modus: Übergabe an ein Einwilligungs-Plugin nur, wenn eines erkannt ist.
	 */
	public static function effective_mode(): string {
		$mode = self::mode();
		if ( 'consent' === $mode && '' === Integrations::consent_plugin() ) {
			return 'two-click';
		}
		return $mode;
	}

	/**
	 * Blockausgabe umschreiben.
	 *
	 * @param string              $html  Ausgabe.
	 * @param array<string,mixed> $block Block.
	 */
	public static function filter( string $html, array $block ): string {
		if ( is_admin() || wp_is_json_request() || 'two-click' !== self::effective_mode() ) {
			return $html;
		}
		$name = (string) ( $block['blockName'] ?? '' );
		if ( 'core/embed' === $name ) {
			return self::embed( $html, (string) ( $block['attrs']['url'] ?? '' ), (string) ( $block['attrs']['providerNameSlug'] ?? '' ) );
		}
		if ( in_array( $name, array( 'core/video', 'core/html' ), true ) ) {
			return self::external_media( $html );
		}
		return $html;
	}

	/**
	 * Einbettung (oEmbed) durch Platzhalter ersetzen.
	 *
	 * @param string $html     Ausgabe.
	 * @param string $url      Adresse beim Dienst.
	 * @param string $provider Kennung des Anbieters.
	 */
	public static function embed( string $html, string $url, string $provider = '' ): string {
		if ( ! preg_match( '#<(iframe|script|blockquote)\b#i', $html ) || '' === $url ) {
			return $html;
		}
		$inner = (string) preg_replace( '#^.*?<div class="wp-block-embed__wrapper">(.*)</div>.*$#s', '$1', $html, 1, $count );
		if ( 1 !== $count ) {
			return $html;
		}
		$service = self::service( $url, $provider );
		$inner   = self::nocookie( $inner );
		// Skript-Einbettungen (z. B. Beiträge sozialer Netzwerke) nur als Link: Skripte aus einer
		// Vorlage zuverlässig nachzuladen, ginge nur mit Ausführen fremden Codes.
		$loadable = 1 === preg_match( '#<iframe\b#i', $inner ) && 0 === preg_match( '#<script\b#i', $inner );
		$ratio    = self::ratio( $html );
		$box      = self::placeholder( $service, $url, $loadable ? $inner : '', $ratio );
		return (string) preg_replace( '#<div class="wp-block-embed__wrapper">.*</div>#s', '<div class="wp-block-embed__wrapper">' . str_replace( array( '\\', '$' ), array( '\\\\', '\\$' ), $box ) . '</div>', $html, 1 );
	}

	/**
	 * Externe Videos und iframes in eigenem HTML.
	 *
	 * @param string $html Ausgabe.
	 */
	public static function external_media( string $html ): string {
		if ( ! preg_match_all( '#<(iframe|video)\b[^>]*\ssrc="([^"]+)"[^>]*>(?:.*?</\1>)?#is', $html, $matches, PREG_SET_ORDER ) ) {
			return $html;
		}
		foreach ( $matches as $match ) {
			$src = html_entity_decode( $match[2] );
			if ( ! self::is_external( $src ) ) {
				continue;
			}
			$service = self::service( $src );
			$html    = str_replace( $match[0], self::placeholder( $service, $src, self::nocookie( $match[0] ), '16 / 9' ), $html );
		}
		return $html;
	}

	/**
	 * Platzhalter.
	 *
	 * @param string $service Name des Dienstes.
	 * @param string $url     Adresse beim Dienst.
	 * @param string $content Inhalt, der nach dem Klick geladen wird (leer: nur Link).
	 * @param string $ratio   Seitenverhältnis.
	 */
	public static function placeholder( string $service, string $url, string $content, string $ratio ): string {
		$privacy = get_privacy_policy_url();
		$text    = sprintf(
			/* translators: %s: name of the service, e.g. YouTube. */
			__( 'This content is provided by %s. When it is loaded, data such as your IP address is sent to the service.', 'wir-mittendrin-core' ),
			$service
		);
		self::assets();
		$out  = '<div class="wm-embed" data-wp-interactive="wir-mittendrin/embed" data-wp-init="callbacks.init" style="aspect-ratio:' . esc_attr( $ratio ) . '">';
		$out .= '<div class="wm-embed__placeholder">';
		/* translators: %s: name of the service. */
		$out .= '<p class="wm-embed__title">' . esc_html( sprintf( __( 'Content from %s', 'wir-mittendrin-core' ), $service ) ) . '</p>';
		$out .= '<p class="wm-embed__text">' . esc_html( $text );
		if ( '' !== $privacy ) {
			$out .= ' <a href="' . esc_url( $privacy ) . '">' . esc_html__( 'Privacy policy', 'wir-mittendrin-core' ) . '</a>';
		}
		$out .= '</p><p class="wm-embed__actions">';
		if ( '' !== $content ) {
			/* translators: %s: name of the service. */
			$out .= '<button type="button" class="wp-element-button wm-embed__load" hidden data-wp-on--click="actions.load">' . esc_html( sprintf( __( 'Load content from %s', 'wir-mittendrin-core' ), $service ) ) . '</button> ';
		}
		/* translators: %s: name of the service. */
		$out .= '<a class="wm-embed__link" href="' . esc_url( $url ) . '" rel="noopener">' . esc_html( sprintf( __( 'Open on %s', 'wir-mittendrin-core' ), $service ) ) . '</a></p>';
		$out .= '</div>';
		if ( '' !== $content ) {
			$out .= '<template class="wm-embed__content">' . $content . '</template>';
		}
		return $out . '</div>';
	}

	/**
	 * Skript und Stil nur laden, wenn ein Platzhalter vorkommt.
	 */
	private static function assets(): void {
		$base = plugins_url( 'assets/', WIR_MITTENDRIN_CORE_FILE );
		wp_enqueue_style( 'wir-mittendrin-embed', $base . 'css/embed.css', array(), WIR_MITTENDRIN_CORE_VERSION );
		if ( function_exists( 'wp_enqueue_script_module' ) ) {
			wp_enqueue_script_module( 'wir-mittendrin/embed', $base . 'js/embed.js', array( '@wordpress/interactivity' ), WIR_MITTENDRIN_CORE_VERSION );
		}
	}

	/**
	 * Name des Dienstes.
	 *
	 * @param string $url      Adresse.
	 * @param string $provider Kennung des Anbieters (Block).
	 */
	public static function service( string $url, string $provider = '' ): string {
		$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
		foreach ( self::SERVICES as $suffix => $name ) {
			if ( $host === $suffix || str_ends_with( $host, '.' . $suffix ) ) {
				return $name;
			}
		}
		if ( '' !== $provider ) {
			return ucfirst( str_replace( '-', ' ', $provider ) );
		}
		return '' !== $host ? (string) preg_replace( '/^www\./', '', $host ) : __( 'an external service', 'wir-mittendrin-core' );
	}

	/**
	 * Liegt die Adresse auf einem fremden Host?
	 *
	 * @param string $url Adresse.
	 */
	public static function is_external( string $url ): bool {
		$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
		$home = strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
		return '' !== $host && $host !== $home;
	}

	/**
	 * YouTube ohne Cookies (youtube-nocookie.com).
	 *
	 * @param string $html Inhalt.
	 */
	private static function nocookie( string $html ): string {
		return (string) preg_replace( '#https://(www\.)?youtube\.com/embed/#', 'https://www.youtube-nocookie.com/embed/', $html );
	}

	/**
	 * Seitenverhältnis aus den Klassen der Einbettung.
	 *
	 * @param string $html Ausgabe.
	 */
	private static function ratio( string $html ): string {
		if ( preg_match( '/wp-embed-aspect-(\d+)-(\d+)/', $html, $m ) ) {
			return $m[1] . ' / ' . $m[2];
		}
		return '16 / 9';
	}
}
