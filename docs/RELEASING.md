# Releases

## GitHub

Create the repository under the actual owner and copy this repository's contents to its root. Do not publish the outer handoff folder or put another plugin folder around the source. README.md uses relative links and does not invent a repository URL.

1. Review code, service links, privacy disclosure, SECURITY.md's private reporting route and the validation checklist.
2. Run syntax/smoke checks, check translations and run `python3 tools/build.py`.
3. Commit the reviewed source; tag it `v1.0.0` after acceptance testing.
4. Create a GitHub release with CHANGELOG.md's notes and attach `dist/camsers-affiliates-1.0.0.zip` as the installable asset.

GitHub's automatic source archive is for development; use the attached installable ZIP for WordPress users. This package's workflow only checks/builds; it does not push tags, publish releases, update SVN or use credentials.

## Later versions

Update the plugin header, VERSION constant, readme stable tag, changelog and documentation. The builder rejects mismatched header/constant/readme versions. Regenerate catalogs and rebuild. Keep source snapshots for released versions. Retain existing saved settings and shortcodes unless a migration is explicitly documented.

## WordPress.org

Follow WORDPRESS-ORG.md. The directory's SVN is for releases, not routine development. Use `trunk/` for the plugin files, `tags/VERSION/` for each published release and top-level `assets/` for optional directory artwork. GitHub tests/docs/tools do not need to be copied to the distributed runtime. Never include tokens or credentials in GitHub, SVN or ZIP files.

The installed partner plugin has no custom GitHub updater. Updates installed from GitHub are manual unless WordPress.org later hosts the same approved slug or the owner separately configures an updater. Do not add an external updater to a WordPress.org build.
