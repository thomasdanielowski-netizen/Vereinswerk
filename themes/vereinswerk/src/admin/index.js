/**
 * Vereinswerk-Verwaltung – App-Hülle (Phase 2: Gerüst; Gestaltung nach UX-Entwürfen in Phase 4a).
 */
import apiFetch from '@wordpress/api-fetch';
import { Card, CardBody, SearchControl } from '@wordpress/components';
import domReady from '@wordpress/dom-ready';
import { createRoot, useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import Designs from './designs';
import SettingsForm from './settings-form';
import './admin.scss';

const config = window.vereinswerkAdmin || {
	area: 'overview',
	areas: [],
	sections: [],
	can: {},
};

function Placeholder( { children } ) {
	return (
		<p className="vw-admin__placeholder">
			{ children ||
				__( 'This area is being built (Phase 4).', 'vereinswerk' ) }
		</p>
	);
}

function Overview() {
	const tiles = config.areas.filter( ( a ) =>
		[ 'content', 'design', 'manage' ].includes( a.id )
	);
	return (
		<>
			<p>
				{ __(
					'Welcome! Choose what you would like to do.',
					'vereinswerk'
				) }
			</p>
			<div className="vw-admin__tiles">
				{ tiles.map( ( area ) => (
					<a
						key={ area.id }
						className="vw-admin__tile"
						href={ area.url }
					>
						<strong>{ area.label }</strong>
					</a>
				) ) }
			</div>
			{ ! config.pluginActive && (
				<p className="vw-admin__hint">
					{ __(
						'Tip: The free companion plugin “Vereinswerk Core” adds projects, events, team, partners and forms.',
						'vereinswerk'
					) }
				</p>
			) }
		</>
	);
}

function Content() {
	const links = [
		{ label: __( 'Pages', 'vereinswerk' ), url: 'edit.php?post_type=page' },
		{ label: __( 'Posts', 'vereinswerk' ), url: 'edit.php' },
		{ label: __( 'Pictures and files', 'vereinswerk' ), url: 'upload.php' },
	];
	return (
		<>
			<ul className="vw-admin__links">
				{ links.map( ( l ) => (
					<li key={ l.url }>
						<a href={ l.url }>{ l.label }</a>
					</li>
				) ) }
			</ul>
			<Placeholder>
				{ __(
					'Projects, events, team and partners follow with Vereinswerk Core (Phase 6).',
					'vereinswerk'
				) }
			</Placeholder>
		</>
	);
}

function Manage() {
	const pluginSections = config.sections.filter(
		( s ) => s.area === 'manage' && s.settings
	);
	return (
		<>
			<h2>{ __( 'Organisation details', 'vereinswerk' ) }</h2>
			<SettingsForm section="organization" />
			{ pluginSections.map( ( s ) => (
				<section key={ s.id }>
					<h2>{ s.label }</h2>
					<SettingsForm section={ s.settings } />
				</section>
			) ) }
		</>
	);
}

function Help() {
	const [ index, setIndex ] = useState( [] );
	const [ term, setTerm ] = useState( '' );
	useEffect( () => {
		apiFetch( { path: '/vereinswerk/v1/settings-index' } ).then( setIndex );
	}, [] );
	const q = term.trim().toLowerCase();
	const hits = q
		? index.filter( ( e ) =>
				[ e.label, e.help, e.sectionLabel, ...( e.keywords || [] ) ]
					.join( ' ' )
					.toLowerCase()
					.includes( q )
			)
		: [];
	return (
		<>
			<SearchControl
				__nextHasNoMarginBottom
				label={ __( 'Search settings', 'vereinswerk' ) }
				value={ term }
				onChange={ setTerm }
			/>
			<ul className="vw-admin__search-results" aria-live="polite">
				{ hits.map( ( e ) => (
					<li key={ `${ e.section }.${ e.key }` }>
						<strong>{ e.label }</strong> – { e.sectionLabel }
						{ e.help && <div>{ e.help }</div> }
					</li>
				) ) }
			</ul>
			<Placeholder>
				{ __(
					'The full manual follows in later phases.',
					'vereinswerk'
				) }
			</Placeholder>
		</>
	);
}

const VIEWS = {
	overview: Overview,
	content: Content,
	design: Designs,
	manage: Manage,
	help: Help,
};

function App() {
	const View = VIEWS[ config.area ] || Overview;
	const current = config.areas.find( ( a ) => a.id === config.area );
	return (
		<div className="vw-admin">
			<header className="vw-admin__header">
				<h1>{ __( 'Vereinswerk', 'vereinswerk' ) }</h1>
				<nav aria-label={ __( 'Vereinswerk areas', 'vereinswerk' ) }>
					<ul>
						{ config.areas.map( ( a ) => (
							<li key={ a.id }>
								<a
									href={ a.url }
									aria-current={
										a.id === config.area
											? 'page'
											: undefined
									}
								>
									{ a.label }
								</a>
							</li>
						) ) }
					</ul>
				</nav>
			</header>
			<Card>
				<CardBody>
					<h2 className="vw-admin__title">{ current?.label }</h2>
					<View />
				</CardBody>
			</Card>
		</div>
	);
}

domReady( () => {
	const root = document.getElementById( 'vereinswerk-admin' );
	if ( root ) {
		createRoot( root ).render( <App /> );
	}
} );
