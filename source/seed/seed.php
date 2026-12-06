<?php
/**
 * Seeds the local Ridgeline install: settings, ACF field groups + content,
 * Contact Form 7 form, WooCommerce products, pages, the Elementor landing page
 * and Yoast SEO meta.  Run:  ./wp-cli.sh eval-file /work/seed/seed.php
 * Safe to re-run (looks things up by slug/title before creating).
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

function say( $m ) { WP_CLI::log( $m ); }
$SEED = __DIR__;

/* ---------- Site settings ---------- */
update_option( 'blogname', 'Ridgeline Plumbing & Drain' );
update_option( 'blogdescription', 'Licensed Columbus plumbers. Upfront prices, 24/7 emergencies.' );
update_option( 'timezone_string', 'America/New_York' );
update_option( 'date_format', 'F j, Y' );
foreach ( array( 'hello-world' => 'post', 'sample-page' => 'page' ) as $slug => $type ) {
	if ( $p = get_page_by_path( $slug, OBJECT, $type ) ) { wp_delete_post( $p->ID, true ); }
}
if ( $pp = get_option( 'wp_page_for_privacy_policy' ) ) { wp_delete_post( $pp, true ); update_option( 'wp_page_for_privacy_policy', 0 ); }

/* ---------- ACF field groups ---------- */
$groups = array(
	array(
		'key' => 'group_rl_service', 'title' => 'Service details', 'menu_order' => 0, 'position' => 'acf_after_title', 'style' => 'seamless',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'rl_service' ) ) ),
		'fields' => array(
			array( 'key' => 'field_rl_icon', 'label' => 'Icon', 'name' => 'icon', 'type' => 'select', 'wrapper' => array( 'width' => '33' ),
				'choices' => array( 'drain' => 'Drain', 'heater' => 'Water heater', 'sewer' => 'Sewer', 'leak' => 'Leak', 'faucet' => 'Faucet', 'clock' => 'Clock (24/7)' ) ),
			array( 'key' => 'field_rl_price_label', 'label' => 'Price label', 'name' => 'price_label', 'type' => 'text', 'wrapper' => array( 'width' => '33' ), 'instructions' => 'Shown big on the price card, e.g. “From $149”.' ),
			array( 'key' => 'field_rl_anchor', 'label' => 'Page anchor', 'name' => 'anchor', 'type' => 'text', 'wrapper' => array( 'width' => '33' ), 'instructions' => 'Used for links like /services/#drains', 'prepend' => '#' ),
			array( 'key' => 'field_rl_summary', 'label' => 'Summary', 'name' => 'summary', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'Two or three sentences in the customer’s words.' ),
			array( 'key' => 'field_rl_includes', 'label' => 'What’s included', 'name' => 'includes', 'type' => 'textarea', 'rows' => 4, 'instructions' => 'One item per line. Shown as a check list.' ),
			array( 'key' => 'field_rl_timing', 'label' => 'Typical timing', 'name' => 'timing', 'type' => 'text', 'placeholder' => 'Most drains cleared in under an hour.' ),
		),
	),
	array(
		'key' => 'group_rl_area', 'title' => 'Service area details', 'menu_order' => 0, 'position' => 'acf_after_title', 'style' => 'seamless',
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'rl_area' ) ) ),
		'fields' => array(
			array( 'key' => 'field_rl_hoods', 'label' => 'Neighborhoods', 'name' => 'neighborhoods', 'type' => 'text', 'instructions' => 'Comma-separated, shown under the town name.' ),
			array( 'key' => 'field_rl_notes', 'label' => 'Local plumbing notes', 'name' => 'local_notes', 'type' => 'textarea', 'rows' => 3 ),
			array( 'key' => 'field_rl_eta', 'label' => 'Typical response time', 'name' => 'response_time', 'type' => 'text', 'wrapper' => array( 'width' => '50' ) ),
			array( 'key' => 'field_rl_trip', 'label' => 'Trip charge', 'name' => 'trip_charge', 'type' => 'true_false', 'ui' => 1, 'message' => 'Charge a trip fee in this town', 'wrapper' => array( 'width' => '50' ) ),
		),
	),
);
foreach ( $groups as $g ) {
	if ( ! acf_get_field_group( $g['key'] ) ) { acf_import_field_group( $g ); say( "ACF group {$g['title']}" ); }
}

