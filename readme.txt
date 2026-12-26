=== HDWebmobile Spin & Win ===
Contributors: htrxuan
Donate link: https://paypal.me/htrxuan/20
Tags: spin wheel, discount popup, gamification, exit intent, email capture
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.8
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A discount-wheel popup that collects emails, with real page targeting, one spin per email enforced on the server, and coupons tied to the winner.

== Description ==

HDWebmobile Spin & Win shows visitors a spinning-wheel popup that awards a real, single-use WooCommerce coupon. Spins are limited per email address on the server (not just a cookie), the popup only ever appears on the pages you choose, and the winning code is revealed right in the popup — no need to go check email.

= Key Features =
* Server-enforced one spin per email address, not just a browser cookie
* Real page targeting: all pages, homepage only, shop & product pages, or specific page IDs — the popup has zero footprint on pages you didn't target
* Winning code shown instantly in the popup; a backup copy is also emailed via a real WooCommerce transactional email (customizable under WooCommerce > Settings > Emails)
* 8 configurable weighted prize segments — percent off, fixed amount off, free shipping, or "no prize" — each with its own probability weight
* Delay-based or exit-intent popup trigger
* Configurable coupon expiry
* Cookie-based frequency capping so returning visitors aren't nagged repeatedly

= Scope & Limitations =
* Exactly 8 fixed prize segments — not an open-ended add/remove list
* One trigger mode active at a time: delay-based OR exit-intent, not both simultaneously
* The frequency-cap cookie is a courtesy to avoid annoying repeat visitors — clearing cookies only re-shows the popup, it never grants a second coupon, since spin eligibility is enforced server-side per email
* No double opt-in and no email marketing platform integration (Mailchimp, Klaviyo, etc.) in this version
* No built-in A/B testing or analytics/conversion dashboard

