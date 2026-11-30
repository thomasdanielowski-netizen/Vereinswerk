<?php
/**
 * Formulararten mit Vorlagen (A25.02–06, A24.10/11).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

use WirMittendrin\Core\Modules\Content;

defined( 'ABSPATH' ) || exit;

/**
 * Jede Formularart bringt passende Felder mit. Mitgliedschaftsanfrage (unverbindlich) und
 * Beitrittsantrag (verbindlich) sind getrennte Arten mit eigenen Pflichtangaben.
 */
final class Kinds {

	public const IDS = array( 'contact', 'membership', 'application', 'event', 'volunteer', 'custom' );

	/**
	 * Formulararten.
	 *
	 * @return array<string,array{label:string,description:string}>
	 */
	public static function all(): array {
		$kinds = array(
			'contact'     => array(
				'label'       => __( 'Contact form', 'wir-mittendrin-core' ),
				'description' => __( 'Name, email address and message.', 'wir-mittendrin-core' ),
			),
			'membership'  => array(
				'label'       => __( 'Membership enquiry', 'wir-mittendrin-core' ),
				'description' => __( 'Non-binding: someone is interested and would like to hear more.', 'wir-mittendrin-core' ),
			),
			'application' => array(
				'label'       => __( 'Membership application', 'wir-mittendrin-core' ),
				'description' => __( 'Binding application to join, with address, date of birth and acceptance of the statutes.', 'wir-mittendrin-core' ),
			),
			'event'       => array(
				'label'       => __( 'Event enquiry', 'wir-mittendrin-core' ),
				'description' => __( 'Request for an event, with preferred date and number of people.', 'wir-mittendrin-core' ),
			),
			'volunteer'   => array(
				'label'       => __( 'Volunteering enquiry', 'wir-mittendrin-core' ),
				'description' => __( 'Someone would like to help: areas of interest and availability.', 'wir-mittendrin-core' ),
			),
			'custom'      => array(
				'label'       => __( 'Individual form', 'wir-mittendrin-core' ),
				'description' => __( 'Starts with name and email address; add the fields you need.', 'wir-mittendrin-core' ),
			),
		);
		// Mitgliedschaft nur mit eingeschaltetem Modul „Mitgliedschaft“.
		if ( ! \WirMittendrin\Core\Modules\ModuleRegistry::enabled( 'membership' ) ) {
			unset( $kinds['membership'], $kinds['application'] );
		}
		return $kinds;
	}

	/**
	 * Gültige Formularart.
	 *
	 * @param string $kind Art.
	 */
	public static function sanitize( string $kind ): string {
		return isset( self::all()[ $kind ] ) ? $kind : 'contact';
	}

