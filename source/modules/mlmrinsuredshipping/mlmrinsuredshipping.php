<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class MlmrInsuredShipping extends CarrierModule
{
    public $id_carrier;

    public function __construct()
    {
        $this->name = 'mlmrinsuredshipping';
        $this->tab = 'shipping_logistics';
        $this->version = '1.1.0';
        $this->author = 'Martin Leaning Masts & Rigging';
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('MLMR Insured Long/Large & Heavy Shipping');
        $this->description = $this->l(
            'Calculates insured worldwide delivery for furlers, winches and other specialist items.'
        );
    }

    public function install()
    {
        if (!parent::install()) {
            return false;
        }

        if (!$this->registerHook('actionCarrierUpdate')) {
            return false;
        }

        if (!$this->installTables()) {
            return false;
        }

        if (!$this->seedRates()) {
            return false;
        }

        if (!$this->seedCountryMap()) {
            return false;
        }

        if (!$this->seedProducts()) {
            return false;
        }

        Configuration::updateValue('MLMR_INSURANCE_RATE', '0.015');
        Configuration::updateValue('MLMR_INSURANCE_MIN', '12.00');
        Configuration::updateValue('MLMR_LONG_EXTRA_FACTOR', '0.50');

        if (!$this->createCarrier()) {
            return false;
        }

        return true;
    }

    /*
     * ============================================================
     * MLMR INSURED SHIPPING - BACK OFFICE CONFIGURATION
     * ============================================================
     */

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submitMlmrInsuredGeneral')) {
            $output .= $this->processAdminGeneralSettings();
        }

        if (Tools::isSubmit('submitMlmrInsuredRates')) {
            $output .= $this->processAdminRates();
        }

        if (Tools::isSubmit('submitMlmrInsuredCountries')) {
            $output .= $this->processAdminCountryMap();
        }

        if (Tools::isSubmit('submitMlmrInsuredProducts')) {
            $output .= $this->processAdminProducts();
        }

        $output .= $this->renderAdminConfiguration();

        return $output;
    }

    private function getAdminZoneKeys()
    {
        $preferred = [
            'UK',
            'EUROPE_A',
            'EUROPE_B',
            'EUROPE_NON_EU',
            'NORTH_AMERICA',
            'CENTRAL_AMERICA',
            'SOUTH_AMERICA',
            'MIDDLE_EAST',
            'AFRICA',
            'ASIA',
            'OCEANIA',
        ];

        $rows = Db::getInstance()->executeS(
            'SELECT DISTINCT zone_key
             FROM `' . _DB_PREFIX_ . 'mlmrinsured_rate`
             WHERE active = 1'
        );

        $found = [];

        foreach ($rows as $row) {
            $zone = strtoupper(trim((string) $row['zone_key']));

            if ($zone !== '') {
                $found[$zone] = $zone;
            }
        }

        $ordered = [];

        foreach ($preferred as $zone) {
            if (isset($found[$zone])) {
                $ordered[] = $zone;
                unset($found[$zone]);
            }
        }

        foreach ($found as $zone) {
            $ordered[] = $zone;
        }

        return $ordered;
    }

    private function processAdminGeneralSettings()
    {
        $insurancePercent = trim(
            (string) Tools::getValue('mlmr_insurance_percent')
        );

        $minimumInsurance = trim(
            (string) Tools::getValue('mlmr_insurance_min')
        );

        $extraLongPercent = trim(
            (string) Tools::getValue('mlmr_long_extra_percent')
        );

        $errors = [];

        if (
            !is_numeric($insurancePercent) ||
            (float) $insurancePercent < 0 ||
            (float) $insurancePercent > 100
        ) {
            $errors[] =
                'Insurance percentage must be between 0 and 100.';
        }

        if (
            !is_numeric($minimumInsurance) ||
            (float) $minimumInsurance < 0
        ) {
            $errors[] =
                'Minimum insurance must be zero or greater.';
        }

        if (
            !is_numeric($extraLongPercent) ||
            (float) $extraLongPercent < 0 ||
            (float) $extraLongPercent > 1000
        ) {
            $errors[] =
                'Additional LONG item surcharge must be between 0 and 1000%.';
        }

        if ($errors) {
            return $this->displayError(implode('<br>', $errors));
        }

        Configuration::updateValue(
            'MLMR_INSURANCE_RATE',
            number_format(
                ((float) $insurancePercent) / 100,
                6,
                '.',
                ''
            )
        );

        Configuration::updateValue(
            'MLMR_INSURANCE_MIN',
            number_format(
                (float) $minimumInsurance,
                2,
                '.',
                ''
            )
        );

        Configuration::updateValue(
            'MLMR_LONG_EXTRA_FACTOR',
            number_format(
                ((float) $extraLongPercent) / 100,
                6,
                '.',
                ''
            )
        );

        return $this->displayConfirmation(
            'General insured shipping settings updated.'
        );
    }

    private function processAdminRates()
    {
        $submitted = Tools::getValue('mlmr_rate', []);

        if (!is_array($submitted) || !$submitted) {
            return $this->displayError(
                'No freight rates were submitted.'
            );
        }

        $clean = [];
        $errors = [];

        foreach ($submitted as $idRate => $price) {
            $idRate = (int) $idRate;
            $price = trim((string) $price);

            if ($idRate <= 0) {
                $errors[] = 'Invalid rate ID encountered.';
                continue;
            }

            /*
             * Prevent blank/zero freight values being saved
             * accidentally. A valid live rate must be > £0.
             */
            if (!is_numeric($price) || (float) $price <= 0) {
                $errors[] =
                    'Every freight rate must be greater than £0.00.';
                continue;
            }

            $clean[$idRate] = number_format(
                (float) $price,
                6,
                '.',
                ''
            );
        }

        if ($errors) {
            return $this->displayError(
                implode('<br>', array_unique($errors))
            );
        }

        $db = Db::getInstance();

        $db->execute('START TRANSACTION');

        foreach ($clean as $idRate => $price) {
            $ok = $db->update(
                'mlmrinsured_rate',
                [
                    'price_gbp' => pSQL($price),
                ],
                'id_rate = ' . (int) $idRate
            );

            if (!$ok) {
                $db->execute('ROLLBACK');

                return $this->displayError(
                    'Freight rates were not saved. No changes were committed.'
                );
            }
        }

        $db->execute('COMMIT');

        return $this->displayConfirmation(
            'LONG and HEAVY freight rates updated.'
        );
    }

    private function processAdminCountryMap()
    {
        $submitted = Tools::getValue('mlmr_country', []);

        if (!is_array($submitted) || !$submitted) {
            return $this->displayError(
                'No country mappings were submitted.'
            );
        }

        $validZones = array_flip($this->getAdminZoneKeys());
        $clean = [];
        $errors = [];

        foreach ($submitted as $iso => $zone) {
            $iso = strtoupper(trim((string) $iso));
            $zone = strtoupper(trim((string) $zone));

            if (
                !preg_match('/^[A-Z]{2}$/', $iso) ||
                !isset($validZones[$zone])
            ) {
                $errors[] =
                    'One or more country mappings is invalid.';
                continue;
            }

            $clean[$iso] = $zone;
        }

        if ($errors) {
            return $this->displayError(
                implode('<br>', array_unique($errors))
            );
        }

        $db = Db::getInstance();

        $db->execute('START TRANSACTION');

        foreach ($clean as $iso => $zone) {
            $ok = $db->update(
                'mlmrinsured_country_map',
                [
                    'zone_key' => pSQL($zone),
                ],
                'iso_code = "' . pSQL($iso) . '"'
            );

            if (!$ok) {
                $db->execute('ROLLBACK');

                return $this->displayError(
                    'Country mappings were not saved. No changes were committed.'
                );
            }
        }

        $db->execute('COMMIT');

        return $this->displayConfirmation(
            'Country shipping-zone mappings updated.'
        );
    }

    private function processAdminProducts()
    {
        $submitted = Tools::getValue('mlmr_product', []);
        $db = Db::getInstance();

        $clean = [];
        $errors = [];

        if (is_array($submitted)) {
            foreach ($submitted as $idProduct => $values) {
                $idProduct = (int) $idProduct;

                if (
                    $idProduct <= 0 ||
                    !is_array($values)
                ) {
                    $errors[] =
                        'Invalid product classification submitted.';
                    continue;
                }

                $class = isset($values['class'])
                    ? strtoupper(trim((string) $values['class']))
                    : '';

                $active = isset($values['active'])
                    ? (int) $values['active']
                    : 0;

                if (!in_array($class, ['LONG', 'HEAVY'], true)) {
                    $errors[] =
                        'Product classifications must be LONG or HEAVY.';
                    continue;
                }

                $clean[$idProduct] = [
                    'class' => $class,
                    'active' => $active ? 1 : 0,
                ];
            }
        }

        $newId = (int) Tools::getValue('mlmr_new_product_id');
        $newClass = strtoupper(
            trim((string) Tools::getValue('mlmr_new_product_class'))
        );

        if ($newId > 0) {
            $product = new Product($newId);

            if (!Validate::isLoadedObject($product)) {
                $errors[] =
                    'The new Product ID does not exist in PrestaShop.';
            }

            if (!in_array($newClass, ['LONG', 'HEAVY'], true)) {
                $errors[] =
                    'New product classification must be LONG or HEAVY.';
            }
        }

        if ($errors) {
            return $this->displayError(
                implode('<br>', array_unique($errors))
            );
        }

        $db->execute('START TRANSACTION');

        foreach ($clean as $idProduct => $values) {
            $ok = $db->update(
                'mlmrinsured_product',
                [
                    'freight_class' => pSQL($values['class']),
                    'active' => (int) $values['active'],
                ],
                'id_product = ' . (int) $idProduct
            );

            if (!$ok) {
                $db->execute('ROLLBACK');

                return $this->displayError(
                    'Product classifications were not saved. No changes were committed.'
                );
            }
        }

        if ($newId > 0) {
            $exists = (int) $db->getValue(
                'SELECT COUNT(*)
                 FROM `' . _DB_PREFIX_ . 'mlmrinsured_product`
                 WHERE id_product = ' . (int) $newId
            );

            if ($exists) {
                $ok = $db->update(
                    'mlmrinsured_product',
                    [
                        'freight_class' => pSQL($newClass),
                        'active' => 1,
                    ],
                    'id_product = ' . (int) $newId
                );
            } else {
                $ok = $db->insert(
                    'mlmrinsured_product',
                    [
                        'id_product' => (int) $newId,
                        'freight_class' => pSQL($newClass),
                        'active' => 1,
                    ]
                );
            }

            if (!$ok) {
                $db->execute('ROLLBACK');

                return $this->displayError(
                    'The new product classification could not be saved. No changes were committed.'
                );
            }
        }

        $db->execute('COMMIT');

        return $this->displayConfirmation(
            'Insured product classifications updated.'
        );
    }

    private function renderAdminConfiguration()
    {
        $db = Db::getInstance();
        $idLang = (int) $this->context->language->id;

        $action = htmlspecialchars(
            $_SERVER['REQUEST_URI'],
            ENT_QUOTES,
            'UTF-8'
        );

        $html = '';

        $html .= '
        <style>
            .mlmr-ins-admin .table td,
            .mlmr-ins-admin .table th {
                vertical-align: middle;
            }

            .mlmr-ins-admin .mlmr-rate-input {
                min-width: 88px;
            }

            .mlmr-ins-admin .mlmr-scroll {
                overflow-x: auto;
            }

            .mlmr-ins-admin .mlmr-note {
                color: #666;
                margin-bottom: 15px;
            }

            .mlmr-ins-admin .mlmr-readonly {
                background: #f5f5f5;
            }
        </style>

        <div class="mlmr-ins-admin">';

        /*
         * --------------------------------------------------------
         * GENERAL SETTINGS
         * --------------------------------------------------------
         */

        $insurancePercent =
            ((float) Configuration::get('MLMR_INSURANCE_RATE')) * 100;

        $insuranceMin =
            (float) Configuration::get('MLMR_INSURANCE_MIN');

        $longExtraPercent =
            ((float) Configuration::get('MLMR_LONG_EXTRA_FACTOR')) * 100;

        $carrierId =
            (int) Configuration::get('MLMR_INS_CARRIER_ID');

        $carrierRef =
            (int) Configuration::get('MLMR_INS_CARRIER_REF');

        $html .= '
        <div class="panel">
            <h3>
                <i class="icon-cogs"></i>
                MLMR Insured Shipping - General Settings
            </h3>

            <p class="mlmr-note">
                These values are used directly by the live insured
                shipping calculation.
            </p>

            <form method="post" action="' . $action . '">

                <div class="form-group">
                    <label class="control-label col-lg-3">
                        Insurance rate
                    </label>
                    <div class="col-lg-3">
                        <div class="input-group">
                            <input
                                type="number"
                                min="0"
                                max="100"
                                step="0.01"
                                name="mlmr_insurance_percent"
                                value="' .
                                htmlspecialchars(
                                    number_format(
                                        $insurancePercent,
                                        2,
                                        '.',
                                        ''
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) .
                            '">
                            <span class="input-group-addon">%</span>
                        </div>
                        <p class="help-block">
                            Currently 1.50% = 0.015.
                        </p>
                    </div>
                </div>

                <div class="clearfix"></div>

                <div class="form-group">
                    <label class="control-label col-lg-3">
                        Minimum insurance
                    </label>
                    <div class="col-lg-3">
                        <div class="input-group">
                            <span class="input-group-addon">£</span>
                            <input
                                type="number"
                                min="0"
                                step="0.01"
                                name="mlmr_insurance_min"
                                value="' .
                                htmlspecialchars(
                                    number_format(
                                        $insuranceMin,
                                        2,
                                        '.',
                                        ''
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) .
                            '">
                        </div>
                    </div>
                </div>

                <div class="clearfix"></div>

                <div class="form-group">
                    <label class="control-label col-lg-3">
                        Additional LONG item surcharge
                    </label>
                    <div class="col-lg-3">
                        <div class="input-group">
                            <input
                                type="number"
                                min="0"
                                max="1000"
                                step="1"
                                name="mlmr_long_extra_percent"
                                value="' .
                                htmlspecialchars(
                                    number_format(
                                        $longExtraPercent,
                                        0,
                                        '.',
                                        ''
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) .
                            '">
                            <span class="input-group-addon">%</span>
                        </div>
                        <p class="help-block">
                            Applied for each additional LONG unit.
                        </p>
                    </div>
                </div>

                <div class="clearfix"></div>

                <div class="form-group">
                    <label class="control-label col-lg-3">
                        Current carrier
                    </label>
                    <div class="col-lg-5">
                        <input
                            class="form-control mlmr-readonly"
                            type="text"
                            readonly
                            value="Carrier ID ' .
                            (int) $carrierId .
                            ' / Reference ' .
                            (int) $carrierRef .
                        '">
                    </div>
                </div>

                <div class="clearfix"></div>

                <div class="panel-footer">
                    <button
                        type="submit"
                        name="submitMlmrInsuredGeneral"
                        class="btn btn-default pull-right"
                    >
                        <i class="process-icon-save"></i>
                        Save General Settings
                    </button>
                </div>
            </form>
        </div>';

        /*
         * --------------------------------------------------------
         * RATE MATRICES
         * --------------------------------------------------------
         */

        $zones = $this->getAdminZoneKeys();

        $rates = $db->executeS(
            'SELECT id_rate,
                    freight_class,
                    zone_key,
                    min_weight_g,
                    max_weight_g,
                    price_gbp
             FROM `' . _DB_PREFIX_ . 'mlmrinsured_rate`
             WHERE active = 1
             ORDER BY freight_class,
                      min_weight_g,
                      zone_key'
        );

        $matrix = [];

        foreach ($rates as $rate) {
            $class = strtoupper($rate['freight_class']);
            $min = (float) $rate['min_weight_g'];
            $max = (float) $rate['max_weight_g'];
            $zone = strtoupper($rate['zone_key']);

            $bandKey = $min . ':' . $max;

            if (!isset($matrix[$class][$bandKey])) {
                $matrix[$class][$bandKey] = [
                    'min' => $min,
                    'max' => $max,
                    'zones' => [],
                ];
            }

            $matrix[$class][$bandKey]['zones'][$zone] = $rate;
        }

        $html .= '
        <div class="panel">
            <h3>
                <i class="icon-truck"></i>
                Freight Rates
            </h3>

            <p class="mlmr-note">
                Prices below are the live base freight values in GBP.
                Insurance is added separately. Blank or zero freight
                prices cannot be saved.
            </p>

            <form method="post" action="' . $action . '">';

        foreach (['HEAVY', 'LONG'] as $class) {
            $html .= '
            <h4>' . htmlspecialchars(
                $class,
                ENT_QUOTES,
                'UTF-8'
            ) . ' freight</h4>

            <div class="mlmr-scroll">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Weight band</th>';

            foreach ($zones as $zone) {
                $html .= '<th>' .
                    htmlspecialchars(
                        str_replace('_', ' ', $zone),
                        ENT_QUOTES,
                        'UTF-8'
                    ) .
                    '</th>';
            }

            $html .= '
                    </tr>
                </thead>
                <tbody>';

            if (!empty($matrix[$class])) {
                foreach ($matrix[$class] as $band) {
                    $html .= '<tr>';

                    $html .= '<td><strong>' .
                        htmlspecialchars(
                            number_format(
                                $band['min'] / 1000,
                                0,
                                '.',
                                ''
                            ) .
                            ' - ' .
                            number_format(
                                $band['max'] / 1000,
                                (
                                    fmod((float) $band['max'], 1000.0) == 0.0
                                        ? 0
                                        : 3
                                ),
                                '.',
                                ''
                            ) .
                            ' kg',
                            ENT_QUOTES,
                            'UTF-8'
                        ) .
                        '</strong></td>';

                    foreach ($zones as $zone) {
                        if (!isset($band['zones'][$zone])) {
                            $html .= '<td>-</td>';
                            continue;
                        }

                        $rate = $band['zones'][$zone];

                        $html .= '
                        <td>
                            <div class="input-group">
                                <span class="input-group-addon">£</span>
                                <input
                                    class="form-control mlmr-rate-input"
                                    type="number"
                                    min="0.01"
                                    step="0.01"
                                    name="mlmr_rate[' .
                                        (int) $rate['id_rate'] .
                                    ']"
                                    value="' .
                                    htmlspecialchars(
                                        number_format(
                                            (float) $rate['price_gbp'],
                                            2,
                                            '.',
                                            ''
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) .
                                '">
                            </div>
                        </td>';
                    }

                    $html .= '</tr>';
                }
            }

            $html .= '
                </tbody>
            </table>
            </div>';
        }

        $html .= '
                <div class="panel-footer">
                    <button
                        type="submit"
                        name="submitMlmrInsuredRates"
                        class="btn btn-default pull-right"
                    >
                        <i class="process-icon-save"></i>
                        Save Freight Rates
                    </button>
                </div>
            </form>
        </div>';

        /*
         * --------------------------------------------------------
         * COUNTRY MAPPING
         * --------------------------------------------------------
         */

        $countryRows = $db->executeS(
            'SELECT m.iso_code,
                    m.zone_key,
                    c.id_country,
                    cl.name AS country_name
             FROM `' . _DB_PREFIX_ . 'mlmrinsured_country_map` m
             LEFT JOIN `' . _DB_PREFIX_ . 'country` c
                ON BINARY c.iso_code = BINARY m.iso_code
             LEFT JOIN `' . _DB_PREFIX_ . 'country_lang` cl
                ON cl.id_country = c.id_country
               AND cl.id_lang = ' . (int) $idLang . '
             WHERE m.active = 1
             ORDER BY cl.name, m.iso_code'
        );

        $html .= '
        <div class="panel">
            <h3>
                <i class="icon-globe"></i>
                Country to Shipping Zone
            </h3>

            <p class="mlmr-note">
                This determines which freight-rate column is used
                for each destination country.
            </p>

            <form method="post" action="' . $action . '">
                <div class="mlmr-scroll">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Country</th>
                            <th>ISO</th>
                            <th>Shipping zone</th>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($countryRows as $row) {
            $iso = strtoupper($row['iso_code']);
            $currentZone = strtoupper($row['zone_key']);

            $countryName = trim((string) $row['country_name']);

            if ($countryName === '') {
                $countryName = $iso;
            }

            $html .= '
            <tr>
                <td>' .
                    htmlspecialchars(
                        $countryName,
                        ENT_QUOTES,
                        'UTF-8'
                    ) .
                '</td>
                <td>' .
                    htmlspecialchars(
                        $iso,
                        ENT_QUOTES,
                        'UTF-8'
                    ) .
                '</td>
                <td>
                    <select
                        class="form-control"
                        name="mlmr_country[' .
                            htmlspecialchars(
                                $iso,
                                ENT_QUOTES,
                                'UTF-8'
                            ) .
                        ']"
                    >';

            foreach ($zones as $zone) {
                $html .= '<option value="' .
                    htmlspecialchars(
                        $zone,
                        ENT_QUOTES,
                        'UTF-8'
                    ) .
                    '"' .
                    ($zone === $currentZone
                        ? ' selected'
                        : '') .
                    '>' .
                    htmlspecialchars(
                        str_replace('_', ' ', $zone),
                        ENT_QUOTES,
                        'UTF-8'
                    ) .
                    '</option>';
            }

            $html .= '
                    </select>
                </td>
            </tr>';
        }

        $html .= '
                    </tbody>
                </table>
                </div>

                <div class="panel-footer">
                    <button
                        type="submit"
                        name="submitMlmrInsuredCountries"
                        class="btn btn-default pull-right"
                    >
                        <i class="process-icon-save"></i>
                        Save Country Mappings
                    </button>
                </div>
            </form>
        </div>';

        /*
         * --------------------------------------------------------
         * PRODUCT CLASSIFICATION
         * --------------------------------------------------------
         */

        $productRows = $db->executeS(
            'SELECT id_product,
                    freight_class,
                    active
             FROM `' . _DB_PREFIX_ . 'mlmrinsured_product`
             ORDER BY freight_class, id_product'
        );

        $html .= '
        <div class="panel">
            <h3>
                <i class="icon-tags"></i>
                Insured Product Classification
            </h3>

            <p class="mlmr-note">
                LONG takes priority over HEAVY when a cart contains
                both classifications.
            </p>

            <form method="post" action="' . $action . '">

                <div class="mlmr-scroll">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product</th>
                            <th>Class</th>
                            <th>Enabled</th>
                        </tr>
                    </thead>
                    <tbody>';

        foreach ($productRows as $row) {
            $idProduct = (int) $row['id_product'];

            $productName = Product::getProductName(
                $idProduct,
                null,
                $idLang
            );

            if (!$productName) {
                $productName = 'Product #' . $idProduct;
            }

            $class = strtoupper($row['freight_class']);
            $active = (int) $row['active'];

            $html .= '
            <tr>
                <td>' . $idProduct . '</td>

                <td>' .
                    htmlspecialchars(
                        $productName,
                        ENT_QUOTES,
                        'UTF-8'
                    ) .
                '</td>

                <td>
                    <select
                        class="form-control"
                        name="mlmr_product[' .
                            $idProduct .
                        '][class]"
                    >
                        <option value="LONG"' .
                            ($class === 'LONG'
                                ? ' selected'
                                : '') .
                        '>LONG</option>

                        <option value="HEAVY"' .
                            ($class === 'HEAVY'
                                ? ' selected'
                                : '') .
                        '>HEAVY</option>
                    </select>
                </td>

                <td>
                    <input
                        type="hidden"
                        name="mlmr_product[' .
                            $idProduct .
                        '][active]"
                        value="0"
                    >

                    <input
                        type="checkbox"
                        name="mlmr_product[' .
                            $idProduct .
                        '][active]"
                        value="1"' .
                        ($active ? ' checked' : '') .
                    '>
                </td>
            </tr>';
        }

        $html .= '
                    </tbody>
                </table>
                </div>

                <hr>

                <h4>Add or update an insured product</h4>

                <div class="row">
                    <div class="col-lg-3">
                        <label>Product ID</label>
                        <input
                            class="form-control"
                            type="number"
                            min="1"
                            name="mlmr_new_product_id"
                            value=""
                        >
                    </div>

                    <div class="col-lg-3">
                        <label>Classification</label>
                        <select
                            class="form-control"
                            name="mlmr_new_product_class"
                        >
                            <option value="LONG">LONG</option>
                            <option value="HEAVY">HEAVY</option>
                        </select>
                    </div>
                </div>

                <br>

                <div class="panel-footer">
                    <button
                        type="submit"
                        name="submitMlmrInsuredProducts"
                        class="btn btn-default pull-right"
                    >
                        <i class="process-icon-save"></i>
                        Save Product Classifications
                    </button>
                </div>
            </form>
        </div>

        </div>';

        return $html;
    }

    public function uninstall()
    {
        $idCarrier = (int) Configuration::get('MLMR_INS_CARRIER_ID');

        if ($idCarrier) {
            $carrier = new Carrier($idCarrier);

            if (Validate::isLoadedObject($carrier)) {
                $carrier->deleted = 1;
                $carrier->active = 0;
                $carrier->save();
            }
        }

        Db::getInstance()->execute(
            'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'mlmrinsured_rate`'
        );

        Db::getInstance()->execute(
            'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'mlmrinsured_country_map`'
        );

        Db::getInstance()->execute(
            'DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'mlmrinsured_product`'
        );

        Configuration::deleteByName('MLMR_INS_CARRIER_ID');
        Configuration::deleteByName('MLMR_INS_CARRIER_REF');
        Configuration::deleteByName('MLMR_INSURANCE_RATE');
        Configuration::deleteByName('MLMR_INSURANCE_MIN');
        Configuration::deleteByName('MLMR_LONG_EXTRA_FACTOR');

        return parent::uninstall();
    }

    private function installTables()
    {
        $db = Db::getInstance();

        $sql = [];

        $sql[] = '
            CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlmrinsured_rate` (
                `id_rate` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `freight_class` VARCHAR(10) NOT NULL,
                `zone_key` VARCHAR(32) NOT NULL,
                `min_weight_g` DECIMAL(20,6) NOT NULL DEFAULT 0,
                `max_weight_g` DECIMAL(20,6) NOT NULL DEFAULT 0,
                `price_gbp` DECIMAL(20,6) NOT NULL DEFAULT 0,
                `active` TINYINT(1) NOT NULL DEFAULT 1,
                PRIMARY KEY (`id_rate`),
                UNIQUE KEY `mlmr_rate_unique`
                    (`freight_class`,`zone_key`,`min_weight_g`,`max_weight_g`)
            ) ENGINE=' . _MYSQL_ENGINE_ . '
              DEFAULT CHARSET=utf8mb4
        ';

        $sql[] = '
            CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlmrinsured_country_map` (
                `iso_code` CHAR(2) NOT NULL,
                `zone_key` VARCHAR(32) NOT NULL,
                `active` TINYINT(1) NOT NULL DEFAULT 1,
                PRIMARY KEY (`iso_code`),
                KEY `zone_key` (`zone_key`)
            ) ENGINE=' . _MYSQL_ENGINE_ . '
              DEFAULT CHARSET=utf8mb4
        ';

        $sql[] = '
            CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlmrinsured_product` (
                `id_product` INT UNSIGNED NOT NULL,
                `freight_class` VARCHAR(10) NOT NULL,
                `active` TINYINT(1) NOT NULL DEFAULT 1,
                PRIMARY KEY (`id_product`),
                KEY `freight_class` (`freight_class`)
            ) ENGINE=' . _MYSQL_ENGINE_ . '
              DEFAULT CHARSET=utf8mb4
        ';

        foreach ($sql as $query) {
            if (!$db->execute($query)) {
                return false;
            }
        }

        return true;
    }

    private function seedRates()
    {
        $db = Db::getInstance();

        if (!$db->execute(
            'DELETE FROM `' . _DB_PREFIX_ . 'mlmrinsured_rate`'
        )) {
            return false;
        }

        /*
         * PROVISIONAL MLMR SELLING RATES.
         * GBP.
         *
         * These can later be replaced via controlled SQL/PowerShell
         * when actual DHL/FedEx/DX account rates are available.
         */

        $heavyBands = [
            [0,     5000,   [15,30,40,45,55,70,75,65,75,70,80]],
            [5000,  10000,  [18,38,48,55,70,90,95,80,90,85,100]],
            [10000, 15000,  [22,48,60,70,90,115,120,100,115,110,125]],
            [15000, 25000,  [30,65,80,90,120,150,160,135,150,145,165]],
            [25000, 40000,  [40,85,105,120,155,195,205,175,200,190,215]],
            [40000, 60000,  [55,110,140,155,210,260,275,235,270,255,290]],
            [60000, 80000,  [70,140,175,195,270,335,355,300,345,325,370]],
            [80000, 100001, [90,175,220,245,340,420,445,380,435,410,465]],
        ];

        $longBands = [
            [0,     15000,  [45,90,110,120,165,190,205,180,210,195,220]],
            [15000, 25000,  [55,110,135,145,200,230,245,220,250,235,265]],
            [25000, 40000,  [70,140,175,185,255,290,310,280,320,300,340]],
            [40000, 60000,  [90,180,225,240,325,370,395,355,410,385,435]],
            [60000, 80000,  [115,225,280,300,410,470,500,450,515,485,550]],
            [80000, 100001, [145,280,345,370,500,575,610,550,625,590,670]],
        ];

        /*
         * Array column order.
         */
        $zones = [
            'UK',
            'EUROPE_A',
            'EUROPE_B',
            'EUROPE_NON_EU',
            'NORTH_AMERICA',
            'CENTRAL_AMERICA',
            'SOUTH_AMERICA',
            'MIDDLE_EAST',
            'AFRICA',
            'ASIA',
            'OCEANIA',
        ];

        foreach ([
            'HEAVY' => $heavyBands,
            'LONG'  => $longBands,
        ] as $class => $bands) {

            foreach ($bands as $band) {

                [$min, $max, $prices] = $band;

                foreach ($zones as $i => $zoneKey) {

                    if (!$db->insert(
                        'mlmrinsured_rate',
                        [
                            'freight_class' => pSQL($class),
                            'zone_key'      => pSQL($zoneKey),
                            'min_weight_g'  => (float) $min,
                            'max_weight_g'  => (float) $max,
                            'price_gbp'     => (float) $prices[$i],
                            'active'        => 1,
                        ]
                    )) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    private function seedCountryMap()
    {
        $db = Db::getInstance();

        if (!$db->execute(
            'DELETE FROM `' . _DB_PREFIX_ . 'mlmrinsured_country_map`'
        )) {
            return false;
        }

        $countries = $db->executeS(
            'SELECT id_country, iso_code, id_zone
             FROM `' . _DB_PREFIX_ . 'country`
             WHERE iso_code <> ""'
        );

        if (!is_array($countries)) {
            return false;
        }

        $europeA = ['IE','FR','BE','NL','DE','LU'];

        $middleEast = [
            'AE','QA','OM','SA',
            'BH','KW','IL','JO','LB'
        ];

        foreach ($countries as $country) {

            $iso = strtoupper(trim($country['iso_code']));
            $zone = (int) $country['id_zone'];

            $zoneKey = null;

            if ($iso === 'GB' || $zone === 10) {
                $zoneKey = 'UK';

            } elseif (in_array($iso, $europeA, true)) {
                $zoneKey = 'EUROPE_A';

            } elseif ($zone === 1) {
                $zoneKey = 'EUROPE_B';

            } elseif ($zone === 7) {
                $zoneKey = 'EUROPE_NON_EU';

            } elseif (in_array($iso, $middleEast, true)) {
                $zoneKey = 'MIDDLE_EAST';

            } elseif ($zone === 2 && $iso !== 'MX') {
                $zoneKey = 'NORTH_AMERICA';

            } elseif ($zone === 8 || $iso === 'MX') {
                $zoneKey = 'CENTRAL_AMERICA';

            } elseif ($zone === 6) {
                $zoneKey = 'SOUTH_AMERICA';

            } elseif ($zone === 4) {
                $zoneKey = 'AFRICA';

            } elseif ($zone === 3) {
                $zoneKey = 'ASIA';

            } elseif ($zone === 5) {
                $zoneKey = 'OCEANIA';
            }

            if (!$zoneKey) {
                continue;
            }

            if (!$db->insert(
                'mlmrinsured_country_map',
                [
                    'iso_code' => pSQL($iso),
                    'zone_key' => pSQL($zoneKey),
                    'active'   => 1,
                ]
            )) {
                return false;
            }
        }

        return true;
    }

    private function seedProducts()
    {
        $db = Db::getInstance();

        if (!$db->execute(
            'DELETE FROM `' . _DB_PREFIX_ . 'mlmrinsured_product`'
        )) {
            return false;
        }

        /*
         * Exact complete Furlex parent products.
         */
        $long = [
            1136, // 50S
            1144, // 104S
            1145, // 204S
            1143, // 204E
            1146, // 304S
            1173, // 304E
            1147, // 404S
            1174, // 404E

            // Through-deck Furlex systems.
            1175, // 204TD
            1176, // 304TD
            1177, // 404TD
            1178, // 204TDE
            1179, // 304TDE
            1180, // 404TDE

            // Complete Harken MKIV Ocean furling systems.
            1490, // Unit 0 MKIV Ocean
            1491, // Unit 1 MKIV Ocean
            1492, // Unit 2 MKIV Ocean
            1493, // Unit 3 MKIV Ocean
        ];

        /*
         * Complete winch parent products identified in audit.
         */
        $heavy = [
            1586,
            1587,
            1255,
            1141,
            1500,
            1501,
            1502,
            1504,
            1503,
            1505,
            1506,
            1507,
            1486,
            1483,
            1484,
            1485,
            1487,
            1488,
            1489,
            1148,

            // Compact insured top-down furler.
            1497, // Harken Reflex Top Down Furler
        ];

        foreach ($long as $idProduct) {
            if (!$db->insert(
                'mlmrinsured_product',
                [
                    'id_product'    => (int) $idProduct,
                    'freight_class' => 'LONG',
                    'active'        => 1,
                ]
            )) {
                return false;
            }
        }

        foreach ($heavy as $idProduct) {
            if (!$db->insert(
                'mlmrinsured_product',
                [
                    'id_product'    => (int) $idProduct,
                    'freight_class' => 'HEAVY',
                    'active'        => 1,
                ]
            )) {
                return false;
            }
        }

        return true;
    }

    private function createCarrier()
    {
        $existing = (int) Configuration::get('MLMR_INS_CARRIER_ID');

        if ($existing) {
            $carrier = new Carrier($existing);

            if (Validate::isLoadedObject($carrier)) {
                return true;
            }
        }

        $carrier = new Carrier();

        $carrier->name = 'Insured Long/Large & Heavy Item Delivery';

        /*
         * Deliberately disabled during setup/testing.
         */
        $carrier->active = 0;
        $carrier->deleted = 0;

        $carrier->shipping_handling = false;
        $carrier->range_behavior = 1;
        $carrier->is_free = false;

        $carrier->is_module = true;
        $carrier->shipping_external = true;
        $carrier->external_module_name = $this->name;

        /*
         * Keep need_range enabled so PrestaShop considers the carrier.
         * One broad zero-cost core range is created below.
         */
        $carrier->need_range = true;
        $carrier->shipping_method = Carrier::SHIPPING_METHOD_WEIGHT;

        /*
         * Current shop uses grams.
         */
        $carrier->max_weight = 100000;

        $carrier->grade = 0;

        foreach (Language::getLanguages(false) as $language) {
            $carrier->delay[(int) $language['id_lang']] =
                'Tracked insured specialist delivery';
        }

        if (!$carrier->add()) {
            return false;
        }

        Configuration::updateValue(
            'MLMR_INS_CARRIER_ID',
            (int) $carrier->id
        );

        $carrierReference = (int) Db::getInstance()->getValue(
            'SELECT id_reference
             FROM `' . _DB_PREFIX_ . 'carrier`
             WHERE id_carrier = ' . (int) $carrier->id
        );

        Configuration::updateValue(
            'MLMR_INS_CARRIER_REF',
            $carrierReference
        );

        /*
         * Customer groups.
         */
        $groups = Group::getGroups(
            (int) Configuration::get('PS_LANG_DEFAULT')
        );

        $groupIds = [];

        foreach ($groups as $group) {
            $groupIds[] = (int) $group['id_group'];
        }

        if ($groupIds && !$carrier->setGroups($groupIds)) {
            return false;
        }

        /*
         * All currently active geographical zones.
         * Zone 9 is inactive and therefore not included.
         */
        $zones = Zone::getZones(true);

        foreach ($zones as $zone) {

            $idZone = (int) $zone['id_zone'];

            Db::getInstance()->execute(
                'INSERT IGNORE INTO `' . _DB_PREFIX_ . 'carrier_zone`
                (`id_carrier`,`id_zone`)
                VALUES (' .
                (int) $carrier->id . ',' .
                $idZone .
                ')'
            );
        }

        /*
         * One broad 0-100kg range.
         */
        $range = new RangeWeight();

        $range->id_carrier = (int) $carrier->id;
        $range->delimiter1 = 0;
        $range->delimiter2 = 100000;

        if (!$range->add()) {
            return false;
        }

        return true;
    }

    public function hookActionCarrierUpdate($params)
    {
        $oldId = isset($params['id_carrier'])
            ? (int) $params['id_carrier']
            : 0;

        $newCarrier = isset($params['carrier'])
            ? $params['carrier']
            : null;

        if (
            $oldId === (int) Configuration::get('MLMR_INS_CARRIER_ID') &&
            $newCarrier instanceof Carrier
        ) {
            Configuration::updateValue(
                'MLMR_INS_CARRIER_ID',
                (int) $newCarrier->id
            );

            Configuration::updateValue(
                'MLMR_INS_CARRIER_REF',
                (int) $newCarrier->id_reference
            );
        }
    }

    private function getFreightClassification(array $products)
    {
        $ids = [];
        $qtyByProduct = [];

        foreach ($products as $product) {

            $idProduct = isset($product['id_product'])
                ? (int) $product['id_product']
                : 0;

            if (!$idProduct) {
                continue;
            }

            $ids[$idProduct] = $idProduct;

            $qty = isset($product['cart_quantity'])
                ? (int) $product['cart_quantity']
                : 1;

            if (!isset($qtyByProduct[$idProduct])) {
                $qtyByProduct[$idProduct] = 0;
            }

            $qtyByProduct[$idProduct] += max(1, $qty);
        }

        if (!$ids) {
            return false;
        }

        $rows = Db::getInstance()->executeS(
            'SELECT id_product, freight_class
             FROM `' . _DB_PREFIX_ . 'mlmrinsured_product`
             WHERE active = 1
               AND id_product IN (' .
               implode(',', array_map('intval', $ids)) .
             ')'
        );

        if (!$rows) {
            return false;
        }

        $hasHeavy = false;
        $longUnits = 0;

        foreach ($rows as $row) {

            $idProduct = (int) $row['id_product'];
            $class = strtoupper($row['freight_class']);

            if ($class === 'LONG') {
                $longUnits += isset($qtyByProduct[$idProduct])
                    ? $qtyByProduct[$idProduct]
                    : 1;
            }

            if ($class === 'HEAVY') {
                $hasHeavy = true;
            }
        }

        if ($longUnits > 0) {
            return [
                'class' => 'LONG',
                'long_units' => $longUnits,
            ];
        }

        if ($hasHeavy) {
            return [
                'class' => 'HEAVY',
                'long_units' => 0,
            ];
        }

        return false;
    }

    private function getDestinationZoneKey(Cart $cart)
    {
        $iso = null;

        if ((int) $cart->id_address_delivery > 0) {

            $address = new Address(
                (int) $cart->id_address_delivery
            );

            if (Validate::isLoadedObject($address)) {

                $iso = Db::getInstance()->getValue(
                    'SELECT iso_code
                     FROM `' . _DB_PREFIX_ . 'country`
                     WHERE id_country = ' .
                    (int) $address->id_country
                );
            }
        }

        if (!$iso && isset($this->context->country->iso_code)) {
            $iso = $this->context->country->iso_code;
        }

        $iso = strtoupper(trim((string) $iso));

        if (!$iso) {
            return false;
        }

        return Db::getInstance()->getValue(
            'SELECT zone_key
             FROM `' . _DB_PREFIX_ . 'mlmrinsured_country_map`
             WHERE iso_code = "' . pSQL($iso) . '"
               AND active = 1'
        );
    }

    private function getBaseFreight(
        $freightClass,
        $zoneKey,
        $weightG
    ) {
        return Db::getInstance()->getValue(
            'SELECT price_gbp
             FROM `' . _DB_PREFIX_ . 'mlmrinsured_rate`
             WHERE freight_class = "' .
                pSQL($freightClass) . '"
               AND zone_key = "' .
                pSQL($zoneKey) . '"
               AND active = 1
               AND min_weight_g <= ' .
                (float) $weightG . '
               AND max_weight_g > ' .
                (float) $weightG . '
             ORDER BY min_weight_g DESC'
        );
    }

    private function calculateShipping(
        Cart $cart,
        $products = null
    ) {
        if ($products === null) {
            $products = $cart->getProducts();
        }

        if (!$products) {
            return false;
        }

        $classification =
            $this->getFreightClassification($products);

        if (!$classification) {
            return false;
        }

        $zoneKey = $this->getDestinationZoneKey($cart);

        if (!$zoneKey) {
            return false;
        }

        /*
         * PrestaShop includes combination weight here.
         * Shop weight unit is grams.
         */
        $weightG = (float) $cart->getTotalWeight($products);

        if ($weightG <= 0 || $weightG > 100000) {
            return false;
        }

        $baseFreight = $this->getBaseFreight(
            $classification['class'],
            $zoneKey,
            $weightG
        );

        if ($baseFreight === false || $baseFreight === null) {
            return false;
        }

        $baseFreight = (float) $baseFreight;

        /*
         * Multiple Furlex systems:
         * add 50% of base freight for each additional long unit.
         */
        if (
            $classification['class'] === 'LONG' &&
            $classification['long_units'] > 1
        ) {
            $factor = (float) Configuration::get(
                'MLMR_LONG_EXTRA_FACTOR'
            );

            $baseFreight *= (
                1 +
                (($classification['long_units'] - 1) * $factor)
            );
        }

        /*
         * Product value excluding VAT.
         * Includes selected PrestaShop combination values.
         */
        $goodsValue = (float) $cart->getOrderTotal(
            false,
            Cart::ONLY_PRODUCTS,
            $products
        );

        /*
         * Convert cart currency to shop/default currency before
         * applying GBP insurance calculation.
         */
        $defaultCurrency = Currency::getCurrencyInstance(
            (int) Configuration::get('PS_CURRENCY_DEFAULT')
        );

        $cartCurrency = Currency::getCurrencyInstance(
            (int) $cart->id_currency
        );

        if (
            Validate::isLoadedObject($cartCurrency) &&
            Validate::isLoadedObject($defaultCurrency) &&
            (int) $cartCurrency->id !==
                (int) $defaultCurrency->id
        ) {
            $goodsValue = Tools::convertPriceFull(
                $goodsValue,
                $cartCurrency,
                $defaultCurrency
            );
        }

        $insuranceRate = (float) Configuration::get(
            'MLMR_INSURANCE_RATE'
        );

        $minimumInsurance = (float) Configuration::get(
            'MLMR_INSURANCE_MIN'
        );

        $insurance = max(
            $minimumInsurance,
            $goodsValue * $insuranceRate
        );

        $totalGBP = $baseFreight + $insurance;

        /*
         * Return price in customer's cart currency.
         */
        if (
            Validate::isLoadedObject($cartCurrency) &&
            Validate::isLoadedObject($defaultCurrency) &&
            (int) $cartCurrency->id !==
                (int) $defaultCurrency->id
        ) {
            $totalGBP = Tools::convertPriceFull(
                $totalGBP,
                $defaultCurrency,
                $cartCurrency
            );
        }

        return (float) Tools::ps_round(
            $totalGBP,
            2
        );
    }

    public function getPackageShippingCost(
        $cart,
        $shipping_cost,
        $products
    ) {
        if (!$cart instanceof Cart) {
            return false;
        }

        return $this->calculateShipping(
            $cart,
            $products
        );
    }

    public function getOrderShippingCost(
        $cart,
        $shipping_cost
    ) {
        if (!$cart instanceof Cart) {
            return false;
        }

        return $this->calculateShipping($cart);
    }

    public function getOrderShippingCostExternal($cart)
    {
        if (!$cart instanceof Cart) {
            return false;
        }

        return $this->calculateShipping($cart);
    }
}
