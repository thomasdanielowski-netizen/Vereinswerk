/**
 * Einheitliche Aktionslogik (Plan §10.1): Veröffentlichen, Entwurf speichern, Vorschau,
 * Verwerfen und – räumlich getrennt – Zurücksetzen/Löschen.
 */
import { __ } from '@wordpress/i18n';
import { Button } from '@wordpress/components';
import { check, seen } from '@wordpress/icons';

export default function ActionBar( {
	onPublish,
	onSaveDraft,
	onPreview,
	onDiscard,
	destructive,
	hasChanges = true,
	publishLabel,
	label,
} ) {
	return (
		<div
			className="vwa-action-bar"
			role="group"
			aria-label={ label ?? __( 'Actions', 'wir-mittendrin' ) }
		>
			<div className="vwa-action-bar__main">
				{ onPublish && (
					<Button
						variant="primary"
						icon={ check }
						onClick={ onPublish }
						accessibleWhenDisabled
						disabled={ ! hasChanges }
					>
						{ publishLabel ?? __( 'Publish', 'wir-mittendrin' ) }
					</Button>
				) }
				{ onSaveDraft && (
					<Button
						variant="secondary"
						onClick={ onSaveDraft }
						accessibleWhenDisabled
						disabled={ ! hasChanges }
					>
						{ __( 'Save draft', 'wir-mittendrin' ) }
					</Button>
				) }
				{ onPreview && (
					<Button
						variant="secondary"
						icon={ seen }
						onClick={ onPreview }
					>
						{ __( 'Preview', 'wir-mittendrin' ) }
					</Button>
				) }
				{ onDiscard && hasChanges && (
					<Button variant="tertiary" onClick={ onDiscard }>
						{ __( 'Discard changes', 'wir-mittendrin' ) }
					</Button>
				) }
			</div>
			{ destructive && (
				<div className="vwa-action-bar__destructive">
					<Button
						variant="tertiary"
						isDestructive
						onClick={ destructive.onClick }
					>
						{ destructive.label }
					</Button>
				</div>
			) }
		</div>
	);
}
