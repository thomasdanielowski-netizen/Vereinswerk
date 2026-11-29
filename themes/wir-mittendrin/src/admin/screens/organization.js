/**
 * Vereinsdaten (A05, Kernel-Bereich `organization`): Name, Adresse, Kontakt, Bankverbindung.
 * Sie erscheinen im Kopf- und Fußbereich, bei Kontaktangaben und im Spendenbereich.
 */
import { __, sprintf } from '@wordpress/i18n';
import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import { HelpBlock, PageHeader } from '@wir-mittendrin/admin-ui';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingFields } from '../components/settings-fields';
import EditingNotice from '../components/editing-notice';

const GROUPS = () => [
	{
		id: 'name',
		title: __( 'Name and description', 'wir-mittendrin' ),
		names: [ 'name', 'description' ],
	},
	{
		id: 'address',
		title: __( 'Address', 'wir-mittendrin' ),
		names: [ 'street', 'postal_code', 'city' ],
	},
	{
		id: 'contact',
		title: __( 'Contact', 'wir-mittendrin' ),
		names: [ 'email', 'phone' ],
	},
	{
		id: 'hours',
		title: __( 'Opening hours', 'wir-mittendrin' ),
		names: [ 'opening_hours' ],
	},
	{
		id: 'social',
		title: __( 'Social media', 'wir-mittendrin' ),
		names: [
			'social_facebook',
			'social_instagram',
			'social_youtube',
			'social_mastodon',
		],
	},
	{
		id: 'bank',
		title: __( 'Bank details for donations', 'wir-mittendrin' ),
		names: [ 'account_holder', 'bank_name', 'iban', 'bic' ],
	},
	{
		id: 'legal',
		title: __( 'Legal', 'wir-mittendrin' ),
		names: [ 'imprint_page' ],
	},
];

/**
 * Auswahl für die Impressum-Seite: „Automatisch“ und alle Seiten (Entwürfe gekennzeichnet).
 *
 * @return {Object} Wert => Bezeichnung.
 */
function useImprintOptions() {
	const [ pages, setPages ] = useState( [] );
	useEffect( () => {
		apiFetch( {
			path: '/wp/v2/pages?per_page=100&status=publish,draft,private&orderby=title&order=asc&_fields=id,title,status',
		} )
			.then( setPages )
			.catch( () => setPages( [] ) );
	}, [] );
	const options = {
		0: __(
			'Automatic: the published page with the address /impressum/',
			'wir-mittendrin'
		),
	};
	for ( const page of pages ) {
		const title =
			page.title?.rendered?.replace( /<[^>]+>/g, '' ) ||
			__( '(no title)', 'wir-mittendrin' );
		options[ page.id ] =
			page.status === 'publish'
				? title
				: sprintf(
						/* translators: %s: page title. */
						__(
							'%s (draft – appears once published)',
							'wir-mittendrin'
						),
						title
					);
	}
	return options;
}

export default function Organization() {
	const section = useSection( 'organization' );
	const imprintOptions = useImprintOptions();
	if ( section.error ) {
		return (
			<LoadError message={ section.error } onRetry={ section.reload } />
		);
	}
	if ( ! section.state ) {
		return <Loading />;
	}
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage the website', 'wir-mittendrin' ) }
				title={ __( 'Organisation details', 'wir-mittendrin' ) }
				description={ section.state.meta?.description }
			/>
			<EditingNotice screen="verwalten-vereinsdaten" />
			<HelpBlock
				what={ __(
					'Name, address, contact and bank details of your organisation.',
					'wir-mittendrin'
				) }
				effect={ __(
					'The details appear automatically wherever they are used on your website.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'Use general contact addresses rather than personal ones.',
					'wir-mittendrin'
				) }
				where={ __(
					'In the header and footer, in contact sections and on the donation page.',
					'wir-mittendrin'
				) }
				undo={ __(
					'“Discard changes” before publishing; afterwards via the backups under “Tools”.',
					'wir-mittendrin'
				) }
			/>
			{ GROUPS().map( ( group ) => (
				<section
					key={ group.id }
					className="vw-card"
					aria-labelledby={ `vw-org-${ group.id }` }
				>
					<h2
						id={ `vw-org-${ group.id }` }
						className="vw-card__title"
					>
						{ group.title }
					</h2>
					<SettingFields
						section="organization"
						names={ group.names }
						state={ section }
						multiline={ [ 'description', 'opening_hours' ] }
						options={ { imprint_page: imprintOptions } }
					/>
				</section>
			) ) }
			<SectionActions section={ section } />
		</>
	);
}
