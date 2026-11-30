<?php
/**
 * Reihenfolge von Personen und Partnern in der Liste ändern (A21.09, A22.07).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

defined( 'ABSPATH' ) || exit;

/**
 * In der Liste „Alle Personen“ bzw. „Alle Partner“ stehen die Einträge in ihrer Reihenfolge;
 * die Zeilenaktionen „Nach oben“ und „Nach unten“ tauschen einen Eintrag mit seinem Nachbarn.
 * Das sind normale Links (Tastatur, ohne Ziehen, ohne JavaScript). Die Reihenfolge lässt sich
 * außerdem im Editor unter „Seiten-Attribute › Reihenfolge“ setzen.
 */
final class Ordering {

	public const ACTION = 'wir_mittendrin_move';
	public const TYPES  = array( 'vw_person', 'vw_partner' );

	/**
	 * Hooks.
	 */
	public static function register(): void {
		add_filter( 'post_row_actions', array( self::class, 'row_actions' ), 10, 2 );
		add_action( 'admin_post_' . self::ACTION, array( self::class, 'handle' ) );
		add_action( 'pre_get_posts', array( self::class, 'admin_order' ) );
		add_action( 'admin_notices', array( self::class, 'notice' ) );
	}

	/**
	 * Zeilenaktionen.
	 *
	 * @param array<string,string> $actions Aktionen.
	 * @param \WP_Post             $post    Eintrag.
	 * @return array<string,string>
	 */
	public static function row_actions( array $actions, \WP_Post $post ): array {
		if ( ! in_array( $post->post_type, self::TYPES, true ) || ! current_user_can( (string) get_post_type_object( $post->post_type )->cap->edit_others_posts ) ) {
			return $actions;
		}
		foreach ( array(
			'up'   => __( 'Move up', 'wir-mittendrin-core' ),
			'down' => __( 'Move down', 'wir-mittendrin-core' ),
		) as $dir => $label ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=' . self::ACTION . '&post=' . $post->ID . '&dir=' . $dir ), self::ACTION . $post->ID );
			/* translators: 1: Aktion, 2: Name. */
			$actions[ 'wm-' . $dir ] = '<a href="' . esc_url( $url ) . '" aria-label="' . esc_attr( sprintf( __( '%1$s: %2$s', 'wir-mittendrin-core' ), $label, get_the_title( $post ) ) ) . '">' . esc_html( $label ) . '</a>';
		}
		return $actions;
	}

	/**
	 * Verschieben.
	 *
	 * @param int    $post_id Eintrag.
	 * @param string $dir     `up` oder `down`.
	 * @return bool Verschoben.
	 */
	public static function move( int $post_id, string $dir ): bool {
		$post = get_post( $post_id );
		if ( ! $post || ! in_array( $post->post_type, self::TYPES, true ) ) {
			return false;
		}
		$ids = get_posts(
			array(
				'post_type'      => $post->post_type,
				'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'posts_per_page' => 500, // phpcs:ignore WordPress.WP.PostsPerPage.posts_per_page_posts_per_page -- Vereine haben überschaubar viele Personen und Partner.
				'fields'         => 'ids',
				'orderby'        => array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				),
			)
		);
		$pos = array_search( $post_id, $ids, true );
		$to  = false === $pos ? false : ( 'up' === $dir ? $pos - 1 : $pos + 1 );
		if ( false === $pos || $to < 0 || $to >= count( $ids ) ) {
			return false;
		}
		[ $ids[ $pos ], $ids[ $to ] ] = array( $ids[ $to ], $ids[ $pos ] );
		foreach ( $ids as $index => $id ) {
			if ( (int) get_post_field( 'menu_order', $id ) !== $index + 1 ) {
				wp_update_post(
					array(
						'ID'         => $id,
						'menu_order' => $index + 1,
					)
				);
			}
		}
		return true;
	}

	/**
	 * Link aus der Liste verarbeiten.
	 */
	public static function handle(): void {
		$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Prüfung folgt.
		check_admin_referer( self::ACTION . $post_id );
		$type = (string) get_post_type( $post_id );
		if ( ! in_array( $type, self::TYPES, true ) || ! current_user_can( (string) get_post_type_object( $type )->cap->edit_others_posts ) ) {
			wp_die( esc_html__( 'You are not allowed to change the order.', 'wir-mittendrin-core' ), 403 );
		}
		$dir   = isset( $_GET['dir'] ) && 'down' === $_GET['dir'] ? 'down' : 'up';
		$moved = self::move( $post_id, $dir );
		wp_safe_redirect( add_query_arg( 'wm-moved', $moved ? $post_id : 0, admin_url( 'edit.php?post_type=' . $type ) ) );
		exit;
	}

	/**
	 * Liste standardmäßig nach Reihenfolge.
	 *
	 * @param \WP_Query $query Abfrage.
	 */
	public static function admin_order( \WP_Query $query ): void {
		if ( is_admin() && $query->is_main_query() && in_array( $query->get( 'post_type' ), self::TYPES, true ) && ! $query->get( 'orderby' ) ) {
			$query->set(
				'orderby',
				array(
					'menu_order' => 'ASC',
					'title'      => 'ASC',
				)
			);
		}
	}

	/**
	 * Bestätigung nach dem Verschieben.
	 */
	public static function notice(): void {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- nur Anzeige.
		$id = isset( $_GET['wm-moved'] ) ? absint( $_GET['wm-moved'] ) : -1;
		// Nur in der Liste der sortierbaren Inhalte und nur für Einträge, die die Person bearbeiten
		// darf – sonst ließe sich über ?wm-moved= jeder Titel auslesen (Sicherheitsaudit Phase 8-2).
		$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
		if ( $id < 0 || ! $screen || 'edit' !== $screen->base || ! in_array( $screen->post_type, self::TYPES, true ) ) {
			return;
		}
		if ( $id > 0 && ( ! in_array( get_post_type( $id ), self::TYPES, true ) || ! current_user_can( 'edit_post', $id ) ) ) {
			return;
		}
		$text = $id > 0
			/* translators: %s: Name. */
			? sprintf( __( '“%s” was moved.', 'wir-mittendrin-core' ), get_the_title( $id ) )
			: __( 'The entry is already at the edge of the list.', 'wir-mittendrin-core' );
		echo '<div class="notice notice-' . ( $id > 0 ? 'success' : 'info' ) . ' is-dismissible" role="status"><p>' . esc_html( $text ) . '</p></div>';
	}
}
