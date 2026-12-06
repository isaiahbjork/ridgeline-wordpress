<?php
$id = get_page_by_path( 'book' )->ID;
wp_update_post( array( 'ID' => $id, 'post_content' => '<!-- wp:pattern {"slug":"ridgeline/contact-form"} /-->' ) );
WP_CLI::log( "Book page $id updated" );
