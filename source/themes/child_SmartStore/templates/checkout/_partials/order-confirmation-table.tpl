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
<div id="order-items" class="col-12">

    {block name='order_items_table_head'}
        <h3 class="card-title h3">{l s='Order items' d='Shop.Theme.Checkout'}</h3>
    {/block}

    <div class="order-confirmation-table row">

        {block name='order_confirmation_table'}
            {foreach from=$products item=product}
                <div class="order-line row {if isset($product.mlmr_package_spec) && $product.mlmr_package_spec|count}col-12 mlmr-package-order-line{else}col-12 col-md-4{/if}">
                    <div class="{if isset($product.mlmr_package_spec) && $product.mlmr_package_spec|count}col-12 col-md-3 mlmr-package-order-image{else}col-5 col-sm-6{/if}">
                        <span class="image">
                            {if $product.default_image}
                                <img src="{$product.default_image.bySize.medium_default.url}" class="product-image"
                                    alt="{$product.name|escape:'quotes'}" loading="lazy">
                            {else}
                                <img src="{$urls.no_picture_image.bySize.medium_default.url}" class="product-image"
                                    loading="lazy" />
                            {/if}
                        </span>
                    </div>
                    <div class="{if isset($product.mlmr_package_spec) && $product.mlmr_package_spec|count}col-12 col-md-9 details mlmr-package-order-details{else}col-7 col-sm-6 details{/if}">
                        {if $add_product_link}<a href="{$product.url}" target="_blank">{/if}
                            {* MLMR_PACKAGE_ORDER_CONFIRMATION_V5 *}
                            {if isset($product.mlmr_package_spec) && $product.mlmr_package_spec|count}
                                <span class="order-confirmation-name mlmr-package-order-title">
                                    {$product.name}
                                </span>
                            {else}
                                <span class="order-confirmation-name">{l s='Name:' d='Shop.Theme.Catalog'} {$product.name}</span>
                            {/if}
                            <span class="order-confirmation-price">{l s='Price:' d='Shop.Theme.Catalog'} {$product.price}</span>
                            <span class="order-confirmation-quantity">{l s='Quantity:' d='Shop.Theme.Catalog'}
                                {$product.quantity}</span>
                            <span class="order-confirmation-price">{l s='Total price:' d='Shop.Theme.Catalog'}
                                {$product.total}</span>

                            {if isset($product.mlmr_package_spec) && $product.mlmr_package_spec|count}
                                <div class="mlmr-package-order-spec mlmr-order-package-table-wrap">

                                    <table class="mlmr-order-package-table">
                                        <thead>
                                            <tr>
                                                <th>Line</th>
                                                <th>Rope Type</th>
                                                <th class="mlmr-order-package-centre">Qty</th>
                                                <th>Diameter</th>
                                                <th>Length</th>
                                                <th>Colour</th>
                                                <th>Fitting</th>
                                                <th>End 1 Finish</th>
                                                <th>End 2 Finish</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            {foreach from=$product.mlmr_package_spec item=mlmr_spec}
                                                <tr>
                                                    <th scope="row">
                                                        {$mlmr_spec.label|escape:'htmlall':'UTF-8'}
                                                    </th>

                                                    <td>
                                                        {$mlmr_spec.rope_type|default:'—'|escape:'htmlall':'UTF-8'}
                                                    </td>

                                                    <td class="mlmr-order-package-centre">
                                                        {$mlmr_spec.qty|default:'—'}
                                                    </td>

                                                    <td>
                                                        {$mlmr_spec.diameter|default:'—'|escape:'htmlall':'UTF-8'}
                                                    </td>

                                                    <td>
                                                        {$mlmr_spec.length|default:'—'|escape:'htmlall':'UTF-8'}
                                                    </td>

                                                    <td>
                                                        {$mlmr_spec.colour|default:'—'|escape:'htmlall':'UTF-8'}
                                                    </td>

                                                    <td>
                                                        {$mlmr_spec.fitting|default:'—'|escape:'htmlall':'UTF-8'}
                                                    </td>

                                                    <td>
                                                        {$mlmr_spec.end1|default:'—'|escape:'htmlall':'UTF-8'}
                                                    </td>

                                                    <td>
                                                        {$mlmr_spec.end2|default:'—'|escape:'htmlall':'UTF-8'}
                                                    </td>
                                                </tr>
                                            {/foreach}
                                        </tbody>
                                    </table>

                                </div>
                            {/if}
                            {if $add_product_link}</a>{/if}
                        {if !(isset($product.mlmr_package_spec) && $product.mlmr_package_spec|count) && is_array($product.customizations) && $product.customizations|count}
                            {foreach from=$product.customizations item="customization"}
                                <div class="customizations">
                                    <a href="#" data-toggle="modal"
                                        data-target="#product-customizations-modal-{$customization.id_customization}">{l s='Product customization' d='Shop.Theme.Catalog'}</a>
                                </div>
                                <div class="modal fade customization-modal"
                                    id="product-customizations-modal-{$customization.id_customization}" tabindex="-1" role="dialog"
                                    aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h4 class="modal-title">{l s='Product customization' d='Shop.Theme.Catalog'}</h4>
                                            </div>
                                            <div class="modal-body">
                                                {foreach from=$customization.fields item="field"}
                                                    <div class="product-customization-line row">
                                                        <div class="col-sm-3 col-xs-4 label">
                                                            {$field.label}
                                                        </div>
                                                        <div class="col-sm-9 col-xs-8 value">
                                                            {if $field.type == 'text'}
                                                                {if (int)$field.id_module}
                                                                    {$field.text nofilter}
                                                                {else}
                                                                    {$field.text}
                                                                {/if}
                                                            {elseif $field.type == 'image'}
                                                                <img src="{$field.image.small.url}">
                                                            {/if}
                                                        </div>
                                                    </div>
                                                {/foreach}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {/foreach}
                        {/if}
                        {hook h='displayProductPriceBlock' product=$product type="unit_price"}
                    </div>
                </div>
            {/foreach}
            <hr>
            <div class="container">
                <table>
                    {foreach $subtotals as $subtotal}
                        {if $subtotal.type !== 'tax' && $subtotal.label !== null}
                            <tr>
                                <td>{$subtotal.label}</td>
                                <td>{$subtotal.value}</td>
                            </tr>
                        {/if}
                    {/foreach}
                    {if $subtotals.tax.label !== null}
                        <tr class="sub">
                            <td>{$subtotals.tax.label}</td>
                            <td>{$subtotals.tax.value}</td>
                        </tr>
                    {/if}
                    <tr class="font-weight-bold">
                        <td><span class="text-uppercase">{$totals.total.label}</span> {$labels.tax_short}</td>
                        <td>{$totals.total.value}</td>
                    </tr>
                </table>
            </div>
        {/block}
    </div>
</div>