/**
 * S21NZ Universal — power search (vanilla JS, loaded only when enabled).
 * Instant results from the WordPress REST search endpoint, keyboard
 * navigation, Ctrl/Cmd+K or "/" to open, call-sign shortcut.
 */
( function () {
	'use strict';
	var panel = document.getElementById( 's21-psearch' );
	if ( ! panel ) {
		return;
	}
	var cfg = JSON.parse( panel.getAttribute( 'data-config' ) || '{}' );
	var t = cfg.i18n || {};
	var input = panel.querySelector( '.s21-psearch__input' );
	var list = panel.querySelector( '.s21-psearch__results' );
	var status = panel.querySelector( '.s21-psearch__status' );
	var quick = panel.querySelector( '.s21-psearch__quick' );
	var lastFocus = null;
	var timer = null;
	var active = -1;
	var cache = {};
	var controller = null;
	var callRe = /^\s*(S2[0-9][A-Z0-9]{1,4}(?:\/[A-Z0-9]+)?)\s*$/i;

	function esc( s ) {
		var d = document.createElement( 'div' );
		d.textContent = s == null ? '' : String( s );
		return d.innerHTML;
	}

	function open() {
		if ( ! panel.hidden ) {
			return;
		}
		lastFocus = document.activeElement;
		panel.hidden = false;
		document.documentElement.classList.add( 's21-psearch-open' );
		// Focus synchronously so keys typed right after Ctrl+K are not lost.
		input.focus();
		input.select();
	}

	function close() {
		if ( panel.hidden ) {
			return;
		}
		panel.hidden = true;
		document.documentElement.classList.remove( 's21-psearch-open' );
		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
	}

	function items() {
		return list.querySelectorAll( '[role="option"]' );
	}

	function setActive( i ) {
		var all = items();
		if ( ! all.length ) {
			active = -1;
			input.removeAttribute( 'aria-activedescendant' );
			return;
		}
		active = ( i + all.length ) % all.length;
		all.forEach( function ( el, k ) {
			el.classList.toggle( 'is-active', k === active );
			el.setAttribute( 'aria-selected', k === active ? 'true' : 'false' );
		} );
		input.setAttribute( 'aria-activedescendant', all[ active ].id );
		all[ active ].scrollIntoView( { block: 'nearest' } );
	}

	function row( id, url, title, meta, cls ) {
		return '<li id="s21ps-' + id + '" role="option" aria-selected="false" class="s21-psearch__item' + ( cls ? ' ' + cls : '' ) + '"><a href="' + esc( url ) + '" tabindex="-1"><span class="s21-psearch__title">' + title + '</span>' + ( meta ? '<span class="s21-psearch__meta">' + esc( meta ) + '</span>' : '' ) + '</a></li>';
	}

	function highlight( text, q ) {
		var safe = esc( text );
		var words = q.trim().split( /\s+/ ).filter( function ( w ) {
			return w.length > 1;
		} ).map( function ( w ) {
			return w.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
		} );
		if ( ! words.length ) {
			return safe;
		}
		return safe.replace( new RegExp( '(' + words.join( '|' ) + ')', 'gi' ), '<mark>$1</mark>' );
	}

	function render( q, results, failed ) {
		var html = '';
		var n = 0;
		var call = q.match( callRe );
		if ( call ) {
			var sign = call[ 1 ].toUpperCase();
			html += row( n++, cfg.callsign + ( cfg.callsign.indexOf( '?' ) > -1 ? '&' : '?' ) + 'callsign=' + encodeURIComponent( sign ), esc( t.callsign ) + ' <strong>' + esc( sign ) + '</strong>', '', 's21-psearch__item--call' );
		}
		( results || [] ).forEach( function ( r ) {
			var type = r.subtype === 'page' ? t.page : ( r.subtype === 'post' ? t.post : r.subtype );
			var title = document.createElement( 'textarea' );
			title.innerHTML = r.title || '';
			html += row( n++, r.url, highlight( title.value, q ), type );
		} );
		html += row( n++, cfg.search + '?s=' + encodeURIComponent( q ), esc( t.all ) + ' “' + esc( q ) + '”', '', 's21-psearch__item--all' );
		list.innerHTML = html;
		input.setAttribute( 'aria-expanded', 'true' );
		status.textContent = failed ? t.error : ( results && results.length ? '' : t.none );
		setActive( 0 );
	}

	function search( q ) {
		if ( cache[ q ] ) {
			render( q, cache[ q ] );
			return;
		}
		if ( controller ) {
			controller.abort();
		}
		controller = window.AbortController ? new AbortController() : null;
		status.textContent = t.searching;
		var url = cfg.rest + ( cfg.rest.indexOf( '?' ) > -1 ? '&' : '?' ) + 'search=' + encodeURIComponent( q ) + '&per_page=8&_fields=id,title,url,subtype';
		fetch( url, controller ? { signal: controller.signal } : {} ).then( function ( r ) {
			if ( ! r.ok ) {
				throw new Error( r.status );
			}
			return r.json();
		} ).then( function ( data ) {
			cache[ q ] = data;
			if ( input.value.trim() === q ) {
				render( q, data );
			}
		} ).catch( function ( e ) {
			if ( e && e.name === 'AbortError' ) {
				return;
			}
			render( q, [], true );
		} );
	}

	input.addEventListener( 'input', function () {
		var q = input.value.trim();
		clearTimeout( timer );
		if ( quick ) {
			quick.hidden = q.length > 0;
		}
		if ( q.length < 2 ) {
			list.innerHTML = '';
			status.textContent = '';
			input.setAttribute( 'aria-expanded', 'false' );
			return;
		}
		timer = setTimeout( function () {
			search( q );
		}, 220 );
	} );

	input.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'ArrowDown' ) {
			e.preventDefault();
			setActive( active + 1 );
		} else if ( e.key === 'ArrowUp' ) {
			e.preventDefault();
			setActive( active - 1 );
		} else if ( e.key === 'Enter' ) {
			var all = items();
			if ( active > -1 && all[ active ] ) {
				e.preventDefault();
				window.location.href = all[ active ].querySelector( 'a' ).href;
			}
		}
	} );

	list.addEventListener( 'mousemove', function ( e ) {
		var li = e.target.closest( '[role="option"]' );
		if ( li ) {
			setActive( Array.prototype.indexOf.call( items(), li ) );
		}
	} );

	document.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( '[data-s21-psearch-open]' ) ) {
			e.preventDefault();
			var drawer = document.getElementById( 's21-drawer' );
			if ( drawer && ! drawer.hidden ) {
				var closeBtn = drawer.querySelector( '[data-s21-close]' );
				if ( closeBtn ) {
					closeBtn.click();
				}
			}
			open();
		} else if ( e.target.closest( '[data-s21-psearch-close]' ) ) {
			close();
		}
	} );

	document.addEventListener( 'keydown', function ( e ) {
		var typing = /^(INPUT|TEXTAREA|SELECT)$/.test( ( document.activeElement || {} ).tagName ) || ( document.activeElement && document.activeElement.isContentEditable );
		if ( ( e.ctrlKey || e.metaKey ) && ( e.key === 'k' || e.key === 'K' ) ) {
			e.preventDefault();
			if ( panel.hidden ) {
				open();
			} else {
				close();
			}
		} else if ( e.key === '/' && ! typing && panel.hidden ) {
			e.preventDefault();
			open();
		} else if ( e.key === 'Escape' && ! panel.hidden ) {
			close();
		} else if ( e.key === 'Tab' && ! panel.hidden ) {
			// Keep focus inside the panel.
			var f = panel.querySelectorAll( 'input, button, a[href]' );
			var first = f[ 0 ];
			var last = f[ f.length - 1 ];
			if ( e.shiftKey && document.activeElement === first ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && document.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		}
	} );

	// Show the platform shortcut (⌘K on Mac).
	if ( /Mac|iPhone|iPad/.test( navigator.platform || '' ) ) {
		document.querySelectorAll( '.s21-psearch-trigger__kbd' ).forEach( function ( k ) {
			k.textContent = '⌘K';
		} );
	}
}() );
