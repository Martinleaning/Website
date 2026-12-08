<?php
/**
 * MLMR Product Variants JSON-LD helper
 *
 * Adds variant data to PrestaShop's presented product so the child theme can
 * render Google ProductGroup / Product / Offer structured data.
 *
 * No product, stock, price, theme, or database values are modified.
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class MlmrProductVariants extends Module
{
    public function __construct()
    {
        $this->name = 'mlmrproductvariants';
        $this->tab = 'seo';
        $this->version = '1.0.0';
        $this->author = 'ML Masts & Rigging Ltd';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('MLMR Product Variants JSON-LD');
        $this->description = $this->l('Supplies variant-specific data for Google ProductGroup structured data.');
        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => '8.99.99',
        ];
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('actionPresentProduct');
    }

    public function hookActionPresentProduct($params)
    {
        if (!isset($params['presentedProduct'])) {
            return;
        }

        $presentedProduct = $params['presentedProduct'];

        try {
            $idProduct = 0;

            if (isset($presentedProduct['id_product'])) {
                $idProduct = (int) $presentedProduct['id_product'];
            } elseif (isset($presentedProduct['id'])) {
                $idProduct = (int) $presentedProduct['id'];
            }

            if ($idProduct <= 0) {
                return;
            }

            // Do not expose structured prices where the storefront itself hides them.
            if (isset($presentedProduct['show_price']) && !$presentedProduct['show_price']) {
                return;
            }

            $idLang = (int) $this->context->language->id;
            $idShop = (int) $this->context->shop->id;

            $rows = Db::getInstance()->executeS(
                'SELECT
                    pa.id_product_attribute,
                    pa.reference,
                    pa.ean13,
                    pa.upc,
                    pa.mpn,
                    ag.id_attribute_group,
                    agl.name AS group_name,
                    a.id_attribute,
                    al.name AS attribute_value,
                    ag.position AS group_position,
                    a.position AS attribute_position
                FROM `' . _DB_PREFIX_ . 'product_attribute` pa
                INNER JOIN `' . _DB_PREFIX_ . 'product_attribute_shop` pas
                    ON pas.id_product_attribute = pa.id_product_attribute
                    AND pas.id_shop = ' . $idShop . '
                LEFT JOIN `' . _DB_PREFIX_ . 'product_attribute_combination` pac
                    ON pac.id_product_attribute = pa.id_product_attribute
                LEFT JOIN `' . _DB_PREFIX_ . 'attribute` a
                    ON a.id_attribute = pac.id_attribute
                LEFT JOIN `' . _DB_PREFIX_ . 'attribute_lang` al
                    ON al.id_attribute = a.id_attribute
                    AND al.id_lang = ' . $idLang . '
                LEFT JOIN `' . _DB_PREFIX_ . 'attribute_group` ag
                    ON ag.id_attribute_group = a.id_attribute_group
                LEFT JOIN `' . _DB_PREFIX_ . 'attribute_group_lang` agl
                    ON agl.id_attribute_group = ag.id_attribute_group
                    AND agl.id_lang = ' . $idLang . '
                WHERE pa.id_product = ' . $idProduct . '
                ORDER BY
                    pa.id_product_attribute ASC,
                    ag.position ASC,
                    a.position ASC'
            );

            if (!is_array($rows) || !$rows) {
                return;
            }

            $combinations = [];

            foreach ($rows as $row) {
                $idProductAttribute = (int) $row['id_product_attribute'];

                if (!isset($combinations[$idProductAttribute])) {
                    $combinations[$idProductAttribute] = [
                        'id_product_attribute' => $idProductAttribute,
                        'reference' => trim((string) $row['reference']),
                        'ean13' => trim((string) $row['ean13']),
                        'upc' => trim((string) $row['upc']),
                        'mpn' => trim((string) $row['mpn']),
                        'attributes' => [],
                    ];
                }

                $groupName = trim((string) $row['group_name']);
                $attributeValue = trim((string) $row['attribute_value']);

                if ($groupName !== '' && $attributeValue !== '') {
                    $combinations[$idProductAttribute]['attributes'][] = [
                        'group_name' => $groupName,
                        'value' => $attributeValue,
                    ];
                }
            }

            // A single combination is not a meaningful variant group.
            if (count($combinations) < 2) {
                return;
            }

            $product = new Product($idProduct, true, $idLang, $idShop);
            if (!Validate::isLoadedObject($product)) {
                return;
            }

            $productName = is_array($product->name)
                ? (string) ($product->name[$idLang] ?? reset($product->name))
                : (string) $product->name;

            $imageUrl = '';
            if (isset($presentedProduct['cover'])) {
                $cover = $presentedProduct['cover'];
                if (is_array($cover) && isset($cover['bySize']) && is_array($cover['bySize'])) {
                    if (!empty($cover['bySize']['large_default']['url'])) {
                        $imageUrl = (string) $cover['bySize']['large_default']['url'];
                    } elseif (!empty($cover['bySize']['home_default']['url'])) {
                        $imageUrl = (string) $cover['bySize']['home_default']['url'];
                    }
                }
            }

            $parentReference = trim((string) $product->reference);
            $currency = (string) $this->context->currency->iso_code;
            $sellerName = "Martin Leaning Masts & Rigging";
            $priceValidUntil = date('Y-m-d', strtotime('+15 days'));

            $outOfStockMode = (int) StockAvailable::outOfStock($idProduct);
            if ($outOfStockMode === 1) {
                $ordersAllowedWhenOutOfStock = true;
            } elseif ($outOfStockMode === 0) {
                $ordersAllowedWhenOutOfStock = false;
            } else {
                $ordersAllowedWhenOutOfStock = (bool) Configuration::get('PS_ORDER_OUT_OF_STOCK');
            }

            $groupUrl = $this->context->link->getProductLink(
                $product,
                null,
                null,
                null,
                $idLang,
                $idShop,
                null
            );
            $groupUrl = preg_replace('/#.*$/', '', (string) $groupUrl);

            $variants = [];
            $variesBy = [];

            foreach ($combinations as $combination) {
                $idProductAttribute = (int) $combination['id_product_attribute'];

                $price = (float) Product::getPriceStatic(
                    $idProduct,
                    true,
                    $idProductAttribute,
                    6
                );

                $quantity = (int) StockAvailable::getQuantityAvailableByProduct(
                    $idProduct,
                    $idProductAttribute
                );

                // Availability should reflect whether this combination can actually be
                // ordered. MLMR uses PrestaShop's out-of-stock ordering mode for
                // distributor/back-order products, including products with zero local
                // stock that remain purchasable on the storefront.
                $orderable = ($quantity > 0 || $ordersAllowedWhenOutOfStock);

                $availability = $orderable
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock';

                $url = $this->context->link->getProductLink(
                    $product,
                    null,
                    null,
                    null,
                    $idLang,
                    $idShop,
                    $idProductAttribute
                );

                // Google cannot use URL fragments for server-side variant selection.
                // The PrestaShop path itself contains id_product_attribute and renders
                // the selected variant, so keep the crawlable path and remove #/...
                $url = preg_replace('/#.*$/', '', (string) $url);

                $sku = $combination['reference'] !== ''
                    ? $combination['reference']
                    : ($parentReference !== ''
                        ? $parentReference . '-' . $idProductAttribute
                        : $idProduct . '-' . $idProductAttribute);

                $mpn = $combination['mpn'] !== ''
                    ? $combination['mpn']
                    : $sku;

                $attributeLabels = [];
                $additionalProperties = [];
                $variant = [
                    '@type' => 'Product',
                    'name' => $productName,
                    'url' => $url,
                    'sku' => $sku,
                    'mpn' => $mpn,
                ];

                if ($imageUrl !== '') {
                    $variant['image'] = $imageUrl;
                }

                foreach ($combination['attributes'] as $attribute) {
                    $groupName = trim((string) $attribute['group_name']);
                    $value = trim((string) $attribute['value']);

                    $attributeLabels[] = $value;

                    $normalisedGroup = Tools::strtolower(
                        preg_replace('/[^a-z0-9]+/i', '', $groupName)
                    );

                    switch ($normalisedGroup) {
                        case 'color':
                        case 'colour':
                            $variant['color'] = $value;
                            $variesBy['https://schema.org/color'] = true;
                            break;

                        case 'size':
                            $variant['size'] = $value;
                            $variesBy['https://schema.org/size'] = true;
                            break;

                        case 'material':
                            $variant['material'] = $value;
                            $variesBy['https://schema.org/material'] = true;
                            break;

                        case 'pattern':
                            $variant['pattern'] = $value;
                            $variesBy['https://schema.org/pattern'] = true;
                            break;

                        default:
                            // Keep non-Google-standard dimensions such as Length,
                            // Diameter, Thread, Voltage, etc. semantically accurate.
                            $additionalProperties[] = [
                                '@type' => 'PropertyValue',
                                'name' => $groupName,
                                'value' => $value,
                            ];
                            break;
                    }
                }

                if ($attributeLabels) {
                    $variant['name'] = $productName . ' - ' . implode(', ', $attributeLabels);
                }

                if ($additionalProperties) {
                    $variant['additionalProperty'] = $additionalProperties;
                }

                if ($combination['ean13'] !== '') {
                    $variant['gtin13'] = $combination['ean13'];
                } elseif ($combination['upc'] !== '') {
                    $variant['gtin12'] = $combination['upc'];
                }

                $condition = (string) $product->condition;
                $itemCondition = null;
                if ($condition === 'new') {
                    $itemCondition = 'https://schema.org/NewCondition';
                } elseif ($condition === 'used') {
                    $itemCondition = 'https://schema.org/UsedCondition';
                } elseif ($condition === 'refurbished') {
                    $itemCondition = 'https://schema.org/RefurbishedCondition';
                }

                $offer = [
                    '@type' => 'Offer',
                    'priceCurrency' => $currency,
                    'name' => $variant['name'],
                    'price' => round($price, 2),
                    'url' => $url,
                    'priceValidUntil' => $priceValidUntil,
                    'sku' => $sku,
                    'mpn' => $mpn,
                    'availability' => $availability,
                    'seller' => [
                        '@type' => 'Organization',
                        'name' => $sellerName,
                    ],
                ];

                if ($itemCondition !== null) {
                    $offer['itemCondition'] = $itemCondition;
                }

                if ($combination['ean13'] !== '') {
                    $offer['gtin13'] = $combination['ean13'];
                } elseif ($combination['upc'] !== '') {
                    $offer['gtin12'] = $combination['upc'];
                }

                $variant['offers'] = $offer;
                $variants[] = $variant;
            }

            if (count($variants) < 2) {
                return;
            }

            $jsonFlags = JSON_UNESCAPED_SLASHES
                | JSON_UNESCAPED_UNICODE
                | JSON_PRESERVE_ZERO_FRACTION;

            $variantsJson = json_encode($variants, $jsonFlags);
            $variesByJson = json_encode(array_keys($variesBy), $jsonFlags);

            if ($variantsJson === false || $variesByJson === false) {
                return;
            }

            $presentedProduct->offsetSet(
                'mlmr_google_has_variants',
                true
            );

            $presentedProduct->offsetSet(
                'mlmr_google_product_group_id',
                'MLMR-P' . $idProduct
            );

            $presentedProduct->offsetSet(
                'mlmr_google_product_group_url',
                $groupUrl
            );

            $presentedProduct->offsetSet(
                'mlmr_google_variants_json',
                $variantsJson
            );

            $presentedProduct->offsetSet(
                'mlmr_google_varies_by_json',
                $variesByJson
            );

            $presentedProduct->offsetSet(
                'mlmr_google_has_supported_varies_by',
                !empty($variesBy)
            );
        } catch (Throwable $e) {
            // Structured data enhancement must never break the storefront.
            PrestaShopLogger::addLog(
                'MLMR Product Variants JSON-LD: ' . $e->getMessage(),
                2,
                null,
                'Product',
                isset($idProduct) ? (int) $idProduct : 0,
                true
            );
        }
    }
}
