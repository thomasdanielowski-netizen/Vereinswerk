/**
 * Konflikt beim Speichern (ADR-022, Q1.03): verständliche Erklärung und zwei Wege.
 */
import { Button, Notice } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { formatTime } from '../hooks/use-section';

export default function Conflict( { conflict, onKeepMine, onReload } ) {
	if ( ! conflict ) {
		return null;
	}
	return (
		<Notice
			status="warning"
			isDismissible={ false }
			className="vw-conflict"
		>
			<p>
				<strong>
					{ __( 'Changed in the meantime', 'wir-mittendrin' ) }
				</strong>
			</p>
			<p>{ conflict.message }</p>
			{ conflict.changedAt && (
				<p className="vw-muted">{ formatTime( conflict.changedAt ) }</p>
			) }
			<div className="vw-row">
				<Button variant="primary" onClick={ onKeepMine }>
					{ __( 'Apply my changes anyway', 'wir-mittendrin' ) }
				</Button>
				<Button variant="secondary" onClick={ onReload }>
					{ __(
						'Discard mine and load the current state',
						'wir-mittendrin'
					) }
				</Button>
			</div>
		</Notice>
	);
}
