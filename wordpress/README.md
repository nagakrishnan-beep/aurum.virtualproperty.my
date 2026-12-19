# Aurum Hills WordPress plugin

Run `python3 wordpress/build.py /tmp/aurum-hills.zip` from the repository root. Install the ZIP on a staging WordPress site with PHP 8.1+ and same-origin plugin assets. Activate it and create a draft page using the Aurum Hills interactive estate template. Leave the body empty for the original tagline or enter one plain paragraph to replace it. Preview before publishing.

The template owns the entire screen and skips theme headers and scripts. Keep JS optimisation off for this page. Verify the arrival film, #3d, #aurelle, #aurora, #auvera and enquiry.php on staging. The server must allow PHP at the plugin endpoint and private storage above the document root. The plugin does not change the homepage or migrate existing leads. Rebuild the ZIP after app changes.

## Isolated Hostinger preview

Use Appearance → Customize → Aurum Hills media for the poster, landscape and portrait films, and residence photos. Edit the homepage paragraph for the arrival tagline.

For a fresh temporary site only, run `python3 wordpress/stage.py /tmp/aurum-hills.zip example.hostingersite.com /tmp/aurum-preview` with the actual temporary hostname and a new output directory. Deploy the resulting aurum-hills plugin directory. This variant sets the homepage, requests no indexing and disables form submissions. Phone and WhatsApp still open real sales contacts. Anyone with the URL can view the site. Never deploy the staging variant to production.

## 3DVista

Use Settings → Aurum 360° Tours to save published HTTPS viewer URLs. Each field controls one contextual button and its entry in the tour directory. Clearing all fields hides the directory. The main navigation uses in-page controls. Confirm that each tour host permits framing on the staging and final domains. Verify Back and Open separately with each published tour before launch.
