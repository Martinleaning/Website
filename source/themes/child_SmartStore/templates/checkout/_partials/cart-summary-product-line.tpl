{**
* 2007-2020 PrestaShop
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
* @author PrestaShop SA <contact@prestashop.com>
    * @copyright 2007-2020 PrestaShop SA
    * @license https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
    * International Registered Trademark & Property of PrestaShop SA
    *}
{block name='cart_summary_product_line'}

    {* ============================================================
       MLMR Custom Build checkout image
       ------------------------------------------------------------
       The Dynamic Product customization HTML now contains hidden
       data-dp-summary-* spans created by display-input-summary.tpl.

       Single-image products:
         summary

       Multi-image running-rigging products:
         summary_fitting
         summary_left_end
         summary_right_end

       If none exist, preserve Tuni-Soft's generated preview as a
       fallback for other Dynamic Product configurations.
       ============================================================ *}

    {assign var='mlmr_summary_image' value=''}
    {assign var='mlmr_summary_fitting' value=''}
    {assign var='mlmr_summary_left_end' value=''}
    {assign var='mlmr_summary_right_end' value=''}
    {assign var='mlmr_preview_fallback' value=''}

    {if is_array($product.customizations) && $product.customizations|count}
        {foreach from=$product.customizations item='mlmr_customization'}
            {foreach from=$mlmr_customization.fields item='mlmr_field'}
                {if (int)$mlmr_field.id_module && !empty($mlmr_field.text)}

                    {if !$mlmr_summary_image}
                        {assign var='mlmr_candidate' value=$mlmr_field.text|regex_replace:'/^[\s\S]*?data-dp-summary-name="summary"[\s\S]*?data-dp-summary-image="([^"]+)"[\s\S]*$/':'$1'}
                        {if $mlmr_candidate != $mlmr_field.text}
                            {assign var='mlmr_summary_image' value=$mlmr_candidate}
                        {/if}
                    {/if}

                    {if !$mlmr_summary_fitting}
                        {assign var='mlmr_candidate' value=$mlmr_field.text|regex_replace:'/^[\s\S]*?data-dp-summary-name="summary_fitting"[\s\S]*?data-dp-summary-image="([^"]+)"[\s\S]*$/':'$1'}
                        {if $mlmr_candidate != $mlmr_field.text}
                            {assign var='mlmr_summary_fitting' value=$mlmr_candidate}
                        {/if}
                    {/if}

                    {if !$mlmr_summary_left_end}
                        {assign var='mlmr_candidate' value=$mlmr_field.text|regex_replace:'/^[\s\S]*?data-dp-summary-name="summary_left_end"[\s\S]*?data-dp-summary-image="([^"]+)"[\s\S]*$/':'$1'}
                        {if $mlmr_candidate != $mlmr_field.text}
                            {assign var='mlmr_summary_left_end' value=$mlmr_candidate}
                        {/if}
                    {/if}

                    {if !$mlmr_summary_right_end}
                        {assign var='mlmr_candidate' value=$mlmr_field.text|regex_replace:'/^[\s\S]*?data-dp-summary-name="summary_right_end"[\s\S]*?data-dp-summary-image="([^"]+)"[\s\S]*$/':'$1'}
                        {if $mlmr_candidate != $mlmr_field.text}
                            {assign var='mlmr_summary_right_end' value=$mlmr_candidate}
                        {/if}
                    {/if}

                    {if !$mlmr_preview_fallback}
                        {assign var='mlmr_candidate' value=$mlmr_field.text|regex_replace:'/^[\s\S]*?<a[^>]*class="[^"]*dp_thumb_view[^"]*"[^>]*href="([^"]+)"[\s\S]*$/':'$1'}
                        {if $mlmr_candidate != $mlmr_field.text}
                            {assign var='mlmr_preview_fallback' value=$mlmr_candidate}
                        {/if}
                    {/if}

                {/if}
            {/foreach}
        {/foreach}
    {/if}

    {assign var='mlmr_component_count' value=0}
    {if $mlmr_summary_fitting}{assign var='mlmr_component_count' value=$mlmr_component_count+1}{/if}
    {if $mlmr_summary_left_end}{assign var='mlmr_component_count' value=$mlmr_component_count+1}{/if}
    {if $mlmr_summary_right_end}{assign var='mlmr_component_count' value=$mlmr_component_count+1}{/if}

    <div class="media-left col-3">
        <a href="{$product.url}" title="{$product.name}">

            {* Standing rigging / other one-piece Custom Build image. *}
            {if $mlmr_summary_image}
                <img src="{$mlmr_summary_image|escape:'htmlall':'UTF-8'}"
                     class="product-image mlmr-checkout-custom-build-image"
                     alt="{$product.name|escape:'quotes'}"
                     loading="lazy">

            {* Running rigging: one available component image. *}
            {elseif $mlmr_component_count == 1}
                {if $mlmr_summary_fitting}
                    {assign var='mlmr_single_component' value=$mlmr_summary_fitting}
                {elseif $mlmr_summary_left_end}
                    {assign var='mlmr_single_component' value=$mlmr_summary_left_end}
                {else}
                    {assign var='mlmr_single_component' value=$mlmr_summary_right_end}
                {/if}

                <img src="{$mlmr_single_component|escape:'htmlall':'UTF-8'}"
                     class="product-image mlmr-checkout-custom-build-image"
                     alt="{$product.name|escape:'quotes'}"
                     loading="lazy">

            {* Running rigging: compose two/three Summary images side by side.
               Keep a hidden product-image as the target used by the existing
               v5 Tuni-Soft cart-summary JS. *}
            {elseif $mlmr_component_count > 1}

                {if $mlmr_summary_fitting}
                    {assign var='mlmr_first_component' value=$mlmr_summary_fitting}
                {elseif $mlmr_summary_left_end}
                    {assign var='mlmr_first_component' value=$mlmr_summary_left_end}
                {else}
                    {assign var='mlmr_first_component' value=$mlmr_summary_right_end}
                {/if}

                <img src="{$mlmr_first_component|escape:'htmlall':'UTF-8'}"
                     class="product-image mlmr-checkout-custom-build-image"
                     alt="{$product.name|escape:'quotes'}"
                     loading="lazy"
                     style="display:none">

                <span class="mlmr-cart-summary-images"
                      style="display:flex;width:100%;align-items:flex-start;justify-content:flex-start;gap:0;overflow:hidden">

                    {if $mlmr_summary_fitting}
                        <img src="{$mlmr_summary_fitting|escape:'htmlall':'UTF-8'}"
                             alt=""
                             loading="lazy"
                             style="display:block;width:{if $mlmr_component_count == 2}50%{else}33.3333%{/if};max-width:{if $mlmr_component_count == 2}50%{else}33.3333%{/if};height:auto;object-fit:contain;margin:0;padding:0">
                    {/if}

                    {if $mlmr_summary_left_end}
                        <img src="{$mlmr_summary_left_end|escape:'htmlall':'UTF-8'}"
                             alt=""
                             loading="lazy"
                             style="display:block;width:{if $mlmr_component_count == 2}50%{else}33.3333%{/if};max-width:{if $mlmr_component_count == 2}50%{else}33.3333%{/if};height:auto;object-fit:contain;margin:0;padding:0">
                    {/if}

                    {if $mlmr_summary_right_end}
                        <img src="{$mlmr_summary_right_end|escape:'htmlall':'UTF-8'}"
                             alt=""
                             loading="lazy"
                             style="display:block;width:{if $mlmr_component_count == 2}50%{else}33.3333%{/if};max-width:{if $mlmr_component_count == 2}50%{else}33.3333%{/if};height:auto;object-fit:contain;margin:0;padding:0">
                    {/if}
                </span>

            {* Other Dynamic Product fallback. *}
            {elseif $mlmr_preview_fallback}
                <img src="{$mlmr_preview_fallback|escape:'htmlall':'UTF-8'}"
                     class="product-image"
                     alt="{$product.name|escape:'quotes'}"
                     loading="lazy">

            {* Standard PrestaShop product. *}
            {elseif $product.default_image}
                <img src="{$product.default_image.bySize.medium_default.url}"
                     class="product-image"
                     alt="{$product.name|escape:'quotes'}"
                     loading="lazy">
            {else}
                <img src="{$urls.no_picture_image.bySize.medium_default.url}"
                     class="product-image"
                     loading="lazy" />
            {/if}
        </a>
    </div>

    <div class="media-body col-9">
        <span class="product-name">{$product.name}</span>
        <span class="product-quantity">x{$product.quantity}</span>
        <span class="product-price float-xs-right">{$product.price}</span>
        {hook h='displayProductPriceBlock' product=$product type="unit_price"}
        {foreach from=$product.attributes key="attribute" item="value"}
            <div class="product-line-info product-line-info-secondary text-muted">
                <span class="label">{$attribute}:</span>
                <span class="value">{$value}</span>
            </div>
        {/foreach}


        {* MLMR_PACKAGE_CHECKOUT_SPEC_V2 *}
        {if isset($product.mlmr_package_spec) && $product.mlmr_package_spec|count}

            <div class="mlmr-package-checkout-spec">

                {foreach from=$product.mlmr_package_spec item=mlmr_spec}

                    <div class="product-line-info product-line-info-secondary mlmr-package-checkout-spec__row">

                        <strong class="label">
                            {$mlmr_spec.label|escape:'htmlall':'UTF-8'}:
                        </strong>

                        <span class="value">
                            {$mlmr_spec.value|escape:'htmlall':'UTF-8'}
                        </span>

                    </div>

                {/foreach}

            </div>

        {/if}


        <br />
    </div>
{/block}
