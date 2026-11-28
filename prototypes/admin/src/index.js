/**
 * Klickbarer Entwurf der Wir-mittendrin-Verwaltung (Phase 4a).
 */
import { createRoot } from '@wordpress/element';
import { setLocaleData } from '@wordpress/i18n';
import '@wordpress/components/build-style/style.css';
import '@wir-mittendrin/admin-ui/src/style.scss';
import { StoreProvider } from './store';
import App from './app';
import './style.scss';
// Deutsche Übersetzung der Bedienbausteine aus dem Theme (Bundle build/admin.js, ADR-009).
import adminTranslations from '../../../themes/wir-mittendrin/languages/wir-mittendrin-de_DE-aa377c165c6b87664fc2deacf28cbe53.json';

setLocaleData( adminTranslations.locale_data.messages, 'wir-mittendrin' );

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
