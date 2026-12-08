{**
 * MLMR child-theme override of SmartStore product-jsonld.tpl
 *
 * Simple products:
 *   Retains SmartStore's existing Product -> Offer markup.
 *
 * Products with 2+ combinations:
 *   Outputs ProductGroup with variant-specific Product -> Offer records supplied
 *   by the mlmrproductvariants module.
 *
 * JSON safety:
 *   All dynamic string values are JSON-encoded so product names/descriptions
 *   containing quotes, backslashes or other special characters cannot break
 *   the JSON-LD document.
 *}

{assign var=hasAggregateRating value=false}
{if !empty($product.productComments.averageRating) && !empty($product.productComments.nbComments)}
    {assign var=hasAggregateRating value=true}
    {assign var=ratingValue value=$product.productComments.averageRating}
    {assign var=ratingReviewCount value=$product.productComments.nbComments}
{/if}
{if !empty($ratings.avg) && !empty($nbComments)}
    {assign var=hasAggregateRating value=true}
    {assign var=ratingValue value=$ratings.avg}
    {assign var=ratingReviewCount value=$nbComments}
{/if}

{assign var=hasWeight value=false}
{if isset($product.weight) && ($product.weight != 0)}
    {assign var=hasWeight value=true}
{/if}

{assign var=hasOffers value=$product.show_price}
{assign var=mlmrJsonDescription value=$page.meta.description|regex_replace:"/[\r\n]/":" "}

{if $product.reference}
    {assign var=mlmrSku value=$product.reference}
{else}
    {assign var=mlmrSku value=$product.id}
{/if}

{if $product.mpn}
    {assign var=mlmrMpn value=$product.mpn}
{elseif $product.reference}
    {assign var=mlmrMpn value=$product.reference}
{else}
    {assign var=mlmrMpn value=$product.id}
{/if}

{if $product_manufacturer->name}
    {assign var=mlmrBrandName value=$product_manufacturer->name}
{else}
    {assign var=mlmrBrandName value=$shop.name}
{/if}

{if !empty($product.mlmr_google_has_variants) && !empty($product.mlmr_google_variants_json)}
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "ProductGroup",
  "name": {$product.name|@json_encode nofilter},
  "description": {$mlmrJsonDescription|@json_encode nofilter},
  "category": {$product.category_name|@json_encode nofilter},
  {if !empty($product.cover)}
  "image": {$product.cover.bySize.home_default.url|@json_encode nofilter},
  {/if}
  "productGroupID": {$product.mlmr_google_product_group_id|@json_encode nofilter},
  "url": {$product.mlmr_google_product_group_url|@json_encode nofilter}
  {if $product_manufacturer->name OR $shop.name},
  "brand": {
    "@type": "Brand",
    "name": {$mlmrBrandName|@json_encode nofilter}
  }
  {/if}
  {if $hasAggregateRating},
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "{$ratingValue|round:1|escape:'html':'UTF-8'}",
    "reviewCount": "{$ratingReviewCount|escape:'html':'UTF-8'}"
  }
  {/if}
  {if !empty($product.mlmr_google_has_supported_varies_by)},
  "variesBy": {$product.mlmr_google_varies_by_json nofilter}
  {/if},
  "hasVariant": {$product.mlmr_google_variants_json nofilter}
}
</script>
{else}
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": {$product.name|@json_encode nofilter},
  "description": {$mlmrJsonDescription|@json_encode nofilter},
  "category": {$product.category_name|@json_encode nofilter},
  {if !empty($product.cover)}
  "image": {$product.cover.bySize.home_default.url|@json_encode nofilter},
  {/if}
  "sku": {$mlmrSku|@json_encode nofilter},
  "mpn": {$mlmrMpn|@json_encode nofilter}
  {if $product.ean13},
  "gtin13": {$product.ean13|@json_encode nofilter}
  {else if $product.upc},
  "gtin13": {$product.upc|@json_encode nofilter}
  {/if}
  {if $product_manufacturer->name OR $shop.name},
  "brand": {
    "@type": "Brand",
    "name": {$mlmrBrandName|@json_encode nofilter}
  }
  {/if}
  {if $hasAggregateRating},
  "aggregateRating": {
    "@type": "AggregateRating",
    "ratingValue": "{$ratingValue|round:1|escape:'html':'UTF-8'}",
    "reviewCount": "{$ratingReviewCount|escape:'html':'UTF-8'}"
  }
  {/if}
  {if $hasWeight},
  "weight": {
    "@context": "https://schema.org",
    "@type": "QuantitativeValue",
    "value": "{$product.weight}",
    "unitCode": {$product.weight_unit|@json_encode nofilter}
  }
  {/if}
  {if $hasOffers},
  "offers": {
    "@type": "Offer",
    "priceCurrency": {$currency.iso_code|@json_encode nofilter},
    "name": {$product.name|strip_tags:false|@json_encode nofilter},
    "price": "{$product.price_amount}",
    "url": {$product.url|@json_encode nofilter},
    "priceValidUntil": "{($smarty.now + (int) (60*60*24*15))|date_format:"%Y-%m-%d"}",
    {if $product.images|count > 0}
    "image": [
      {foreach from=$product.images item=p_img name="p_img_list"}
      {$p_img.large.url|@json_encode nofilter}{if not $smarty.foreach.p_img_list.last},{/if}
      {/foreach}
    ],
    {/if}
    "sku": {$mlmrSku|@json_encode nofilter},
    "mpn": {$mlmrMpn|@json_encode nofilter},
    {if $product.ean13}
    "gtin13": {$product.ean13|@json_encode nofilter},
    {else if $product.upc}
    {assign var=mlmrUpc13 value="0"|cat:$product.upc}
    "gtin13": {$mlmrUpc13|@json_encode nofilter},
    {/if}
    {if $product.condition == 'new'}
    "itemCondition": "https://schema.org/NewCondition",
    {/if}
    {if $product.show_condition > 0}
      {if $product.condition == 'used'}
      "itemCondition": "https://schema.org/UsedCondition",
      {/if}
      {if $product.condition == 'refurbished'}
      "itemCondition": "https://schema.org/RefurbishedCondition",
      {/if}
    {/if}
    "availability": {$product.seo_availability|@json_encode nofilter},
    "seller": {
      "@type": "Organization",
      "name": "Martin Leaning Masts & Rigging"
    }
  }
  {/if}
}
</script>
{/if}
