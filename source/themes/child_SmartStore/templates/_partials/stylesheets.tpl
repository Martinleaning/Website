{* MLMR HOMEPAGE LCP PRELOAD V5 - RESPONSIVE CATEGORY LCP *}
{if isset($page.page_name) && $page.page_name == 'index'}

<link rel="preload"
      as="image"
      type="image/webp"
      href="/img/c/11-mlmr_home_420.webp"
      media="(max-width: 767px)"
      fetchpriority="high">

<link rel="preload"
      as="image"
      type="image/webp"
      href="/img/c/113-mlmr_home_420.webp"
      media="(max-width: 767px)"
      fetchpriority="high">

<link rel="preload"
      as="image"
      href="/c/11-category_default2x/running-rigging.jpg"
      media="(min-width: 768px)"
      fetchpriority="high">

<link rel="preload"
      as="image"
      href="/img/c/113.jpg"
      media="(min-width: 768px)"
      fetchpriority="high">

{* MLMR HOMEPAGE FONT PRELOAD V1 *}
<link rel="preload"
      as="font"
      type="font/woff2"
      href="/themes/SmartStore/assets/css/b304ecae07c288122831c4d40c772482.woff2"
      crossorigin>

<link rel="preload"
      as="font"
      type="font/woff2"
      href="/themes/SmartStore/assets/css/798e56bfaa71879fd0d56159fcce6960.woff2"
      crossorigin>
{/if}

{**
 * 2007-2021 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2021 PrestaShop SA
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 * International Registered Trademark & Property of PrestaShop SA
 *}
{* MLMR ASYNC HOME CSS V3 *}
{* MLMR HOMEPAGE EARLY RALEWAY V1
   Prevent transient theme.css Poppins body style from
   triggering unnecessary Poppins font downloads. *}
{if isset($page.page_name) && $page.page_name == 'index'}
<style id="mlmr-home-early-raleway">
body {
    font-family: 'Raleway', sans-serif !important;
}
</style>
{/if}

{foreach $stylesheets.external as $stylesheet}

  {assign var=mlmr_async_home_css value=false}

  {if isset($page.page_name) && $page.page_name == 'index'}

    {if strpos($stylesheet.uri, '/modules/boncomments/') !== false
        || strpos($stylesheet.uri, '/modules/bonzoom/') !== false
        || strpos($stylesheet.uri, '/modules/productbutton/') !== false
        || strpos($stylesheet.uri, '/modules/productcountdown/') !== false
        || strpos($stylesheet.uri, '/modules/productyoutube/') !== false
        || strpos($stylesheet.uri, '/modules/rolloverimage/') !== false
        || strpos($stylesheet.uri, '/modules/ets_cfultimate/views/css/date.css') !== false
        || strpos($stylesheet.uri, '/modules/blockreassurance/') !== false
        || strpos($stylesheet.uri, '/modules/bonask/') !== false
        || strpos($stylesheet.uri, '/modules/bonattribute/') !== false
        || strpos($stylesheet.uri, '/modules/bonbrand/') !== false
        || strpos($stylesheet.uri, '/js/jquery/plugins/fancybox/jquery.fancybox.css') !== false}

      {assign var=mlmr_async_home_css value=true}

    {/if}

  {/if}

  {* MLMR_RRP_ASK_R1: cache-bust only the updated shared custom.css. *}
  {assign var=mlmr_stylesheet_cache value='20261201-MLMR-R6273'}
  {if strpos($stylesheet.uri, '/themes/child_SmartStore/assets/css/custom.css') !== false}
    {assign var=mlmr_stylesheet_cache value='20261202-MLMR-RRP-ASK-R1'}
  {/if}

  {if $mlmr_async_home_css}

    <link rel="stylesheet"
          href="{$stylesheet.uri}?v={$mlmr_stylesheet_cache}"
          type="text/css"
          media="print"
          onload="this.onload=null;this.media='all'">

    <noscript>
      <link rel="stylesheet"
            href="{$stylesheet.uri}?v={$mlmr_stylesheet_cache}"
            type="text/css"
            media="all">
    </noscript>

  {else}

    <link rel="stylesheet"
          href="{$stylesheet.uri}?v={$mlmr_stylesheet_cache}"
          type="text/css"
          media="{$stylesheet.media}">

  {/if}

{/foreach}

{foreach $stylesheets.inline as $stylesheet}
  <style>
    {$stylesheet.content}
  </style>
{/foreach}


{* =========================================================
   MLMR_DESIGN_RATIONALISATION_V1_ASSETS
   Direct assets deliberately bypass SmartStore CCC
   ========================================================= *}
<script
  defer
  src="/themes/child_SmartStore/assets/js/mlmr-design-rationalisation-v1.js?v=20261110-MLMR-R12">
</script>

{* END MLMR_DESIGN_RATIONALISATION_V1_ASSETS *}

