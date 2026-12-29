# Zopra

A fast, lightweight WordPress theme by [Zopiter](https://zopiter.com/) and its two free plugins. GPLv2 or later.

- `zopra/` is the theme. All settings are in Appearance > Customize, and the setup steps are in Appearance > Zopra guide.
- `zopra-widgets/` is a plugin with extra Elementor widgets.
- `zopra-demos/` is a plugin that imports ready demo pages from Appearance > Zopra demos.
- `bin/build.sh` makes a zip file of each one in `dist/`.

## For developers

- Add an option: default value in `zopra/inc/options.php`, control in `zopra/inc/customizer.php`. If it only sets a CSS value, add it to `zopra_css_map()` and the live preview works by itself.
- Add a widget: a class in `zopra-widgets/widgets/` and its name in `zopra-widgets/inc/elementor.php`.
- Add a demo or a page: put its files in `zopra-demos/demos/`. The format is described at the top of `zopra-demos/inc/class-importer.php`.
- Demo import and Elementor widgets do not belong in the theme, because WordPress.org does not allow them there.
- Before sending the theme to WordPress.org, both plugins must be published there. Then set their `hosted` value to `true` in `zopra/inc/recommended-plugins.php` and `zopra-demos/inc/plugins.php`.
- After changing text, run `wp i18n make-pot zopra zopra/languages/zopra.pot --domain=zopra`, and the same for each plugin.
