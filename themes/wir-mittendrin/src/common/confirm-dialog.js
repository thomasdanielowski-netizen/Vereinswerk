/**
 * Bestätigungsdialog für destruktive oder folgenreiche Aktionen (E5).
 * Eigene, stabile Komponente auf Basis von Modal (statt experimenteller Core-Komponente).
 */
import { Button, Flex, Modal } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export default function ConfirmDialog( {
	isOpen,
	title,
	children,
	confirmButtonText,
	cancelButtonText,
	isDestructive = false,
	onConfirm,
	onCancel,
} ) {
	if ( ! isOpen ) {
		return null;
	}
	return (
		<Modal
			title={ title || __( 'Please confirm', 'wir-mittendrin' ) }
			onRequestClose={ onCancel }
			size="medium"
		>
			<p>{ children }</p>
			<Flex justify="flex-end" gap={ 3 }>
				<Button variant="tertiary" onClick={ onCancel }>
					{ cancelButtonText || __( 'Cancel', 'wir-mittendrin' ) }
				</Button>
				<Button
					variant="primary"
					isDestructive={ isDestructive }
					onClick={ onConfirm }
				>
					{ confirmButtonText }
				</Button>
			</Flex>
		</Modal>
	);
}
