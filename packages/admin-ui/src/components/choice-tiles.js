/**
 * Visuelle Auswahlkacheln mit Mini-Vorschau (Bilder statt Zahlen, Q5).
 * Semantik: Radiogruppe mit echten Eingabefeldern (Pfeiltasten wählen, Tab verlässt die Gruppe).
 */
import { useInstanceId } from '@wordpress/compose';

export default function ChoiceTiles( {
	label,
	options,
	value,
	onChange,
	columns = 3,
	hideLabel = false,
	size = 'medium',
} ) {
	const name = useInstanceId( ChoiceTiles, 'vwa-choice' );
	return (
		<fieldset
			className={ `vwa-choice vwa-choice--${ size }` }
			style={ { '--vwa-choice-columns': columns } }
		>
			<legend
				className={
					hideLabel ? 'screen-reader-text' : 'vwa-choice__legend'
				}
			>
				{ label }
			</legend>
			<div className="vwa-choice__grid">
				{ options.map( ( option ) => (
					<label
						key={ option.value }
						htmlFor={ `${ name }-${ option.value }` }
						className={
							'vwa-choice__tile' +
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
							className="vwa-choice__input"
						/>
						<span
							className="vwa-choice__preview"
							aria-hidden="true"
						>
							{ option.image ? (
								<img
									src={ option.image }
									alt=""
									loading="lazy"
								/>
							) : (
								option.preview
							) }
						</span>
						<span className="vwa-choice__text">
							<span className="vwa-choice__label">
								{ option.label }
								{ option.badge && (
									<span className="vwa-badge">
										{ option.badge }
									</span>
								) }
							</span>
							{ option.description && (
								<span className="vwa-choice__description">
									{ option.description }
								</span>
							) }
						</span>
					</label>
				) ) }
			</div>
		</fieldset>
	);
}
