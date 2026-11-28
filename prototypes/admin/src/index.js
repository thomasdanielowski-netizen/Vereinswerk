/**
 * Klickbarer Entwurf der Vereinswerk-Verwaltung (Phase 4a).
 */
import { createRoot } from '@wordpress/element';
import '@wordpress/components/build-style/style.css';
import '@vereinswerk/admin-ui/src/style.scss';
import { StoreProvider } from './store';
import App from './app';
import './style.scss';

createRoot( document.getElementById( 'vw-root' ) ).render(
	<StoreProvider>
		<App />
	</StoreProvider>
);
