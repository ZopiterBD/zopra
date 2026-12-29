# Zopra

A fast, lightweight WordPress theme by [Zopiter](https://zopiter.com/). GPLv2 or later.

- `zopra/` is the theme.
- `bin/build.sh` makes `dist/zopra.zip` for Appearance > Themes > Upload Theme.

All settings are in Appearance > Customize. The setup steps are in Appearance > Zopra guide.

## For developers

- Add an option: default value in `inc/options.php`, control in `inc/customizer.php`. If it only sets a CSS value, add it to `zopra_css_map()` and the live preview works by itself.
- Demo import and Elementor widgets do not belong in the theme, because WordPress.org does not allow them there. They go in a separate plugin.
- After changing text, run `wp i18n make-pot zopra zopra/languages/zopra.pot --domain=zopra`.
