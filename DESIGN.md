---
name: LHYcloud
description: Predictable cloud infrastructure, drawn as precise navy hardware with orange live signals.
colors:
  orange: "#FF5821"
  orange-hover: "#F04A13"
  orange-ink: "#C2410C"
  orange-on-dark: "#FF8A60"
  orange-soft: "#FFE6DA"
  orange-wash: "#FFF4EE"
  navy-950: "#08111E"
  navy-900: "#0E1A2B"
  navy-850: "#132238"
  navy-800: "#182A43"
  navy-700: "#22385A"
  navy-600: "#33507A"
  navy-400: "#7D90AE"
  navy-300: "#A9B8CF"
  navy-200: "#CED8E6"
  ink: "#0E1A2B"
  ink-2: "#33435A"
  ink-3: "#56667D"
  paper: "#FFFFFF"
  paper-2: "#F4F6F9"
  paper-3: "#EAEEF3"
  line: "#E1E6ED"
  line-2: "#CDD5E0"
  on-dark: "#F3F6FA"
  on-dark-2: "#B7C4D8"
  on-dark-3: "#8A9BB5"
  line-dark: "rgb(169 184 207 / .16)"
  line-dark-2: "rgb(169 184 207 / .28)"
typography:
  display:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(2.6rem, 1.4rem + 4.4vw, 5.25rem)"
    fontWeight: 750
    lineHeight: 0.98
    letterSpacing: "-0.04em"
    fontVariation: "'wdth' 115"
  headline:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(2.25rem, 1.5rem + 2.8vw, 3.75rem)"
    fontWeight: 700
    lineHeight: 1.02
    letterSpacing: "-0.035em"
    fontVariation: "'wdth' 112"
  title:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(1.75rem, 1.3rem + 1.6vw, 2.5rem)"
    fontWeight: 700
    lineHeight: 1.08
    letterSpacing: "-0.03em"
    fontVariation: "'wdth' 110"
  subtitle:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "clamp(1.25rem, 1.1rem + .5vw, 1.5rem)"
    fontWeight: 700
    lineHeight: 1.2
    letterSpacing: "-0.015em"
  lede:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "1.1875rem"
    fontWeight: 400
    lineHeight: 1.55
  body:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "1.0625rem"
    fontWeight: 400
    lineHeight: 1.6
  body-sm:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "0.9375rem"
    fontWeight: 400
    lineHeight: 1.6
  label:
    fontFamily: "Mona Sans, system-ui, -apple-system, Segoe UI, sans-serif"
    fontSize: "0.8125rem"
    fontWeight: 600
    lineHeight: 1.45
    letterSpacing: "0em"
  mono-figure:
    fontFamily: "JetBrains Mono, ui-monospace, SFMono-Regular, Consolas, monospace"
    fontSize: "1.5rem"
    fontWeight: 500
    letterSpacing: "-0.02em"
    fontFeature: "'tnum' 1, 'liga' 0"
  mono:
    fontFamily: "JetBrains Mono, ui-monospace, SFMono-Regular, Consolas, monospace"
    fontSize: "0.84375rem"
    fontWeight: 400
    lineHeight: 1.85
    fontFeature: "'liga' 0"
rounded:
  sm: "6px"
  md: "10px"
  lg: "16px"
  xl: "22px"
  pill: "99px"
spacing:
  gutter: "clamp(20px, 3.2vw, 48px)"
  section: "clamp(72px, 7.5vw, 120px)"
  header: "72px"
  container: "1360px"
  showcase-gap: "20px"
