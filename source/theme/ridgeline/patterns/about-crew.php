<?php
/**
 * Title: About: the crew
 * Slug: ridgeline/about-crew
 * Categories: ridgeline
 * Description: The people you'll meet, one name per face, with licence level, year they started and what to ask them for.
 */
$a     = ridgeline_about();
$shots = array( 'Marcus Tate' => 'crew-marcus', 'Jess Moreno' => 'crew-jess', 'Dan Kovach' => 'crew-dan', 'Luis Ortega' => 'crew-luis' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-crew","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-crew"><!-- wp:html -->
<div class="rl-head rl-head--split"><div><p class="rl-kicker">Who comes to the door</p><h2 class="rl-head__title">Salaried plumbers you’ll see again</h2></div><p class="rl-head__lede">Nobody here is paid by the ticket. You get your plumber’s name by text the morning of the visit, and the same people come back for the guarantee.</p></div>
<ul class="rl-crew__list">
<?php foreach ( $a['crew'] as $c ) : $slot = $shots[ $c['name'] ] ?? ''; ?>
  <li class="rl-crew__item<?php echo $slot ? '' : ' rl-crew__item--office'; ?>">
    <?php if ( $slot ) : echo ridgeline_photo( $slot, $c['name'] . ', ' . $c['role'] . ' at Ridgeline', '(max-width: 781px) 50vw, 20vw' ); else : ?>
    <div class="rl-crew__office" aria-hidden="true"><span>Dispatch</span><strong><?php echo RIDGELINE_PHONE; ?></strong><em>Mon–Fri 7–6 · Sat 8–2</em></div>
    <?php endif; ?>
    <p class="rl-crew__name"><?php echo esc_html( $c['name'] ); ?></p>
    <p class="rl-crew__role"><?php echo esc_html( $c['role'] ); ?><?php echo $c['license'] ? ' · ' . esc_html( $c['license'] ) : ''; ?> · since <?php echo esc_html( $c['since'] ); ?></p>
    <p class="rl-crew__note"><?php echo esc_html( $c['note'] ); ?></p>
  </li>
<?php endforeach; ?>
</ul>
<!-- /wp:html --></section>
<!-- /wp:group -->
