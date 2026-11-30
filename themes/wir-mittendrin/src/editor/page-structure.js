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
import { getBlockType, serialize } from '@wordpress/blocks';
import {
	Button,
	CheckboxControl,
	Flex,
	FlexItem,
	Modal,
	TextControl,
	VisuallyHidden,
} from '@wordpress/components';
import { store as coreStore } from '@wordpress/core-data';
import { useDispatch, useSelect } from '@wordpress/data';
import { store as editorStore } from '@wordpress/editor';
import { useEffect, useState } from '@wordpress/element';
import { store as noticesStore } from '@wordpress/notices';
import { store as preferencesStore } from '@wordpress/preferences';
import { __, sprintf, _n } from '@wordpress/i18n';
import {
	arrowDown,
	arrowUp,
	backup,
	copy,
	plus,
	seen,
	symbol,
	trash,
	unseen,
} from '@wordpress/icons';
import { isHidden, summarizeBlock, withHidden } from './summary';
import ConfirmDialog from '../common/confirm-dialog';
import Library from './library';
import { insertionIndex } from './library-model';

const config = window.wirMittendrinEditor || {};

/* Blöcke, deren Aufbau im Einsteigermodus geschützt wird (nur Inhalte bearbeitbar, A06.10). */
export const SECTION_BLOCKS = [
	'core/group',
	'core/cover',
	'core/columns',
	'core/media-text',
];

/**
 * Einen Abschnitt als eigene Vorlage speichern (E01.13): nicht synchronisierte Vorlage
 * (wp_block), erscheint in der Bibliothek unter „Meine Vorlagen“.
 *
 * @param {Object}   props
 * @param {Object}   props.block   Abschnitt.
 * @param {string}   props.label   Bezeichnung.
 * @param {Function} props.onClose Schließen.
 */
