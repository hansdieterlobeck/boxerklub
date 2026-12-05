# Design system export (authoritative)

`design-system-export.zip` is a design-system-scoped export from the live
site (`boxerklub-nordholz-v1.de`, Elementor 4.4.2) containing the **real**
Variables and Global Classes maintained natively in the Elementor editor —
this is the source of truth for colors, typography, spacing and component
styles, superseding any earlier placeholder values in this repo's history.

Elementor renders each Variable as a CSS custom property on `:root`, named
after its **label** (not its internal `e-gv-*` id) — e.g. `--color-primary`,
`--font-heading`, `--size-h1`. `wp-content/themes/boxerklub/style.css`
references those same names with a static fallback for non-Elementor markup.

## Contents

- `manifest.json` — export metadata (Elementor 4.4.2, kit export v3.0; 26 classes, 43 variables)
- `global-variables.json` — all 43 Variables, keyed by `e-gv-*` id
- `global-classes/*.json` — one file per Global Class, plus `order.json` for display order
- `custom-fonts.json` — the uploaded "Barlow Condensed" custom font
- `site-settings.json` — Kit-level settings (global colors/fonts, theme style, general settings)

## Variables

| Label | Value |
| --- | --- |
| `color-primary` | `#17658A` |
| `color-primary-dark` | `#124E6B` |
| `color-primary-light` | `#ABDAEF` |
| `color-primary-soft` | `#EAF7FB` |
| `color-secondary` | `#FAEFA8` |
| `color-secondary-soft` | `#FFF8D5` |
| `color-heading` | `#0A0C0D` |
| `color-text` | `#303B44` |
| `color-text-muted` | `#667985` |
| `color-surface` | `#FFFFFF` |
| `color-background` | `#F3FAFB` |
| `color-border` | `#D5E5EC` |
| `color-success` | `#237A57` |
| `color-warning` | `#866B00` |
| `color-error` | `#B42318` |
| `font-heading` / `font-navigation` / `font-button` | Barlow Condensed |
| `font-body` | Source Sans 3 |
| `size-h1` … `size-h6`, `size-body-lg`, `size-body`, `size-small` | fluid `clamp()` type scale |
| `space-3xs` … `space-3xl` | fluid `clamp()` spacing scale |
| `radius-sm` / `radius-md` / `radius-lg` | fluid `clamp()` radius scale |
| `size-avatar-sm` / `size-avatar-lg` / `size-textarea-min` | fluid `clamp()` component sizes |

## Global Classes

`heading-h1`–`h6`, `text-body`, `text-large`, `text-small`, `card`,
`card-body`, `card-media`, `card-compact`, `card-compact-media`,
`card-image`, `card-person`, `card-person-image`, `button-primary`,
`button-secondary`, `field-label`, `field-input`, `field-textarea`,
`field-hint`, `field-error`, `nav-link`, `nav-sublink`.

Apply any of these in the Elementor editor via the element's **Advanced**
tab → **CSS Classes** field, or by picking them in the **Global Classes**
(Class Manager) panel — they already exist there on the live site.

## Re-importing

This export format isn't the classic Kit-export zip (see `../starter-kit/`
for that format) — it's produced by a design-system-specific export tool.
Re-import it the same way you created it (via that tool / the matching
import flow on the target site), not via Elementor's generic
Import/Export Kit screen.

## Updating this snapshot

Whenever the Variables or Global Classes change on the live site, re-export
and replace `design-system-export.zip`, and update the tables above to match.
