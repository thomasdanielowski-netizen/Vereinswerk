/**
 * App-Hülle der Wir-mittendrin-Verwaltung (Entwurf Phase 4a, Q4).
 */
import { Button, SearchControl } from '@wordpress/components';
import { useMemo, useState } from '@wordpress/element';
import { external, seen } from '@wordpress/icons';
import {
	Notices,
	SegmentedControl,
	searchSettings,
} from '@wir-mittendrin/admin-ui';
import { DESIGNS, ORG, SEARCH_INDEX } from './data';
import { go, useRoute, useStore } from './store';
import Cockpit from './screens/cockpit';
import Assistant from './screens/assistant';
import Designs from './screens/designs';
import ColorsFonts from './screens/colors-fonts';
import HeaderSettings from './screens/header-settings';
import Boxes from './screens/boxes';
import Navigation from './screens/navigation';
import PageStructure from './screens/page-structure';
import TemplateLibrary from './screens/template-library';
import Slideshow from './screens/slideshow';
import Help from './screens/help';
import ToolbarSettings from './screens/toolbar';
import { ContentHub, DesignHub, ManageHub } from './screens/hubs';

const NAV = [
	{ path: '/', label: 'Übersicht', roles: [ 'admin', 'redaktion' ] },
	{
		path: '/inhalte',
		label: 'Inhalte pflegen',
		roles: [ 'admin', 'redaktion' ],
	},
	{
		path: '/gestalten',
		label: 'Webseite gestalten',
		roles: [ 'admin' ],
		children: [
			{ path: '/gestalten/designs', label: 'Designs' },
			{ path: '/gestalten/farben', label: 'Farben und Schriften' },
			{ path: '/gestalten/kopfbereich', label: 'Kopfbereich' },
			{ path: '/gestalten/navigation', label: 'Navigation' },
			{ path: '/gestalten/boxen', label: 'Boxen und Abschnitte' },
			{
				path: '/gestalten/werkzeugleiste',
				label: 'Barrierefreiheits-Werkzeugleiste',
			},
		],
	},
	{ path: '/verwalten', label: 'Webseite verwalten', roles: [ 'admin' ] },
	{ path: '/hilfe', label: 'Hilfe', roles: [ 'admin', 'redaktion' ] },
];

const SCREENS = {
	'/': Cockpit,
	'/assistent': Assistant,
	'/inhalte': ContentHub,
	'/gestalten': DesignHub,
	'/gestalten/designs': Designs,
	'/gestalten/farben': ColorsFonts,
	'/gestalten/kopfbereich': HeaderSettings,
	'/gestalten/navigation': Navigation,
	'/gestalten/boxen': Boxes,
	'/gestalten/werkzeugleiste': ToolbarSettings,
	'/verwalten': ManageHub,
	'/hilfe': Help,
	'/editor/seitenaufbau': PageStructure,
	'/editor/vorlagen': TemplateLibrary,
	'/editor/slideshow': Slideshow,
};

function PrototypeBar() {
	const { role, setRole } = useStore();
	return (
		<div className="vw-proto-bar">
			<p className="vw-proto-bar__text">
				<strong>Entwurf Phase 4a</strong> · Beispieldaten, es wird
				nichts gespeichert.
			</p>
			<SegmentedControl
				label="Ansehen als"
				options={ [
					{ value: 'admin', label: 'Administratorin' },
					{ value: 'redaktion', label: 'Redaktion' },
				] }
				value={ role }
				onChange={ ( next ) => {
					setRole( next );
					go( '/' );
				} }
			/>
		</div>
	);
}

function WpAdminBar() {
	return (
		<div
			className="vw-wpbar"
			aria-label="WordPress-Werkzeugleiste (nachgebildet)"
			role="navigation"
		>
			<span className="vw-wpbar__logo" aria-hidden="true">
				W
			</span>
			<a href="#/">{ ORG.short }</a>
			<span className="vw-wpbar__spacer" />
			<span>Hallo, { ORG.user }</span>
		</div>
	);
}

function Search() {
	const [ query, setQuery ] = useState( '' );
	const hits = useMemo(
		() => searchSettings( SEARCH_INDEX, query ).slice( 0, 6 ),
		[ query ]
	);
	return (
		<div className="vw-search">
			<SearchControl
				__nextHasNoMarginBottom
				label="Einstellung suchen"
				placeholder="Suchen, z. B. „Logo größer“"
				value={ query }
				onChange={ setQuery }
			/>
			{ query && (
				<div
					className="vw-search__results"
					role="region"
					aria-label="Suchergebnisse"
					aria-live="polite"
				>
					{ hits.length ? (
						<ul>
							{ hits.map( ( hit ) => (
								<li key={ hit.id }>
									<a
										href={ `#${ hit.route }` }
										onClick={ () => setQuery( '' ) }
									>
										<strong>{ hit.label }</strong>
										<span>{ hit.area }</span>
									</a>
								</li>
							) ) }
						</ul>
					) : (
						<p>
							Nichts gefunden. Versuche ein anderes Wort oder
							öffne die Hilfe.
						</p>
					) }
				</div>
			) }
		</div>
	);
}

