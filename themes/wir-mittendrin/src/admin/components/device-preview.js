/**
 * Vorschau der Webseite mit Geräteumschalter (Computer, Tablet, Smartphone). Genutzt von
 * „Designs“ (im Dialog) und „Barrierefreiheits-Werkzeugleiste“ (neben den Einstellungen,
 * dort verkleinert in echter Gerätebreite, W09.19).
 */
import { useEffect, useRef, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { SegmentedControl } from '@wir-mittendrin/admin-ui';

export const DEVICES = () => [
	{ value: 'desktop', label: __( 'Computer', 'wir-mittendrin' ) },
	{ value: 'tablet', label: __( 'Tablet', 'wir-mittendrin' ) },
	{ value: 'smartphone', label: __( 'Smartphone', 'wir-mittendrin' ) },
];

/** Breite und Höhe je Gerät für die verkleinerte Vorschau. */
const SIZES = {
	desktop: [ 1280, 900 ],
	tablet: [ 768, 1000 ],
	smartphone: [ 390, 780 ],
};

/**
 * @param {Object}  props           Eigenschaften.
 * @param {string}  props.src       Adresse der Vorschau.
 * @param {string}  props.title     Titel des Rahmens (für Screenreader).
 * @param {string}  props.label     Bezeichnung des Umschalters.
 * @param {boolean} props.scaled    In echter Gerätebreite zeichnen und verkleinern.
 * @param {*}       props.reloadKey Wechselt der Wert, lädt der Rahmen neu.
 * @param {*}       props.children  Zusatz unter dem Umschalter.
 */
export default function DevicePreview( {
	src,
	title,
	label,
	scaled = false,
	reloadKey,
	children,
} ) {
	const [ device, setDevice ] = useState( 'desktop' );
	const box = useRef( null );
	const [ available, setAvailable ] = useState( 0 );
	useEffect( () => {
		if ( ! scaled || ! box.current ) {
			return undefined;
		}
		const observer = new window.ResizeObserver( ( [ entry ] ) =>
			setAvailable( entry.contentRect.width )
		);
		observer.observe( box.current );
		return () => observer.disconnect();
	}, [ scaled ] );
	const [ width, height ] = SIZES[ device ];
	const scale = scaled && available ? Math.min( 1, available / width ) : 1;
	return (
		<div className="vw-device-preview">
			<SegmentedControl
				label={ label ?? __( 'Device', 'wir-mittendrin' ) }
				options={ DEVICES() }
				value={ device }
				onChange={ setDevice }
			/>
			{ children }
			<div
				ref={ box }
				className={ `vw-preview-frame vw-preview-frame--${ device }${
					scaled ? ' vw-preview-frame--scaled' : ''
				}` }
				style={
					scaled
						? { height: Math.round( height * scale ) }
						: undefined
				}
			>
				<iframe
					key={ reloadKey }
					title={ title }
					src={ src }
					style={
						scaled
							? {
									width,
									maxWidth: 'none',
									height,
									transform: `scale(${ scale })`,
									transformOrigin: '0 0',
								}
							: undefined
					}
				/>
			</div>
		</div>
	);
}
