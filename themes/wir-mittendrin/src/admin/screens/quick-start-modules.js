/**
 * Schnellstart für die Inhaltsmodule (A07.22, A07.25, A07.26; Phase 6a): wenige Fragen, dann
 * ein Entwurf über die REST-API des Inhaltstyps und der Editor mit den Angaben in der Seitenleiste.
 */
import apiFetch from '@wordpress/api-fetch';
import {
	CheckboxControl,
	Notice,
	SelectControl,
	TextControl,
	TextareaControl,
} from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

/**
 * Entwurf anlegen und Bearbeitungsadresse liefern.
 *
 * @param {string} rest Basis der REST-Route (z. B. `vw_project`).
 * @param {Object} body Daten.
 * @return {Promise<{editUrl: string}>} Ergebnis.
 */
async function createDraft( rest, body ) {
	const post = await apiFetch( {
		path: `/wp/v2/${ rest }`,
		method: 'POST',
		data: { status: 'draft', ...body },
	} );
	return { editUrl: `post.php?post=${ post.id }&action=edit` };
}

const field = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };

/**
 * Abläufe; `Flow` ist der gemeinsame Ablauf aus quick-start.js.
 *
 * @param {Function} Flow Ablauf-Komponente.
 * @return {Object} Abläufe nach ID.
 */
