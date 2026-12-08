<?php
/** MLMR_R622_PAGE_COPY_ADMIN_V1 — editorial copy only, one source of truth. */
if (!defined('_PS_VERSION_')) { exit; }

class MlmrRiggingPageCopy
{
    const CONF = 'MLMR_RP_COPY_R622';
    const CAT_ID = 11;

    public static function definitions()
    {
        return [
            'nav_heading' => ['label' => 'Shop navigation · heading', 'default' => 'Shop Running Rigging', 'type' => 'text'],
            'nav_intro' => ['label' => 'Shop navigation · introduction', 'default' => 'Explore replacement lines or build a package for your yacht.', 'type' => 'textarea'],
            'nav_measure_label' => ['label' => 'Measurement guide · button', 'default' => 'How to measure halyards & sheets', 'type' => 'text'],
            'nav_measure_url' => ['label' => 'Measurement guide · link', 'default' => '/content/528-how-to-measure-new-halyards-and-sheets', 'type' => 'url'],
            'nav_halyards_eyebrow' => ['label' => 'Halyards · eyebrow', 'default' => '01 · Replacement rope', 'type' => 'text'],
            'nav_halyards_title' => ['label' => 'Halyards · title', 'default' => 'Yacht Halyards', 'type' => 'text'],
            'nav_halyards_body' => ['label' => 'Halyards · description', 'default' => 'For main, genoa, jib and spinnaker sails.', 'type' => 'textarea'],
            'nav_halyards_cta' => ['label' => 'Halyards · button', 'default' => 'Shop halyards', 'type' => 'text'],
            'nav_halyards_url' => ['label' => 'Halyards · destination', 'default' => '/185-yacht-halyards', 'type' => 'url'],
            'nav_halyards_alt' => ['label' => 'Halyards · image alt text', 'default' => 'Finished yacht halyards', 'type' => 'text'],
            'nav_sheets_eyebrow' => ['label' => 'Sheets · eyebrow', 'default' => '02 · Sail handling', 'type' => 'text'],
            'nav_sheets_title' => ['label' => 'Sheets · title', 'default' => 'Yacht Sheets', 'type' => 'text'],
            'nav_sheets_body' => ['label' => 'Sheets · description', 'default' => 'Durable sheets, finished to your dimensions.', 'type' => 'textarea'],
            'nav_sheets_cta' => ['label' => 'Sheets · button', 'default' => 'Shop sheets', 'type' => 'text'],
            'nav_sheets_url' => ['label' => 'Sheets · destination', 'default' => '/186-yacht-sheets', 'type' => 'url'],
            'nav_sheets_alt' => ['label' => 'Sheets · image alt text', 'default' => 'Marlow doublebraid yacht rope', 'type' => 'text'],
            'nav_packs_eyebrow' => ['label' => 'Yacht-specific · eyebrow', 'default' => '03 · Yacht-specific', 'type' => 'text'],
            'nav_packs_title' => ['label' => 'Yacht-specific · title', 'default' => 'Running Rigging Packages', 'type' => 'text'],
            'nav_packs_body' => ['label' => 'Yacht-specific · description', 'default' => 'Find suggested lengths and diameters for your yacht.', 'type' => 'textarea'],
            'nav_packs_cta' => ['label' => 'Yacht-specific · button', 'default' => 'Find your yacht', 'type' => 'text'],
            'nav_packs_url' => ['label' => 'Yacht-specific · destination', 'default' => '/running-rigging-packs', 'type' => 'url'],
            'nav_packs_alt' => ['label' => 'Yacht-specific · image alt text', 'default' => 'MLMR custom yacht running rigging package', 'type' => 'text'],
            'packs_eyebrow' => ['label' => 'Banner · eyebrow', 'default' => 'Yacht-specific replacement ropes', 'type' => 'text'],
            'packs_title' => ['label' => 'Banner · page title', 'default' => 'Running Rigging Packs by Yacht', 'type' => 'text'],
            'packs_lead' => ['label' => 'Banner · lead paragraph', 'default' => 'Complete running rigging packs for your yacht, with recommended starting lengths and diameters for halyards, sheets and control lines.', 'type' => 'textarea'],
            'packs_intro' => ['label' => 'Banner · following paragraph', 'default' => 'Choose your yacht below to go straight to its running rigging pack, then select rope type, colour and end finishes for each line.', 'type' => 'textarea'],
            'packs_image_alt' => ['label' => 'Banner · image accessibility text', 'default' => 'Running rigging halyards and sheets prepared as a yacht-specific package', 'type' => 'text'],
            'packs_finder_heading' => ['label' => 'Finder · heading', 'default' => 'Find Your Running Rigging Pack', 'type' => 'text'],
            'packs_manufacturer_label' => ['label' => 'Finder · manufacturer field label', 'default' => 'Manufacturer', 'type' => 'text'],
            'packs_manufacturer_placeholder' => ['label' => 'Finder · manufacturer default option', 'default' => 'Select manufacturer', 'type' => 'text'],
            'packs_model_label' => ['label' => 'Finder · model field label', 'default' => 'Model', 'type' => 'text'],
            'packs_model_placeholder' => ['label' => 'Finder · model default option', 'default' => 'Select model', 'type' => 'text'],
            'packs_submit' => ['label' => 'Finder · view button', 'default' => 'View Running Rigging Package', 'type' => 'text'],
            'packs_help_lead' => ['label' => 'Finder · help prompt', 'default' => 'Can\'t find your yacht?', 'type' => 'text'],
            'packs_help_link' => ['label' => 'Finder · help link text', 'default' => 'Contact us', 'type' => 'text'],
            'packs_help_link_url' => ['label' => 'Finder · help link target', 'default' => '/contact-us', 'type' => 'url'],
            'packs_help_tail' => ['label' => 'Finder · help explanation', 'default' => 'and we\'ll help identify the correct running rigging specification.', 'type' => 'textarea'],
            'packs_overview_heading' => ['label' => 'Overview · heading', 'default' => 'Yacht-Specific Running Rigging Packages', 'type' => 'text'],
            'packs_overview_body' => ['label' => 'Overview · text (use {count} for live yacht count)', 'default' => 'Our database currently contains {count} yacht-specific running rigging packages. Use the finder above for the quickest route, or browse every manufacturer and model below.', 'type' => 'textarea'],
            'packs_disclaimer' => ['label' => 'Overview · specification disclaimer', 'default' => 'Yacht specifications can vary through production changes and previous-owner modifications, so please check the measurements and fittings on your own yacht before ordering.', 'type' => 'textarea'],
            'packs_browse_heading' => ['label' => 'Directory · heading', 'default' => 'Browse Running Rigging Packs by Yacht Manufacturer', 'type' => 'text'],
            'packs_manufacturer_suffix' => ['label' => 'Directory · manufacturer heading suffix', 'default' => 'Running Rigging Packs', 'type' => 'text'],
            'packs_back' => ['label' => 'Directory · back to top', 'default' => 'Back to top', 'type' => 'text'],
            'packs_card_cta' => ['label' => 'Directory · package card link', 'default' => 'View Running Rigging Package', 'type' => 'text'],
            'packs_breadcrumb' => ['label' => 'Navigation breadcrumb', 'default' => 'Running Rigging Packs', 'type' => 'text'],
            'packs_seo_title' => ['label' => 'SEO · browser title', 'default' => 'Running Rigging Packs by Yacht | Martin Leaning', 'type' => 'text'],
            'packs_seo_description' => ['label' => 'SEO · search description', 'default' => 'Browse yacht-specific running rigging packages for halyards, sheets and control lines. Select your yacht manufacturer and model to build a replacement rope package.', 'type' => 'textarea'],
        ];
    }

