<?php
/**
 * Title: A visit, start to finish (photo steps)
 * Slug: ridgeline/how-it-works
 * Categories: ridgeline
 * Description: Four steps of a Ridgeline visit, each with a photo from the job, laid out as a horizontal strip.
 */
$steps = array(
	array( 'door', 'We text when we\'re 30 minutes out', 'You get a two-hour window, usually today, then your plumber\'s name and a heads-up text. Shoe covers go on at the door.', 'A Ridgeline plumber pulling on shoe covers at the front door of a brick house' ),
	array( 'camera', 'We show you the problem', 'Photos, or footage from Dan’s sewer camera. You see what we see before anyone mentions a number.', 'Dan, a Ridgeline plumber, running a sewer camera at a basement cleanout' ),
	array( 'solder', 'You approve one flat price', 'Written, parts and labor included. Say yes and the $89 diagnostic is waived. Say no and that is all you owe.', 'A plumber soldering a copper elbow joint' ),
	array( 'kitchen', 'We clean up and guarantee it', 'Old parts leave with us, floors get swept, and every repair is guaranteed for a year. If it fails, we come back free.', 'Marcus, a Ridgeline plumber, in a finished kitchen, wiping his hands' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-visit","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-visit"><!-- wp:group {"className":"rl-head","layout":{"type":"default"}} -->
<div class="wp-block-group rl-head"><!-- wp:heading {"className":"rl-head__title"} -->
<h2 class="wp-block-heading rl-head__title">A visit, start to finish</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rl-head__lede"} -->
<p class="rl-head__lede">No hourly meter, no surprise line items. Most visits are four steps and one price you agreed to.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:html -->
<ol class="rl-steps">
<?php foreach ( $steps as $n => $s ) : ?>
  <li class="rl-step">
    <?php echo ridgeline_photo( $s[0], $s[3], '(max-width: 781px) 85vw, 24vw' ); ?>
    <p class="rl-step__n">Step <?php echo $n + 1; ?></p>
    <h3 class="rl-step__title"><?php echo esc_html( $s[1] ); ?></h3>
    <p><?php echo esc_html( $s[2] ); ?></p>
  </li>
<?php endforeach; ?>
</ol>
<!-- /wp:html --></section>
<!-- /wp:group -->
