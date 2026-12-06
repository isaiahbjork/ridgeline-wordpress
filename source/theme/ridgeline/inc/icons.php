<?php
/**
 * Line icons drawn for Ridgeline (24px grid, 1.6 stroke, currentColor).
 */
function ridgeline_icon( $name, $class = 'rl-icon' ) {
	$paths = array(
		'drain'    => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="2"/><path d="M12 3.5v6.5M12 14v6.5M3.5 12H10M14 12h6.5"/>',
		'heater'   => '<rect x="6" y="2.75" width="12" height="18.5" rx="3"/><path d="M6 7.5h12"/><path d="M12 17.75c1.4 0 2.3-.95 2.3-2.2 0-1.5-1.4-2.3-2.3-3.8-.9 1.5-2.3 2.3-2.3 3.8 0 1.25.9 2.2 2.3 2.2z"/><path d="M9 21.25v1M15 21.25v1"/>',
		'sewer'    => '<path d="M3 5.5h7a3 3 0 0 1 3 3V15a3 3 0 0 0 3 3h5"/><path d="M3 9h5.5a1 1 0 0 1 1 1v5.5a6 6 0 0 0 6 6H21"/><circle cx="18.5" cy="6" r="2.25"/><path d="M18.5 8.25v2.25"/>',
		'leak'     => '<path d="M2.5 7h19"/><path d="M2.5 11h19"/><path d="M10 7v4M14 7v4"/><path d="M12 14.25c-1 1.6-2 2.6-2 3.9a2 2 0 0 0 4 0c0-1.3-1-2.3-2-3.9z"/>',
		'faucet'   => '<path d="M4 9.5h7.5a4.5 4.5 0 0 1 4.5 4.5v1.25"/><path d="M4 6.5v6"/><path d="M8.5 9.5V6.25M6.25 4.75h4.5"/><path d="M16 18.5c-.8 1.1-1.25 1.8-1.25 2.4a1.25 1.25 0 0 0 2.5 0c0-.6-.45-1.3-1.25-2.4z"/>',
		'clock'    => '<circle cx="12" cy="12" r="8.75"/><path d="M12 7.25V12l3.25 2"/><path d="M19.5 3.5l1.25 1.25M4.5 3.5 3.25 4.75"/>',
		'shield'   => '<path d="M12 2.75 4.5 5.5v6c0 4.6 3.1 8.4 7.5 9.75 4.4-1.35 7.5-5.15 7.5-9.75v-6z"/><path d="m8.75 12 2.25 2.25 4.25-4.5"/>',
		'tag'      => '<path d="M3 12.6V4.25A1.25 1.25 0 0 1 4.25 3h8.35a1.25 1.25 0 0 1 .88.37l7.15 7.15a1.25 1.25 0 0 1 0 1.77l-8.32 8.32a1.25 1.25 0 0 1-1.77 0L3.37 13.48A1.25 1.25 0 0 1 3 12.6z"/><circle cx="8" cy="8" r="1.5"/>',
		'truck'    => '<path d="M2.75 6.25h11v9.5h-11z"/><path d="M13.75 9.5h3.75l3.75 3.5v2.75h-7.5"/><circle cx="7" cy="17.5" r="1.75"/><circle cx="17.25" cy="17.5" r="1.75"/>',
		'phone'    => '<path d="M5.25 3.25h3.5l1.5 4.25-2.25 1.5a11 11 0 0 0 5 5l1.5-2.25 4.25 1.5v3.5a2 2 0 0 1-2 2A15.25 15.25 0 0 1 3.25 5.25a2 2 0 0 1 2-2z"/>',
		'calendar' => '<rect x="3.25" y="4.75" width="17.5" height="16" rx="2.5"/><path d="M3.25 9.5h17.5M8 2.75v4M16 2.75v4"/><path d="m9 15 2 2 4-4"/>',
		'pin'      => '<path d="M12 21.25s-6.75-6-6.75-11.25a6.75 6.75 0 0 1 13.5 0c0 5.25-6.75 11.25-6.75 11.25z"/><circle cx="12" cy="10" r="2.5"/>',
		'star'     => '<path d="m12 3 2.7 5.6 6.1.8-4.5 4.2 1.1 6.1L12 16.8l-5.4 2.9 1.1-6.1-4.5-4.2 6.1-.8z"/>',
		'chat'     => '<path d="M4 5.25h16v10.5H10.5L6 19.5v-3.75H4z"/><path d="M8 9.5h8M8 12.5h5"/>',
		'arrow'    => '<path d="M4.5 12h15M13.5 6l6 6-6 6"/>',
		'home'     => '<path d="M3.5 11 12 4l8.5 7"/><path d="M5.75 9.5v10.75h12.5V9.5"/><path d="M10 20.25v-5.5h4v5.5"/>',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/** The Ridgeline mark: a ridge line drawn as one run of pipe, with the joints shown. */
function ridgeline_logo_mark() {
	return '<svg class="rl-mark" viewBox="0 0 40 26" width="40" height="26" aria-hidden="true" focusable="false"><path d="M2 23h7l8-15 6 9 5-7 10 13" fill="none" stroke="currentColor" stroke-width="3.4" stroke-linejoin="miter" stroke-linecap="square"/><g fill="var(--rl-mark-joint, #FFC82E)"><rect x="15.2" y="5.6" width="4" height="4"/><rect x="26.2" y="7.8" width="4" height="4"/></g></svg>';
}
