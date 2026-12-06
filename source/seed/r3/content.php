<?php
/**
 * Round 3 content: service pages, town pages and reviews from seed/content/*.json.
 * Bodies are ordinary blocks (headings, paragraphs, lists, details) so the office edits them in the block editor.
 * Run: ./wp-cli.sh eval-file /work/seed/r3/content.php   (safe to re-run)
 */
$dir = '/work/seed/content/';
$J   = function ( $f ) use ( $dir ) { return json_decode( file_get_contents( $dir . $f ), true ); };
$e   = function ( $t ) { return esc_html( $t ); };
$h2  = function ( $t ) use ( $e ) { return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . $e( $t ) . "</h2>\n<!-- /wp:heading -->\n\n"; };
$pp  = function ( $t ) use ( $e ) { return "<!-- wp:paragraph -->\n<p>" . $e( $t ) . "</p>\n<!-- /wp:paragraph -->\n\n"; };
$grp = function ( $cls, $inner ) { return "<!-- wp:group {\"className\":\"$cls\",\"layout\":{\"type\":\"default\"}} -->\n<div class=\"wp-block-group $cls\">$inner</div>\n<!-- /wp:group -->\n\n"; };
$lst = function ( $items, $cls, $ordered = false ) {
	$tag = $ordered ? 'ol' : 'ul';
	$out = '<!-- wp:list {' . ( $ordered ? '"ordered":true,' : '' ) . '"className":"' . $cls . '"} -->' . "\n<$tag class=\"wp-block-list $cls\">";
	foreach ( $items as $li ) { $out .= "<!-- wp:list-item -->\n<li>$li</li>\n<!-- /wp:list-item -->"; }
	return $out . "</$tag>\n<!-- /wp:list -->\n\n";
};
$det = function ( $q, $a ) use ( $e ) { return "<!-- wp:details {\"className\":\"rl-faq__item\"} -->\n<details class=\"wp-block-details rl-faq__item\"><summary>" . $e( $q ) . "</summary><!-- wp:paragraph -->\n<p>" . $e( $a ) . "</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->\n\n"; };
$sc  = function ( $s ) { return "<!-- wp:shortcode -->\n$s\n<!-- /wp:shortcode -->\n\n"; };

/* ---------- Services ---------- */
$old_titles = array( 'Drain cleaning', 'Water heaters', 'Sewer lines', 'Leak repair', 'Fixtures', 'Emergency service' );
$alts = array( 'drain-cleaning' => 'A plumber’s hands loosening the P-trap under a kitchen sink', 'water-heaters' => 'Luis looking over a tank water heater in a whitewashed basement', 'sewer-lines' => 'Dan feeding a sewer camera into a basement cleanout', 'leak-repair' => 'Two copper supply lines exposed in an opened plaster wall', 'fixtures' => 'A copper elbow being sweated with a torch', 'emergency-plumbing' => 'A hand turning the main water shut-off on a basement wall' );
$icons = array( 'drain-cleaning' => 'drain', 'water-heaters' => 'heater', 'sewer-lines' => 'sewer', 'leak-repair' => 'leak', 'fixtures' => 'faucet', 'emergency-plumbing' => 'clock' );
foreach ( $J( 'services.json' ) as $i => $s ) {
	$found = get_page_by_path( $s['slug'], OBJECT, 'rl_service' );
	if ( ! $found ) { $x = get_posts( array( 'post_type' => 'rl_service', 'title' => $old_titles[ $i ], 'numberposts' => 1, 'post_status' => 'any' ) ); $found = $x ? $x[0] : null; }
	$body  = $grp( 'rl-sp-sec rl-sp-signs', $h2( 'Signs it’s this' ) . $lst( array_map( function ( $g ) use ( $e ) { return '<strong>' . $e( $g['t'] ) . '</strong> ' . $e( $g['d'] ); }, $s['signs'] ), 'rl-signs' ) );
	$body .= $grp( 'rl-sp-sec rl-sp-how', $h2( 'How we fix it' ) . $lst( array_map( function ( $g ) use ( $e ) { return '<strong>' . $e( $g['t'] ) . '</strong> ' . $e( $g['d'] ); }, $s['steps'] ), 'rl-howlist', true ) . $sc( '[ridgeline_evidence type="' . $s['evidence'] . '" caption="' . esc_attr( $s['evidence_caption'] ) . '"]' ) );
	foreach ( $s['sections'] as $sec ) {
		$body .= $grp( 'rl-sp-sec', $h2( $sec['h'] ) . implode( '', array_map( $pp, $sec['p'] ) ) );
	}
	$body .= $grp( 'rl-sp-sec rl-sp-faq', $h2( 'Questions we get' ) . implode( '', array_map( function ( $f ) use ( $det ) { return $det( $f['q'], $f['a'] ); }, $s['faqs'] ) ) );
	$id = wp_insert_post( wp_slash( array( 'ID' => $found ? $found->ID : 0, 'post_type' => 'rl_service', 'post_status' => 'publish', 'post_title' => $s['name'], 'post_name' => $s['slug'], 'menu_order' => $i, 'post_content' => $body, 'post_excerpt' => $s['lede'] ) ) );
	$meta = array( 'rl_h1' => $s['h1'], 'rl_price' => $s['price'], 'rl_price_note' => $s['price_note'], 'rl_time' => $s['time'], 'rl_lede' => $s['lede'],
		'rl_rates' => wp_json_encode( $s['rates'], JSON_UNESCAPED_UNICODE ), 'rl_faqs' => wp_json_encode( $s['faqs'], JSON_UNESCAPED_UNICODE ), 'rl_related' => implode( ',', $s['related'] ),
		'rl_photo_alt' => $alts[ $s['slug'] ], 'rl_symptom' => $s['signs'][0]['t'] . '. ' . $s['signs'][0]['d'],
		'_yoast_wpseo_title' => $s['h1'] . ', ' . $s['price'] . ' ' . $s['price_note'] . ' | Ridgeline Plumbing', '_yoast_wpseo_metadesc' => $s['lede'], '_yoast_wpseo_focuskw' => strtolower( $s['h1'] ) );
	foreach ( $meta as $k => $v ) { update_post_meta( $id, $k, wp_slash( $v ) ); }
	if ( function_exists( 'update_field' ) ) {
		update_field( 'icon', $icons[ $s['slug'] ], $id ); update_field( 'price_label', $s['price'] . ' ' . $s['price_note'], $id ); update_field( 'anchor', $s['slug'], $id );
		update_field( 'summary', $s['lede'], $id ); update_field( 'timing', $s['time'], $id );
		update_field( 'includes', implode( "\n", array_map( function ( $r ) { return $r['name'] . ' ' . $r['price']; }, $s['rates'] ) ), $id );
	}
	WP_CLI::log( "service $id {$s['slug']}" );
}

