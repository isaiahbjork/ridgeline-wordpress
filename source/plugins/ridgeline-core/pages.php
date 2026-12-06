<?php
/**
 * Ridgeline Core: the service pages, the town pages and reviews.
 * Each service and town is a post with ACF/meta fields; the body is ordinary blocks the office can edit.
 * These shortcodes draw the parts around the body (hero, price ticket, reviews, related, schema).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rlc_meta( $id, $k ) {
	$v = get_post_meta( $id, $k, true );
	return is_string( $v ) ? trim( $v ) : $v;
}
function rlc_json( $id, $k ) {
	$d = json_decode( (string) get_post_meta( $id, $k, true ), true );
	return is_array( $d ) ? $d : array();
}
function rlc_theme( $fn, ...$args ) {
	return function_exists( $fn ) ? call_user_func_array( $fn, $args ) : '';
}
function rlc_phone() {
	return defined( 'RIDGELINE_PHONE' ) ? RIDGELINE_PHONE : '(614) 555-0142';
}
function rlc_tel() {
	return defined( 'RIDGELINE_TEL' ) ? RIDGELINE_TEL : 'tel:+16145550142';
}
/** The theme's service list entry for a slug (key for booking, photo slot). */
function rlc_svc( $slug ) {
	foreach ( (array) rlc_theme( 'ridgeline_services' ) as $s ) {
		if ( $s['slug'] === $slug ) {
			return $s;
		}
	}
	return array( 'slug' => $slug, 'k' => '', 'name' => $slug, 'line' => '', 'price' => '', 'photo' => 'sink' );
}

/* ---------- Reviews ---------- */
function rlc_reviews( $args = array() ) {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'rl_review', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $p ) {
		$out[] = array(
			'name' => $p->post_title, 'text' => trim( wp_strip_all_tags( $p->post_content ) ),
			'town' => rlc_meta( $p->ID, 'rl_town' ), 'service' => rlc_meta( $p->ID, 'rl_service' ), 'job' => rlc_meta( $p->ID, 'rl_job' ),
			'month' => rlc_meta( $p->ID, 'rl_month' ), 'rating' => (int) rlc_meta( $p->ID, 'rl_rating' ), 'reply' => rlc_meta( $p->ID, 'rl_reply' ),
		);
	}
	foreach ( array( 'service', 'town' ) as $f ) {
		if ( ! empty( $args[ $f ] ) ) {
			$want = (array) $args[ $f ];
			$out  = array_values( array_filter( $out, function ( $r ) use ( $f, $want ) { return in_array( $r[ $f ], $want, true ); } ) );
		}
	}
	return $out;
}
function rlc_review_html( $r, $class = 'rl-rv' ) {
	$h  = '<li class="' . esc_attr( $class ) . '" data-svc="' . esc_attr( $r['service'] ) . '">';
	$h .= '<p class="rl-stars" role="img" aria-label="' . (int) $r['rating'] . ' out of 5 stars">' . rlc_theme( 'ridgeline_stars', (int) $r['rating'] ) . '</p>';
	$h .= '<blockquote><p>“' . esc_html( $r['text'] ) . '”</p></blockquote>';
	$h .= '<p class="rl-rv__by"><strong>' . esc_html( $r['name'] ) . '</strong> ' . esc_html( $r['town'] ) . ' · ' . esc_html( $r['job'] ) . ' · ' . esc_html( preg_match( '/\d/', $r['month'] ) ? $r['month'] : $r['month'] . ' 2026' ) . '</p>';
	if ( $r['reply'] ) {
		$h .= '<p class="rl-rv__reply"><span>Reply from Ana Reyes, office</span>' . esc_html( $r['reply'] ) . '</p>';
	}
	return $h . '</li>';
}

