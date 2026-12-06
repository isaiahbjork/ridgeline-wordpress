<?php
/**
 * Title: On call tonight (closing band)
 * Slug: ridgeline/cta-oncall
 * Categories: ridgeline, call-to-action
 * Description: Closing band for About: the number, huge, and who picks up after hours.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-oncall","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-oncall"><!-- wp:html -->
<p class="rl-kicker rl-kicker--light"><span class="rl-pulse" aria-hidden="true"></span> Whoever’s on call tonight picks up</p>
<a class="rl-oncall__num" href="<?php echo RIDGELINE_TEL; ?>"><?php echo RIDGELINE_PHONE; ?></a>
<div class="rl-oncall__foot">
  <p>No answering service. After 6 p.m. the call rings a licensed Ridgeline plumber’s phone, and they tell you the $150 after-hours fee before anyone heads out. In office hours, Ana picks up.</p>
  <a class="rl-btn rl-btn--lg rl-btn--light" href="<?php echo ridgeline_url( 'book/' ); ?>">Or book a visit online</a>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
