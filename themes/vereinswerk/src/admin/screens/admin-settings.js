/**
 * Einstellungen der Verwaltung: Bedienmodus je Rolle (ADR-013). Administratorinnen und
 * Administratoren wählen ihren Modus immer selbst.
 */
import { __ } from '@wordpress/i18n';
import { HelpBlock, PageHeader } from '@vereinswerk/admin-ui';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingFields } from '../components/settings-fields';

export default function AdminSettingsScreen() {
	const section = useSection( 'admin' );
	if ( section.error ) {
		return (
			<LoadError message={ section.error } onRetry={ section.reload } />
		);
	}
	if ( ! section.state ) {
		return <Loading />;
	}
	const modes = {
		'': __( 'Everybody chooses', 'vereinswerk' ),
		beginner: __( 'Always beginner mode', 'vereinswerk' ),
		expert: __( 'Always expert mode', 'vereinswerk' ),
	};
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage the website', 'vereinswerk' ) }
				title={ __( 'Settings', 'vereinswerk' ) }
				description={ section.state.meta?.description }
			/>
			<HelpBlock
				what={ __(
					'Whether the people in your team may choose between beginner and expert mode.',
					'vereinswerk'
				) }
				effect={ __(
					'With a fixed mode, the switch in the header is replaced by a note.',
					'vereinswerk'
				) }
				recommended={ __(
					'“Everybody chooses” – beginner mode is the default anyway.',
					'vereinswerk'
				) }
				where={ __(
					'In the administration and in the editor of the people with this role.',
					'vereinswerk'
				) }
				undo={ __(
					'Set the choice back to “Everybody chooses”. Values are never deleted by a mode.',
					'vereinswerk'
				) }
			/>
			<section className="vw-card">
				<SettingFields
					section="admin"
					names={ [
						'mode_editor',
						'mode_author',
						'mode_contributor',
					] }
					state={ section }
					options={ {
						mode_editor: modes,
						mode_author: modes,
						mode_contributor: modes,
					} }
				/>
			</section>
			<SectionActions section={ section } />
		</>
	);
}
