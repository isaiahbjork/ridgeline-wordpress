<?php
/**
 * Title: About: story and timeline
 * Slug: ridgeline/about-story
 * Categories: ridgeline
 * Description: How Ridgeline started, four numbers, and a drawn timeline from the Grove City garage to eleven trucks.
 */
$a = ridgeline_about();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-story","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-story"><!-- wp:html -->
<div class="rl-story__grid">
  <div class="rl-story__body">
    <p class="rl-kicker">How it started</p>
    <h2 class="rl-head__title">One truck in 2009, eleven today, the same phone number</h2>
  </div>
  <div class="rl-story__text">
    <p>Tom Reyes started Ridgeline out of a garage in Grove City after fifteen years with a franchise outfit that paid plumbers on commission. He wanted the opposite: plumbers paid to fix the problem properly, not to sell the biggest ticket.</p>
    <p>Seventeen years on, his daughter Ana runs the office, the shop has moved to Fishinger Road, and the rules haven’t changed. Show the customer what you found. Give them a price they can hold you to. Leave the house cleaner than you found it.</p>
    <dl class="rl-stats">
      <div><dt>Founded</dt><dd>2009</dd></div>
      <div><dt>Plumbers</dt><dd>14</dd></div>
      <div><dt>Trucks</dt><dd>11</dd></div>
      <div><dt>Rating</dt><dd>4.9</dd></div>
    </dl>
  </div>
</div>
<ol class="rl-timeline" aria-label="Ridgeline, 2009 to 2026">
<?php foreach ( $a['timeline'] as $t ) : ?>
  <li><span class="rl-timeline__year"><?php echo esc_html( $t['year'] ); ?></span><span class="rl-timeline__t"><?php echo esc_html( $t['t'] ); ?></span><span class="rl-timeline__d"><?php echo esc_html( $t['d'] ); ?></span></li>
<?php endforeach; ?>
</ol>
<!-- /wp:html --></section>
<!-- /wp:group -->
