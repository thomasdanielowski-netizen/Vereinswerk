/**
 * Prüft die PHPUnit-Abdeckung der Modul-Logik (Plan §22 Phase 6: ≥ 80 %).
 * Aufruf: node tools/check-coverage.mjs <clover.xml> [Mindestwert]
 * Gezählt werden die ausführbaren Zeilen unter plugins/wir-mittendrin-core/src/Modules und
 * src/Demo (Clover „statements“). Gibt je Datei und gesamt aus; Exit 1 unter dem Mindestwert.
 */
import fs from 'node:fs';

const [ file, minArg ] = process.argv.slice( 2 );
const min = Number( minArg ?? 80 );
const xml = fs.readFileSync( file, 'utf8' );
const rows = [];
let total = 0;
let covered = 0;
for ( const m of xml.matchAll(
	/<file name="([^"]+)">[\s\S]*?<metrics [^>]*?statements="(\d+)" coveredstatements="(\d+)"/g
) ) {
	const [ , name, statements, hit ] = m;
	if ( ! /wir-mittendrin-core\/src\/(Modules|Demo)\//.test( name ) ) {
		continue;
	}
	total += Number( statements );
	covered += Number( hit );
	rows.push( [
		name.replace( /^.*wir-mittendrin-core\//, '' ),
		Number( statements ),
		Number( hit ),
	] );
}
for ( const [ name, s, h ] of rows.sort(
	( a, b ) => a[ 2 ] / a[ 1 ] - b[ 2 ] / b[ 1 ]
) ) {
	console.log(
		`${ ( ( 100 * h ) / Math.max( 1, s ) ).toFixed( 1 ).padStart( 5 ) } %  ${ h }/${ s }  ${ name }`
	);
}
const percent = ( 100 * covered ) / Math.max( 1, total );
console.log(
	`Modul-Logik gesamt: ${ percent.toFixed( 1 ) } % (${ covered }/${ total } Anweisungen), Mindestwert ${ min } %`
);
process.exit( total > 0 && percent >= min ? 0 : 1 );
