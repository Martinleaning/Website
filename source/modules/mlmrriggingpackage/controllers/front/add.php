<?php

class MlmrRiggingPackageAddModuleFrontController extends ModuleFrontController
{
    public $ssl = true;

    public function postProcess()
    {
        parent::postProcess();

        try {
            if (!Tools::getValue('ajax')) {
                throw new Exception('Invalid request.');
            }

            $providedToken = (string) Tools::getValue('token');
            $expectedToken = (string) Tools::getToken(false);

            if (
                !$providedToken
                || !hash_equals($expectedToken, $providedToken)
            ) {
                throw new Exception(
                    'Your session has expired. Refresh the page and try again.'
                );
            }

            if (!$this->module->isPackageCartEnabled()) {
                throw new Exception(
                    'The package test product is not currently enabled for ordering.'
                );
            }

            $package =
                $this->module->buildPackageFromRequest($_POST);

            $fieldId =
                (int) $this->module->getPackageCustomizationFieldId();

            if (!$fieldId) {
                throw new Exception(
                    'The package customization field could not be found.'
                );
            }

            $cart = $this->getOrCreateCart();

            $customization = new Customization();

            $customization->id_cart = (int) $cart->id;
            $customization->id_product =
                (int) MlmrRiggingPackage::PACKAGE_PRODUCT_ID;

            $customization->id_product_attribute = 0;
            $customization->id_address_delivery =
                (int) $cart->id_address_delivery;

            $customization->quantity = 0;
            $customization->quantity_refunded = 0;
            $customization->quantity_returned = 0;
            $customization->in_cart = 0;

            if (!$customization->add()) {
                throw new Exception(
                    'Could not create the package customization.'
                );
            }

            $idCustomization = (int) $customization->id;

            try {
                /*
                 * MLMR_CART_MANUFACTURING_DETAILS_V1
                 *
                 * Store each included running-rigging line as
                 * its own native PrestaShop customization row.
                 *
                 * The existing "Running Rigging Package" field
                 * carries the complete package price.
                 *
                 * All manufacturing-detail fields carry zero
                 * additional price, preventing double charging.
                 */

                $fieldRows =
                    Db::getInstance()->executeS(
                        "SELECT
                            cf.id_customization_field,
                            cfl.name
                         FROM "._DB_PREFIX_."customization_field cf
                         INNER JOIN "._DB_PREFIX_."customization_field_lang cfl
                           ON cfl.id_customization_field =
                              cf.id_customization_field
                         WHERE cf.id_product = ".
                            (int) MlmrRiggingPackage::PACKAGE_PRODUCT_ID."
                           AND cf.type = ".
                            (int) Product::CUSTOMIZE_TEXTFIELD."
                           AND cf.is_deleted = 0
                           AND cfl.id_lang = ".
                            (int) $this->context->language->id."
                           AND cfl.id_shop = ".
                            (int) $this->context->shop->id
                    );

                $fieldIds = [];

                foreach ($fieldRows as $fieldRow) {
                    $fieldIds[
                        trim(
                            (string) $fieldRow['name']
                        )
                    ] =
                        (int)
                        $fieldRow['id_customization_field'];
                }


                $requiredFields = [
                    'Running Rigging Package',
                    'Main Halyard',
                    'Genoa Halyard',
                    'Spinnaker Halyard',
                    'Genoa Sheets',
                    'Main Sheet',
                ];

                foreach (
                    $requiredFields
                    as $requiredField
                ) {
                    if (
                        empty(
                            $fieldIds[$requiredField]
                        )
                    ) {
                        throw new Exception(
                            'Missing package customization field: ' .
                            $requiredField
                        );
                    }
                }


                /*
                 * First row identifies the yacht/package.
                 * This is the ONLY row carrying the price.
                 */
                $packageName =
                    trim(
                        (string) (
                            $package['manufacturer']
                            ?? ''
                        )
                    );

                $packageModel =
                    trim(
                        (string) (
                            $package['model']
                            ?? ''
                        )
                    );

                $packageValue =
                    trim(
                        $packageName .
                        ' ' .
                        $packageModel .
                        ' Running Rigging Package'
                    );

                if ($packageValue === '') {
                    $packageValue =
                        'Running Rigging Package';
                }


                $inserted =
                    $this->insertPackageCustomizationValue(
                        $idCustomization,
                        $fieldIds[
                            'Running Rigging Package'
                        ],
                        $packageValue,
                        (float) $package['total_excl']
                    );

                if (!$inserted) {
                    throw new Exception(
                        'Could not save package customization data.'
                    );
                }


                /*
                 * Map package array keys to native
                 * customization field labels.
                 */
                $lineFieldMap = [
                    'main' =>
                        'Main Halyard',

                    'genoa' =>
                        'Genoa Halyard',

                    'spinnaker' =>
                        'Spinnaker Halyard',

                    'genoa_sheets' =>
                        'Genoa Sheets',

                    'main_sheet' =>
                        'Main Sheet',
                ];


                $lines =
                    isset($package['lines'])
                    && is_array($package['lines'])
                    ? $package['lines']
                    : [];


                foreach (
                    $lineFieldMap
                    as $lineKey => $fieldName
                ) {
                    /*
                     * Excluded lines are absent from
                     * package['lines'] and therefore are
                     * not written into the basket/order.
                     */
                    if (empty($lines[$lineKey])) {
                        continue;
                    }

                    $line = $lines[$lineKey];

                    $detail =
                        $this->makeManufacturingLineSummary(
                            $line
                        );

                    $inserted =
                        $this->insertPackageCustomizationValue(
                            $idCustomization,
                            $fieldIds[$fieldName],
                            $detail,
                            0.0
                        );

                    if (!$inserted) {
                        throw new Exception(
                            'Could not save ' .
                            $fieldName .
                            ' package details.'
                        );
                    }
                }

                $idPackage =
                    $this->module->savePackageRecord(
                        (int) $cart->id,
                        $idCustomization,
                        $package
                    );

                if (!$idPackage) {
                    throw new Exception(
                        'Could not save the running rigging package.'
                    );
                }

                $updated = $cart->updateQty(
                    1,
                    (int) MlmrRiggingPackage::PACKAGE_PRODUCT_ID,
                    0,
                    $idCustomization,
                    'up',
                    (int) $customization->id_address_delivery
                );

                if ($updated === false) {
                    throw new Exception(
                        'PrestaShop could not add the package to the basket.'
                    );
                }

                $this->jsonResponse([
                    'success' => true,
                    'id_cart' => (int) $cart->id,
                    'id_customization' => $idCustomization,
                    'id_package' => (int) $idPackage,
                    'price_excl' => (float) $package['total_excl'],

                    'cart_url' => $this->context->link->getPageLink(
                        'cart',
                        true,
                        null,
                        ['action' => 'show']
                    ),
                ]);
            } catch (Throwable $e) {
                $this->module->deletePackageRecord(
                    $idCustomization
                );

                Db::getInstance()->delete(
                    'customized_data',
                    'id_customization = ' . $idCustomization .
                    ' AND id_module = ' . (int) $this->module->id
                );

                if (Validate::isLoadedObject($customization)) {
                    $customization->delete();
                }

                throw $e;
            }
        } catch (Throwable $e) {
            $this->jsonResponse(
                [
                    'success' => false,
                    'message' => $e->getMessage(),
                ],
                400
            );
        }
    }

