<?php
/**
 * Block „Angaben“ (`wir-mittendrin/details`): Steckbrief eines Projekts, einer Veranstaltung,
 * einer Person oder eines Partners (ADR-034).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules;

use DateTimeImmutable;
use DateTimeZone;
use WirMittendrin\Core\Modules\Events\Module as Events;
use WirMittendrin\Core\Modules\Events\Occurrences;
use WirMittendrin\Core\Modules\Events\Recurrence;
use WirMittendrin\Core\Modules\Partners\Module as Partners;
use WirMittendrin\Core\Modules\People\Module as People;
use WirMittendrin\Core\Modules\Projects\Module as Projects;

defined( 'ABSPATH' ) || exit;

/**
 * Liest die Angaben des aktuellen Eintrags (Kontext `postId`/`postType`, z. B. im Abfrage-Loop
 * oder auf der Detailseite) und gibt sie als Liste (`dl`) oder als Zeile aus. Leere Angaben
 * erscheinen nicht; Kontaktdaten von Personen nur mit Freigabe.
 */
final class Details {

	/**
	 * Mögliche Angaben je Inhaltstyp (Reihenfolge = Standard).
	 *
	 * @return array<string,list<string>>
	 */
	public static function fields(): array {
		return array(
			Projects::TYPE => array( 'status', 'period', 'category', 'funding', 'partners', 'contact', 'links', 'donate', 'gallery' ),
			Events::TYPE   => array( 'status', 'date', 'time', 'recurrence', 'venue', 'address', 'organizer', 'cost', 'capacity', 'registration', 'contact', 'ics' ),
			People::TYPE   => array( 'role', 'groups', 'email', 'phone' ),
			Partners::TYPE => array( 'category', 'website' ),
		);
	}

	/**
	 * Beschriftungen.
	 *
	 * @return array<string,string>
	 */
	public static function labels(): array {
		return array(
			'status'       => __( 'Status', 'wir-mittendrin-core' ),
			'period'       => __( 'Period', 'wir-mittendrin-core' ),
			'category'     => __( 'Category', 'wir-mittendrin-core' ),
			'funding'      => __( 'Funding', 'wir-mittendrin-core' ),
			'partners'     => __( 'Partners', 'wir-mittendrin-core' ),
			'contact'      => __( 'Contact', 'wir-mittendrin-core' ),
			'links'        => __( 'Links', 'wir-mittendrin-core' ),
			'donate'       => __( 'Donate', 'wir-mittendrin-core' ),
			'gallery'      => __( 'Pictures', 'wir-mittendrin-core' ),
			'date'         => __( 'Date', 'wir-mittendrin-core' ),
			'time'         => __( 'Time', 'wir-mittendrin-core' ),
			'recurrence'   => __( 'Repeats', 'wir-mittendrin-core' ),
			'venue'        => __( 'Venue', 'wir-mittendrin-core' ),
			'address'      => __( 'Address', 'wir-mittendrin-core' ),
			'organizer'    => __( 'Organiser', 'wir-mittendrin-core' ),
			'cost'         => __( 'Cost', 'wir-mittendrin-core' ),
			'capacity'     => __( 'Places', 'wir-mittendrin-core' ),
			'registration' => __( 'Registration', 'wir-mittendrin-core' ),
			'ics'          => __( 'Calendar', 'wir-mittendrin-core' ),
			'role'         => __( 'Role', 'wir-mittendrin-core' ),
			'groups'       => __( 'Group', 'wir-mittendrin-core' ),
			'email'        => __( 'Email', 'wir-mittendrin-core' ),
			'phone'        => __( 'Phone', 'wir-mittendrin-core' ),
			'website'      => __( 'Website', 'wir-mittendrin-core' ),
		);
	}

