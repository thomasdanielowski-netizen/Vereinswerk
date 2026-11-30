<?php
/**
 * Ausgabe des Blocks „Spenden“.
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Donations;

use WirMittendrin\Kernel\V1\Kernel;

defined( 'ABSPATH' ) || exit;

/**
 * Alle Angaben stehen als Text da und sind ohne JavaScript nutzbar: Bankverbindung markierbar,
 * QR-Code mit Beschreibung, was er enthält (A23.15). JavaScript ergänzt nur „IBAN kopieren“.
 * Beispielbeträge sind ausdrücklich Vorschläge – keine Summen, keine Zähler (A23.14).
 */
final class Render {

	/**
	 * Block „Spenden“.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 * @param string              $content    Inhalt.
	 * @param \WP_Block|null      $block      Block.
	 */
	public static function render( array $attributes, string $content = '', $block = null ): string {
		/**
		 * Externe Spendenlösung (z. B. GiveWP): HTML statt der Spendenbox.
		 *
		 * @param string              $html       Leer: eigene Box.
		 * @param array<string,mixed> $attributes Attribute des Blocks.
		 */
		$provided = (string) apply_filters( 'wir_mittendrin_donation_providers', '', $attributes );
		$wrapper  = get_block_wrapper_attributes( array( 'class' => 'wm-donation' ) );
		if ( '' !== $provided ) {
			return '<div ' . $wrapper . '>' . wp_kses_post( $provided ) . '</div>';
		}
		$org     = self::organization();
		$purpose = self::purpose( $attributes, $block );
		$parts   = array();

		if ( '' !== $org['iban'] ) {
			$rows = array(
				array( __( 'Account holder', 'wir-mittendrin-core' ), esc_html( $org['holder'] ) ),
				array(
					__( 'IBAN', 'wir-mittendrin-core' ),
					'<span class="wm-donation__iban" translate="no">' . esc_html( $org['iban'] ) . '</span>'
					. ' <button type="button" class="wm-donation__copy" hidden data-wm-copy="' . esc_attr( str_replace( ' ', '', $org['iban'] ) ) . '" data-wm-done="' . esc_attr__( 'IBAN copied', 'wir-mittendrin-core' ) . '">' . esc_html__( 'Copy IBAN', 'wir-mittendrin-core' ) . '</button>'
					. '<span class="wm-donation__copied" role="status" aria-live="polite"></span>',
				),
			);
			if ( '' !== $org['bic'] ) {
				$rows[] = array( __( 'BIC', 'wir-mittendrin-core' ), '<span translate="no">' . esc_html( $org['bic'] ) . '</span>' );
			}
			if ( '' !== $org['bank'] ) {
				$rows[] = array( __( 'Bank', 'wir-mittendrin-core' ), esc_html( $org['bank'] ) );
			}
			if ( '' !== $purpose ) {
				$rows[] = array( __( 'Purpose of payment', 'wir-mittendrin-core' ), esc_html( $purpose ) );
			}
			$dl = '';
			foreach ( $rows as $row ) {
				$dl .= '<div><dt>' . esc_html( $row[0] ) . '</dt><dd>' . $row[1] . '</dd></div>';
			}
			$parts[] = '<dl class="wm-donation__bank">' . $dl . '</dl>';

			$payload = ( $attributes['showQr'] ?? true ) ? Epc::payload( $org['holder'], $org['iban'], $org['bic'], $purpose ) : null;
			if ( null !== $payload ) {
				$svg = Qr::svg( $payload, __( 'QR code for the bank transfer (GiroCode)', 'wir-mittendrin-core' ) );
				if ( '' !== $svg ) {
					$parts[] = '<figure class="wm-donation__qr">' . $svg . '<figcaption>'
						. esc_html__( 'Scan with your banking app. The code contains the account holder, IBAN, BIC and purpose of payment shown here – you enter the amount yourself.', 'wir-mittendrin-core' )
						. '</figcaption></figure>';
				}
			}
		}//end if

		$amounts = self::amounts( (string) ( $attributes['amounts'] ?? '' ) );
		if ( $amounts ) {
			$parts[] = '<p class="wm-donation__amounts">' . esc_html(
				sprintf(
					/* translators: %s: list of example amounts, e.g. "25 €, 50 €, 100 €". */
					__( 'For example %s – every amount helps, you decide yourself.', 'wir-mittendrin-core' ),
					implode( ', ', $amounts )
				)
			) . '</p>';
		}

		$links = array();
		if ( $attributes['showLinks'] ?? true ) {
			$project = self::project_url( $block );
			if ( '' !== $project ) {
				$links[] = array( __( 'Donate online for this project', 'wir-mittendrin-core' ), $project );
			}
			$paypal = Settings::get( 'paypal_url' );
			if ( str_starts_with( $paypal, 'https://' ) ) {
				$links[] = array( __( 'Donate with PayPal', 'wir-mittendrin-core' ), $paypal );
			}
			foreach ( Settings::platforms() as $platform ) {
				/* translators: %s: name of the donation platform. */
				$links[] = array( sprintf( __( 'Donate via %s', 'wir-mittendrin-core' ), $platform['name'] ), $platform['url'] );
			}
		}
		if ( $links ) {
			$items = '';
			foreach ( $links as $link ) {
				$items .= '<li><a class="wp-element-button" href="' . esc_url( $link[1] ) . '" rel="noopener">' . esc_html( $link[0] ) . '<span class="screen-reader-text"> ' . esc_html__( '(external website)', 'wir-mittendrin-core' ) . '</span></a></li>';
			}
			$parts[] = '<ul class="wm-donation__links">' . $items . '</ul>';
		}

		if ( $attributes['showNotes'] ?? true ) {
			$notes = '';
			foreach ( array( 'receipt_note', 'charity_note' ) as $key ) {
				$text = Settings::get( $key );
				if ( '' !== $text ) {
					$notes .= '<p>' . esc_html( $text ) . '</p>';
				}
			}
			$supporting = Settings::get( 'supporting_url' );
			if ( '' !== $supporting ) {
				$notes .= '<p><a href="' . esc_url( $supporting ) . '">' . esc_html__( 'Support us regularly as a supporting member', 'wir-mittendrin-core' ) . '</a></p>';
			}
			if ( '' !== $notes ) {
				$parts[] = '<div class="wm-donation__notes">' . $notes . '</div>';
			}
		}

		if ( ! $parts ) {
			return '';
		}
		return '<div ' . $wrapper . ' data-wp-interactive="wir-mittendrin/donation" data-wp-init="callbacks.init">' . implode( '', $parts ) . '</div>';
	}

