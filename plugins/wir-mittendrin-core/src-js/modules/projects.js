/**
 * Panel „Projektangaben“ (A18.03–18).
 */
import { __ } from '@wordpress/i18n';
import {
	Button,
	Notice,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { MediaUpload, MediaUploadCheck } from '@wordpress/block-editor';
import { useDispatch, useSelect } from '@wordpress/data';
import { store as coreStore } from '@wordpress/core-data';
import { store as editorStore } from '@wordpress/editor';
import { Money, PostList, PostPicker, Text, Toggle } from './controls';

export function ProjectPanel( { meta, set } ) {
	const statusTerms = useSelect(
		( select ) =>
			select( coreStore ).getEntityRecords(
				'taxonomy',
				'vw_project_status',
				{ per_page: 20, _fields: 'id,name,slug' }
			) || [],
		[]
	);
	const status = useSelect(
		( select ) =>
			select( editorStore ).getEditedPostAttribute(
				'vw_project_status'
			) || [],
		[]
	);
	const { editPost } = useDispatch( editorStore );
	const links = meta.wm_links || [];
	const gallery = meta.wm_gallery || [];
	const endBeforeStart =
		meta.wm_start_date &&
		meta.wm_end_date &&
		meta.wm_end_date < meta.wm_start_date;
	const tooMuch =
		meta.wm_funding_goal > 0 &&
		meta.wm_funding_raised > meta.wm_funding_goal;
	return (
		<div className="wm-meta-panel">
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Status', 'wir-mittendrin-core' ) }
				value={ String( status[ 0 ] || '' ) }
				options={ [
					{ value: '', label: '—' },
					...statusTerms.map( ( t ) => ( {
						value: String( t.id ),
						label: t.name,
					} ) ),
				] }
				onChange={ ( v ) =>
					editPost( { vw_project_status: v ? [ Number( v ) ] : [] } )
				}
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_start_date"
				type="date"
				label={ __( 'Start date', 'wir-mittendrin-core' ) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_end_date"
				type="date"
				label={ __( 'End date', 'wir-mittendrin-core' ) }
				help={ __( 'Optional.', 'wir-mittendrin-core' ) }
			/>
			{ endBeforeStart && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'The end date is before the start date.',
						'wir-mittendrin-core'
					) }
				</Notice>
			) }
			<Money
				meta={ meta }
				set={ set }
				name="wm_funding_goal"
				label={ __(
					'Funding goal in euros (optional)',
					'wir-mittendrin-core'
				) }
				help={ __(
					'Only with a goal does a progress bar appear. Enter real figures only.',
					'wir-mittendrin-core'
				) }
			/>
			<Money
				meta={ meta }
				set={ set }
				name="wm_funding_raised"
				label={ __(
					'Already raised in euros (optional)',
					'wir-mittendrin-core'
				) }
			/>
			{ tooMuch && (
				<Notice status="info" isDismissible={ false }>
					{ __(
						'More than the goal has been raised. The bar shows 100 %, the text shows the real amount.',
						'wir-mittendrin-core'
					) }
				</Notice>
			) }
			<Text
				meta={ meta }
				set={ set }
				name="wm_donation_url"
				type="url"
				label={ __(
					'Donation link for this project',
					'wir-mittendrin-core'
				) }
				help={ __(
					'For example your donation page or an external donation platform.',
					'wir-mittendrin-core'
				) }
			/>
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_featured"
				label={ __( 'Highlight this project', 'wir-mittendrin-core' ) }
				help={ __(
					'Highlighted projects appear in the large “featured project” areas.',
					'wir-mittendrin-core'
				) }
			/>
			<PostPicker
				meta={ meta }
				set={ set }
				name="wm_contact_person"
				type="vw_person"
				label={ __( 'Contact person', 'wir-mittendrin-core' ) }
				help={ __(
					'From “Team”. Contact details only appear if they are released there.',
					'wir-mittendrin-core'
				) }
			/>
			<PostList
				meta={ meta }
				set={ set }
				name="wm_partners"
				type="vw_partner"
				label={ __( 'Partners involved', 'wir-mittendrin-core' ) }
			/>
			<fieldset className="wm-meta-list">
				<legend>
					{ __( 'External links', 'wir-mittendrin-core' ) }
				</legend>
				{ links.map( ( link, i ) => (
					<div className="wm-meta-link" key={ i }>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Link text', 'wir-mittendrin-core' ) }
							value={ link.label || '' }
							onChange={ ( label ) =>
								set(
									'wm_links',
									links.map( ( l, j ) =>
										j === i ? { ...l, label } : l
									)
								)
							}
						/>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							type="url"
							label={ __(
								'Address (URL)',
								'wir-mittendrin-core'
							) }
							value={ link.url || '' }
							onChange={ ( url ) =>
								set(
									'wm_links',
									links.map( ( l, j ) =>
										j === i ? { ...l, url } : l
									)
								)
							}
						/>
						<Button
							size="small"
							variant="tertiary"
							isDestructive
							onClick={ () =>
								set(
									'wm_links',
									links.filter( ( l, j ) => j !== i )
								)
							}
						>
							{ __( 'Remove link', 'wir-mittendrin-core' ) }
						</Button>
					</div>
				) ) }
				<Button
					variant="secondary"
					onClick={ () =>
						set( 'wm_links', [ ...links, { label: '', url: '' } ] )
					}
				>
					{ __( 'Add link', 'wir-mittendrin-core' ) }
				</Button>
			</fieldset>
			<MediaUploadCheck>
				<fieldset className="wm-meta-list">
					<legend>
						{ __( 'Picture gallery', 'wir-mittendrin-core' ) }
					</legend>
					<p>
						{ gallery.length
							? /* translators: %d: Anzahl Bilder. */
								`${ gallery.length } ${ __( 'pictures', 'wir-mittendrin-core' ) }`
							: __( 'No pictures yet.', 'wir-mittendrin-core' ) }
					</p>
					<MediaUpload
						allowedTypes={ [ 'image' ] }
						multiple
						gallery
						value={ gallery }
						onSelect={ ( items ) =>
							set(
								'wm_gallery',
								items.map( ( item ) => item.id )
							)
						}
						render={ ( { open } ) => (
							<Button variant="secondary" onClick={ open }>
								{ gallery.length
									? __(
											'Edit gallery',
											'wir-mittendrin-core'
										)
									: __(
											'Choose pictures',
											'wir-mittendrin-core'
										) }
							</Button>
						) }
					/>
				</fieldset>
			</MediaUploadCheck>
		</div>
	);
}
