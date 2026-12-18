=== Gallery Download Buttons ===
Contributors: salexcarvalho
Tags: gallery, download, lightbox, spectra, images
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.2
Stable tag: 1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a download button to the Spectra lightbox and download overlays to gallery block images.

== Description ==

Gallery Download Buttons lets visitors download the images of your galleries with one click.

**Features**

* **Lightbox button:** adds a download button under the active image of the Spectra (Ultimate Addons for Gutenberg) image gallery lightbox.
* **Gallery overlay:** adds a small download overlay to every image of WordPress gallery blocks (`.wp-block-gallery`).
* No settings: it works automatically on the front end.

The downloaded file is the image URL shown on the page (no extra processing).

*Nota (PT-BR):* o botão é exibido como "Baixar" em português do Brasil.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the ZIP through **Plugins > Add New**.
2. Activate the plugin through the **Plugins** menu.
3. Visit a page with a gallery block or a Spectra gallery lightbox.

== Frequently Asked Questions ==

= Does it need the Spectra plugin? =

No. The lightbox button only appears when a Spectra gallery lightbox exists; the gallery overlay works with the core Gallery block.

= Can I change the button colors? =

Yes. Override the `.download-button` and `.gallery-overlay` CSS classes in your theme or Customizer.

= Does the download work for images on other domains? =

Browsers may ignore the `download` attribute for cross-origin URLs and open the image instead.

== Changelog ==

= 1.0 =
* Initial release.
* Scripts and styles registered with the WordPress enqueue API instead of inline tags; buttons built with DOM APIs instead of HTML strings.

== Upgrade Notice ==

= 1.0 =
Initial release.
