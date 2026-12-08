{*
 * 2015-2017 Bonpresta
 *
 * Bonpresta Responsive home category
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the General Public License (GPL 2.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/GPL-2.0
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade the module to newer
 * versions in the future.
 *
 *  @author    Bonpresta
 *  @copyright 2015-2017 Bonpresta
 *  @license   http://opensource.org/licenses/GPL-2.0 General Public License (GPL 2.0)
*}

{if isset($categories) && $categories}
    <section class="block home-category">
        <h2 class="h2 title_block products-section-title revealOnScroll animated fadeInUp" data-animation="fadeInUp">
            {l s='Categories' mod='homecategory'}
            <span>{l s='Stay ahead of the electronic trends with our new selection.' mod='homecategory'}</span>
        </h2>
        <ul
            class="{if $display_caroucel} home-category-slider {else}clearfix row{/if} m-0">
            {assign var=val value=0}
            {foreach from=$categories item=category name=category}
                {assign var=val value=$val+1}
                {assign var="category_products" value=$category.category->getWsNbProductsRecursive()|escape:'htmlall':'UTF-8'}
                {* MLMR HOMECATEGORY NO REVEAL V1 *}
                <li class="category-item {if !$display_caroucel}col-xs-12 col-12 col-sm-6 col-md-3{/if}">
                    <a class="home-category-content"
                        href="{$link->getCategoryLink($category.category->id_category|escape:'htmlall':'UTF-8')}"
                        title="{$category.category->name|escape:'htmlall':'UTF-8'}">
                        {* MLMR HOMECATEGORY CLS V1 *}
                        {assign var="mlmr_img_w" value=""}
                        {assign var="mlmr_img_h" value=""}

                        {if $category.category->id_image == 113
                            || $category.category->id_image == 107
                            || $category.category->id_image == 9
                            || $category.category->id_image == 12
                            || $category.category->id_image == 55
                            || $category.category->id_image == 48
                            || $category.category->id_image == 10}

                            {assign var="mlmr_img_w" value="429"}
                            {assign var="mlmr_img_h" value="455"}

                        {elseif $category.category->id_image == 123
                            || $category.category->id_image == 46}

                            {assign var="mlmr_img_w" value="450"}
                            {assign var="mlmr_img_h" value="450"}

                        {elseif $category.category->id_image == 11}

                            {* MLMR CAT11 DERIVATIVE V1 *}
                            {assign var="mlmr_img_w" value="500"}
                            {assign var="mlmr_img_h" value="500"}

                        {/if}

                        {if $category.category->id_image}
                            {if $ps_version >= 1.7}
                                {* MLMR MOBILE CATEGORY WEBP V1 *}
<picture>
    {if $category.category->id_image == 11 || $category.category->id_image == 107 || $category.category->id_image == 46 || $category.category->id_image == 55 || $category.category->id_image == 9 || $category.category->id_image == 113 || $category.category->id_image == 12 || $category.category->id_image == 123}
        <source media="(max-width: 767px)" type="image/webp" srcset="/img/c/{$category.category->id_image|escape:'htmlall':'UTF-8'}-mlmr_home_420.webp{if $category.category->id_image == 107}?v=MLMR-107-20261105-V4{/if}">
    {/if}
<img class="replace-2x img-responsive mlmr-homecategory-image"
                                    {if $mlmr_img_w && $mlmr_img_h}
                                        width="{$mlmr_img_w}"
                                        height="{$mlmr_img_h}"
                                    {/if}
                                    {if $category.category->id_image == 11
                                        || $category.category->id_image == 113}
                                        loading="eager" fetchpriority="high"
                                    {else}
                                        loading="lazy"
                                    {/if}
                                    decoding="async"
                                    {if $category.category->id_image == 11}
                                        src="{$link->getCatImageLink($category.category->link_rewrite, $category.category->id_image, 'category_default2x')|escape:'htmlall':'UTF-8'}"
                                    {else}
                                        src="{$link->getCatImageLink($category.category->link_rewrite, $category.category->id_image)|escape:'htmlall':'UTF-8'}"
                                    {/if}
                                    alt="{$category.category->name|escape:'html':'UTF-8'}" />
</picture>
                            {else}
                                {* MLMR MOBILE CATEGORY WEBP V1 *}
<picture>
    {if $category.category->id_image == 11 || $category.category->id_image == 107 || $category.category->id_image == 46 || $category.category->id_image == 55 || $category.category->id_image == 9 || $category.category->id_image == 113 || $category.category->id_image == 12 || $category.category->id_image == 123}
        <source media="(max-width: 767px)" type="image/webp" srcset="/img/c/{$category.category->id_image|escape:'htmlall':'UTF-8'}-mlmr_home_420.webp{if $category.category->id_image == 107}?v=MLMR-107-20261105-V4{/if}">
    {/if}
<img class="replace-2x img-responsive mlmr-homecategory-image"
                                    {if $mlmr_img_w && $mlmr_img_h}
                                        width="{$mlmr_img_w}"
                                        height="{$mlmr_img_h}"
                                    {/if}
                                    {if $category.category->id_image == 11}
                                        loading="eager" fetchpriority="high"
                                    {elseif $category.category->id_image == 113}
                                        loading="eager"
                                    {else}
                                        loading="lazy"
                                    {/if}
                                    decoding="async"
                                    src="{$link->getCatImageLink($category.category->link_rewrite, $category.category->id_image, 'category_default')|escape:'htmlall':'UTF-8'}"
                                    alt="{$category.category->name|escape:'html':'UTF-8'}" />
</picture>
                            {/if}
                        {else}
                            <img class="replace-2x img-responsive mlmr-homecategory-image"
                                    {if $mlmr_img_w && $mlmr_img_h}
                                        width="{$mlmr_img_w}"
                                        height="{$mlmr_img_h}"
                                    {/if}
                                    {if $category.category->id_image == 11}
                                        loading="eager" fetchpriority="high"
                                    {elseif $category.category->id_image == 113}
                                        loading="eager"
                                    {else}
                                        loading="lazy"
                                    {/if}
                                    decoding="async"
                                src="{$link->getCatImageLink($category.category->link_rewrite, $lang_iso, 'default-category_default')|escape:'htmlall':'UTF-8'}"
                                alt="{$category.category->name|escape:'html':'UTF-8'}" />
                        {/if}
                        <div class="category-info">
                            {if $category.display_name}
                                <div class="name">
                                    <h2 class="category-name">
                                        {$category.category->name|escape:'htmlall':'UTF-8'}
                                    </h2>
                                </div>
                                <div class="views">
{*                                    <img src="{_MODULE_DIR_}homecategory/views/img/eye.svg" alt="category-eye">*}
                                    <span>
{*                                        {if ($category.category->getWsNbProductsRecursive()) > 1}*}
{*                                            {$category.category->getWsNbProductsRecursive()} {l s='products' mod='homecategory'}*}
{*                                        {elseif ($category.category->getWsNbProductsRecursive()) = 1}*}
{*                                            {l s='1 product' mod='homecategory'}*}
{*                                        {/if}*}
                                        {if $category_products > 1}
                                            {$category_products} {l s='products' mod='homecategory'}
                                        {elseif $category_products == 1}
                                            {l s='1 product' mod='homecategory'}
                                        {/if}
                                    </span>
                                    <i class="fl-outicons-right-arrow30"></i>
                                </div>
                            {/if}
                        </div>
                    </a>
                    {if $category.content}
                        <div class="category-content">
                            {$category.content nofilter}
                        </div>
                    {/if}
                </li>
            
            {* =========================================================
               MLMR_RUNNING_PACKS_HOME_CARD_V1
               Virtual navigation card - not a PrestaShop category
               ========================================================= *}
            {if $category.category->id == 11}
                <li
                    class="category-item {if !$display_caroucel}col-xs-12 col-12 col-sm-6 col-md-3{/if} revealOnScroll animated fadeInUp mlmr-running-packs-home-card"
                    data-animation="fadeInUp">

                    <a href="/running-rigging-packs"
                       class="mlmr-running-packs-home-link"
                       aria-label="Running Rigging Packs by Yacht">

                        {* MLMR MOBILE FINDER IMAGE V1 *}
                        <picture>
                            <source
                                media="(max-width: 767px)"
                                type="image/webp"
                                srcset="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-420-mobile.webp?v=20261123-r619">
                            <img
                                class="img-responsive"
                                src="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-700.webp?v=20261123-r619"
                                srcset="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-450.webp?v=20261123-r619 450w,
                                        /themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-700.webp?v=20261123-r619 700w"
                                sizes="450px"
                                alt="Running Rigging Packs by Yacht"
                                width="900"
                                height="900"
                                loading="lazy"
                                decoding="async">
                        </picture>

                        <div class="category-info">
                            <h3 class="category-name">
                                Running Rigging Packs by Yacht
                            </h3>

                            <div class="views">
                                <span>Find Your Yacht</span>
                                <i class="fl-outicons-right-arrow30"></i>
                            </div>
                        </div>
                    </a>
                </li>
            {/if}
            {* END MLMR_RUNNING_PACKS_HOME_CARD_V1 *}

{/foreach}
        </ul>
    </section>

    {* MLMR_BONBRAND_POSTLOAD_V2
       Load the current Bonbrand source after the stale CCC bundle.
       bonbrand.js safely unslicks any existing instance before rebuilding.
    *}
    <script>
    window.addEventListener('load', function () {
        if (document.getElementById('mlmr-bonbrand-postload-v2')) {
            return;
        }

        var script = document.createElement('script');
        script.id = 'mlmr-bonbrand-postload-v2';
        script.src = '/modules/bonbrand/views/js/bonbrand.js?v=MLMR_BONBRAND_RESPONSIVE_V2';
        document.body.appendChild(script);
    });
    </script>
    {* END MLMR_BONBRAND_POSTLOAD_V2 *}

{/if}