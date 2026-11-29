<?php
/**
 * Felddefinition eines Formulars aus seinen Blöcken (ADR-006).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Forms;

defined( 'ABSPATH' ) || exit;

/**
 * Prüfung und Versand lesen **nur** die gespeicherte Definition des Formulars (Blöcke
 * `wir-mittendrin/form-field` im Inhalt des Formulars), nie Angaben aus der Anfrage.
 */
final class Definition {

	public const BLOCK = 'wir-mittendrin/form-field';

	/**
	 * Feldtypen (kein Upload, E10.09).
	 *
	 * @return list<string>
	 */
	public static function types(): array {
		return array( 'text', 'textarea', 'email', 'phone', 'select', 'choices', 'checkbox', 'date', 'privacy' );
	}

	/**
	 * Felder eines Formulars.
	 *
	 * @param int $form_id Formular.
	 * @return list<array{name:string,type:string,label:string,required:bool,placeholder:string,help:string,options:list<string>,autocomplete:string,min:string,max:string,maxLength:int}>
	 */
	public static function fields( int $form_id ): array {
		$post = get_post( $form_id );
		if ( ! $post instanceof \WP_Post || Module::TYPE !== $post->post_type ) {
			return array();
		}
		return self::from_content( (string) $post->post_content );
	}

	/**
	 * Felder aus Blockinhalt.
	 *
	 * @param string $content Inhalt.
	 * @return list<array{name:string,type:string,label:string,required:bool,placeholder:string,help:string,options:list<string>,autocomplete:string,min:string,max:string,maxLength:int}>
	 */
	public static function from_content( string $content ): array {
		$fields = array();
		$seen   = array();
		$index  = 0;
		foreach ( self::flatten( parse_blocks( $content ) ) as $block ) {
			++$index;
			$field = self::normalize( (array) $block['attrs'], $index );
			if ( null === $field ) {
				continue;
			}
			$name = $field['name'];
			$n    = 2;
			while ( isset( $seen[ $field['name'] ] ) ) {
				$field['name'] = $name . '-' . $n;
				++$n;
			}
			$seen[ $field['name'] ] = true;
			$fields[]               = $field;
		}
		return $fields;
	}

	/**
	 * Feldangaben eines Blocks vereinheitlichen.
	 *
	 * @param array<string,mixed> $attrs Attribute.
	 * @param int                 $index Laufende Nummer (für Felder ohne Namen).
	 * @return array{name:string,type:string,label:string,required:bool,placeholder:string,help:string,options:list<string>,autocomplete:string,min:string,max:string,maxLength:int}|null
	 */
	public static function normalize( array $attrs, int $index ): ?array {
		$type = (string) ( $attrs['type'] ?? 'text' );
		if ( ! in_array( $type, self::types(), true ) ) {
			return null;
		}
		$name    = sanitize_key( (string) ( $attrs['name'] ?? '' ) );
		$options = array();
		foreach ( (array) ( $attrs['options'] ?? array() ) as $option ) {
			$option = trim( wp_strip_all_tags( (string) $option ) );
			if ( '' !== $option && ! in_array( $option, $options, true ) ) {
				$options[] = $option;
			}
		}
		$default_max = 'textarea' === $type ? 5000 : 200;
		$max_length  = (int) ( $attrs['maxLength'] ?? $default_max );
		return array(
			'name'         => '' === $name ? 'field-' . $index : $name,
			'type'         => $type,
			'label'        => trim( wp_strip_all_tags( (string) ( $attrs['label'] ?? '' ) ) ),
			'required'     => 'privacy' === $type || ! empty( $attrs['required'] ),
			'placeholder'  => trim( wp_strip_all_tags( (string) ( $attrs['placeholder'] ?? '' ) ) ),
			'help'         => trim( wp_strip_all_tags( (string) ( $attrs['help'] ?? '' ) ) ),
			'options'      => $options,
			'autocomplete' => preg_replace( '/[^a-z0-9 -]/', '', strtolower( (string) ( $attrs['autocomplete'] ?? '' ) ) ),
			'min'          => self::date_or_empty( (string) ( $attrs['min'] ?? '' ) ),
			'max'          => self::date_or_empty( (string) ( $attrs['max'] ?? '' ) ),
			'maxLength'    => max( 1, min( $max_length, 'textarea' === $type ? 20000 : 500 ) ),
		);
	}

	/**
	 * Erstes E-Mail-Feld (für Antwortadresse, Bestätigung und Datenschutz-Auskunft).
	 *
	 * @param list<array<string,mixed>> $fields Felder.
	 */
	public static function email_field( array $fields ): ?string {
		foreach ( $fields as $field ) {
			if ( 'email' === $field['type'] ) {
				return (string) $field['name'];
			}
		}
		return null;
	}

	/**
	 * Feldblöcke in Reihenfolge (auch in Gruppen verschachtelt).
	 *
	 * @param array<int,array<string,mixed>> $blocks Blöcke.
	 * @return list<array<string,mixed>>
	 */
	private static function flatten( array $blocks ): array {
		$out = array();
		foreach ( $blocks as $block ) {
			if ( self::BLOCK === ( $block['blockName'] ?? '' ) ) {
				$out[] = $block;
			}
			if ( ! empty( $block['innerBlocks'] ) ) {
				$out = array_merge( $out, self::flatten( $block['innerBlocks'] ) );
			}
		}
		return $out;
	}

	/**
	 * Datum Y-m-d oder leer.
	 *
	 * @param string $value Wert.
	 */
	private static function date_or_empty( string $value ): string {
		return 1 === preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
	}
}
