/**
 * Panel „Formular“ (A25.27–33): Empfänger, Bestätigung, Speicherung, Testversand.
 */
import { __, sprintf } from '@wordpress/i18n';
import { Button, Notice } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useState } from '@wordpress/element';
import { store as editorStore } from '@wordpress/editor';
import apiFetch from '@wordpress/api-fetch';
import { Area, Text, Toggle } from './controls';

function TestMail() {
	const postId = useSelect(
		( select ) => select( editorStore ).getCurrentPostId(),
		[]
	);
	const dirty = useSelect(
		( select ) => select( editorStore ).isEditedPostDirty(),
		[]
	);
	const [ state, setState ] = useState( null );
	const send = () => {
		setState( { busy: true } );
		apiFetch( {
			path: `/wir-mittendrin/v1/forms/${ postId }/test`,
			method: 'POST',
		} )
			.then( ( result ) => setState( result ) )
			.catch( ( e ) => setState( { sent: false, error: e.message } ) );
	};
	return (
		<div className="wm-meta-test">
			<Button
				variant="secondary"
				onClick={ send }
				isBusy={ state?.busy }
				disabled={ state?.busy }
			>
				{ __( 'Send test message', 'wir-mittendrin-core' ) }
			</Button>
			{ dirty && (
				<p className="components-base-control__help">
					{ __(
						'Save first – the test uses the saved recipients.',
						'wir-mittendrin-core'
					) }
				</p>
			) }
			{ state && ! state.busy && (
				<Notice
					status={ state.sent ? 'success' : 'error' }
					isDismissible={ false }
				>
					{ state.sent
						? sprintf(
								/* translators: %s: email addresses. */
								__(
									'Test message sent to %s.',
									'wir-mittendrin-core'
								),
								( state.recipients || [] ).join( ', ' )
							)
						: state.error ||
							__(
								'The test message could not be sent. Please check the email settings of the website (for example with an SMTP plugin).',
								'wir-mittendrin-core'
							) }
				</Notice>
			) }
		</div>
	);
}

export function FormPanel( { meta, set } ) {
	return (
		<div className="wm-meta-panel">
			<Text
				meta={ meta }
				set={ set }
				name="wm_recipients"
				label={ __( 'Recipients', 'wir-mittendrin-core' ) }
				help={ __(
					'Email addresses that receive the messages, separated by commas. Empty: the default recipient from “Manage website › Forms”.',
					'wir-mittendrin-core'
				) }
			/>
			<Area
				meta={ meta }
				set={ set }
				name="wm_confirmation_message"
				label={ __( 'Message after sending', 'wir-mittendrin-core' ) }
				help={ __(
					'Shown on the page after the form has been sent. Empty: “Thank you! Your message has been sent.”',
					'wir-mittendrin-core'
				) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_submit_label"
				label={ __( 'Text on the button', 'wir-mittendrin-core' ) }
				placeholder={ __( 'Send', 'wir-mittendrin-core' ) }
			/>
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_confirmation_mail"
				label={ __(
					'Send a confirmation email to the sender',
					'wir-mittendrin-core'
				) }
				help={ __(
					'Only the text below is sent, never the entries – so the form cannot be misused to send spam.',
					'wir-mittendrin-core'
				) }
			/>
			{ meta.wm_confirmation_mail && (
				<Area
					meta={ meta }
					set={ set }
					name="wm_confirmation_text"
					label={ __(
						'Text of the confirmation email',
						'wir-mittendrin-core'
					) }
				/>
			) }
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_store"
				label={ __(
					'Also store messages on the website',
					'wir-mittendrin-core'
				) }
				help={ __(
					'Off by default. If on, messages are stored encrypted under “Manage website › Forms” and deleted automatically after the period below.',
					'wir-mittendrin-core'
				) }
			/>
			{ meta.wm_store && (
				<Text
					meta={ meta }
					set={ set }
					name="wm_retention_days"
					type="number"
					min="0"
					max="730"
					label={ __(
						'Delete stored messages after (days)',
						'wir-mittendrin-core'
					) }
					help={ __(
						'0: the default from “Manage website › Forms” (90 days).',
						'wir-mittendrin-core'
					) }
					value={ String( meta.wm_retention_days || 0 ) }
					onChange={ ( v ) =>
						set(
							'wm_retention_days',
							Math.max( 0, Number( v ) || 0 )
						)
					}
				/>
			) }
			<TestMail />
		</div>
	);
}
