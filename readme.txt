=== Camsers Affiliates ===
Tags: affiliate, webcam, shortcode, embed
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed one responsive Camsers webcam card with your chosen affiliate username.

== Description ==

Camsers Affiliates lets a WordPress site owner embed one responsive Camsers webcam preview card on a page or in a widget area. Choose a category, enter a Camsers affiliate username and place the shortcode where the card should appear.

* One card per page, including widget areas.
* Responsive 4:3 frame, up to 480 px wide, with an optional custom maximum.
* Webcam categories supplied by Camsers.
* Room links use the configured username for affiliate attribution on Camsers.
* Preview media, availability and card presentation are managed by Camsers.
* Translation-ready WordPress settings and iframe title; Lithuanian translation included.

Camsers is an adult service intended for adults only. Publish the card only on sites and pages appropriate for that content. This plugin is not an age-verification system.

An active Camsers affiliate account is needed to earn commissions. Partners do not need Ultimate Affiliate Pro, VideoWhisper, WooCommerce or an API key. The plugin does not create accounts or verify affiliate eligibility.

== Installation ==

1. Upload the installable ZIP through Plugins > Add New > Upload Plugin, or place the camsers-affiliates folder in wp-content/plugins/.
2. Activate Camsers Affiliates.
3. Open Settings > Camsers Affiliates.
4. Choose a webcam category and enter the Camsers affiliate username to use. Save.
5. Copy [camsers_affiliate_card] into a Shortcode block on a page or in a widget area.

If the shortcode is used more than once, only the first valid card is rendered. A widget may be rendered before the main page content.

For a maximum width between 240 and 480 px, use [camsers_affiliate_card max_width="265"]. The frame can shrink below that maximum to fit its container.

Disclose the affiliate relationship next to the card. If your site requires consent before third-party embeds load, configure your consent solution to block this iframe until consent is given.

== Frequently Asked Questions ==

= Do partners need UAP or VideoWhisper? =

No. Those systems belong to Camsers, not to the partner website. Partners only need this plugin and their chosen Camsers affiliate username.

= Does a card impression register an affiliate click? =

The iframe receives the username to prepare room links. The re referral parameter is added to the room links followed to Camsers. Attribution, eligibility and commission rules are handled by Camsers. Verify a real outbound click in your Camsers Affiliate Portal before promotion.

= Where are the design and refresh interval configured? =

The max_width shortcode attribute controls maximum frame width. Card appearance, content selection and refresh timing are controlled by Camsers. The partner plugin has no extra refresh timer.

= Does it support translations and multilingual websites? =

Settings use the WordPress user's locale; the iframe title uses the active front-end locale. All plugin-owned strings use the camsers-affiliates text domain. English source text, a POT template and Lithuanian PO/MO files are included. Add other translations with standard WordPress tools. No dedicated WPML/Polylang integration has been tested. The iframe is a separate Camsers document: translating this plugin does not translate the remote card.

= Why can the card be empty? =

Check saved settings, service availability, consent/content-security restrictions and whether the visitor can see an eligible room under Camsers location and visibility rules.

= What happens on deactivation or deletion? =

Deactivation keeps settings. Deleting the plugin through WordPress removes its local settings and category cache, not Camsers accounts, referrals or earnings. Remove unused shortcodes from content yourself.

== External service ==

This plugin depends on Camsers at https://camsers.com/.

Opening its settings page requests category IDs/names from https://camsers.com/wp-json/camsers-affiliates/v1/categories. Saving valid settings may request that endpoint when the ten-minute cache expires. Requests send the server IP and normal HTTPS information with a CamsersAffiliates/version user agent. The plugin does not intentionally send the partner site's URL, administrator details or WordPress password. No server-side category request is made during ordinary front-end rendering.

When the browser loads the lazy iframe, it requests https://camsers.com/affiliate-card/ with the category ID and affiliate username. Camsers receives the visitor IP, browser request information and those parameters. Location rules, preview assets, additional resources, cookies/storage and refreshes are handled by Camsers. The initial iframe request uses referrerpolicy="no-referrer"; this is not a guarantee that the service makes no further requests or uses no storage.

Room links open Camsers with the chosen username in the re parameter. There are no hidden developer affiliate IDs or admin advertising links.

Locally, the plugin stores a category and username in a WordPress option and caches category IDs/names in a transient for ten minutes. It does not store visitor profiles locally.

Service: https://camsers.com/
Affiliate program: https://camsers.com/affiliates/
Terms: https://camsers.com/terms-of-use
Privacy policy: https://camsers.com/privacy-policy-2

== Changelog ==

= 1.0.0 =
* Added bundled translation loading, a POT template and Lithuanian PO/MO translations.
* Moved the settings-only copy script into a local JavaScript file.
* Documented external requests, referral links, privacy and multilingual behavior.
* Added suggested privacy-policy text and uninstall cleanup.
* Added GPL license text, GitHub documentation, checks and a reproducible builder.
* Preserved existing shortcode, settings, single-card behavior and width limits.

= 0.1.4 =
* Optional max_width attribute and one card per page.

= 0.1.3 =
* Copy shortcode button and copy feedback.

= 0.1.2 =
* Settings instructions and copyable shortcode; clarified username attribution.

= 0.1.1 =
* Settings link in the Plugins list.

= 0.1.0 =
* Initial test release.

== Upgrade Notice ==

= 1.0.0 =
Translation-ready distribution package. Existing settings and shortcodes are retained. This update does not change the Camsers server-side refresh interval.