function rl_upsert( $type, $title, $order, $fields ) {
	$existing = get_posts( array( 'post_type' => $type, 'title' => $title, 'numberposts' => 1, 'post_status' => 'any' ) );
	$id = $existing ? $existing[0]->ID : wp_insert_post( array( 'post_type' => $type, 'post_title' => $title, 'post_status' => 'publish', 'menu_order' => $order ) );
	if ( $existing ) { wp_update_post( array( 'ID' => $id, 'menu_order' => $order ) ); }
	foreach ( $fields as $k => $v ) { update_field( $k, $v, $id ); }
	return $id;
}

$services = array(
	array( 'Drain cleaning', 'drain', 'From $149', 'drains', 'Slow sinks, gurgling tubs, a floor drain that backs up every spring. We clear the line, then run a camera through it so you know whether it will happen again.', "Kitchen, bath, laundry and floor drains\nMain line clearing from the cleanout\nHydro-jetting for grease and scale\nCamera check and video you can keep", 'Most drains cleared in under an hour.' ),
	array( 'Water heaters', 'heater', 'From $189', 'water-heaters', 'No hot water, rusty water, or a puddle under the tank. We repair what can be repaired and replace what can’t, often the same day, with the permit pulled and the old tank hauled away.', "Gas, electric and tankless repair\n40 and 50-gallon tanks stocked on every truck\nTankless conversions and descaling\nExpansion tanks and code updates", 'Standard tank swaps take about three hours.' ),
	array( 'Sewer lines', 'sewer', 'From $199', 'sewer', 'Older Columbus neighborhoods sit on clay and cast-iron laterals that roots love. We find the break on camera and fix it with the least digging possible.', "Sewer camera inspection with locating\nRoot cutting and descaling\nTrenchless pipe lining and bursting\nCleanout installation", 'You see the footage before you decide anything.' ),
	array( 'Leak repair', 'leak', 'From $249', 'leaks', 'A water bill that crept up, a stain on the ceiling, the sound of running water at night. We locate leaks with acoustic and thermal tools so we open one small spot, not the whole wall.', "Pinhole leaks in copper lines\nSlab and under-floor leak detection\nPipe repair and repiping\nShut-off and supply valve replacement", 'Leak location usually takes one visit.' ),
	array( 'Fixtures', 'faucet', 'From $135', 'fixtures', 'Bring your own faucet or pick from ours. We install it level, sealed and tested, and leave the cabinet cleaner than we found it.', "Faucets, sinks and shower valves\nToilets, wax rings and fill valves\nGarbage disposals\nSump pumps with battery backup", 'Most installs done in a single visit.' ),
	array( 'Emergency service', 'clock', '$150 after-hours fee', 'emergency', 'Burst pipes, sewage in the basement, no water at all. A licensed plumber answers 24 hours a day, 365 days a year, and we tell you the fee before we head out.', "Burst and frozen pipes\nSewer backups and overflowing toilets\nFailed sump pumps during storms\nSmell gas? Leave the house and call Columbia Gas first", 'Flat fee after 6 p.m., Sundays and holidays.' ),
);
foreach ( $services as $i => $s ) {
	rl_upsert( 'rl_service', $s[0], $i, array( 'icon' => $s[1], 'price_label' => $s[2], 'anchor' => $s[3], 'summary' => $s[4], 'includes' => $s[5], 'timing' => $s[6] ) );
}
$areas = array(
	array( 'Dublin', 'Muirfield, Historic Dublin, Bridge Park, Tartan West', 'Newer builds with finished basements, so sump pumps and battery backups matter. Plenty of tankless water heater service.', 'Usually under 20 minutes' ),
	array( 'Hilliard', 'Old Hilliard, Hilliard Green, Heritage Lakes', 'Lots of 1990s homes whose original water heaters and fittings are reaching the end of their life.', 'Usually under 20 minutes' ),
	array( 'Columbus', 'Upper Arlington, Grandview, Clintonville, German Village, Victorian Village, Bexley', 'Century-old homes with clay sewer laterals and galvanized supply lines. Root intrusion and low water pressure are our most common calls.', 'Usually under 25 minutes' ),
	array( 'Grove City', 'Town Center, Pinnacle, Beulah Park', 'Where Ridgeline started, in a Grove City garage. Lots of 1990s tanks and sump pumps due for replacement.', 'Usually under 30 minutes' ),
	array( 'Worthington', 'Old Worthington, Colonial Hills, Rush Creek', 'Mid-century homes with cast-iron drains. We camera-inspect before recommending anything.', 'Usually under 30 minutes' ),
	array( 'Westerville', 'Uptown, Annehurst, Highlands, Genoa Township', 'Hard water wears out heaters and fixtures early. We descale, install softeners and replace anode rods.', 'Usually under 45 minutes' ),
);
foreach ( $areas as $i => $a ) {
	rl_upsert( 'rl_area', $a[0], $i, array( 'neighborhoods' => $a[1], 'local_notes' => $a[2], 'response_time' => $a[3], 'trip_charge' => 0 ) );
}
say( 'Services + areas seeded' );

