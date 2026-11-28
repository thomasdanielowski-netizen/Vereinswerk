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
			data.vereinswerk_editing = screen;
		};
		const tick = ( event, data ) =>
			setOthers( data?.vereinswerk_editing ?? [] );
		$( document ).on( 'heartbeat-send.vereinswerk', send );
		$( document ).on( 'heartbeat-tick.vereinswerk', tick );
		window.wp.heartbeat.connectNow();
		return () => {
			$( document ).off( '.vereinswerk' );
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
					'vereinswerk'
				),
				others.map( ( o ) => o.name ).join( ', ' )
			) }
		</Notice>
	);
}