/* Landscape placements (page heroes, tiles) use the wide crop where a slot has one. */
function rlc_wide( $slot ) {
	return 'heater' === $slot ? 'heater-wide' : $slot;
}
/* Line icon per service, for cards that shouldn't repeat a photo already on the page. */
function rlc_svc_icon( $slug ) {
	$m = array( 'drain-cleaning' => 'drain', 'water-heaters' => 'heater', 'sewer-lines' => 'sewer', 'leak-repair' => 'leak', 'fixtures' => 'faucet', 'emergency-plumbing' => 'clock' );
	return $m[ $slug ] ?? 'tag';
}
/* The service page hero can use its own photo, so the tile and the hero aren't the same frame. */
function rlc_hero_slot( $slug, $slot ) {
	$m = array( 'fixtures' => 'faucet', 'emergency-plumbing' => 'shutoff' );
	return $m[ $slug ] ?? $slot;
}

/* ---------- Service page ---------- */
add_shortcode( 'ridgeline_service_hero', function () {
	$id   = get_the_ID();
	$slug = get_post_field( 'post_name', $id );
	$svc  = rlc_svc( $slug );
	$em   = 'emergency-plumbing' === $slug;
	$book = function_exists( 'ridgeline_book_url' ) ? ridgeline_book_url( $svc['k'] ) : esc_url( home_url( '/book/' ) );
	$h    = '<section class="rl-sp-hero"><div class="rl-sp-hero__copy">';
	$h   .= '<p class="rl-crumbs"><a href="' . esc_url( home_url( '/services/' ) ) . '">Services</a><span aria-hidden="true">/</span>' . esc_html( get_the_title( $id ) ) . '</p>';
	$h   .= '<h1 class="rl-sp-hero__title">' . esc_html( rlc_meta( $id, 'rl_h1' ) ?: get_the_title( $id ) ) . '</h1>';
	$h   .= '<p class="rl-sp-hero__lede">' . esc_html( rlc_meta( $id, 'rl_lede' ) ) . '</p>';
	$h   .= '<dl class="rl-sp-hero__facts"><div><dt>' . ( $em ? 'After-hours fee' : 'Flat price' ) . '</dt><dd><strong data-rl-countup>' . esc_html( rlc_meta( $id, 'rl_price' ) ) . '</strong><span>' . esc_html( rlc_meta( $id, 'rl_price_note' ) ) . '</span></dd></div>';
	$h   .= '<div><dt>Time</dt><dd>' . esc_html( rlc_meta( $id, 'rl_time' ) ) . '</dd></div><div><dt>Trip charge</dt><dd>$0 in our area</dd></div></dl>';
	$h   .= '<div class="rl-sp-hero__actions">';
	$h   .= $em
		? '<a class="rl-btn rl-btn--lg rl-btn--signal" href="' . rlc_tel() . '">' . rlc_theme( 'ridgeline_icon', 'phone' ) . 'Call ' . rlc_phone() . '</a>'
		: '<a class="rl-btn rl-btn--lg" href="' . $book . '">Book this visit</a><a class="rl-link" href="' . rlc_tel() . '">or call ' . rlc_phone() . '</a>';
	$h   .= '</div></div><div class="rl-sp-hero__media">' . rlc_theme( 'ridgeline_photo', rlc_hero_slot( $slug, $svc['photo'] ), 'fixtures' === $slug ? 'A stainless kitchen faucet over a double sink' : ( 'emergency-plumbing' === $slug ? 'A hand turning the main water shut-off on a basement wall' : (string) rlc_meta( $id, 'rl_photo_alt' ) ), '(max-width: 781px) 100vw, 40vw', '', true ) . '</div></section>';
	return $h;
} );

