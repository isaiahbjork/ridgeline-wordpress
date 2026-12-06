<?php
/**
 * Title: Home Plan band
 * Slug: ridgeline/plan-band
 * Categories: ridgeline, call-to-action
 * Description: The Home Plan in one row: the price, what a typical year costs with and without it, and Join.
 */
$plan = get_page_by_path( 'home-plan', OBJECT, 'product' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-planband","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-planband"><!-- wp:html -->
<div class="rl-planband__row">
  <div>
    <p class="rl-kicker">The Home Plan</p>
    <h2 class="rl-head__title">One visit a year, and every other visit costs less</h2>
    <p class="rl-planband__lede">Inspection with a photo report, water heater flush and a camera pass down the main, plus 15% off repairs, no diagnostic fee and a $75 after-hours fee.</p>
  </div>
  <dl class="rl-planband__math">
    <div><dt>A typical year without it</dt><dd>$968</dd></div>
    <div class="is-plan"><dt>With the plan, $179 included</dt><dd>$764</dd></div>
  </dl>
  <div class="rl-planband__go">
    <a class="rl-btn rl-btn--lg" href="<?php echo esc_url( $plan ? get_permalink( $plan ) : ridgeline_url( 'shop/' ) ); ?>">Join for $179 a year</a>
    <a class="rl-link" href="<?php echo ridgeline_url( 'maintenance-plan/' ); ?>">How it works <?php echo ridgeline_icon( 'arrow' ); ?></a>
  </div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
