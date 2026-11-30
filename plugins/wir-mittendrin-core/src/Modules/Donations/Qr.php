<?php
/**
 * QR-Code als SVG (ADR-008: serverseitig, gecacht, ohne JavaScript).
 *
 * @package WirMittendrinCore
 */

namespace WirMittendrin\Core\Modules\Donations;

use WirMittendrin\Core\Vendor\BaconQrCode\Common\ErrorCorrectionLevel;
use WirMittendrin\Core\Vendor\BaconQrCode\Encoder\Encoder;

defined( 'ABSPATH' ) || exit;

/**
 * Kodiert mit dem Encoder von bacon/bacon-qr-code (Fehlerkorrektur M, Byte-Modus UTF-8 ohne
 * ECI, wie für GiroCodes üblich) und zeichnet die Module als einen SVG-Pfad mit Ruhezone.
 */
final class Qr {

	/**
	 * Modulmatrix (true = dunkel) oder null.
	 *
	 * @param string $content Inhalt.
	 * @return list<list<bool>>|null
	 */
	public static function matrix( string $content ): ?array {
		if ( ! function_exists( 'iconv' ) ) {
			return null;
		}
		require_once dirname( WIR_MITTENDRIN_CORE_FILE ) . '/lib/autoload.php';
		try {
			$code = Encoder::encode( $content, ErrorCorrectionLevel::M(), 'UTF-8', null, false );
		} catch ( \Throwable $e ) {
			return null;
		}
		$matrix = $code->getMatrix();
		$rows   = array();
		$height = $matrix->getHeight();
		$width  = $matrix->getWidth();
		for ( $y = 0; $y < $height; $y++ ) {
			$row = array();
			for ( $x = 0; $x < $width; $x++ ) {
				$row[] = 1 === $matrix->get( $x, $y );
			}
			$rows[] = $row;
		}
		return $rows;
	}

	/**
	 * SVG (gecacht).
	 *
	 * @param string $content Inhalt.
	 * @param string $title   Zugänglicher Name.
	 */
	public static function svg( string $content, string $title ): string {
		$key  = 'wm_qr_' . md5( $content );
		$path = get_transient( $key );
		$size = 0;
		if ( is_array( $path ) && isset( $path['d'], $path['size'] ) ) {
			$size = (int) $path['size'];
			$path = (string) $path['d'];
		} else {
			$matrix = self::matrix( $content );
			if ( null === $matrix ) {
				return '';
			}
			$size = count( $matrix ) + 8;
			$path = '';
			// Zusammenhängende dunkle Module einer Zeile als ein Rechteck.
			foreach ( $matrix as $y => $row ) {
				$x = 0;
				$n = count( $row );
				while ( $x < $n ) {
					if ( ! $row[ $x ] ) {
						++$x;
						continue;
					}
					$start = $x;
					while ( $x < $n && $row[ $x ] ) {
						++$x;
					}
					$run   = $x - $start;
					$path .= 'M' . ( $start + 4 ) . ' ' . ( $y + 4 ) . 'h' . $run . 'v1h-' . $run . 'z';
				}
			}
			set_transient(
				$key,
				array(
					'd'    => $path,
					'size' => $size,
				),
				MONTH_IN_SECONDS
			);
		}//end if
		$id = 'wm-qr-' . substr( md5( $content . $title ), 0, 8 );
		return '<svg class="wm-donation__qr-code" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . esc_attr( (string) $size ) . ' ' . esc_attr( (string) $size ) . '" role="img" aria-labelledby="' . esc_attr( $id ) . '" shape-rendering="crispEdges">'
			. '<title id="' . esc_attr( $id ) . '">' . esc_html( $title ) . '</title>'
			. '<rect width="100%" height="100%" fill="#fff"/><path fill="#000" d="' . esc_attr( $path ) . '"/></svg>';
	}
}
