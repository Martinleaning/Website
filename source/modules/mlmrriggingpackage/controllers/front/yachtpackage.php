<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class MlmrriggingpackageYachtpackageModuleFrontController
    extends ModuleFrontController
{
    public $ssl = true;

    private $mlmrTitle = '';
    private $mlmrDescription = '';
    private $mlmrCanonical = '';


    public function initContent()
    {
        parent::initContent();

        $slug = trim(
            strtolower(
                (string) Tools::getValue('slug')
            )
        );

        $boat =
            $this->module
                ->getYachtByPackageSlug($slug);

        if (!$boat) {
            $this->render404();
            return;
        }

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
            $this->render404();
            return;
        }

        /*
         * MLMR_RRP_CANONICAL_SLUG_REDIRECT_V1
         *
         * Manufacturer hubs may link using the existing CMS-guide
         * slug. If that is a historical alias, resolve it and then
         * redirect once to the package's clean canonical slug.
         */
        $canonicalSlug =
            $this->module
                ->makeYachtPackageSlug(
                    $manufacturer,
                    $model
                );

        if (
            $canonicalSlug !== ''
            && $slug !== $canonicalSlug
        ) {
            $canonicalRedirect =
                $this->module
                    ->getYachtPackageUrl(
                        $manufacturer,
                        $model
                    );

            if (
                $canonicalRedirect !== ''
                && !headers_sent()
            ) {
                header(
                    'Location: '
                    . $canonicalRedirect,
                    true,
                    301
                );

                die();
            }
        }

        $display =
            $this->module
                ->getYachtDisplayPackage(
                    $manufacturer,
                    $model
                );

        if (
            !is_array($display)
            || empty($display['lines'])
        ) {
            $this->render404();
            return;
        }

        $canonical =
            $this->module
                ->getYachtPackageUrl(
                    $manufacturer,
                    $model
                );

        $h1 =
            $manufacturer
            . ' '
            . $model
            . ' Running Rigging Package';

        $this->mlmrTitle =
            $h1
            . ' | Martin Leaning';

        $this->mlmrDescription =
            'Build a '
            . $manufacturer
            . ' '
            . $model
            . ' running rigging package with yacht-specific '
            . 'starting lengths and diameters for halyards and '
            . 'sheets. Choose rope, colour and end finishes.';

        $this->mlmrCanonical =
            $canonical;

        /* MLMR_YACHT_PACKAGE_SEO_PAGE_REFRESH_V2 */
        /* MLMR_PACKAGE_BODY_CLASS_V1 */
        $page = $this->getTemplateVarPage();

        if (
            !isset($page['body_classes'])
            || !is_array($page['body_classes'])
        ) {
            $page['body_classes'] = [];
        }

        $page['body_classes']['mlmr-package-product'] = true;

        $this->context->smarty->assign(
            "page",
            $page
        );

        $taxRate = (float)
            Tax::getProductTaxRate(1879);

        $defaultExcl =
            (float)
            $this->module
                ->getYachtDefaultPackagePriceExcl(
                    $manufacturer,
                    $model
                );

        $defaultIncl =
            round(
                $defaultExcl
                * (
                    1
                    + ($taxRate / 100)
                ),
                2
            );

        /* MLMR_DYNAMIC_PACKAGE_VAT_V1
         *
         * Use the current PrestaShop tax context instead of
         * assuming UK VAT is always 20%.
         */
        $taxMultiplier =
            1 + ($taxRate / 100);

        $taxLabel =
            $taxRate > 0
                ? 'Inc VAT'
                : 'VAT 0%';

        $defaultPriceDisplay =
            Tools::displayPrice(
                $defaultIncl,
                $this->context->currency
            );

        $packageProduct = new Product(
            1879,
            false,
            (int) $this->context->language->id,
            (int) $this->context->shop->id
        );

        $cartEnabled =
            Validate::isLoadedObject($packageProduct)
            && (bool) $packageProduct->active
            && (bool) $packageProduct->available_for_order;

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $h1,
            'description' =>
                $this->mlmrDescription,
            'url' => $canonical,
            /*
             * MLMR_RRP_PRODUCT_IMAGE_SCHEMA_R77
             * A representative image of the configurable running
             * rigging package range, already held in the live theme.
             * This is the same image for all yacht-specific builds.
             */
            'image' => [
                'https://martinleaning.co.uk/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp',
            ],
            'sku' =>
                'MLMR-RRP-'
                . strtoupper($slug),
            'brand' => [
                '@type' => 'Brand',
                'name' =>
                    'Martin Leaning Masts & Rigging',
            ],
        ];

        /*
         * Never emit a £0 Offer. Only add Offer data where
         * we have a real server-calculated default package.
         */
        if ($defaultIncl > 0) {

            $schema['offers'] = [
                '@type' => 'Offer',
                'url' => $canonical,
                'priceCurrency' => 'GBP',
                'price' => number_format(
                    $defaultIncl,
                    2,
                    '.',
                    ''
                ),
                'availability' =>
                    'https://schema.org/InStock',
                'seller' => [
                    '@type' => 'Organization',
                    'name' =>
                        'Martin Leaning Masts & Rigging',
                ],
            ];
        }

        $schemaJson = json_encode(
            $schema,
            JSON_UNESCAPED_SLASHES
            | JSON_UNESCAPED_UNICODE
            | JSON_HEX_TAG
            | JSON_HEX_AMP
            | JSON_HEX_APOS
            | JSON_HEX_QUOT
        );

        /*
         * MLMR_RRP_RECIPROCAL_GUIDE_LINK_V1
         */
        $guideUrl = '';

        $selector =
            Module::getInstanceByName(
                'riggingselector'
            );

        if (
            $selector
            && (bool) $selector->active
            && method_exists(
                $selector,
                'getYachtGuideUrl'
            )
        ) {
            $guideUrl = (string)
                $selector->getYachtGuideUrl(
                    $manufacturer,
                    $model
                );
        }

        $this->context->smarty->assign([
            'mlmr_h1' => $h1,
            'mlmr_manufacturer' =>
                $manufacturer,
            'mlmr_model' => $model,

            'mlmr_guide_url' =>
                $guideUrl,

            'mlmr_running_package_variant_warning' => $boat['running_package_variant_warning'] ?? '',
            'mlmr_source_ready' => true,
            'mlmr_package_lines' =>
                $display['lines'],
            'mlmr_rope_catalog_json' =>
                $this->module->getYachtRopeCatalogJson(),

            'mlmr_cart_endpoint' =>
                $this->context->link
                    ->getModuleLink(
                        'mlmrriggingpackage',
                        'add',
                        [],
                        true
                    ),

            'mlmr_cart_token' =>
                Tools::getToken(false),

            'mlmr_cart_enabled' =>
                $cartEnabled,

            'mlmr_package_hide_internal_title' =>
                true,

            'mlmr_canonical' =>
                $canonical,

            'mlmr_default_price_incl' =>
                $defaultIncl,

            'mlmr_tax_rate' =>
                $taxRate,

            'mlmr_tax_multiplier' =>
                $taxMultiplier,

            'mlmr_tax_label' =>
                $taxLabel,

            'mlmr_default_price_display' =>
                $defaultPriceDisplay,

            'mlmr_package_information_html' =>
                Validate::isLoadedObject(
                    $packageProduct
                )
                    ? $packageProduct->description
                    : '',

            'mlmr_schema_json' =>
                $schemaJson ?: '',
        ]);

        $this->setTemplate(
            'module:mlmrriggingpackage/views/templates/front/yacht-package.tpl'
        );
    }


    /*
     * MLMR_RRP_BREADCRUMB_V1
     *
     * Home
     *   > Running Rigging Packs
     *   > Manufacturer Model Running Rigging Package
     */
    public function getBreadcrumbLinks()
    {
        $breadcrumb =
            parent::getBreadcrumbLinks();

        $slug = trim(
            strtolower(
                (string) Tools::getValue('slug')
            )
        );

        $boat =
            $this->module
                ->getYachtByPackageSlug($slug);

        /*
         * Leave the normal parent breadcrumb untouched for invalid
         * package URLs / 404s.
         */
        if (!is_array($boat)) {
            return $breadcrumb;
        }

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
            return $breadcrumb;
        }

        $breadcrumb['links'][] = [
            'title' =>
                'Running Rigging Packs',

            'url' =>
                $this->module
                    ->getRunningPackageIndexUrl(),
        ];

        $breadcrumb['links'][] = [
            'title' =>
                $manufacturer
                . ' '
                . $model
                . ' Running Rigging Package',

            'url' =>
                $this->module
                    ->getYachtPackageUrl(
                        $manufacturer,
                        $model
                    ),
        ];

        return $breadcrumb;
    }


    public function getTemplateVarPage()
    {
        $page =
            parent::getTemplateVarPage();

        if ($this->mlmrTitle !== '') {
            $page['meta']['title'] =
                $this->mlmrTitle;
        }

        if ($this->mlmrDescription !== '') {
            $page['meta']['description'] =
                $this->mlmrDescription;
        }

        if ($this->mlmrCanonical !== '') {
            $page['canonical'] =
                $this->mlmrCanonical;
        }

        return $page;
    }


    private function render404()
    {
        header(
            'HTTP/1.1 404 Not Found'
        );

        $this->setTemplate(
            'errors/404'
        );
    }
}
