/**
 * S21NZ Universal — navigation (vanilla JS, no dependencies, ~2 KB).
 * Mobile drawer, accessible submenu toggles, sticky shadow, scroll-to-top.
 * Only touches elements with .s21-* classes; never Elementor markup.
 */
( function () {
	'use strict';

	var doc = document;
	var root = doc.documentElement;
	var compact = doc.body.classList.contains( 's21-ml-compact' );

	/* ---- Mega menu (since 1.5.9) ----
	 * Top-level items with the class s21-mega show their sub-items in columns.
	 * A sub-item with the class s21-mega-heading starts a new column (its text
	 * becomes the column heading); without headings the items are split into
	 * up to three even columns. A sub-item with the class s21-mega-feature
	 * becomes a highlighted card on the right. Desktop only; the phone menu
	 * keeps the normal list. Without JavaScript the CSS grid fallback is used. */
	doc.querySelectorAll( '.s21-nav--desktop .s21-menu > li.s21-mega > .sub-menu' ).forEach( function ( panel ) {
		var items = Array.prototype.slice.call( panel.children );
		var feature = items.filter( function ( li ) { return li.classList.contains( 's21-mega-feature' ); } );
		var rest = items.filter( function ( li ) { return ! li.classList.contains( 's21-mega-feature' ); } );
		var isHead = function ( li ) { return li.classList.contains( 's21-mega-heading' ); };
		var cols = [];
		var cur = null;
		if ( rest.some( isHead ) ) {
			rest.forEach( function ( li ) {
				if ( isHead( li ) || ! cur ) {
					cur = { head: isHead( li ) ? li : null, items: [] };
					cols.push( cur );
				}
				if ( ! isHead( li ) ) {
					cur.items.push( li );
				}
			} );
		} else {
			var n = Math.min( 3, Math.max( 1, Math.ceil( rest.length / 4 ) ) );
			var per = Math.ceil( rest.length / n );
			for ( var c = 0; c < n; c++ ) {
				cols.push( { head: null, items: rest.slice( c * per, ( c + 1 ) * per ) } );
			}
		}
		cols.forEach( function ( col ) {
			var li = doc.createElement( 'li' );
			li.className = 's21-mega-col';
			if ( col.head ) {
				var a = col.head.querySelector( ':scope > a' );
				var href = a ? a.getAttribute( 'href' ) : '';
				var h = doc.createElement( href && '#' !== href ? 'a' : 'span' );
				h.className = 's21-mega-h';
				h.textContent = a ? a.textContent.trim() : '';
				if ( 'A' === h.tagName ) {
					h.href = href;
				}
				li.appendChild( h );
				col.head.parentNode.removeChild( col.head );
			}
			var ul = doc.createElement( 'ul' );
			ul.className = 's21-mega-list';
			col.items.forEach( function ( item ) {
				ul.appendChild( item );
				// Long nested lists: first 4 pages, then "more →" to the parent page.
				var sub = item.querySelector( ':scope > .sub-menu' );
				var parent = item.querySelector( ':scope > a' );
				if ( sub && sub.children.length > 5 ) {
					var hidden = Array.prototype.slice.call( sub.children, 4 );
					hidden.forEach( function ( li ) {
						li.classList.add( 's21-mega-more-hidden' );
					} );
					var more = doc.createElement( 'li' );
					more.className = 's21-mega-more';
					var link = doc.createElement( 'a' );
					var href = parent ? parent.getAttribute( 'href' ) : '';
					link.href = href || '#';
					link.textContent = '+' + hidden.length + ' more';
					// No real parent page: show the rest in place instead.
					if ( ! href || '#' === href ) {
						link.setAttribute( 'role', 'button' );
						link.addEventListener( 'click', function ( e ) {
							e.preventDefault();
							hidden.forEach( function ( li ) {
								li.classList.remove( 's21-mega-more-hidden' );
							} );
							more.parentNode.removeChild( more );
						} );
					} else {
						link.textContent += ' →';
					}
					more.appendChild( link );
					sub.appendChild( more );
				}
			} );
			li.appendChild( ul );
			panel.appendChild( li );
		} );
		feature.forEach( function ( li ) {
			panel.appendChild( li );
		} );
		panel.style.setProperty( '--s21-mega-cols', cols.length );
		panel.classList.add( 's21-mega-built' );
		if ( feature.length ) {
			panel.classList.add( 's21-mega-has-feature' );
		}
	} );

	// Compact menu style: the desktop "Menu" button uses the drawer, which lives in the
	// (hidden) mobile header, so move it to <body> where it can show at any width.
	if ( compact ) {
		var d = doc.getElementById( 's21-drawer' );
		if ( d && d.parentNode !== doc.body ) {
			doc.body.appendChild( d );
		}
	}

	/* ---- Submenu toggle buttons (keyboard + touch) ---- */
	doc.querySelectorAll( '.s21-nav .menu-item-has-children > a' ).forEach( function ( link ) {
		var li = link.parentNode;
		var btn = doc.createElement( 'button' );
		btn.type = 'button';
		btn.className = 's21-submenu-toggle';
		btn.setAttribute( 'aria-expanded', 'false' );
		btn.setAttribute( 'aria-label', ( link.textContent || '' ).trim() + ' submenu' );
		btn.innerHTML = '<svg class="s21-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
		link.insertAdjacentElement( 'afterend', btn );
		btn.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			var open = li.classList.toggle( 'is-open' );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
	} );

	// Close desktop dropdowns on outside click / Escape.
	doc.addEventListener( 'click', function ( e ) {
		doc.querySelectorAll( '.s21-nav--desktop li.is-open, .s21-nav--mobile li.is-open' ).forEach( function ( li ) {
			if ( ! li.contains( e.target ) ) {
				li.classList.remove( 'is-open' );
				var b = li.querySelector( ':scope > .s21-submenu-toggle' );
				if ( b ) {
					b.setAttribute( 'aria-expanded', 'false' );
				}
			}
		} );
	} );

	/* ---- Mobile drawer ---- */
	var drawer = doc.getElementById( 's21-drawer' );
	var toggles = doc.querySelectorAll( '.s21-menu-toggle' );
	var lastFocus = null;

	function setDrawer( open ) {
		if ( ! drawer ) {
			return;
		}
		drawer.hidden = ! open;
		root.classList.toggle( 's21-drawer-open', open );
		toggles.forEach( function ( t ) {
			t.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		} );
		if ( open ) {
			lastFocus = doc.activeElement;
			var first = drawer.querySelector( 'a, button, input' );
			if ( first ) {
				first.focus();
			}
		} else if ( lastFocus ) {
			lastFocus.focus();
		}
	}

	toggles.forEach( function ( t ) {
		t.addEventListener( 'click', function () {
			setDrawer( drawer && drawer.hidden );
		} );
	} );

	if ( drawer ) {
		drawer.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( '[data-s21-close]' ) ) {
				setDrawer( false );
			} else if ( e.target.closest( 'a[href]' ) && ! e.target.closest( '.s21-submenu-toggle' ) ) {
				// Same-page anchor links: close so the target is visible.
				setDrawer( false );
			}
		} );
		// Keep Tab focus inside the open drawer.
		drawer.addEventListener( 'keydown', function ( e ) {
			if ( 'Tab' !== e.key ) {
				return;
			}
			var items = drawer.querySelectorAll( 'a[href], button, input, select, textarea' );
			if ( ! items.length ) {
				return;
			}
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			if ( e.shiftKey && doc.activeElement === first ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && doc.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		} );
	}

	doc.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' !== e.key ) {
			return;
		}
		if ( drawer && ! drawer.hidden ) {
			setDrawer( false );
		}
		doc.querySelectorAll( '.s21-search-toggle[open]' ).forEach( function ( d ) {
			d.removeAttribute( 'open' );
		} );
	} );

	// Close the drawer if the viewport grows to the desktop header.
	var desktopHeader = doc.querySelector( '.s21-header-desktop' );
	window.addEventListener( 'resize', function () {
		if ( ! compact && drawer && ! drawer.hidden && desktopHeader && desktopHeader.offsetParent !== null ) {
			setDrawer( false );
		}
	}, { passive: true } );

	/* ---- Sticky shadow + scroll-to-top (one passive, rAF-throttled listener) ---- */
	var header = doc.querySelector( '.s21-header' );
	var toTop = doc.querySelector( '.s21-scroll-top' );
	var body = doc.body;
	var sticky = /\bs21-sticky-/.test( body.className );
	var ticking = false;

	// Is the header sticky at the current viewport size?
	function stickyNow() {
		if ( body.classList.contains( 's21-sticky-both' ) ) {
			return true;
		}
		var desktopVisible = desktopHeader && desktopHeader.offsetParent !== null;
		return ( body.classList.contains( 's21-sticky-desktop' ) && desktopVisible ) ||
			( body.classList.contains( 's21-sticky-mobile' ) && ! desktopVisible );
	}

	function onScroll() {
		ticking = false;
		var y = window.pageYOffset || root.scrollTop;
		if ( header && sticky ) {
			var on = stickyNow();
			header.classList.toggle( 'is-stuck', y > 4 && on );
			// Shrink with hysteresis so the height change cannot flicker.
			if ( on && y > 140 ) {
				header.classList.add( 'is-shrunk' );
			} else if ( ! on || y < 60 ) {
				header.classList.remove( 'is-shrunk' );
			}
		}
		if ( toTop ) {
			toTop.hidden = y < 600;
		}
	}

	if ( ( header && sticky ) || toTop ) {
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( onScroll );
			}
		}, { passive: true } );
		onScroll();
	}

	/* ---- Share: copy link ---- */
	doc.addEventListener( 'click', function ( e ) {
		var btn = e.target.closest && e.target.closest( '[data-s21-copy]' );
		if ( ! btn ) {
			return;
		}
		var url = btn.getAttribute( 'data-s21-copy' );
		var done = function () {
			btn.classList.add( 'is-copied' );
			btn.setAttribute( 'aria-label', btn.getAttribute( 'data-s21-copied' ) || 'Copied' );
			setTimeout( function () {
				btn.classList.remove( 'is-copied' );
			}, 2000 );
		};
		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( url ).then( done );
		} else {
			window.prompt( 'Copy link:', url );
		}
	} );

	/* ---- Desktop dropdown placement ----
	 * Measured each time a dropdown opens, so it works for any menu, at any
	 * screen size: a long top-level dropdown that would run below the screen
	 * splits into two columns; any dropdown that would run off the right (or
	 * left) edge opens the other way; a side flyout that would run below the
	 * screen moves up. */
	function placeSub( li ) {
		var sub = li.querySelector( ':scope > .sub-menu' );
		if ( ! sub || li.closest( '.s21-mega' ) ) {
			return;
		}
		var vw = root.clientWidth;
		var vh = window.innerHeight;
		var nested = !! li.parentNode.closest( '.sub-menu' );
		sub.classList.remove( 's21-open-left', 's21-open-right', 's21-sub-scroll' );
		sub.style.top = '';
		sub.style.maxHeight = '';

		if ( ! nested ) {
			sub.classList.remove( 's21-sub-cols', 's21-sub-cols-3' );
			if ( sub.getBoundingClientRect().bottom > vh - 12 && sub.children.length >= 8 ) {
				sub.classList.add( 's21-sub-cols' );
				// Very long lists (20+ items) on short screens: three columns.
				if ( sub.getBoundingClientRect().bottom > vh - 12 && sub.children.length >= 15 && vw >= 980 ) {
					sub.classList.add( 's21-sub-cols-3' );
				}
			}
			// Still below the screen: scroll inside the dropdown, so the last items can be reached
			// (the page can't scroll them into view while the header is sticky). Skipped when the
			// dropdown has its own flyouts, because a scrolling box would clip them.
			var box = sub.getBoundingClientRect();
			if ( box.bottom > vh - 12 && ! sub.querySelector( '.sub-menu' ) ) {
				sub.style.maxHeight = Math.max( 200, vh - box.top - 12 ) + 'px';
				sub.classList.add( 's21-sub-scroll' );
			}
		}

		var r = sub.getBoundingClientRect();
		if ( r.right > vw - 8 ) {
			sub.classList.add( 's21-open-left' );
			if ( sub.getBoundingClientRect().left < 8 ) {
				sub.classList.remove( 's21-open-left' );
			}
		} else if ( r.left < 8 ) {
			sub.classList.add( 's21-open-right' );
		}

		if ( nested ) {
			r = sub.getBoundingClientRect();
			if ( r.bottom > vh - 8 ) {
				var shift = Math.min( r.bottom - ( vh - 8 ), r.top - 8 );
				if ( shift > 0 ) {
					sub.style.top = ( parseFloat( getComputedStyle( sub ).top ) - shift ) + 'px';
				}
			}
		}
	}

	doc.querySelectorAll( '.s21-nav--desktop .menu-item-has-children' ).forEach( function ( li ) {
		var run = function () {
			placeSub( li );
		};
		li.addEventListener( 'mouseenter', run );
		li.addEventListener( 'focusin', run );
		var t = li.querySelector( ':scope > .s21-submenu-toggle' );
		if ( t ) {
			t.addEventListener( 'click', run );
		}
	} );

	/* ---- Desktop menu fit ----
	 * If a desktop header row is too narrow for its content, step through
	 * tighter levels: 1 = less padding / 14px, 2 = hide menu icons,
	 * 3 = use the mobile header at this width. Re-checked on resize. */
	var rows = doc.querySelectorAll( '.s21-header-desktop .s21-row__inner' );
	var levels = [ 's21-fit-1', 's21-fit-2', 's21-fit-3' ];

	// Measures visible items only: hidden dropdown panels are positioned
	// absolutely and would otherwise inflate scrollWidth.
	function overflowing() {
		for ( var i = 0; i < rows.length; i++ ) {
			var row = rows[ i ];
			if ( row.offsetParent === null ) {
				continue;
			}
			var box = row.getBoundingClientRect();
			var menus = row.querySelectorAll( '.s21-menu' );
			for ( var j = 0; j < menus.length; j++ ) {
				// Visible items only (Compact style hides most top-level items).
				var items = Array.prototype.filter.call( menus[ j ].children, function ( li ) {
					return li.getClientRects().length > 0;
				} );
				if ( ! items.length ) {
					continue;
				}
				var first = items[ 0 ].getBoundingClientRect();
				var last = items[ items.length - 1 ].getBoundingClientRect();
				// The menu's element box shrinks to the space it is given.
				var room = menus[ j ].closest( '.s21-el' ) || row;
				var roomBox = room.getBoundingClientRect();
				var prev = menus[ j ].closest( '.s21-zone' ).previousElementSibling;
				var prevBox = prev ? prev.getBoundingClientRect() : null;
				// Menu on its own line below the logo (Two rows / Centered styles): nothing to collide with.
				var prevRight = prevBox && prevBox.bottom > first.top + 2 ? prevBox.right : box.left;
				if ( last.right > Math.min( box.right, roomBox.right ) + 1 || first.left < prevRight - 1 || last.top > first.top + 4 ) {
					return true;
				}
			}
		}
		return false;
	}

	function fitMenu() {
		levels.forEach( function ( c ) {
			root.classList.remove( c );
		} );
		for ( var l = 0; l < levels.length && overflowing(); l++ ) {
			root.classList.add( levels[ l ] );
		}
	}

	if ( rows.length ) {
		var fitTimer;
		fitMenu();
		window.addEventListener( 'load', fitMenu );
		window.addEventListener( 'resize', function () {
			clearTimeout( fitTimer );
			fitTimer = setTimeout( fitMenu, 150 );
		}, { passive: true } );
		if ( doc.fonts && doc.fonts.ready ) {
			doc.fonts.ready.then( fitMenu );
		}
	}
}() );