<!-- MLMR_VISUAL_TIDY_V3_20261105_BEGIN -->
{literal}
<style id="mlmr-visual-tidy-v3">
/* MLMR VISUAL TIDY V3 — isolated overrides, 2026-11-05 */
/* 1. Both boom descriptions must use the same dark text, not inline coloured spans. */
body#category.category-id-18 :is(.category-description,#category-description),
body#category.category-id-19 :is(.category-description,#category-description) {
  font-family:inherit!important; font-size:14px!important; line-height:1.65!important;
  color:#454b50!important; display:flow-root;
}
body#category.category-id-18 :is(.category-description,#category-description) :is(p,span,div,li,em,strong,small,font),
body#category.category-id-19 :is(.category-description,#category-description) :is(p,span,div,li,em,strong,small,font) {
  font-family:inherit!important; font-size:inherit!important; line-height:inherit!important;
  color:#454b50!important;
}
body#category.category-id-18 :is(.category-description,#category-description) :is(h2,h3,h4),
body#category.category-id-19 :is(.category-description,#category-description) :is(h2,h3,h4) {
  font-family:inherit!important; color:#303940!important; line-height:1.3!important;
}
/* Do not recolour links; leave site-standard accessible link styling. */
@media (min-width:768px) {
  body#category.category-id-18 :is(.category-description,#category-description) :is(p,figure,div):has(> img:only-child),
  body#category.category-id-19 :is(.category-description,#category-description) :is(p,figure,div):has(> img:only-child) {
    float:right!important;clear:none!important;width:38%!important;max-width:420px!important;
    margin:0 0 18px 26px!important;
  }
  body#category.category-id-18 :is(.category-description,#category-description) img[alt*='boom' i],
  body#category.category-id-18 :is(.category-description,#category-description) img[src*='boom' i],
  body#category.category-id-19 :is(.category-description,#category-description) img[alt*='boom' i],
  body#category.category-id-19 :is(.category-description,#category-description) img[src*='boom' i] {
    float:right;max-width:min(38%,420px)!important;height:auto!important;margin:0 0 18px 26px!important;
  }
  body#category.category-id-18 :is(.category-description,#category-description) :is(p,figure,div):has(> img:only-child) img,
  body#category.category-id-19 :is(.category-description,#category-description) :is(p,figure,div):has(> img:only-child) img {
    float:none!important;max-width:100%!important;width:100%!important;margin:0!important;
  }
}
@media (max-width:767px) {
  body#category.category-id-18 :is(.category-description,#category-description) img,
  body#category.category-id-19 :is(.category-description,#category-description) img {
    float:none!important;max-width:100%!important;height:auto!important;
  }
}
/* 2. The mast page already points to an existing JPEG. Avoid grey image masking. */
body#category.category-id-3 .mlmr-masts-v2__cards--three > .mlmr-masts-v2__card:nth-child(3) .mlmr-masts-v2__card-media {
  background:transparent!important;opacity:1!important;filter:none!important;isolation:isolate;
}
body#category.category-id-3 .mlmr-masts-v2__cards--three > .mlmr-masts-v2__card:nth-child(3) .mlmr-masts-v2__card-media::before,
body#category.category-id-3 .mlmr-masts-v2__cards--three > .mlmr-masts-v2__card:nth-child(3) .mlmr-masts-v2__card-media::after {
  display:none!important;content:none!important;
}
body#category.category-id-3 .mlmr-masts-v2__cards--three > .mlmr-masts-v2__card:nth-child(3) .mlmr-masts-v2__card-media img {
  display:block!important;visibility:visible!important;opacity:1!important;filter:none!important;
  mix-blend-mode:normal!important;position:relative;z-index:1;width:100%;height:100%;object-fit:cover;
}
/* 3. Mast CTA corner radius (all descendant categories appended below). */
body#category.category-id-3 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-4 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-21 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-22 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-23 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-110 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-111 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-112 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-225 :is(a.btn,a.button,a[class*='__button'],.btn-primary,.btn-secondary,button.btn,button[type='submit'],input[type='submit']),
body#category.category-id-3 .mlmr-masts-v2__card-body > a {border-radius:4px!important;}
/* 4. Correct SEARCH HEADER ONLY. Results list is deliberately untouched. */
@media (min-width:992px) {
  body#module-mlmrsearch-results #content.mlmr-search-page > .mlmr-search-page__heading {
    position:relative!important;top:-37px!important;
  }
}
</style>
{/literal}
<!-- MLMR_VISUAL_TIDY_V3_20261105_END -->


