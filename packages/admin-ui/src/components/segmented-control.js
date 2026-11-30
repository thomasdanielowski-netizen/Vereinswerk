/**
 * Umschalter mit wenigen gleichrangigen Optionen (z. B. Einsteiger/Experte, Desktop/Tablet/Smartphone).
 * Semantik: Radiogruppe mit echten Eingabefeldern; ersetzt die nur experimentell verfügbare
 * ToggleGroupControl aus @wordpress/components.
 */
import { useInstanceId } from '@wordpress/compose';

export default function SegmentedControl( {
	label,
	options,
	value,
	onChange,
	hideLabel = true,
} ) {
	const name = useInstanceId( SegmentedControl, 'vwa-segmented' );
	return (
		<fieldset className="vwa-segmented">
			<legend
				className={
					hideLabel ? 'screen-reader-text' : 'vwa-segmented__legend'
				}
			>
				{ label }
			</legend>
			<div className="vwa-segmented__track">
				{ options.map( ( option ) => (
					<label
						key={ option.value }
						htmlFor={ `${ name }-${ option.value }` }
						className={
							'vwa-segmented__option' +
							( option.value === value ? ' is-selected' : '' )
						}
					>
						<input
							type="radio"
							id={ `${ name }-${ option.value }` }
							name={ name }
							value={ option.value }
							checked={ option.value === value }
							onChange={ () => onChange( option.value ) }
						/>
						<span>{ option.label }</span>
					</label>
				) ) }
			</div>
		</fieldset>
	);
}
