"""Build the Elementor layout (JSON) for the Maintenance Plan landing page.

Seeded into _elementor_data by seed/seed.php so the page opens normally in the
Elementor editor. {{PLAN_URL}} and {{BOOK_URL}} are filled in at seed time.
"""
import itertools, json, pathlib

_ids = (f"{n:07x}" for n in itertools.count(0x1a2b3c0))
INK, COBALT, SIGNAL, PAPER, PLASTER, STEEL, LINE = "#121417", "#1F3FBF", "#FFC82E", "#F7F5F0", "#EEEBE4", "#5A5F66", "#D9D5CC"
DISPLAY, MONO = "Big Shoulders Display", "IBM Plex Mono"
px = lambda n: {"unit": "px", "size": n, "sizes": []}
pad = lambda t, r, b, l: {"unit": "px", "top": str(t), "right": str(r), "bottom": str(b), "left": str(l), "isLinked": False}
gap = lambda n: {"column": str(n), "row": str(n), "isLinked": True, "unit": "px", "size": n}
radius = lambda n: {"unit": "px", "top": str(n), "right": str(n), "bottom": str(n), "left": str(n), "isLinked": True}
border_top = lambda c: dict(border_border="solid", border_width=pad(1, 0, 0, 0), border_color=c)


def box(*children, **s):
    s.setdefault("flex_direction", "column")
    inner = "width" in s or "content_width" not in s
    if inner:
        s.setdefault("content_width", "full")
        s.setdefault("padding", pad(0, 0, 0, 0))
    return {"id": next(_ids), "elType": "container", "isInner": inner, "settings": s, "elements": list(children)}


def w(kind, **s):
    return {"id": next(_ids), "elType": "widget", "widgetType": kind, "settings": s, "elements": []}


def display(title, size, color=INK, tag="h2", **extra):
    return w("heading", title=title, header_size=tag, title_color=color, typography_typography="custom",
             typography_font_family=DISPLAY, typography_font_weight="800", typography_font_size=px(size),
             typography_font_size_mobile=px(round(size * .6)), typography_line_height={"unit": "em", "size": .92, "sizes": []},
             typography_text_transform="uppercase", **extra)


def cond(title, size, color=INK, tag="h2", **extra):
    """Section headings: IBM Plex Sans Condensed SemiBold, sentence case (the site's second headline register)."""
    return w("heading", title=title, header_size=tag, title_color=color, typography_typography="custom",
             typography_font_family="IBM Plex Sans Condensed", typography_font_weight="600", typography_font_size=px(size),
             typography_font_size_mobile=px(round(size * .75)), typography_line_height={"unit": "em", "size": 1.08, "sizes": []},
             typography_letter_spacing=px(-0.4), **extra)


def kicker(text, color=COBALT):
    return w("heading", title=text, header_size="p", title_color=color, _css_classes="rl-el-kicker",
             typography_typography="custom", typography_font_family=MONO, typography_font_size=px(13), typography_font_weight="500",
             typography_text_transform="uppercase", typography_letter_spacing=px(1.2))


def text(html, color=STEEL, size=18):
    return w("text-editor", editor=html, text_color=color, typography_typography="custom", typography_font_size=px(size),
             typography_line_height={"unit": "em", "size": 1.6, "sizes": []})


def button(label, url, kind="signal", **extra):
    s = dict(text=label, link={"url": url, "is_external": "", "nofollow": ""}, border_radius=radius(2),
             typography_typography="custom", typography_font_weight="600", typography_font_size=px(16),
             text_padding=pad(17, 26, 17, 26), _css_classes="rl-el-btn rl-el-btn--" + kind)
    s.update({
        "signal": dict(background_color=SIGNAL, button_text_color=INK, button_background_hover_color=PAPER, hover_color=INK),
        "cobalt": dict(background_color=COBALT, button_text_color="#FFFFFF", button_background_hover_color=INK),
        "line": dict(background_color="rgba(0,0,0,0)", button_text_color=INK, border_border="solid",
                     border_width=radius(1), border_color=INK, button_background_hover_color=INK, hover_color="#FFFFFF"),
        "ghost": dict(background_color="rgba(0,0,0,0)", button_text_color=PAPER, border_border="solid",
                      border_width=radius(1), border_color="rgba(247,245,240,.5)", button_background_hover_color=PAPER, hover_color=INK),
    }[kind])
    s.update(extra)
    return w("button", **s)


perks = ["Yearly whole-home plumbing inspection", "Water heater flush included", "15% off every repair",
         "Priority booking, ahead of the queue", "After-hours fee cut to $75", "No diagnostic fee, ever"]

