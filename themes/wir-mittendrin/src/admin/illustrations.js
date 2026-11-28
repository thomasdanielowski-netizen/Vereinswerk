/**
 * Schlichte, eigene Illustrationen für Kacheln und leere Zustände (dekorativ, aria-hidden).
 */
const base = { viewBox: '0 0 120 80', 'aria-hidden': true, focusable: 'false' };

export const ContentArt = () => (
	<svg { ...base }>
		<rect x="18" y="10" width="64" height="60" rx="8" fill="#e9edfb" />
		<rect x="28" y="22" width="44" height="6" rx="3" fill="#3858e9" />
		<rect x="28" y="34" width="36" height="4" rx="2" fill="#a8b4f0" />
		<rect x="28" y="43" width="40" height="4" rx="2" fill="#a8b4f0" />
		<rect x="28" y="52" width="28" height="4" rx="2" fill="#a8b4f0" />
		<circle cx="90" cy="58" r="14" fill="#3858e9" />
		<path
			d="M84 58h12M90 52v12"
			stroke="#fff"
			strokeWidth="3"
			strokeLinecap="round"
		/>
	</svg>
);

export const DesignArt = () => (
	<svg { ...base }>
		<rect x="14" y="12" width="72" height="52" rx="8" fill="#fdf1e4" />
		<rect x="14" y="12" width="72" height="12" rx="6" fill="#254b6d" />
		<circle cx="34" cy="42" r="10" fill="#e99438" />
		<rect x="50" y="34" width="28" height="5" rx="2.5" fill="#254b6d" />
		<rect x="50" y="44" width="22" height="4" rx="2" fill="#c7a98a" />
		<path d="M92 20l14 14-26 26H66V46z" fill="#3858e9" />
	</svg>
);

export const ManageArt = () => (
	<svg { ...base }>
		<rect x="20" y="14" width="80" height="52" rx="8" fill="#eef2f5" />
		<rect x="30" y="26" width="26" height="8" rx="4" fill="#3858e9" />
		<circle cx="52" cy="30" r="5" fill="#fff" />
		<rect x="30" y="42" width="26" height="8" rx="4" fill="#c3c4c7" />
		<circle cx="34" cy="46" r="5" fill="#fff" />
		<rect x="64" y="27" width="26" height="5" rx="2.5" fill="#8c8f94" />
		<rect x="64" y="43" width="20" height="5" rx="2.5" fill="#8c8f94" />
	</svg>
);

export const ProjectsArt = () => (
	<svg { ...base }>
		<rect x="16" y="16" width="40" height="48" rx="6" fill="#e9edfb" />
		<rect x="64" y="16" width="40" height="48" rx="6" fill="#fdf1e4" />
		<rect x="22" y="22" width="28" height="18" rx="4" fill="#a8b4f0" />
		<rect x="70" y="22" width="28" height="18" rx="4" fill="#f2c79a" />
		<rect x="22" y="46" width="22" height="4" rx="2" fill="#3858e9" />
		<rect x="70" y="46" width="22" height="4" rx="2" fill="#e99438" />
	</svg>
);

export const DoneArt = () => (
	<svg { ...base }>
		<circle cx="60" cy="40" r="28" fill="#edfaef" />
		<path
			d="M46 40l10 10 18-20"
			fill="none"
			stroke="#007017"
			strokeWidth="6"
			strokeLinecap="round"
			strokeLinejoin="round"
		/>
	</svg>
);

/**
 * Schemata der Kopfbereich-Varianten (Bilder statt Zahlen).
 * @param {Object} root0           Eigenschaften.
 * @param {*}      root0.variant   Eigenschaft „variant“.
 * @param {*}      root0.logoScale Eigenschaft „logoScale“.
 */
