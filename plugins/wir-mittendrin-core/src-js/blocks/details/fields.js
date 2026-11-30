/**
 * Angaben je Inhaltstyp (wie Modules\Details::fields() im Plugin).
 */
import { __ } from '@wordpress/i18n';

export const FIELDS = {
	vw_project: [
		'status',
		'period',
		'category',
		'funding',
		'partners',
		'contact',
		'links',
		'donate',
		'gallery',
	],
	vw_event: [
		'status',
		'date',
		'time',
		'recurrence',
		'venue',
		'address',
		'organizer',
		'cost',
		'capacity',
		'registration',
		'contact',
		'ics',
	],
	vw_person: [ 'role', 'groups', 'email', 'phone' ],
	vw_partner: [ 'category', 'website' ],
};

export const LABELS = () => ( {
	status: __( 'Status', 'wir-mittendrin-core' ),
	period: __( 'Period', 'wir-mittendrin-core' ),
	category: __( 'Category', 'wir-mittendrin-core' ),
	funding: __( 'Funding', 'wir-mittendrin-core' ),
	partners: __( 'Partners', 'wir-mittendrin-core' ),
	contact: __( 'Contact', 'wir-mittendrin-core' ),
	links: __( 'Links', 'wir-mittendrin-core' ),
	donate: __( 'Donate', 'wir-mittendrin-core' ),
	gallery: __( 'Pictures', 'wir-mittendrin-core' ),
	date: __( 'Date', 'wir-mittendrin-core' ),
	time: __( 'Time', 'wir-mittendrin-core' ),
	recurrence: __( 'Repeats', 'wir-mittendrin-core' ),
	venue: __( 'Venue', 'wir-mittendrin-core' ),
	address: __( 'Address', 'wir-mittendrin-core' ),
	organizer: __( 'Organiser', 'wir-mittendrin-core' ),
	cost: __( 'Cost', 'wir-mittendrin-core' ),
	capacity: __( 'Places', 'wir-mittendrin-core' ),
	registration: __( 'Registration', 'wir-mittendrin-core' ),
	ics: __( 'Calendar', 'wir-mittendrin-core' ),
	role: __( 'Role', 'wir-mittendrin-core' ),
	groups: __( 'Group', 'wir-mittendrin-core' ),
	email: __( 'Email', 'wir-mittendrin-core' ),
	phone: __( 'Phone', 'wir-mittendrin-core' ),
	website: __( 'Website', 'wir-mittendrin-core' ),
} );
