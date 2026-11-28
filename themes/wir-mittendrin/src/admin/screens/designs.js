/**
 * Designs (Plan §8.2, ADR-005): Auswahl, Vorschau mit Geräteumschalter (sichere Vorschau, schreibt
 * nichts), Wechsel mit Übersicht „Bleibt gleich / Ändert sich / wird wiederhergestellt“,
 * Optionen mit Kontrastwarnung, Zurücksetzen mit Sicherung. Szenarien 10, 21.
 */
import { Button, Modal } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import {
	ConfirmDialog,
	ContrastLight,
	HelpBlock,
	PageHeader,
	SegmentedControl,
	ToggleText,
} from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import useDesigns from '../hooks/use-designs';
import useSection, { formatTime } from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import EditingNotice from '../components/editing-notice';

const DEVICES = () => [
	{ value: 'desktop', label: __( 'Computer', 'wir-mittendrin' ) },
	{ value: 'tablet', label: __( 'Tablet', 'wir-mittendrin' ) },
	{ value: 'smartphone', label: __( 'Smartphone', 'wir-mittendrin' ) },
];

function Preview( { design, onClose, onUse } ) {
	const [ device, setDevice ] = useState( 'desktop' );
	return (
		<Modal
			title={ sprintf(
				/* translators: %s: design name. */
				__( 'Preview: %s', 'wir-mittendrin' ),
				design.title
			) }
			onRequestClose={ onClose }
			size="fill"
			className="vw-preview-modal"
		>
			<div className="vw-preview-modal__bar">
				<SegmentedControl
					label={ __( 'Device', 'wir-mittendrin' ) }
					options={ DEVICES() }
					value={ device }
					onChange={ setDevice }
				/>
				<p className="vw-muted">
					{ __(
						'With your own content. The preview does not change your website.',
						'wir-mittendrin'
					) }
				</p>
			</div>
			<div className={ `vw-preview-frame vw-preview-frame--${ device }` }>
				<iframe
					title={ sprintf(
						/* translators: %s: design name. */
						__( 'Your website in the design %s', 'wir-mittendrin' ),
						design.title
					) }
					src={ design.previewUrl }
				/>
			</div>
			<div className="vwa-confirm__actions">
				<Button variant="tertiary" onClick={ onClose }>
					{ __( 'Close', 'wir-mittendrin' ) }
				</Button>
				{ ! design.active && (
					<Button variant="primary" onClick={ onUse }>
						{ __( 'Use this design', 'wir-mittendrin' ) }
					</Button>
				) }
			</div>
		</Modal>
	);
}

function SwitchDialog( { design, from, summary, onConfirm, onCancel } ) {
	return (
		<ConfirmDialog
			title={ sprintf(
				/* translators: %s: design name. */
				__( 'Switch to “%s”?', 'wir-mittendrin' ),
				design.title
			) }
			confirmLabel={ __( 'Switch design', 'wir-mittendrin' ) }
			onConfirm={ onConfirm }
			onCancel={ onCancel }
		>
			{ ! summary ? (
				<Loading />
			) : (
				<>
					<div className="vw-switch-summary">
						<div>
							<h3>
								{ __( 'Stays the same', 'wir-mittendrin' ) }
							</h3>
							<ul>
								{ summary.stays.map( ( item ) => (
									<li key={ item }>{ item }</li>
								) ) }
							</ul>
						</div>
						<div>
							<h3>{ __( 'Changes', 'wir-mittendrin' ) }</h3>
							<ul>
								{ summary.changes.map( ( item ) => (
									<li key={ item }>{ item }</li>
								) ) }
							</ul>
						</div>
					</div>
					<p className="vw-muted">
						{ summary.restores
							? sprintf(
									/* translators: 1: design name, 2: date. */
									__(
										'Your earlier changes in “%1$s” will be restored (saved on %2$s).',
										'wir-mittendrin'
									),
									design.title,
									formatTime( summary.restores.savedAt )
								)
							: sprintf(
									/* translators: %s: design name. */
									__(
										'“%s” starts with its default values.',
										'wir-mittendrin'
									),
									design.title
								) }{ ' ' }
						{ sprintf(
							/* translators: %s: current design name. */
							__(
								'Your changes in “%s” remain saved.',
								'wir-mittendrin'
							),
							from
						) }
					</p>
				</>
			) }
		</ConfirmDialog>
	);
}