hero = box(
    box(
        kicker("Ridgeline Home Plan"),
        display("One visit a year. Far fewer 2\u00a0a.m. calls.", 88, INK, "h1", _css_classes="rl-el-h1"),
        text("<p>Most emergencies we see started small: a weeping valve, a tank full of sediment, a root just getting into the line. The Home Plan puts a licensed plumber in your house once a year to catch them early, and makes every other visit cheaper.</p>", STEEL, 19),
        box(button("See what's included", "#included", "cobalt"), button("Questions? Call (614) 555-0142", "tel:+16145550142", "line"),
            flex_direction="row", flex_wrap="wrap", flex_gap=gap(12), padding=pad(12, 0, 0, 0)),
        width={"unit": "%", "size": 40, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}, flex_gap=gap(22)),
    box(w("shortcode", shortcode="[ridgeline_checkup]"),
        width={"unit": "%", "size": 56, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}, css_classes="rl-el-checkup"),
    content_width="boxed", boxed_width=px(1320), flex_direction="row", flex_direction_mobile="column", flex_wrap="wrap",
    flex_justify_content="space-between", flex_align_items="center", flex_gap=gap(40),
    background_background="classic", background_color=PAPER, padding=pad(88, 0, 88, 0), padding_tablet=pad(72, 32, 72, 32), padding_mobile=pad(48, 20, 56, 20),
    css_classes="rl-el-hero", border_border="solid", border_width=pad(0, 0, 1, 0), border_color=INK)

included_items = [
    ("Whole-home inspection", "Every supply line, shut-off, drain, fixture and the main sewer cleanout, with a written report and photos."),
    ("Water heater flush", "We drain the sediment, test the relief valve and check the anode. Normally $129 on its own."),
    ("Drain camera spot-check", "A quick camera pass on your main line, so roots and bellies get caught while they're cheap to fix."),
    ("15% off every repair", "Applied to the flat price you approve, on any repair, all year, parts and labor."),
    ("No diagnostic fee", "The $89 diagnostic is waived on every visit, all year, and members go to the front of the line for same-day windows."),
    ("Half-price after hours", "The $150 after-hours fee drops to $75 for members. Nights, Sundays and holidays."),
]
included = box(
    box(kicker("What's included"), cond("Six things, done properly, once a year", 44, INK),
        width={"unit": "%", "size": 100, "sizes": []}, flex_gap=gap(14), padding=pad(0, 0, 32, 0)),
    *[box(w("heading", title=f"{n:02d}", header_size="p", title_color=COBALT, typography_typography="custom",
            typography_font_family=MONO, typography_font_size=px(13)),
          cond(t, 26, INK, "h3"),
          text(f"<p>{d}</p>", STEEL, 16),
          width={"unit": "custom", "size": "calc((100% - 80px) / 3)", "sizes": []}, width_tablet={"unit": "custom", "size": "calc((100% - 40px) / 2)", "sizes": []},
          width_mobile={"unit": "%", "size": 100, "sizes": []}, padding=pad(22, 0, 8, 0), flex_gap=gap(10), **border_top(INK))
      for n, (t, d) in enumerate(included_items, 1)],
    content_width="boxed", boxed_width=px(1320), flex_direction="row", flex_wrap="wrap", flex_gap={"column": "40", "row": "40", "isLinked": False, "unit": "px"},
    padding=pad(112, 0, 112, 0), padding_tablet=pad(96, 32, 96, 32), padding_mobile=pad(64, 20, 64, 20), _element_id="included", css_classes="rl-el-included")

math = box(
    box(kicker("The math"), cond("It pays for itself the first time you need us", 44, INK),
        text("<p>A typical member's year: the annual visit and flush, one repair, one diagnosis-only visit and one after-hours call. Here it is with and without the plan.</p>"),
        width={"unit": "%", "size": 40, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}, flex_gap=gap(16)),
    box(w("html", html="""<table class="rl-el-table"><thead><tr><th scope="col"><span class="screen-reader-text">Item</span></th><th scope="col">Without plan</th><th scope="col">Home Plan</th></tr></thead><tbody>
<tr><th scope="row">Water heater flush</th><td>$129</td><td>Included</td></tr>
<tr><th scope="row">A diagnosis-only visit</th><td>$89</td><td>$0</td></tr>
<tr><th scope="row">A $600 repair</th><td>$600</td><td>$510</td></tr>
<tr><th scope="row">One after-hours call</th><td>$150</td><td>$75</td></tr>
<tr class="rl-el-total"><th scope="row">Your year</th><td>$968</td><td>$764 <small>incl. the $179 plan</small></td></tr></tbody></table>"""),
        width={"unit": "%", "size": 54, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}),
    content_width="boxed", boxed_width=px(1320), flex_direction="row", flex_direction_mobile="column", flex_wrap="wrap",
    flex_justify_content="space-between", flex_align_items="center", flex_gap=gap(48),
    background_background="classic", background_color=PLASTER, padding=pad(112, 0, 112, 0), padding_tablet=pad(96, 32, 96, 32), padding_mobile=pad(64, 20, 64, 20))

