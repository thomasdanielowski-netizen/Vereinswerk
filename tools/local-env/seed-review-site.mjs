#!/usr/bin/env node
/**
 * Demo-Inhalte für die Bewertung der Designs anlegen (Phase 3, Q6).
 * Voraussetzung: `npm run env:start`. Idempotent; ersetzt frühere Demo-Inhalte.
 */
import { spawnSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const DIR = path.dirname( fileURLToPath( import.meta.url ) );
const result = spawnSync(
	process.execPath,
	[
		path.join( DIR, 'local-env.mjs' ),
		'wp',
		'eval-file',
		path.join( DIR, 'seed-review-site.php' ),
	],
	{ stdio: 'inherit' }
);
process.exit( result.status ?? 1 );
