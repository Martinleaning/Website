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
<script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name" : "Martin Leaning Masts & Rigging",
    "url" : "{$urls.pages.index}",
    "@id": "https://martinleaning.co.uk/#organization",
    "description": "Yacht mast and rigging services, standing and running rigging, furling systems and deck hardware in Portsmouth, United Kingdom.",
    "telephone": "+442392371157",
    "email": "info@martinleaning.co.uk",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "South Lockside, Port Solent",
      "addressLocality": "Portsmouth",
      "postalCode": "PO6 4TJ",
      "addressCountry": "GB"
    },
    "sameAs": [
      "https://www.premiermarinas.com/onsite-businesses/martin-leaning-masts-rigging",
      "https://www.yell.com/biz/martin-leaning-masts-rigging-portsmouth-3206793/"
    ],
    {if !($page.page_name == "category" && $category.name == "Standing Rigging")}
    "hasMerchantReturnPolicy": {
      "@type": "MerchantReturnPolicy",
      "applicableCountry": "GB",
      "returnPolicyCountry": "GB",
      "returnPolicyCategory": "https://schema.org/MerchantReturnFiniteReturnWindow",
      "merchantReturnDays": 30,
      "returnMethod": "https://schema.org/ReturnByMail",
      "returnFees": "https://schema.org/ReturnFeesCustomerResponsibility",
      "restockingFee": 0,
      "merchantReturnLink": "https://martinleaning.co.uk/content/11-returns-policy"
    },
    {/if}
    "hasShippingService": {
      "@type": "ShippingService",
      "@id": "https://martinleaning.co.uk/#standard-uk-delivery",
      "name": "Standard UK Delivery",
      "fulfillmentType": "https://schema.org/FulfillmentTypeDelivery",
      "shippingConditions": {
        "@type": "ShippingConditions",
        "shippingDestination": {
          "@type": "DefinedRegion",
          "addressCountry": "GB"
        },
        "transitTime": {
          "@type": "ServicePeriod",
          "businessDays": [
            "https://schema.org/Monday",
            "https://schema.org/Tuesday",
            "https://schema.org/Wednesday",
            "https://schema.org/Thursday",
            "https://schema.org/Friday"
          ],
          "duration": {
            "@type": "QuantitativeValue",
            "minValue": 4,
            "maxValue": 7,
            "unitCode": "DAY"
          }
        }
      }
    }
    {if $shop.logo_details}
     ,"logo": {
        "@type": "ImageObject",
        "url":"{$shop.logo_details.src}"
      }
    {/if}
  }
</script>

