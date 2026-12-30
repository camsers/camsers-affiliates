# Camsers Affiliates

Embed one responsive Camsers webcam card on a WordPress page or in a widget area, using the affiliate username you choose.

**Version:** 1.0.0 · **WordPress:** 6.0+ · **PHP:** 7.4+ · **License:** GPL-2.0-or-later

Camsers is an adult service intended for adults only. No performer media is bundled with the plugin: the published embed loads its content from Camsers.

## Setup

1. Install `camsers-affiliates-1.0.0.zip` and activate it.
2. Open **Settings → Camsers Affiliates**.
3. Choose a category and enter the Camsers affiliate username to use.
4. Save and place this in a Shortcode block or a widget area:

```text
[camsers_affiliate_card]
```

For a narrower sidebar:

```text
[camsers_affiliate_card max_width="265"]
```

The maximum is clamped to 240–480 px. The iframe can shrink to its container and keeps a 4:3 aspect ratio. Only the first valid instance per page is rendered, including widgets.

## How it works

The plugin stores a category ID and username. It requests category names only in its settings/validation workflow, with a ten-minute cache. On public pages it emits an iframe. Camsers selects and renders the actual card, including media and room availability.

Following a room link opens Camsers with `?re=USERNAME`. There is no hidden developer affiliate ID. The username's format is validated; affiliate eligibility, clicks and commissions are handled by Camsers.

Partners do not need UAP, VideoWhisper, WooCommerce or an API key. This repository does not add UAP menus or contain the Camsers server-side renderer.

## External content and privacy

Opening the settings page requests categories from Camsers. Publishing the shortcode lets visitors load an external iframe and service resources. Camsers receives the visitor IP, request information, category and username. See [the full disclosure](docs/PRIVACY.md) and review your site's consent arrangements. Disclose the affiliate relationship beside the card.

- [Affiliate program](https://camsers.com/affiliates/)
- [Service terms](https://camsers.com/terms-of-use)
- [Privacy policy](https://camsers.com/privacy-policy-2)

## Languages

Standard WordPress gettext is used (`camsers-affiliates`, `/languages`). English is the source language; Lithuanian and a POT template are included. See [translation instructions](docs/TRANSLATIONS.md).

The settings follow the WordPress user's language; the iframe title follows the active front-end locale. Translating the plugin does not translate the remote card, whose language is managed on Camsers. No dedicated WPML or Polylang integration is claimed as tested.

## Development

No Composer, npm or minification build is required. Sources are readable.

```bash
php tests/smoke.php
node --check assets/js/admin.js
python3 tools/build.py
```

The builder checks translation coverage, generates POT/PO/MO files and creates `dist/camsers-affiliates-1.0.0.zip` with a single `camsers-affiliates/` root. Development files are excluded. CI runs PHP 7.4/8.4 syntax and smoke checks and builds an artifact; it does not publish or deploy anything.

See [releases](docs/RELEASING.md), [WordPress.org submission](docs/WORDPRESS-ORG.md), [validation scope](docs/VALIDATION.md), [changelog](CHANGELOG.md), [contributing](CONTRIBUTING.md) and [security](SECURITY.md).

## License

GPL version 2 or later; full GPLv2 text in [LICENSE](LICENSE). Service terms govern Camsers separately and do not replace this plugin's license.
