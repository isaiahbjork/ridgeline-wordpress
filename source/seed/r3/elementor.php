<?php
/** Round 3: reseed the Elementor Home Plan page from seed/elementor-plan.json. */
$json = file_get_contents( '/work/seed/elementor-plan.json' );
$plan = get_page_by_path( 'home-plan', OBJECT, 'product' );
$json = str_replace( array( '{{PLAN_URL}}', '{{BOOK_URL}}' ), array( get_permalink( $plan ), home_url( '/book/' ) ), $json );
$id   = get_page_by_path( 'maintenance-plan' )->ID;
update_metadata( 'post', $id, '_elementor_data', wp_slash( $json ) );
$doc = \Elementor\Plugin::$instance->documents->get( $id, false );
if ( $doc ) { $doc->save( array( 'elements' => json_decode( $json, true ) ) ); }
\Elementor\Plugin::$instance->files_manager->clear_cache();
WP_CLI::log( "Elementor page $id reseeded" );
