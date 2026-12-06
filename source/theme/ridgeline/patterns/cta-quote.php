<?php
/**
 * Title: Get it in writing (closing band)
 * Slug: ridgeline/cta-quote
 * Categories: ridgeline, call-to-action
 * Description: Closing band for Pricing: a sample written quote, the way a Ridgeline plumber writes one at the kitchen table.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-quoteband","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-quoteband"><!-- wp:html -->
<div class="rl-quoteband__grid">
  <div>
    <p class="rl-kicker rl-kicker--light">Get it in writing</p>
    <h2 class="rl-close__title">One price, on paper, before we start.</h2>
    <p class="rl-close__lede">Your plumber writes what they found and a flat price for each option. You pick one, or none. Say no and the $89 diagnostic is all you owe.</p>
    <div class="rl-close__actions">
      <a class="rl-btn rl-btn--lg rl-btn--signal" href="<?php echo ridgeline_url( 'book/' ); ?>">Book a visit</a>
      <a class="rl-btn rl-btn--lg rl-btn--ghost-light" href="<?php echo RIDGELINE_TEL; ?>">Call <?php echo RIDGELINE_PHONE; ?></a>
    </div>
  </div>
  <figure class="rl-paper" aria-label="A sample Ridgeline written quote">
    <header class="rl-paper__head"><span class="rl-paper__brand">Ridgeline Plumbing &amp; Drain</span><span>Written quote · No. Q-2291</span></header>
    <dl class="rl-paper__meta"><div><dt>Address</dt><dd>Clintonville, 43202</dd></div><div><dt>Plumber</dt><dd>Marcus T.</dd></div><div><dt>Date</dt><dd>Mar 14</dd></div></dl>
    <div class="rl-paper__found"><p class="rl-paper__label">What we found</p><p class="rl-paper__hand">Roots through two clay joints, 38 and 42 ft out. Floor drain backing up. Rest of the line looks sound on camera.</p></div>
    <table class="rl-paper__opts">
      <tr class="is-picked"><td><span class="rl-paper__box">✓</span></td><th>Option A<small>Clear the main from the cleanout, camera after</small></th><td>$289</td></tr>
      <tr><td><span class="rl-paper__box"></span></td><th>Option B<small>A, plus camera locating and depth marks for a future repair</small></th><td>$488</td></tr>
    </table>
    <p class="rl-paper__terms">Flat price, parts and labor. $89 diagnostic waived with either option. One-year guarantee. Good for 30 days.</p>
    <footer class="rl-paper__sign"><span>Customer</span><span class="rl-paper__sig">Dana R.</span></footer>
  </figure>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