add_shortcode( 'ridgeline_service_aside', function () {
	$id    = get_the_ID();
	$slug  = get_post_field( 'post_name', $id );
	$svc   = rlc_svc( $slug );
	$em    = 'emergency-plumbing' === $slug;
	$rates = rlc_json( $id, 'rl_rates' );
	$h     = '<aside class="rl-sp-ticket" aria-label="Flat rates"><header class="rl-ticket__top"><span>Flat rates</span><span>Parts + labor</span></header><table class="rl-sp-ticket__rates"><tbody>';
	foreach ( $rates as $r ) {
		$h .= '<tr><th scope="row">' . esc_html( $r['name'] ) . '</th><td>' . esc_html( $r['price'] ) . '</td></tr>';
	}
	$h .= '</tbody></table><ul class="rl-sp-ticket__terms"><li>$89 diagnostic, waived when you go ahead</li><li>No trip charge anywhere in our area</li><li>One-year guarantee, parts and labor</li></ul>';
	$h .= $em
		? '<a class="rl-btn rl-btn--signal" href="' . rlc_tel() . '">' . rlc_theme( 'ridgeline_icon', 'phone' ) . 'Call ' . rlc_phone() . '</a>'
		: '<a class="rl-btn" href="' . ( function_exists( 'ridgeline_book_url' ) ? ridgeline_book_url( $svc['k'] ) : esc_url( home_url( '/book/' ) ) ) . '">Book this visit</a><a class="rl-sp-ticket__call" href="' . rlc_tel() . '">Questions? ' . rlc_phone() . '</a>';
	return $h . '</aside>';
} );

add_shortcode( 'ridgeline_service_after', function () {
	$id      = get_the_ID();
	$slug    = get_post_field( 'post_name', $id );
	$title   = get_the_title( $id );
	$reviews = array_slice( rlc_reviews( array( 'service' => $slug ) ), 0, 2 );
	$h       = '';
	if ( $reviews ) {
		$h .= '<section class="rl-sp-reviews"><div class="rl-wrap"><p class="rl-kicker rl-kicker--light">From customers</p><h2 class="rl-head__title">What people said about their ' . esc_html( strtolower( $title ) ) . ' visit</h2><ul class="rl-rv-list">';
		foreach ( $reviews as $r ) {
			$h .= rlc_review_html( $r );
		}
		$h .= '</ul></div></section>';
	}
	$rel = array_filter( array_map( 'trim', explode( ',', (string) rlc_meta( $id, 'rl_related' ) ) ) );
	if ( $rel ) {
		$h .= '<section class="rl-sp-related"><div class="rl-wrap"><p class="rl-kicker">Often booked with it</p><ul class="rl-tiles rl-tiles--two">';
		foreach ( $rel as $r ) {
			$p = get_page_by_path( $r, OBJECT, 'rl_service' );
			if ( ! $p ) {
				continue;
			}
			$s  = rlc_svc( $r );
			$h .= '<li><a class="rl-tile" href="' . esc_url( get_permalink( $p ) ) . '">' . '<span class="rl-tile__icon">' . rlc_icon( rlc_svc_icon( $r ), 'rl-icon rl-icon--xl' ) . '</span>' . '<span class="rl-tile__name">' . esc_html( $p->post_title ) . '</span><span class="rl-tile__price">' . esc_html( $s['price'] ) . '</span><span class="rl-tile__line">' . esc_html( $s['line'] ) . '</span></a></li>';
		}
		$h .= '</ul></div></section>';
	}
	// Structured data: the service with its flat prices, and the FAQ.
	$faqs = rlc_json( $id, 'rl_faqs' );
	$ld   = array(
		'@context' => 'https://schema.org', '@type' => 'Service', 'name' => $title, 'serviceType' => $title,
		'provider' => array( '@type' => 'Plumber', 'name' => 'Ridgeline Plumbing & Drain', 'telephone' => '+1-614-555-0142' ),
		'areaServed' => array( 'Columbus, OH', 'Upper Arlington, OH', 'Dublin, OH', 'Hilliard, OH', 'Worthington, OH', 'Westerville, OH', 'Grove City, OH', 'Bexley, OH', 'Grandview Heights, OH' ),
		'offers' => array_map( function ( $r ) { return array( '@type' => 'Offer', 'name' => $r['name'], 'price' => preg_replace( '/[^0-9.]/', '', explode( '–', $r['price'] )[0] ), 'priceCurrency' => 'USD' ); }, rlc_json( $id, 'rl_rates' ) ),
	);
	$h .= '<script type="application/ld+json">' . wp_json_encode( $ld ) . '</script>';
	if ( $faqs ) {
		$h .= '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map( function ( $f ) { return array( '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f['a'] ) ); }, $faqs ) ) ) . '</script>';
	}
	return $h;
} );

