# Zopra

A fast, lightweight WordPress theme by [Zopiter](https://zopiter.com/) and its two free plugins. GPLv2 or later.

- `zopra/` is the theme. All settings are in Appearance > Customize, and the setup steps are in Appearance > Zopra guide.
- `zopra-widgets/` is a plugin with extra Elementor widgets.
- `zopra-demos/` is a plugin that imports ready demo pages from Appearance > Zopra demos.
- `demo-server/` holds the demos. It is a copy of https://zopiter.com/zopra-demos/, where the plugin downloads them.
- `bin/build.sh` makes a zip file of each one in `dist/`.

## For developers

- Add an option: default value in `zopra/inc/options.php`, control in `zopra/inc/customizer.php`. If it only sets a CSS value, add it to `zopra_css_map()` and the live preview works by itself.
- Add a widget: a class in `zopra-widgets/widgets/` and its name in `zopra-widgets/inc/elementor.php`.
- Add a page to a demo: see below. No plugin or theme update is needed.
- Demo import and Elementor widgets do not belong in the theme, because WordPress.org does not allow them there.
- Before sending the theme to WordPress.org, both plugins must be published there. Then set their `hosted` value to `true` in `zopra/inc/recommended-plugins.php` and `zopra-demos/inc/plugins.php`.
- After changing text, run `wp i18n make-pot zopra zopra/languages/zopra.pot --domain=zopra`, and the same for each plugin.

## Add a page to a demo

1. Make the page with Elementor, save it as a template, and export it (Templates > Saved Templates > Export Template).
2. Rename the file to the page's address, such as `pricing.json`, and upload it to `zopra-demos/agency/pages/` on the server.
3. In `zopra-demos/agency/demo.json`, add a line under `pages`, such as `"pricing": "Pricing"`. Add `"pricing"` to `menu` if it belongs in the menu.
4. Set `source` in the same file to the address of the site where you made the page, such as `https://demo.zopiter.com`. Its pictures are then copied and its links are corrected during the import.
5. Press "Look for new demos" in Appearance > Zopra demos. Files can take five minutes to show up when a cache still has the old ones.

Copy the changed files to `demo-server/` too. For a new demo, make a new folder next to `agency/` and add its name to `index.json`. The format is described at the top of `zopra-demos/inc/class-importer.php`.
