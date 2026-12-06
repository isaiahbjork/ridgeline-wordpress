<?php
/**
 * Title: Proof row
 * Slug: ridgeline/trust-bar
 * Categories: ridgeline
 * Description: Four facts in big type, split by hairlines: rating, same-day, no trip charge, guarantee.
 */
$items = array(
	array( '4.9', '860 Google reviews, last 12 months' ),
	array( 'Same day', 'for most calls booked before noon' ),
	array( '$0', 'trip charge in any of our six towns' ),
	array( '1 year', 'parts and labor guarantee on repairs' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-proof","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-proof"><!-- wp:html -->
<ul class="rl-proof__list" aria-label="Ridgeline in four numbers">
<?php foreach ( $items as $i ) : ?>
  <li><strong><?php echo esc_html( $i[0] ); ?></strong><span><?php echo esc_html( $i[1] ); ?></span></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html --></section>
<!-- /wp:group -->
