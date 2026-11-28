/**
 * Einheitliche Aktionslogik einer Einstellungsseite (Plan §10.1): Statusband, Konflikt,
 * Veröffentlichen / Vorschau / Verwerfen und – räumlich getrennt – „Alles zurücksetzen“.
 */
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import {
	ActionBar,
	ConfirmDialog,
	DraftBanner,
	ResetToDefault,
} from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import Conflict from './conflict';

/**
 * Bildschirm lädt neu, wenn in der Kopfzeile „alles veröffentlicht“ wurde.
 *
 * @param {Function} reload Neu laden.
 */
export function useReloadOnPublish( reload ) {
	useEffect( () => {
		window.addEventListener( 'wir-mittendrin:published', reload );
		return () =>
			window.removeEventListener( 'wir-mittendrin:published', reload );
	}, [ reload ] );
}

/**
 * Vorschau der Webseite mit allen Entwürfen in einem neuen Tab.
 *
 * @param {string} url Vorschau-Adresse.
 */
export const openPreview = ( url ) =>
	window.open( url, 'wir-mittendrin-preview', 'noopener' );

export function SectionBanner( { count, onPublish, onDiscard } ) {
	const { config } = useApp();
	return (
		<DraftBanner
			count={ count }
			onPreview={
				config.draftPreviewUrl
					? () => openPreview( config.draftPreviewUrl )
					: undefined
			}
			onPublish={ onPublish }
			onDiscard={ onDiscard }
		/>
	);
}

export default function SectionActions( {
	section,
	resetLabel,
	resetText,
	onPublish,
	onDiscard,
	count,
} ) {
	const { config } = useApp();
	const [ confirmReset, setConfirmReset ] = useState( false );
	const [ confirmDiscard, setConfirmDiscard ] = useState( false );
	const publish = onPublish ?? section.publish;
	const discard = onDiscard ?? section.discard;
	const changes = count ?? section.draftCount;
	useReloadOnPublish( section.reload );
	return (
		<>
			<SectionBanner
				count={ section.isSaving ? 0 : changes }
				onPublish={ publish }
				onDiscard={ () => setConfirmDiscard( true ) }
			/>
			<Conflict
				conflict={ section.conflict }
				onKeepMine={ section.resolveKeepMine }
				onReload={ section.resolveReload }
			/>
			<ActionBar
				hasChanges={ changes > 0 }
				onPublish={ publish }
				onPreview={
					config.draftPreviewUrl
						? async () => {
								await section.flush();
								openPreview( config.draftPreviewUrl );
							}
						: undefined
				}
				onDiscard={ () => setConfirmDiscard( true ) }
				destructive={
					resetLabel
						? {
								label: resetLabel,
								onClick: () => setConfirmReset( true ),
							}
						: undefined
				}
			/>
			<p className="vw-autosave" aria-live="polite">
				{ section.isSaving
					? __( 'Saving draft …', 'wir-mittendrin' )
					: changes > 0 &&
						__(
							'Draft saved automatically. Visible on the website only after publishing.',
							'wir-mittendrin'
						) }
			</p>
			{ confirmDiscard && (
				<ConfirmDialog
					title={ __( 'Discard changes?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Discard', 'wir-mittendrin' ) }
					isDestructive
					onConfirm={ () => {
						setConfirmDiscard( false );
						discard();
					} }
					onCancel={ () => setConfirmDiscard( false ) }
				>
					<p>
						{ __(
							'Your unpublished changes on this page will be removed. The published state stays as it is.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
			{ confirmReset && (
				<ConfirmDialog
					title={ resetLabel }
					confirmLabel={ __( 'Reset', 'wir-mittendrin' ) }
					isDestructive
					onConfirm={ () => {
						setConfirmReset( false );
						section.reset();
					} }
					onCancel={ () => setConfirmReset( false ) }
				>
					<p>
						{ resetText ??
							__(
								'All settings on this page go back to the default of the design. This is saved as a draft first, so you can still look at it before publishing.',
								'wir-mittendrin'
							) }
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}

/**
 * Feld-Hülle mit Anker für die Suche und „Standard wiederherstellen“.
 *
 * @param {Object} props              Eigenschaften.
 * @param {string} props.section      Bereich.
 * @param {string} props.name         Schlüssel.
 * @param {Object} props.state        useSection-Ergebnis.
 * @param {string} props.defaultLabel Bezeichnung des Standards.
 * @param {Object} props.children     Inhalt.
 */
export function Field( { section, name, state, defaultLabel, children } ) {
	const def = state.meta[ name ]?.default;
	const value = state.values[ name ];
	return (
		<div id={ `vw-setting-${ section }-${ name }` } className="vw-field">
			{ children }
			<ResetToDefault
				isDefault={ JSON.stringify( value ) === JSON.stringify( def ) }
				defaultLabel={ defaultLabel }
				onReset={ () => state.change( name, def ) }
			/>
		</div>
	);
}
