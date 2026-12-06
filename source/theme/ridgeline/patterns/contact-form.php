<?php
/**
 * Title: Booking form (Contact Form 7)
 * Slug: ridgeline/contact-form
 * Categories: ridgeline
 * Description: The emergency line first (so nobody with a flooded basement scrolls past a form), then the Contact Form 7 booking form and what happens next.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-book","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-book"><!-- wp:html -->
<div class="rl-book__top">
  <div class="rl-book__title">
    <p class="rl-kicker">Book a visit</p>
    <h1 class="rl-book__h1">Pick a day. We’ll text you a time.</h1>
  </div>
  <aside class="rl-book__sos" aria-label="Emergencies">
    <p class="rl-book__sos-text"><span class="rl-pulse" aria-hidden="true"></span> Water coming in right now? Don’t fill in a form.</p>
    <a class="rl-book__sos-num" href="<?php echo RIDGELINE_TEL; ?>"><?php echo ridgeline_icon( 'phone' ); ?><?php echo RIDGELINE_PHONE; ?></a>
  </aside>
</div>
<!-- /wp:html -->

<!-- wp:columns {"className":"rl-book__cols"} -->
<div class="wp-block-columns rl-book__cols"><!-- wp:column {"width":"62%"} -->
<div class="wp-block-column" style="flex-basis:62%"><!-- wp:shortcode -->
[contact-form-7 title="Book a visit" html_class="rl-form"]
<!-- /wp:shortcode --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"38%"} -->
<div class="wp-block-column" style="flex-basis:38%"><!-- wp:html -->
<div class="rl-book__aside">
  <div class="rl-summary" data-rl-summary aria-live="polite">
    <header class="rl-ticket__top"><span>Your visit</span><span>Draft</span></header>
    <dl class="rl-summary__rows">
      <div><dt>Job</dt><dd data-s="service">Drain cleaning</dd></div>
      <div><dt>Price</dt><dd data-s="price">$149 flat, one drain</dd></div>
      <div><dt>Day</dt><dd data-s="day">First available</dd></div>
      <div><dt>Window</dt><dd data-s="window">First available</dd></div>
      <div><dt>Where</dt><dd data-s="town">Your ZIP</dd></div>
    </dl>
    <p class="rl-summary__who">One of our 14 salaried plumbers. You get their name the morning of, then a text when they’re 30 minutes out.</p>
  </div>
  <h2 class="rl-book__h">What happens next</h2>
  <ol class="rl-book__next">
    <li>We text you a confirmed two-hour window, within 15 minutes in office hours.</li>
    <li>Your plumber shows you the problem and writes one flat price.</li>
    <li>Say yes and the $89 diagnostic is waived. Say no and that’s all you owe.</li>
  </ol>
  <figure class="rl-book__quote"><blockquote><p>“Booked online on a Sunday night, got a text with a Monday window, and the plumber wore shoe covers the whole time. Small thing, says a lot.”</p></blockquote><figcaption><strong>Priya S.</strong> Dublin · Faucet install</figcaption></figure>
  <p class="rl-small"><?php echo RIDGELINE_LICENSE; ?>. Licensed, bonded and insured. We never ask for card details on this form.</p>
</div>
<!-- /wp:html --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->