/* ---------- Town page ---------- */
add_shortcode( 'ridgeline_area_hero', function () {
	$id    = get_the_ID();
	$slug  = get_post_field( 'post_name', $id );
	$zips  = array_filter( array_map( 'trim', explode( ',', (string) rlc_meta( $id, 'rl_zips' ) ) ) );
	$hoods = (string) rlc_field( 'neighborhoods', $id );
	$h     = '<section class="rl-ar-hero"><div class="rl-ar-hero__copy">';
	$h    .= '<p class="rl-crumbs"><a href="' . esc_url( home_url( '/service-areas/' ) ) . '">Service areas</a><span aria-hidden="true">/</span>' . esc_html( get_the_title( $id ) ) . '</p>';
	$h    .= '<h1 class="rl-sp-hero__title">' . esc_html( rlc_meta( $id, 'rl_h1' ) ?: 'Plumber in ' . get_the_title( $id ) ) . '</h1>';
	$h    .= '<p class="rl-sp-hero__lede">' . esc_html( rlc_meta( $id, 'rl_lede' ) ) . '</p>';
	$h    .= '<dl class="rl-sp-hero__facts"><div><dt>Usually there within</dt><dd><strong>' . esc_html( preg_replace( '/ minutes$/', ' min', preg_replace( '/^Usually under /i', '', (string) rlc_field( 'response_time', $id ) ) ) ) . '</strong><span>from the shop on Fishinger Road</span></dd></div>';
	$h    .= '<div><dt>Trip charge</dt><dd>$0</dd></div><div><dt>ZIP codes</dt><dd class="rl-mono">' . esc_html( implode( ' · ', $zips ) ) . '</dd></div></dl>';
	$h    .= '<p class="rl-ar-hero__hoods"><span>Neighborhoods</span>' . esc_html( str_replace( ',', ' ·', $hoods ) ) . '</p>';
	$h    .= '<div class="rl-sp-hero__actions"><a class="rl-btn rl-btn--lg" href="' . esc_url( home_url( '/book/' ) ) . '">Book a visit in ' . esc_html( get_the_title( $id ) ) . '</a><a class="rl-link" href="' . rlc_tel() . '">or call ' . rlc_phone() . '</a></div>';
	$h    .= '</div><figure class="rl-ar-hero__map">' . trim( (string) rlc_theme( 'ridgeline_map', $slug ) ) . '</figure></section>';
	return $h;
} );