components:
  button-primary:
    backgroundColor: "{colors.orange}"
    textColor: "{colors.navy-950}"
    typography: "{typography.body-sm}"
    rounded: "{rounded.md}"
    padding: "0 20px"
    height: "46px"
  button-primary-hover:
    backgroundColor: "{colors.orange-hover}"
  button-primary-lg:
    backgroundColor: "{colors.orange}"
    textColor: "{colors.navy-950}"
    typography: "{typography.body}"
    rounded: "{rounded.md}"
    padding: "0 26px"
    height: "54px"
  button-navy:
    backgroundColor: "{colors.navy-900}"
    textColor: "{colors.paper}"
    rounded: "{rounded.md}"
    padding: "0 20px"
    height: "46px"
  button-navy-hover:
    backgroundColor: "{colors.navy-700}"
  button-outline:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    padding: "0 20px"
    height: "46px"
  button-ghost:
    textColor: "{colors.ink}"
    rounded: "{rounded.md}"
    padding: "0 20px"
    height: "46px"
  button-ghost-hover:
    backgroundColor: "{colors.paper-2}"
  text-link:
    textColor: "{colors.orange-ink}"
    typography: "{typography.body-sm}"
  text-link-on-dark:
    textColor: "{colors.orange-on-dark}"
  chip:
    textColor: "{colors.on-dark-2}"
    typography: "{typography.label}"
    rounded: "{rounded.pill}"
    padding: "4px 10px"
  status-pill:
    backgroundColor: "{colors.orange-wash}"
    textColor: "{colors.orange-ink}"
    rounded: "{rounded.pill}"
    padding: "3px 8px"
  product-card:
    backgroundColor: "{colors.paper}"
    rounded: "{rounded.xl}"
    padding: "clamp(24px, 2.4vw, 34px)"
  product-card-lead:
    backgroundColor: "{colors.paper-2}"
    rounded: "{rounded.xl}"
  product-card-dark:
    backgroundColor: "{colors.navy-900}"
    textColor: "{colors.on-dark}"
    rounded: "{rounded.xl}"
  nav-link:
    textColor: "{colors.ink-2}"
    typography: "{typography.body-sm}"
    rounded: "{rounded.sm}"
    padding: "0 12px"
    height: "40px"
  nav-link-hover:
    backgroundColor: "{colors.paper-2}"
    textColor: "{colors.ink}"
  segmented-switch:
    backgroundColor: "{colors.paper-2}"
    rounded: "{rounded.md}"
    padding: "3px"
  terminal:
    backgroundColor: "{colors.navy-900}"
    textColor: "{colors.on-dark}"
    typography: "{typography.mono}"
    rounded: "{rounded.lg}"
---

# Design System: LHYcloud

## Overview

**Creative North Star: "The Dissolving Cloud"**

The LHYcloud logo is an open cloud arc that breaks into small squares. The whole system grows from that mark. Pixel-square clusters and line-drawn clouds are the decorative language. Infrastructure is drawn as precise isometric hardware: navy boxes, white chassis, orange LEDs and dashed orange wires carrying live traffic. Every illustration is hand-built SVG, projected through one helper (`App\Support\Iso`), so all hardware shares one 30-degree grid and one face-shading scheme.

The ground is white. Deep navy does not appear as a sprinkled accent. It takes over whole regions: the solutions stage, the dark product card, the infrastructure workbench, the terminal and the footer. Orange is scarce and functional. It marks what you can do (primary buttons, links) and what is live (LEDs, pulses, flowing wires, the "hot" squares in a cloud). Type is Mona Sans throughout, set wide (font-stretch 108 to 125 percent) and tightly tracked for display, with JetBrains Mono kept for prices, specs and code. The result is dense, engineered and calm: a spec sheet with presence, not a gradient-and-glow cloud brochure.

Content blocks fade up once as they enter the viewport (a short staggered reveal); without JavaScript, with reduced motion or in capture mode nothing is hidden. Tab panels are never part of the reveal. Otherwise motion is ambient and small: clouds drift at the hero edges, a few squares blink, wires flow, the workbench status pulses. All of it sits behind `prefers-reduced-motion: no-preference`. The `?capture` query flag adds a `.capture` class to `<html>` and freezes every animation and transition for stable screenshots.

