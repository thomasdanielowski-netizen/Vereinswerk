/**
 * Module (Plugin „Wir-mittendrin Core“, Bereich `modules`): Funktionen ein- und ausschalten. Inhalte
 * bleiben beim Ausschalten erhalten.
 */
import { __ } from '@wordpress/i18n';
import { HelpBlock, PageHeader } from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingFields } from '../components/settings-fields';

export default function Modules() {
	const { config } = useApp();
	const section = useSection( 'modules' );
	if ( ! config.pluginActive ) {
		return (
			<div className="vw-card vw-card--pad">
				<p>
					{ __(
						'Modules are provided by the companion plugin “Wir-mittendrin Core”. Activate it to use projects, events, team and more.',
						'wir-mittendrin'
					) }
				</p>
			</div>
		);
	}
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
				title={
					section.state.meta?.label ??
					__( 'Modules', 'wir-mittendrin' )
				}
				description={ section.state.meta?.description }
			/>
			<HelpBlock
				what={ __(
					'Which functions your website offers.',
					'wir-mittendrin'
				) }
				effect={ __(
					'Switched-off functions disappear from the administration and the website. Content remains saved.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'Only switch on what you really use. That keeps the administration clear.',
					'wir-mittendrin'
				) }
				where={ __(
					'In the administration menu and on the pages that use the function.',
					'wir-mittendrin'
				) }
				undo={ __(
					'Simply switch the module on again; nothing is lost.',
					'wir-mittendrin'
				) }
			/>
			<section className="vw-card">
				<SettingFields
					section="modules"
					names={ Object.keys( section.meta ) }
					state={ section }
				/>
			</section>
			<SectionActions section={ section } />
		</>
	);
}
