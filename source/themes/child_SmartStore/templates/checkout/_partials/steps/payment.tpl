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
{extends file='checkout/_partials/steps/checkout-step.tpl'}

{block name='step_content'}

    {hook h='displayPaymentTop'}

    {* used by javascript to correctly handle cart updates when we are on payment step (eg vouchers added) *}
    <div style="display:none" class="js-cart-payment-step-refresh"></div>

    {if !empty($display_transaction_updated_info)}
        <p class="cart-payment-step-refreshed-info">
            {l s='Transaction amount has been correctly updated' d='Shop.Theme.Checkout'}
        </p>
    {/if}

    {if $is_free}
        <p>{l s='No payment needed for this order' d='Shop.Theme.Checkout'}</p>
    {/if}
    <div class="payment-options {if $is_free}d-none{/if}">
        {foreach from=$payment_options item="module_options"}
            {foreach from=$module_options item="option"}
                <div>
                    <div id="{$option.id}-container" class="payment-option mlmr-payment-option--{$option.module_name}">
                        {* This is the way an option should be selected when Javascript is enabled *}
                        <span class="custom-radio float-xs-left">
                            <input class="ps-shown-by-js {if $option.binary} binary {/if}" id="{$option.id}"
                                data-module-name="{$option.module_name}" name="payment-option" type="radio" required
                                {if $selected_payment_option==$option.id || $is_free || (!$selected_payment_option && $option.module_name=='stripe_official')} checked {/if}>
                            <span></span>
                        </span>
                        {* This is the way an option should be selected when Javascript is disabled *}
                        <form method="GET" class="ps-hidden-by-js">
                            {if $option.id === $selected_payment_option}
                                {l s='Selected' d='Shop.Theme.Checkout'}
                            {else}
                                <button class="ps-hidden-by-js" type="submit" name="select_payment_option" value="{$option.id}">
                                    {l s='Choose' d='Shop.Theme.Actions'}
                                </button>
                            {/if}
                        </form>

                        <label for="{$option.id}">

                            {if $option.module_name=='stripe_official' && !$option.logo}
                                <span class="mlmr-payment-method-icon mlmr-payment-method-icon--online" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
                                        <path d="M3 5h18a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2zm0 3v2h18V8H3zm2 6v2h6v-2H5z"/>
                                    </svg>
                                </span>
                            {/if}

                            {if $option.module_name=='ps_wirepayment' && !$option.logo}
                                <span class="mlmr-payment-method-icon mlmr-payment-method-icon--bank" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" focusable="false" aria-hidden="true">
                                        <path d="M12 2 2 7v2h20V7L12 2zM4 11v7h2v-7H4zm5 0v7h2v-7H9zm5 0v7h2v-7h-2zm5 0v7h2v-7h-2zM2 20v2h20v-2H2z"/>
                                    </svg>
                                </span>
                            {/if}

                            {if $option.logo}
                                <img class="mlmr-payment-method-logo" src="{$option.logo}" alt="">
                            {/if}

                            <span class="mlmr-payment-method-name">{$option.call_to_action_text}</span>
                        </label>

                    </div>
                </div>

                {if $option.additionalInformation}
                    <div id="{$option.id}-additional-information"
                        class="js-additional-information definition-list additional-information{if $option.module_name=='ps_wirepayment'} mlmr-selected-payment-info mlmr-bank-transfer-info{/if}{if $option.module_name=='bongooglepay'} mlmr-selected-payment-info mlmr-googlepay-info{/if}{if $option.id != $selected_payment_option && !(!$selected_payment_option && $option.module_name=='stripe_official')} ps-hidden {/if}">

                        {if $option.module_name=='ps_wirepayment'}

                            <div class="mlmr-payment-selected-title">
                                Pay by bank transfer selected.
                            </div>

                            <div class="mlmr-payment-selected-divider"></div>

                            <div class="mlmr-payment-selected-body">
                                <span class="mlmr-payment-selected-graphic" aria-hidden="true">
                                    <svg viewBox="0 0 48 40" focusable="false" aria-hidden="true">
                                        <rect x="2" y="4" width="29" height="27" rx="2"></rect>
                                        <path d="M7 9h19"></path>
                                        <path d="M30 20h14"></path>
                                        <path d="M39 15l5 5-5 5"></path>
                                    </svg>
                                </span>

                                <div class="mlmr-payment-selected-content">
                                    {$option.additionalInformation nofilter}

                                    <p class="mlmr-payment-confirmation-instruction">
                                        Agree to Terms and Conditions and press
                                        <strong>ORDER WITH AN OBLIGATION TO PAY</strong>.
                                    </p>
                                </div>
                            </div>

                        {elseif $option.module_name=='bongooglepay'}

                            <div class="mlmr-payment-selected-title">
                                Google Pay selected.
                            </div>

                            <div class="mlmr-payment-selected-divider"></div>

                            <div class="mlmr-payment-selected-body">
                                <span class="mlmr-payment-selected-graphic" aria-hidden="true">
                                    <svg viewBox="0 0 48 40" focusable="false" aria-hidden="true">
                                        <rect x="2" y="4" width="29" height="27" rx="2"></rect>
                                        <path d="M7 9h19"></path>
                                        <path d="M30 20h14"></path>
                                        <path d="M39 15l5 5-5 5"></path>
                                    </svg>
                                </span>

                                <div class="mlmr-payment-selected-content">
                                    {$option.additionalInformation nofilter}

                                    <p class="mlmr-payment-confirmation-instruction">
                                        Agree to Terms and Conditions and press
                                        <strong>ORDER WITH AN OBLIGATION TO PAY</strong>.
                                    </p>
                                </div>
                            </div>

                        {else}

                            {$option.additionalInformation nofilter}

                        {/if}

                    </div>
                {/if}

                <div id="pay-with-{$option.id}-form"
                    class="js-payment-option-form mlmr-payment-option-form mlmr-payment-option-form--{$option.module_name} {if $option.id != $selected_payment_option && !(!$selected_payment_option && $option.module_name=='stripe_official')} ps-hidden {/if}">
                    {if $option.form}
                        {$option.form nofilter}
                    {else}
                        <form id="payment-form" method="POST" action="{$option.action nofilter}">
                            {foreach from=$option.inputs item=input}
                                <input type="{$input.type}" name="{$input.name}" value="{$input.value}">
                            {/foreach}
                            <button style="display:none" id="pay-with-{$option.id}" type="submit"></button>
                        </form>
                    {/if}
                </div>
            {/foreach}
        {foreachelse}
            <p class="alert alert-danger">{l s='Unfortunately, there are no payment method available.' d='Shop.Theme.Checkout'}
            </p>
        {/foreach}
    </div>

    {if $conditions_to_approve|count}
        <p class="ps-hidden-by-js">
            {* At the moment, we're not showing the checkboxes when JS is disabled
        because it makes ensuring they were checked very tricky and overcomplicates
        the template. Might change later.
        *}
            {l s='By confirming the order, you certify that you have read and agree with all of the conditions below:' d='Shop.Theme.Checkout'}
        </p>

        <form id="conditions-to-approve" method="GET">
            <ul>
                {foreach from=$conditions_to_approve item="condition" key="condition_name"}
                    <li class="d-flex">
                        <div class="condition-label">
                            <label class="js-terms" for="conditions_to_approve[{$condition_name}]">
                                <span class="custom-checkbox">
                                    <input id="conditions_to_approve[{$condition_name}]"
                                        name="conditions_to_approve[{$condition_name}]" required type="checkbox" value="1"
                                        class="ps-shown-by-js">
                                    <span><i class="material-icons rtl-no-flip checkbox-checked">&#xE5CA;</i></span>
                                </span>
                                {$condition nofilter}
                            </label>
                        </div>
                    </li>
                {/foreach}
            </ul>
        </form>
    {/if}

    {if $show_final_summary}
        {include file='checkout/_partials/order-final-summary.tpl'}
    {/if}

    <div id="payment-confirmation">
        <div class="ps-shown-by-js">
            <button type="submit" {if !$selected_payment_option && _PS_VERSION_ < '1.7.8.'} disabled {/if}
                class="btn btn-primary center-block {if !$selected_payment_option && _PS_VERSION_ >= '1.7.8.'}disabled{/if}">
                {l s='Order with an obligation to pay' d='Shop.Theme.Checkout'}
            </button>
            {if $show_final_summary}
                <article class="alert alert-danger mt-2 js-alert-payment-conditions" role="alert" data-alert="danger">
                    {l
                        s='Please make sure you\'ve chosen a [1]payment method[/1] and accepted the [2]terms and conditions[/2].'
                        sprintf=[
                        '[1]' => '<a href="#checkout-payment-step">',
                            '[/1]' => '</a>',
                        '[2]' => '<a href="#conditions-to-approve">',
                            '[/2]' => '</a>'
                        ]
                        d='Shop.Theme.Checkout'
                        }
                </article>
            {/if}
        </div>
        <div class="ps-hidden-by-js">
            {if $selected_payment_option and $all_conditions_approved}
                <label
                    for="pay-with-{$selected_payment_option}">{l s='Order with an obligation to pay' d='Shop.Theme.Checkout'}</label>
            {/if}
        </div>
    </div>

    {hook h='displayPaymentByBinaries'}

    <div class="modal fade" id="modal">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal" aria-label="{l s='Close' d='Shop.Theme.Global'}">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="js-modal-content"></div>
            </div>
        </div>
    </div>
{/block}