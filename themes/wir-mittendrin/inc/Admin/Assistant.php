<?php
/**
 * Einrichtungsassistent und Schnellstart: Zustand, Vorbelegung, Abschluss (Phase 4b-2, ADR-028).
 *
 * @package WirMittendrin
 */

namespace WirMittendrin\Theme\Admin;

use WirMittendrin\Kernel\V1\Kernel;
use WirMittendrin\Theme\Design\DesignManager;
use WirMittendrin\Theme\Design\Manifest;
use WirMittendrin\Theme\Editor\PatternLibrary;
use WP_Error;
use WP_Post;
use WP_REST_Request;
use WP_REST_Server;

defined( 'ABSPATH' ) || exit;

/**
 * Grundsätze (Plan §11, A07.19):
 * - Der Assistent wird angeboten, nie erzwungen; er leitet nicht um.
 * - Bis „Abschließen“ wird nichts an der Webseite geändert; die Auswahl liegt im Zustand.
 * - Beim Abschließen wird zuerst gesichert; vorhandene Inhalte werden nie überschrieben.
 * - Neue Seiten entstehen immer als Entwurf.
 */
final class Assistant {

	public const OPTION     = 'wir_mittendrin_setup';
	public const PAGE_META  = '_wir_mittendrin_setup_page';
	public const FRONT_META = '_wir_mittendrin_front_candidate';
	public const STEPS      = array( 'verein', 'logo', 'design', 'farben', 'kontakt', 'seiten', 'navigation', 'startseite', 'zusammenfassung' );
	public const CONTACT    = array( 'email', 'phone', 'street', 'postal_code', 'city' );
	public const MENU_PAGES = array( 'ueber-uns', 'aktuelles', 'spenden', 'kontakt' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_action( 'after_switch_theme', array( self::class, 'on_activation' ) );
		add_action( 'rest_api_init', array( self::class, 'routes' ) );
		add_action( 'transition_post_status', array( self::class, 'on_publish' ), 10, 3 );
		add_action( 'admin_notices', array( self::class, 'activation_notice' ) );
	}

	/**
	 * Nach der Aktivierung: Assistent anbieten (nichts anlegen, nicht umleiten).
	 */
	public static function on_activation(): void {
		$state = self::state();
		if ( 'done' !== $state['status'] ) {
			$state['status'] = 'in_progress' === $state['status'] ? 'in_progress' : 'new';
			$state['notice'] = true;
			update_option( self::OPTION, $state, false );
		}
	}

	/**
	 * Einmaliger Hinweis nach der Aktivierung auf der Theme-Seite.
	 */
	public static function activation_notice(): void {
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		$state  = self::state();
		if ( null === $screen || 'themes' !== $screen->id || empty( $state['notice'] ) || ! Capabilities::can( 'manage' ) ) {
			return;
		}
		$state['notice'] = false;
		update_option( self::OPTION, $state, false );
		printf(
			'<div class="notice notice-info is-dismissible"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
			esc_html__( 'Wir-mittendrin is active. A short assistant helps you set up your website step by step – you can skip it at any time.', 'wir-mittendrin' ),
			esc_url( admin_url( 'admin.php?page=wir-mittendrin#/assistent' ) ),
			esc_html__( 'Start setup', 'wir-mittendrin' )
		);
	}

	/**
	 * Gespeicherter Zustand mit Standardwerten.
	 *
	 * @return array{status: string, step: int, done: list<string>, skipped: list<string>, choices: array<string,mixed>, notice: bool, updated: string, updatedBy: int}
	 */
	public static function state(): array {
		$raw = get_option( self::OPTION, array() );
		$raw = is_array( $raw ) ? $raw : array();
		return array(
			'status'    => in_array( $raw['status'] ?? '', array( 'new', 'in_progress', 'done', 'dismissed' ), true ) ? (string) $raw['status'] : 'new',
			'step'      => max( 0, min( count( self::STEPS ) - 1, (int) ( $raw['step'] ?? 0 ) ) ),
			'done'      => self::step_list( $raw['done'] ?? array() ),
			'skipped'   => self::step_list( $raw['skipped'] ?? array() ),
			'choices'   => is_array( $raw['choices'] ?? null ) ? $raw['choices'] : array(),
			'notice'    => ! empty( $raw['notice'] ),
			'updated'   => (string) ( $raw['updated'] ?? '' ),
			'updatedBy' => (int) ( $raw['updatedBy'] ?? 0 ),
		);
	}

	/**
	 * Nur bekannte Schritte.
	 *
	 * @param mixed $values Liste.
	 * @return list<string>
	 */
	private static function step_list( $values ): array {
		return array_values( array_intersect( self::STEPS, is_array( $values ) ? array_map( 'strval', $values ) : array() ) );
	}

