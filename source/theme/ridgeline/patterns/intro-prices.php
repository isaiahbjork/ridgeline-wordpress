<?php
/**
 * Title: The three published prices (intro card)
 * Slug: ridgeline/intro-prices
 * Categories: ridgeline
 * Inserter: no
 * Description: Diagnostic, drain cleaning and the after-hours fee, as a work-order card beside the Pricing intro.
 */
$rows = array( array( 'Diagnostic visit', '$89', 'waived when you go ahead with the repair' ), array( 'Drain cleaning', '$149', 'from, one drain, camera check if still slow' ), array( 'After-hours fee', '$150', 'nights, Sundays, holidays; the repair is priced like any visit' ) );
?>
<div class="rl-pricecard"><header class="rl-ticket__top"><span>Published prices</span><span>Parts + labor</span></header>
<?php foreach ( $rows as $r ) : ?>
<div class="rl-pricecard__row"><p class="rl-pricecard__name"><?php echo esc_html( $r[0] ); ?><small><?php echo esc_html( $r[2] ); ?></small></p><p class="rl-pricecard__amt" data-rl-countup><?php echo esc_html( $r[1] ); ?></p></div>
<?php endforeach; ?>
</div>
