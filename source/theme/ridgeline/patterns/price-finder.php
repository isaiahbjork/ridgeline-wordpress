<?php
/**
 * Title: Price finder (cutaway)
 * Slug: ridgeline/price-finder
 * Categories: ridgeline
 * Description: "What's it going to cost?" Pick a problem (or a numbered pin on the drawn cutaway of an old Columbus house): that run of pipe lights up and a work-order ticket shows the likely cause, the flat price, time on site and what we do.
 */
$jobs = ridgeline_issues();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-finder","anchor":"prices","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-finder" id="prices"><!-- wp:group {"className":"rl-head rl-head--split","layout":{"type":"default"}} -->
<div class="wp-block-group rl-head rl-head--split"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"rl-kicker"} -->
<p class="rl-kicker">What’s it going to cost?</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"rl-head__title"} -->
<h2 class="wp-block-heading rl-head__title">Everything between the street and your faucet, priced before we start</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"rl-head__lede"} -->
<p class="rl-head__lede">Pick what’s going wrong, or tap a number on the house. You’ll see where it usually starts and the flat price your plumber will write down.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<div class="rl-finder__ui" data-rl-finder>
  <div class="rl-finder__list" role="tablist" aria-label="What’s going wrong?">
<?php foreach ( $jobs as $n => $j ) : ?>
    <button class="rl-finder__opt" role="tab" type="button" id="rl-opt-<?php echo $n; ?>" aria-controls="rl-ticket-<?php echo $n; ?>" aria-selected="<?php echo 0 === $n ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $n ? '0' : '-1'; ?>" data-sys="<?php echo esc_attr( $j['sys'] ); ?>"><span class="rl-finder__n"><?php echo sprintf( '%02d', $n + 1 ); ?></span><span class="rl-finder__t"><?php echo esc_html( $j['title'] ); ?></span></button>
<?php endforeach; ?>
  </div>
  <figure class="rl-finder__art" aria-hidden="false"><?php echo ridgeline_cutaway(); ?></figure>
  <div class="rl-finder__tickets">
<?php foreach ( $jobs as $n => $j ) : $urgent = ! empty( $j['urgent'] ); ?>
    <div class="rl-ticket<?php echo $urgent ? ' rl-ticket--urgent' : ''; ?>" id="rl-ticket-<?php echo $n; ?>" role="tabpanel" aria-labelledby="rl-opt-<?php echo $n; ?>"<?php echo $n ? ' data-hidden' : ''; ?>>
      <header class="rl-ticket__top"><span><?php echo $urgent ? 'Emergency · call first' : 'Work order · estimate'; ?></span><span>No. <?php echo 4410 + $n * 37; ?></span></header>
      <h3 class="rl-ticket__job"><?php echo esc_html( $j['title'] ); ?></h3>
      <dl class="rl-ticket__rows">
        <div><dt>Likely cause</dt><dd><?php echo esc_html( $j['cause'] ); ?></dd></div>
        <div class="rl-ticket__price"><dt><?php echo $urgent ? 'Call-out' : 'Flat price'; ?></dt><dd><strong data-rl-count><?php echo esc_html( $j['price'] ); ?></strong> <span><?php echo esc_html( $j['note'] ); ?></span></dd></div>
        <div><dt>Time</dt><dd><?php echo esc_html( $j['time'] ); ?></dd></div>
        <div><dt><?php echo $urgent ? 'Right now' : 'What we do'; ?></dt><dd><?php echo esc_html( $j['do'] ); ?></dd></div>
      </dl>
      <footer class="rl-ticket__foot">
<?php if ( $urgent ) : ?>
        <a class="rl-btn rl-btn--signal" href="<?php echo RIDGELINE_TEL; ?>"><?php echo ridgeline_icon( 'phone' ); ?>Call <?php echo RIDGELINE_PHONE; ?></a>
<?php else : ?>
        <a class="rl-btn" href="<?php echo ridgeline_book_url( $j['k'], $j['title'] ); ?>">Book this visit</a>
<?php endif; ?>
        <a class="rl-ticket__more" href="<?php echo ridgeline_service_url( $j['svc'] ); ?>">How we fix it</a>
      </footer>
    </div>
<?php endforeach; ?>
  </div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
