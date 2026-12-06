<?php
/**
 * Small drawn "evidence" figures for the service pages: what the plumber actually sees.
 * 400x300, ink line work, cobalt for water, mono labels. Decorative detail, described in the caption.
 */
function ridgeline_evidence( $type ) {
	$m = 'font-family="IBM Plex Mono, monospace" font-size="11" letter-spacing=".06em"';
	$i = '#121417'; $c = '#1F3FBF'; $p = '#F7F5F0'; $s = '#5A5F66'; $y = '#FFC82E';
	switch ( $type ) {
		case 'camera': // a sewer-camera frame: fisheye pipe interior, a root mass at a joint, the overlay
			$svg = '<rect width="400" height="300" fill="' . $i . '"/>'
				. '<circle cx="200" cy="150" r="128" fill="#2A2620"/>'
				. '<circle cx="200" cy="150" r="96" fill="none" stroke="#6B5A44" stroke-width="2"/>'
				. '<circle cx="200" cy="150" r="62" fill="none" stroke="#7D6A50" stroke-width="2"/>'
				. '<circle cx="200" cy="150" r="30" fill="#0E0D0B" stroke="#8A7558" stroke-width="2"/>'
				. '<path d="M200 22v32M200 246v32M72 150h32M296 150h32" stroke="#4A4035" stroke-width="2"/>'
				. '<path d="M128 96c18 10 30 30 44 36M140 80c12 22 16 40 34 54M118 120c22 2 40 10 56 22M160 72c4 24 4 44 18 64M176 132c-6 12-18 18-30 20" stroke="#C9B48A" stroke-width="2.4" fill="none" stroke-linecap="round"/>'
				. '<path d="M150 210c30 8 70 8 100 0" stroke="' . $c . '" stroke-width="3" fill="none" opacity=".7"/>'
				. '<g ' . $m . ' fill="#E9E6DF"><text x="16" y="24">DIST 042.6 FT</text><text x="384" y="24" text-anchor="end">● REC</text><text x="16" y="286">6" CLAY · ROOTS AT JOINT</text><text x="384" y="286" text-anchor="end">RIDGELINE CAM 2</text></g>'
				. '<path d="M14 36h372" stroke="#E9E6DF" stroke-opacity=".25"/>';
			break;
		case 'anode': // a new anode rod beside a spent one
			$svg = '<rect width="400" height="300" fill="' . $p . '"/>'
				. '<g fill="none" stroke="' . $i . '" stroke-width="2"><rect x="92" y="40" width="26" height="18"/><path d="M98 58v200M112 58v200M98 258h14"/><rect x="262" y="40" width="26" height="18"/><path d="M275 58v14"/></g>'
				. '<path d="M268 72c4 20-4 30 2 50s-6 26 0 44 6 30-2 48 4 26 0 40" stroke="' . $i . '" stroke-width="3" fill="none"/>'
				. '<path d="M282 72c-4 22 6 32 0 52s4 26 0 42-6 30 0 50-4 24 0 36" stroke="' . $i . '" stroke-width="3" fill="none"/>'
				. '<path d="M275 236v26" stroke="' . $i . '" stroke-width="2" stroke-dasharray="3 4"/>'
				. '<g ' . $m . ' fill="' . $s . '"><text x="105" y="286" text-anchor="middle">NEW 3/4" MAGNESIUM</text><text x="275" y="286" text-anchor="middle">9 YEARS, HARD WATER</text><text x="300" y="150">CORE</text><text x="300" y="166">SHOWING</text></g>'
				. '<path d="M296 156h-10" stroke="' . $c . '" stroke-width="2"/>';
			break;
		case 'acoustic': // a listening-tool readout: the leak shows as a spike
			$pts = array();
			for ( $x = 30; $x <= 370; $x += 6 ) {
				$d   = abs( $x - 238 );
				$amp = 6 + 4 * sin( $x * .7 ) + ( $d < 40 ? ( 40 - $d ) * 2.1 : 0 );
				$pts[] = $x . ',' . round( 190 - $amp * ( ( $x / 6 ) % 2 ? 1 : -.6 ), 1 );
			}
			$svg = '<rect width="400" height="300" fill="' . $p . '"/>'
				. '<rect x="20" y="40" width="360" height="200" fill="#fff" stroke="' . $i . '" stroke-width="2"/>'
				. '<path d="M30 190H370" stroke="' . $s . '" stroke-opacity=".35"/>'
				. '<polyline points="' . implode( ' ', $pts ) . '" fill="none" stroke="' . $c . '" stroke-width="2"/>'
				. '<path d="M238 60v168" stroke="' . $y . '" stroke-width="10" opacity=".55"/>'
				. '<path d="M238 60v168" stroke="' . $i . '" stroke-width="1.5" stroke-dasharray="4 4"/>'
				. '<g ' . $m . ' fill="' . $s . '"><text x="30" y="62">GAIN 7 · 400–900 HZ</text><text x="40" y="96" fill="' . $i . '">LOUDEST: 31 IN. FROM</text><text x="40" y="112" fill="' . $i . '">THE KITCHEN WALL</text><text x="30" y="270">ONE 6×6 IN. OPENING, NOT THE WHOLE FLOOR</text></g>';
			break;
		case 'flapper': // a toilet tank in section: the worn flapper lets water seep
			$svg = '<rect width="400" height="300" fill="' . $p . '"/>'
				. '<path d="M70 40h260v200a12 12 0 0 1-12 12H82a12 12 0 0 1-12-12z" fill="#fff" stroke="' . $i . '" stroke-width="2.5"/>'
				. '<path d="M72 92H328" stroke="' . $c . '" stroke-width="1.5" stroke-dasharray="5 4"/>'
				. '<rect x="74" y="94" width="252" height="146" fill="' . $c . '" opacity=".08"/>'
				. '<path d="M270 252V120h18v132" fill="none" stroke="' . $i . '" stroke-width="2"/><path d="M279 120V64" stroke="' . $i . '" stroke-width="2"/><circle cx="279" cy="58" r="9" fill="none" stroke="' . $i . '" stroke-width="2"/>'
				. '<path d="M150 252v-58h28v58" fill="none" stroke="' . $i . '" stroke-width="2"/>'
				. '<path d="M140 194q24-14 48 0" fill="none" stroke="' . $i . '" stroke-width="4"/>'
				. '<path d="M156 200c2 10-2 18 0 30M170 200c-2 10 2 18 0 30" stroke="' . $c . '" stroke-width="2" fill="none"/>'
				. '<g ' . $m . ' fill="' . $s . '"><text x="84" y="84">WATER LINE</text><text x="198" y="168">WARPED</text><text x="198" y="184">FLAPPER</text><text x="258" y="140" text-anchor="end">FILL VALVE</text><text x="84" y="282">SEEPS ~200 GAL A DAY. $135 REBUILD.</text></g>';
			break;
		case 'trap': // a P-trap in section, half closed with grease
			$svg = '<rect width="400" height="300" fill="' . $p . '"/>'
				. '<path d="M120 30v130a60 60 0 0 0 120 0v-30h120" fill="none" stroke="' . $i . '" stroke-width="44" stroke-linejoin="round"/>'
				. '<path d="M120 30v130a60 60 0 0 0 120 0v-30h120" fill="none" stroke="#fff" stroke-width="38" stroke-linejoin="round"/>'
				. '<path d="M104 120v40a76 76 0 0 0 46 70" fill="none" stroke="#C9B48A" stroke-width="12" stroke-linecap="round"/>'
				. '<path d="M256 150v-22h104" fill="none" stroke="#C9B48A" stroke-width="10"/>'
				. '<path d="M128 150v10a52 52 0 0 0 104 0v-16" fill="none" stroke="' . $c . '" stroke-width="6" opacity=".5"/>'
				. '<g ' . $m . ' fill="' . $s . '"><text x="160" y="44">SINK TAILPIECE</text><text x="262" y="92">ARM TO THE STACK</text><text x="20" y="282">GREASE + COFFEE GROUNDS: OPENING DOWN TO ~40%</text></g>';
			break;
		case 'shutoff': // the main shut-off by the meter, with the direction to turn
		default:
			$svg = '<rect width="400" height="300" fill="' . $p . '"/>'
				. '<rect x="0" y="0" width="56" height="300" fill="#EEEBE4"/><path d="M56 0v300" stroke="' . $i . '" stroke-width="2"/>'
				. '<path d="M56 190H380" stroke="' . $c . '" stroke-width="12"/>'
				. '<rect x="250" y="168" width="70" height="44" rx="4" fill="#fff" stroke="' . $i . '" stroke-width="2.5"/><circle cx="285" cy="190" r="12" fill="none" stroke="' . $i . '" stroke-width="2"/>'
				. '<rect x="120" y="178" width="40" height="24" fill="#fff" stroke="' . $i . '" stroke-width="2.5"/><path d="M140 178v-40" stroke="' . $i . '" stroke-width="3"/>'
				. '<ellipse cx="140" cy="132" rx="34" ry="9" fill="' . $y . '" stroke="' . $i . '" stroke-width="2.5"/>'
				. '<path d="M104 104a40 22 0 0 1 72 0" fill="none" stroke="' . $i . '" stroke-width="2"/><path d="M176 104l-10-2 6-8" fill="none" stroke="' . $i . '" stroke-width="2"/>'
				. '<g ' . $m . ' fill="' . $s . '"><text x="100" y="88" fill="' . $i . '">CLOCKWISE TO STOP</text><text x="120" y="232">MAIN SHUT-OFF</text><text x="252" y="232">METER</text><text x="66" y="24">FOUNDATION WALL</text><text x="72" y="282">LEVER HANDLE: ONE QUARTER TURN.</text></g>';
			break;
	}
	return '<svg class="rl-evi" viewBox="0 0 400 300" role="img" aria-hidden="true" focusable="false">' . $svg . '</svg>';
}
