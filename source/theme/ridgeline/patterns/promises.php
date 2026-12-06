<?php
/**
 * Title: Promises with crew photo
 * Slug: ridgeline/promises
 * Categories: ridgeline
 * Description: A tall crew photo beside the three rules every Ridgeline plumber works by.
 */
$rules = array(
	array( 'Salaried, not on commission', 'Our plumbers earn the same whether they replace your water heater or fix it for forty dollars. So they tell you which one it needs.' ),
	array( 'Show first, then quote', 'You see the problem in photos or on the camera before you see a number. Then one flat price, in writing.' ),
	array( 'Leave it cleaner', 'Shoe covers at the door, drop cloths down, a vacuum on every truck. Old parts leave with us.' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-promises","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-promises"><!-- wp:html -->
<div class="rl-promises__grid">
  <figure class="rl-promises__media"><?php echo ridgeline_photo( 'federal', 'An old brick house with shutters and a deep yard', '(max-width: 781px) 100vw, 42vw' ); ?><figcaption class="rl-caption">Most of our calls are houses like this: brick, eighty-plus years old, original stack.</figcaption></figure>
  <div class="rl-promises__body">
    <p class="rl-kicker">How we work</p>
    <h2 class="rl-head__title">Three rules since the first truck</h2>
    <ol class="rl-rules">
<?php foreach ( $rules as $n => $r ) : ?>
      <li><span class="rl-rules__n"><?php echo $n + 1; ?></span><div><h3><?php echo esc_html( $r[0] ); ?></h3><p><?php echo esc_html( $r[1] ); ?></p></div></li>
<?php endforeach; ?>
    </ol>
  </div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
