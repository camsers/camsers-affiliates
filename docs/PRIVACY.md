# External service and privacy

Technical disclosure for site owners, not a replacement for service policies or a claim of legal compliance.

| Trigger | Request / information |
| --- | --- |
| Open settings | Server GET to `https://camsers.com/wp-json/camsers-affiliates/v1/categories`; server IP and normal HTTPS information, with `CamsersAffiliates/1.0.0` as user agent. |
| Save valid settings after cache expiry | May request the same endpoint for validation. |
| Render shortcode | Emits a lazy iframe; no server-side category request here. |
| Browser loads iframe | GET to `https://camsers.com/affiliate-card/?category=ID&affiliate=USERNAME`; visitor IP, browser request information, category and username reach Camsers. |
| Service loads/refreshes card | Assets, further requests, cookies/storage and timing are managed by Camsers. |
| Follow room link | Opens Camsers with the `re` referral parameter; attribution is handled there. |

The initial iframe request uses `referrerpolicy="no-referrer"`. This is not a cookie blocker or an iframe-wide ban on later requests. A browser may send existing Camsers cookies according to its policies.

The plugin does not intentionally send the partner URL, WordPress credentials or administrator email in category requests. It has no local analytics or visitor-profile database. WordPress filters and the remote service can affect actual requests.

`camsers_affiliates` stores category/username; `camsers_affiliates_categories` caches category IDs/names for ten minutes. Deactivation preserves them. WordPress deletion removes these values (across sites on a network uninstall), not Camsers accounts or earnings. It does not remove post shortcodes or external page caches.

Suggested text is added to WordPress's Privacy Policy guide. Adapt it to your site; configure a consent manager if embeds must wait for consent. No consent platform or age gate is automatically configured.

- [Service](https://camsers.com/)
- [Terms](https://camsers.com/terms-of-use)
- [Privacy policy](https://camsers.com/privacy-policy-2)

Keep these links current. No hidden developer affiliate ID is added to admin links, readmes or the frame.
