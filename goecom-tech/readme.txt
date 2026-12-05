=== GoEcom Tech ===
Contributors: goecom
Tags: e-commerce, woocommerce, elementor, one-column, two-columns, custom-logo, custom-menu, featured-images, threaded-comments, translation-ready
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.14.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Premium lightweight WooCommerce theme for Bangladeshi tech stores. Mobile-first, Elementor-ready, with built-in Quick Order popup checkout.

== Features ==
* WooCommerce optimized (shop, product, cart, checkout)
* AJAX add-to-cart + Quick Order popup checkout
* Mobile bottom navigation & sticky buy bar
* 6 custom Elementor widgets (Hero, Category Grid, Product Grid, Flash Sale, Promo Banners, Reviews)
* Elementor Pro Theme Builder support (header, footer, single, archive)
* Customizer for logo, colors, hero, promo banners
* Performance: critical CSS, deferred JS, image lazy-load, no jQuery cart

== Installation ==
1. Upload the .zip via Appearance > Themes > Add New > Upload Theme.
2. Activate.
3. Install required plugins: WooCommerce. Recommended: Elementor (free).
4. Customizer > GoEcom Tech to set logo, colors, hero text/image, promo banners.
5. Appearance > Menus to assign Primary, Mobile, Footer, and Mobile Bottom Nav locations.
6. Edit the homepage with Elementor: Pages > Home > Edit with Elementor. Search "GoEcom" to find the custom widgets.

== Editing with Elementor ==
* Apply page template "Elementor Full Width (GoEcom)" to remove side padding.
* Drag the GoEcom widgets from the panel (search: GoEcom).
* Header/Footer: Elementor Pro > Templates > Theme Builder.

== Changelog ==
= 1.14.0 =
* Fixed Quick Checkout popup abandoned/incomplete order capture by posting WooCommerce checkout-style data on popup close.
* Added native checkout form classes and update_order_review event support for abandoned cart/incomplete order plugins.

= 1.13.7 =
* Added manual product picker and drag/drop ordering for homepage product sections.
* Improved quick checkout/add-to-cart compatibility with BizMotion-style API plugins.
* Removed cart/checkout template overrides so WooCommerce and Elementor stay compatible.

= 1.4.0 =
* Fixed Order Now buttons on product cards and single products.
* Added professional quick checkout popup, cart page, checkout page, and responsive product gallery fixes.
* Improved WooCommerce page styling and mobile responsive behavior.

= 1.2.0 =
* Added Elementor support (6 custom widgets, theme builder locations, full-width template).
* Added Quick Order popup checkout.

= 1.0.0 =
* Initial release.
