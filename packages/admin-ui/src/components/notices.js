/**
 * Kurze Rückmeldungen nach Aktionen („Gespeichert“, „Rückgängig“), angekündigt über eine
 * aria-live-Region.
 *
 * Ersetzt die Snackbar aus @wordpress/components: Deren Schließen-Element hat ein Label, das
 * nicht zum sichtbaren Inhalt passt (axe: label-content-name-mismatch), und ohne explizites
 * Schließen wird die ganze Meldung zur Schaltfläche. Meldungen mit Aktion (z. B. „Rückgängig“)
 * bleiben stehen, bis sie geschlossen werden (WCAG 2.2.1); reine Hinweise verschwinden nach 8 s.
 */
import { __ } from '@wordpress/i18n';
import { Button } from '@wordpress/components';
import { useEffect } from '@wordpress/element';
import { close } from '@wordpress/icons';

function Notice( { notice, onRemove } ) {
	const hasActions = notice.actions?.length > 0;
	useEffect( () => {
		if ( hasActions ) {
			return undefined;
		}
		const timer = setTimeout( () => onRemove( notice.id ), 8000 );
		return () => clearTimeout( timer );
	}, [ hasActions, notice.id, onRemove ] );
	return (
		<div className="vwa-notice" data-testid="notice">
			<p className="vwa-notice__text">{ notice.content }</p>
			{ notice.actions?.map( ( action ) => (
				<Button
					key={ action.label }
					variant="link"
					className="vwa-notice__action"
					onClick={ () => {
						action.onClick();
						onRemove( notice.id );
					} }
				>
					{ action.label }
				</Button>
			) ) }
			<Button
				className="vwa-notice__close"
				icon={ close }
				size="small"
				label={ __( 'Close message', 'wir-mittendrin' ) }
				onClick={ () => onRemove( notice.id ) }
			/>
		</div>
	);
}

export default function Notices( { notices, onRemove } ) {
	return (
		<div
			className="vwa-notices"
			role="status"
			aria-live="polite"
			aria-atomic="false"
		>
			{ notices.map( ( notice ) => (
				<Notice
					key={ notice.id }
					notice={ notice }
					onRemove={ onRemove }
				/>
			) ) }
		</div>
	);
}
