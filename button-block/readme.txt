=== Button Block – Stylish buttons that get more clicks ===
Contributors: bplugins, abuhayat, charlescormier, freemius
Donate link: https://www.buymeacoffee.com/abuhayat
Tags: block, multi-functional button, download button, link button, Gutenberg block
Requires at least: 6.5
Tested up to: 7.2
Stable tag: 1.3.1
Requires PHP: 7.4
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Get multi-functional buttons

== Description ==

[**Demos**](https://bplugins.com/products/button-block/) | [**Buy Now**](https://bplugins.com/products/button-block/pricing/) | [**Demo**](https://bplugins.com/products/button-block/#demo)

https://youtube.com/watch?v=XzyKjtThVoo

Get multi-functional buttons. The Button Block plugin comes up with many useful styling options that make you happy to build responsive, interactive, stylish buttons in a few clicks.


### Features of Button Block

- **Download**: Download files with this button easily.

- **Icon**: Add icon with button text.

- **Tooltip**: Show tooltip text on button hover.

- **Size**: Make the button small, medium, large, extra large also full width.

- **3D**: Make button 3D with just single click.

- **Animation**: Lots of animation style with duration.

- **Shortcode**: Save a button once and place it anywhere with a shortcode.

- **Hide Menu**: Hide Button block option from admin menu.

- **Hide on Devices**: On WordPress 7.0 and later, hide the button on desktop, tablet or mobile with the Hide option WordPress gives every block.


### Premium Features of Button Block

- **Popup Action**: Use the button as a popup trigger.

- **rel Attribute**: Add the rel/relation attribute to the anchor link.

- **referrer-policy Attribute**: Add the Referrer Policy attribute to the anchor link.

- **Download File Name**: For the download, enter a custom name for the download file.

- **Icon Position**: Set the icon position to the left or right.

- **Tooltip Position**: Choose a different position for the tooltip.

- **Popup Content**: Show Image, Audio, Video, Block Content, Document(.pdf, .doc, .docx, .xls, .xlsx), and Iframe.

- **Security Features**: Protect a button behind a login, a password, or an email. The link is delivered only after the visitor passes the check.

- **Email Leads**: Collect the emails an email protected button captures, and browse them from the admin.


### How to use Button Block
Getting started is easy.

https://youtube.com/watch?v=7AsT69P2bMk

**Step by Step Setup**
- First, install the Button Block plugin
- Add the Button Block from the block category called "Widgets" in the Gutenberg editor.
- You can change block settings from the right-side settings sidebar.
- Enjoy!

* For installation help click on Installation Tab


= Feedback =
- Did you like this plugin? Dislike it? Have a feature request? [Please share your feedback with us](mailto:support@bplugins.com 'Send feedback')


### Check out our other WordPress Plugins-

[**Html5 Video Player**](https://bplugins.com/products/html5-video-player/) – Display videos as single and playlist in multiple skins.

[**PDF Poster**](https://bplugins.com/products/pdf-poster/) – Display/Embed PDF files with different styles.

[**Html5 Audio Player**](https://bplugins.com/products/html5-audio-player/) – Listen audios with awesome visuals.

[**StreamCast**](https://bplugins.com/products/streamcast-radio-player/) – Customizable radio player with different skins.

[**3D Viewer**](https://bplugins.com/products/3d-viewer/) – Embed 3D models and 3D products with interaction.

[**Advanced Post Block**](https://bplugins.com/products/advanced-post-block/) – Show posts and custom posts in different layouts.


== Installation ==

= From Gutenberg Editor: =
1. Go to the WordPress Block/Gutenberg Editor
2. Search For **Button Block**
3. Click on the **Button Block** to add the block

= Download & Upload: =
1. Download the **Button Block** plugin (*.zip file*)
2. In your admin area, go to the Plugins menu and click on **Add New**
3. Click on **Upload Plugin** and choose the **`button-block.zip`** file and click on **Install Now**
4. Activate the plugin and Enjoy!

= Manually: =
1. Download and upload the **Buttons Block** plugin to the **`/wp-content/plugins/`** directory
2. Activate the plugin through the Plugins menu in WordPress


== Frequently Asked Questions ==

= Is Button Block free? =

Yes, Button Block is a free Gutenberg block plugin.

= Does it work with any WordPress theme? =

Yes, it will work with any standard WordPress theme.

= Can I change block settings? =

Yes, you can change block settings from the Gutenberg block editor's right sidebar.

= How many times can I reuse a block? =

You can use unlimited times as you want.

= Where can I get support? =

You can post your questions on the [support forum here](https://wordpress.org/support/plugin/button-block/)


== Screenshots ==

1. Settings (the Popup tab, rel, referrer policy, download file name, icon and tooltip position and device toggles are Pro; WordPress 7.0 and later have a built-in Hide option for every block)
2. Icons (an icon on the right side of the text is Pro)
3. Tooltips (positions other than top are Pro)
4. Customized
5. Popup- Image (Pro)
6. Popup- Audio (Pro)
7. Popup- Video (Pro)
8. Popup- Content (Pro)
9. Popup- Document (Pro)
10. Popup- IFrame (Pro)


== Changelog ==

= 1.3.1 - 29 Dec 2026 =
* **Security:** A button's settings now come only from the block itself, so an author can no longer add CSS or change a button's styles by typing its HTML by hand.
* **Security:** A button saved with Pro no longer renders or prints its popup content, a saved button can't render inside itself, and the dashboard's settings are encoded so stored text can't break out of them.
* **Fix:** The block no longer crashes on the Widgets screen or in the Customizer, and the Freemius "confirm your email" notice can be closed again.
* **Fix:** Links with more than one query parameter (&) work again, a duplicated button keeps its backslashes, hiding the admin menu no longer blocks the saved buttons' edit screens, and custom CSS in a saved button ([btn_block]) follows the permissions of the button's author, not the page's.
* **Fix:** The readme marks the Pro controls in the screenshots and the Pro lines in older changelog entries, and hiding the button by device is no longer sold as Pro, since WordPress 7.0 and later have it built in.
* **Fix:** Custom CSS keeps child selectors (>) and &, and a button saved in Pro with its icon on the right still shows the icon, and buttons no longer get a stray "align" class.
* **Improvement:** Freemius Lite SDK updated to 2.3.5; deleting the plugin removes the opt-in data it stored, and the readme names api.freemius.com, used when another plugin's Freemius SDK handles the opt-in.
* **Improvement:** Built with bpl-tools 3.2.1, which cleans icons, text and colours more strictly; the upgrade notes show an arrow instead of a crown, and the welcome page has a new illustration made for the plugin.
* **Improvement:** Class names, the shortcode copy button and the tooltip animation use the plugin's own prefix; unused CSS and an unused source file are removed, and the editor no longer loads the wp-api scripts it doesn't use.
* **Improvement:** The plugin builds from a plain clone with npm ci and the committed package-lock.json, and the readme lists the exact library versions it bundles.
* **Improvement:** Empty en_US translation files, strings no shipped file uses and an unused icon image are no longer shipped.

= 1.3.0 - 19 Dec 2026 =
* **New:** "Load Google Fonts" setting, off by default. Nothing is loaded from Google until an administrator turns it on.
* **Security:** Hardened the [btn_block] shortcode, custom CSS, style values, protected links, the Duplicate action and the "Help & Demos" link.
* **Improvement:** All settings live in one option (btnbOptions), and "Hide Button Block from the admin menu" moved to the plugin's Settings page.
* **Improvement:** "Delete data on uninstall" is off by default, asks you to type DELETE, and keeps your data while Button Block Pro is installed.
* **Improvement:** The dashboard uses bundled images and plan data, so it loads nothing from other sites.
* **Improvement:** Font Awesome updated to 7.3.1 and AOS to 2.3.4, loaded under the plugin's own script and style names.
* **Improvement:** Styles and scripts load only where they are needed, the Dashicons rule applies only inside the button, and the block editor no longer carries Pro-only code.
* **Improvement:** Removed the Black Friday sale page and banner, and the B Blocks promotion.
* **Fix:** Button Block and Button Block Pro can stay active together; the free plugin pauses itself while Pro is active.
* **Fix:** Popup is no longer shown as a free feature.
* **Fix:** The release zip includes uninstall.php, and the readme lists external services, source code and third-party libraries.

= 1.2.10 - 02 Dec 2026 =
* **Improvement:** Admin dashboard, menu and notice updates.
* **Improvement:** Fix minor issues.

= 1.2.9 - 17 Nov 2026 =
* **Improvement:** Fix minor issues.

= 1.2.8 - 26 Oct 2026 =
* **Security:** Fixed a stored XSS where a Contributor could add a custom SVG icon that ran a script for anyone viewing the post (reported by Patchstack). Icons are now sanitized on the server and again in the browser.
* **Security:** Every button setting, including the text, tooltip, uploaded icon, custom ID, custom CSS, and style values, is now validated on the server before it reaches the page.
* **Security:** Button settings written into the page are now encoded, so saved HTML entities can no longer turn back into live markup in the browser.
* **Fix:** The admin dashboard script no longer throws an error when the Freemius opt-in or license screen is shown in its place.
* **Fix:** The icon picker, color, typography, and other shared editor controls could not be translated.
* **Update:** The editor loads faster. The icon picker's icon sets now load the first time it is opened instead of with every editor page.

= 1.2.7 - 30 Sep 2026 =
* **Fix:** The "Hide Button Block from admin Menu" setting, some editor controls, and the admin dashboard could not be translated.
* **Fix:** A duplicated button is now titled "Title (copy)", with a space, and the suffix can be translated.
* **Fix:** An error on the Duplicate link now shows a regular WordPress error page instead of raw code.

= 1.2.6 - 08 Sep 2026 =
* **Fix:** Open in new tab opened two tabs instead of one.
* **Fix:** Download button opened an extra blank tab alongside the download.
* **Fix:** Editor panel strings could not be translated.
* **Update:** The shortcode is now shown in the block sidebar while editing a saved button.
* **Update:** A button without a link is now a real button element, so it works with the keyboard and screen readers.

= 1.2.5 - 10 Jun 2026 =
* **Update:** SDK
* **Update:** Performance Improvement

= 1.2.4 - 04 Mar 2026 =
* **Update:** Admin Dashboard - Improved UI with better navigation and clearer feature organization.

= 1.2.3 - 25 Nov 2025 =
* **Update:** Extend Icons library.
* **Update:** Only load libraries when needed.

= 1.2.2 - 21 Jul 2025 =
* **Fix:** Popup issue (Pro).

= 1.2.1 - 20 Jul 2025 =
* Fix Post Duplicate issue.
* Update SDK.

= 1.2.0 - 3 Mar 2025 =
* URL sanitize.

= 1.1.9 - 21 Feb 2025 =
* Text sanitize.

= 1.1.8 - 27 Jan 2025 =
* Update SDK.

= 1.1.7 - 25 Jan 2025 =
* Fix security issue for button text.

= 1.1.6 - 16 Dec 2024 =
* Fix security issue for duplicate post.

= 1.1.1 - 3 Feb 2024 =
* Fix activation issue.

= 1.1.0 - 22 Jan 2024 =
* General improvements and optimizations.

= 1.0.9 - 21 Dec 2023 =
* Update SDK

= 1.0.8 - 23 Sep 2023 =
* Update download option notice.

= 1.0.7 - 20 Sep 2023 =
* Update SDK and Premium Handling

= 1.0.6 - 17 Sep 2023 =
* Open the popup by clicking on the button (Pro).
* Add rel, and referrer policy attributes (Pro).
* Download file name feature (Pro)
* Icon and Tooltip Position (Pro)
* Hide on Devices (Pro)

= 1.0.5 =
* Add option for ID and CSS
* Not load scripts if block is not used.

= 1.0.4 =
* Fix editor script load in frontend

= 1.0.3 =
* Reduce asset load

= 1.0.2 =
* Upload custom icon feature

= 1.0.1 =
* Add translate feature.

= 1.0.0 =
* Initial Release.


== External services ==

This plugin can connect to the services below. Each one is contacted only after the action described for it; none of them is contacted when the plugin is simply installed and active.

= Usage tracking (Freemius Lite: wp.freemius.com and api.bplugins.com, or api.freemius.com) =
Optional and off by default. After activation an administrator sees an opt-in screen; nothing about your site is sent if they click **Skip**. They can opt out later from the plugin's row on the Plugins screen.

* **When:** Only after an administrator clicks **Allow & Continue** on the opt-in screen. Their browser then sends the opt-in to wp.freemius.com. From then on your web server contacts api.bplugins.com (which passes it on to Freemius, the service bPlugins sells the Pro plugin through): once right after the opt-in, to load the Freemius account that was just created; each time the plugin is activated or deactivated; and when an administrator changes the tracking permissions or opts out from the plugin's row on the Plugins screen.
* **Data sent:** With the opt-in: the administrator's first and last name and email address; the site's name, address and language; the WordPress, PHP, plugin and SDK versions; the plugin's slug, Freemius ID and public key; whether the plugin is the premium version and is active; whether the site runs on localhost; an anonymous ID for the site; the address in the site's admin that Freemius sends the administrator back to; and two permission settings (diagnostic info: on; list of plugins and themes: off, and the plugin never sends that list). Right after the opt-in: the Freemius user ID and its access keys; the account details that come back are stored in the site's database. With each activation: the site address, name and language, the WordPress, PHP, plugin and SDK versions, and the anonymous ID. With each deactivation: the anonymous ID, the site address and the SDK version. With a permissions change or opt-out: the new choice, the site address and the SDK version. Each activation, deactivation, permissions change and opt-out also carries the site's Freemius install ID and its access keys, which identify the site to the service.
* **Another plugin using Freemius:** if another active plugin on the site uses the full Freemius SDK, that SDK handles this opt-in instead. The opt-in screen and everything above stay the same, except that only after an administrator opts in, your web server sends the same data directly to api.freemius.com instead of api.bplugins.com.
* **Opting out:** takes effect on the site at once, even if api.bplugins.com cannot be reached. Once an administrator opts out of diagnostic info, the activation and deactivation reports stop.
* **Deleting the plugin:** removes the opt-in data the SDK stored on the site and sends nothing.
* **Opt-in screen:** it uses only images bundled with the plugin, so opening it contacts no other site.
* **Terms of service:** https://bplugins.com/terms-of-service/ and https://freemius.com/terms/
* **Privacy policy:** https://bplugins.com/privacy-policy/ and https://freemius.com/privacy/

= Google Fonts (fonts.googleapis.com and fonts.gstatic.com) =
Off by default. Fonts load from Google only after an administrator turns on **Load Google Fonts** in **Button Block > Help & Demos > Settings** (or **Tools > Button Block > Settings** while the menu is hidden), and only for a button that has a font chosen in its Typography settings. While it is off, nothing is requested from Google and a chosen font shows only if your theme or the visitor's device has it.

* **When:** Only while Load Google Fonts is on, when a page that shows such a button is opened, in the editor and on your site.
* **Data sent:** The browser of the person viewing the page requests the font from Google, which receives the font name, their IP address and their browser details.
* **Terms of service:** https://developers.google.com/fonts/terms
* **Privacy policy:** https://policies.google.com/privacy

= Freemius checkout (checkout.freemius.com) =
Processes the purchase when you buy Button Block Pro. The buy buttons on the dashboard's **Pricing** and **Feature Comparison** pages open the checkout in a new browser tab. The plugin loads no Freemius script for this, and the plan data on these pages is bundled with the plugin.

* **When:** Only when you click a buy button.
* **Data sent:** The plan and number of sites you chose, and what you type into the checkout (such as your name, email address and payment details), which goes directly to Freemius. Your browser opens the checkout, so Freemius also receives your IP address and browser details.
* **Terms of service:** https://freemius.com/terms/
* **Privacy policy:** https://freemius.com/privacy/

= Demo site (bblockswp.com) =
The **Demos** page of the plugin's dashboard links to demo buttons. The page itself loads nothing from the demo site; a demo opens on the demo site in a new browser tab.

* **When:** Only when you click a demo.
* **Data sent:** Your browser opens the demo page, so the demo site receives your IP address and browser details. Nothing from your site is sent.
* **Terms of service:** https://bplugins.com/terms-of-service/
* **Privacy policy:** https://bplugins.com/privacy-policy/

= YouTube (youtube.com) =
The plugin's dashboard links to a tutorial video on YouTube. Nothing is embedded: the dashboard shows an image bundled with the plugin.

* **When:** Only when you click the video, which opens it on YouTube in a new tab.
* **Data sent:** Your browser opens the YouTube page, which receives your IP address and browser details. Nothing from your site is sent.
* **Terms of service:** https://www.youtube.com/t/terms
* **Privacy policy:** https://policies.google.com/privacy


== Source code ==

The compiled JavaScript and CSS in `build/` are made from the human-readable source in `src/`. The source is not in the plugin zip; it is in the public repository.

* **Repository:** https://github.com/bPlugins/button-block-wp (releases from 1.3.0 on are tagged with their version number)
* **Shared library:** https://github.com/bPlugins/bpl-tools (tag v3.2.1), placed next to the plugin folder as `bpl-tools`
* **Build:** `npm ci` (installs the exact versions in `package-lock.json`), then `npm run build`, run in the plugin folder.


== Third-Party Libraries ==

This plugin bundles the following third-party JavaScript/PHP/CSS libraries.

= Font Awesome Free 7.3.1 =
* **Source:** https://fontawesome.com/
* **GitHub:** https://github.com/FortAwesome/Font-Awesome
* **License:** MIT (for code), SIL OFL 1.1 (for fonts), CC BY 4.0 (for icons)
* **Purpose:** Provides vector icons library for styling buttons. Loaded from the plugin's own files.

= AOS (Animate on Scroll) 2.3.4 =
* **Source:** https://michalsnik.github.io/aos/
* **GitHub:** https://github.com/michalsnik/aos
* **License:** MIT – https://github.com/michalsnik/aos/blob/master/LICENSE
* **Purpose:** Provides scroll-driven entry animations for button block elements. 2.3.4 is the latest stable release; the 3.0 line is still a beta. Loaded from the plugin's own files.

= Freemius Lite SDK 2.3.5 =
* **Source:** [https://bplugins.com/](https://bplugins.com/)
* **GitHub:** [https://github.com/bPlugins/freemius-lite-sdk](https://github.com/bPlugins/freemius-lite-sdk)
* **License:** GPL-2.0-or-later – [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)
* **Purpose:** Provides an opt-in consent form for usage tracking. No data is sent before explicit user consent; see "Usage tracking" under External services.

= bpl-tools 3.2.1 =
* **Source / GitHub:** https://github.com/bPlugins/bpl-tools
* **License:** GPL-2.0-or-later – https://www.gnu.org/licenses/gpl-2.0.html
* **Purpose:** Shared library providing the admin dashboard components and common block editor controls. The outside services it can use are listed under External services.

= Bootstrap Icons and Lucide icons =
* **GitHub:** https://github.com/twbs/icons and https://github.com/lucide-icons/lucide
* **License:** MIT (Bootstrap Icons) and ISC (Lucide)
* **Purpose:** SVG icons in the block's icon picker, bundled through bpl-tools (`build/bpl-icons-*.js`).

= React Router 7.18.8 =
* **GitHub:** https://github.com/remix-run/react-router
* **License:** MIT
* **Purpose:** Page navigation in the plugin's admin dashboard (bundled in `build/admin/dashboard.js`).

= Immer 11.2.26 =
* **GitHub:** https://github.com/immerjs/immer
* **License:** MIT
* **Purpose:** Updates block settings in the editor (bundled in `build/index.js`).
