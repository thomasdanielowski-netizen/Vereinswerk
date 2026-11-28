/**
 * Einstieg der Vereinswerk-Verwaltung (Phase 4b). Startdaten: window.vereinswerkAdmin (AdminShell).
 */
import { createRoot } from '@wordpress/element';
import { AppProvider } from './context';
import App from './app';
import './admin.scss';

const root = document.getElementById( 'vereinswerk-admin' );
if ( root && window.vereinswerkAdmin ) {
	createRoot( root ).render(
		<AppProvider config={ window.vereinswerkAdmin }>
			<App />
		</AppProvider>
	);
}
