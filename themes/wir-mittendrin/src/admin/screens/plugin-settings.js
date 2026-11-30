/**
 * Bereiche des Begleitplugins unter „Webseite verwalten“ (Teilphase 6b): Formulare (mit
 * Einsendungen und Verschlüsselung), Spenden, Datenschutz (mit Checkliste) und Suchmaschinen.
 */
import apiFetch from '@wordpress/api-fetch';
import { Button, Notice, TextControl } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { ConfirmDialog, HelpBlock, PageHeader } from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingFields } from '../components/settings-fields';

const NS = '/wir-mittendrin/v1';

function NeedsPlugin() {
	return (
		<div className="vw-card vw-card--pad">
			<p>
				{ __(
					'This area is provided by the companion plugin “Wir-mittendrin Core”. Activate it to use forms, donations and privacy functions.',
					'wir-mittendrin'
				) }
			</p>
		</div>
	);
}

/**
 * Bildschirm eines Einstellungsbereichs des Plugins.
 *
 * @param {Object}   props           Eigenschaften.
 * @param {string}   props.section   Bereich.
 * @param {Object}   props.help      Texte für HelpBlock (what, effect, recommended, where, undo).
 * @param {Object}   props.options   Auswahlwerte je Feld.
 * @param {string[]} props.multiline Mehrzeilige Felder.
 * @param {*}        props.children  Weitere Inhalte unter den Einstellungen.
 */
function PluginSection( { section, help, options, multiline, children } ) {
	const { config } = useApp();
	const state = useSection( section );
	if ( ! config.pluginActive ) {
		return <NeedsPlugin />;
	}
	if ( state.error ) {
		return <LoadError message={ state.error } onRetry={ state.reload } />;
	}
	if ( ! state.state ) {
		return <Loading />;
	}
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage the website', 'wir-mittendrin' ) }
				title={ state.state.meta?.label }
				description={ state.state.meta?.description }
			/>
			<HelpBlock { ...help } />
			<section className="vw-card">
				<SettingFields
					section={ section }
					names={ Object.keys( state.meta ) }
					state={ state }
					options={ options }
					multiline={ multiline }
				/>
			</section>
			<SectionActions section={ state } />
			{ children }
		</>
	);
}