/* ---------- Contact Form 7 ---------- */
$cf7 = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => 'Book a visit', 'numberposts' => 1 ) );
$form = $cf7 ? WPCF7_ContactForm::get_instance( $cf7[0]->ID ) : WPCF7_ContactForm::get_template( array( 'title' => 'Book a visit' ) );
$form->set_title( 'Book a visit' );
$form->set_properties( array(
	'form' => '<fieldset><legend>What needs fixing?</legend>
[radio service use_label_element default:1 "Drain cleaning" "Water heater" "Sewer line" "Leak" "Fixture install or repair" "Something else"]</fieldset>
<div class="rl-field"><label for="rl-details">Tell us a little more <span class="rl-opt">(optional)</span></label>[textarea details id:rl-details x3 placeholder "e.g. Kitchen sink drains slowly and gurgles when the dishwasher runs."]</div>
<fieldset><legend>When works for you?</legend>
[radio window use_label_element default:1 "First available" "8–10 am" "10–12" "12–2 pm" "2–4 pm" "4–6 pm"]</fieldset>
<div class="rl-grid2">
<div class="rl-field"><label for="rl-name">Your name</label>[text* your-name id:rl-name autocomplete:name]</div>
<div class="rl-field"><label for="rl-phone">Mobile number</label>[tel* your-phone id:rl-phone autocomplete:tel]<small>We text to confirm your window.</small></div>
<div class="rl-field"><label for="rl-email">Email <span class="rl-opt">(optional)</span></label>[email your-email id:rl-email autocomplete:email]</div>
<div class="rl-field"><label for="rl-zip">ZIP code</label>[text* your-zip id:rl-zip minlength:5 maxlength:5 autocomplete:postal-code]</div>
</div>
<div class="rl-form__foot">[submit class:rl-btn class:rl-btn--lg "Request my visit"]<p class="rl-small">$89 diagnostic, waived with repair. We’ll confirm by text within 15 minutes during office hours.</p></div>',
	'mail' => array(
		'active' => true, 'subject' => 'New booking: [service] for [your-name]', 'sender' => 'Ridgeline website <wordpress@ridgeline.test>',
		'recipient' => 'dispatch@ridgeline.test', 'additional_headers' => 'Reply-To: [your-email]', 'attachments' => '', 'use_html' => false, 'exclude_blank' => true,
		'body' => "Service: [service]\nWindow: [window]\nName: [your-name]\nPhone: [your-phone]\nEmail: [your-email]\nZIP: [your-zip]\n\n[details]",
	),
	'messages' => array_merge( $form->prop( 'messages' ) ?: array(), array( 'mail_sent_ok' => 'Thanks, we’ve got it. The office will text you a confirmed window within 15 minutes.' ) ),
) );
$form->save();
say( 'CF7 form id ' . $form->id() );

/* ---------- WooCommerce ---------- */
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_store_pages_only', 'no' );
update_option( 'woocommerce_onboarding_profile', array( 'skipped' => true ) );
update_option( 'woocommerce_task_list_hidden', 'yes' );
update_option( 'woocommerce_show_marketplace_suggestions', 'no' );
update_option( 'woocommerce_allow_tracking', 'no' );
update_option( 'woocommerce_currency', 'USD' );
update_option( 'woocommerce_default_country', 'US:OH' );
update_option( 'woocommerce_store_address', '3456 Fishinger Road' );
update_option( 'woocommerce_store_city', 'Columbus' );
update_option( 'woocommerce_store_postcode', '43221' );
update_option( 'woocommerce_enable_reviews', 'no' );
update_option( 'woocommerce_calc_taxes', 'no' );
update_option( 'woocommerce_price_num_decimals', '0' );
WC_Install::create_pages();
wp_update_post( array( 'ID' => wc_get_page_id( 'shop' ), 'post_title' => 'Plans and fixed-price visits' ) );

