/**
 * Bild aus der Mediathek wählen (WordPress-Medienfenster, A15). Das bisherige Bild bleibt in
 * der Mediathek erhalten.
 */
import { Button } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * Medienfenster öffnen.
 *
 * @param {string}   title    Titel.
 * @param {Function} onSelect Erhält { id, url, alt }.
 */
export function openMedia( title, onSelect ) {
	if ( ! window.wp?.media ) {
		return;
	}
	const frame = window.wp.media( {
		title,
		library: { type: 'image' },
		multiple: false,
		button: { text: __( 'Use this image', 'wir-mittendrin' ) },
	} );
	frame.on( 'select', () => {
		const item = frame.state().get( 'selection' ).first().toJSON();
		onSelect( {
			id: item.id,
			url: item.sizes?.thumbnail?.url ?? item.url,
			alt: item.alt,
		} );
	} );
	frame.open();
}

/**
 * Mehrere Bilder aus der Mediathek wählen (Schnellstart Galerie, A07.24).
 *
 * @param {string}   title    Titel des Dialogs.
 * @param {Function} onSelect Erhält [{ id, url, alt }].
 */
export function openMediaMultiple( title, onSelect ) {
	if ( ! window.wp?.media ) {
		return;
	}
	const frame = window.wp.media( {
		title,
		library: { type: 'image' },
		multiple: 'add',
	} );
	frame.on( 'select', () => {
		onSelect(
			frame
				.state()
				.get( 'selection' )
				.toJSON()
				.map( ( item ) => ( {
					id: item.id,
					url: item.sizes?.thumbnail?.url || item.url,
					alt: item.alt || '',
				} ) )
		);
	} );
	frame.open();
}

export default function MediaPicker( {
	label,
	imageUrl,
	onSelect,
	onRemove,
	alt,
} ) {
	return (
		<div className="vw-logo-row">
			{ imageUrl ? (
				<img src={ imageUrl } alt={ alt } width="64" height="64" />
			) : (
				<span className="vw-logo-row__empty" aria-hidden="true" />
			) }
			<div className="vw-row">
				<Button
					variant="secondary"
					onClick={ () => openMedia( label, onSelect ) }
				>
					{ imageUrl
						? __( 'Replace image', 'wir-mittendrin' )
						: __( 'Choose image', 'wir-mittendrin' ) }
				</Button>
				{ imageUrl && onRemove && (
					<Button
						variant="tertiary"
						isDestructive
						onClick={ onRemove }
					>
						{ __( 'Remove', 'wir-mittendrin' ) }
					</Button>
				) }
			</div>
		</div>
	);
}