{* MLMR R4.2.2: verified yacht manufacturer-category cohort; existing CMS model labels. *}
{assign var='mlmrYachtEligible' value=false}
{if $page.page_name == 'cms' && isset($cms.id) && isset($cms.id_cms_category)
    && isset($cms.active) && $cms.active == 1 && isset($cms.indexation) && $cms.indexation == 1
    && $page.meta.robots == 'index' && !empty($page.canonical)
    && $language.iso_code == 'en' && !empty($cms.meta_title)
    && ($cms.id_cms_category == 7 || $cms.id_cms_category == 8 || $cms.id_cms_category == 9 || $cms.id_cms_category == 10 || $cms.id_cms_category == 11 || $cms.id_cms_category == 12 || $cms.id_cms_category == 13 || $cms.id_cms_category == 14 || $cms.id_cms_category == 15 || $cms.id_cms_category == 16 || $cms.id_cms_category == 17 || $cms.id_cms_category == 18 || $cms.id_cms_category == 19 || $cms.id_cms_category == 20 || $cms.id_cms_category == 21 || $cms.id_cms_category == 22 || $cms.id_cms_category == 23 || $cms.id_cms_category == 24 || $cms.id_cms_category == 25 || $cms.id_cms_category == 26 || $cms.id_cms_category == 27 || $cms.id_cms_category == 28 || $cms.id_cms_category == 29 || $cms.id_cms_category == 30 || $cms.id_cms_category == 31 || $cms.id_cms_category == 32 || $cms.id_cms_category == 33 || $cms.id_cms_category == 35 || $cms.id_cms_category == 36 || $cms.id_cms_category == 37 || $cms.id_cms_category == 38 || $cms.id_cms_category == 43 || $cms.id_cms_category == 44 || $cms.id_cms_category == 45 || $cms.id_cms_category == 46 || $cms.id_cms_category == 47)}
  {assign var='mlmrYachtName' value=$cms.meta_title|strip_tags:false|@html_entity_decode:51:'UTF-8'|@trim}
  {if !empty($mlmrYachtName)}
    {assign var='mlmrYachtEligible' value=true}
    {if $cms.id_cms_category == 7}
      {assign var="mlmrYachtGroup" value="Albin Yachts"}
    {elseif $cms.id_cms_category == 8}
      {assign var="mlmrYachtGroup" value="Alubat Yachts"}
    {elseif $cms.id_cms_category == 9}
      {assign var="mlmrYachtGroup" value="Bavaria Yachts"}
    {elseif $cms.id_cms_category == 10}
      {assign var="mlmrYachtGroup" value="Bavaria C-Line"}
    {elseif $cms.id_cms_category == 11}
      {assign var="mlmrYachtGroup" value="Beneteau Yachts"}
    {elseif $cms.id_cms_category == 12}
      {assign var="mlmrYachtGroup" value="Beneteau Sense"}
    {elseif $cms.id_cms_category == 13}
      {assign var="mlmrYachtGroup" value="Bowman Yachts"}
    {elseif $cms.id_cms_category == 14}
      {assign var="mlmrYachtGroup" value="Contessa Yachts"}
    {elseif $cms.id_cms_category == 15}
      {assign var="mlmrYachtGroup" value="Contest Yachts"}
    {elseif $cms.id_cms_category == 16}
      {assign var="mlmrYachtGroup" value="Cornish Crabbers"}
    {elseif $cms.id_cms_category == 17}
      {assign var="mlmrYachtGroup" value="Dehler Yachts"}
    {elseif $cms.id_cms_category == 18}
      {assign var="mlmrYachtGroup" value="Dufour Yachts"}
    {elseif $cms.id_cms_category == 19}
      {assign var="mlmrYachtGroup" value="Etap Yachts"}
    {elseif $cms.id_cms_category == 20}
      {assign var="mlmrYachtGroup" value="Hallberg-Rassy"}
    {elseif $cms.id_cms_category == 21}
      {assign var="mlmrYachtGroup" value="Hanse Yachts"}
    {elseif $cms.id_cms_category == 22}
      {assign var="mlmrYachtGroup" value="Hunter Marine (US) Yachts"}
    {elseif $cms.id_cms_category == 23}
      {assign var="mlmrYachtGroup" value="J/Boats"}
    {elseif $cms.id_cms_category == 24}
      {assign var="mlmrYachtGroup" value="Jeanneau Yachts"}
    {elseif $cms.id_cms_category == 25}
      {assign var="mlmrYachtGroup" value="Malo Yachts"}
    {elseif $cms.id_cms_category == 26}
      {assign var="mlmrYachtGroup" value="Moody Yachts"}
    {elseif $cms.id_cms_category == 27}
      {assign var="mlmrYachtGroup" value="Najad Yachts"}
    {elseif $cms.id_cms_category == 28}
      {assign var="mlmrYachtGroup" value="Nautor's Swan"}
    {elseif $cms.id_cms_category == 29}
      {assign var="mlmrYachtGroup" value="Oyster Yachts"}
    {elseif $cms.id_cms_category == 30}
      {assign var="mlmrYachtGroup" value="Rustler Yachts"}
    {elseif $cms.id_cms_category == 31}
      {assign var="mlmrYachtGroup" value="Sadler Yachts"}
    {elseif $cms.id_cms_category == 32}
      {assign var="mlmrYachtGroup" value="Sigma Yachts"}
    {elseif $cms.id_cms_category == 33}
      {assign var="mlmrYachtGroup" value="Southerly Yachts"}
    {elseif $cms.id_cms_category == 35}
      {assign var="mlmrYachtGroup" value="Trintella Yachts"}
    {elseif $cms.id_cms_category == 36}
      {assign var="mlmrYachtGroup" value="Westerly Yachts"}
    {elseif $cms.id_cms_category == 37}
      {assign var="mlmrYachtGroup" value="X-Yachts"}
    {elseif $cms.id_cms_category == 38}
      {assign var="mlmrYachtGroup" value="Amel Yachts"}
    {elseif $cms.id_cms_category == 43}
      {assign var="mlmrYachtGroup" value="Grand Soleil Yachts"}
    {elseif $cms.id_cms_category == 44}
      {assign var="mlmrYachtGroup" value="Elan Yachts"}
    {elseif $cms.id_cms_category == 45}
      {assign var="mlmrYachtGroup" value="Arcona Yachts"}
    {elseif $cms.id_cms_category == 46}
      {assign var="mlmrYachtGroup" value="Hunter (UK) Yachts"}
    {elseif $cms.id_cms_category == 47}
      {assign var="mlmrYachtGroup" value="Sweden Yachts"}
    {/if}
  {/if}
{/if}

