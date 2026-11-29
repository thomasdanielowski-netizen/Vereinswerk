<?php
/**
 * Ausgabe der Blöcke „Formular“ und „Formularfeld“ (A25, A29).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

defined( 'ABSPATH' ) || exit;

/**
 * Zugängliche Ausgabe ohne JavaScript: sichtbare Beschriftungen, Hilfetexte und Fehlermeldungen
 * über `aria-describedby`, `aria-invalid`, Gruppen als `fieldset`/`legend`, Fehlerübersicht mit
 * Sprungmarken, Pflichtfelder gekennzeichnet. JavaScript ergänzt nur ein frisches Token und den
 * optionalen Proof-of-Work.
 */
final class Render {

	/**
	 * Zustand des gerade ausgegebenen Formulars.
	 *
	 * @var array{form:int,fields:list<array<string,mixed>>,cursor:int,values:array<string,mixed>,errors:array<string,string>}|null
	 */
	private static ?array $state = null;

	/**
	 * Block „Formular“.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 */
	public static function form( array $attributes ): string {
		$form_id = (int) ( $attributes['formId'] ?? 0 );
		if ( ! $form_id && ! empty( $attributes['kind'] ) ) {
			$form_id = self::first_of_kind( (string) $attributes['kind'] );
		}
		$form = $form_id ? get_post( $form_id ) : null;
		if ( ! $form instanceof \WP_Post || Module::TYPE !== $form->post_type || 'publish' !== $form->post_status ) {
			return '';
		}
		$kind     = (string) get_post_meta( $form_id, 'wm_form_kind', true );
		$provided = in_array( $kind, array( 'membership', 'application' ), true ) ? self::provider( $form_id, $kind ) : '';
		$wrapper  = get_block_wrapper_attributes(
			array(
				'class' => 'wm-form',
				'id'    => 'wm-form-' . $form_id,
			)
		);
		if ( '' !== $provided ) {
			return '<div ' . $wrapper . '>' . $provided . '</div>';
		}
		$result = Handler::result( $form_id );
		if ( $result && 'sent' === $result['status'] ) {
			return '<div ' . $wrapper . ' data-wp-interactive="wir-mittendrin/form"><div class="wm-form__success" role="status" tabindex="-1" data-wm-focus data-wp-init="callbacks.focus">'
				. wpautop( esc_html( $result['message'] ) )
				. '<p><a href="' . esc_url( remove_query_arg( 'wm-sent' ) . '#wm-form-' . $form_id ) . '">' . esc_html__( 'Send another message', 'wir-mittendrin-core' ) . '</a></p></div></div>';
		}
		$fields      = Definition::fields( $form_id );
		self::$state = array(
			'form'   => $form_id,
			'fields' => $fields,
			'cursor' => 0,
			'values' => $result['values'] ?? array(),
			'errors' => $result['errors'] ?? array(),
		);
		$body        = do_blocks( (string) $form->post_content );
		self::$state = null;

		$summary = '';
		if ( $result ) {
			$items = '';
			foreach ( $fields as $field ) {
				if ( isset( $result['errors'][ $field['name'] ] ) ) {
					$items .= '<li><a href="#' . esc_attr( self::id( $form_id, $field['name'] ) ) . '">' . esc_html( self::summary_text( $field, $result['errors'][ $field['name'] ] ) ) . '</a></li>';
				}
			}
			$summary = '<div class="wm-form__summary" role="alert" tabindex="-1" data-wm-focus data-wp-init="callbacks.focus"><p><strong>' . esc_html( $result['message'] ) . '</strong></p>'
				. ( '' !== $items ? '<ul>' . $items . '</ul>' : '' ) . '</div>';
		}
		$pow     = Settings::pow_bits();
		$context = array(
			'token' => rest_url( 'wir-mittendrin/v1/forms/' . $form_id . '/token' ),
			'pow'   => $pow,
		);
		$label   = trim( (string) get_post_meta( $form_id, 'wm_submit_label', true ) );
		$hp_id   = 'wm-' . $form_id . '-website';
		$out     = '<div ' . $wrapper . ' data-wp-interactive="wir-mittendrin/form" ' . wp_interactivity_data_wp_context( $context ) . '>'
			. $summary
			. '<form class="wm-form__form" method="post" action="' . esc_url( remove_query_arg( 'wm-sent' ) . '#wm-form-' . $form_id ) . '" data-wp-on--submit="actions.submit" data-wp-on--focusin="actions.prepare" data-wm-checking="' . esc_attr__( 'Checking for spam protection …', 'wir-mittendrin-core' ) . '">'
			. '<input type="hidden" name="wm_form" value="' . esc_attr( (string) $form_id ) . '">'
			. '<input type="hidden" name="wm_token" value="' . esc_attr( Token::issue( $form_id ) ) . '">'
			. '<input type="hidden" name="wm_pow" value="">'
			. '<div class="wm-form__hp" aria-hidden="true"><label for="' . esc_attr( $hp_id ) . '">' . esc_html__( 'Please leave this field empty', 'wir-mittendrin-core' ) . '</label>'
			. '<input type="text" id="' . esc_attr( $hp_id ) . '" name="' . esc_attr( Guard::HONEYPOT ) . '" value="" tabindex="-1" autocomplete="off"></div>'
			. $body
			. ( self::has_required( $fields ) ? '<p class="wm-form__required-note"><span aria-hidden="true">*</span> ' . esc_html__( 'Required field', 'wir-mittendrin-core' ) . '</p>' : '' )
			. '<div class="wm-form__actions"><button type="submit" class="wp-element-button wm-form__submit">' . esc_html( '' !== $label ? $label : __( 'Send', 'wir-mittendrin-core' ) ) . '</button></div>'
			. '<p class="wm-form__status" role="status" aria-live="polite"></p>'
			. '</form></div>';
		return $out;
	}

