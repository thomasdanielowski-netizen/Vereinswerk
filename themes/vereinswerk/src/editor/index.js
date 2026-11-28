/**
 * Vereinswerk-Editor-Erweiterungen (Phase-2-Spikes S1, S3, S4).
 */
import apiFetch from '@wordpress/api-fetch';
import {
	InspectorControls,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { Button, Guide, Notice, PanelBody } from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import {
	dispatch,
	select,
	subscribe,
	useDispatch,
	useSelect,
} from '@wordpress/data';
import { store as preferencesStore } from '@wordpress/preferences';
import {
	PluginMoreMenuItem,
	PluginSidebar,
	PluginSidebarMoreMenuItem,
	store as editorStore,
} from '@wordpress/editor';
import domReady from '@wordpress/dom-ready';
import { useEffect } from '@wordpress/element';
import { addFilter } from '@wordpress/hooks';
import { store as noticesStore } from '@wordpress/notices';
import { __, _n, sprintf } from '@wordpress/i18n';
import { layout } from '@wordpress/icons';
import { registerPlugin } from '@wordpress/plugins';
import { detectOverrides, resetOverride, styleOf } from './inheritance';
import PageStructure, { useLayoutProtection } from './page-structure';
import './prepublish';
import { isHidden } from './summary';
import './editor.scss';

const config = window.vereinswerkEditor || { mode: 'beginner', openPanel: '' };
const SIDEBAR = 'vereinswerk-page-structure';

/* S1: Seitenaufbau als Seitenleiste (Variante A) mit Direkteinstieg ?vw_panel=seitenaufbau (Variante B). */
registerPlugin( SIDEBAR, {
	render: function Render() {
		const postType = useSelect(
			( s ) => s( editorStore ).getCurrentPostType(),
			[]
		);
		if ( ! [ 'page', 'post', 'wp_block' ].includes( postType ) ) {
			return null;
		}
		return (
			<>
				<PluginSidebarMoreMenuItem target={ SIDEBAR } icon={ layout }>
					{ __( 'Page structure', 'vereinswerk' ) }
				</PluginSidebarMoreMenuItem>
				<PluginSidebar
					name={ SIDEBAR }
					title={ __( 'Page structure', 'vereinswerk' ) }
					icon={ layout }
				>
					<PageStructure />
				</PluginSidebar>
			</>
		);
	},
} );

/**
 * Element mit eigener Gestaltung finden (Sprung aus „Webseite gestalten › Boxen“, E04).
 *
 * @param {Array}  blocks Blöcke.
 * @param {string} style  Stilname (z. B. „karte“).
 * @return {string} clientId oder ''.
 */
function findStyled( blocks, style ) {
	for ( const block of blocks ) {
		if (
			styleOf( block.attributes ) === style &&
			detectOverrides( block.attributes ).length > 0
		) {
			return block.clientId;
		}
		const inner = findStyled( block.innerBlocks ?? [], style );
		if ( inner ) {
			return inner;
		}
	}
	return '';
}

domReady( () => {
	if ( config.openPanel === 'gestaltung' && config.style ) {
		const unsubscribe = subscribe( () => {
			const blocks = select( blockEditorStore ).getBlocks();
			const ready =
				select( editorStore ).__unstableIsEditorReady?.() ?? true;
			if ( ! ready || blocks.length === 0 ) {
				return;
			}
			unsubscribe();
			const id = findStyled( blocks, config.style );
			if ( ! id ) {
				return;
			}
			// Nach dem Start setzt der Editor die Auswahl zurück – danach auswählen.
			window.setTimeout( () => {
				dispatch( blockEditorStore ).selectBlock( id );
				dispatch( 'core/interface' )?.enableComplementaryArea(
					'core',
					'edit-post/block'
				);
			}, 300 );
		} );
		return;
	}
	const openStructure = () =>
		dispatch( 'core/interface' )?.enableComplementaryArea(
			'core',
			`${ SIDEBAR }/${ SIDEBAR }`
		);
	if ( config.openPanel === 'seitenaufbau' ) {
		openStructure();
		return;
	}
	if ( config.mode === 'beginner' ) {
		// Im Einsteigermodus öffnet sich der Seitenaufbau bei Seiten von selbst – erst, wenn
		// der Editor den Beitragstyp kennt (bei domReady ist er oft noch nicht geladen).
		const unsubscribe = subscribe( () => {
			const type = select( editorStore ).getCurrentPostType();
			if ( ! type ) {
				return;
			}
			unsubscribe();
			if ( type === 'page' ) {
				openStructure();
			}
		} );
	}
} );

/* S3: Einsteiger-/Expertenmodus umschalten (pro Benutzer, löscht nichts). */
registerPlugin( 'vereinswerk-mode', {
	render: function Render() {
		const expert = config.mode === 'expert';
		const toggle = async () => {
			if ( select( editorStore ).isEditedPostDirty() ) {
				dispatch( noticesStore ).createWarningNotice(
					__(
						'Please save your changes first. Then you can switch the mode – nothing will be lost.',
						'vereinswerk'
					),
					{ type: 'snackbar' }
				);
				return;
			}
			await apiFetch( {
				path: '/wp/v2/users/me',
				method: 'POST',
				data: {
					meta: { vereinswerk_mode: expert ? 'beginner' : 'expert' },
				},
			} );
			window.location.reload();
		};
		return (
			<PluginMoreMenuItem onClick={ toggle }>
				{ expert
					? __( 'Switch to beginner mode', 'vereinswerk' )
					: __( 'Switch to expert mode', 'vereinswerk' ) }
			</PluginMoreMenuItem>
		);
	},
} );

/* S4: Anzeige „Global / Individuell“ mit „Globale Einstellung verwenden“. */
const LABELS = {
	background: __( 'Background colour', 'vereinswerk' ),
	text: __( 'Text colour', 'vereinswerk' ),
	fontSize: __( 'Font size', 'vereinswerk' ),
	padding: __( 'Inner spacing', 'vereinswerk' ),
	margin: __( 'Outer spacing', 'vereinswerk' ),
	radius: __( 'Rounded corners', 'vereinswerk' ),
	border: __( 'Border', 'vereinswerk' ),
	shadow: __( 'Shadow', 'vereinswerk' ),
	aspectRatio: __( 'Image proportions', 'vereinswerk' ),
};

/**
 * „Betrifft N Elemente auf M Seiten“ für Elemente mit einem gemeinsamen Stil (E04.15).
 *
 * @param {Object} props
 * @param {Object} props.attributes Attribute des Blocks.
 */
function StyleUsage( { attributes } ) {
	const style = styleOf( attributes );
	const usage = style ? config.usage?.[ style ] : null;
	if ( ! usage || ! usage.elements ) {
		return null;
	}
	return (
		<p className="vw-inheritance__usage">
			{ sprintf(
				/* translators: 1: number of elements, 2: number of pages. */
				_n(
					'Elements with this style: %1$d (on %2$d page). Global changes affect all of them.',
					'Elements with this style: %1$d (on %2$d pages). Global changes affect all of them.',
					usage.pages,
					'vereinswerk'
				),
				usage.elements,
				usage.pages
			) }{ ' ' }
			{ config.boxesUrl && (
				<a href={ config.boxesUrl }>
					{ __( 'Change globally', 'vereinswerk' ) }
				</a>
			) }
		</p>
	);
}

const withInheritancePanel = createHigherOrderComponent(
	( BlockEdit ) =>
		function VereinswerkInheritance( props ) {
			const overrides = props.isSelected
				? detectOverrides( props.attributes )
				: [];
			return (
				<>
					<BlockEdit { ...props } />
					{ props.isSelected && (
						<InspectorControls>
							<PanelBody
								title={ __(
									'Design of this element',
									'vereinswerk'
								) }
								initialOpen={ overrides.length > 0 }
								className="vw-inheritance"
							>
								{ overrides.length === 0 ? (
									<p className="vw-inheritance__all-global">
										<span className="vw-badge vw-badge--global">
											{ __( 'Global', 'vereinswerk' ) }
										</span>{ ' ' }
										{ __(
											'This element uses the global design settings of your website.',
											'vereinswerk'
										) }
									</p>
								) : (
									<>
										<p>
											{ __(
												'These properties were changed individually for this element. Everything else follows the global design.',
												'vereinswerk'
											) }
										</p>
										<ul className="vw-inheritance__list">
											{ overrides.map( ( id ) => (
												<li key={ id }>
													<span>
														<span className="vw-badge vw-badge--individual">
															{ __(
																'Individual',
																'vereinswerk'
															) }
														</span>{ ' ' }
														{ LABELS[ id ] || id }
													</span>
													<Button
														variant="link"
														onClick={ () =>
															props.setAttributes(
																resetOverride(
																	props.attributes,
																	id
																)
															)
														}
													>
														{ __(
															'Use global setting',
															'vereinswerk'
														) }
													</Button>
												</li>
											) ) }
										</ul>
									</>
								) }
								<StyleUsage attributes={ props.attributes } />
								{ config.mode === 'beginner' &&
									overrides.length > 0 && (
										<Notice
											status="info"
											isDismissible={ false }
										>
											{ __(
												'Individual values can only be changed in expert mode. They are kept in beginner mode.',
												'vereinswerk'
											) }
										</Notice>
									) }
							</PanelBody>
						</InspectorControls>
					) }
				</>
			);
		},
	'withVereinswerkInheritancePanel'
);
addFilter(
	'editor.BlockEdit',
	'vereinswerk/inheritance',
	withInheritancePanel
);

/* S1: Ausgeblendete Abschnitte im Editor sichtbar markieren. */
const withHiddenClass = createHigherOrderComponent(
	( BlockListBlock ) =>
		function VereinswerkHidden( props ) {
			if ( ! isHidden( props.block ) ) {
				return <BlockListBlock { ...props } />;
			}
			return (
				<BlockListBlock
					{ ...props }
					className={ [ props.className, 'is-vw-hidden' ]
						.filter( Boolean )
						.join( ' ' ) }
				/>
			);
		},
	'withVereinswerkHiddenClass'
);
addFilter(
	'editor.BlockListBlock',
	'vereinswerk/hidden-class',
	withHiddenClass
);

/* A39.14: Optionale Einführung nach einem Schnellstart (einmalig, abschaltbar, merkt sich den Zustand). */
function Tour( { onFinish } ) {
	return (
		<Guide
			className="vw-tour"
			contentLabel={ __( 'Introduction to the editor', 'vereinswerk' ) }
			finishButtonText={ __( 'Get started', 'vereinswerk' ) }
			onFinish={ onFinish }
			pages={ [
				{
					content: (
						<>
							<h2>
								{ __( 'Your draft is ready', 'vereinswerk' ) }
							</h2>
							<p>
								{ __(
									'Click on a text or image on the page to change it. Sample texts and placeholder images are meant to be replaced.',
									'vereinswerk'
								) }
							</p>
						</>
					),
				},
				{
					content: (
						<>
							<h2>{ __( 'Page structure', 'vereinswerk' ) }</h2>
							<p>
								{ __(
									'On the right you see all sections of the page. Move, hide or delete them there, or add new ones from the template library.',
									'vereinswerk'
								) }
							</p>
						</>
					),
				},
				{
					content: (
						<>
							<h2>
								{ __(
									'Publish when you are ready',
									'vereinswerk'
								) }
							</h2>
							<p>
								{ __(
									'Nothing is visible on your website until you click “Publish”. Before publishing, Vereinswerk checks for missing image descriptions and other small issues.',
									'vereinswerk'
								) }
							</p>
						</>
					),
				},
			] }
		/>
	);
}

registerPlugin( 'vereinswerk-tour', {
	render: function Render() {
		const done = useSelect(
			( s ) => s( preferencesStore ).get( 'vereinswerk', 'tourDone' ),
			[]
		);
		const forced = useSelect(
			( s ) => s( preferencesStore ).get( 'vereinswerk', 'tourShow' ),
			[]
		);
		const { set } = useDispatch( preferencesStore );
		const show = ( config.tour && ! done ) || forced;
		useEffect( () => {
			if ( show || config.mode === 'beginner' ) {
				// Nur eine Einführung: Die allgemeine WordPress-Begrüßung entfällt nach einem
				// Schnellstart und im Einsteigermodus (eigene Einführung, Hilfe im Seitenaufbau).
				set( 'core/edit-post', 'welcomeGuide', false );
			}
		}, [ show, set ] );
		return (
			<>
				<PluginMoreMenuItem
					onClick={ () => set( 'vereinswerk', 'tourShow', true ) }
				>
					{ __( 'Show introduction', 'vereinswerk' ) }
				</PluginMoreMenuItem>
				{ show && (
					<Tour
						onFinish={ () => {
							set( 'vereinswerk', 'tourDone', true );
							set( 'vereinswerk', 'tourShow', false );
						} }
					/>
				) }
			</>
		);
	},
} );

/* Q1.05: Hinweis im Website-Editor, wenn in Vereinswerk ein unveröffentlichter Entwurf liegt. */
domReady( () => {
	const info = config.siteEditor;
	if ( ! info || ! info.drafts ) {
		return;
	}
	dispatch( noticesStore ).createWarningNotice(
		__(
			'There are unpublished changes in Vereinswerk. Changes made here and the Vereinswerk draft can affect the same properties – publish or discard the draft in Vereinswerk first.',
			'vereinswerk'
		),
		{
			id: 'vereinswerk-draft',
			// Snackbar: Der Website-Editor zeigt sie in der Übersicht und beim Bearbeiten.
			type: 'snackbar',
			explicitDismiss: true,
			isDismissible: true,
			actions: [
				{
					label: __( 'Open Vereinswerk', 'vereinswerk' ),
					url: info.url,
				},
			],
		}
	);
} );

/* A06.10: Layoutschutz im Einsteigermodus – unabhängig davon, ob der Seitenaufbau offen ist. */
registerPlugin( 'vereinswerk-layout-protection', {
	render: function Render() {
		const { blocks, protect, postType } = useSelect( ( s ) => {
			const store = s( blockEditorStore );
			return {
				blocks: store
					.getBlockOrder()
					.map( ( id ) => store.getBlock( id ) )
					.filter( Boolean ),
				protect:
					s( preferencesStore ).get(
						'vereinswerk',
						'protectLayout'
					) ?? config.mode === 'beginner',
				postType: s( editorStore ).getCurrentPostType(),
			};
		}, [] );
		useLayoutProtection(
			blocks,
			protect && [ 'page', 'post' ].includes( postType )
		);
		return null;
	},
} );
