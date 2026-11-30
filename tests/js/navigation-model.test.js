/**
 * Vereinfachter Menü-Editor (themes/wir-mittendrin/src/admin/navigation-model.js):
 * Lesen und Schreiben von wp_navigation-Inhalten ohne Datenverlust.
 */
import { describe, expect, it } from 'vitest';
import {
	move,
	readMenu,
	serializeAttrs,
	toggleSub,
	writeMenu,
} from '../../themes/wir-mittendrin/src/admin/navigation-model.js';

const link = ( label, id ) =>
	`<!-- wp:navigation-link {"label":"${ label }","type":"page","id":${ id },"url":"/${ id }/","kind":"post-type"} /-->`;

describe( 'readMenu', () => {
	it( 'reads links and one submenu level', () => {
		const content = `${ link( 'Über uns', 1 ) }<!-- wp:navigation-submenu {"label":"Projekte","url":"/p/"} -->${ link( 'Garten', 2 ) }<!-- /wp:navigation-submenu -->`;
		const menu = readMenu( content );
		expect( menu.supported ).toBe( true );
		expect( menu.items.map( ( i ) => [ i.label, i.sub ] ) ).toEqual( [
			[ 'Über uns', false ],
			[ 'Projekte', false ],
			[ 'Garten', true ],
		] );
	} );

	it( 'marks menus with other blocks as unsupported (nothing is lost)', () => {
		const menu = readMenu( `${ link( 'A', 1 ) }<!-- wp:search /-->` );
		expect( menu.supported ).toBe( false );
	} );

	it( 'recognises the automatic page list', () => {
		const menu = readMenu( '<!-- wp:page-list /-->' );
		expect( menu.pageList ).toBe( true );
		expect( menu.items ).toEqual( [] );
	} );
} );

describe( 'writeMenu', () => {
	it( 'round-trips links and submenus', () => {
		const content = `${ link( 'Über uns', 1 ) }<!-- wp:navigation-submenu {"label":"Projekte","url":"/p/"} -->${ link( 'Garten', 2 ) }<!-- /wp:navigation-submenu -->`;
		const items = readMenu( content ).items;
		const again = readMenu( writeMenu( items ) ).items;
		expect( again.map( ( i ) => [ i.label, i.sub, i.id ] ) ).toEqual(
			items.map( ( i ) => [ i.label, i.sub, i.id ] )
		);
		expect( writeMenu( items ) ).toContain( 'wp:navigation-submenu' );
	} );

	it( 'escapes attributes like WordPress (no comment breaking)', () => {
		const attrs = serializeAttrs( {
			label: 'A -- B <b> & "C"',
			url: '/x/',
		} );
		expect( attrs ).not.toContain( '--' );
		expect( attrs ).not.toContain( '<' );
		expect( attrs ).toContain( '\\u0022C\\u0022' );
		const back = readMenu( `<!-- wp:navigation-link ${ attrs } /-->` )
			.items[ 0 ];
		expect( back.label ).toBe( 'A -- B <b> & "C"' );
	} );
} );

describe( 'move and toggleSub', () => {
	const items = readMenu(
		[ link( 'A', 1 ), link( 'B', 2 ), link( 'C', 3 ) ].join( '' )
	).items;

	it( 'moves within bounds only', () => {
		expect( move( items, 0, -1 ) ).toBe( items );
		expect( move( items, 2, 1 ) ).toBe( items );
		expect( move( items, 2, -1 ).map( ( i ) => i.label ) ).toEqual( [
			'A',
			'C',
			'B',
		] );
	} );

	it( 'never makes the first item a submenu item', () => {
		expect( toggleSub( items, 0 ) ).toBe( items );
		const sub = toggleSub( items, 1 );
		expect( sub[ 1 ].sub ).toBe( true );
		expect( move( sub, 1, -1 )[ 0 ].sub ).toBe( false );
	} );
} );
