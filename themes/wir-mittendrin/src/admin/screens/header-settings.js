/**
 * Kopfbereich (A15, Szenarien 02, 08): Logo und kompaktes Logo, Logo-Größe, Aufbau als
 * Bildkacheln, hervorgehobener Button, Fixierung. Einsteiger sehen höchstens sechs
 * Einstellungen (Freigabe 6); alles Weitere nur im Expertenmodus. Kopfbereich beim Scrollen
 * mit echter Vorschau des Entwurfs (Änderung K-1).
 */
import apiFetch from '@wordpress/api-fetch';
import { Button, TextControl } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import {
	Advanced,
	ChoiceTiles,
	HelpBlock,
	PageHeader,
	SegmentedControl,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import { HeaderScheme } from '../illustrations';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions, {
	Field,
	openPreview,
} from '../components/section-actions';
import MediaPicker from '../components/media-picker';
import EditingNotice from '../components/editing-notice';
import { SettingFields } from '../components/settings-fields';
import DevicePreview from '../components/device-preview';

const BEGINNER_VARIANTS = 4;

function useDesignInfo() {
	const [ info, setInfo ] = useState( null );
	useEffect( () => {
		api( '/designs' )
			.then( ( data ) =>
				setInfo( {
					active: data.designs.find( ( d ) => d.active ),
					variants: data.variants,
				} )
			)
			.catch( () =>
				setInfo( {
					active: null,
					variants: { header: {}, footer: {} },
				} )
			);
	}, [] );
	return info;
}

/**
 * Logo der Webseite (WordPress-Einstellung `site_logo`, gilt für alle Designs).
 */
function SiteLogo() {
	const { config, notify } = useApp();
	const [ logo, setLogo ] = useState( { id: 0, url: config.logo } );
	const save = async ( next, previous ) => {
		try {
			await apiFetch( {
				path: '/wp/v2/settings',
				method: 'POST',
				data: { site_logo: next.id },
			} );
			setLogo( next );
			notify(
				next.id
					? __(
							'The logo was changed. The previous logo remains in the media library.',
							'wir-mittendrin'
						)
					: __(
							'The logo was removed from the header. The image remains in the media library.',
							'wir-mittendrin'
						),
				previous
					? [
							{
								label: __( 'Undo', 'wir-mittendrin' ),
								onClick: () => save( previous, null ),
							},
						]
					: []
			);
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
	};
	useEffect( () => {
		apiFetch( { path: '/wp/v2/settings' } )
			.then( ( s ) =>
				setLogo( ( l ) => ( { ...l, id: s.site_logo ?? 0 } ) )
			)
			.catch( () => {} );
	}, [] );
	return (
		<div id="vw-setting-site-logo">
			<MediaPicker
				label={ __( 'Choose logo', 'wir-mittendrin' ) }
				imageUrl={ logo.url }
				alt={ __( 'Current logo', 'wir-mittendrin' ) }
				onSelect={ ( item ) => save( item, logo ) }
				onRemove={ () => save( { id: 0, url: '' }, logo ) }
			/>
			<p className="vw-muted">
				{ __(
					'The logo is used in all designs and also in the footer and as a small icon in the browser tab.',
					'wir-mittendrin'
				) }
			</p>
		</div>
	);
}

/**
 * Weiteres Logo aus den Vereinsdaten (`logo_compact`, `logo_dark`; Entwurf wie alle
 * Einstellungen).
 *
 * @param {Object} props              Eigenschaften.
 * @param {Object} props.organization useSection( 'organization' ).
 * @param {string} props.field        Schlüssel in den Vereinsdaten.
 * @param {string} props.label        Beschriftung der Auswahl.
 * @param {string} props.alt          Name des Vorschaubilds.
 */
function LogoPicker( { organization, field, label, alt } ) {
	const id = organization.values[ field ];
	const [ url, setUrl ] = useState( '' );
	useEffect( () => {
		if ( ! id ) {
			setUrl( '' );
			return;
		}
		apiFetch( {
			path: `/wp/v2/media/${ id }?_fields=source_url,media_details`,
		} )
			.then( ( m ) =>
				setUrl(
					m.media_details?.sizes?.thumbnail?.source_url ??
						m.source_url
				)
			)
			.catch( () => setUrl( '' ) );
	}, [ id ] );
	return (
		<MediaPicker
			label={ label }
			imageUrl={ url }
			alt={ alt }
			onSelect={ ( item ) => {
				setUrl( item.url );
				organization.change( field, item.id );
			} }
			onRemove={ () => organization.change( field, 0 ) }
		/>
	);
}

export default function HeaderSettings() {
	const { isExpert, can, config } = useApp();
	const layout = useSection( 'layout' );
	const organization = useSection( can.manage ? 'organization' : 'layout' );
	const info = useDesignInfo();
	const [ showAll, setShowAll ] = useState( false );

	if ( layout.error ) {
		return <LoadError message={ layout.error } onRetry={ layout.reload } />;
	}
	if ( ! layout.state || ! info ) {
		return <Loading />;
	}
	const v = layout.values;
	const recommended = info.active?.header?.slug ?? 'links';
	const labels = info.variants.header ?? {};
	const all = Object.keys( labels ).sort(
		( a, b ) => ( b === recommended ) - ( a === recommended )
	);
	const current = v.header_variant || recommended;
	const visible =
		isExpert || showAll
			? all
			: [
					...new Set( [
						...all.slice( 0, BEGINNER_VARIANTS ),
						current,
					] ),
				];
	const scale = { small: 0.75, medium: 1.1, large: 1.5 }[ v.logo_size ] ?? 1;
	const stickyPreview = config.draftPreviewUrl
		? config.draftPreviewUrl +
			( config.draftPreviewUrl.includes( '?' ) ? '&' : '?' ) +
			'vw_sticky_preview=1'
		: '';
	const fromDesign = __( 'As in the design', 'wir-mittendrin' );
	const onOff = {
		'': fromDesign,
		on: __( 'On', 'wir-mittendrin' ),
		off: __( 'Off', 'wir-mittendrin' ),
	};

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Header', 'wir-mittendrin' ) }
				description={ __(
					'Logo, layout and the highlighted button at the top of every page.',
					'wir-mittendrin'
				) }
			/>
			<EditingNotice screen="gestalten-kopfbereich" />
			<HelpBlock
				what={ __(
					'Logo, layout and button in the header of your website.',
					'wir-mittendrin'
				) }
				effect={ __(
					'The header changes on all pages at the same time.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'The layout recommended by the design. A logo with little margin looks best in “Medium”.',
					'wir-mittendrin'
				) }
				where={ __(
					'At the very top of every page, on smartphones with a menu button.',
					'wir-mittendrin'
				) }
				undo={ __(
					'“Discard changes” or “Restore default”; after publishing via the backups under “Tools”.',
					'wir-mittendrin'
				) }
			/>
			<div className="vw-editor-layout">
				<div className="vw-editor-layout__form">
					<section className="vw-card" aria-labelledby="vw-logo">
						<h2 id="vw-logo" className="vw-card__title">
							{ __( 'Logo', 'wir-mittendrin' ) }
						</h2>
						<SiteLogo />
						<Field
							section="layout"
							name="logo_size"
							state={ layout }
							defaultLabel={ __(
								'size of the design',
								'wir-mittendrin'
							) }
						>
							<ChoiceTiles
								label={ __( 'Logo size', 'wir-mittendrin' ) }
								size="small"
								columns={ 4 }
								value={ v.logo_size }
								onChange={ ( value ) =>
									layout.change( 'logo_size', value )
								}
								options={ [
									{
										value: '',
										label: __(
											'Standard',
											'wir-mittendrin'
										),
										badge: __( 'Design', 'wir-mittendrin' ),
										preview: (
											<span
												className="vw-size-demo"
												style={ { '--s': '18px' } }
											/>
										),
									},
									{
										value: 'small',
										label: __( 'Small', 'wir-mittendrin' ),
										preview: (
											<span
												className="vw-size-demo"
												style={ { '--s': '14px' } }
											/>
										),
									},
									{
										value: 'medium',
										label: __( 'Medium', 'wir-mittendrin' ),
										preview: (
											<span
												className="vw-size-demo"
												style={ { '--s': '21px' } }
											/>
										),
									},
									{
										value: 'large',
										label: __( 'Large', 'wir-mittendrin' ),
										preview: (
											<span
												className="vw-size-demo"
												style={ { '--s': '28px' } }
											/>
										),
									},
								] }
							/>
						</Field>
						{ isExpert && can.manage && organization.state && (
							<Advanced
								label={ __(
									'Further logos: compact and for dark backgrounds',
									'wir-mittendrin'
								) }
								initialOpen
							>
								<div id="vw-setting-organization-logo_compact">
									<p className="vw-muted">
										{ __(
											'Optional, for example only the symbol without lettering. Without a compact logo, the normal logo is shown smaller.',
											'wir-mittendrin'
										) }
									</p>
									<LogoPicker
										organization={ organization }
										field="logo_compact"
										label={ __(
											'Choose compact logo',
											'wir-mittendrin'
										) }
										alt={ __(
											'Compact logo',
											'wir-mittendrin'
										) }
									/>
								</div>
								<div id="vw-setting-organization-logo_dark">
									<h3 className="vw-card__subtitle">
										{ __(
											'Logo for dark backgrounds',
											'wir-mittendrin'
										) }
									</h3>
									<p className="vw-muted">
										{ __(
											'Optional, a light version of your logo. It is shown in the footer and in a transparent header over a banner.',
											'wir-mittendrin'
										) }
									</p>
									<LogoPicker
										organization={ organization }
										field="logo_dark"
										label={ __(
											'Choose logo for dark backgrounds',
											'wir-mittendrin'
										) }
										alt={ __(
											'Logo for dark backgrounds',
											'wir-mittendrin'
										) }
									/>
									{ organization.draftCount > 0 && (
										<SectionActions
											section={ organization }
										/>
									) }
								</div>
							</Advanced>
						) }
					</section>

					<section className="vw-card" aria-labelledby="vw-layout">
						<h2 id="vw-layout" className="vw-card__title">
							{ __( 'Layout', 'wir-mittendrin' ) }
						</h2>
						<Field
							section="layout"
							name="header_variant"
							state={ layout }
							defaultLabel={ labels[ recommended ] }
						>
							<ChoiceTiles
								label={ __(
									'Layout of the header',
									'wir-mittendrin'
								) }
								hideLabel
								columns={ 2 }
								size="small"
								value={ current }
								onChange={ ( value ) =>
									layout.change(
										'header_variant',
										value === recommended ? '' : value
									)
								}
								options={ visible.map( ( slug ) => ( {
									value: slug,
									label: labels[ slug ],
									badge:
										slug === recommended
											? sprintf(
													/* translators: %s: design name. */
													__(
														'Recommended for %s',
														'wir-mittendrin'
													),
													info.active?.title ?? ''
												)
											: undefined,
									preview: <HeaderScheme variant={ slug } />,
								} ) ) }
							/>
						</Field>
						{ ! isExpert &&
							! showAll &&
							all.length > visible.length && (
								<Button
									variant="link"
									onClick={ () => setShowAll( true ) }
								>
									{ __(
										'Show more layouts',
										'wir-mittendrin'
									) }
								</Button>
							) }
					</section>

					<section className="vw-card" aria-labelledby="vw-button">
						<h2 id="vw-button" className="vw-card__title">
							{ __( 'Highlighted button', 'wir-mittendrin' ) }
						</h2>
						<div className="vw-stack">
							<Field
								section="layout"
								name="header_button_label"
								state={ layout }
							>
								<TextControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __( 'Label', 'wir-mittendrin' ) }
									placeholder={ __(
										'e.g. Donate now',
										'wir-mittendrin'
									) }
									value={ v.header_button_label }
									onChange={ ( value ) =>
										layout.change(
											'header_button_label',
											value
										)
									}
								/>
							</Field>
							<Field
								section="layout"
								name="header_button_url"
								state={ layout }
							>
								<TextControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __( 'Leads to', 'wir-mittendrin' ) }
									placeholder="/spenden/"
									help={ __(
										'Address of the page, e.g. /donate/. Without a target no button is shown.',
										'wir-mittendrin'
									) }
									value={ v.header_button_url }
									onChange={ ( value ) =>
										layout.change(
											'header_button_url',
											value
										)
									}
								/>
							</Field>
							<Field
								section="layout"
								name="header_sticky"
								state={ layout }
								defaultLabel={ __(
									'behaviour of the layout',
									'wir-mittendrin'
								) }
							>
								<SegmentedControl
									label={ __(
										'Stay at the top when scrolling',
										'wir-mittendrin'
									) }
									hideLabel={ false }
									options={ [
										{
											value: '',
											label: __(
												'As in the layout',
												'wir-mittendrin'
											),
										},
										{
											value: 'on',
											label: __( 'On', 'wir-mittendrin' ),
										},
										{
											value: 'off',
											label: __(
												'Off',
												'wir-mittendrin'
											),
										},
									] }
									value={ v.header_sticky }
									onChange={ ( value ) =>
										layout.change( 'header_sticky', value )
									}
								/>
							</Field>
						</div>
						<WhereVisible
							where={ __(
								'all pages, top right; on smartphones in the menu',
								'wir-mittendrin'
							) }
							onShow={ () =>
								openPreview( config.draftPreviewUrl )
							}
						/>
					</section>

					<section
						className="vw-card"
						aria-labelledby="vw-sticky-header"
					>
						<h2 id="vw-sticky-header" className="vw-card__title">
							{ __( 'Header when scrolling', 'wir-mittendrin' ) }
						</h2>
						<p className="vw-muted">
							{ __(
								'If the header stays at the top, it becomes compact when visitors scroll: only as high as the logo and the menu need. The design sets suitable values; you normally do not need to change anything.',
								'wir-mittendrin'
							) }
						</p>
						<SettingFields
							section="layout"
							state={ layout }
							names={ [
								'sticky_logo',
								'sticky_padding',
								'sticky_shadow',
								'sticky_border',
							] }
							options={ {
								sticky_logo: {
									'': fromDesign,
									klein: __(
										'Small (40 px)',
										'wir-mittendrin'
									),
									mittel: __(
										'Medium (48 px)',
										'wir-mittendrin'
									),
									gross: __(
										'Large (56 px)',
										'wir-mittendrin'
									),
								},
								sticky_padding: {
									'': fromDesign,
									eng: __(
										'Narrow (8 px)',
										'wir-mittendrin'
									),
									normal: __(
										'Normal (12 px)',
										'wir-mittendrin'
									),
									weit: __(
										'Wide (16 px)',
										'wir-mittendrin'
									),
								},
								sticky_shadow: onOff,
								sticky_border: onOff,
							} }
						/>
						{ stickyPreview && (
							<DevicePreview
								scaled
								src={ stickyPreview }
								reloadKey={ `${ layout.state.etag }` }
								label={ __( 'Preview on', 'wir-mittendrin' ) }
								title={ __(
									'Preview of the website with the header when scrolling (draft)',
									'wir-mittendrin'
								) }
							>
								<p className="vw-muted">
									{ __(
										'The preview shows the draft with the header as it looks when scrolling.',
										'wir-mittendrin'
									) }
								</p>
							</DevicePreview>
						) }
					</section>

					<section className="vw-card" aria-labelledby="vw-extras">
						<h2 id="vw-extras" className="vw-card__title">
							{ __(
								'Name, information bar and search',
								'wir-mittendrin'
							) }
						</h2>
						<SettingFields
							section="layout"
							state={ layout }
							names={ [
								'header_site_title',
								'header_tagline',
								'topbar',
								...( v.topbar
									? [
											'topbar_phone',
											'topbar_email',
											'topbar_social',
										]
									: [] ),
								'header_search',
								'breadcrumbs',
							] }
						/>
					</section>

					<section
						className="vw-card"
						aria-labelledby="vw-mobile-nav"
					>
						<h2 id="vw-mobile-nav" className="vw-card__title">
							{ __( 'Menu on smartphones', 'wir-mittendrin' ) }
						</h2>
						<p className="vw-muted">
							{ __(
								'The menu button opens the menu on smartphones. It can be designed independently of the menu on computers and is fully usable with the keyboard.',
								'wir-mittendrin'
							) }
						</p>
						<SettingFields
							section="layout"
							state={ layout }
							names={ [ 'mobile_nav', 'mobile_nav_collapse' ] }
							options={ {
								mobile_nav: {
									'': __(
										'Full screen (standard)',
										'wir-mittendrin'
									),
									seitlich: __(
										'Slides in from the side',
										'wir-mittendrin'
									),
								},
							} }
						/>
					</section>

					<SectionActions
						section={ layout }
						resetLabel={ __(
							'Reset header and footer to the design default',
							'wir-mittendrin'
						) }
					/>
				</div>
				<aside
					className="vw-editor-layout__preview"
					aria-label={ __(
						'Preview of the header',
						'wir-mittendrin'
					) }
				>
					<p className="vw-preview-label">
						{ __( 'Computer', 'wir-mittendrin' ) }
					</p>
					<div className="vw-header-preview">
						<HeaderScheme variant={ current } logoScale={ scale } />
					</div>
					<p className="vw-muted">
						{ __(
							'Schematic view. “Preview” shows your real website with the draft.',
							'wir-mittendrin'
						) }
					</p>
				</aside>
			</div>
		</>
	);
}
