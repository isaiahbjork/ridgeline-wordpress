<?php
/**
 * Title: 24/7 emergency band
 * Slug: ridgeline/emergency-band
 * Categories: ridgeline, call-to-action
 * Description: Cobalt full-bleed band: the 24/7 number set huge, the after-hours fee, and the three shut-off steps beside a photo of the main valve.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-sos","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-sos"><!-- wp:html -->
<div class="rl-sos__grid">
  <div class="rl-sos__copy">
    <p class="rl-kicker rl-kicker--light"><span class="rl-pulse" aria-hidden="true"></span> 24/7 emergency line</p>
    <h2 class="rl-sos__title">Water where it shouldn’t be?</h2>
    <a class="rl-sos__num" href="<?php echo RIDGELINE_TEL; ?>"><?php echo RIDGELINE_PHONE; ?></a>
    <p class="rl-sos__lede">A licensed plumber picks up, not an answering service. Nights, Sundays and holidays carry a flat <strong>$150 after-hours fee</strong>, and we tell you before we roll a truck.</p>
  </div>
  <div class="rl-sos__steps">
    <?php echo ridgeline_photo( 'shutoff', 'A hand turning the red main water shut-off valve beside the meter in a basement, lit by a flashlight', '(max-width: 781px) 100vw, 30vw' ); ?>
    <div>
      <h3 class="rl-sos__h">While you wait: shut off the main</h3>
      <ol class="rl-sos__list">
        <li>Find where the water line comes through the basement wall, usually beside the meter.</li>
        <li>Turn the handle clockwise until it stops. A lever valve takes a quarter turn.</li>
        <li>Open the lowest faucet in the house to drain the pressure.</li>
      </ol>
    </div>
  </div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
