---
name: Prizma Mídia
description: The aceleradora for mattress stores; a dark prism that turns light into gold.
colors:
  ink: "#0c0a08"
  panel: "#14110d"
  ember-panel: "#1f170c"
  gold: "#f5a524"
  gold-hi: "#ffc765"
  text: "#f3eee6"
  muted: "#b5ab9e"
  dim: "#968b7d"
  line: "rgba(245,165,36,.22)"
  line-faint: "rgba(245,165,36,.12)"
typography:
  display:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "clamp(3rem, 5.4vw, 5.25rem)"
    fontWeight: 800
    lineHeight: 0.95
    letterSpacing: "-0.01em"
  numeral:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "clamp(2.6rem, 7.4vw, 7rem)"
    fontWeight: 800
    lineHeight: 0.95
    letterSpacing: "-0.01em"
    fontFeature: "tnum"
  headline:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "clamp(2.6rem, 5.4vw, 4.8rem)"
    fontWeight: 800
    lineHeight: 0.92
    letterSpacing: "-0.01em"
  title:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "clamp(2rem, 3vw, 2.75rem)"
    fontWeight: 800
    lineHeight: 0.92
    letterSpacing: "-0.01em"
  question:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "clamp(1.4rem, 2vw, 1.75rem)"
    fontWeight: 600
    lineHeight: 1.15
    letterSpacing: "0.005em"
  label:
    fontFamily: "Barlow Condensed, Arial Narrow, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 600
    lineHeight: 1
    letterSpacing: "0.04em"
  body-lead:
    fontFamily: "Barlow, system-ui, sans-serif"
    fontSize: "clamp(1.1rem, 1.4vw, 1.3rem)"
    fontWeight: 400
    lineHeight: 1.6
  body:
    fontFamily: "Barlow, system-ui, sans-serif"
    fontSize: "1.0625rem"
    fontWeight: 400
    lineHeight: 1.6
rounded:
  none: "0"
spacing:
  gutter: "clamp(16px, 4vw, 56px)"
  section: "clamp(72px, 10vw, 140px)"
  max: "1320px"
  hairline-pad: "28px"
components:
  button-primary:
    backgroundColor: "{colors.gold}"
    textColor: "{colors.ink}"
    typography: "{typography.label}"
    rounded: "{rounded.none}"
    padding: "0 1.6em"
    height: "56px"
  button-primary-hover:
    backgroundColor: "{colors.gold-hi}"
    textColor: "{colors.ink}"
  button-primary-sm:
    backgroundColor: "{colors.gold}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0 1.15em"
    height: "44px"
  link-underline:
    textColor: "{colors.text}"
    typography: "{typography.label}"
    padding: "0.6em 0"
  link-underline-hover:
    textColor: "{colors.gold}"
  toggle:
    backgroundColor: "{colors.panel}"
    textColor: "{colors.muted}"
    rounded: "{rounded.none}"
    padding: "4px"
    height: "48px"
  toggle-thumb-com:
    backgroundColor: "{colors.gold}"
    textColor: "{colors.ink}"
  board:
    backgroundColor: "{colors.panel}"
    textColor: "{colors.text}"
    rounded: "{rounded.none}"
    padding: "clamp(28px, 4vw, 56px)"
  nav:
    textColor: "{colors.muted}"
    height: "72px"
---

# Design System: Prizma Mídia

## Overview

**Creative North Star: "The Prism"**

Light enters dark and leaves as gold. The whole system is a warm near-black ground with a single amber-gold carrying every point of light: the beam, the emphasis word, the numbers, the action. It is pinned to Prizma Mídia's own Instagram identity (black ground, gold accent, heavy condensed uppercase, triangle geometry from the "A" prism mark) and translated to the web without softening it.

Density is low and the scale is loud. Headlines are set huge in heavy condensed capitals with one italic gold phrase; body copy sits small and warm-grey beside them. Structure is drawn with thin gold hairlines rather than boxes, every corner is square, and depth comes from light (a drifting canvas of prism facets and a refracted beam), translucent dark panels, and a fine film grain rather than from shadows.

Motion is slow and optical: facets drift, the beam pulses, content resolves out of a soft blur on entry, and the signature "Sem / Com" switch wipes the board with a gold refraction edge. Everything has a reduced-motion path.

**Key Characteristics:**
- One warm near-black ground, one gold; no second accent hue.
- Heavy condensed uppercase display with italic-gold emphasis phrases.
- Radius 0 everywhere; triangles and diamonds are the only non-rectangular forms.
- Gold hairlines (22% and 12% alpha) draw all structure.
- Depth by light, translucency and grain, not by shadow stacks.

## Colors

A warm, low-key dark palette lit by a single amber-gold.