function AppHeader() {
	const {
		mode,
		setMode,
		activeDesign,
		draftCount,
		isAdmin,
		notify,
		setDraftCount,
	} = useStore();
	const design = DESIGNS.find( ( d ) => d.slug === activeDesign );
	return (
		<header className="vw-header">
			<a className="vw-header__brand" href="#/">
				<img src={ ORG.logo } alt="" width="36" height="36" />
				<span>
					<span className="vw-header__product">Wir-mittendrin</span>
					<span className="vw-header__org">{ ORG.short }</span>
				</span>
			</a>
			{ isAdmin && (
				<a className="vw-header__status" href="#/gestalten/designs">
					<span className="vw-header__status-label">Design</span>
					<span>{ design.title }</span>
					<span
						className={
							'vwa-badge ' +
							( draftCount
								? 'vwa-badge--local'
								: 'vwa-badge--good' )
						}
					>
						{ draftCount
							? `Entwurf: ${ draftCount }`
							: 'veröffentlicht' }
					</span>
				</a>
			) }
			<Search />
			<div className="vw-header__actions">
				<SegmentedControl
					label="Bedienmodus"
					options={ [
						{ value: 'einsteiger', label: 'Einsteiger' },
						{ value: 'experte', label: 'Experte' },
					] }
					value={ mode }
					onChange={ ( next ) => {
						setMode( next );
						notify(
							next === 'experte'
								? 'Expertenmodus: Du siehst jetzt alle Einstellungen. Deine Werte bleiben unverändert.'
								: 'Einsteigermodus: Du siehst nur das Wichtigste. Deine Werte bleiben unverändert.'
						);
					} }
				/>
				<Button
					variant="secondary"
					icon={ seen }
					onClick={ () =>
						notify(
							'Die Vorschau öffnet sich in einem neuen Tab (im Entwurf nicht ausgeführt).'
						)
					}
				>
					Vorschau
				</Button>
				{ isAdmin && draftCount > 0 && (
					<Button
						variant="primary"
						onClick={ () => {
							setDraftCount( 0 );
							notify(
								'Veröffentlicht. Die Änderungen sind jetzt auf der Webseite sichtbar.'
							);
						} }
					>
						Veröffentlichen
					</Button>
				) }
				<Button
					variant="tertiary"
					icon={ external }
					href="#/"
					onClick={ ( e ) => e.preventDefault() }
					aria-label="Zur Webseite (im Entwurf ohne Funktion)"
				>
					Zur Webseite
				</Button>
			</div>
		</header>
	);
}

function SideNav( { route } ) {
	const { role } = useStore();
	const isCurrent = ( path ) => route === path;
	const inSection = ( path ) => path !== '/' && route.startsWith( path );
	return (
		<nav className="vw-nav" aria-label="Wir-mittendrin">
			<ul>
				{ NAV.filter( ( item ) => item.roles.includes( role ) ).map(
					( item ) => (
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
									{ item.children.map( ( child ) => (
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
					)
				) }
			</ul>
			<div className="vw-nav__foot">
				<a href="#/assistent">Einrichtungsassistent</a>
			</div>
		</nav>
	);
}

export default function App() {
	const route = useRoute();
	const { notices, dismiss, role } = useStore();
	const adminOnly =
		route.startsWith( '/gestalten' ) ||
		route.startsWith( '/verwalten' ) ||
		route === '/assistent';
	const Screen =
		adminOnly && role !== 'admin' ? NoAccess : SCREENS[ route ] || NotFound;
	const fullscreen = route.startsWith( '/editor' ) || route === '/assistent';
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
				Zum Inhalt springen
			</a>
			<PrototypeBar />
			<WpAdminBar />
			{ fullscreen ? (
				<main id="vw-main" tabIndex="-1" className="vw-fullscreen">
					<Screen />
				</main>
			) : (
				<>
					<AppHeader />
					<div className="vw-layout">
						<SideNav route={ route } />
						<main id="vw-main" tabIndex="-1" className="vw-main">
							<Screen />
						</main>
					</div>
				</>
			) }
			<div className="vw-snackbars">
				<Notices notices={ notices } onRemove={ dismiss } />
			</div>
		</div>
	);
}

function NoAccess() {
	return (
		<div className="vw-card vw-card--pad">
			<h1>
				Dieser Bereich ist für Administratorinnen und Administratoren
			</h1>
			<p>
				Als Redaktion pflegst du Inhalte. Gestaltung und Verwaltung
				übernimmt die Administration deines Vereins.
			</p>
			<Button variant="primary" href="#/">
				Zur Übersicht
			</Button>
		</div>
	);
}

function NotFound() {
	return (
		<div className="vw-card vw-card--pad">
			<h1>Diese Seite gibt es im Entwurf nicht</h1>
			<Button variant="primary" href="#/">
				Zur Übersicht
			</Button>
		</div>
	);
}
