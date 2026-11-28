/**
 * Einheitliche Aktionslogik (Plan §10.1): Veröffentlichen, Entwurf speichern, Vorschau,
 * Verwerfen und – räumlich getrennt – Zurücksetzen/Löschen.
 */
import { Button } from '@wordpress/components';
import { check, seen } from '@wordpress/icons';

export default function ActionBar( {
	onPublish,
	onSaveDraft,
	onPreview,
	onDiscard,
	destructive,
	hasChanges = true,
	publishLabel = 'Veröffentlichen',
	label = 'Aktionen',
} ) {
	return (
		<div className="vwa-action-bar" role="group" aria-label={ label }>
			<div className="vwa-action-bar__main">
				{ onPublish && (
					<Button
						variant="primary"
						icon={ check }
						onClick={ onPublish }
						accessibleWhenDisabled
						disabled={ ! hasChanges }
					>
						{ publishLabel }
					</Button>
				) }
				{ onSaveDraft && (
					<Button
						variant="secondary"
						onClick={ onSaveDraft }
						accessibleWhenDisabled
						disabled={ ! hasChanges }
					>
						Entwurf speichern
					</Button>
				) }
				{ onPreview && (
					<Button
						variant="secondary"
						icon={ seen }
						onClick={ onPreview }
					>
						Vorschau
					</Button>
				) }
				{ onDiscard && hasChanges && (
					<Button variant="tertiary" onClick={ onDiscard }>
						Änderungen verwerfen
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
