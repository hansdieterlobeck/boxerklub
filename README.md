# Boxerklub

WordPress site for the Boxerklub, built around the [Elementor](https://elementor.com/) page builder (v4).

## Stack

- WordPress core + plugins/themes managed via **Composer** ([wpackagist](https://wpackagist.org/))
- **Elementor v4** plugin + **Hello Elementor** base theme
- Custom `boxerklub` child theme in `wp-content/themes/boxerklub`
- Local dev via **Docker Compose** (WordPress + MySQL + WP-CLI)

## Design system

Colors, typography, spacing and component styles (cards, buttons, form
fields, nav links) are maintained **natively in Elementor** — Site
Settings → Variables for the design tokens, Site Settings → Global
Classes for the reusable component styles — directly on the live site,
not in theme code. See [`design-system-export/README.md`](design-system-export/README.md)
for the authoritative, versioned snapshot of both (43 Variables, 26
Global Classes).

`wp-content/themes/boxerklub/style.css` only sets base element styles
(`body`, `h1`-`h6`, `a`) using the same Variable names Elementor renders
on `:root` (e.g. `var(--color-primary, #17658a)`), each with a static
fallback so non-Elementor markup (like `index.php`'s fallback loop) still
renders correctly before Elementor has compiled the Kit's CSS.

On first activation, `boxerklub_seed_elementor_global_variables()` in
`functions.php` writes the bundled `wp-content/themes/boxerklub/global-variables.json`
(a copy of the real `_elementor_global_variables` Kit postmeta) into the
active Kit, so a fresh install gets the real Variables without a manual
import step — but never overwrites them if the Kit already has any.
**Global Classes are not seeded this way** — import `design-system-export/`
manually as documented there.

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
design-system-export/       # Snapshot of the live site's real Variables + Global Classes (see its README)
wp-content/
  themes/boxerklub/        # Custom child theme of Hello Elementor, wired for Elementor
```
