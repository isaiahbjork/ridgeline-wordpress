/* Ridgeline: small progressive enhancements. The site works without this file. */
(function () {
	var d = document;

	// Header height for the mobile menu panel.
	var head = d.querySelector('.rl-site-header'), strip = d.querySelector('.rl-strip');
	function setH() { if (head) d.documentElement.style.setProperty('--rl-header-h', head.getBoundingClientRect().bottom + 'px'); }
	setH(); addEventListener('resize', setH, { passive: true });

	// Mobile menu: close on link or Escape.
	var menu = d.querySelector('.rl-menu');
	// Page lock while the menu (or any full-screen layer) is open: works on iOS, restores the scroll position.
	var lockY = 0, locks = 0;
	function lock(on) {
		var b = d.body, h = d.documentElement;
		if (on) {
			if (locks++) return;
			lockY = scrollY; h.style.overflow = 'hidden'; b.style.position = 'fixed'; b.style.top = -lockY + 'px'; b.style.left = b.style.right = '0';
			if (head) { var sh = strip ? strip.offsetHeight : 0; head.style.position = 'fixed'; head.style.left = head.style.right = '0'; head.style.top = -Math.min(lockY, sh) + 'px'; setH(); }
		} else {
			if (!locks || --locks) return;
			h.style.overflow = ''; b.style.position = b.style.top = b.style.left = b.style.right = '';
			if (head) head.style.position = head.style.top = head.style.left = head.style.right = '';
			var sb = h.style.scrollBehavior; h.style.scrollBehavior = 'auto'; scrollTo(0, lockY); h.style.scrollBehavior = sb;
		}
	}
	if (menu) {
		menu.addEventListener('toggle', function () {
			setH(); lock(menu.open);
			d.querySelectorAll('#main, .rl-site-footer, .rl-strip').forEach(function (el) { el.inert = menu.open; });
			if (!menu.open && d.activeElement === d.body) menu.querySelector('summary').focus();
		});
		menu.addEventListener('click', function (e) { if (e.target.closest('a')) menu.open = false; });
		d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && menu.open) { menu.open = false; menu.querySelector('summary').focus(); } });
	}

	// Current page in the menus.
	var here = location.pathname.replace(/index\.html$/, '');
	d.querySelectorAll('.rl-nav a, .rl-menu__panel a').forEach(function (a) {
		var p = new URL(a.href, location.href).pathname.replace(/index\.html$/, '');
		if (p !== '/' && p === here) a.setAttribute('aria-current', 'page');
	});

	// "Next open window", from the office hours (Columbus time). Shared by the strip, the hero and the chips.
	function nextWindow() {
		try {
			var parts = new Intl.DateTimeFormat('en-US', { timeZone: 'America/New_York', weekday: 'short', hour: 'numeric', hourCycle: 'h23' }).formatToParts(new Date());
			var wd = parts.find(function (p) { return p.type === 'weekday'; }).value;
			var hr = +parts.find(function (p) { return p.type === 'hour'; }).value;
			var close = wd === 'Sat' ? 14 : (wd === 'Sun' ? 0 : 18);
			var slot = Math.max(hr + 2, 8);
			if (slot % 2) slot++;
			var fmt = function (h) { return (h > 12 ? h - 12 : h) + (h >= 12 ? ' pm' : ' am'); };
			if (slot + 2 <= close) return 'today ' + fmt(slot).replace(/ (am|pm)$/, slot < 12 && slot + 2 > 12 ? ' $1' : '') + '–' + fmt(slot + 2);
			return (wd === 'Sat' ? 'Monday' : 'tomorrow') + ' 8–10 am';
		} catch (e) { return 'today'; }
	}
	var NEXT = nextWindow();
	d.querySelectorAll('[data-rl-next]').forEach(function (n) { n.textContent = NEXT; });

	// Hero: "What's going wrong?" chips answer inline with the price, time and next window.
	d.querySelectorAll('[data-rl-quick]').forEach(function (q) {
		var out = q.querySelector('.rl-quick__out'), chips = [].slice.call(q.querySelectorAll('.rl-chip'));
		var tel = 'tel:+16145550142';
		function pick(c) {
			chips.forEach(function (x) { x.setAttribute('aria-pressed', x === c ? 'true' : 'false'); });
			var urgent = c.hasAttribute('data-urgent');
			out.classList.toggle('is-urgent', urgent);
			out.innerHTML = urgent
				? '<span class="rl-quick__price">Call now</span><span class="rl-quick__meta">Shut off the main first: basement wall by the meter, clockwise. A licensed plumber answers 24/7.</span><a class="rl-quick__go rl-link" href="' + tel + '">(614) 555-0142 →</a>'
				: '<span class="rl-quick__price">' + c.dataset.price + '</span><span class="rl-quick__meta">' + c.dataset.note + ' · ' + c.dataset.time + ' · next window ' + NEXT + '</span><a class="rl-quick__go rl-link" href="' + c.dataset.book + '">Book this window →</a>';
			// Keep the answer on screen: on phones it can land under the fold or behind the Call | Ask | Book bar.
			var dock = d.querySelector('.rl-dock'), bar = dock && getComputedStyle(dock).display !== 'none' ? dock.offsetHeight : 0;
			var r = out.getBoundingClientRect(), over = r.bottom - (innerHeight - bar - 12);
			if (over > 0) scrollBy({ top: over, behavior: still ? 'auto' : 'smooth' });
		}
		chips.forEach(function (c) {
			c.setAttribute('role', 'button'); c.setAttribute('aria-pressed', 'false');
			c.addEventListener('click', function (e) { e.preventDefault(); pick(c); });
			c.addEventListener('keydown', function (e) { if (e.key === ' ') { e.preventDefault(); pick(c); } });
		});
	});

	// "Ask" in the phone bar opens the website chat.
	d.querySelectorAll('[data-rl-ask]').forEach(function (b) {
		b.addEventListener('click', function () {
			var tries = 0;
			(function go() { if (window.RidgelineChat) RidgelineChat.open(); else if (tries++ < 40) setTimeout(go, 100); })();
		});
	});

	// Year in the footer.
	d.querySelectorAll('[data-rl-year]').forEach(function (y) { y.textContent = new Date().getFullYear(); });

	var still = matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Count a price up from zero ("$1,850" keeps its format). Off for reduced motion.
	function countUp(el) {
		var txt = el.getAttribute('data-to') || el.textContent;
		el.setAttribute('data-to', txt);
		var m = txt.match(/[0-9][0-9,]*/), to = m ? parseInt(m[0].replace(/,/g, ''), 10) : 0;
		if (still || !to) { el.textContent = txt; return; }
		// Hold the final width while the digits run, so nothing beside the price moves.
		var w = el.getBoundingClientRect().width;
		if (w) { if (getComputedStyle(el).display === 'inline') el.style.display = 'inline-block'; el.style.minWidth = Math.ceil(w) + 'px'; el.style.whiteSpace = 'nowrap'; }
		var t0 = 0, dur = 450;
		var step = function (t) {
			if (!t0) t0 = t;
			var k = Math.min(1, (t - t0) / dur), v = Math.round(to * (1 - Math.pow(1 - k, 3)));
			el.textContent = txt.replace(/[0-9][0-9,]*/, v.toLocaleString('en-US'));
			if (k < 1) requestAnimationFrame(step);
		};
		requestAnimationFrame(step);
	}

	// Price finder: tabs (arrow keys), the cutaway's pins, the lit-up pipe run and the ticket.
	d.querySelectorAll('[data-rl-finder]').forEach(function (ui) {
		var tabs = [].slice.call(ui.querySelectorAll('[role="tab"]'));
		var panels = tabs.map(function (t) { return d.getElementById(t.getAttribute('aria-controls')); });
		var svg = ui.querySelector('.rl-cut');
		if (svg) {
			// A white dashed "flow" line rides on every run of pipe; CSS animates it on the active system.
			svg.querySelectorAll('.rl-cut__run').forEach(function (r) {
				var f = r.cloneNode(); f.setAttribute('class', 'rl-cut__flow');
				f.setAttribute('stroke-width', Math.max(1.4, parseFloat(r.getAttribute('stroke-width') || 4) * .34));
				r.parentNode.insertBefore(f, r.nextSibling);
			});
		}
		function light(sys) {
			if (!svg) return;
			svg.setAttribute('data-active', sys);
			svg.querySelectorAll('.rl-cut__sys').forEach(function (g) { g.classList.toggle('is-on', g.getAttribute('data-sys') === sys); });
			svg.querySelectorAll('.rl-cut__pin').forEach(function (g) { g.classList.toggle('is-on', g.getAttribute('data-pin') === sys); });
		}
		function pick(i, focus, user) {
			tabs.forEach(function (t, n) {
				var on = n === i;
				t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1;
				if (on) panels[n].removeAttribute('data-hidden'); else panels[n].setAttribute('data-hidden', '');
			});
			light(tabs[i].getAttribute('data-sys'));
			var price = panels[i].querySelector('[data-rl-count]');
			if (price && user) countUp(price);
			if (focus) tabs[i].focus();
			if (user && innerWidth < 1024) {
				var r = panels[i].getBoundingClientRect();
				if (r.top > innerHeight - 160 || r.top < 0) panels[i].scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'nearest' });
			}
		}
		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { pick(i, false, true); });
			t.addEventListener('keydown', function (e) {
				var k = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
				if (e.key === 'Home') { e.preventDefault(); pick(0, true, true); }
				else if (e.key === 'End') { e.preventDefault(); pick(tabs.length - 1, true, true); }
				else if (k) { e.preventDefault(); pick((i + k + tabs.length) % tabs.length, true, true); }
			});
		});
		if (svg) svg.addEventListener('click', function (e) {
			var pin = e.target.closest && e.target.closest('.rl-cut__pin');
			if (!pin) return;
			var i = tabs.findIndex(function (t) { return t.getAttribute('data-sys') === pin.getAttribute('data-pin'); });
			if (i > -1) pick(i, false, true);
		});
		ui.classList.add('is-ready');
		pick(0, false, false);
	});

	// "What we fix": the sticky photo follows the service you point at.
	d.querySelectorAll('[data-rl-svcs]').forEach(function (g) {
		var shots = [].slice.call(g.querySelectorAll('.rl-services__shot'));
		g.querySelectorAll('.rl-pricelist a').forEach(function (a) {
			var on = function () { shots.forEach(function (s) { s.classList.toggle('is-on', s.getAttribute('data-k') === a.getAttribute('data-k')); }); };
			a.addEventListener('mouseenter', on); a.addEventListener('focus', on);
		});
	});

	// Reviews: filter by job (All shows the six most recent).
	d.querySelectorAll('[data-rl-filter]').forEach(function (f) {
		var list = d.querySelector('[data-rl-quotes]'); if (!list) return;
		var items = [].slice.call(list.children);
		list.classList.add('is-filtering');
		f.addEventListener('click', function (e) {
			var b = e.target.closest('button'); if (!b) return;
			f.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
			var k = b.getAttribute('data-k');
			items.forEach(function (li) { li.hidden = k ? li.getAttribute('data-svc') !== k : li.hasAttribute('data-more'); });
		});
		items.forEach(function (li) { li.hidden = li.hasAttribute('data-more'); });
		// "All" shows the six most recent; one button opens the rest (and closes them again).
		var more = d.createElement('button'); more.type = 'button'; more.className = 'rl-filter__more'; more.setAttribute('aria-expanded', 'false');
		var label = function () { more.textContent = more.getAttribute('aria-expanded') === 'true' ? 'Show fewer' : 'Show all ' + items.length + ' reviews'; };
		label();
		more.addEventListener('click', function () {
			var open = more.getAttribute('aria-expanded') !== 'true';
			more.setAttribute('aria-expanded', open ? 'true' : 'false'); label();
			items.forEach(function (li) { li.hidden = open ? false : li.hasAttribute('data-more'); });
		});
		list.after(more);
		f.addEventListener('click', function (e) {
			var b = e.target.closest('button'); if (!b) return;
			var all = b.getAttribute('data-k') === '';
			more.hidden = !all; more.setAttribute('aria-expanded', 'false'); label();
		});
	});

	// Prices count up the first time they scroll into view (Pricing page, service pages).
	if ('IntersectionObserver' in window && !still) {
		var cio = new IntersectionObserver(function (es) {
			es.forEach(function (e) { if (e.isIntersecting) { countUp(e.target); cio.unobserve(e.target); } });
		}, { threshold: .6 });
		d.querySelectorAll('[data-rl-countup]').forEach(function (el) { cio.observe(el); });
	}

	// Gentle reveal for below-the-fold blocks (skipped for reduced motion).
	if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
		var els = d.querySelectorAll('.rl-head, .rl-step, .rl-rules li, .rl-bigprices li, .rl-area-row, .rl-promises__media, .rl-sp-sec, .rl-tile, .rl-crew__item, .rl-timeline li, .rl-visitlist li, .rl-rv-list > li, .rl-finder__art, .rl-doc, .rl-townlist li, .rl-near li');
		var io = new IntersectionObserver(function (es) {
			es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); } });
		}, { rootMargin: '0px 0px -8% 0px' });
		els.forEach(function (el, i) {
			if (el.getBoundingClientRect().top < innerHeight) return;
			el.classList.add('rl-reveal');
			el.style.transitionDelay = (i % 4) * 70 + 'ms';
			io.observe(el);
		});
	}

	// ZIP codes we serve: town page, name, usual minutes from the shop.
	var ZIPS = { '43221': 'upper-arlington|Upper Arlington|15', '43220': 'upper-arlington|Upper Arlington|15', '43212': 'grandview-heights|Grandview Heights|20',
		'43202': 'clintonville|Clintonville|25', '43214': 'clintonville|Clintonville|25', '43206': 'german-village|German Village|25', '43215': 'german-village|Downtown and German Village|25',
		'43209': 'bexley|Bexley|30', '43016': 'dublin|Dublin|20', '43017': 'dublin|Dublin|20', '43026': 'hilliard|Hilliard|20', '43085': 'worthington|Worthington|30',
		'43235': 'worthington|Worthington|30', '43081': 'westerville|Westerville|45', '43082': 'westerville|Westerville|45', '43123': 'grove-city|Grove City|30' };
	['43201', '43203', '43204', '43205', '43207', '43210', '43211', '43213', '43219', '43222', '43223', '43224', '43227', '43228', '43229', '43231', '43232']
		.forEach(function (z) { ZIPS[z] = '|Columbus|25'; });
	function zipInfo(z) { var t = ZIPS[z]; if (!t) return null; t = t.split('|'); return { slug: t[0], name: t[1], min: t[2] }; }

	// Maps: routes draw out from the shop when the map scrolls into view.
	d.querySelectorAll('[data-rl-map] .rl-map, .rl-ar-hero__map .rl-map').forEach(function (m) {
		if (still || !('IntersectionObserver' in window)) return;
		m.classList.add('is-drawing');
		var mo = new IntersectionObserver(function (es) {
			if (!es[0].isIntersecting) return;
			[].slice.call(m.querySelectorAll('.rl-map__route')).forEach(function (r, i) { r.style.transitionDelay = (i * 70) + 'ms'; });
			requestAnimationFrame(function () { m.classList.add('is-drawn'); });
			mo.disconnect();
		}, { threshold: .35 });
		mo.observe(m);
	});

	// Home Plan: the check-up items tick on in visit order when the house scrolls into view.
	d.querySelectorAll('.rl-cut--checkup').forEach(function (c) {
		if (still || !('IntersectionObserver' in window)) return;
		c.classList.add('is-armed');
		var ko = new IntersectionObserver(function (es) {
			if (!es[0].isIntersecting) return;
			requestAnimationFrame(function () { c.classList.add('is-run'); });
			ko.disconnect();
		}, { threshold: .3 });
		ko.observe(c);
	});

	// Desktop: the floating chat button waits until the page has scrolled a little, so it never sits on a hero button.
	(function () {
		var tries = 0;
		function tuck() { var h = d.getElementById('ridgeline-chat'); if (h) h.classList.toggle('rl-tuck', window.scrollY < 240 && window.innerWidth > 781); return h; }
		(function find() { if (!tuck() && ++tries < 50) setTimeout(find, 100); })();
		window.addEventListener('scroll', tuck, { passive: true }); window.addEventListener('resize', tuck);
	})();

	// Home: pointing at (or tabbing to) a town in the list lights its dot and route on the map.
	d.querySelectorAll('.rl-area__grid').forEach(function (g) {
		var map = g.querySelector('.rl-map'); if (!map) return;
		g.querySelectorAll('.rl-townlist a[data-place]').forEach(function (a) {
			var q = '[data-place="' + a.getAttribute('data-place') + '"]';
			var set = function (on) { map.querySelectorAll('.rl-map__place' + q + ', .rl-map__route' + q).forEach(function (n) { n.classList.toggle('is-hit', on); }); };
			a.addEventListener('mouseenter', function () { set(true); }); a.addEventListener('focus', function () { set(true); });
			a.addEventListener('mouseleave', function () { set(false); }); a.addEventListener('blur', function () { set(false); });
		});
	});

	// Service Areas: the ZIP box lights up the town on the map and says how long it usually takes.
	d.querySelectorAll('[data-rl-zipbox]').forEach(function (f) {
		var inp = f.querySelector('input'), out = f.querySelector('.rl-zipbox__out'), map = d.querySelector('[data-rl-map] .rl-map');
		inp.addEventListener('input', function () {
			var v = inp.value.replace(/\D/g, '').slice(0, 5); if (v !== inp.value) inp.value = v;
			if (map) map.querySelectorAll('.rl-map__place').forEach(function (p) { p.classList.remove('is-hit'); });
			if (v.length < 5) { out.className = 'rl-zipbox__out'; out.textContent = 'Type a ZIP and we’ll tell you how long it usually takes us to get there.'; return; }
			var t = zipInfo(v);
			out.className = 'rl-zipbox__out ' + (t ? 'is-in' : 'is-out');
			out.innerHTML = t ? '<strong>Yes. ' + t.name + '.</strong> Usually under ' + t.min + ' minutes from the shop, no trip charge.' : (/^43[0-2]/.test(v) ? '<strong>Just outside our list.</strong> Call and ask: if a truck is nearby, we often say yes.' : '<strong>That’s outside central Ohio.</strong> We only work in and around Columbus.');
			if (t && map && t.slug) { var p = map.querySelector('.rl-map__place[data-place="' + t.slug + '"]'); if (p) p.classList.add('is-hit'); }
		});
	});

	// Booking: two steps, a day strip from the office hours (built here so the static copy never shows stale
	// dates), windows that fit the day, the price echoed back, the ZIP checked, and a summary that fills in.
	var form = d.querySelector('.wpcf7-form');
	if (form && form.querySelector('[data-step]')) (function () {
		var $ = function (q) { return form.querySelector(q); }, $$ = function (q) { return [].slice.call(form.querySelectorAll(q)); };
		var sum = d.querySelector('[data-rl-summary]');
		var set = function (k, v) { var el = sum && sum.querySelector('[data-s="' + k + '"]'); if (el) el.textContent = v; };
		var PRICES = {
			'Drain cleaning': ['$149', 'flat, one drain'], 'Water heater': ['$189', 'repair, parts included · $1,850 for a 50-gal swap'],
			'Sewer line': ['$289', 'main line clearing · $199 camera inspection'], 'Leak': ['$249', 'leak location, credited if we repair'],
			'Fixture install or repair': ['$135', 'toilet rebuild · $165 faucet install'], 'Something else': ['$89', 'diagnostic, waived when you go ahead']
		};
		var svcMap = { drains: 'Drain cleaning', 'water-heaters': 'Water heater', sewer: 'Sewer line', leaks: 'Leak', fixtures: 'Fixture install or repair', emergency: 'Something else' };
		var qs = new URLSearchParams(location.search), want = svcMap[qs.get('service')], issue = qs.get('issue');
		if (want) $$('input[name="service"]').forEach(function (r) { r.checked = r.value === want; });
		var det = $('#rl-details'); if (issue && det && !det.value) det.value = issue + '. ';
		var line = $('[data-rl-priceline]');
		function priced() {
			var r = $('input[name="service"]:checked'), p = r && PRICES[r.value];
			if (!p) return;
			line.innerHTML = '<strong>' + p[0] + '</strong> <span>' + p[1] + '</span><em>Your plumber confirms it in writing before starting.</em>';
			set('service', r.value); set('price', p[0] + ' ' + p[1].split(' · ')[0]);
		}
		$$('input[name="service"]').forEach(function (r) { r.addEventListener('change', priced); }); priced();

		// Days: the next open days in Columbus time; Sunday is for emergencies (call).
		var tz = 'America/New_York', now = new Date();
		var hourNow = +new Intl.DateTimeFormat('en-US', { timeZone: tz, hour: 'numeric', hourCycle: 'h23' }).format(now);
		var days = [], wrap = $('[data-rl-days]'), hid = $('#rl-day');
		for (var i = 0; days.length < 7 && i < 9; i++) {
			var dt = new Date(now.getTime() + i * 864e5);
			var wd = new Intl.DateTimeFormat('en-US', { timeZone: tz, weekday: 'short' }).format(dt);
			var md = new Intl.DateTimeFormat('en-US', { timeZone: tz, month: 'short', day: 'numeric' }).format(dt);
			var close = wd === 'Sat' ? 14 : wd === 'Sun' ? 0 : 18;
			if (i === 0 && hourNow + 2 > close - 2) continue;
			days.push({ wd: wd, md: md, label: i === 0 ? 'Today' : i === 1 ? 'Tomorrow' : wd, sun: wd === 'Sun', sat: wd === 'Sat', today: i === 0 });
		}
		function windows(day) {
			$$('input[name="window"]').forEach(function (r) {
				var h = { '8–10 am': 8, '10–12': 10, '12–2 pm': 12, '2–4 pm': 14, '4–6 pm': 16 }[r.value];
				var off = h !== undefined && ((day.sat && h >= 14) || (day.today && h < hourNow + 2));
				r.disabled = off; r.closest('.wpcf7-list-item').classList.toggle('is-off', off);
				if (off && r.checked) { var f = $('input[name="window"][value="First available"]'); if (f) { f.checked = true; set('window', 'First available'); } }
			});
		}
		if (wrap && hid) {
			days.forEach(function (day, n) {
				var b = d.createElement('button'); b.type = 'button'; b.className = 'rl-day'; b.disabled = day.sun;
				b.setAttribute('aria-pressed', 'false');
				b.innerHTML = '<span>' + day.label + '</span><strong>' + day.md + '</strong>' + (day.sun ? '<em>Emergencies: call</em>' : '');
				b.addEventListener('click', function () {
					$$('.rl-day').forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
					hid.value = day.label + ', ' + day.md; set('day', hid.value); windows(day);
				});
				wrap.appendChild(b);
			});
			var first = wrap.querySelector('.rl-day:not([disabled])'); if (first) first.click();
		}
		$$('input[name="window"]').forEach(function (r) { r.addEventListener('change', function () { set('window', r.value); }); });

		// ZIP: inside the area, say the town and the usual arrival time.
		var zip = $('#rl-zip'), zc = $('[data-rl-zipcheck]');
		if (zip) { zip.setAttribute('inputmode', 'numeric'); zip.setAttribute('pattern', '[0-9]{5}'); }
		if (zip && zc) zip.addEventListener('input', function () {
			var v = zip.value.replace(/\D/g, '').slice(0, 5); if (v !== zip.value) zip.value = v;
			if (v.length < 5) { zc.className = 'rl-zipcheck'; zc.textContent = 'We serve Columbus and the towns around the outer belt.'; set('town', 'Your ZIP'); return; }
			var t = zipInfo(v);
			zc.className = 'rl-zipcheck ' + (t ? 'is-in' : 'is-out');
			zc.textContent = t ? t.name + ': usually under ' + t.min + ' minutes, no trip charge.' : 'Just outside our area? Send it anyway and we’ll call you to check.';
			set('town', t ? t.name + ' · under ' + t.min + ' min' : v + ' · we’ll call');
		});
		if (zip && qs.get('zip')) { zip.value = qs.get('zip'); zip.dispatchEvent(new Event('input')); }

		// Phone: format as (614) 555-0142 while typing.
		var ph = $('#rl-phone');
		if (ph) ph.addEventListener('input', function () {
			var dgt = ph.value.replace(/\D/g, '').replace(/^1/, '').slice(0, 10);
			ph.value = dgt.length > 6 ? '(' + dgt.slice(0, 3) + ') ' + dgt.slice(3, 6) + '-' + dgt.slice(6) : dgt.length > 3 ? '(' + dgt.slice(0, 3) + ') ' + dgt.slice(3) : dgt;
		});
		// Our own field errors (the static copy has no server to answer; CF7 does the same on the install).
		var MSG = { 'your-name': 'Add your name so the plumber knows who to ask for.', 'your-phone': 'Add a mobile number so we can text your window.', 'your-zip': 'Add a 5-digit ZIP.' };
		window.rlCheckForm = function (frm) {
			var first = null;
			$$('.rl-err').forEach(function (x) { x.remove(); });
			Object.keys(MSG).forEach(function (n) {
				var i = frm.querySelector('[name="' + n + '"]'); if (!i) return;
				var ok = n === 'your-phone' ? i.value.replace(/\D/g, '').length >= 10 : n === 'your-zip' ? /^\d{5}$/.test(i.value) : !!i.value.trim();
				i.setAttribute('aria-invalid', ok ? 'false' : 'true');
				if (!ok) { var e = d.createElement('span'); e.className = 'rl-err'; e.id = 'err-' + n; e.textContent = MSG[n]; i.setAttribute('aria-describedby', e.id); i.closest('.wpcf7-form-control-wrap').after(e); first = first || i; }
			});
			if (first) { step(2); first.focus(); return false; }
			return true;
		};
		// After sending: the form becomes a confirmation, the summary a requested work order.
		window.rlBooked = function (frm, extra) {
			var no = 'R-' + (4400 + Math.floor(Math.random() * 500));
			var v = function (n) { var el = frm.querySelector('[name="' + n + '"]:checked') || frm.querySelector('[name="' + n + '"]'); return el ? el.value : ''; };
			var box = d.createElement('div'); box.className = 'rl-booked'; box.setAttribute('role', 'status'); box.tabIndex = -1;
			box.innerHTML = '<p class="rl-booked__top">Requested · No. ' + no + '</p><p class="rl-booked__h">Thanks, ' + ((v('your-name').split(' ')[0]) || 'we’ve got it') + '. You’re on the schedule.</p>' +
				'<p>' + v('service') + (v('day') ? ' · ' + v('day') : '') + ' · ' + v('window') + '. The office texts ' + (v('your-phone') || 'you') + ' to confirm the window within 15 minutes in office hours, then your plumber’s name the morning of.</p>' +
				'<p>Need to change something? Call <a href="tel:+16145550142">(614) 555-0142</a>.</p>' + (extra || '');
			frm.classList.add('is-booked');
			frm.parentNode.insertBefore(box, frm);
			if (sum) { var hd = sum.querySelector('.rl-ticket__top span:last-child'); if (hd) hd.textContent = 'Requested · ' + no; sum.classList.add('is-booked'); }
			box.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'start' }); box.focus({ preventScroll: true });
		};
		d.addEventListener('wpcf7mailsent', function (e) { if (e.target === form || form.contains(e.target)) window.rlBooked(form); });

		// Two steps (without JS both show as one form).
		function step(n, focus) {
			form.setAttribute('data-at', n);
			if (focus) {
				var st = $('[data-step="' + n + '"]');
				st.scrollIntoView({ behavior: still ? 'auto' : 'smooth', block: 'start' });
				var f = st.querySelector(n === 2 ? '#rl-name' : 'input[name="service"]:checked'); if (f) setTimeout(function () { f.focus({ preventScroll: true }); }, 350);
			}
		}
		form.classList.add('is-stepped'); step(1);
		$$('[data-rl-step]').forEach(function (b) { b.addEventListener('click', function () { step(+b.getAttribute('data-rl-step'), true); }); });
	})();
})();

