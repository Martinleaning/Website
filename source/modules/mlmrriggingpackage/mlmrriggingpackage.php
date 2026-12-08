<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class MlmrRiggingPackage extends Module
{
    const SOURCE_PRODUCT_ID = 1876;
    const PACKAGE_PRODUCT_ID = 1879;
    /* MLMR_R622_PAGE_COPY_ADMIN_V1 */
    public function getEditablePageCopy()
    {
        require_once __DIR__ . '/classes/MlmrRiggingPageCopy.php';
        return MlmrRiggingPageCopy::read((int) $this->context->shop->id);
    }

    public function __construct()
    {
        $this->name = 'mlmrriggingpackage';
        $this->tab = 'front_office_features';
        $this->version = '0.5.2';
        $this->author = 'Martin Leaning Masts & Rigging';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = 'MLMR Rigging Package';
        $this->description = 'Yacht running rigging package configurator.';
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('displayProductAdditionalInfo')
            && $this->registerHook('moduleRoutes')
            && $this->registerHook('actionFrontControllerInitBefore')
            && $this->registerHook('actionPresentCart')
            && $this->registerHook('actionPresentOrder')
            && $this->registerHook('displayAdminOrderMain')
            && $this->registerHook('actionValidateOrderAfter')
            && $this->registerHook('gSitemapAppendUrls')
            && $this->installDb();
    }

    /**
     * Deliberately does NOT drop the package table on uninstall.
     * Package/order history should never disappear just because
     * the module is temporarily disabled or reinstalled.
     */
    public function installDb()
    {
        $sql = '
            CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . 'mlmrriggingpackage_package` (
                `id_mlmr_package` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `id_cart` INT UNSIGNED NOT NULL DEFAULT 0,
                `id_customization` INT UNSIGNED NOT NULL DEFAULT 0,
                `id_product` INT UNSIGNED NOT NULL DEFAULT 0,
                `price_excl` DECIMAL(20,6) NOT NULL DEFAULT 0.000000,
                `payload` MEDIUMTEXT NOT NULL,
                `date_add` DATETIME NOT NULL,
                `date_upd` DATETIME NOT NULL,
                PRIMARY KEY (`id_mlmr_package`),
                UNIQUE KEY `id_customization` (`id_customization`),
                KEY `id_cart` (`id_cart`),
                KEY `id_product` (`id_product`)
            ) ENGINE=' . _MYSQL_ENGINE_ . '
            DEFAULT CHARSET=utf8mb4
        ';

        return Db::getInstance()->execute($sql);
    }

    public function hookDisplayProductAdditionalInfo($params)
    {
        $idProduct = (int) Tools::getValue('id_product');

        if ($idProduct !== self::PACKAGE_PRODUCT_ID) {
            return '';
        }


        /* MLMR_YACHT_FRONTEND_V1 */
        $manufacturer = trim(
            (string) Tools::getValue('manufacturer')
        );

        $model = trim(
            (string) Tools::getValue('model')
        );

        if ($manufacturer !== '' && $model !== '') {

            $yachtPackage = $this->getYachtDisplayPackage(
                $manufacturer,
                $model
            );

            if (
                $yachtPackage
                && !empty($yachtPackage['lines'])
            ) {
                $this->context->smarty->assign([
                    'mlmr_source_ready' => true,
                    'mlmr_package_lines' =>
                        $yachtPackage['lines'],
                    'mlmr_rope_catalog_json' =>
                        $this->getYachtRopeCatalogJson(),

                    'mlmr_manufacturer' =>
                        $yachtPackage['manufacturer'],

                    'mlmr_model' =>
                        $yachtPackage['model'],

                    'mlmr_cart_enabled' =>
                        $this->isPackageCartEnabled(),

                    'mlmr_cart_endpoint' =>
                        $this->context->link->getModuleLink(
                            $this->name,
                            'add',
                            [],
                            true
                        ),

                    'mlmr_cart_token' =>
                        Tools::getToken(false),
                ]);

                return $this->display(
                    __FILE__,
                    'views/templates/hook/package-yacht.tpl'
                );
            }
        }

        $diameters = $this->getDiameterOptions();
        $colours = $this->getRadioOptions('colour');
        $fittings = $this->getFittingOptions();
        $leftEnds = $this->getRadioOptions('left_end_white');
        $rightEnds = $this->getRadioOptions('right_end_white');

        $sourceReady =
            !empty($diameters)
            && !empty($colours)
            && !empty($fittings)
            && !empty($leftEnds)
            && !empty($rightEnds);

        $mainLength = 27.0;
        $genoaLength = 28.5;

        $defaultMetrePrice = 0.0;

        foreach ($diameters as $option) {
            if ((float) $option['diameter'] === 10.0) {
                $defaultMetrePrice = (float) $option['price'];
                break;
            }
        }

        $mainPrice = $defaultMetrePrice * $mainLength;
        $genoaPrice = $defaultMetrePrice * $genoaLength;

        /* MLMR_PACKAGE_LINES_V1 */
        $packageLines = $this->getPackageLinesForDisplay(
            $diameters,
            $colours,
            $fittings,
            $leftEnds,
            $rightEnds
        );

        $this->context->smarty->assign([
            'mlmr_source_ready' => $sourceReady,
            'mlmr_package_lines' => $packageLines,

            'mlmr_diameter_options' => $diameters,
            'mlmr_colour_options' => $colours,
            'mlmr_fitting_options' => $fittings,
            'mlmr_left_end_options' => $leftEnds,
            'mlmr_right_end_options' => $rightEnds,

            'mlmr_main_length' => $mainLength,
            'mlmr_genoa_length' => $genoaLength,

            'mlmr_main_price' => $mainPrice,
            'mlmr_genoa_price' => $genoaPrice,
            'mlmr_package_subtotal' => $mainPrice + $genoaPrice,

            /* MLMR_GENERIC_PACKAGE_DYNAMIC_VAT_V1 */
            'mlmr_tax_multiplier' =>
                1 + (
                    (float) Tax::getProductTaxRate(
                        (int) self::PACKAGE_PRODUCT_ID
                    ) / 100
                ),

            'mlmr_tax_label' =>
                (float) Tax::getProductTaxRate(
                    (int) self::PACKAGE_PRODUCT_ID
                ) > 0
                    ? 'Inc VAT'
                    : 'VAT 0%',

            'mlmr_cart_enabled' => $this->isPackageCartEnabled(),

            'mlmr_cart_endpoint' => $this->context->link->getModuleLink(
                $this->name,
                'add',
                [],
                true
            ),

            'mlmr_cart_token' => Tools::getToken(false),
        ]);

        return $this->display(
            __FILE__,
            'views/templates/hook/package.tpl'
        );
    }

    public function isPackageCartEnabled()
    {
        $row = Db::getInstance()->getRow(
            'SELECT active, available_for_order
             FROM `' . _DB_PREFIX_ . 'product_shop`
             WHERE id_product = ' . (int) self::PACKAGE_PRODUCT_ID . '
             AND id_shop = ' . (int) $this->context->shop->id
        );

        if (!$row) {
            return false;
        }

        return
            (int) $row['active'] === 1
            && (int) $row['available_for_order'] === 1;
    }

    public function getPackageCustomizationFieldId()
    {
        return (int) Db::getInstance()->getValue(
            'SELECT id_customization_field
             FROM `' . _DB_PREFIX_ . 'customization_field`
             WHERE id_product = ' . (int) self::PACKAGE_PRODUCT_ID . '
             AND type = 1
             AND is_module = 1
             AND is_deleted = 0
             ORDER BY id_customization_field ASC'
        );
    }

    private function getSourceField($name)
    {
        return Db::getInstance()->getRow(
            'SELECT id_field, name, type
             FROM `' . _DB_PREFIX_ . 'dynamicproduct_field`
             WHERE id_product = ' . (int) self::SOURCE_PRODUCT_ID . '
             AND name = "' . pSQL($name) . '"
             AND active = 1
             AND deleted = 0
             ORDER BY id_field DESC'
        );
    }

    /*
     * MLMR_ROPE_SOURCE_ADAPTER_V1
     */

    public function normalizeRopeType($ropeType)
    {
        $value = strtolower(trim((string) $ropeType));

        /* MLMR_D2_PACK_V1: Resolve D2 Club before the Dyneema/SK78 family. */
        if (
            $value === 'd2_club'
            || strpos($value, 'd2 club') !== false
            || strpos($value, 'd2-club') !== false
        ) {
            return 'd2_club';
        }

        if (strpos($value, 'dyneema') !== false) {
            return 'dyneema';
        }

        if (
            strpos($value, 'ocean') !== false
            || strpos($value, 'braid') !== false
        ) {
            return 'ocean_braid';
        }

        return 'ocean_braid';
    }


    public function getRopeSource($ropeType)
    {
        $key = $this->normalizeRopeType($ropeType);

        $sources = [
            'ocean_braid' => [
                'key' => 'ocean_braid',
                'product_id' => 1876,
                'label' =>
                    'Marlow Ocean Double Braid Halyards & Sheets',
                'diameter_field' => 'thickness_diameter',
                'colour_field' => 'colour',
                'fitting_field' => 'fitting',
                'left_end_field' => 'left_end_white',
                'right_end_field' => 'right_end_white',
                'supports_fitting' => true,
            ],

            'd2_club' => [
                'key' => 'd2_club',
                'product_id' => 2021,
                'label' => 'Marlow D2 Club',
                'diameter_field' => 'thickness_diameter',
                'colour_field' => 'colour',
                'fitting_field' => null,
                'left_end_field' => 'left_end',
                'right_end_field' => 'right_end',
                'supports_fitting' => false,
            ],

            'dyneema' => [
                'key' => 'dyneema',
                'product_id' => 1270,
                'label' =>
                    'Custom Dyneema Halyards',
                'diameter_field' => 'thickness_diameter',
                'colour_field' => 'colour',
                'fitting_field' => null,
                'left_end_field' => 'left_end',
                'right_end_field' => 'right_end',
                'supports_fitting' => false,
            ],
        ];

        return $sources[$key];
    }


    public function loadYachtRunningRigging(
        $manufacturer,
        $model
    ) {
        $file =
            _PS_ROOT_DIR_ .
            '/modules/riggingselector/views/data/boats.json';

        if (!is_file($file)) {
            return false;
        }

        $data = json_decode(
            file_get_contents($file),
            true
        );

        if (!is_array($data)) {
            return false;
        }

        $manufacturer =
            trim((string) $manufacturer);

        $model =
            trim((string) $model);

        foreach ($data as $boat) {

            if (
                strcasecmp(
                    trim((string) ($boat['manufacturer'] ?? '')),
                    $manufacturer
                ) !== 0
            ) {
                continue;
            }

            if (
                strcasecmp(
                    trim((string) ($boat['model'] ?? '')),
                    $model
                ) !== 0
            ) {
                continue;
            }

            if (empty($boat['running_rigging'])) {
                return false;
            }

            return [
                'manufacturer' =>
                    (string) $boat['manufacturer'],

                'model' =>
                    (string) $boat['model'],

                'running_rigging' =>
                    $boat['running_rigging'],
            ];
        }

        return false;
    }


    public function getYachtPackageLines(
        $manufacturer,
        $model
    ) {
        $boat =
            $this->loadYachtRunningRigging(
                $manufacturer,
                $model
            );

        if (!$boat) {
            return [];
        }

        $map = [
            'main' => [
                'json_key' => 'main_halyard',
                'label' => 'Main Halyard',
            ],

            'genoa' => [
                'json_key' => 'genoa_halyard',
                'label' => 'Genoa Halyard',
            ],

            'spinnaker' => [
                'json_key' => 'spinnaker_halyard',
                'label' => 'Spinnaker Halyard',
            ],

            'genoa_sheets' => [
                'json_key' => 'genoa_sheets',
                'label' => 'Genoa Sheets',
            ],

            'main_sheet' => [
                'json_key' => 'main_sheet',
                'label' => 'Main Sheet',
            ],
        ];

        $lines = [];

        foreach ($map as $key => $definition) {

            $jsonKey =
                $definition['json_key'];

            if (
                empty(
                    $boat['running_rigging'][$jsonKey]
                )
            ) {
                continue;
            }

            $rr =
                $boat['running_rigging'][$jsonKey];

            $ropeType =
                (string) ($rr['rope_type'] ?? '');

            $source =
                $this->getRopeSource($ropeType);

            $qty =
                isset($rr['number_of_sheets'])
                ? (int) $rr['number_of_sheets']
                : 1;

            if ($qty < 1) {
                $qty = 1;
            }

            $length =
                isset($rr['length_per_sheet_m'])
                ? (float) $rr['length_per_sheet_m']
                : (float) ($rr['length_m'] ?? 0);

            $lines[$key] = [
                'key' => $key,
                'label' =>
                    $definition['label'],

                'rope_type' =>
                    $source['key'],

                'rope_label' =>
                    $source['label'],

                'source_product_id' =>
                    (int) $source['product_id'],

                'supports_fitting' =>
                    (bool) $source['supports_fitting'],

                'qty' => $qty,

                'diameter_mm' =>
                    (float) ($rr['diameter_mm'] ?? 0),

                'length_m' =>
                    $length,

                'url' =>
                    (string) ($rr['url'] ?? ''),
            ];
        }

        return [
            'manufacturer' =>
                $boat['manufacturer'],

            'model' =>
                $boat['model'],

            'lines' =>
                $lines,
        ];
    }

    /*
     * MLMR_SOURCE_AWARE_READERS_V1
     *
     * New readers used by the yacht package system.
     * Existing 1876-only methods remain untouched for now.
     */

    public function getSourceFieldForProduct(
        $fieldName,
        $productId
    ) {
        return Db::getInstance()->getRow(
            'SELECT *
             FROM `' . _DB_PREFIX_ . 'dynamicproduct_field`
             WHERE id_product = ' . (int) $productId . '
             AND name = "' . pSQL($fieldName) . '"
             AND deleted = 0
             ORDER BY id_field DESC'
        );
    }


    public function getDropdownOptionsForProduct(
        $fieldName,
        $productId
    ) {
        $field =
            $this->getSourceFieldForProduct(
                $fieldName,
                $productId
            );

        if (!$field) {
            return [];
        }

        $idLang =
            (int) $this->context->language->id;

        $rows = Db::getInstance()->executeS(
            'SELECT
                o.id_dropdown_option,
                o.value,
                o.secondary_value,
                o.position,
                o.is_default,
                o.image,
                o.preview,
                l.label
             FROM `' . _DB_PREFIX_ . 'dynamicproduct_dropdown_option` o
             LEFT JOIN `' . _DB_PREFIX_ . 'dynamicproduct_dropdown_option_lang` l
               ON l.id_dropdown_option = o.id_dropdown_option
              AND l.id_lang = ' . $idLang . '
             WHERE o.id_field = ' . (int) $field['id_field'] . '
             AND o.active = 1
             AND o.deleted = 0
             ORDER BY o.position ASC'
        );

        $options = [];

        foreach ($rows as $row) {
            $options[] = [
                'id_option' =>
                    (int) $row['id_dropdown_option'],

                'value' =>
                    (string) $row['value'],

                'label' =>
                    trim((string) $row['label']),

                'price' =>
                    (float) $row['secondary_value'],

                'is_default' =>
                    (int) $row['is_default'],

                'image' =>
                    (string) $row['image'],

                'preview' =>
                    (string) $row['preview'],
            ];
        }

        return $options;
    }


    public function getRadioOptionsForProduct(
        $fieldName,
        $productId
    ) {
        $field =
            $this->getSourceFieldForProduct(
                $fieldName,
                $productId
            );

        if (!$field) {
            return [];
        }

        $idLang =
            (int) $this->context->language->id;

        $rows = Db::getInstance()->executeS(
            'SELECT
                o.id_radio_option,
                o.value,
                o.secondary_value,
                o.position,
                o.is_default,
                o.preview,
                l.label
             FROM `' . _DB_PREFIX_ . 'dynamicproduct_radio_option` o
             LEFT JOIN `' . _DB_PREFIX_ . 'dynamicproduct_radio_option_lang` l
               ON l.id_radio_option = o.id_radio_option
              AND l.id_lang = ' . $idLang . '
             WHERE o.id_field = ' . (int) $field['id_field'] . '
             AND o.active = 1
             AND o.deleted = 0
             ORDER BY o.position ASC'
        );

        $options = [];
        $seen = [];

        foreach ($rows as $row) {

            $key =
                (string) $row['value'] .
                '|' .
                trim((string) $row['label']) .
                '|' .
                (string) $row['secondary_value'];

            if (isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;

            $options[] = [
                'id_option' =>
                    (int) $row['id_radio_option'],

                'value' =>
                    (string) $row['value'],

                'label' =>
                    trim((string) $row['label']),

                'price' =>
                    (float) $row['secondary_value'],

                'is_default' =>
                    (int) $row['is_default'],

                'preview' =>
                    (string) $row['preview'],
            ];
        }

        return $options;
    }


    public function getSelectableOptionsForProduct(
        $fieldName,
        $productId
    ) {
        /*
         * Prefer the current radio implementation where available.
         * Fall back to dropdown options.
         */
        $radio =
            $this->getRadioOptionsForProduct(
                $fieldName,
                $productId
            );

        if ($radio) {
            return $radio;
        }

        return $this->getDropdownOptionsForProduct(
            $fieldName,
            $productId
        );
    }


    public function getDiameterOptionsForProduct(
        $productId
    ) {
        $rows =
            $this->getDropdownOptionsForProduct(
                'thickness_diameter',
                $productId
            );

        $options = [];

        foreach ($rows as $row) {

            $diameter = 0.0;

            if (
                preg_match(
                    '/([0-9]+(?:\.[0-9]+)?)\s*mm/i',
                    $row['label'],
                    $m
                )
            ) {
                $diameter = (float) $m[1];
            }

            if ($diameter <= 0) {
                continue;
            }

            $row['diameter'] = $diameter;

            $options[] = $row;
        }

        return $options;
    }


    public function getSourceOptions($ropeType)
    {
        /* MLMR_D2_PACK_V1: Use live option prices and previews for each source. */
        static $memo = [];
        $source = $this->getRopeSource($ropeType);
        if (!$source) {
            return [];
        }
        $key = $source['key'];
        if (isset($memo[$key])) {
            return $memo[$key];
        }
        $productId = (int) $source['product_id'];
        $left = $this->getSelectableOptionsForProduct(
            $source['left_end_field'], $productId
        );
        $right = $this->getSelectableOptionsForProduct(
            $source['right_end_field'], $productId
        );
        /* Support both historical naming conventions; never borrow option IDs
           from a different product. */
        if ($key === 'd2_club') {
            if (!$left) {
                $left = $this->getSelectableOptionsForProduct('left_end_white', $productId);
            }
            if (!$right) {
                $right = $this->getSelectableOptionsForProduct('right_end_white', $productId);
            }
        }
        $memo[$key] = [
            'source' => $source,
            'diameters' => $this->getDiameterOptionsForProduct($productId),
            'colours' => $this->getSelectableOptionsForProduct(
                $source['colour_field'], $productId
            ),
            'left_ends' => $left,
            'right_ends' => $right,
        ];
        return $memo[$key];
    }

    /** One common, source-aware frontend catalog for all yacht package lines. */
    public function getYachtRopeCatalog()
    {
        static $memo = null;
        if ($memo !== null) {
            return $memo;
        }
        $catalog = [];
        foreach (['ocean_braid', 'd2_club', 'dyneema'] as $key) {
            $options = $this->getSourceOptions($key);
            $source = $this->getRopeSource($key);
            $productId = (int) $source['product_id'];
            $coverUrl = '';
            $cover = Image::getCover($productId);
            if (!empty($cover['id_image'])) {
                $product = new Product(
                    $productId, false,
                    (int) $this->context->language->id,
                    (int) $this->context->shop->id
                );
                if (Validate::isLoadedObject($product)) {
                    $coverUrl = (string) $this->context->link->getImageLink(
                        (string) $product->link_rewrite,
                        (int) $cover['id_image'],
                        'home_default'
                    );
                }
            }
            $defaults = [];
            foreach (['main', 'genoa', 'spinnaker', 'genoa_sheets', 'main_sheet'] as $lineKey) {
                $defaults[$lineKey] = $this->getPackageEndingDefaults($lineKey, $key);
            }
            $ready = !empty($options['diameters'])
                && !empty($options['colours'])
                && !empty($options['left_ends'])
                && !empty($options['right_ends']);
            /* The package pricing engine requires usable prices per metre. */
            foreach ($options['diameters'] ?? [] as $diameter) {
                if ((float) ($diameter['price'] ?? 0) <= 0) {
                    $ready = false;
                }
            }
            $catalog[$key] = [
                'key' => $key,
                'label' => $key === 'ocean_braid' ? 'Marlow Ocean Braid'
                    : ($key === 'd2_club' ? 'Marlow D2 Club' : 'Dyneema SK78'),
                'product_id' => $productId,
                'available' => $ready,
                'cover_url' => $coverUrl,
                'supports_fitting' => (bool) $source['supports_fitting'],
                'diameters' => $options['diameters'] ?? [],
                'colours' => $options['colours'] ?? [],
                'left_ends' => $options['left_ends'] ?? [],
                'right_ends' => $options['right_ends'] ?? [],
                'fittings' => $source['supports_fitting'] ? $this->getFittingOptions() : [],
                'defaults' => $defaults,
            ];
            if ($source['supports_fitting'] && !$catalog[$key]['fittings']) {
                $catalog[$key]['available'] = false;
            }
        }
        $memo = $catalog;
        return $memo;
    }

    public function getYachtRopeCatalogJson()
    {
        return json_encode(
            $this->getYachtRopeCatalog(),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
        );
    }

    /*
     * MLMR_PREPARED_YACHT_PACKAGE_V1
     */
    public function prepareYachtPackage($manufacturer, $model)
    {
        $package = $this->getYachtPackageLines(
            $manufacturer,
            $model
        );

        if (!$package || empty($package['lines'])) {
            return false;
        }

        $colourDefaults = [
            'main' => 'White',
            'genoa' => 'Blue',
            'spinnaker' => 'Red',
            'genoa_sheets' => 'Green',
            'main_sheet' => 'Black',
        ];

        $findLabel = function (array $options, $wanted) {
            foreach ($options as $option) {
                if (
                    strcasecmp(
                        trim((string) $option['label']),
                        trim((string) $wanted)
                    ) === 0
                ) {
                    return $option;
                }
            }

            return false;
        };

        /*
         * MLMR_PACKAGE_CONFIGURED_ENDINGS_V1
         *
         * Resolve saved End 1 / End 2 defaults by option value.
         * The option lists themselves still come from the live
         * source products (1270 Dyneema / 1876 Ocean Braid).
         */
        $findValue = function (array $options, $wanted) {
            foreach ($options as $option) {
                if (
                    (string) ($option['value'] ?? '')
                    ===
                    (string) $wanted
                ) {
                    return $option;
                }
            }

            return false;
        };

        foreach ($package['lines'] as $key => &$line) {

            $opts = $this->getSourceOptions(
                $line['rope_type']
            );
            /* Fail closed: never display a purchasable line with missing
               source data or zero-priced source rope. */
            if (
                empty($opts['diameters']) || empty($opts['colours'])
                || empty($opts['left_ends']) || empty($opts['right_ends'])
            ) {
                return false;
            }

            $diameter = false;

            foreach ($opts['diameters'] as $option) {
                if (
                    isset($option['diameter'])
                    && abs(
                        (float) $option['diameter']
                        - (float) $line['diameter_mm']
                    ) < 0.01
                ) {
                    $diameter = $option;
                    break;
                }
            }

            if (!$diameter || (float) ($diameter['price'] ?? 0) <= 0) {
                return false;
            }

            $colour = $findLabel(
                $opts['colours'],
                $colourDefaults[$key] ?? 'White'
            );

            if (!$colour && !empty($opts['colours'][0])) {
                $colour = $opts['colours'][0];
            }

            $line['diameter_options'] = $opts['diameters'];
            $line['colour_options'] = $opts['colours'];
            $line['left_end_options'] = $opts['left_ends'];
            $line['right_end_options'] = $opts['right_ends'];

            $line['diameter_value'] =
                $diameter ? $diameter['value'] : '';

            $line['diameter_price'] =
                $diameter ? (float) $diameter['price'] : 0;

            $line['colour_value'] =
                $colour ? $colour['value'] : '';

            $line['colour_label'] =
                $colour ? $colour['label'] : '';

            $line['colour_preview'] =
                $colour
                ? (string) ($colour['preview'] ?? '')
                : '';

            /*
             * MLMR_ROPE_SPECIFIC_END_DEFAULTS_V1
             *
             * Each running-rigging line has independent
             * Dyneema and Ocean Braid defaults.
             */
            $endingDefaults =
                $this->getPackageEndingDefaults(
                    $key,
                    $line['rope_type']
                );

            $left =
                $findValue(
                    $opts['left_ends'],
                    $endingDefaults['left_end']
                );

            $right =
                $findValue(
                    $opts['right_ends'],
                    $endingDefaults['right_end']
                );

            /*
             * Preserve the current proven defaults as a fallback
             * if a saved option has subsequently been removed
             * from the source Dynamic Product.
             */
            if (in_array($line['rope_type'], ['dyneema', 'd2_club'], true)) {

                if (!$left) {
                    $left = $findLabel(
                        $opts['left_ends'],
                        'Long (Cow Hitch) Eye Splice'
                    );
                }

                if (!$right) {
                    $right = $findLabel(
                        $opts['right_ends'],
                        'Whipping + Pulling Eye'
                    );
                }

                $line['fitting_label'] = 'N/A';

            } else {

                if (!$left) {
                    $left = $findLabel(
                        $opts['left_ends'],
                        'Whipping'
                    );
                }

                if (!$right) {
                    $right = $findLabel(
                        $opts['right_ends'],
                        'Whipping'
                    );
                }

                $line['fitting_label'] = 'None';
            }

            /* When a source uses different option values, select a real
               current product option rather than serialising an invalid end. */
            if (!$left && !empty($opts['left_ends'])) {
                $left = $opts['left_ends'][0];
            }
            if (!$right && !empty($opts['right_ends'])) {
                $right = $opts['right_ends'][0];
            }

            $line['left_end_value'] =
                $left ? $left['value'] : '';

            $line['left_end_label'] =
                $left ? $left['label'] : '';

            $line['right_end_value'] =
                $right ? $right['value'] : '';

            $line['right_end_label'] =
                $right ? $right['label'] : '';
        }

        unset($line);

        return $package;
    }


    /*
     * MLMR_YACHT_DISPLAY_PACKAGE_V1
     */
    public function getYachtDisplayPackage($manufacturer, $model)
    {
        $package = $this->prepareYachtPackage(
            $manufacturer,
            $model
        );

        if (!$package || empty($package['lines'])) {
            return false;
        }

        $definitions = $this->getPackageLineDefinitions();

        foreach ($package['lines'] as $key => &$line) {

            /*
             * Alias used by the existing template.
             */
            $line['length'] = (float) $line['length_m'];

            /*
             * Ocean Braid supports the separate fitting selector.
             * Dyneema does not.
             */
            /*
             * MLMR_OCEAN_BRAID_FITTINGS_V1
             *
             * Ocean Braid lines use the normal Product 1876
             * fitting selector. None remains the default.
             */
            if (!empty($line['supports_fitting'])) {

                $line['fitting_options'] =
                    $this->getFittingOptions();

                $family =
                    isset($definitions[$key]['fitting_family'])
                    ? $definitions[$key]['fitting_family']
                    : 'none';

                $fitting = $this->resolveDefaultFitting(
                    $family,
                    (int) $line['diameter_value'],
                    $line['fitting_options']
                );


                $line['fitting_id'] =
                    $fitting
                    ? (int) $fitting['id_option']
                    : 0;

                $line['fitting_label'] =
                    $fitting
                    ? (string) $fitting['label']
                    : 'None';

            } else {

                $line['fitting_options'] = [];
                $line['fitting_id'] = 0;
                $line['fitting_label'] = 'N/A';
            }
        }

        unset($line);

        return $package;
    }


    public function getDiameterOptions()
    {
        $field = $this->getSourceField('thickness_diameter');

        if (!$field) {
            return [];
        }

        $idField = (int) $field['id_field'];
        $idLang = (int) $this->context->language->id;

        $rows = Db::getInstance()->executeS(
            'SELECT
                o.id_dropdown_option,
                o.value,
                o.secondary_value,
                o.position,
                o.is_default,
                l.label
             FROM `' . _DB_PREFIX_ . 'dynamicproduct_dropdown_option` o
             LEFT JOIN `' . _DB_PREFIX_ . 'dynamicproduct_dropdown_option_lang` l
                ON l.id_dropdown_option = o.id_dropdown_option
               AND l.id_lang = ' . $idLang . '
             WHERE o.id_field = ' . $idField . '
             AND o.active = 1
             AND o.deleted = 0
             ORDER BY o.position ASC'
        );

        $options = [];

        foreach ($rows as $row) {
            $label = trim((string) $row['label']);
            $diameter = 0.0;

            if (preg_match('/([0-9]+(?:\.[0-9]+)?)\s*mm/i', $label, $m)) {
                $diameter = (float) $m[1];
            }

            if ($diameter <= 0) {
                continue;
            }

            $options[] = [
                'id_option' => (int) $row['id_dropdown_option'],
                'value' => (int) $row['value'],
                'diameter' => $diameter,
                'label' => $label,
                'price' => (float) $row['secondary_value'],
                'is_default' => (int) $row['is_default'],
            ];
        }

        return $options;
    }

    public function getRadioOptions($fieldName)
    {
        $field = $this->getSourceField($fieldName);

        if (!$field) {
            return [];
        }

        $idField = (int) $field['id_field'];
        $idLang = (int) $this->context->language->id;

        $rows = Db::getInstance()->executeS(
            'SELECT
                o.id_radio_option,
                o.value,
                o.secondary_value,
                o.position,
                o.is_default,
                l.label
             FROM `' . _DB_PREFIX_ . 'dynamicproduct_radio_option` o
             LEFT JOIN `' . _DB_PREFIX_ . 'dynamicproduct_radio_option_lang` l
                ON l.id_radio_option = o.id_radio_option
               AND l.id_lang = ' . $idLang . '
             WHERE o.id_field = ' . $idField . '
             AND o.active = 1
             AND o.deleted = 0
             ORDER BY o.position ASC'
        );

        $options = [];

        foreach ($rows as $row) {
            $options[] = [
                'id_option' => (int) $row['id_radio_option'],
                'value' => (int) $row['value'],
                'label' => trim((string) $row['label']),
                'price' => (float) $row['secondary_value'],
                'is_default' => (int) $row['is_default'],
            ];
        }

        return $options;
    }

    public function getFittingOptions()
    {
        $field = $this->getSourceField('fitting');

        if (!$field) {
            return [];
        }

        $idFittingField = (int) $field['id_field'];
        $options = $this->getRadioOptions('fitting');

        if (!$options) {
            return [];
        }

        $rows = Db::getInstance()->executeS(
            'SELECT
                c.formula,
                v.id_option
             FROM `' . _DB_PREFIX_ . 'dynamicproduct_condition` c
             INNER JOIN `' . _DB_PREFIX_ . 'dynamicproduct_condition_option_visibility` v
                ON v.id_condition = c.id_condition
             WHERE c.id_product = ' . (int) self::SOURCE_PRODUCT_ID . '
             AND v.id_field = ' . $idFittingField . '
             AND v.visible = 0
             AND c.formula LIKE "%[thickness_diameter]%"'
        );

        $hiddenFor = [];

        foreach ($rows as $row) {
            if (
                !preg_match(
                    '/\[thickness_diameter\]\s*=\s*([0-9]+)/',
                    (string) $row['formula'],
                    $m
                )
            ) {
                continue;
            }

            $diameterValue = (int) $m[1];
            $idOption = (int) $row['id_option'];

            if (!isset($hiddenFor[$idOption])) {
                $hiddenFor[$idOption] = [];
            }

            if (!in_array($diameterValue, $hiddenFor[$idOption], true)) {
                $hiddenFor[$idOption][] = $diameterValue;
            }
        }

        foreach ($options as &$option) {
            $idOption = (int) $option['id_option'];

            $option['hidden_for_csv'] =
                isset($hiddenFor[$idOption])
                ? implode(',', $hiddenFor[$idOption])
                : '';
        }

        unset($option);

        return $options;
    }


    /*
     * MLMR_PACKAGE_DEFAULTS_V1
     *
     * These Configuration keys are deliberately separated from
     * the template so we can expose them on the module's
     * Configuration page next.
     */
    public function getPackageLineDefinitions()
    {
        return [
            'main' => [
                'label' => 'Main Halyard',
                'length' => $this->getPackageConfig(
                    'MLMR_RP_MAIN_LENGTH',
                    27.0
                ),
                'fitting_family' => $this->getPackageConfig(
                    'MLMR_RP_MAIN_FITTING',
                    'high_load_key_pin'
                ),
                'left_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_MAIN_LEFT_END',
                    3
                ),
                'right_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_MAIN_RIGHT_END',
                    4
                ),
            ],

            'genoa' => [
                'label' => 'Genoa Halyard',
                'length' => $this->getPackageConfig(
                    'MLMR_RP_GENOA_LENGTH',
                    28.5
                ),
                'fitting_family' => $this->getPackageConfig(
                    'MLMR_RP_GENOA_FITTING',
                    'key_pin'
                ),
                'left_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_GENOA_LEFT_END',
                    3
                ),
                'right_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_GENOA_RIGHT_END',
                    4
                ),
            ],

            'spinnaker' => [
                'label' => 'Spinnaker Halyard',
                'length' => $this->getPackageConfig(
                    'MLMR_RP_SPINNAKER_LENGTH',
                    0
                ),
                'fitting_family' => $this->getPackageConfig(
                    'MLMR_RP_SPINNAKER_FITTING',
                    'swivel_snap'
                ),
                'left_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_SPINNAKER_LEFT_END',
                    3
                ),
                'right_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_SPINNAKER_RIGHT_END',
                    4
                ),
            ],

            'genoa_sheets' => [
                'label' => 'Genoa Sheets',
                'length' => $this->getPackageConfig(
                    'MLMR_RP_GENOA_SHEETS_LENGTH',
                    0
                ),
                'fitting_family' => $this->getPackageConfig(
                    'MLMR_RP_GENOA_SHEETS_FITTING',
                    'none'
                ),
                'left_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_GENOA_SHEETS_LEFT_END',
                    2
                ),
                'right_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_GENOA_SHEETS_RIGHT_END',
                    3
                ),
            ],

            'main_sheet' => [
                'label' => 'Main Sheet',
                'length' => $this->getPackageConfig(
                    'MLMR_RP_MAIN_SHEET_LENGTH',
                    0
                ),
                'fitting_family' => $this->getPackageConfig(
                    'MLMR_RP_MAIN_SHEET_FITTING',
                    'none'
                ),
                'left_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_MAIN_SHEET_LEFT_END',
                    2
                ),
                'right_end' => (int) $this->getPackageConfig(
                    'MLMR_RP_MAIN_SHEET_RIGHT_END',
                    3
                ),
            ],
        ];
    }


    private function getPackageConfig($key, $default)
    {
        $value = Configuration::get($key);

        if ($value === false || $value === '') {
            return $default;
        }

        return $value;
    }


    public function getPackageLinesForDisplay(
        array $diameters,
        array $colours,
        array $fittings,
        array $leftEnds,
        array $rightEnds
    ) {
        $lines = [];

        /*
         * Keep 10mm as the temporary diameter default until
         * yacht-specific rules provide the actual diameter.
         */
        $diameterValue = 3;

        $colourValue = 0;

        foreach ($colours as $option) {
            if (!empty($option['is_default'])) {
                $colourValue = (int) $option['value'];
                break;
            }
        }

        if (!$colourValue && !empty($colours[0])) {
            $colourValue = (int) $colours[0]['value'];
        }

        foreach ($this->getPackageLineDefinitions() as $key => $rule) {

            $fitting = $this->resolveDefaultFitting(
                $rule['fitting_family'],
                $diameterValue,
                $fittings
            );

            $lines[] = [
                'key' => $key,
                'label' => $rule['label'],
                'length' => (float) $rule['length'],
                'diameter_value' => $diameterValue,
                'colour_value' => $colourValue,
                'fitting_id' => $fitting
                    ? (int) $fitting['id_option']
                    : 0,
                'left_end_value' => (int) $rule['left_end'],
                'right_end_value' => (int) $rule['right_end'],
            ];
        }

        return $lines;
    }


    private function resolveDefaultFitting(
        $family,
        $diameterValue,
        array $fittings
    ) {
        /*
         * MLMR_NONE_FITTING_ALWAYS_AVAILABLE_V1
         *
         * Product 1876's genuine None / No Fitting option must
         * remain selectable regardless of rope diameter.
         *
         * Hardware fittings still use the normal diameter
         * compatibility filtering below.
         */
        if ($family === 'none') {

            foreach ($fittings as $option) {

                $label =
                    strtolower(
                        trim(
                            (string) (
                                $option['label'] ?? ''
                            )
                        )
                    );

                $value =
                    isset($option['value'])
                    ? (int) $option['value']
                    : -999;

                if (
                    $value === 0
                    || $label === 'none'
                    || strpos(
                        $label,
                        'no fitting'
                    ) !== false
                ) {
                    return $option;
                }
            }
        }

        $compatible = [];

        foreach ($fittings as $option) {

            $hidden = [];

            if (!empty($option['hidden_for_csv'])) {
                $hidden = array_map(
                    'intval',
                    explode(',', $option['hidden_for_csv'])
                );
            }

            if (
                in_array(
                    (int) $diameterValue,
                    $hidden,
                    true
                )
            ) {
                continue;
            }

            $compatible[] = $option;
        }

        foreach ($compatible as $option) {

            $label = strtolower(
                trim((string) $option['label'])
            );

            if (
                $family === 'none'
                && $label === 'none'
            ) {
                return $option;
            }

            if (
                $family === 'high_load_key_pin'
                && strpos($label, 'high load key pin') !== false
            ) {
                return $option;
            }

            if (
                $family === 'key_pin'
                && strpos($label, 'key pin') !== false
                && strpos($label, 'high load') === false
            ) {
                return $option;
            }

            if (
                $family === 'swivel_snap'
                && strpos($label, 'swivel snap') !== false
                && strpos($label, 'selden') === false
            ) {
                return $option;
            }
        }

        /*
         * Safe fallback: None where available.
         */
        foreach ($compatible as $option) {
            if (
                strtolower(
                    trim((string) $option['label'])
                ) === 'none'
            ) {
                return $option;
            }
        }

        return !empty($compatible[0])
            ? $compatible[0]
            : false;
    }

    /*
     * MLMR_YACHT_CART_CALC_V1
     */
    private function buildYachtPackageFromRequest(
        array $request,
        $manufacturer,
        $model
    ) {
        $display = $this->getYachtDisplayPackage(
            $manufacturer,
            $model
        );

        if (!$display || empty($display['lines'])) {
            throw new Exception(
                'Yacht running rigging package could not be loaded.'
            );
        }

        $package = [
            'source_product' => 0,
            'package_product' => self::PACKAGE_PRODUCT_ID,
            'manufacturer' => $display['manufacturer'],
            'model' => $display['model'],
            'lines' => [],
            'total_excl' => 0.0,
        ];

        $total = 0.0;

        foreach ($display['lines'] as $key => $definition) {

            $lineName = (string) $definition['label'];

            /* MLMR_D2_PACK_V1: Never trust posted source IDs/options/prices.
               The selected rope family must be allowed and priced using the
               current Dynamic Product database, not browser-supplied values. */
            $requestedRope = trim((string) (
                $request[$key . '_rope_type'] ?? $definition['rope_type']
            ));
            $catalog = $this->getYachtRopeCatalog();
            if (!isset($catalog[$requestedRope]) || !$catalog[$requestedRope]['available']) {
                throw new Exception($lineName . ': rope type is not available.');
            }
            $choice = $catalog[$requestedRope];
            $definition['rope_type'] = $choice['key'];
            $definition['rope_label'] = $choice['label'];
            $definition['source_product_id'] = $choice['product_id'];
            $definition['diameter_options'] = $choice['diameters'];
            $definition['colour_options'] = $choice['colours'];
            $definition['left_end_options'] = $choice['left_ends'];
            $definition['right_end_options'] = $choice['right_ends'];
            $definition['fitting_options'] = $choice['fittings'];
            $definition['fitting_label'] = $choice['supports_fitting'] ? 'None' : 'N/A';

            /*
             * MLMR_PACKAGE_INCLUDE_V1
             *
             * Existing callers remain backwards compatible:
             * a line is included unless explicitly posted as 0.
             */
            $includeValue =
                $request[$key . '_include']
                ?? '1';

            $included = !in_array(
                strtolower(trim((string) $includeValue)),
                ['0', 'false', 'off', 'no'],
                true
            );

            if (!$included) {
                continue;
            }

            $qty = (int) (
                $request[$key . '_qty']
                ?? $definition['qty']
                ?? 1
            );

            if ($qty < 1 || $qty > 20) {
                throw new Exception(
                    $lineName . ': invalid quantity.'
                );
            }

            $length = (float) (
                $request[$key . '_length']
                ?? $definition['length']
                ?? 0
            );

            if ($length <= 0 || $length > 500) {
                throw new Exception(
                    $lineName . ': invalid rope length.'
                );
            }

            $diameterValue = (int) (
                $request[$key . '_diameter'] ?? 0
            );

            $colourValue = (int) (
                $request[$key . '_colour'] ?? 0
            );

            $leftValue = (int) (
                $request[$key . '_left_end'] ?? -999
            );

            $rightValue = (int) (
                $request[$key . '_right_end'] ?? -999
            );

            $fittingId = (int) (
                $request[$key . '_fitting'] ?? 0
            );

            $diameter = $this->findOption(
                $definition['diameter_options'],
                'value',
                $diameterValue
            );

            $colour = $this->findOption(
                $definition['colour_options'],
                'value',
                $colourValue
            );

            $leftEnd = $this->findOption(
                $definition['left_end_options'],
                'value',
                $leftValue
            );

            $rightEnd = $this->findOption(
                $definition['right_end_options'],
                'value',
                $rightValue
            );

            if (!$diameter || (float) ($diameter['price'] ?? 0) <= 0) {
                throw new Exception(
                    $lineName . ': invalid or unpriced diameter.'
                );
            }

            if (!$colour) {
                throw new Exception(
                    $lineName . ': invalid colour.'
                );
            }

            if (!$leftEnd) {
                throw new Exception(
                    $lineName . ': invalid End 1 finish.'
                );
            }

            if (!$rightEnd) {
                throw new Exception(
                    $lineName . ': invalid End 2 finish.'
                );
            }

            if (!empty($definition['fitting_options'])) {

                $fitting = $this->findOption(
                    $definition['fitting_options'],
                    'id_option',
                    $fittingId
                );

                if (!$fitting) {
                    throw new Exception(
                        $lineName . ': invalid fitting.'
                    );
                }

                $hiddenFor = [];

                if (!empty($fitting['hidden_for_csv'])) {
                    $hiddenFor = array_map(
                        'intval',
                        explode(
                            ',',
                            $fitting['hidden_for_csv']
                        )
                    );
                }

                /*
                 * MLMR_CART_NONE_FITTING_V1
                 *
                 * Product 1876 "None" has fitting value 0.
                 * No physical fitting is being supplied, so
                 * diameter availability restrictions do not
                 * apply to that option.
                 *
                 * Real fittings continue to use the normal
                 * hidden_for_csv validation.
                 */
                if (
                    (int) (
                        $fitting['value']
                        ?? -1
                    ) !== 0
                    &&
                    in_array(
                        $diameterValue,
                        $hiddenFor,
                        true
                    )
                ) {
                    throw new Exception(
                        $lineName .
                        ': the selected fitting is not available for ' .
                        $diameter['label'] .
                        '.'
                    );
                }

            } else {

                $fitting = [
                    'id_option' => 0,
                    'value' => 0,
                    'label' => (
                        $definition['fitting_label']
                        ?? 'None'
                    ),
                    'price' => 0.0,
                ];
            }

            $ropePrice =
                (float) $diameter['price']
                * $length;

            $unitTotal =
                $ropePrice
                + (float) $colour['price']
                + (float) $fitting['price']
                + (float) $leftEnd['price']
                + (float) $rightEnd['price'];

            $lineTotal =
                $unitTotal * $qty;

            $line = [
                'name' => $lineName,

                'rope_type' =>
                    (string) $definition['rope_type'],

                'rope_label' =>
                    (string) $definition['rope_label'],

                'source_product_id' =>
                    (int) $definition['source_product_id'],

                'qty' => $qty,

                'diameter' => [
                    'value' => (int) $diameter['value'],
                    'label' => $diameter['label'],
                    'price_per_m' =>
                        (float) $diameter['price'],
                ],

                'length' => $length,

                'colour' => [
                    'value' => (int) $colour['value'],
                    'label' => $colour['label'],
                    'price' => (float) $colour['price'],
                ],

                'fitting' => [
                    'id_option' =>
                        (int) $fitting['id_option'],
                    'value' =>
                        (int) $fitting['value'],
                    'label' =>
                        $fitting['label'],
                    'price' =>
                        (float) $fitting['price'],
                ],

                'left_end' => [
                    'value' => (int) $leftEnd['value'],
                    'label' => $leftEnd['label'],
                    'price' => (float) $leftEnd['price'],
                ],

                'right_end' => [
                    'value' => (int) $rightEnd['value'],
                    'label' => $rightEnd['label'],
                    'price' => (float) $rightEnd['price'],
                ],

                'rope_price_excl' =>
                    round($ropePrice, 6),

                'unit_total_excl' =>
                    round($unitTotal, 6),

                'total_excl' =>
                    round($lineTotal, 6),
            ];

            $package['lines'][$key] = $line;
            $package[$key] = $line;

            $total += $lineTotal;
        }

        if (empty($package['lines'])) {
            throw new Exception(
                'Please include at least one running rigging line.'
            );
        }

        $package['total_excl'] = round($total, 6);

        return $package;
    }


    /*
     * MLMR_FIVE_LINE_CALC_V1
     */
    public function buildPackageFromRequest(array $request)
    {

        $manufacturer = trim(
            (string) ($request['manufacturer'] ?? '')
        );

        $model = trim(
            (string) ($request['model'] ?? '')
        );

        if ($manufacturer !== '' && $model !== '') {
            return $this->buildYachtPackageFromRequest(
                $request,
                $manufacturer,
                $model
            );
        }

        $diameters = $this->getDiameterOptions();
        $colours = $this->getRadioOptions('colour');
        $fittings = $this->getFittingOptions();
        $leftEnds = $this->getRadioOptions('left_end_white');
        $rightEnds = $this->getRadioOptions('right_end_white');

        if (
            !$diameters
            || !$colours
            || !$fittings
            || !$leftEnds
            || !$rightEnds
        ) {
            throw new Exception(
                'Live Ocean Braid configuration could not be loaded.'
            );
        }

        $package = [
            'source_product' => self::SOURCE_PRODUCT_ID,
            'package_product' => self::PACKAGE_PRODUCT_ID,
            'lines' => [],
            'total_excl' => 0.0,
        ];

        $total = 0.0;

        foreach (
            $this->getPackageLineDefinitions()
            as $key => $rule
        ) {
            $line = $this->buildLine(
                $key,
                $rule['label'],
                $request,
                $diameters,
                $colours,
                $fittings,
                $leftEnds,
                $rightEnds
            );

            $package['lines'][$key] = $line;

            /*
             * Keep top-level line keys for backwards compatibility
             * with packages created during development.
             */
            $package[$key] = $line;

            $total += (float) $line['total_excl'];
        }

        $package['total_excl'] = round($total, 6);

        return $package;
    }

    private function buildLine(
        $prefix,
        $lineName,
        array $request,
        array $diameters,
        array $colours,
        array $fittings,
        array $leftEnds,
        array $rightEnds
    ) {
        $diameterValue = (int) ($request[$prefix . '_diameter'] ?? 0);
        $colourValue = (int) ($request[$prefix . '_colour'] ?? 0);
        $fittingId = (int) ($request[$prefix . '_fitting'] ?? 0);
        $leftValue = (int) ($request[$prefix . '_left_end'] ?? -999);
        $rightValue = (int) ($request[$prefix . '_right_end'] ?? -999);

        $length = (float) ($request[$prefix . '_length'] ?? 0);

        if ($length <= 0 || $length > 500) {
            throw new Exception(
                $lineName . ': invalid rope length.'
            );
        }

        $diameter = $this->findOption(
            $diameters,
            'value',
            $diameterValue
        );

        $colour = $this->findOption(
            $colours,
            'value',
            $colourValue
        );

        $fitting = $this->findOption(
            $fittings,
            'id_option',
            $fittingId
        );

        $leftEnd = $this->findOption(
            $leftEnds,
            'value',
            $leftValue
        );

        $rightEnd = $this->findOption(
            $rightEnds,
            'value',
            $rightValue
        );

        if (!$diameter) {
            throw new Exception($lineName . ': invalid diameter.');
        }

        if (!$colour) {
            throw new Exception($lineName . ': invalid colour.');
        }

        if (!$fitting) {
            throw new Exception($lineName . ': invalid fitting.');
        }

        if (!$leftEnd) {
            throw new Exception($lineName . ': invalid left end.');
        }

        if (!$rightEnd) {
            throw new Exception($lineName . ': invalid right end.');
        }

        $hiddenFor = [];

        if (!empty($fitting['hidden_for_csv'])) {
            foreach (
                explode(',', $fitting['hidden_for_csv'])
                as $hiddenDiameter
            ) {
                $hiddenDiameter = (int) $hiddenDiameter;

                if ($hiddenDiameter) {
                    $hiddenFor[] = $hiddenDiameter;
                }
            }
        }

        if (in_array($diameterValue, $hiddenFor, true)) {
            throw new Exception(
                $lineName .
                ': the selected fitting is not available for ' .
                $diameter['label'] .
                '.'
            );
        }

        $ropePrice =
            (float) $diameter['price']
            * $length;

        $total =
            $ropePrice
            + (float) $colour['price']
            + (float) $fitting['price']
            + (float) $leftEnd['price']
            + (float) $rightEnd['price'];

        return [
            'name' => $lineName,

            'diameter' => [
                'value' => (int) $diameter['value'],
                'label' => $diameter['label'],
                'price_per_m' => (float) $diameter['price'],
            ],

            'length' => $length,

            'colour' => [
                'value' => (int) $colour['value'],
                'label' => $colour['label'],
                'price' => (float) $colour['price'],
            ],

            'fitting' => [
                'id_option' => (int) $fitting['id_option'],
                'value' => (int) $fitting['value'],
                'label' => $fitting['label'],
                'price' => (float) $fitting['price'],
            ],

            'left_end' => [
                'value' => (int) $leftEnd['value'],
                'label' => $leftEnd['label'],
                'price' => (float) $leftEnd['price'],
            ],

            'right_end' => [
                'value' => (int) $rightEnd['value'],
                'label' => $rightEnd['label'],
                'price' => (float) $rightEnd['price'],
            ],

            'rope_price_excl' => round($ropePrice, 6),
            'total_excl' => round($total, 6),
        ];
    }

    private function findOption(array $options, $key, $value)
    {
        foreach ($options as $option) {
            if ((int) $option[$key] === (int) $value) {
                return $option;
            }
        }

        return false;
    }

    public function makeCartSummary(array $package)
    {
        $parts = [];

        $lines =
            isset($package['lines'])
            && is_array($package['lines'])
            ? $package['lines']
            : [];

        /*
         * Backwards compatibility with early two-line packages.
         */
        if (!$lines) {
            foreach (
                [
                    'main',
                    'genoa',
                    'spinnaker',
                    'genoa_sheets',
                    'main_sheet'
                ]
                as $key
            ) {
                if (!empty($package[$key])) {
                    $lines[$key] = $package[$key];
                }
            }
        }

        foreach ($lines as $line) {

            if (empty($line) || !is_array($line)) {
                continue;
            }

            $label =
                !empty($line['name'])
                ? $line['name']
                : 'Running Rigging';

            $parts[] =
                $label .
                ': ' .
                $this->makeLineSummary($line);
        }

        $summary = implode(' | ', $parts);

        /*
         * customized_data.value is varchar(255).
         */
        if (Tools::strlen($summary) > 250) {
            $summary =
                Tools::substr(
                    $summary,
                    0,
                    247
                ) .
                '...';
        }

        return $summary;
    }

    private function makeLineSummary(array $line)
    {
        return
            $this->shortLabel($line['diameter']['label'], 12) .
            ' x ' .
            $this->formatLength($line['length']) .
            'm, ' .
            $this->shortLabel($line['colour']['label'], 14) .
            ', ' .
            $this->shortLabel($line['fitting']['label'], 38) .
            ', ' .
            $this->shortLabel($line['left_end']['label'], 24) .
            ' / ' .
            $this->shortLabel($line['right_end']['label'], 24);
    }

    private function shortLabel($label, $maxLength)
    {
        $label = trim(
            html_entity_decode(
                strip_tags((string) $label),
                ENT_QUOTES,
                'UTF-8'
            )
        );

        $label = preg_replace('/\s+/', ' ', $label);

        if (stripos($label, 'None (Hot Knife Cut)') === 0) {
            $label = 'Hot Knife Cut';
        }

        if (Tools::strlen($label) > $maxLength) {
            $label =
                Tools::substr(
                    $label,
                    0,
                    $maxLength - 3
                ) .
                '...';
        }

        return $label;
    }

    /*
     * MLMR_YACHT_PACKAGE_ROUTES_V1
     *
     * Clean, yacht-specific running-rigging landing pages.
     */
    public function hookModuleRoutes()
    {
        return [
            'module-' . $this->name . '-packageindex' => [
                'controller' => 'packageindex',
                'rule' => 'running-rigging-packs',
                'keywords' => [],
                'params' => [
                    'fc' => 'module',
                    'module' => $this->name,
                ],
            ],

            'module-' . $this->name . '-yachtpackage' => [
                'controller' => 'yachtpackage',
                'rule' => 'running-rigging-packs/{slug}',
                'keywords' => [
                    'slug' => [
                        'regexp' => '[a-z0-9-]+',
                        'param' => 'slug',
                    ],
                ],
                'params' => [
                    'fc' => 'module',
                    'module' => $this->name,
                ],
            ],

            /*
             * MLMR_RRP_LEGACY_ROUTES_V1
             *
             * Preserve historical /running-rigging-packages URLs
             * so they can issue a permanent redirect.
             */
            'module-' . $this->name . '-packageindexlegacy' => [
                'controller' => 'packageindex',
                'rule' => 'running-rigging-packages',
                'keywords' => [],
                'params' => [
                    'fc' => 'module',
                    'module' => $this->name,
                ],
            ],

            'module-' . $this->name . '-yachtpackagelegacy' => [
                'controller' => 'yachtpackage',
                'rule' => 'running-rigging-packages/{slug}',
                'keywords' => [
                    'slug' => [
                        'regexp' => '[A-Za-z0-9-]+',
                        'param' => 'slug',
                    ],
                ],
                'params' => [
                    'fc' => 'module',
                    'module' => $this->name,
                ],
            ],
        ];
    }


    /*
     * Redirect the original Product 1879 query-string yacht
     * URLs to their single clean canonical landing page.
     */
    public function hookActionFrontControllerInitBefore($params)
    {
        /* MLMR_R622: category nav copy is prepared by the already-registered hook. */
        if (isset($this->context->smarty)) {
            $this->context->smarty->assign('mlmr_rp_copy', $this->getEditablePageCopy());
        }

        if (PHP_SAPI === 'cli') {
            return;
        }

        /*
         * MLMR_RRP_LEGACY_REDIRECT_V1
         *
         * /running-rigging-packages[/slug]
         *     -> /running-rigging-packs[/slug]
         */
        $requestPath = parse_url(
            (string) ($_SERVER['REQUEST_URI'] ?? ''),
            PHP_URL_PATH
        );

        $legacyBase =
            rtrim((string) __PS_BASE_URI__, '/')
            . '/running-rigging-packages';

        if (
            $requestPath === $legacyBase
            || $requestPath === $legacyBase . '/'
        ) {
            $url = $this->getRunningPackageIndexUrl();

            if ($url && !headers_sent()) {
                header('Location: ' . $url, true, 301);
                die();
            }
        }

        $legacyPrefix = $legacyBase . '/';

        if (
            is_string($requestPath)
            && strpos($requestPath, $legacyPrefix) === 0
        ) {
            $legacySlug = trim(
                substr(
                    $requestPath,
                    strlen($legacyPrefix)
                ),
                '/'
            );

            if (
                $legacySlug !== ''
                && preg_match('/^[A-Za-z0-9-]+$/', $legacySlug)
            ) {
                $legacySlug = strtolower($legacySlug);

                $boat =
                    $this->getYachtByPackageSlug(
                        $legacySlug
                    );

                if (is_array($boat)) {
                    $url =
                        $this->getYachtPackageUrl(
                            $boat['manufacturer'],
                            $boat['model']
                        );

                    if ($url && !headers_sent()) {
                        header(
                            'Location: ' . $url,
                            true,
                            301
                        );
                        die();
                    }
                }
            }
        }

        if (
            (int) Tools::getValue('id_product')
            !== (int) self::PACKAGE_PRODUCT_ID
        ) {
            return;
        }

        $manufacturer = trim(
            (string) Tools::getValue('manufacturer')
        );

        $model = trim(
            (string) Tools::getValue('model')
        );

        if ($manufacturer === '' || $model === '') {
            return;
        }

        $slug = $this->makeYachtPackageSlug(
            $manufacturer,
            $model
        );

        $boat = $this->getYachtByPackageSlug($slug);

        if (!$boat) {
            return;
        }

        $url = $this->getYachtPackageUrl(
            $boat['manufacturer'],
            $boat['model']
        );

        if (!$url || headers_sent()) {
            return;
        }

        header(
            'Location: ' . $url,
            true,
            301
        );

        die();
    }


    public function makeYachtPackageSlug(
        $manufacturer,
        $model
    ) {
        $text =
            trim((string) $manufacturer)
            . ' '
            . trim((string) $model);

        $text = html_entity_decode(
            $text,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );

        $ascii = @iconv(
            'UTF-8',
            'ASCII//TRANSLIT//IGNORE',
            $text
        );

        if ($ascii !== false) {
            $text = $ascii;
        }

        $text = strtolower($text);

        $text = preg_replace(
            '/[^a-z0-9]+/',
            '-',
            $text
        );

        return trim($text, '-');
    }


    public function getYachtByPackageSlug($slug)
    {
        $slug = trim(
            strtolower((string) $slug)
        );

        if ($slug === '') {
            return null;
        }

        $file =
            _PS_MODULE_DIR_
            . 'riggingselector/views/data/boats.json';

        if (!is_file($file)) {
            return null;
        }

        $json = file_get_contents($file);

        if ($json === false) {
            return null;
        }

        $boats = json_decode(
            $json,
            true
        );

        if (!is_array($boats)) {
            return null;
        }

        foreach ($boats as $boat) {

            $manufacturer = trim(
                (string) (
                    $boat['manufacturer']
                    ?? ''
                )
            );

            $model = trim(
                (string) (
                    $boat['model']
                    ?? ''
                )
            );

            if (
                $manufacturer === ''
                || $model === ''
            ) {
                continue;
            }

            if (
                $this->makeYachtPackageSlug(
                    $manufacturer,
                    $model
                ) === $slug
            ) {
                return $boat;
            }
        }

        /*
         * MLMR_RRP_GUIDE_SLUG_FALLBACK_V1
         *
         * Manufacturer CMS pages use their existing yacht-guide slug.
         * Let riggingselector resolve historical aliases, then the
         * controller redirects any non-canonical slug to the clean
         * running-rigging package URL.
         */
        $selector = Module::getInstanceByName(
            'riggingselector'
        );

        if (
            $selector
            && (bool) $selector->active
            && method_exists(
                $selector,
                'findBoatForSlug'
            )
        ) {
            $resolvedBoat =
                $selector->findBoatForSlug($slug);

            if (
                is_array($resolvedBoat)
                && !empty($resolvedBoat['manufacturer'])
                && !empty($resolvedBoat['model'])
            ) {
                return $resolvedBoat;
            }
        }

        return null;
    }



    /*
     * MLMR_RRP_INDEX_V1
     *
     * Main crawlable index for all yacht-specific running-rigging
     * packages. Uses the same lightweight eligibility rule as the
     * homepage finder: a yacht must contain non-empty running_rigging.
     */
    public function getRunningPackageIndexUrl()
    {
        $base = rtrim(
            $this->context->shop->getBaseURL(true),
            '/'
        );

        return $base . '/running-rigging-packs';
    }


    public function getRunningPackageIndexGroups()
    {
        $file =
            _PS_MODULE_DIR_
            . 'riggingselector/views/data/boats.json';

        if (!is_file($file)) {
            return [];
        }

        $json = file_get_contents($file);

        if ($json === false) {
            return [];
        }

        $boats = json_decode($json, true);

        if (!is_array($boats)) {
            return [];
        }

        $groups = [];
        $seen = [];

        foreach ($boats as $boat) {

            $manufacturer = trim(
                (string) ($boat['manufacturer'] ?? '')
            );

            $model = trim(
                (string) ($boat['model'] ?? '')
            );

            if (
                $manufacturer === ''
                || $model === ''
                || empty($boat['running_rigging'])
                || !is_array($boat['running_rigging'])
            ) {
                continue;
            }

            $key = strtolower(
                $manufacturer . '|' . $model
            );

            if (isset($seen[$key])) {
                continue;
            }

            $url = $this->getYachtPackageUrl(
                $manufacturer,
                $model
            );

            if ($url === '') {
                continue;
            }

            $seen[$key] = true;

            if (!isset($groups[$manufacturer])) {
                $groups[$manufacturer] = [];
            }

            $groups[$manufacturer][] = [
                'manufacturer' => $manufacturer,
                'model' => $model,
                'url' => $url,
            ];
        }

        uksort(
            $groups,
            function ($a, $b) {
                return strnatcasecmp($a, $b);
            }
        );

        foreach ($groups as &$packages) {
            usort(
                $packages,
                function ($a, $b) {
                    return strnatcasecmp(
                        $a['model'],
                        $b['model']
                    );
                }
            );
        }

        unset($packages);

        return $groups;
    }


    /*
     * MLMR_GSITEMAP_PACKAGE_URLS_V1
     *
     * Add clean yacht-specific running-rigging package pages
     * to PrestaShop Google Sitemap.
     */
    public function hookGSitemapAppendUrls($params)
    {
        $file =
            _PS_MODULE_DIR_
            . 'riggingselector/views/data/boats.json';

        if (!is_file($file)) {
            return [];
        }

        $json = file_get_contents($file);

        if ($json === false) {
            return [];
        }

        $boats = json_decode($json, true);

        if (!is_array($boats)) {
            return [];
        }

        $lastmod = date(
            'Y-m-d H:i:s',
            (int) filemtime($file)
        );

        $links = [];
        $seen = [];

        $indexUrl =
            $this->getRunningPackageIndexUrl();

        if ($indexUrl !== '') {
            $links[] = [
                'page' =>
                    'module-mlmrriggingpackage-packageindex',

                'lastmod' =>
                    $lastmod,

                'link' =>
                    $indexUrl,

                'images' =>
                    [],
            ];

            $seen[$indexUrl] = true;
        }

        foreach ($boats as $boat) {

            $manufacturer = trim(
                (string) ($boat['manufacturer'] ?? '')
            );

            $model = trim(
                (string) ($boat['model'] ?? '')
            );

            if (
                $manufacturer === ''
                || $model === ''
                || empty($boat['running_rigging'])
            ) {
                continue;
            }

            $display =
                $this->getYachtDisplayPackage(
                    $manufacturer,
                    $model
                );

            if (
                !is_array($display)
                || empty($display['lines'])
            ) {
                continue;
            }

            $url =
                $this->getYachtPackageUrl(
                    $manufacturer,
                    $model
                );

            if (
                $url === ''
                || isset($seen[$url])
            ) {
                continue;
            }

            $seen[$url] = true;

            $links[] = [
                'page' =>
                    'module-mlmrriggingpackage-yachtpackage',

                'lastmod' =>
                    $lastmod,

                'link' =>
                    $url,

                'images' =>
                    [],
            ];
        }

        return $links;
    }

    public function getYachtPackageUrl(
        $manufacturer,
        $model
    ) {
        $slug = $this->makeYachtPackageSlug(
            $manufacturer,
            $model
        );

        if ($slug === '') {
            return '';
        }

        $base = rtrim(
            $this->context->shop->getBaseURL(true),
            '/'
        );

        return
            $base
            . '/running-rigging-packs/'
            . $slug;
    }


    /*
     * Calculate the default displayed package price using
     * the same component pricing structure as the browser.
     *
     * This is used for server-rendered structured data and
     * deliberately does not use Product 1879's £0 base price.
     */
    public function getYachtDefaultPackagePriceExcl(
        $manufacturer,
        $model
    ) {
        $display = $this->getYachtDisplayPackage(
            $manufacturer,
            $model
        );

        if (
            !is_array($display)
            || empty($display['lines'])
        ) {
            return 0.0;
        }

        $total = 0.0;

        foreach ($display['lines'] as $line) {

            $qty = max(
                1,
                (int) ($line['qty'] ?? 1)
            );

            $length = (float) (
                $line['length']
                ?? 0
            );

            if ($length <= 0) {
                continue;
            }

            $diameterPrice =
                $this->getDisplayOptionPrice(
                    $line['diameter_options'] ?? [],
                    $line['diameter_value'] ?? '',
                    ['value']
                );

            $colourPrice =
                $this->getDisplayOptionPrice(
                    $line['colour_options'] ?? [],
                    $line['colour_value'] ?? '',
                    ['value']
                );

            $fittingPrice =
                $this->getDisplayOptionPrice(
                    $line['fitting_options'] ?? [],
                    $line['fitting_id'] ?? 0,
                    ['id_option']
                );

            $leftPrice =
                $this->getDisplayOptionPrice(
                    $line['left_end_options'] ?? [],
                    $line['left_end_value'] ?? '',
                    ['value']
                );

            $rightPrice =
                $this->getDisplayOptionPrice(
                    $line['right_end_options'] ?? [],
                    $line['right_end_value'] ?? '',
                    ['value']
                );

            $unit =
                ($diameterPrice * $length)
                + $colourPrice
                + $fittingPrice
                + $leftPrice
                + $rightPrice;

            $total += $unit * $qty;
        }

        return round(
            $total,
            2
        );
    }


    private function getDisplayOptionPrice(
        array $options,
        $selected,
        array $matchKeys
    ) {
        foreach ($options as $option) {

            foreach ($matchKeys as $key) {

                if (!array_key_exists($key, $option)) {
                    continue;
                }

                if (
                    (string) $option[$key]
                    === (string) $selected
                ) {
                    return (float) (
                        $option['price']
                        ?? 0
                    );
                }
            }
        }

        return 0.0;
    }

    private function formatLength($length)
    {
        $formatted = number_format(
            (float) $length,
            1,
            '.',
            ''
        );

        return rtrim(
            rtrim($formatted, '0'),
            '.'
        );
    }

    public function savePackageRecord(
        $idCart,
        $idCustomization,
        array $package
    ) {
        $payload = json_encode(
            $package,
            JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES
        );

        if ($payload === false) {
            return false;
        }

        $now = date('Y-m-d H:i:s');

        $success = Db::getInstance()->insert(
            'mlmrriggingpackage_package',
            [
                'id_cart' => (int) $idCart,
                'id_customization' => (int) $idCustomization,
                'id_product' => (int) self::PACKAGE_PRODUCT_ID,
                'price_excl' => (float) $package['total_excl'],
                'payload' => pSQL($payload, true),
                'date_add' => pSQL($now),
                'date_upd' => pSQL($now),
            ]
        );

        if (!$success) {
            return false;
        }

        return (int) Db::getInstance()->Insert_ID();
    }

    public function deletePackageRecord($idCustomization)
    {
        return Db::getInstance()->delete(
            'mlmrriggingpackage_package',
            'id_customization = ' . (int) $idCustomization
        );
    }
    /**
     * MLMR_PACKAGE_CART_PRESENTER_V2
     *
     * Rebuild the native package specification for product 1879 and expose:
     *
     * - yacht-specific cart title
     * - mlmr_package_title
     * - mlmr_package_spec
     * - native customization fields
     */
    public function hookActionPresentCart(&$params)
    {
        if (!isset($params['presentedCart'])) {
            return;
        }

        try {
            $products = $params['presentedCart']['products'];
        } catch (\Throwable $e) {
            return;
        }

        if (!is_array($products) || !$products) {
            return;
        }

        $idLang = (int) $this->context->language->id;
        $idShop = (int) $this->context->shop->id;

        foreach ($products as &$product) {
            if ((int) ($product['id_product'] ?? 0) !== 1879) {
                continue;
            }

            $idCustomization = (int) ($product['id_customization'] ?? 0);

            if (!$idCustomization) {
                continue;
            }

            $rows = Db::getInstance()->executeS(
                'SELECT
                    cd.`index` AS id_customization_field,
                    cfl.`name`,
                    cd.`value`
                 FROM `' . _DB_PREFIX_ . 'customized_data` cd
                 LEFT JOIN `' . _DB_PREFIX_ . 'customization_field_lang` cfl
                   ON cfl.`id_customization_field` = cd.`index`
                  AND cfl.`id_lang` = ' . $idLang . '
                  AND cfl.`id_shop` = ' . $idShop . '
                 WHERE cd.`id_customization` = ' . $idCustomization . '
                   AND cd.`type` = ' . (int) Product::CUSTOMIZE_TEXTFIELD . '
                 ORDER BY cd.`index` ASC'
            );

            if (!$rows) {
                continue;
            }

            $title = '';
            $fields = [];
            $spec = [];

            foreach ($rows as $row) {
                $fieldId = (int) ($row['id_customization_field'] ?? 0);
                $label = trim((string) ($row['name'] ?? ''));
                $value = trim((string) ($row['value'] ?? ''));

                if ($value === '') {
                    continue;
                }

                $fields[] = [
                    'id_customization_field' => $fieldId,
                    'label' => $label,
                    'type' => 'text',
                    'text' => $value,
                    'id_module' => (int) $this->id,
                ];

                /*
                 * Field 36 contains:
                 * "Bavaria 35 Cruiser Running Rigging Package"
                 */
                if (
                    $fieldId === 36
                    || strcasecmp($label, 'Running Rigging Package') === 0
                ) {
                    $title = $value;
                    continue;
                }

                /*
                 * MLMR_PACKAGE_CART_DISPLAY_CLEANUP_V1
                 *
                 * Display-only cleanup. The stored manufacturing
                 * customization value remains unchanged.
                 */
                $displayValue = preg_replace(
                    '/\s*\|\s*Line total:.*$/u',
                    '',
                    $value
                );

                $displayValue = preg_replace(
                    '/\s*\|\s*Fitting:\s*(?:N\/A|None)(?=\s*\||$)/ui',
                    '',
                    $displayValue
                );

                $displayValue = preg_replace(
                    '/\s*\|\s*/u',
                    ' · ',
                    $displayValue
                );

                $displayValue = trim((string) $displayValue);

                $spec[] = [
                    'field_id' => $fieldId,
                    'label' => $label,
                    'value' => $displayValue,
                ];
            }

            if ($title !== '') {
                $product['name'] = $title;
                $product['mlmr_package_title'] = $title;
            }

            $product['mlmr_package_spec'] = $spec;

            /*
             * MLMR_PACKAGE_CART_ATTRIBUTES_V1
             *
             * The standard SmartStore cart and checkout templates already
             * render product attributes directly below the product name.
             * Re-use that native display for the five package lines.
             */
            if (
                !isset($product['attributes'])
                || !is_array($product['attributes'])
            ) {
                $product['attributes'] = [];
            }

            foreach ($spec as $specLine) {
                $specLabel = trim(
                    (string) ($specLine['label'] ?? '')
                );

                $specValue = trim(
                    (string) ($specLine['value'] ?? '')
                );

                if ($specLabel === '' || $specValue === '') {
                    continue;
                }

                $product['attributes'][$specLabel] = $specValue;
            }

            if ($fields) {
                $product['customizations'] = [[
                    'id_customization' => $idCustomization,
                    'quantity' => (int) ($product['quantity'] ?? 1),
                    'remove_from_cart_url' =>
                        (string) ($product['remove_from_cart_url'] ?? ''),
                    'fields' => $fields,
                ]];
            }
        }

        unset($product);

        $params['presentedCart']['products'] = $products;
    }


    /**
     * MLMR_PACKAGE_ORDER_PRESENTER_V4
     *
     * Present yacht-specific package titles and the stored manufacturing
     * specification on customer order views.
     */
    public function hookActionPresentOrder(&$params)
    {
        if (!isset($params['presentedOrder'])) {
            return;
        }

        try {
            $products = $params['presentedOrder']['products'];
        } catch (\Throwable $e) {
            return;
        }

        if (!is_array($products) || !$products) {
            return;
        }

        $idLang = (int) $this->context->language->id;
        $idShop = (int) $this->context->shop->id;

        foreach ($products as &$product) {
            $idProduct = (int) (
                $product['id_product']
                ?? $product['product_id']
                ?? 0
            );

            if ($idProduct !== 1879) {
                continue;
            }

            $idCustomization = (int) (
                $product['id_customization'] ?? 0
            );

            if (
                !$idCustomization
                && !empty($product['customizations'][0]['id_customization'])
            ) {
                $idCustomization = (int)
                    $product['customizations'][0]['id_customization'];
            }

            if (!$idCustomization) {
                continue;
            }

            $rows = Db::getInstance()->executeS(
                'SELECT
                    cd.`index` AS field_id,
                    cfl.`name`,
                    cd.`value`
                 FROM `' . _DB_PREFIX_ . 'customized_data` cd
                 LEFT JOIN `' . _DB_PREFIX_ . 'customization_field_lang` cfl
                   ON cfl.`id_customization_field` = cd.`index`
                  AND cfl.`id_lang` = ' . $idLang . '
                  AND cfl.`id_shop` = ' . $idShop . '
                 WHERE cd.`id_customization` = ' . $idCustomization . '
                   AND cd.`type` = ' . (int) Product::CUSTOMIZE_TEXTFIELD . '
                 ORDER BY cd.`index` ASC'
            );

            if (!$rows) {
                continue;
            }

            $title = '';
            $spec = [];
            $fields = [];

            foreach ($rows as $row) {
                $fieldId = (int) ($row['field_id'] ?? 0);
                $label = trim((string) ($row['name'] ?? ''));
                $value = trim((string) ($row['value'] ?? ''));

                if ($value === '') {
                    continue;
                }

                if (
                    $fieldId === 36
                    || strcasecmp($label, 'Running Rigging Package') === 0
                ) {
                    $title = $value;
                    continue;
                }

                /* MLMR_PACKAGE_ORDER_QTY_COLUMN_V1 */
                $qty = null;

                if (
                    preg_match(
                        '/(?:^|\|)\s*Qty\s+(\d+)\s*(?=\||$)/ui',
                        $value,
                        $qtyMatch
                    )
                ) {
                    $qty = (int) $qtyMatch[1];
                }

                $displayValue = preg_replace(
                    '/\s*\|\s*Line total:.*$/u',
                    '',
                    $value
                );

                $displayValue = preg_replace(
                    '/\s*\|\s*Fitting:\s*(?:N\/A|None)(?=\s*\||$)/ui',
                    '',
                    $displayValue
                );

                $displayValue = preg_replace(
                    '/\s*\|\s*/u',
                    ' · ',
                    $displayValue
                );

                $displayValue = trim((string) $displayValue);

                /*
                 * Qty has its own table column, so remove it from the
                 * specification text only.
                 */
                $specValue = preg_replace(
                    '/\s*\|\s*Qty\s+\d+\s*(?=\||$)/ui',
                    '',
                    $value
                );

                $specValue = preg_replace(
                    '/\s*\|\s*Line total:.*$/u',
                    '',
                    $specValue
                );

                $specValue = preg_replace(
                    '/\s*\|\s*Fitting:\s*(?:N\/A|None)(?=\s*\||$)/ui',
                    '',
                    $specValue
                );

                $specValue = preg_replace(
                    '/\s*\|\s*/u',
                    ' · ',
                    $specValue
                );

                $specValue = trim((string) $specValue);

                /* MLMR_PACKAGE_ORDER_STRUCTURED_COLUMNS_V1 */
                $ropeType = '';
                $diameter = '';
                $length = '';
                $colour = '';
                $fitting = '—';
                $end1 = '';
                $end2 = '';

                $segments = preg_split(
                    '/\s*\|\s*/u',
                    $value
                );

                if (is_array($segments) && $segments) {
                    $ropeType = trim((string) array_shift($segments));

                    foreach ($segments as $segment) {
                        $segment = trim((string) $segment);

                        if ($segment === '') {
                            continue;
                        }

                        if (preg_match('/^Qty\s+\d+$/ui', $segment)) {
                            continue;
                        }

                        if (
                            preg_match(
                                '/^Fitting:\s*(.*)$/ui',
                                $segment,
                                $match
                            )
                        ) {
                            $fittingValue = trim((string) $match[1]);

                            if (
                                $fittingValue !== ''
                                && strcasecmp($fittingValue, 'N/A') !== 0
                                && strcasecmp($fittingValue, 'None') !== 0
                            ) {
                                $fitting = $fittingValue;
                            }

                            continue;
                        }

                        if (
                            preg_match(
                                '/^End\s*1:\s*(.*)$/ui',
                                $segment,
                                $match
                            )
                        ) {
                            $end1 = trim((string) $match[1]);
                            continue;
                        }

                        if (
                            preg_match(
                                '/^End\s*2:\s*(.*)$/ui',
                                $segment,
                                $match
                            )
                        ) {
                            $end2 = trim((string) $match[1]);
                            continue;
                        }

                        if (preg_match('/^Line total:/ui', $segment)) {
                            continue;
                        }

                        if (
                            $diameter === ''
                            && preg_match(
                                '/^\d+(?:\.\d+)?\s*mm$/ui',
                                $segment
                            )
                        ) {
                            $diameter = $segment;
                            continue;
                        }

                        if (
                            $length === ''
                            && preg_match(
                                '/^\d+(?:\.\d+)?\s*m$/ui',
                                $segment
                            )
                        ) {
                            $length = $segment;
                            continue;
                        }

                        if ($colour === '') {
                            $colour = $segment;
                        }
                    }
                }

                /*
                 * Match the simplified Rope Type wording used by the
                 * running-rigging package configurator.
                 */
                $ropeDisplay = $ropeType;

                if (stripos($ropeType, 'd2 club') !== false || stripos($ropeType, 'd2_club') !== false) {
                    $ropeDisplay = 'Marlow D2 Club';
                } elseif (stripos($ropeType, 'dyneema') !== false) {
                    $ropeDisplay = 'Dyneema';
                } elseif (
                    stripos($ropeType, 'ocean') !== false
                    || stripos($ropeType, 'double braid') !== false
                ) {
                    $ropeDisplay = 'Ocean Braid';
                }

                $spec[] = [
                    'field_id' => $fieldId,
                    'label' => $label,
                    'rope_type' => $ropeDisplay,
                    'qty' => $qty,
                    'diameter' => $diameter,
                    'length' => $length,
                    'colour' => $colour,
                    'fitting' => $fitting,
                    'end1' => $end1,
                    'end2' => $end2,
                    'value' => $specValue,
                ];

                $fields[] = [
                    'id_customization_field' => $fieldId,
                    'label' => $label,
                    'type' => 'text',
                    'text' => $displayValue,
                    'id_module' => (int) $this->id,
                ];
            }

            if ($title !== '') {
                $product['name'] = $title;
                $product['mlmr_package_title'] = $title;
            }

            $product['mlmr_package_spec'] = $spec;

            if ($fields) {
                $product['customizations'] = [[
                    'id_customization' => $idCustomization,
                    'quantity' => (int) ($product['quantity'] ?? 1),
                    'fields' => $fields,
                ]];
            }
        }

        unset($product);

        $params['presentedOrder']->offsetSet('products', $products, true);
    }


    /**
     * MLMR_ORDER_PRODUCT_NAME_V1
     *
     * Persist the yacht-specific package title into order_detail.product_name
     * after an order has been created.
     */
    public function hookActionValidateOrderAfter($params)
    {
        $orderIds = [];

        if (
            !empty($params['orders'])
            && is_array($params['orders'])
        ) {
            foreach ($params['orders'] as $orderItem) {
                if ($orderItem instanceof Order) {
                    $orderIds[] = (int) $orderItem->id;
                } elseif (is_numeric($orderItem)) {
                    $orderIds[] = (int) $orderItem;
                } elseif (
                    is_array($orderItem)
                    && !empty($orderItem['id_order'])
                ) {
                    $orderIds[] = (int) $orderItem['id_order'];
                }
            }
        }

        if (
            !empty($params['order'])
            && $params['order'] instanceof Order
        ) {
            $orderIds[] = (int) $params['order']->id;
        }

        $orderIds = array_values(
            array_unique(
                array_filter($orderIds)
            )
        );

        if (!$orderIds) {
            return;
        }

        $db = Db::getInstance();

        foreach ($orderIds as $idOrder) {
            $details = $db->executeS(
                'SELECT id_order_detail, id_customization
                 FROM `' . _DB_PREFIX_ . 'order_detail`
                 WHERE id_order = ' . (int) $idOrder . '
                   AND product_id = 1879
                   AND id_customization > 0'
            );

            if (!$details) {
                continue;
            }

            foreach ($details as $detail) {
                $idCustomization =
                    (int) $detail['id_customization'];

                $title = trim(
                    (string) $db->getValue(
                        'SELECT `value`
                         FROM `' . _DB_PREFIX_ . 'customized_data`
                         WHERE id_customization = ' . $idCustomization . '
                           AND `index` = 36
                           AND `type` = ' .
                            (int) Product::CUSTOMIZE_TEXTFIELD . '
                         LIMIT 1'
                    )
                );

                if ($title === '') {
                    continue;
                }

                $title = Tools::substr($title, 0, 255);

                $db->update(
                    'order_detail',
                    [
                        'product_name' => $title,
                    ],
                    'id_order_detail = ' .
                        (int) $detail['id_order_detail']
                );
            }
        }
    }

    /**
     * MLMR_ADMIN_ORDER_PACKAGES_V2
     *
     * Read-only manufacturing specification on the Back Office order page.
     */
    public function hookDisplayAdminOrderMain($params)
    {
        $idOrder = (int) ($params['id_order'] ?? 0);

        if (!$idOrder) {
            return '';
        }

        $db = Db::getInstance();

        $details = $db->executeS(
            'SELECT id_order_detail, id_customization, product_quantity
             FROM `' . _DB_PREFIX_ . 'order_detail`
             WHERE id_order = ' . $idOrder . '
               AND product_id = 1879
               AND id_customization > 0
             ORDER BY id_order_detail ASC'
        );

        if (!$details) {
            return '';
        }

        $idLang = (int) $this->context->language->id;
        $idShop = (int) $this->context->shop->id;

        $packages = [];

        foreach ($details as $detail) {
            $idCustomization = (int) $detail['id_customization'];

            $rows = $db->executeS(
                'SELECT
                    cd.`index` AS field_id,
                    cfl.`name`,
                    cd.`value`
                 FROM `' . _DB_PREFIX_ . 'customized_data` cd
                 LEFT JOIN `' . _DB_PREFIX_ . 'customization_field_lang` cfl
                   ON cfl.`id_customization_field` = cd.`index`
                  AND cfl.`id_lang` = ' . $idLang . '
                  AND cfl.`id_shop` = ' . $idShop . '
                 WHERE cd.`id_customization` = ' . $idCustomization . '
                   AND cd.`type` = ' . (int) Product::CUSTOMIZE_TEXTFIELD . '
                 ORDER BY cd.`index` ASC'
            );

            if (!$rows) {
                continue;
            }

            $title = 'Running Rigging Package';
            $spec = [];

            foreach ($rows as $row) {
                $fieldId = (int) ($row['field_id'] ?? 0);
                $label = trim((string) ($row['name'] ?? ''));
                $value = trim((string) ($row['value'] ?? ''));

                if ($value === '') {
                    continue;
                }

                if (
                    $fieldId === 36
                    || strcasecmp($label, 'Running Rigging Package') === 0
                ) {
                    $title = $value;
                    continue;
                }

                /* MLMR_ADMIN_STRUCTURED_PACKAGE_V2 */

                $qty = null;
                $ropeType = '';
                $diameter = '';
                $length = '';
                $colour = '';
                $fitting = '—';
                $end1 = '';
                $end2 = '';

                $segments = preg_split(
                    '/\s*\|\s*/u',
                    $value
                );

                if (is_array($segments) && $segments) {
                    $ropeType = trim(
                        (string) array_shift($segments)
                    );

                    foreach ($segments as $segment) {
                        $segment = trim((string) $segment);

                        if ($segment === '') {
                            continue;
                        }

                        if (
                            preg_match(
                                '/^Qty\s+(\d+)$/ui',
                                $segment,
                                $match
                            )
                        ) {
                            $qty = (int) $match[1];
                            continue;
                        }

                        if (
                            preg_match(
                                '/^Fitting:\s*(.*)$/ui',
                                $segment,
                                $match
                            )
                        ) {
                            $fittingValue =
                                trim((string) $match[1]);

                            if (
                                $fittingValue !== ''
                                && strcasecmp(
                                    $fittingValue,
                                    'N/A'
                                ) !== 0
                                && strcasecmp(
                                    $fittingValue,
                                    'None'
                                ) !== 0
                            ) {
                                $fitting = $fittingValue;
                            }

                            continue;
                        }

                        if (
                            preg_match(
                                '/^End\s*1:\s*(.*)$/ui',
                                $segment,
                                $match
                            )
                        ) {
                            $end1 = trim((string) $match[1]);
                            continue;
                        }

                        if (
                            preg_match(
                                '/^End\s*2:\s*(.*)$/ui',
                                $segment,
                                $match
                            )
                        ) {
                            $end2 = trim((string) $match[1]);
                            continue;
                        }

                        if (
                            preg_match(
                                '/^Line total:/ui',
                                $segment
                            )
                        ) {
                            continue;
                        }

                        if (
                            $diameter === ''
                            && preg_match(
                                '/^\d+(?:\.\d+)?\s*mm$/ui',
                                $segment
                            )
                        ) {
                            $diameter = $segment;
                            continue;
                        }

                        if (
                            $length === ''
                            && preg_match(
                                '/^\d+(?:\.\d+)?\s*m$/ui',
                                $segment
                            )
                        ) {
                            $length = $segment;
                            continue;
                        }

                        if ($colour === '') {
                            $colour = $segment;
                        }
                    }
                }

                $ropeDisplay = $ropeType;

                if (stripos($ropeType, 'd2 club') !== false || stripos($ropeType, 'd2_club') !== false) {
                    $ropeDisplay = 'Marlow D2 Club';
                } elseif (stripos($ropeType, 'dyneema') !== false) {
                    $ropeDisplay = 'Dyneema';
                } elseif (
                    stripos($ropeType, 'ocean') !== false
                    || stripos(
                        $ropeType,
                        'double braid'
                    ) !== false
                ) {
                    $ropeDisplay = 'Ocean Braid';
                }

                $spec[] = [
                    'label' => $label,
                    'rope_type' => $ropeDisplay,
                    'qty' => $qty,
                    'diameter' => $diameter,
                    'length' => $length,
                    'colour' => $colour,
                    'fitting' => $fitting,
                    'end1' => $end1,
                    'end2' => $end2,
                ];
            }

            $packages[] = [
                'title' => $title,
                'spec' => $spec,
            ];
        }

        if (!$packages) {
            return '';
        }

        $this->context->smarty->assign(
            'mlmr_packages',
            $packages
        );

        return $this->display(
            __FILE__,
            'views/templates/hook/admin-order-packages.tpl'
        );
    }



    /*
     * MLMR_ROPE_WEIGHT_BACKEND_V1
     *
     * Editable running-rigging rope weights used for
     * package shipping-weight calculations.
     */

    public function getRopeWeightDefinitions()
    {
        return [
            /* MLMR_D2_PACK_V1 — Marlow D2 Club 2023 manufacturer mass (g/m). */
            [
                'config' => 'MLMR_RP_WEIGHT_D2_CLUB_8',
                'rope_key' => 'd2_club',
                'rope_label' => 'Marlow D2 Club',
                'diameter_mm' => 8,
                'default_gpm' => 40.0,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_D2_CLUB_10',
                'rope_key' => 'd2_club',
                'rope_label' => 'Marlow D2 Club',
                'diameter_mm' => 10,
                'default_gpm' => 64.3,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_D2_CLUB_11',
                'rope_key' => 'd2_club',
                'rope_label' => 'Marlow D2 Club',
                'diameter_mm' => 11,
                'default_gpm' => 75.3,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_D2_CLUB_12',
                'rope_key' => 'd2_club',
                'rope_label' => 'Marlow D2 Club',
                'diameter_mm' => 12,
                'default_gpm' => 86.4,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_DYNEEMA_8',
                'rope_key' => 'dyneema',
                'rope_label' => 'Dyneema',
                'diameter_mm' => 8,
                'default_gpm' => 39.0,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_DYNEEMA_10',
                'rope_key' => 'dyneema',
                'rope_label' => 'Dyneema',
                'diameter_mm' => 10,
                'default_gpm' => 59.2,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_DYNEEMA_12',
                'rope_key' => 'dyneema',
                'rope_label' => 'Dyneema',
                'diameter_mm' => 12,
                'default_gpm' => 92.9,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_DYNEEMA_14',
                'rope_key' => 'dyneema',
                'rope_label' => 'Dyneema',
                'diameter_mm' => 14,
                'default_gpm' => 117.0,
            ],

            [
                'config' => 'MLMR_RP_WEIGHT_OCEAN_8',
                'rope_key' => 'ocean_braid',
                'rope_label' => 'Ocean Braid',
                'diameter_mm' => 8,
                'default_gpm' => 48.0,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_OCEAN_10',
                'rope_key' => 'ocean_braid',
                'rope_label' => 'Ocean Braid',
                'diameter_mm' => 10,
                'default_gpm' => 74.7,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_OCEAN_12',
                'rope_key' => 'ocean_braid',
                'rope_label' => 'Ocean Braid',
                'diameter_mm' => 12,
                'default_gpm' => 111.0,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_OCEAN_14',
                'rope_key' => 'ocean_braid',
                'rope_label' => 'Ocean Braid',
                'diameter_mm' => 14,
                'default_gpm' => 155.5,
            ],
            [
                'config' => 'MLMR_RP_WEIGHT_OCEAN_16',
                'rope_key' => 'ocean_braid',
                'rope_label' => 'Ocean Braid',
                'diameter_mm' => 16,
                'default_gpm' => 193.0,
            ],
        ];
    }


    public function getRopeWeightGPerM(
        $ropeType,
        $diameterMm
    ) {
        $ropeKey =
            $this->normalizeRopeType($ropeType);

        $diameterMm =
            (float) $diameterMm;

        foreach (
            $this->getRopeWeightDefinitions()
            as $definition
        ) {
            if (
                $definition['rope_key'] !== $ropeKey
                || abs(
                    (float) $definition['diameter_mm']
                    - $diameterMm
                ) > 0.01
            ) {
                continue;
            }

            $value =
                Configuration::get(
                    $definition['config']
                );

            if ($value === false || $value === '') {
                $value =
                    $definition['default_gpm'];
            }

            return max(
                0,
                (float) $value
            );
        }

        return 0.0;
    }


    public function getPackagePackagingWeightG()
    {
        $value =
            Configuration::get(
                'MLMR_RP_PACKAGING_WEIGHT_G'
            );

        if ($value === false || $value === '') {
            return 500.0;
        }

        return max(
            0,
            (float) $value
        );
    }


    public function getYachtPackageWeightKg(
        $manufacturer,
        $model
    ) {
        $package =
            $this->getYachtPackageLines(
                $manufacturer,
                $model
            );

        if (
            !is_array($package)
            || empty($package['lines'])
        ) {
            return 0.0;
        }

        $totalGrams =
            $this->getPackagePackagingWeightG();

        foreach (
            $package['lines']
            as $line
        ) {
            $qty =
                max(
                    1,
                    (int) ($line['qty'] ?? 1)
                );

            $length =
                (float) (
                    $line['length_m'] ?? 0
                );

            if ($length <= 0) {
                continue;
            }

            $gramsPerMetre =
                $this->getRopeWeightGPerM(
                    $line['rope_type'] ?? '',
                    $line['diameter_mm'] ?? 0
                );

            /*
             * Do not silently understate shipping weight
             * if a future rope/diameter has no weight.
             */
            if ($gramsPerMetre <= 0) {
                return 0.0;
            }

            $totalGrams +=
                $length
                * $qty
                * $gramsPerMetre;
        }

        return round(
            $totalGrams / 1000,
            3
        );
    }


    /*
     * ============================================================
     * MLMR PACKAGE DEFAULT ENDINGS - BACK OFFICE
     * ============================================================
     */

    /*
     * MLMR_PACKAGE_DEFAULT_FITTINGS_ADMIN_V1
     *
     * A fitting family is configured rather than one exact
     * hardware SKU. resolveDefaultFitting() then chooses a
     * compatible Product 1876 fitting for the rope diameter.
     */
    private function getAdminFittingFamilies()
    {
        return [
            [
                'value' => 'none',
                'label' => 'None',
            ],
            [
                'value' => 'high_load_key_pin',
                'label' => 'High Load Key Pin Shackle',
            ],
            [
                'value' => 'key_pin',
                'label' => 'Key Pin Shackle',
            ],
            [
                'value' => 'swivel_snap',
                'label' => 'Swivel Snap Shackle',
            ],
        ];
    }


    private function adminFittingFamilyExists($wanted)
    {
        foreach (
            $this->getAdminFittingFamilies()
            as $family
        ) {
            if (
                (string) $family['value']
                ===
                (string) $wanted
            ) {
                return true;
            }
        }

        return false;
    }


    private function renderAdminFittingSelect(
        $name,
        $selected
    ) {
        $html =
            '<select '
            . 'name="'
            . htmlspecialchars(
                (string) $name,
                ENT_QUOTES,
                'UTF-8'
            )
            . '" '
            . 'class="form-control">';

        foreach (
            $this->getAdminFittingFamilies()
            as $family
        ) {
            $value =
                (string) $family['value'];

            $html .=
                '<option value="'
                . htmlspecialchars(
                    $value,
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '"'
                . (
                    (string) $selected === $value
                    ? ' selected'
                    : ''
                )
                . '>'
                . htmlspecialchars(
                    (string) $family['label'],
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</option>';
        }

        $html .= '</select>';

        return $html;
    }


    private function getPackageEndingLineMap()
    {
        return [
            'main' => [
                'label' => 'Main Halyard',
                'config' => 'MAIN',
            ],

            'genoa' => [
                'label' => 'Genoa Halyard',
                'config' => 'GENOA',
            ],

            'spinnaker' => [
                'label' => 'Spinnaker Halyard',
                'config' => 'SPINNAKER',
            ],

            'genoa_sheets' => [
                'label' => 'Genoa Sheets',
                'config' => 'GENOA_SHEETS',
            ],

            'main_sheet' => [
                'label' => 'Main Sheet',
                'config' => 'MAIN_SHEET',
            ],
        ];
    }


    private function getPackageEndingDefaults(
        $lineKey,
        $ropeType
    ) {
        $lines =
            $this->getPackageEndingLineMap();

        if (!isset($lines[$lineKey])) {
            return [
                'left_end' => '',
                'right_end' => '',
            ];
        }

        if ($ropeType === 'd2_club') {
            /* MLMR_D2_PACK_V1: Product 2021 has independent option values.
               Prefer a loop/cow-hitch eye for halyards and a clean cut for
               sheets, but only select real active options from this product. */
            $ropeConfig = 'D2_CLUB';
            $opts = $this->getSourceOptions('d2_club');
            $isHalyard = in_array($lineKey, ['main','genoa','spinnaker'], true);
            $findFinish = function ($options, $needles) {
                foreach ($needles as $needle) {
                    foreach ($options as $option) {
                        if (stripos((string)($option['label'] ?? ''), $needle) !== false) {
                            return (string)$option['value'];
                        }
                    }
                }
                foreach ($options as $option) {
                    if (!empty($option['is_default'])) return (string)$option['value'];
                }
                return $options ? (string)$options[0]['value'] : '';
            };
            $defaultLeft = $findFinish(
                $opts['left_ends'] ?? [],
                $isHalyard ? ['Loop Splice', 'Cow Hitch', 'Eye Splice'] : ['Whipping', 'Heat Shrink']
            );
            $defaultRight = $findFinish(
                $opts['right_ends'] ?? [],
                $isHalyard ? ['Whipping + Pulling Eye', 'Pulling Eye', 'Whipping'] : ['Whipping', 'Heat Shrink']
            );
        } elseif ($ropeType === 'dyneema') {

            /*
             * Product 1270:
             * End 1 = Long (Cow Hitch) Eye Splice = value 5
             * End 2 = Whipping + Pulling Eye       = value 4
             */
            $ropeConfig = 'DYNEEMA';
            $defaultLeft = 5;
            $defaultRight = 4;

        } else {

            /*
             * Product 1876:
             * End 1 = Whipping = value 2
             * End 2 = Whipping = value 3
             */
            $ropeConfig = 'OCEAN_BRAID';
            $defaultLeft = 2;
            $defaultRight = 3;
        }

        $prefix =
            'MLMR_RP_'
            . $lines[$lineKey]['config']
            . '_'
            . $ropeConfig;

        return [
            'left_end' =>
                (string) $this->getPackageConfig(
                    $prefix . '_LEFT_END',
                    $defaultLeft
                ),

            'right_end' =>
                (string) $this->getPackageConfig(
                    $prefix . '_RIGHT_END',
                    $defaultRight
                ),
        ];
    }


    private function getAdminEndingDefinitions()
    {
        $rows = [];

        $packageLines =
            $this->getPackageLineDefinitions();

        $ropeTypes = [
            'dyneema' => 'Dyneema SK78',
            'd2_club' => 'Marlow D2 Club',
            'ocean_braid' => 'Ocean Braid',
        ];

        foreach (
            $this->getPackageEndingLineMap()
            as $lineKey => $line
        ) {
            foreach (
                $ropeTypes
                as $ropeType => $ropeLabel
            ) {
                $ropeConfig =
                    $ropeType === 'dyneema' ? 'DYNEEMA'
                    : ($ropeType === 'd2_club' ? 'D2_CLUB' : 'OCEAN_BRAID');

                $prefix =
                    'MLMR_RP_'
                    . $line['config']
                    . '_'
                    . $ropeConfig;

                $defaults =
                    $this->getPackageEndingDefaults(
                        $lineKey,
                        $ropeType
                    );

                $fittingConfig =
                    'MLMR_RP_'
                    . $line['config']
                    . '_FITTING';

                $fittingDefault =
                    isset(
                        $packageLines[$lineKey]['fitting_family']
                    )
                    ? (string) $packageLines[$lineKey]['fitting_family']
                    : 'none';

                $rows[
                    $lineKey . '_' . $ropeType
                ] = [
                    'line_key' =>
                        $lineKey,

                    'label' =>
                        $line['label'],

                    'rope_label' =>
                        $ropeLabel,

                    'rope_type' =>
                        $ropeType,

                    'supports_fitting' =>
                        $ropeType === 'ocean_braid',

                    'fitting_config' =>
                        $fittingConfig,

                    'fitting_default' =>
                        $fittingDefault,

                    'left_config' =>
                        $prefix . '_LEFT_END',

                    'right_config' =>
                        $prefix . '_RIGHT_END',

                    'left_default' =>
                        $defaults['left_end'],

                    'right_default' =>
                        $defaults['right_end'],
                ];
            }
        }

        return $rows;
    }


    private function adminEndingValueExists(
        array $options,
        $wanted
    ) {
        foreach ($options as $option) {
            if (
                (string) ($option['value'] ?? '')
                ===
                (string) $wanted
            ) {
                return true;
            }
        }

        return false;
    }


    private function renderAdminEndingSelect(
        $name,
        $selected,
        array $options
    ) {
        $html =
            '<select '
            . 'name="'
            . htmlspecialchars(
                (string) $name,
                ENT_QUOTES,
                'UTF-8'
            )
            . '" '
            . 'class="form-control">';

        foreach ($options as $option) {

            $value =
                (string) ($option['value'] ?? '');

            $label =
                trim(
                    (string) ($option['label'] ?? '')
                );

            if ($label === '') {
                $label = 'Option ' . $value;
            }

            $html .=
                '<option value="'
                . htmlspecialchars(
                    $value,
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '"'
                . (
                    (string) $selected === $value
                    ? ' selected'
                    : ''
                )
                . '>'
                . htmlspecialchars(
                    $label,
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</option>';
        }

        $html .= '</select>';

        return $html;
    }


    public function getContent()
    {
        require_once __DIR__ . '/classes/MlmrRiggingPageCopy.php';
        $output = MlmrRiggingPageCopy::handleSubmit($this);
        $output .= MlmrRiggingPageCopy::renderAdmin();
        $errors = [];

        /*
         * MLMR_PACKAGE_DEFAULT_ENDINGS_ADMIN_V1
         */
        if (
            Tools::isSubmit(
                'submitMlmrRiggingPackageEndings'
            )
        ) {
            $pending = [];

            foreach (
                $this->getAdminEndingDefinitions()
                as $lineKey => $definition
            ) {
                $sourceOptions =
                    $this->getSourceOptions(
                        $definition['rope_type']
                    );

                $leftOptions =
                    $sourceOptions['left_ends'] ?? [];

                $rightOptions =
                    $sourceOptions['right_ends'] ?? [];

                $leftRaw =
                    trim(
                        (string) Tools::getValue(
                            $definition['left_config'],
                            ''
                        )
                    );

                $rightRaw =
                    trim(
                        (string) Tools::getValue(
                            $definition['right_config'],
                            ''
                        )
                    );

                $fittingRaw = '';

                if (
                    !empty(
                        $definition['supports_fitting']
                    )
                ) {
                    $fittingRaw =
                        trim(
                            (string) Tools::getValue(
                                $definition['fitting_config'],
                                ''
                            )
                        );

                    if (
                        !$this->adminFittingFamilyExists(
                            $fittingRaw
                        )
                    ) {
                        $errors[] =
                            $definition['label']
                            . ': invalid default fitting.';
                    }
                }

                if (
                    !$this->adminEndingValueExists(
                        $leftOptions,
                        $leftRaw
                    )
                ) {
                    $errors[] =
                        $definition['label']
                        . ': invalid End 1 selection.';
                }

                if (
                    !$this->adminEndingValueExists(
                        $rightOptions,
                        $rightRaw
                    )
                ) {
                    $errors[] =
                        $definition['label']
                        . ': invalid End 2 selection.';
                }

                $pending[] = [
                    'supports_fitting' =>
                        !empty(
                            $definition['supports_fitting']
                        ),

                    'fitting_config' =>
                        $definition['fitting_config'],

                    'fitting_value' =>
                        $fittingRaw,

                    'left_config' =>
                        $definition['left_config'],

                    'left_value' =>
                        $leftRaw,

                    'right_config' =>
                        $definition['right_config'],

                    'right_value' =>
                        $rightRaw,
                ];
            }

            if (empty($errors)) {

                foreach ($pending as $save) {

                    if (
                        !empty(
                            $save['supports_fitting']
                        )
                    ) {
                        Configuration::updateValue(
                            $save['fitting_config'],
                            $save['fitting_value']
                        );
                    }

                    Configuration::updateValue(
                        $save['left_config'],
                        $save['left_value']
                    );

                    Configuration::updateValue(
                        $save['right_config'],
                        $save['right_value']
                    );
                }

                $output .=
                    $this->displayConfirmation(
                        'Running rigging default fittings and endings updated.'
                    );

            } else {

                $output .=
                    $this->displayError(
                        implode(' ', $errors)
                    );
            }
        }

        if (
            Tools::isSubmit(
                'submitMlmrRiggingPackageWeights'
            )
        ) {
            foreach (
                $this->getRopeWeightDefinitions()
                as $definition
            ) {
                $key =
                    $definition['config'];

                $raw =
                    trim(
                        (string) Tools::getValue(
                            $key,
                            ''
                        )
                    );

                if (
                    $raw === ''
                    || !is_numeric($raw)
                    || (float) $raw < 0
                ) {
                    $errors[] =
                        $definition['rope_label']
                        . ' '
                        . $definition['diameter_mm']
                        . 'mm has an invalid weight.';

                    continue;
                }

                Configuration::updateValue(
                    $key,
                    (float) $raw
                );
            }

            $packagingRaw =
                trim(
                    (string) Tools::getValue(
                        'MLMR_RP_PACKAGING_WEIGHT_G',
                        ''
                    )
                );

            if (
                $packagingRaw === ''
                || !is_numeric($packagingRaw)
                || (float) $packagingRaw < 0
            ) {
                $errors[] =
                    'Packaging weight is invalid.';
            } else {
                Configuration::updateValue(
                    'MLMR_RP_PACKAGING_WEIGHT_G',
                    (float) $packagingRaw
                );
            }

            if (empty($errors)) {
                $output .=
                    $this->displayConfirmation(
                        'Running rigging shipping weights updated.'
                    );
            } else {
                $output .=
                    $this->displayError(
                        implode(' ', $errors)
                    );
            }
        }

        /*
         * Default Endings panel.
         */
        $output .=
            '<div class="panel">'
            . '<h3>Running Rigging Default Fittings &amp; Endings</h3>'
            . '<p>'
            . 'Each running rigging line has separate Dyneema and '
            . 'Ocean Braid defaults for End 1 and End 2. '
            . 'Ocean Braid also has an editable default fitting family. '
            . 'The module automatically selects a compatible fitting size '
            . 'for the rope diameter. End options are read directly from '
            . 'the live source products.'
            . '</p>'
            . '<p class="alert alert-info">'
            . '<strong>Note:</strong> Ocean Braid lines still automatically '
            . 'change End 1 to Soft Eye Splice if the customer selects a '
            . 'real hardware fitting. This protects fitting compatibility '
            . 'and is separate from the normal package default shown here.'
            . '</p>'
            . '<form method="post">'
            . '<table class="table table-bordered table-striped">'
            . '<thead>'
            . '<tr>'
            . '<th>Running rigging line</th>'
            . '<th>Rope</th>'
            . '<th>Default Fitting</th>'
            . '<th>Default End 1</th>'
            . '<th>Default End 2</th>'
            . '</tr>'
            . '</thead>'
            . '<tbody>';

        foreach (
            $this->getAdminEndingDefinitions()
            as $lineKey => $definition
        ) {
            $sourceOptions =
                $this->getSourceOptions(
                    $definition['rope_type']
                );

            $leftOptions =
                $sourceOptions['left_ends'] ?? [];

            $rightOptions =
                $sourceOptions['right_ends'] ?? [];

            $leftValue =
                (string) $definition['left_default'];

            $rightValue =
                (string) $definition['right_default'];

            $output .=
                '<tr>'
                . '<td><strong>'
                . htmlspecialchars(
                    $definition['label'],
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</strong></td>'
                . '<td>'
                . htmlspecialchars(
                    $definition['rope_label'],
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</td>'
                . '<td>'
                . (
                    !empty(
                        $definition['supports_fitting']
                    )
                    ? $this->renderAdminFittingSelect(
                        $definition['fitting_config'],
                        $definition['fitting_default']
                    )
                    : '<span class="text-muted">N/A</span>'
                )
                . '</td>'
                . '<td>'
                . $this->renderAdminEndingSelect(
                    $definition['left_config'],
                    $leftValue,
                    $leftOptions
                )
                . '</td>'
                . '<td>'
                . $this->renderAdminEndingSelect(
                    $definition['right_config'],
                    $rightValue,
                    $rightOptions
                )
                . '</td>'
                . '</tr>';
        }

        $output .=
            '</tbody>'
            . '</table>'
            . '<button '
            . 'type="submit" '
            . 'name="submitMlmrRiggingPackageEndings" '
            . 'class="btn btn-primary">'
            . 'Save default fittings &amp; endings'
            . '</button>'
            . '</form>'
            . '</div>';


        $output .=
            '<div class="panel">'
            . '<h3>Running Rigging Shipping Weights</h3>'
            . '<p>'
            . 'Weights are editable working values in grams per metre. '
            . 'Package shipping weight is calculated from rope length, '
            . 'quantity and diameter, plus the packaging/fittings allowance.'
            . '</p>'
            . '<form method="post">'
            . '<table class="table">'
            . '<thead>'
            . '<tr>'
            . '<th>Rope type</th>'
            . '<th>Diameter</th>'
            . '<th>Weight (g/m)</th>'
            . '</tr>'
            . '</thead>'
            . '<tbody>';

        foreach (
            $this->getRopeWeightDefinitions()
            as $definition
        ) {
            $value =
                Configuration::get(
                    $definition['config']
                );

            if ($value === false || $value === '') {
                $value =
                    $definition['default_gpm'];
            }

            $output .=
                '<tr>'
                . '<td>'
                . htmlspecialchars(
                    $definition['rope_label'],
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</td>'
                . '<td>'
                . (float) $definition['diameter_mm']
                . ' mm</td>'
                . '<td>'
                . '<input '
                . 'type="number" '
                . 'step="0.1" '
                . 'min="0" '
                . 'name="'
                . htmlspecialchars(
                    $definition['config'],
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '" '
                . 'value="'
                . htmlspecialchars(
                    (string) $value,
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '" '
                . 'class="form-control" '
                . 'style="max-width:160px;">'
                . '</td>'
                . '</tr>';
        }

        $packaging =
            $this->getPackagePackagingWeightG();

        $output .=
            '</tbody>'
            . '</table>'
            . '<hr>'
            . '<div class="form-group">'
            . '<label>'
            . 'Packaging / fittings allowance (g)'
            . '</label>'
            . '<input '
            . 'type="number" '
            . 'step="1" '
            . 'min="0" '
            . 'name="MLMR_RP_PACKAGING_WEIGHT_G" '
            . 'value="'
            . htmlspecialchars(
                (string) $packaging,
                ENT_QUOTES,
                'UTF-8'
            )
            . '" '
            . 'class="form-control" '
            . 'style="max-width:160px;">'
            . '</div>'
            . '<button '
            . 'type="submit" '
            . 'name="submitMlmrRiggingPackageWeights" '
            . 'class="btn btn-primary">'
            . 'Save shipping weights'
            . '</button>'
            . '</form>'
            . '</div>';

        return $output;
    }

}
