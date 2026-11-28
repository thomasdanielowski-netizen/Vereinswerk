/**
 * Designs – Prototyp für Spike S2 (Wechsel, Vorschau, Zurücksetzen). Endgültige Oberfläche: Phase 4b.
 */
import apiFetch from '@wordpress/api-fetch';
import {
	Button,
	Card,
	CardBody,
	CardHeader,
	Flex,
	Notice,
	Spinner,
} from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __, sprintf } from '@wordpress/i18n';
import ConfirmDialog from '../common/confirm-dialog';

export default function Designs() {
	const [ data, setData ] = useState( null );
	const [ confirm, setConfirm ] = useState( null );
	const [ notice, setNotice ] = useState( null );

	const load = () =>
		apiFetch( { path: '/vereinswerk/v1/designs' } ).then( setData );
	useEffect( () => {
		load().catch( ( e ) =>
			setNotice( { status: 'error', text: e.message } )
		);
	}, [] );

	const act = async ( action ) => {
		setConfirm( null );
		try {
			setData( await action() );
			setNotice( {
				status: 'success',
				text: __(
					'Done. Your content, menus and pictures were not changed.',
					'vereinswerk'
				),
			} );
		} catch ( e ) {
			setNotice( { status: 'error', text: e.message } );
		}
	};

	if ( ! data ) {
		return notice ? (
			<Notice status="error">{ notice.text }</Notice>
		) : (
			<Spinner />
		);
	}
	return (
		<div className="vw-designs">
			<p>
				{ __(
					'Choose the overall look of your website. Your content, menus and pictures always stay the same; only the design changes. Your adjustments are kept for each design.',
					'vereinswerk'
				) }
			</p>
			{ notice && (
				<Notice
					status={ notice.status }
					onRemove={ () => setNotice( null ) }
				>
					{ notice.text }
				</Notice>
			) }
			<div className="vw-designs__grid">
				{ data.designs.map( ( design ) => (
					<Card
						key={ design.slug }
						className={ design.active ? 'is-active' : '' }
					>
						<CardHeader>
							<strong>{ design.title }</strong>
							{ design.active && (
								<span className="vw-badge vw-badge--global">
									{ __( 'Active', 'vereinswerk' ) }
								</span>
							) }
						</CardHeader>
						<CardBody>
							<Flex gap={ 2 } wrap justify="flex-start">
								<Button
									variant="secondary"
									href={ design.previewUrl }
									target="_blank"
								>
									{ __( 'Preview', 'vereinswerk' ) }
								</Button>
								{ ! design.active && (
									<Button
										variant="primary"
										onClick={ () =>
											setConfirm( {
												type: 'switch',
												design,
											} )
										}
									>
										{ __(
											'Use this design',
											'vereinswerk'
										) }
									</Button>
								) }
								<Button
									variant="tertiary"
									isDestructive
									onClick={ () =>
										setConfirm( { type: 'reset', design } )
									}
								>
									{ __(
										'Reset design settings',
										'vereinswerk'
									) }
								</Button>
							</Flex>
						</CardBody>
					</Card>
				) ) }
			</div>
			<ConfirmDialog
				isOpen={ !! confirm }
				isDestructive={ confirm?.type === 'reset' }
				confirmButtonText={
					confirm?.type === 'reset'
						? __( 'Reset design settings', 'vereinswerk' )
						: __( 'Use this design', 'vereinswerk' )
				}
				onCancel={ () => setConfirm( null ) }
				onConfirm={ () =>
					act( () =>
						confirm.type === 'reset'
							? apiFetch( {
									path: `/vereinswerk/v1/designs/${ confirm.design.slug }/reset`,
									method: 'POST',
								} )
							: apiFetch( {
									path: '/vereinswerk/v1/designs/switch',
									method: 'POST',
									data: { design: confirm.design.slug },
								} )
					)
				}
			>
				{ confirm?.type === 'reset'
					? sprintf(
							/* translators: %s: design name */ __(
								'Reset all design adjustments of “%s” to the original state? Content is not affected.',
								'vereinswerk'
							),
							confirm?.design.title
						)
					: sprintf(
							/* translators: %s: design name */
							__(
								'Switch to “%s”? Stays the same: pages, posts, menus, pictures, organisation details. Changes: colours, fonts and the look of header, footer and boxes. Your adjustments to the current design are saved and come back when you switch back.',
								'vereinswerk'
							),
							confirm?.design.title
						) }
			</ConfirmDialog>
		</div>
	);
}