    public static function read($shopId)
    {
        $definitions = self::definitions();
        $defaults = [];
        foreach ($definitions as $key => $item) {
            $defaults[$key] = $item['default'];
        }
        $stored = Configuration::get(self::CONF, null, null, (int) $shopId);
        if ($stored === false || $stored === '') {
            return $defaults;
        }
        $decoded = json_decode((string) $stored, true);
        if (!is_array($decoded)) {
            return $defaults;
        }
        foreach ($defaults as $key => $value) {
            if (isset($decoded[$key]) && is_string($decoded[$key])) {
                $defaults[$key] = $decoded[$key];
            }
        }
        return $defaults;
    }

    private static function h($str)
    {
        return htmlspecialchars((string) $str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function catRow($langId, $shopId)
    {
        return Db::getInstance()->getRow('SELECT name, description, additional_description, meta_title, meta_description, meta_keywords FROM `'
            . _DB_PREFIX_ . 'category_lang` WHERE id_category = 11 AND id_shop = '
            . (int) $shopId . ' AND id_lang = ' . (int) $langId);
    }

    private static function isSafeUrl($value)
    {
        if ($value === '' || preg_match('/[\x00-\x1f\x7f]/', $value)) {
            return false;
        }
        if ($value[0] === '/' || $value[0] === '#') {
            return !(strlen($value) > 1 && $value[0] === '/' && $value[1] === '/');
        }
        if (preg_match('~^https://~i', $value)) {
            return (bool) filter_var($value, FILTER_VALIDATE_URL);
        }
        return false;
    }

    public static function handleSubmit($module)
    {
        $output = '';
        $shopId = (int) Context::getContext()->shop->id;
        $langId = (int) Context::getContext()->language->id;
        $isCopy = Tools::isSubmit('submitMlmrPageCopyNav') || Tools::isSubmit('submitMlmrPageCopyPacks');
        $isCat = Tools::isSubmit('submitMlmrPageCopyCategory');
        if (!$isCopy && !$isCat) {
            return $output;
        }
        $receivedToken = (string) Tools::getValue('mlmr_rp_copy_token', '');
        $expectedToken = (string) Tools::getAdminTokenLite('AdminModules');
        if (!$expectedToken || !hash_equals($expectedToken, $receivedToken)) {
            return $module->displayError('Page content was not saved: invalid admin token.');
        }
        if ($isCat) {
            $row = self::catRow($langId, $shopId);
            if (!$row) {
                return $module->displayError('Category 11 language row not found. Nothing saved.');
            }
            $description = (string) Tools::getValue('mlmr_cat_description', '');
            $extra = (string) Tools::getValue('mlmr_cat_additional_description', '');
            $name = trim((string) Tools::getValue('mlmr_cat_name', ''));
            $metaTitle = trim((string) Tools::getValue('mlmr_cat_meta_title', ''));
            $metaDescription = trim((string) Tools::getValue('mlmr_cat_meta_description', ''));
            $metaKeywords = trim((string) Tools::getValue('mlmr_cat_meta_keywords', ''));
            $markers = [
                'mlmr-rigging-category-title',
                'mlmr-rigging-choice-hero__intro',
                'mlmr-rigging-choice-hero__routes',
                'mlmr-rigging-choice-hero__package',
                'mlmr_read_more_less',
                'mlmr-rigging-category-detail',
            ];
            $errors = [];
            foreach ($markers as $marker) {
                if (strpos($description, $marker) === false) {
                    $errors[] = 'Required layout marker is missing: ' . $marker;
                }
            }
            if (!Validate::isCleanHtml($description) || !Validate::isCleanHtml($extra)) {
                $errors[] = 'Page HTML contains potentially unsafe markup.';
            }
            if ($name === '' || Tools::strlen($name) > 128 || Tools::strlen($metaTitle) > 255 || Tools::strlen($metaDescription) > 512 || Tools::strlen($metaKeywords) > 255) {
                $errors[] = 'Invalid category name or SEO field length.';
            }
            if ($errors) {
                return $module->displayError('Nothing saved. ' . implode(' ', array_map(function ($item) { return self::h($item); }, $errors)));
            }
            // Retain native PrestaShop category_lang as the single authoritative category HTML source.
            $previous = json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!Configuration::updateValue('MLMR_RP_CAT11_PREVIOUS_R622', $previous, true, null, $shopId)) {
                return $module->displayError('Failed to backup previous category copy. Nothing saved.');
            }
            $db = Db::getInstance();
            $sql = 'UPDATE `' . _DB_PREFIX_ . 'category_lang` SET '
                . "name = '" . pSQL($name) . "', "
                . "description = '" . pSQL($description, true) . "', "
                . "additional_description = '" . pSQL($extra, true) . "', "
                . "meta_title = '" . pSQL($metaTitle) . "', "
                . "meta_description = '" . pSQL($metaDescription) . "', "
                . "meta_keywords = '" . pSQL($metaKeywords) . "' "
                . 'WHERE id_category = 11 AND id_shop = ' . $shopId . ' AND id_lang = ' . $langId . ' LIMIT 1';
            if (!$db->execute($sql)) {
                return $module->displayError('Database rejected category copy update. Previous copy was backed up.');
            }
            return $module->displayConfirmation('Running Rigging category text and SEO fields saved to PrestaShop category 11.');
        }
        $definitions = self::definitions();
        $copy = self::read($shopId);
        $which = Tools::isSubmit('submitMlmrPageCopyNav') ? 'nav_' : 'packs_';
        $errors = [];
        foreach ($definitions as $key => $definition) {
            if (strpos($key, $which) !== 0) {
                continue;
            }
            $value = trim((string) Tools::getValue('mlmr_rp_' . $key, $copy[$key]));
            if (Tools::strlen($value) > 5000 || $value === '') {
                $errors[] = $definition['label'] . ' must contain text (max 5,000 characters).';
            }
            if ($definition['type'] === 'url' && !self::isSafeUrl($value)) {
                $errors[] = $definition['label'] . ' must begin with /, #, or https://';
            }
            if ($key === 'packs_overview_body' && substr_count($value, '{count}') !== 1) {
                $errors[] = 'Overview text must include {count} exactly once to retain the live yacht count.';
            }
            $copy[$key] = $value;
        }
        if ($errors) {
            return $module->displayError('Nothing saved. ' . implode(' ', array_map(function ($item) { return self::h($item); }, $errors)));
        }
        $previous = Configuration::get(self::CONF, null, null, $shopId);
        if ($previous !== false && $previous !== '') {
            if (!Configuration::updateValue('MLMR_RP_COPY_PREVIOUS_R622', (string) $previous, true, null, $shopId)) {
                return $module->displayError('Cannot backup previous copy. Nothing saved.');
            }
        }
        $encoded = json_encode($copy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!$encoded || !Configuration::updateValue(self::CONF, $encoded, true, null, $shopId)) {
            return $module->displayError('Copy configuration could not be saved.');
        }
        return $module->displayConfirmation(($which === 'nav_' ? 'Running Rigging navigation' : 'Running Rigging Packs landing page') . ' content saved.');
    }

    public static function renderAdmin()
    {
        $ctx = Context::getContext();
        $shopId = (int) $ctx->shop->id;
        $langId = (int) $ctx->language->id;
        $row = self::catRow($langId, $shopId);
        $copy = self::read($shopId);
        $defs = self::definitions();
        $token = self::h(Tools::getAdminTokenLite('AdminModules'));
        $output = '<div class="panel" id="mlmr-page-copy-admin"><h2>Running Rigging — Page Content</h2>'
            . '<p>Manage editorial text for <strong>/11-running-rigging</strong> and <strong>/running-rigging-packs</strong>. '
            . 'Each section saves independently. Product names, sizes, prices and live yacht records remain automatic.</p>'
            . '<p><a href="#mlmr-copy-category">Category page</a> &nbsp; | &nbsp; <a href="#mlmr-copy-navigation">3 navigation cards</a> &nbsp; | &nbsp; <a href="#mlmr-copy-landing">Yacht packages landing page</a></p>';
        if ($row) {
            $output .= '<section id="mlmr-copy-category"><h3>1. Running Rigging — category 11</h3>'
                . '<p>Edit the existing PrestaShop category data directly; no duplicate override. '
                . '<strong>Important:</strong> The page content contains structural HTML for the three selection routes, description toggle and SEO article. '
                . 'Use the HTML/source view to preserve the existing classes and div structure. The Save action rejects removal of key markers.</p>'
                . '<form method="post"><input type="hidden" name="mlmr_rp_copy_token" value="' . $token . '">';
            foreach (['name'=>'Category name', 'meta_title'=>'SEO title', 'meta_description'=>'SEO description', 'meta_keywords'=>'SEO keywords'] as $key=>$label) {
                $output .= self::renderField('mlmr_cat_' . $key, $label, (string) ($row[$key] ?? ''), $key === 'meta_description' ? 'textarea' : 'text');
            }
            $output .= self::renderField('mlmr_cat_description', 'Full page content HTML — hero, route choices, guidance and article', (string) $row['description'], 'html');
            $output .= self::renderField('mlmr_cat_additional_description', 'Additional PrestaShop category description (if used)', (string) ($row['additional_description'] ?? ''), 'html');
            $output .= '<button class="btn btn-primary" name="submitMlmrPageCopyCategory" type="submit">Save category content</button></form></section><hr>';
        } else {
            $output .= '<p class="alert alert-danger">No category 11 row found for current language and shop; category editor is disabled.</p>';
        }
        $output .= self::renderTextPanel('mlmr-copy-navigation', '2. Running Rigging — category navigation and three cards', 'nav_', 'submitMlmrPageCopyNav', 'Save navigation text', $copy, $defs, $token);
        $output .= '<hr>' . self::renderTextPanel('mlmr-copy-landing', '3. Running Rigging Packs — landing page', 'packs_', 'submitMlmrPageCopyPacks', 'Save landing page text', $copy, $defs, $token);
        return $output . '</div>';
    }

    private static function renderTextPanel($id, $heading, $prefix, $submit, $submitLabel, $copy, $defs, $token)
    {
        $output = '<section id="' . self::h($id) . '"><h3>' . self::h($heading) . '</h3><form method="post">'
            . '<input type="hidden" name="mlmr_rp_copy_token" value="' . $token . '">';
        foreach ($defs as $key => $item) {
            if (strpos($key, $prefix) === 0) {
                $output .= self::renderField('mlmr_rp_' . $key, $item['label'], $copy[$key], $item['type']);
            }
        }
        $output .= '<button class="btn btn-primary" type="submit" name="' . self::h($submit) . '">' . self::h($submitLabel) . '</button></form></section>';
        return $output;
    }

    private static function renderField($name, $label, $value, $kind)
    {
        $id = 'mlmr_r622_' . $name;
        $output = '<div class="form-group"><label for="' . self::h($id) . '">' . self::h($label) . '</label>';
        if ($kind === 'textarea' || $kind === 'html') {
            // Intentionally a source-preserving textarea for complex PrestaShop CSS-marked HTML.
            $output .= '<textarea class="form-control" id="' . self::h($id) . '" name="' . self::h($name) . '" rows="' . ($kind === 'html' ? '19' : '3') . '" style="width:100%;font-family:' . ($kind === 'html' ? 'monospace' : 'inherit') . '">' . self::h($value) . '</textarea>';
        } else {
            $output .= '<input type="' . ($kind === 'url' ? 'text' : 'text') . '" class="form-control" id="' . self::h($id) . '" name="' . self::h($name) . '" value="' . self::h($value) . '">';
        }
        return $output . '</div>';
    }
}
