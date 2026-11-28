/**
 * Design-Tokens auflösen: Basis-theme.json + Design + Optionen zusammenführen und
 * `var(--wp--preset--…)`/`var(--wp--custom--…)`-Verweise in konkrete Werte übersetzen.
 */

/**
 * Wie `_wp_to_kebab_case()`: Wortgrenzen bei Groß-/Kleinbuchstaben und Ziffern.
 *
 * @param {string} key Schlüssel.
 */
export const toKebab = ( key ) =>
	key
		.replace( /([a-z])([A-Z0-9])/g, '$1-$2' )
		.replace( /([0-9])([a-zA-Z])/g, '$1-$2' )
		.replace( /[\s_]+/g, '-' )
		.toLowerCase();

const isObject = ( v ) =>
	v !== null && typeof v === 'object' && ! Array.isArray( v );

/**
 * Zusammenführen wie DesignManager::merge_design_data(): Preset-Listen nach `slug`, sonst tief.
 *
 * @param {Object} base    Basis.
 * @param {Object} overlay Überlagerung.
 * @return {Object} Ergebnis (neues Objekt).
 */
export function mergeDesignData( base, overlay ) {
	const out = { ...base };
	for ( const [ key, value ] of Object.entries( overlay ?? {} ) ) {
		const current = out[ key ];
		if (
			Array.isArray( value ) &&
			Array.isArray( current ) &&
			value[ 0 ] &&
			typeof value[ 0 ] === 'object' &&
			'slug' in value[ 0 ]
		) {
			const bySlug = new Map(
				current.map( ( item ) => [ item.slug, item ] )
			);
			for ( const item of value ) {
				bySlug.set( item.slug, {
					...( bySlug.get( item.slug ) ?? {} ),
					...item,
				} );
			}
			out[ key ] = [ ...bySlug.values() ];
		} else if ( isObject( value ) && isObject( current ) ) {
			out[ key ] = mergeDesignData( current, value );
		} else {
			out[ key ] = value;
		}
	}
	return out;
}

/**
 * Wirksame Daten eines Designs. Wie in WordPress ersetzt eine Preset-Liste des Designs die
 * Liste der Basis vollständig (Theme-Ebene); `settings.custom` und `styles` werden tief zusammengeführt.
 *
 * @param {Object}   baseJson   Basis-theme.json.
 * @param {Object}   designJson theme.json des Designs.
 * @param {Object[]} [options]  Teil-Daten aktivierter Optionen.
 */
export function effectiveData( baseJson, designJson, options = [] ) {
	const replaceLists = ( base, design ) => {
		const out = { ...base };
		for ( const [ key, value ] of Object.entries( design ?? {} ) ) {
			out[ key ] =
				isObject( value ) && isObject( out[ key ] )
					? replaceLists( out[ key ], value )
					: value;
		}
		return out;
	};
	let data = replaceLists( baseJson, designJson );
	for ( const option of options ) {
		data = mergeDesignData( data, option );
	}
	return data;
}

/**
 * Auflöser für Token-Verweise.
 *
 * @param {Object} data Wirksame Daten (effectiveData).
 */
export function createResolver( data ) {
	const palette = Object.fromEntries(
		( data.settings?.color?.palette ?? [] ).map( ( c ) => [
			c.slug,
			c.color,
		] )
	);
	const custom = data.settings?.custom ?? {};
	const presets = {
		color: palette,
		'font-size': Object.fromEntries(
			( data.settings?.typography?.fontSizes ?? [] ).map( ( f ) => [
				f.slug,
				f.size,
			] )
		),
		spacing: Object.fromEntries(
			( data.settings?.spacing?.spacingSizes ?? [] ).map( ( s ) => [
				s.slug,
				s.size,
			] )
		),
		shadow: Object.fromEntries(
			( data.settings?.shadow?.presets ?? [] ).map( ( s ) => [
				s.slug,
				s.shadow,
			] )
		),
	};
	const lookupCustom = ( parts ) => {
		let node = custom;
		for ( const part of parts ) {
			if ( ! isObject( node ) ) {
				return undefined;
			}
			// Schlüssel so umwandeln wie WordPress (_wp_to_kebab_case): „fontSize“ → „font-size“, „h2“ → „h-2“.
			const key = Object.keys( node ).find(
				( k ) => toKebab( k ) === part
			);
			node = key === undefined ? undefined : node[ key ];
		}
		return typeof node === 'string' || typeof node === 'number'
			? String( node )
			: undefined;
	};

	const resolve = ( value, depth = 0, keepFontSizes = false ) => {
		if ( typeof value !== 'string' || depth > 20 ) {
			return value;
		}
		return value.replace(
			/var\(\s*--wp--(preset|custom)--([a-z0-9-]+?)(?:\s*,\s*([^()]*))?\s*\)/gi,
			( whole, kind, name, fallback ) => {
				let found;
				if ( kind === 'preset' ) {
					const [ type, ...rest ] = name.split( '--' );
					if ( keepFontSizes && type === 'font-size' ) {
						return whole;
					}
					found = presets[ type ]?.[ rest.join( '--' ) ];
				} else {
					found = lookupCustom( name.split( '--' ) );
				}
				if ( found === undefined ) {
					return fallback !== undefined
						? resolve( fallback.trim(), depth + 1, keepFontSizes )
						: whole;
				}
				return resolve( found, depth + 1, keepFontSizes );
			}
		);
	};
	return { resolve, palette, custom, presets };
}

/**
 * Kleinste wirksame Größe in Pixeln (rem = 16 px; clamp(): Minimum; flüssige Presets: `fluid.min`).
 *
 * @param {Object} data  Wirksame Daten.
 * @param {string} value Größe oder Verweis.
 */
export function minPx( data, value ) {
	const { resolve } = createResolver( data );
	const withPresets = resolve( String( value ), 0, true );
	const fluidPreset = withPresets.match(
		/var\(--wp--preset--font-size--([a-z0-9-]+)\)/
	);
	if ( fluidPreset ) {
		const preset = ( data.settings?.typography?.fontSizes ?? [] ).find(
			( f ) => f.slug === fluidPreset[ 1 ]
		);
		if ( preset ) {
			if (
				preset.fluid &&
				typeof preset.fluid === 'object' &&
				preset.fluid.min
			) {
				return minPx( data, preset.fluid.min );
			}
			const size = minPx( data, preset.size );
			return preset.fluid === false ? size : size * 0.75;
		}
	}
	const resolved = resolve( String( value ) ).trim();
	const clamp = resolved.match( /^clamp\(\s*([^,]+),/ );
	const first = clamp ? clamp[ 1 ] : resolved;
	const num = parseFloat( first );
	if ( Number.isNaN( num ) ) {
		return NaN;
	}
	if ( first.endsWith( 'rem' ) || first.endsWith( 'em' ) ) {
		return num * 16;
	}
	return num;
}
