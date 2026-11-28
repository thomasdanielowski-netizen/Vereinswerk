/**
 * Hilfe (A39): durchsuchbare Anleitungen zu den häufigsten Aufgaben, Erklärung der Modi und
 * des Designwechsels. Jede Einstellungsseite hat zusätzlich „Hilfe zu dieser Seite“ mit den
 * fünf Fragen. Einstieg in den Einrichtungsassistenten (A07.02) und den Schnellstart.
 */
import { Button, SearchControl } from '@wordpress/components';
import { useMemo, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { PageHeader } from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';

const ARTICLES = () => [
	{
		id: 'logo',
		task: 'design',
		topic: __( 'Design', 'wir-mittendrin' ),
		title: __( 'Change the logo', 'wir-mittendrin' ),
		steps: [
			__( 'Open “Design the website” › “Header”.', 'wir-mittendrin' ),
			__(
				'Choose “Replace image” and pick or upload the new file.',
				'wir-mittendrin'
			),
			__(
				'Choose a logo size if needed and check the preview.',
				'wir-mittendrin'
			),
			__( 'Click “Publish”.', 'wir-mittendrin' ),
		],
		route: '/gestalten/kopfbereich',
	},
	{
		id: 'design',
		task: 'design',
		topic: __( 'Design', 'wir-mittendrin' ),
		title: __(
			'Switch the design without losing content',
			'wir-mittendrin'
		),
		steps: [
			__( 'Open “Design the website” › “Designs”.', 'wir-mittendrin' ),
			__(
				'Look at the design in the preview – with your own content.',
				'wir-mittendrin'
			),
			__( 'Click “Use” and confirm the overview.', 'wir-mittendrin' ),
			__(
				'Don’t like it? Choose “Undo” right afterwards.',
				'wir-mittendrin'
			),
			__(
				'Note: the designs are only switched here, not under “Browse styles” in the Site Editor.',
				'wir-mittendrin'
			),
		],
		route: '/gestalten/designs',
	},
	{
		id: 'colours',
		task: 'design',
		topic: __( 'Design', 'wir-mittendrin' ),
		title: __( 'Change colours safely', 'wir-mittendrin' ),
		steps: [
			__(
				'Open “Design the website” › “Colours and fonts”.',
				'wir-mittendrin'
			),
			__(
				'Choose a colour set. The sets are checked for good readability.',
				'wir-mittendrin'
			),
			__(
				'Your choice is saved as a draft. Look at it with “Preview”.',
				'wir-mittendrin'
			),
			__(
				'Click “Publish” – or “Discard changes” if you prefer the old colours.',
				'wir-mittendrin'
			),
		],
		route: '/gestalten/farben',
	},
	{
		id: 'menu',
		task: 'design',
		topic: __( 'Design', 'wir-mittendrin' ),
		title: __( 'Change the menu', 'wir-mittendrin' ),
		steps: [
			__( 'Open “Design the website” › “Navigation”.', 'wir-mittendrin' ),
			__(
				'Add pages, change the order with the arrows or move an item into a submenu.',
				'wir-mittendrin'
			),
			__(
				'Click “Save menu”. Right afterwards you can still choose “Undo”.',
				'wir-mittendrin'
			),
		],
		route: '/gestalten/navigation',
	},
	{
		id: 'restore',
		task: 'overview',
		topic: __( 'Safety', 'wir-mittendrin' ),
		title: __( 'Restore an earlier version', 'wir-mittendrin' ),
		steps: [
			__(
				'Pages and posts: in the editor open “Revisions” in the sidebar.',
				'wir-mittendrin'
			),
			__(
				'Colours and fonts: “Design versions” › “Restore”.',
				'wir-mittendrin'
			),
			__(
				'Header, footer and organisation details: “Manage the website” › “Tools”. The backup is loaded as a draft; only “Publish” applies it.',
				'wir-mittendrin'
			),
		],
		route: '/verwalten/werkzeuge',
	},
	{
		id: 'drafts',
		task: 'overview',
		topic: __( 'Safety', 'wir-mittendrin' ),
		title: __( 'Draft, preview and publish', 'wir-mittendrin' ),
		steps: [
			__(
				'Every change in “Design the website” and “Manage the website” is saved as a draft automatically after two seconds.',
				'wir-mittendrin'
			),
			__(
				'Nobody else sees the draft. The bar at the top shows how many changes are unpublished.',
				'wir-mittendrin'
			),
			__(
				'“Preview” shows your website with the draft, without changing anything.',
				'wir-mittendrin'
			),
			__(
				'Only “Publish” makes the changes visible. Nothing is ever published automatically.',
				'wir-mittendrin'
			),
		],
		route: '/',
	},
];

export default function Help() {
	const { can, isExpert } = useApp();
	const [ query, setQuery ] = useState( '' );
	const articles = useMemo(
		() => ARTICLES().filter( ( a ) => can[ a.task ] ),
		[ can ]
	);
	const [ open, setOpen ] = useState( articles[ 0 ]?.id );
	const list = articles.filter(
		( a ) =>
			! query ||
			( a.title + ' ' + a.steps.join( ' ' ) )
				.toLowerCase()
				.includes( query.toLowerCase() )
	);
	const article = list.find( ( a ) => a.id === open ) ?? list[ 0 ];
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Help', 'wir-mittendrin' ) }
				title={ __( 'How can we help?', 'wir-mittendrin' ) }
				description={ __(
					'Short instructions for the most common tasks. Every settings page also has “Help for this page”.',
					'wir-mittendrin'
				) }
			/>
			<div className="vw-quick">
				{ can.manage && (
					<Button variant="secondary" href="#/assistent">
						{ __(
							'Run the setup assistant again',
							'wir-mittendrin'
						) }
					</Button>
				) }
				{ can.content && (
					<Button variant="secondary" href="#/schnellstart">
						{ __( 'Quick start', 'wir-mittendrin' ) }
					</Button>
				) }
			</div>
			<SearchControl
				__nextHasNoMarginBottom
				label={ __( 'Search the help', 'wir-mittendrin' ) }
				value={ query }
				onChange={ setQuery }
			/>
			<div className="vw-help-layout">
				<ul
					className="vw-help-list"
					aria-label={ __( 'Instructions', 'wir-mittendrin' ) }
				>
					{ list.map( ( a ) => (
						<li key={ a.id }>
							<button
								type="button"
								className={
									article?.id === a.id ? 'is-open' : ''
								}
								aria-expanded={ article?.id === a.id }
								onClick={ () => setOpen( a.id ) }
							>
								<span className="vw-muted">{ a.topic }</span>
								<strong>{ a.title }</strong>
							</button>
						</li>
					) ) }
					{ ! list.length && (
						<li className="vw-muted">
							{ __( 'No instructions found.', 'wir-mittendrin' ) }
						</li>
					) }
				</ul>
				{ article && (
					<article
						className="vw-card vw-card--pad"
						aria-labelledby="vw-article"
					>
						<h2 id="vw-article">{ article.title }</h2>
						<ol className="vw-steps">
							{ article.steps.map( ( s ) => (
								<li key={ s }>{ s }</li>
							) ) }
						</ol>
						<Button
							variant="primary"
							href={ `#${ article.route }` }
						>
							{ __( 'Go there', 'wir-mittendrin' ) }
						</Button>
					</article>
				) }
			</div>
			<section
				id="vw-help-mode"
				className="vw-card vw-card--pad"
				aria-labelledby="vw-modes"
			>
				<h2 id="vw-modes">
					{ __( 'Beginner and expert mode', 'wir-mittendrin' ) }
				</h2>
				<p>
					{ __(
						'In beginner mode you only see the most important settings, each with a recommended default. Expert mode shows all options, for example single colours and additional links.',
						'wir-mittendrin'
					) }
				</p>
				<p>
					{ isExpert
						? __( 'You are using expert mode.', 'wir-mittendrin' )
						: __(
								'You are using beginner mode.',
								'wir-mittendrin'
							) }{ ' ' }
					{ __(
						'Switching only shows or hides settings – your values are never deleted.',
						'wir-mittendrin'
					) }
				</p>
			</section>
		</>
	);
}
