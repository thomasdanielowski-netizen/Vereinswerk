/**
 * Slide-Verwaltung (E06.04, E06.05, E06.09): Miniaturen, Sortieren per Ziehen und per
 * Schaltflächen (ohne Ziehen bedienbar), Vorschau, Duplizieren, Ausblenden.
 */
import { __, sprintf } from '@wordpress/i18n';
import { useSelect, useDispatch } from '@wordpress/data';
import { useState } from '@wordpress/element';
import { store as blockEditorStore } from '@wordpress/block-editor';
import { Button, PanelBody } from '@wordpress/components';
import { arrowDown, arrowUp, copy, seen, unseen } from '@wordpress/icons';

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
		</PanelBody>
	);
}
