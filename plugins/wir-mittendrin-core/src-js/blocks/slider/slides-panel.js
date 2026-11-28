/**
 * Slide-Verwaltung (E06.04, E06.05, E06.09): Miniaturen, Sortieren per Ziehen und per
 * Schaltflächen (ohne Ziehen bedienbar), Vorschau, Duplizieren, Ausblenden.
 */
import { __, sprintf } from '@wordpress/i18n';
import { useSelect, useDispatch } from '@wordpress/data';
import { useState } from '@wordpress/element';
import {
	BlockPreview,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { Button, Modal, PanelBody } from '@wordpress/components';
import {
	arrowDown,
	arrowUp,
	copy,
	desktop,
	mobile,
	seen,
	unseen,
	fullscreen,
} from '@wordpress/icons';

/**
 * Große Vorschau einer Slide (E06.05): so breit wie auf einem Computer oder einem Smartphone.
 *
 * @param {Object}   props         Eigenschaften.
 * @param {Object}   props.slide   Slide-Block.
 * @param {string}   props.name    Name der Slide.
 * @param {Function} props.onClose Schließen.
 */
function SlidePreviewModal( { slide, name, onClose } ) {
	const [ device, setDevice ] = useState( 'desktop' );
	const width = device === 'desktop' ? 1200 : 390;
	return (
		<Modal
			title={ sprintf(
				/* translators: %s: Name der Slide. */
				__( 'Preview of %s', 'wir-mittendrin-core' ),
				name
			) }
			onRequestClose={ onClose }
			size="large"
			className="wm-slide-preview"
		>
			<div
				className="wm-slide-preview__devices"
				role="group"
				aria-label={ __( 'Screen size', 'wir-mittendrin-core' ) }
			>
				<Button
					icon={ desktop }
					isPressed={ device === 'desktop' }
					onClick={ () => setDevice( 'desktop' ) }
				>
					{ __( 'Computer', 'wir-mittendrin-core' ) }
				</Button>
				<Button
					icon={ mobile }
					isPressed={ device === 'mobile' }
					onClick={ () => setDevice( 'mobile' ) }
				>
					{ __( 'Smartphone', 'wir-mittendrin-core' ) }
				</Button>
			</div>
			<div
				className={ `wm-slide-preview__frame is-${ device }` }
				style={ { maxWidth: device === 'desktop' ? '100%' : '390px' } }
			>
				<BlockPreview
					blocks={ [ slide ] }
					viewportWidth={ width }
					additionalStyles={ [ { css: 'body{padding:0}' } ] }
				/>
			</div>
		</Modal>
	);
}

/**
 * Erstes Bild und erster Text einer Slide für die Miniatur.
 *
 * @param {Object} block Slide.
 * @return {{url:string,text:string}} Vorschau.
 */
export function slidePreview( block ) {
	let url = '';
	let text = '';
	const walk = ( blocks ) => {
		for ( const b of blocks ) {
			const a = b.attributes || {};
			if (
				! url &&
				( a.url || a.mediaUrl ) &&
				b.name !== 'core/button'
			) {
				url = a.url || a.mediaUrl;
			}
			if ( ! text ) {
				const value = a.content ?? a.title ?? '';
				const plain = String( value )
					.replace( /<[^>]+>/g, '' )
					.trim();
				if ( plain ) {
					text = plain.slice( 0, 60 );
				}
			}
			walk( b.innerBlocks || [] );
		}
	};
	walk( [ block ] );
	return { url, text };
}

export default function SlidesPanel( { clientId } ) {
	const slides = useSelect(
		( select ) => select( blockEditorStore ).getBlocks( clientId ),
		[ clientId ]
	);
	const {
		moveBlockToPosition,
		duplicateBlocks,
		updateBlockAttributes,
		selectBlock,
	} = useDispatch( blockEditorStore );
	const [ dragged, setDragged ] = useState( null );
	const [ preview, setPreview ] = useState( null );
	const move = ( id, to ) => {
		if ( to < 0 || to >= slides.length ) {
			return;
		}
		moveBlockToPosition( id, clientId, clientId, to );
	};

	return (
		<PanelBody title={ __( 'Slides', 'wir-mittendrin-core' ) }>
			<p className="wm-slider-inherit">
				{ __(
					'Drag to sort, or use the arrow buttons. Hidden slides stay saved but are not shown.',
					'wir-mittendrin-core'
				) }
			</p>
			<ol className="wm-slides">
				{ slides.map( ( slide, index ) => {
					const { url, text } = slidePreview( slide );
					const hidden = !! slide.attributes.isHidden;
					const name = sprintf(
						/* translators: %d: Nummer der Slide. */
						__( 'Slide %d', 'wir-mittendrin-core' ),
						index + 1
					);
					return (
						<li
							key={ slide.clientId }
							className={ `wm-slides__item${ hidden ? ' is-hidden' : '' }` }
							draggable
							onDragStart={ () => setDragged( slide.clientId ) }
							onDragOver={ ( e ) => e.preventDefault() }
							onDrop={ () => {
								if ( dragged && dragged !== slide.clientId ) {
									move( dragged, index );
								}
								setDragged( null );
							} }
						>
							<button
								type="button"
								className="wm-slides__thumb"
								onClick={ () => selectBlock( slide.clientId ) }
								aria-label={ sprintf(
									/* translators: %s: Name der Slide. */
									__(
										'Show %s in the editor',
										'wir-mittendrin-core'
									),
									name
								) }
							>
								{ url ? (
									<img src={ url } alt="" />
								) : (
									<span>{ index + 1 }</span>
								) }
							</button>
							<span className="wm-slides__text">
								<strong>{ name }</strong>
								{ hidden
									? ` · ${ __( 'hidden', 'wir-mittendrin-core' ) }`
									: '' }
								<br />
								{ text }
							</span>
							<span className="wm-slides__actions">
								<Button
									size="small"
									icon={ fullscreen }
									label={ __(
										'Large preview',
										'wir-mittendrin-core'
									) }
									onClick={ () =>
										setPreview( { slide, name } )
									}
								/>
								<Button
									size="small"
									icon={ arrowUp }
									label={ __(
										'Move earlier',
										'wir-mittendrin-core'
									) }
									disabled={ index === 0 }
									accessibleWhenDisabled
									onClick={ () =>
										move( slide.clientId, index - 1 )
									}
								/>
								<Button
									size="small"
									icon={ arrowDown }
									label={ __(
										'Move later',
										'wir-mittendrin-core'
									) }
									disabled={ index === slides.length - 1 }
									accessibleWhenDisabled
									onClick={ () =>
										move( slide.clientId, index + 1 )
									}
								/>
								<Button
									size="small"
									icon={ copy }
									label={ __(
										'Duplicate',
										'wir-mittendrin-core'
									) }
									onClick={ () =>
										duplicateBlocks(
											[ slide.clientId ],
											false
										)
									}
								/>
								<Button
									size="small"
									icon={ hidden ? unseen : seen }
									label={
										hidden
											? __(
													'Show slide',
													'wir-mittendrin-core'
												)
											: __(
													'Hide slide',
													'wir-mittendrin-core'
												)
									}
									isPressed={ hidden }
									onClick={ () =>
										updateBlockAttributes( slide.clientId, {
											isHidden: ! hidden,
										} )
									}
								/>
							</span>
						</li>
					);
				} ) }
			</ol>
			{ preview && (
				<SlidePreviewModal
					slide={ preview.slide }
					name={ preview.name }
					onClose={ () => setPreview( null ) }
				/>
			) }
		</PanelBody>
	);
}
