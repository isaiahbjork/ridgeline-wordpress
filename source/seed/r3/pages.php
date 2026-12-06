<?php
/** Round 3 page bodies: one closing band per page, intros that fill their width, no repeated blocks. */
function r3_pat( ...$slugs ) {
	return implode( "\n\n", array_map( function ( $s ) { return '<!-- wp:pattern {"slug":"ridgeline/' . $s . '"} /-->'; }, $slugs ) );
}
function r3_intro( $kicker, $title, $lede, $mod = '', $side = '' ) {
	$left = '<!-- wp:paragraph {"className":"rl-kicker"} -->
<p class="rl-kicker">' . $kicker . '</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"rl-intro__title"} -->
<h1 class="wp-block-heading rl-intro__title">' . $title . '</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rl-intro__lede"} -->
<p class="rl-intro__lede">' . $lede . '</p>
<!-- /wp:paragraph -->

<!-- wp:pattern {"slug":"ridgeline/intro-actions"} /-->';
	$cls = trim( 'rl-intro rl-intro--side ' . $mod );
	return '<!-- wp:group {"tagName":"section","align":"full","className":"' . $cls . '","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull ' . $cls . '"><!-- wp:group {"className":"rl-intro__row","layout":{"type":"default"}} -->
<div class="wp-block-group rl-intro__row"><!-- wp:group {"className":"rl-intro__main","layout":{"type":"default"}} -->
<div class="wp-block-group rl-intro__main">' . $left . '</div>
<!-- /wp:group -->

<!-- wp:group {"className":"rl-intro__side","layout":{"type":"default"}} -->
<div class="wp-block-group rl-intro__side"><!-- wp:pattern {"slug":"ridgeline/' . $side . '"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->

';
}
$svc_index = '<!-- wp:group {"tagName":"section","align":"full","className":"rl-svcindex","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-svcindex"><!-- wp:shortcode -->
[ridgeline_services_index]
<!-- /wp:shortcode --></section>
<!-- /wp:group -->';
$pages = array(
	'home'          => r3_pat( 'hero', 'price-finder', 'services-grid', 'how-it-works', 'promises', 'plan-band', 'reviews', 'service-area', 'emergency-band', 'faq', 'cta-book' ),
	'services'      => r3_intro( 'Services', 'Drains to water heaters, one flat price', 'Six kinds of work, each with its own page: the signs, how we fix it, and the flat rates. Every job starts with a diagnosis you can see and a price you approve before we start.', '', 'quick-chips' ) . $svc_index . "\n\n" . r3_pat( 'cta-slim' ),
	'pricing'       => r3_intro( 'Pricing', 'Prices we publish. And keep.', 'Three numbers cover most visits. Everything else gets a written flat price before any work starts, and it’s the price you pay even if the job runs long.', 'rl-intro--pricing', 'intro-prices' ) . r3_pat( 'pricing-table', 'cta-quote' ),
	'about'         => r3_intro( 'About Ridgeline', 'Family-run since 2009', 'Salaried plumbers, honest diagnoses, and the same phone number we started with. Here’s who answers it.', '', 'intro-photo' ) . r3_pat( 'about-story', 'about-crew', 'about-guarantee', 'cta-oncall' ),
	'service-areas' => r3_intro( 'Service areas', 'Columbus and the towns around the outer belt', 'Upper Arlington, Grandview, Clintonville, German Village, Bexley, Dublin, Hilliard, Worthington, Westerville and Grove City. No trip charge anywhere on this page.', 'rl-intro--compact', 'zip-box' ) . r3_pat( 'area-map', 'areas-list' ),
);
foreach ( $pages as $slug => $content ) {
	$p = get_page_by_path( $slug );
	wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $content ) ) );
	WP_CLI::log( "page $slug updated" );
}
