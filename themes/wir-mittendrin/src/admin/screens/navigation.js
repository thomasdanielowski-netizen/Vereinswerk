/**
 * Vereinfachte Navigation (Plan §10, A15, Szenario 08): Seiten hinzufügen, Reihenfolge,
 * Untermenü, Entfernen mit Rückgängig. Grundlage ist das Menü (`wp_navigation`), das der
 * Kopfbereich tatsächlich anzeigt. Im Expertenmodus führt ein Link zum vollen Editor.
 */
import apiFetch from '@wordpress/api-fetch';
import { Button, SelectControl, TextControl } from '@wordpress/components';
import { useCallback, useEffect, useMemo, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import { arrowDown, arrowUp, trash } from '@wordpress/icons';
import {
	ActionBar,
	ConfirmDialog,
	HelpBlock,
	PageHeader,
	WhereVisible,
} from '@wir-mittendrin/admin-ui';
import { errorText } from '../api';
import { useApp } from '../context';
import {
	move,
	pageItem,
	readMenu,
	toggleSub,
	writeMenu,
} from '../navigation-model';
import { LoadError, Loading } from '../components/screen-states';
import EditingNotice from '../components/editing-notice';

export default function Navigation() {
	const { isExpert, notify, config, setDirty } = useApp();
	const [ menu, setMenu ] = useState( null );
	const [ items, setItems ] = useState( [] );
	const [ pages, setPages ] = useState( [] );
	const [ add, setAdd ] = useState( '' );
	const [ link, setLink ] = useState( { label: '', url: '' } );
	const [ error, setError ] = useState( null );
	const [ busy, setBusy ] = useState( false );
	const [ confirmDiscard, setConfirmDiscard ] = useState( false );

	const load = useCallback( async () => {
		setError( null );
		try {
			const fallback = await apiFetch( {
				path: '/wp-block-editor/v1/navigation-fallback',
			} );
			const post = await apiFetch( {
				path: `/wp/v2/navigation/${ fallback.id }?context=edit`,
			} );
			const model = readMenu( post.content.raw );
			setMenu( { id: post.id, raw: post.content.raw, ...model } );
			setItems( model.items );
			const list = await apiFetch( {
				path: '/wp/v2/pages?per_page=100&status=publish&orderby=menu_order&order=asc&_fields=id,title,link,menu_order,parent',
			} );
			setPages( list );
		} catch ( e ) {
			setError( errorText( e ) );
		}
	}, [] );
	useEffect( () => {
		load();
	}, [ load ] );

	const original = useMemo(
		() => JSON.stringify( menu?.items ?? [] ),
		[ menu ]
	);
	const changed = JSON.stringify( items ) !== original;
	useEffect( () => {
		setDirty( 'navigation', changed );
		return () => setDirty( 'navigation', false );
	}, [ changed, setDirty ] );

	if ( error ) {
		return <LoadError message={ error } onRetry={ load } />;
	}
	if ( ! menu ) {
		return <Loading />;
	}

	const save = async ( nextItems, previousRaw, message ) => {
		setBusy( true );
		try {
			const content = writeMenu( nextItems );
			const post = await apiFetch( {
				path: `/wp/v2/navigation/${ menu.id }`,
				method: 'POST',
				data: { content, status: 'publish' },
			} );
			const raw = post.content?.raw ?? content;
			const model = readMenu( raw );
			setMenu( { id: menu.id, raw, ...model } );
			setItems( model.items );
			setDirty( 'navigation', false );
			notify(
				message,
				previousRaw !== undefined
					? [
							{
								label: __( 'Undo', 'wir-mittendrin' ),
								onClick: () =>
									save(
										readMenu( previousRaw ).items,
										undefined,
										__(
											'The previous menu is active again.',
											'wir-mittendrin'
										)
									),
							},
						]
					: []
			);
		} catch ( e ) {
			notify( errorText( e ), [], 'error' );
		} finally {
			setBusy( false );
		}
	};

	const available = pages.filter(
		( p ) => ! items.some( ( i ) => i.id === p.id )
	);
	const remove = ( index ) => {
		const before = items;
		const removed = items[ index ];
		setItems( items.filter( ( _, i ) => i !== index ) );
		notify(
			sprintf(
				/* translators: %s: menu item. */
				__(
					'“%s” was removed from the menu. The page itself remains.',
					'wir-mittendrin'
				),
				removed.label
			),
			[
				{
					label: __( 'Undo', 'wir-mittendrin' ),
					onClick: () => setItems( before ),
				},
			]
		);
	};

	const siteEditorLink = `${ config.adminUrl }site-editor.php?p=%2Fnavigation%2F${ menu.id }`;

	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Navigation', 'wir-mittendrin' ) }
				description={ __(
					'The menu items at the top of your website.',
					'wir-mittendrin'
				) }
			/>
			<EditingNotice screen="gestalten-navigation" />
			<HelpBlock
				what={ __(
					'Which pages are in the menu and in which order.',
					'wir-mittendrin'
				) }
				effect={ __(
					'The menu changes on all pages and in the smartphone menu.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'At most six items; subpages as a submenu.',
					'wir-mittendrin'
				) }
				where={ __( 'In the header of every page.', 'wir-mittendrin' ) }
				undo={ __(
					'“Undo” right after saving or “Discard changes” before.',
					'wir-mittendrin'
				) }
			/>
			{ ! menu.supported ? (
				<section className="vw-card vw-card--pad">
					<p>
						{ __(
							'This menu contains special elements (for example search or social media). To keep them, edit it in the Site Editor.',
							'wir-mittendrin'
						) }
					</p>
					<Button variant="primary" href={ siteEditorLink }>
						{ __( 'Open in the Site Editor', 'wir-mittendrin' ) }
					</Button>
				</section>
			) : (
				<section className="vw-card" aria-labelledby="vw-menu">
					<h2 id="vw-menu" className="vw-card__title">
						{ __( 'Main menu', 'wir-mittendrin' ) }
					</h2>
					{ menu.pageList && items.length === 0 && (
						<div className="vw-note">
							<p>
								{ __(
									'At the moment the menu automatically shows all published pages.',
									'wir-mittendrin'
								) }
							</p>
							<Button
								variant="secondary"
								onClick={ () =>
									setItems(
										pages
											.filter( ( p ) => ! p.parent )
											.map( pageItem )
									)
								}
							>
								{ __(
									'Choose the menu items myself',
									'wir-mittendrin'
								) }
							</Button>
						</div>
					) }
					{ items.length > 0 && (
						<ol className="vw-menu-list">
							{ items.map( ( item, i ) => (
								<li
									key={ item.key }
									className={ item.sub ? 'is-sub' : '' }
								>
									<span className="vw-menu-list__title">
										{ item.sub && (
											<span aria-hidden="true">↳ </span>
										) }
										{ item.label }
										{ item.sub && (
											<span className="screen-reader-text">
												{ ' ' }
												{ __(
													'(submenu)',
													'wir-mittendrin'
												) }
											</span>
										) }
									</span>
									{ i > 0 && (
										<Button
											size="small"
											variant="link"
											onClick={ () =>
												setItems(
													toggleSub( items, i )
												)
											}
										>
											{ item.sub
												? __(
														'Main item',
														'wir-mittendrin'
													)
												: __(
														'Into submenu',
														'wir-mittendrin'
													) }
										</Button>
									) }
									<Button
										size="small"
										icon={ arrowUp }
										label={ sprintf(
											/* translators: %s: menu item. */
											__(
												'Move %s up',
												'wir-mittendrin'
											),
											item.label
										) }
										accessibleWhenDisabled
										disabled={ i === 0 }
										onClick={ () =>
											setItems( move( items, i, -1 ) )
										}
									/>
									<Button
										size="small"
										icon={ arrowDown }
										label={ sprintf(
											/* translators: %s: menu item. */
											__(
												'Move %s down',
												'wir-mittendrin'
											),
											item.label
										) }
										accessibleWhenDisabled
										disabled={ i === items.length - 1 }
										onClick={ () =>
											setItems( move( items, i, 1 ) )
										}
									/>
									<Button
										size="small"
										icon={ trash }
										label={ sprintf(
											/* translators: %s: menu item. */
											__( 'Remove %s', 'wir-mittendrin' ),
											item.label
										) }
										onClick={ () => remove( i ) }
									/>
								</li>
							) ) }
						</ol>
					) }
					<div className="vw-add-row">
						<SelectControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							label={ __( 'Add page', 'wir-mittendrin' ) }
							value={ add }
							options={ [
								{
									value: '',
									label: __(
										'Choose a page …',
										'wir-mittendrin'
									),
								},
								...available.map( ( p ) => ( {
									value: String( p.id ),
									label: p.title.rendered,
								} ) ),
							] }
							onChange={ setAdd }
						/>
						<Button
							variant="secondary"
							accessibleWhenDisabled
							disabled={ ! add }
							onClick={ () => {
								const page = pages.find(
									( p ) => String( p.id ) === add
								);
								setItems( [ ...items, pageItem( page ) ] );
								setAdd( '' );
							} }
						>
							{ __( 'Add', 'wir-mittendrin' ) }
						</Button>
					</div>
					{ isExpert && (
						<div className="vw-add-row">
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Link text', 'wir-mittendrin' ) }
								value={ link.label }
								onChange={ ( label ) =>
									setLink( { ...link, label } )
								}
							/>
							<TextControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __(
									'Address (URL)',
									'wir-mittendrin'
								) }
								type="url"
								value={ link.url }
								onChange={ ( url ) =>
									setLink( { ...link, url } )
								}
							/>
							<Button
								variant="secondary"
								accessibleWhenDisabled
								disabled={ ! link.label || ! link.url }
								onClick={ () => {
									setItems( [
										...items,
										{
											key: `custom-${ Date.now() }`,
											label: link.label,
											url: link.url,
											id: null,
											type: null,
											kind: 'custom',
											sub: false,
										},
									] );
									setLink( { label: '', url: '' } );
								} }
							>
								{ __( 'Add link', 'wir-mittendrin' ) }
							</Button>
						</div>
					) }
					<WhereVisible
						where={ __(
							'the header of all pages',
							'wir-mittendrin'
						) }
					/>
					<ActionBar
						hasChanges={ changed && ! busy }
						publishLabel={ __( 'Save menu', 'wir-mittendrin' ) }
						onPublish={ () =>
							save(
								items,
								menu.raw,
								__(
									'The menu was saved and is visible on your website.',
									'wir-mittendrin'
								)
							)
						}
						onDiscard={ () => setConfirmDiscard( true ) }
					/>
					{ isExpert && (
						<p>
							<Button variant="link" href={ siteEditorLink }>
								{ __(
									'Open the full menu editor',
									'wir-mittendrin'
								) }
							</Button>
						</p>
					) }
				</section>
			) }
			{ confirmDiscard && (
				<ConfirmDialog
					title={ __( 'Discard changes?', 'wir-mittendrin' ) }
					confirmLabel={ __( 'Discard', 'wir-mittendrin' ) }
					isDestructive
					onConfirm={ () => {
						setConfirmDiscard( false );
						setItems( menu.items );
					} }
					onCancel={ () => setConfirmDiscard( false ) }
				>
					<p>
						{ __(
							'The menu stays as it is on your website.',
							'wir-mittendrin'
						) }
					</p>
				</ConfirmDialog>
			) }
		</>
	);
}
