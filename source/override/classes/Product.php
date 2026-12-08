<?php

if (!defined('_PS_VERSION_')) {
    exit;
}
class Product extends ProductCore
{
    /*
    * module: dynamicproduct
    * date: 2025-03-25 17:57:02
    * version: 3.21.34
    */
    public static function getProductProperties($id_lang, $row, ?Context $context = null)
    {
        $result = parent::getProductProperties($id_lang, $row, $context);
        
        $module = Module::getInstanceByName('dynamicproduct');
        if (Module::isEnabled('dynamicproduct') && $module->provider->isAfter1730()) {
            $id_product = (int) ($row['id_product'] ?? $row['id']);
            $dynamic_config = DynamicProduct\classes\models\DynamicConfig::getByProduct($id_product);
            if ($dynamic_config->active) {
                $displayed_price = DynamicProduct\classes\models\DynamicConfig::getDisplayedPrice($id_product);
                if ($displayed_price || $dynamic_config->display_dynamic_price) {
                    $module->calculator->assignProductPrices($row, $displayed_price, $result);
                }
            }
        }
        return $result;
    }
    /*
    * module: gmerchantfeedes
    * date: 2025-04-02 15:01:53
    * version: 1.5.2
    */
    public function __construct($id_product = null, $full = false, $id_lang = null, $id_shop = null, Context $context = null)
    {
        parent::__construct($id_product, $full, $id_lang, $id_shop, $context);
        if (Tools::getValue('id_country', false) && Configuration::get('GMERCHANTFEEDS_FORCE_COUNTY_PRODUCT')) {
            $id_country = (int)Tools::getValue('id_country');
            $country = new Country($id_country);
            if (Validate::isLoadedObject($country)) {
                Context::getContext()->country = $country;
            }
        }
    }
}
