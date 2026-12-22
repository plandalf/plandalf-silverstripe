# Plandalf for Silverstripe CMS

Add a Buy button, a Checkout on the page or a Deadline timer with a shortcode or an optional Elemental block. Sellers need a [Plandalf account](https://plandalf.com). Checkouts are [Free for your first $2k in sales](https://plandalf.com/pricing). The module uses the [MIT licence](LICENSE).

## Install v1.0.0

Tested with CMS 6.3 and the CMS 5.4 development branch. Use a maintained, security-patched installation. From your project directory, install the [tagged release](https://github.com/plandalf/plandalf-silverstripe/releases/tag/v1.0.0).

```sh
composer config repositories.plandalf vcs https://github.com/plandalf/plandalf-silverstripe.git
composer require plandalf/silverstripe-plandalf:1.0.0
vendor/bin/sake dev/build flush=1
```

## Configure

Open Settings → Plandalf. Enter the host without a scheme, port or path. The default is admin.plandalf.dev. **Deadline timers need your shop's own Plandalf host.** Select Live or Test and save. Live is the default.

## Add a button

In the page editor, put the following shortcode in its own paragraph. Replace course with your Checkout link or slug. Save and publish the page.

```text
[plandalf_buy link="course" label="Join the course" frame="slideout" size="compact" align="center" class="button"]
```

Choose modal, slideout, bottom or fullscreen for frame. Sizes are standard, compact, wide and fullscreen. Align left, center or right. Add `timer="launch"` to apply a Deadline timer. Replace launch with your timer slug.

To show the Checkout directly or add a Deadline timer, use these shortcodes on separate lines.

```text
[plandalf_checkout link="course"]
[plandalf_timer timer="launch" frame="bar"]
```

Timer frames are inline, bar and banner. Both Checkout shortcodes accept `mode="test"` or `mode="live"` to override the site default.

On pages with an existing Elemental area, choose **Buy button**, **Checkout on the page** or **Deadline timer** from the block picker. Fill in Checkout link or Timer slug and save the block. Publish the page. No template changes are needed on pages already rendering that area.

## Test and go live

Add your site's address in Plandalf under Settings → Advanced → Test domains and connect a Stripe test account. **Without both the checkout is live even when you choose Test.** Choose Test and confirm the yellow Test mode strip before using a [test card](https://plandalf.com/docs/get-started/test-mode).

When ready, choose Live, remove any Test overrides and remove the public domain from Test domains. Publish and clear page and fragment caches after changes. Check the signed-out page and confirm the correct Checkout and price before sending customers there.

## Browser requests

The visitor's browser loads one async script from `https://<host>/js/plandalf-sdk.js` on pages with an element. **Load on every page** also includes it on ordinary pages without elements. This option starts off. The browser contacts Plandalf to run the elements. The module makes no server requests to Plandalf and stores no API key or account details. Sites with a content security policy should review the [required sources](https://plandalf.com/docs/help/troubleshooting#csp).

## Remove

Delete the shortcodes and blocks and publish the affected pages first. Otherwise shortcode text can remain visible. Run `composer remove plandalf/silverstripe-plandalf`, then `vendor/bin/sake dev/build flush=1` and clear cached pages.

## Development

Run `composer test` from the module directory for host, option and HTML rendering checks.