add_shortcode( 'ridgeline_area_after', function () {
	$id      = get_the_ID();
	$slug    = get_post_field( 'post_name', $id );
	$town    = get_the_title( $id );
	$reviews = rlc_reviews( array( 'town' => $town ) );
	$near    = array_filter( array_map( 'trim', explode( ',', (string) rlc_meta( $id, 'rl_nearby' ) ) ) );
	if ( count( $reviews ) < 2 ) {
		$names   = array_map( function ( $n ) { $p = get_page_by_path( $n, OBJECT, 'rl_area' ); return $p ? $p->post_title : ''; }, $near );
		$reviews = array_merge( $reviews, rlc_reviews( array( 'town' => array_filter( $names ) ) ) );
	}
	$h = '';
	if ( $reviews ) {
		$h .= '<section class="rl-sp-reviews"><div class="rl-wrap"><p class="rl-kicker rl-kicker--light">Neighbors</p><h2 class="rl-head__title">What people near ' . esc_html( $town ) . ' said</h2><ul class="rl-rv-list">';
		foreach ( array_slice( $reviews, 0, 2 ) as $r ) {
			$h .= rlc_review_html( $r );
		}
		$h .= '</ul></div></section>';
	}
	if ( $near ) {
		$h .= '<section class="rl-ar-near"><div class="rl-wrap"><p class="rl-kicker">Next door</p><ul class="rl-near">';
		foreach ( $near as $n ) {
			$p = get_page_by_path( $n, OBJECT, 'rl_area' );
			if ( $p ) {
				$h .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '"><span>' . esc_html( $p->post_title ) . '</span><small>' . esc_html( (string) rlc_field( 'response_time', $p->ID ) ) . '</small>' . rlc_theme( 'ridgeline_icon', 'arrow' ) . '</a></li>';
			}
		}
		$h .= '<li><a href="' . esc_url( home_url( '/service-areas/' ) ) . '"><span>Every town we serve</span><small>Map and ZIP check</small>' . rlc_theme( 'ridgeline_icon', 'arrow' ) . '</a></li></ul></div></section>';
	}
	$ld = array( '@context' => 'https://schema.org', '@type' => 'Plumber', 'name' => 'Ridgeline Plumbing & Drain', 'telephone' => '+1-614-555-0142', 'url' => home_url( '/' ), 'areaServed' => array( '@type' => 'City', 'name' => $town . ', OH' ), 'address' => array( '@type' => 'PostalAddress', 'streetAddress' => '3456 Fishinger Road', 'addressLocality' => 'Upper Arlington', 'addressRegion' => 'OH', 'postalCode' => '43221', 'addressCountry' => 'US' ) );
	return $h . '<script type="application/ld+json">' . wp_json_encode( $ld ) . '</script>';
} );

/* ---------- Services index: six tiles ---------- */
add_shortcode( 'ridgeline_services_index', function () {
	$h = '<ul class="rl-tiles">';
	foreach ( rlc_posts( 'rl_service' ) as $p ) {
		$s  = rlc_svc( $p->post_name );
		$h .= '<li><a class="rl-tile" href="' . esc_url( get_permalink( $p ) ) . '">' . rlc_theme( 'ridgeline_photo', rlc_wide( $s['photo'] ), '', '(max-width: 781px) 100vw, 30vw' ) . '<span class="rl-tile__name">' . esc_html( $p->post_title ) . '</span><span class="rl-tile__price">' . esc_html( $s['price'] ) . '</span><span class="rl-tile__line">' . esc_html( (string) rlc_meta( $p->ID, 'rl_symptom' ) ?: $s['line'] ) . '</span></a></li>';
	}
	return $h . '</ul>';
} );

/* Evidence figures inside the editable body: [ridgeline_evidence type="camera" caption="…"] */
add_shortcode( 'ridgeline_evidence', function ( $a ) {
	$a = shortcode_atts( array( 'type' => 'camera', 'caption' => '' ), $a );
	return '<figure class="rl-evidence">' . rlc_theme( 'ridgeline_evidence', $a['type'] ) . ( $a['caption'] ? '<figcaption class="rl-caption">' . esc_html( $a['caption'] ) . '</figcaption>' : '' ) . '</figure>';
} );

