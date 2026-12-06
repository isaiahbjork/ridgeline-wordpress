<?php
/** Default social image for every page (Yoast). */
if ( class_exists( 'WPSEO_Options' ) ) {
	WPSEO_Options::set( 'opengraph', true );
	WPSEO_Options::set( 'og_default_image', get_theme_file_uri( 'assets/img/og.jpg' ) );
	WPSEO_Options::set( 'og_frontpage_image', get_theme_file_uri( 'assets/img/og.jpg' ) );
	WP_CLI::log( 'og default set' );
}
