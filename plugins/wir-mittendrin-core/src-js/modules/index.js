/**
 * Bearbeitung der Moduldaten im Editor (Phase 6a, ADR-034): Seitenleisten-Panels je Inhaltstyp.
 * Die Daten sind registrierte Metadaten; gespeichert wird mit dem Beitrag (Beitragssperre gilt).
 */
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect } from '@wordpress/element';
import { useMeta } from './controls';
import { ProjectPanel } from './projects';
import { EventPanel, RecurrencePanel } from './events';
import { PartnerPanel, PersonPanel } from './people';
import { FormPanel } from './forms';
import { SeoPanel } from './seo';
import { LanguageVersionsPanel } from './language-versions';
import './editor.scss';

const MAIN = {
	vw_project: 'wm-project',
	vw_event: 'wm-event',
	vw_person: 'wm-person',
	vw_partner: 'wm-partner',
	vw_form: 'wm-form',
};

function SearchPanel() {
	const [ meta, set ] = useMeta();
	if ( ! window.wirMittendrinSeo?.active ) {
		return null;
	}
	return (
		<PluginDocumentSettingPanel
			name="wm-seo"
			title={ __( 'Search engines', 'wir-mittendrin-core' ) }
		>
			<SeoPanel meta={ meta } set={ set } />
		</PluginDocumentSettingPanel>
	);
}

function ModulePanels() {
	const [ meta, set, postType ] = useMeta();
	const props = { meta, set };
	// Das wichtigste Panel ist beim Öffnen des Editors aufgeklappt (die Angaben sollen nicht
	// übersehen werden); danach gilt, was die Person auf- oder zuklappt.
	const panel = MAIN[ postType ]
		? `wir-mittendrin-modules/${ MAIN[ postType ] }`
		: '';
	const opened = useSelect(
		( select ) =>
			panel ? select( editorStore ).isEditorPanelOpened( panel ) : true,
		[ panel ]
	);
	const { toggleEditorPanelOpened } = useDispatch( editorStore );
	useEffect( () => {
		if ( panel && ! opened ) {
			toggleEditorPanelOpened( panel );
		}
		// Nur beim ersten Anzeigen.
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [ panel ] );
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
		case 'vw_form':
			return (
				<PluginDocumentSettingPanel
					name="wm-form"
					title={ __( 'Sending and storing', 'wir-mittendrin-core' ) }
					initialOpen
				>
					<FormPanel { ...props } />
				</PluginDocumentSettingPanel>
			);
	}
	return null;
}

registerPlugin( 'wir-mittendrin-modules', { render: ModulePanels } );
registerPlugin( 'wir-mittendrin-seo', { render: SearchPanel } );
registerPlugin( 'wir-mittendrin-language-versions', {
	render: LanguageVersionsPanel,
} );
