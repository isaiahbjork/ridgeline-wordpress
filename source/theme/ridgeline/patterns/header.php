<?php
/**
 * Title: Site header
 * Slug: ridgeline/header
 * Categories: header, ridgeline
 * Block Types: core/template-part/header
 * Description: Dispatch strip (24/7 line, next open window, licence), then wordmark, menu, phone and Book button. Phones get a fixed Call / Book bar.
 */
$links = array(
	'Services'  => 'services/',
	'Pricing'   => 'pricing/',
	'Home Plan' => 'maintenance-plan/',
	'Areas'     => 'service-areas/',
	'About'     => 'about/',
);
?>
<!-- wp:group {"className":"rl-strip","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group rl-strip"><!-- wp:html -->
<div class="rl-strip__row">
  <p class="rl-strip__live"><span class="rl-pulse" aria-hidden="true"></span> A plumber answers 24/7 <span class="rl-strip__sep" aria-hidden="true">/</span> <a class="rl-strip__tel" href="<?php echo RIDGELINE_TEL; ?>"><?php echo RIDGELINE_PHONE; ?></a></p>
  <p class="rl-strip__meta"><span><?php echo RIDGELINE_LICENSE; ?></span><span>4.9 from 860 Google reviews</span><span>Since 2009</span></p>
</div>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"rl-header","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-group rl-header"><!-- wp:group {"className":"rl-header__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group rl-header__row"><!-- wp:html -->
<a class="rl-brand" href="<?php echo ridgeline_url(); ?>"><?php echo ridgeline_logo_mark(); ?><span class="rl-brand__text"><span class="rl-brand__name">Ridgeline</span><span class="rl-brand__sub">Plumbing &amp; Drain</span></span></a>
<!-- /wp:html -->

<!-- wp:navigation {"overlayMenu":"never","className":"rl-nav","ariaLabel":"Main","layout":{"type":"flex","justifyContent":"center"}} -->
<?php foreach ( $links as $label => $path ) : ?>
<!-- wp:navigation-link {"label":"<?php echo esc_html( $label ); ?>","url":"<?php echo ridgeline_url( $path ); ?>","kind":"custom","isTopLevelLink":true} /-->
<?php endforeach; ?>
<!-- /wp:navigation -->

<!-- wp:html -->
<div class="rl-header__cta"><a class="rl-call" href="<?php echo RIDGELINE_TEL; ?>"><span class="rl-call__label">Call a plumber</span><span class="rl-call__num"><?php echo RIDGELINE_PHONE; ?></span></a><a class="rl-btn rl-hide-sm" href="<?php echo ridgeline_url( 'book/' ); ?>">Book a visit</a>
<details class="rl-menu"><summary aria-label="Menu"><span></span><span></span></summary><nav class="rl-menu__panel" aria-label="Mobile">
<?php foreach ( $links as $label => $path ) : ?><a href="<?php echo ridgeline_url( $path ); ?>"><?php echo esc_html( $label ); ?></a><?php endforeach; ?>
<a href="<?php echo ridgeline_url( 'shop/' ); ?>">Fixed-price visits</a>
<a class="rl-menu__call" href="<?php echo RIDGELINE_TEL; ?>"><span>A plumber answers 24/7</span><?php echo RIDGELINE_PHONE; ?></a>
<p class="rl-menu__next">Next open window <strong data-rl-next>today</strong></p>
<a class="rl-btn" href="<?php echo ridgeline_url( 'book/' ); ?>">Book a visit</a></nav></details></div>
<div class="rl-dock" role="group" aria-label="Quick contact"><a class="rl-dock__call" href="<?php echo RIDGELINE_TEL; ?>"><?php echo ridgeline_icon( 'phone' ); ?>Call</a><button class="rl-dock__ask" type="button" data-rl-ask><?php echo ridgeline_icon( 'chat' ); ?>Ask</button><a class="rl-dock__book" href="<?php echo ridgeline_url( 'book/' ); ?>"><?php echo ridgeline_icon( 'calendar' ); ?>Book</a></div>
<!-- /wp:html --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
