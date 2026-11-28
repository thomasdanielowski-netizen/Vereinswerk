/**
 * Farbfeld mit Kontrastampel (Plan §10). Die Bewertung steht als Text daneben, nicht nur als Farbe.
 */
import {
	BaseControl,
	ColorPalette,
	Dropdown,
	Button,
} from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { contrastRating } from '../logic';

export function ContrastLight( {
	foreground,
	background,
	large = false,
	against,
} ) {
	const rating = contrastRating( foreground, background, large );
	return (
		<p className={ `vwa-contrast vwa-contrast--${ rating.level }` }>
			<span className="vwa-contrast__icon" aria-hidden="true" />
			<span>
				<strong>{ rating.label }</strong>
				{ against ? ` auf ${ against }` : '' } · Kontrast{ ' ' }
				{ rating.ratio }
			</span>
		</p>
	);
}

export default function ColorField( {
	label,
	value,
	onChange,
	colors = [],
	contrastWith,
	contrastLabel,
	large = false,
	help,
} ) {
	const id = useInstanceId( ColorField, 'vwa-color-field' );
	return (
		<BaseControl
			id={ id }
			label={ label }
			help={ help }
			__nextHasNoMarginBottom
		>
			<Dropdown
				popoverProps={ { placement: 'bottom-start' } }
				renderToggle={ ( { isOpen, onToggle } ) => (
					<Button
						id={ id }
						className="vwa-color-field__toggle"
						onClick={ onToggle }
						aria-expanded={ isOpen }
					>
						<span
							className="vwa-color-field__swatch"
							style={ { background: value } }
							aria-hidden="true"
						/>
						<span>{ value.toUpperCase() }</span>
						<span className="vwa-color-field__change">Ändern</span>
					</Button>
				) }
				renderContent={ () => (
					<div className="vwa-color-field__popover">
						<ColorPalette
							colors={ colors }
							value={ value }
							onChange={ ( next ) => next && onChange( next ) }
							clearable={ false }
						/>
					</div>
				) }
			/>
			{ contrastWith && (
				<ContrastLight
					foreground={ value }
					background={ contrastWith }
					large={ large }
					against={ contrastLabel }
				/>
			) }
		</BaseControl>
	);
}
