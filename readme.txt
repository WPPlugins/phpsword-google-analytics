=== Pk Google Analytics ===
Contributors: phpsword
Donate link: https://pkplugins.com/
Tags: google analytics, analytics, tracking code, header footer, web statistics
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 4.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Easily add Google Analytics or other tracking codes to the header or footer of your WordPress website—no complex settings required.

== Description ==

The [Pk Google Analytics WordPress plugin](https://pkplugins.com/wordress-google-analytics/ "WordPress Plugin for Google Analytics") is a lightweight, fast-loading plugin that lets you add Google Analytics (including GA4) or other website tracking codes to your WordPress site in seconds. It is one of the simplest and easiest-to-use analytics plugins available, with no account connection, API keys, or complex setup required.

You can choose to insert your tracking code inside your site's header or footer, and you can enable or disable the tracking code at any time without deleting it.

The following analytics and tracking services are supported by this plugin:

* [Google Analytics](https://analytics.google.com/ "Google Analytics Official Website")
* Matomo (formerly Piwik)
* Clicky
* Cloudflare Web Analytics
* Crazy Egg
* Kissmetrics
* Open Web Analytics
* Mint
* Yahoo Web Analytics
* Clicktale
* Church Analytics
* Any other custom HTML/JavaScript tracking snippet

= Pk Google Analytics WordPress Plugin Features =

* Lightweight, secure, and fast-loading—adds zero frontend overhead when disabled.
* Simple and easy to use, with no complex menus or settings.
* Copy and paste your Google Analytics or third-party tracking code into the box and save.
* Choose whether to output your tracking code **Inside Header** (`wp_head`) or **Inside Footer** (`wp_footer`).
* Enable or disable the tracking code anytime without losing your saved snippet.
* Supports Google Analytics (GA4) and other popular analytics services.
* Compatible with WordPress 7.2, PHP 7.4+, PHP 8.x, and MySQL 8.

= How Does It Work? =

This plugin stores your tracking code and settings securely in your WordPress database using the WordPress Settings API. When a visitor loads a page on your website and the plugin is enabled, WordPress triggers your selected action hook—either `wp_head` (Inside Header) or `wp_footer` (Inside Footer)—and automatically outputs your tracking code across all posts, pages, categories, archives, and custom post types. When disabled, no frontend hook is loaded, keeping your website fast.

= Translations =

Currently, the plugin is available in English and is translation-ready (`phpsword-google-analytics` text domain).

= More Information and Support =

* [Homepage of Pk Google Analytics Plugin for WordPress](https://pkplugins.com/wordress-google-analytics/ "Pk Google Analytics Plugin Homepage")
* [More WordPress plugins by Pradnyankur Nikam](https://pkplugins.com/ "More WordPress Plugins by Pradnyankur Nikam")
* [Plugin support and help](https://pkplugins.com/wordress-google-analytics/ "WordPress Google Analytics Plugin Support and Help")

== Installation ==

This section describes **how to install and configure Google Analytics code on your WordPress website**.

= Install from the WordPress Admin Dashboard =

1. Log in to your WordPress admin dashboard, go to **Plugins > Add New**.
2. Enter **Pk Google Analytics** in the search bar.
3. Locate **Pk Google Analytics** by Pradnyankur Nikam in the search results.
4. Click **Install Now**, then click **Activate** once installation completes.

= Manual Installation =

1. Visit the [Pk Google Analytics WordPress plugin](https://wordpress.org/plugins/phpsword-google-analytics/ "WordPress plugin to add Google Analytics code") page and download Version 4.2 (`phpsword-google-analytics.zip`).
2. Log in to your WordPress admin panel and go to **Plugins > Add New > Upload Plugin**.
3. Click **Choose File**, select `phpsword-google-analytics.zip`, click **Install Now**, and then activate the plugin.

**OR**

1. Extract `phpsword-google-analytics.zip` and upload the `phpsword-google-analytics` folder to your website's `wp-content/plugins/` directory.
2. Go to **Plugins** in your WordPress admin panel and activate **Pk Google Analytics**.

= Configuration =

1. After activation, open the **Pk Analytics** menu in the left sidebar of your WordPress admin panel.
2. Paste your Google Analytics or third-party tracking code into the **Analytics Code** box.
3. Under **Enter Analytics Code**, select whether to place the code **Inside Header** or **Inside Footer**.
4. Under **Enable/Disable Analytics Code**, select **Enable** (or **Disable** to pause tracking).
5. Click **Save Changes**.

== Frequently Asked Questions ==

= Is this plugin free to use? =

Yes. This plugin is completely free to install and use on both personal and commercial websites.

= Is the plugin secure to use? =

Yes. The plugin uses the WordPress Settings API, capability checks (`manage_options` and `unfiltered_html`), input sanitization, and proper output escaping in the admin dashboard. If you discover a security issue, please contact us right away.

= Should I place my analytics code inside the header or footer? =

Most modern analytics tools—including Google Analytics 4 (`gtag.js`)—recommend placing the tracking code **Inside Header** so visits are recorded accurately even if a visitor leaves before the page finishes loading. If you prefer to load tracking scripts at the end of the page, choose **Inside Footer**.

= Can I add other websites' analytics or tracking codes using this plugin? =

Yes! You can paste tracking codes from other services (such as Matomo, Clicky, or Cloudflare Web Analytics) into the analytics code box and save your settings.

= What are the requirements to use this plugin? =

You need a WordPress website (WordPress 5.6 or higher, PHP 7.4 or higher) and an active Google Analytics or other tracking account.

= I have several WordPress websites. Can I track all of them using one installation? =

No, you need to install and configure the plugin on each WordPress website you want to track.

= Where can I view my analytics reports? =

You can view your detailed analytics reports directly in your [Google Analytics](https://analytics.google.com/ "Google Analytics Official Website") account (or the dashboard of your chosen analytics service). This plugin focuses strictly on inserting your tracking code cleanly and quickly.

= How do I temporarily turn off tracking? =

Go to **Pk Analytics** in your WordPress admin menu, select **Disable** under **Enable/Disable Analytics Code**, and click **Save Changes**. Your saved tracking code will remain stored until you enable it again.

= How can I deactivate or uninstall the plugin? =

Go to **Plugins > Installed Plugins** in your WordPress dashboard, click **Deactivate** under **Pk Google Analytics**, and click **Delete** if you wish to remove it.

= Have more questions? =

Your feedback and suggestions are very important to us. Please reach out through the WordPress support forum or the [plugin homepage](https://pkplugins.com/wordress-google-analytics/).

== Screenshots ==

1. Pk Google Analytics settings page

== Changelog ==

= 4.2 =
* Added tabbed navigation (**Plugin Settings** and **More Plugins**) to the admin dashboard.
* Added the API-powered **More Plugins** card showcase with featured image hover effects, interactive JavaScript "Learn More" button effects, 12-hour transient caching, conditional asset loading, and automatic exclusion of the active plugin.

= 4.1 =
* Released on 12 December 2026.
* Added compatibility for WordPress 7.2.
* Added a new radio option ("Enter Analytics Code:") to output tracking code either **Inside Header** (`wp_head`) or **Inside Footer** (`wp_footer`).
* Improved security with capability checks (`manage_options` and `unfiltered_html`), strict allowlist sanitization, and escaped admin UI output.
* Optimized frontend loading so no hooks are registered when tracking is disabled or empty.
* Updated plugin URL and improved readme documentation.

= 4.0 =
* Fourth version of the plugin released on 17 March 2026.
* Upgraded to support WordPress 6.9.4 and PHP 8.
* Added data sanitization for improved security.
* Fixed minor typos and improved code robustness.

= 3.0 =
* Third version of the plugin released on 31 July 2022.
* Fixed minor bugs and issues in the plugin.
* Added compatibility for WordPress 6.0.1.

= 2.0 =
* Second version of the plugin released on 29 November 2021.

= 1.0 =
* First version of the Pk Google Analytics WordPress plugin released on 30 October 2014.

== Upgrade Notice ==

= 4.2 =
Adds tabbed admin navigation and the new API-powered "More Plugins" showcase tab with conditional asset loading and transient caching.

= 4.1 =
Adds support for WordPress 7.2, header/footer placement selection, improved security, and faster loading. Existing installations default to footer placement for seamless backward compatibility.

= 1.0 =
First version of the Pk Google Analytics WordPress plugin released on 30 October 2014.

== Support and Feedback ==

* If you enjoy using Pk Google Analytics, please consider leaving a rating and review on WordPress.org.
* Feel free to test the plugin and mark your WordPress compatibility vote to help other users.
* For questions, bug reports, or feature requests, please reach out through our support forum or [plugin website](https://pkplugins.com/wordress-google-analytics/).

= License =

Pk Google Analytics is released under the GPLv2 (or later) license. You are free to download, install, and use this plugin on personal or commercial websites.