function rl_image( $file, $title ) {
	$found = get_posts( array( 'post_type' => 'attachment', 'title' => $title, 'numberposts' => 1 ) );
	if ( $found ) { return $found[0]->ID; }
	$up = wp_upload_bits( basename( $file ), null, file_get_contents( $file ) );
	$id = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => $title, 'post_status' => 'inherit' ), $up['file'] );
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $up['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	return $id;
}
$products = array(
	array( 'home-plan', 'Ridgeline Home Plan', 179, '/ year', 'One visit a year that catches small problems before they flood the basement, plus member pricing all year.', "<p>A licensed Ridgeline plumber inspects every supply line, shut-off, drain and fixture in your home once a year, flushes your water heater and runs a camera down the main line. You get a written report with photos.</p><ul><li>Annual whole-home inspection and water heater flush</li><li>15% off every repair, parts and labor</li><li>No diagnostic fee, ever</li><li>Priority booking and a $75 after-hours fee (normally $150)</li></ul><p>Renews yearly. Cancel any time before renewal.</p>", 'Maintenance plans' ),
	array( 'water-heater-flush', 'Water Heater Flush & Inspection', 129, '', 'Drain the sediment, test the relief valve, check the anode. Adds years to a tank.', '<p>Sediment is the number one reason tank water heaters fail early in central Ohio’s hard water. We drain and flush the tank, test the temperature and pressure relief valve, check the anode rod and the venting, and tell you honestly how many years it has left.</p>', 'Book a service' ),
	array( 'drain-cleaning', 'Drain Cleaning Visit', 149, 'starting price', 'One accessible sink, tub, shower or floor drain cleared, with a camera check if it’s still slow.', '<p>Covers one accessible drain. Main lines, roof vents and hydro-jetting are quoted as a flat price on site before any work starts. The $89 diagnostic does not apply when you book drain cleaning directly.</p>', 'Book a service' ),
	array( 'diagnostic-visit', 'Diagnostic Visit', 89, 'waived with repair', 'A licensed plumber finds the real problem and gives you flat prices. Waived when you approve the repair.', '<p>Not sure what’s wrong? Your plumber inspects the problem, shows you photos or camera footage, and gives you a written flat price for each option. If you go ahead with the repair, the $89 is credited back in full.</p>', 'Book a service' ),
);
$product_urls = array();
foreach ( $products as $i => $p ) {
	$cat = term_exists( $p[6], 'product_cat' ) ?: wp_insert_term( $p[6], 'product_cat' );
	$existing = get_page_by_path( $p[0], OBJECT, 'product' );
	$prod = $existing ? wc_get_product( $existing->ID ) : new WC_Product_Simple();
	$prod->set_name( $p[1] );
	$prod->set_slug( $p[0] );
	$prod->set_regular_price( (string) $p[2] );
	$prod->set_virtual( true );
	$prod->set_sold_individually( true );
	$prod->set_short_description( $p[4] );
	$prod->set_description( $p[5] );
	$prod->set_menu_order( $i );
	$prod->set_category_ids( array( (int) $cat['term_id'] ) );
	$prod->set_image_id( rl_image( "$SEED/products/{$p[0]}.jpg", $p[1] ) );
	$prod->set_status( 'publish' );
	$id = $prod->save();
	update_post_meta( $id, '_rl_price_suffix', $p[3] );
	$product_urls[ $p[0] ] = get_permalink( $id );
}
say( 'Woo products: ' . implode( ', ', array_keys( $product_urls ) ) );

/* ---------- Pages ---------- */
function rl_intro( $kicker, $title, $lede, $photo = '', $alt = '', $mod = '' ) {
	$text = '<!-- wp:paragraph {"className":"rl-kicker"} -->
<p class="rl-kicker">' . $kicker . '</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"rl-intro__title"} -->
<h1 class="wp-block-heading rl-intro__title">' . $title . '</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rl-intro__lede"} -->
<p class="rl-intro__lede">' . $lede . '</p>
<!-- /wp:paragraph -->';
	$cls = trim( 'rl-intro ' . ( $photo ? 'rl-intro--photo ' : '' ) . $mod );
	if ( $photo && function_exists( 'ridgeline_photo' ) ) {
		$text = '<!-- wp:columns {"className":"rl-intro__cols"} -->
<div class="wp-block-columns rl-intro__cols"><!-- wp:column {"width":"58%","className":"rl-intro__text"} -->
<div class="wp-block-column rl-intro__text" style="flex-basis:58%">' . $text . '</div>
<!-- /wp:column -->

<!-- wp:column {"width":"42%","className":"rl-intro__media"} -->
<div class="wp-block-column rl-intro__media" style="flex-basis:42%"><!-- wp:html -->
' . ridgeline_photo( $photo, $alt, '(max-width: 781px) 100vw, 36vw', '', true ) . '
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->';
	}
	return '<!-- wp:group {"tagName":"section","align":"full","className":"' . $cls . '","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull ' . $cls . '">' . $text . '</section>