	/**
	 * Zustand speichern („Weiter“, „Überspringen“, „Später fortsetzen“). Ändert nichts an der Webseite.
	 *
	 * @param array<string,mixed> $input Eingabe.
	 * @return array<string,mixed>
	 */
	public static function save( array $input ): array {
		$state = self::state();
		if ( isset( $input['step'] ) ) {
			$state['step'] = max( 0, min( count( self::STEPS ) - 1, (int) $input['step'] ) );
		}
		foreach ( array( 'done', 'skipped' ) as $key ) {
			if ( isset( $input[ $key ] ) ) {
				$state[ $key ] = self::step_list( $input[ $key ] );
			}
		}
		if ( isset( $input['choices'] ) && is_array( $input['choices'] ) ) {
			$state['choices'] = self::sanitize_choices( array_merge( $state['choices'], $input['choices'] ) );
		}
		if ( isset( $input['status'] ) && in_array( $input['status'], array( 'in_progress', 'dismissed' ), true ) ) {
			$state['status'] = (string) $input['status'];
		} elseif ( 'done' !== $state['status'] ) {
			$state['status'] = 'in_progress';
		}
		$state['updated']   = current_time( 'mysql', true );
		$state['updatedBy'] = get_current_user_id();
		update_option( self::OPTION, $state, false );
		return self::response();
	}

	/**
	 * Assistent erneut starten (A07.02): Fortschritt zurück, Webseite unverändert.
	 *
	 * @return array<string,mixed>
	 */
	public static function restart(): array {
		$state            = self::state();
		$state['status']  = 'in_progress';
		$state['step']    = 0;
		$state['done']    = array();
		$state['skipped'] = array();
		$state['choices'] = array();
		$state['updated'] = current_time( 'mysql', true );
		update_option( self::OPTION, $state, false );
		return self::response();
	}

	/**
	 * Auswahl bereinigen.
	 *
	 * @param array<string,mixed> $c Auswahl.
	 * @return array<string,mixed>
	 */
	public static function sanitize_choices( array $c ): array {
		$out = array();
		foreach ( array( 'name', 'description' ) as $key ) {
			if ( isset( $c[ $key ] ) ) {
				$out[ $key ] = 'description' === $key ? sanitize_textarea_field( (string) $c[ $key ] ) : sanitize_text_field( (string) $c[ $key ] );
			}
		}
		if ( isset( $c['applyTitle'] ) ) {
			$out['applyTitle'] = (bool) $c['applyTitle'];
		}
		if ( isset( $c['logo'] ) ) {
			$out['logo'] = absint( $c['logo'] );
		}
		if ( isset( $c['logoUrl'] ) ) {
			$out['logoUrl'] = esc_url_raw( (string) $c['logoUrl'] );
		}
		foreach ( array( 'design', 'colorSet', 'fontPair' ) as $key ) {
			if ( isset( $c[ $key ] ) ) {
				$out[ $key ] = sanitize_key( (string) $c[ $key ] );
			}
		}
		if ( isset( $c['frontLayout'] ) ) {
			$out['frontLayout'] = sanitize_text_field( (string) $c['frontLayout'] );
		}
		if ( isset( $c['contact'] ) && is_array( $c['contact'] ) ) {
			foreach ( self::CONTACT as $key ) {
				if ( isset( $c['contact'][ $key ] ) ) {
					$value                  = (string) $c['contact'][ $key ];
					$out['contact'][ $key ] = 'email' === $key ? sanitize_email( $value ) : sanitize_text_field( $value );
				}
			}
		}
		if ( isset( $c['pages'] ) && is_array( $c['pages'] ) ) {
			foreach ( array_keys( self::page_definitions() ) as $key ) {
				if ( isset( $c['pages'][ $key ] ) && in_array( $c['pages'][ $key ], array( 'create', 'existing', 'skip' ), true ) ) {
					$out['pages'][ $key ] = $c['pages'][ $key ];
				}
			}
		}
		if ( isset( $c['sampleTexts'] ) ) {
			$out['sampleTexts'] = (bool) $c['sampleTexts'];
		}
		if ( isset( $c['demo'] ) ) {
			$out['demo'] = (bool) $c['demo'];
		}
		if ( isset( $c['menu'] ) && in_array( $c['menu'], array( 'create', 'add', 'keep' ), true ) ) {
			$out['menu'] = $c['menu'];
		}
		if ( isset( $c['front'] ) && in_array( $c['front'], array( 'keep', 'new', 'skip' ), true ) ) {
			$out['front'] = $c['front'];
		}
		return $out;
	}

	/**
	 * Seiten, die der Assistent anbietet.
	 *
	 * @return array<string,array{title: string, slugs: list<string>, required: bool}>
	 */
	public static function page_definitions(): array {
		return array(
			'ueber-uns'   => array(
				'title'    => __( 'About us', 'wir-mittendrin' ),
				'slugs'    => array( 'ueber-uns', 'about-us', 'about' ),
				'required' => false,
			),
			'aktuelles'   => array(
				'title'    => __( 'News', 'wir-mittendrin' ),
				'slugs'    => array( 'aktuelles', 'news', 'blog' ),
				'required' => false,
			),
			'spenden'     => array(
				'title'    => __( 'Donate', 'wir-mittendrin' ),
				'slugs'    => array( 'spenden', 'donate', 'donations' ),
				'required' => false,
			),
			'kontakt'     => array(
				'title'    => __( 'Contact', 'wir-mittendrin' ),
				'slugs'    => array( 'kontakt', 'contact' ),
				'required' => false,
			),
			'impressum'   => array(
				'title'    => __( 'Legal notice', 'wir-mittendrin' ),
				'slugs'    => array( 'impressum', 'imprint', 'legal-notice' ),
				'required' => true,
			),
			'datenschutz' => array(
				'title'    => __( 'Privacy policy', 'wir-mittendrin' ),
				'slugs'    => array( 'datenschutz', 'privacy-policy', 'datenschutzerklaerung' ),
				'required' => true,
			),
		);
	}