function useRest( path, deps = [] ) {
	const [ data, setData ] = useState( null );
	const [ error, setError ] = useState( null );
	const load = () =>
		apiFetch( { path } )
			.then( ( d ) => {
				setData( d );
				setError( null );
			} )
			.catch( ( e ) => setError( e.message ) );
	useEffect( () => {
		load();
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, deps );
	return [ data, error, load ];
}

/**
 * Gespeicherte Einsendungen (nur Administration, entschlüsselt).
 */
function Submissions() {
	const { notify } = useApp();
	const [ page, setPage ] = useState( 1 );
	const [ data, error, reload ] = useRest(
		`${ NS }/forms/submissions?page=${ page }`,
		[ page ]
	);
	const [ open, setOpen ] = useState( null );
	const [ remove, setRemove ] = useState( null );
	if ( error ) {
		return null;
	}
	if ( ! data ) {
		return <Loading />;
	}
	const pages = Math.max( 1, Math.ceil( data.total / 20 ) );
	const del = async () => {
		try {
			await apiFetch( {
				path: `${ NS }/forms/submissions/${ remove.id }`,
				method: 'DELETE',
			} );
			notify( __( 'Message deleted.', 'wir-mittendrin' ) );
			reload();
		} catch ( e ) {
			notify( e.message, [], 'error' );
		} finally {
			setRemove( null );
		}
	};
	return (
		<section
			className="vw-card vw-card--pad"
			aria-labelledby="vw-submissions-title"
		>
			<h2 id="vw-submissions-title">
				{ __( 'Stored messages', 'wir-mittendrin' ) }
			</h2>
			{ data.total === 0 ? (
				<p className="vw-muted">
					{ __(
						'No stored messages. Messages are only stored for forms where you switched on “Also store messages on the website”; otherwise they only arrive by email.',
						'wir-mittendrin'
					) }
				</p>
			) : (
				<ul className="vw-list vw-submissions">
					{ data.items.map( ( item ) => (
						<li key={ item.id }>
							<div className="vw-submissions__head">
								<strong>{ item.formName }</strong>{ ' ' }
								<span className="vw-muted">
									{ new Date( item.date ).toLocaleString() }
								</span>
							</div>
							{ ! item.readable && (
								<p>
									{ __(
										'This message cannot be decrypted at the moment (encryption key not available).',
										'wir-mittendrin'
									) }
								</p>
							) }
							{ open === item.id && item.readable && (
								<dl className="vw-submissions__fields">
									{ item.fields.map( ( f ) => (
										<div key={ f.name }>
											<dt>{ f.label || f.name }</dt>
											<dd>
												{ Array.isArray( f.value )
													? f.value.join( ', ' )
													: f.value || '–' }
											</dd>
										</div>
									) ) }
								</dl>
							) }
							<div className="vw-actions">
								{ item.readable && (
									<Button
										variant="tertiary"
										aria-expanded={ open === item.id }
										onClick={ () =>
											setOpen(
												open === item.id
													? null
													: item.id
											)
										}
									>
										{ open === item.id
											? __( 'Hide', 'wir-mittendrin' )
											: __( 'Show', 'wir-mittendrin' ) }
									</Button>
								) }
								<Button
									variant="tertiary"
									isDestructive
									onClick={ () => setRemove( item ) }
								>
									{ __( 'Delete', 'wir-mittendrin' ) }
								</Button>
							</div>
						</li>
					) ) }
				</ul>
			) }
			{ pages > 1 && (
				<div className="vw-actions">
					<Button
						variant="secondary"
						disabled={ page <= 1 }
						onClick={ () => setPage( page - 1 ) }
					>
						{ __( 'Newer', 'wir-mittendrin' ) }
					</Button>
					<span>
						{ sprintf(
							/* translators: 1: current page, 2: number of pages. */
							__( 'Page %1$d of %2$d', 'wir-mittendrin' ),
							page,
							pages
						) }
					</span>
					<Button
						variant="secondary"
						disabled={ page >= pages }
						onClick={ () => setPage( page + 1 ) }
					>
						{ __( 'Older', 'wir-mittendrin' ) }
					</Button>
				</div>
			) }
			{ remove && (
				<ConfirmDialog
					title={ __( 'Delete this message?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Delete', 'wir-mittendrin' ) }
					onConfirm={ del }
					onCancel={ () => setRemove( null ) }
				>
					<p>
						{ __(
							'The message is deleted permanently. This cannot be undone.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
		</section>
	);
}

/**
 * Verschlüsselung gespeicherter Nachrichten (ADR-017).
 */
function Keys() {
	const { notify } = useApp();
	const [ status, error, reload ] = useRest( `${ NS }/keys` );
	const [ recovery, setRecovery ] = useState( '' );
	const [ restoreKey, setRestoreKey ] = useState( '' );
	const [ confirm, setConfirm ] = useState( null );
	if ( error || ! status ) {
		return null;
	}
	const run = async ( action, data = {} ) => {
		try {
			const result = await apiFetch( {
				path: `${ NS }/keys/${ action }`,
				method: 'POST',
				data,
			} );
			if ( result.recoveryKey ) {
				setRecovery( result.recoveryKey );
			}
			notify(
				action === 'restore'
					? __(
							'Keys restored. Stored messages can be read again.',
							'wir-mittendrin'
						)
					: __( 'Done.', 'wir-mittendrin' )
			);
			reload();
		} catch ( e ) {
			notify( e.message, [], 'error' );
		} finally {
			setConfirm( null );
		}
	};
	let state;
	if ( ! status.supported ) {
		state = __(
			'Encryption is not available on this server (PHP extension “sodium” missing). Messages are only sent by email.',
			'wir-mittendrin'
		);
	} else if ( ! status.unlocked ) {
		state = __(
			'The encryption key does not match the stored messages. Nothing has been deleted. Restore the previous key in wp-config.php or enter the recovery key below.',
			'wir-mittendrin'
		);
	} else if ( status.source === 'constant' ) {
		state = __(
			'Stored messages are encrypted. The key is stored in wp-config.php.',
			'wir-mittendrin'
		);
	} else {
		state = __(
			'Stored messages are encrypted. The key is stored in the database; it is safer in wp-config.php (ask whoever maintains your hosting).',
			'wir-mittendrin'
		);
	}
	return (
		<section
			className="vw-card vw-card--pad"
			aria-labelledby="vw-keys-title"
		>
			<h2 id="vw-keys-title">
				{ __( 'Encryption of stored messages', 'wir-mittendrin' ) }
			</h2>
			<p>{ state }</p>
			{ status.supported && status.source !== 'constant' && (
				<p className="vw-muted">
					{ __(
						"Line for wp-config.php (generate with “wp wir-mittendrin keys generate-constant” or ask your hosting provider): define( 'WIR_MITTENDRIN_ENCRYPTION_KEY', '…' );",
						'wir-mittendrin'
					) }
				</p>
			) }
			{ status.unlocked && status.initialized && (
				<div className="vw-actions">
					<Button
						variant="secondary"
						onClick={ () => setConfirm( 'recovery' ) }
					>
						{ status.recovery
							? __( 'Create new recovery key', 'wir-mittendrin' )
							: __( 'Create recovery key', 'wir-mittendrin' ) }
					</Button>
					<Button
						variant="secondary"
						onClick={ () => setConfirm( 'rotate-dek' ) }
					>
						{ __( 'Change data key', 'wir-mittendrin' ) }
					</Button>
				</div>
			) }
			{ recovery && (
				<Notice status="warning" isDismissible={ false }>
					<p>
						<strong>
							{ __(
								'Your recovery key – shown only once. Print it or keep it in a password manager:',
								'wir-mittendrin'
							) }
						</strong>
					</p>
					<p>
						<code className="vw-recovery-key">{ recovery }</code>
					</p>
				</Notice>
			) }
			{ status.supported && ! status.unlocked && (
				<div className="vw-stack">
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Recovery key', 'wir-mittendrin' ) }
						value={ restoreKey }
						onChange={ setRestoreKey }
					/>
					<Button
						variant="primary"
						disabled={ ! restoreKey }
						onClick={ () => run( 'restore', { key: restoreKey } ) }
					>
						{ __( 'Restore', 'wir-mittendrin' ) }
					</Button>
				</div>
			) }
			{ status.rotation && (
				<p className="vw-muted">
					{ sprintf(
						/* translators: %d: number of messages. */
						_n(
							'Changing the data key: %d message encrypted again so far.',
							'Changing the data key: %d messages encrypted again so far.',
							status.rotation.done,
							'wir-mittendrin'
						),
						status.rotation.done
					) }
				</p>
			) }
			{ confirm && (
				<ConfirmDialog
					title={
						confirm === 'recovery'
							? __( 'Create a recovery key?', 'wir-mittendrin' )
							: __( 'Change the data key?', 'wir-mittendrin' )
					}
					confirmLabel={ __( 'Continue', 'wir-mittendrin' ) }
					onConfirm={ () => run( confirm ) }
					onCancel={ () => setConfirm( null ) }
				>
					<p>
						{ confirm === 'recovery'
							? __(
									'A new key is shown once. An earlier recovery key stops working.',
									'wir-mittendrin'
								)
							: __(
									'All stored messages are encrypted again with a new key, in the background. Nothing is lost.',
									'wir-mittendrin'
								) }
					</p>
				</ConfirmDialog>
			) }
		</section>
	);
}

export function FormsScreen() {
	const { can } = useApp();
	return (
		<PluginSection
			section="forms"
			help={ {
				what: __(
					'Defaults for all contact and enquiry forms.',
					'wir-mittendrin'
				),
				effect: __(
					'Messages arrive by email. Storing on the website is optional per form and encrypted.',
					'wir-mittendrin'
				),
				recommended: __(
					'Enter a general address of your organisation as recipient. Only store messages if you really need them.',
					'wir-mittendrin'
				),
				where: __(
					'Recipients, texts and storage of a single form are set in the form itself (Content › Forms).',
					'wir-mittendrin'
				),
				undo: __(
					'Change the values again at any time.',
					'wir-mittendrin'
				),
			} }
			options={ {
				proof_of_work: {
					off: __( 'Off', 'wir-mittendrin' ),
					low: __( 'Low', 'wir-mittendrin' ),
					medium: __( 'Medium', 'wir-mittendrin' ),
					high: __( 'High', 'wir-mittendrin' ),
				},
			} }
		>
			{ can.manage && <Keys /> }
			{ can.manage && <Submissions /> }
		</PluginSection>
	);
}

export function DonationsScreen() {
	return (
		<PluginSection
			section="donations"
			multiline={ [ 'platforms', 'receipt_note', 'charity_note' ] }
			help={ {
				what: __(
					'Texts and links for the donation box.',
					'wir-mittendrin'
				),
				effect: __(
					'The donation box shows your bank details with a QR code for banking apps, these notes and links.',
					'wir-mittendrin'
				),
				recommended: __(
					'Enter the bank details under “Organisation details”. Payment data is never processed on your website.',
					'wir-mittendrin'
				),
				where: __(
					'In every donation box and on the donation page.',
					'wir-mittendrin'
				),
				undo: __(
					'Empty fields are simply not shown.',
					'wir-mittendrin'
				),
			} }
		/>
	);
}

const STATUS = () => ( {
	ok: __( 'OK', 'wir-mittendrin' ),
	warn: __( 'Please check', 'wir-mittendrin' ),
	info: __( 'Note', 'wir-mittendrin' ),
} );

function PrivacyChecklist() {
	const [ data ] = useRest( `${ NS }/privacy/checklist` );
	if ( ! data ) {
		return null;
	}
	const labels = STATUS();
	return (
		<section
			className="vw-card vw-card--pad"
			aria-labelledby="vw-checklist-title"
		>
			<h2 id="vw-checklist-title">
				{ __( 'Privacy checklist', 'wir-mittendrin' ) }
			</h2>
			<p className="vw-muted">
				{ __(
					'What your website loads, sends and stores – as orientation for your privacy policy. Not legal advice.',
					'wir-mittendrin'
				) }
			</p>
			<ul className="vw-checklist">
				{ data.items.map( ( item ) => (
					<li key={ item.id } className={ `is-${ item.status }` }>
						<span className="vw-checklist__status">
							{ labels[ item.status ] }
						</span>
						<span>
							<strong>{ item.title }</strong>
							<br />
							{ item.text }
						</span>
					</li>
				) ) }
			</ul>
		</section>
	);
}

export function PrivacyScreen() {
	return (
		<PluginSection
			section="privacy"
			options={ {
				embed_mode: {
					'two-click': __(
						'Two clicks (recommended)',
						'wir-mittendrin'
					),
					consent: __(
						'Cookie plugin decides (if installed)',
						'wir-mittendrin'
					),
					direct: __(
						'Load directly (not recommended)',
						'wir-mittendrin'
					),
				},
			} }
			help={ {
				what: __(
					'How videos, maps and posts from other services are shown.',
					'wir-mittendrin'
				),
				effect: __(
					'With two clicks, visitors first see a placeholder and decide themselves whether the content is loaded.',
					'wir-mittendrin'
				),
				recommended: __(
					'Keep “Two clicks” unless you use a cookie plugin such as Complianz or Real Cookie Banner.',
					'wir-mittendrin'
				),
				where: __(
					'Wherever YouTube, Vimeo, maps or posts from social networks are embedded.',
					'wir-mittendrin'
				),
				undo: __(
					'Switch back at any time; the content itself does not change.',
					'wir-mittendrin'
				),
			} }
		>
			<PrivacyChecklist />
		</PluginSection>
	);
}

export function SeoScreen() {
	const [ data ] = useRest( `${ NS }/privacy/checklist` );
	const seo = data?.integrations?.seo;
	return (
		<PluginSection
			section="seo"
			help={ {
				what: __(
					'Descriptions, preview pictures and structured data for search engines and social media.',
					'wir-mittendrin'
				),
				effect: __(
					'Search engines and social networks show your pages with a fitting text and picture.',
					'wir-mittendrin'
				),
				recommended: __(
					'Leave it on. Write a short description for important pages in the editor (panel “Search engines”).',
					'wir-mittendrin'
				),
				where: __(
					'Not visible on the page itself – in search results and when links are shared.',
					'wir-mittendrin'
				),
				undo: __( 'Switch off at any time.', 'wir-mittendrin' ),
			} }
		>
			{ seo && (
				<section className="vw-card vw-card--pad" role="status">
					<p>
						{ sprintf(
							/* translators: %s: name of the SEO plugin. */
							__(
								'%s is active and takes care of search engines. Wir-mittendrin does not add its own information, so nothing appears twice.',
								'wir-mittendrin'
							),
							seo
						) }
					</p>
				</section>
			) }
		</PluginSection>
	);
}
