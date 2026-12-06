<?php
/** Privacy notice and Home Plan terms: plain pages, linked from the footer, the booking form and every Join button. */
function r3_legal( $kicker, $title, $lede, $sections ) {
	$out = '<!-- wp:group {"tagName":"section","align":"full","className":"rl-intro rl-intro--compact","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-intro rl-intro--compact"><!-- wp:paragraph {"className":"rl-kicker"} -->
<p class="rl-kicker">' . $kicker . '</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"rl-intro__title"} -->
<h1 class="wp-block-heading rl-intro__title">' . $title . '</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rl-intro__lede"} -->
<p class="rl-intro__lede">' . $lede . '</p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"rl-legal","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-legal">';
	foreach ( $sections as $h => $ps ) {
		$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $h ) . "</h2>\n<!-- /wp:heading -->\n\n";
		foreach ( $ps as $p ) {
			$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return $out . '</section>
<!-- /wp:group -->';
}
$pages = array(
	'privacy' => array( 'Privacy notice', r3_legal( 'Privacy', 'What we do with your details', 'The short version: we use what you give us to schedule and do the job, text you about it, and keep the records the law and the guarantee need. We don’t sell it. Updated December 2026.', array(
		'What we collect' => array( 'When you book: your name, mobile number, ZIP code, the problem in your words and, if you add it, your email. When we visit: your address, what we found and fixed, photos or camera video of the job, and the invoice.', 'When you use the website chat: the messages you type. If you leave your name and number there, they reach the office the same way a booking does.' ),
		'How we use it' => array( 'To schedule your visit, send your plumber, quote and invoice the work, pull permits, register warranties, and honor the one-year guarantee. We text about your visit only: the window, the plumber’s name, the heads-up when they’re 30 minutes out. Reply STOP to any text and we stop.' ),
		'Who sees it' => array( 'Our office and the plumber doing the job. The city or county when a permit needs your address. A manufacturer when we register a new water heater’s warranty in your name. Our card processor when you pay by card. The service that runs the website chat processes your messages to answer them. Nobody buys your details from us, and we don’t share them for advertising.' ),
		'How long we keep it' => array( 'Job records and invoices for seven years, for taxes and the guarantee. Chat conversations for 90 days unless they became a booking. Booking requests that never became a visit for one year.' ),
		'Cookies and this site' => array( 'The site doesn’t run advertising trackers. The chat keeps your conversation in your browser until you close the tab, and the shop sets a cart cookie only if you buy the Home Plan online.' ),
		'Your choices' => array( 'Call (614) 555-0142 or write to us at 3456 Fishinger Road, Upper Arlington, OH 43221 to get a copy of what we hold about you, correct it, or ask us to delete what we don’t need to keep by law.' ),
	) ), 30 ),
	'home-plan-terms' => array( 'Home Plan terms', r3_legal( 'Home Plan', 'The Home Plan terms, in plain words', 'What the $179 a year covers, how renewal and cancelling work, and what happens if you move. If anything here is unclear, call and Ana will explain it.', array(
		'What you get' => array( 'One visit a year: a whole-home inspection with a photo report, a water heater flush with a relief-valve test, and a camera pass down the main line. All year: 15% off the flat price of every repair, parts and labor; no $89 diagnostic fee; priority booking; and a $75 after-hours fee instead of $150.', 'We book your first inspection within 30 days of joining, at a time that suits you.' ),
		'What it doesn’t cover' => array( 'The plan isn’t insurance. Repairs and new equipment are still paid for, at the member price. Sewer line replacement and lining, gas lines and work another company did are quoted separately, the same way they are for anyone.' ),
		'Price and renewal' => array( '$179 a year per address, paid when you join. It renews each year on the date you joined, at the price then posted on our site, and we text and email you 30 days before it renews. Two or more homes on one account are $149 each.' ),
		'Cancelling' => array( 'Cancel any time by calling or replying to the renewal reminder. If you cancel within 30 days of joining and haven’t had your visit, we refund the full $179. After that the plan runs to the end of the year you paid for and doesn’t renew. We never take back member discounts you already used.' ),
		'Moving or selling' => array( 'The plan can move to the buyer for free, or we refund the months left. Renters can join with the landlord’s OK for repairs; the inspection and flush are yours either way.' ),
		'The guarantee' => array( 'Plan work carries the same guarantee as every Ridgeline job: one year on repairs, parts and labor, and a two-year labor warranty on new water heaters on top of the maker’s.' ),
	) ), 31 ),
);
foreach ( $pages as $slug => $pg ) {
	$ex = get_page_by_path( $slug );
	$id = wp_insert_post( wp_slash( array( 'ID' => $ex ? $ex->ID : 0, 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $pg[0], 'post_name' => $slug, 'post_content' => $pg[1], 'menu_order' => $pg[2] ) ) );
	update_post_meta( $id, '_yoast_wpseo_title', $pg[0] . ' | Ridgeline Plumbing & Drain' );
	update_post_meta( $id, '_yoast_wpseo_metadesc', 'privacy' === $slug ? 'How Ridgeline Plumbing & Drain uses the details you give us when you book, call or chat: scheduling, texts about your visit, job records. We don’t sell it.' : 'Ridgeline Home Plan terms: $179 a year, what it covers, renewal reminders, cancelling with a full refund in the first 30 days, and moving.' );
	WP_CLI::log( "page $slug $id" );
}
