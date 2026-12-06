<?php
/**
 * Title: Book a visit (closing band)
 * Slug: ridgeline/cta-book
 * Categories: ridgeline, call-to-action
 * Description: Full-bleed closing band: the van on a German Village street, a big headline and the two ways to reach us.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-close","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-close"><!-- wp:html -->
<div class="rl-close__grid">
  <div class="rl-close__copy">
    <h2 class="rl-close__title">Book in two minutes. We'll text you a time.</h2>
    <p class="rl-close__lede">Pick a two-hour window. We confirm by text and send your plumber's name before they arrive.</p>
    <div class="rl-close__actions">
      <a class="rl-btn rl-btn--lg rl-btn--signal" href="<?php echo ridgeline_url( 'book/' ); ?>">Book a visit</a>
      <a class="rl-btn rl-btn--lg rl-btn--ghost-light" href="<?php echo RIDGELINE_TEL; ?>">Call <?php echo RIDGELINE_PHONE; ?></a>
    </div>
  </div>
  <div class="rl-close__media"><?php echo ridgeline_photo( 'street', 'A Ridgeline van parked on a brick street of old Columbus houses', '(max-width: 781px) 100vw, 50vw' ); ?></div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