/* ---------- Towns ---------- */
$areas = $J( 'areas.json' );
$keep  = array();
foreach ( $areas as $i => $a ) {
	$found = get_page_by_path( $a['slug'], OBJECT, 'rl_area' );
	if ( ! $found ) { $x = get_posts( array( 'post_type' => 'rl_area', 'title' => $a['name'], 'numberposts' => 1, 'post_status' => 'any' ) ); $found = $x ? $x[0] : null; }
	$calls = array_map( function ( $c ) use ( $e ) { return '<a href="' . esc_url( home_url( '/services/' . $c['service'] . '/' ) ) . '"><strong>' . $e( $c['t'] ) . '</strong></a> ' . $e( $c['d'] ); }, $a['calls'] );
	$body  = $grp( 'rl-sp-sec rl-ar-notes', $h2( 'Plumbing in ' . $a['name'] ) . implode( '', array_map( $pp, $a['notes'] ) ) );
	$body .= $grp( 'rl-sp-sec rl-ar-calls', $h2( 'Common calls in ' . $a['name'] ) . $lst( $calls, 'rl-calls' ) );
	$id = wp_insert_post( wp_slash( array( 'ID' => $found ? $found->ID : 0, 'post_type' => 'rl_area', 'post_status' => 'publish', 'post_title' => $a['name'], 'post_name' => $a['slug'], 'menu_order' => $i, 'post_content' => $body, 'post_excerpt' => $a['lede'] ) ) );
	$keep[] = $id;
	$meta = array( 'rl_h1' => $a['h1'], 'rl_lede' => $a['lede'], 'rl_zips' => implode( ',', $a['zips'] ), 'rl_nearby' => implode( ',', $a['nearby'] ),
		'_yoast_wpseo_title' => $a['h1'] . ' | ' . $a['arrival'] . ', no trip charge | Ridgeline', '_yoast_wpseo_metadesc' => $a['lede'], '_yoast_wpseo_focuskw' => strtolower( 'plumber ' . $a['name'] ) );
	foreach ( $meta as $k => $v ) { update_post_meta( $id, $k, wp_slash( $v ) ); }
	if ( function_exists( 'update_field' ) ) {
		update_field( 'neighborhoods', implode( ', ', $a['hoods'] ), $id ); update_field( 'local_notes', $a['notes'][0], $id );
		update_field( 'response_time', $a['arrival'], $id ); update_field( 'trip_charge', 0, $id );
	}
	WP_CLI::log( "town $id {$a['slug']}" );
}
foreach ( get_posts( array( 'post_type' => 'rl_area', 'numberposts' => -1, 'post_status' => 'any', 'exclude' => $keep ) ) as $p ) { wp_delete_post( $p->ID, true ); WP_CLI::log( "removed town {$p->post_title}" ); }

/* ---------- Reviews ---------- */
foreach ( get_posts( array( 'post_type' => 'rl_review', 'numberposts' => -1, 'post_status' => 'any' ) ) as $p ) { wp_delete_post( $p->ID, true ); }
foreach ( $J( 'reviews.json' ) as $i => $r ) {
	$id = wp_insert_post( wp_slash( array( 'post_type' => 'rl_review', 'post_status' => 'publish', 'post_title' => $r['name'], 'post_content' => $r['text'], 'menu_order' => $i ) ) );
	foreach ( array( 'rl_town' => $r['town'], 'rl_service' => $r['service'], 'rl_job' => $r['job'], 'rl_month' => $r['month'], 'rl_rating' => (string) $r['rating'], 'rl_reply' => $r['reply'] ?? '' ) as $k => $v ) { update_post_meta( $id, $k, wp_slash( $v ) ); }
}
WP_CLI::log( 'reviews seeded' );

if ( class_exists( 'WPSEO_Options' ) ) { WPSEO_Options::set( 'noindex-rl_service', false ); WPSEO_Options::set( 'noindex-rl_area', false ); WPSEO_Options::set( 'noindex-rl_review', true ); }
flush_rewrite_rules();
WP_CLI::log( 'done' );