function SaveAsTemplate( { block, label, onClose } ) {
	const [ title, setTitle ] = useState( label );
	const [ busy, setBusy ] = useState( false );
	const { saveEntityRecord } = useDispatch( coreStore );
	const { createSuccessNotice, createErrorNotice } =
		useDispatch( noticesStore );
	const save = async () => {
		setBusy( true );
		try {
			await saveEntityRecord(
				'postType',
				'wp_block',
				{
					title,
					content: serialize( [ block ] ),
					status: 'publish',
					wp_pattern_sync_status: 'unsynced',
				},
				{ throwOnError: true }
			);
			createSuccessNotice(
				sprintf(
					/* translators: %s: template name. */
					__(
						'Saved as template “%s”. You find it in the template library under “My templates”.',
						'wir-mittendrin'
					),
					title
				),
				{ type: 'snackbar' }
			);
			onClose();
		} catch ( e ) {
			createErrorNotice( e?.message ?? String( e ), {
				type: 'snackbar',
			} );
		} finally {
			setBusy( false );
		}
	};
	return (
		<Modal
			title={ __( 'Save section as template', 'wir-mittendrin' ) }
			onRequestClose={ onClose }
			size="small"
		>
			<form
				onSubmit={ ( event ) => {
					event.preventDefault();
					save();
				} }
			>
				<TextControl
					__nextHasNoMarginBottom
					label={ __( 'Name of the template', 'wir-mittendrin' ) }
					help={ __(
						'The section stays on this page. Changes to the template later do not affect pages where it is already used.',
						'wir-mittendrin'
					) }
					value={ title }
					onChange={ setTitle }
				/>
				<Flex
					justify="flex-end"
					className="vw-structure__modal-actions"
				>
					<Button variant="tertiary" onClick={ onClose }>
						{ __( 'Cancel', 'wir-mittendrin' ) }
					</Button>
					<Button
						variant="primary"
						type="submit"
						isBusy={ busy }
						disabled={ busy || ! title.trim() }
					>
						{ __( 'Save template', 'wir-mittendrin' ) }
					</Button>
				</Flex>
			</form>
		</Modal>
	);
}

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
					'wir-mittendrin'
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
					'wir-mittendrin'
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
					'wir-mittendrin'
				),
				summary.buttons
			)
		);
	}
	return parts.join( ' · ' ) || __( 'Empty section', 'wir-mittendrin' );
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
	const [ saveAs, setSaveAs ] = useState( false );
	const label = sectionLabel( block );
	const hidden = isHidden( block );
	const summary = summarizeBlock( block );
	const position = sprintf(
		/* translators: 1: position, 2: total */ __(
			'Section %1$d of %2$d',
			'wir-mittendrin'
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
				__( '%1$s moved to position %2$d.', 'wir-mittendrin' ),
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
						'wir-mittendrin'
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
						{ __( 'Hidden', 'wir-mittendrin' ) }
					</span>
				) }
				<p className="vw-structure__summary">{ describe( summary ) }</p>
				<Flex className="vw-structure__actions" gap={ 1 } wrap>
					<FlexItem>
						<Button
							size="small"
							icon={ arrowUp }
							label={ __( 'Move up', 'wir-mittendrin' ) }
							disabled={ index === 0 }
							accessibleWhenDisabled
							onClick={ () => move( -1 ) }
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ arrowDown }
							label={ __( 'Move down', 'wir-mittendrin' ) }
							disabled={ index === total - 1 }
							accessibleWhenDisabled
							onClick={ () => move( 1 ) }
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ copy }
							label={ __( 'Duplicate', 'wir-mittendrin' ) }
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
									? __(
											'Show on the website',
											'wir-mittendrin'
										)
									: __(
											'Hide on the website',
											'wir-mittendrin'
										)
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
												'wir-mittendrin'
											)
										: __(
												'Section is hidden on the website. It is kept on this page.',
												'wir-mittendrin'
											)
								);
							} }
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ symbol }
							label={ __( 'Save as template', 'wir-mittendrin' ) }
							onClick={ () => setSaveAs( true ) }
						/>
					</FlexItem>
					<FlexItem>
						<Button
							size="small"
							icon={ trash }
							isDestructive
							label={ __( 'Delete', 'wir-mittendrin' ) }
							onClick={ () => setConfirmDelete( true ) }
						/>
					</FlexItem>
				</Flex>
			</div>
			{ saveAs && (
				<SaveAsTemplate
					block={ block }
					label={ label }
					onClose={ () => setSaveAs( false ) }
				/>
			) }
			<ConfirmDialog
				isOpen={ confirmDelete }
				isDestructive
				title={ __( 'Delete section?', 'wir-mittendrin' ) }
				confirmButtonText={ __( 'Delete section', 'wir-mittendrin' ) }
				cancelButtonText={ __( 'Keep section', 'wir-mittendrin' ) }
				onConfirm={ () => {
					removeBlocks( [ block.clientId ], false );
					setConfirmDelete( false );
					speak(
						__(
							'Section deleted. You can undo this with “Undo” (Ctrl+Z).',
							'wir-mittendrin'
						)
					);
				} }
				onCancel={ () => setConfirmDelete( false ) }
			>
				{ sprintf(
					/* translators: %s: section name */
					__(
						'Delete the section “%s”? You can undo this afterwards or restore an earlier version of the page.',
						'wir-mittendrin'
					),
					label
				) }
			</ConfirmDialog>
		</li>
	);
}

/**
 * Layoutschutz aktiv? Nur im Einsteigermodus; dort standardmäßig an und im Seitenaufbau
 * abschaltbar (Editor-Einstellung `wir-mittendrin/protectLayout`). Im Expertenmodus nie.
 *
 * @param {Function} select `select` aus `useSelect`.
 * @return {boolean} Schutz an.
 */
export function isLayoutProtected( select ) {
	if ( config.mode !== 'beginner' ) {
		return false;
	}
	// Redakteure ohne Gestaltungsrechte: Schutz immer an (A34.21); entsperren nur im
	// Expertenmodus.
	if ( ! config.canUnlock ) {
		return true;
	}
	return (
		select( preferencesStore ).get( 'wir-mittendrin', 'protectLayout' ) ??
		true
	);
}

/**
 * Layoutschutz im Einsteigermodus (A06.10): Abschnitte nur inhaltlich bearbeitbar. Nutzt den
 * Bearbeitungsmodus des Block-Editors – am gespeicherten Inhalt ändert sich nichts.
 *
 * @param {Array}   blocks  Abschnitte.
 * @param {boolean} protect Schutz an.
 */
export function useLayoutProtection( blocks, protect ) {
	const { setBlockEditingMode, unsetBlockEditingMode } =
		useDispatch( blockEditorStore );
	const ids = blocks
		.filter( ( b ) => SECTION_BLOCKS.includes( b.name ) )
		.map( ( b ) => b.clientId )
		.join( ',' );
	useEffect( () => {
		const list = ids ? ids.split( ',' ) : [];
		if ( ! protect ) {
			return;
		}
		list.forEach( ( id ) => setBlockEditingMode( id, 'contentOnly' ) );
		return () => list.forEach( ( id ) => unsetBlockEditingMode( id ) );
	}, [ ids, protect, setBlockEditingMode, unsetBlockEditingMode ] );
}

