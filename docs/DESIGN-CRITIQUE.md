# LHYcloud homepage — design critique (before redesign)

Captured at 1440×900 and 390×844 from http://127.0.0.1:8001. Scores use Nielsen-style 0–4 heuristics.

## Verdict
Competent, tidy, and interchangeable. Every section is the category template, laid out in the order the category always uses, wearing orange accents. Nothing on the page could only belong to LHYcloud, and the one promise a visitor most wants verified ("simple, transparent pricing") shows no prices.

## What works (keep)
- Centred hero with a clear two-button action pair.
- Real working pieces: mega-menus with keyboard support, Google-Translate language switch, remembered tax region (Alpine store), Livewire workload explorer, tabbed terminal.
- Restraint with copy length; good base contrast; skip link.

## Problems, by severity

### P0 — broken promises
1. **Pricing has no prices.** "Simple, transparent pricing" over three cards that say "Explore pricing". lhycloud.com publishes "starts at" figures and billing rules (hourly, capped at 672 h; 1,000 GB transfer included; $0.01/GB over). The site hides its strongest proof.
2. **Products are shown three times** (featured cards, pricing cards, footer) with identical descriptions. The second pass adds nothing.

### P1 — template structure
3. **Repetitive card grids.** Products = 3 equal cards; pricing = 3 equal cards; the section rhythm is heading-left/content-right on almost every band.
4. **Eyebrow on every section** (orange dash + tracked mono caps: "FEATURED PRODUCTS", "PRICING", "BUILD & DEPLOY"…). It is the strongest AI-template tell on the page and the monospace is costume, not code.
5. **Hero decoration is generic.** Orange diagonal ribbons and registration marks have no relation to the logo or to infrastructure; clouds are faint outlines lost at the edges. The three benefit chips ("Fast deployment", "Reliable infrastructure", "Developer-friendly") are claims without evidence.
6. **No dark anchor.** Navy only appears in the terminal and footer, so the page is one long light-grey scroll with no change of pace; the brand's navy is under-used and orange is spread thin across ribbons, dashes, links and buttons.

### P2 — layout and whitespace
7. **Excess horizontal whitespace.** The products intro splits heading and paragraph across 1,400px with ~500px of nothing; the global section floats a low-contrast map in an empty field; the developers section leaves the left third mostly blank.
8. **Workload explorer is cramped** into three narrow columns; the diagram is small, grey and low-fidelity at its shipped size; the config is a plain list.
9. **Statistics** are parked as a vertical list beside a faint map; the map does not show the 4 data centres it claims.

### P3 — typography and detail
10. Manrope display + Inter body + IBM Plex Mono: three safe defaults, no voice. Headings are all one weight and similar size; no scale contrast between hero and sections.
11. Product illustrations are pleasant but grey-on-grey and small; the line-art style is not carried into the rest of the page.
12. The logo's own motif — a cloud dissolving into pixel squares — is never used, though it is the most distinctive graphic asset the brand owns.

## Heuristic scores (0–4)
| Heuristic | Score | Note |
|---|---|---|
| Visibility of system status | 3 | Tax region shown, menus state well |
| Match with real world | 2 | Pricing language without prices |
| User control | 3 | Menus, tabs, escape all work |
| Consistency | 3 | Consistent, but consistently templated |
| Recognition over recall | 2 | Product facts not visible at decision points |
| Aesthetic & minimalist | 2 | Clean but repetitive; decoration unrelated to brand |
| Help & documentation | 3 | Docs, support, community linked |
| Distinctiveness (Impeccable) | 1 | Category default |

## Direction for the redesign
- Make the logo's pixel-dissolve cloud the graphic system (clouds, section seams, illustration accents).
- Navy carries whole regions (solutions panel, infrastructure workbench, footer); orange is the signal colour for action and live state.
- Replace grids with composed sections: an asymmetric product showcase, tabbed solutions, a dark workbench, a pricing *table* with tax-aware prices, a layered developer workspace.
- One display voice with real character (Mona Sans, using its width axis), one mono used only for code, specs and prices (JetBrains Mono).
- No eyebrows. Headings carry their own weight.
