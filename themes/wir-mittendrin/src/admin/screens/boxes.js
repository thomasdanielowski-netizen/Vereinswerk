/**
 * Boxen und Inhaltsabschnitte (Ergänzung 4, ADR-019): globale Gestaltung aller Karten mit
 * Vererbungsanzeige. Abweichungen einzelner Seiten werden angezeigt und im Editor der Seite
 * zurückgesetzt (dort mit Rückgängig und Revision); von hier aus werden keine Inhalte verändert.
 * Szenarien 07, 16, 17.
 */
import { Button } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import {
	ChoiceTiles,
	HelpBlock,
	InheritanceBadge,
	PageHeader,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { api } from '../api';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions, {
	Field,
	openPreview,
} from '../components/section-actions';
import EditingNotice from '../components/editing-notice';

const RADII = { '': 10, eckig: 2, leicht: 8, rund: 16 };
const PROPERTY = () => ( {
	background: __( 'background colour', 'wir-mittendrin' ),
	text: __( 'text colour', 'wir-mittendrin' ),
	fontSize: __( 'font size', 'wir-mittendrin' ),
	padding: __( 'inner spacing', 'wir-mittendrin' ),
	margin: __( 'outer spacing', 'wir-mittendrin' ),
	radius: __( 'corners', 'wir-mittendrin' ),
	border: __( 'border', 'wir-mittendrin' ),
	shadow: __( 'shadow', 'wir-mittendrin' ),
	aspectRatio: __( 'aspect ratio', 'wir-mittendrin' ),
} );

const demo = ( look, radius ) => (
	<span
		className={ `vw-box-demo vw-box-demo--${ look || 'schatten' }` }
		style={ { borderRadius: radius } }
	>
		<span />
		<span />
	</span>
);

function Usage() {
	const [ usage, setUsage ] = useState( null );
	useEffect( () => {
		api( '/usage' )
			.then( setUsage )
			.catch( () => setUsage( { cards: [] } ) );
	}, [] );
	if ( ! usage ) {
		return <Loading />;
	}
	const elements = usage.cards.reduce( ( sum, c ) => sum + c.elements, 0 );
	const overridden = usage.cards.flatMap( ( c ) =>
		c.overridden.map( ( item ) => ( { ...item, style: c.label } ) )
	);
	const names = PROPERTY();
	return (
		<>
			<WhereVisible
				where={ sprintf(
					/* translators: %d: number of cards. */
					_n(
						'%d card on your pages',
						'%d cards on your pages',
						elements,
						'wir-mittendrin'
					),
					elements
				) }
			/>
			{ overridden.length ? (
				<>
					<p className="vw-muted">
						{ __(
							'These pages contain cards with their own design. They do not change with the global setting.',
							'wir-mittendrin'
						) }
					</p>
					<div className="vw-table-wrap">
						<table className="vw-table">
							<thead>
								<tr>
									<th scope="col">
										{ __( 'Page', 'wir-mittendrin' ) }
									</th>
									<th scope="col">
										{ __( 'Card style', 'wir-mittendrin' ) }
									</th>
									<th scope="col">
										{ __(
											'Own setting',
											'wir-mittendrin'
										) }
									</th>
									<th scope="col">
										<span className="screen-reader-text">
											{ __( 'Action', 'wir-mittendrin' ) }
										</span>
									</th>
								</tr>
							</thead>
							<tbody>
								{ overridden.map( ( item ) => (
									<tr key={ `${ item.id }-${ item.style }` }>
										<td>{ item.title }</td>
										<td>{ item.style }</td>
										<td>
											{ item.properties
												.map( ( p ) => names[ p ] ?? p )
												.join( ', ' ) }
										</td>
										<td>
											<InheritanceBadge
												isGlobal={ false }
											/>{ ' ' }
											<Button
												variant="link"
												href={ item.editUrl }
											>
												{ __(
													'Open page',
													'wir-mittendrin'
												) }
											</Button>
										</td>
									</tr>
								) ) }
							</tbody>
						</table>
					</div>
					<p className="vw-muted">
						{ __(
							'In the page, select the card and choose “Use global setting” in the panel “Design of this element”.',
							'wir-mittendrin'
						) }
					</p>
				</>
			) : (
				<p>
					<span className="vwa-badge vwa-badge--good">
						{ __( 'All consistent', 'wir-mittendrin' ) }
					</span>{ ' ' }
					{ __(
						'All cards use the global setting.',
						'wir-mittendrin'
					) }
				</p>
			) }
		</>
	);
}

export default function Boxes() {
	const { config } = useApp();
	const layout = useSection( 'layout' );
	if ( layout.error ) {
		return <LoadError message={ layout.error } onRetry={ layout.reload } />;
	}
	if ( ! layout.state ) {
		return <Loading />;
	}
	const v = layout.values;
	const standard = __( 'Standard', 'wir-mittendrin' );
	const design = __( 'Design', 'wir-mittendrin' );

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Boxes and sections', 'wir-mittendrin' ) }
				description={ __(
					'The look of all cards and boxes on your website. Single sections can differ from it.',
					'wir-mittendrin'
				) }
			/>
			<EditingNotice screen="gestalten-boxen" />
			<HelpBlock
				what={ __(
					'How cards and boxes look on all pages.',
					'wir-mittendrin'
				) }
				effect={ __(
					'All cards change, except those you designed individually on a page.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'The default of the design. Individual deviations only if a section should stand out.',
					'wir-mittendrin'
				) }
				where={ __(
					'On all pages with cards, e.g. “What we do” on the home page.',
					'wir-mittendrin'
				) }
				undo={ __(
					'“Restore default”; single sections with “Use global setting” in the page.',
					'wir-mittendrin'
				) }
			/>
			<section className="vw-card" aria-labelledby="vw-global">
				<h2 id="vw-global" className="vw-card__title">
					{ __( 'Global setting', 'wir-mittendrin' ) }{ ' ' }
					<InheritanceBadge isGlobal />
				</h2>
				<div className="vw-stack">
					<Field
						section="layout"
						name="card_look"
						state={ layout }
						defaultLabel={ __(
							'look of the design',
							'wir-mittendrin'
						) }
					>
						<ChoiceTiles
							label={ __( 'Appearance', 'wir-mittendrin' ) }
							columns={ 5 }
							size="small"
							value={ v.card_look }
							onChange={ ( value ) =>
								layout.change( 'card_look', value )
							}
							options={ [
								{
									value: '',
									label: standard,
									badge: design,
									preview: demo( '', RADII[ v.card_radius ] ),
								},
								{
									value: 'flaeche',
									label: __(
										'Coloured area',
										'wir-mittendrin'
									),
									preview: demo(
										'flaeche',
										RADII[ v.card_radius ]
									),
								},
								{
									value: 'rahmen',
									label: __(
										'With border',
										'wir-mittendrin'
									),
									preview: demo(
										'rahmen',
										RADII[ v.card_radius ]
									),
								},
								{
									value: 'schatten',
									label: __(
										'With shadow',
										'wir-mittendrin'
									),
									preview: demo(
										'schatten',
										RADII[ v.card_radius ]
									),
								},
								{
									value: 'ohne',
									label: __( 'Plain', 'wir-mittendrin' ),
									preview: demo(
										'ohne',
										RADII[ v.card_radius ]
									),
								},
							] }
						/>
					</Field>
					<Field
						section="layout"
						name="card_radius"
						state={ layout }
						defaultLabel={ __(
							'corners of the design',
							'wir-mittendrin'
						) }
					>
						<ChoiceTiles
							label={ __( 'Corners', 'wir-mittendrin' ) }
							columns={ 4 }
							size="small"
							value={ v.card_radius }
							onChange={ ( value ) =>
								layout.change( 'card_radius', value )
							}
							options={ [
								{
									value: '',
									label: standard,
									badge: design,
									preview: demo( v.card_look, RADII[ '' ] ),
								},
								{
									value: 'eckig',
									label: __( 'Square', 'wir-mittendrin' ),
									preview: demo( v.card_look, RADII.eckig ),
								},
								{
									value: 'leicht',
									label: __(
										'Slightly rounded',
										'wir-mittendrin'
									),
									preview: demo( v.card_look, RADII.leicht ),
								},
								{
									value: 'rund',
									label: __( 'Round', 'wir-mittendrin' ),
									preview: demo( v.card_look, RADII.rund ),
								},
							] }
						/>
					</Field>
					<Field
						section="layout"
						name="card_spacing"
						state={ layout }
						defaultLabel={ __(
							'spacing of the design',
							'wir-mittendrin'
						) }
					>
						<ChoiceTiles
							label={ __( 'Inner spacing', 'wir-mittendrin' ) }
							columns={ 4 }
							size="small"
							value={ v.card_spacing }
							onChange={ ( value ) =>
								layout.change( 'card_spacing', value )
							}
							options={ [
								{
									value: '',
									label: standard,
									badge: design,
									preview: (
										<span
											className="vw-pad-demo"
											style={ { '--p': '10px' } }
										/>
									),
								},
								{
									value: 'kompakt',
									label: __( 'Compact', 'wir-mittendrin' ),
									preview: (
										<span
											className="vw-pad-demo"
											style={ { '--p': '4px' } }
										/>
									),
								},
								{
									value: 'normal',
									label: __( 'Normal', 'wir-mittendrin' ),
									preview: (
										<span
											className="vw-pad-demo"
											style={ { '--p': '10px' } }
										/>
									),
								},
								{
									value: 'grosszuegig',
									label: __( 'Generous', 'wir-mittendrin' ),
									preview: (
										<span
											className="vw-pad-demo"
											style={ { '--p': '16px' } }
										/>
									),
								},
							] }
						/>
					</Field>
				</div>
				<Button
					variant="link"
					onClick={ () => openPreview( config.draftPreviewUrl ) }
				>
					{ __( 'Show in the preview', 'wir-mittendrin' ) }
				</Button>
			</section>
			<section className="vw-card" aria-labelledby="vw-overrides">
				<h2 id="vw-overrides" className="vw-card__title">
					{ __( 'Sections with their own design', 'wir-mittendrin' ) }
				</h2>
				<Usage />
			</section>
			<SectionActions section={ layout } />
		</>
	);
}
