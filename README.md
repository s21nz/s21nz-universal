# S21NZ Universal

A lightweight, general-purpose WordPress theme made for amateur radio organizations, clubs and HAMs. Built for the Amateur Radio Society of Bangladesh (ARSB) and free for anyone to use under the GPL.

It works without any page builder, and keeps existing Elementor / Elementor Pro sites working: Theme Builder locations, Canvas and Full Width templates, and header/footer add-ons, without touching Elementor data or how Elementor loads its files.

## Features

- **Header & footer builder** with drag & drop: logo, menus, search, buttons, social links and HTML blocks, with separate desktop and mobile layouts.
- **Power search** with a keyboard shortcut (Ctrl+K) and call-sign aware results.
- **Live Customizer** for colours, fonts, header, menus, blog and footer, plus three one-click starter designs with preview.
- **Menus that stay on screen.** A long dropdown splits into two columns, and a dropdown near the screen edge opens the other way. Phones show the short site name (for example "ARSB").
- **Elementor modes:** Auto, Native or Theme Builder, plus an admin compatibility checker.
- **Settings export/import** to move a design from staging to live.
- **Migration bridge** that reads (never changes) older Astra settings, so colours and page options carry over.
- Breadcrumbs, share buttons, related posts, sticky header, back-to-top button, WooCommerce styles.

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer

## Installation

1. Download a release zip (or zip the `s21nz-universal` folder).
2. In WordPress go to **Appearance → Themes → Add New → Upload Theme**, choose the zip and **Activate**.
3. Open **S21NZ Universal** in the admin menu to set the header, footer, colours and fonts.

When switching from Astra with Astra Pro, deactivate Astra Pro first.

## Development

- Front-end styles live in `assets/css/main.css`. After editing, rebuild the minified file:
  `node tools/minify-css.js`
- Version numbers are in `style.css`, `functions.php` (`S21NZ_VERSION`) and `readme.txt`.

## Credits

Design by Nazrul Islam (S21NZ), Amateur Radio Society of Bangladesh (ARSB): [arsb.org.bd](https://arsb.org.bd)

## License

GNU General Public License v2 or later: <https://www.gnu.org/licenses/gpl-2.0.html>

You may use, change and share this theme, including for commercial sites, under the terms of the GPL.
