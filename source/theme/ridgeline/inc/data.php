<?php
/**
 * Shared content the theme draws from in more than one place: the six "what's going wrong"
 * problems (hero chips, the cutaway price finder, the Services close) and the six services
 * (home price list, footer, Services index). One source, so a price changes everywhere at once.
 */

/** The six problems people call about, in the order the hero and the cutaway show them. */
function ridgeline_issues() {
	return array(
		array( 'k' => 'drains', 'sys' => 'drains', 'chip' => 'Slow drain', 'title' => 'Kitchen sink drains slow', 'cause' => 'Grease and food scraps packed in the trap or the branch line behind the wall.', 'price' => '$149', 'note' => 'flat, one drain', 'time' => '45–60 min', 'do' => 'Cable the line, flush it, run a camera if it is still slow. The video is yours to keep.', 'svc' => 'drain-cleaning' ),
		array( 'k' => 'water-heaters', 'sys' => 'heater', 'chip' => 'No hot water', 'title' => 'No hot water', 'cause' => 'On a gas tank, a worn thermocouple or igniter. On electric, a burnt element. Often a $40 part.', 'price' => '$189', 'note' => 'thermocouple or igniter, installed', 'time' => '1–2 hours', 'do' => 'Test, repair, flush the sediment. If the tank is done, a 50-gallon gas swap is $1,850 installed with the permit.', 'svc' => 'water-heaters' ),
		array( 'k' => 'sewer', 'sys' => 'sewer', 'chip' => 'Floor drain backup', 'title' => 'Water coming up the floor drain', 'cause' => 'Roots or a sag in the clay sewer lateral. Common in pre-1960 houses in Clintonville, German Village and Worthington.', 'price' => '$289', 'note' => 'main line clearing', 'time' => '1–2 hours', 'do' => 'Clear it from the cleanout, then a camera run to the street so you see what caused it.', 'svc' => 'sewer-lines' ),
		array( 'k' => 'fixtures', 'sys' => 'fixtures', 'chip' => 'Running toilet', 'title' => 'Toilet keeps running', 'cause' => 'A worn flapper or fill valve. Sometimes a cracked overflow tube.', 'price' => '$135', 'note' => 'flat, parts included', 'time' => '30–45 min', 'do' => 'Rebuild the tank with new valves, set the water level, check the wax ring and the supply line.', 'svc' => 'fixtures' ),
		array( 'k' => 'leaks', 'sys' => 'leaks', 'chip' => 'Water bill jumped', 'title' => 'Water bill jumped', 'cause' => 'A hidden leak: a toilet running on the quiet, a pinhole in copper, or a line under the slab.', 'price' => '$249', 'note' => 'leak location, credited if we repair', 'time' => '1–2 hours', 'do' => 'Acoustic and thermal locating, so we open one small spot, not the whole wall.', 'svc' => 'leak-repair' ),
		array( 'k' => 'emergency', 'sys' => 'shutoff', 'chip' => 'Burst pipe', 'title' => 'Burst pipe, right now', 'cause' => 'A frozen or corroded line split under pressure. Every minute it runs is water in the walls.', 'price' => '$89', 'note' => 'diagnostic in office hours, or a flat $150 after hours instead of the $89', 'time' => 'On the way in under 60 min', 'do' => 'Shut off the main first: basement wall by the meter, clockwise until it stops. Then call. A licensed plumber answers, heads out, and prices the repair on site before any work starts.', 'svc' => 'emergency-plumbing', 'urgent' => true ),
	);
}

