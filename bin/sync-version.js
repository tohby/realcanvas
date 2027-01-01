// Runs inside `npm version`: copies the new version into style.css.
const fs = require( 'fs' );
const { version } = require( '../package.json' );

const css = fs.readFileSync( 'style.css', 'utf8' );
if ( ! /^Version: .*$/m.test( css ) ) {
	throw new Error( 'No "Version:" line in style.css' );
}
fs.writeFileSync( 'style.css', css.replace( /^Version: .*$/m, `Version: ${ version }` ) );