	/**
	 * Block ausgeben.
	 *
	 * @param array<string,mixed> $attributes Attribute.
	 * @param string              $content    Inhalt.
	 * @param \WP_Block           $block      Block.
	 */
	public static function render( array $attributes, string $content, \WP_Block $block ): string {
		unset( $content );
		$post_id = (int) ( $block->context['postId'] ?? get_the_ID() );
		$type    = (string) get_post_type( $post_id );
		$all     = self::fields()[ $type ] ?? array();
		if ( ! $post_id || ! $all ) {
			return '';
		}
		$wanted = array_values( array_intersect( (array) ( $attributes['fields'] ?? array() ), $all ) );
		// Die Galerie erscheint nur, wenn sie ausdrücklich gewählt ist (eigener Bereich auf der Detailseite).
		$wanted = $wanted ? $wanted : array_values( array_diff( $all, array( 'gallery' ) ) );
		$inline = 'inline' === ( $attributes['layout'] ?? 'list' );
		$labels = self::labels();
		$rows   = array();
		foreach ( $wanted as $field ) {
			$value = self::value( $type, $post_id, $field, $inline );
			if ( '' !== $value ) {
				$rows[ $field ] = $value;
			}
		}
		if ( ! $rows ) {
			return '';
		}
		$wrapper = get_block_wrapper_attributes( array( 'class' => 'wm-details' . ( $inline ? ' is-inline' : '' ) ) );
		if ( $inline ) {
			$out = '';
			foreach ( $rows as $field => $value ) {
				$out .= '<span class="wm-details__item wm-details__' . esc_attr( $field ) . '"><span class="screen-reader-text">' . esc_html( $labels[ $field ] ) . ': </span>' . $value . '</span>';
			}
			return '<p ' . $wrapper . '>' . $out . '</p>';
		}
		$out     = '';
		$actions = '';
		foreach ( $rows as $field => $value ) {
			// Schaltflächen und Galerie stehen ohne Beschriftung unter der Liste.
			if ( in_array( $field, array( 'donate', 'ics', 'gallery' ), true ) ) {
				$actions .= '<div class="wm-details__action wm-details__' . esc_attr( $field ) . '">' . $value . '</div>';
				continue;
			}
			$out .= '<div class="wm-details__row wm-details__' . esc_attr( $field ) . '"><dt>' . esc_html( $labels[ $field ] ) . '</dt><dd>' . $value . '</dd></div>';
		}
		if ( '' === $out ) {
			return '<div ' . $wrapper . '>' . $actions . '</div>';
		}
		return '<div ' . $wrapper . '><dl class="wm-details__list-rows">' . $out . '</dl>' . $actions . '</div>';
	}

