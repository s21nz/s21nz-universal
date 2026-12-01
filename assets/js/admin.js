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

/* Menu design card (since 1.6.0): ready-made looks, layout picker, mega menu chips. */
( function () {
	'use strict';
	var card = document.querySelector( '.s21md' );
	if ( ! card ) {
		return;
	}
	var form = card.closest( 'form' );
	var looks = {};
	try {
		looks = JSON.parse( card.getAttribute( 'data-looks' ) || '{}' );
	} catch ( e ) {}

	function field( key ) {
		return form.querySelectorAll( '[name="s21nz_universal[' + key + ']"]' );
	}
	function setValue( key, value ) {
		field( key ).forEach( function ( el ) {
			if ( 'radio' === el.type ) {
				el.checked = String( el.value ) === String( value );
			} else if ( 'checkbox' === el.type ) {
				el.checked = 'brand_style' === key ? 'stack' === value : !! Number( value );
			} else if ( 'hidden' !== el.type ) {
				el.value = value;
			}
		} );
	}

	// Mega menu chips write into the text field.
	var megaText = card.querySelector( '.s21md__megatext' );
	var chips = card.querySelectorAll( '[data-mega-item]' );
	function chipsToText() {
		var names = [];
		chips.forEach( function ( c ) {
			if ( c.checked ) {
				names.push( c.getAttribute( 'data-mega-item' ) );
			}
		} );
		megaText.value = names.join( ', ' );
	}
	function textToChips() {
		var list = megaText.value.toLowerCase().split( ',' ).map( function ( s ) { return s.trim(); } );
		chips.forEach( function ( c ) {
			c.checked = list.indexOf( c.getAttribute( 'data-mega-item' ).toLowerCase() ) !== -1;
		} );
	}
	chips.forEach( function ( c ) {
		c.addEventListener( 'change', chipsToText );
	} );

	// Show options only when they apply; describe the picked layout.
	var ldesc = card.querySelector( '.s21md__ldesc' );
	function rowOf( key ) {
		var el = form.querySelector( '[name="s21nz_universal[' + key + ']"]' );
		return el ? el.closest( 'tr' ) : null;
	}
	function sync() {
		var layout = form.querySelector( '[name="s21nz_universal[menu_layout]"]:checked' );
		var lv = layout ? layout.value : 'clean';
		if ( ldesc && layout ) {
			ldesc.textContent = layout.closest( 'label' ).getAttribute( 'title' );
		}
		var stack = form.querySelector( 'input[type=checkbox][name="s21nz_universal[brand_style]"]' );
		var custom = form.querySelector( '[name="s21nz_universal[menu_custom_colors]"]' );
		var show = {
			menu_bar_bg: 'bar' === lv,
			brand_short: !! ( stack && stack.checked ),
			menu_text: !! ( custom && custom.checked ),
			menu_accent: !! ( custom && custom.checked )
		};
		Object.keys( show ).forEach( function ( k ) {
			var r = rowOf( k );
			if ( r ) {
				r.hidden = ! show[ k ];
			}
		} );
	}

	// Ready-made looks: fill the form; the user still presses Save.
	var applying = false;
	card.querySelectorAll( '.s21md__look' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var values = looks[ btn.getAttribute( 'data-look' ) ] || {};
			applying = true;
			Object.keys( values ).forEach( function ( k ) {
				setValue( k, values[ k ] );
			} );
			textToChips();
			applying = false;
			card.querySelectorAll( '.s21md__look' ).forEach( function ( b ) {
				b.classList.toggle( 'is-picked', b === btn );
			} );
			var note = card.querySelector( '.s21md__applied' );
			if ( note ) {
				note.hidden = false;
			}
			sync();
			form.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		} );
	} );

	// A manual change after picking a look: the look is no longer "picked".
	form.addEventListener( 'change', function ( e ) {
		if ( ! applying && e.target !== form && e.target.closest && e.target.closest( '.s21md, .form-table' ) ) {
			card.querySelectorAll( '.s21md__look.is-picked' ).forEach( function ( b ) {
				b.classList.remove( 'is-picked' );
			} );
		}
		sync();
	} );
	sync();
}() );
