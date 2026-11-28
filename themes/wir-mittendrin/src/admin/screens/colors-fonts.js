/**
 * Farben und Schriften (Plan §10, §10.1, A17): Einsteiger mit Farbsets und Schriftpaaren als
 * Kacheln, Experte mit Einzelfarben und Kontrastampel. Gespeichert wird im Gestaltungs-Entwurf
 * (Global Styles – derselbe Speicher wie im Website-Editor); veröffentlicht nur per Klick.
 * Gestaltungsversionen zum Wiederherstellen. Szenarien 03, 19, 21.
 */
import { Button } from '@wordpress/components';
import { useCallback, useEffect, useMemo, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import {
	ChoiceTiles,
	ColorField,
	ConfirmDialog,
	HelpBlock,
	PageHeader,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';
import useDesigns from '../hooks/use-designs';
import { formatTime } from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions, { openPreview } from '../components/section-actions';
import EditingNotice from '../components/editing-notice';

const PALETTE_PATH = 'settings.color.palette.theme';
const FONTS_PATH = 'settings.typography.fontFamilies.theme';

/**
 * Farbrollen im Expertenmodus mit dem Hintergrund, gegen den der Kontrast geprüft wird.
 */
const ROLES = () => [
	{
		slug: 'primary',
		label: __( 'Brand colour', 'wir-mittendrin' ),
		against: 'base',
	},
	{
		slug: 'secondary',
		label: __( 'Second colour', 'wir-mittendrin' ),
		against: 'base',
	},
	{
		slug: 'accent',
		label: __( 'Accent', 'wir-mittendrin' ),
		against: 'button-text',
		reverse: true,
	},
	{
		slug: 'base',
		label: __( 'Background', 'wir-mittendrin' ),
		against: 'text',
		reverse: true,
	},
	{
		slug: 'base-alt',
		label: __( 'Background of highlighted areas', 'wir-mittendrin' ),
		against: 'text',
		reverse: true,
	},
	{ slug: 'text', label: __( 'Text', 'wir-mittendrin' ), against: 'base' },
	{
		slug: 'heading',
		label: __( 'Headings', 'wir-mittendrin' ),
		against: 'base',
		large: true,
	},
	{ slug: 'link', label: __( 'Links', 'wir-mittendrin' ), against: 'base' },
	{
		slug: 'button-bg',
		label: __( 'Buttons', 'wir-mittendrin' ),
		against: 'button-text',
		reverse: true,
	},
	{
		slug: 'button-text',
		label: __( 'Text on buttons', 'wir-mittendrin' ),
		against: 'button-bg',
	},
	{
		slug: 'footer-bg',
		label: __( 'Footer background', 'wir-mittendrin' ),
		against: 'footer-text',
		reverse: true,
	},
	{
		slug: 'footer-text',
		label: __( 'Footer text', 'wir-mittendrin' ),
		against: 'footer-bg',
	},
];

const toMap = ( list ) =>
	Object.fromEntries( ( list ?? [] ).map( ( e ) => [ e.slug, e.color ] ) );

function SitePreview( { colors, fonts, siteName } ) {
	return (
		<div
			className="vw-site-preview"
			style={ {
				'--p-primary': colors.primary,
				'--p-accent': colors.accent,
				'--p-accent-text': colors[ 'accent-strong' ],
				'--p-bg': colors[ 'base-alt' ],
				'--p-text': colors.text,
				'--p-heading': colors.heading,
				'--p-button': colors[ 'button-bg' ],
				'--p-button-text': colors[ 'button-text' ],
				'--p-heading-font': fonts.heading,
				'--p-body-font': fonts.body,
			} }
			aria-label={ __(
				'Preview with the chosen colours and fonts',
				'wir-mittendrin'
			) }
			role="img"
		>
			<div className="vw-site-preview__header">
				<span className="vw-site-preview__logo" /> { siteName }
				<span className="vw-site-preview__nav">
					{ __( 'About us · News · Contact', 'wir-mittendrin' ) }
				</span>
			</div>
			<div className="vw-site-preview__hero">
				<p className="vw-site-preview__h1">
					{ __( 'Together', 'wir-mittendrin' ) }{ ' ' }
					<span>{ __( 'in the middle', 'wir-mittendrin' ) }</span>
				</p>
				<p className="vw-site-preview__text">
					{ __(
						'We bring people together – at home, in their free time and at festivals.',
						'wir-mittendrin'
					) }
				</p>
				<span className="vw-site-preview__button">
					{ __( 'More about us', 'wir-mittendrin' ) }
				</span>
			</div>
			<div className="vw-site-preview__cards">
				<span />
				<span />
				<span />
			</div>
		</div>
	);
}

function Versions( { onRestored } ) {
	const { notify } = useApp();
	const [ items, setItems ] = useState( null );
	const [ restore, setRestore ] = useState( null );
	const load = useCallback(
		() =>
			api( '/designs/versions' )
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
	return (
		<>
			{ items.length === 0 ? (
				<p className="vw-muted">
					{ __(
						'No earlier versions yet. A version is saved every time you publish.',
						'wir-mittendrin'
					) }
				</p>
			) : (
				<ul className="vw-list">
					{ items.slice( 0, 8 ).map( ( item ) => (
						<li key={ item.id }>
							<span>
								<strong>{ formatTime( item.date ) }</strong>
								{ item.author && (
									<span className="vw-muted">
										{ ' ' }
										· { item.author }
									</span>
								) }
							</span>
							<Button
								variant="link"
								onClick={ () => setRestore( item ) }
							>
								{ __( 'Restore', 'wir-mittendrin' ) }
							</Button>
						</li>
					) ) }
				</ul>
			) }
			{ restore && (
				<ConfirmDialog
					title={ __( 'Restore this version?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Restore', 'wir-mittendrin' ) }
					onConfirm={ async () => {
						const item = restore;
						setRestore( null );
						try {
							await api(
								`/designs/versions/${ item.id }/restore`,
								{ method: 'POST' }
							);
							notify(
								sprintf(
									/* translators: %s: date. */
									__(
										'The version from %s is active again.',
										'wir-mittendrin'
									),
									formatTime( item.date )
								)
							);
							load();
							onRestored();
						} catch ( e ) {
							notify( errorText( e ), [], 'error' );
						}
					} }
					onCancel={ () => setRestore( null ) }
				>
					<p>
						{ __(
							'Colours and fonts go back to this version and are visible on the website immediately. The current state is kept as a version, so you can switch back.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}

export default function ColorsFonts() {
	const { isExpert, config } = useApp();
	const designs = useDesigns();
	const active = designs.active;

	const theme = useMemo( () => active?.palette ?? {}, [ active ] );
	const published = useMemo(
		() =>
			designs.data?.custom?.palette
				? toMap( designs.data.custom.palette )
				: null,
		[ designs.data ]
	);
	const draftPalette = designs.draft[ PALETTE_PATH ];
	let colors = { ...theme, ...( published ?? {} ) };
	if ( draftPalette === null ) {
		colors = { ...theme };
	} else if ( draftPalette ) {
		colors = { ...theme, ...toMap( draftPalette ) };
	}

	const draftFonts = designs.draft[ FONTS_PATH ];
	let fontsList = designs.data?.custom?.fontFamilies ?? null;
	if ( draftFonts !== undefined ) {
		fontsList = draftFonts;
	}
	const pairs = active?.fontPairs ?? [];
	const currentPair =
		pairs.find(
			( p ) =>
				fontsList &&
				p.slug !== 'standard' &&
				JSON.stringify( p.families ) === JSON.stringify( fontsList )
		) ?? pairs[ 0 ];

	if ( designs.error ) {
		return (
			<LoadError message={ designs.error } onRetry={ designs.reload } />
		);
	}
	if ( ! designs.data || ! active ) {
		return <Loading />;
	}

	const paletteList = ( map ) =>
		Object.entries( { ...theme, ...map } ).map( ( [ slug, color ] ) => ( {
			slug,
			name: active.paletteNames[ slug ] ?? slug,
			color,
		} ) );
	const currentSet =
		active.colorSets.find( ( set ) => {
			const expected = { ...theme, ...set.colors };
			return Object.keys( expected ).every(
				( k ) => expected[ k ] === colors[ k ]
			);
		} )?.slug ?? null;

	const chooseSet = ( slug ) => {
		const set = active.colorSets.find( ( s ) => s.slug === slug );
		designs.changeDraft(
			PALETTE_PATH,
			slug === 'standard' ? null : paletteList( set.colors )
		);
	};
	const chooseColor = ( slug, color ) =>
		designs.changeDraft(
			PALETTE_PATH,
			paletteList( { ...colors, [ slug ]: color } )
		);
	const choosePair = ( slug ) => {
		const pair = pairs.find( ( p ) => p.slug === slug );
		designs.changeDraft(
			FONTS_PATH,
			slug === 'standard' ? null : pair.families
		);
	};
	const swatches = Object.entries( theme ).map( ( [ slug, color ] ) => ( {
		name: active.paletteNames[ slug ] ?? slug,
		color,
	} ) );
	const sectionLike = {
		conflict: designs.conflict
			? { message: designs.conflict.message }
			: null,
		resolveKeepMine: () => designs.publishDraft( true ),
		resolveReload: async () => {
			designs.dismissConflict();
			await designs.reload();
		},
		flush: designs.flush,
		reload: designs.reload,
		isSaving: designs.isSaving,
		draftCount: designs.draftCount,
		reset: () => {
			designs.changeDraft( PALETTE_PATH, null );
			designs.changeDraft( FONTS_PATH, null );
		},
	};

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Colours and fonts', 'wir-mittendrin' ) }
				description={ __(
					'Changes are saved as a draft first. Only “Publish” makes them visible on the website.',
					'wir-mittendrin'
				) }
			/>
			<EditingNotice screen="gestalten-farben" />
			<HelpBlock
				what={ __(
					'The colours and fonts of your website.',
					'wir-mittendrin'
				) }
				effect={ __(
					'The change applies to all pages. First a draft is created that only you can see.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'A colour set instead of single colours: the sets are checked for good readability.',
					'wir-mittendrin'
				) }
				where={ __(
					'On all pages: backgrounds, headings, links, buttons and the footer.',
					'wir-mittendrin'
				) }
				undo={ __(
					'“Discard changes” before publishing; afterwards via the design versions on this page.',
					'wir-mittendrin'
				) }
			/>
			<div className="vw-editor-layout">
				<div className="vw-editor-layout__form">
					<section className="vw-card" aria-labelledby="vw-colours">
						<h2 id="vw-colours" className="vw-card__title">
							{ __( 'Colours', 'wir-mittendrin' ) }
						</h2>
						{ active.colorSets.length > 1 && (
							<ChoiceTiles
								label={ __( 'Colour set', 'wir-mittendrin' ) }
								columns={ 2 }
								size="small"
								value={ currentSet ?? '' }
								onChange={ chooseSet }
								options={ active.colorSets.map( ( set ) => ( {
									value: set.slug,
									label: set.label,
									description: set.description,
									badge:
										set.slug === 'standard'
											? __( 'Standard', 'wir-mittendrin' )
											: undefined,
									preview: (
										<span
											className="vw-swatches"
											aria-hidden="true"
										>
											{ set.swatches.map( ( c, i ) => (
												<span
													key={ i }
													style={ { background: c } }
												/>
											) ) }
										</span>
									),
								} ) ) }
							/>
						) }
						{ active.colorSets.length <= 1 && ! isExpert && (
							<p className="vw-muted">
								{ __(
									'This design keeps its original colours. In expert mode you can change single colours.',
									'wir-mittendrin'
								) }
							</p>
						) }
						{ ! currentSet && ! isExpert && (
							<p className="vw-note">
								{ __(
									'You are using individual colours. Choose a set to return to checked combinations.',
									'wir-mittendrin'
								) }
							</p>
						) }
						{ isExpert && (
							<div className="vw-color-grid">
								{ ROLES().map( ( role ) => (
									<ColorField
										key={ role.slug }
										label={ role.label }
										value={
											colors[ role.slug ] ?? '#000000'
										}
										colors={ swatches }
										onChange={ ( c ) =>
											chooseColor( role.slug, c )
										}
										contrastWith={
											role.reverse
												? undefined
												: colors[ role.against ]
										}
										contrastLabel={
											role.reverse
												? undefined
												: ROLES().find(
														( r ) =>
															r.slug ===
															role.against
													)?.label
										}
										large={ role.large }
									/>
								) ) }
							</div>
						) }
						<WhereVisible
							where={ __( 'all pages', 'wir-mittendrin' ) }
							onShow={ () =>
								openPreview( config.draftPreviewUrl )
							}
						/>
					</section>

					<section className="vw-card" aria-labelledby="vw-fonts">
						<h2 id="vw-fonts" className="vw-card__title">
							{ __( 'Fonts', 'wir-mittendrin' ) }
						</h2>
						<ChoiceTiles
							label={ __( 'Font pair', 'wir-mittendrin' ) }
							columns={ 2 }
							size="small"
							value={ currentPair?.slug ?? 'standard' }
							onChange={ choosePair }
							options={ pairs.map( ( pair ) => ( {
								value: pair.slug,
								label: pair.label,
								description: pair.description,
								badge:
									pair.slug === 'standard'
										? __( 'Standard', 'wir-mittendrin' )
										: undefined,
								preview: (
									<span
										className="vw-font-sample"
										aria-hidden="true"
									>
										<span
											style={ {
												fontFamily: pair.heading,
											} }
										>
											Aa
										</span>
										<span
											style={ { fontFamily: pair.body } }
										>
											{ __(
												'Together',
												'wir-mittendrin'
											) }
										</span>
									</span>
								),
							} ) ) }
						/>
					</section>

					<SectionActions
						section={ sectionLike }
						count={ designs.draftCount }
						onPublish={ () => designs.publishDraft() }
						onDiscard={ () => designs.discardDraft() }
						resetLabel={ __(
							'Back to the colours and fonts of the design',
							'wir-mittendrin'
						) }
					/>

					<section className="vw-card" aria-labelledby="vw-versions">
						<h2 id="vw-versions" className="vw-card__title">
							{ __( 'Design versions', 'wir-mittendrin' ) }
						</h2>
						<Versions onRestored={ designs.reload } />
					</section>
				</div>
				<div className="vw-editor-layout__preview">
					<p className="vw-preview-label">
						{ __( 'Preview', 'wir-mittendrin' ) }
					</p>
					<SitePreview
						colors={ colors }
						fonts={ {
							heading: currentPair?.heading,
							body: currentPair?.body,
						} }
						siteName={ config.siteName }
					/>
					<Button
						variant="secondary"
						onClick={ async () => {
							await designs.flush();
							openPreview( config.draftPreviewUrl );
						} }
					>
						{ __( 'Preview with your content', 'wir-mittendrin' ) }
					</Button>
				</div>
			</div>
		</>
	);
}
