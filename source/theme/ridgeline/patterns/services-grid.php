<?php
/**
 * Title: Services list with prices
 * Slug: ridgeline/services-grid
 * Categories: ridgeline
 * Description: The six trades as an editorial price list linking to each service page, beside a sticky photo that changes to the service you point at.
 */
$services = ridgeline_services();
$alts     = array(
	'sink'    => 'A plumber’s hands loosening the P-trap under a kitchen sink',
	'heater'  => 'Luis looking over a tank water heater in a whitewashed basement',
	'camera'  => 'Dan feeding a sewer camera into a basement cleanout',
	'copper'  => 'Two copper supply lines exposed in an opened plaster wall',
	'solder'  => 'A copper elbow being sweated with a torch',
	'shutoff' => 'A hand turning the main water shut-off on a basement wall',
	'faucet'  => 'A stainless kitchen faucet over a double sink',
	'basement' => 'An old stone basement with exposed joists and bare bulbs',
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-services","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-services"><!-- wp:html -->
<div class="rl-services__grid" data-rl-svcs>
  <div class="rl-services__media" aria-hidden="true">
<?php foreach ( $services as $n => $s ) : ?>
    <div class="rl-services__shot<?php echo 0 === $n ? ' is-on' : ''; ?>" data-k="<?php echo esc_attr( $s['slug'] ); ?>"><?php echo ridgeline_photo( $s['photo'], $alts[ $s['photo'] ], '(max-width: 959px) 0px, 36vw' ); ?></div>
<?php endforeach; ?>
  </div>
  <div class="rl-services__body">
    <p class="rl-kicker">What we fix</p>
    <h2 class="rl-head__title">One crew for every pipe in the house</h2>
    <ol class="rl-pricelist">
<?php foreach ( $services as $s ) : ?>
      <li><a href="<?php echo ridgeline_service_url( $s['slug'] ); ?>" data-k="<?php echo esc_attr( $s['slug'] ); ?>"><span class="rl-pricelist__name"><?php echo esc_html( $s['name'] ); ?><small><?php echo esc_html( $s['line'] ); ?></small></span><span class="rl-pricelist__price"><?php echo esc_html( $s['price'] ); ?></span><?php echo ridgeline_icon( 'arrow', 'rl-icon rl-pricelist__arrow' ); ?></a></li>
<?php endforeach; ?>
    </ol>
  </div>
</div>
<!-- /wp:html --></section>
<!-- /wp:group -->
