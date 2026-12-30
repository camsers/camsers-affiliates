# Translations and multilingual sites

Included: English source strings, `languages/camsers-affiliates.pot`, Lithuanian `camsers-affiliates-lt_LT.po`/`.mo` and the editable `lt_LT.json` build source (excluded from the installable ZIP).

The domain matches the slug, `camsers-affiliates`. The header declares `/languages`; bundled paths are registered at `init` for ZIP/GitHub installs. WordPress-managed catalogs in `wp-content/languages/plugins/` can take precedence.

## Add a language

1. Create a translation from the POT using Poedit or a compatible editor.
2. Save `camsers-affiliates-LOCALE.po` and its compiled `.mo`, e.g. `camsers-affiliates-ru_RU.mo`, in `languages/` or WordPress's persistent plugin-language directory.
3. Select the matching site/user locale and check the settings and iframe title.

Standard WP-CLI commands:

```bash
wp i18n make-pot . languages/camsers-affiliates.pot --domain=camsers-affiliates --exclude=tests,tools,dist
wp i18n make-mo languages
```

`python3 tools/build.py` extracts the literal gettext functions currently used and regenerates Lithuanian. It fails on missing/obsolete Lithuanian entries. If future code introduces plural/context functions, extend the small extractor or use WP-CLI.

The copy script gets translated strings through escaped HTML data attributes, so it needs no separate JavaScript translation catalog.

## Scope

Settings follow the WordPress user's locale; the iframe title follows the active front-end locale. Settings are shared across languages. A multilingual plugin can switch the front-end locale through standard WordPress APIs.

The iframe is a separate Camsers document. This release does not pass a locale to the frame or add a Camsers translation adapter. Its contents follow the service's language setup. WPML/Polylang have not been end-to-end tested. Translation readiness does not mean every language is bundled.
