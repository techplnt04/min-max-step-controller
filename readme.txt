=== Min Max Step Controller ===
Contributors: techplnt, phpcoderhannan
Tags: woocommerce, quantity, min quantity, max quantity, step quantity, quantity control
Requires at least: 5.0
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

== Description ==
Min Max Step Controller for WooCommerce allows you to set **minimum quantity**, **maximum quantity**, and **step/increment value** for products in your WooCommerce store.

This plugin gives full control over product quantity input—ensuring customers purchase within your required limits. It works best for wholesale stores, bulk product stores, or stores that need fixed quantity increments.

You can set rules globally or override them on a per-product basis.

### ✨ Features
- Set **global min quantity** for all products.
- Set **global max quantity** for all products.
- Set **global step value** (e.g., allow purchase only in steps of 5, 10, 20).
- Override settings on individual products.
- Automatically controls product quantity input on product pages & cart.
- Works with all modern WooCommerce themes.
- Lightweight and performance-optimized.

### 💼 Use Cases
- Wholesale stores (e.g., minimum quantity 10)
- Bulk item sales (e.g., step quantity 5)
- Limit purchases for special items
- Force customers to buy predefined order quantities

== Installation ==
1. Upload **min-max-step-controller** folder to `/wp-content/plugins/`.
2. Activate the plugin from **Plugins → Installed Plugins**.
3. Go to **WooCommerce → Settings → Min/Max Step** to configure global rules.
4. Edit any product → Product Data → Min/Max Step tab to set product-specific rules.

== Frequently Asked Questions ==

= Does this plugin work with all themes? =
Yes. It works with any WooCommerce-compatible theme.

= Can I override global settings on a per-product basis? =
Yes. Each product has its own Min/Max Step settings panel.

= Does this plugin modify WooCommerce core files? =
No. It only uses safe WooCommerce hooks.

= Does it support variations? =
Product-level settings apply to variations if WooCommerce supports it. Variation-specific support can be added on request.

== Screenshots ==
1. Global settings page
2. Product-level min/max/step settings
3. Quantity field with custom step control on product page

== Changelog ==

= 1.0.0 =
* Initial release  
* Global min/max/step settings  
* Per-product overrides  
* Frontend validation on product page & cart  

== Upgrade Notice ==
= 1.0.0 =
First stable release.