export function HeaderScheme( { variant, logoScale = 1 } ) {
	const logo = <circle cx="14" cy="15" r={ 7 * logoScale } fill="#e99438" />;
	const nav = ( x ) =>
		[ 0, 1, 2, 3 ].map( ( i ) => (
			<rect
				key={ i }
				x={ x + i * 13 }
				y="13"
				width="10"
				height="4"
				rx="2"
				fill="#50575e"
			/>
		) );
	const btn = ( x, y = 10 ) => (
		<rect x={ x } y={ y } width="18" height="10" rx="5" fill="#3858e9" />
	);
	const layouts = {
		links: (
			<>
				{ logo }
				<rect
					x="25"
					y="12"
					width="26"
					height="6"
					rx="3"
					fill="#1e1e1e"
				/>
				{ nav( 70 ) }
				{ btn( 124 ) }
			</>
		),
		zentriert: (
			<>
				<circle cx="75" cy="7" r={ 5 * logoScale } fill="#e99438" />
				{ [ 0, 1, 2, 3 ].map( ( i ) => (
					<rect
						key={ i }
						x={ 50 + i * 13 }
						y="15"
						width="10"
						height="3"
						rx="1.5"
						fill="#50575e"
					/>
				) ) }
				<rect
					x="66"
					y="21"
					width="18"
					height="6"
					rx="3"
					fill="#3858e9"
				/>
			</>
		),
		geteilt: (
			<>
				{ nav( 6 ) }
				<circle cx="75" cy="15" r="7" fill="#e99438" />
				{ btn( 124 ) }
			</>
		),
		zweizeilig: (
			<>
				<rect x="0" y="0" width="150" height="9" fill="#eef2f5" />
				<rect
					x="6"
					y="3"
					width="30"
					height="3"
					rx="1.5"
					fill="#8c8f94"
				/>
				{ logo }
				{ nav( 82 ) }
			</>
		),
		kompakt: (
			<>
				<circle cx="10" cy="15" r="5" fill="#e99438" />
				<rect
					x="18"
					y="13"
					width="22"
					height="4"
					rx="2"
					fill="#1e1e1e"
				/>
				{ nav( 80 ) }
			</>
		),
		transparent: (
			<>
				<rect x="0" y="0" width="150" height="30" fill="#5b6470" />
				{ logo }
				<rect x="25" y="12" width="26" height="6" rx="3" fill="#fff" />
				{ [ 0, 1, 2, 3 ].map( ( i ) => (
					<rect
						key={ i }
						x={ 70 + i * 13 }
						y="13"
						width="10"
						height="4"
						rx="2"
						fill="#fff"
					/>
				) ) }
				{ btn( 124 ) }
			</>
		),
		klassisch: (
			<>
				<circle cx="16" cy="15" r="11" fill="#ea670c" />
				{ nav( 64 ) }
				<rect
					x="118"
					y="10"
					width="26"
					height="10"
					rx="5"
					fill="none"
					stroke="#ea670c"
					strokeWidth="2"
				/>
			</>
		),
	};
	return (
		<svg
			viewBox="0 0 150 30"
			aria-hidden="true"
			focusable="false"
			className="vw-scheme"
		>
			<rect width="150" height="30" fill="#fff" />
			{ layouts[ variant ] }
		</svg>
	);
}

/**
 * Schema eines Fußbereichs (Spalten bzw. Aufbau) für die Auswahlkacheln.
 *
 * @param {Object} props         Eigenschaften.
 * @param {string} props.variant Variante (1sp … 4sp, kompakt, umfangreich, klassisch).
 */
export function FooterScheme( { variant } ) {
	const columns = { '1sp': 1, '2sp': 2, '3sp': 3, '4sp': 4, umfangreich: 4 }[
		variant
	];
	const col = ( i, n ) => {
		const width = ( 140 - ( n - 1 ) * 8 ) / n;
		const x = 5 + i * ( width + 8 );
		return (
			<g key={ i }>
				<rect
					x={ x }
					y="6"
					width={ width * 0.6 }
					height="4"
					rx="2"
					fill="#fff"
				/>
				<rect
					x={ x }
					y="14"
					width={ width }
					height="3"
					rx="1.5"
					fill="#c3c4c7"
				/>
				<rect
					x={ x }
					y="20"
					width={ width * 0.8 }
					height="3"
					rx="1.5"
					fill="#c3c4c7"
				/>
			</g>
		);
	};
	return (
		<svg viewBox="0 0 150 90" className="vw-scheme" aria-hidden="true">
			{ /* Seite mit Inhalt, darunter der Fußbereich. */ }
			<rect x="0" y="0" width="150" height="90" fill="#f6f7f7" />
			<rect x="20" y="14" width="70" height="5" rx="2.5" fill="#c3c4c7" />
			<rect
				x="20"
				y="25"
				width="110"
				height="3"
				rx="1.5"
				fill="#dcdcde"
			/>
			<rect x="20" y="32" width="96" height="3" rx="1.5" fill="#dcdcde" />
			<g transform="translate(0 56)">
				<rect x="0" y="0" width="150" height="34" fill="#254b6d" />
				{ columns &&
					[ ...Array( columns ) ].map( ( _, i ) =>
						col( i, columns )
					) }
				{ variant === 'kompakt' && (
					<>
						<rect
							x="8"
							y="15"
							width="40"
							height="4"
							rx="2"
							fill="#fff"
						/>
						<rect
							x="98"
							y="15"
							width="44"
							height="4"
							rx="2"
							fill="#c3c4c7"
						/>
					</>
				) }
				{ variant === 'klassisch' && (
					<>
						<path
							d="M0 8 Q 37 0 75 8 T 150 8 V0 H0Z"
							fill="#f7c6a6"
						/>
						<rect
							x="50"
							y="18"
							width="50"
							height="4"
							rx="2"
							fill="#fff"
						/>
					</>
				) }
				{ variant === 'umfangreich' && (
					<rect
						x="5"
						y="28"
						width="140"
						height="2"
						rx="1"
						fill="#c3c4c7"
					/>
				) }
			</g>
		</svg>
	);
}