<!-- /wp:group -->

';
}
function rl_pat( ...$slugs ) {
	return implode( "\n\n", array_map( function ( $s ) { return '<!-- wp:pattern {"slug":"ridgeline/' . $s . '"} /-->'; }, $slugs ) );
}
$pages = array(
	'home' => array( 'Home', rl_pat( 'hero', 'trust-bar', 'price-finder', 'services-grid', 'how-it-works', 'promises', 'reviews', 'service-area', 'emergency-band', 'faq', 'cta-book' ), 0,
		'Columbus Plumber | Upfront Prices, 24/7 Emergencies | Ridgeline', 'Licensed Columbus plumbers for drains, water heaters, sewer lines and leaks in older homes. $89 diagnostic waived with repair, drain cleaning from $149, 24/7 emergencies. Call (614) 555-0142.', 'Columbus plumber' ),
	'services' => array( 'Services', rl_intro( 'Services', 'Drains to water heaters. One crew, one flat price.', 'Drains, water heaters, sewer lines, leaks, fixtures and emergencies. Every job starts with a diagnosis you can see, and a price you approve before we start.', 'camera-wide', 'A Ridgeline plumber running a sewer camera at a basement cleanout' ) . rl_pat( 'services-detail', 'emergency-band', 'cta-book' ), 1,
		'Plumbing Services in Columbus, OH | Drains, Water Heaters, Sewer | Ridgeline', 'Drain cleaning from $149, water heater repair and replacement, sewer camera inspection, leak detection, fixture installs and 24/7 emergency plumbing in Columbus.', 'plumbing services Columbus' ),
	'pricing' => array( 'Pricing', rl_intro( 'Pricing', 'Prices we publish. And keep.', 'Three numbers cover most visits. Everything else gets a written flat price before any work starts.', 'solder-wide', 'A plumber soldering a copper elbow joint' ) . rl_pat( 'pricing-table', 'cta-book' ), 2,
		'Plumbing Prices in Columbus | $89 Diagnostic, Drains from $149 | Ridgeline', 'Upfront plumbing prices: $89 diagnostic waived with repair, drain cleaning from $149, $150 after-hours fee, and the flat rates we quote most.', 'plumber prices Columbus' ),
	'about' => array( 'About', rl_intro( 'About Ridgeline', 'A Grove City family business since 2009.', 'Salaried plumbers, honest diagnoses, and the same phone number we started with.' ) . rl_pat( 'about-story', 'promises', 'reviews', 'cta-book' ), 4,
		'About Ridgeline Plumbing & Drain | Family-Run Columbus Plumbers', 'Family-run since 2009 with salaried, licensed plumbers who show you the problem before they quote. Meet the Columbus plumbing team.', 'Columbus plumbing company' ),
	'service-areas' => array( 'Service Areas', rl_intro( 'Service areas', 'Columbus and the towns around the outer belt.', 'Upper Arlington, Bexley, Grandview, Dublin, Westerville, Hilliard, Grove City and Worthington, with no trip charge anywhere on this page.', '', '', 'rl-intro--compact' ) . rl_pat( 'area-map', 'areas-list', 'cta-book' ), 5,
		'Plumber Service Areas | Columbus, Dublin, Westerville, Hilliard | Ridgeline', 'Ridgeline serves Columbus, Dublin, Westerville, Hilliard, Grove City and Worthington with same-day plumbing and no trip charge.', 'plumber Dublin Ohio' ),
	'book' => array( 'Book a Visit', rl_intro( 'Book a visit', 'Tell us what\'s wrong. We\'ll text you a time.', 'Takes about two minutes. We confirm a two-hour window by text.', '', '', 'rl-intro--compact' ) . rl_pat( 'contact-form' ), 6,
		'Book a Plumber in Columbus | Online Booking | Ridgeline', 'Book a licensed Columbus plumber online in two minutes. Two-hour arrival windows, text confirmations, $89 diagnostic waived with repair.', 'book a plumber Columbus' ),
);
$ids = array();
foreach ( $pages as $slug => $pg ) {
	$existing = get_page_by_path( $slug );
	$data = array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $pg[0], 'post_name' => $slug, 'post_content' => $pg[1], 'menu_order' => $pg[2] );
	if ( $existing ) { $data['ID'] = $existing->ID; }
	$ids[ $slug ] = wp_insert_post( wp_slash( $data ) );
	update_post_meta( $ids[ $slug ], '_yoast_wpseo_title', $pg[3] );
	update_post_meta( $ids[ $slug ], '_yoast_wpseo_metadesc', $pg[4] );
	update_post_meta( $ids[ $slug ], '_yoast_wpseo_focuskw', $pg[5] );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['home'] );

