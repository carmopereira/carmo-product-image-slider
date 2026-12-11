#!/usr/bin/env node
/**
 * Compares the bundled vendor libraries in assets/vendor/ with the latest
 * versions published on npm.
 *
 * Usage: node scripts/check-vendor-updates.js [--body <file>]
 *
 * Prints a summary. With --body, writes a Markdown report to that file.
 * When run in GitHub Actions, sets the step output `outdated=true|false`.
 * Exits 0 either way; exits 1 only if a version cannot be read.
 */

const fs = require( 'fs' );
const path = require( 'path' );

const root = path.resolve( __dirname, '..' );
// VENDOR_DIR lets you point the check at another folder (useful for testing).
const vendorDir = process.env.VENDOR_DIR || path.join( root, 'assets', 'vendor' );

const LIBRARIES = [
	{
		name: 'PhotoSwipe',
		npm: 'photoswipe',
		file: 'photoswipe.umd.min.js',
		// Header comment: "PhotoSwipe 5.4.4 - https://photoswipe.com"
		pattern: /PhotoSwipe ([0-9]+\.[0-9]+\.[0-9]+) -/,
		changelog: 'https://github.com/dimsemenov/PhotoSwipe/releases',
		files: 'dist/umd/photoswipe.umd.min.js, dist/umd/photoswipe-lightbox.umd.min.js, dist/photoswipe.css',
	},
	{
		name: 'Flickity',
		npm: 'flickity',
		file: 'flickity.pkgd.min.js',
		// Header comment: "Flickity PACKAGED v3.0.0"
		pattern: /Flickity PACKAGED v([0-9]+\.[0-9]+\.[0-9]+)/,
		changelog: 'https://github.com/metafizzy/flickity/commits/master',
		files: 'dist/flickity.pkgd.min.js, dist/flickity.css',
	},
];

function readBundledVersion( lib ) {
	const contents = fs.readFileSync( path.join( vendorDir, lib.file ), 'utf8' );
	const match = contents.match( lib.pattern );

	if ( ! match ) {
		throw new Error( `Could not find the ${ lib.name } version in assets/vendor/${ lib.file }` );
	}

	return match[ 1 ];
}

async function fetchLatestVersion( lib ) {
	const url = `https://registry.npmjs.org/${ lib.npm.replace( '/', '%2F' ) }/latest`;
	const response = await fetch( url, { headers: { Accept: 'application/json' } } );

	if ( ! response.ok ) {
		throw new Error( `npm registry returned ${ response.status } for ${ lib.npm }` );
	}

	const data = await response.json();

	return data.version;
}

function compareVersions( a, b ) {
	const pa = a.split( '.' ).map( Number );
	const pb = b.split( '.' ).map( Number );

	for ( let i = 0; i < 3; i++ ) {
		if ( pa[ i ] !== pb[ i ] ) {
			return pa[ i ] - pb[ i ];
		}
	}

	return 0;
}

function bumpType( current, latest ) {
	const [ cMajor, cMinor ] = current.split( '.' ).map( Number );
	const [ lMajor, lMinor ] = latest.split( '.' ).map( Number );

	if ( lMajor > cMajor ) {
		return 'major — check for breaking changes';
	}

	if ( lMinor > cMinor ) {
		return 'minor';
	}

	return 'patch';
}

function buildReport( results ) {
	const outdated = results.filter( ( r ) => r.outdated );
	const lines = [];

	lines.push( 'The weekly check found newer versions of the bundled vendor libraries.', '' );
	lines.push( '| Library | Bundled | Latest on npm | Update |' );
	lines.push( '|---|---|---|---|' );

	for ( const r of results ) {
		const update = r.outdated ? bumpType( r.current, r.latest ) : 'up to date';
		lines.push( `| ${ r.name } (\`${ r.npm }\`) | ${ r.current } | ${ r.latest } | ${ update } |` );
	}

	lines.push( '', '### How to update', '' );

	for ( const r of outdated ) {
		lines.push(
			`- **${ r.name } ${ r.latest }**: read the [changelog](${ r.changelog }), then copy \`${ r.files }\` from \`npm pack ${ r.npm }@${ r.latest }\` into \`assets/vendor/\`.`
		);
	}

	lines.push(
		'',
		'After updating: add a `== Changelog ==` entry, run `npm run build` (bumps the version), test the carousel and lightbox on desktop and mobile, then `npm run plugin-zip`.',
		'',
		'_This issue is updated by the weekly **Vendor updates** workflow and closed automatically once everything is up to date._'
	);

	return lines.join( '\n' );
}

function setOutput( name, value ) {
	if ( process.env.GITHUB_OUTPUT ) {
		fs.appendFileSync( process.env.GITHUB_OUTPUT, `${ name }=${ value }\n` );
	}
}

async function main() {
	const bodyIndex = process.argv.indexOf( '--body' );
	const bodyFile = bodyIndex > -1 ? process.argv[ bodyIndex + 1 ] : null;

	const results = [];

	for ( const lib of LIBRARIES ) {
		const current = readBundledVersion( lib );
		const latest = await fetchLatestVersion( lib );
		const outdated = compareVersions( latest, current ) > 0;

		results.push( { ...lib, current, latest, outdated } );
		console.log( `${ outdated ? '⬆️ ' : '✅' } ${ lib.name }: bundled ${ current }, latest ${ latest }` );
	}

	const anyOutdated = results.some( ( r ) => r.outdated );

	if ( bodyFile ) {
		fs.writeFileSync( bodyFile, buildReport( results ) );
	}

	setOutput( 'outdated', anyOutdated ? 'true' : 'false' );
}

main().catch( ( error ) => {
	console.error( `❌ ${ error.message }` );
	process.exit( 1 );
} );
