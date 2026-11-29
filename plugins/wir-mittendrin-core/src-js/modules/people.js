/**
 * Panels „Person“ und „Partner“ (A21.02–10, A21.21, A22.02–08).
 */
import { __ } from '@wordpress/i18n';
import { Notice } from '@wordpress/components';
import { Text, Toggle } from './controls';

export function PersonPanel( { meta, set } ) {
	const badEmail =
		meta.wm_email && ! /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test( meta.wm_email );
	return (
		<div className="wm-meta-panel">
			<Text
				meta={ meta }
				set={ set }
				name="wm_role_title"
				label={ __( 'Role', 'wir-mittendrin-core' ) }
				help={ __(
					'For example “Chair” or “Treasurer”.',
					'wir-mittendrin-core'
				) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_email"
				type="email"
				label={ __( 'Email address', 'wir-mittendrin-core' ) }
			/>
			{ badEmail && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'This does not look like an email address.',
						'wir-mittendrin-core'
					) }
				</Notice>
			) }
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_publish_email"
				label={ __(
					'Show email address on the website',
					'wir-mittendrin-core'
				) }
				help={ __(
					'Only switch on if the person has agreed.',
					'wir-mittendrin-core'
				) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_phone"
				type="tel"
				label={ __( 'Phone number', 'wir-mittendrin-core' ) }
			/>
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_publish_phone"
				label={ __(
					'Show phone number on the website',
					'wir-mittendrin-core'
				) }
				help={ __(
					'Only switch on if the person has agreed.',
					'wir-mittendrin-core'
				) }
			/>
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_detail_page"
				label={ __(
					'Own page for this person',
					'wir-mittendrin-core'
				) }
				help={ __(
					'Off: the person only appears in team overviews.',
					'wir-mittendrin-core'
				) }
			/>
			<p className="wm-meta-hint">
				{ __(
					'Photo: “Set photo” in the sidebar. Order: “Order” under page attributes or by dragging in the list.',
					'wir-mittendrin-core'
				) }
			</p>
		</div>
	);
}

export function PartnerPanel( { meta, set } ) {
	return (
		<div className="wm-meta-panel">
			<Text
				meta={ meta }
				set={ set }
				name="wm_url"
				type="url"
				label={ __( 'Website', 'wir-mittendrin-core' ) }
			/>
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_link_enabled"
				label={ __(
					'Link logo to the website',
					'wir-mittendrin-core'
				) }
			/>
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_featured"
				label={ __( 'Highlight this partner', 'wir-mittendrin-core' ) }
				help={ __(
					'For example main sponsors: shown larger and first.',
					'wir-mittendrin-core'
				) }
			/>
			<p className="wm-meta-hint">
				{ __(
					'Logo: “Set logo” in the sidebar. Logos of different sizes are shown evenly.',
					'wir-mittendrin-core'
				) }
			</p>
		</div>
	);
}