/* ---------- Elementor landing page ---------- */
update_option( 'elementor_disable_color_schemes', 'yes' );
update_option( 'elementor_disable_typography_schemes', 'yes' );
update_option( 'elementor_google_font', '0' );
update_option( 'elementor_font_display', 'swap' );
update_option( 'elementor_css_print_method', 'internal' );
update_option( 'elementor_optimized_image_loading', '0' ); // the theme sets loading/fetchpriority itself
update_option( 'elementor_load_fa4_shim', '' );
update_option( 'elementor_onboarded', true );
update_option( 'elementor_tracker_notice', '1' );
update_option( 'elementor_cpt_support', array( 'page', 'post' ) );
$json = file_get_contents( "$SEED/elementor-plan.json" );
$json = str_replace( array( '{{PLAN_URL}}', '{{BOOK_URL}}' ), array( $product_urls['home-plan'], home_url( '/book/' ) ), $json );
$json = str_replace( '/', '\/', $json );
$existing = get_page_by_path( 'maintenance-plan' );
$data = array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Maintenance Plan', 'post_name' => 'maintenance-plan', 'menu_order' => 3, 'post_content' => '' );
if ( $existing ) { $data['ID'] = $existing->ID; }
$plan_id = wp_insert_post( $data );
update_post_meta( $plan_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $plan_id, '_elementor_template_type', 'wp-page' );
update_post_meta( $plan_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.0.0' );
update_metadata( 'post', $plan_id, '_elementor_data', wp_slash( str_replace( '\/', '/', $json ) ) );
update_post_meta( $plan_id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
update_post_meta( $plan_id, '_yoast_wpseo_title', 'Plumbing Maintenance Plan, $179/yr | Columbus | Ridgeline' );
update_post_meta( $plan_id, '_yoast_wpseo_metadesc', 'Yearly whole-home plumbing inspection, water heater flush, 15% off repairs and half-price after-hours calls. The Ridgeline Home Plan is $179 a year.' );
update_post_meta( $plan_id, '_yoast_wpseo_focuskw', 'plumbing maintenance plan' );
if ( class_exists( '\Elementor\Plugin' ) ) {
	$doc = \Elementor\Plugin::$instance->documents->get( $plan_id, false );
	if ( $doc ) { $doc->save( array( 'elements' => json_decode( str_replace( '\/', '/', $json ), true ) ) ); }
	\Elementor\Plugin::$instance->files_manager->clear_cache();
}
say( "Elementor page $plan_id" );

/* ---------- Yoast site settings ---------- */
if ( class_exists( 'WPSEO_Options' ) ) {
	WPSEO_Options::set( 'company_or_person', 'company' );
	WPSEO_Options::set( 'company_name', 'Ridgeline Plumbing & Drain' );
	WPSEO_Options::set( 'website_name', 'Ridgeline Plumbing & Drain' );
	WPSEO_Options::set( 'separator', 'sc-pipe' );
	WPSEO_Options::set( 'breadcrumbs-enable', false );
	WPSEO_Options::set( 'show_onboarding_notice', false );
	WPSEO_Options::set( 'should_redirect_after_install_free', false );
	WPSEO_Options::set( 'tracking', false );
	WPSEO_Options::set( 'noindex-rl_service', true );
	WPSEO_Options::set( 'noindex-rl_area', true );
	WPSEO_Options::set( 'metadesc-product', '%%title%%: %%excerpt%% Book online with Ridgeline Plumbing & Drain in Columbus.' );
	say( 'Yoast configured' );
}
flush_rewrite_rules();
say( 'Done. Front page: ' . home_url( '/' ) );
