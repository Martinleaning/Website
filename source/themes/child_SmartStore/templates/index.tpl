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
{extends file='page.tpl'}
{block name='page_content_container'}
    <section id="content" class="page-home">
        {block name='page_content_top'}{/block}
        {block name='page_content'}
            {literal}<style>
            body#index #bonslick .box-bonslick h1 {color:#666;font-size:24px;font-weight:800;margin:0 0 11px;line-height:1.1;text-transform:uppercase;transform:translateY(-200%);transition:all 1s ease-in-out .9s;opacity:0;}
            body#index #bonslick .slick-active .box-bonslick h1, body#index #bonslick .bonslick-slider:not(.slick-initialized) > li:first-child .box-bonslick h1 {transform:translateY(0);opacity:1;}
            body#index .mlmr-home-pricing {display:flex;align-items:center;gap:12px;margin:10px 0 14px;padding:9px 12px;border:1px solid #dce6eb;border-left:3px solid #38bfe4;background:#f8fafb;text-align:left;}
            body#index .mlmr-home-pricing h2 {flex:0 0 auto;font-size:15px;font-weight:600;text-transform:none;margin:0;line-height:1.25;}
            body#index .mlmr-home-pricing-links {display:flex;flex:1;flex-wrap:wrap;align-items:center;justify-content:space-evenly;gap:5px 10px;}
            body#index .mlmr-home-pricing-links a {display:inline-flex;align-items:center;gap:4px;color:#295379;text-decoration:none;font-weight:600;font-size:13px;line-height:1.25;padding:4px 6px;border:1px solid #d3e5ed;background:#f1f8fb;border-radius:4px;}
            body#index .mlmr-home-pricing-links a::after {content:"\2192";color:#167b9e;}
            body#index .mlmr-home-pricing-links a:hover,body#index .mlmr-home-pricing-links a:focus-visible {background:#e0f2f8;border-color:#85c9dc;text-decoration:underline;}
            body#index .mlmr-home-inspection-price strong {font-weight:700;white-space:nowrap;}
            @media(max-width:1100px){body#index .mlmr-home-pricing {flex-direction:column;align-items:stretch;gap:5px;}body#index .mlmr-home-pricing h2 {text-align:center;}}
            @media(max-width:767px){body#index #bonslick .box-bonslick h1 {font-size:11px;font-weight:400;}body#index .mlmr-home-pricing {margin:8px 0 12px;padding:7px 8px;}body#index .mlmr-home-pricing-links {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:3px 6px;}body#index .mlmr-home-pricing-links a {min-height:38px;justify-content:center;text-align:center;font-size:12px;}}
            </style>{/literal}
            {block name='hook_home'}
                {$HOOK_HOME nofilter}
            {/block}
        {/block}
    </section>
{/block}