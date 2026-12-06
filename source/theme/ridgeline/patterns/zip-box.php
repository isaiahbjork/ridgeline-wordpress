<?php
/**
 * Title: ZIP check
 * Slug: ridgeline/zip-box
 * Categories: ridgeline
 * Inserter: no
 * Description: "Do you come to me?" A ZIP field that names the town, the usual arrival time, and lights the town on the map.
 */
?>
<form class="rl-zipbox" data-rl-zipbox action="<?php echo ridgeline_url( 'book/' ); ?>" method="get">
  <p class="rl-kicker">Do you come to me?</p>
  <label class="rl-zipbox__label" for="rl-zipq">Your ZIP code</label>
  <input class="rl-zipbox__input" id="rl-zipq" name="zip" inputmode="numeric" autocomplete="postal-code" maxlength="5" placeholder="43221">
  <p class="rl-zipbox__out" aria-live="polite">Type a ZIP and we’ll tell you how long it usually takes us to get there.</p>
  <button class="rl-btn rl-btn--lg" type="submit">Book with this ZIP</button>
</form>
