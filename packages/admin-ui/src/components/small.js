/**
 * Kleine Bausteine: Ein/Aus mit Klartext, Zurücksetzen, Erweitert, Wirkungsort, Vererbung,
 * Hilfeblock, leerer Zustand, Seitenkopf.
 */
import { Button, ToggleControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';
import { useState } from '@wordpress/element';
import {
	chevronDown,
	chevronUp,
	help as helpIcon,
	undo,
} from '@wordpress/icons';

export function ToggleText( { label, checked, onChange, on, off, help } ) {
	return (
		<ToggleControl
			__nextHasNoMarginBottom
			label={
				<span className="vwa-toggle-text">
					{ label }
					<span
						className={
							'vwa-toggle-text__state' +
							( checked ? ' is-on' : '' )
						}
					>
						{ checked
							? ( on ?? __( 'Visible', 'wir-mittendrin' ) )
							: ( off ?? __( 'Hidden', 'wir-mittendrin' ) ) }
					</span>
				</span>
			}
			checked={ checked }
			onChange={ onChange }
			help={ help }
		/>
	);
}

export function ResetToDefault( { defaultLabel, onReset, isDefault } ) {
	if ( isDefault ) {
		return (
			<p className="vwa-reset vwa-reset--default">
				{ __( 'Default of the design', 'wir-mittendrin' ) }
			</p>
		);
	}
	return (
		<Button
			className="vwa-reset"
			variant="link"
			icon={ undo }
			iconSize={ 18 }
			onClick={ onReset }
		>
			{ defaultLabel
				? sprintf(
						/* translators: %s: default value, e.g. "Medium". */
						__( 'Restore default: %s', 'wir-mittendrin' ),
						defaultLabel
					)
				: __( 'Restore default', 'wir-mittendrin' ) }
		</Button>
	);
}

export function Advanced( { children, label, initialOpen = false } ) {
	const [ open, setOpen ] = useState( initialOpen );
	return (
		<div className={ 'vwa-advanced' + ( open ? ' is-open' : '' ) }>
			<Button
				className="vwa-advanced__toggle"
				icon={ open ? chevronUp : chevronDown }
				iconPosition="right"
				aria-expanded={ open }
				onClick={ () => setOpen( ! open ) }
			>
				{ label ?? __( 'Advanced', 'wir-mittendrin' ) }
			</Button>
			{ open && (
				<div className="vwa-advanced__content">{ children }</div>
			) }
		</div>
	);
}

export function WhereVisible( { where, onShow } ) {
	return (
		<p className="vwa-where">
			<span className="vwa-where__label">
				{ __( 'Visible on:', 'wir-mittendrin' ) }
			</span>{ ' ' }
			{ where }
			{ onShow && (
				<Button variant="link" onClick={ onShow }>
					{ __( 'Show', 'wir-mittendrin' ) }
				</Button>
			) }
		</p>
	);
}

export function InheritanceBadge( { isGlobal, onUseGlobal, globalLabel } ) {
	return (
		<span className="vwa-inheritance">
			<span
				className={
					'vwa-badge ' +
					( isGlobal ? 'vwa-badge--global' : 'vwa-badge--local' )
				}
			>
				{ isGlobal
					? ( globalLabel ?? __( 'Global', 'wir-mittendrin' ) )
					: __( 'Individual', 'wir-mittendrin' ) }
			</span>
			{ ! isGlobal && onUseGlobal && (
				<Button variant="link" onClick={ onUseGlobal }>
					{ __( 'Use global setting', 'wir-mittendrin' ) }
				</Button>
			) }
		</span>
	);
}

/**
 * Hilfeblock mit den fünf Fragen aus Anforderung 39 (A39.02–A39.06).
 * @param {Object} root0             Eigenschaften.
 * @param {*}      root0.what        Eigenschaft „what“.
 * @param {*}      root0.effect      Eigenschaft „effect“.
 * @param {*}      root0.recommended Eigenschaft „recommended“.
 * @param {*}      root0.where       Eigenschaft „where“.
 * @param {*}      root0.undo        Eigenschaft „undo“.
 * @param {*}      root0.initialOpen Eigenschaft „initialOpen“.
 */
export function HelpBlock( {
	what,
	effect,
	recommended,
	where,
	undo: undoText,
	initialOpen = false,
} ) {
	const [ open, setOpen ] = useState( initialOpen );
	const rows = [
		[ __( 'What can I set here?', 'wir-mittendrin' ), what ],
		[ __( 'What does a change do?', 'wir-mittendrin' ), effect ],
		[ __( 'What is recommended?', 'wir-mittendrin' ), recommended ],
		[ __( 'Where do I see the change?', 'wir-mittendrin' ), where ],
		[ __( 'How do I undo it?', 'wir-mittendrin' ), undoText ],
	].filter( ( [ , text ] ) => text );
	return (
		<aside
			className="vwa-help"
			aria-label={ __( 'Help for this page', 'wir-mittendrin' ) }
		>
			<Button
				className="vwa-help__toggle"
				icon={ helpIcon }
				aria-expanded={ open }
				onClick={ () => setOpen( ! open ) }
			>
				{ open
					? __( 'Hide help', 'wir-mittendrin' )
					: __( 'Help for this page', 'wir-mittendrin' ) }
			</Button>
			{ open && (
				<dl className="vwa-help__list">
					{ rows.map( ( [ question, answer ] ) => (
						<div key={ question } className="vwa-help__item">
							<dt>{ question }</dt>
							<dd>{ answer }</dd>
						</div>
					) ) }
				</dl>
			) }
		</aside>
	);
}

export function EmptyState( { illustration, title, children, action } ) {
	return (
		<div className="vwa-empty">
			{ illustration && (
				<div className="vwa-empty__illustration" aria-hidden="true">
					{ illustration }
				</div>
			) }
			<h3 className="vwa-empty__title">{ title }</h3>
			<p className="vwa-empty__text">{ children }</p>
			{ action }
		</div>
	);
}

export function PageHeader( { title, description, actions, eyebrow } ) {
	return (
		<header className="vwa-page-header">
			<div>
				{ eyebrow && (
					<p className="vwa-page-header__eyebrow">{ eyebrow }</p>
				) }
				<h1 className="vwa-page-header__title">{ title }</h1>
				{ description && (
					<p className="vwa-page-header__description">
						{ description }
					</p>
				) }
			</div>
			{ actions && (
				<div className="vwa-page-header__actions">{ actions }</div>
			) }
		</header>
	);
}
