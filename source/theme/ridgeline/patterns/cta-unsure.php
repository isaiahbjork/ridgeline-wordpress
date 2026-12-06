<?php
/**
 * Title: Not sure which one? (closing band)
 * Slug: ridgeline/cta-unsure
 * Categories: ridgeline, call-to-action
 * Description: Closing band for the Services pages: the six "what's going wrong" chips, answering with the flat price and next window.
 */
$issues = ridgeline_issues();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-unsure","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-unsure"><!-- wp:html -->
<div class="rl-unsure__grid">
  <div>
    <p class="rl-kicker rl-kicker--light">Not sure which one?</p>
    <h2 class="rl-close__title">Tell us what it’s doing.</h2>
    <p class="rl-close__lede">Pick the closest one. You’ll see the flat price and the next open window, or call and describe it to a plumber.</p>
  </div>
  <div class="rl-quick rl-quick--dark" data-rl-quick>
    <p class="rl-quick__q" id="rl-unsure-q">What’s going wrong?</p>
    <div class="rl-quick__chips" role="group" aria-labelledby="rl-unsure-q">
<?php foreach ( $issues as $i ) : ?>
      <a class="rl-chip<?php echo ! empty( $i['urgent'] ) ? ' rl-chip--urgent' : ''; ?>" href="<?php echo ! empty( $i['urgent'] ) ? RIDGELINE_TEL : ridgeline_book_url( $i['k'], $i['title'] ); ?>" data-k="<?php echo esc_attr( $i['k'] ); ?>" data-price="<?php echo esc_attr( $i['price'] ); ?>" data-note="<?php echo esc_attr( $i['note'] ); ?>" data-time="<?php echo esc_attr( $i['time'] ); ?>" data-book="<?php echo ridgeline_book_url( $i['k'], $i['title'] ); ?>"<?php echo ! empty( $i['urgent'] ) ? ' data-urgent' : ''; ?>><?php echo esc_html( $i['chip'] ); ?></a>
<?php endforeach; ?>
    </div>
    <p class="rl-quick__out" aria-live="polite"></p>
    <p class="rl-unsure__call"><a class="rl-link rl-link--light" href="<?php echo RIDGELINE_TEL; ?>"><?php echo ridgeline_icon( 'phone' ); ?>Call <?php echo RIDGELINE_PHONE; ?></a></p>
  </div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