/* Static copy on GitHub Pages: there is no PHP behind the page, so the booking
 * form and checkout explain themselves instead of failing. On the WordPress
 * install none of this runs. */
(function () {
	var h = location.hostname;
	if (h === 'localhost' || h === '127.0.0.1' || /\.(test|local)$/.test(h)) return;
	function note(el, msg) {
		var n = document.createElement('div');
		n.className = 'rl-demo-sent'; n.setAttribute('role', 'status');
		n.innerHTML = msg;
		el.parentNode.insertBefore(n, el.nextSibling);
		setTimeout(function () { n.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); }, 50);
	}
	document.addEventListener('submit', function (e) {
		var f = e.target;
		if (!f.closest || !(f.matches('.wpcf7-form') || f.matches('form.cart'))) return;
		e.preventDefault(); e.stopImmediatePropagation();
		if (f.matches('.wpcf7-form')) {
			if (!window.rlCheckForm || !window.rlCheckForm(f)) return;
			window.rlBooked && window.rlBooked(f, '<small>This copy of the site has no mail server, so nothing was sent. On the WordPress install, Contact Form 7 sends it straight to dispatch.</small>');
		} else if (!document.querySelector('.rl-demo-sent')) {
			note(f, '<strong>Added.</strong> Checkout runs on the WordPress + WooCommerce install; this static copy can’t take payments.');
		}
	}, true);
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a.add_to_cart_button, .wc-block-components-product-button__button, a[href*="add-to-cart="]');
		if (!a) return;
		e.preventDefault(); e.stopImmediatePropagation();
		var prod = a.closest('li, .product') || a;
		var link = prod.querySelector('a[href*="/product/"]');
		if (link) location.href = link.href;
	}, true);
})();