**Key Characteristics:**
- White ground; navy owns whole regions; orange only for action and live state.
- The logo's cloud dissolving into pixel squares is the single recurring motif.
- Isometric hand-built SVG hardware on one shared projection.
- Wide, tightly tracked Mona Sans display; JetBrains Mono only for figures, specs and code.
- Orange hero field on every page (owner's decision, 9 Dec 2026), with the white pixel cloud at the outer edges and the field dissolving into the white page in squares. The homepage hero is centred, has no image and carries the live billing meter.
- Below the hero, a second layer (`public/assets/css/soft.css`, loaded after `lhycloud.css`), distilled on 9 Dec 2026 to remove template tells: flat 12px panels on hairlines, lists and tables instead of card grids, no stock icons on content, no glows, no coloured edge strips, and specific statements instead of slogans.
- The 672-hour cap is the recurring motif: the hero meter, the cap section (a giant mono "672" and a month bar, orange to the cap and hatched after it) and the billing lines in tables.
- A one-time fade-up reveal on content blocks; ambient motion otherwise, all gated by reduced-motion and frozen by `?capture`.

## Colors

A binding three-part brand palette: LHYcloud orange, a nine-step navy family, and white, with cool blue-grey neutrals derived from the navy.

### Primary
- **LHYcloud Signal Orange** (orange): the brand orange from lhycloud.com. Primary button fill, focus ring, text selection, list-bullet squares, LEDs, pulses, flowing wires and the hot squares of the pixel cloud. Also fills two kinds of region: the hero field at the top of every page (the brand's front door, kept orange by the owner's decision) and the closing call-to-action band, because that band is itself the action.
- **Pressed Orange** (orange-hover): primary button hover. Primary buttons carry navy-950 text, never white: white on Signal Orange is 3.1:1, navy is 6.0:1 (5.1:1 on hover).
- **Ember Ink** (orange-ink): orange for text and small icons on white, where full orange would fail contrast (5.2:1). Text links, billing-rule icons, the "free" price, selected menu items.
- **Ember on Navy** (orange-on-dark): text links and link hovers on navy regions (dark product card, solutions stage, workbench, footer, mega-menu aside). In the stylesheet this value is written literally six times; it is not a custom property yet.
- **Ember Halo** (orange-soft) and **Ember Wash** (orange-wash): the 4px halo around the hero fact dot, status pills, selected menu rows and price-table row hover.

### Secondary
- **Deep Harbour Navy** (navy-900): the region colour. Solutions stage, dark product card, terminal, mega-menu icon tiles and aside, navy buttons, selected tab icons.
- **Night Navy** (navy-950): the deepest field. Utility bar, workbench section, footer, terminal header, the text colour on the orange band.
- **navy-850 to navy-600**: inner faces and steps inside navy regions (readout cells, iso plate faces, inactive window dots, navy button hover).
- **navy-400 to navy-200**: hairlines and quiet strokes. Vents, screen lines, pixel-cloud arcs and squares on white (navy-200 default), scrollbar thumb.

### Neutral
- **Ink** (ink): headings and strong text. Same value as navy-900, so headings read as navy, never as black.
- **Slate Body** (ink-2): body copy, ledes, nav links (10:1 on white).
- **Slate Quiet** (ink-3): secondary text, captions, table headers, menu descriptions (5.9:1).
- **Paper** (paper), **Mist** (paper-2), **Fog** (paper-3): page ground, tinted surfaces (lead product card, developer section, table header, hero top wash), blueprint grid lines.
- **Hairline** (line) and **Rule** (line-2): borders and dividers on light.
- **On-dark text** (on-dark, on-dark-2, on-dark-3) and **dark hairlines** (line-dark, line-dark-2): the matching ladder for navy regions (9:1 and 5.6:1 on navy-900 for the second and third steps).

### Named Rules
**The Signal Rule.** Orange means "act" or "live". A primary button, a link, an LED, a pulse, a flowing wire, a hot square. Never use it as a decorative fill, a card background or a heading colour. The only orange regions are the hero fields; below the hero, orange appears only as actions, the billed part of the cap bar, square bullets and the border of the one highlighted card. On the orange hero, text is navy-950 or white display type. On the orange hero, actions switch to navy (Get started) and white (secondary), the headline runs white then navy, and decoration is white line work with navy hot squares, so orange stays the ground and never competes with itself.

**The Whole-Region Rule.** Navy is applied to entire regions, never as a thin accent stripe or a tinted card among white cards. A navy region carries its own text ladder (on-dark, on-dark-2, on-dark-3), its own hairlines (line-dark) and its own link colour (orange-on-dark).

**The One-Price Rule.** Every price is shown the same way: the big figure is the price before tax, and directly beneath it a mono line from the tax store says what it comes to in the visitor's region ("$5.90/mo with 18% GST", or "No tax added"). Lists (the receipt) show a before-tax column and a with-tax column; dense lists (the directory, setup notes) carry one store-driven line ("Prices before tax. India adds 18% GST."). The only figure shown with tax included is a bill estimate total (the calculator), which itemises the tax beneath it. Use `x-tax-note` and the store's `note`, `gross` and `listNote`; never compute tax inline.

**The Ink-Not-Orange Rule.** Orange text on white uses orange-ink, never the full brand orange.

## Typography

**Display Font:** Mona Sans variable (with system-ui, -apple-system, Segoe UI, sans-serif)
**Body Font:** Mona Sans variable
**Label/Mono Font:** JetBrains Mono variable (with ui-monospace, SFMono-Regular, Consolas, monospace)

Both families are self-hosted from `public/assets/fonts` as latin and latin-ext woff2 subsets, with `font-display: swap` and the Mona Sans latin file preloaded.

**Character:** Mona Sans is pushed wide for headlines, which gives the page an engineered, confident stance without a second display face. JetBrains Mono appears only where numbers and commands need to align and read as exact, so it signals "this is a real value".

### Hierarchy
- **Display** (750, hero clamp up to 5.25rem, line-height 0.98, stretch 115%, tracking -0.04em): the hero headline and the closing call-to-action headline (that one at line-height 0.95, max 11ch). Steps down to stretch 105% below 720px.
- **Headline** (700, up to 3.75rem, line-height 1.02, stretch 112%, tracking -0.035em): section h2 and the 404 headline.
- **Title** (700, up to 2.5rem, stretch 108 to 110%, tracking -0.03em): product names and solution panel titles. Side product names use a smaller clamp (1.5 to 2rem).
- **Subtitle** (700, up to 1.5rem, line-height 1.2, tracking -0.015em): h3 default and readout headings.
- **Lede** (400, 1.1875rem, line-height 1.55, max 56 to 60ch): hero description, section-head paragraphs, closing band copy.
- **Body** (400, 1.0625rem, line-height 1.6): running text. Body-sm (0.9375rem) carries nav links, buttons, feature lists, tables and footer.
- **Label** (600, 0.8125rem, no tracking, sentence case): table headers, footer column heads, menu group labels, tab labels, chips. Labels are never uppercase and never letter-spaced.
- **Mono figure** (JetBrains Mono 500, 1.5rem, tabular): product prices, readout totals, platform-strip figures (up to 2rem). Smaller mono carries hero facts, spec readouts, server-card values, price-table amounts and code (13.5px, line-height 1.85). Ligatures are off for all mono.

Weights in use beyond the steps above: 550 for nav and mobile links, 650 for emphasised list titles and table service names, 800 at stretch 125% for the footer wordmark.

### Named Rules
**The Tracking Floor Rule.** Tracking tightens as size grows and stops at -0.04em. Nothing is tracked tighter than the hero and closing display lines.

**The Mono-Means-Value Rule.** JetBrains Mono is used only for prices, specs, measured figures and code. Never for headings, labels or decoration.

**The Wide-Display Rule.** Headings at title size and above are set wide (font-stretch 108 to 115%; 125% only for the footer wordmark). Body and labels stay at normal width.

## Layout

A 1360px container with a fluid gutter (20 to 48px), and sections separated by a fluid block padding (72 to 120px). The header is sticky at 72px (64px below 720px) with a 36px navy-950 utility bar above it.

The page is built on asymmetric grids rather than equal columns. Section heads split 7fr / 5fr with the paragraph bottom-aligned to the headline. The product showcase is a 12-column grid with a 20px gap: the lead product spans seven columns and two rows, two side products stack in the remaining five. Solutions and developer sections split 5fr / 7fr, pricing 4fr / 8fr with a sticky intro column, the closing band 7fr / 5fr. The workbench body is the topology plus a fixed 360px readout column. The footer is 1.5fr plus four equal columns.

The hero is the one centred composition, on the orange field: a centred stack of a two-line display headline that states the pricing promise ("Billed by the hour. / Never more than the month."), lede, two buttons and the billing meter. The proof facts are not repeated here (see the homepage order below). There is no hero image; three white pixel clouds sit at the outer edges, and the field's bottom edge dissolves into the next section as a row of squares (the pixel edge, coloured to match that section: navy-950 for the workbench). The meter's top half must sit in the first 1440x900 viewport.

The homepage order: hero and billing meter (orange) → numbers strip (data centres, countries, customers, SLA, the one place they appear on the page) → product tabs with plan card → three steps → workbench (navy-950) → what the server price already covers (a price ledger) → from sign-up to SSH → setup tiles → starting prices → the 672-hour cap → reviews (only once real ones exist) → topic FAQ → closing band. The twelve-service directory lives on /pricing only.

Product pages: hero → price summary → data centres → VPS or Public Cloud comparison (VPS and Public Cloud only) → features bento with the "Good for" band → FAQ → related cards → closing band. Solution pages: hero → steps as numbered cards → the page's own block (setups, pipeline and estimator, or the managed service list with the guarantee band) → "made for" list beside its drawing → related cards → the 672-hour cap → topic FAQ with the page's own questions first → closing band. Pricing: hero with fact chips (no prices, the plan cards follow) → numbers strip → plan cards → calculator → directory → FAQ → steps → closing band.

Responsive breakpoints:
- **1180px:** desktop navigation and header actions give way to the mobile toggle; the workbench readout drops below the topology in two columns; the platform strip loses its intro cell.
- **1024px:** every split grid collapses to one column; the pricing intro stops being sticky; the footer goes to two columns.
- **720px:** header shrinks to 64px; hero buttons go full width and stack; hero facts stack; two of three hero clouds hide; the topology scrolls horizontally (min 620px) with a fade mask; the price table drops its "use" column; floating developer cards become static.

## Elevation & Depth

A hybrid. Surfaces are flat and separated by hairlines and tonal steps at rest; soft navy-tinted shadows appear on floating objects and as a hover response. Depth in illustrations comes from isometric face shading (top, left, right faces in three tones), not from shadows.

### Shadow Vocabulary
- **Rest** (`box-shadow: 0 1px 2px rgb(14 26 43 / .06), 0 4px 12px -4px rgb(14 26 43 / .08)`): price table frame, the selected segment of the tax switch.
- **Lift** (`box-shadow: 0 2px 4px rgb(14 26 43 / .06), 0 18px 40px -12px rgb(14 26 43 / .22)`): product card hover (with a 3px rise), floating server and deploy cards, preference menus.
- **Float** (`box-shadow: 0 4px 8px rgb(8 17 30 / .18), 0 40px 80px -24px rgb(8 17 30 / .5)`): the workbench and terminal, large navy objects lifting off their section.
- **Primary buttons** carry no shadow (the earlier orange glow was removed in the distill pass).

- **None at rest.** `--soft-shadow` is `none`: cards sit flat on a hairline and do not lift on hover; a hovered link card darkens its border to ink. Shadows belong only to menus and the hero meter.

### Named Rules
**The Hairline-First Rule.** Separate with a 1px hairline or a tonal step before reaching for a shadow. Shadows belong to things that float or respond.

**The Three-Face Rule.** Isometric objects are shaded only through their top, left and right face tokens. Inside a navy region, the face tokens are re-themed on the container (white faces become navy, and in the workbench navy faces become light), so the same illustration reads correctly on both grounds.

## Shapes

One radius below the hero: 12px (`--r-card`, `--r-tile`) for every panel, card and table frame; 10px for controls. Pills are kept only for status badges and the tax switch. The square is a brand shape: list bullets, the hero fact dot and the solution-meta bullets are 6 to 7px squares with a 1.5 to 2px corner, echoing the logo's pixels. Window dots and pulses are the only circles. Blueprint grids (32 to 48px hairline squares, masked to fade) sit behind the lead product stage, the solutions stage and the developer section; the topology uses a 22px dot grid.

## Components

### Buttons
Solid, compact and quietly tactile.
- **Shape:** gently rounded (10px), 46px tall; large 54px, small 38px.
- **Primary:** orange fill, navy-950 600-weight text, no shadow. Used for the main sign-up action in a view.
- **Navy:** navy-900 fill, white text; hover navy-700. The secondary solid button on white and the primary action on the orange band.
- **Outline:** white with a line-2 border; hover darkens the border to ink. Outline-dark and on-orange variants swap the border and text to suit navy and orange regions.
- **Ghost:** text only; hover fills paper-2.
- **Hover / Focus:** 0.2s colour transitions; a trailing arrow icon slides 3px right; press moves the button down 1px. Focus is a 2px orange outline at 3px offset everywhere.

### Text links
600 weight, body-sm, orange-ink on white and orange-on-dark on navy, with a trailing arrow that slides 3px on hover while the label underlines.

### Chips
- **Built-with chips:** pill, line-dark-2 border, on-dark-2 label text, no fill. Used only inside navy regions.
- **Status pill:** orange-wash fill, orange-ink 650-weight text, a 6px orange dot.

### Cards / Containers
- **Corner Style:** 22px for product cards and region cards; 16px for floating cards.
- **Background:** white side card; paper-2 lead card with a masked blueprint grid behind its isometric stage; navy-900 dark card with re-themed iso faces.
- **Shadow Strategy:** flat with a hairline at rest; Lift and a 3px rise on hover.
- **Internal Padding:** 24 to 44px, fluid.

### Inputs / Fields
- **Tax switch:** a segmented control on paper-2 with a hairline border and 3px inset; the pressed segment turns white with the Rest shadow. It re-prices the table live through an Alpine store.
- **Preference selects:** borderless, inheriting colour, with a white popover menu (10px radius, Lift shadow) whose checked row uses orange-wash and orange-ink.

### Navigation
White sticky header that gains a hairline and a faint shadow once scrolled. Nav links are body-sm at 550 in ink-2, 40px tall, turning ink on a paper-2 fill on hover or when open. Mega menus drop full width: a three-column link grid (navy icon tiles that turn orange on hover) plus a navy-900 aside, with sentence-case ink-3 group labels. Below 1180px a 44px bordered toggle opens a stacked mobile menu with two action buttons.

### Pixel Cloud (signature)
The logo's open cloud arc breaking into ten squares, with the logo's swash beneath. One SVG component, coloured entirely through custom properties (line, square, hot square, wave), so the same mark serves white grounds (navy-200 lines, orange hot squares), navy regions (navy-400 and navy-600), the orange hero fields and orange band (translucent white lines and squares with navy-950 hot squares) and the footer wordmark. It replaced the solid cumulus clouds, which are retired. A prop sets how many squares are "hot"; a few may blink slowly. It drifts at the hero edges and is never placed behind body text.

### Isometric Hardware (signature)
Servers, racks, load balancers and plates drawn as SVG polygons projected by `App\Support\Iso` (x to lower right, y to lower left, z up; 0.866 and 0.5 factors). Faces take white, navy, orange or plate tones; details are orange LEDs, navy vents, dark screens with an orange hot line, dashed orange wires (flowing when live) and mono labels at 11px.

### Billing Meter (signature)
A white 22px-radius card on the orange hero showing one example $5 server across a 31-day month. On load it counts hours from 0 to 744 over about seven seconds; the bill climbs until 672 hours, then freezes in orange-ink while the hours keep running into a hatched "not billed" segment past a navy cap marker. A Replay button reruns it. Reduced motion and `?capture` show the finished state (744 hours, $5.00, capped). The caption always says it is an example.

### Isometric Scenes
Stock photography is retired from the marketing pages. Where a section needs an image it uses an isometric scene on a white blueprint panel (32px paper-2 grid, hairline border, 22px radius) or on navy-900 with `.iso-dark` face tokens: `x-iso-scene` (regions: four data centres at the same price on a private network; support: a watched rack and an alert-to-resolved screen; api: a terminal driving cloud instances), `x-solution-illustration` and `x-product-illustration`. A scene never repeats on the same page. The only remaining photographs are content inside instruments (the customer's shop page in the web-hosting browser, the video frame in the streaming player).

### Workbench (signature)
A Night Navy section holding a 22px-radius gradient panel with the Float shadow: a window bar (orange first dot, workload tabs where the active tab turns on-dark with an orange icon, a mono status line with a pulsing orange dot), the isometric topology redrawn by Livewire on a dot grid, and a readout column of mono values with dashed dividers, a two-cell total and a full-width primary button. A platform strip of mono figures closes it.

### Numbers strip
A white band under the hero: four columns, each a round orange-wash icon, a bold figure and a small label, split by hairlines. Two columns below 1024px. Not used on product or solution pages, whose own sections already carry the figures.

### Price ledger
"What the server price already covers": a heading column beside a table of service, details and a right-aligned mono price ($0, Included), ink rule under the header and hairlines between rows. On phones each row stacks with the price top right. Every row is a published platform benefit.

### Setup tiles
Three white tiles with a hairline, a sentence-case kicker, headline, summary, a mono "Starting at" figure, a plain text link and the solution drawing on a pale band at the foot. No colour blocks, no round arrows.

### Cap section
Pale band with a giant JetBrains Mono "672", a two-line statement ("A month has up to 744 hours. You pay for 672 at most.") and a full-width month bar: orange to 672 h, a 2px ink cap marker, hatched after it, with a mono scale beneath.

### Topic FAQ
Heading row above; topic buttons on the left (text only, selected one bordered in ink) and the questions in a white panel. Pages can put their own topic first. Panels switch with the `hidden` attribute, not `x-show`.

### Comparison table
White rounded panel, row labels in ink-3, the current page's column washed in orange-wash with a small orange-ink "This page" label.

### Terminal
Navy-900 body, navy-950 header with grey window dots and tabs (selected tab navy-800 with an orange icon), JetBrains Mono at 13.5px. Prompts are orange, commands a pale orange, comments on-dark-3.

## Do's and Don'ts

### Do:
- **Do** keep orange for actions and live state: buttons, links, LEDs, pulses, flowing wires, hot squares, focus.
- **Do** give navy whole regions with their own text ladder and orange-on-dark links.
- **Do** use orange-ink (#C2410C) for any orange text on white.
- **Do** set headings in Mona Sans at font-stretch 108 to 115% with tracking no tighter than -0.04em.
- **Do** put prices, specs, figures and code in JetBrains Mono with tabular figures and ligatures off.
- **Do** draw infrastructure as isometric SVG through the shared projection helper and re-theme face tokens on dark containers.
- **Do** use the pixel cloud as the decorative motif, at the edges of a composition.
- **Do** gate every animation behind `prefers-reduced-motion: no-preference` and make sure the `?capture` flag freezes it.
- **Do** use small rounded squares, not circles, for list bullets and fact markers.

### Don't:
- **Don't** let an entrance animation hide content without JavaScript, with reduced motion or in capture mode, or touch a tab panel's styles.
- **Don't** put a large image in the hero or move hero content off centre.
- **Don't** use orange as a fill below the hero, a heading colour or a coloured edge strip on a card.
- **Don't** put stock icons on content headings, cards or fact lists; icons belong to navigation, tabs and table ticks. The isometric drawings do the illustrating.
- **Don't** write slogans or three-beat taglines; headings state a specific fact ("Start a $5 server.").
- **Don't** add glows, blurred halos or resting shadows.
- **Don't** pin (sticky) a block that sits above its content rather than beside it.
- **Don't** introduce a second display face or set labels in uppercase with letter-spacing.
- **Don't** use JetBrains Mono for headings, labels or ornament.
- **Don't** use stock photography or raster illustration where isometric SVG hardware can show the product.
- **Don't** track text tighter than -0.04em.
