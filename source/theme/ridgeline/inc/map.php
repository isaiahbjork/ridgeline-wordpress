<?php
/**
 * Service-area map, drawn for Ridgeline. Schematic, north up, roughly to scale (1 mile ≈ 18 units):
 * the I-270 outer belt, I-70, I-71, I-670 and SR-315 for orientation, the Scioto and the Olentangy meeting
 * just north-west of downtown, the shop on Fishinger Road, and every town and neighborhood with a page.
 * ridgeline_map( 'dublin' ) highlights one place (town pages); routes from the shop draw in on view.
 */
function ridgeline_map( $active = '' ) {
	// slug, name, dot x, dot y, label x, label y, anchor, minutes, size (big = town, small = Columbus neighborhood), leader [x1,y1,x2,y2]
	$places = array(
		array( 'westerville', 'Westerville', 446, 94, 460, 90, 'start', 45, 'big' ),
		array( 'worthington', 'Worthington', 352, 130, 300, 64, 'end', 30, 'big', array( 350, 124, 306, 70 ) ),
		array( 'dublin', 'Dublin', 152, 172, 136, 168, 'end', 20, 'big' ),
		array( 'hilliard', 'Hilliard', 126, 266, 110, 262, 'end', 20, 'big' ),
		array( 'grove-city', 'Grove City', 212, 452, 198, 448, 'end', 30, 'big' ),
		array( 'upper-arlington', 'Upper Arlington', 268, 236, 279, 241, 'start', 15, 'small' ),
		array( 'grandview-heights', 'Grandview Heights', 296, 272, 262, 304, 'end', 20, 'small', array( 291, 277, 266, 298 ) ),
		array( 'clintonville', 'Clintonville', 356, 208, 368, 212, 'start', 25, 'small' ),
		array( 'german-village', 'German Village', 346, 330, 358, 340, 'start', 25, 'small' ),
		array( 'bexley', 'Bexley', 412, 284, 424, 280, 'start', 30, 'small' ),
	);
	$shop = array( 232, 210 );
	$halo = 'stroke="#EEEBE4" stroke-linejoin="round" paint-order="stroke"';
	$mono = 'font-family="IBM Plex Mono, monospace"';
	ob_start();
	?>
<svg class="rl-map<?php echo $active ? ' rl-map--focus' : ''; ?>" viewBox="0 0 640 520" role="img" aria-labelledby="rl-map-t<?php echo esc_attr( $active ); ?>"><title id="rl-map-t<?php echo esc_attr( $active ); ?>">Ridgeline service area: the shop on Fishinger Road in Upper Arlington and typical arrival times. Upper Arlington 15 minutes; Dublin, Hilliard and Grandview 20; Clintonville and German Village 25; Bexley, Worthington and Grove City 30; Westerville 45.</title>
<g fill="none" stroke-linecap="round" stroke-linejoin="round">
<path class="rl-map__river" d="M90 18C104 70 128 124 152 172S204 214 226 238C246 262 282 290 322 296C334 312 330 330 322 356C310 396 290 432 282 472S272 510 270 520" stroke="#B9C6E6" stroke-width="7"/>
<path class="rl-map__river" d="M356 10C350 56 338 98 336 130S336 190 340 210C338 240 330 262 326 278S322 292 322 296" stroke="#B9C6E6" stroke-width="5"/>
<g stroke="#121417" stroke-opacity=".14" stroke-width="3"><path d="M0 314L300 306L330 302L640 290"/><path d="M462 10L432 70L404 136L366 222L330 302L300 362L262 442L238 520"/><path d="M330 298C380 286 424 276 486 258"/><path d="M318 294C316 252 318 206 322 166L326 106"/></g>
<path d="M330 108C452 108 526 190 526 288S448 468 330 468S134 392 134 288S208 108 330 108Z" stroke="#121417" stroke-width="2.5"/>
</g>
<g class="rl-map__minor" <?php echo $mono; ?> font-size="11" fill="#5A5F66" letter-spacing=".06em" <?php echo $halo; ?> stroke-width="4"><text x="532" y="236">I-270</text><text x="632" y="282" text-anchor="end">I-70</text><text x="470" y="24">I-71</text><text x="490" y="252">I-670</text><text x="314" y="160" text-anchor="end">SR-315</text><text x="64" y="40">SCIOTO</text><text x="364" y="30">OLENTANGY</text></g>
<g class="rl-map__routes" fill="none" stroke="#1F3FBF" stroke-width="1.25" stroke-opacity=".5">
<?php foreach ( $places as $pl ) : ?>
<path class="rl-map__route" data-place="<?php echo esc_attr( $pl[0] ); ?>" d="M<?php echo $shop[0]; ?> <?php echo $shop[1]; ?>L<?php echo $pl[2]; ?> <?php echo $pl[3]; ?>" pathLength="1"/>
<?php endforeach; ?>
</g>
<rect x="326" y="298" width="8" height="8" fill="#121417" transform="rotate(45 330 302)"/>
<text class="rl-map__minor" x="342" y="318" text-anchor="start" font-family="IBM Plex Mono, monospace" font-size="10" letter-spacing=".06em" fill="#121417" <?php echo $halo; ?> stroke-width="4">DOWNTOWN</text>
<?php foreach ( $places as $pl ) :
	$big = 'big' === $pl[8]; $on = $active === $pl[0];
	if ( $on && $big ) { $pl[4] += 'end' === $pl[6] ? -12 : 12; } ?>
<g class="rl-map__place<?php echo $big ? '' : ' rl-map__place--small'; ?><?php echo $on ? ' is-on' : ''; ?>" data-place="<?php echo esc_attr( $pl[0] ); ?>">
<?php if ( ! empty( $pl[9] ) ) : ?><path d="M<?php echo $pl[9][0]; ?> <?php echo $pl[9][1]; ?>L<?php echo $pl[9][2]; ?> <?php echo $pl[9][3]; ?>" stroke="#121417" stroke-width="1" fill="none"/><?php endif; ?>
<?php if ( $on ) : ?><circle cx="<?php echo $pl[2]; ?>" cy="<?php echo $pl[3]; ?>" r="16" fill="#FFC82E" fill-opacity=".45" stroke="#121417" stroke-width="1.5"/><?php endif; ?>
<circle cx="<?php echo $pl[2]; ?>" cy="<?php echo $pl[3]; ?>" r="<?php echo $big ? 7 : 5; ?>" fill="<?php echo $on ? '#121417' : '#1F3FBF'; ?>" stroke="#F7F5F0" stroke-width="2.5"/>
<?php if ( $big ) : ?>
<text x="<?php echo $pl[4]; ?>" y="<?php echo $pl[5]; ?>" text-anchor="<?php echo $pl[6]; ?>" font-family="Big Shoulders Display, sans-serif" font-weight="800" font-size="23" fill="#121417" letter-spacing=".02em" <?php echo $halo; ?> stroke-width="6"><?php echo strtoupper( $pl[1] ); ?></text>
<text class="rl-map__eta" x="<?php echo $pl[4]; ?>" y="<?php echo $pl[5] + 17; ?>" text-anchor="<?php echo $pl[6]; ?>" <?php echo $mono; ?> font-size="14" fill="#1F3FBF" <?php echo $halo; ?> stroke-width="5"><?php echo (int) $pl[7]; ?> min</text>
<?php else : ?>
<text class="rl-map__small" x="<?php echo $pl[4]; ?>" y="<?php echo $pl[5]; ?>" text-anchor="<?php echo $pl[6]; ?>" font-family="IBM Plex Sans Condensed, sans-serif" font-weight="600" font-size="14" fill="#121417" <?php echo $halo; ?> stroke-width="5"><?php echo esc_html( $pl[1] ); ?> <tspan <?php echo $mono; ?> font-size="12" fill="#1F3FBF"><?php echo (int) $pl[7]; ?> min</tspan></text>
<?php endif; ?>
</g>
<?php endforeach; ?>
<g class="rl-map__shop"><rect x="<?php echo $shop[0] - 8; ?>" y="<?php echo $shop[1] - 8; ?>" width="16" height="16" fill="#FFC82E" stroke="#121417" stroke-width="2.5"/></g>
<g class="rl-map__legend"><rect x="16" y="494" width="12" height="12" fill="#FFC82E" stroke="#121417" stroke-width="2"/><text x="36" y="504" <?php echo $mono; ?> font-size="11" letter-spacing=".04em" fill="#121417">SHOP · 3456 FISHINGER RD, UPPER ARLINGTON</text></g>
</svg>
	<?php
	return ob_get_clean();
}
