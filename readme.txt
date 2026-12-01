=== S21NZ Universal ===
Contributors: s21nz
Author: Nazrul Islam (S21NZ), Amateur Radio Society of Bangladesh (ARSB)
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.6.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Free, lightweight, general-purpose theme that works without any page builder and keeps existing Elementor / Elementor Pro sites intact.

== Description ==

* Works on its own: native header/footer builder, sidebar layouts, Gutenberg, WooCommerce.
* Elementor-safe: Elementor Pro Theme Builder locations, Canvas/Full Width templates and the Header Footer Elementor addon are supported through documented APIs. Elementor data and assets are never modified or dequeued.
* Elementor mode (S21NZ Universal (left admin menu) → Integrations): Auto Detect (default), Native Theme Layout, Elementor Theme Builder Integration.
* Migration bridge: keeps a previous theme's global colors, fonts and per-page settings working for existing Elementor content (read-only).
* Light: 1 CSS file (5.8 KB gzipped) + 1 deferred vanilla JS file (2.7 KB gzipped, only with the native header). No jQuery, no web fonts, no icon fonts, no external requests.
* Admin-only Compatibility Checker and Theme Switch Report.

== Installation ==

1. Upload the s21nz-universal folder (or zip) under Appearance → Themes → Add New → Upload.
2. Test on a staging copy first.
3. Activate, then open S21NZ Universal (left admin menu) → Compatibility → Run scan now.

== Developer notes ==

Filters: s21nz_layout, s21nz_header_enabled, s21nz_footer_enabled, s21nz_title_enabled, s21nz_is_builder_page, s21nz_inline_css, s21nz_compat_matrix, s21nz_elementor_force_compat, s21nz_content_width.
Actions: s21nz_before_header, s21nz_after_header, s21nz_before_footer, s21nz_after_footer.

After editing assets/css/main.css run `node tools/minify-css.js` (or define SCRIPT_DEBUG to load the unminified file).

== Changelog ==

= 1.6.1 =
* Single posts: Previous / Next links are now cards with the post's Featured image (an ARSB-colored box when a post has none), category and date.
* View count (Post Views Counter) and Share buttons together in one bar.
* "More from ARSB" picture cards under each post (on by default; same category, filled up with the latest posts), with a "View all" link. Title and source can be changed under Blog → Single posts.

= 1.6.0 =
* Header settings: new "Menu design" card — ready-made looks (ARSB Professional, Simple, Bold bar) that fill in all menu settings in one click, a picture-based layout picker, a few basics (icons, button, two-line name, font), a mega menu picker from your menu items, a short guide, and the rest under "More options". Options that do not apply are hidden.
* Phone menu: logo and site name on top, full-width search, highlighted current page, cleaner sub-menus, Contact as a full-width button, social icons at the bottom.
* Desktop dropdowns use the same rounded icon tiles as the mega menu.

= 1.5.11 =
* Fix: the closed mega menu (e.g. Resources) opened when the mouse passed over the page below the header, such as the Call Sign search box. Its nested link lists stayed "visible" inside the hidden panel and caught the mouse.

= 1.5.10 =
* Top menu icons are on by default again, sized and spaced beside the text.
* Mega menu: every link gets the same rounded icon tile; long nested lists show 4 pages and a "+N more" link.
* Dropdown descriptions are off by default (WordPress copies page excerpts into menu descriptions); turn on under Header → Dropdown descriptions.

= 1.5.9 =
* Menu style setting: Clean underline, Soft pill, Two rows (menu in a dark bar), Centered, or Compact (a "Menu" button).
* Mega menu by item name (default: Resources): sub-items in columns; optional column headings (class s21-mega-heading) and a highlighted card (class s21-mega-feature). Nested pages show as small links.
* Dropdown items can show the menu item Description under the link.
* Site name in two lines next to the logo (short name + full name), top menu icons on/off, last menu item as a button.
* New font preset "Professional — Inter + Hind Siliguri" for English and Bangla; the menu uses the same font.

= 1.5.8 =
* Social icon style: Outline or Brand (official colours) for the header, top bar and ARSB Homepage footer.

= 1.5.7 =
* Top bar: optional thin bar above the header with a short text and the social icons (Header settings → Top bar).

= 1.5.6 =
* Safari: long dropdown menus (e.g. Resources) were cut off after the first row. The header no longer uses overflow-x: clip, which WebKit also applies vertically; the page itself now prevents side-scrolling (body overflow-x: hidden, as Astra did).
* Very long dropdowns on short screens: three columns when two are not enough, and scrolling inside the dropdown as a last resort, so every item can be reached.

= 1.5.5 =
* Credit text: no contact email; licence wording made accurate (free and open source, GPLv2 or later).

= 1.5.4 =
* Mobile header: phones (under 600px) show the logo + short name (ARSB) so the name never runs under the menu button; tablets and desktop keep the full name.

