<?php
/**
 * Title: FAQ
 * Slug: ridgeline/faq
 * Categories: ridgeline
 * Description: Straight answers as native accordions (details/summary) beside a short heading.
 */
$faqs = array(
	array( 'How much does a visit cost?', 'The diagnostic visit is $89. If you go ahead with the repair, the $89 is waived and you pay only the flat price you approved. Drain cleaning starts at $149. Everything is on our <a href="' . ridgeline_url( 'pricing/' ) . '">pricing page</a>.' ),
	array( 'Can you come today?', 'Usually. Call or book before noon on a weekday and we can most often give you a same-day two-hour window.' ),
	array( 'Do you charge more for nights and weekends?', 'Emergency visits after 6 p.m., on Sundays and on holidays carry a flat $150 after-hours fee. Saturday 8 a.m. to 2 p.m. is regular price.' ),
	array( 'Are your plumbers licensed?', 'Every Ridgeline plumber holds an Ohio plumbing license or works under one of our master plumbers, is background-checked, and is covered by our liability and workers’ comp insurance. Our contractor license is ' . RIDGELINE_LICENSE . '.' ),
	array( 'Do you guarantee your work?', 'Repairs are guaranteed for one year, parts and labor. New water heaters carry the manufacturer’s warranty plus our own two-year labor warranty.' ),
	array( 'Will you pull permits and meet the inspector?', 'Yes. Water heaters, sewer work and gas lines need a permit; we pull it, book the city inspection and meet the inspector so you don’t have to.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-faq","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-faq"><!-- wp:columns {"className":"rl-faq__cols"} -->
<div class="wp-block-columns rl-faq__cols"><!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:heading {"className":"rl-head__title"} -->
<h2 class="wp-block-heading rl-head__title">Straight answers</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rl-faq__aside"} -->
<p class="rl-faq__aside">Still unsure? Call <a href="tel:+16145550142">(614) 555-0142</a> and ask a plumber. Advice on the phone is free.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><?php foreach ( $faqs as $f ) : ?><!-- wp:details {"className":"rl-faq__item"} -->
<details class="wp-block-details rl-faq__item"><summary><?php echo esc_html( $f[0] ); ?></summary><!-- wp:paragraph -->
<p><?php echo $f[1]; ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --><?php endforeach; ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
