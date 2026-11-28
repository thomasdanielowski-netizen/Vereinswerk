/**
 * Fußbereich (A16): Aufbau als Bildkacheln und Link „Nach oben“. Die Inhalte (Kontakt,
 * Impressum-Links) kommen aus den Vereinsdaten und der Navigation.
 */
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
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

export default function FooterSettings() {
	const { config } = useApp();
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
				<WhereVisible
					where={ __( 'all pages, at the bottom', 'wir-mittendrin' ) }
					onShow={ () => openPreview( config.draftPreviewUrl ) }
				/>
			</section>
			<SectionActions section={ layout } />
		</>
	);
}
