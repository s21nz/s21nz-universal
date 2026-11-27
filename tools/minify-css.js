/**
 * Dependency-free CSS minifier for the theme's own stylesheets.
 * Usage (from the theme folder):  node tools/minify-css.js
 * Writes assets/css/*.min.css next to each source file.
 * Conservative: strips comments/whitespace only; never rewrites values,
 * and keeps the space before ":" so descendant pseudo selectors stay intact.
 */
'use strict';
const fs = require( 'fs' );
const path = require( 'path' );
const dir = path.join( __dirname, '..', 'assets', 'css' );
for ( const f of fs.readdirSync( dir ) ) {
	if ( ! f.endsWith( '.css' ) || f.endsWith( '.min.css' ) || f === 'admin.css' || f === 'editor-style.css' ) {
		continue;
	}
	const src = fs.readFileSync( path.join( dir, f ), 'utf8' );
	const min = src
		.replace( /\/\*[\s\S]*?\*\//g, '' )
		.replace( /\s+/g, ' ' )
		.replace( /\s*([{};,>])\s*/g, '$1' )
		.replace( /:\s+/g, ':' )
		.replace( /;}/g, '}' )
		.trim();
	const out = f.replace( /\.css$/, '.min.css' );
	fs.writeFileSync( path.join( dir, out ), min + '\n' );
	console.log( out, src.length, '->', min.length, 'bytes' );
}