/** The six services, in menu order. Slugs match the Service posts (ridgeline-core). */
function ridgeline_services() {
	return array(
		array( 'slug' => 'drain-cleaning', 'k' => 'drains', 'name' => 'Drain cleaning', 'line' => 'Kitchen, bath, floor and main lines cleared, then camera-checked.', 'price' => 'from $149', 'photo' => 'sink' ),
		array( 'slug' => 'water-heaters', 'k' => 'water-heaters', 'name' => 'Water heaters', 'line' => 'Tank and tankless repair, same-day replacement, permit pulled.', 'price' => 'from $189', 'photo' => 'heater' ),
		array( 'slug' => 'sewer-lines', 'k' => 'sewer', 'name' => 'Sewer lines', 'line' => 'Camera inspection, root cutting, trenchless lining that spares the lawn.', 'price' => 'from $199', 'photo' => 'camera' ),
		array( 'slug' => 'leak-repair', 'k' => 'leaks', 'name' => 'Leak repair', 'line' => 'Found with acoustic and thermal tools before anyone opens a wall.', 'price' => 'from $249', 'photo' => 'copper' ),
		array( 'slug' => 'fixtures', 'k' => 'fixtures', 'name' => 'Fixtures', 'line' => 'Faucets, toilets, disposals, sump pumps with battery backup.', 'price' => 'from $135', 'photo' => 'faucet' ),
		array( 'slug' => 'emergency-plumbing', 'k' => 'emergency', 'name' => 'Emergencies', 'line' => 'Burst pipe or sewage at 2 a.m. A plumber answers, not a call center.', 'price' => '$150 after-hours fee', 'photo' => 'basement' ),
	);
}

/** Link to a service page. */
function ridgeline_service_url( $slug ) {
	return ridgeline_url( 'services/' . $slug . '/' );
}

/** Booking link that carries the problem through to the form. */
function ridgeline_book_url( $k = '', $issue = '' ) {
	$q = array_filter( array( 'service' => $k, 'issue' => $issue ) );
	return esc_url( add_query_arg( array_map( 'rawurlencode', $q ), home_url( '/book/' ) ) );
}

/** Five filled stars (or fewer), as one inline SVG run. */
function ridgeline_stars( $n = 5 ) {
	$out = '';
	for ( $i = 0; $i < 5; $i++ ) {
		$out .= ridgeline_icon( 'star', 'rl-star' . ( $i >= $n ? ' rl-star--off' : '' ) );
	}
	return $out;
}

/** Towns and neighborhoods with a page, nearest first (from the Service Area posts). */
function ridgeline_towns() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'rl_area', 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) {
		preg_match( '/(\d+)/', (string) get_post_meta( $p->ID, 'response_time', true ), $m );
		$out[] = array( 'slug' => $p->post_name, 'name' => $p->post_title, 'hoods' => (string) get_post_meta( $p->ID, 'neighborhoods', true ), 'min' => isset( $m[1] ) ? (int) $m[1] : 30, 'url' => get_permalink( $p ), 'lede' => $p->post_excerpt );
	}
	usort( $out, function ( $a, $b ) { return $a['min'] <=> $b['min'] ?: strcmp( $a['name'], $b['name'] ); } );
	return $out;
}

/** About-page content (timeline, crew, guarantee), kept as JSON beside the theme. */
function ridgeline_about() {
	static $a = null;
	if ( null === $a ) {
		$a = json_decode( (string) file_get_contents( __DIR__ . '/about.json' ), true ) ?: array();
	}
	return $a;
}

/** [ridgeline_checkup]: the cutaway in its yearly check-up state, with the Home Plan price card docked on it (Elementor shortcode widget). */
add_shortcode( 'ridgeline_checkup', function () {
	$plan = get_page_by_path( 'home-plan', OBJECT, 'product' );
	$url  = $plan ? get_permalink( $plan ) : home_url( '/shop/' );
	return '<div class="rl-checkup"><figure class="rl-checkup__art">' . ridgeline_cutaway( 'rl-chk', 'checkup' ) . '<figcaption class="rl-caption">Everything your plumber checks on the yearly visit, with a photo report afterwards.</figcaption></figure>'
		. '<div class="rl-checkup__card"><p class="rl-checkup__k">Home Plan · membership</p><p class="rl-checkup__price"><strong>$179</strong><span>a year · about $15 a month</span></p>'
		. '<a class="rl-btn rl-btn--signal" href="' . esc_url( $url ) . '">Join for $179 a year</a><p class="rl-checkup__fine">Cancel any time; full refund in the first 30 days if you haven’t had your visit. <a href="' . esc_url( home_url( '/home-plan-terms/' ) ) . '">Plan terms</a></p></div></div>';
} );
