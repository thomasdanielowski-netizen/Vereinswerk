/**
 * Weiche Sperre (Q3.05): zeigt, wer gerade denselben Bildschirm geöffnet hat. Es wird nichts
 * gesperrt; Konflikte beim Speichern erkennt die ETag-Prüfung.
 */
import { Notice } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';

export default function EditingNotice( { screen } ) {
	const [ others, setOthers ] = useState( [] );
	useEffect( () => {
		const $ = window.jQuery;
		if ( ! $ || ! window.wp?.heartbeat ) {
			return undefined;
		}
		const send = ( event, data ) => {
			data.wir_mittendrin_editing = screen;
		};
		const tick = ( event, data ) =>
			setOthers( data?.wir_mittendrin_editing ?? [] );
		$( document ).on( 'heartbeat-send.wir-mittendrin', send );
		$( document ).on( 'heartbeat-tick.wir-mittendrin', tick );
		window.wp.heartbeat.connectNow();
		return () => {
			$( document ).off( '.wir-mittendrin' );
			setOthers( [] );
		};
	}, [ screen ] );
	if ( ! others.length ) {
		return null;
	}
	return (
		<Notice status="info" isDismissible={ false } className="vw-editing">
			{ sprintf(
				/* translators: %s: names of other people. */
				__(
					'%s also has this page open right now. If you both change the same setting, you will be asked which version to keep.',
					'wir-mittendrin'
				),
				others.map( ( o ) => o.name ).join( ', ' )
			) }
		</Notice>
	);
}
