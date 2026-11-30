/**
 * Fassungen in Einfacher und Leichter Sprache (Ergänzung W07, Konzept Werkzeugleiste §11):
 * Zuordnung im Editor wie das SEO-Feld. Normale Seiten, keine eigenen Inhaltstypen.
 */
import { __ } from '@wordpress/i18n';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { PostPicker, useMeta } from './controls';

export function LanguageVersionsPanel() {
	const [ meta, set, postType ] = useMeta();
	if ( postType !== 'page' ) {
		return null;
	}
	const props = { meta, set, type: 'page' };
	return (
		<PluginDocumentSettingPanel
			name="wm-language-versions"
			title={ __(
				'Versions in other language forms',
				'wir-mittendrin-core'
			) }
		>
			<p className="wm-meta-help">
				{ __(
					'Visitors find these versions in the accessibility toolbar. Only published pages are shown. The version gets a link back to this page.',
					'wir-mittendrin-core'
				) }
			</p>
			<PostPicker
				{ ...props }
				name="wm_simple_language_page"
				label={ __(
					'This page in plain language',
					'wir-mittendrin-core'
				) }
			/>
			<PostPicker
				{ ...props }
				name="wm_easy_language_page"
				label={ __(
					'This page in easy-to-read language',
					'wir-mittendrin-core'
				) }
			/>
		</PluginDocumentSettingPanel>
	);
}
