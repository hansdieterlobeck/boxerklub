# Starter kit (placeholder content)

`boxerklub-nordholz-kit.zip` is an [Elementor Website Kit](https://elementor.com/features/website-templates/)
export (format v2.0). It ships 7 pages, a header/footer/404 template and a
nav menu with **AI-generated placeholder text and structure** for a Boxer
(dog breed) sport club — tracking, obedience and protection work — not
final copy. It's the source the current color/typography design tokens in
`wp-content/themes/boxerklub` were derived from (see the main
[README](../README.md#design-system-elementor-variables)), so importing it
lines up visually with the theme out of the box.

## What's inside

| Page            | URL slug         | Content                                                        |
| ---------------- | ----------------- | ---------------------------------------------------------------- |
| Startseite      | `/`              | Hero, event teasers, membership CTA, contact details           |
| Über uns        | `/uber-uns/`     | Team/trainer profile cards, club timeline, services overview   |
| Mitgliedschaft  | `/mitgliedschaft/` | Membership benefits, FAQ, sign-up form, testimonials          |
| Leistungen      | `/leistungen/`   | Service descriptions (tracking/obedience/protection work), FAQ |
| Galerie         | `/galerie/`      | Social media highlights, community testimonials                |
| Veranstaltungen | `/veranstaltungen/` | Event list with dates/locations, FAQ                        |
| Kontakt         | `/kontakt/`      | Contact form, directions                                       |

Plus a `Header`, `Footer` and `404 Page` template, a `category` taxonomy
and the primary nav menu.

## Importing it

1. Finish [local setup](../README.md#local-setup) (WordPress + Elementor +
   the `boxerklub` theme active).
2. In wp-admin, go to **Templates → Kit Library → My Kits → Import** (or
   **Elementor → Tools → Import/Export Kit**, depending on your Elementor
   version) and upload `boxerklub-nordholz-kit.zip`.
3. Follow the import wizard; it creates the pages, templates and nav menu
   listed above. Elementor keeps your theme's existing Kit colors/
   typography (seeded by `boxerklub_seed_elementor_kit_variables()`)
   untouched unless you explicitly import "Site Settings" too.

## Before going live

Every heading, paragraph and team bio in this kit is placeholder text
(e.g. "Einzelkämpfer des Vertrauens", generic trainer bios, the fictional
address "Musterstraße 1, 12345 Nordholz"). Replace it with real club
content, contact details and photos before publishing.
