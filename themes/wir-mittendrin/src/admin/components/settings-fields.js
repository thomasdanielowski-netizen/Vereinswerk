/**
 * Felder eines Einstellungsbereichs aus den Angaben der Registry (Label, Hilfetext, Typ,
 * Auswahlwerte, Modus). Expertenfelder sind im Einsteigermodus ausgeblendet, nie gelöscht.
 */
import {
	RangeControl,
	SelectControl,
	TextControl,
	TextareaControl,
} from '@wordpress/components';
import { __, _n, sprintf } from '@wordpress/i18n';
import { ToggleText } from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import { Field } from './section-actions';

/**
 * Ein Feld.
 *
 * @param {Object}  props           Eigenschaften.
 * @param {string}  props.section   Bereich.
 * @param {string}  props.name      Schlüssel.
 * @param {Object}  props.state     useSection-Ergebnis.
 * @param {Object}  props.options   Auswahlwerte (Wert => Bezeichnung) für Aufzählungen.
 * @param {boolean} props.multiline Mehrzeilig.
 */
export function SettingField( { section, name, state, options, multiline } ) {
	const meta = state.meta[ name ] ?? {};
	const value = state.values[ name ];
	const common = {
		label: meta.label,
		help: meta.help,
		__nextHasNoMarginBottom: true,
	};
	let control;
	if ( meta.type === 'boolean' ) {
		control = (
			<ToggleText
				label={ meta.label }
				help={ meta.help }
				checked={ !! value }
				on={ __( 'On', 'wir-mittendrin' ) }
				off={ __( 'Off', 'wir-mittendrin' ) }
				onChange={ ( v ) => state.change( name, v ) }
			/>
		);
	} else if ( options || meta.schema?.enum ) {
		const list =
			options ??
			Object.fromEntries( meta.schema.enum.map( ( e ) => [ e, e ] ) );
		control = (
			<SelectControl
				{ ...common }
				__next40pxDefaultSize
				value={ String( value ?? '' ) }
				options={ Object.entries( list ).map( ( [ v, label ] ) => ( {
					value: v,
					label,
				} ) ) }
				onChange={ ( v ) =>
					state.change(
						name,
						meta.type === 'integer' ? parseInt( v || '0', 10 ) : v
					)
				}
			/>
		);
	} else if (
		meta.type === 'integer' &&
		Number.isFinite( meta.schema?.minimum ) &&
		Number.isFinite( meta.schema?.maximum )
	) {
		// Schieberegler mit Zahlenfeld (A05.38): beide Eingaben sind gleichwertig.
		control = (
			<RangeControl
				{ ...common }
				__next40pxDefaultSize
				min={ meta.schema.minimum }
				max={ meta.schema.maximum }
				step={ meta.schema.multipleOf ?? 1 }
				value={ value ?? meta.default ?? meta.schema.minimum }
				withInputField
				onChange={ ( v ) =>
					state.change(
						name,
						Number.isFinite( v ) ? v : ( meta.default ?? null )
					)
				}
			/>
		);
	} else if ( multiline ) {
		control = (
			<TextareaControl
				{ ...common }
				value={ value ?? '' }
				onChange={ ( v ) => state.change( name, v ) }
			/>
		);
	} else {
		control = (
			<TextControl
				{ ...common }
				__next40pxDefaultSize
				type={ meta.type === 'integer' ? 'number' : 'text' }
				value={ value ?? '' }
				onChange={ ( v ) =>
					state.change(
						name,
						meta.type === 'integer' ? parseInt( v || '0', 10 ) : v
					)
				}
			/>
		);
	}
	return (
		<Field section={ section } name={ name } state={ state }>
			{ control }
		</Field>
	);
}

/**
 * Gruppe von Feldern; Expertenfelder nur im Expertenmodus.
 *
 * @param {Object}   props           Eigenschaften.
 * @param {string}   props.section   Bereich.
 * @param {string[]} props.names     Schlüssel.
 * @param {Object}   props.state     useSection-Ergebnis.
 * @param {Object}   props.options   Auswahlwerte je Schlüssel.
 * @param {string[]} props.multiline Mehrzeilige Felder.
 */
export function SettingFields( {
	section,
	names,
	state,
	options = {},
	multiline = [],
} ) {
	const { isExpert } = useApp();
	const visible = names.filter(
		( n ) =>
			state.meta[ n ] && ( isExpert || state.meta[ n ].mode !== 'expert' )
	);
	const hidden =
		names.filter( ( n ) => state.meta[ n ] ).length - visible.length;
	return (
		<div className="vw-stack">
			{ visible.map( ( name ) => (
				<SettingField
					key={ name }
					section={ section }
					name={ name }
					state={ state }
					options={ options[ name ] }
					multiline={ multiline.includes( name ) }
				/>
			) ) }
			{ hidden > 0 && (
				<p className="vw-muted">
					{ sprintf(
						/* translators: %d: number of settings. */
						_n(
							'%d more setting in expert mode.',
							'%d more settings in expert mode.',
							hidden,
							'wir-mittendrin'
						),
						hidden
					) }
				</p>
			) }
		</div>
	);
}
