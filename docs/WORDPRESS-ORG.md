# WordPress.org submission

## Assessment

Adult-related plugins are listed in the WordPress.org directory, including an adult affiliate plugin. This is evidence against a blanket category ban, not a promise that Camsers Affiliates will be approved. Reviewer discretion, service behavior and all current guidelines still apply. WordPress.com hosting policies are separate from WordPress.org directory rules.

This plugin is an interface to a substantial external service: Camsers supplies room selection, availability, previews and rendering. Its own PHP/JS is readable and GPL-licensed. It has no trial/paywall, hidden affiliate ID, credential requirement, auto-updater, admin iframe or bundled explicit media. Category requests, embeds and referral links are disclosed. Owners deliberately configure and insert the advertising shortcode.

Potential review questions include consent for the external service, affiliate disclosures, the adult service itself, public service policies and whether the integration has sufficient functionality. Do not conceal the service's nature or guarantee approval. Ask `plugins@wordpress.org` about unclear policy questions if needed; no email has been sent as part of preparing this package.

## Before submitting

1. Add the actual WordPress.org owner's username to `Contributors:` in readme.txt. Do not guess it or use a Camsers login unless it is also the real WordPress.org ID.
2. Test this release on WordPress and set `Tested up to:` to the tested major/minor version. It is intentionally omitted from the prepared readme rather than falsely claiming a full WordPress test.
3. Verify the service terms/privacy links and the actual cookies/network behavior of the deployed iframe. Service-side changes are outside this partner ZIP.
4. Run the official Plugin Check on a test WordPress installation and resolve relevant findings. Run the official readme validator. These tools have not been run here.
5. Use neutral directory screenshots/artwork if adding them; do not bundle performer photos or copy unlicensed service assets. Artwork is optional and not included in this package.
6. Submit the installable `dist/camsers-affiliates-1.0.0.zip`, not the full development bundle, through the official form while logged in as its intended owner.

The proposed slug is `camsers-affiliates`, not an already assigned directory listing. There is no fabricated WordPress.org plugin URL, SVN access or approved status in this package. After approval, follow the current directory instructions for `trunk/`, `tags/1.0.0/` and top-level SVN `assets/`. Keep WordPress.org and GitHub releases aligned.

## Sources checked on 2026-11-21

- [Detailed Plugin Guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/), especially external services, privacy, branding, affiliate disclosure and reviewer discretion.
- [Directory's adult tag](https://wordpress.org/plugins/tags/adult/) — examples, not a binding ruling for a new submission.
- [Plugin readmes](https://developer.wordpress.org/plugins/wordpress-org/how-your-readme-txt-works/).
- [Plugin internationalization](https://developer.wordpress.org/plugins/internationalization/how-to-internationalize-your-plugin/).
