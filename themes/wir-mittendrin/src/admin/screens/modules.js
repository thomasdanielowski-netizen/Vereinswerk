/**
 * Module (Plugin „Wir-mittendrin Core“, Bereich `modules`): Funktionen ein- und ausschalten. Inhalte
 * bleiben beim Ausschalten erhalten.
 */
import apiFetch from '@wordpress/api-fetch';
import { Button } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';
import { HelpBlock, PageHeader } from '@wir-mittendrin/admin-ui';
import { useApp } from '../context';
import useSection from '../hooks/use-section';
import { LoadError, Loading } from '../components/screen-states';
import SectionActions from '../components/section-actions';
import { SettingFields } from '../components/settings-fields';

export default function Modules() {
	const { config } = useApp();
	const section = useSection( 'modules' );
	if ( ! config.pluginActive ) {
		return (
			<div className="vw-card vw-card--pad">
				<p>
					{ __(
						'Modules are provided by the companion plugin “Wir-mittendrin Core”. Activate it to use projects, events, team and more.',
						'wir-mittendrin'
					) }
				</p>
			</div>
		);
	}
	if ( section.error ) {
		return (
			<LoadError message={ section.error } onRetry={ section.reload } />
		);
	}
	if ( ! section.state ) {
		return <Loading />;
	}
	return (
		<>
			<PageHeader
				eyebrow={ __( 'Manage the website', 'wir-mittendrin' ) }
				title={
					section.state.meta?.label ??
					__( 'Modules', 'wir-mittendrin' )
				}
				description={ section.state.meta?.description }
			/>
			<HelpBlock
				what={ __(
					'Which functions your website offers.',
					'wir-mittendrin'
				) }
				effect={ __(
					'Switched-off functions disappear from the administration and the website. Content remains saved.',
					'wir-mittendrin'
				) }
				recommended={ __(
					'Only switch on what you really use. That keeps the administration clear.',
					'wir-mittendrin'
				) }
				where={ __(
					'In the administration menu and on the pages that use the function.',
					'wir-mittendrin'
				) }
				undo={ __(
					'Simply switch the module on again; nothing is lost.',
					'wir-mittendrin'
				) }
			/>
			<section className="vw-card">
				<SettingFields
					section="modules"
					names={ Object.keys( section.meta ) }
					state={ section }
				/>
			</section>
			<SectionActions section={ section } />
			<SampleData />
		</>
	);
}

/**
 * Beispieldaten der Module (Freigabe 12, ADR-021): anlegen und – nur unveränderte – entfernen.
 */
function SampleData() {
	const { notify } = useApp();
	const [ state, setState ] = useState( null );
	const [ busy, setBusy ] = useState( false );
	const [ kept, setKept ] = useState( [] );
	const load = () =>
		apiFetch( { path: '/wir-mittendrin/v1/samples' } )
			.then( setState )
			.catch( () => setState( false ) );
	useEffect( () => {
		load();
	}, [] );
	if ( ! state ) {
		return null;
	}
	const run = async ( method ) => {
		setBusy( true );
		try {
			const result = await apiFetch( {
				path: '/wir-mittendrin/v1/samples',
				method,
			} );
			if ( method === 'DELETE' ) {
				setKept( result.kept || [] );
				notify(
					sprintf(
						/* translators: %d: Anzahl entfernter Einträge. */
						_n(
							'%d sample entry removed.',
							'%d sample entries removed.',
							result.removed,
							'wir-mittendrin'
						),
						result.removed
					)
				);
			} else {
				notify(
					__(
						'Sample content created. Look at it on the website.',
						'wir-mittendrin'
					)
				);
			}
			await load();
		} catch ( e ) {
			notify( e.message, [], 'error' );
		} finally {
			setBusy( false );
		}
	};
	return (
		<section
			className="vw-card vw-card--pad"
			aria-labelledby="vw-samples-title"
		>
			<h2 id="vw-samples-title">
				{ __( 'Sample content', 'wir-mittendrin' ) }
			</h2>
			<p>
				{ __(
					'Try out the modules with sample content: 3 projects, 4 events (one repeats weekly), 6 people, 6 partners with neutral pictures and a contact form. Sample content is marked and can be removed again; entries you have changed are kept.',
					'wir-mittendrin'
				) }
			</p>
			{ state.installed ? (
				<>
					<p className="vw-muted">
						{ sprintf(
							/* translators: 1: Anzahl, 2: davon geändert. */
							__(
								'%1$d sample entries, %2$d of them changed by you.',
								'wir-mittendrin'
							),
							state.count,
							state.changed
						) }
					</p>
					<Button
						variant="secondary"
						isDestructive
						isBusy={ busy }
						disabled={ busy }
						onClick={ () => run( 'DELETE' ) }
					>
						{ __(
							'Remove unchanged sample content',
							'wir-mittendrin'
						) }
					</Button>
				</>
			) : (
				<Button
					variant="secondary"
					isBusy={ busy }
					disabled={ busy || ! state.modules.length }
					onClick={ () => run( 'POST' ) }
				>
					{ __( 'Create sample content', 'wir-mittendrin' ) }
				</Button>
			) }
			{ kept.length > 0 && (
				<div className="vw-stack">
					<p>
						{ __(
							'These entries were changed and therefore kept:',
							'wir-mittendrin'
						) }
					</p>
					<ul className="vw-list">
						{ kept.map( ( k ) => (
							<li key={ k.id }>
								<a href={ k.edit }>{ k.title }</a>
							</li>
						) ) }
					</ul>
				</div>
			) }
		</section>
	);
}
