<?php
/** Round 3: the booking form as a two-step scheduler (step 2 is revealed by JS; without JS it is one long form). */
$cf7  = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => 'Book a visit', 'numberposts' => 1 ) );
$form = WPCF7_ContactForm::get_instance( $cf7[0]->ID );
$form->set_properties( array(
	'form' => '<div class="rl-fstep" data-step="1"><p class="rl-fstep__n"><span>Step 1 of 2</span> What and when</p>
<fieldset class="rl-svcpick"><legend>What needs fixing?</legend>
[radio service use_label_element default:1 "Drain cleaning" "Water heater" "Sewer line" "Leak" "Fixture install or repair" "Something else"]</fieldset>
<p class="rl-priceline" data-rl-priceline aria-live="polite"></p>
<div class="rl-field"><label for="rl-details">Tell us a little more <span class="rl-opt">(optional)</span></label>[textarea details id:rl-details x3 placeholder "e.g. Kitchen sink drains slowly and gurgles when the dishwasher runs."]</div>
<fieldset class="rl-daypick"><legend>Which day?</legend><div class="rl-days" data-rl-days role="group" aria-label="Day"></div>[hidden day id:rl-day]</fieldset>
<fieldset class="rl-winpick"><legend>What time?</legend>
[radio window use_label_element default:1 "First available" "8–10 am" "10–12" "12–2 pm" "2–4 pm" "4–6 pm"]</fieldset>
<div class="rl-fstep__go"><button type="button" class="rl-btn rl-btn--lg" data-rl-step="2">Next: where and who</button></div></div>
<div class="rl-fstep" data-step="2"><p class="rl-fstep__n"><span>Step 2 of 2</span> Where and who</p>
<div class="rl-grid2">
<div class="rl-field"><label for="rl-name">Your name</label>[text* your-name id:rl-name autocomplete:name]</div>
<div class="rl-field"><label for="rl-phone">Mobile number</label>[tel* your-phone id:rl-phone autocomplete:tel]<small>We text to confirm your window. By requesting, you agree to texts about this visit. Msg &amp; data rates may apply; reply STOP to opt out.</small></div>
<div class="rl-field"><label for="rl-zip">ZIP code</label>[text* your-zip id:rl-zip minlength:5 maxlength:5 autocomplete:postal-code inputmode:numeric]<small class="rl-zipcheck" data-rl-zipcheck aria-live="polite">We serve Columbus and the towns around the outer belt.</small></div>
<div class="rl-field"><label for="rl-email">Email <span class="rl-opt">(optional)</span></label>[email your-email id:rl-email autocomplete:email]</div>
</div>
<div class="rl-form__foot">[submit class:rl-btn class:rl-btn--lg "Request my visit"]<p class="rl-small">$89 diagnostic, waived with repair. We confirm by text within 15 minutes in office hours. See our <a href="' . home_url( '/privacy/' ) . '">privacy notice</a>. <button type="button" class="rl-back" data-rl-step="1">Back to step 1</button></p></div></div>',
	'mail' => array_merge( $form->prop( 'mail' ), array( 'body' => "Service: [service]\nDay: [day]\nWindow: [window]\nName: [your-name]\nPhone: [your-phone]\nEmail: [your-email]\nZIP: [your-zip]\n\n[details]" ) ),
) );
$form->save();
WP_CLI::log( 'CF7 form ' . $form->id() . ' updated' );
