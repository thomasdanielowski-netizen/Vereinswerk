<?php
/**
 * REST-Zugriff auf Formulare nur mit Bearbeitungsrecht (E07.09, E07.14).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

defined( 'ABSPATH' ) || exit;

/**
 * Wie die Beitrags-Schnittstelle, aber auch das Lesen veröffentlichter Formulare verlangt das
 * Recht, Formulare zu bearbeiten: Empfängeradressen und Einstellungen sind nicht öffentlich.
 */
class FormsController extends \WP_REST_Posts_Controller {

	/**
	 * Liste lesen.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 * @return true|\WP_Error
	 */
	public function get_items_permissions_check( $request ) {
		if ( ! current_user_can( 'edit_vw_forms' ) ) { // phpcs:ignore WordPress.WP.Capabilities.Unknown -- Recht des Inhaltstyps (Modules\Capabilities).
			return new \WP_Error( 'rest_forbidden', __( 'Sorry, you are not allowed to do that.', 'wir-mittendrin-core' ), array( 'status' => rest_authorization_required_code() ) );
		}
		return parent::get_items_permissions_check( $request );
	}

	/**
	 * Eintrag lesen.
	 *
	 * @param \WP_REST_Request $request Anfrage.
	 * @return true|\WP_Error
	 */
	public function get_item_permissions_check( $request ) {
		$post = $this->get_post( (int) $request['id'] );
		if ( is_wp_error( $post ) ) {
			return $post;
		}
		if ( ! current_user_can( 'edit_post', $post->ID ) ) {
			return new \WP_Error( 'rest_forbidden', __( 'Sorry, you are not allowed to do that.', 'wir-mittendrin-core' ), array( 'status' => rest_authorization_required_code() ) );
		}
		return parent::get_item_permissions_check( $request );
	}
}
