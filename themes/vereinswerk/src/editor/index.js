/**
 * Vereinswerk-Editor-Erweiterungen (Phase-2-Spikes S1, S3, S4).
 */
import apiFetch from '@wordpress/api-fetch';
import { InspectorControls } from '@wordpress/block-editor';
import { Button, Notice, PanelBody } from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import { dispatch, select, useSelect } from '@wordpress/data';
import {
	PluginMoreMenuItem,
	PluginSidebar,
	PluginSidebarMoreMenuItem,
	store as editorStore,
} from '@wordpress/editor';
import domReady from '@wordpress/dom-ready';
import { addFilter } from '@wordpress/hooks';
import { store as noticesStore } from '@wordpress/notices';
import { __ } from '@wordpress/i18n';
import { layout } from '@wordpress/icons';
import { registerPlugin } from '@wordpress/plugins';
import { detectOverrides, resetOverride } from './inheritance';
import PageStructure from './page-structure';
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

domReady( () => {
	if (
		config.openPanel === 'seitenaufbau' ||
		( config.mode === 'beginner' &&
			select( editorStore )?.getCurrentPostType?.() === 'page' )
	) {
		dispatch( 'core/interface' )?.enableComplementaryArea(
			'core',
			`${ SIDEBAR }/${ SIDEBAR }`
		);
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
