<?php
/**
 * Power search (since 1.2.0).
 *
 * The header "Search" element opens a search panel with instant results
 * as you type (WordPress core REST endpoint /wp/v2/search: posts, pages and
 * other public content), keyboard navigation, Ctrl/⌘+K or "/" to open, a
 * call-sign shortcut (typing S21XX offers "Check call sign"), and quick
 * links from the Primary menu while the box is empty. No external service;
 * without JavaScript it falls back to the normal WordPress search page.
 *
 * @package S21NZ_Universal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function s21nz_power_search_on() {
	return 'power' === s21nz_opt( 'search_style' );
}

/**
 * Header trigger (replaces the small dropdown search when Power search is on).
 *
 * @param string $ctx desktop | mobile | drawer.
 */
function s21nz_power_search_trigger( $ctx ) {
	$GLOBALS['s21nz_power_search_used'] = true;
	$placeholder = s21nz_opt( 'search_placeholder' );
	$compact     = 'desktop' !== $ctx;
	echo '<a class="s21-psearch-trigger' . ( $compact ? ' s21-psearch-trigger--icon' : '' ) . ( 'drawer' === $ctx ? ' s21-psearch-trigger--wide' : '' ) . '" href="' . esc_url( home_url( '/?s=' ) ) . '" role="button" aria-haspopup="dialog" aria-controls="s21-psearch" data-s21-psearch-open>';
	echo s21nz_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
	echo '<span class="s21-psearch-trigger__text">' . esc_html( $placeholder ) . '</span>';
	echo '<kbd class="s21-psearch-trigger__kbd" aria-hidden="true">Ctrl K</kbd>';
	echo '</a>';
}

/**
 * Quick links shown before typing: top-level Primary menu items.
 *
 * @return array[] label, url.
 */
function s21nz_power_search_quick_links() {
	$locations = get_nav_menu_locations();
	if ( empty( $locations['primary'] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations['primary'] );
	$out   = array();
	foreach ( (array) $items as $item ) {
		if ( 0 === (int) $item->menu_item_parent && ! empty( $item->url ) && '#' !== $item->url ) {
			$out[] = array( wp_strip_all_tags( $item->title ), $item->url );
		}
		if ( count( $out ) >= 8 ) {
			break;
		}
	}
	return $out;
}

/**
 * Panel markup (printed once, in the footer, only if a trigger was used).
 */
function s21nz_power_search_panel() {
	if ( empty( $GLOBALS['s21nz_power_search_used'] ) ) {
		return;
	}
	$o        = s21nz_options();
	$callsign = $o['search_callsign_url'] ? $o['search_callsign_url'] : home_url( '/s21-call-sign-database/' );
	$config   = array(
		'rest'     => esc_url_raw( rest_url( 'wp/v2/search' ) ),
		'search'   => esc_url_raw( home_url( '/' ) ),
		'callsign' => esc_url_raw( $callsign ),
		'i18n'     => array(
			'searching' => __( 'Searching…', 's21nz-universal' ),
			'none'      => __( 'No results. Press Enter to search the whole site.', 's21nz-universal' ),
			'all'       => __( 'See all results for', 's21nz-universal' ),
			'callsign'  => __( 'Check call sign', 's21nz-universal' ),
			'error'     => __( 'Instant results are unavailable. Press Enter to search.', 's21nz-universal' ),
			'post'      => __( 'Post', 's21nz-universal' ),
			'page'      => __( 'Page', 's21nz-universal' ),
		),
	);
	?>
	<div id="s21-psearch" class="s21-psearch" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Search', 's21nz-universal' ); ?>" hidden data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>">
		<div class="s21-psearch__backdrop" data-s21-psearch-close></div>
		<div class="s21-psearch__box">
			<form class="s21-psearch__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo s21nz_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<label class="screen-reader-text" for="s21-psearch-input"><?php esc_html_e( 'Search for:', 's21nz-universal' ); ?></label>
				<input id="s21-psearch-input" class="s21-psearch__input" type="search" name="s" autocomplete="off" spellcheck="false" placeholder="<?php echo esc_attr( $o['search_placeholder'] ); ?>" role="combobox" aria-expanded="false" aria-controls="s21-psearch-results" aria-autocomplete="list">
				<button type="button" class="s21-psearch__esc" data-s21-psearch-close><span aria-hidden="true">Esc</span><span class="screen-reader-text"><?php esc_html_e( 'Close search', 's21nz-universal' ); ?></span></button>
			</form>
			<div class="s21-psearch__body">
				<ul id="s21-psearch-results" class="s21-psearch__results" role="listbox" aria-label="<?php esc_attr_e( 'Results', 's21nz-universal' ); ?>"></ul>
				<p class="s21-psearch__status" aria-live="polite"></p>
				<?php $quick = s21nz_power_search_quick_links(); if ( $quick ) : ?>
				<div class="s21-psearch__quick">
					<p class="s21-psearch__label"><?php esc_html_e( 'Quick links', 's21nz-universal' ); ?></p>
					<ul>
						<?php foreach ( $quick as $q ) : ?>
						<li><a href="<?php echo esc_url( $q[1] ); ?>"><?php echo esc_html( $q[0] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<?php endif; ?>
			</div>
			<p class="s21-psearch__foot"><span><kbd>↑</kbd><kbd>↓</kbd> <?php esc_html_e( 'move', 's21nz-universal' ); ?></span><span><kbd>Enter</kbd> <?php esc_html_e( 'open', 's21nz-universal' ); ?></span><span><kbd>Esc</kbd> <?php esc_html_e( 'close', 's21nz-universal' ); ?></span></p>
		</div>
	</div>
	<?php
	wp_enqueue_script( 's21nz-power-search', S21NZ_URI . '/assets/js/power-search.js', array(), s21nz_asset_ver( 'assets/js/power-search.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_footer', 's21nz_power_search_panel', 5 );
