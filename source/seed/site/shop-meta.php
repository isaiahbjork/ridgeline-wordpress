<?php
/** Sentence-case product names and real titles/descriptions for the shop and product pages. */
$names = array(
	'home-plan'          => array( 'Ridgeline Home Plan', 'Ridgeline Home Plan, $179 a year | Columbus plumbing maintenance', 'A yearly whole-home plumbing inspection, water heater flush and main-line camera pass, plus 15% off repairs and no diagnostic fee. $179 a year, cancel any time.' ),
	'water-heater-flush' => array( 'Water heater flush and inspection', 'Water heater flush and inspection, $129 | Ridgeline Plumbing', 'Drain the sediment, test the relief valve, check the anode and venting: a $129 flat visit that adds years to a tank in Columbus hard water.' ),
	'drain-cleaning'     => array( 'Drain cleaning visit', 'Drain cleaning visit, from $149 | Ridgeline Plumbing', 'One sink, tub, shower or floor drain cleared for $149 flat, with a camera check if it’s still slow. Book online in two minutes.' ),
	'diagnostic-visit'   => array( 'Diagnostic visit', 'Plumbing diagnostic visit, $89 waived with repair | Ridgeline', 'A licensed plumber finds the real problem and writes a flat price for each option. The $89 is credited in full if you go ahead.' ),
);
foreach ( $names as $slug => $n ) {
	$p = get_page_by_path( $slug, OBJECT, 'product' );
	if ( ! $p ) { continue; }
	wp_update_post( array( 'ID' => $p->ID, 'post_title' => $n[0] ) );
	update_post_meta( $p->ID, '_yoast_wpseo_title', $n[1] );
	update_post_meta( $p->ID, '_yoast_wpseo_metadesc', $n[2] );
}
$shop = wc_get_page_id( 'shop' );
wp_update_post( array( 'ID' => $shop, 'post_title' => 'Fixed-price visits and the Home Plan' ) );
update_post_meta( $shop, '_yoast_wpseo_title', 'Fixed-price plumbing visits and the Home Plan | Ridgeline Plumbing' );
update_post_meta( $shop, '_yoast_wpseo_metadesc', 'Book a fixed-price plumbing visit in Columbus (drain cleaning $149, water heater flush $129, diagnostic $89) or join the $179-a-year Home Plan.' );
WP_CLI::log( 'shop meta done' );