= 1.5.3 =
* ADS-B: read-only REST route /wp-json/arsb/v1/adsb for the "Live Flights over Bangladesh" page. Fetches adsb.lol (ODbL) server-side and shares one cached copy (180 s, or 20 s with S21NZ_ADSB_KEY in wp-config.php).

= 1.5.2 =
* Menus: dropdowns that would leave the screen open the other way; a long dropdown splits into two columns; side flyouts move up to stay on screen.

= 1.5.1 =
* Header: space above and below the logo so it no longer touches the top edge.

= 1.5.0 =
* Font style presets: Site default, Modern (Inter), Classic (Roboto + Roboto Slab), Friendly (Poppins + Hind Siliguri), Bangla first (Hind Siliguri), Elegant (Source Sans 3 + Playfair Display).
* Menu finish: weight setting, rotating dropdown arrow, sliding sub-item hover, soft header shadow.
* Ready-made footer: office map column (coordinates, address or Google Maps link), long menus split into two columns.
* Theme footer hides itself on pages that already print their own footer (filter s21nz_footer_enabled).
* Neutral naming: "Migration bridge" (previous theme colors, fonts and page settings); earlier settings carry over.

= 1.4.2 =
* Fix: Customizer preview stopped with "Maximum call stack size" (the settings check read the previewed option, which ran the check again). Settings saving is unchanged.

= 1.4.1 =
* Templates: "Preview on your site" opens the Customizer with the design shown only in the preview; Publish keeps it, closing cancels. Nothing is saved until Publish.

= 1.4.0 =
* Appearance → Customize → "S21NZ Universal": colors, fonts, layout, header, menu style, footer and blog with live preview (colors and sizes update instantly).
* Header and footer builders with drag & drop inside the Customizer.
* Quick access to WordPress menu editor (drag & drop items, live preview) from the Customizer and the settings screen.

= 1.3.0 =
* Templates tab: three one-click designs (ARSB Green, Ham Night, Clean Club) with previews. Design settings only; content, menus, widgets and builder layout are kept.
* About box on every settings screen: free for Amateur Radio organizations, clubs and HAMs; author and support contact.
* Footer credit now reads "Theme by S21NZ (ARSB)" (optional).

= 1.2.0 =
* Power search: header search bar opens a panel with instant results (posts, pages), keyboard navigation, Ctrl/Cmd+K or "/" to open, call-sign shortcut, quick links. Uses WordPress core search only.
* Export / import theme settings (with menu locations and logo) — Compatibility & Tools tab.

= 1.1.1 =
* Settings moved to a top-level admin menu "S21NZ Universal" right below Dashboard, with a sub-item per tab. The old Appearance address redirects.

= 1.1.0 =
* Menu style: hover effect (soft / underline / color), current-page indicator (underline / pill / color), dropdown style (card / flat / dark), font size, uppercase, custom colors.
* Sticky header shrink (and top row hides) after scrolling.
* Site layout: wide or boxed; content style: plain or cards.
* Blog tab: grid / list / classic, columns, excerpt length, meta, read-more text.
* Single posts: breadcrumbs (Rank Math when enabled), share buttons with copy link, related posts, previous/next links; post title option.
* Ready-made professional footer (logo, about, social, two menus, contact) without widgets; optional hide on front page; new "Footer Menu 2" location.

= 1.0.7 =
* Footer Builder: one checkbox to turn the whole theme footer off.

= 1.0.6 =
* Desktop menu: dropdown arrows stay beside their links; automatic fit (tighter spacing, then no icons, then mobile header) when the menu does not fit the row.

= 1.0.5 =
* No-sidebar pages use the full container width by default; 820px reading width is now an option.
* Desktop menu stays on one line; tighter ARSB Primary Menu spacing.

= 1.0.4 =
* Migration bridge now also reuses the previous theme's fonts (local font files left in wp-content), heading weight, sizes and text/heading/link colors while the theme font settings are empty.
* New "Header Widget Area" builder element and "Header" widget area (e.g. GTranslate).
* Optional social labels (icon + "Facebook").

= 1.0.3 =
* Header: option for full-window width; tagline no longer repeated next to a logo; site title stays on one line; search icon no longer shrinks.

= 1.0.2 =
* New General setting "Page titles": show, hide on Elementor pages, or hide on all pages.

= 1.0.1 =
* ARSB Primary Menu plugin: icons, submenu thumbnails, badges and CTA now styled in this theme's menus (the plugin only styled another theme's markup).
* New option: show site title next to the logo.
* Dropdowns of the last two menu items open leftwards so they stay on screen.

= 1.0.0 =
* Initial release.

Free and open source (GPLv2 or later), made for amateur radio organizations, clubs and HAMs. Anyone may use, change and share it under the licence.
Design by Nazrul Islam (S21NZ), Amateur Radio Society of Bangladesh (ARSB) — https://arsb.org.bd
