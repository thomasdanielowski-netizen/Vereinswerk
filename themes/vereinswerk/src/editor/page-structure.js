/**
 * Seitenaufbau-Panel (Spike S1, ADR-016).
 *
 * Zeigt die Abschnitte (Blöcke der obersten Ebene) einer Seite untereinander mit
 * Bezeichnung, kleiner Vorschau und Kurzbeschreibung. Alle Aktionen nutzen die
 * offiziellen Aktionen des Block-Editor-Stores – es gibt kein zweites Datenmodell;
 * Undo/Redo, Autosave und Revisionen funktionieren nativ.
 */
import { speak } from '@wordpress/a11y';
import {
	BlockPreview,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { getBlockType } from '@wordpress/blocks';
import { Button, Flex, FlexItem, VisuallyHidden } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { store as editorStore } from '@wordpress/editor';
import { useState } from '@wordpress/element';
import { __, sprintf, _n } from '@wordpress/i18n';
import {
	arrowDown,
	arrowUp,
	copy,
	plus,
	seen,
	trash,
	unseen,
} from '@wordpress/icons';
import { isHidden, summarizeBlock, withHidden } from './summary';
import ConfirmDialog from '../common/confirm-dialog';

function sectionLabel( block ) {
	return (
		block.attributes?.metadata?.name ||
		getBlockType( block.name )?.title ||
		block.name
	);
}

function describe( summary ) {
	const parts = [];
	if ( summary.heading ) {
		parts.push(
			sprintf(
				/* translators: %s: heading text */ __(
					'Heading “%s”',
					'vereinswerk'
				),
				summary.heading
			)
		);
	} else if ( summary.text ) {
		parts.push( summary.text );
	}
	if ( summary.images ) {
		parts.push(
			sprintf(
				/* translators: %d: number of images */ _n(
					'%d image',
					'%d images',
					summary.images,
					'vereinswerk'
				),
				summary.images
			)
		);
	}
	if ( summary.buttons ) {
		parts.push(
			sprintf(
				/* translators: %d: number of buttons */ _n(
					'%d button',
					'%d buttons',
					summary.buttons,
					'vereinswerk'
				),
				summary.buttons
			)
		);
	}
	return parts.join( ' · ' ) || __( 'Empty section', 'vereinswerk' );
}

function Section( { block, index, total, onDragStart, onDrop } ) {
	const {
		moveBlocksUp,
		moveBlocksDown,
		duplicateBlocks,
		removeBlocks,
		selectBlock,
		updateBlockAttributes,
	} = useDispatch( blockEditorStore );
	const [ confirmDelete, setConfirmDelete ] = useState( false );
	const label = sectionLabel( block );
	const hidden = isHidden( block );
	const summary = summarizeBlock( block );
	const position = sprintf(
		/* translators: 1: position, 2: total */ __(
			'Section %1$d of %2$d',
			'vereinswerk'
		),
		index + 1,
		total
	);

	const move = ( direction ) => {
		if ( direction < 0 ) {
			moveBlocksUp( [ block.clientId ] );
		} else {
			moveBlocksDown( [ block.clientId ] );
		}
		speak(
			sprintf(
				/* translators: 1: section name, 2: new position */
				__( '%1$s moved to position %2$d.', 'vereinswerk' ),
				label,
				index + 1 + direction
			)
		);
	};

	return (
		<li
			className={ 'vw-structure__item' + ( hidden ? ' is-hidden' : '' ) }
			draggable
			onDragStart={ ( event ) => onDragStart( event, block.clientId ) }
			onDragOver={ ( event ) => event.preventDefault() }
			onDrop={ ( event ) => onDrop( event, index ) }
			data-testid="vw-structure-item"
		>
			<button
				type="button"
				className="vw-structure__preview"
				onClick={ () => selectBlock( block.clientId ) }
				aria-label={ sprintf(
					/* translators: %s: section name */ __(
						'Edit section “%s”',
						'vereinswerk'
					),
					label
				) }
			>
				<div className="vw-structure__thumb" aria-hidden="true">
					<BlockPreview blocks={ [ block ] } viewportWidth={ 1200 } />
				</div>
			</button>
			<div className="vw-structure__body">
				<strong className="vw-structure__label">{ label }</strong>
				<VisuallyHidden>{ position }</VisuallyHidden>
				{ hidden && (
					<span className="vw-structure__badge">
						{ __( 'Hidden', 'vereinswerk' ) }
					</span>
				) }
				<p className="vw-structure__summary">{ describe( summary ) }</p>
				<Flex className="vw-structure__actions" gap={ 1 } wrap>
					<FlexItem>
						<Button
							size="small"
							icon={ arrowUp }
							label={ __( 'Move up', 'vereinswerk' ) }
							disabled={ index === 0 }
							accessibleWhenDisabled
							onClick={ () => move( -1 ) }
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ arrowDown }
							label={ __( 'Move down', 'vereinswerk' ) }
							disabled={ index === total - 1 }
							accessibleWhenDisabled
							onClick={ () => move( 1 ) }
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ copy }
							label={ __( 'Duplicate', 'vereinswerk' ) }
							onClick={ () =>
								duplicateBlocks( [ block.clientId ] )
							}
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ hidden ? seen : unseen }
							label={
								hidden
									? __( 'Show on the website', 'vereinswerk' )
									: __( 'Hide on the website', 'vereinswerk' )
							}
							onClick={ () => {
								updateBlockAttributes( block.clientId, {
									metadata: withHidden(
										block.attributes.metadata,
										! hidden
									),
								} );
								speak(
									hidden
										? __(
												'Section is visible again.',
												'vereinswerk'
											)
										: __(
												'Section is hidden on the website. It is kept on this page.',
												'vereinswerk'
											)
								);
							} }
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ trash }
							isDestructive
							label={ __( 'Delete', 'vereinswerk' ) }
							onClick={ () => setConfirmDelete( true ) }
						/>
					</FlexItem>
				</Flex>
			</div>
			<ConfirmDialog
				isOpen={ confirmDelete }
				isDestructive
				title={ __( 'Delete section?', 'vereinswerk' ) }
				confirmButtonText={ __( 'Delete section', 'vereinswerk' ) }
				cancelButtonText={ __( 'Keep section', 'vereinswerk' ) }
				onConfirm={ () => {
					removeBlocks( [ block.clientId ], false );
					setConfirmDelete( false );
					speak(
						__(
							'Section deleted. You can undo this with “Undo” (Ctrl+Z).',
							'vereinswerk'
						)
					);
				} }
				onCancel={ () => setConfirmDelete( false ) }
			>
				{ sprintf(
					/* translators: %s: section name */
					__(
						'Delete the section “%s”? You can undo this afterwards or restore an earlier version of the page.',
						'vereinswerk'
					),
					label
				) }
			</ConfirmDialog>
		</li>
	);
}

