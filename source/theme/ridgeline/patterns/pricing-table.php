<?php
/**
 * Title: Pricing (published prices)
 * Slug: ridgeline/pricing-table
 * Categories: ridgeline
 * Description: The three published prices set big on hairline rows, then the common flat rates as a price list, then how flat-rate quotes work.
 */
$main = array(
	array( 'Diagnostic visit · flat', '$89', 'Waived when you approve the repair. A licensed plumber in a two-hour window, photos or camera video of the problem, and a written flat price for each option.' ),
	array( 'Drain cleaning · from', '$149', 'One accessible sink, tub, shower or floor drain, cleared and camera-checked if it is still slow. Main lines and hydro-jetting priced flat on site.' ),
	array( 'After-hours fee · flat', '$150', 'Nights after 6, Sundays and holidays. A plumber answers 24/7 and tells you the fee before we head out. The repair is priced like any other visit.' ),
);
$common = array(
	array( 'Toilet rebuild (flapper, fill valve)', '$135' ),
	array( 'Faucet install, your faucet', '$165' ),
	array( 'Garbage disposal, supplied and installed', '$329' ),
	array( 'Thermocouple or igniter replacement', '$189' ),
	array( 'Electric element replacement', '$229' ),
	array( 'Gas control valve replacement', '$340' ),
	array( 'Water heater flush and inspection', '$129' ),
	array( '50-gallon gas water heater, installed with permit', '$1,850' ),
	array( 'Main line clearing from the cleanout', '$289' ),
	array( 'Sewer camera inspection with locating', '$199' ),
	array( 'Leak location, acoustic and thermal', '$249' ),
	array( 'Sump pump with battery backup', '$895' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-pricing","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-pricing"><!-- wp:html -->
<ul class="rl-bigprices">
<?php foreach ( $main as $p ) : ?>
  <li><h2><?php echo esc_html( $p[0] ); ?></h2><p class="rl-bigprices__amt" data-rl-countup><?php echo esc_html( $p[1] ); ?></p><p><?php echo esc_html( $p[2] ); ?></p></li>
<?php endforeach; ?>
</ul>
<div class="rl-pricing__more">
  <div>
    <h2 class="rl-head__title">The flat rates we quote most</h2>
    <p>We don't bill by the hour, so a stubborn job never costs more than we said. Your plumber writes the price for the whole job, parts and labor, before starting. If it takes longer, that's on us.</p>
    <ul class="rl-ticks"><li>No trip charge anywhere in our area</li><li>Saturday 8 a.m.–2 p.m. is regular price</li><li>Cards, checks, cash; financing over $1,000</li><li>One-year guarantee on every repair</li></ul>
  </div>
  <table class="rl-ratecard">
    <caption class="screen-reader-text">Common flat rates</caption>
    <tbody>
<?php foreach ( $common as $c ) : ?>
      <tr><th scope="row"><?php echo esc_html( $c[0] ); ?></th><td><?php echo esc_html( $c[1] ); ?></td></tr>
<?php endforeach; ?>
    </tbody>
  </table>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