<!-- MLMR_FURLING_MOBILE_BOXES_V1_BEGIN -->
{literal}
<style id="mlmr-furling-mobile-boxes-v1">
@media (max-width:991px) {

  /* Shared category link overflow protection */
  body#category :is(#category-description,.category-description)
  :is(ul,ol,li,a) {
    box-sizing:border-box!important;
    min-width:0!important;
    max-width:100%!important;
  }

  body#category :is(#category-description,.category-description) a {
    overflow-wrap:anywhere;
  }

  /* Furling category: remove indentation from link lists */
  body#category.category-id-9
  :is(#category-description,.category-description)
  :is(ul,ol):has(li a) {
    width:auto!important;
    max-width:100%!important;
    margin-left:0!important;
    margin-right:0!important;
    padding-left:0!important;
    padding-right:0!important;
    list-style:none!important;
  }

  /* Keep furling link boxes inside their containers */
  body#category.category-id-9
  :is(#category-description,.category-description) li>a {
    display:block!important;
    width:100%!important;
    max-width:100%!important;
    box-sizing:border-box!important;
    white-space:normal!important;
    overflow-wrap:anywhere!important;
  }

  /* Protect other furling content boxes and grids */
  body#category.category-id-9
  :is(#category-description,.category-description)
  :is(div,section,[class*="card"],[class*="box"],[class*="grid"]) {
    box-sizing:border-box!important;
    min-width:0!important;
    max-width:100%!important;
  }

  body#category.category-id-9
  :is(#category-description,.category-description)
  :is(.row,[class*="grid"]) {
    margin-left:0!important;
    margin-right:0!important;
  }

}
</style>
{/literal}
<!-- MLMR_FURLING_MOBILE_BOXES_V1_END -->


<!-- MLMR_FURLING_SPEC_BOXES_V3 -->
{literal}
<style id="mlmr-furling-spec-boxes-v3">

@media (max-width:767px) {

body#category.category-id-9
:is(#category-description,.category-description)
:is(ul,ol):not(:has(a)) {
    display:block!important;
    width:100%!important;
    max-width:100%!important;
    margin:0 0 14px 0!important;
    padding:0!important;
    box-sizing:border-box!important;
    list-style:none!important;
}

body#category.category-id-9
:is(#category-description,.category-description)
:is(ul,ol):not(:has(a)) > li {
    display:block!important;
    float:none!important;
    width:100%!important;
    max-width:100%!important;
    min-width:0!important;
    margin:0 0 6px 0!important;
    padding:8px 10px!important;
    box-sizing:border-box!important;
    border:1px solid #dedede!important;
    border-radius:4px!important;
    background:#fff!important;
    white-space:normal!important;
    overflow-wrap:anywhere!important;
}

}

</style>
{/literal}
<!-- END MLMR_FURLING_SPEC_BOXES_V3 -->


<!-- MLMR_MOBILE_TABLE_OVERFLOW_V1 -->
{literal}
<style id="mlmr-mobile-table-overflow-v1">

@media (max-width:767px) {

  /* Category and product technical tables */

  body#category #content table,
  body#product .product-description table,
  body#product #description table,
  body#product .tabs table,
  body#product table.product_table {

    display:block!important;
    width:100%!important;
    max-width:100%!important;

    box-sizing:border-box!important;

    margin-left:0!important;
    margin-right:0!important;

    overflow-x:auto!important;
    overscroll-behavior-x:contain;
    -webkit-overflow-scrolling:touch;
  }

  /* Prevent long technical specifications forcing overflow */

  body#category #content table th,
  body#category #content table td,
  body#product .product-description table th,
  body#product .product-description table td,
  body#product #description table th,
  body#product #description table td,
  body#product .tabs table th,
  body#product .tabs table td,
  body#product table.product_table th,
  body#product table.product_table td {

    white-space:normal!important;
    overflow-wrap:break-word!important;
    vertical-align:top;
  }

  /* Keep category description containers within screen */

  body#category #content
  :is(.category-description,#category-description,.rte) {

    min-width:0!important;
    max-width:100%!important;
    box-sizing:border-box!important;
  }

}

</style>
{/literal}
<!-- END MLMR_MOBILE_TABLE_OVERFLOW_V1 -->


<!-- MLMR_RODKICKER_CELL_FIX_V1 -->
{literal}
<style id="mlmr-rodkicker-cell-fix">

/* Rodkicker sizing table: first data cell should not be highlighted */

body#category.category-id-12
table tbody tr:first-child > :first-child {
    background-color: #f5f6f7 !important;
    color: #757575 !important;
}

</style>
{/literal}
<!-- END MLMR_RODKICKER_CELL_FIX_V1 -->





{* MLMR_RIGGING_COST_HERO_V3_SCRIPT *}
<script src="/themes/child_SmartStore/assets/js/mlmr-rigging-cost-hero-v3.js?v=20261123-MLMR-COST434-R1" defer></script>

<!-- MLMR_RIGGING_COST_RESULTS_LAYOUT_V4 -->
<script defer src="/themes/child_SmartStore/assets/js/mlmr-rigging-cost-results-v1.js?v=20261112-MLMR-LABEL-SAFE-V1"></script>

<!-- MLMR_RIGGING_COST_COMPACT_V7 -->
<script defer src="/themes/child_SmartStore/assets/js/mlmr-rigging-cost-disclaimer-v7.js?v=20261112-MLMR-DISCLAIMER-V9"></script>

{* MLMR_PRODUCT_INTRO_R51: only eligible full product pages are enhanced *}
<script defer src="/themes/child_SmartStore/assets/js/mlmr-rigging-product-intro-r51.js?v=20261113-r512"></script>



