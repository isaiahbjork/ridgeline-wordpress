<?php
/**
 * Plugin Name: Ridgeline Core
 * Description: Site functionality that should survive a theme change: Services and Service Area post types (ACF fields), their shortcodes, WooCommerce and Contact Form 7 tweaks.
 * Version: 1.1.0
 * Author: Isaiah Bjorklund
 * Requires Plugins: advanced-custom-fields
 * Text Domain: ridgeline-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------------------------------------------------------------
 * Post types: content the office edits as simple forms (ACF).
 * ------------------------------------------------------------- */
add_action( 'init', function () {
	// Services and towns are real pages now (/services/drain-cleaning/, /service-areas/dublin/): the pages a plumber earns from.
	register_post_type( 'rl_service', array(
		'labels'       => array( 'name' => 'Services', 'singular_name' => 'Service', 'add_new_item' => 'Add service', 'edit_item' => 'Edit service', 'menu_name' => 'Services' ),
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'services', 'with_front' => false ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-hammer',
		'menu_position'=> 21,
		'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes', 'custom-fields' ),
	) );
	register_post_type( 'rl_area', array(
		'labels'       => array( 'name' => 'Service Areas', 'singular_name' => 'Service Area', 'add_new_item' => 'Add town', 'edit_item' => 'Edit town', 'menu_name' => 'Service Areas' ),
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'service-areas', 'with_front' => false ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-location-alt',
		'menu_position'=> 22,
		'supports'     => array( 'title', 'editor', 'excerpt', 'page-attributes', 'custom-fields' ),
	) );
	// Reviews: one post per review, tagged by service and town so each page can show its own.
	register_post_type( 'rl_review', array(
		'labels'       => array( 'name' => 'Reviews', 'singular_name' => 'Review', 'add_new_item' => 'Add review', 'edit_item' => 'Edit review', 'menu_name' => 'Reviews' ),
		'public'       => false,
		'show_ui'      => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-star-filled',
		'menu_position'=> 23,
		'supports'     => array( 'title', 'editor', 'page-attributes', 'custom-fields' ),
	) );
	foreach ( array( 'rl_town', 'rl_service', 'rl_job', 'rl_month', 'rl_rating', 'rl_reply' ) as $k ) {
		register_post_meta( 'rl_review', $k, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true ) );
	}
} );

require_once __DIR__ . '/pages.php';

/** ACF field value with a fallback (works even if ACF is switched off). */
function rlc_field( $name, $post_id ) {
	$v = function_exists( 'get_field' ) ? get_field( $name, $post_id ) : get_post_meta( $post_id, $name, true );
	return is_string( $v ) ? trim( $v ) : $v;
}

function rlc_icon( $name, $class = 'rl-icon' ) {
	return function_exists( 'ridgeline_icon' ) ? ridgeline_icon( $name, $class ) : '';
}