/* ---------- Shop: the Home Plan as a feature row, fixed-price visits as a price list ---------- */
function rlc_plan_math() {
	return '<table class="rl-plan-math"><caption>A typical year, with and without the plan</caption><thead><tr><th scope="col"><span class="screen-reader-text">Item</span></th><th scope="col">Without</th><th scope="col">Home Plan</th></tr></thead><tbody>'
		. '<tr><th scope="row">Water heater flush</th><td>$129</td><td>Included</td></tr>'
		. '<tr><th scope="row">A diagnosis-only visit</th><td>$89</td><td>$0</td></tr>'
		. '<tr><th scope="row">A $600 repair</th><td>$600</td><td>$510</td></tr>'
		. '<tr><th scope="row">One after-hours call</th><td>$150</td><td>$75</td></tr>'
		. '<tr class="rl-plan-math__total"><th scope="row">Your year</th><td>$968</td><td>$764<small>incl. the $179 plan</small></td></tr></tbody></table>';
}
function rlc_visit_meta() {
	return array(
		'water-heater-flush' => array( 'heater', '45–60 min', array( 'Drain and flush the sediment', 'Test the relief valve', 'Check the anode rod and venting', 'An honest read on years left' ) ),
		'drain-cleaning'     => array( 'drain', '45–60 min', array( 'One sink, tub, shower or floor drain', 'Cleared and flushed', 'Camera check if it’s still slow', 'Main lines priced flat on site' ) ),
		'diagnostic-visit'   => array( 'tag', '30–60 min', array( 'A licensed plumber finds the cause', 'Photos or camera video', 'A written flat price per option', 'Credited in full if you go ahead' ) ),
	);
}
add_shortcode( 'ridgeline_shop', function () {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	$plan = get_page_by_path( 'home-plan', OBJECT, 'product' );
	$h  = '<section class="rl-shop-hero"><div class="rl-wrap rl-shop-hero__grid"><div><p class="rl-kicker">Fixed-price visits</p><h1 class="rl-shop-hero__title">Book a fixed price, or join the Home Plan</h1>';
	$h .= '<p class="rl-shop-hero__lede">Three visits with the price on the page; you pay the plumber when the job is done. Or join the Home Plan online and the yearly check-up is booked for you.</p>';
	$h .= '<div class="rl-intro__actions"><a class="rl-btn rl-btn--lg" href="' . esc_url( home_url( '/book/' ) ) . '">Book a visit</a><a class="rl-link" href="' . rlc_tel() . '">' . rlc_icon( 'phone' ) . 'Call ' . rlc_phone() . '</a></div></div>';
	if ( $plan ) {
		$h .= '<aside class="rl-plancard"><p class="rl-kicker rl-kicker--light">Ridgeline Home Plan</p><p class="rl-planrow__price"><strong>$179</strong><span>a year · about $15 a month</span></p>';
		$h .= '<ul class="rl-planrow__perks"><li>Whole-home inspection with a photo report</li><li>Water heater flush and camera pass, every year</li><li>15% off every repair, parts and labor</li><li>No diagnostic fee; $75 after hours instead of $150</li></ul>';
		$h .= '<div class="rl-planrow__go"><a class="rl-btn rl-btn--lg rl-btn--signal" href="' . esc_url( get_permalink( $plan ) ) . '">Join for $179 a year</a><p class="rl-plancard__fine">Full refund in the first 30 days if you haven’t had your visit. <a href="' . esc_url( home_url( '/home-plan-terms/' ) ) . '">Plan terms</a> · <a href="' . esc_url( home_url( '/maintenance-plan/' ) ) . '">How it works</a></p></div></aside>';
	}
	$h .= '</div></section>';
	$h .= '<section class="rl-visits"><div class="rl-wrap"><div class="rl-head rl-head--split"><div><p class="rl-kicker">Fixed-price visits</p><h2 class="rl-head__title">Book the visit, pay the price on the page</h2></div><p class="rl-head__lede">Anything bigger gets a written flat price on site before work starts. The diagnostic is credited when you go ahead.</p></div><ul class="rl-visitlist">';
	foreach ( rlc_visit_meta() as $slug => $m ) {
		$p = get_page_by_path( $slug, OBJECT, 'product' );
		if ( ! $p ) {
			continue;
		}
		$prod = wc_get_product( $p->ID );
		$keys = array( 'water-heater-flush' => 'water-heaters', 'drain-cleaning' => 'drains', 'diagnostic-visit' => '' );
		$book = function_exists( 'ridgeline_book_url' ) ? ridgeline_book_url( $keys[ $slug ] ?? '', $prod->get_name() ) : esc_url( home_url( '/book/' ) );
		$h   .= '<li><a href="' . $book . '"><span class="rl-visitlist__icon">' . rlc_icon( $m[0], 'rl-icon rl-icon--xl' ) . '</span><span class="rl-visitlist__name">' . esc_html( $prod->get_name() ) . '<small>' . esc_html( wp_strip_all_tags( $prod->get_short_description() ) ) . '</small></span>';
		$h   .= '<span class="rl-visitlist__time">' . esc_html( $m[1] ) . '</span><span class="rl-visitlist__price">$' . esc_html( $prod->get_price() ) . '<small>' . esc_html( (string) get_post_meta( $p->ID, '_rl_price_suffix', true ) ) . '</small></span><span class="rl-visitlist__go">Book this visit ' . rlc_icon( 'arrow' ) . '</span></a></li>';
	}
	return $h . '</ul></div></section>';
} );

