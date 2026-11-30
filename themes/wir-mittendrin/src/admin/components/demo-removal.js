/**
 * Demo- und Beispielinhalte sicher entfernen (ADR-021, Q2.01–06): Vorschau mit Liste,
 * Inhalte in den Papierkorb, Bilder erst nach einer zweiten Bestätigung, geänderte oder
 * anderswo verwendete Einträge „als eigenen Inhalt übernehmen“.
 */
import { Button } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { ConfirmDialog } from '@wir-mittendrin/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';

function reasonText( item ) {
	if ( item.reason === 'changed' ) {
		return __( 'changed by you', 'wir-mittendrin' );
	}
	if ( item.usedIn?.length ) {
		return sprintf(
			/* translators: %s: list of places. */
			__( 'used in: %s', 'wir-mittendrin' ),
			item.usedIn.join( ', ' )
		);
	}
	return __( 'still used', 'wir-mittendrin' );
}

function ItemList( { items, limit = 8 } ) {
	return (
		<ul className="vw-list vw-list--compact">
			{ items.slice( 0, limit ).map( ( item ) => (
				<li key={ item.id }>
					<span>
						{ item.edit ? (
							<a href={ item.edit }>{ item.title }</a>
						) : (
							item.title
						) }{ ' ' }
						<span className="vw-muted">
							{ item.type }
							{ item.reason && item.reason !== 'remove'
								? ` · ${ reasonText( item ) }`
								: '' }
						</span>
					</span>
				</li>
			) ) }
			{ items.length > limit && (
				<li className="vw-muted">
					{ sprintf(
						/* translators: %d: number of further entries. */
						__( 'and %d more', 'wir-mittendrin' ),
						items.length - limit
					) }
				</li>
			) }
		</ul>
	);
}

/**
 * Entfernen in zwei Schritten.
 *
 * @param {Object}   props
 * @param {string}   props.set    Set-Kennung (z. B. modules-v1).
 * @param {string}   props.label  Beschriftung des Knopfs.
 * @param {Function} props.onDone Nach jedem Schritt (Neu laden).
 */
export default function DemoRemoval( { set, label, onDone } ) {
	const { notify } = useApp();
	const [ preview, setPreview ] = useState( null );
	const [ result, setResult ] = useState( null );
	const [ confirmMedia, setConfirmMedia ] = useState( false );
	const [ busy, setBusy ] = useState( false );

	const open = async () => {
		setBusy( true );
		try {
			setPreview( await api( `/demo/${ set }/removal` ) );
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
		setBusy( false );
	};

	const remove = async () => {
		setPreview( null );
		setBusy( true );
		try {
			const data = await api( `/demo/${ set }/remove`, {
				method: 'POST',
			} );
			setResult( data );
			notify(
				sprintf(
					/* translators: %d: number of entries. */
					_n(
						'%d entry moved to the trash.',
						'%d entries moved to the trash.',
						data.removed,
						'wir-mittendrin'
					),
					data.removed
				)
			);
			onDone?.();
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
		setBusy( false );
	};

	const removeMedia = async () => {
		setConfirmMedia( false );
		setBusy( true );
		try {
			const data = await api( `/demo/${ set }/remove-media`, {
				method: 'POST',
				data: { confirm: true },
			} );
			setResult( { ...result, media: [], mediaKept: data.kept } );
			notify(
				sprintf(
					/* translators: %d: number of images. */
					_n(
						'%d image deleted.',
						'%d images deleted.',
						data.removed,
						'wir-mittendrin'
					),
					data.removed
				)
			);
			onDone?.();
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
		setBusy( false );
	};

	const adopt = async () => {
		setBusy( true );
		try {
			const data = await api( '/demo/entries/adopt', {
				method: 'POST',
				data: { ids: result.kept.map( ( k ) => k.id ) },
			} );
			setResult( { ...result, kept: [] } );
			notify(
				sprintf(
					/* translators: %d: number of entries. */
					_n(
						'%d entry is now your own content.',
						'%d entries are now your own content.',
						data.adopted,
						'wir-mittendrin'
					),
					data.adopted
				)
			);
			onDone?.();
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		}
		setBusy( false );
	};

	return (
		<div className="vw-stack">
			{ ! result && (
				<div>
					<Button
						variant="secondary"
						isDestructive
						isBusy={ busy }
						disabled={ busy }
						onClick={ open }
					>
						{ label }
					</Button>
				</div>
			) }
			{ result?.kept?.length > 0 && (
				<div className="vw-stack">
					<p>
						{ __(
							'These entries were kept because you changed them or they are still used:',
							'wir-mittendrin'
						) }
					</p>
					<ItemList items={ result.kept } limit={ 20 } />
					<div>
						<Button
							variant="secondary"
							disabled={ busy }
							onClick={ adopt }
						>
							{ __(
								'Keep them as my own content',
								'wir-mittendrin'
							) }
						</Button>
					</div>
				</div>
			) }
			{ result?.media?.length > 0 && (
				<div className="vw-stack">
					<p>
						{ sprintf(
							/* translators: %d: number of images. */
							_n(
								'%d image of the sample content is no longer used. It stays in the media library until you delete it.',
								'%d images of the sample content are no longer used. They stay in the media library until you delete them.',
								result.media.length,
								'wir-mittendrin'
							),
							result.media.length
						) }
					</p>
					<div>
						<Button
							variant="secondary"
							isDestructive
							disabled={ busy }
							onClick={ () => setConfirmMedia( true ) }
						>
							{ __( 'Delete unused images…', 'wir-mittendrin' ) }
						</Button>
					</div>
				</div>
			) }
			{ preview && (
				<ConfirmDialog
					title={ __( 'Remove sample content?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Move to trash', 'wir-mittendrin' ) }
					isDestructive
					onConfirm={ remove }
					onCancel={ () => setPreview( null ) }
				>
					{ preview.remove.length ? (
						<>
							<p>
								{ sprintf(
									/* translators: %d: number of entries. */
									_n(
										'%d unchanged entry goes to the trash. You can restore it from there.',
										'%d unchanged entries go to the trash. You can restore them from there.',
										preview.remove.length,
										'wir-mittendrin'
									),
									preview.remove.length
								) }
							</p>
							<ItemList items={ preview.remove } />
						</>
					) : (
						<p>
							{ __(
								'There is nothing that can be removed without risk.',
								'wir-mittendrin'
							) }
						</p>
					) }
					{ preview.kept.length > 0 && (
						<>
							<p>{ __( 'These stay:', 'wir-mittendrin' ) }</p>
							<ItemList items={ preview.kept } />
						</>
					) }
					{ preview.media.length > 0 && (
						<p className="vw-muted">
							{ __(
								'Images are deleted only in a second step after you confirm again.',
								'wir-mittendrin'
							) }
						</p>
					) }
				</ConfirmDialog>
			) }
			{ confirmMedia && (
				<ConfirmDialog
					title={ __( 'Delete unused images?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Delete images', 'wir-mittendrin' ) }
					isDestructive
					onConfirm={ removeMedia }
					onCancel={ () => setConfirmMedia( false ) }
				>
					<p>
						{ __(
							'The images are deleted for good. Pages you later restore from the trash will then show no images.',
							'wir-mittendrin'
						) }
					</p>
					<ItemList items={ result.media } />
				</ConfirmDialog>
			) }
		</div>
	);
}
