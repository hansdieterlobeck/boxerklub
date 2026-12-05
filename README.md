# Boxerklub

WordPress site for the Boxerklub, built around the [Elementor](https://elementor.com/) page builder (v4).

## Stack

- WordPress core + plugins/themes managed via **Composer** ([wpackagist](https://wpackagist.org/))
- **Elementor v4** plugin + **Hello Elementor** base theme
- Custom `boxerklub` child theme in `wp-content/themes/boxerklub`
- Local dev via **Docker Compose** (WordPress + MySQL + WP-CLI)

## Design system (Elementor Variables)

The theme ships brand colors and typography as design tokens instead of
hard-coded values. The palette, type scale and component patterns were
derived from a reference Elementor kit export (navy/blue palette, Poppins
throughout):

| Token                          | Value                      |
| ------------------------------- | --------------------------- |
| `boxerklub-primary`            | `#1C244B` (navy)           |
| `boxerklub-secondary`          | `#2C2C2C`                  |
| `boxerklub-text`               | `#324A6D`                  |
| `boxerklub-accent`             | `#467FF7` (blue)            |
| `boxerklub-background`         | `#FFFFFF`                   |
| `boxerklub-background-accent`  | `#F3F5F8`                   |
| `boxerklub-transparent`        | `transparent`                |
| `boxerklub-heading`            | Poppins, 600                |
| `boxerklub-body`               | Poppins, 400                |

`boxerklub_seed_elementor_kit_variables()` in `functions.php` writes these
into the active Elementor Kit the first time the theme is activated (and
only if no custom colors/typography exist yet, so it never overwrites
changes made in the editor). Elementor v4 automatically surfaces Kit
colors and typography as **Variables** under *Site Settings → Variables*
in the editor — edit them there afterwards, no code changes needed.

`style.css` consumes the same tokens as CSS custom properties
(`var(--e-global-color-boxerklub-primary, #1C244B)`, etc.), each with a
static fallback so the front end renders correctly even before Elementor
has compiled the Kit's CSS.

### Spacing, radius & size tokens

`style.css` also defines a fluid spacing/radius/size scale as plain CSS
custom properties. These are **not** seeded into the Elementor Kit (unlike
colors/typography above) since Elementor core has no built-in Kit setting
for a spacing/size scale — they only exist as theme-owned tokens. Spacing
and radius anchors (24px/48px/100px padding, 18-25px radius) come from the
same reference kit; all `clamp()` values scale linearly between a 375px
and a 1440px viewport.

| Token                        | Value (375px → 1440px)         |
| ----------------------------- | ------------------------------- |
| `boxerklub-space-3xs`         | 4px → 6px                       |
| `boxerklub-space-2xs`         | 8px → 10px                      |
| `boxerklub-space-xs`          | 12px → 16px                     |
| `boxerklub-space-s`           | 16px → 24px                     |
| `boxerklub-space-m`           | 24px → 48px                     |
| `boxerklub-space-l`           | 48px → 80px                     |
| `boxerklub-space-xl`          | 64px → 100px                    |
| `boxerklub-space-2xl`         | 96px → 150px                    |
| `boxerklub-radius-xs`         | 4px (static)                    |
| `boxerklub-radius-s`          | 8px → 12px                      |
| `boxerklub-radius-m`          | 12px → 18px                     |
| `boxerklub-radius-l`          | 18px → 24px                     |
| `boxerklub-radius-xl`         | 20px → 25px                     |
| `boxerklub-radius-full`       | 999px (static)                  |
| `boxerklub-size-icon-s`       | 16px → 20px                     |
| `boxerklub-size-icon-m`       | 24px → 28px                     |
| `boxerklub-size-icon-l`       | 32px → 40px                     |
| `boxerklub-size-avatar-s`     | 40px → 48px                     |
| `boxerklub-size-avatar-m`     | 64px → 80px                     |
| `boxerklub-size-avatar-l`     | 96px → 128px                    |
| `boxerklub-size-container`    | fluid, capped at 1200px         |

### Global classes

Reusable component classes built on the tokens above, defined as plain
CSS in `style.css` — **not** Elementor v4's native "Global Classes" panel
(Site Settings → Global Classes), which is a separate system with its own
editor UI and data format. Classes defined here don't show up there and
can't be picked from that panel.

To apply one, select the element in Elementor, open the **Advanced** tab,
and type the class name into the **CSS Classes** field (a free-text field
on every element, independent of the Global Classes panel) — e.g. `card`,
or `card card-compact` to combine two:

| Class               | Used on                                     | Notes                                      |
| -------------------- | -------------------------------------------- | -------------------------------------------- |
| `card`               | Card container                               | Base card: padding, radius, shadow         |
| `card-media`         | Image/video inside a `card`                  | Bleeds to the card's edges                 |
| `card-compact`       | Card container, combined with `card`         | Tighter padding/gap variant                |
| `card-person`        | Portrait image inside a `card`               | Circular avatar (trainer/boxer profiles)   |
| `button-primary`     | Button widget                                | Filled button in accent, darkens on hover  |
| `button-secondary`   | Button widget                                | Outline button in primary, fills on hover  |
| `form-field`         | Input / textarea / select                    | Focus ring in the accent color             |
| `nav-link`           | Primary menu item                            | Hover state in the accent color            |
| `nav-link-active`    | Primary menu item, combined with `nav-link`  | Marks the current page                     |

## Local setup

1. Copy the environment file and adjust if needed:
   ```bash
   cp .env.example .env
   ```
2. Install WordPress core, Elementor and the Hello Elementor theme:
   ```bash
   composer install
   ```
3. Start the containers:
   ```bash
   docker compose up -d
   ```
4. Visit `http://localhost:8080` (or your configured `WP_PORT`) and complete the WordPress install wizard, **or** run it via WP-CLI:
   ```bash
   docker compose exec wpcli wp core install \
     --url="http://localhost:8080" \
     --title="Boxerklub" \
     --admin_user=admin \
     --admin_password=admin \
     --admin_email=admin@example.com \
     --path=/var/www/html
   ```
5. Activate Elementor and the theme:
   ```bash
   docker compose exec wpcli wp plugin activate elementor --path=/var/www/html
   docker compose exec wpcli wp theme activate boxerklub --path=/var/www/html
   ```

WordPress core is installed into `/wp` (composer, git-ignored); only `wp-content` is tracked in this repository, and within it only the custom `boxerklub` theme — plugins and the parent theme come from Composer, not git.

6. Import the starter content (placeholder pages, header/footer templates, nav menu) — see [`starter-kit/README.md`](starter-kit/README.md).

## Directory structure

```
composer.json              # WordPress core + Elementor + Hello Elementor via wpackagist
docker-compose.yml         # WordPress, MySQL, WP-CLI containers for local dev
starter-kit/                # Elementor kit export with placeholder pages/templates (see its README)
wp-content/
  themes/boxerklub/        # Custom child theme of Hello Elementor, wired for Elementor
```
