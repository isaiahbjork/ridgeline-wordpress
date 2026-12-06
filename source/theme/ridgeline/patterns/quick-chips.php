<?php
/**
 * Title: What's going wrong? (chips)
 * Slug: ridgeline/quick-chips
 * Categories: ridgeline
 * Inserter: no
 * Description: The six problem chips, answering inline with the flat price, time and next open window.
 */
$issues = ridgeline_issues();
?>
<div class="rl-quick rl-quick--side" data-rl-quick>
  <p class="rl-quick__q" id="rl-side-q">What’s going wrong?</p>
  <div class="rl-quick__chips" role="group" aria-labelledby="rl-side-q">
<?php foreach ( $issues as $i ) : ?>
    <a class="rl-chip<?php echo ! empty( $i['urgent'] ) ? ' rl-chip--urgent' : ''; ?>" href="<?php echo ! empty( $i['urgent'] ) ? RIDGELINE_TEL : ridgeline_book_url( $i['k'], $i['title'] ); ?>" data-k="<?php echo esc_attr( $i['k'] ); ?>" data-price="<?php echo esc_attr( $i['price'] ); ?>" data-note="<?php echo esc_attr( $i['note'] ); ?>" data-time="<?php echo esc_attr( $i['time'] ); ?>" data-book="<?php echo ridgeline_book_url( $i['k'], $i['title'] ); ?>"<?php echo ! empty( $i['urgent'] ) ? ' data-urgent' : ''; ?>><?php echo esc_html( $i['chip'] ); ?></a>
<?php endforeach; ?>
  </div>
  <p class="rl-quick__out" aria-live="polite"></p>
</div>