### Primary
- **Prism Gold** (`gold`): the only accent. Carries the primary button, italic emphasis words in headlines, proof numerals, the "Com" state label and check icons, step diamonds, the FAQ plus, focus rings, text selection, and the canvas beam and facet strokes.
- **Lit Gold** (`gold-hi`): gold at its brightest. Button hover and the core of the board's refraction edge. Never a fill on its own.

### Neutral
- **Warm Ink** (`ink`): the page ground, theme-color, and the text color on gold.
- **Smoked Panel** (`panel`): translucent container fill for the toggle (70%) and the board (72%, with a 6px backdrop blur). Lets the canvas light show through.
- **Ember Panel** (`ember-panel`): the warm end of the "Com" state's 115deg gradient into Smoked Panel; the only tinted surface.
- **Bone** (`text`): headlines and primary text; the strong runs inside muted paragraphs.
- **Ash** (`muted`): sub copy, answers, nav links at rest, the inactive toggle thumb, the "Sem" list.
- **Dust** (`dim`): the quietest tier: footer text, "Sem" label and x icons, the client-brand caption.
- **Gold Hairline** (`line`): the structural line: step rules, FAQ dividers, toggle and board borders, the link underline, proof footer rule.
- **Faint Hairline** (`line-faint`): section and chrome separators: stuck nav border, footer top, proof section top (there at 10%).

### Named Rules
**The One Light Rule.** Gold is the only hue that is not a warm neutral. If something needs to stand out and it is not gold, it is Bone on Ink.

**The Gold-Carries-Meaning Rule.** Gold marks light, outcome and action (the emphasis phrase, the number, the "Com" state, the button). The "before" state is always rendered in Ash and Dust.

## Typography

**Display Font:** Barlow Condensed 600 / 800 / 800 italic (with Arial Narrow, sans-serif)
**Body Font:** Barlow 400 / 500 / 600 (with system-ui, sans-serif)

**Character:** A heavy, tall condensed capital that reads like a storefront sign, paired with a plain, warm humanist sans of the same family so copy stays quiet next to it. All fonts are self-hosted woff2 with `font-display: swap`; the 800 roman and Barlow 400 are preloaded.

### Hierarchy
- **Display** (800, uppercase, the hero clamp, 0.95): the hero line only. Ends in an italic gold phrase.
- **Numeral** (800, uppercase, up to 7rem, tabular): proof lines; the number in gold, the noun in Bone on the same baseline. On mobile the noun drops below at 0.42em.
- **Headline** (800, uppercase, the section clamp, 0.92, balanced wrap): section h2s, capped at 12-15ch. Manifesto and closing headlines scale up to roughly 7-7.6rem.
- **Title** (800, uppercase): step names and the board's state labels (board label runs clamp(2rem, 3.6vw, 3.2rem)).
- **Question** (600, mixed case, 1.15): FAQ summaries.
- **Label** (600, uppercase, 0.04-0.06em tracking): buttons (1.25rem), small buttons and nav links (1.05rem), text links and toggle (1.1-1.15rem).
- **Body** (400, 1.0625rem, 1.6; 1rem on mobile): paragraphs in Ash, 28-62ch measures. Strong runs are Barlow 500 in Bone, never bold gold.

### Named Rules
**The Gold Italic Rule.** A headline may carry one italic phrase, set in gold, at its end. It is the only italic and the only colored text inside a headline.

**The Two-Family Rule.** Condensed capitals for everything that is said loudly (headlines, numbers, labels, questions); Barlow for everything that is explained. Nothing else.

## Layout

A single centered column at 1320px max with a fluid gutter (16-56px). Sections breathe at clamp(72px, 10vw, 140px) vertically; the close gets more (up to 180px).

Composition is asymmetric 12-column fractions expressed as `fr` pairs: hero 7/5 (art bleeds past the right gutter), board and FAQ 4/8 with the FAQ heading sticky at 120px. Two recurring rhythmic devices: proof lines step right in thirds (0, up to 140px, up to 280px) and the four steps rise as a staircase (192/128/64/0px top offsets) along a shared hairline.

Breakpoints: at 1024px nav links collapse to the button, steps go 2-up with an odd-row offset, board lists go single-column. At 767px everything stacks, the hero art moves above the headline at 78% width, CTAs go full-width, and a fixed gold WhatsApp dock slides up once the hero leaves view.

## Elevation & Depth

Flat surfaces, lit from behind. Depth comes from three layers: the fixed canvas of drifting triangular facets and the refracted gold beam (z 0), a fixed SVG fractal-noise grain at 7% in overlay blend (z 1), then content (z 2). Containers are translucent smoked panels, sometimes with backdrop blur, so the light passes through them. Shadow is used in exactly two soft places.

### Shadow Vocabulary
- **Button lift** (`box-shadow: 0 12px 24px -14px rgba(0,0,0,.8)`): a soft under-shadow seating the gold button on the ground.
- **Copy lift** (`text-shadow: 0 1px 12px rgba(12,10,8,.9)`): keeps manifesto copy legible over the photograph.

