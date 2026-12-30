# Validation scope

This document distinguishes preparation checks from a live WordPress acceptance test. No new release has been installed on a partner site or submitted to WordPress.org by this preparation task.

## Automated checks included

- PHP syntax validation and functional smoke tests using a small WordPress API test double.
- Settings validation, arbitrary valid affiliate usernames, unsafe/unknown inputs and remote-category failure/cache handling.
- Front-end markup, width bounds, one-card rendering, iframe endpoint and safe username encoding.
- No category request during ordinary shortcode rendering; admin JavaScript scoped to this settings page.
- Translation registration timing and catalogs; Lithuanian MO parsing and complete string coverage.
- Local JavaScript syntax and copy-button success/fallback behavior.
- Uninstall cleanup limited to this plugin's option/transient, including network iteration.
- Installable ZIP contents, matching versions, no development/test files and deterministic rebuilds.

The prepared release is locally checked with PHP 8.4. CI is configured for PHP 7.4 and 8.4 but is not claimed to have run on GitHub. The minimum PHP version remains 7.4; adding a CI matrix is not the same as running that runtime locally.

## Acceptance before public release

1. Install/upgrade on a test WordPress site. Existing 0.1.4 category/username must remain.
2. Test Settings in English and Lithuanian, including Copy shortcode and category-service errors.
3. Test page and widget embeds, narrow/mobile containers and duplicate shortcodes.
4. Follow a real room link from a separate partner site and verify the correct affiliate click in Camsers. Confirm impressions alone are not recorded as clicks by the deployed service.
5. Check allowed/blocked visitor locations and empty categories without leaking private rooms.
6. Inspect actual third-party requests/cookies and any consent-manager blocking.
7. Check deactivation/reactivation and deletion on a disposable test site. Do not uninstall on production just to test cleanup.
8. Run the official Plugin Check and readme validator. Set the actual contributor ID and tested WordPress version before submission.

The remote card's media-loading flash and PPV refresh interval are separate Camsers-side work, not changed or validated by this release.
