<?php
/**
 * Title: About: the guarantee
 * Slug: ridgeline/about-guarantee
 * Categories: ridgeline
 * Description: Ridgeline's own guarantee terms, set as the document you get with every invoice.
 */
$g = ridgeline_about()['guarantee'];
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-guarantee","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-guarantee"><!-- wp:html -->
<div class="rl-guarantee__grid">
  <div>
    <p class="rl-kicker">In writing, on every invoice</p>
    <h2 class="rl-head__title"><?php echo esc_html( $g['title'] ); ?></h2>
    <p class="rl-head__lede">It’s printed on the back of every invoice we leave. If something we fixed fails inside a year, call the same number and we come back.</p>
  </div>
  <figure class="rl-doc" aria-label="The Ridgeline guarantee">
    <header class="rl-doc__head"><?php echo ridgeline_logo_mark(); ?><span><strong>Ridgeline Plumbing &amp; Drain</strong><small><?php echo RIDGELINE_LICENSE; ?> · 3456 Fishinger Road</small></span><em>Guarantee</em></header>
    <ol class="rl-doc__terms">
<?php foreach ( $g['terms'] as $t ) : ?>
      <li><?php echo esc_html( $t ); ?></li>
<?php endforeach; ?>
    </ol>
    <footer class="rl-doc__sign"><span class="rl-paper__sig">Tom Reyes</span><small>Tom Reyes, owner</small></footer>
  </figure>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
