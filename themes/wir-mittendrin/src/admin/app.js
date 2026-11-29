/**
 * App-Hülle der Wir-mittendrin-Verwaltung (Q4, ADR-020, ADR-027): Kopfzeile mit Logo,
 * Design-Status, Suche, Modusschalter, Vorschau und Veröffentlichen; Seitennavigation nach
 * Rechten; Hinweisbereich für WordPress und andere Plugins; Meldungen.
 */
import { Button } from '@wordpress/components';
import { useEffect, useRef, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { external, seen } from '@wordpress/icons';
import {
	ConfirmDialog,
	Notices,
	SegmentedControl,
} from '@wir-mittendrin/admin-ui';
import { api, errorText, settings } from './api';
import { useApp } from './context';
import { areaOf, go, useRoute } from './router';
import ForeignNotices from './components/foreign-notices';
import Search from './components/search';
import { NoAccess, NotFound } from './components/screen-states';
import { NAV } from './screens/index-entries';
import Cockpit from './screens/cockpit';
import { ContentHub, DesignHub, ManageHub } from './screens/hubs';
import Designs from './screens/designs';
import ColorsFonts from './screens/colors-fonts';
import HeaderSettings from './screens/header-settings';
import FooterSettings from './screens/footer-settings';
import Navigation from './screens/navigation';
import Boxes from './screens/boxes';
import Organization from './screens/organization';
import Modules from './screens/modules';
import {
	DonationsScreen,
	FormsScreen,
	PrivacyScreen,
	SeoScreen,
} from './screens/plugin-settings';
import AdminSettingsScreen from './screens/admin-settings';
import Tools from './screens/tools';
import ImportExport from './screens/import-export';
import Help from './screens/help';
import Assistant from './screens/assistant';
import QuickStart from './screens/quick-start';
import { HomePage, PageLayouts } from './screens/page-layouts';
import ToolbarScreen from './screens/toolbar';
import {
	AccessibilityScreen,
	MobileScreen,
	MotionScreen,
	PostsScreen,
	TypeLayoutScreen,
} from './screens/fine-tuning';

const SCREENS = {
	'/': Cockpit,
	'/inhalte': ContentHub,
	'/gestalten': DesignHub,
	'/gestalten/designs': Designs,
	'/gestalten/farben': ColorsFonts,
	'/gestalten/kopfbereich': HeaderSettings,
	'/gestalten/fussbereich': FooterSettings,
	'/gestalten/navigation': Navigation,
	'/gestalten/boxen': Boxes,
	'/gestalten/schrift-layout': TypeLayoutScreen,
	'/gestalten/bewegung': MotionScreen,
	'/gestalten/beitraege': PostsScreen,
	'/gestalten/mobil': MobileScreen,
	'/gestalten/barrierefreiheit': AccessibilityScreen,
	'/gestalten/werkzeugleiste': ToolbarScreen,
	'/gestalten/startseite': HomePage,
	'/gestalten/seitenlayouts': PageLayouts,
	'/verwalten': ManageHub,
	'/verwalten/vereinsdaten': Organization,
	'/verwalten/module': Modules,
	'/verwalten/formulare': FormsScreen,
	'/verwalten/spenden': DonationsScreen,
	'/verwalten/datenschutz': PrivacyScreen,
	'/verwalten/suchmaschinen': SeoScreen,
	'/verwalten/einstellungen': AdminSettingsScreen,
	'/verwalten/werkzeuge': Tools,
	'/verwalten/import-export': ImportExport,
	'/hilfe': Help,
	'/assistent': Assistant,
};

/**
 * Vollbild-Routen ohne Kopfzeile und Seitennavigation (ADR-020): Assistent und Schnellstart.
 *
 * @param {string} route Route.
 */
export const isFullscreen = ( route ) =>
	route === '/assistent' || route.startsWith( '/schnellstart' );

function Brand() {
	const { config } = useApp();
	return (
		<a className="vw-header__brand" href="#/">
			{ config.logo ? (
				<img src={ config.logo } alt="" width="36" height="36" />
			) : (
				<span className="vw-header__initial" aria-hidden="true">
					{ ( config.siteName || 'V' ).slice( 0, 1 ) }
				</span>
			) }
			<span>
				<span className="vw-header__product">
					{ __( 'Wir-mittendrin', 'wir-mittendrin' ) }
				</span>
				<span className="vw-header__org">{ config.siteName }</span>
			</span>
		</a>
	);
}

function PublishAll() {
	const { drafts, refreshDrafts, notify } = useApp();
	const [ confirm, setConfirm ] = useState( false );
	const [ busy, setBusy ] = useState( false );
	if ( ! drafts.total ) {
		return null;
	}
	const publish = async () => {
		setBusy( true );
		try {
			if ( drafts.design ) {
				await api( '/designs/draft/publish', { method: 'POST' } );
			}
			for ( const section of Object.keys( drafts.sections ) ) {
				const state = await settings( section );
				await settings( section, 'publish', { etag: state.etag } );
			}
			notify(
				__(
					'Published. The changes are now visible on your website.',
					'wir-mittendrin'
				)
			);
			// Bildschirme laden ihren Stand neu.
			window.dispatchEvent(
				new window.Event( 'wir-mittendrin:published' )
			);
		} catch ( error ) {
			notify( errorText( error ), [], 'error' );
		} finally {
			setBusy( false );
			setConfirm( false );
			refreshDrafts();
		}
	};
	return (
		<>
			<Button
				variant="primary"
				onClick={ () => setConfirm( true ) }
				isBusy={ busy }
				accessibleWhenDisabled
				disabled={ busy }
			>
				{ __( 'Publish', 'wir-mittendrin' ) }
			</Button>
			{ confirm && (
				<ConfirmDialog
					title={ __( 'Publish all changes?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Publish', 'wir-mittendrin' ) }
					onConfirm={ publish }
					onCancel={ () => setConfirm( false ) }
				>
					<p>
						{ sprintf(
							/* translators: %d: number of changes. */
							_n(
								'%d change becomes visible on your website:',
								'%d changes become visible on your website:',
								drafts.total,
								'wir-mittendrin'
							),
							drafts.total
						) }
					</p>
					<ul className="vw-list-plain">
						{ drafts.design > 0 && (
							<li>
								{ __( 'Colours and fonts', 'wir-mittendrin' ) }
							</li>
						) }
						{ drafts.sections.layout && (
							<li>
								{ __(
									'Header, footer and boxes',
									'wir-mittendrin'
								) }
							</li>
						) }
						{ drafts.sections.organization && (
							<li>
								{ __(
									'Organisation details',
									'wir-mittendrin'
								) }
							</li>
						) }
						{ drafts.sections.modules && (
							<li>{ __( 'Modules', 'wir-mittendrin' ) }</li>
						) }
						{ drafts.sections.admin && (
							<li>{ __( 'Settings', 'wir-mittendrin' ) }</li>
						) }
						{ drafts.sections.forms && (
							<li>{ __( 'Forms', 'wir-mittendrin' ) }</li>
						) }
						{ drafts.sections.donations && (
							<li>{ __( 'Donations', 'wir-mittendrin' ) }</li>
						) }
						{ drafts.sections.privacy && (
							<li>{ __( 'Privacy', 'wir-mittendrin' ) }</li>
						) }
						{ drafts.sections.toolbar && (
							<li>
								{ __(
									'Accessibility toolbar',
									'wir-mittendrin'
								) }
							</li>
						) }
						{ drafts.sections.seo && (
							<li>
								{ __( 'Search engines', 'wir-mittendrin' ) }
							</li>
						) }
					</ul>
					<p className="vw-muted">
						{ __(
							'Earlier versions remain available under “Tools”.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}

function AppHeader() {
	const { config, can, mode, setMode, modeFixed, activeDesign, drafts } =
		useApp();
	return (
		<header className="vw-header">
			<Brand />
			{ can.design && activeDesign && (
				<a className="vw-header__status" href="#/gestalten/designs">
					<span className="vw-header__status-label">
						{ __( 'Design', 'wir-mittendrin' ) }
					</span>
					<span>{ activeDesign.title }</span>
					<span
						className={
							'vwa-badge ' +
							( drafts.total
								? 'vwa-badge--local'
								: 'vwa-badge--good' )
						}
					>
						{ drafts.total
							? sprintf(
									/* translators: %d: number of unpublished changes. */
									__( 'Draft: %d', 'wir-mittendrin' ),
									drafts.total
								)
							: __( 'published', 'wir-mittendrin' ) }
					</span>
				</a>
			) }
			<Search />
			<div className="vw-header__actions">
				{ modeFixed ? (
					<span className="vw-header__mode-fixed">
						{ mode === 'expert'
							? __(
									'Expert mode (set by the administration)',
									'wir-mittendrin'
								)
							: __(
									'Beginner mode (set by the administration)',
									'wir-mittendrin'
								) }
					</span>
				) : (
					<SegmentedControl
						label={ __( 'Operating mode', 'wir-mittendrin' ) }
						options={ [
							{
								value: 'beginner',
								label: __( 'Beginner', 'wir-mittendrin' ),
							},
							{
								value: 'expert',
								label: __( 'Expert', 'wir-mittendrin' ),
							},
						] }
						value={ mode }
						onChange={ setMode }
					/>
				) }
				{ can.design && drafts.total > 0 && (
					<Button
						variant="secondary"
						icon={ seen }
						href={ config.draftPreviewUrl || config.siteUrl }
						target="_blank"
					>
						{ __( 'Preview', 'wir-mittendrin' ) }
					</Button>
				) }
				{ ( can.design || can.manage ) && <PublishAll /> }
				<Button
					variant="tertiary"
					icon={ external }
					href={ config.siteUrl }
					target="_blank"
				>
					{ __( 'View website', 'wir-mittendrin' ) }
				</Button>
			</div>
		</header>
	);
}

function SideNav( { route } ) {
	const { can, config } = useApp();
	const isCurrent = ( path ) => route === path;
	const inSection = ( path ) => path !== '/' && route.startsWith( path );
	return (
		<nav
			className="vw-nav"
			aria-label={ __( 'Wir-mittendrin', 'wir-mittendrin' ) }
		>
			<ul>
				{ NAV()
					.filter( ( item ) => can[ item.task ] )
					.map( ( item ) => (
						<li
							key={ item.path }
							className={
								inSection( item.path ) || isCurrent( item.path )
									? 'is-active'
									: ''
							}
						>
							<a
								href={ `#${ item.path }` }
								aria-current={
									isCurrent( item.path ) ? 'page' : undefined
								}
							>
								{ item.label }
							</a>
							{ item.children && inSection( item.path ) && (
								<ul>
									{ item.children
										.filter(
											( child ) =>
												! child.plugin ||
												config.pluginActive
										)
										.map( ( child ) => (
											<li key={ child.path }>
												<a
													href={ `#${ child.path }` }
													aria-current={
														isCurrent( child.path )
															? 'page'
															: undefined
													}
												>
													{ child.label }
												</a>
											</li>
										) ) }
								</ul>
							) }
						</li>
					) ) }
			</ul>
		</nav>
	);
}

/**
 * Warnung beim Verlassen eines Bildschirms mit ungespeicherten Änderungen (E05.03).
 *
 * @param {string} route Aktuelle Route.
 */
function useRouteGuard( route ) {
	const { isDirty, clearDirty } = useApp();
	const previous = useRef( route );
	const skip = useRef( false );
	const [ pendingRoute, setPendingRoute ] = useState( null );

	// Klicks auf App-Links abfangen, bevor der Bildschirm wechselt (Eingaben bleiben erhalten).
	useEffect( () => {
		const onClick = ( event ) => {
			const target =
				event.target?.nodeType === 1
					? event.target
					: event.target?.parentElement;
			const link = target?.closest( 'a[href^="#/"]' );
			if ( ! link || ! isDirty ) {
				return;
			}
			event.preventDefault();
			setPendingRoute( link.getAttribute( 'href' ).slice( 1 ) );
		};
		document.addEventListener( 'click', onClick, true );
		return () => document.removeEventListener( 'click', onClick, true );
	}, [ isDirty ] );

	// Rückfall für Zurück-Taste des Browsers: zurück zur vorherigen Route.
	useEffect( () => {
		if ( skip.current ) {
			skip.current = false;
			previous.current = route;
			return;
		}
		if ( route !== previous.current && isDirty ) {
			setPendingRoute( route );
			skip.current = true;
			go( previous.current );
			return;
		}
		previous.current = route;
	}, [ route, isDirty ] );
	const leave = () => {
		const target = pendingRoute;
		clearDirty();
		setPendingRoute( null );
		go( target );
	};
	return { pendingRoute, stay: () => setPendingRoute( null ), leave };
}

export default function App() {
	const { config, can, notices, dismiss } = useApp();
	const route = useRoute( config.area );
	const guard = useRouteGuard( route );
	const Screen =
		SCREENS[ route ] ??
		( route.startsWith( '/schnellstart' ) ? QuickStart : NotFound );
	const allowed = can[ areaOf( route ) ];

	if ( isFullscreen( route ) ) {
		return (
			<div className="vwa-app vw-app vw-app--fullscreen">
				<main id="vw-main" tabIndex="-1" className="vw-fullscreen">
					<ForeignNotices />
					{ allowed ? (
						<Screen key={ route } route={ route } />
					) : (
						<NoAccess />
					) }
				</main>
				<div className="vw-snackbars">
					<Notices notices={ notices } onRemove={ dismiss } />
				</div>
			</div>
		);
	}

	return (
		<div className="vwa-app vw-app">
			<a
				className="vw-skip"
				href="#vw-main"
				onClick={ ( e ) => {
					e.preventDefault();
					document.getElementById( 'vw-main' )?.focus();
				} }
			>
				{ __( 'Skip to content', 'wir-mittendrin' ) }
			</a>
			<AppHeader />
			<div className="vw-layout">
				<SideNav route={ route } />
				<main id="vw-main" tabIndex="-1" className="vw-main">
					<ForeignNotices />
					{ allowed ? <Screen key={ route } /> : <NoAccess /> }
				</main>
			</div>
			<div className="vw-snackbars">
				<Notices notices={ notices } onRemove={ dismiss } />
			</div>
			{ guard.pendingRoute && (
				<ConfirmDialog
					title={ __( 'Leave without saving?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Leave page', 'wir-mittendrin' ) }
					cancelLabel={ __( 'Stay here', 'wir-mittendrin' ) }
					isDestructive
					onConfirm={ guard.leave }
					onCancel={ guard.stay }
				>
					<p>
						{ __(
							'Your last changes have not been saved as a draft yet. If you leave now, they will be lost.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
		</div>
	);
}