export function moduleFlows( Flow ) {
	function ProjectFlow() {
		const [ title, setTitle ] = useState( '' );
		const [ excerpt, setExcerpt ] = useState( '' );
		const [ status, setStatus ] = useState( 'laufend' );
		return (
			<Flow
				type="projekt"
				data={ () => ( { title, excerpt, status } ) }
				submit={ async ( d ) => {
					const terms = await apiFetch( {
						path: '/wp/v2/vw_project_status?per_page=20&_fields=id,slug',
					} ).catch( () => [] );
					const term = terms.find( ( t ) => t.slug === d.status );
					return createDraft( 'vw_project', {
						title: d.title,
						excerpt: d.excerpt,
						vw_project_status: term ? [ term.id ] : [],
					} );
				} }
				steps={ [
					{
						title: __(
							'What is the project called?',
							'wir-mittendrin'
						),
						valid: title.trim() !== '',
						body: (
							<TextControl
								{ ...field }
								label={ __(
									'Name of the project',
									'wir-mittendrin'
								) }
								help={ __(
									'For example “School garden” or “New playground”.',
									'wir-mittendrin'
								) }
								value={ title }
								onChange={ setTitle }
							/>
						),
					},
					{
						title: __(
							'Describe it in one or two sentences',
							'wir-mittendrin'
						),
						body: (
							<TextareaControl
								__nextHasNoMarginBottom
								label={ __(
									'Short description',
									'wir-mittendrin'
								) }
								help={ __(
									'Appears on the project cards. You can write more in the editor.',
									'wir-mittendrin'
								) }
								value={ excerpt }
								onChange={ setExcerpt }
							/>
						),
					},
					{
						title: __(
							'How far along is the project?',
							'wir-mittendrin'
						),
						body: (
							<SelectControl
								{ ...field }
								label={ __( 'Status', 'wir-mittendrin' ) }
								value={ status }
								onChange={ setStatus }
								options={ [
									{
										value: 'geplant',
										label: __(
											'Planned',
											'wir-mittendrin'
										),
									},
									{
										value: 'in-vorbereitung',
										label: __(
											'In preparation',
											'wir-mittendrin'
										),
									},
									{
										value: 'laufend',
										label: __(
											'Ongoing',
											'wir-mittendrin'
										),
									},
									{
										value: 'abgeschlossen',
										label: __(
											'Completed',
											'wir-mittendrin'
										),
									},
								] }
							/>
						),
					},
				] }
			/>
		);
	}

	function EventFlow() {
		const [ title, setTitle ] = useState( '' );
		const [ date, setDate ] = useState( '' );
		const [ time, setTime ] = useState( '19:00' );
		const [ venue, setVenue ] = useState( '' );
		return (
			<Flow
				type="veranstaltung"
				data={ () => ( { title, date, time, venue } ) }
				submit={ ( d ) =>
					createDraft( 'vw_event', {
						title: d.title,
						meta: {
							wm_start: d.time
								? `${ d.date }T${ d.time }`
								: d.date,
							wm_all_day: ! d.time,
							wm_venue_name: d.venue,
						},
					} )
				}
				steps={ [
					{
						title: __(
							'What is the event called?',
							'wir-mittendrin'
						),
						valid: title.trim() !== '',
						body: (
							<TextControl
								{ ...field }
								label={ __(
									'Title of the event',
									'wir-mittendrin'
								) }
								help={ __(
									'For example “Summer festival” or “Annual general meeting”.',
									'wir-mittendrin'
								) }
								value={ title }
								onChange={ setTitle }
							/>
						),
					},
					{
						title: __(
							'When does it take place?',
							'wir-mittendrin'
						),
						valid: /^\d{4}-\d{2}-\d{2}$/.test( date ),
						body: (
							<div className="vw-stack">
								<TextControl
									{ ...field }
									type="date"
									label={ __( 'Date', 'wir-mittendrin' ) }
									value={ date }
									onChange={ setDate }
								/>
								<TextControl
									{ ...field }
									type="time"
									label={ __(
										'Start time',
										'wir-mittendrin'
									) }
									help={ __(
										'Leave empty for an all-day event. End time and repetition can be set in the editor.',
										'wir-mittendrin'
									) }
									value={ time }
									onChange={ setTime }
								/>
							</div>
						),
					},
					{
						title: __(
							'Where does it take place?',
							'wir-mittendrin'
						),
						body: (
							<TextControl
								{ ...field }
								label={ __( 'Venue', 'wir-mittendrin' ) }
								help={ __(
									'Optional. The address can be added in the editor.',
									'wir-mittendrin'
								) }
								value={ venue }
								onChange={ setVenue }
							/>
						),
					},
				] }
			/>
		);
	}

	function BoardFlow() {
		const [ title, setTitle ] = useState( '' );
		const [ role, setRole ] = useState( '' );
		return (
			<Flow
				type="vorstand"
				data={ () => ( { title, role } ) }
				submit={ async ( d ) => {
					const terms = await apiFetch( {
						path: '/wp/v2/vw_person_group?per_page=50&_fields=id,slug',
					} ).catch( () => [] );
					const board = terms.find( ( t ) => t.slug === 'vorstand' );
					return createDraft( 'vw_person', {
						title: d.title,
						vw_person_group: board ? [ board.id ] : [],
						meta: { wm_role_title: d.role },
					} );
				} }
				steps={ [
					{
						title: __( 'Who is it?', 'wir-mittendrin' ),
						valid: title.trim() !== '',
						body: (
							<TextControl
								{ ...field }
								label={ __( 'Name', 'wir-mittendrin' ) }
								value={ title }
								onChange={ setTitle }
							/>
						),
					},
					{
						title: __(
							'Which role does the person have?',
							'wir-mittendrin'
						),
						body: (
							<div className="vw-stack">
								<TextControl
									{ ...field }
									label={ __( 'Role', 'wir-mittendrin' ) }
									help={ __(
										'For example “Chair” or “Treasurer”.',
										'wir-mittendrin'
									) }
									value={ role }
									onChange={ setRole }
								/>
								<p className="vw-muted">
									{ __(
										'Email address and phone number can be added in the editor. They only appear on the website if you switch this on with the person’s consent.',
										'wir-mittendrin'
									) }
								</p>
							</div>
						),
					},
				] }
			/>
		);
	}

	/**
	 * Gemeinsamer Schritt „Ins Menü?“ (nur mit Gestaltungsrecht).
	 *
	 * @param {boolean}  menu    Wert.
	 * @param {Function} setMenu Setzer.
	 */
	const menuStep = ( menu, setMenu ) => ( {
		title: __( 'Show it in the menu?', 'wir-mittendrin' ),
		body: (
			<CheckboxControl
				__nextHasNoMarginBottom
				label={ __( 'Add the page to the menu', 'wir-mittendrin' ) }
				help={ __(
					'The menu entry appears as soon as the page is published.',
					'wir-mittendrin'
				) }
				checked={ menu }
				onChange={ setMenu }
			/>
		),
	} );

	function useOrganization() {
		const [ org, setOrg ] = useState( null );
		useEffect( () => {
			apiFetch( { path: '/wir-mittendrin/v1/settings/organization' } )
				.then( ( d ) => setOrg( d.values || {} ) )
				.catch( () => setOrg( {} ) );
		}, [] );
		return org;
	}

	function ContactPageFlow() {
		const org = useOrganization();
		const [ title, setTitle ] = useState(
			__( 'Contact', 'wir-mittendrin' )
		);
		const [ recipient, setRecipient ] = useState( null );
		const [ menu, setMenu ] = useState( true );
		const email = recipient ?? org?.email ?? '';
		const valid =
			email === '' || /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test( email );
		return (
			<Flow
				type="kontaktseite"
				data={ () => ( { title, recipient: email, addToMenu: menu } ) }
				steps={ [
					{
						title: __(
							'Who should receive the messages?',
							'wir-mittendrin'
						),
						valid: title.trim() !== '' && valid,
						body: (
							<div className="vw-stack">
								<TextControl
									{ ...field }
									label={ __(
										'Title of the page',
										'wir-mittendrin'
									) }
									value={ title }
									onChange={ setTitle }
								/>
								<TextControl
									{ ...field }
									type="email"
									label={ __(
										'Email address for messages',
										'wir-mittendrin'
									) }
									help={
										valid
											? __(
													'Messages from the contact form arrive here. Use a general address of your organisation. Empty: the default recipient.',
													'wir-mittendrin'
												)
											: __(
													'Please enter a valid email address, for example info@example.org.',
													'wir-mittendrin'
												)
									}
									value={ email }
									onChange={ setRecipient }
								/>
								<p className="vw-muted">
									{ __(
										'The page gets a contact form with name, email address, message and privacy consent, next to your contact details. Spam protection works without external services.',
										'wir-mittendrin'
									) }
								</p>
							</div>
						),
					},
					menuStep( menu, setMenu ),
				] }
			/>
		);
	}

	function DonationPageFlow() {
		const org = useOrganization();
		const [ title, setTitle ] = useState(
			__( 'Donate', 'wir-mittendrin' )
		);
		const [ purpose, setPurpose ] = useState( '' );
		const [ amounts, setAmounts ] = useState( '25, 50, 100' );
		const [ menu, setMenu ] = useState( true );
		const hasIban = !! org?.iban;
		return (
			<Flow
				type="spendenseite"
				data={ () => ( { title, purpose, amounts, addToMenu: menu } ) }
				steps={ [
					{
						title: __( 'Your donation page', 'wir-mittendrin' ),
						valid: title.trim() !== '',
						body: (
							<div className="vw-stack">
								<TextControl
									{ ...field }
									label={ __(
										'Title of the page',
										'wir-mittendrin'
									) }
									value={ title }
									onChange={ setTitle }
								/>
								{ hasIban ? (
									<p className="vw-muted">
										{ __(
											'The bank details from your organisation details are shown, with a QR code for banking apps.',
											'wir-mittendrin'
										) }
									</p>
								) : (
									<Notice
										status="warning"
										isDismissible={ false }
									>
										{ __(
											'No bank details yet. Enter them under “Manage website › Organisation details” – they then appear on the page automatically.',
											'wir-mittendrin'
										) }
									</Notice>
								) }
							</div>
						),
					},
					{
						title: __(
							'Purpose and example amounts',
							'wir-mittendrin'
						),
						body: (
							<div className="vw-stack">
								<TextControl
									{ ...field }
									label={ __(
										'Purpose of payment',
										'wir-mittendrin'
									) }
									help={ __(
										'Empty: the default from “Manage website › Donations”.',
										'wir-mittendrin'
									) }
									value={ purpose }
									onChange={ setPurpose }
								/>
								<TextControl
									{ ...field }
									label={ __(
										'Example amounts',
										'wir-mittendrin'
									) }
									help={ __(
										'Shown as a suggestion only – never as donations received.',
										'wir-mittendrin'
									) }
									value={ amounts }
									onChange={ setAmounts }
								/>
							</div>
						),
					},
					menuStep( menu, setMenu ),
				] }
			/>
		);
	}

	return {
		projekt: ProjectFlow,
		veranstaltung: EventFlow,
		vorstand: BoardFlow,
		kontaktseite: ContactPageFlow,
		spendenseite: DonationPageFlow,
	};
}