{include file="_partials/mlmr-preferred-image.tpl"}
<script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebPage",
    {if !empty($mlmrPreviewImage)}
    "primaryImageOfPage": {
      "@type": "ImageObject",
      "url": {$mlmrPreviewImage|@json_encode:15 nofilter}
    },
    {/if}
    "isPartOf": {
      "@type": "WebSite",
      "url":  "{$urls.pages.index}",
      "name": "Martin Leaning Masts & Rigging"
    },
    "name": "{$page.meta.title}",
    {if $mlmrYachtEligible}
    "url": {$page.canonical|@json_encode:15 nofilter},
    "@id": {$page.canonical|@json_encode:15 nofilter},
    "about": {
      "@type": "Thing",
      "name": {$mlmrYachtName|@json_encode:15 nofilter}
    },
    "keywords": {$mlmrYachtGroup|@json_encode:15 nofilter},
    "inLanguage": {$language.iso_code|@json_encode:15 nofilter}
    {else}
    "url":  "{$urls.current_url}"
    {/if}
  }
</script>

{if $page.page_name == 'index'}
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "url" : "{$urls.pages.index}",
      {if $shop.logo_details}
        "image": {
          "@type": "ImageObject",
          "url":"{$shop.logo_details.src}"
        },
      {/if}
      "potentialAction": {
        "@type": "SearchAction",
        "target": "{'--search_term_string--'|str_replace:'{search_term_string}':$link->getPageLink('search',true,null,['search_query'=>'--search_term_string--'])}",
        "query-input": "required name=search_term_string"
      }
    }
  </script>
{/if}

{if isset($breadcrumb.links[1])}
  <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {foreach from=$breadcrumb.links item=path name=breadcrumb}
          {
            "@type": "ListItem",
            "position": {$smarty.foreach.breadcrumb.iteration},
            "name": "{$path.title}",
            "item": "{$path.url}"
          }{if !$smarty.foreach.breadcrumb.last},{/if}
        {/foreach}
      ]
    }
  </script>
{/if}