### Named Rules
**The Light-Not-Shadow Rule.** To bring something forward, put light behind it (beam, glow, gold edge) or let the canvas show through a translucent panel. Do not stack drop shadows.

## Shapes

Square-cornered throughout (radius 0): buttons, toggle, thumb, board, nav, dock. The only non-rectangular forms come from the prism mark: the hero's double triangle frame in 1.25px gold strokes (outer at 28%), the canvas facets (gold stroke at 16%, faint gold gradient fill), and a 9px gold square rotated 45deg that marks each step on its hairline. Photographs are never framed in boxes; they dissolve through a radial mask (hero) or a vertical ink gradient (manifesto).

## Components

### Buttons
Solid, square, loud: a gold slab with condensed capitals.
- **Shape:** square (0).
- **Primary:** gold fill, ink label, 56px tall, 0 1.6em padding, WhatsApp glyph at 1.35em with 0.65em gap.
- **Small:** 44px, 1.05rem label, 0 1.15em padding; used in the nav.
- **Hover / Focus / Active:** hover lifts to Lit Gold (fine pointers only); active scales to 0.97 on the snappy out-curve; focus is the global 2px gold outline at 4px offset.
- **Text link:** Bone condensed label over a gold hairline underline; hover turns label and line gold and nudges the arrow 3px down.

### Navigation
Fixed, 72px (64px mobile), logo at 92px. Transparent over the hero; once the hero passes, it becomes 78% ink with a 14px backdrop blur and a faint gold bottom hairline. Links are Ash condensed capitals, hovering to Bone; the last item is the small gold button.

### Toggle (Sem / Com)
A two-segment square switch on a smoked panel with a gold hairline border and 4px inset. The thumb is Ash under "Sem" and slides (420ms in-out) to gold under "Com"; the pressed label is ink. Driven by `aria-pressed`.

### Board with refraction wipe (signature)
Two states stacked in one grid cell on a translucent smoked panel. The "Com" state is revealed by a left-to-right `clip-path` wipe (700ms in-out) while a 24px gold light edge (Lit Gold core) travels across the board at the wipe front. "Sem" is Dust label, Ash items, Dust x icons; "Com" is gold label, Bone items, gold checks on the Ember-to-Smoked gradient.

### Proof lines
Giant condensed numerals in gold beside Bone nouns, stepped right line by line, counting up (1.4s, quartic out) on reveal. Followed by a hairline footer row with the claim in Ash/Bone and a monochrome client mark at 85% opacity.

### Steps
A row of four on one shared gold hairline, rising as a staircase, each marked by a gold diamond; Title-size name in Bone, Ash description at 28ch.

### FAQ
Native `details` rows between gold hairlines. Question in condensed 600 Bone, gold plus that rotates 45deg when open, answer in Ash at 62ch fading in 6px from above. Hover turns the question gold.

### Manifesto plate
A full-bleed photograph behind a vertical ink gradient that opens in the middle, with a centered Headline and one paragraph lifted by the copy shadow. The image is art-directed dark with one gold-lit subject.

### Prism canvas (signature)
Fixed full-viewport canvas: six slowly rotating triangular facets with parallax on scroll, and a pale beam that enters the hero's triangle frame and exits as an 11-ray gold fan with a radial glow, pulsing gently, composited with `lighter`. DPR capped at 1.5, paused when the tab is hidden, drawn only on scroll under reduced motion.

### Reveal
Content resolves in: opacity 0, 18px down and 6px blur to rest over 900ms on the out-curve, staggered 70ms per index. Reduced motion keeps only a 300ms fade.

## Do's and Don'ts

### Do:
- **Do** keep every corner square (0) and draw structure with the gold hairline (22%) or faint hairline (12%).
- **Do** end a headline with at most one italic gold phrase.
- **Do** keep gold for light, outcomes and the action; render "before" or inactive states in Ash and Dust.
- **Do** let the canvas and grain show through translucent smoked panels instead of using opaque cards.
- **Do** use the inline SVG symbol icons (256 viewBox, `currentColor`) at 1em, 18-24px.
- **Do** ship a reduced-motion path for every movement: canvas redraws only on scroll, reveals fade, wipes are instant.

### Don't:
- **Don't** introduce a second accent hue or a cool neutral; every neutral is warm.
- **Don't** round corners, pill buttons, or use circles where the triangle or diamond is available.
- **Don't** stack drop shadows or use hard offset shadows; the only shadows are the soft button lift and the manifesto copy lift.
- **Don't** set body copy or long text in gold, or in the condensed display face.
- **Don't** put small uppercase kickers or eyebrows above headlines; the headline and its gold phrase carry the section.
- **Don't** box photographs; dissolve them into the ink with a mask or gradient.