    /*
     * Write one native PrestaShop customization value.
     *
     * customized_data.value is varchar(255), so each
     * individual manufacturing row is safely capped.
     */
    private function insertPackageCustomizationValue(
        $idCustomization,
        $fieldId,
        $value,
        $price
    ) {
        $value = trim(
            preg_replace(
                '/\s+/u',
                ' ',
                (string) $value
            )
        );

        if (Tools::strlen($value) > 250) {
            $value =
                Tools::substr(
                    $value,
                    0,
                    247
                )
                . '...';
        }

        return Db::getInstance()->insert(
            'customized_data',
            [
                'id_customization' =>
                    (int) $idCustomization,

                'type' =>
                    (int)
                    Product::CUSTOMIZE_TEXTFIELD,

                'index' =>
                    (int) $fieldId,

                'value' =>
                    pSQL($value),

                'id_module' =>
                    (int) $this->module->id,

                'price' =>
                    (float) $price,

                'weight' => 0.0,
            ]
        );
    }


    /*
     * Human-readable basket / order / manufacturing
     * specification for one included rope.
     */
    private function makeManufacturingLineSummary(
        array $line
    ) {
        $rope =
            trim(
                (string) (
                    $line['rope_label']
                    ?? $line['rope_type']
                    ?? ''
                )
            );

        $qty =
            max(
                1,
                (int) (
                    $line['qty']
                    ?? 1
                )
            );

        $diameter =
            trim(
                (string) (
                    $line['diameter']['label']
                    ?? ''
                )
            );

        $length =
            isset($line['length'])
            ? rtrim(
                rtrim(
                    number_format(
                        (float) $line['length'],
                        1,
                        '.',
                        ''
                    ),
                    '0'
                ),
                '.'
            )
            : '';

        $colour =
            trim(
                (string) (
                    $line['colour']['label']
                    ?? ''
                )
            );

        $fitting =
            trim(
                (string) (
                    $line['fitting']['label']
                    ?? 'N/A'
                )
            );

        $end1 =
            trim(
                (string) (
                    $line['left_end']['label']
                    ?? ''
                )
            );

        $end2 =
            trim(
                (string) (
                    $line['right_end']['label']
                    ?? ''
                )
            );


        $parts = [];

        if ($rope !== '') {
            $parts[] = $rope;
        }

        $parts[] =
            'Qty ' . $qty;

        if ($diameter !== '') {
            $parts[] = $diameter;
        }

        if ($length !== '') {
            $parts[] =
                $length . 'm';
        }

        if ($colour !== '') {
            $parts[] = $colour;
        }

        $parts[] =
            'Fitting: ' .
            (
                $fitting !== ''
                ? $fitting
                : 'N/A'
            );

        if ($end1 !== '') {
            $parts[] =
                'End 1: ' . $end1;
        }

        if ($end2 !== '') {
            $parts[] =
                'End 2: ' . $end2;
        }


        /*
         * Include the individual line price for clarity,
         * using the actual Product 1879 tax context rather
         * than a hard-coded 20%.
         */
        if (isset($line['total_excl'])) {

            $taxRate =
                (float)
                Tax::getProductTaxRate(
                    MlmrRiggingPackage::PACKAGE_PRODUCT_ID
                );

            $lineIncl =
                (float) $line['total_excl']
                * (
                    1
                    + ($taxRate / 100)
                );

            $parts[] =
                'Line total: £' .
                number_format(
                    $lineIncl,
                    2,
                    '.',
                    ''
                )
                . ' inc VAT';
        }


        return implode(
            ' | ',
            $parts
        );
    }

