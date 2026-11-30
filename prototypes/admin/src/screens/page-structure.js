/**
 * Seitenaufbau (Ergänzung 1, ADR-016): Abschnitte ordnen, duplizieren, ausblenden, hinzufügen.
 * Szenarien 13, 14, 15.
 */
import { Button, Modal } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { arrowDown, arrowUp, copy, plus, seen, unseen } from '@wordpress/icons';
import { IMG, SECTIONS } from '../data';
import { useStore } from '../store';
import EditorFrame from './editor-frame';
import { Library } from './template-library';

let counter = 1;

export default function PageStructure() {
	const { notify } = useStore();
	const [ sections, setSections ] = useState(
		SECTIONS.map( ( s ) => ( { ...s, hidden: false } ) )
	);
	const [ history, setHistory ] = useState( [] );
	const [ selected, setSelected ] = useState( 's2' );
	const [ library, setLibrary ] = useState( false );

	const change = ( next, message ) => {
		setHistory( [ ...history, sections ] );
		setSections( next );
		if ( message ) {
			notify( message, [
				{ label: 'Rückgängig', onClick: () => setSections( sections ) },
			] );
		}
	};
	const undoLast = () => {
		if ( history.length ) {
			setSections( history[ history.length - 1 ] );
			setHistory( history.slice( 0, -1 ) );
		}
	};
	const move = ( index, delta ) => {
		const next = [ ...sections ];
		const [ item ] = next.splice( index, 1 );
		next.splice( index + delta, 0, item );
		change( next );
		notify(
			`„${ item.name }“ ist jetzt an Position ${ index + delta + 1 }.`
		);
	};
	const duplicate = ( index ) => {
		const copyOf = {
			...sections[ index ],
			id: `kopie-${ counter++ }`,
			name: `${ sections[ index ].name } (Kopie)`,
		};
		const next = [ ...sections ];
		next.splice( index + 1, 0, copyOf );
		change( next, `„${ sections[ index ].name }“ wurde dupliziert.` );
	};
	const toggleHidden = ( index ) => {
		const item = sections[ index ];
		change(
			sections.map( ( s, i ) =>
				i === index ? { ...s, hidden: ! s.hidden } : s
			),
			item.hidden
				? `„${ item.name }“ ist wieder sichtbar.`
				: `„${ item.name }“ ist ausgeblendet. Besucher sehen den Abschnitt nicht mehr; der Inhalt bleibt erhalten.`
		);
	};
	const insert = ( template ) => {
		const index = sections.findIndex( ( s ) => s.id === selected );
		const item = {
			id: `neu-${ counter++ }`,
			name: template.title,
			summary: 'Neuer Abschnitt mit Beispieltext',
			kind: template.id,
			hidden: false,
		};
		const next = [ ...sections ];
		next.splice( index + 1, 0, item );
		setLibrary( false );
		change(
			next,
			`„${ template.title }“ wurde unter „${ sections[ index ].name }“ eingefügt. Bestehende Inhalte bleiben unverändert.`
		);
		setSelected( item.id );
	};

	const sidebar = (
		<>
			<p className="vw-muted">
				Die Startseite besteht aus { sections.length } Abschnitten.
				Ordne sie mit den Pfeilen oder blende sie vorübergehend aus.
			</p>
			<ol className="vw-structure">
				{ sections.map( ( section, index ) => (
					<li
						key={ section.id }
						className={
							( section.hidden ? 'is-hidden ' : '' ) +
							( selected === section.id ? 'is-selected' : '' )
						}
					>
						<button
							type="button"
							className="vw-structure__name"
							onClick={ () => setSelected( section.id ) }
							aria-current={
								selected === section.id ? 'true' : undefined
							}
						>
							<strong>{ section.name }</strong>
							<span>
								{ section.hidden
									? 'Ausgeblendet – nur im Editor sichtbar'
									: section.summary }
							</span>
						</button>
						<span className="vw-structure__actions">
							<Button
								size="small"
								icon={ arrowUp }
								label={ `„${ section.name }“ nach oben` }
								accessibleWhenDisabled
								disabled={ index === 0 }
								onClick={ () => move( index, -1 ) }
							/>
							<Button
								size="small"
								icon={ arrowDown }
								label={ `„${ section.name }“ nach unten` }
								accessibleWhenDisabled
								disabled={ index === sections.length - 1 }
								onClick={ () => move( index, 1 ) }
							/>
							<Button
								size="small"
								icon={ copy }
								label={ `„${ section.name }“ duplizieren` }
								onClick={ () => duplicate( index ) }
							/>
							<Button
								size="small"
								icon={ section.hidden ? unseen : seen }
								label={
									section.hidden
										? `„${ section.name }“ einblenden`
										: `„${ section.name }“ ausblenden`
								}
								onClick={ () => toggleHidden( index ) }
							/>
						</span>
					</li>
				) ) }
			</ol>
			<Button
				variant="primary"
				icon={ plus }
				onClick={ () => setLibrary( true ) }
			>
				Abschnitt hinzufügen
			</Button>
			<p className="vw-muted vw-note">
				Neue Abschnitte kommen unter den ausgewählten Abschnitt.
			</p>
		</>
	);

	return (
		<EditorFrame
			title="Startseite"
			sidebarTitle="Seitenaufbau"
			sidebar={ sidebar }
			onUndo={ undoLast }
			canUndo={ history.length > 0 }
		>
			<div className="vw-canvas-page">
				{ sections.map( ( section ) => (
					<div
						key={ section.id }
						className={
							'vw-canvas-section' +
							( section.hidden ? ' is-hidden' : '' ) +
							( selected === section.id ? ' is-selected' : '' )
						}
					>
						<img
							src={ IMG(
								`vorlage-${ [ 'banner', 'karten', 'text-bild', 'zahlen', 'hinweise', 'aufruf', 'kartenstile', 'banner-tradition' ].includes( section.kind ) ? section.kind : 'karten' }.jpg`
							) }
							alt=""
						/>
						<span className="vw-canvas-section__label">
							{ section.name }
							{ section.hidden ? ' · ausgeblendet' : '' }
						</span>
					</div>
				) ) }
			</div>
			{ library && (
				<Modal
					title="Abschnitt hinzufügen"
					onRequestClose={ () => setLibrary( false ) }
					size="fill"
					className="vw-library-modal"
				>
					<Library onInsert={ insert } />
				</Modal>
			) }
		</EditorFrame>
	);
}
