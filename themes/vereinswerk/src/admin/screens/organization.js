/**
 * Vereinsdaten (A05, Kernel-Bereich `organization`): Name, Adresse, Kontakt, Bankverbindung.
 * Sie erscheinen im Kopf- und Fußbereich, bei Kontaktangaben und im Spendenbereich.
 */
import { __ } from '@wordpress/i18n';
import { HelpBlock, PageHeader } from '@vereinswerk/admin-ui';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingFields } from '../components/settings-fields';
import EditingNotice from '../components/editing-notice';

const GROUPS = () => [
	{
		id: 'name',
		title: __( 'Name and description', 'vereinswerk' ),
		names: [ 'name', 'description' ],
	},
	{
		id: 'address',
		title: __( 'Address', 'vereinswerk' ),
		names: [ 'street', 'postal_code', 'city' ],
	},
	{
		id: 'contact',
		title: __( 'Contact', 'vereinswerk' ),
		names: [ 'email', 'phone' ],
	},
	{
		id: 'bank',
		title: __( 'Bank details for donations', 'vereinswerk' ),
		names: [ 'account_holder', 'bank_name', 'iban', 'bic' ],
	},
];

export default function Organization() {
	const section = useSection( 'organization' );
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
				eyebrow={ __( 'Manage the website', 'vereinswerk' ) }
				title={ __( 'Organisation details', 'vereinswerk' ) }
				description={ section.state.meta?.description }
			/>
			<EditingNotice screen="verwalten-vereinsdaten" />
			<HelpBlock
				what={ __(
					'Name, address, contact and bank details of your organisation.',
					'vereinswerk'
				) }
				effect={ __(
					'The details appear automatically wherever they are used on your website.',
					'vereinswerk'
				) }
				recommended={ __(
					'Use general contact addresses rather than personal ones.',
					'vereinswerk'
				) }
				where={ __(
					'In the header and footer, in contact sections and on the donation page.',
					'vereinswerk'
				) }
				undo={ __(
					'“Discard changes” before publishing; afterwards via the backups under “Tools”.',
					'vereinswerk'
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
						multiline={ [ 'description' ] }
					/>
				</section>
			) ) }
			<SectionActions section={ section } />
		</>
	);
}