= Enjoying this plugin? =
If it helps your site, please consider [leaving an honest review on WordPress.org](https://wordpress.org/support/plugin/hdwebmobile-spin-and-win/reviews/#new-post) -- it helps other WordPress users find it. Found a problem or have an idea? Please [open a support topic](https://wordpress.org/support/plugin/hdwebmobile-spin-and-win/) first so it can be fixed.

= Need help with your store? =
This plugin is made by [HD Web Mobile](https://hdwebmobile.com/), a small WordPress and WooCommerce studio. If you'd like it set up or customised for your site, or your site has a speed, checkout or PHP update problem, there are [fixed-price fixes and custom work](https://hdwebmobile.com/pricing/). Questions about the plugin itself are always answered for free here in the support forum.

== External services ==

This plugin can connect to the WordPress.org Plugin Directory API (api.wordpress.org), but only after an administrator clicks "Look up on WordPress.org" on the WooCommerce > HDWebmobile page. The lookup asks which plugins by the author "htrxuan" are listed on WordPress.org, so newly released HDWebmobile plugins can be installed from that page. It runs at most twice a day, only while an administrator who can install plugins views that page, and it can be turned off again with "Stop looking up". The request contains only the author name, plus the information WordPress sends with every request (your site's address and WordPress version in the user agent). No store, order or customer data is sent. WordPress.org privacy policy: https://wordpress.org/about/privacy/

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/hdwebmobile-spin-and-win` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress. WooCommerce must already be installed and active.
3. Configure your prize segments, trigger, targeting, and coupon settings under WooCommerce > Spin & Win.

== Frequently Asked Questions ==

= Does it work with High-Performance Order Storage (HPOS)? =
Yes. The plugin declares HPOS compatibility and uses the WooCommerce order API, so it works with both HPOS and the older posts-based order storage.

= Does it work with the block-based Cart and Checkout? =
Yes. The prize is a normal WooCommerce coupon, which works in the block-based and the classic Cart and Checkout.

= Will it work with my theme? =
The spin wheel popup is added to the page footer with its own small stylesheet, so it works with classic and block themes alike.

= Does it send data to external services? =
No store, order or customer data is sent anywhere, and there is no tracking. The only remote request is an optional WordPress.org plugin lookup that an administrator can turn on; see the External services section.

== How to Use ==

= 1. Open the settings screen =
Go to **WooCommerce > Spin & Win** in your admin menu (see Screenshot 1). This one screen controls everything: whether the popup is on, when it appears, where it appears, and what it can give away.

= 2. Turn it on =
Tick **Enable Spin & Win**. Nothing shows on your site until this is checked.

= 3. Choose when the popup appears =
Under **Trigger & Targeting**, pick one:

* **After a delay of _N_ seconds** — the popup opens automatically once a visitor has been on the page for that long.
* **On exit intent** — the popup opens when the visitor's mouse moves toward the browser's close/tab bar, signalling they're about to leave.

Only one of these is active at a time.

= 4. Choose where it appears =
Still under **Trigger & Targeting**, set **Show on** to one of:

* **All pages** — every page of the site.
* **Homepage only**
* **Shop & product pages** — the shop archive, product categories, and single product pages.
* **Specific page IDs** — list exactly which pages, nothing else.

On any page that isn't targeted, the popup adds no HTML, CSS, or JS at all — it isn't just hidden, it's simply never sent to the browser.

= 5. Set the frequency cap and coupon expiry =
* **Don't re-show for (days)** — once a visitor closes or completes the popup, this is how many days before it can appear to them again in the same browser. This is a courtesy so people aren't nagged; it does not by itself control how many prizes someone can win (see below).
* **Coupon expires after (days)** — how long a won coupon stays valid for after it's issued.

= 6. Configure the 8 prize segments =
The wheel always has exactly 8 segments (see the **Prize Segments** table in Screenshot 1). For each one you can set:

* **On** — untick to disable a segment; disabled segments are never picked and don't need a Label.
* **Label** — the text shown on the wheel and in the result (e.g. "15% OFF").
* **Type** — Percent off, Fixed amount off, Free shipping, or No prize.
* **Amount** — the percent or fixed amount (ignored for Free shipping / No prize).
* **Weight** — how likely this segment is to be picked, relative to the other enabled segments. A segment with weight 20 is twice as likely to be picked as one with weight 10. Use **No prize** segments with a real weight (like "Try Again" or "So Close!") to control your overall win rate — set their weight higher to give away fewer prizes, or lower/zero to give away more.

Click **Save Changes** when done.

= 7. What your visitors see =
A visitor lands on a targeted page, and after the delay (or on exit intent) the wheel popup opens (Screenshot 2). They enter their email and click **Spin the Wheel**. The wheel spins and stops on whatever segment the server already picked — win or lose, the result and, if they won, the discount code appear immediately in the popup with a one-click copy button (Screenshot 3). There's no need to check email to get the code, though a backup copy is also sent automatically via a WooCommerce email (customizable under WooCommerce > Settings > Emails > "Prize Won").

= 8. One spin per email — enforced on the server =
Each email address can only ever win (or lose) once. This is checked against your actual coupon records on the server, not a cookie — so clearing cookies, using a different browser, or private/incognito mode does not grant a second spin to the same email.

= 9. Where the coupons go =
Every prize coupon Spin & Win creates is a normal WooCommerce coupon, visible under **WooCommerce > Coupons**, with the discount type/amount, a 1-use limit, an expiry date, and the winning email attached — so you can look up or manually adjust any winner's coupon the same way you would any other coupon.

== Screenshots ==

1. The Spin & Win settings screen — trigger, targeting, frequency cap, coupon expiry, and the 8-segment prize table.
2. The spin-wheel popup as a visitor sees it, before entering their email.
3. The instant result reveal after spinning, showing the won discount code with its one-click copy button.

== Changelog ==

= 1.0.8 =
* Fix: the popup no longer opens while the visitor is typing or choosing something elsewhere on the page. It waits until they are done.

= 1.0.7 =
* Security: one spin at a time per email address. Please update.

= 1.0.6 =
* New: an optional "Look up on WordPress.org" button on the WooCommerce > HDWebmobile page. When an administrator turns it on, newly released HDWebmobile plugins can be installed from that page. It is off by default; see External services in this readme.

= 1.0.5 =
* Improved: on the WooCommerce > HDWebmobile page, other HDWebmobile plugins that are on WordPress.org open WordPress's own plugin details window, where they can be installed. Plugins that are installed but inactive can be activated from their card.

= 1.0.4 =
* Security: prize coupons are now restricted to the email address that won them.
* Security: spins are limited per visitor connection per day (3 by default, filter `hdspin_max_spins_per_ip_per_day`).
* New: "Show the code on screen" setting. Untick it to send prize codes by email only.
* Improved: the WooCommerce > HDWebmobile page is now a searchable card grid, with one plugin at a time in its own view. Its styles and scripts load only on that page.
* Declares compatibility with the WooCommerce Cart and Checkout blocks.
* Version 1.0.3 was never published on WordPress.org; its changes ship in this release.

= 1.0.2 =
* The WooCommerce > HDWebmobile Overview page now has a short introduction to Store Guardian, a separate paid plugin that test-buys from your checkout every hour. It is hidden once Store Guardian is active. No changes to this plugin's own features.

= 1.0.1 =
* Confirmed compatibility with WordPress 7.1.
* Renamed the internal hub-coordination class to a plugin-specific name for WordPress.org naming-convention compliance. No functional changes.

= 1.0.0 =
* Initial release: 8-segment weighted wheel, server-enforced one-spin-per-email, real page targeting, instant on-screen code reveal with backup email, delay/exit-intent trigger, cookie frequency cap, configurable coupon expiry.

== Upgrade Notice ==

= 1.0.8 =
The popup no longer interrupts visitors who are filling in a field.

= 1.0.7 =
Security: one spin at a time per email address. Please update.

= 1.0.4 =
Security release: prize coupons are now tied to the winning email address, and spins are rate-limited per visitor. Update recommended.