	/**
	 * Blockinhalt einer Formularart.
	 *
	 * @param string $kind Art.
	 */
	public static function content( string $kind ): string {
		$f    = static fn( string $type, string $name, string $label, array $extra = array() ): array => array(
			'blockName'    => Definition::BLOCK,
			'attrs'        => array_merge(
				array(
					'type'  => $type,
					'name'  => $name,
					'label' => $label,
				),
				$extra
			),
			'innerBlocks'  => array(),
			'innerHTML'    => '',
			'innerContent' => array(),
		);
		$p    = static fn( string $text ): array => array(
			'blockName'    => 'core/paragraph',
			'attrs'        => array(),
			'innerBlocks'  => array(),
			'innerHTML'    => '<p>' . esc_html( $text ) . '</p>',
			'innerContent' => array( '<p>' . esc_html( $text ) . '</p>' ),
		);
		$req  = array( 'required' => true );
		$name = $f( 'text', 'name', __( 'Your name', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'name' ) );
		$mail = $f( 'email', 'email', __( 'Your email address', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'email' ) );
		$tel  = $f(
			'phone',
			'phone',
			__( 'Phone number', 'wir-mittendrin-core' ),
			array(
				'autocomplete' => 'tel',
				'help'         => __( 'Optional – only if you would like us to call you.', 'wir-mittendrin-core' ),
			)
		);
		$priv = $f( 'privacy', 'privacy', __( 'I have read the privacy information and agree that my details are used to answer my request.', 'wir-mittendrin-core' ) );
		$type = $f(
			'select',
			'membership_type',
			__( 'Type of membership', 'wir-mittendrin-core' ),
			array(
				'options' => array( __( 'Full member', 'wir-mittendrin-core' ), __( 'Supporting member', 'wir-mittendrin-core' ) ),
			)
		);
		switch ( self::sanitize( $kind ) ) {
			case 'membership':
				$blocks = array(
					$p( __( 'Interested in joining? Send us a non-binding enquiry – we will get in touch and answer your questions.', 'wir-mittendrin-core' ) ),
					$name,
					$mail,
					$tel,
					$type,
					$f( 'textarea', 'message', __( 'Your questions or a few words about yourself', 'wir-mittendrin-core' ) ),
					$priv,
				);
				break;
			case 'application':
				$type['attrs']['required'] = true;
				$blocks                    = array(
					$p( __( 'With this form you apply to become a member. The application is binding once we confirm it.', 'wir-mittendrin-core' ) ),
					$f( 'text', 'first_name', __( 'First name', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'given-name' ) ),
					$f( 'text', 'last_name', __( 'Last name', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'family-name' ) ),
					$f( 'date', 'birth_date', __( 'Date of birth', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'bday' ) ),
					$f( 'text', 'street', __( 'Street and number', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'street-address' ) ),
					$f( 'text', 'postal_code', __( 'Postal code', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'postal-code' ) ),
					$f( 'text', 'city', __( 'City', 'wir-mittendrin-core' ), $req + array( 'autocomplete' => 'address-level2' ) ),
					$mail,
					$tel,
					$type,
					$f( 'checkbox', 'statutes', __( 'I accept the statutes of the organisation.', 'wir-mittendrin-core' ), $req ),
					$priv,
				);
				break;
			case 'event':
				$blocks = array(
					$name,
					$mail,
					$tel,
					$f( 'date', 'event_date', __( 'Preferred date', 'wir-mittendrin-core' ) ),
					$f( 'text', 'people', __( 'Number of people', 'wir-mittendrin-core' ), array( 'maxLength' => 20 ) ),
					$f( 'textarea', 'message', __( 'What are you planning?', 'wir-mittendrin-core' ), $req ),
					$priv,
				);
				break;
			case 'volunteer':
				$blocks = array(
					$p( __( 'Great that you would like to help! Tell us what interests you – there is no obligation.', 'wir-mittendrin-core' ) ),
					$name,
					$mail,
					$tel,
					$f(
						'choices',
						'areas',
						__( 'Where would you like to help?', 'wir-mittendrin-core' ),
						array(
							'options' => array(
								__( 'Events', 'wir-mittendrin-core' ),
								__( 'Projects', 'wir-mittendrin-core' ),
								__( 'Public relations', 'wir-mittendrin-core' ),
								__( 'Wherever needed', 'wir-mittendrin-core' ),
							),
						)
					),
					$f( 'textarea', 'availability', __( 'When do you have time?', 'wir-mittendrin-core' ) ),
					$priv,
				);
				break;
			case 'custom':
				$blocks = array( $name, $mail, $priv );
				break;
			default:
				$blocks = array(
					$name,
					$mail,
					$tel,
					$f( 'textarea', 'message', __( 'Your message', 'wir-mittendrin-core' ), $req ),
					$priv,
				);
		}//end switch
		return serialize_blocks( $blocks );
	}

	/**
	 * Neues Formular einer Art anlegen (veröffentlicht, damit es sofort eingebunden werden kann).
	 *
	 * @param string $kind  Art.
	 * @param string $title Titel (leer: Name der Art).
	 * @return int|\WP_Error ID.
	 */
	public static function create( string $kind, string $title = '' ) {
		$kind = self::sanitize( $kind );
		return Content::in_site_locale(
			static fn() => wp_insert_post(
				array(
					'post_type'    => Module::TYPE,
					'post_status'  => 'publish',
					'post_title'   => '' !== trim( $title ) ? sanitize_text_field( $title ) : self::all()[ $kind ]['label'],
					'post_content' => self::content( $kind ),
					'meta_input'   => array( 'wm_form_kind' => $kind ),
				),
				true
			)
		);
	}
}