export default function Designs() {
	const { isExpert } = useApp();
	const designs = useDesigns();
	const layout = useSection( 'layout' );
	const [ preview, setPreview ] = useState( null );
	const [ confirm, setConfirm ] = useState( null );
	const [ summary, setSummary ] = useState( null );
	const [ reset, setReset ] = useState( false );

	useEffect( () => {
		setSummary( null );
		if ( confirm ) {
			designs
				.summary( confirm )
				.then( setSummary )
				.catch( () => setSummary( null ) );
		}
		// eslint-disable-next-line react-hooks/exhaustive-deps -- nur beim Öffnen laden.
	}, [ confirm ] );

	if ( designs.error ) {
		return (
			<LoadError message={ designs.error } onRetry={ designs.reload } />
		);
	}
	if ( ! designs.data || ! layout.state ) {
		return <Loading />;
	}
	const active = designs.active;
	const enabled = layout.values.design_options ?? [];
	const toggleOption = ( slug, on ) =>
		layout.change(
			'design_options',
			on
				? [ ...new Set( [ ...enabled, slug ] ) ]
				: enabled.filter( ( o ) => o !== slug )
		);
	const ordered = [ ...designs.designs ].sort(
		( a, b ) => Number( b.recommended ) - Number( a.recommended )
	);

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Designs', 'wir-mittendrin' ) }
				description={ __(
					'A design defines colours, fonts, shapes, header and footer. Your content stays unchanged when you switch.',
					'wir-mittendrin'
				) }
			/>
			<EditingNotice screen="gestalten-designs" />
			<HelpBlock
				what={ __(
					'You choose one of the design worlds for your whole website.',
					'wir-mittendrin'
				) }
				effect={ __(
					'Colours, fonts, shapes, header and footer change. Texts, images, pages and menus stay the same.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'“Gemeinschaft” suits most organisations. Look at every design in the preview first.',
					'wir-mittendrin'
				) }
				where={ __(
					'On all pages of your website.',
					'wir-mittendrin'
				) }
				undo={ __(
					'Right after switching with “Undo”, or later by choosing the previous design again. Your changes are kept for each design.',
					'wir-mittendrin'
				) }
			/>
			<ul className="vw-design-grid">
				{ ordered.map( ( design ) => (
					<li
						key={ design.slug }
						className={
							'vw-design-card' +
							( design.active ? ' is-active' : '' )
						}
					>
						{ design.image && <img src={ design.image } alt="" /> }
						<div className="vw-design-card__body">
							<h2 className="vw-design-card__title">
								{ design.title }
								{ design.active && (
									<span className="vwa-badge vwa-badge--good">
										{ __( 'Active', 'wir-mittendrin' ) }
									</span>
								) }
								{ design.recommended && ! design.active && (
									<span className="vwa-badge">
										{ __(
											'Recommended',
											'wir-mittendrin'
										) }
									</span>
								) }
							</h2>
							<p>{ design.description }</p>
							{ design.suitableFor.length > 0 && (
								<p className="vw-muted">
									<strong>
										{ __(
											'Suitable for:',
											'wir-mittendrin'
										) }
									</strong>{ ' ' }
									{ design.suitableFor.join( ', ' ) }
								</p>
							) }
							{ design.hasSnapshot && ! design.active && (
								<p className="vw-muted">
									{ sprintf(
										/* translators: %s: date. */
										__(
											'Your earlier changes are saved (%s).',
											'wir-mittendrin'
										),
										formatTime( design.snapshotSaved )
									) }
								</p>
							) }
							<div className="vw-design-card__actions">
								<Button
									variant="secondary"
									onClick={ () => setPreview( design ) }
									aria-label={ sprintf(
										/* translators: %s: design name. */
										__( 'Preview of %s', 'wir-mittendrin' ),
										design.title
									) }
								>
									{ __( 'Preview', 'wir-mittendrin' ) }
								</Button>
								{ ! design.active && (
									<Button
										variant="primary"
										onClick={ () => setConfirm( design ) }
										isBusy={
											designs.busy &&
											confirm?.slug === design.slug
										}
										aria-label={ sprintf(
											/* translators: %s: design name. */
											__( 'Use %s', 'wir-mittendrin' ),
											design.title
										) }
									>
										{ __( 'Use', 'wir-mittendrin' ) }
									</Button>
								) }
							</div>
						</div>
					</li>
				) ) }
			</ul>

			{ active && (
				<section
					className="vw-card"
					aria-labelledby="vw-active-options"
				>
					<h2 id="vw-active-options" className="vw-card__title">
						{ sprintf(
							/* translators: %s: design name. */
							__( 'Settings of “%s”', 'wir-mittendrin' ),
							active.title
						) }
					</h2>
					<div id="vw-setting-layout-design_options">
						{ active.options.length === 0 && (
							<p className="vw-muted">
								{ __(
									'This design has no additional options.',
									'wir-mittendrin'
								) }
							</p>
						) }
						{ active.options.length > 0 && ! isExpert && (
							<p className="vw-muted">
								{ __(
									'This design offers additional options in expert mode.',
									'wir-mittendrin'
								) }
							</p>
						) }
						{ isExpert &&
							active.options.map( ( option ) => (
								<div key={ option.slug } className="vw-stack">
									<ToggleText
										label={ option.label }
										checked={ enabled.includes(
											option.slug
										) }
										on={ __( 'On', 'wir-mittendrin' ) }
										off={ __( 'Off', 'wir-mittendrin' ) }
										onChange={ ( on ) =>
											toggleOption( option.slug, on )
										}
										help={ option.description }
									/>
									{ option.contrastWarning &&
										option.sample &&
										enabled.includes( option.slug ) && (
											<ContrastLight
												foreground={
													option.sample.foreground
												}
												background={
													option.sample.background
												}
												against={ __(
													'the option colour',
													'wir-mittendrin'
												) }
											/>
										) }
								</div>
							) ) }
					</div>
					{ isExpert && active.options.length > 0 && (
						<SectionActions section={ layout } />
					) }
					<div className="vwa-action-bar">
						<div className="vwa-action-bar__main">
							<Button
								variant="secondary"
								href="#/gestalten/farben"
							>
								{ __(
									'Adjust colours and fonts',
									'wir-mittendrin'
								) }
							</Button>
						</div>
						<div className="vwa-action-bar__destructive">
							<Button
								variant="tertiary"
								isDestructive
								onClick={ () => setReset( true ) }
							>
								{ __( 'Reset design', 'wir-mittendrin' ) }
							</Button>
						</div>
					</div>
				</section>
			) }

			{ preview && (
				<Preview
					design={ preview }
					onClose={ () => setPreview( null ) }
					onUse={ () => {
						setPreview( null );
						setConfirm( preview );
					} }
				/>
			) }
			{ confirm && (
				<SwitchDialog
					design={ confirm }
					from={ active?.title ?? '' }
					summary={ summary }
					onConfirm={ async () => {
						const target = confirm;
						setConfirm( null );
						await designs.switchTo( target );
						layout.reload();
					} }
					onCancel={ () => setConfirm( null ) }
				/>
			) }
			{ reset && active && (
				<ConfirmDialog
					title={ sprintf(
						/* translators: %s: design name. */
						__( 'Reset “%s”?', 'wir-mittendrin' ),
						active.title
					) }
					confirmLabel={ __( 'Reset', 'wir-mittendrin' ) }
					isDestructive
					onConfirm={ async () => {
						setReset( false );
						await designs.reset( active );
					} }
					onCancel={ () => setReset( false ) }
				>
					<p>
						{ __(
							'Your colour, font and header changes in this design go back to the default. Content, menus and images stay unchanged. A backup is created automatically first.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}
