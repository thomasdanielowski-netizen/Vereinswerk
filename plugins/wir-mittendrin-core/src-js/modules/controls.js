/**
 * Gemeinsame Eingabefelder der Modul-Panels im Editor.
 */
import { __ } from '@wordpress/i18n';
import {
	Button,
	ComboboxControl,
	TextControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { store as coreStore, useEntityProp } from '@wordpress/core-data';
import { store as editorStore } from '@wordpress/editor';

/**
 * Metadaten des bearbeiteten Eintrags.
 *
 * @return {[Object, Function, string]} Werte, Setzer, Inhaltstyp.
 */
export function useMeta() {
	const postType = useSelect(
		( select ) => select( editorStore ).getCurrentPostType(),
		[]
	);
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );
	const set = ( key, value ) => setMeta( { ...meta, [ key ]: value } );
	return [ meta || {}, set, postType ];
}

export const Text = ( {
	meta,
	set,
	name,
	label,
	help,
	type = 'text',
	...rest
} ) => (
	<TextControl
		__next40pxDefaultSize
		__nextHasNoMarginBottom
		label={ label }
		help={ help }
		type={ type }
		value={ meta[ name ] ?? '' }
		onChange={ ( v ) => set( name, v ) }
		{ ...rest }
	/>
);

export const Area = ( { meta, set, name, label, help } ) => (
	<TextareaControl
		__nextHasNoMarginBottom
		label={ label }
		help={ help }
		rows={ 3 }
		value={ meta[ name ] ?? '' }
		onChange={ ( v ) => set( name, v ) }
	/>
);

export const Toggle = ( { meta, set, name, label, help } ) => (
	<ToggleControl
		__nextHasNoMarginBottom
		label={ label }
		help={ help }
		checked={ !! meta[ name ] }
		onChange={ ( v ) => set( name, v ) }
	/>
);

/**
 * Auswahl eines Eintrags eines anderen Typs (z. B. Ansprechperson).
 *
 * @param {Object} props       Eigenschaften.
 * @param {*}      props.meta
 * @param {*}      props.set
 * @param {*}      props.name
 * @param {*}      props.label
 * @param {*}      props.help
 * @param {*}      props.type
 */
export function PostPicker( { meta, set, name, label, help, type } ) {
	const posts = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', type, {
				per_page: 100,
				_fields: 'id,title',
				orderby: 'title',
				order: 'asc',
			} ) || [],
		[ type ]
	);
	return (
		<ComboboxControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			value={ meta[ name ] || null }
			options={ posts.map( ( p ) => ( {
				value: p.id,
				label: p.title?.raw || p.title?.rendered || `#${ p.id }`,
			} ) ) }
			onChange={ ( v ) => set( name, Number( v ) || 0 ) }
		/>
	);
}

/**
 * Mehrere Einträge eines anderen Typs (z. B. Partner eines Projekts).
 *
 * @param {Object} props       Eigenschaften.
 * @param {*}      props.meta
 * @param {*}      props.set
 * @param {*}      props.name
 * @param {*}      props.label
 * @param {*}      props.type
 */
export function PostList( { meta, set, name, label, type } ) {
	const posts = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords( 'postType', type, {
				per_page: 100,
				_fields: 'id,title',
				orderby: 'title',
				order: 'asc',
			} ) || [],
		[ type ]
	);
	const value = meta[ name ] || [];
	const title = ( id ) => {
		const p = posts.find( ( x ) => x.id === id );
		return p ? p.title?.raw || p.title?.rendered : `#${ id }`;
	};
	return (
		<fieldset className="wm-meta-list">
			<legend>{ label }</legend>
			{ value.length > 0 && (
				<ul>
					{ value.map( ( id ) => (
						<li key={ id }>
							<span>{ title( id ) }</span>
							<Button
								size="small"
								variant="tertiary"
								isDestructive
								label={ __( 'Remove', 'wir-mittendrin-core' ) }
								onClick={ () =>
									set(
										name,
										value.filter( ( x ) => x !== id )
									)
								}
							>
								{ __( 'Remove', 'wir-mittendrin-core' ) }
							</Button>
						</li>
					) ) }
				</ul>
			) }
			<ComboboxControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Add', 'wir-mittendrin-core' ) }
				value={ null }
				options={ posts
					.filter( ( p ) => ! value.includes( p.id ) )
					.map( ( p ) => ( {
						value: p.id,
						label: p.title?.raw || p.title?.rendered,
					} ) ) }
				onChange={ ( v ) =>
					v && set( name, [ ...value, Number( v ) ] )
				}
			/>
		</fieldset>
	);
}

/**
 * Euro-Betrag (gespeichert in Cent).
 *
 * @param {Object} props       Eigenschaften.
 * @param {*}      props.meta
 * @param {*}      props.set
 * @param {*}      props.name
 * @param {*}      props.label
 * @param {*}      props.help
 */
export function Money( { meta, set, name, label, help } ) {
	const cents = meta[ name ] || 0;
	return (
		<TextControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			type="number"
			min="0"
			step="0.01"
			inputMode="decimal"
			value={ cents ? String( cents / 100 ) : '' }
			onChange={ ( v ) =>
				set(
					name,
					Math.max(
						0,
						Math.round(
							parseFloat(
								String( v ).replace( ',', '.' ) || '0'
							) * 100
						) || 0
					)
				)
			}
		/>
	);
}
