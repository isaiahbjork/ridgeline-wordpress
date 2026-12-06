<?php
/**
 * Title: Site footer
 * Slug: ridgeline/footer
 * Categories: footer, ridgeline
 * Block Types: core/template-part/footer
 * Description: Ink footer: the phone set big, services, company links, hours, licence and towns.
 */
$cols = array(
	'Services' => array( 'Drain cleaning' => 'services/drain-cleaning/', 'Water heaters' => 'services/water-heaters/', 'Sewer lines' => 'services/sewer-lines/', 'Leak repair' => 'services/leak-repair/', 'Fixtures' => 'services/fixtures/', '24/7 emergencies' => 'services/emergency-plumbing/' ),
	'Where we work' => array( 'Upper Arlington' => 'service-areas/upper-arlington/', 'Grandview Heights' => 'service-areas/grandview-heights/', 'Clintonville' => 'service-areas/clintonville/', 'German Village' => 'service-areas/german-village/', 'Bexley' => 'service-areas/bexley/', 'Dublin' => 'service-areas/dublin/', 'Hilliard' => 'service-areas/hilliard/', 'Worthington' => 'service-areas/worthington/', 'Westerville' => 'service-areas/westerville/', 'Grove City' => 'service-areas/grove-city/' ),
	'Company'  => array( 'Pricing' => 'pricing/', 'Home Plan' => 'maintenance-plan/', 'Fixed-price visits' => 'shop/', 'Service areas' => 'service-areas/', 'About us' => 'about/', 'Book a visit' => 'book/' ),
);
?>
<!-- wp:group {"className":"rl-footer","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group rl-footer"><!-- wp:html -->
<div class="rl-footer__top">
  <div class="rl-footer__call">
    <p class="rl-kicker rl-kicker--light">A plumber answers, 24/7</p>
    <a class="rl-footer__num" href="<?php echo RIDGELINE_TEL; ?>"><?php echo RIDGELINE_PHONE; ?></a>
  </div>
<?php foreach ( $cols as $h => $links ) : ?>
  <nav class="rl-footer__col" aria-label="<?php echo esc_attr( $h ); ?>"><h2 class="rl-footer__h"><?php echo esc_html( $h ); ?></h2><ul><?php foreach ( $links as $label => $path ) : ?><li><a href="<?php echo ridgeline_url( $path ); ?>"><?php echo esc_html( $label ); ?></a></li><?php endforeach; ?></ul></nav>
<?php endforeach; ?>
  <div class="rl-footer__col"><h2 class="rl-footer__h">Office</h2>
    <dl class="rl-footer__hours"><div><dt>Mon–Fri</dt><dd>7a–6p</dd></div><div><dt>Saturday</dt><dd>8a–2p</dd></div><div><dt>Sunday</dt><dd>Emergencies</dd></div></dl>
    <p class="rl-footer__addr">3456 Fishinger Road<br>Upper Arlington, OH 43221</p>
  </div>
</div>
<div class="rl-footer__base">
  <a class="rl-brand rl-brand--light" href="<?php echo ridgeline_url(); ?>"><?php echo ridgeline_logo_mark(); ?><span class="rl-brand__text"><span class="rl-brand__name">Ridgeline</span><span class="rl-brand__sub">Plumbing &amp; Drain</span></span></a>
  <p><?php echo RIDGELINE_LICENSE; ?> · Licensed, bonded and insured · 3456 Fishinger Road, Upper Arlington</p>
  <p>© <span data-rl-year>2026</span> Ridgeline Plumbing &amp; Drain · <a href="<?php echo ridgeline_url( 'privacy/' ); ?>">Privacy</a> · <a href="<?php echo ridgeline_url( 'home-plan-terms/' ); ?>">Home Plan terms</a> · Crew photos AI-generated for this site · House and street photos via Unsplash · Names, reviews and figures on this site are illustrative</p>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->
