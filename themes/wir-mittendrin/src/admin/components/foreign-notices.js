/**
 * Hinweise von WordPress und anderen Plugins (Q4.05). WordPress verschiebt sie in den Container
 * `#wir-mittendrin-foreign-notices` (AdminShell); dieser Baustein hängt den Container in die App
 * ein, ohne die Hinweise zu verändern. Eine Zusammenfassung lässt sie ein- und ausklappen.
 */
import { Button } from '@wordpress/components';
import { useEffect, useRef, useState } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';

const SELECTOR = '.notice, .updated, .error, .update-nag';

export default function ForeignNotices() {
	const slot = useRef( null );
	const [ count, setCount ] = useState( 0 );
	const [ open, setOpen ] = useState( true );

	useEffect( () => {
		const container = document.getElementById(
			'wir-mittendrin-foreign-notices'
		);
		if ( ! container || ! slot.current ) {
			return undefined;
		}
		slot.current.appendChild( container );
		const update = () =>
			setCount( container.querySelectorAll( SELECTOR ).length );
		update();
		const observer = new window.MutationObserver( update );
		observer.observe( container, { childList: true, subtree: true } );
		return () => observer.disconnect();
	}, [] );

	return (
		<section
			className={ 'vw-foreign' + ( count ? '' : ' is-empty' ) }
			aria-label={ __(
				'Notices from WordPress and plugins',
				'wir-mittendrin'
			) }
		>
			{ count > 0 && (
				<Button
					className="vw-foreign__toggle"
					variant="link"
					aria-expanded={ open }
					onClick={ () => setOpen( ! open ) }
				>
					{ sprintf(
						/* translators: %d: number of notices. */
						_n(
							'%d notice from WordPress or a plugin',
							'%d notices from WordPress or plugins',
							count,
							'wir-mittendrin'
						),
						count
					) }
				</Button>
			) }
			<div ref={ slot } hidden={ ! open } />
		</section>
	);
}