	/**
	 * Bankdaten aus den Vereinsdaten.
	 *
	 * @return array{holder:string,iban:string,bic:string,bank:string}
	 */
	public static function organization(): array {
		$get    = static fn( string $key ): string => class_exists( Kernel::class ) ? trim( (string) Kernel::instance()->store->get( 'organization', $key ) ) : '';
		$holder = $get( 'account_holder' );
		return array(
			'holder' => '' !== $holder ? $holder : ( '' !== $get( 'name' ) ? $get( 'name' ) : (string) get_bloginfo( 'name' ) ),
			'iban'   => trim( chunk_split( strtoupper( (string) preg_replace( '/\s+/', '', $get( 'iban' ) ) ), 4, ' ' ) ),
			'bic'    => $get( 'bic' ),
			'bank'   => $get( 'bank_name' ),
		);
	}

	/**
	 * Verwendungszweck: Angabe im Block, sonst Standard; auf Projektseiten mit Projektname.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 * @param \WP_Block|null      $block      Block.
	 */
	public static function purpose( array $attributes, $block ): string {
		$purpose = trim( (string) ( $attributes['purpose'] ?? '' ) );
		if ( '' === $purpose ) {
			$purpose = Settings::get( 'default_purpose' );
		}
		if ( '' === $purpose ) {
			$purpose = __( 'Donation', 'wir-mittendrin-core' );
		}
		$project = self::project_id( $block );
		if ( $project && empty( $attributes['purpose'] ) ) {
			$purpose .= ' ' . wp_strip_all_tags( get_the_title( $project ) );
		}
		return Epc::clean( $purpose, 140 );
	}

	/**
	 * Beispielbeträge („25, 50, 100“ → „25 €“ …).
	 *
	 * @param string $text Eingabe.
	 * @return list<string>
	 */
	public static function amounts( string $text ): array {
		$out   = array();
		$items = preg_split( '/[;,\s]+/', $text );
		foreach ( is_array( $items ) ? $items : array() as $item ) {
			$value = (float) str_replace( ',', '.', (string) $item );
			if ( $value > 0 && $value < 1000000 ) {
				/* translators: %s: amount. */
				$out[] = sprintf( __( '%s €', 'wir-mittendrin-core' ), number_format_i18n( $value, floor( $value ) === $value ? 0 : 2 ) );
			}
		}
		return array_slice( array_values( array_unique( $out ) ), 0, 6 );
	}

	/**
	 * Projekt, auf dessen Seite der Block steht.
	 *
	 * @param \WP_Block|null $block Block.
	 */
	private static function project_id( $block ): int {
		$id = $block instanceof \WP_Block ? (int) ( $block->context['postId'] ?? 0 ) : 0;
		$id = $id ? $id : ( is_singular( 'vw_project' ) ? (int) get_queried_object_id() : 0 );
		return $id && 'vw_project' === get_post_type( $id ) ? $id : 0;
	}

	/**
	 * Spendenlink eines Projekts (Angabe im Projekt).
	 *
	 * @param \WP_Block|null $block Block.
	 */
	private static function project_url( $block ): string {
		$id  = self::project_id( $block );
		$url = $id ? (string) get_post_meta( $id, 'wm_donation_url', true ) : '';
		return str_starts_with( $url, 'https://' ) ? $url : '';
	}
}
