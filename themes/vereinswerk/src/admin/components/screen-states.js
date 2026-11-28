/**
 * Lade-, Fehler- und Zugriffszustände der Bildschirme (verständliche Texte, E05.07).
 */
import { Button, Notice, Spinner } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

export function Loading( { label } ) {
	return (
		<div className="vw-loading" role="status">
			<Spinner />
			<span>{ label ?? __( 'Loading …', 'vereinswerk' ) }</span>
		</div>
	);
}

export function LoadError( { message, onRetry } ) {
	return (
		<Notice status="error" isDismissible={ false }>
			<p>
				{ __(
					'This page could not be loaded. Check your internet connection and try again.',
					'vereinswerk'
				) }
			</p>
			{ message && <p className="vw-muted">{ message }</p> }
			{ onRetry && (
				<Button variant="secondary" onClick={ onRetry }>
					{ __( 'Try again', 'vereinswerk' ) }
				</Button>
			) }
		</Notice>
	);
}

export function NoAccess() {
	return (
		<div className="vw-card vw-card--pad">
			<h1>
				{ __(
					'This area is for the administrators of your website',
					'vereinswerk'
				) }
			</h1>
			<p>
				{ __(
					'You look after the content. Design and settings are handled by the administration of your organisation.',
					'vereinswerk'
				) }
			</p>
			<Button variant="primary" href="#/">
				{ __( 'Go to the overview', 'vereinswerk' ) }
			</Button>
		</div>
	);
}

export function NotFound() {
	return (
		<div className="vw-card vw-card--pad">
			<h1>{ __( 'This page does not exist', 'vereinswerk' ) }</h1>
			<Button variant="primary" href="#/">
				{ __( 'Go to the overview', 'vereinswerk' ) }
			</Button>
		</div>
	);
}
