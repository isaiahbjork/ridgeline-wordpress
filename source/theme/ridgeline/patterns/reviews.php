<?php
/**
 * Title: Reviews (lead quote, rating spread, filterable list)
 * Slug: ridgeline/reviews
 * Categories: ridgeline, testimonials
 * Description: One lead review, the rating and its spread, and the rest of the reviews with filters by job. Reviews are Review posts (ridgeline-core).
 */
$all  = function_exists( 'rlc_reviews' ) ? rlc_reviews() : array();
$lead = array_shift( $all );
$tabs = array( '' => 'All', 'drain-cleaning' => 'Drains', 'water-heaters' => 'Water heaters', 'sewer-lines' => 'Sewer', 'leak-repair' => 'Leaks', 'fixtures' => 'Fixtures', 'emergency-plumbing' => 'Emergencies' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rl-reviews","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull rl-reviews"><!-- wp:html -->
<div class="rl-reviews__top">
<?php if ( $lead ) : ?>
  <figure class="rl-bigquote">
    <blockquote><p>“<?php echo esc_html( $lead['text'] ); ?>”</p></blockquote>
    <figcaption><strong><?php echo esc_html( $lead['name'] ); ?></strong> <?php echo esc_html( $lead['town'] ); ?> · <?php echo esc_html( $lead['job'] ); ?></figcaption>
  </figure>
<?php endif; ?>
  <div class="rl-score">
    <p class="rl-score__num">4.9</p>
    <p class="rl-stars" role="img" aria-label="4.9 out of 5 stars"><?php echo ridgeline_stars(); ?></p>
    <p class="rl-score__meta">860 Google reviews in the last 12 months.</p>
    <dl class="rl-spread" aria-label="How the ratings split">
      <div><dt>5★</dt><dd><span style="--w:97%"></span></dd><dd>97%</dd></div>
      <div><dt>4★</dt><dd><span style="--w:2%"></span></dd><dd>2%</dd></div>
      <div><dt>1–3★</dt><dd><span style="--w:1%"></span></dd><dd>1%</dd></div>
    </dl>
  </div>
</div>
<div class="rl-reviews__bar">
  <h2 class="rl-reviews__h">More from customers</h2>
  <div class="rl-filter" role="group" aria-label="Show reviews for" data-rl-filter>
<?php foreach ( $tabs as $k => $label ) : ?>
    <button type="button" class="rl-filter__b" data-k="<?php echo esc_attr( $k ); ?>" aria-pressed="<?php echo '' === $k ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
<?php endforeach; ?>
  </div>
</div>
<ul class="rl-quotes" data-rl-quotes>
<?php foreach ( $all as $i => $r ) : echo function_exists( 'rlc_review_html' ) ? str_replace( '<li class="rl-rv"', '<li class="rl-rv"' . ( $i > 5 ? ' data-more' : '' ), rlc_review_html( $r ) ) : ''; endforeach; ?>
</ul>
<!-- /wp:html --></section>
<!-- /wp:group -->
