<?php
/**
 * Ridgeline theme functions.
 *
 * Kept deliberately small: design lives in theme.json, layout lives in
 * patterns, and everything the owner edits is a normal block.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/inc/icons.php';
require_once __DIR__ . '/inc/map.php';
require_once __DIR__ . '/inc/cutaway.php';
require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/evidence.php';

define( 'RIDGELINE_PHONE', '(614) 555-0142' );
define( 'RIDGELINE_TEL', 'tel:+16145550142' );
define( 'RIDGELINE_LICENSE', 'OH PL.48213' );

/**
 * Responsive photo: <picture> with AVIF + WebP sources and a small JPG fallback.
 * Sizes come from inc/photos.json, written by tools/photos.py.
 */
function ridgeline_photo( $slot, $alt, $sizes = '100vw', $class = '', $eager = false ) {
	static $m = null;
	if ( null === $m ) {
		$m = json_decode( (string) file_get_contents( __DIR__ . '/inc/photos.json' ), true ) ?: array();
	}
	if ( empty( $m[ $slot ] ) ) {
		return '';
	}
	$ws  = $m[ $slot ]['w'];
	$max = max( $ws );
	$h   = (int) round( $max / $m[ $slot ]['ratio'] );
	$set = function ( $ext ) use ( $slot, $ws ) {
		return implode( ', ', array_map( function ( $w ) use ( $slot, $ext ) {
			return ridgeline_asset( "img/photos/{$slot}-{$w}.{$ext}" ) . " {$w}w";
		}, $ws ) );
	};
	$load = $eager ? 'fetchpriority="high" decoding="async"' : 'loading="lazy" decoding="async"';
	return sprintf(
		'<picture class="rl-photo %1$s"><source type="image/avif" srcset="%2$s" sizes="%4$s"><source type="image/webp" srcset="%3$s" sizes="%4$s"><img src="%5$s" alt="%6$s" width="%7$d" height="%8$d" %9$s></picture>',
		esc_attr( $class ), $set( 'avif' ), $set( 'webp' ), esc_attr( $sizes ),
		ridgeline_asset( "img/photos/{$slot}-" . min( $ws ) . '.jpg' ), esc_attr( $alt ), $max, $h, $load
	);
}

/** Absolute URL to a page on this site (keeps links correct on any domain). */
function ridgeline_url( $path = '' ) {
	return esc_url( home_url( '/' . ltrim( $path, '/' ) ) );
}

/** Absolute URL to a theme asset. */
function ridgeline_asset( $path ) {
	return esc_url( get_theme_file_uri( 'assets/' . ltrim( $path, '/' ) ) );
}

/** Theme photos already carry loading/fetchpriority/decoding; stop core adding them again. */
add_filter( 'wp_get_loading_optimization_attributes', function ( $attrs, $tag, $attr ) {
	return ( isset( $attr['src'] ) && false !== strpos( $attr['src'], '/assets/img/photos/' ) ) ? array() : $attrs;
}, 10, 3 );

/** Art-directed photo: a different crop for phones, one <picture>, one download. */
function ridgeline_photo_art( $phone_slot, $slot, $alt, $desk_sizes = '100vw' ) {
	$m = json_decode( (string) file_get_contents( __DIR__ . '/inc/photos.json' ), true ) ?: array();
	if ( empty( $m[ $slot ] ) || empty( $m[ $phone_slot ] ) ) {
		return ridgeline_photo( $slot, $alt, '100vw', '', true );
	}
	$set = function ( $s, $ext ) use ( $m ) {
		return implode( ', ', array_map( function ( $w ) use ( $s, $ext ) {
			return ridgeline_asset( "img/photos/{$s}-{$w}.{$ext}" ) . " {$w}w";
		}, $m[ $s ]['w'] ) );
	};
	$out = '<picture class="rl-photo">';
	foreach ( array( 'avif', 'webp' ) as $ext ) {
		$out .= '<source media="(max-width: 781px)" type="image/' . $ext . '" srcset="' . $set( $phone_slot, $ext ) . '" sizes="100vw">';
	}
	foreach ( array( 'avif', 'webp' ) as $ext ) {
		$out .= '<source type="image/' . $ext . '" srcset="' . $set( $slot, $ext ) . '" sizes="' . esc_attr( $desk_sizes ) . '">';
	}
	$max = max( $m[ $slot ]['w'] );
	return $out . sprintf( '<img src="%s" alt="%s" width="%d" height="%d" decoding="async"></picture>',
		ridgeline_asset( "img/photos/{$slot}-" . min( $m[ $slot ]['w'] ) . '.jpg' ), esc_attr( $alt ), $max, (int) round( $max / $m[ $slot ]['ratio'] ) );
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	remove_theme_support( 'core-block-patterns' );
} );