export default function PageStructure() {
	const { blocks, order, selectedRoot, lastRevisionId, revisionsCount } =
		useSelect( ( select ) => {
			const store = select( blockEditorStore );
			const editor = select( editorStore );
			const ids = store.getBlockOrder();
			const selected = store.getSelectedBlockClientId();
			const parents = selected ? store.getBlockParents( selected ) : [];
			return {
				blocks: ids
					.map( ( id ) => store.getBlock( id ) )
					.filter( Boolean ),
				order: ids,
				selectedRoot: parents.length ? parents[ 0 ] : selected || '',
				lastRevisionId: editor.getCurrentPostLastRevisionId(),
				revisionsCount: editor.getCurrentPostRevisionsCount(),
			};
		}, [] );
	const { moveBlockToPosition, insertBlocks } =
		useDispatch( blockEditorStore );
	const { set: setPreference } = useDispatch( preferencesStore );
	const protect = useSelect( isLayoutProtected, [] );
	const [ libraryOpen, setLibraryOpen ] = useState( false );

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
						'wir-mittendrin'
					),
					index + 1
				)
			);
		}
	};

	const onInsert = ( inserted, item ) => {
		const named =
			inserted.length === 1 && ! inserted[ 0 ].attributes?.metadata?.name
				? [
						{
							...inserted[ 0 ],
							attributes: {
								...inserted[ 0 ].attributes,
								metadata: {
									...( inserted[ 0 ].attributes?.metadata ??
										{} ),
									name: item.title,
								},
							},
						},
					]
				: inserted;
		const index = insertionIndex( order, selectedRoot );
		insertBlocks( named, index, '', true );
		setLibraryOpen( false );
		speak(
			sprintf(
				/* translators: 1: template name, 2: position. */
				__(
					'“%1$s” was inserted as section %2$d. Existing sections stay unchanged.',
					'wir-mittendrin'
				),
				item.title,
				index + 1
			)
		);
	};

	return (
		<div className="vw-structure">
			<p className="vw-structure__intro">
				{ __(
					'Here you see all sections of this page from top to bottom. Move, duplicate, hide or delete them – the content itself is edited directly on the page.',
					'wir-mittendrin'
				) }
			</p>
			{ blocks.length === 0 ? (
				<p className="vw-structure__empty">
					{ __(
						'This page has no sections yet. Add the first one with the button below.',
						'wir-mittendrin'
					) }
				</p>
			) : (
				<ol
					className="vw-structure__list"
					aria-label={ __(
						'Sections of this page',
						'wir-mittendrin'
					) }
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
				onClick={ () => setLibraryOpen( true ) }
			>
				{ __( 'Add section', 'wir-mittendrin' ) }
			</Button>
			<p className="vw-structure__note">
				{ selectedRoot
					? __(
							'New sections are inserted below the selected section.',
							'wir-mittendrin'
						)
					: __(
							'New sections are inserted at the end of the page.',
							'wir-mittendrin'
						) }
			</p>
			{ config.mode === 'beginner' && config.canUnlock && (
				<CheckboxControl
					__nextHasNoMarginBottom
					className="vw-structure__protect"
					label={ __(
						'Protect the layout of sections',
						'wir-mittendrin'
					) }
					help={ __(
						'Texts and images stay editable; columns, spacing and the arrangement inside a section cannot be changed by accident.',
						'wir-mittendrin'
					) }
					checked={ !! protect }
					onChange={ ( on ) =>
						setPreference( 'wir-mittendrin', 'protectLayout', on )
					}
				/>
			) }
			{ revisionsCount > 0 && lastRevisionId && (
				<Button
					variant="link"
					icon={ backup }
					className="vw-structure__revisions"
					href={ `${ config.adminUrl ?? '/wp-admin/' }revision.php?revision=${ lastRevisionId }` }
				>
					{ __( 'Restore an earlier version', 'wir-mittendrin' ) }
				</Button>
			) }
			{ libraryOpen && (
				<Library
					onClose={ () => setLibraryOpen( false ) }
					onInsert={ onInsert }
				/>
			) }
		</div>
	);
}
