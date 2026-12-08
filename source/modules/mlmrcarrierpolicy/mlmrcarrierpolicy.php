<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class Mlmrcarrierpolicy extends Module
{
    public function __construct()
    {
        $this->name = 'mlmrcarrierpolicy';
        $this->tab = 'shipping_logistics';
        $this->version = '1.0.0';
        $this->author = 'Martin Leaning Masts & Rigging';
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('MLMR Carrier Policy');
        $this->description = $this->l(
            'Controls conditional Request a Quote delivery availability.'
        );
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('actionFilterDeliveryOptionList')
            && $this->registerHook('actionPresentCart');
    }

    /**
     * Products which genuinely require Request a Quote shipping.
     */
    private function getLargeProductIds()
    {
        return [
            257, 270, 675, 691, 699, 705, 708,
            711, 714, 721, 729, 732, 740, 745,

            816, 817, 818, 819, 820, 821, 822,

            1118,
            1139,
            1142,
            1152,
            1154,
            1155,
            1156,
            1158,
            1159,
            1160,

            1181,
            1182,
            1183,
            1185,
            1186,
            1187,
            1188,
            1189,
            1190,

            1265,

            1428,
            1429,
            1430,
            1431,
            1432,
            1433,
            1435,
            1436,
            1437,
            1438,
            1440,
            1447,

            1482,

            1874,
            1875,
        ];
    }

    /**
     * Remove Request a Quote from delivery options unless that
     * particular delivery option contains a genuine LARGE product.
     *
     * Persistent carrier reference 31 = Request a Quote.
     */
    public function hookActionFilterDeliveryOptionList($params)
    {
        if (
            !isset($params['delivery_option_list']) ||
            !is_array($params['delivery_option_list'])
        ) {
            return;
        }

        $largeIds = array_flip($this->getLargeProductIds());

        foreach (
            $params['delivery_option_list']
            as $idAddress => &$deliveryOptions
        ) {
            if (!is_array($deliveryOptions)) {
                continue;
            }

            foreach ($deliveryOptions as $optionKey => $option) {

                if (
                    empty($option['carrier_list']) ||
                    !is_array($option['carrier_list'])
                ) {
                    continue;
                }

                $containsQuoteCarrier = false;
                $containsLargeProduct = false;

                foreach (
                    $option['carrier_list']
                    as $idCarrier => $carrierData
                ) {
                    /*
                     * Determine persistent carrier reference.
                     */
                    $carrierReference = 0;

                    if (
                        isset($carrierData['instance']) &&
                        $carrierData['instance'] instanceof Carrier
                    ) {
                        $carrierReference =
                            (int) $carrierData['instance']->id_reference;
                    } else {
                        $carrierReference = (int) Db::getInstance()->getValue(
                            'SELECT id_reference
                             FROM `' . _DB_PREFIX_ . 'carrier`
                             WHERE id_carrier=' . (int) $idCarrier
                        );
                    }

                    if ($carrierReference === 31) {
                        $containsQuoteCarrier = true;
                    }

                    /*
                     * product_list is provided by Cart.php for the
                     * products covered by this delivery option.
                     */
                    if (
                        !empty($carrierData['product_list']) &&
                        is_array($carrierData['product_list'])
                    ) {
                        foreach (
                            $carrierData['product_list']
                            as $product
                        ) {
                            $idProduct = isset($product['id_product'])
                                ? (int) $product['id_product']
                                : 0;

                            if (
                                $idProduct &&
                                isset($largeIds[$idProduct])
                            ) {
                                $containsLargeProduct = true;
                                break;
                            }
                        }
                    }

                    if (
                        $containsQuoteCarrier &&
                        $containsLargeProduct
                    ) {
                        break;
                    }
                }

                /*
                 * Quote carrier must never be shown unless this
                 * option genuinely contains a LARGE product.
                 */
                if (
                    $containsQuoteCarrier &&
                    !$containsLargeProduct
                ) {
                    unset($deliveryOptions[$optionKey]);
                }
            }
        }

        unset($deliveryOptions);
    }

    /**
     * Override the displayed shipping subtotal for MLMR zero-cost
     * special carriers.
     *
     * Carrier references:
     * 31 = Request a Quote
     * 15 / 44 = genuine No Charge collection/delivery
     */
    public function hookActionPresentCart(&$params)
    {
        if (
            !isset($params['presentedCart'])
            || !($params['presentedCart'] instanceof \ArrayAccess)
            || !$this->context
            || !$this->context->cart
        ) {
            return;
        }

        $presentedCart = $params['presentedCart'];

        $idCarrier = (int) $this->context->cart->id_carrier;

        if ($idCarrier <= 0) {
            return;
        }

        $carrierReference = (int) Db::getInstance()->getValue(
            'SELECT id_reference
             FROM `' . _DB_PREFIX_ . 'carrier`
             WHERE id_carrier = ' . (int) $idCarrier
        );

        if (!in_array($carrierReference, array(31, 15, 44), true)) {
            return;
        }

        if (!isset($presentedCart['subtotals'])) {
            return;
        }

        $subtotals = $presentedCart['subtotals'];

        if (
            !is_array($subtotals)
            || !isset($subtotals['shipping'])
            || !is_array($subtotals['shipping'])
        ) {
            return;
        }

        if ($carrierReference === 31) {
            $subtotals['shipping']['value'] = 'Request a Quote';
        } else {
            $subtotals['shipping']['value'] = 'No Charge';
        }

        $presentedCart['subtotals'] = $subtotals;
    }
}
