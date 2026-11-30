/**
 * Prüfungen vor dem Veröffentlichen im Editor (Plan §9, A29.25–27, A14.31/32, Phase 4b-2).
 *
 * Zeigt verständliche Hinweise im Veröffentlichen-Dialog. Nichts wird blockiert; jeder Hinweis
 * führt mit „Zeigen“ zur betroffenen Stelle.
 */
import {
	InspectorControls,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { Button, Notice, PanelBody } from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import { store as coreStore } from '@wordpress/core-data';
import { useDispatch, useSelect } from '@wordpress/data';
import { PluginPrePublishPanel, store as editorStore } from '@wordpress/editor';
import { addFilter } from '@wordpress/hooks';
import { __, sprintf } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { imageHints, runChecks } from './checks';

const config = window.wirMittendrinEditor || {};

/**
 * Verständlicher Text zu einem Hinweis.
 *
 * @param {Object} issue Hinweis.
 */
export function issueText( issue ) {
	switch ( issue.type ) {
		case 'alt':
			return __(
				'An image has no description (alternative text). People who cannot see the image need it – describe in a few words what can be seen.',
				'wir-mittendrin'
			);
		case 'placeholder':
			return __(
				'A placeholder image from a template has not been replaced yet.',
				'wir-mittendrin'
			);
		case 'placeholder-text':
			return __(
				'A text placeholder from a template has not been completed yet (text in square brackets). Replace it with your own information or delete the paragraph.',
				'wir-mittendrin'
			);
		case 'placeholder-download':
			return __(
				'A download list still contains sample entries without a file. Choose your own files from the media library or remove the entries.',
				'wir-mittendrin'
			);
		case 'heading-empty':
			return __( 'A heading is empty.', 'wir-mittendrin' );
		case 'heading-h1':
			return __(
				'There is more than one main heading (H1). The page title is already the main heading – use “Heading 2” for sections.',
				'wir-mittendrin'
			);
		case 'heading-skip':
			return sprintf(
				/* translators: 1: previous heading level, 2: new heading level. */
				__(
					'A heading level is skipped (from H%1$d to H%2$d). Screen readers use headings like a table of contents – go down one level at a time.',
					'wir-mittendrin'
				),
				issue.from,
				issue.to
			);
		case 'link-empty':
			return __(
				'A link or button does not lead anywhere yet. Add the target address or remove the button.',
				'wir-mittendrin'
			);
		case 'pdf':
			return __(
				'A link leads to a PDF file. PDFs are often hard to read on smartphones and with screen readers – if possible, also put the most important content on the page itself.',
				'wir-mittendrin'
			);
		case 'contrast':
			return sprintf(
				/* translators: %s: contrast ratio. */
				__(
					'Text and background colour of an element have too little contrast (%s : 1). Many people find this hard to read – choose a darker or lighter colour.',
					'wir-mittendrin'
				),
				issue.ratio.toFixed( 1 ).replace( '.', ',' )
			);
		case 'long-text':
			return __(
				'A paragraph is very long. Short paragraphs with one idea each are easier to read.',
				'wir-mittendrin'
			);
		case 'fixed-size':
			return __(
				'An area has a fixed height in pixels. With larger text (accessibility toolbar or browser zoom) the text in it may not fit – better use a minimum height or no height at all.',
				'wir-mittendrin'
			);
		case 'button-no-text':
			return __(
				'A button has no text. Screen readers then only announce “button” – write what happens on click.',
				'wir-mittendrin'
			);
		case 'link-no-text':
			return __(
				'A link has no visible text (for example an image without description). Screen readers cannot say where it leads – add a text or describe the image.',
				'wir-mittendrin'
			);
		case 'iframe-title':
			return __(
				'An embedded frame in an HTML block has no title. Add a title attribute with a short description, for example “Map of our club rooms”.',
				'wir-mittendrin'
			);
		case 'card-long':
			return __(
				'This text is much longer than in the other cards of the row. Nothing is cut off, but the cards look uneven – shorten it or put the details on a separate page.',
				'wir-mittendrin'
			);
	}
	return '';
}

function useIssues() {
	return useSelect( ( select ) => {
		const blocks = select( blockEditorStore ).getBlocks();
		const settings = select( blockEditorStore ).getSettings();
		const palette = {};
		( settings.colors ?? [] ).forEach( ( c ) => {
			palette[ c.slug ] = c.color;
		} );
		const editor = select( editorStore );
		const isFront =
			editor.getCurrentPostType() === 'page' &&
			config.frontPageId &&
			editor.getCurrentPostId() === config.frontPageId;
		return runChecks( blocks, { titleIsH1: ! isFront, palette } );
	}, [] );
}

function PrePublishChecks() {
	const issues = useIssues();
	const { selectBlock } = useDispatch( blockEditorStore );
	return (
		<PluginPrePublishPanel
			title={ __( 'Before publishing', 'wir-mittendrin' ) }
			initialOpen
			className="vw-prepublish"
		>
			{ issues.length === 0 ? (
				<p className="vw-prepublish__ok">
					{ __(
						'Everything looks good: images have descriptions, headings are in order and links lead somewhere.',
						'wir-mittendrin'
					) }
				</p>
			) : (
				<>
					<p>
						{ __(
							'A few hints – you can publish anyway and fix them later.',
							'wir-mittendrin'
						) }
					</p>
					<ul className="vw-prepublish__list">
						{ issues.map( ( issue, i ) => (
							<li
								key={ `${ issue.type }-${ issue.clientId }-${ i }` }
							>
								<span>{ issueText( issue ) }</span>
								<Button
									variant="link"
									onClick={ () =>
										selectBlock( issue.clientId )
									}
								>
									{ __( 'Show', 'wir-mittendrin' ) }
								</Button>
							</li>
						) ) }
					</ul>
				</>
			) }
		</PluginPrePublishPanel>
	);
}

registerPlugin( 'wir-mittendrin-prepublish', {
	render: PrePublishChecks,
} );

/* A14.31: Hinweise zu Bildgröße, Dateigröße und Format direkt am Bild. */
const HINT_TEXT = () => ( {
	'large-file': __(
		'This image file is large and makes the page load slowly, especially on smartphones. Recommended: a JPG or WebP file under 500 KB.',
		'wir-mittendrin'
	),
	'too-small': __(
		'This image is small for this width and may look blurry. Recommended: at least 1600 pixels wide for full width, 1200 pixels for wide.',
		'wir-mittendrin'
	),
	'png-photo': __(
		'Photos are usually much smaller as JPG or WebP than as PNG.',
		'wir-mittendrin'
	),
} );

const withImageHints = createHigherOrderComponent(
	( BlockEdit ) =>
		function WirMittendrinImageHints( props ) {
			const id = props.name === 'core/image' ? props.attributes.id : 0;
			const media = useSelect(
				( select ) =>
					id && props.isSelected
						? select( coreStore ).getMedia( id, {
								context: 'view',
							} )
						: null,
				[ id, props.isSelected ]
			);
			const hints = media
				? imageHints(
						{
							filesize: media.media_details?.filesize,
							width: media.media_details?.width,
							mime: media.mime_type,
						},
						props.attributes.align
					)
				: [];
			return (
				<>
					<BlockEdit { ...props } />
					{ props.isSelected && hints.length > 0 && (
						<InspectorControls>
							<PanelBody
								title={ __( 'Image hints', 'wir-mittendrin' ) }
								className="vw-image-hints"
							>
								{ hints.map( ( hint ) => (
									<Notice
										key={ hint }
										status="warning"
										isDismissible={ false }
									>
										{ HINT_TEXT()[ hint ] }
									</Notice>
								) ) }
							</PanelBody>
						</InspectorControls>
					) }
				</>
			);
		},
	'withWirMittendrinImageHints'
);
addFilter( 'editor.BlockEdit', 'wir-mittendrin/image-hints', withImageHints );
