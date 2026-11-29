/**
 * Bearbeitung der Moduldaten im Editor (Phase 6a, ADR-034): Seitenleisten-Panels je Inhaltstyp.
 * Die Daten sind registrierte Metadaten; gespeichert wird mit dem Beitrag (Beitragssperre gilt).
 */
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useMeta } from './controls';
import { ProjectPanel } from './projects';
import { EventPanel, RecurrencePanel } from './events';
import { PartnerPanel, PersonPanel } from './people';
import './editor.scss';

function ModulePanels() {
	const [ meta, set, postType ] = useMeta();
	const props = { meta, set };
	switch ( postType ) {
		case 'vw_project':
			return (
				<PluginDocumentSettingPanel
					name="wm-project"
					title={ __( 'Project details', 'wir-mittendrin-core' ) }
					initialOpen
				>
					<ProjectPanel { ...props } />
				</PluginDocumentSettingPanel>
			);
		case 'vw_event':
			return (
				<>
					<PluginDocumentSettingPanel
						name="wm-event"
						title={ __( 'Date and venue', 'wir-mittendrin-core' ) }
						initialOpen
					>
						<EventPanel { ...props } />
					</PluginDocumentSettingPanel>
					<PluginDocumentSettingPanel
						name="wm-recurrence"
						title={ __( 'Repetition', 'wir-mittendrin-core' ) }
					>
						<RecurrencePanel { ...props } />
					</PluginDocumentSettingPanel>
				</>
			);
		case 'vw_person':
			return (
				<PluginDocumentSettingPanel
					name="wm-person"
					title={ __( 'Person', 'wir-mittendrin-core' ) }
					initialOpen
				>
					<PersonPanel { ...props } />
				</PluginDocumentSettingPanel>
			);
		case 'vw_partner':
			return (
				<PluginDocumentSettingPanel
					name="wm-partner"
					title={ __( 'Partner', 'wir-mittendrin-core' ) }
					initialOpen
				>
					<PartnerPanel { ...props } />
				</PluginDocumentSettingPanel>
			);
	}
	return null;
}

registerPlugin( 'wir-mittendrin-modules', { render: ModulePanels } );
