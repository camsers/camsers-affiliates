# Contributing

Keep this partner plugin small. Card selection, appearance, previews and refreshes belong to Camsers; UAP integrations belong to the Camsers site.

1. Describe an issue without credentials or visitor data.
2. Preserve saved settings and shortcode compatibility.
3. Validate inputs, escape output and use WordPress capabilities/nonces.
4. Wrap UI strings with gettext and the literal `camsers-affiliates` domain.
5. Update meaningful checks for changed behavior, the changelog and translations.
6. Run README.md's commands. Do not commit generated `dist/` archives.

For Lithuanian, edit `languages/lt_LT.json` and run the builder. For other languages use standard PO/MO tools. Do not claim translations are professionally reviewed unless they are.

Contributions use GPL-2.0-or-later. Do not add performer media, secrets or unlicensed assets. Report security issues privately as described in SECURITY.md.
