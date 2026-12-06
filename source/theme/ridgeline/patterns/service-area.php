<?php
/**
 * Title: Service area (map + towns)
 * Slug: ridgeline/service-area
 * Categories: ridgeline
 * Description: The drawn service-area map beside every town and neighborhood we cover, nearest first, each linking to its page.
 */
$towns = ridgeline_towns();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-area","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-area"><!-- wp:html -->
<div class="rl-area__grid">
  <div class="rl-area__copy">
    <p class="rl-kicker">Where we work</p>
    <h2 class="rl-head__title">Inside the outer belt, and a little past it</h2>
    <p class="rl-area__lede">Trucks leave the shop on Fishinger Road in Upper Arlington at 7 every morning. Usual arrival from the shop is beside each town, and there’s no trip charge anywhere on this list.</p>
    <ul class="rl-townlist">
<?php foreach ( $towns as $t ) : ?>
      <li><a href="<?php echo esc_url( $t['url'] ); ?>" data-place="<?php echo esc_attr( $t['slug'] ); ?>"><span><?php echo esc_html( $t['name'] ); ?></span><span class="rl-townlist__min"><?php echo (int) $t['min']; ?> min</span><?php echo ridgeline_icon( 'arrow' ); ?></a></li>
<?php endforeach; ?>
    </ul>
    <p class="rl-small">Just outside? <a href="<?php echo ridgeline_url( 'service-areas/' ); ?>">Check your ZIP</a> or call and ask. We often say yes.</p>
  </div>
  <div class="rl-area__map" data-rl-map><?php echo ridgeline_map(); ?></div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
