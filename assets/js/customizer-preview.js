/**
 * S21NZ Universal — Customizer live preview: colors, sizes and widths are
 * applied instantly as CSS variables (no reload).
 */
( function ( api ) {
	'use strict';
	if ( ! api || ! window.S21NZ_PREVIEW ) {
		return;
	}
	var cfg = window.S21NZ_PREVIEW;
	var root = document.documentElement;
	Object.keys( cfg.map ).forEach( function ( key ) {
		var prop = cfg.map[ key ][ 0 ];
		var unit = cfg.map[ key ][ 1 ];
		api( cfg.option + '[' + key + ']', function ( setting ) {
			setting.bind( function ( value ) {
				if ( value === '' || value === null || value === undefined ) {
					root.style.removeProperty( prop );
				} else {
					root.style.setProperty( prop, value + unit );
				}
			} );
		} );
	} );
}( window.wp && window.wp.customize ) );