	/**
	 * Wert einer Angabe als HTML (leer = nicht anzeigen).
	 *
	 * @param string $type    Typ.
	 * @param int    $post_id Eintrag.
	 * @param string $field   Angabe.
	 * @param bool   $inline  Zeilenform.
	 */
	public static function value( string $type, int $post_id, string $field, bool $inline = false ): string {
		$meta = static fn( string $key ): string => trim( (string) get_post_meta( $post_id, $key, true ) );
		switch ( $type . ':' . $field ) {
			case Projects::TYPE . ':status':
				$terms = get_the_terms( $post_id, Projects::STATUS );
				// Feste Status in der Sprache der Webseite (die Begriffe tragen den Namen vom Anlegen).
				return is_array( $terms ) && $terms ? '<span class="wm-badge wm-badge--' . esc_attr( $terms[0]->slug ) . '">' . esc_html( Projects::statuses()[ $terms[0]->slug ] ?? $terms[0]->name ) . '</span>' : '';
			case Projects::TYPE . ':period':
				return self::period( $meta( 'wm_start_date' ), $meta( 'wm_end_date' ) );
			case Projects::TYPE . ':category':
				return self::terms( $post_id, Projects::CATEGORY );
			case Events::TYPE . ':category':
				return self::terms( $post_id, Events::CATEGORY );
			case Partners::TYPE . ':category':
				return self::terms( $post_id, Partners::CATEGORY, false );
			case Projects::TYPE . ':funding':
				$f = Projects::funding( $post_id );
				/* translators: 1: gesammelter Betrag, 2: Ziel. */
				return $f ? esc_html( sprintf( __( '%1$s of %2$s raised', 'wir-mittendrin-core' ), Projects::money( $f['raised'], $f['currency'] ), Projects::money( $f['goal'], $f['currency'] ) ) ) : '';
			case Projects::TYPE . ':partners':
				$names = array();
				foreach ( (array) get_post_meta( $post_id, 'wm_partners', true ) as $pid ) {
					$p = get_post( (int) $pid );
					if ( $p && Partners::TYPE === $p->post_type && 'publish' === $p->post_status ) {
						$url     = Partners::link( $p->ID );
						$names[] = '' !== $url ? '<a href="' . esc_url( $url ) . '" rel="noopener">' . esc_html( get_the_title( $p ) ) . '</a>' : esc_html( get_the_title( $p ) );
					}
				}
				return implode( ', ', $names );
			case Projects::TYPE . ':contact':
			case Events::TYPE . ':contact':
				return self::contact( (int) get_post_meta( $post_id, 'wm_contact_person', true ), $inline );
			case Projects::TYPE . ':links':
				$links = array();
				foreach ( Content::links( get_post_meta( $post_id, 'wm_links', true ) ) as $link ) {
					$links[] = '<a href="' . esc_url( $link['url'] ) . '">' . esc_html( '' !== $link['label'] ? $link['label'] : (string) wp_parse_url( $link['url'], PHP_URL_HOST ) ) . '</a>';
				}
				return $inline ? implode( ', ', $links ) : ( $links ? '<ul class="wm-details__list"><li>' . implode( '</li><li>', $links ) . '</li></ul>' : '' );
			case Projects::TYPE . ':donate':
				$url = $meta( 'wm_donation_url' );
				return '' !== $url ? self::button( $url, __( 'Donate to this project', 'wir-mittendrin-core' ) ) : '';
			case Projects::TYPE . ':gallery':
				$items = '';
				foreach ( array_slice( (array) get_post_meta( $post_id, 'wm_gallery', true ), 0, 30 ) as $att ) {
					$att  = (int) $att;
					$full = wp_get_attachment_image_url( $att, 'large' );
					if ( ! $full ) {
						continue;
					}
					$items .= '<li><a href="' . esc_url( $full ) . '">' . wp_get_attachment_image( $att, 'medium_large', false, array( 'loading' => 'lazy' ) ) . '</a></li>';
				}
				return '' !== $items ? '<ul class="wm-details__gallery">' . $items . '</ul>' : '';
			case Events::TYPE . ':status':
				$status = $meta( 'wm_status' );
				return '' !== $status && 'scheduled' !== $status ? '<span class="wm-badge wm-badge--' . esc_attr( $status ) . '">' . esc_html( Events::status_labels()[ $status ] ?? '' ) . '</span>' : '';
			case Events::TYPE . ':date':
			case Events::TYPE . ':time':
				$occ = Occurrences::next( $post_id );
				if ( null === $occ ) {
					return '';
				}
				$when = Events::when( $post_id, $occ );
				return 'date' === $field ? '<time datetime="' . esc_attr( $when['datetime'] ) . '">' . esc_html( $when['date'] ) . '</time>' : esc_html( $when['time'] );
			case Events::TYPE . ':recurrence':
				return esc_html( Recurrence::describe( (array) get_post_meta( $post_id, 'wm_recurrence', true ), $meta( 'wm_start' ) ) );
			case Events::TYPE . ':venue':
				return esc_html( $meta( 'wm_venue_name' ) );
			case Events::TYPE . ':address':
				$addr = $meta( 'wm_venue_address' );
				return '' !== $addr ? ( $inline ? esc_html( str_replace( "\n", ', ', $addr ) ) : nl2br( esc_html( $addr ) ) ) : '';
			case Events::TYPE . ':organizer':
				return esc_html( $meta( 'wm_organizer' ) );
			case Events::TYPE . ':cost':
				return esc_html( $meta( 'wm_cost' ) );
			case Events::TYPE . ':capacity':
				return esc_html( $meta( 'wm_capacity_info' ) );
			case Events::TYPE . ':registration':
				$info = $meta( 'wm_registration_info' );
				$url  = $meta( 'wm_registration_url' );
				$html = '' !== $info ? '<span class="wm-details__text">' . nl2br( esc_html( $info ) ) . '</span>' : '';
				if ( '' !== $url && ! $inline && 'cancelled' !== $meta( 'wm_status' ) ) {
					$html .= self::button( $url, __( 'Register', 'wir-mittendrin-core' ) );
				}
				return $html . ( $inline ? '' : Events::registration_html( $post_id ) );
			case Events::TYPE . ':ics':
				$occ = Occurrences::next( $post_id );
				if ( null === $occ || $inline || strtotime( $occ['end'] . ' UTC' ) < time() ) {
					return '';
				}
				return '<a class="wm-details__ics" href="' . esc_url( Events::ics_url( $post_id, $occ['date'] ) ) . '" download>' . esc_html__( 'Add to calendar (ICS)', 'wir-mittendrin-core' ) . '</a>';
			case People::TYPE . ':role':
				return esc_html( $meta( 'wm_role_title' ) );
			case People::TYPE . ':groups':
				$terms = get_the_terms( $post_id, People::GROUP );
				$names = array();
				foreach ( is_array( $terms ) ? $terms : array() as $term ) {
					$names[] = esc_html( People::groups()[ $term->slug ] ?? $term->name );
				}
				return implode( ', ', $names );
			case People::TYPE . ':email':
				$c = People::public_contact( $post_id );
				return '' !== $c['email'] ? People::email_link( $c['email'] ) : '';
			case People::TYPE . ':phone':
				$c = People::public_contact( $post_id );
				return '' !== $c['phone'] ? '<a href="' . esc_attr( 'tel:' . preg_replace( '/[^0-9+]/', '', $c['phone'] ) ) . '">' . esc_html( $c['phone'] ) . '</a>' : '';
			case Partners::TYPE . ':website':
				$url = Partners::link( $post_id );
				return '' !== $url ? '<a href="' . esc_url( $url ) . '" rel="noopener">' . esc_html( (string) preg_replace( '#^www\.#', '', (string) wp_parse_url( $url, PHP_URL_HOST ) ) ) . '</a>' : '';
		}//end switch
		return '';
	}

