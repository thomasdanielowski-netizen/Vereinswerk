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
		button: { text: __( 'Use this image', 'vereinswerk' ) },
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
						? __( 'Replace image', 'vereinswerk' )
						: __( 'Choose image', 'vereinswerk' ) }
				</Button>
				{ imageUrl && onRemove && (
					<Button
						variant="tertiary"
						isDestructive
						onClick={ onRemove }
					>
						{ __( 'Remove', 'vereinswerk' ) }
					</Button>
				) }
			</div>
		</div>
	);
}
