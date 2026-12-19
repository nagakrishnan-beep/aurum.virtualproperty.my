# Aurum Hills WordPress plugin

Run `python3 wordpress/build.py /tmp/aurum-hills.zip` from the repository root. Install the ZIP on a staging WordPress site with PHP 8.1+ and same-origin plugin assets. Activate it and create a draft page using the Aurum Hills interactive estate template. Leave the body empty for the original tagline or enter one plain paragraph to replace it. Preview before publishing.

The template owns the entire screen and skips theme headers and scripts. Keep JS optimisation off for this page. Verify the arrival film, #3d, #aurelle, #aurora, #auvera and enquiry.php on staging. The server must allow PHP at the plugin endpoint and private storage above the document root. On aurum.virtualproperty.my only, the plugin sets up the initial homepage if none is assigned and seeds the main tour with the homepage URL until replaced. It does not migrate leads. Rebuild the ZIP after app changes.

## Isolated Hostinger preview

Use Appearance → Customize → Aurum Hills media for the poster, landscape and portrait films, and residence photos. Edit the homepage paragraph for the arrival tagline.

For a fresh temporary site only, run `python3 wordpress/stage.py /tmp/aurum-hills.zip example.hostingersite.com /tmp/aurum-preview` with the actual temporary hostname and a new output directory. Deploy the resulting aurum-hills plugin directory. This variant sets the homepage, requests no indexing and disables form submissions. Phone and WhatsApp still open real sales contacts. Anyone with the URL can view the site. Never deploy the staging variant to production.

## 3DVista

Use Settings → Aurum 360° Tours to save published HTTPS viewer URLs. The landing button opens the main URL, falling back to aerial then street. Clear all three to hide it. Street, residence and facility links are available in their respective panels. Tours open in a separate tab. The 3D canvas and bottom navigation have no 360° controls.
