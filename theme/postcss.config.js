/**
 * At build only: removes every CSS class that does not appear in the theme's PHP or JS.
 * Bootstrap ships ~230 KB; what is left is what the site really uses.
 *
 * Classes that WordPress, plugins or editors add at runtime are kept by SAFELIST.
 * If a style "disappears" after build, add its class (or a pattern) here.
 */

import purgeCSSPlugin from '@fullhuman/postcss-purgecss';

const SAFELIST = {
  standard: [
    'show', 'collapsing', 'active', 'disabled', 'sticky', 'bypostauthor', 'children',
    /^wp-/, /^align(left|right|center|wide|full|none)$/, /^has-/, /^is-(style|layout|type|position|resized)/,
    /^menu-item/, /^current[-_]/, /^screen-reader/, /^gallery/, /^comment/, /^wpcf7/, 'hidden-fields-container',
    // WooCommerce markup comes from the plugin's templates, not from the theme.
    /^woocommerce/, /^wc-/, /^product/, /^price/, /^onsale/, /^single_add_to_cart/, /^button/, /^added/,
    /^tabs/, /^related/, /^upsells/, /^star-rating/, /^cart/, /^checkout/, /^quantity/, /^stock/, /^in-stock/, /^out-of-stock/,
  ],
  deep: [/^entry-content$/],
};

export default ({ env }) => ({
  plugins: env === 'production'
    ? [
        purgeCSSPlugin({
          content: ['./*.php', './templates/**/*.php', './template-parts/**/*.php', './inc/**/*.php', './src/js/**/*.js'],
          defaultExtractor: (content) => content.match(/[\w-/:]+(?<!:)/g) || [],
          safelist: SAFELIST,
          variables: true,
        }),
      ]
    : [],
});