quote = box(
    box(w("testimonial", testimonial_content="The inspection found a corroded shut-off under the upstairs sink that was a week from letting go. That one catch paid for three years of the plan.",
      testimonial_name="Greg H.", testimonial_job="Worthington, member since 2022", testimonial_alignment="left",
      content_content_color=INK, content_typography_typography="custom", content_typography_font_family="IBM Plex Sans",
      content_typography_font_weight="400", content_typography_font_size=px(34), content_typography_font_size_mobile=px(24),
      content_typography_line_height={"unit": "em", "size": 1.3, "sizes": []},
      name_text_color=INK, job_text_color=STEEL, _css_classes="rl-el-quote"),
        width={"unit": "%", "size": 62, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}),
    box(w("html", html="""<dl class="rl-el-members"><div><dt>Homes on the plan</dt><dd>1,140</dd></div><div><dt>Renewed last year</dt><dd>91%</dd></div><div><dt>A typical member's year</dt><dd>$764 <small>vs $968 without</small></dd></div></dl>"""),
        width={"unit": "%", "size": 32, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}),
    content_width="boxed", boxed_width=px(1320), flex_direction="row", flex_direction_mobile="column", flex_wrap="wrap",
    flex_justify_content="space-between", flex_align_items="center", flex_gap=gap(48),
    padding=pad(112, 0, 112, 0), padding_tablet=pad(96, 32, 96, 32), padding_mobile=pad(64, 20, 64, 20))

faq_items = [
    ("Can I cancel?", "Yes, any time before it renews, with no fee. If you cancel mid-year we don't claw back the discounts you used."),
    ("I rent. Can I join?", "Yes, with your landlord's OK for repairs. The inspection and flush are yours either way, and the report is handy at lease renewal."),
    ("More than one home?", "Each address is its own plan. Two or more on one account are $149 each."),
    ("What if I sell the house?", "The plan moves to the buyer for free, or we refund the unused months to you."),
]
faq = box(
    box(kicker("Plan questions"), cond("The small print, in plain words", 44, INK),
        width={"unit": "%", "size": 36, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}, flex_gap=gap(14)),
    box(w("html", html="".join(f'<details class="rl-faq__item"><summary>{q}</summary><p>{a}</p></details>' for q, a in faq_items)),
        width={"unit": "%", "size": 58, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}, css_classes="rl-el-faq"),
    content_width="boxed", boxed_width=px(1320), flex_direction="row", flex_direction_mobile="column", flex_wrap="wrap",
    flex_justify_content="space-between", flex_gap=gap(48), background_background="classic", background_color=PLASTER,
    padding=pad(104, 0, 104, 0), padding_tablet=pad(88, 32, 88, 32), padding_mobile=pad(64, 20, 64, 20))

cta = box(
    box(display("Ready when you are.", 88, "#FFFFFF", "h2"),
        text("<p>Join online in two minutes. We call to schedule your first inspection at a time that suits you.</p>", "rgba(255,255,255,.75)", 18),
        width={"unit": "%", "size": 60, "sizes": []}, width_mobile={"unit": "%", "size": 100, "sizes": []}, flex_gap=gap(16)),
    box(button("Join for $179 a year", "{{PLAN_URL}}"), button("Questions? Book a call-back", "{{BOOK_URL}}", "ghost"),
        flex_direction="row", flex_wrap="wrap", flex_gap=gap(12), width={"unit": "%", "size": 36, "sizes": []},
        width_mobile={"unit": "%", "size": 100, "sizes": []}, flex_justify_content="flex-end", flex_justify_content_mobile="flex-start"),
    content_width="boxed", boxed_width=px(1320), flex_direction="row", flex_direction_mobile="column", flex_wrap="wrap",
    flex_justify_content="space-between", flex_align_items="flex-end", flex_gap=gap(32),
    background_background="classic", background_color=INK, padding=pad(104, 0, 104, 0), padding_tablet=pad(96, 32, 96, 32), padding_mobile=pad(64, 20, 64, 20),
    css_classes="rl-el-cta")

data = [hero, included, math, quote, faq, cta]
out = pathlib.Path(__file__).resolve().parent.parent / "seed/elementor-plan.json"
out.write_text(json.dumps(data, ensure_ascii=False))
print(out, len(out.read_text()))
