<?php
/**
 * SEO-Basis (A31, ADR-014): nur ohne erkanntes SEO-Plugin.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Seo;

use WirMittendrin\Core\Modules\Integrations;
use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Kernel\V1\Settings\Registry;
use WirMittendrin\Kernel\V1\Settings\Store;

defined( 'ABSPATH' ) || exit;

/**
 * Meta-Beschreibung, kanonische Adresse der Startseite, Open Graph mit Vorschaubild und
 * strukturierte Daten (Organisation, Beitrag, Brotkrumen) – bewusst schlank, keine Kopie eines
 * SEO-Plugins (A31.17). Ist Yoast SEO, Rank Math, SEOPress, The SEO Framework oder All in One SEO
 * aktiv, gibt Wir-mittendrin nichts davon aus (A31.16). Titel, Permalinks und XML-Sitemaps
 * kommen vom WordPress-Core.
 */
final class Seo {

	public const SECTION = 'seo';
	public const META    = 'wm_meta_description';

	/**
	 * Speicher.
	 *
	 * @var Store|null
	 */
	private static ?Store $store = null;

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
				'label'       => __( 'Search engines', 'wir-mittendrin-core' ),
				'description' => __( 'Descriptions and preview pictures for search engines and social media. If you use an SEO plugin, it takes over.', 'wir-mittendrin-core' ),
				'capability'  => 'manage_options',
				'owner'       => 'plugin',
				'area'        => 'manage',
			)
		);
		$registry->register(
			self::SECTION,
			'enabled',
			array(
				'type'     => 'boolean',
				'default'  => true,
				'label'    => __( 'Basic search engine information', 'wir-mittendrin-core' ),
				'help'     => __( 'Adds a description, a preview picture for social media and structured data about your organisation. Switched off automatically while an SEO plugin such as Yoast SEO or Rank Math is active.', 'wir-mittendrin-core' ),
				'keywords' => array( 'SEO', 'Google', 'Open Graph', __( 'description', 'wir-mittendrin-core' ) ),
			)
		);
	}

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'init', array( self::class, 'register_meta' ), 20 );
		add_action( 'wp_head', array( self::class, 'head' ), 2 );
	}

	/**
	 * Ist die SEO-Basis aktiv (eingeschaltet und kein SEO-Plugin)?
	 */
	public static function active(): bool {
		$enabled = null === self::$store ? true : false !== self::$store->get( self::SECTION, 'enabled' );
		return $enabled && '' === Integrations::seo_plugin();
	}

	/**
	 * Feld „Beschreibung für Suchmaschinen“ an öffentlichen Inhaltstypen.
	 */
	public static function register_meta(): void {
		foreach ( get_post_types( array( 'public' => true ) ) as $type ) {
			$fields = post_type_supports( $type, 'custom-fields' ) || in_array( $type, array( 'post', 'page' ), true );
			if ( 'attachment' === $type || ! $fields ) {
				continue;
			}
			register_post_meta(
				$type,
				self::META,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'revisions_enabled' => post_type_supports( $type, 'revisions' ),
					'sanitize_callback' => static fn( $v ): string => mb_substr( sanitize_textarea_field( (string) $v ), 0, 300 ),
					'auth_callback'     => static fn( $allowed, $key, $post_id ): bool => current_user_can( 'edit_post', (int) $post_id ),
				)
			);
		}
	}

	/**
	 * Ausgabe im Kopf der Seite.
	 */
	public static function head(): void {
		if ( ! self::active() ) {
			return;
		}
		foreach ( self::tags() as $tag ) {
			echo $tag . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- in tags() maskiert.
		}
		foreach ( self::structured_data() as $data ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
		}
	}

	/**
	 * Meta-Tags (maskiert).
	 *
	 * @return list<string>
	 */
	public static function tags(): array {
		$description = self::description();
		$title       = wp_get_document_title();
		$url         = self::url();
		$image       = self::image();
		$tags        = array();
		if ( '' !== $description ) {
			$tags[] = '<meta name="description" content="' . esc_attr( $description ) . '">';
		}
		if ( is_front_page() && ! is_singular() && ! is_paged() ) {
			$tags[] = '<link rel="canonical" href="' . esc_url( home_url( '/' ) ) . '">';
		}
		$og = array(
			'og:type'      => is_singular( 'post' ) ? 'article' : 'website',
			'og:title'     => $title,
			'og:url'       => $url,
			'og:site_name' => wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES ),
			'og:locale'    => get_locale(),
		);
		if ( '' !== $description ) {
			$og['og:description'] = $description;
		}
		if ( $image ) {
			$og['og:image'] = $image['url'];
			if ( $image['width'] ) {
				$og['og:image:width']  = (string) $image['width'];
				$og['og:image:height'] = (string) $image['height'];
			}
			if ( '' !== $image['alt'] ) {
				$og['og:image:alt'] = $image['alt'];
			}
		}
		foreach ( $og as $property => $content ) {
			if ( '' !== (string) $content ) {
				$tags[] = '<meta property="' . esc_attr( $property ) . '" content="' . esc_attr( (string) $content ) . '">';
			}
		}
		$tags[] = '<meta name="twitter:card" content="' . ( $image ? 'summary_large_image' : 'summary' ) . '">';
		return $tags;
	}

	/**
	 * Beschreibung: eigene Angabe, sonst Auszug, sonst Kurzbeschreibung des Vereins.
	 */
	public static function description(): string {
		$text = '';
		if ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof \WP_Post ) {
				$text = (string) get_post_meta( $post->ID, self::META, true );
				if ( '' === $text && ! post_password_required( $post ) ) {
					$text = '' !== $post->post_excerpt ? $post->post_excerpt : wp_trim_words( excerpt_remove_blocks( strip_shortcodes( $post->post_content ) ), 30, '…' );
				}
			}
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$text = (string) term_description();
		}
		if ( '' === trim( wp_strip_all_tags( $text ) ) && ( is_front_page() || is_home() ) ) {
			$text = self::organization( 'description' );
			$text = '' !== $text ? $text : (string) get_bloginfo( 'description' );
		}
		$text = trim( (string) preg_replace( '/\s+/u', ' ', wp_strip_all_tags( $text ) ) );
		return mb_strlen( $text ) > 160 ? rtrim( mb_substr( $text, 0, 157 ) ) . '…' : $text;
	}

	/**
	 * Strukturierte Daten (schema.org) der aktuellen Seite.
	 *
	 * @return list<array<string,mixed>>
	 */
	public static function structured_data(): array {
		$out = array();
		if ( is_front_page() ) {
			$out[] = self::organization_schema();
		}
		if ( is_singular( 'post' ) ) {
			$post = get_queried_object();
			if ( $post instanceof \WP_Post ) {
				$article = array(
					'@context'      => 'https://schema.org',
					'@type'         => 'BlogPosting',
					'headline'      => wp_strip_all_tags( get_the_title( $post ) ),
					'datePublished' => get_post_time( 'c', true, $post ),
					'dateModified'  => get_post_modified_time( 'c', true, $post ),
					'url'           => get_permalink( $post ),
					'author'        => array(
						'@type' => 'Person',
						'name'  => get_the_author_meta( 'display_name', (int) $post->post_author ),
					),
					'publisher'     => array(
						'@type' => 'Organization',
						'name'  => self::name(),
					),
				);
				$image   = self::image();
				if ( $image ) {
					$article['image'] = $image['url'];
				}
				$out[] = $article;
			}//end if
		}//end if
		$crumbs = self::breadcrumbs();
		if ( count( $crumbs ) > 1 ) {
			$items = array();
			foreach ( $crumbs as $i => $crumb ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => $crumb[0],
					'item'     => $crumb[1],
				);
			}
			$out[] = array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $items,
			);
		}
		return $out;
	}

	/**
	 * Organisation aus den Vereinsdaten.
	 *
	 * @return array<string,mixed>
	 */
	public static function organization_schema(): array {
		$data  = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => self::name(),
			'url'      => home_url( '/' ),
		);
		$email = self::organization( 'email' );
		if ( is_email( $email ) ) {
			$data['email'] = $email;
		}
		$phone = self::organization( 'phone' );
		if ( '' !== $phone ) {
			$data['telephone'] = $phone;
		}
		$street = self::organization( 'street' );
		$city   = self::organization( 'city' );
		if ( '' !== $street || '' !== $city ) {
			$data['address'] = array_filter(
				array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => $street,
					'postalCode'      => self::organization( 'postal_code' ),
					'addressLocality' => $city,
				)
			);
		}
		$logo = (int) get_theme_mod( 'custom_logo' );
		if ( $logo ) {
			$url = wp_get_attachment_image_url( $logo, 'full' );
			if ( $url ) {
				$data['logo'] = $url;
			}
		}
		$same = array();
		foreach ( array( 'social_facebook', 'social_instagram', 'social_youtube', 'social_mastodon' ) as $key ) {
			$value = self::organization( $key );
			if ( str_starts_with( $value, 'https://' ) ) {
				$same[] = $value;
			}
		}
		if ( $same ) {
			$data['sameAs'] = $same;
		}
		$description = self::organization( 'description' );
		if ( '' !== $description ) {
			$data['description'] = $description;
		}
		return $data;
	}

	/**
	 * Brotkrumen: Startseite › übergeordnete Seiten › aktuelle Seite (bzw. Übersicht › Eintrag).
	 *
	 * @return list<array{0:string,1:string}>
	 */
	public static function breadcrumbs(): array {
		if ( is_front_page() || ! is_singular() ) {
			return array();
		}
		$post = get_queried_object();
		if ( ! $post instanceof \WP_Post ) {
			return array();
		}
		$crumbs = array( array( __( 'Home', 'wir-mittendrin-core' ), home_url( '/' ) ) );
		if ( 'page' === $post->post_type ) {
			foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
				$crumbs[] = array( wp_strip_all_tags( get_the_title( $ancestor ) ), (string) get_permalink( $ancestor ) );
			}
		} elseif ( 'post' !== $post->post_type ) {
			$archive = get_post_type_archive_link( $post->post_type );
			$object  = get_post_type_object( $post->post_type );
			if ( $archive && $object ) {
				$crumbs[] = array( (string) $object->labels->name, $archive );
			}
		}
		$crumbs[] = array( wp_strip_all_tags( get_the_title( $post ) ), (string) get_permalink( $post ) );
		return $crumbs;
	}

	/**
	 * Vorschaubild: Beitragsbild, sonst Logo.
	 *
	 * @return array{url:string,width:int,height:int,alt:string}|null
	 */
	public static function image(): ?array {
		$id = is_singular() ? (int) get_post_thumbnail_id( get_queried_object_id() ) : 0;
		$id = $id ? $id : (int) get_theme_mod( 'custom_logo' );
		if ( ! $id ) {
			return null;
		}
		$src = wp_get_attachment_image_src( $id, 'large' );
		if ( ! $src ) {
			return null;
		}
		return array(
			'url'    => (string) $src[0],
			'width'  => (int) $src[1],
			'height' => (int) $src[2],
			'alt'    => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ),
		);
	}

	/**
	 * Adresse der aktuellen Seite.
	 */
	private static function url(): string {
		if ( is_singular() ) {
			return (string) get_permalink( get_queried_object_id() );
		}
		if ( is_front_page() || is_home() ) {
			return home_url( '/' );
		}
		$term = get_queried_object();
		if ( $term instanceof \WP_Term ) {
			$link = get_term_link( $term );
			return is_string( $link ) ? $link : home_url( '/' );
		}
		return home_url( '/' );
	}

	/**
	 * Name des Vereins.
	 */
	private static function name(): string {
		$name = self::organization( 'name' );
		return '' !== $name ? $name : wp_specialchars_decode( (string) get_bloginfo( 'name' ), ENT_QUOTES );
	}

	/**
	 * Angabe aus den Vereinsdaten.
	 *
	 * @param string $key Schlüssel.
	 */
	private static function organization( string $key ): string {
		try {
			return trim( (string) Kernel::instance()->store->get( 'organization', $key ) );
		} catch ( \Throwable $e ) {
			return '';
		}
	}
}
