/**
 * S21NZ Universal — admin (settings screen only). Vanilla JS.
 * Drag & drop builder, keyboard "Move to" fallback, confirmations.
 */
( function () {
	'use strict';

	var dragged = null;

	function serialize( form ) {
		form.querySelectorAll( '.s21b-json' ).forEach( function ( input ) {
			var areas = form.querySelectorAll( '.s21b-area' );
			var data = {};
			areas.forEach( function ( area ) {
				var layout = {};
				area.querySelectorAll( '.s21b-zone' ).forEach( function ( zone ) {
					var z = zone.getAttribute( 'data-zone' );
					if ( '_pool' === z ) {
						return;
					}
					layout[ z ] = Array.prototype.map.call( zone.querySelectorAll( '.s21b-chip' ), function ( c ) {
						return c.getAttribute( 'data-el' );
					} );
				} );
				data[ area.getAttribute( 'data-area' ) ] = layout;
			} );
			var next = JSON.stringify( 'footer' === input.getAttribute( 'data-group' ) ? data.footer : data );
			if ( input.value !== next ) {
				input.value = next;
				// Lets the Customizer (data-customize-setting-link) pick up the change.
				input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
			}
		} );
	}

	function syncSelect( chip ) {
		var zone = chip.closest( '.s21b-zone' );
		var sel = chip.querySelector( '.s21b-move' );
		if ( zone && sel ) {
			sel.value = zone.getAttribute( 'data-zone' );
		}
	}

	function afterChip( list, y ) {
		var chips = Array.prototype.slice.call( list.querySelectorAll( '.s21b-chip:not(.is-dragging)' ) );
		for ( var i = 0; i < chips.length; i++ ) {
			var box = chips[ i ].getBoundingClientRect();
			if ( y < box.top + box.height / 2 ) {
				return chips[ i ];
			}
		}
		return null;
	}

	document.querySelectorAll( '.s21b-area' ).forEach( function ( area ) {
		var form = area.closest( 'form' );

		area.addEventListener( 'dragstart', function ( e ) {
			var chip = e.target.closest && e.target.closest( '.s21b-chip' );
			if ( ! chip ) {
				return;
			}
			dragged = chip;
			chip.classList.add( 'is-dragging' );
			e.dataTransfer.effectAllowed = 'move';
			e.dataTransfer.setData( 'text/plain', chip.getAttribute( 'data-el' ) );
		} );

		area.addEventListener( 'dragend', function () {
			if ( dragged ) {
				dragged.classList.remove( 'is-dragging' );
				syncSelect( dragged );
				dragged = null;
				serialize( form );
			}
			area.querySelectorAll( '.is-over' ).forEach( function ( z ) {
				z.classList.remove( 'is-over' );
			} );
		} );

		area.querySelectorAll( '.s21b-zone' ).forEach( function ( zone ) {
			var list = zone.querySelector( '.s21b-list' );
			zone.addEventListener( 'dragover', function ( e ) {
				// Only accept chips from the same area (desktop chips stay in desktop).
				if ( ! dragged || dragged.closest( '.s21b-area' ) !== area ) {
					return;
				}
				e.preventDefault();
				zone.classList.add( 'is-over' );
				var after = afterChip( list, e.clientY );
				if ( after ) {
					list.insertBefore( dragged, after );
				} else {
					list.appendChild( dragged );
				}
			} );
			zone.addEventListener( 'dragleave', function () {
				zone.classList.remove( 'is-over' );
			} );
			zone.addEventListener( 'drop', function ( e ) {
				e.preventDefault();
				zone.classList.remove( 'is-over' );
			} );
		} );

		// Keyboard / no-drag fallback.
		area.addEventListener( 'change', function ( e ) {
			if ( ! e.target.classList.contains( 's21b-move' ) ) {
				return;
			}
			var chip = e.target.closest( '.s21b-chip' );
			var target = area.querySelector( '.s21b-zone[data-zone="' + e.target.value + '"] .s21b-list' );
			if ( chip && target ) {
				target.appendChild( chip );
				e.target.focus();
				serialize( form );
			}
		} );
	} );

	document.querySelectorAll( 'form' ).forEach( function ( form ) {
		if ( form.querySelector( '.s21b-area' ) ) {
			form.addEventListener( 'submit', function () {
				serialize( form );
			} );
		}
	} );

	// Confirm before actions that write data or change how pages render.
	document.querySelectorAll( 'form[data-confirm]' ).forEach( function ( form ) {
		form.addEventListener( 'submit', function ( e ) {
			if ( ! window.confirm( form.getAttribute( 'data-confirm' ) ) ) {
				e.preventDefault();
			}
		} );
	} );

	var modes = document.querySelector( '.s21-modes' );
	if ( modes ) {
		var current = modes.getAttribute( 'data-current' );
		modes.closest( 'form' ).addEventListener( 'submit', function ( e ) {
			var picked = modes.querySelector( 'input:checked' );
			if ( picked && picked.value !== current ) {
				var msg = 'native' === picked.value
					? 'Native Theme Layout: Elementor Theme Builder / addon headers, footers and templates will no longer be shown by the theme on any page (they are not deleted). Pages may look different. Continue?'
					: 'Changing the Elementor mode can change how existing pages look. Nothing is deleted, and you can switch back at any time. Continue?';
				if ( ! window.confirm( msg ) ) {
					e.preventDefault();
				}
			}
		} );
	}
}() );
