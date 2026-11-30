/**
 * Sicherheitsabfrage mit Klartext über die Folgen (Plan §10.1). Basis: Theme-Komponente aus Phase 2.
 */
import { __ } from '@wordpress/i18n';
import { Button, Modal } from '@wordpress/components';

export default function ConfirmDialog( {
	title,
	children,
	confirmLabel,
	cancelLabel,
	onConfirm,
	onCancel,
	isDestructive = false,
	size = 'medium',
} ) {
	return (
		<Modal
			title={ title }
			onRequestClose={ onCancel }
			size={ size }
			className="vwa-confirm"
		>
			<div className="vwa-confirm__body">{ children }</div>
			<div className="vwa-confirm__actions">
				<Button variant="tertiary" onClick={ onCancel }>
					{ cancelLabel ?? __( 'Cancel', 'wir-mittendrin' ) }
				</Button>
				<Button
					variant="primary"
					isDestructive={ isDestructive }
					onClick={ onConfirm }
				>
					{ confirmLabel }
				</Button>
			</div>
		</Modal>
	);
}
