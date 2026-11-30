/**
 * Werkzeuge: Sicherungen der Designs (vor jedem Zurücksetzen) und der Einstellungen (vor jedem
 * Veröffentlichen) wiederherstellen (A35.05–07). Einstellungs-Sicherungen landen im Entwurf und
 * werden erst mit „Veröffentlichen“ wirksam; Design-Sicherungen wirken sofort und sind selbst
 * wieder gesichert.
 */
import { Button, CheckboxControl } from '@wordpress/components';
import { useCallback, useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import {
	ConfirmDialog,
	EmptyState,
	HelpBlock,
	PageHeader,
} from '@wir-mittendrin/admin-ui';
import { api, errorText, settings } from '../api';
import { useApp } from '../context';
import { formatTime } from '../hooks/use-section';
import { routeForSetting } from './index-entries';
import { Loading } from '../components/screen-states';
import DemoRemoval from '../components/demo-removal';

const SECTIONS = () => [
	{
		id: 'layout',
		label: __( 'Header, footer and boxes', 'wir-mittendrin' ),
		task: 'design',
	},
	{
		id: 'organization',
		label: __( 'Organisation details', 'wir-mittendrin' ),
		task: 'manage',
	},
	{ id: 'admin', label: __( 'Settings', 'wir-mittendrin' ), task: 'manage' },
	{
		id: 'effects',
		label: __( 'Animations and effects', 'wir-mittendrin' ),
		task: 'design',
	},
	{
		id: 'toolbar',
		label: __( 'Accessibility toolbar', 'wir-mittendrin' ),
		task: 'design',
	},
	{
		id: 'slider',
		label: __( 'Sliders', 'wir-mittendrin' ),
		task: 'design',
		plugin: true,
	},
	{
		id: 'modules',
		label: __( 'Modules', 'wir-mittendrin' ),
		task: 'manage',
		plugin: true,
	},
	{
		id: 'forms',
		label: __( 'Forms', 'wir-mittendrin' ),
		task: 'manage',
		plugin: true,
	},
	{
		id: 'donations',
		label: __( 'Donations', 'wir-mittendrin' ),
		task: 'manage',
		plugin: true,
	},
	{
		id: 'privacy',
		label: __( 'Privacy', 'wir-mittendrin' ),
		task: 'manage',
		plugin: true,
	},
	{
		id: 'seo',
		label: __( 'Search engines', 'wir-mittendrin' ),
		task: 'manage',
		plugin: true,
	},
];

function DesignBackups() {
	const { notify } = useApp();
	const [ items, setItems ] = useState( null );
	const [ confirm, setConfirm ] = useState( null );
	const load = useCallback(
		() =>
			api( '/designs/backups' )
				.then( setItems )
				.catch( () => setItems( [] ) ),
		[]
	);
	useEffect( () => {
		load();
	}, [ load ] );
	if ( ! items ) {
		return <Loading />;
	}
	if ( ! items.length ) {
		return (
			<p className="vw-muted">
				{ __(
					'No design backups yet. A backup is created automatically before a design is reset or imported.',
					'wir-mittendrin'
				) }
			</p>
		);
	}
	const reason = ( r ) =>
		( {
			restore: __( 'before restoring', 'wir-mittendrin' ),
			import: __( 'before an import', 'wir-mittendrin' ),
			demo: __( 'before importing demo content', 'wir-mittendrin' ),
		} )[ r ] ?? __( 'before resetting', 'wir-mittendrin' );
	return (
		<>
			<ul className="vw-list">
				{ items.map( ( item ) => (
					<li key={ item.id }>
						<span>
							<strong>{ item.designTitle }</strong>{ ' ' }
							<span className="vw-muted">
								{ formatTime( item.created ) } ·{ ' ' }
								{ reason( item.reason ) }
								{ item.user ? ` · ${ item.user }` : '' }
							</span>
						</span>
						<Button
							variant="link"
							onClick={ () => setConfirm( item ) }
						>
							{ __( 'Restore', 'wir-mittendrin' ) }
						</Button>
					</li>
				) ) }
			</ul>
			{ confirm && (
				<ConfirmDialog
					title={ sprintf(
						/* translators: %s: design name. */
						__( 'Restore the backup of “%s”?', 'wir-mittendrin' ),
						confirm.designTitle
					) }
					confirmLabel={ __( 'Restore', 'wir-mittendrin' ) }
					onConfirm={ async () => {
						const item = confirm;
						setConfirm( null );
						try {
							await api(
								`/designs/backups/${ item.id }/restore`,
								{ method: 'POST' }
							);
							notify(
								__(
									'The backup was restored. The previous state was backed up as well.',
									'wir-mittendrin'
								)
							);
							load();
						} catch ( e ) {
							notify( errorText( e ), [], 'error' );
						}
					} }
					onCancel={ () => setConfirm( null ) }
				>
					<p>
						{ __(
							'Colours, fonts, header and footer of this design go back to the state of the backup. Content stays unchanged. The current state is backed up first.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}

/**
 * Demo-Webseiten (A37, ADR-021): je Design ein Beispielverein mit allen Seitentypen.
 */
function DemoWebsites() {
	const { notify } = useApp();
	const [ data, setData ] = useState( null );
	const [ confirm, setConfirm ] = useState( null );
	const [ switchDesign, setSwitchDesign ] = useState( true );
	const [ busy, setBusy ] = useState( false );
	const load = useCallback(
		() =>
			api( '/demo' )
				.then( setData )
				.catch( () => setData( { sets: [] } ) ),
		[]
	);
	useEffect( () => {
		load();
	}, [ load ] );
	if ( ! data ) {
		return <Loading />;
	}
	if ( ! data.sets.length ) {
		return (
			<p className="vw-muted">
				{ __( 'No demo websites are available.', 'wir-mittendrin' ) }
			</p>
		);
	}
	const run = async () => {
		const set = confirm;
		setConfirm( null );
		setBusy( true );
		try {
			const result = await api( `/demo/${ set.id }`, {
				method: 'POST',
				data: { design: switchDesign },
			} );
			notify(
				sprintf(
					/* translators: %d: number of pages. */
					__(
						'Demo website created with %d pages. Look at it on the website.',
						'wir-mittendrin'
					),
					result.pages
				)
			);
			await load();
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
		setBusy( false );
	};
	return (
		<>
			<ul className="vw-list vw-demo-list">
				{ data.sets.map( ( set ) => (
					<li key={ set.id }>
						<span>
							<strong>{ set.title }</strong>
							{ set.club && (
								<span className="vw-muted">
									{ ' ' }
									· { set.club }
								</span>
							) }
							{ set.description && (
								<span className="vw-muted vw-block">
									{ set.description }
								</span>
							) }
							{ set.installed && (
								<span className="vw-muted vw-block">
									{ sprintf(
										/* translators: 1: number of entries, 2: changed entries. */
										__(
											'Imported: %1$d entries, %2$d of them changed by you.',
											'wir-mittendrin'
										),
										set.count,
										set.changed
									) }
								</span>
							) }
						</span>
						{ set.installed ? (
							<DemoRemoval
								set={ set.id }
								label={ __( 'Remove…', 'wir-mittendrin' ) }
								onDone={ load }
							/>
						) : (
							<Button
								variant="secondary"
								disabled={ busy }
								isBusy={ busy }
								onClick={ () => {
									setSwitchDesign(
										set.design !== data.design
									);
									setConfirm( set );
								} }
							>
								{ __( 'Import…', 'wir-mittendrin' ) }
							</Button>
						) }
					</li>
				) ) }
			</ul>
			{ confirm && (
				<ConfirmDialog
					title={ sprintf(
						/* translators: %s: name of the demo website. */
						__( 'Import the demo website “%s”?', 'wir-mittendrin' ),
						confirm.title
					) }
					confirmLabel={ __( 'Import', 'wir-mittendrin' ) }
					onConfirm={ run }
					onCancel={ () => setConfirm( null ) }
				>
					<p>
						{ __(
							'Pages, posts, projects, events, people, partners and pictures of a sample club are added. Nothing you have made is overwritten: pages with an address that already exists are skipped, and only empty organisation details are filled.',
							'wir-mittendrin'
						) }
					</p>
					<p>
						{ __(
							'Everything is marked as demo content and can be removed again here. Content you change is kept.',
							'wir-mittendrin'
						) }
					</p>
					{ confirm.design && confirm.design !== data.design && (
						<CheckboxControl
							__nextHasNoMarginBottom
							label={ __(
								'Switch to the matching design (your current design is saved and comes back when you remove the demo)',
								'wir-mittendrin'
							) }
							checked={ switchDesign }
							onChange={ setSwitchDesign }
						/>
					) }
				</ConfirmDialog>
			) }
		</>
	);
}

function SettingsBackups( { section } ) {
	const { notify, refreshDrafts } = useApp();
	const [ items, setItems ] = useState( null );
	useEffect( () => {
		settings( section.id, 'backups' )
			.then( setItems )
			.catch( () => setItems( [] ) );
	}, [ section.id ] );
	if ( ! items ) {
		return <Loading />;
	}
	if ( ! items.length ) {
		return (
			<p className="vw-muted">
				{ __( 'No backups yet.', 'wir-mittendrin' ) }
			</p>
		);
	}
	const restore = async ( item ) => {
		try {
			const state = await settings( section.id );
			await settings( section.id, 'restore', {
				data: { index: item.index },
				etag: state.etag,
			} );
			refreshDrafts();
			const route =
				routeForSetting( section.id, '*' ) ??
				routeForSetting(
					section.id,
					Object.keys( state.settings )[ 0 ]
				);
			notify(
				__(
					'The backup was loaded as a draft. Check it and publish it to make it visible.',
					'wir-mittendrin'
				),
				route
					? [
							{
								label: __( 'Open page', 'wir-mittendrin' ),
								onClick: () => ( window.location.hash = route ),
							},
						]
					: []
			);
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
	};
	return (
		<ul className="vw-list">
			{ items.slice( 0, 5 ).map( ( item ) => (
				<li key={ item.index }>
					<span>
						{ formatTime( item.modified ) }
						{ item.modifiedBy && (
							<span className="vw-muted">
								{ ' ' }
								· { item.modifiedBy }
							</span>
						) }
					</span>
					<Button variant="link" onClick={ () => restore( item ) }>
						{ __( 'Load as draft', 'wir-mittendrin' ) }
					</Button>
				</li>
			) ) }
		</ul>
	);
}

export default function Tools() {
	const { can, config } = useApp();
	const sections = SECTIONS().filter(
		( s ) => can[ s.task ] && ( ! s.plugin || config.pluginActive )
	);
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage the website', 'wir-mittendrin' ) }
				title={ __( 'Tools', 'wir-mittendrin' ) }
				description={ __(
					'Backups and earlier versions of your settings.',
					'wir-mittendrin'
				) }
			/>
			<HelpBlock
				what={ __(
					'Return to an earlier state of your design or settings.',
					'wir-mittendrin'
				) }
				effect={ __(
					'Only the chosen area goes back. Content such as pages and images is never affected.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'Use the newest backup that still looked right.',
					'wir-mittendrin'
				) }
				where={ __(
					'Depending on the area: header, footer, colours or organisation details.',
					'wir-mittendrin'
				) }
				undo={ __(
					'Before restoring, the current state is backed up as well.',
					'wir-mittendrin'
				) }
			/>
			{ can.design && (
				<section
					className="vw-card"
					aria-labelledby="vw-design-backups"
				>
					<h2 id="vw-design-backups" className="vw-card__title">
						{ __( 'Design backups', 'wir-mittendrin' ) }
					</h2>
					<DesignBackups />
				</section>
			) }
			{ config.pluginActive && can.manage && (
				<section className="vw-card" aria-labelledby="vw-demo-sites">
					<h2 id="vw-demo-sites" className="vw-card__title">
						{ __( 'Demo websites', 'wir-mittendrin' ) }
					</h2>
					<p className="vw-muted">
						{ __(
							'A complete sample club for each design – to try things out, for training and to compare the designs.',
							'wir-mittendrin'
						) }
					</p>
					<DemoWebsites />
				</section>
			) }
			{ sections.map( ( section ) => (
				<section
					key={ section.id }
					className="vw-card"
					aria-labelledby={ `vw-backups-${ section.id }` }
				>
					<h2
						id={ `vw-backups-${ section.id }` }
						className="vw-card__title"
					>
						{ section.label }
					</h2>
					<SettingsBackups section={ section } />
				</section>
			) ) }
			{ ! can.design && ! sections.length && (
				<EmptyState
					title={ __( 'Nothing to restore', 'wir-mittendrin' ) }
				>
					{ __(
						'There are no backups you may restore.',
						'wir-mittendrin'
					) }
				</EmptyState>
			) }
			<p className="vw-note">
				{ __(
					'Earlier versions of pages and posts are restored in the editor: open the page and choose “Revisions” in the sidebar.',
					'wir-mittendrin'
				) }
			</p>
		</>
	);
}