export default function PageStructure() {
	const blocks = useSelect( ( select ) => {
		const store = select( blockEditorStore );
		return store
			.getBlockOrder()
			.map( ( id ) => store.getBlock( id ) )
			.filter( Boolean );
	}, [] );
	const { moveBlockToPosition } = useDispatch( blockEditorStore );
	const { setIsInserterOpened } = useDispatch( editorStore );

	const onDragStart = ( event, clientId ) => {
		event.dataTransfer.effectAllowed = 'move';
		event.dataTransfer.setData( 'text/vw-section', clientId );
	};
	const onDrop = ( event, index ) => {
		event.preventDefault();
		const clientId = event.dataTransfer.getData( 'text/vw-section' );
		if ( clientId ) {
			moveBlockToPosition( clientId, '', '', index );
			speak(
				sprintf(
					/* translators: %d: position */ __(
						'Section moved to position %d.',
						'vereinswerk'
					),
					index + 1
				)
			);
		}
	};

	return (
		<div className="vw-structure">
			<p className="vw-structure__intro">
				{ __(
					'Here you see all sections of this page from top to bottom. Move, duplicate, hide or delete them – the content itself is edited directly on the page.',
					'vereinswerk'
				) }
			</p>
			{ blocks.length === 0 ? (
				<p className="vw-structure__empty">
					{ __(
						'This page has no sections yet. Add the first one with the button below.',
						'vereinswerk'
					) }
				</p>
			) : (
				<ol
					className="vw-structure__list"
					aria-label={ __( 'Sections of this page', 'vereinswerk' ) }
				>
					{ blocks.map( ( block, index ) => (
						<Section
							key={ block.clientId }
							block={ block }
							index={ index }
							total={ blocks.length }
							onDragStart={ onDragStart }
							onDrop={ onDrop }
						/>
					) ) }
				</ol>
			) }
			<Button
				variant="primary"
				icon={ plus }
				className="vw-structure__add"
				onClick={ () =>
					setIsInserterOpened( {
						rootClientId: undefined,
						insertionIndex: blocks.length,
						tab: 'patterns',
					} )
				}
			>
				{ __( 'Add section', 'vereinswerk' ) }
			</Button>
		</div>
	);
}
