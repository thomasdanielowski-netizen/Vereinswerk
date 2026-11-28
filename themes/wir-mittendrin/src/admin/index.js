/**
 * Einstieg der Wir-mittendrin-Verwaltung (Phase 4b). Startdaten: window.wirMittendrinAdmin (AdminShell).
 */
import { createRoot } from '@wordpress/element';
import { AppProvider } from './context';
import App from './app';
import './admin.scss';

const root = document.getElementById( 'wir-mittendrin-admin' );
if ( root && window.wirMittendrinAdmin ) {
	createRoot( root ).render(
		<AppProvider config={ window.wirMittendrinAdmin }>
			<App />
		</AppProvider>
	);
}
