<?php
/**
 * Title: Book band (slim, cobalt)
 * Slug: ridgeline/cta-slim
 * Categories: ridgeline, call-to-action
 * Description: A short cobalt closing band for the Services pages: book online or call, nothing else.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-slim","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-slim"><!-- wp:html -->
<div class="rl-slim__row">
  <p class="rl-slim__t">Not sure which one? Book a visit and describe it. Your plumber prices it before starting.</p>
  <div class="rl-slim__go"><a class="rl-btn rl-btn--lg rl-btn--signal" href="<?php echo ridgeline_url( 'book/' ); ?>">Book a visit</a><a class="rl-btn rl-btn--lg rl-btn--ghost-light" href="<?php echo RIDGELINE_TEL; ?>">Call <?php echo RIDGELINE_PHONE; ?></a></div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
