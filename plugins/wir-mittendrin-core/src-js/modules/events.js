/**
 * Panels „Termin“ und „Wiederholung“ (A20.02–18, A20.29).
 */
import { __, sprintf } from '@wordpress/i18n';
import {
	Button,
	CheckboxControl,
	ComboboxControl,
	Notice,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import { store as editorStore } from '@wordpress/editor';
import apiFetch from '@wordpress/api-fetch';
import { Area, PostPicker, Text, Toggle } from './controls';
import { DAYS, dayNames, describe, normalize, problems } from './recurrence';

const zones = () =>
	typeof Intl.supportedValuesOf === 'function'
		? Intl.supportedValuesOf( 'timeZone' )
		: [ 'Europe/Berlin', 'Europe/Vienna', 'Europe/Zurich' ];

function DateTime( { meta, set, name, label, allDay } ) {
	const value = meta[ name ] || '';
	const date = value.slice( 0, 10 );
	const time = value.slice( 11, 16 );
	const update = ( d, t ) => {
		if ( ! d ) {
			set( name, '' );
			return;
		}
		set( name, allDay || ! t ? d : `${ d }T${ t }` );
	};
	return (
		<fieldset className="wm-meta-datetime">
			<legend>{ label }</legend>
			<TextControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				type="date"
				label={ __( 'Date', 'wir-mittendrin-core' ) }
				value={ date }
				onChange={ ( d ) => update( d, time ) }
			/>
			{ ! allDay && (
				<TextControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					type="time"
					label={ __( 'Time', 'wir-mittendrin-core' ) }
					value={ time }
					onChange={ ( t ) => update( date, t ) }
				/>
			) }
		</fieldset>
	);
}

export function EventPanel( { meta, set } ) {
	const issues = problems( meta );
	return (
		<div className="wm-meta-panel">
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_all_day"
				label={ __( 'All-day event', 'wir-mittendrin-core' ) }
			/>
			<DateTime
				meta={ meta }
				set={ set }
				name="wm_start"
				label={ __( 'Start', 'wir-mittendrin-core' ) }
				allDay={ meta.wm_all_day }
			/>
			<DateTime
				meta={ meta }
				set={ set }
				name="wm_end"
				label={ __( 'End', 'wir-mittendrin-core' ) }
				allDay={ meta.wm_all_day }
			/>
			{ issues.map( ( text ) => (
				<Notice key={ text } status="warning" isDismissible={ false }>
					{ text }
				</Notice>
			) ) }
			<ComboboxControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Time zone', 'wir-mittendrin-core' ) }
				help={ __(
					'Empty: the time zone of the website. Summer and winter time are taken into account automatically.',
					'wir-mittendrin-core'
				) }
				value={ meta.wm_timezone || null }
				options={ zones().map( ( z ) => ( { value: z, label: z } ) ) }
				onChange={ ( v ) => set( 'wm_timezone', v || '' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Status', 'wir-mittendrin-core' ) }
				value={ meta.wm_status || 'scheduled' }
				options={ [
					{
						value: 'scheduled',
						label: __( 'Scheduled', 'wir-mittendrin-core' ),
					},
					{
						value: 'cancelled',
						label: __( 'Cancelled', 'wir-mittendrin-core' ),
					},
					{
						value: 'postponed',
						label: __( 'Postponed', 'wir-mittendrin-core' ),
					},
					{
						value: 'soldout',
						label: __( 'Fully booked', 'wir-mittendrin-core' ),
					},
				] }
				onChange={ ( v ) => set( 'wm_status', v ) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_venue_name"
				label={ __( 'Venue', 'wir-mittendrin-core' ) }
			/>
			<Area
				meta={ meta }
				set={ set }
				name="wm_venue_address"
				label={ __( 'Address', 'wir-mittendrin-core' ) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_organizer"
				label={ __( 'Organiser', 'wir-mittendrin-core' ) }
			/>
			<PostPicker
				meta={ meta }
				set={ set }
				name="wm_contact_person"
				type="vw_person"
				label={ __( 'Contact person', 'wir-mittendrin-core' ) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_cost"
				label={ __( 'Cost', 'wir-mittendrin-core' ) }
				help={ __(
					'For example “free” or “5 €, members free”.',
					'wir-mittendrin-core'
				) }
			/>
			<Area
				meta={ meta }
				set={ set }
				name="wm_registration_info"
				label={ __(
					'Registration information',
					'wir-mittendrin-core'
				) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_registration_url"
				type="url"
				label={ __(
					'External registration link',
					'wir-mittendrin-core'
				) }
			/>
			<Text
				meta={ meta }
				set={ set }
				name="wm_capacity_info"
				label={ __(
					'Limited places (information only)',
					'wir-mittendrin-core'
				) }
				help={ __(
					'For example “max. 20 people”. Registrations are not counted.',
					'wir-mittendrin-core'
				) }
			/>
			<Toggle
				meta={ meta }
				set={ set }
				name="wm_featured"
				label={ __( 'Highlight this event', 'wir-mittendrin-core' ) }
			/>
		</div>
	);
}

export function RecurrencePanel( { meta, set } ) {
	const rule = normalize( meta.wm_recurrence );
	const start = meta.wm_start || '';
	const update = ( change ) =>
		set( 'wm_recurrence', normalize( { ...rule, ...change } ) );
	const names = dayNames();
	const postId = useSelect(
		( s ) => s( editorStore ).getCurrentPostId(),
		[]
	);
	const saving = useSelect( ( s ) => s( editorStore ).isSavingPost(), [] );
	const dirty = useSelect(
		( s ) => s( editorStore ).isEditedPostDirty(),
		[]
	);
	const [ data, setData ] = useState( null );
	const [ message, setMessage ] = useState( '' );
	const load = () =>
		apiFetch( {
			path: `/wir-mittendrin/v1/events/${ postId }/occurrences`,
		} )
			.then( setData )
			.catch( () => setData( null ) );
	useEffect( () => {
		if ( postId && ! saving ) {
			load();
		}
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [ postId, saving ] );
	const act = ( action, date ) =>
		apiFetch( {
			path: `/wir-mittendrin/v1/events/${ postId }/${ action }`,
			method: 'POST',
			data: { date },
		} ).then( ( res ) => {
			if ( action === 'detach' && res.edit ) {
				setMessage( res.edit );
			}
			// Die Ausnahme steht jetzt auch in den Metadaten: Editor-Stand nachziehen.
			update( { exdates: [ ...rule.exdates, date ] } );
			return load();
		} );
	return (
		<div className="wm-meta-panel">
			{ data?.series > 0 && (
				<Notice status="info" isDismissible={ false }>
					{ __(
						'This date was detached from a series. Changes here only affect this date.',
						'wir-mittendrin-core'
					) }
				</Notice>
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Repeat', 'wir-mittendrin-core' ) }
				value={ rule.freq }
				options={ [
					{
						value: 'none',
						label: __( 'Does not repeat', 'wir-mittendrin-core' ),
					},
					{
						value: 'daily',
						label: __( 'Daily', 'wir-mittendrin-core' ),
					},
					{
						value: 'weekly',
						label: __( 'Weekly', 'wir-mittendrin-core' ),
					},
					{
						value: 'monthly',
						label: __( 'Monthly', 'wir-mittendrin-core' ),
					},
					{
						value: 'yearly',
						label: __( 'Yearly', 'wir-mittendrin-core' ),
					},
				] }
				onChange={ ( freq ) => update( { freq } ) }
			/>
			{ rule.freq !== 'none' && (
				<>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						type="number"
						min="1"
						max="99"
						label={ __(
							'Every … (interval)',
							'wir-mittendrin-core'
						) }
						help={ __(
							'1 = every time, 2 = every second time …',
							'wir-mittendrin-core'
						) }
						value={ String( rule.interval ) }
						onChange={ ( v ) => update( { interval: v } ) }
					/>
					{ rule.freq === 'weekly' && (
						<fieldset className="wm-meta-days">
							<legend>
								{ __( 'On these days', 'wir-mittendrin-core' ) }
							</legend>
							{ DAYS.map( ( code, i ) => (
								<CheckboxControl
									key={ code }
									__nextHasNoMarginBottom
									label={ names[ i ] }
									checked={ rule.byday.includes( code ) }
									onChange={ ( on ) =>
										update( {
											byday: on
												? [ ...rule.byday, code ]
												: rule.byday.filter(
														( d ) => d !== code
													),
										} )
									}
								/>
							) ) }
						</fieldset>
					) }
					{ rule.freq === 'monthly' && (
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'On which day',
								'wir-mittendrin-core'
							) }
							value={ rule.monthly }
							options={ [
								{
									value: 'day',
									label: __(
										'Same day of the month',
										'wir-mittendrin-core'
									),
								},
								{
									value: 'weekday',
									label: __(
										'Same weekday (e.g. 2nd Tuesday)',
										'wir-mittendrin-core'
									),
								},
								{
									value: 'last',
									label: __(
										'Last such weekday of the month',
										'wir-mittendrin-core'
									),
								},
							] }
							onChange={ ( monthly ) => update( { monthly } ) }
						/>
					) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Ends', 'wir-mittendrin-core' ) }
						value={
							rule.end === 'until' ||
							meta.wm_recurrence?.end === 'until'
								? 'until'
								: rule.end
						}
						options={ [
							{
								value: 'never',
								label: __( 'Never', 'wir-mittendrin-core' ),
							},
							{
								value: 'until',
								label: __( 'On a date', 'wir-mittendrin-core' ),
							},
							{
								value: 'count',
								label: __(
									'After a number of dates',
									'wir-mittendrin-core'
								),
							},
						] }
						onChange={ ( end ) =>
							set( 'wm_recurrence', {
								...rule,
								end,
								count:
									end === 'count' && ! rule.count
										? 10
										: rule.count,
							} )
						}
					/>
					{ ( rule.end === 'until' ||
						meta.wm_recurrence?.end === 'until' ) && (
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							type="date"
							label={ __(
								'Last possible date',
								'wir-mittendrin-core'
							) }
							value={ rule.until }
							onChange={ ( until ) =>
								set( 'wm_recurrence', {
									...rule,
									end: 'until',
									until,
								} )
							}
						/>
					) }
					{ rule.end === 'count' && (
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							type="number"
							min="1"
							max="500"
							label={ __(
								'Number of dates',
								'wir-mittendrin-core'
							) }
							value={ String( rule.count ) }
							onChange={ ( count ) => update( { count } ) }
						/>
					) }
					<p className="wm-meta-summary" aria-live="polite">
						<strong>
							{ __( 'In words:', 'wir-mittendrin-core' ) }
						</strong>{ ' ' }
						{ describe( rule, start ) ||
							__(
								'Please enter a start date first.',
								'wir-mittendrin-core'
							) }
					</p>
				</>
			) }
			{ rule.exdates.length > 0 && (
				<fieldset className="wm-meta-list">
					<legend>
						{ __( 'Cancelled dates', 'wir-mittendrin-core' ) }
					</legend>
					<ul>
						{ rule.exdates.map( ( d ) => (
							<li key={ d }>
								<span>{ d }</span>
								<Button
									size="small"
									variant="tertiary"
									onClick={ () =>
										update( {
											exdates: rule.exdates.filter(
												( x ) => x !== d
											),
										} )
									}
								>
									{ __(
										'Take place again',
										'wir-mittendrin-core'
									) }
								</Button>
							</li>
						) ) }
					</ul>
				</fieldset>
			) }
			{ rule.freq !== 'none' && data?.items?.length > 0 && (
				<fieldset className="wm-meta-list wm-meta-occurrences">
					<legend>
						{ __( 'Next dates', 'wir-mittendrin-core' ) }
					</legend>
					{ dirty && (
						<p className="wm-meta-hint">
							{ __(
								'Save first to see changed dates here.',
								'wir-mittendrin-core'
							) }
						</p>
					) }
					<ul>
						{ data.items.map( ( item ) => (
							<li key={ item.date }>
								<span>{ item.label }</span>
								<span className="wm-meta-actions">
									<Button
										size="small"
										variant="tertiary"
										disabled={ dirty }
										label={ sprintf(
											/* translators: %s: Termin. */
											__(
												'Cancel the date %s',
												'wir-mittendrin-core'
											),
											item.label
										) }
										onClick={ () =>
											act( 'skip', item.date )
										}
									>
										{ __(
											'Cancel date',
											'wir-mittendrin-core'
										) }
									</Button>
									<Button
										size="small"
										variant="tertiary"
										disabled={ dirty }
										label={ sprintf(
											/* translators: %s: Termin. */
											__(
												'Edit the date %s separately',
												'wir-mittendrin-core'
											),
											item.label
										) }
										onClick={ () =>
											act( 'detach', item.date )
										}
									>
										{ __(
											'Edit separately',
											'wir-mittendrin-core'
										) }
									</Button>
								</span>
							</li>
						) ) }
					</ul>
				</fieldset>
			) }
			{ message && (
				<Notice status="success" isDismissible={ false }>
					{ __(
						'The date is now a separate event (draft).',
						'wir-mittendrin-core'
					) }{ ' ' }
					<a href={ message }>
						{ __( 'Open it', 'wir-mittendrin-core' ) }
					</a>
				</Notice>
			) }
			{ data?.detached?.length > 0 && (
				<fieldset className="wm-meta-list">
					<legend>
						{ __(
							'Separately edited dates',
							'wir-mittendrin-core'
						) }
					</legend>
					<ul>
						{ data.detached.map( ( d ) => (
							<li key={ d.id }>
								<a
									href={ d.edit }
								>{ `${ d.date } – ${ d.title }` }</a>
							</li>
						) ) }
					</ul>
				</fieldset>
			) }
		</div>
	);
}