add_shortcode( 'ridgeline_product', function () {
	if ( ! function_exists( 'wc_get_product' ) ) {
		return '';
	}
	global $product;
	$id      = get_the_ID();
	$product = wc_get_product( $id );
	if ( ! $product ) {
		return '';
	}
	$slug   = $product->get_slug();
	$isplan = 'home-plan' === $slug;
	$meta   = rlc_visit_meta()[ $slug ] ?? array( 'tag', '', array() );
	$items  = $isplan ? array( 'Whole-home inspection with a photo report', 'Water heater flush and T&P valve test', 'Main-line camera pass', '15% off every repair, parts and labor', 'No diagnostic fee, ever', 'Priority booking and a $75 after-hours fee' ) : $meta[2];
	if ( $isplan ) {
		ob_start();
		woocommerce_template_single_add_to_cart();
		$form = ob_get_clean();
	} else {
		$keys = array( 'water-heater-flush' => 'water-heaters', 'drain-cleaning' => 'drains', 'diagnostic-visit' => '' );
		$form = '<a class="rl-btn rl-btn--lg rl-prod__book" href="' . ( function_exists( 'ridgeline_book_url' ) ? ridgeline_book_url( $keys[ $slug ] ?? '', $product->get_name() ) : esc_url( home_url( '/book/' ) ) ) . '">Book this visit</a>';
	}
	$h  = '<section class="rl-prod"><div class="rl-wrap rl-prod__grid"><div class="rl-prod__main">';
	$h .= '<p class="rl-crumbs"><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">Plans and visits</a><span aria-hidden="true">/</span>' . esc_html( $product->get_name() ) . '</p>';
	$h .= '<h1 class="rl-prod__title">' . esc_html( $product->get_name() ) . '</h1>';
	$h .= '<p class="rl-prod__price"><strong>$' . esc_html( $product->get_price() ) . '</strong><span>' . esc_html( (string) get_post_meta( $id, '_rl_price_suffix', true ) ) . ( $isplan ? ' · about $15 a month' : '' ) . '</span></p>';
	$h .= '<p class="rl-prod__lede">' . esc_html( wp_strip_all_tags( $product->get_short_description() ) ) . '</p>';
	$h .= '<ul class="rl-prod__items">';
	foreach ( $items as $it ) {
		$h .= '<li>' . esc_html( $it ) . '</li>';
	}
	$h .= '</ul><div class="rl-prod__buy">' . str_replace( 'Add to booking', $isplan ? 'Join for $179 a year' : 'Add to booking', $form ) . '</div>';
	$h .= '<p class="rl-small">' . ( $isplan ? 'Renews yearly; we remind you 30 days before. Cancel any time; full refund in the first 30 days if you haven’t had your visit. <a href="' . esc_url( home_url( '/home-plan-terms/' ) ) . '">Plan terms</a>.' : 'Pay the plumber when the job is done. Your plumber confirms the price in writing before any work starts.' ) . ' Questions? <a href="' . rlc_tel() . '">' . rlc_phone() . '</a></p></div>';
	$h .= '<aside class="rl-prod__side">' . ( $isplan ? rlc_plan_math() : '<div class="rl-prod__about">' . wp_kses_post( $product->get_description() ) . '</div>' );
	$faqs = $isplan ? array(
		array( 'Can I cancel?', 'Yes, any time before it renews, with no fee. If you cancel mid-year we don’t claw back the discounts you used.' ),
		array( 'I rent. Can I join?', 'Yes, with your landlord’s OK for repairs. The inspection and flush are yours either way, and the report is useful at lease renewal.' ),
		array( 'More than one home?', 'Each address is its own plan. Two or more on one account are $149 each.' ),
		array( 'What if I sell the house?', 'The plan moves to the buyer for free, or we refund the unused months to you.' ),
	) : array(
		array( 'Do I pay online?', 'You can, or you can pay the plumber when the job is done. The price is the same either way.' ),
		array( 'What if it needs more work?', 'Your plumber shows you what they found and writes a flat price for each option before starting. Nothing extra happens without your yes.' ),
	);
	$h .= '<div class="rl-prod__faq"><h2 class="rl-prod__h">Questions</h2>';
	foreach ( $faqs as $f ) {
		$h .= '<details class="rl-faq__item"><summary>' . esc_html( $f[0] ) . '</summary><p>' . esc_html( $f[1] ) . '</p></details>';
	}
	return $h . '</div></aside></div></section>';
} );

