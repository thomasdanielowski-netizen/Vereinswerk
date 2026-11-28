/**
 * Statusband für Entwürfe (Plan §10.1).
 */
import { __ } from '@wordpress/i18n';
import { Button } from '@wordpress/components';
import { draftLabel } from '../logic';

export default function DraftBanner( {
	count,
	onPreview,
	onPublish,
	onDiscard,
} ) {
	if ( ! count ) {
		return null;
	}
	return (
		<div className="vwa-draft-banner" role="status">
			<span className="vwa-draft-banner__dot" aria-hidden="true" />
			<span className="vwa-draft-banner__text">
				{ draftLabel( count ) }
			</span>
			<span className="vwa-draft-banner__actions">
				{ onPreview && (
					<Button variant="link" onClick={ onPreview }>
						{ __( 'View preview', 'wir-mittendrin' ) }
					</Button>
				) }
				{ onPublish && (
					<Button variant="link" onClick={ onPublish }>
						{ __( 'Publish', 'wir-mittendrin' ) }
					</Button>
				) }
				{ onDiscard && (
					<Button variant="link" onClick={ onDiscard }>
						{ __( 'Discard', 'wir-mittendrin' ) }
					</Button>
				) }
			</span>
		</div>
	);
}