	/**
	 * Block „Formularfeld“.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 */
	public static function field( array $attributes ): string {
		if ( null === self::$state ) {
			// Außerhalb eines Formulars (z. B. Vorschau des Formulars selbst): ohne Zustand ausgeben.
			$field = Definition::normalize( $attributes, 1 );
			return null === $field ? '' : self::field_html( 0, $field, '', null );
		}
		$field = self::$state['fields'][ self::$state['cursor'] ] ?? null;
		++self::$state['cursor'];
		if ( null === $field ) {
			return '';
		}
		$value = self::$state['values'][ $field['name'] ] ?? '';
		$error = self::$state['errors'][ $field['name'] ] ?? null;
		return self::field_html( self::$state['form'], $field, $value, $error );
	}

	/**
	 * HTML eines Felds.
	 *
	 * @param int                 $form_id Formular.
	 * @param array<string,mixed> $field   Feld.
	 * @param string|list<string> $value   Wert.
	 * @param string|null         $error   Fehler.
	 */
	public static function field_html( int $form_id, array $field, $value, ?string $error ): string {
		$id        = self::id( $form_id, $field['name'] );
		$name      = 'wm[' . $field['name'] . ']';
		$describe  = array();
		$help_html = '';
		if ( '' !== $field['help'] ) {
			$describe[] = $id . '-help';
			$help_html  = '<p class="wm-field__help" id="' . esc_attr( $id . '-help' ) . '">' . esc_html( $field['help'] ) . '</p>';
		}
		$error_html = '';
		if ( null !== $error ) {
			$describe[] = $id . '-error';
			$error_html = '<p class="wm-field__error" id="' . esc_attr( $id . '-error' ) . '"><span class="screen-reader-text">' . esc_html__( 'Error:', 'wir-mittendrin-core' ) . ' </span>' . esc_html( $error ) . '</p>';
		}
		$aria  = $describe ? ' aria-describedby="' . esc_attr( implode( ' ', $describe ) ) . '"' : '';
		$aria .= null !== $error ? ' aria-invalid="true"' : '';
		$req   = $field['required'] ? ' required' : '';
		$mark  = $field['required'] ? ' <span class="wm-field__required" aria-hidden="true">*</span>' : '';
		$class = 'wm-field wm-field--' . $field['type'] . ( null !== $error ? ' is-invalid' : '' );
		$label = '' !== $field['label'] ? $field['label'] : $field['name'];
		$auto  = '' !== $field['autocomplete'] ? ' autocomplete="' . esc_attr( $field['autocomplete'] ) . '"' : '';
		$ph    = '' !== $field['placeholder'] ? ' placeholder="' . esc_attr( $field['placeholder'] ) . '"' : '';

		switch ( $field['type'] ) {
			case 'choices':
				$values = is_array( $value ) ? $value : array();
				$items  = '';
				foreach ( $field['options'] as $i => $option ) {
					$oid    = $id . '-' . $i;
					$items .= '<div class="wm-field__option"><input type="checkbox" id="' . esc_attr( $oid ) . '" name="' . esc_attr( $name ) . '[]" value="' . esc_attr( $option ) . '"' . checked( in_array( $option, $values, true ), true, false ) . '>'
						. '<label for="' . esc_attr( $oid ) . '">' . esc_html( $option ) . '</label></div>';
				}
				return '<fieldset class="' . esc_attr( $class ) . '" id="' . esc_attr( $id ) . '"' . $aria . '><legend>' . esc_html( $label ) . $mark . '</legend>' . $help_html . $error_html . $items . '</fieldset>';
			case 'checkbox':
			case 'privacy':
				$text = esc_html( $label );
				if ( 'privacy' === $field['type'] ) {
					$url = get_privacy_policy_url();
					if ( '' !== $url ) {
						$text .= ' <a href="' . esc_url( $url ) . '" target="_blank">' . esc_html__( 'Privacy policy (opens in a new tab)', 'wir-mittendrin-core' ) . '</a>';
					}
				}
				return '<div class="' . esc_attr( $class ) . '">' . $error_html . '<div class="wm-field__option"><input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="1"' . checked( '1' === $value, true, false ) . $req . $aria . '>'
					. '<label for="' . esc_attr( $id ) . '">' . $text . $mark . '</label></div>' . $help_html . '</div>';
			case 'select':
				$options = '<option value="">' . esc_html__( 'Please choose', 'wir-mittendrin-core' ) . '</option>';
				foreach ( $field['options'] as $option ) {
					$options .= '<option value="' . esc_attr( $option ) . '"' . selected( $value, $option, false ) . '>' . esc_html( $option ) . '</option>';
				}
				$control = '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '"' . $req . $aria . $auto . '>' . $options . '</select>';
				break;
			case 'textarea':
				$control = '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="6" maxlength="' . esc_attr( (string) $field['maxLength'] ) . '"' . $req . $aria . $ph . $auto . '>' . esc_textarea( is_string( $value ) ? $value : '' ) . '</textarea>';
				break;
			default:
				$types   = array(
					'email' => 'email',
					'phone' => 'tel',
					'date'  => 'date',
				);
				$type    = $types[ $field['type'] ] ?? 'text';
				$extra   = 'date' === $type ? ( '' !== $field['min'] ? ' min="' . esc_attr( $field['min'] ) . '"' : '' ) . ( '' !== $field['max'] ? ' max="' . esc_attr( $field['max'] ) . '"' : '' ) : ' maxlength="' . esc_attr( (string) $field['maxLength'] ) . '"';
				$extra  .= 'phone' === $field['type'] ? ' inputmode="tel"' : '';
				$control = '<input type="' . esc_attr( $type ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( is_string( $value ) ? $value : '' ) . '"' . $extra . $req . $aria . $ph . $auto . '>';
		}//end switch
		return '<div class="' . esc_attr( $class ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . $mark . '</label>' . $help_html . $error_html . $control . '</div>';
	}

	/**
	 * Erstes veröffentlichtes Formular einer Art (für Vorlagen ohne gewähltes Formular).
	 *
	 * @param string $kind Art.
	 */
	public static function first_of_kind( string $kind ): int {
		$ids = get_posts(
			array(
				'post_type'      => Module::TYPE,
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => 'date',
				'order'          => 'ASC',
				'fields'         => 'ids',
				'meta_key'       => 'wm_form_kind', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- eine kleine Abfrage.
				'meta_value'     => sanitize_key( $kind ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- eine kleine Abfrage.
			)
		);
		return $ids ? (int) $ids[0] : 0;
	}

	/**
	 * Eintrag der Fehlerübersicht: kurze Beschriftung und Fehler. Bei der Einwilligung genügt der
	 * Fehler (der Text daneben ist lang), lange Beschriftungen werden gekürzt.
	 *
	 * @param array<string,mixed> $field Feld.
	 * @param string              $error Fehler.
	 */
	public static function summary_text( array $field, string $error ): string {
		if ( 'privacy' === $field['type'] ) {
			return $error;
		}
		$label = rtrim( wp_strip_all_tags( (string) $field['label'] ), " \t\n.:;!?*" );
		$label = wp_trim_words( $label, 8, ' …' );
		return '' === $label ? $error : $label . ': ' . $error;
	}

	/**
	 * Element-ID eines Felds.
	 *
	 * @param int    $form_id Formular.
	 * @param string $name    Feldname.
	 */
	public static function id( int $form_id, string $name ): string {
		return 'wm-' . $form_id . '-' . sanitize_html_class( $name );
	}

	/**
	 * Gibt es Pflichtfelder?
	 *
	 * @param list<array<string,mixed>> $fields Felder.
	 */
	private static function has_required( array $fields ): bool {
		foreach ( $fields as $field ) {
			if ( $field['required'] ) {
				return true;
			}
		}
		return false;
	}

	/**
	 * Ein Plugin für Mitgliederverwaltung kann den Platz des Formulars übernehmen (A24.13).
	 *
	 * @param int    $form_id Formular.
	 * @param string $kind    Art.
	 */
	private static function provider( int $form_id, string $kind ): string {
		/**
		 * HTML eines externen Anbieters statt des Formulars (z. B. Link oder Shortcode-Ausgabe).
		 *
		 * @param string $html    Leer: eigenes Formular.
		 * @param int    $form_id Formular.
		 * @param string $kind    membership oder application.
		 */
		$html = (string) apply_filters( 'wir_mittendrin_membership_providers', '', $form_id, $kind );
		return '' === $html ? '' : wp_kses_post( $html );
	}
}
