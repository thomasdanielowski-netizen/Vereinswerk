/**
 * Webseite verwalten › Import und Export (E02.23, A36): Einstellungen, ein Design oder
 * eigene Muster als Datei sichern und auf einer anderen Wir-mittendrin-Webseite übernehmen.
 * Vor jedem Import zeigt eine Vorschau je Bereich, was sich ändert; gewählt wird
 * „Übernehmen“, „Zusammenführen“ oder „Überspringen“. Der bisherige Stand wird vorher
 * automatisch gesichert (Werkzeuge).
 */
import {
	Button,
	CheckboxControl,
	Notice,
	SelectControl,
} from '@wordpress/components';
import { useEffect, useRef, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import {
	ConfirmDialog,
	HelpBlock,
	PageHeader,
	SegmentedControl,
} from '@wir-mittendrin/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';
import { Loading } from '../components/screen-states';

const FORMAT_LABEL = () => ( {
	'wir-mittendrin-settings': __( 'Settings', 'wir-mittendrin' ),
	'wir-mittendrin-design': __( 'Design', 'wir-mittendrin' ),
	'wir-mittendrin-patterns': __( 'Own patterns', 'wir-mittendrin' ),
} );

/**
 * Wert lesbar darstellen.
 *
 * @param {string|number|boolean|Array|Object|null} value Wert.
 * @return {string} Text.
 */
export function showValue( value ) {
	if ( value === '' || value === null || value === undefined ) {
		return __( '(empty)', 'wir-mittendrin' );
	}
	if ( value === true ) {
		return __( 'on', 'wir-mittendrin' );
	}
	if ( value === false ) {
		return __( 'off', 'wir-mittendrin' );
	}
	let text = String( value );
	if ( Array.isArray( value ) ) {
		text = value.join( ', ' );
	} else if ( typeof value === 'object' ) {
		text = JSON.stringify( value );
	}
	return text.length > 80 ? text.slice( 0, 79 ) + '…' : text;
}

function download( file, type ) {
	const date = new Date().toISOString().slice( 0, 10 );
	const blob = new Blob( [ JSON.stringify( file, null, 2 ) ], {
		type: 'application/json',
	} );
	const url = URL.createObjectURL( blob );
	const link = document.createElement( 'a' );
	link.href = url;
	link.download = `wir-mittendrin-${ type }-${ date }.json`;
	document.body.appendChild( link );
	link.click();
	link.remove();
	setTimeout( () => URL.revokeObjectURL( url ), 1000 );
}

function Export( { index } ) {
	const { notify } = useApp();
	const ids = Object.keys( index.sections );
	const [ chosen, setChosen ] = useState( ids );
	const active = index.designs.find( ( d ) => d.active );
	const [ design, setDesign ] = useState( active?.slug ?? '' );
	const [ busy, setBusy ] = useState( '' );
	const run = async ( type, query ) => {
		setBusy( type );
		try {
			const file = await api(
				`/transfer/export?type=${ type }${ query ?? '' }`
			);
			download( file, type === 'settings' ? 'einstellungen' : type );
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
		setBusy( '' );
	};
	return (
		<section className="vw-card" aria-labelledby="vw-export">
			<h2 id="vw-export" className="vw-card__title">
				{ __( 'Export', 'wir-mittendrin' ) }
			</h2>
			<p className="vw-muted">
				{ __(
					'Saves a file on your computer. It contains no pages, posts, images or messages – only the chosen settings.',
					'wir-mittendrin'
				) }
			</p>
			<fieldset className="vw-fieldset">
				<legend>{ __( 'Settings', 'wir-mittendrin' ) }</legend>
				<div className="vw-checkbox-grid">
					{ ids.map( ( id ) => (
						<CheckboxControl
							key={ id }
							__nextHasNoMarginBottom
							label={ index.sections[ id ] }
							checked={ chosen.includes( id ) }
							onChange={ ( on ) =>
								// Vom jeweils letzten Stand aus rechnen: schnelle Klicks
								// hintereinander dürfen sich nicht gegenseitig überschreiben.
								setChosen( ( prev ) =>
									on
										? [
												...prev.filter(
													( c ) => c !== id
												),
												id,
											]
										: prev.filter( ( c ) => c !== id )
								)
							}
						/>
					) ) }
				</div>
				<Button
					variant="primary"
					isBusy={ busy === 'settings' }
					disabled={ ! chosen.length || !! busy }
					onClick={ () =>
						run(
							'settings',
							chosen
								.map(
									( id ) =>
										`&sections[]=${ encodeURIComponent(
											id
										) }`
								)
								.join( '' )
						)
					}
				>
					{ __( 'Export settings', 'wir-mittendrin' ) }
				</Button>
			</fieldset>
			{ index.designs.length > 0 && (
				<fieldset className="vw-fieldset">
					<legend>{ __( 'Design', 'wir-mittendrin' ) }</legend>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Design', 'wir-mittendrin' ) }
						value={ design }
						options={ index.designs.map( ( d ) => ( {
							value: d.slug,
							label: d.active
								? sprintf(
										/* translators: %s: design name. */
										__( '%s (active)', 'wir-mittendrin' ),
										d.title
									)
								: d.title,
						} ) ) }
						onChange={ setDesign }
					/>
					<p className="vw-muted">
						{ __(
							'Colours, fonts, header and footer of this design, including your adjustments.',
							'wir-mittendrin'
						) }
					</p>
					<Button
						variant="secondary"
						isBusy={ busy === 'design' }
						disabled={ !! busy }
						onClick={ () =>
							run(
								'design',
								`&design=${ encodeURIComponent( design ) }`
							)
						}
					>
						{ __( 'Export design', 'wir-mittendrin' ) }
					</Button>
				</fieldset>
			) }
			<fieldset className="vw-fieldset">
				<legend>{ __( 'Own patterns', 'wir-mittendrin' ) }</legend>
				<p className="vw-muted">
					{ index.patterns
						? sprintf(
								/* translators: %d: number of patterns. */
								_n(
									'%d own pattern.',
									'%d own patterns.',
									index.patterns,
									'wir-mittendrin'
								),
								index.patterns
							)
						: __(
								'There are no own patterns yet.',
								'wir-mittendrin'
							) }
				</p>
				<Button
					variant="secondary"
					isBusy={ busy === 'patterns' }
					disabled={ ! index.patterns || !! busy }
					onClick={ () => run( 'patterns' ) }
				>
					{ __( 'Export patterns', 'wir-mittendrin' ) }
				</Button>
			</fieldset>
		</section>
	);
}

function Changes( { item, mode } ) {
	if ( item.items ) {
		return (
			<ul className="vw-list vw-list--compact">
				{ item.items.map( ( p, i ) => (
					<li key={ i }>
						{ p.title }
						{ p.exists && (
							<span className="vw-muted">
								{ ' ' }
								{ __(
									'(name exists – added as a copy)',
									'wir-mittendrin'
								) }
							</span>
						) }
					</li>
				) ) }
			</ul>
		);
	}
	const rows = Array.isArray( item.changes )
		? item.changes.map( ( path ) => ( { key: path, label: path } ) )
		: ( item.changes?.[ mode ] ?? [] );
	if ( ! rows.length ) {
		return (
			<p className="vw-muted">
				{ __( 'No changes.', 'wir-mittendrin' ) }
			</p>
		);
	}
	return (
		<table className="vw-table vw-table--compact">
			<thead>
				<tr>
					<th scope="col">{ __( 'Setting', 'wir-mittendrin' ) }</th>
					{ rows[ 0 ].current !== undefined && (
						<>
							<th scope="col">
								{ __( 'Now', 'wir-mittendrin' ) }
							</th>
							<th scope="col">
								{ __( 'From the file', 'wir-mittendrin' ) }
							</th>
						</>
					) }
				</tr>
			</thead>
			<tbody>
				{ rows.slice( 0, 40 ).map( ( row ) => (
					<tr key={ row.key }>
						<th scope="row">{ row.label }</th>
						{ row.current !== undefined && (
							<>
								<td>{ showValue( row.current ) }</td>
								<td>{ showValue( row.incoming ) }</td>
							</>
						) }
					</tr>
				) ) }
			</tbody>
		</table>
	);
}

function PreviewItem( { id, item, choice, setChoice } ) {
	const blocked =
		item.status === 'error' ||
		item.status === 'unknown' ||
		item.allowed === false;
	const options = [
		{ value: 'apply', label: __( 'Apply', 'wir-mittendrin' ) },
		...( item.changes && ! Array.isArray( item.changes )
			? [ { value: 'merge', label: __( 'Merge', 'wir-mittendrin' ) } ]
			: [] ),
		{ value: 'skip', label: __( 'Skip', 'wir-mittendrin' ) },
	];
	let badge = '';
	if ( blocked ) {
		badge = __( 'cannot be imported', 'wir-mittendrin' );
	} else if ( item.status === 'same' ) {
		badge = __( 'already identical', 'wir-mittendrin' );
	}
	return (
		<li className="vw-import-item">
			<div className="vw-import-item__head">
				<h3>{ item.label }</h3>
				{ badge ? (
					<span className="vw-badge">{ badge }</span>
				) : (
					<SegmentedControl
						label={ sprintf(
							/* translators: %s: area name. */
							__(
								'What should happen with “%s”?',
								'wir-mittendrin'
							),
							item.label
						) }
						options={ options }
						value={ choice }
						onChange={ ( v ) => setChoice( id, v ) }
					/>
				) }
			</div>
			{ [ ...( item.errors ?? [] ) ].map( ( e, i ) => (
				<Notice key={ i } status="error" isDismissible={ false }>
					{ e }
				</Notice>
			) ) }
			{ [ ...( item.warnings ?? [] ) ].map( ( w, i ) => (
				<Notice key={ i } status="warning" isDismissible={ false }>
					{ w }
				</Notice>
			) ) }
			{ ! blocked && item.status !== 'same' && choice !== 'skip' && (
				<details>
					<summary>
						{ choice === 'merge'
							? __(
									'Show changes (only values you have not changed here)',
									'wir-mittendrin'
								)
							: __( 'Show changes', 'wir-mittendrin' ) }
					</summary>
					<Changes item={ item } mode={ choice } />
				</details>
			) }
		</li>
	);
}

function Import() {
	const { notify, refreshDrafts } = useApp();
	const input = useRef();
	const [ file, setFile ] = useState( null );
	const [ preview, setPreview ] = useState( null );
	const [ choices, setChoices ] = useState( {} );
	const [ error, setError ] = useState( '' );
	const [ confirm, setConfirm ] = useState( false );
	const [ results, setResults ] = useState( null );
	const [ busy, setBusy ] = useState( false );

	const read = ( event ) => {
		const chosen = event.target.files?.[ 0 ];
		setPreview( null );
		setResults( null );
		setError( '' );
		if ( ! chosen ) {
			return;
		}
		const reader = new window.FileReader();
		reader.onload = async () => {
			const text = String( reader.result ?? '' );
			setBusy( true );
			try {
				const data = await api( '/transfer/preview', {
					method: 'POST',
					data: { file: text },
				} );
				const initial = {};
				Object.entries( data.items ).forEach( ( [ id, item ] ) => {
					initial[ id ] =
						item.status === 'changed' && item.allowed !== false
							? 'apply'
							: 'skip';
				} );
				setFile( text );
				setPreview( data );
				setChoices( initial );
			} catch ( e ) {
				setError( errorText( e ) );
			}
			setBusy( false );
		};
		reader.readAsText( chosen );
	};

	const selected = Object.entries( choices ).filter(
		( [ , v ] ) => v !== 'skip'
	);

	const run = async () => {
		setConfirm( false );
		setBusy( true );
		try {
			const data = await api( '/transfer/import', {
				method: 'POST',
				data: { file, choices },
			} );
			setResults( data.results );
			setPreview( null );
			refreshDrafts?.();
			notify(
				__(
					'Import finished. The previous state was backed up.',
					'wir-mittendrin'
				),
				[
					{
						label: __( 'Restore earlier state', 'wir-mittendrin' ),
						onClick: () =>
							( window.location.hash = '/verwalten/werkzeuge' ),
					},
				]
			);
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
		setBusy( false );
		if ( input.current ) {
			input.current.value = '';
		}
	};

	return (
		<section className="vw-card" aria-labelledby="vw-import">
			<h2 id="vw-import" className="vw-card__title">
				{ __( 'Import', 'wir-mittendrin' ) }
			</h2>
			<p className="vw-muted">
				{ __(
					'Choose an export file of Wir-mittendrin. You first see what would change – nothing is changed before you confirm.',
					'wir-mittendrin'
				) }
			</p>
			<label className="vw-file" htmlFor="vw-import-file">
				<span>{ __( 'Export file (.json)', 'wir-mittendrin' ) }</span>
				<input
					ref={ input }
					id="vw-import-file"
					type="file"
					accept="application/json,.json"
					onChange={ read }
				/>
			</label>
			{ busy && <Loading /> }
			{ error && (
				<Notice status="error" isDismissible={ false }>
					{ error }
				</Notice>
			) }
			{ preview && (
				<>
					<p className="vw-import-meta">
						{ sprintf(
							/* translators: 1: kind of file, 2: product version, 3: date. */
							__(
								'%1$s · created with Wir-mittendrin %2$s · %3$s',
								'wir-mittendrin'
							),
							FORMAT_LABEL()[ preview.format ] ?? preview.format,
							preview.generator?.version || '–',
							preview.exportedAt
								? new Date(
										preview.exportedAt
									).toLocaleString()
								: ''
						) }
					</p>
					<ul className="vw-import-list">
						{ Object.entries( preview.items ).map(
							( [ id, item ] ) => (
								<PreviewItem
									key={ id }
									id={ id }
									item={ item }
									choice={ choices[ id ] ?? 'skip' }
									setChoice={ ( key, value ) =>
										setChoices( ( prev ) => ( {
											...prev,
											[ key ]: value,
										} ) )
									}
								/>
							)
						) }
					</ul>
					<Button
						variant="primary"
						disabled={ ! selected.length || busy }
						onClick={ () => setConfirm( true ) }
					>
						{ __( 'Import…', 'wir-mittendrin' ) }
					</Button>
				</>
			) }
			{ results && (
				<ul
					className="vw-list"
					aria-label={ __( 'Result', 'wir-mittendrin' ) }
				>
					{ Object.entries( results ).map( ( [ id, r ] ) => (
						<li key={ id }>
							<strong>
								{ preview?.items?.[ id ]?.label ?? id }
							</strong>{ ' ' }
							<span
								className={
									r.status === 'error'
										? 'vw-text-error'
										: 'vw-muted'
								}
							>
								{ r.message }
							</span>
						</li>
					) ) }
				</ul>
			) }
			{ confirm && (
				<ConfirmDialog
					title={ __( 'Import now?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Import', 'wir-mittendrin' ) }
					onConfirm={ run }
					onCancel={ () => setConfirm( false ) }
				>
					<p>
						{ sprintf(
							/* translators: %d: number of areas. */
							_n(
								'%d area will be changed. The current state is backed up first and can be restored under “Tools”.',
								'%d areas will be changed. The current state is backed up first and can be restored under “Tools”.',
								selected.length,
								'wir-mittendrin'
							),
							selected.length
						) }
					</p>
				</ConfirmDialog>
			) }
		</section>
	);
}

export default function ImportExport() {
	const { notify } = useApp();
	const [ index, setIndex ] = useState( null );
	useEffect( () => {
		api( '/transfer' )
			.then( setIndex )
			.catch( ( e ) => notify( errorText( e ), [], 'error' ) );
	}, [ notify ] );
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage the website', 'wir-mittendrin' ) }
				title={ __( 'Import and export', 'wir-mittendrin' ) }
				description={ __(
					'Save settings, a design or your own patterns as a file and use them on another Wir-mittendrin website.',
					'wir-mittendrin'
				) }
			/>
			<HelpBlock
				what={ __(
					'Transfer settings between two websites, for example from a test website to the real one.',
					'wir-mittendrin'
				) }
				effect={ __(
					'Only the areas you choose change. Pages, posts, images and messages are not part of the file.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'Use “Merge” if you have already adjusted this website: then only values you have not changed yet are taken over.',
					'wir-mittendrin'
				) }
				where={ __(
					'Depending on the area: organisation details, header and footer, colours or modules.',
					'wir-mittendrin'
				) }
				undo={ __(
					'Before every import the current state is backed up. Restore it under “Tools”.',
					'wir-mittendrin'
				) }
			/>
			{ index ? (
				<>
					<Export index={ index } />
					<Import />
				</>
			) : (
				<Loading />
			) }
		</>
	);
}