function rlc_posts( $type ) {
	return get_posts( array( 'post_type' => $type, 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC', 'post_status' => 'publish' ) );
}

/* [ridgeline_services] — the Services page, one section per Service post. */
add_shortcode( 'ridgeline_services', function () {
	$out = '<div class="rl-svc-list">';
	foreach ( rlc_posts( 'rl_service' ) as $i => $p ) {
		$anchor   = rlc_field( 'anchor', $p->ID ) ?: sanitize_title( $p->post_title );
		$includes = array_filter( array_map( 'trim', explode( "\n", (string) rlc_field( 'includes', $p->ID ) ) ) );
		$out     .= '<article id="' . esc_attr( $anchor ) . '" class="rl-svc__item">';
		$out     .= '<header class="rl-svc__head"><span class="rl-svc__num">' . sprintf( '%02d', $i + 1 ) . '</span><h2 class="rl-svc__title">' . esc_html( $p->post_title ) . '</h2>';
		$out     .= '<p class="rl-svc__price">' . esc_html( rlc_field( 'price_label', $p->ID ) ) . '</p></header>';
		$out     .= '<div class="rl-svc__body"><p class="rl-svc__lede">' . esc_html( rlc_field( 'summary', $p->ID ) ) . '</p>';
		$out     .= '<ul class="rl-ticks">';
		foreach ( $includes as $li ) {
			$out .= '<li>' . esc_html( $li ) . '</li>';
		}
		$out .= '</ul><p class="rl-svc__foot"><span class="rl-svc__time">' . esc_html( rlc_field( 'timing', $p->ID ) ) . '</span>';
		$out .= 'emergency' === $anchor
			? '<a class="rl-link" href="tel:+16145550142">Call (614) 555-0142 now ' . rlc_icon( 'arrow' ) . '</a></p></div></article>'
			: '<a class="rl-link" href="' . esc_url( home_url( '/book/?service=' . $anchor ) ) . '">Book a visit ' . rlc_icon( 'arrow' ) . '</a></p></div></article>';
	}
	return $out . '</div>';
} );

/* [ridgeline_areas] — one row per Service Area post, nearest first, each linking to its page. */
add_shortcode( 'ridgeline_areas', function () {
	$rows = function_exists( 'ridgeline_towns' ) ? ridgeline_towns() : array();
	$out  = '<ul class="rl-areas__list">';
	foreach ( $rows as $t ) {
		$out .= '<li><a class="rl-area-row" href="' . esc_url( $t['url'] ) . '"><span class="rl-area-row__name">' . esc_html( $t['name'] ) . '</span>';
		$out .= '<span class="rl-area-row__hoods">' . esc_html( $t['hoods'] ) . '</span>';
		$out .= '<span class="rl-area-row__notes">' . esc_html( $t['lede'] ) . '</span>';
		$out .= '<span class="rl-area-row__eta">under ' . (int) $t['min'] . ' min ' . rlc_icon( 'arrow' ) . '</span></a></li>';
	}
	return $out . '</ul>';
} );

/* ---------------------------------------------------------------
 * SEO: let Yoast own the meta description when it is active.
 * ------------------------------------------------------------- */
add_filter( 'ridgeline_print_meta_description', function ( $print ) {
	return defined( 'WPSEO_VERSION' ) ? false : $print;
} );

/* ---------------------------------------------------------------
 * WooCommerce: quieter, service-business defaults.
 * ------------------------------------------------------------- */
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	return $product->is_virtual() ? __( 'Book this', 'ridgeline-core' ) : $text;
}, 10, 2 );
add_filter( 'woocommerce_product_single_add_to_cart_text', function () {
	return __( 'Add to booking', 'ridgeline-core' );
} );
add_filter( 'woocommerce_get_price_suffix', function ( $suffix, $product ) {
	$s = get_post_meta( $product->get_id(), '_rl_price_suffix', true );
	return $s ? ' <small class="rl-price-suffix">' . esc_html( $s ) . '</small>' : $suffix;
}, 10, 2 );
add_filter( 'woocommerce_admin_disabled', '__return_false' );
add_filter( 'woocommerce_allow_marketplace_suggestions', '__return_false' );

/* ---------------------------------------------------------------
 * Contact Form 7: no extra autop, and our classes on the form.
 * ------------------------------------------------------------- */
add_filter( 'wpcf7_autop_or_not', '__return_false' );
add_filter( 'wpcf7_form_class_attr', function ( $class ) {
	return $class . ' rl-cf7';
} );

/* Load WooCommerce and Contact Form 7 assets only where they are used
 * (shop/product pages, and the Book page form). Every other page ships no jQuery. */
add_action( 'wp_enqueue_scripts', function () {
	$is_shop = function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() );
	if ( ! $is_shop ) {
		foreach ( array( 'woocommerce', 'wc-add-to-cart', 'wc-cart-fragments', 'sourcebuster-js', 'wc-order-attribution', 'wc-jquery-blockui', 'jquery-blockui', 'wc-js-cookie', 'js-cookie' ) as $h ) {
			wp_dequeue_script( $h );
		}
		foreach ( array( 'woocommerce-general', 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-blocktheme', 'wc-blocks-style' ) as $h ) {
			wp_dequeue_style( $h );
		}
	}
	if ( ! is_page( 'book' ) ) {
		wp_dequeue_script( 'contact-form-7' );
		wp_dequeue_script( 'swv' );
		wp_dequeue_style( 'contact-form-7' );
	}
}, 100 );

/* wc-blocks.css is enqueued late by WooCommerce; drop it again just before styles print on non-shop pages. */
$rlc_drop_wc_blocks = function () {
	$is_shop = function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() );
	if ( ! $is_shop ) {
		wp_dequeue_style( 'wc-blocks-style' );
	}
};
add_action( 'wp_print_styles', $rlc_drop_wc_blocks, 100 );
add_action( 'wp_footer', $rlc_drop_wc_blocks, 1 );

/* Keep WooCommerce from injecting cart/account icons into the theme header. */
add_filter( 'hooked_block_types', function ( $hooked ) {
	return array_values( array_diff( $hooked, array( 'woocommerce/mini-cart', 'woocommerce/customer-account' ) ) );
}, 20 );

/* Clean asset URLs (no ?ver=) so the static export maps 1:1 to files. */
foreach ( array( 'style_loader_src', 'script_loader_src', 'script_module_loader_src' ) as $hook ) {
	add_filter( $hook, function ( $src ) {
		return is_string( $src ) && strpos( $src, 'ver=' ) !== false ? remove_query_arg( 'ver', $src ) : $src;
	}, 99 );
}