	/**
	 * Zeitraum zweier Daten.
	 *
	 * @param string $start Beginn (Y-m-d).
	 * @param string $end   Ende (Y-m-d).
	 */
	public static function period( string $start, string $end ): string {
		$utc = new DateTimeZone( 'UTC' );
		$fmt = static fn( string $d ): string => wp_date( (string) get_option( 'date_format' ), ( new DateTimeImmutable( $d, $utc ) )->getTimestamp(), $utc );
		if ( '' !== $start && '' !== $end ) {
			return '<time datetime="' . esc_attr( $start ) . '">' . esc_html( $fmt( $start ) ) . '</time> – <time datetime="' . esc_attr( $end ) . '">' . esc_html( $fmt( $end ) ) . '</time>';
		}
		if ( '' !== $start ) {
			/* translators: %s: Datum. */
			return esc_html( sprintf( __( 'since %s', 'wir-mittendrin-core' ), $fmt( $start ) ) );
		}
		/* translators: %s: Datum. */
		return '' !== $end ? esc_html( sprintf( __( 'until %s', 'wir-mittendrin-core' ), $fmt( $end ) ) ) : '';
	}

	/**
	 * Begriffe einer Taxonomie.
	 *
	 * @param int    $post_id  Eintrag.
	 * @param string $taxonomy Taxonomie.
	 * @param bool   $links    Als Links.
	 */
	private static function terms( int $post_id, string $taxonomy, bool $links = true ): string {
		$terms = get_the_terms( $post_id, $taxonomy );
		if ( ! is_array( $terms ) || ! $terms ) {
			return '';
		}
		$out = array();
		foreach ( $terms as $term ) {
			$url   = $links ? get_term_link( $term ) : '';
			$out[] = is_string( $url ) && '' !== $url ? '<a href="' . esc_url( $url ) . '">' . esc_html( $term->name ) . '</a>' : esc_html( $term->name );
		}
		return implode( ', ', $out );
	}

	/**
	 * Ansprechperson mit freigegebenen Kontaktangaben.
	 *
	 * @param int  $person Person.
	 * @param bool $inline Zeilenform.
	 */
	private static function contact( int $person, bool $inline ): string {
		$p = $person ? get_post( $person ) : null;
		if ( ! $p || People::TYPE !== $p->post_type || 'publish' !== $p->post_status ) {
			return '';
		}
		$name = esc_html( get_the_title( $p ) );
		if ( get_post_meta( $p->ID, 'wm_detail_page', true ) ) {
			$name = '<a href="' . esc_url( (string) get_permalink( $p ) ) . '">' . $name . '</a>';
		}
		$role = (string) get_post_meta( $p->ID, 'wm_role_title', true );
		$out  = $name . ( '' !== $role ? ' (' . esc_html( $role ) . ')' : '' );
		if ( $inline ) {
			return $out;
		}
		$c = People::public_contact( $p->ID );
		if ( '' !== $c['email'] ) {
			$out .= '<br>' . People::email_link( $c['email'] );
		}
		if ( '' !== $c['phone'] ) {
			$out .= '<br><a href="' . esc_attr( 'tel:' . preg_replace( '/[^0-9+]/', '', $c['phone'] ) ) . '">' . esc_html( $c['phone'] ) . '</a>';
		}
		return $out;
	}

	/**
	 * Schaltfläche im Stil der Webseite.
	 *
	 * @param string $url   Ziel.
	 * @param string $label Beschriftung.
	 */
	private static function button( string $url, string $label ): string {
		return '<span class="wp-block-button wm-details__button"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></span>';
	}
}