{* MLMR R4.2.1: editorial Knowledge Centre CMS only; service/reference exceptions. *}
{if $page.page_name == 'cms' && isset($cms.id) && isset($cms.id_cms_category)
    && isset($cms.active) && $cms.active == 1
    && isset($cms.indexation) && $cms.indexation == 1
    && $page.meta.robots == 'index' && !empty($page.canonical)
    && $cms.id != 506 && $cms.id != 77
    && ($cms.id_cms_category == 39 || $cms.id_cms_category == 40
        || $cms.id_cms_category == 41 || $cms.id_cms_category == 42
        || $cms.id_cms_category == 49 || $cms.id_cms_category == 50
        || $cms.id_cms_category == 53 || $cms.id_cms_category == 54)}
  {assign var='mlmrArticleHeading' value=$cms.meta_title}
  {if stripos($cms.content, '<h1') !== false}
    {assign var='mlmrArticleH1' value=$cms.content|regex_replace:'/^[\s\S]*?<h1\b[^>]*>([\s\S]*?)<\/h1\s*>[\s\S]*$/i':'$1'}
    {if $mlmrArticleH1 != $cms.content && !empty($mlmrArticleH1)}
      {assign var='mlmrArticleHeading' value=$mlmrArticleH1}
    {/if}
  {/if}
  {assign var='mlmrArticleHeading' value=$mlmrArticleHeading|strip_tags:false|@html_entity_decode:51:'UTF-8'|@trim}
  {assign var='mlmrArticleDescription' value=$cms.meta_description|strip_tags:false|@html_entity_decode:51:'UTF-8'|@trim}
  {if !empty($mlmrArticleHeading)}
    <script type="application/ld+json" id="mlmr-kc-article-jsonld">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "@id": {$page.canonical|cat:'#article'|@json_encode:15 nofilter},
      "url": {$page.canonical|@json_encode:15 nofilter},
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": {$page.canonical|@json_encode:15 nofilter}
      },
      "headline": {$mlmrArticleHeading|@json_encode:15 nofilter},
      {if !empty($mlmrPreviewImage)}
      "image": {$mlmrPreviewImage|@json_encode:15 nofilter},
      {/if}
      {if !empty($mlmrArticleDescription)}
      "description": {$mlmrArticleDescription|@json_encode:15 nofilter},
      {/if}
      {if $language.iso_code == "en"}
        {if $cms.id_cms_category == 39}
        "articleSection": "Standing Rigging",
        {elseif $cms.id_cms_category == 40}
        "articleSection": "Running Rigging",
        {elseif $cms.id_cms_category == 41}
        "articleSection": "Deck Hardware",
        {elseif $cms.id_cms_category == 42}
        "articleSection": "Furling Systems",
        {elseif $cms.id_cms_category == 49}
        "articleSection": "Masts & Spars",
        {elseif $cms.id_cms_category == 50}
        "articleSection": "Kicker Systems",
        {elseif $cms.id_cms_category == 53}
        "articleSection": "Reefing Systems",
        {elseif $cms.id_cms_category == 54}
        "articleSection": "Downwind Kit",
        {/if}
      {/if}
      "inLanguage": {$language.iso_code|@json_encode:15 nofilter},
      "publisher": {
        "@type": "Organization",
        "@id": "https://martinleaning.co.uk/#organization",
        "name": "Martin Leaning Masts & Rigging",
        "url": {$urls.pages.index|@json_encode:15 nofilter}
      }
    }
    </script>
  {/if}
{/if}

{* R4.2.2: six explicitly curated editorial guides only. *}
{if $mlmrYachtEligible && ($cms.id == 79 || $cms.id == 192 || $cms.id == 203 || $cms.id == 212 || $cms.id == 217 || $cms.id == 221)}
  {assign var='mlmrArticleHeading' value=$cms.meta_title}
  {if stripos($cms.content, '<h1') !== false}
    {assign var='mlmrArticleH1' value=$cms.content|regex_replace:'/^[\s\S]*?<h1\b[^>]*>([\s\S]*?)<\/h1\s*>[\s\S]*$/i':'$1'}
    {if $mlmrArticleH1 != $cms.content && !empty($mlmrArticleH1)}
      {assign var='mlmrArticleHeading' value=$mlmrArticleH1}
    {/if}
  {/if}
  {assign var='mlmrArticleHeading' value=$mlmrArticleHeading|strip_tags:false|@html_entity_decode:51:'UTF-8'|@trim}
  {assign var='mlmrArticleDescription' value=$cms.meta_description|strip_tags:false|@html_entity_decode:51:'UTF-8'|@trim}
  {if !empty($mlmrArticleHeading)}
    <script type="application/ld+json" id="mlmr-yacht-article-jsonld">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "@id": {$page.canonical|cat:'#article'|@json_encode:15 nofilter},
      "url": {$page.canonical|@json_encode:15 nofilter},
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": {$page.canonical|@json_encode:15 nofilter}
      },
      "headline": {$mlmrArticleHeading|@json_encode:15 nofilter},
      {if !empty($mlmrPreviewImage)}
      "image": {$mlmrPreviewImage|@json_encode:15 nofilter},
      {/if}
      {if !empty($mlmrArticleDescription)}
      "description": {$mlmrArticleDescription|@json_encode:15 nofilter},
      {/if}
      "articleSection": "Yacht Rigging Guides",
      "about": {
        "@type": "Thing",
        "name": {$mlmrYachtName|@json_encode:15 nofilter}
      },
      "inLanguage": {$language.iso_code|@json_encode:15 nofilter},
      "publisher": {
        "@type": "Organization",
        "@id": "https://martinleaning.co.uk/#organization",
        "name": "Martin Leaning Masts & Rigging",
        "url": {$urls.pages.index|@json_encode:15 nofilter}
      }
    }
    </script>
  {/if}
{/if}
