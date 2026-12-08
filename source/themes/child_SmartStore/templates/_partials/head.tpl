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
{block name='head_charset'}
    <meta charset="utf-8">
{/block}
{block name='head_ie_compatibility'}
    <meta http-equiv="x-ua-compatible" content="ie=edge">
{/block}

{block name='head_seo'}
<title>{block name='head_seo_title'}{$page.meta.title}{/block}</title>
<meta name="description" content="{block name='head_seo_description'}{$page.meta.description}{/block}">
<meta name="keywords" content="{block name='head_seo_keywords'}{$page.meta.keywords}{/block}">
{if $page.meta.robots !== 'index'}
<meta name="robots" content="{$page.meta.robots}">
{/if}
{if $page.canonical}
<link rel="canonical" href="{$page.canonical}">
{/if}

{block name='head_hreflang'}
{foreach from=$urls.alternative_langs item=pageUrl key=code}
<link rel="alternate" href="{$pageUrl}" hreflang="{$code}">
{/foreach}
{/block}
{/block}

{block name='head_microdata'}
    {include file="_partials/microdata/head-jsonld.tpl"}
  {/block}
  
  {block name='head_microdata_special'}{/block}
  
  {block name='head_pagination_seo'}
    {include file="_partials/pagination-seo.tpl"}
  {/block}

  {block name='head_open_graph'}
    {if isset($product)}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="{$product.cover.large.url}" />
    {elseif $page.page_name != 'product'}
    <meta property="og:title" content="{$page.meta.title}" />
    <meta property="og:description" content="{$page.meta.description}" />
    <meta property="og:url" content="{$urls.current_url}" />
    <meta property="og:site_name" content="{$shop.name}" />
    <meta property="og:type" content="website" />
    {* MLMR R8.2: use the same selection as the page and Article JSON-LD. *}
    {include file="_partials/mlmr-preferred-image.tpl"}
    <meta name="twitter:card" content="summary_large_image" />
    {if !empty($mlmrPreviewImage)}
    <meta property="og:image" content="{$mlmrPreviewImage|escape:'htmlall':'UTF-8'}" />
    <meta property="og:image:alt" content="{$mlmrPreviewAlt|escape:'htmlall':'UTF-8'}" />
    <meta name="twitter:image" content="{$mlmrPreviewImage|escape:'htmlall':'UTF-8'}" />
    <meta name="twitter:image:alt" content="{$mlmrPreviewAlt|escape:'htmlall':'UTF-8'}" />
    {if $page.meta.robots == 'index'}<meta name="robots" content="max-image-preview:large" />{/if}
    {else}
    <meta property="og:image" content="https://martinleaning.co.uk/img/OG-Logo.png" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="Martin Leaning Masts &amp; Rigging" />
    <meta name="twitter:image" content="https://martinleaning.co.uk/img/OG-Logo.png" />
    {/if}
    {/if}
  {/block}  

{block name='head_viewport'}
<meta name="viewport" content="width=device-width, initial-scale=1">
{/block}

{block name='head_icons'}
<link rel="icon" type="image/vnd.microsoft.icon" href="{$shop.favicon}?{$shop.favicon_update_time}">
<link rel="shortcut icon" type="image/x-icon" href="{$shop.favicon}?{$shop.favicon_update_time}">
{/block}

{block name='stylesheets'}
{include file="_partials/stylesheets.tpl" stylesheets=$stylesheets}
{/block}

{block name='javascript_head'}
{include file="_partials/javascript.tpl" javascript=$javascript.head vars=$js_custom_vars}

 
{/block}

{block name='hook_header'}
{$HOOK_HEADER nofilter}
{/block}

{block name='hook_extra'}{/block}