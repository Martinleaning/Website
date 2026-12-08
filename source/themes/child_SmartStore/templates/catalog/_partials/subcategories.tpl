{*
  MLMR_DINGHY_SUBCATEGORY_IMAGE_SEO_V1

  Category 5 only:
  - descriptive class-logo ALT
  - Seldén spars/rigging image title
  - descriptive linked-tile title

  All other category pages retain standard SmartStore behaviour.
*}

{**
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.md.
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
 * needs please refer to https://devdocs.prestashop.com/ for more information.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}
{if !empty($subcategories)}
  {if (isset($display_subcategories) && $display_subcategories eq 1) || !isset($display_subcategories) }
    <div id="subcategories">
      <h2 class="subcategory-heading">{l s='Subcategories' d='Shop.Theme.Category'}</h2>
      <ul class="subcategories-list row">
        {foreach from=$subcategories item=subcategory}
          <li class="col-6 col-md-3 col-xl-2">
            <div class="subcategory-image">
              <a
                href="{$subcategory.url}"
                {if isset($category.id) && $category.id == 5}
                  title="View Seldén {$subcategory.name|escape:'html':'UTF-8'} spars and rigging"
                {else}
                  title="{$subcategory.name|escape:'html':'UTF-8'}"
                {/if}
                class="img">
                {* MLMR_MAST_PRODUCT_RANGE_V25
                   Category 3 only: curated mast-range thumbnails.
                   All other category pages retain their existing behaviour. *}
                {assign var=mlmr_mast_tile_image value=''}
                {* MLMR_MAST_PRODUCT_RANGE_V26
                   SmartStore's live subcategory presenter does not expose the
                   category ID in $subcategory.id here, so map the five known
                   category names rendered on parent category 3. *}
                {if isset($category.id) && $category.id == 3}
                  {if $subcategory.name == 'Selden Yacht Masts'}
                    {assign var=mlmr_mast_tile_image value='/img/cms/mlmr-mast-range-selden-yacht-v25.jpg'}
                  {elseif $subcategory.name == 'Selden Keelboat Masts'}
                    {assign var=mlmr_mast_tile_image value='/img/cms/mlmr-mast-range-keelboat-v25.jpg'}
                  {elseif $subcategory.name == 'Selden Furling Masts'}
                    {assign var=mlmr_mast_tile_image value='/img/cms/mlmr-mast-range-furling-v25.jpg'}
                  {elseif $subcategory.name == 'Selden Carbon Masts'}
                    {assign var=mlmr_mast_tile_image value='/img/cms/mlmr-mast-range-carbon-v25.jpg'}
                  {elseif $subcategory.name == 'Z Spar Masts'}
                    {assign var=mlmr_mast_tile_image value='/img/cms/mlmr-mast-range-zspar-v25.jpg'}
                  {/if}
                {/if}

                {if $mlmr_mast_tile_image}
                  <img
                    class="img-fluid mlmr-mast-range-curated"
                    src="{$mlmr_mast_tile_image}"
                    alt="{$subcategory.name|escape:'html':'UTF-8'}"
                    loading="lazy"
                    width="800"
                    height="360" />
                {elseif !empty($subcategory.image.large.url)}
                  <img
                    class="img-fluid"
                    src="{$subcategory.image.large.url}"
                    {if isset($category.id) && $category.id == 5}
                      alt="{$subcategory.name|escape:'html':'UTF-8'} sailing class logo"
                      title="Seldén {$subcategory.name|escape:'html':'UTF-8'} spars and rigging"
                    {else}
                      alt="{$subcategory.name|escape:'html':'UTF-8'}"
                    {/if}
                    loading="lazy"
                    width="{$subcategory.image.large.width}"
                    height="{$subcategory.image.large.height}" />
                {/if}
              </a>
            </div>
            <h5 class="mt-2 mb-3 text-center">
              <a class="subcategory-name h5" href="{$subcategory.url}">
                {$subcategory.name|truncate:25:'...'|escape:'html':'UTF-8'}
              </a>
            </h5>
          </li>
        {/foreach}
      </ul>
    </div>
  {/if}
{/if}