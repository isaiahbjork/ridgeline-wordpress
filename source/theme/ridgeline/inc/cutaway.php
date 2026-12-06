<?php
/**
 * "From the street to your faucet": a drawn cutaway of an old Columbus foursquare,
 * every run of pipe a Ridgeline plumber works on, from the city main to the upstairs tub.
 * Each system is a <g data-sys="..."> so the services list beside it can light it up.
 * Cold supply cobalt, hot supply brick red, drain/waste ink, the clay lateral terracotta.
 */
function ridgeline_cutaway( $id = 'rl-cut', $mode = 'pins' ) {
	$mono = 'font-family="IBM Plex Mono, monospace" font-size="11" letter-spacing=".08em"';
	ob_start();
	?>
<svg class="rl-cut<?php echo 'checkup' === $mode ? ' rl-cut--checkup' : ''; ?>" viewBox="0 0 1200 760" role="img" aria-labelledby="<?php echo $id; ?>-t <?php echo $id; ?>-d"><title id="<?php echo $id; ?>-t">Cutaway of an old Columbus house and its plumbing</title><desc id="<?php echo $id; ?>-d">A two-storey brick house drawn in section. Water comes from the city main under the street, through the curb stop and the main shut-off in the basement, to the water heater, the kitchen sink and the upstairs bathroom. Waste runs down the cast-iron stack, under the basement floor and out through a clay sewer lateral, where tree roots get into the joints, to the city sewer.</desc>
<defs>
<pattern id="<?php echo $id; ?>-soil" width="14" height="14" patternUnits="userSpaceOnUse"><circle cx="3" cy="4" r="1" fill="#121417" opacity=".13"/><circle cx="10" cy="11" r=".9" fill="#121417" opacity=".1"/></pattern>
<pattern id="<?php echo $id; ?>-brick" width="24" height="12" patternUnits="userSpaceOnUse"><path d="M0 .5h24M0 6.5h24M6 .5v6M18 6.5v6" stroke="#121417" stroke-opacity=".09" fill="none"/></pattern>
</defs>

<!-- ground, street, soil -->
<g class="rl-cut__ground">
<rect x="0" y="470" width="1200" height="290" fill="url(#<?php echo $id; ?>-soil)"/>
<path d="M0 470H960" stroke="#121417" stroke-width="2"/>
<path d="M960 470v8H1200" stroke="#121417" stroke-width="2" fill="none"/>
<rect x="960" y="478" width="240" height="10" fill="#121417" opacity=".82"/>
<path d="M1000 483h28M1060 483h28M1120 483h28" stroke="#F7F5F0" stroke-width="2"/>
<path d="M900 470v-3h60" stroke="#121417" stroke-width="1.5" fill="none" opacity=".5"/>
</g>

<!-- house shell -->
<g class="rl-cut__house" fill="none" stroke="#121417">
<rect x="100" y="150" width="600" height="300" fill="url(#<?php echo $id; ?>-brick)" stroke="none"/>
<rect x="118" y="164" width="564" height="130" fill="#F7F5F0" stroke="none"/>
<rect x="118" y="312" width="564" height="132" fill="#F7F5F0" stroke="none"/>
<path d="M80 152 440 36 800 152" stroke-width="2.5" stroke-linejoin="round"/>
<path d="M100 150V450M700 150V450" stroke-width="2.5"/>
<path d="M100 300H700" stroke-width="5" stroke="#121417"/>
<path d="M100 452H700" stroke-width="5"/>
<path d="M100 150H700" stroke-width="1.5"/>
<path d="M92 452V622H708V452" stroke-width="2.5" fill="#EEEBE4"/>
<path d="M92 622H708" stroke-width="5"/>
<path d="M104 470V610H696V470" stroke-width="1" stroke-dasharray="2 5" opacity=".35"/>
<!-- basement window, stairs -->
<rect x="150" y="458" width="60" height="22" stroke-width="1.5" fill="#F7F5F0"/>
<path d="M296 452 L392 610 M300 452h18v20h16v20h16v20h16v20h16v20h16v20h16v18" stroke-width="1.5" opacity=".5"/>
<!-- windows -->
<rect x="540" y="188" width="56" height="78" stroke-width="1.5"/><path d="M568 188v78M540 227h56" stroke-width="1"/>
<rect x="150" y="340" width="56" height="78" stroke-width="1.5"/><path d="M178 340v78M150 379h56" stroke-width="1"/>
<!-- porch -->
<path d="M700 316H800M700 452H800V470M796 316V452M760 316V452" stroke-width="2"/>
<path d="M800 452l14 0 0 9 14 0 0 9" stroke-width="1.5"/>
<path d="M690 318 806 300" stroke-width="2.5"/>
<!-- rooms: kitchen counter, bathroom -->
<path d="M556 380H690M690 380V450M556 380V450" stroke-width="1.5"/><path d="M590 380v18h40v-18" stroke-width="1.5" fill="#fff"/><path d="M604 380v-26h14v6" stroke-width="2"/><path d="M556 418H690" stroke-width="1" opacity=".35"/>
<path d="M140 252h150a6 6 0 0 1 6 6v36H140z" stroke-width="1.5" fill="#fff"/>
<path d="M404 254h52v10a8 8 0 0 1-8 8h-36a8 8 0 0 1-8-8z M422 272h16l-3 26h-10z" stroke-width="1.5" fill="#fff"/><path d="M430 254v-12h8" stroke-width="2"/>
<path d="M352 232h18v44h-18z M332 272h38v6a16 16 0 0 1-16 16h-8l-2 4h-10l2-8a14 14 0 0 1-4-10z" stroke-width="1.5" fill="#fff"/><path d="M328 272h44" stroke-width="2.5"/>
<!-- tree -->
<path d="M852 470V360" stroke-width="3"/>
<path d="M852 410c-30 6-62-10-64-40-14-8-14-34 2-44-4-26 18-44 38-38 10-20 40-20 50 0 22-6 42 14 36 38 16 10 14 36-2 44-2 30-34 46-60 40z" stroke-width="1.5" fill="#F7F5F0"/><path d="M852 420l-22-34M852 400l26-40M852 380l-8-30" stroke-width="1.5"/>
</g>

<!-- supply: cold -->
<g class="rl-cut__sys" data-sys="shutoff">
<path class="rl-cut__run" d="M1074 560H938M922 560H708" stroke="#1F3FBF" stroke-width="5" fill="none"/>
<path d="M930 552V470" stroke="#1F3FBF" stroke-width="2"/><rect x="922" y="551" width="16" height="18" fill="#1F3FBF"/>
<path class="rl-cut__run" d="M708 560H672M652 560H612V478H180" stroke="#1F3FBF" stroke-width="5" fill="none"/>
<rect x="672" y="548" width="20" height="24" fill="#F7F5F0" stroke="#1F3FBF" stroke-width="2.5"/>
<circle cx="642" cy="560" r="9" fill="#F7F5F0" stroke="#121417" stroke-width="2.5"/><path d="M642 551v-14M632 537h20" stroke="#121417" stroke-width="2.5"/>
<circle cx="1090" cy="560" r="16" fill="#F7F5F0" stroke="#1F3FBF" stroke-width="5"/>
</g>
<g class="rl-cut__sys" data-sys="fixtures">
<path class="rl-cut__run" d="M624 478V404H612M240 478V284H286V268M240 284H362V276M362 284H424V282" stroke="#1F3FBF" stroke-width="3.5" fill="none"/>
</g>

<!-- supply: hot -->
<g class="rl-cut__sys" data-sys="heater">
<rect x="512" y="502" width="64" height="106" rx="10" fill="#fff" stroke="#121417" stroke-width="2.5"/>
<path d="M512 520h64" stroke="#121417" stroke-width="1.5"/>
<path d="M534 566c0-8 10-10 10-20 0 10 10 12 10 20a10 10 0 0 1-20 0z" fill="none" stroke="#C2412D" stroke-width="2"/>
<path class="rl-cut__run" d="M560 502V488H660V404H620M260 488H560M260 488V292H296V270M296 292H436V282" stroke="#C2412D" stroke-width="3.5" fill="none"/>
<path d="M528 502V478" stroke="#1F3FBF" stroke-width="3.5"/>
</g>

<!-- drain, waste, vent -->
<g class="rl-cut__sys" data-sys="drains">
<path class="rl-cut__run" d="M470 22V604" stroke="#121417" stroke-width="9" fill="none"/>
<path d="M462 22h16" stroke="#121417" stroke-width="3"/>
<path class="rl-cut__run" d="M610 398V410a10 10 0 0 0 20 0V404M630 410V422H470" stroke="#121417" stroke-width="5" fill="none"/>
<path class="rl-cut__run" d="M352 296V312H470M290 300V312H352M430 298V312" stroke="#121417" stroke-width="5" fill="none"/>
<path d="M386 614h28" stroke="#121417" stroke-width="4"/><path class="rl-cut__run" d="M400 616V636" stroke="#121417" stroke-width="5"/>
<path class="rl-cut__run" d="M470 604V636H704" stroke="#121417" stroke-width="9" fill="none"/>
<rect x="476" y="580" width="10" height="16" fill="#121417"/>
</g>
<g class="rl-cut__sys" data-sys="sewer">
<path class="rl-cut__run rl-cut__clay" d="M704 636 1094 676" stroke="#B4683A" stroke-width="9" fill="none"/>
<path d="M790 638v12M870 646v12M950 654v12M1030 662v12" stroke="#F7F5F0" stroke-width="2.5"/>
<path d="M852 470c-2 40 6 90 16 160M852 470c-12 40-40 70-44 120M852 470c14 30 40 60 52 110M868 630c4 8 2 18-6 24M868 630c10 2 16 10 14 20" stroke="#121417" stroke-width="1.5" fill="none" opacity=".75"/>
<circle cx="1120" cy="680" r="28" fill="#F7F5F0" stroke="#B4683A" stroke-width="7"/>
</g>

<!-- the leak -->
<g class="rl-cut__sys" data-sys="leaks">
<path d="M196 300c8 12 30 14 46 8 10 10 26 8 30 -2" fill="#1F3FBF" fill-opacity=".14" stroke="none"/>
<path d="M236 316c-3 5-5 8-5 11a5 5 0 0 0 10 0c0-3-2-6-5-11zM226 340c-2 4-3 6-3 8a3 3 0 0 0 6 0c0-2-1-4-3-8z" fill="#1F3FBF"/>
<circle cx="240" cy="294" r="9" fill="none" stroke="#1F3FBF" stroke-width="2" stroke-dasharray="3 3"/>
</g>

<!-- labels -->
<g class="rl-cut__labels" <?php echo $mono; ?> fill="#5A5F66">
<text x="1200" y="530" text-anchor="end">CITY WATER MAIN</text>
<text x="1200" y="730" text-anchor="end">CITY SEWER</text>
<text x="930" y="462" text-anchor="middle">CURB STOP</text>
<text x="878" y="700" text-anchor="middle" transform="rotate(5.9 878 700)">CLAY LATERAL, 1926</text>
<text x="484" y="140">CAST-IRON STACK</text>
<text x="642" y="604" text-anchor="middle">MAIN SHUT-OFF</text>
</g>

<?php if ( 'checkup' === $mode ) : ?>
<!-- the yearly check-up: everything the plan inspects -->
<line class="rl-cut__scan" x1="0" y1="0" x2="0" y2="760" stroke="#1F3FBF" stroke-width="2" stroke-dasharray="2 6"/>
<g class="rl-cut__checks" font-family="IBM Plex Mono, monospace" font-size="17" letter-spacing=".02em" fill="#121417">
<?php
	$checks = array(
		array( 642, 560, 'SHUT-OFF', 'start', 14, 28 ),
		array( 682, 548, '62 PSI', 'start', 20, -10 ),
		array( 576, 530, 'T&P VALVE', 'start', 16, -26 ),
		array( 544, 600, 'FLUSHED', 'start', 22, 16 ),
		array( 512, 512, 'ANODE', 'end', -16, -2 ),
		array( 400, 614, 'FLOOR DRAIN', 'end', -16, 28 ),
		array( 470, 560, 'CLEANOUT', 'end', -16, 0 ),
		array( 880, 652, 'MAIN LINE ON CAMERA', 'start', 14, -28 ),
		array( 612, 404, 'TRAP', 'end', -14, -14 ),
		array( 240, 400, 'SUPPLY LINES', 'start', 16, 0 ),
		array( 360, 262, 'TOILET', 'end', -16, -20 ),
		array( 430, 262, 'FAUCET', 'start', 14, -20 ),
	);
	// Visit order for the check-up animation: in from the street, down to the basement, then upstairs.
	$order = array( 0, 1, 3, 2, 4, 6, 5, 7, 8, 9, 10, 11 );
	foreach ( $checks as $k => $c ) {
		printf( '<g class="rl-cut__check" style="--i:%9$d"><circle cx="%1$d" cy="%2$d" r="10" fill="#1F3FBF" stroke="#F7F5F0" stroke-width="2.5"/><path d="M%3$s %4$sl3.5 3.5 6-7" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><text x="%5$d" y="%6$d" text-anchor="%7$s" dy=".35em" stroke="#F7F5F0" stroke-width="4" paint-order="stroke" stroke-linejoin="round">%8$s</text></g>',
			$c[0], $c[1], $c[0] - 5, $c[1] + .5, $c[0] + $c[4], $c[1] + $c[5], $c[3], esc_html( $c[2] ), $order[ $k ] );
	}
?>
</g>
<?php else : ?>
<!-- hotspots -->
<g class="rl-cut__pins" font-family="Big Shoulders Display, sans-serif" font-weight="800" font-size="17" text-anchor="middle">
<?php
	$pins = array(
		array( 'drains', 1, 652, 352 ),
		array( 'heater', 2, 544, 470 ),
		array( 'sewer', 3, 870, 610 ),
		array( 'leaks', 5, 196, 340 ),
		array( 'fixtures', 4, 392, 214 ),
		array( 'shutoff', 6, 642, 512 ),
	);
	foreach ( $pins as $p ) {
		printf( '<g class="rl-cut__pin" data-pin="%1$s"><ellipse class="rl-cut__hit" cx="%3$d" cy="%4$d" rx="50" ry="50" fill="transparent"/><circle cx="%3$d" cy="%4$d" r="16"/><text x="%3$d" y="%4$d" dy=".36em">%2$d</text></g>', $p[0], $p[1], $p[2], $p[3] );
	}
?>
</g>
<?php endif; ?>

</svg>
	<?php
	return ob_get_clean();
}