/* Town pages: one photo of the local housing stock (Unsplash places, no people) or the job we do most there. */
add_shortcode( 'ridgeline_area_photo', function () {
	$slug = get_post_field( 'post_name', get_the_ID() );
	$map  = array(
		'upper-arlington'   => array( 'italianate', 'A red-brick house with a deep front porch, the kind of 1910s–1920s house that lines the oldest streets here' ),
		'grandview-heights' => array( 'oneway', 'A Columbus side street of brick foursquares under old trees' ),
		'clintonville'      => array( 'bungalow', 'A frame bungalow with a deep front porch, the house Clintonville is full of' ),
		'german-village'    => array( 'porch', 'A brick porch with ferns and a heavy front door, German Village style' ),
		'bexley'            => array( 'victorian', 'A tall brick Victorian with a slate roof, the kind of house with a hundred years of plumbing in it' ),
		'worthington'       => array( 'federal', 'An old brick house with shutters, the oldest kind of house in Old Worthington' ),
		'dublin'            => array( 'suburban', 'A 2000s two-storey house with a garage, typical of Dublin’s newer streets' ),
		'hilliard'          => array( 'oldheater', 'A tired tank water heater, the call we take most from 1990s Hilliard houses' ),
		'westerville'       => array( 'woodruff', 'Older brick and frame houses on a sloping street, like the side streets near Uptown' ),
		'grove-city'        => array( 'pipes', 'Supply pipes along a painted brick wall in an older Grove City basement' ),
	);
	$m = $map[ $slug ] ?? array( 'street', 'A Ridgeline van on a brick Columbus street' );
	return '<figure class="rl-ar-photo">' . rlc_theme( 'ridgeline_photo', $m[0], $m[1], '(max-width: 781px) 100vw, 34vw' ) . '<figcaption class="rl-caption">' . esc_html( $m[1] ) . '.</figcaption></figure>';
} );

/* Closing band on service pages: the emergency page asks you to call, the rest to book. */
add_shortcode( 'ridgeline_service_close', function () {
	if ( 'emergency-plumbing' === get_post_field( 'post_name', get_the_ID() ) ) {
		return '<section class="rl-slim rl-slim--sos"><div class="rl-wrap rl-slim__row"><p class="rl-slim__t">Water still coming in? Shut off the main, then call <strong>' . rlc_phone() . '</strong>. A licensed plumber answers 24/7.</p><div class="rl-slim__go"><a class="rl-btn rl-btn--lg" href="' . rlc_tel() . '">' . rlc_icon( 'phone' ) . 'Call ' . rlc_phone() . '</a></div></div></section>';
	}
	return '<section class="rl-slim"><div class="rl-wrap rl-slim__row"><p class="rl-slim__t">Not sure this is the one? Book a visit and describe it. Your plumber prices it before starting.</p><div class="rl-slim__go"><a class="rl-btn rl-btn--lg rl-btn--signal" href="' . esc_url( home_url( '/book/' ) ) . '">Book a visit</a><a class="rl-btn rl-btn--lg rl-btn--ghost-light" href="' . rlc_tel() . '">Call ' . rlc_phone() . '</a></div></div></section>';
} );