add_action( 'init', function () {
	register_block_pattern_category( 'ridgeline', array(
		'label'       => __( 'Ridgeline sections', 'ridgeline' ),
		'description' => __( 'Ready-made sections for the Ridgeline site.', 'ridgeline' ),
	) );
	register_block_pattern_category( 'ridgeline-pages', array(
		'label' => __( 'Ridgeline pages', 'ridgeline' ),
	) );

	// Block styles the owner can pick in the editor sidebar.
	register_block_style( 'core/button', array( 'name' => 'ghost', 'label' => __( 'Ghost', 'ridgeline' ) ) );
	register_block_style( 'core/button', array( 'name' => 'light', 'label' => __( 'Light', 'ridgeline' ) ) );
	register_block_style( 'core/button', array( 'name' => 'signal', 'label' => __( 'Signal yellow', 'ridgeline' ) ) );
	register_block_style( 'core/paragraph', array( 'name' => 'eyebrow', 'label' => __( 'Eyebrow', 'ridgeline' ) ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'ridgeline', get_theme_file_uri( 'assets/css/theme.css' ), array(), $ver );
	wp_enqueue_script( 'ridgeline', get_theme_file_uri( 'assets/js/site.js' ), array(), $ver, array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

/** Preload the two fonts used above the fold. */
add_action( 'wp_head', function () {
	foreach ( array( 'big-shoulders-800.woff2', 'plex-sans-r3.woff2' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", ridgeline_asset( 'fonts/' . $font ) );
	}
	if ( apply_filters( 'ridgeline_print_meta_description', true ) ) printf( '<meta name="description" content="%s">' . "\n", esc_attr__( 'Ridgeline Plumbing & Drain: licensed Columbus plumbers for drains, water heaters, sewer lines and leaks. Upfront prices, $89 diagnostic waived with repair, 24/7 emergency service. Call (614) 555-0142.', 'ridgeline' ) );
	echo '<meta name="theme-color" content="#121417">' . "\n";
	if ( is_front_page() ) { // desktop hero photo: fetched early on wide screens only (on phones it sits below the fold)
		printf( '<link rel="preload" as="image" type="image/avif" media="(min-width: 782px)" imagesrcset="%1$s 640w, %2$s 960w, %3$s 1280w" imagesizes="52vw" fetchpriority="high">' . "\n",
			ridgeline_asset( 'img/photos/hero-640.avif' ), ridgeline_asset( 'img/photos/hero-960.avif' ), ridgeline_asset( 'img/photos/hero-1280.avif' ) );
	}
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", ridgeline_asset( 'img/favicon.svg' ) );
}, 1 );

/**
 * Website chat (the Ridgeline chat widget, one script tag). This build loads the scripted copy from GitHub Pages;
 * a production install points data-endpoint at the chat server instead (see the ridgeline-chatbot README).
 */
add_action( 'wp_footer', function () {
	$base = apply_filters( 'ridgeline_chat_base', 'https://isaiahbjork.github.io/ridgeline-chatbot' );
	if ( ! $base ) {
		return;
	}
	printf(
		'<script src="%1$s/widget.js" data-mode="scripted" data-script="%1$s/scripted.js" data-label="Ask a plumber" data-chips="What does a drain clean cost?|Do you come to Upper Arlington?|Water is coming through the ceiling" defer></script>' . "\n",
		esc_url( $base )
	);
}, 30 );

/** LocalBusiness structured data for search. */
add_action( 'wp_footer', function () {
	if ( ! is_front_page() ) {
		return;
	}
	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Plumber',
		'name'        => 'Ridgeline Plumbing & Drain',
		'telephone'   => '+1-614-555-0142',
		'url'         => home_url( '/' ),
		'priceRange'  => '$$',
		'image'       => ridgeline_asset( 'img/photos/hero-960.jpg' ),
		'address'     => array( '@type' => 'PostalAddress', 'streetAddress' => '3456 Fishinger Road', 'addressLocality' => 'Upper Arlington', 'addressRegion' => 'OH', 'postalCode' => '43221', 'addressCountry' => 'US' ),
		'geo'         => array( '@type' => 'GeoCoordinates', 'latitude' => 40.0446, 'longitude' => -83.0866 ),
		'areaServed'  => array_map( function ( $t ) { return array( '@type' => 'City', 'name' => $t . ', OH' ); }, array( 'Columbus', 'Upper Arlington', 'Grandview Heights', 'Bexley', 'Dublin', 'Hilliard', 'Worthington', 'Westerville', 'Grove City' ) ),
		'openingHoursSpecification' => array(
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), 'opens' => '07:00', 'closes' => '18:00' ),
			array( '@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '08:00', 'closes' => '14:00' ),
		),
		'hoursAvailable' => array( '@type' => 'OpeningHoursSpecification', 'description' => '24/7 emergency line', 'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ), 'opens' => '00:00', 'closes' => '23:59' ),
		'aggregateRating' => array( '@type' => 'AggregateRating', 'ratingValue' => '4.9', 'reviewCount' => '860', 'bestRating' => '5' ),
		'founder'     => array( '@type' => 'Person', 'name' => 'Tom Reyes' ),
		'foundingDate' => '2009',
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>' . "\n";
} );

/** Trim head clutter a small-business site never uses. */
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	remove_action( 'wp_head', 'rest_output_link_wp_head' );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
	remove_action( 'wp_head', 'feed_links', 2 );
	remove_action( 'wp_head', 'feed_links_extra', 3 );
	remove_action( 'template_redirect', 'rest_output_link_header', 11 );
} );
add_filter( 'wp_speculation_rules_configuration', '__return_null' );
