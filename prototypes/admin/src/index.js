/**
 * Klickbarer Entwurf der Vereinswerk-Verwaltung (Phase 4a).
 */
import { createRoot } from '@wordpress/element';
import { setLocaleData } from '@wordpress/i18n';
import '@wordpress/components/build-style/style.css';
import '@vereinswerk/admin-ui/src/style.scss';
import { StoreProvider } from './store';
import App from './app';
import './style.scss';

// Deutsche Texte der genutzten WordPress-Komponenten (im Produkt liefert WordPress sie selbst).
setLocaleData( {
	'Dismiss this notice': [ 'Meldung schließen' ],
	Close: [ 'Schließen' ],
	'Close search': [ 'Suche schließen' ],
	'Reset search': [ 'Suche zurücksetzen' ],
	Search: [ 'Suchen' ],
	Clear: [ 'Leeren' ],
	Reset: [ 'Zurücksetzen' ],
	Custom: [ 'Eigene' ],
	'Custom color picker': [ 'Eigene Farbe wählen' ],
	'No color selected': [ 'Keine Farbe gewählt' ],
	'Color code: %s': [ 'Farbcode: %s' ],
	'Hex color': [ 'Hex-Farbe' ],
	'Scrollable section': [ 'Bereich mit Bildlaufleiste' ],
	Copy: [ 'Kopieren' ],
} );

createRoot( document.getElementById( 'vw-root' ) ).render(
	<StoreProvider>
		<App />
	</StoreProvider>
);
