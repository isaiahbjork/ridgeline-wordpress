<?php
/**
 * Title: Service area map with ZIP check
 * Slug: ridgeline/area-map
 * Categories: ridgeline
 * Description: The drawn map at eight columns, with a ZIP checker beside it that lights up the town and shows the usual arrival time.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-areamap","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-areamap"><!-- wp:html -->
<div class="rl-areamap__grid">
  <figure class="rl-area__map" data-rl-map><?php echo ridgeline_map(); ?><figcaption class="rl-caption">Typical arrival from the shop on Fishinger Road on a weekday morning. Drawn to rough scale, north up.</figcaption></figure>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