    private function getOrCreateCart()
    {
        $cart = $this->context->cart;

        if (
            Validate::isLoadedObject($cart)
            && (int) $cart->id > 0
        ) {
            return $cart;
        }

        $cart = new Cart();

        $cart->id_shop_group =
            (int) $this->context->shop->id_shop_group;

        $cart->id_shop =
            (int) $this->context->shop->id;

        $cart->id_currency =
            (int) $this->context->currency->id;

        $cart->id_lang =
            (int) $this->context->language->id;

        $cart->id_customer =
            (int) $this->context->customer->id;

        $cart->id_guest =
            isset($this->context->cookie->id_guest)
            ? (int) $this->context->cookie->id_guest
            : 0;

        if (!$cart->add()) {
            throw new Exception(
                'Could not create a shopping basket.'
            );
        }

        $this->context->cart = $cart;

        $this->context->cookie->id_cart =
            (int) $cart->id;

        $this->context->cookie->write();

        return $cart;
    }

    private function jsonResponse(array $data, $status = 200)
    {
        http_response_code((int) $status);

        header('Content-Type: application/json; charset=utf-8');

        $json = json_encode(
            $data,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        if ($json === false) {
            $json =
                '{"success":false,"message":"Could not encode the server response."}';
        }

        echo $json;
        exit;
    }
}
