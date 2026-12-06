<?php
/**
 * Title: Home hero (photo + "what's going wrong?")
 * Slug: ridgeline/hero
 * Categories: ridgeline, banner
 * Description: Headline, six problem chips that answer with the flat price and the next open window, the call button and one proof line, beside a full-height photo of a Ridgeline plumber at the van.
 */
$issues = ridgeline_issues();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-hero","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull rl-hero"><!-- wp:html -->
<div class="rl-hero__copy">
  <p class="rl-hero__status"><span class="rl-pulse" aria-hidden="true"></span>Next open window <strong data-rl-next>today</strong></p>
  <h1 class="rl-hero__title">Plumbing for old Columbus houses</h1>
  <p class="rl-hero__lede">Clay laterals, cast-iron stacks, the 1940s shut-off nobody can find. You approve a flat price before any work starts.</p>
  <div class="rl-quick" data-rl-quick>
    <p class="rl-quick__q" id="rl-quick-q">What’s going wrong?</p>
    <div class="rl-quick__chips" role="group" aria-labelledby="rl-quick-q">
<?php foreach ( $issues as $i ) : ?>
      <a class="rl-chip<?php echo ! empty( $i['urgent'] ) ? ' rl-chip--urgent' : ''; ?>" href="<?php echo ! empty( $i['urgent'] ) ? RIDGELINE_TEL : ridgeline_book_url( $i['k'], $i['title'] ); ?>" data-k="<?php echo esc_attr( $i['k'] ); ?>" data-price="<?php echo esc_attr( $i['price'] ); ?>" data-note="<?php echo esc_attr( $i['note'] ); ?>" data-time="<?php echo esc_attr( $i['time'] ); ?>" data-book="<?php echo ridgeline_book_url( $i['k'], $i['title'] ); ?>"<?php echo ! empty( $i['urgent'] ) ? ' data-urgent' : ''; ?>><?php echo esc_html( $i['chip'] ); ?></a>
<?php endforeach; ?>
    </div>
    <p class="rl-quick__out" aria-live="polite"></p>
  </div>
  <div class="rl-hero__actions">
    <a class="rl-btn rl-btn--lg" href="<?php echo RIDGELINE_TEL; ?>"><?php echo ridgeline_icon( 'phone' ); ?>Call <?php echo RIDGELINE_PHONE; ?></a>
    <a class="rl-link" href="<?php echo ridgeline_url( 'book/' ); ?>">or book online <?php echo ridgeline_icon( 'arrow' ); ?></a>
  </div>
  <p class="rl-hero__proof"><span class="rl-hero__stars" aria-hidden="true"><?php echo ridgeline_stars(); ?></span><span>4.9 from 860 reviews</span><span><?php echo RIDGELINE_LICENSE; ?></span><span>Salaried, no commission</span></p>
</div>
<div class="rl-hero__media">
<?php echo ridgeline_photo_art( 'hero-phone', 'hero', 'Dan, a Ridgeline plumber, with his tool bag beside the open Ridgeline van on a brick German Village sidewalk', '(max-width: 781px) 100vw, 52vw' ); ?>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
