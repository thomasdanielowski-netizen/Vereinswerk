/**
 * Fußbereich (A16): Aufbau als Bildkacheln und Link „Nach oben“. Die Inhalte (Kontakt,
 * Impressum-Links) kommen aus den Vereinsdaten und der Navigation.
 */
import apiFetch from '@wordpress/api-fetch';
import { Button } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import {
	ChoiceTiles,
	HelpBlock,
	PageHeader,
	ToggleText,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { api } from '../api';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import { FooterScheme } from '../illustrations';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions, {
	Field,
	openPreview,
} from '../components/section-actions';
import EditingNotice from '../components/editing-notice';
import { SettingFields } from '../components/settings-fields';
import { openMediaMultiple } from '../components/media-picker';

/** Spaltenzahl der Fußbereich-Varianten (patterns/footer-*.php). */
const COLUMN_COUNT = {
	'1sp': 0,
	'2sp': 2,
	'3sp': 3,
	'4sp': 4,
	klassisch: 3,
	umfangreich: 4,
	kompakt: 0,
};

/**
 * Reihenfolge der Spalten (A16.23): Auf- und Ab-Schaltflächen statt Ziehen.
 *
 * @param {Object} props         Eigenschaften.
 * @param {Object} props.layout  useSection( 'layout' ).
 * @param {number} props.columns Spalten der gewählten Variante.
 */
/**
 * Partnerlogos für den Fußbereich (A16.19): Bilder aus der Mediathek (statisch bis zum Modul
 * „Partner“ in Phase 6).
 *
 * @param {Object} props        Eigenschaften.
 * @param {Object} props.layout useSection( 'layout' ).
 */
function PartnerLogos( { layout } ) {
	const ids = layout.values.footer_partner_logos ?? [];
	const [ thumbs, setThumbs ] = useState( {} );
	useEffect( () => {
		const missing = ids.filter( ( id ) => ! thumbs[ id ] );
		if ( missing.length === 0 ) {
			return;
		}
		apiFetch( {
			path: `/wp/v2/media?include=${ missing.join(
				','
			) }&per_page=12&_fields=id,source_url,alt_text,media_details`,
		} )
			.then( ( items ) =>
				setThumbs( ( prev ) => ( {
					...prev,
					...Object.fromEntries(
						items.map( ( m ) => [
							m.id,
							{
								url:
									m.media_details?.sizes?.thumbnail
										?.source_url ?? m.source_url,
								alt: m.alt_text,
							},
						] )
					),
				} ) )
			)
			.catch( () => {} );
	}, [ ids.join( ',' ) ] ); // eslint-disable-line react-hooks/exhaustive-deps
	return (
		<Field section="layout" name="footer_partner_logos" state={ layout }>
			<div className="vw-stack">
				<p className="vw-muted">
					{ layout.meta.footer_partner_logos?.help }
				</p>
				{ ids.length > 0 && (
					<ul className="vw-partner-logos">
						{ ids.map( ( id ) => (
							<li key={ id }>
								{ thumbs[ id ] && (
									<img
										src={ thumbs[ id ].url }
										alt={ thumbs[ id ].alt }
										width="64"
										height="64"
									/>
								) }
								<Button
									variant="tertiary"
									isDestructive
									size="compact"
									onClick={ () =>
										layout.change(
											'footer_partner_logos',
											ids.filter( ( i ) => i !== id )
										)
									}
								>
									{ __( 'Remove', 'wir-mittendrin' ) }
								</Button>
							</li>
						) ) }
					</ul>
				) }
				<p>
					<Button
						variant="secondary"
						onClick={ () =>
							openMediaMultiple(
								__( 'Choose partner logos', 'wir-mittendrin' ),
								( items ) => {
									setThumbs( ( prev ) => ( {
										...prev,
										...Object.fromEntries(
											items.map( ( m ) => [ m.id, m ] )
										),
									} ) );
									layout.change(
										'footer_partner_logos',
										[
											...new Set( [
												...ids,
												...items.map( ( m ) => m.id ),
											] ),
										].slice( 0, 12 )
									);
								}
							)
						}
					>
						{ __( 'Add partner logos', 'wir-mittendrin' ) }
					</Button>
				</p>
			</div>
		</Field>
	);
}

export function FooterOrder( { layout, columns } ) {
	if ( columns < 2 ) {
		return (
			<p className="vw-muted">
				{ __(
					'The chosen layout has only one column; the order cannot be changed.',
					'wir-mittendrin'
				) }
			</p>
		);
	}
	const labels = {};
	for ( let n = 1; n <= columns; n++ ) {
		labels[ n ] =
			n === 1
				? __( 'Column 1 (left in the layout)', 'wir-mittendrin' )
				: sprintf(
						/* translators: %d: number of the column. */
						__( 'Column %d', 'wir-mittendrin' ),
						n
					);
	}
	const stored = String( layout.values.footer_order || '' )
		.split( ',' )
		.filter( ( n ) => labels[ n ] );
	const order = [
		...stored,
		...Object.keys( labels ).filter( ( n ) => ! stored.includes( n ) ),
	];
	const move = ( index, delta ) => {
		const next = [ ...order ];
		const [ item ] = next.splice( index, 1 );
		next.splice( index + delta, 0, item );
		save( next );
	};
	// Ziehen mit der Maus (A16.23); die Schaltflächen bleiben der Weg per Tastatur.
	const drop = ( event, target ) => {
		event.preventDefault();
		const from = order.indexOf(
			event.dataTransfer.getData( 'text/plain' )
		);
		if ( from < 0 || from === target ) {
			return;
		}
		move( from, target - from );
	};
	const save = ( next ) => {
		const value = next.join( ',' );
		const natural = Object.keys( labels ).join( ',' );
		layout.change( 'footer_order', value === natural ? '' : value );
	};
	return (
		<Field section="layout" name="footer_order" state={ layout }>
			<fieldset className="vw-footer-order">
				<legend>{ layout.meta.footer_order?.label }</legend>
				<p className="vw-muted">{ layout.meta.footer_order?.help }</p>
				<ol className="vw-footer-order__list">
					{ order.map( ( n, i ) => (
						<li
							key={ n }
							className="vw-footer-order__item"
							draggable
							onDragStart={ ( event ) => {
								event.dataTransfer.setData( 'text/plain', n );
								event.dataTransfer.effectAllowed = 'move';
							} }
							onDragOver={ ( event ) => event.preventDefault() }
							onDrop={ ( event ) => drop( event, i ) }
						>
							<span
								className="vw-footer-order__handle"
								aria-hidden="true"
							>
								⋮⋮
							</span>
							<span>{ labels[ n ] }</span>
							<Button
								size="small"
								variant="secondary"
								disabled={ i === 0 }
								accessibleWhenDisabled
								label={ sprintf(
									/* translators: %s: column of the footer. */
									__( 'Move “%s” up', 'wir-mittendrin' ),
									labels[ n ]
								) }
								onClick={ () => move( i, -1 ) }
							>
								{ __( 'Up', 'wir-mittendrin' ) }
							</Button>
							<Button
								size="small"
								variant="secondary"
								disabled={ i === order.length - 1 }
								accessibleWhenDisabled
								label={ sprintf(
									/* translators: %s: column of the footer. */
									__( 'Move “%s” down', 'wir-mittendrin' ),
									labels[ n ]
								) }
								onClick={ () => move( i, 1 ) }
							>
								{ __( 'Down', 'wir-mittendrin' ) }
							</Button>
						</li>
					) ) }
				</ol>
			</fieldset>
		</Field>
	);
}

export default function FooterSettings() {
	const { config, isExpert } = useApp();
	const layout = useSection( 'layout' );
	const [ info, setInfo ] = useState( null );
	useEffect( () => {
		api( '/designs' )
			.then( ( data ) =>
				setInfo( {
					active: data.designs.find( ( d ) => d.active ),
					labels: data.variants.footer,
				} )
			)
			.catch( () => setInfo( { active: null, labels: {} } ) );
	}, [] );

	if ( layout.error ) {
		return <LoadError message={ layout.error } onRetry={ layout.reload } />;
	}
	if ( ! layout.state || ! info ) {
		return <Loading />;
	}
	const recommended = info.active?.footer?.slug ?? '4sp';
	const current = layout.values.footer_variant || recommended;
	const slugs = Object.keys( info.labels ).sort(
		( a, b ) => ( b === recommended ) - ( a === recommended )
	);

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Footer', 'wir-mittendrin' ) }
				description={ __(
					'Layout of the area at the bottom of every page. Contact details come from the organisation details.',
					'wir-mittendrin'
				) }
			/>
			<EditingNotice screen="gestalten-fussbereich" />
			<HelpBlock
				what={ __(
					'How the footer is arranged and whether there is a link back to the top.',
					'wir-mittendrin'
				) }
				effect={ __(
					'The footer changes on all pages at the same time.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'The layout recommended by the design.',
					'wir-mittendrin'
				) }
				where={ __(
					'At the very bottom of every page.',
					'wir-mittendrin'
				) }
				undo={ __(
					'“Discard changes” or “Restore default”.',
					'wir-mittendrin'
				) }
			/>
			<section className="vw-card" aria-labelledby="vw-footer-layout">
				<h2 id="vw-footer-layout" className="vw-card__title">
					{ __( 'Layout', 'wir-mittendrin' ) }
				</h2>
				<Field
					section="layout"
					name="footer_variant"
					state={ layout }
					defaultLabel={ info.labels[ recommended ] }
				>
					<ChoiceTiles
						label={ __( 'Layout of the footer', 'wir-mittendrin' ) }
						hideLabel
						columns={ 2 }
						size="small"
						value={ current }
						onChange={ ( value ) =>
							layout.change(
								'footer_variant',
								value === recommended ? '' : value
							)
						}
						options={ slugs.map( ( slug ) => ( {
							value: slug,
							label: info.labels[ slug ],
							badge:
								slug === recommended
									? __( 'Recommended', 'wir-mittendrin' )
									: undefined,
							preview: <FooterScheme variant={ slug } />,
						} ) ) }
					/>
				</Field>
				<Field section="layout" name="footer_top_link" state={ layout }>
					<ToggleText
						label={ __( 'Link “Back to top”', 'wir-mittendrin' ) }
						checked={ !! layout.values.footer_top_link }
						on={ __( 'Visible', 'wir-mittendrin' ) }
						off={ __( 'Hidden', 'wir-mittendrin' ) }
						onChange={ ( on ) =>
							layout.change( 'footer_top_link', on )
						}
						help={ layout.meta.footer_top_link?.help }
					/>
				</Field>
				{ isExpert && (
					<FooterOrder
						layout={ layout }
						columns={ COLUMN_COUNT[ current ] ?? 0 }
					/>
				) }
				<WhereVisible
					where={ __( 'all pages, at the bottom', 'wir-mittendrin' ) }
					onShow={ () => openPreview( config.draftPreviewUrl ) }
				/>
			</section>
			<section className="vw-card" aria-labelledby="vw-footer-elements">
				<h2 id="vw-footer-elements" className="vw-card__title">
					{ __( 'Elements in the footer', 'wir-mittendrin' ) }
				</h2>
				<p className="vw-muted">
					{ __(
						'Switch individual elements on or off. Contents such as address, opening hours and social media come from the organisation details.',
						'wir-mittendrin'
					) }
				</p>
				<SettingFields
					section="layout"
					state={ layout }
					names={ [
						'footer_show_logo',
						'footer_show_description',
						'footer_show_address',
						'footer_show_contact',
						'footer_show_hours',
						'footer_show_nav',
						'footer_show_social',
						'footer_show_bank',
						'footer_show_donation',
						...( layout.values.footer_show_donation
							? [ 'footer_donation_text' ]
							: [] ),
						'footer_show_newsletter',
						...( layout.values.footer_show_newsletter
							? [ 'footer_newsletter_url' ]
							: [] ),
						'footer_show_partners',
						'footer_show_legal',
						'footer_show_copyright',
					] }
					multiline={ [ 'footer_donation_text' ] }
					options={ {
						footer_show_logo: {
							'': __( 'As in the layout', 'wir-mittendrin' ),
							an: __( 'Show', 'wir-mittendrin' ),
							aus: __( 'Hide', 'wir-mittendrin' ),
						},
					} }
				/>
				{ isExpert && layout.values.footer_show_partners && (
					<PartnerLogos layout={ layout } />
				) }
			</section>
			<SectionActions section={ layout } />
		</>
	);
}
