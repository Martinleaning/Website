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
<div id="js-product-list">
  <div class="products category-animate ">
  <div class="products-grid revealOnScroll animated fadeInUp row">
    
    {* =========================================================
       MLMR_RUNNING_PACKS_CATEGORY_CARD_V1
       Virtual catalogue card - NOT a PrestaShop product
       ========================================================= *}
    {if isset($category.id) && ($category.id == 11 || $category.id == 185 || $category.id == 186)}

        <article
            data-animation="fadeInUp"
            class="gridAnimate revealOnScroll animated fadeInUp product-miniature col-6 col-lg-4 mlmr-running-packs-card">

            <div class="thumbnail-container">

                <div class="thumbnail-container-inner">

                    <div class="thumbnail-container-images">

                        <a href="/running-rigging-packs"
                           class="thumbnail product-thumbnail"
                           aria-label="Running Rigging Packs by Yacht">

                            {* MLMR MOBILE FINDER IMAGE V1 *}
                            <picture>
                                <source
                                    media="(max-width: 767px)"
                                    type="image/webp"
                                    srcset="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-420-mobile.webp?v=20261123-r619">
                                <img
                                    src="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp?v=20261123-r619"
                                    srcset="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-450.webp?v=20261123-r619 450w,
                                            /themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-700.webp?v=20261123-r619 700w,
                                            /themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp?v=20261123-r619 900w"
                                    sizes="450px"
                                    alt="Running Rigging Packs by Yacht"
                                    width="900"
                                    height="900"
                                    loading="lazy"
                                    decoding="async">
                            </picture>

                        </a>

                    </div>

                    <div class="thumbnail-container-bottom">

                        <div class="product-description">

                            <h3 class="h3 product-title">
                                <a href="/running-rigging-packs">
                                    Running Rigging Packs by Yacht
                                </a>
                            </h3>

                            <div class="sort-description">
                                <p>
                                    Choose your yacht and build a complete package
                                    of halyards and sheets with recommended lengths
                                    and diameters.
                                </p>
                            </div>

                        </div>

                        <div class="btn-row">
                            <a href="/running-rigging-packs"
                               class="btn btn-primary">
                                Find Your Yacht
                            </a>
                        </div>

                    </div>

                </div>

            </div>

        </article>

    {/if}
    {* END MLMR_RUNNING_PACKS_CATEGORY_CARD_V1 *}

{foreach from=$listing.products item="product"}
      {block name='product_miniature'}
        {include file='catalog/_partials/miniatures/product.tpl' product=$product}
      {/block}
    {/foreach}
  </div>
</div>
  {block name='pagination'}
    {include file='_partials/pagination.tpl' pagination=$listing.pagination}
  {/block}
</div>
