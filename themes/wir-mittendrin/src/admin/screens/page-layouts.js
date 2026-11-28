/**
 * Webseite gestalten › Startseite und › Seitenlayouts (A05.09/.10, E02.11/.12, Phase 4b-2).
 *
 * „Startseite“ führt in den Seitenaufbau der Startseite (oder legt eine an), „Seitenlayouts“
 * zeigt die Vorlagenbibliothek als Übersicht und legt mit einer Vorlage eine neue Seite an.
 * Bearbeitet wird immer im Editor – hier wird nichts an Inhalten verändert.
 */
import { Button } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { EmptyState, HelpBlock, PageHeader } from '@wir-mittendrin/admin-ui';
import { api, errorText } from '../api';
import { useApp } from '../context';
import { ContentArt } from '../illustrations';
import { LoadError, Loading } from '../components/screen-states';

export function HomePage() {
	const { config, can } = useApp();
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Home page', 'wir-mittendrin' ) }
				description={ __(
					'The home page is the first thing visitors see. You arrange its sections in the page structure of the editor.',
					'wir-mittendrin'
				) }
			/>
			<div className="vw-card">
				{ config.frontPageEdit ? (
					<>
						<p>
							{ __(
								'Open the home page with the page structure: move, hide or add sections from the template library.',
								'wir-mittendrin'
							) }
						</p>
						<div className="vw-quick">
							<Button
								variant="primary"
								href={ config.frontPageEdit }
							>
								{ __(
									'Edit home page in the page structure',
									'wir-mittendrin'
								) }
							</Button>
							{ can.manage && (
								<Button
									variant="secondary"
									href="#/schnellstart/startseite"
								>
									{ __(
										'Create a new home page as a draft',
										'wir-mittendrin'
									) }
								</Button>
							) }
						</div>
					</>
				) : (
					<EmptyState
						illustration={ <ContentArt /> }
						title={ __(
							'Your website shows the latest posts on the home page.',
							'wir-mittendrin'
						) }
						action={
							can.manage && (
								<Button
									variant="primary"
									href="#/schnellstart/startseite"
								>
									{ __(
										'Create a home page',
										'wir-mittendrin'
									) }
								</Button>
							)
						}
					>
						{ __(
							'With your own home page you decide what visitors see first. It is created as a draft and becomes the home page when you publish it.',
							'wir-mittendrin'
						) }
					</EmptyState>
				) }
			</div>
			<HelpBlock
				{ ...{
					what: __(
						'The order and the content of the sections on your home page.',
						'wir-mittendrin'
					),
					effect: __(
						'Changes become visible on your website when you update the page in the editor.',
						'wir-mittendrin'
					),
					recommended: __(
						'Start with a banner, then your most important offers and a call to take part.',
						'wir-mittendrin'
					),
					where: __(
						'On the home page of your website.',
						'wir-mittendrin'
					),
					undo: __(
						'In the editor with “Undo” or via “Restore an earlier version” in the page structure.',
						'wir-mittendrin'
					),
				} }
			/>
		</>
	);
}

export function PageLayouts() {
	const { can } = useApp();
	const [ library, setLibrary ] = useState( null );
	const [ error, setError ] = useState( null );
	const load = () => {
		setError( null );
		api( '/library' )
			.then( setLibrary )
			.catch( ( e ) => setError( errorText( e ) ) );
	};
	useEffect( load, [] );
	if ( error ) {
		return <LoadError message={ error } onRetry={ load } />;
	}
	if ( ! library ) {
		return <Loading />;
	}
	const createLink = ( item, category ) => {
		if ( category === 'wir-mittendrin-startseiten' ) {
			return can.manage
				? `#/schnellstart/startseite/${ item.name.split( '/' )[ 1 ] }`
				: '';
		}
		return `#/schnellstart/seite/${ item.name.split( '/' )[ 1 ] }`;
	};
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Design the website', 'wir-mittendrin' ) }
				title={ __( 'Page layouts', 'wir-mittendrin' ) }
				description={ __(
					'Ready-made sections and home pages. In the editor you find them under “Add section”, with a preview in your design.',
					'wir-mittendrin'
				) }
			/>
			{ library.categories.map( ( cat ) => {
				const items = library.items.filter( ( i ) =>
					i.categories.includes( cat.slug )
				);
				if ( items.length === 0 ) {
					return null;
				}
				return (
					<section
						key={ cat.slug }
						className="vw-card vw-layouts"
						aria-labelledby={ `vw-layouts-${ cat.slug }` }
					>
						<h2 id={ `vw-layouts-${ cat.slug }` } className="vw-h2">
							{ cat.label }
						</h2>
						<ul className="vw-layouts__list">
							{ items.map( ( item ) => {
								const link = createLink( item, cat.slug );
								return (
									<li key={ item.name }>
										<div>
											<strong>{ item.title }</strong>
											<p className="vw-muted">
												{ item.use || item.description }
											</p>
										</div>
										{ item.available && link && (
											<Button
												variant="secondary"
												size="compact"
												href={ link }
											>
												{ __(
													'Create page with it',
													'wir-mittendrin'
												) }
												<span className="screen-reader-text">
													{ `: ${ item.title }` }
												</span>
											</Button>
										) }
									</li>
								);
							} ) }
						</ul>
					</section>
				);
			} ) }
		</>
	);
}