	/**
	 * Vorhandene Seite zu einem Eintrag finden (auch Entwürfe; Papierkorb zählt nicht).
	 *
	 * @param string $key Eintrag.
	 */
	public static function existing_page( string $key ): ?WP_Post {
		if ( 'datenschutz' === $key ) {
			$id   = (int) get_option( 'wp_page_for_privacy_policy' );
			$post = $id ? get_post( $id ) : null;
			if ( $post instanceof WP_Post && 'trash' !== $post->post_status ) {
				return $post;
			}
		}
		$def = self::page_definitions()[ $key ] ?? null;
		if ( null === $def ) {
			return null;
		}
		foreach ( $def['slugs'] as $slug ) {
			$post = get_page_by_path( $slug );
			if ( $post instanceof WP_Post && 'trash' !== $post->post_status ) {
				return $post;
			}
		}
		$found = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'title'          => $def['title'],
				'posts_per_page' => 1,
			)
		);
		return $found[0] ?? null;
	}

	/**
	 * Aktueller Stand der Webseite zur Vorbelegung und Konfliktanzeige.
	 *
	 * @return array<string,mixed>
	 */
	public static function site(): array {
		$org     = self::organization();
		$values  = $org ? $org->effective( 'organization' ) : array();
		$pages   = array();
		$page_on = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
		foreach ( self::page_definitions() as $key => $def ) {
			$post    = self::existing_page( $key );
			$pages[] = array(
				'key'      => $key,
				'title'    => $def['title'],
				'required' => $def['required'],
				'existing' => $post ? self::page_info( $post ) : null,
			);
		}
		$logo      = (int) get_option( 'site_logo' );
		$front     = $page_on ? get_post( $page_on ) : null;
		$blogname  = (string) get_option( 'blogname' );
		$org_draft = $org ? ! empty( $org->draft( 'organization' )['changes'] ) : false;
		return array(
			'name'              => (string) ( $values['name'] ?? '' ) !== '' ? (string) $values['name'] : $blogname,
			'description'       => (string) ( $values['description'] ?? '' ) !== '' ? (string) $values['description'] : (string) get_option( 'blogdescription' ),
			'siteTitle'         => $blogname,
			'titleIsDefault'    => '' === $blogname || in_array( $blogname, array( 'My WordPress Website', 'Meine WordPress-Website', 'WordPress' ), true ),
			'logo'              => array(
				'id'  => $logo,
				'url' => $logo ? (string) wp_get_attachment_image_url( $logo, 'medium' ) : '',
			),
			'design'            => DesignManager::active(),
			'contact'           => array_intersect_key( array_merge( array_fill_keys( self::CONTACT, '' ), array_map( 'strval', $values ) ), array_flip( self::CONTACT ) ),
			'pages'             => $pages,
			'menu'              => self::menu_info(),
			'front'             => $front ? self::page_info( $front ) : null,
			'frontLayouts'      => self::front_layouts(),
			'organizationDraft' => $org_draft,
			'designDraft'       => ! empty( DesignManager::state()['draft']['changes'] ),
		);
	}

	/**
	 * Angaben zu einer Seite.
	 *
	 * @param WP_Post $post Seite.
	 * @return array{id: int, title: string, status: string, editUrl: string, viewUrl: string}
	 */
	public static function page_info( WP_Post $post ): array {
		return array(
			'id'      => (int) $post->ID,
			'title'   => get_the_title( $post ),
			'status'  => (string) $post->post_status,
			'editUrl' => (string) get_edit_post_link( $post->ID, 'raw' ),
			'viewUrl' => 'publish' === $post->post_status ? (string) get_permalink( $post ) : (string) get_preview_post_link( $post ),
		);
	}

	/**
	 * Das Menü, das Kopf- und Fußbereich verwenden (zuletzt angelegtes `wp_navigation`).
	 *
	 * @return array{id: int, title: string, items: int}|null
	 */
	public static function menu_info(): ?array {
		$menus = get_posts(
			array(
				'post_type'      => 'wp_navigation',
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			)
		);
		if ( array() === $menus ) {
			return null;
		}
		return array(
			'id'    => (int) $menus[0]->ID,
			'title' => get_the_title( $menus[0] ),
			'items' => substr_count( (string) $menus[0]->post_content, '<!-- wp:navigation-link' ) + substr_count( (string) $menus[0]->post_content, '<!-- wp:navigation-submenu' ),
		);
	}

	/**
	 * Aufbauten für eine neue Startseite.
	 *
	 * @return list<array{name: string, title: string, description: string}>
	 */
	public static function front_layouts(): array {
		$out = array();
		foreach ( PatternLibrary::items() as $item ) {
			if ( in_array( 'wir-mittendrin-startseiten', $item['categories'], true ) ) {
				$out[] = array(
					'name'        => $item['name'],
					'title'       => $item['title'],
					'description' => $item['description'],
				);
			}
		}
		return $out;
	}

	/**
	 * Antwort für die App.
	 *
	 * @return array<string,mixed>
	 */
	public static function response(): array {
		$state = self::state();
		unset( $state['notice'] );
		return array(
			'state'    => $state,
			'steps'    => self::STEPS,
			'site'     => self::site(),
			'demoSets' => self::demo_sets(),
		);
	}

	/**
	 * Fortschritt für Übersicht und Startdaten.
	 *
	 * @return array{status: string, step: int, total: int, done: int}
	 */
	public static function progress(): array {
		$state = self::state();
		return array(
			'status' => $state['status'],
			'step'   => $state['step'],
			'total'  => count( self::STEPS ),
			'done'   => count( array_unique( array_merge( $state['done'], $state['skipped'] ) ) ),
		);
	}

	/**
	 * Speicher der Vereinsdaten.
	 */
	private static function organization(): ?\WirMittendrin\Kernel\V1\Settings\Store {
		try {
			return Kernel::instance()->store;
		} catch ( \Throwable $e ) {
			return null;
		}
	}

	/**
	 * Abschließen: sichern, dann übernehmen. Gibt eine Liste der Schritte mit Ergebnis zurück.
	 *
	 * @return array<string,mixed>
	 */
	public static function finish(): array {
		$state   = self::state();
		$c       = self::sanitize_choices( $state['choices'] );
		$skipped = $state['skipped'];
		$report  = array();
		$active  = DesignManager::active();

		// 1. Sicherung des aktuellen Stands (Gestaltung; Einstellungen sichert der Speicher bei jedem Veröffentlichen).
		$backup   = DesignManager::backup( $active, 'setup' );
		$report[] = self::line( 'backup', 'ok', __( 'The previous design was backed up. You can restore it under “Manage website › Tools”.', 'wir-mittendrin' ) );
		unset( $backup );

		// 2. Vereinsdaten (Name, Beschreibung, Kontakt) – nur geänderte, nicht leere Werte.
		$report[] = self::apply_organization( $c, $skipped );

		// 3. Titel der Webseite nur, wenn gewünscht.
		if ( ! in_array( 'verein', $skipped, true ) && ! empty( $c['applyTitle'] ) && '' !== ( $c['name'] ?? '' ) ) {
			update_option( 'blogname', $c['name'] );
			if ( '' !== ( $c['description'] ?? '' ) ) {
				update_option( 'blogdescription', wp_trim_words( $c['description'], 20, '…' ) );
			}
			$report[] = self::line( 'title', 'ok', __( 'The website title was updated.', 'wir-mittendrin' ) );
		}

		// 4. Logo.
		if ( ! in_array( 'logo', $skipped, true ) && ! empty( $c['logo'] ) && (int) get_option( 'site_logo' ) !== (int) $c['logo'] && wp_attachment_is_image( (int) $c['logo'] ) ) {
			update_option( 'site_logo', (int) $c['logo'] );
			$report[] = self::line( 'logo', 'ok', __( 'The logo was set. The previous logo remains in the media library.', 'wir-mittendrin' ) );
		}

		// 5. Design, Farben, Schriften.
		$report = array_merge( $report, self::apply_design( $c, $skipped ) );

		// 6. Seiten (immer als Entwurf).
		$created = array();
		if ( ! in_array( 'seiten', $skipped, true ) ) {
			foreach ( self::page_definitions() as $key => $def ) {
				$choice = $c['pages'][ $key ] ?? ( self::existing_page( $key ) ? 'existing' : 'create' );
				if ( 'create' !== $choice ) {
					continue;
				}
				$id = self::in_site_locale( static fn() => self::create_page( self::page_definitions()[ $key ]['title'], self::page_content( $key, (bool) ( $c['sampleTexts'] ?? true ) ), $def['slugs'][0] ) );
				if ( ! is_wp_error( $id ) ) {
					$created[ $key ] = $id;
					$privacy         = (int) get_option( 'wp_page_for_privacy_policy' );
					if ( 'datenschutz' === $key && ( 0 === $privacy || ! get_post( $privacy ) instanceof WP_Post || 'trash' === get_post_status( $privacy ) ) ) {
						update_option( 'wp_page_for_privacy_policy', $id );
					}
					if ( 'impressum' === $key ) {
						self::remember_imprint( (int) $id );
					}
				}
			}
			if ( array() !== $created ) {
				$report[] = self::line(
					'pages',
					'ok',
					sprintf(
						/* translators: %d: number of pages. */
						_n( '%d page was created as a draft.', '%d pages were created as drafts.', count( $created ), 'wir-mittendrin' ),
						count( $created )
					),
					array_values( array_map( static fn( int $id ): array => self::page_info( get_post( $id ) ), $created ) )
				);
			}
		}//end if

		// 7. Navigation.
		if ( ! in_array( 'navigation', $skipped, true ) ) {
			$report[] = self::apply_menu( $c['menu'] ?? ( self::menu_info() ? 'add' : 'create' ), $created );
		}

		// 8. Startseite (Entwurf; wird beim Veröffentlichen zur Startseite).
		if ( ! in_array( 'startseite', $skipped, true ) && 'new' === ( $c['front'] ?? '' ) ) {
			$layout = (string) ( $c['frontLayout'] ?? 'wir-mittendrin/startseite-klassisch' );
			$id     = self::in_site_locale(
				static function () use ( $layout ) {
					$content = PatternLibrary::content( $layout );
					return self::create_page( __( 'Home', 'wir-mittendrin' ), '' !== $content ? $content : PatternLibrary::content( 'wir-mittendrin/startseite-klassisch' ), 'startseite' );
				}
			);
			if ( ! is_wp_error( $id ) ) {
				update_post_meta( $id, self::FRONT_META, 1 );
				$report[] = self::line( 'front', 'ok', __( 'A new home page was created as a draft. As soon as you publish it, it becomes the home page of your website.', 'wir-mittendrin' ), array( self::page_info( get_post( $id ) ) ) );
			}
		}

		// 9. Optional: Demo-Inhalte des gewählten Designs ergänzen (A07.13). Die Seiten des
		// Assistenten haben Vorrang; Demo-Seiten mit derselben Adresse werden übersprungen.
		if ( ! empty( $c['demo'] ) ) {
			$report[] = self::apply_demo();
		}

		$state['status']  = 'done';
		$state['done']    = array_values( array_diff( self::STEPS, $skipped ) );
		$state['updated'] = current_time( 'mysql', true );
		update_option( self::OPTION, $state, false );

		/**
		 * Einrichtungsassistent abgeschlossen.
		 *
		 * @param array $report Ergebnis je Schritt.
		 */
		do_action( 'wir_mittendrin_setup_finished', $report );
		return array_merge( self::response(), array( 'report' => array_values( array_filter( $report ) ) ) );
	}

	/**
	 * Demo-Webseiten je Design (nur mit dem Begleitplugin).
	 *
	 * @return array<string,string> Design => Set-Kennung (nur noch nicht importierte).
	 */
	private static function demo_sets(): array {
		if ( ! class_exists( '\\WirMittendrin\\Core\\Demo\\DemoSets' ) || ! current_user_can( 'manage_options' ) ) {
			return array();
		}
		$out = array();
		foreach ( \WirMittendrin\Core\Demo\DemoSets::overview() as $set ) {
			if ( '' !== $set['design'] && ! $set['installed'] && ! isset( $out[ $set['design'] ] ) ) {
				$out[ $set['design'] ] = $set['id'];
			}
		}
		return $out;
	}

	/**
	 * Demo-Inhalte des aktiven Designs importieren.
	 *
	 * @return array<string,mixed> Ergebniszeile.
	 */
	private static function apply_demo(): array {
		$set = self::demo_sets()[ DesignManager::active() ] ?? '';
		if ( '' === $set ) {
			return self::line( 'demo', 'skipped', __( 'There is no demo content for this design.', 'wir-mittendrin' ) );
		}
		$result = \WirMittendrin\Core\Demo\Importer::run( $set, false );
		if ( is_wp_error( $result ) ) {
			return self::line( 'demo', 'skipped', $result->get_error_message() );
		}
		$count = (int) $result['created'];
		return self::line(
			'demo',
			'ok',
			sprintf(
				/* translators: %d: number of entries. */
				_n( 'Demo content added: %d entry. You can remove it again under “Manage website › Tools”.', 'Demo content added: %d entries. You can remove them again under “Manage website › Tools”.', $count, 'wir-mittendrin' ),
				$count
			)
		);
	}

	/**
	 * Eine Ergebniszeile.
	 *
	 * @param string                         $id      Kennung.
	 * @param string                         $status  ok|draft|skipped.
	 * @param string                         $message Text.
	 * @param list<array<string,mixed>>|null $pages   Seiten.
	 * @return array<string,mixed>
	 */
	private static function line( string $id, string $status, string $message, ?array $pages = null ): array {
		return array_filter(
			array(
				'id'      => $id,
				'status'  => $status,
				'message' => $message,
				'pages'   => $pages,
			),
			static fn( $v ): bool => null !== $v
		);
	}

	/**
	 * Vereinsdaten übernehmen. Bei offenem Entwurf nur in den Entwurf (nichts Fremdes veröffentlichen).
	 *
	 * @param array<string,mixed> $c       Auswahl.
	 * @param string[]            $skipped Übersprungene Schritte.
	 * @return array<string,mixed>
	 */
	private static function apply_organization( array $c, array $skipped ): array {
		$store = self::organization();
		if ( null === $store ) {
			return array();
		}
		$current = $store->effective( 'organization' );
		$changes = array();
		if ( ! in_array( 'verein', $skipped, true ) ) {
			foreach ( array( 'name', 'description' ) as $key ) {
				if ( '' !== (string) ( $c[ $key ] ?? '' ) && (string) ( $current[ $key ] ?? '' ) !== $c[ $key ] ) {
					$changes[ $key ] = $c[ $key ];
				}
			}
		}
		if ( ! in_array( 'kontakt', $skipped, true ) ) {
			foreach ( self::CONTACT as $key ) {
				$value = (string) ( $c['contact'][ $key ] ?? '' );
				if ( '' !== $value && (string) ( $current[ $key ] ?? '' ) !== $value ) {
					$changes[ $key ] = $value;
				}
			}
		}
		if ( array() === $changes ) {
			return array();
		}
		$had_draft = ! empty( $store->draft( 'organization' )['changes'] );
		try {
			$etag = $store->save_draft( 'organization', $changes, $store->etag( 'organization' ) );
			if ( $had_draft ) {
				return self::line( 'organization', 'draft', __( 'The club data were added to the existing draft, because someone had already started changes there. Publish them under “Manage website › Club data”.', 'wir-mittendrin' ) );
			}
			$store->publish( 'organization', $etag );
		} catch ( \Throwable $e ) {
			return self::line( 'organization', 'error', __( 'The club data could not be saved. Please enter them under “Manage website › Club data”.', 'wir-mittendrin' ) );
		}
		return self::line( 'organization', 'ok', __( 'Name, description and contact details were saved in the club data.', 'wir-mittendrin' ) );
	}

	/**
	 * Neu angelegte Impressum-Seite in den Vereinsdaten eintragen (Link im Fußbereich, auch wenn
	 * die Adresse wegen einer gleichnamigen Seite nicht /impressum/ ist). Nur, wenn noch keine Seite
	 * gewählt ist und kein fremder Entwurf der Vereinsdaten offen ist.
	 *
	 * @param int $id Seite.
	 */
	private static function remember_imprint( int $id ): void {
		$store = self::organization();
		if ( null === $store || 0 !== (int) ( $store->effective( 'organization' )['imprint_page'] ?? 0 ) || ! empty( $store->draft( 'organization' )['changes'] ) ) {
			return;
		}
		try {
			$etag = $store->save_draft( 'organization', array( 'imprint_page' => $id ), $store->etag( 'organization' ) );
			$store->publish( 'organization', $etag );
		} catch ( \Throwable $e ) {
			// Ohne Eintrag gilt die automatische Erkennung (/impressum/).
			unset( $e );
		}
	}

	/**
	 * Design, Farbset und Schriftpaar übernehmen.
	 *
	 * @param array<string,mixed> $c       Auswahl.
	 * @param string[]            $skipped Übersprungene Schritte.
	 * @return list<array<string,mixed>>
	 */
	private static function apply_design( array $c, array $skipped ): array {
		$out    = array();
		$design = in_array( 'design', $skipped, true ) ? '' : (string) ( $c['design'] ?? '' );
		$set    = in_array( 'farben', $skipped, true ) ? '' : (string) ( $c['colorSet'] ?? '' );
		$pair   = in_array( 'farben', $skipped, true ) ? '' : (string) ( $c['fontPair'] ?? '' );
		$wants  = ( '' !== $design && DesignManager::active() !== $design ) || ( '' !== $set && 'standard' !== $set ) || ( '' !== $pair && 'standard' !== $pair );
		if ( ! $wants ) {
			return $out;
		}
		if ( ! empty( DesignManager::state()['draft']['changes'] ) ) {
			return array( self::line( 'design', 'draft', __( 'The design was not changed, because there is an unpublished design draft. Publish or discard it under “Design the website › Colours and fonts” first.', 'wir-mittendrin' ) ) );
		}
		if ( '' !== $design && DesignManager::active() !== $design ) {
			$result = DesignManager::switch_to( $design );
			if ( is_wp_error( $result ) ) {
				return array( self::line( 'design', 'error', $result->get_error_message() ) );
			}
			$manifest = Manifest::get( $design );
			$out[]    = self::line(
				'design',
				'ok',
				sprintf(
					/* translators: %s: design name. */
					__( 'The design “%s” is now active. You can switch back at any time under “Design the website › Designs”.', 'wir-mittendrin' ),
					(string) ( $manifest['title'] ?? $design )
				)
			);
		}
		$active   = DesignManager::active();
		$manifest = Manifest::get( $active ) ?? array();
		$changes  = array();
		foreach ( (array) ( $manifest['colorSets'] ?? array() ) as $entry ) {
			if ( '' !== $set && 'standard' !== $set && ( $entry['slug'] ?? '' ) === $set ) {
				$names = Manifest::palette_names( $active );
				$list  = array();
				foreach ( array_merge( Manifest::palette( $active ), (array) $entry['colors'] ) as $slug => $color ) {
					$list[] = array(
						'slug'  => (string) $slug,
						'name'  => (string) ( $names[ $slug ] ?? $slug ),
						'color' => (string) $color,
					);
				}
				$changes['settings.color.palette.theme'] = $list;
			}
		}
		foreach ( (array) ( $manifest['fontPairs'] ?? array() ) as $entry ) {
			if ( '' !== $pair && 'standard' !== $pair && ( $entry['slug'] ?? '' ) === $pair ) {
				$changes['settings.typography.fontFamilies.theme'] = $entry['families'];
			}
		}
		if ( array() !== $changes ) {
			DesignManager::save_draft( $changes );
			$result = DesignManager::publish_draft( true );
			$out[]  = is_wp_error( $result )
				? self::line( 'colors', 'error', $result->get_error_message() )
				: self::line( 'colors', 'ok', __( 'Colours and fonts were applied. Earlier versions are available under “Design the website › Colours and fonts”.', 'wir-mittendrin' ) );
		}
		return $out;
	}

	/**
	 * Menü: neu anlegen (wenn keines existiert) oder neue Seiten ans vorhandene anhängen.
	 * Links auf Entwürfe zeigt WordPress erst, wenn die Seite veröffentlicht ist.
	 *
	 * @param string            $choice  create|add|keep.
	 * @param array<string,int> $created Neu angelegte Seiten.
	 * @return array<string,mixed>
	 */
	private static function apply_menu( string $choice, array $created ): array {
		if ( 'keep' === $choice ) {
			return array();
		}
		$ids = array();
		foreach ( self::MENU_PAGES as $key ) {
			$post = isset( $created[ $key ] ) ? get_post( $created[ $key ] ) : self::existing_page( $key );
			if ( $post instanceof WP_Post ) {
				$ids[] = (int) $post->ID;
			}
		}
		if ( array() === $ids ) {
			return array();
		}
		$menu  = self::menu_info();
		$links = '';
		$have  = $menu ? (string) get_post_field( 'post_content', $menu['id'] ) : '';
		foreach ( $ids as $id ) {
			if ( str_contains( $have, '"id":' . $id . ',' ) || str_contains( $have, '"id":' . $id . '}' ) ) {
				continue;
			}
			$links .= self::nav_link( $id );
		}
		if ( 'add' === $choice && $menu ) {
			if ( '' === $links ) {
				return array();
			}
			wp_update_post(
				array(
					'ID'           => $menu['id'],
					'post_content' => wp_slash( rtrim( $have ) . "\n" . $links ),
				)
			);
			return self::line( 'menu', 'ok', __( 'The new pages were added to your menu. They appear there as soon as they are published.', 'wir-mittendrin' ) );
		}
		wp_insert_post(
			array(
				'post_type'    => 'wp_navigation',
				'post_status'  => 'publish',
				'post_title'   => self::in_site_locale( static fn() => __( 'Main menu', 'wir-mittendrin' ) ),
				'post_content' => wp_slash( $links ),
				'meta_input'   => array( self::PAGE_META => 1 ),
			)
		);
		return self::line( 'menu', 'ok', __( 'A menu was created. Pages appear in it as soon as they are published.', 'wir-mittendrin' ) );
	}

	/**
	 * Menüeintrag für eine Seite.
	 *
	 * @param int $id Seite.
	 */
	public static function nav_link( int $id ): string {
		return sprintf(
			"<!-- wp:navigation-link %s /-->\n",
			wp_json_encode(
				array(
					'label' => get_the_title( $id ),
					'type'  => 'page',
					'id'    => $id,
					'url'   => (string) get_permalink( $id ),
					'kind'  => 'post-type',
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP
			)
		);
	}

	/**
	 * Inhalte in der Sprache der Webseite erzeugen (nicht in der Sprache der angemeldeten Person).
	 *
	 * @param callable $callback Erzeugt den Inhalt.
	 * @return mixed
	 */
	public static function in_site_locale( callable $callback ) {
		// Sprache der Webseite unabhängig von einer gerade umgeschalteten Benutzersprache.
		$site     = (string) get_option( 'WPLANG' );
		$switched = switch_to_locale( '' !== $site ? $site : 'en_US' );
		try {
			return $callback();
		} finally {
			if ( $switched ) {
				restore_previous_locale();
			}
		}
	}

	/**
	 * Seite als Entwurf anlegen.
	 *
	 * @param string $title    Titel.
	 * @param string $content  Inhalt.
	 * @param string $slug     Wunsch-Slug.
	 * @param string $template Seiten-Template ('' = Standard).
	 * @return int|WP_Error
	 */
	public static function create_page( string $title, string $content, string $slug = '', string $template = '' ) {
		return wp_insert_post(
			array(
				'post_type'     => 'page',
				'post_status'   => 'draft',
				'post_title'    => $title,
				'post_name'     => $slug,
				'post_content'  => wp_slash( $content ),
				'page_template' => $template,
				'meta_input'    => array( self::PAGE_META => 1 ),
			),
			true
		);
	}

	/**
	 * Inhalt einer neuen Seite.
	 *
	 * @param string $key    Eintrag.
	 * @param bool   $sample Mit Beispieltexten.
	 */
	public static function page_content( string $key, bool $sample ): string {
		$p = static fn( string $text ): string => "<!-- wp:paragraph -->\n<p>" . esc_html( $text ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		$h = static fn( string $text ): string => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $text ) . "</h2>\n<!-- /wp:heading -->\n\n";
		$b = static fn( string $key ): string => \WirMittendrin\Theme\Design\Layout::bound( $key ) . "\n\n";
		// Mit Beispieltexten: die Seitenvorlagen aus Phase 5b. Rechtstexte immer als Vorlage mit
		// markierten Platzhaltern (A09.30), die die Prüfung vor dem Veröffentlichen erkennt.
		$template = array(
			'ueber-uns'   => 'seite-ueber-uns',
			'aktuelles'   => 'seite-aktuelles',
			'spenden'     => 'seite-spenden',
			'kontakt'     => 'seite-kontakt',
			'impressum'   => 'seite-impressum',
			'datenschutz' => 'seite-datenschutz',
		)[ $key ] ?? '';
		if ( '' !== $template && ( $sample || in_array( $key, array( 'impressum', 'datenschutz', 'aktuelles' ), true ) ) ) {
			$content = PatternLibrary::content( 'wir-mittendrin/' . $template );
			if ( '' !== $content ) {
				return $content;
			}
		}
		switch ( $key ) {
			case 'ueber-uns':
				return $p( __( 'Introduce your club here: who you are, what you do and who you are there for.', 'wir-mittendrin' ) );
			case 'aktuelles':
				return $p( __( 'Here you will find news from our club.', 'wir-mittendrin' ) )
					. "<!-- wp:latest-posts {\"displayPostContent\":true,\"excerptLength\":30,\"displayPostDate\":true,\"displayFeaturedImage\":true,\"featuredImageSizeSlug\":\"medium\",\"postsToShow\":10} /-->\n";
			case 'spenden':
				return $p( __( 'Explain here how people can support your club.', 'wir-mittendrin' ) ) . $b( 'account_holder' ) . $b( 'iban_line' ) . $b( 'bic_line' );
			case 'kontakt':
				return $p( __( 'We look forward to hearing from you.', 'wir-mittendrin' ) ) . $b( 'name' ) . $b( 'address' ) . $b( 'email_link' ) . $b( 'phone_link' );
			case 'impressum':
				return $p( __( 'Please check these details carefully and add what is missing. This template is not legal advice.', 'wir-mittendrin' ) )
					. $h( __( 'Information according to § 5 DDG', 'wir-mittendrin' ) ) . $b( 'name' ) . $b( 'address' )
					. $p( __( 'Represented by: [names of the board members entitled to represent the club]', 'wir-mittendrin' ) )
					. $p( __( 'Register of associations: [district court and register number]', 'wir-mittendrin' ) )
					. $h( __( 'Contact', 'wir-mittendrin' ) ) . $b( 'email_link' ) . $b( 'phone_link' );
			case 'datenschutz':
				if ( ! class_exists( 'WP_Privacy_Policy_Content' ) && is_readable( ABSPATH . 'wp-admin/includes/class-wp-privacy-policy-content.php' ) ) {
					require_once ABSPATH . 'wp-admin/includes/class-wp-privacy-policy-content.php';
				}
				return class_exists( 'WP_Privacy_Policy_Content' ) ? (string) \WP_Privacy_Policy_Content::get_default_content( false, true ) : '';
		}//end switch
		return '';
	}

	/**
	 * Neue Startseite beim Veröffentlichen eintragen (E01.16: statische Startseite).
	 *
	 * @param string  $new_status Neuer Status.
	 * @param string  $old_status Alter Status.
	 * @param WP_Post $post       Beitrag.
	 */
	public static function on_publish( string $new_status, string $old_status, $post ): void {
		if ( 'publish' !== $new_status || 'publish' === $old_status || ! $post instanceof WP_Post || 'page' !== $post->post_type ) {
			return;
		}
		if ( ! get_post_meta( $post->ID, self::FRONT_META, true ) ) {
			return;
		}
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $post->ID );
		delete_post_meta( $post->ID, self::FRONT_META );
	}

	/**
	 * REST-Routen.
	 */
	public static function routes(): void {
		$can = static fn(): bool => Capabilities::can( 'manage' );
		register_rest_route(
			'wir-mittendrin/v1',
			'/setup',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => static fn() => AdminRestController::no_store( self::response() ),
					'permission_callback' => $can,
				),
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => static fn( WP_REST_Request $r ) => AdminRestController::no_store( self::save( (array) $r->get_json_params() ) ),
					'permission_callback' => $can,
				),
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/setup/restart',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static fn() => AdminRestController::no_store( self::restart() ),
				'permission_callback' => $can,
			)
		);
		register_rest_route(
			'wir-mittendrin/v1',
			'/setup/finish',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => static fn() => AdminRestController::no_store( self::finish() ),
				'permission_callback' => static fn(): bool => Capabilities::can( 'manage' ) && current_user_can( 'edit_theme_options' ) && current_user_can( 'publish_pages' ),
			)
		);
	}
}
