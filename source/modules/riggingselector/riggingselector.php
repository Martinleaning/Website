<?php
if (!defined('_PS_VERSION_')) { exit; }

class Riggingselector extends Module
{
  protected $frontAssetsRegistered = false;
  protected $cmsFilterRendered = false;
  protected $seoHookRegistrationAttempted = false;
  protected $jsonDataCache = array();

  public function __construct()
  {
    $this->name = 'riggingselector';
    $this->version = '1.6.15';
    $this->author = 'ML Rigging';
    $this->tab = 'front_office_features';
    $this->need_instance = 0;
    $this->ps_versions_compliancy = array('min' => '1.7.0.0', 'max' => _PS_VERSION_);
    parent::__construct();
    $this->displayName = $this->l('Rigging Selector');
    $this->description = $this->l('CMS-embed capable selector with estimates and deck hardware recommendations.');
  }

  public function install()
  {
    return parent::install()
      && $this->registerHook('header')
      && $this->registerHook('displayHeader')
      && $this->registerHook('displayFooter')
      && $this->registerHook('filterCmsContent')
      && $this->registerHook('displayHome');
  }

  /**
   * Backward-compatible header hooks. Existing installations may already be
   * transplanted to these hooks, so keep them as a safe fallback.
   */
  public function hookHeader($params)
  {
    // FTP deployments do not execute module upgrade scripts. Because header
    // is already registered on the live installation, use it to self-heal
    // the filterCmsContent registration once. No reinstall is required.
    $this->ensureSeoHookRegistered();
    $this->registerFrontAssetsIfNeeded();
  }

  public function hookDisplayHeader($params)
  {
    $this->ensureSeoHookRegistered();
    $this->registerFrontAssetsIfNeeded();
  }

  protected function ensureSeoHookRegistered()
  {
    if ($this->seoHookRegistrationAttempted) {
      return;
    }

    $this->seoHookRegistrationAttempted = true;

    try {
      if (!$this->isRegisteredInHook('filterCmsContent')) {
        $this->registerHook('filterCmsContent');
      }
    } catch (Exception $e) {
      // Safe fallback: displayFooter still provides server-rendered content
      // for this request if hook registration is unavailable.
    }
  }

  /**
   * Preferred PrestaShop hook for front-office assets.
   * Only loads the RiggingSelector bundle on pages that actually use it.
   */
  public function hookActionFrontControllerSetMedia($params)
  {
    $this->registerFrontAssetsIfNeeded();
  }

  protected function registerFrontAssetsIfNeeded()
  {
    if ($this->frontAssetsRegistered || !$this->pageUsesRiggingSelector()) {
      return;
    }

    $this->frontAssetsRegistered = true;

    $this->context->controller->registerStylesheet(
      'module-'.$this->name.'-css',
      'modules/'.$this->name.'/views/css/riggingselector.css',
      array(
        'media' => 'all',
        'priority' => 150,
        'version' => $this->version,
      )
    );

    // Load the full bundle once. The old boot loader is deliberately not
    // registered because it loaded this same file a second time.
    // Use the JS file modification time as the asset version so CDN/browser
    // caches receive a new URL automatically whenever the bundle changes.
    $fullJsPath = _PS_MODULE_DIR_.$this->name.'/views/js/riggingselector.full.info-box-v3.js';
    $fullJsVersion = is_file($fullJsPath)
      ? (string) filemtime($fullJsPath)
      : $this->version;

    $this->context->controller->registerJavascript(
      'module-'.$this->name.'-full-info-box-v2',
      'modules/'.$this->name.'/views/js/riggingselector.full.info-box-v3.js',
      array(
        'position' => 'bottom',
        'priority' => 150,
        'version' => $fullJsVersion,
      )
    );

  }

  protected function pageUsesRiggingSelector()
  {
    // The module's own front controller.
    if (Tools::getValue('fc') === 'module' && Tools::getValue('module') === $this->name) {
      return true;
    }

    $idCms = (int)Tools::getValue('id_cms');
    if ($idCms <= 0) {
      return false;
    }

    try {
      $idLang = (int)$this->context->language->id;
      $idShop = (int)$this->context->shop->id;
      $cms = new CMS($idCms, $idLang, $idShop);
      if (!Validate::isLoadedObject($cms)) {
        return false;
      }

      $content = (string)$cms->content;
      return strpos($content, 'riggingselector-placeholder') !== false
        || strpos($content, '[riggingselector]') !== false;
    } catch (Exception $e) {
      return false;
    }
  }

  /**
   * Server-render the selected yacht directly into the existing CMS
   * placeholder. This gives search engines and users meaningful yacht data in
   * the initial HTML and gives the browser real layout height before JS runs.
   */
  public function hookFilterCmsContent($params)
  {
    $cms = isset($params['object']) ? $params['object'] : null;
    if (!is_array($cms) || !isset($cms['content']) || !is_string($cms['content'])) {
      return $params;
    }

    $content = $cms['content'];

    if (strpos($content, '[riggingselector]') !== false) {
      $content = str_replace(
        '[riggingselector]',
        '<div class="riggingselector-placeholder"></div>',
        $content
      );
    }

    if (strpos($content, 'riggingselector-placeholder') === false) {
      $cms['content'] = $content;
      return array('object' => $cms);
    }

    // The master manufacturer/model selector remains fully dynamic. Only a
    // flat/static yacht page has a token after the placeholder class name.
    $token = $this->extractFlatPlaceholderToken($content);
    if ($token === null) {
      $cms['content'] = $content;
      return array('object' => $cms);
    }

    if (strpos($content, 'data-rs-server-rendered="1"') !== false) {
      $this->cmsFilterRendered = true;
      $cms['content'] = $content;
      return array('object' => $cms);
    }

    if ($token === 'page-name' || $token === 'page_name') {
      $slug = !empty($cms['link_rewrite'])
        ? (string)$cms['link_rewrite']
        : $this->getCurrentCmsSlugFromRequest();
    } else {
      $slug = $token;
    }

    $boat = $this->findGuideBoatForSlug($slug);
    if (!$boat) {
      $cms['content'] = $content;
      return array('object' => $cms);
    }

    $view = $this->buildServerBoatView($boat);
    if (!$view) {
      $cms['content'] = $content;
      return array('object' => $cms);
    }

    $boatJson = json_encode(
      $boat,
      JSON_UNESCAPED_UNICODE
      | JSON_UNESCAPED_SLASHES
      | JSON_HEX_TAG
      | JSON_HEX_AMP
      | JSON_HEX_APOS
      | JSON_HEX_QUOT
    );

    $support = $this->getServerSupportPayloads();
    
    /* MLMR_RUNNING_PACKAGE_INTERNAL_LINK_V4 */
    $view['package_url'] = '';
    
    if (
      !empty($view['running'])
      && !empty($view['manufacturer'])
      && !empty($view['model'])
    ) {
      $packageModule =
        Module::getInstanceByName(
          'mlmrriggingpackage'
        );
    
      if (
        $packageModule
        && is_callable(
          array(
            $packageModule,
            'getYachtDisplayPackage'
          )
        )
        && is_callable(
          array(
            $packageModule,
            'getYachtPackageUrl'
          )
        )
      ) {
        $packageDisplay =
          $packageModule->getYachtDisplayPackage(
            $view['manufacturer'],
            (!empty($boat['base_model']) ? $boat['base_model'] : $view['model'])
          );
    
        if (
          is_array($packageDisplay)
          && !empty($packageDisplay['lines'])
        ) {
          $view['package_url'] =
            $packageModule->getYachtPackageUrl(
              $view['manufacturer'],
              (!empty($boat['base_model']) ? $boat['base_model'] : $view['model'])
            );
        }
      }
    }

    $this->context->smarty->assign(array(
      'rs_seo' => $view,
      'rs_server_boat_json' => $boatJson,
      'rs_server_pricing_json' => $this->encodeJsonForInlineScript($support['pricing']),
      'rs_server_benchmarks_json' => $this->encodeJsonForInlineScript($support['benchmarks']),
      'rs_server_text_json' => $this->encodeJsonForInlineScript($support['text']),
      'rs_render_mode' => 'filterCmsContent',
    ));

    $serverHtml = $this->fetch(
      'module:'.$this->name.'/views/templates/front/seo_boat_summary.tpl'
    );

    if (!$serverHtml) {
      $cms['content'] = $content;
      return array('object' => $cms);
    }

    $cms['content'] = $this->injectServerHtmlIntoPlaceholder($content, $serverHtml);
    $this->cmsFilterRendered = true;

    return array('object' => $cms);
  }

  /**
   * First-request fallback for FTP-only deployments. header/displayHeader
   * self-register filterCmsContent, but PrestaShop will not execute that newly
   * registered hook until the following request. displayFooter is already
   * registered on the live module, so it supplies the same one-boat data on
   * that bootstrap request. Once the filter runs, this method returns nothing.
   */
  public function hookDisplayFooter($params)
  {
    // Suppress the legacy footer fallback only when filterCmsContent actually
    // rendered the yacht into the CMS placeholder during this request. Merely
    // being registered is not sufficient: themes/core variants may skip or
    // short-circuit the filter hook, in which case this remains a safe fallback.
    if ($this->cmsFilterRendered) {
      return '';
    }

    if (isset($this->context->smarty)) {
      $hookContent = $this->context->smarty->getTemplateVars('HOOK_CMS_CONTENT');
      if (is_string($hookContent) && strpos($hookContent, '[riggingselector]') !== false) {
        $hookContent = str_replace(
          '[riggingselector]',
          '<div class="riggingselector-placeholder"></div>',
          $hookContent
        );
        $this->context->smarty->assign('HOOK_CMS_CONTENT', $hookContent);
      }
    }

    $idCms = (int)Tools::getValue('id_cms');
    if ($idCms <= 0) {
      return '';
    }

    try {
      $idLang = (int)$this->context->language->id;
      $idShop = (int)$this->context->shop->id;
      $cms = new CMS($idCms, $idLang, $idShop);
      if (!Validate::isLoadedObject($cms)) {
        return '';
      }

      $content = (string)$cms->content;
      if (strpos($content, 'riggingselector-placeholder') === false) {
        return '';
      }

      $token = $this->extractFlatPlaceholderToken($content);
      if ($token === null) {
        return '';
      }

      if ($token === 'page-name' || $token === 'page_name') {
        $slug = !empty($cms->link_rewrite)
          ? (string)$cms->link_rewrite
          : $this->getCurrentCmsSlugFromRequest();
      } else {
        $slug = $token;
      }

      $boat = $this->findGuideBoatForSlug($slug);
      if (!$boat) {
        return '';
      }

      $view = $this->buildServerBoatView($boat);
      if (!$view) {
        return '';
      }

      $boatJson = json_encode(
        $boat,
        JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES
        | JSON_HEX_TAG
        | JSON_HEX_AMP
        | JSON_HEX_APOS
        | JSON_HEX_QUOT
      );

      $support = $this->getServerSupportPayloads();
      
      /* MLMR_RUNNING_PACKAGE_INTERNAL_LINK_V4 */
      $view['package_url'] = '';
      
      if (
        !empty($view['running'])
        && !empty($view['manufacturer'])
        && !empty($view['model'])
      ) {
        $packageModule =
          Module::getInstanceByName(
            'mlmrriggingpackage'
          );
      
        if (
          $packageModule
          && is_callable(
            array(
              $packageModule,
              'getYachtDisplayPackage'
            )
          )
          && is_callable(
            array(
              $packageModule,
              'getYachtPackageUrl'
            )
          )
        ) {
          $packageDisplay =
            $packageModule->getYachtDisplayPackage(
              $view['manufacturer'],
              (!empty($boat['base_model']) ? $boat['base_model'] : $view['model'])
            );
      
          if (
            is_array($packageDisplay)
            && !empty($packageDisplay['lines'])
          ) {
            $view['package_url'] =
              $packageModule->getYachtPackageUrl(
                $view['manufacturer'],
                (!empty($boat['base_model']) ? $boat['base_model'] : $view['model'])
              );
          }
        }
      }

      $this->context->smarty->assign(array(
        'rs_seo' => $view,
        'rs_server_boat_json' => $boatJson,
        'rs_server_pricing_json' => $this->encodeJsonForInlineScript($support['pricing']),
        'rs_server_benchmarks_json' => $this->encodeJsonForInlineScript($support['benchmarks']),
        'rs_server_text_json' => $this->encodeJsonForInlineScript($support['text']),
        'rs_render_mode' => 'displayFooter bootstrap',
      ));

      $serverHtml = $this->fetch(
        'module:'.$this->name.'/views/templates/front/seo_boat_summary.tpl'
      );

      return $serverHtml
        ? '<div id="rs-server-footer-host" data-rs-footer-seo="1">'.$serverHtml.'</div>'
        : '';
    } catch (Exception $e) {
      return '';
    }
  }

  protected function extractFlatPlaceholderToken($content)
  {
    if (preg_match(
      '~class=(["\'])[^"\']*riggingselector-placeholder\?([a-zA-Z0-9_.-]+)[^"\']*\1~i',
      $content,
      $m
    )) {
      return trim($m[2]);
    }

    return null;
  }

  protected function getCurrentCmsSlugFromRequest()
  {
    $path = '';
    if (isset($_SERVER['REQUEST_URI'])) {
      $path = (string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    $parts = array_values(array_filter(explode('/', trim($path, '/'))));
    $slug = count($parts) ? rawurldecode(end($parts)) : '';
    $slug = preg_replace('/\.(html?|php)$/i', '', $slug);
    $slug = preg_replace('/^\d+-/', '', $slug);

    return $slug;
  }

  protected function encodeJsonForInlineScript($data)
  {
    return json_encode(
      $data,
      JSON_UNESCAPED_UNICODE
      | JSON_UNESCAPED_SLASHES
      | JSON_HEX_TAG
      | JSON_HEX_AMP
      | JSON_HEX_APOS
      | JSON_HEX_QUOT
    );
  }

  protected function getServerSupportPayloads()
  {
    return array(
      'pricing' => $this->loadJsonArray('views/js/pricing.json'),
      'benchmarks' => $this->loadJsonArray('views/data/rigging-benchmarks.json'),
      'text' => $this->loadJsonArray('views/js/rs-text.json'),
    );
  }

  protected function loadJsonArray($relativePath)
  {
    if (array_key_exists($relativePath, $this->jsonDataCache)) {
      return $this->jsonDataCache[$relativePath];
    }

    $path = _PS_MODULE_DIR_.$this->name.'/'.$relativePath;
    if (!file_exists($path)) {
      $this->jsonDataCache[$relativePath] = array();
      return array();
    }

    $decoded = json_decode(Tools::file_get_contents($path), true);
    $this->jsonDataCache[$relativePath] = is_array($decoded) ? $decoded : array();

    return $this->jsonDataCache[$relativePath];
  }

  protected function normalizeBoatSlug($value)
  {
    $value = trim((string)$value);
    if ($value === '') {
      return '';
    }

    if (function_exists('iconv')) {
      $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
      if ($ascii !== false) {
        $value = $ascii;
      }
    }

    $value = strtolower($value);
    $value = preg_replace("/['’]s\b/u", 's', $value);
    $value = str_replace(array("'", '’'), '', $value);
    $value = str_replace('&', ' and ', $value);
    $value = str_replace('/', '-', $value);
    $value = str_replace(array('(', ')'), '', $value);
    $value = preg_replace('/[^a-z0-9]+/', '-', $value);
    $value = preg_replace('/-+/', '-', $value);

    return trim($value, '-');
  }

  protected function relaxedBoatSlug($slug)
  {
    $slug = $this->normalizeBoatSlug($slug);
    $slug = preg_replace('/(?:^|-)(?:yacht|yachts|class)(?=-|$)/', '', $slug);
    $slug = preg_replace('/-+/', '-', $slug);

    return trim($slug, '-');
  }

  protected function buildBoatAliases($boat)
  {
    if (empty($boat['manufacturer']) || empty($boat['model'])) {
      return array();
    }

    $m1 = $this->normalizeBoatSlug($boat['manufacturer']);
    $m2 = $this->normalizeBoatSlug($boat['model']);
    if ($m1 === '' || $m2 === '') {
      return array();
    }

    $manufacturerVariants = array($m1);
    $stripped = preg_replace('/-(?:uk|us|usa)$/', '', $m1);
    if ($stripped !== $m1) {
      $manufacturerVariants[] = $stripped;
    }
    $stripped2 = preg_replace('/-marine$/', '', $stripped);
    if ($stripped2 !== $stripped) {
      $manufacturerVariants[] = $stripped2;
    }
    $stripped3 = preg_replace('/-yachts?$/', '', $stripped2);
    if ($stripped3 !== $stripped2) {
      $manufacturerVariants[] = $stripped3;
    }
    if (strpos($m1, 'hunter') === 0) {
      $manufacturerVariants[] = 'hunter';
    }

    $modelVariants = array($m2);

    $modelParts = explode('-', $m2);
    $first = isset($modelParts[0]) ? $modelParts[0] : '';
    $manufacturerTokens = explode('-', $m1);
    if ($first !== '' && in_array($first, $manufacturerTokens, true) && count($modelParts) > 1) {
      $withoutDuplicate = implode('-', array_slice($modelParts, 1));
      if ($withoutDuplicate !== '') {
        $modelVariants[] = $withoutDuplicate;
      }
    }

    // Numeric decimal aliases: 36-25 => 3625; 39-0 => 390.
    if (preg_match('/^\d+(?:-\d+)+$/', $m2)) {
      $modelVariants[] = str_replace('-', '', $m2);
    }

    // Collapse consecutive numeric tokens after a textual model prefix.
    foreach (array_values(array_unique($modelVariants)) as $variant) {
      $parts = explode('-', $variant);
      $firstNumeric = null;
      $numericCount = 0;
      foreach ($parts as $i => $part) {
        if (ctype_digit($part)) {
          if ($firstNumeric === null) {
            $firstNumeric = $i;
          }
          ++$numericCount;
        }
      }
      if ($firstNumeric !== null && $numericCount >= 2) {
        $head = implode('-', array_slice($parts, 0, $firstNumeric));
        $digits = implode('', array_slice($parts, $firstNumeric));
        $modelVariants[] = ($head !== '' ? $head.'-' : '').$digits;
      }
    }

    $aliases = array();
    foreach (array_values(array_unique($manufacturerVariants)) as $manufacturer) {
      foreach (array_values(array_unique($modelVariants)) as $model) {
        if ($manufacturer !== '' && $model !== '') {
          $aliases[] = $manufacturer.'-'.$model;
        }
      }
    }

    return array_values(array_unique($aliases));
  }

  /** Expand a factory rig option for guide/estimate use, without duplicating the master yacht. */
  public function expandGuideRigVariant($boat, $variant)
  {
    $out = $boat;
    $out['base_model'] = $boat['model'];
    $out['model'] = $boat['model'].' – '.$variant['model_suffix'];
    $out['display_name'] = $boat['manufacturer'].' '.$out['model'];
    $out['selected_rig_variant'] = $variant['id'];
    $out['guide_slug'] = $variant['guide_slug'];
    $out['rig_variants'] = array($variant);
    $out['rig_variant_cost_text'] = $variant['cost_text'];
    $out['rig_variant_confirmation'] = $variant['confirmation'];
    $out['short_description'] = $variant['description'];
    $out['no_of_spreaders'] = (int)$variant['spreader_sets'];
    $out['mast']['no_of_spreaders'] = (int)$variant['spreader_sets'];
    $out['forestay_type'] = $variant['material'];
    foreach ($variant['standing_rigging'] as $stay) {
      if ($stay['stay'] === 'Forestay' && isset($stay['diameter_mm'])) $out['forestay_diameter_mm'] = $stay['diameter_mm'];
    }
    $out['furler'] = $variant['furler_guidance'];
    $out['furlers']['furler_label'] = $variant['furler_guidance'];
    // R16.2B: explicit variant overrides, including null, never applied to the master package.
    foreach (array('rig', 'year_start', 'year_end', 'displacement_kg', 'displacement_t', 'loa_m', 'beam_m', 'I_m', 'J_m', 'P_m', 'E_m', 'estimated_P_m', 'estimated_E_m', 'mainsail_area_est_m2', 'mainsail_area_brochure_m2', 'mast_height_m', 'mast', 'deck_or_keel_stepped', 'no_of_spreaders', 'boom', 'reefing_type', 'no_of_reef_lines', 'forestay_diameter_mm', 'forestay_length_m', 'forestay_type', 'standing_rigging_type', 'standing_rigging', 'standing_stay_counts', 'mast_section_suggested', 'boom_section_suggested', 'mast_section_adjusted', 'boom_section_adjusted', 'furler_recommendation', 'furler_compatibility', 'furlers', 'rod_kicker_model', 'rod_kicker_url', 'rod_kicker_gas_url', 'winches', 'running_rigging', 'running_rigging_measurement_note', 'rig_dimensions_reference_m', 'rig_dimensions_source', 'data_quality') as $field) {
      if (isset($variant['guide_overrides']) && array_key_exists($field, $variant['guide_overrides'])) $out[$field] = $variant['guide_overrides'][$field];
    }
    return $out;
  }

  /** Exact CMS guide slug mapping; leave the legacy yacht/package resolver intact. */
  public function findGuideBoatForSlug($slug)
  {
    static $map = null;
    if ($map === null) {
      $map = array();
      foreach ($this->loadJsonArray('views/data/boats.json') as $boat) {
        if (empty($boat['rig_variants'])) continue;
        foreach ($boat['rig_variants'] as $variant) {
          if (empty($variant['guide_slug']) || empty($variant['model_suffix'])) continue;
          $key = $this->normalizeBoatSlug($variant['guide_slug']);
          if (isset($map[$key])) throw new LogicException('Duplicate rig variant guide slug');
          $map[$key] = $this->expandGuideRigVariant($boat, $variant);
        }
      }
    }
    $key = $this->normalizeBoatSlug(preg_replace('/^\d+-/', '', (string)$slug));
    return isset($map[$key]) ? $map[$key] : $this->findBoatForSlug($slug);
  }

  public function findBoatForSlug($slug)
  {
    $pageKey = $this->normalizeBoatSlug(preg_replace('/^\d+-/', '', (string)$slug));
    if ($pageKey === '') {
      return null;
    }

    /*
     * MLMR_HOME_RESOLVER_CACHE_V1
     *
     * findBoatForSlug() is called hundreds of times while building the
     * homepage yacht-guide selector.
     *
     * boats.json and the expensive alias maps are immutable during one
     * PHP request, so build them once and reuse them for subsequent
     * lookups in the same request.
     *
     * Legacy/compatibility fallbacks below remain unchanged.
     */
    static $mlmrBoatsCache = null;
    static $mlmrExactCache = null;
    static $mlmrRelaxedCache = null;

    if ($mlmrBoatsCache === null) {
      $mlmrBoatsCache = $this->loadJsonArray(
        'views/data/boats.json'
      );

      if (!is_array($mlmrBoatsCache)) {
        $mlmrBoatsCache = array();
      }
    }

    $boats = $mlmrBoatsCache;

    if (!$boats) {
      return null;
    }

    // MLMR_LEGACY_BOAT_SLUG_MAP_20260908
    // Exact compatibility mappings for historical CMS slugs that do not
    // correspond cleanly to the current manufacturer/model JSON keys.
    //
    // Keep this deliberately explicit. Do not replace it with prefix/fuzzy
    // matching: rendering the wrong yacht server-side would be worse for SEO
    // than returning no server-rendered yacht at all.
    $legacyPageMap = array(
      'oyster-390' => array('manufacturer' => 'Oyster', 'model' => '39'),
      'oyster-450' => array('manufacturer' => 'Oyster', 'model' => '45'),
      'malo-40' => array('manufacturer' => 'Malö', 'model' => '40'),
      'trintella-trintella-38' => array('manufacturer' => 'Trintella', 'model' => '38'),
      'trintella-trintella-42' => array('manufacturer' => 'Trintella', 'model' => '42'),
      'trintella-trintella-44' => array('manufacturer' => 'Trintella', 'model' => '44'),
      'trintella-trintella-47' => array('manufacturer' => 'Trintella', 'model' => '47'),
      'amel-amel-54' => array('manufacturer' => 'Amel', 'model' => '54'),
      'amel-amel-55' => array('manufacturer' => 'Amel', 'model' => '55'),
      'amel-amel-60' => array('manufacturer' => 'Amel', 'model' => '60'),
    );

    if (isset($legacyPageMap[$pageKey])) {
      $wanted = $legacyPageMap[$pageKey];

      foreach ($boats as $legacyBoat) {
        if (!is_array($legacyBoat)) {
          continue;
        }

        $legacyManufacturer = isset($legacyBoat['manufacturer'])
          ? trim((string)$legacyBoat['manufacturer'])
          : '';
        $legacyModel = isset($legacyBoat['model'])
          ? trim((string)$legacyBoat['model'])
          : '';

        if (
          $legacyManufacturer === $wanted['manufacturer']
          && $legacyModel === $wanted['model']
        ) {
          return $legacyBoat;
        }
      }
    }

    if (
      $mlmrExactCache === null
      || $mlmrRelaxedCache === null
    ) {
      $mlmrExactCache = array();
      $mlmrRelaxedCache = array();

      foreach ($boats as $boat) {
        if (!is_array($boat)) {
          continue;
        }

        foreach ($this->buildBoatAliases($boat) as $alias) {
          $mlmrExactCache[$alias] = $boat;

          $mlmrRelaxedCache[
            $this->relaxedBoatSlug($alias)
          ] = $boat;
        }
      }
    }

    $exact = $mlmrExactCache;
    $relaxed = $mlmrRelaxedCache;

    if (isset($exact[$pageKey])) {
      return $exact[$pageKey];
    }

    $relaxedKey = $this->relaxedBoatSlug($pageKey);
    if ($relaxedKey !== '' && isset($relaxed[$relaxedKey])) {
      return $relaxed[$relaxedKey];
    }

    /* MLMR RESOLVER COMPAT FALLBACK 2026-09-08
     *
     * Covers legacy CMS slugs that differ from the canonical JSON name:
     * - Unicode manufacturer -> ASCII URL form (Malö -> malo)
     * - decimal models collapsed in URL (33.83 -> 3383)
     * - legacy duplicated final manufacturer token
     *   (cornish-crabber-crabber-22)
     * - compact Roman-mark suffix (Mk II -> MkII)
     *
     * IMPORTANT: this is deliberately conservative. A result is returned
     * only when exactly ONE distinct manufacturer/model resolves to the
     * compatibility key.
     */
    $compatNormalize = function ($value) {
      $value = (string)$value;

      // Transliterate common Unicode yacht/manufacturer characters before
      // the existing slug normaliser. iconv may be unavailable on some hosts,
      // so retain explicit fallbacks for the names currently in the database.
      if (function_exists('iconv')) {
        $ascii = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
        if ($ascii !== false && $ascii !== '') {
          $value = $ascii;
        }
      }

      $value = strtr($value, array(
        'ö' => 'o', 'Ö' => 'O',
        'ø' => 'o', 'Ø' => 'O',
        'å' => 'a', 'Å' => 'A',
        'ä' => 'a', 'Ä' => 'A',
        'é' => 'e', 'É' => 'E',
        'è' => 'e', 'È' => 'E',
        'á' => 'a', 'Á' => 'A',
        'ñ' => 'n', 'Ñ' => 'N',
      ));

      $value = $this->normalizeBoatSlug($value);

      // Normalise Roman/compact Mark II spellings to one safe comparison key.
      $value = str_replace(
        array('mark-ii', 'markii', 'mk-ii', 'mkii'),
        'mk2',
        $value
      );

      // Collapse a trailing decimal-style numeric model:
      // oyster-33-83 -> oyster-3383
      // jeanneau-sun-odyssey-40-3 -> jeanneau-sun-odyssey-403
      if (preg_match('/^(.*?)-(\d+(?:-\d+)+)$/', $value, $m)) {
        $value = $m[1].'-'.str_replace('-', '', $m[2]);
      }

      return trim(preg_replace('/-+/', '-', $value), '-');
    };

    $compatPageKey = $compatNormalize($pageKey);
    $compatMatches = array();

    if ($compatPageKey !== '') {
      foreach ($boats as $compatBoat) {
        if (!is_array($compatBoat)
          || empty($compatBoat['manufacturer'])
          || empty($compatBoat['model'])) {
          continue;
        }

        $manufacturer = $compatNormalize($compatBoat['manufacturer']);
        $model = $compatNormalize($compatBoat['model']);

        if ($manufacturer === '' || $model === '') {
          continue;
        }

        $manufacturerVariants = array($manufacturer);

        // Keep this aligned with the existing conservative manufacturer
        // aliases without broad prefix matching.
        $trimmedManufacturer = preg_replace('/-(?:uk|us|usa)$/', '', $manufacturer);
        if ($trimmedManufacturer !== '' && $trimmedManufacturer !== $manufacturer) {
          $manufacturerVariants[] = $trimmedManufacturer;
        }

        $trimmedMarine = preg_replace('/-marine$/', '', $trimmedManufacturer);
        if ($trimmedMarine !== '' && $trimmedMarine !== $trimmedManufacturer) {
          $manufacturerVariants[] = $trimmedMarine;
        }

        $trimmedYachts = preg_replace('/-yachts?$/', '', $trimmedMarine);
        if ($trimmedYachts !== '' && $trimmedYachts !== $trimmedMarine) {
          $manufacturerVariants[] = $trimmedYachts;
        }

        if (strpos($manufacturer, 'hunter') === 0) {
          $manufacturerVariants[] = 'hunter';
        }

        $manufacturerVariants = array_values(array_unique($manufacturerVariants));

        foreach ($manufacturerVariants as $compatManufacturer) {
          if ($compatManufacturer === '') {
            continue;
          }

          $candidateModels = array($model);

          // If JSON model repeats the full manufacturer, also try without it.
          if (strpos($model, $compatManufacturer.'-') === 0) {
            $candidateModels[] = substr($model, strlen($compatManufacturer) + 1);
          }

          $manufacturerParts = explode('-', $compatManufacturer);
          $lastManufacturerToken = end($manufacturerParts);

          // If JSON model begins with the final manufacturer token
          // (e.g. manufacturer "cornish-crabber", model "crabber-24"),
          // also index the stripped version.
          if ($lastManufacturerToken
            && strpos($model, $lastManufacturerToken.'-') === 0) {
            $candidateModels[] = substr($model, strlen($lastManufacturerToken) + 1);
          }

          $candidateModels = array_values(array_unique(array_filter($candidateModels)));

          foreach ($candidateModels as $compatModel) {
            $keys = array(
              $compatManufacturer.'-'.$compatModel
            );

            // Legacy CMS pages for numeric Cornish Crabber models contain the
            // final manufacturer token twice:
            // cornish-crabber-crabber-22
            if ($lastManufacturerToken
              && preg_match('/^\d/', $compatModel)) {
              $keys[] = $compatManufacturer.'-'.$lastManufacturerToken.'-'.$compatModel;
            }

            foreach (array_unique($keys) as $compatKeyRaw) {
              $compatKey = $compatNormalize($compatKeyRaw);
              if ($compatKey !== $compatPageKey) {
                continue;
              }

              $identity = strtolower(
                trim((string)$compatBoat['manufacturer'])
                .'|'
                .trim((string)$compatBoat['model'])
              );

              $compatMatches[$identity] = $compatBoat;
            }
          }
        }
      }
    }

    if (count($compatMatches) === 1) {
      $compatValues = array_values($compatMatches);
      return $compatValues[0];
    }

    /* MLMR EXPLICIT LEGACY RESOLVER ALIASES 2026-09-08
     *
     * Exact compatibility aliases for legacy CMS slugs that remain
     * unresolved after the generic conservative matcher.
     *
     * No fuzzy / prefix matching is used here.
     */
    $legacyAliasMap = array(
      'oyster-3383' => array('manufacturer' => 'Oyster', 'model' => '33.83'),
      'oyster-3625' => array('manufacturer' => 'Oyster', 'model' => '36.25'),

      // Legacy CMS slugs retained for SEO/backward compatibility.
      'bavaria-32-performance' => array('manufacturer' => 'Bavaria', 'model' => '32 (2002–2005)'),
      'beneteau-oceanis-481' => array('manufacturer' => 'Beneteau', 'model' => 'Oceanis 48'),
      'hunter-legend-295' => array('manufacturer' => 'Hunter Marine (US)', 'model' => 'Hunter 29.5'),
      'hunter-legend-35' => array('manufacturer' => 'Hunter Marine (US)', 'model' => 'Hunter 35 Legend'),
      'cornish-crabber-24-mk-i' => array('manufacturer' => 'Cornish Crabber', 'model' => '24 Mk1'),
      'trintella-51' => array('manufacturer' => 'Trintella', 'model' => '51A'),

      'malo-32' => array('manufacturer' => 'Malö', 'model' => '32'),
      'malo-36' => array('manufacturer' => 'Malö', 'model' => '36'),
      'malo-37' => array('manufacturer' => 'Malö', 'model' => '37'),
      'malo-39' => array('manufacturer' => 'Malö', 'model' => '39'),
      'malo-41' => array('manufacturer' => 'Malö', 'model' => '41'),
      'malo-42' => array('manufacturer' => 'Malö', 'model' => '42'),
      'malo-43' => array('manufacturer' => 'Malö', 'model' => '43'),
      'malo-45' => array('manufacturer' => 'Malö', 'model' => '45'),
    );

    // Use both the raw page key and normalised page key because the resolver
    // may reach this method from slightly different CMS URL/title forms.
    $legacyPageKeys = array_values(array_unique(array_filter(array(
      trim(strtolower((string)$pageKey)),
      $this->normalizeBoatSlug($pageKey),
    ))));

    foreach ($legacyPageKeys as $legacyPageKey) {
      if (!isset($legacyAliasMap[$legacyPageKey])) {
        continue;
      }

      $wanted = $legacyAliasMap[$legacyPageKey];
      $aliasMatches = array();

      foreach ($boats as $aliasBoat) {
        if (!is_array($aliasBoat)) {
          continue;
        }

        $boatManufacturer = isset($aliasBoat['manufacturer'])
          ? trim((string)$aliasBoat['manufacturer'])
          : '';

        $boatModel = isset($aliasBoat['model'])
          ? trim((string)$aliasBoat['model'])
          : '';

        if ($boatManufacturer === $wanted['manufacturer']
          && $boatModel === $wanted['model']) {
          $identity = strtolower($boatManufacturer.'|'.$boatModel);
          $aliasMatches[$identity] = $aliasBoat;
        }
      }

      if (count($aliasMatches) === 1) {
        $aliasValues = array_values($aliasMatches);
        return $aliasValues[0];
      }
    }

    /* MLMR FINAL OYSTER DECIMAL ALIASES 2026-09-08
     *
     * Exact-only fallback for the two historical Oyster decimal model slugs.
     * Depending on the calling path, the resolver may supply the full page
     * key or only the model token, so both are allowed explicitly.
     */
    $oysterDecimalAliases = array(
      'oyster-3383' => array('33.83', '3383'),
      '3383'        => array('33.83', '3383'),
      'oyster-33-83'=> array('33.83', '3383'),
      '33-83'       => array('33.83', '3383'),
      '33.83'       => array('33.83', '3383'),

      'oyster-3625' => array('36.25', '3625'),
      '3625'        => array('36.25', '3625'),
      'oyster-36-25'=> array('36.25', '3625'),
      '36-25'       => array('36.25', '3625'),
      '36.25'       => array('36.25', '3625'),
    );

    $oysterKeyCandidates = array_values(array_unique(array_filter(array(
      strtolower(trim((string)$pageKey)),
      strtolower(trim($this->normalizeBoatSlug($pageKey))),
    ))));

    foreach ($oysterKeyCandidates as $oysterKey) {
      if (!isset($oysterDecimalAliases[$oysterKey])) {
        continue;
      }

      $wantedModels = $oysterDecimalAliases[$oysterKey];
      $oysterMatches = array();

      foreach ($boats as $oysterBoat) {
        if (!is_array($oysterBoat)) {
          continue;
        }

        $mfr = isset($oysterBoat['manufacturer'])
          ? trim((string)$oysterBoat['manufacturer'])
          : '';

        $mdl = isset($oysterBoat['model'])
          ? trim((string)$oysterBoat['model'])
          : '';

        if ($mfr === 'Oyster' && in_array($mdl, $wantedModels, true)) {
          $oysterMatches[strtolower($mfr.'|'.$mdl)] = $oysterBoat;
        }
      }

      if (count($oysterMatches) === 1) {
        $vals = array_values($oysterMatches);
        return $vals[0];
      }
    }
    // Conservative safe failure. Do not prefix-match here because a wrong
    // server-rendered yacht is worse for SEO than no server render at all.
    return null;
  }

  protected function decodeBoatCountry($country)
  {
    $map = array(
      'FR' => 'France',
      'GB' => 'United Kingdom',
      'UK' => 'United Kingdom',
      'DE' => 'Germany',
      'CH' => 'Switzerland',
      'IT' => 'Italy',
      'SE' => 'Sweden',
      'NO' => 'Norway',
      'FI' => 'Finland',
      'ES' => 'Spain',
      'PT' => 'Portugal',
      'NL' => 'Netherlands',
      'BE' => 'Belgium',
      'DK' => 'Denmark',
      'IE' => 'Ireland',
      'US' => 'United States',
      'CA' => 'Canada',
      'AU' => 'Australia',
      'NZ' => 'New Zealand',
    );

    $key = strtoupper(trim((string)$country));

    return isset($map[$key]) ? $map[$key] : trim((string)$country);
  }

  protected function boatNumeric($value)
  {
    if ($value === null || $value === '') {
      return null;
    }
    if (is_numeric($value)) {
      return (float)$value;
    }

    if (preg_match('/-?\d+(?:\.\d+)?/', str_replace(',', '', (string)$value), $m)) {
      return (float)$m[0];
    }

    return null;
  }

  protected function estimateMastLength($boat)
  {
    $loa = $this->boatNumeric(isset($boat['loa_m']) ? $boat['loa_m'] : null);
    if (!$loa) {
      return null;
    }

    $rig = strtolower(isset($boat['rig']) ? (string)$boat['rig'] : '');
    $coefficient = strpos($rig, 'fraction') !== false ? 1.35 : 1.40;

    return $loa * $coefficient;
  }

  protected function estimateForestayLength($boat)
  {
    if (isset($boat['forestay_length_mm'])) {
      $mm = $this->boatNumeric($boat['forestay_length_mm']);
      if ($mm) {
        return $mm / 1000;
      }
    }

    if (isset($boat['forestay_length_m'])) {
      $m = $this->boatNumeric($boat['forestay_length_m']);
      if ($m) {
        return $m;
      }
    }

    $mast = $this->estimateMastLength($boat);

    return $mast ? $mast * 0.95 : null;
  }

  protected function getBoatWireDiameter($boat)
  {
    foreach (array('forestay_diameter_mm', 'forestay_wire_mm', 'wire_diameter_mm') as $key) {
      if (isset($boat[$key])) {
        $value = $this->boatNumeric($boat[$key]);
        if ($value) {
          return (int)round($value);
        }
      }
    }

    $loa = $this->boatNumeric(isset($boat['loa_m']) ? $boat['loa_m'] : null);
    if (!$loa) {
      $loa = 10;
    }

    if ($loa <= 7.5) return 4;
    if ($loa <= 8.5) return 5;
    if ($loa <= 10) return 6;
    if ($loa <= 11.5) return 7;
    if ($loa <= 13) return 8;
    if ($loa <= 16.5) return 10;
    if ($loa <= 18.5) return 12;

    return 14;
  }

  protected function nearestPrice($table, $diameter)
  {
    if (!is_array($table) || !$table) {
      return 0.0;
    }

    $target = (float)$diameter;
    $bestValue = null;
    $bestKey = null;
    $bestGap = null;

    foreach ($table as $key => $value) {
      if (!is_numeric($key) || !is_numeric($value)) {
        continue;
      }
      $numericKey = (float)$key;
      $gap = abs($target - $numericKey);
      if (
        $bestGap === null
        || $gap < $bestGap
        || ($gap == $bestGap && $numericKey > $bestKey)
      ) {
        $bestGap = $gap;
        $bestKey = $numericKey;
        $bestValue = (float)$value;
      }
    }

    return $bestValue === null ? 0.0 : $bestValue;
  }

  protected function getStandingRiggingBenchmark($boat)
  {
    $benchmarks = $this->loadJsonArray('views/data/rigging-benchmarks.json');
    if (!$benchmarks) {
      return null;
    }

    $wantManufacturer = strtolower(trim(isset($boat['manufacturer']) ? $boat['manufacturer'] : ''));
    $wantModel = strtolower(trim(isset($boat['model']) ? $boat['model'] : ''));

    foreach ($benchmarks as $benchmark) {
      if (!is_array($benchmark)) {
        continue;
      }

      $manufacturer = strtolower(trim(isset($benchmark['manufacturer']) ? $benchmark['manufacturer'] : ''));
      $model = strtolower(trim(isset($benchmark['model']) ? $benchmark['model'] : ''));

      if ($manufacturer === $wantManufacturer && $model === $wantModel) {
        $value = isset($benchmark['standing_rigging_cost_ex_vat'])
          ? $this->boatNumeric($benchmark['standing_rigging_cost_ex_vat'])
          : null;
        return $value;
      }
    }

    return null;
  }

  /** R16.2A: rod policy precedes every historical or calculated wire price. */
  protected function boatHasRodStandingRigging($boat)
  {
    $hasRod = function ($value) {
      return is_string($value) && preg_match('/\brod\b/i', $value) === 1;
    };
    if (!empty($boat['rig_variants']) && is_array($boat['rig_variants'])) {
      if (empty($boat['selected_rig_variant'])) return false;
      foreach ($boat['rig_variants'] as $variant) {
        if (($variant['id'] ?? '') !== $boat['selected_rig_variant']) continue;
        if ($hasRod($variant['material'] ?? null)) return true;
        foreach (($variant['standing_rigging'] ?? array()) as $stay) {
          if (is_array($stay) && ($hasRod($stay['material'] ?? null) || $hasRod($stay['type'] ?? null) || !empty($stay['rod_size']))) return true;
        }
        return false;
      }
    }
    foreach (array('standing_rigging_type','standing_rigging_material','forestay_type') as $field) {
      if ($hasRod($boat[$field] ?? null)) return true;
    }
    if (!empty($boat['rod_rigging_reference']) && is_array($boat['rod_rigging_reference'])) return true;
    foreach (array('standing_rigging','standing_rigging_reference') as $field) {
      if (empty($boat[$field]) || !is_array($boat[$field])) continue;
      $section = $boat[$field];
      foreach (array('material','type','forestay_and_shrouds','forestay','backstay','shrouds') as $key) {
        if ($hasRod($section[$key] ?? null)) return true;
      }
      foreach ($section as $stay) {
        if (is_array($stay) && ($hasRod($stay['material'] ?? null) || $hasRod($stay['type'] ?? null) || !empty($stay['rod_size']))) return true;
      }
    }
    return false;
  }

  protected function calculateStandingRiggingCost($boat)
  {
    if ($this->boatHasRodStandingRigging($boat)) {
      return array('text' => 'Request Quote', 'source' => 'rod');
    }
    if (($boat['rig_variants'][0]['price_status'] ?? '') === 'material_confirmation_pending' && !empty($boat['selected_rig_variant'])) {
      return array('text' => 'Confirm fitted rig material before estimating', 'source' => 'material_confirmation_pending');
    }
    // Multi-configuration records must not enter the single-wire estimator or benchmark lookup.
    if (!empty($boat['rig_variants']) && is_array($boat['rig_variants'])) {
      return array('text' => !empty($boat['rig_variant_cost_text']) ? (string)$boat['rig_variant_cost_text'] : 'Quote required – confirm rig configuration', 'source' => !empty($boat['selected_rig_variant']) && count($boat['rig_variants']) === 1 && isset($boat['rig_variants'][0]['price_status']) && $boat['rig_variants'][0]['price_status'] === 'indicative_range' ? 'variant_indicative_range' : 'variant_quote_required');
    }
    if (!empty($boat['standing_budget']['cost_text'])) {
      return array('text' => (string)$boat['standing_budget']['cost_text'], 'source' => 'material_budget');
    }
    $pricing = $this->loadJsonArray('views/js/pricing.json');
    $vat = isset($pricing['VAT']) && is_numeric($pricing['VAT']) ? (float)$pricing['VAT'] : 0.20;
    $labour = isset($pricing['LABOUR']) && is_numeric($pricing['LABOUR']) ? (float)$pricing['LABOUR'] : 80.0;

    $benchmark = $this->getStandingRiggingBenchmark($boat);
    if ($benchmark !== null) {
      return array(
        'text' => '£'.number_format($benchmark * (1 + $vat), 0).' – £'.number_format($benchmark * 1.10 * (1 + $vat), 0).' inc VAT',
        'source' => 'benchmark',
      );
    }

    $mast = $this->estimateMastLength($boat);
    $forestay = $this->estimateForestayLength($boat);
    if (!$mast || !$forestay) {
      return null;
    }

    $lengths = array(
      'forestay' => $forestay,
      'backstay' => $forestay,
      'upper' => 0.90 * $mast,
      'lower' => 0.80 * $mast,
    );

    $upperDiameter = $this->getBoatWireDiameter($boat);
    $lowerDiameter = max(4, $upperDiameter - 1);

    foreach (array('WIRE','SWAGE','RIGSCREW','EYE','TTERM','FORK','STBALL') as $required) {
      if (empty($pricing[$required]) || !is_array($pricing[$required])) {
        return null;
      }
    }

    $perStay = function ($diameter, $length, $maxCase) use ($pricing) {
      return
        $length * $this->nearestPrice($pricing['WIRE'], $diameter)
        + 2 * $this->nearestPrice($pricing['SWAGE'], $diameter)
        + $this->nearestPrice($pricing['RIGSCREW'], $diameter)
        + ($maxCase
          ? $this->nearestPrice($pricing['STBALL'], $diameter)
          : $this->nearestPrice($pricing['TTERM'], $diameter))
        + ($maxCase
          ? $this->nearestPrice($pricing['FORK'], $diameter)
          : $this->nearestPrice($pricing['EYE'], $diameter));
    };

    // Match the current client-side calculation so the server fallback and
    // interactive view show the same indicative range.
    $min =
      $perStay($upperDiameter, $lengths['forestay'], false)
      + $perStay($upperDiameter, $lengths['backstay'], false)
      + 2 * $perStay($upperDiameter, $lengths['upper'], false)
      + 2 * $perStay($lowerDiameter, $lengths['lower'], false);

    $max =
      $perStay($upperDiameter, $lengths['forestay'], true)
      + $perStay($upperDiameter, $lengths['backstay'], true)
      + 2 * $perStay($upperDiameter, $lengths['upper'], true)
      + 2 * $perStay($lowerDiameter, $lengths['lower'], true);

    $max *= 1.10;

    $loa = $this->boatNumeric(isset($boat['loa_m']) ? $boat['loa_m'] : null);
    $hours = ($loa !== null && $loa <= 11.5) ? 2 : 4;
    $labourEx = $hours * $labour;

    $incMin = ($min + $labourEx) * (1 + $vat);
    $incMax = ($max + $labourEx) * (1 + $vat);

    return array(
      'text' => '£'.number_format($incMin, 0).' – £'.number_format($incMax, 0).' inc VAT',
      'source' => 'calculated',
    );
  }

  protected function buildServerBoatView($boat)
  {
    if (empty($boat['manufacturer']) || empty($boat['model'])) {
      return null;
    }

    $manufacturer = trim((string)$boat['manufacturer']);
    $model = trim((string)$boat['model']);
    $title = trim(isset($boat['display_name']) && $boat['display_name']
      ? (string)$boat['display_name']
      : $manufacturer.' '.$model);

    $displacement = null;
    if (isset($boat['displacement_kg']) && $this->boatNumeric($boat['displacement_kg']) !== null) {
      $displacement = number_format($this->boatNumeric($boat['displacement_kg']), 0).' kg';
    } elseif (isset($boat['displacement_t']) && $this->boatNumeric($boat['displacement_t']) !== null) {
      $displacement = number_format($this->boatNumeric($boat['displacement_t']), 1).' t';
    }

    $production = '';
    $country = $this->decodeBoatCountry(isset($boat['country']) ? $boat['country'] : '');
    $yearStart = isset($boat['year_start']) ? trim((string)$boat['year_start']) : '';
    $yearEnd = isset($boat['year_end']) ? trim((string)$boat['year_end']) : '';
    if ($country !== '') {
      $production .= $country;
    }
    if ($yearStart !== '' || $yearEnd !== '') {
      $range = $yearStart;
      if ($yearEnd !== '') {
        $range .= ($range !== '' ? '–' : '').$yearEnd;
      } elseif (!empty($boat['production_end_unverified'])) {
        $range .= ' (production end unverified)';
      }
      if ($range !== '') {
        $production .= ($production !== '' ? ', ' : '').$range;
      }
    }

    $wireDiameter = $this->getBoatWireDiameter($boat);
    $riggingType = '1x19 stainless steel wire';
    if (!empty($boat['standing_budget']['material_label'])) {
      $riggingType = (string)$boat['standing_budget']['material_label'];
      $wireDiameter = null;
    }
    if ($this->boatHasRodStandingRigging($boat)) {
      $riggingType = !empty($boat['standing_rigging_type']) ? (string)$boat['standing_rigging_type'] : 'Rod rigging (all or part of stay set)';
      $wireDiameter = null; // Never present guessed wire sizes as rod dimensions.
    }

    $mastSection = '';
    if (!empty($boat['mast_section_suggested']) && is_array($boat['mast_section_suggested'])) {
      $mastSection = isset($boat['mast_section_suggested']['section'])
        ? (string)$boat['mast_section_suggested']['section']
        : '';
    }

    $boomSection = '';
    if (!empty($boat['boom_section_suggested']) && is_array($boat['boom_section_suggested'])) {
      $boomSection = isset($boat['boom_section_suggested']['section'])
        ? (string)$boat['boom_section_suggested']['section']
        : '';
    }

    $mastHeight = null;
    if (!empty($boat['mast']) && is_array($boat['mast']) && isset($boat['mast']['height'])) {
      $mastHeight = $this->boatNumeric($boat['mast']['height']);
    }
    if ($mastHeight === null && isset($boat['mast_height_m'])) {
      $mastHeight = $this->boatNumeric($boat['mast_height_m']);
    }

    $spreaders = null;
    if (!empty($boat['mast']) && is_array($boat['mast']) && isset($boat['mast']['no_of_spreaders'])) {
      $spreaders = $this->boatNumeric($boat['mast']['no_of_spreaders']);
    }
    if ($spreaders === null && isset($boat['no_of_spreaders'])) {
      $spreaders = $this->boatNumeric($boat['no_of_spreaders']);
    }

    $stepping = '';
    if (!empty($boat['mast']) && is_array($boat['mast']) && !empty($boat['mast']['deck_or_keel_stepped'])) {
      $stepping = (string)$boat['mast']['deck_or_keel_stepped'];
    } elseif (!empty($boat['deck_or_keel_stepped'])) {
      $stepping = (string)$boat['deck_or_keel_stepped'];
    }

    $reefing = '';
    $reefLines = null;
    $boomFoot = null;
    if (!empty($boat['boom']) && is_array($boat['boom'])) {
      if (!empty($boat['boom']['reefing_type'])) {
        $reefing = (string)$boat['boom']['reefing_type'];
      }
      if (isset($boat['boom']['no_of_reef_lines'])) {
        $reefLines = $this->boatNumeric($boat['boom']['no_of_reef_lines']);
      }
      if (isset($boat['boom']['Foot Length'])) {
        $boomFoot = $this->boatNumeric($boat['boom']['Foot Length']);
      }
    }
    if ($reefing === '' && !empty($boat['reefing_type'])) {
      $reefing = (string)$boat['reefing_type'];
    }
    if ($reefLines === null && isset($boat['no_of_reef_lines'])) {
      $reefLines = $this->boatNumeric($boat['no_of_reef_lines']);
    }

    $furlerLabel = '';
    $furlerLink = '';
    if (!empty($boat['furlers']) && is_array($boat['furlers'])) {
      $furlerLabel = !empty($boat['furlers']['furler_label']) ? (string)$boat['furlers']['furler_label'] : '';
      $furlerLink = !empty($boat['furlers']['furler_link']) ? (string)$boat['furlers']['furler_link'] : '';
    }
    if ($furlerLabel === '' && !empty($boat['furler_label'])) {
      $furlerLabel = (string)$boat['furler_label'];
    }
    if ($furlerLink === '' && !empty($boat['furler_link'])) {
      $furlerLink = (string)$boat['furler_link'];
    }
    $furlerLink = str_replace('.html/#/', '.html#/', $furlerLink);

    $running = array();
    if (!empty($boat['running_rigging']) && is_array($boat['running_rigging'])) {
      $defaultLabels = array(
        'main_halyard' => 'Main halyard',
        'genoa_halyard' => 'Genoa halyard',
        'spinnaker_halyard' => 'Spinnaker halyard',
        'genoa_sheets' => 'Genoa sheets',
        'main_sheet' => 'Main sheet',
      );

      foreach ($boat['running_rigging'] as $key => $row) {
        if (!is_array($row)) {
          continue;
        }

        if (!empty($row['label'])) {
          $label = (string)$row['label'];
        } elseif (isset($defaultLabels[$key])) {
          $label = $defaultLabels[$key];
        } else {
          $label = ucwords(str_replace('_', ' ', (string)$key));
        }

        $length = '';
        if (!empty($row['length_text'])) {
          $length = (string)$row['length_text'];
        } elseif (isset($row['length_per_sheet_m'])) {
          $length = $row['length_per_sheet_m'].' m per sheet';
        } elseif (isset($row['length_m'])) {
          $length = $row['length_m'].' m';
        }

        // MLMR_RS_D2_SOURCE_R2: keep rope identity separate from link wording.
        $rope = isset($row['rope_type']) ? (string)$row['rope_type'] : '';
        $url = isset($row['url']) ? (string)$row['url'] : '';
        $linkLabel = $rope;
        $lineTitle = strtolower($label);
        if ($url !== '' && strpos($url, '/running-rigging/') !== false) {
          if (preg_match('/marlow\s+d2\s+club/i', $rope)) {
            $kind = preg_match('/main[\s_-]*sheet/', $lineTitle) ? 'mainsheet'
              : (strpos($lineTitle, 'sheet') !== false ? 'sheet'
                : (strpos($lineTitle, 'halyard') !== false ? 'halyard' : 'line'));
            $linkLabel = 'Configure Marlow D2 Club '.$kind.' →';
          } elseif (stripos($rope, 'dyneema') !== false) {
            $linkLabel = strpos($lineTitle, 'halyard') !== false
              ? 'Configure this Dyneema halyard →' : 'Configure this Dyneema line →';
          } elseif (stripos($rope, 'ocean braid') !== false) {
            $linkLabel = preg_match('/main\s*sheet/', $lineTitle)
              ? 'Configure this Ocean Braid mainsheet →'
              : (strpos($lineTitle, 'sheet') !== false ? 'Configure this Ocean Braid sheet →' : 'Configure this Ocean Braid line →');
          }
        }
        $running[] = array(
          'label' => $label,
          'diameter' => isset($row['diameter_mm']) ? $row['diameter_mm'].' mm' : '',
          'length' => $length,
          'rope' => $rope,
          'link_label' => $linkLabel,
          'url' => $url,
        );
      }
    }
    $cost = $this->calculateStandingRiggingCost($boat);
    $variants = !empty($boat['rig_variants']) && is_array($boat['rig_variants']) ? $boat['rig_variants'] : array();
    $variantSpreaders = '';
    if ($variants) {
      $wireDiameter = null;
      $riggingType = '';
      $spreadCounts = array();
      foreach ($variants as $variant) {
        if (isset($variant['spreader_sets'])) $spreadCounts[] = (int)$variant['spreader_sets'];
      }
      $variantSpreaders = implode(' or ', array_unique($spreadCounts));
    }

    return array(
      'manufacturer' => $manufacturer,
      'model' => $model,
      'title' => $title,
      'short_description' => !empty($boat['short_description']) ? (string)$boat['short_description'] : '',
      'production' => $production,
      'loa' => isset($boat['loa_m']) && $this->boatNumeric($boat['loa_m']) !== null
        ? number_format($this->boatNumeric($boat['loa_m']), 2).' m'
        : '',
      'beam' => isset($boat['beam_m']) && $this->boatNumeric($boat['beam_m']) !== null
        ? number_format($this->boatNumeric($boat['beam_m']), 2).' m'
        : '',
      'displacement' => $displacement,
      'rig' => !empty($boat['rig']) ? (string)$boat['rig'] : '',
      'wire_diameter' => $wireDiameter ? $wireDiameter.' mm' : '',
      'rigging_type' => $riggingType,
      'standing_cost' => $cost ? $cost['text'] : '',
      'rig_variants' => $variants,
      'rig_variant_confirmation' => $variants && !empty($boat['rig_variant_confirmation']) ? (string)$boat['rig_variant_confirmation'] : '',
      'furler_label' => $furlerLabel,
      'furler_link' => $furlerLink,
      'rodkicker' => !empty($boat['rod_kicker_model']) ? (string)$boat['rod_kicker_model'] : '',
      'rodkicker_url' => !empty($boat['rod_kicker_url']) ? (string)$boat['rod_kicker_url'] : '',
      'mast_section' => $mastSection,
      'mast_url' => !empty($boat['mast_url']) ? (string)$boat['mast_url'] : '',
      'mast_height' => $mastHeight !== null ? number_format($mastHeight, 2).' m' : '',
      'spreaders' => $variants ? $variantSpreaders : ($spreaders !== null ? (string)(int)$spreaders : ''),
      'stepping' => $stepping,
      'boom_section' => $boomSection,
      'boom_url' => !empty($boat['boom_url']) ? (string)$boat['boom_url'] : '',
      'boom_foot' => $boomFoot !== null ? number_format($boomFoot, 2).' m' : '',
      'reefing' => $reefing,
      'reef_lines' => $reefLines !== null ? (string)(int)$reefLines : '',
      'running' => $running,
    );
  }

  protected function injectServerHtmlIntoPlaceholder($content, $serverHtml)
  {
    // Static yacht placeholders are empty DIVs. Put the server fallback inside
    // the placeholder so the JS can replace the whole block after load.
    $pattern = '~(<div\b[^>]*class=(["\'])[^"\']*riggingselector-placeholder\?[^"\']*\2[^>]*>)(\s*</div>)~i';

    $count = 0;
    $result = preg_replace_callback(
      $pattern,
      function ($m) use ($serverHtml) {
        return $m[1].$serverHtml.$m[3];
      },
      $content,
      1,
      $count
    );

    if ($count > 0) {
      return $result;
    }

    // Safe fallback for unusual CMS markup: place the semantic summary before
    // the placeholder. The patched JS removes it when the interactive UI loads.
    $fallbackPattern = '~(<div\b[^>]*class=(["\'])[^"\']*riggingselector-placeholder\?[^"\']*\2[^>]*>)~i';
    return preg_replace($fallbackPattern, $serverHtml.'$1', $content, 1);
  }


  /*
   * MLMR_HOME_YACHT_FINDERS_V1
   *
   * Homepage yacht finder panels.
   * Both panels use the existing Rigging Selector yacht data.
   */
  public function hookDisplayHome($params)
  {
    return $this->hookDisplayCustomHomeCategory($params);
  }

  public function hookDisplayCustomHomeCategory($params)
  {
    if (
      !isset($this->context->controller)
      || $this->context->controller->php_self !== 'index'
    ) {
      return '';
    }

    if (!(bool)Configuration::get('MLMR_HOME_YACHT_FINDERS_ENABLED')) {
      return '';
    }

    $guideEnabled = (bool)Configuration::get(
      'MLMR_HOME_RIGGING_GUIDE_ENABLED'
    );

    $packageEnabled = (bool)Configuration::get(
      'MLMR_HOME_RUNNING_PACKAGE_ENABLED'
    );

    if (!$guideEnabled && !$packageEnabled) {
      return '';
    }

    /*
     * MLMR_HOME_STATIC_FINDER_DATA_V1
     *
     * The homepage no longer builds or embeds the
     * complete yacht choice arrays. They are served
     * as cacheable static JSON files instead.
     */
    $this->context->smarty->assign(array(
      'mlmr_home_copy' =>
        $this->getHomepageContentConfig(),
      'mlmr_home_guide_enabled' =>
        $guideEnabled,
      'mlmr_home_package_enabled' =>
        $packageEnabled,
    ));

    return $this->display(
      __FILE__,
      'views/templates/hook/home-yacht-finders.tpl'
    );
  }


  protected function getHomepageRiggingGuideChoices()
  {
    $choices = array();
    $seen = array();

    $idLang = (int)$this->context->language->id;
    $idShop = (int)$this->context->shop->id;

    $sql = '
      SELECT
        c.id_cms,
        cl.link_rewrite,
        cl.content
      FROM `'._DB_PREFIX_.'cms` c
      INNER JOIN `'._DB_PREFIX_.'cms_lang` cl
        ON cl.id_cms = c.id_cms
      INNER JOIN `'._DB_PREFIX_.'cms_shop` cs
        ON cs.id_cms = c.id_cms
      WHERE c.active = 1
        AND cl.id_lang = '.$idLang.'
        AND cl.id_shop = '.$idShop.'
        AND cs.id_shop = '.$idShop.'
      ORDER BY c.id_cms ASC
    ';

    $rows = Db::getInstance()->executeS($sql);

    if (!is_array($rows)) {
      return $choices;
    }

    foreach ($rows as $row) {
      $content = isset($row['content'])
        ? (string)$row['content']
        : '';

      if (
        strpos($content, 'riggingselector-placeholder') === false
        && strpos($content, '[riggingselector]') === false
      ) {
        continue;
      }

      $slug = isset($row['link_rewrite'])
        ? trim((string)$row['link_rewrite'])
        : '';

      if ($slug === '') {
        continue;
      }

      $boat = $this->findGuideBoatForSlug($slug);

      if (
        !$boat
        || empty($boat['manufacturer'])
        || empty($boat['model'])
      ) {
        continue;
      }

      $manufacturer = trim((string)$boat['manufacturer']);
      $model = trim((string)$boat['model']);

      $key = strtolower($manufacturer.'|'.$model);

      /*
       * A few historical CMS duplicates exist.
       * Because the query is ordered by id_cms ASC, the oldest active
       * valid yacht page wins.
       */
      if (isset($seen[$key])) {
        continue;
      }

      $seen[$key] = true;

      $url = $this->context->link->getCMSLink(
        (int)$row['id_cms'],
        $slug,
        null,
        $idLang,
        $idShop
      );

      if (!$url) {
        continue;
      }

      $choices[] = array(
        'manufacturer' => $manufacturer,
        'model' => $model,
        'url' => $url,
      );
    }

    usort(
      $choices,
      function ($a, $b) {
        $cmp = strnatcasecmp(
          $a['manufacturer'],
          $b['manufacturer']
        );

        if ($cmp !== 0) {
          return $cmp;
        }

        return strnatcasecmp(
          $a['model'],
          $b['model']
        );
      }
    );

    return $choices;
  }


  /*
   * MLMR_RRP_GUIDE_URL_V1
   *
   * Return the canonical yacht-guide CMS URL for a resolved
   * manufacturer/model pair. Reuses the existing CMS/slug resolver
   * so historical aliases and duplicate CMS records remain handled
   * in one place.
   */
  public function getYachtGuideUrl($manufacturer, $model)
  {
    $manufacturer = trim((string)$manufacturer);
    $model = trim((string)$model);

    if ($manufacturer === '' || $model === '') {
      return '';
    }

    $wantKey = strtolower(
      $manufacturer.'|'.$model
    );

    $choices =
      $this->getHomepageRiggingGuideChoices();

    foreach ($choices as $choice) {

      if (
        empty($choice['manufacturer'])
        || empty($choice['model'])
        || empty($choice['url'])
      ) {
        continue;
      }

      $key = strtolower(
        trim((string)$choice['manufacturer'])
        .'|'
        .trim((string)$choice['model'])
      );

      if ($key === $wantKey) {
        return (string)$choice['url'];
      }
    }

    // The shared running package still refers to the unsuffixed master model.
    foreach ($this->loadJsonArray('views/data/boats.json') as $boat) {
      if (strtolower($boat['manufacturer'].'|'.$boat['model']) !== $wantKey || empty($boat['rig_variants'])) continue;
      $first = reset($boat['rig_variants']);
      if (empty($first['model_suffix'])) continue;
      $variantKey = strtolower($manufacturer.'|'.$model.' – '.$first['model_suffix']);
      foreach ($choices as $choice) {
        if (strtolower($choice['manufacturer'].'|'.$choice['model']) === $variantKey) return (string)$choice['url'];
      }
    }
    return '';
  }


  protected function getHomepageRunningPackageChoices()
  {
    $choices = array();
    $seen = array();

    $boatsPath = _PS_MODULE_DIR_
      .$this->name
      .'/views/data/boats.json';

    if (!file_exists($boatsPath)) {
      return $choices;
    }

    $boats = json_decode(
      Tools::file_get_contents($boatsPath),
      true
    );

    if (!is_array($boats)) {
      return $choices;
    }

    $packageModule = Module::getInstanceByName(
      'mlmrriggingpackage'
    );

    if (
      !$packageModule
      || !(bool)$packageModule->active
      || !method_exists(
        $packageModule,
        'getYachtPackageUrl'
      )
    ) {
      return $choices;
    }

    foreach ($boats as $boat) {
      if (
        empty($boat['manufacturer'])
        || empty($boat['model'])
        || empty($boat['running_rigging'])
        || !is_array($boat['running_rigging'])
      ) {
        continue;
      }

      $manufacturer = trim(
        (string)$boat['manufacturer']
      );

      $model = trim(
        (string)$boat['model']
      );

      $key = strtolower(
        $manufacturer.'|'.$model
      );

      if (isset($seen[$key])) {
        continue;
      }

      /*
       * Homepage performance:
       * boats.json currently contains 395 yachts with non-empty
       * running_rigging data, exactly matching the 395 package pages
       * produced by getYachtDisplayPackage().
       *
       * Do not rebuild all 395 packages on every homepage request.
       */

      $url = $packageModule
        ->getYachtPackageUrl(
          $manufacturer,
          $model
        );

      if (!$url) {
        continue;
      }

      /*
       * The shop is SSL-only, but CLI context can make
       * getBaseURL(true) return http://. Keep homepage links canonical.
       */
      $url = preg_replace(
        "~^http://~i",
        "https://",
        $url
      );

      $seen[$key] = true;

      $choices[] = array(
        'manufacturer' => $manufacturer,
        'model' => $model,
        'url' => $url,
      );
    }

    usort(
      $choices,
      function ($a, $b) {
        $cmp = strnatcasecmp(
          $a['manufacturer'],
          $b['manufacturer']
        );

        if ($cmp !== 0) {
          return $cmp;
        }

        return strnatcasecmp(
          $a['model'],
          $b['model']
        );
      }
    );

    return $choices;
  }

  /*
   * MLMR_HOME_CONTENT_CONFIG_V1
   * MLMR_HOME_FINDER_BACKGROUNDS_V1
   *
   * Editable homepage finder and promotional content.
   */
  protected function getHomepageConfigValue($key, $default = '')
  {
    $value = Configuration::get($key);

    if ($value === false || $value === null) {
      return $default;
    }

    return (string)$value;
  }


  protected function getHomepageConfigBool($key, $default = false)
  {
    $value = Configuration::get($key);

    if ($value === false || $value === null) {
      return (bool)$default;
    }

    return (bool)$value;
  }


  protected function getHomepageContentConfig()
  {
    return array(

      'guide' => array(
        'heading' => $this->getHomepageConfigValue(
          'MLMR_HOME_GUIDE_HEADING',
          'Find a Rigging Guide for Your Yacht'
        ),
        'background_image' => $this->getHomepageConfigValue(
          'MLMR_HOME_GUIDE_BACKGROUND_IMAGE',
          '/images/mlmr-yacht-finder-back.webp'
        ),
        'text' => $this->getHomepageConfigValue(
          'MLMR_HOME_GUIDE_TEXT',
          'Select your yacht to view standing rigging specifications, running rigging guidance, furling information and rigging estimates.'
        ),
        'manufacturer_placeholder' => $this->getHomepageConfigValue(
          'MLMR_HOME_GUIDE_MANUFACTURER_PLACEHOLDER',
          'Select manufacturer'
        ),
        'model_placeholder' => $this->getHomepageConfigValue(
          'MLMR_HOME_GUIDE_MODEL_PLACEHOLDER',
          'Select model'
        ),
        'button' => $this->getHomepageConfigValue(
          'MLMR_HOME_GUIDE_BUTTON',
          'View Rigging Guide'
        ),
      ),

      'package' => array(
        'heading' => $this->getHomepageConfigValue(
          'MLMR_HOME_PACKAGE_HEADING',
          'Running Rigging Packages'
        ),
        'background_image' => $this->getHomepageConfigValue(
          'MLMR_HOME_PACKAGE_BACKGROUND_IMAGE',
          '/images/mlmr-running-rigging-packs.webp'
        ),
        'text' => $this->getHomepageConfigValue(
          'MLMR_HOME_PACKAGE_TEXT',
          'Select your yacht to view a tailored package of halyards, sheets and control lines.'
        ),
        'manufacturer_placeholder' => $this->getHomepageConfigValue(
          'MLMR_HOME_PACKAGE_MANUFACTURER_PLACEHOLDER',
          'Select manufacturer'
        ),
        'model_placeholder' => $this->getHomepageConfigValue(
          'MLMR_HOME_PACKAGE_MODEL_PLACEHOLDER',
          'Select model'
        ),
        'button' => $this->getHomepageConfigValue(
          'MLMR_HOME_PACKAGE_BUTTON',
          'View Running Rigging Package'
        ),
      ),

      'contact' => array(
        'heading' => $this->getHomepageConfigValue(
          'MLMR_HOME_CONTACT_HEADING',
          "Can't find your yacht?"
        ),
        'text' => $this->getHomepageConfigValue(
          'MLMR_HOME_CONTACT_TEXT',
          "Contact us and we'll help identify the correct rigging specification or running rigging package for your yacht."
        ),
        'link_text' => $this->getHomepageConfigValue(
          'MLMR_HOME_CONTACT_LINK_TEXT',
          'Contact us'
        ),
        'url' => $this->getHomepageConfigValue(
          'MLMR_HOME_CONTACT_URL',
          '/contact-us'
        ),
      ),

      'banner' => array(
        'enabled' => $this->getHomepageConfigBool(
          'MLMR_HOME_STANDING_BANNER_ENABLED',
          true
        ),
        'eyebrow' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_BANNER_EYEBROW',
          'SUPPORTED SUPPLY-ONLY STANDING RIGGING'
        ),
        'heading' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_BANNER_HEADING',
          'Replace Your Standing Rigging — With Professional Rigger Support'
        ),
        'intro' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_BANNER_INTRO',
          'We manufacture your replacement standing rigging while supporting you with identification, measurement, specification and installation questions.'
        ),
        'option1_heading' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_OPTION1_HEADING',
          'Option 1 — Send Us Your Existing Rigging'
        ),
        'option1_text' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_OPTION1_TEXT',
          "Our recommended, lowest-risk option. Send the labelled standing rigging to our Port Solent workshop and we'll inspect and measure it before manufacturing the replacements."
        ),
        'option2_heading' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_OPTION2_HEADING',
          'Option 2 — Measure Your Rigging Yourself'
        ),
        'option2_text' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_OPTION2_TEXT',
          "Provide the finished lengths, wire diameters, terminal details and photographs. We'll help review the specification before manufacture."
        ),
        'button' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_BANNER_BUTTON',
          'Explore Supply-Only Standing Rigging'
        ),
        'url' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_BANNER_URL',
          '/content/506-supply-only-standing-rigging'
        ),
        'background_image' => $this->getHomepageConfigValue(
          'MLMR_HOME_STANDING_BANNER_IMAGE',
          '/img/cms/1x19-wire-custom-build.jpg'
        ),
      ),

    );
  }

  public function getContent()
  {
    $output = '';

    $pricingPath = _PS_MODULE_DIR_.$this->name.'/views/js/pricing.json';
    $textPath    = _PS_MODULE_DIR_.$this->name.'/views/js/rs-text.json';
    $boatsPath   = _PS_MODULE_DIR_.$this->name.'/views/data/boats.json';

    $activeTab = Tools::getValue('rs_tab', 'boats');

    // ========== HANDLE HOMEPAGE FINDER SETTINGS ==========
    if (Tools::isSubmit('submitHomeFinderForm')) {

      Configuration::updateValue(
        'MLMR_HOME_YACHT_FINDERS_ENABLED',
        (int)Tools::getValue(
          'MLMR_HOME_YACHT_FINDERS_ENABLED',
          0
        )
      );

      Configuration::updateValue(
        'MLMR_HOME_RIGGING_GUIDE_ENABLED',
        (int)Tools::getValue(
          'MLMR_HOME_RIGGING_GUIDE_ENABLED',
          0
        )
      );

      Configuration::updateValue(
        'MLMR_HOME_RUNNING_PACKAGE_ENABLED',
        (int)Tools::getValue(
          'MLMR_HOME_RUNNING_PACKAGE_ENABLED',
          0
        )
      );

      Configuration::updateValue(
        'MLMR_HOME_STANDING_BANNER_ENABLED',
        (int)Tools::getValue(
          'MLMR_HOME_STANDING_BANNER_ENABLED',
          0
        )
      );

      $homeTextKeys = array(
        'MLMR_HOME_GUIDE_HEADING',
        'MLMR_HOME_GUIDE_TEXT',
        'MLMR_HOME_GUIDE_MANUFACTURER_PLACEHOLDER',
        'MLMR_HOME_GUIDE_MODEL_PLACEHOLDER',
        'MLMR_HOME_GUIDE_BUTTON',
        'MLMR_HOME_GUIDE_BACKGROUND_IMAGE',

        'MLMR_HOME_PACKAGE_HEADING',
        'MLMR_HOME_PACKAGE_TEXT',
        'MLMR_HOME_PACKAGE_MANUFACTURER_PLACEHOLDER',
        'MLMR_HOME_PACKAGE_MODEL_PLACEHOLDER',
        'MLMR_HOME_PACKAGE_BUTTON',
        'MLMR_HOME_PACKAGE_BACKGROUND_IMAGE',

        'MLMR_HOME_CONTACT_HEADING',
        'MLMR_HOME_CONTACT_TEXT',
        'MLMR_HOME_CONTACT_LINK_TEXT',
        'MLMR_HOME_CONTACT_URL',

        'MLMR_HOME_STANDING_BANNER_EYEBROW',
        'MLMR_HOME_STANDING_BANNER_HEADING',
        'MLMR_HOME_STANDING_BANNER_INTRO',
        'MLMR_HOME_STANDING_OPTION1_HEADING',
        'MLMR_HOME_STANDING_OPTION1_TEXT',
        'MLMR_HOME_STANDING_OPTION2_HEADING',
        'MLMR_HOME_STANDING_OPTION2_TEXT',
        'MLMR_HOME_STANDING_BANNER_BUTTON',
        'MLMR_HOME_STANDING_BANNER_URL',
        'MLMR_HOME_STANDING_BANNER_IMAGE',
      );

      foreach ($homeTextKeys as $homeKey) {
        Configuration::updateValue(
          $homeKey,
          trim((string)Tools::getValue($homeKey, ''))
        );
      }

      $output .= $this->displayConfirmation(
        $this->l('Homepage content settings have been saved.')
      );

      $activeTab = 'homefinders';
    }

    $homeFindersEnabled = (int)Configuration::get(
      'MLMR_HOME_YACHT_FINDERS_ENABLED'
    );

    $homeGuideEnabled = (int)Configuration::get(
      'MLMR_HOME_RIGGING_GUIDE_ENABLED'
    );

    $homePackageEnabled = (int)Configuration::get(
      'MLMR_HOME_RUNNING_PACKAGE_ENABLED'
    );

    $homeCopy = $this->getHomepageContentConfig();
    // Load JSON safely
    $pricing = array();
    if (file_exists($pricingPath)) {
      $tmp = json_decode(Tools::file_get_contents($pricingPath), true);
      if (is_array($tmp)) {
        $pricing = $tmp;
      }
    }

    // Unpack EYE and FORK if they are stored as compact strings (e.g. "{2.5:9.56,3:8.03,...}")
    foreach (array('EYE', 'FORK') as $specialKey) {
      if (isset($pricing[$specialKey]) && is_string($pricing[$specialKey])) {
        $raw = trim($pricing[$specialKey]);
        if (strlen($raw) > 0) {
          if ($raw[0] === '{' && substr($raw, -1) === '}') {
            $inner = substr($raw, 1, -1);
          } else {
            $inner = $raw;
          }
          $parts = explode(',', $inner);
          $parsed = array();
          foreach ($parts as $part) {
            $part = trim($part);
            if ($part === '') {
              continue;
            }
            $sub = explode(':', $part);
            if (count($sub) !== 2) {
              continue;
            }
            $k = trim($sub[0]);
            $v = trim($sub[1]);
            // keep keys as strings; values as float
            $parsed[$k] = (float)str_replace(',', '.', $v);
          }
          if (!empty($parsed)) {
            $pricing[$specialKey] = $parsed;
          }
        }
      }
    }

    $text = array();
    if (file_exists($textPath)) {
      $tmp = json_decode(Tools::file_get_contents($textPath), true);
      if (is_array($tmp)) {
        $text = $tmp;
      }
    }

    $boats = array();
    if (file_exists($boatsPath)) {
      $tmp = json_decode(Tools::file_get_contents($boatsPath), true);
      if (is_array($tmp)) {
        $boats = $tmp;
      }
    }

    // ========== HANDLE PRICING SAVE ==========
    if (Tools::isSubmit('submitPricingForm')) {
      $postedPricing = Tools::getValue('pricing', array());
      if (!is_array($postedPricing)) {
        $postedPricing = array();
      }

      $newPricing = array();

      foreach ($pricing as $k => $v) {
        if (is_array($v)) {
          $childPosted = isset($postedPricing[$k]) && is_array($postedPricing[$k]) ? $postedPricing[$k] : array();
          $newChild = array();
          foreach ($v as $ck => $cv) {
            if (isset($childPosted[$ck])) {
              $val = $childPosted[$ck];
            } else {
              $val = $cv;
            }
            if (is_int($cv)) {
              $newChild[$ck] = (int)$val;
            } elseif (is_float($cv)) {
              $newChild[$ck] = (float)str_replace(',', '.', $val);
            } else {
              // for pricing tables like EYE/FORK/WIRE we generally want floats
              if (is_numeric($val)) {
                $newChild[$ck] = (float)str_replace(',', '.', $val);
              } else {
                $newChild[$ck] = $val;
              }
            }
          }
          $newPricing[$k] = $newChild;
        } else {
          if (isset($postedPricing[$k])) {
            $val = $postedPricing[$k];
          } else {
            $val = $v;
          }
          if (is_int($v)) {
            $newPricing[$k] = (int)$val;
          } elseif (is_float($v) || is_numeric($v)) {
            $newPricing[$k] = (float)str_replace(',', '.', $val);
          } else {
            $newPricing[$k] = $val;
          }
        }
      }

      $encoded = json_encode($newPricing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
      if (@file_put_contents($pricingPath, $encoded) !== false) {
        $output .= $this->displayConfirmation($this->l('Pricing has been saved.'));
        $pricing = $newPricing;
        $activeTab = 'pricing';
      } else {
        $output .= $this->displayError($this->l('Unable to write pricing.json file. Please check file permissions.'));
      }
    }

    // ========== HANDLE TEXT SAVE ==========
    if (Tools::isSubmit('submitTextForm')) {
      $postedText = Tools::getValue('rs_text', array());
      if (!is_array($postedText)) {
        $postedText = array();
      }

      $newText = array();

      foreach ($text as $k => $v) {
        if (isset($postedText[$k])) {
          $newText[$k] = (string)$postedText[$k];
        } else {
          $newText[$k] = $v;
        }
      }

      // Also include any new keys posted (future-proof)
      foreach ($postedText as $k => $v) {
        if (!array_key_exists($k, $newText)) {
          $newText[$k] = (string)$v;
        }
      }

      $encoded = json_encode($newText, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
      if (@file_put_contents($textPath, $encoded) !== false) {
        $output .= $this->displayConfirmation($this->l('RS text has been saved.'));
        $text = $newText;
        $activeTab = 'text';
      } else {
        $output .= $this->displayError($this->l('Unable to write rs-text.json file. Please check file permissions.'));
      }
    }

    // ========== PREPARE BOAT LISTS ==========
    $manufacturers = array();
    $modelsByManu = array();
    foreach ($boats as $item) {
      if (!isset($item['manufacturer']) || !isset($item['model'])) {
        continue;
      }
      $manu  = (string)$item['manufacturer'];
      $model = (string)$item['model'];
      if (!isset($manufacturers[$manu])) {
        $manufacturers[$manu] = $manu;
        $modelsByManu[$manu] = array();
      }
      $modelsByManu[$manu][$model] = $model;
    }
    ksort($manufacturers);
    foreach ($modelsByManu as &$arr) {
      ksort($arr);
    }
    unset($arr);

    $selectedManufacturer = Tools::getValue('rs_manufacturer');
    $selectedModel        = Tools::getValue('rs_model');

    $currentBoatIndex = null;
    $currentBoat = null;

    if ($selectedManufacturer && $selectedModel) {
      foreach ($boats as $idx => $item) {
        if (isset($item['manufacturer'], $item['model'])
          && (string)$item['manufacturer'] === (string)$selectedManufacturer
          && (string)$item['model'] === (string)$selectedModel) {
          $currentBoatIndex = $idx;
          $currentBoat = $item;
          break;
        }
      }
    }

    // ========== HANDLE BOAT SAVE ==========
    if (Tools::isSubmit('submitBoatForm') && $currentBoatIndex !== null && is_array($currentBoat)) {
      $boatScalar    = Tools::getValue('boat_scalar', array());
      $boatComplex   = Tools::getValue('boat_complex', array());
      $boatWinches   = Tools::getValue('boat_winches', array());
      $boatRunning   = Tools::getValue('boat_running', array());
      $boatFurlers   = Tools::getValue('boat_furlers', array());
      $boatMastData  = Tools::getValue('boat_mast', array());
      $boatBoomData  = Tools::getValue('boat_boom', array());
      $boatMastSec   = Tools::getValue('boat_mast_section', array());
      $boatBoomSec   = Tools::getValue('boat_boom_section', array());

      if (!is_array($boatScalar))   $boatScalar = array();
      if (!is_array($boatComplex))  $boatComplex = array();
      if (!is_array($boatWinches))  $boatWinches = array();
      if (!is_array($boatRunning))  $boatRunning = array();
      if (!is_array($boatFurlers))  $boatFurlers = array();
      if (!is_array($boatMastData)) $boatMastData = array();
      if (!is_array($boatBoomData)) $boatBoomData = array();
      if (!is_array($boatMastSec))  $boatMastSec = array();
      if (!is_array($boatBoomSec))  $boatBoomSec = array();

      $originalBoat = $currentBoat;
      $newBoat = array();
      $errors = array();

      // Scalar fields (grouped or otherwise)
      foreach ($boatScalar as $key => $value) {
        $value = is_array($value) ? '' : $value;

        if (array_key_exists($key, $originalBoat)) {
          $origVal = $originalBoat[$key];
          if (is_int($origVal)) {
            $newBoat[$key] = (int)$value;
          } elseif (is_float($origVal)) {
            $newBoat[$key] = (float)str_replace(',', '.', $value);
          } else {
            $newBoat[$key] = $value;
          }
        } else {
          // New field: try numeric detection
          if (is_numeric($value)) {
            if (preg_match('/^-?\\d+$/', $value)) {
              $newBoat[$key] = (int)$value;
            } else {
              $newBoat[$key] = (float)str_replace(',', '.', $value);
            }
          } else {
            $newBoat[$key] = $value;
          }
        }
      }

      // Complex (nested JSON) fields (generic) - skip ones we handle specially
      foreach ($boatComplex as $key => $jsonSegment) {
        if ($key === 'winches' || $key === 'running_rigging' || $key === 'furlers'
          || $key === 'mast' || $key === 'boom'
          || $key === 'mast_section_suggested' || $key === 'boom_section_suggested') {
          continue;
        }

        if ($jsonSegment === '' && array_key_exists($key, $originalBoat)) {
          // Empty textarea -> keep original structure
          $newBoat[$key] = $originalBoat[$key];
          continue;
        }
        if ($jsonSegment === '') {
          // nothing posted and no original, skip
          continue;
        }
        $decodedSeg = json_decode($jsonSegment, true);
        if ($decodedSeg === null && json_last_error() !== JSON_ERROR_NONE) {
          $errors[] = sprintf('%s (%s): %s', $this->l('Invalid JSON in complex field'), $key, json_last_error_msg());
        } else {
          $newBoat[$key] = $decodedSeg;
        }
      }

      // Special handling: winches (unpacked)
      $originalWinches = array();
      if (isset($originalBoat['winches']) && is_array($originalBoat['winches'])) {
        $originalWinches = $originalBoat['winches'];
      }

      $newWinches = array();
      $allWinchBrands = array_unique(array_merge(array_keys($originalWinches), array_keys($boatWinches)));

      foreach ($allWinchBrands as $brandKey) {
        if ($brandKey === '' || $brandKey === null) {
          continue;
        }
        $origBrand   = isset($originalWinches[$brandKey]) && is_array($originalWinches[$brandKey]) ? $originalWinches[$brandKey] : array();
        $postedBrand = isset($boatWinches[$brandKey]) && is_array($boatWinches[$brandKey]) ? $boatWinches[$brandKey] : array();

        $brandData = array();
        $allFields = array_unique(array_merge(array_keys($origBrand), array_keys($postedBrand)));

        foreach ($allFields as $fieldKey) {
          if (isset($postedBrand[$fieldKey])) {
            $brandData[$fieldKey] = $postedBrand[$fieldKey];
          } elseif (isset($origBrand[$fieldKey])) {
            $brandData[$fieldKey] = $origBrand[$fieldKey];
          }
        }

        if (!empty($brandData)) {
          $newWinches[$brandKey] = $brandData;
        }
      }

      if (!empty($newWinches)) {
        $newBoat['winches'] = $newWinches;
      } elseif (isset($originalBoat['winches'])) {
        // If we had winches originally but none posted (e.g. all cleared), keep original
        $newBoat['winches'] = $originalBoat['winches'];
      }

      // Special handling: running_rigging (unpacked)
      $originalRunning = array();
      if (isset($originalBoat['running_rigging']) && is_array($originalBoat['running_rigging'])) {
        $originalRunning = $originalBoat['running_rigging'];
      }

      $newRunning = array();
      $allRunningKeys = array_unique(array_merge(array_keys($originalRunning), array_keys($boatRunning)));

      foreach ($allRunningKeys as $lineKey) {
        if ($lineKey === '' || $lineKey === null) {
          continue;
        }
        $origSeg   = isset($originalRunning[$lineKey]) && is_array($originalRunning[$lineKey]) ? $originalRunning[$lineKey] : array();
        $postedSeg = isset($boatRunning[$lineKey]) && is_array($boatRunning[$lineKey]) ? $boatRunning[$lineKey] : array();

        $segData = array();
        $allFields = array_unique(array_merge(array_keys($origSeg), array_keys($postedSeg)));

        foreach ($allFields as $fieldKey) {
          if (isset($postedSeg[$fieldKey])) {
            $val = $postedSeg[$fieldKey];
          } elseif (isset($origSeg[$fieldKey])) {
            $val = $origSeg[$fieldKey];
          } else {
            continue;
          }

          // Type hinting for common numeric running rigging fields
          if (in_array($fieldKey, array('diameter_mm', 'length_m', 'length_per_sheet_m', 'number_of_sheets'))) {
            if ($val === '' || $val === null) {
              $segData[$fieldKey] = $val;
            } elseif (is_numeric($val)) {
              if (preg_match('/^-?\\d+$/', $val)) {
                $segData[$fieldKey] = (int)$val;
              } else {
                $segData[$fieldKey] = (float)str_replace(',', '.', $val);
              }
            } else {
              $segData[$fieldKey] = $val;
            }
          } else {
            $segData[$fieldKey] = $val;
          }
        }

        if (!empty($segData)) {
          $newRunning[$lineKey] = $segData;
        }
      }

      if (!empty($newRunning)) {
        $newBoat['running_rigging'] = $newRunning;
      } elseif (isset($originalBoat['running_rigging'])) {
        $newBoat['running_rigging'] = $originalBoat['running_rigging'];
      }

      // Special handling: furlers (unpacked)
      $originalFurlers = array();
      if (isset($originalBoat['furlers']) && is_array($originalBoat['furlers'])) {
        $originalFurlers = $originalBoat['furlers'];
      }
      $newFurlers = array();
      $allFurlerFields = array_unique(array_merge(array_keys($originalFurlers), array_keys($boatFurlers)));

      foreach ($allFurlerFields as $fieldKey) {
        if (isset($boatFurlers[$fieldKey])) {
          $newFurlers[$fieldKey] = $boatFurlers[$fieldKey];
        } elseif (isset($originalFurlers[$fieldKey])) {
          $newFurlers[$fieldKey] = $originalFurlers[$fieldKey];
        }
      }

      if (!empty($newFurlers)) {
        $newBoat['furlers'] = $newFurlers;
      } elseif (isset($originalBoat['furlers'])) {
        $newBoat['furlers'] = $originalBoat['furlers'];
      }

      // Special handling: mast, boom, mast_section_suggested, boom_section_suggested (unpacked)
      // Mast basic structure
      $originalMast = array();
      if (isset($originalBoat['mast']) && is_array($originalBoat['mast'])) {
        $originalMast = $originalBoat['mast'];
      }
      $mastData = array();
      $allMastFields = array_unique(array_merge(array_keys($originalMast), array_keys($boatMastData)));
      foreach ($allMastFields as $fieldKey) {
        if (isset($boatMastData[$fieldKey])) {
          $mastData[$fieldKey] = $boatMastData[$fieldKey];
        } elseif (isset($originalMast[$fieldKey])) {
          $mastData[$fieldKey] = $originalMast[$fieldKey];
        }
      }
      if (!empty($mastData)) {
        $newBoat['mast'] = $mastData;
      } elseif (isset($originalBoat['mast'])) {
        $newBoat['mast'] = $originalBoat['mast'];
      }

      // Boom basic structure
      $originalBoom = array();
      if (isset($originalBoat['boom']) && is_array($originalBoat['boom'])) {
        $originalBoom = $originalBoat['boom'];
      }
      $boomData = array();
      $allBoomFields = array_unique(array_merge(array_keys($originalBoom), array_keys($boatBoomData)));
      foreach ($allBoomFields as $fieldKey) {
        if (isset($boatBoomData[$fieldKey])) {
          $boomData[$fieldKey] = $boatBoomData[$fieldKey];
        } elseif (isset($originalBoom[$fieldKey])) {
          $boomData[$fieldKey] = $originalBoom[$fieldKey];
        }
      }
      if (!empty($boomData)) {
        $newBoat['boom'] = $boomData;
      } elseif (isset($originalBoat['boom'])) {
        $newBoat['boom'] = $originalBoat['boom'];
      }

      // Mast section suggested
      $originalMastSec = array();
      if (isset($originalBoat['mast_section_suggested']) && is_array($originalBoat['mast_section_suggested'])) {
        $originalMastSec = $originalBoat['mast_section_suggested'];
      }
      $mastSecData = array();
      $allMastSecFields = array_unique(array_merge(array_keys($originalMastSec), array_keys($boatMastSec)));
      foreach ($allMastSecFields as $fieldKey) {
        if (isset($boatMastSec[$fieldKey])) {
          $mastSecData[$fieldKey] = $boatMastSec[$fieldKey];
        } elseif (isset($originalMastSec[$fieldKey])) {
          $mastSecData[$fieldKey] = $originalMastSec[$fieldKey];
        }
      }
      if (!empty($mastSecData)) {
        $newBoat['mast_section_suggested'] = $mastSecData;
      } elseif (isset($originalBoat['mast_section_suggested'])) {
        $newBoat['mast_section_suggested'] = $originalBoat['mast_section_suggested'];
      }

      // Boom section suggested
      $originalBoomSec = array();
      if (isset($originalBoat['boom_section_suggested']) && is_array($originalBoat['boom_section_suggested'])) {
        $originalBoomSec = $originalBoat['boom_section_suggested'];
      }
      $boomSecData = array();
      $allBoomSecFields = array_unique(array_merge(array_keys($originalBoomSec), array_keys($boatBoomSec)));
      foreach ($allBoomSecFields as $fieldKey) {
        if (isset($boatBoomSec[$fieldKey])) {
          $boomSecData[$fieldKey] = $boatBoomSec[$fieldKey];
        } elseif (isset($originalBoomSec[$fieldKey])) {
          $boomSecData[$fieldKey] = $originalBoomSec[$fieldKey];
        }
      }
      if (!empty($boomSecData)) {
        $newBoat['boom_section_suggested'] = $boomSecData;
      } elseif (isset($originalBoat['boom_section_suggested'])) {
        $newBoat['boom_section_suggested'] = $originalBoat['boom_section_suggested'];
      }

      // Bring over any keys not explicitly edited
      foreach ($originalBoat as $key => $val) {
        if (!array_key_exists($key, $newBoat)
          && !array_key_exists($key, $boatComplex)
          && !array_key_exists($key, $boatScalar)
          && $key !== 'winches'
          && $key !== 'running_rigging'
          && $key !== 'furlers'
          && $key !== 'mast'
          && $key !== 'boom'
          && $key !== 'mast_section_suggested'
          && $key !== 'boom_section_suggested') {
          $newBoat[$key] = $val;
        }
      }

      // Force manufacturer/model to match the selection (do not let them drift)
      $newBoat['manufacturer'] = (string)$selectedManufacturer;
      $newBoat['model']        = (string)$selectedModel;

      if (!empty($errors)) {
        foreach ($errors as $err) {
          $output .= $this->displayError($err);
        }
      } else {
        $boats[$currentBoatIndex] = $newBoat;
        $encoded = json_encode($boats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (@file_put_contents($boatsPath, $encoded) !== false) {
          $output .= $this->displayConfirmation($this->l('Boat record has been saved.'));
          $boats = json_decode($encoded, true);
          $currentBoat = $newBoat;
          $activeTab = 'boats';
        } else {
          $output .= $this->displayError($this->l('Unable to write boats.json file. Please check file permissions.'));
        }
      }
    }

    // Re-resolve current boat after saving or selection
    if ($selectedManufacturer && $selectedModel && $currentBoat === null && !empty($boats)) {
      foreach ($boats as $idx => $item) {
        if (isset($item['manufacturer'], $item['model'])
          && (string)$item['manufacturer'] === (string)$selectedManufacturer
          && (string)$item['model'] === (string)$selectedModel) {
          $currentBoatIndex = $idx;
          $currentBoat = $item;
          break;
        }
      }
    }

    // ========== UI: MAIN INTRO PANEL + TABS ==========
    $output .= '<div class="panel">';
    $output .= '<h3><i class="icon icon-anchor"></i> '.$this->l('Rigging Selector JSON editor').'</h3>';
    $output .= '<p>'.$this->l('Edit the JSON-backed pricing, text and boat data without touching raw JSON. The module will rebuild valid JSON for you.').'</p>';
    $output .= '<div class="btn-group" id="rs-tab-buttons">';
    $output .= '<button type="button" class="btn btn-default rs-tab-button" data-rs-tab="pricing">'.$this->l('Pricing').'</button>';
    $output .= '<button type="button" class="btn btn-default rs-tab-button" data-rs-tab="text">'.$this->l('Text').'</button>';
    $output .= '<button type="button" class="btn btn-default rs-tab-button" data-rs-tab="boats">'.$this->l('Boat data').'</button>';
    $output .= '<button type="button" class="btn btn-default rs-tab-button" data-rs-tab="homefinders">'.$this->l('Homepage finders').'</button>';
    $output .= '</div>';
    $output .= '</div>';

    // ========== UI: PRICING EDITOR ==========
    $output .= '<div class="panel rs-tab-panel rs-tab-panel-pricing">';
    $output .= '<h3>'.$this->l('Pricing (pricing.json)').'</h3>';
    $output .= '<p class="help-block">'.$this->l('Adjust VAT, labour rate, and per-mm hardware prices. Values will be saved back into pricing.json.').'</p>';
    $output .= '<form method="post">';
    $output .= '<input type="hidden" name="rs_tab" value="pricing" />';
    $output .= '<table class="table">';
    $output .= '<thead><tr><th>'.$this->l('Category').'</th><th>'.$this->l('Size / key').'</th><th>'.$this->l('Value').'</th></tr></thead>';
    $output .= '<tbody>';

    foreach ($pricing as $k => $v) {
      if (is_array($v)) {
        $rowspan = count($v) > 0 ? count($v) : 1;
        $first = true;
        foreach ($v as $ck => $cv) {
          $output .= '<tr>';
          if ($first) {
            $output .= '<td rowspan="'.(int)$rowspan.'"><strong>'.htmlspecialchars($k, ENT_QUOTES, 'UTF-8').'</strong></td>';
            $first = false;
          }
          $output .= '<td>'.htmlspecialchars($ck, ENT_QUOTES, 'UTF-8').'</td>';
          $output .= '<td><input type="text" class="form-control" name="pricing['.htmlspecialchars($k, ENT_QUOTES, 'UTF-8').']['.htmlspecialchars($ck, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($cv, ENT_QUOTES, 'UTF-8').'" /></td>';
          $output .= '</tr>';
        }
      } else {
        $output .= '<tr>';
        $output .= '<td><strong>'.htmlspecialchars($k, ENT_QUOTES, 'UTF-8').'</strong></td>';
        $output .= '<td></td>';
        $output .= '<td><input type="text" class="form-control" name="pricing['.htmlspecialchars($k, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($v, ENT_QUOTES, 'UTF-8').'" /></td>';
        $output .= '</tr>';
      }
    }

    $output .= '</tbody></table>';
    $output .= '<button type="submit" name="submitPricingForm" class="btn btn-primary"><i class="icon-save"></i> '.$this->l('Save pricing').'</button>';
    $output .= '</form>';
    $output .= '</div>';

    // ========== UI: TEXT EDITOR ==========
    $output .= '<div class="panel rs-tab-panel rs-tab-panel-text">';
    $output .= '<h3>'.$this->l('Text snippets (rs-text.json)').'</h3>';
    $output .= '<p class="help-block">'.$this->l('Edit headings, intros and disclaimers used by the Rigging Selector.').'</p>';
    $output .= '<form method="post">';
    $output .= '<input type="hidden" name="rs_tab" value="text" />';

    foreach ($text as $k => $v) {
      $label = $k;
      $output .= '<div class="form-group">';
      $output .= '<label>'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'</label>';
      $output .= '<textarea name="rs_text['.htmlspecialchars($k, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($v, ENT_QUOTES, 'UTF-8').'</textarea>';
      $output .= '</div>';
    }

    $output .= '<button type="submit" name="submitTextForm" class="btn btn-primary"><i class="icon-save"></i> '.$this->l('Save text').'</button>';
    $output .= '</form>';
    $output .= '</div>';

    // ========== UI: BOAT EDITOR ==========
    $output .= '<div class="panel rs-tab-panel rs-tab-panel-boats">';
    $output .= '<h3>'.$this->l('Boats (boats.json)').'</h3>';
    $output .= '<p class="help-block">'.$this->l('Select a boat by manufacturer and model, then adjust its fields. Manufacturer and model are locked to the selector choice.').'</p>';
    $output .= '<form method="post" id="rs-boat-select-form">';
    $output .= '<input type="hidden" name="rs_tab" value="boats" />';
    $output .= '<div class="form-group">';
    $output .= '<label>'.$this->l('Manufacturer').'</label>';
    $output .= '<select name="rs_manufacturer" class="fixed-width-xl" id="rs_manufacturer">';
    $output .= '<option value="">'.$this->l('-- choose --').'</option>';
    foreach ($manufacturers as $manu) {
      $output .= '<option value="'.htmlspecialchars($manu, ENT_QUOTES, 'UTF-8').'"'.($selectedManufacturer === $manu ? ' selected="selected"' : '').'>'.htmlspecialchars($manu, ENT_QUOTES, 'UTF-8').'</option>';
    }
    $output .= '</select>';
    $output .= '</div>';

    $modelsOptions = array();
    if ($selectedManufacturer && isset($modelsByManu[$selectedManufacturer])) {
      $modelsOptions = $modelsByManu[$selectedManufacturer];
    }

    $output .= '<div class="form-group">';
    $output .= '<label>'.$this->l('Model').'</label>';
    $output .= '<select name="rs_model" class="fixed-width-xl" id="rs_model">';
    $output .= '<option value="">'.$this->l('-- choose --').'</option>';
    foreach ($modelsOptions as $model) {
      $output .= '<option value="'.htmlspecialchars($model, ENT_QUOTES, 'UTF-8').'"'.($selectedModel === $model ? ' selected="selected"' : '').'>'.htmlspecialchars($model, ENT_QUOTES, 'UTF-8').'</option>';
    }
    $output .= '</select>';
    $output .= '</div>';

    $output .= '<button type="submit" name="submitSelectBoat" class="btn btn-default"><i class="icon-search"></i> '.$this->l('Load boat record').'</button>';
    $output .= '</form>';

    if ($currentBoat !== null && is_array($currentBoat)) {
      $output .= '<hr />';
      $output .= '<p><strong>'.$this->l('Selected boat:').'</strong> '.htmlspecialchars($selectedManufacturer.' '.$selectedModel, ENT_QUOTES, 'UTF-8').'</p>';
      $output .= '<form method="post">';
      $output .= '<input type="hidden" name="rs_manufacturer" value="'.htmlspecialchars($selectedManufacturer, ENT_QUOTES, 'UTF-8').'" />';
      $output .= '<input type="hidden" name="rs_model" value="'.htmlspecialchars($selectedModel, ENT_QUOTES, 'UTF-8').'" />';
      $output .= '<input type="hidden" name="rs_tab" value="boats" />';

      // Define logical scalar groups
      $scalarGroups = array(
        'basic' => array(
          'title' => $this->l('Basic details'),
          'keys'  => array('display_name', 'short_description', 'country', 'status', 'source')
        ),
        'years' => array(
          'title' => $this->l('Production years'),
          'keys'  => array('year_start', 'year_end')
        ),
        'dimensions' => array(
          'title' => $this->l('Dimensions & displacement'),
          'keys'  => array('loa_m', 'beam_m', 'displacement_kg', 'displacement_t', 'loa_derived', 'beam_derived', 'displacement_source')
        ),
        'riggeo' => array(
          'title' => $this->l('Rig geometry'),
          'keys'  => array('rig', 'deck_or_keel_stepped', 'mast_height_m', 'P_m', 'E_m', 'sa_per_t_main')
        ),
        'standing' => array(
          'title' => $this->l('Standing rigging & terminals (scalar fields)'),
          'keys'  => array('terminal_mix', 'swage_ends', 'eye_ends', 't_ends', 'fork_ends', 'stemball_ends', 'rigging_screws')
        ),
        'furler' => array(
          'title' => $this->l('Furler (basic fields)'),
          'keys'  => array('furler', 'furler_compatibility', 'forestay_length_m')
        ),
        'rod' => array(
          'title' => $this->l('Rod kicker'),
          'keys'  => array('rod_kicker_model', 'rod_kicker_url', 'rod_kicker_gas_url')
        ),
        'mastboom' => array(
          'title' => $this->l('Mast & boom (scalar fields)'),
          'keys'  => array('mast_boom', 'mast_section_adjusted', 'mast_section_adjust_reason', 'mast_url', 'boom_section_adjusted', 'boom_section_adjust_reason', 'boom_url')
        ),
        'meta' => array(
          'title' => $this->l('Meta / derivation / image'),
          'keys'  => array('image_url', 'spec_sources', 'derivation_note')
        ),
      );

      $usedScalarKeys = array();

      foreach ($scalarGroups as $groupId => $group) {
        $hasAny = false;
        foreach ($group['keys'] as $fieldKey) {
          if (!array_key_exists($fieldKey, $currentBoat)) {
            continue;
          }
          $val = $currentBoat[$fieldKey];
          if (is_array($val)) {
            continue;
          }
          if ($fieldKey === 'manufacturer' || $fieldKey === 'model') {
            continue;
          }
          if (!$hasAny) {
            $output .= '<h4>'.htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8').'</h4>';
            $hasAny = true;
          }
          $usedScalarKeys[$fieldKey] = true;

          $output .= '<div class="form-group">';
          $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
          $stringVal = (string)$val;
          if (Tools::strlen($stringVal) > 60) {
            $output .= '<textarea name="boat_scalar['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
          } else {
            $output .= '<input type="text" class="form-control" name="boat_scalar['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
          }
          $output .= '</div>';
        }
      }

      // Any remaining scalar fields not in explicit groups
      $otherScalarKeys = array();
      foreach ($currentBoat as $key => $val) {
        if ($key === 'manufacturer' || $key === 'model') {
          continue;
        }
        if (is_array($val)) {
          continue;
        }
        if (isset($usedScalarKeys[$key])) {
          continue;
        }
        $otherScalarKeys[] = $key;
      }

      if (!empty($otherScalarKeys)) {
        sort($otherScalarKeys);
        $output .= '<h4>'.$this->l('Other scalar fields').'</h4>';
        foreach ($otherScalarKeys as $key) {
          $val = $currentBoat[$key];
          $output .= '<div class="form-group">';
          $output .= '<label>'.htmlspecialchars($key, ENT_QUOTES, 'UTF-8').'</label>';
          $stringVal = (string)$val;
          if (Tools::strlen($stringVal) > 60) {
            $output .= '<textarea name="boat_scalar['.htmlspecialchars($key, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
          } else {
            $output .= '<input type="text" class="form-control" name="boat_scalar['.htmlspecialchars($key, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
          }
          $output .= '</div>';
        }
      }

      // Winches (unpacked)
      if (isset($currentBoat['winches']) && is_array($currentBoat['winches'])) {
        $output .= '<h4>'.$this->l('Winches').'</h4>';
        foreach ($currentBoat['winches'] as $brandKey => $brandData) {
          if (!is_array($brandData)) {
            continue;
          }
          $output .= '<div class="panel">';
          $output .= '<h5>'.htmlspecialchars(ucfirst($brandKey), ENT_QUOTES, 'UTF-8').'</h5>';
          foreach ($brandData as $fieldKey => $fieldVal) {
            $output .= '<div class="form-group">';
            $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
            $stringVal = (string)$fieldVal;
            if (Tools::strlen($stringVal) > 80) {
              $output .= '<textarea name="boat_winches['.htmlspecialchars($brandKey, ENT_QUOTES, 'UTF-8').']['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
            } else {
              $output .= '<input type="text" class="form-control" name="boat_winches['.htmlspecialchars($brandKey, ENT_QUOTES, 'UTF-8').']['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
            }
            $output .= '</div>';
          }
          $output .= '</div>';
        }
      }

      // Running rigging (unpacked)
      if (isset($currentBoat['running_rigging']) && is_array($currentBoat['running_rigging'])) {
        $output .= '<h4>'.$this->l('Running rigging').'</h4>';
        foreach ($currentBoat['running_rigging'] as $lineKey => $lineData) {
          if (!is_array($lineData)) {
            continue;
          }
          $output .= '<div class="panel">';
          $output .= '<h5>'.htmlspecialchars(ucwords(str_replace('_', ' ', $lineKey)), ENT_QUOTES, 'UTF-8').'</h5>';
          foreach ($lineData as $fieldKey => $fieldVal) {
            $output .= '<div class="form-group">';
            $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
            $stringVal = (string)$fieldVal;
            if (Tools::strlen($stringVal) > 80) {
              $output .= '<textarea name="boat_running['.htmlspecialchars($lineKey, ENT_QUOTES, 'UTF-8').']['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
            } else {
              $output .= '<input type="text" class="form-control" name="boat_running['.htmlspecialchars($lineKey, ENT_QUOTES, 'UTF-8').']['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
            }
            $output .= '</div>';
          }
          $output .= '</div>';
        }
      }

      // Furlers (unpacked) - all grouped together
      if (isset($currentBoat['furlers']) && is_array($currentBoat['furlers'])) {
        $output .= '<h4>'.$this->l('Furler details').'</h4>';
        $output .= '<div class="panel">';
        foreach ($currentBoat['furlers'] as $fieldKey => $fieldVal) {
          $output .= '<div class="form-group">';
          $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
          $stringVal = (string)$fieldVal;
          if (Tools::strlen($stringVal) > 80) {
            $output .= '<textarea name="boat_furlers['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
          } else {
            $output .= '<input type="text" class="form-control" name="boat_furlers['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
          }
          $output .= '</div>';
        }
        $output .= '</div>';
      }

      // Mast & boom structures unpacked
      if (isset($currentBoat['mast']) && is_array($currentBoat['mast'])) {
        $output .= '<h4>'.$this->l('Mast details').'</h4>';
        $output .= '<div class="panel">';
        foreach ($currentBoat['mast'] as $fieldKey => $fieldVal) {
          $output .= '<div class="form-group">';
          $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
          $stringVal = (string)$fieldVal;
          if (Tools::strlen($stringVal) > 80) {
            $output .= '<textarea name="boat_mast['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
          } else {
            $output .= '<input type="text" class="form-control" name="boat_mast['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
          }
          $output .= '</div>';
        }
        $output .= '</div>';
      }

      if (isset($currentBoat['boom']) && is_array($currentBoat['boom'])) {
        $output .= '<h4>'.$this->l('Boom details').'</h4>';
        $output .= '<div class="panel">';
        foreach ($currentBoat['boom'] as $fieldKey => $fieldVal) {
          $output .= '<div class="form-group">';
          $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
          $stringVal = (string)$fieldVal;
          if (Tools::strlen($stringVal) > 80) {
            $output .= '<textarea name="boat_boom['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
          } else {
            $output .= '<input type="text" class="form-control" name="boat_boom['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
          }
          $output .= '</div>';
        }
        $output .= '</div>';
      }

      if (isset($currentBoat['mast_section_suggested']) && is_array($currentBoat['mast_section_suggested'])) {
        $output .= '<h4>'.$this->l('Mast section suggested').'</h4>';
        $output .= '<div class="panel">';
        foreach ($currentBoat['mast_section_suggested'] as $fieldKey => $fieldVal) {
          $output .= '<div class="form-group">';
          $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
          $stringVal = (string)$fieldVal;
          if (Tools::strlen($stringVal) > 80) {
            $output .= '<textarea name="boat_mast_section['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
          } else {
            $output .= '<input type="text" class="form-control" name="boat_mast_section['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
          }
          $output .= '</div>';
        }
        $output .= '</div>';
      }

      if (isset($currentBoat['boom_section_suggested']) && is_array($currentBoat['boom_section_suggested'])) {
        $output .= '<h4>'.$this->l('Boom section suggested').'</h4>';
        $output .= '<div class="panel">';
        foreach ($currentBoat['boom_section_suggested'] as $fieldKey => $fieldVal) {
          $output .= '<div class="form-group">';
          $output .= '<label>'.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').'</label>';
          $stringVal = (string)$fieldVal;
          if (Tools::strlen($stringVal) > 80) {
            $output .= '<textarea name="boat_boom_section['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" rows="3" class="form-control">'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'</textarea>';
          } else {
            $output .= '<input type="text" class="form-control" name="boat_boom_section['.htmlspecialchars($fieldKey, ENT_QUOTES, 'UTF-8').']" value="'.htmlspecialchars($stringVal, ENT_QUOTES, 'UTF-8').'" />';
          }
          $output .= '</div>';
        }
        $output .= '</div>';
      }

      // Any remaining complex / nested JSON fields (excluding ones we unpack explicitly)
      foreach ($currentBoat as $key => $val) {
        if (!is_array($val)) {
          continue;
        }
        if ($key === 'winches' || $key === 'running_rigging' || $key === 'furlers'
          || $key === 'mast' || $key === 'boom'
          || $key === 'mast_section_suggested' || $key === 'boom_section_suggested') {
          continue;
        }
        $jsonSegment = json_encode($val, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $output .= '<div class="form-group">';
        $output .= '<label>'.htmlspecialchars($key, ENT_QUOTES, 'UTF-8').' '.$this->l('(nested JSON)').'</label>';
        $output .= '<textarea name="boat_complex['.htmlspecialchars($key, ENT_QUOTES, 'UTF-8').']" rows="8" class="form-control" style="font-family: monospace;">'.htmlspecialchars($jsonSegment, ENT_QUOTES, 'UTF-8').'</textarea>';
        $output .= '<p class="help-block">'.$this->l('Edit carefully; this value is a nested JSON structure. Leave empty to keep the original value.').'</p>';
        $output .= '</div>';
      }

      $output .= '<button type="submit" name="submitBoatForm" class="btn btn-primary"><i class="icon-save"></i> '.$this->l('Save boat').'</button>';
      $output .= '</form>';
    }

    // Close boats tab panel
    $output .= '</div>';

    // ========== UI: HOMEPAGE FINDERS ==========
    $output .= '<div class="panel rs-tab-panel rs-tab-panel-homefinders">';
    $output .= '<h3>'.$this->l('Homepage content').'</h3>';
    $output .= '<p class="help-block">'.$this->l('Control the homepage yacht finders, contact message and supply-only standing rigging banner.').'</p>';

    $output .= '<form method="post">';
    $output .= '<input type="hidden" name="rs_tab" value="homefinders" />';


    // Master switch
    $output .= '<h4>'.$this->l('Homepage section').'</h4>';

    $output .= '<div class="form-group">';
    $output .= '<label>'.$this->l('Homepage yacht finders').'</label>';
    $output .= '<select name="MLMR_HOME_YACHT_FINDERS_ENABLED" class="fixed-width-lg">';
    $output .= '<option value="1"'.($homeFindersEnabled ? ' selected="selected"' : '').'>'.$this->l('Enabled').'</option>';
    $output .= '<option value="0"'.(!$homeFindersEnabled ? ' selected="selected"' : '').'>'.$this->l('Disabled').'</option>';
    $output .= '</select>';
    $output .= '</div>';


    // Guide card
    $output .= '<hr />';
    $output .= '<h4>'.$this->l('Rigging Guide card').'</h4>';

    $output .= '<div class="form-group">';
    $output .= '<label>'.$this->l('Enabled').'</label>';
    $output .= '<select name="MLMR_HOME_RIGGING_GUIDE_ENABLED" class="fixed-width-lg">';
    $output .= '<option value="1"'.($homeGuideEnabled ? ' selected="selected"' : '').'>'.$this->l('Enabled').'</option>';
    $output .= '<option value="0"'.(!$homeGuideEnabled ? ' selected="selected"' : '').'>'.$this->l('Disabled').'</option>';
    $output .= '</select>';
    $output .= '</div>';


    // Running package card
    $output .= '<hr />';
    $output .= '<h4>'.$this->l('Running Rigging Packages card').'</h4>';

    $output .= '<div class="form-group">';
    $output .= '<label>'.$this->l('Enabled').'</label>';
    $output .= '<select name="MLMR_HOME_RUNNING_PACKAGE_ENABLED" class="fixed-width-lg">';
    $output .= '<option value="1"'.($homePackageEnabled ? ' selected="selected"' : '').'>'.$this->l('Enabled').'</option>';
    $output .= '<option value="0"'.(!$homePackageEnabled ? ' selected="selected"' : '').'>'.$this->l('Disabled').'</option>';
    $output .= '</select>';
    $output .= '</div>';


    // Editable text field groups
    $homeFieldGroups = array(

      array(
        'title' => $this->l('Rigging Guide content'),
        'fields' => array(
          array('name' => 'MLMR_HOME_GUIDE_HEADING', 'label' => $this->l('Heading'), 'value' => $homeCopy['guide']['heading'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_GUIDE_TEXT', 'label' => $this->l('Description'), 'value' => $homeCopy['guide']['text'], 'type' => 'textarea'),
          array('name' => 'MLMR_HOME_GUIDE_MANUFACTURER_PLACEHOLDER', 'label' => $this->l('Manufacturer placeholder'), 'value' => $homeCopy['guide']['manufacturer_placeholder'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_GUIDE_MODEL_PLACEHOLDER', 'label' => $this->l('Model placeholder'), 'value' => $homeCopy['guide']['model_placeholder'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_GUIDE_BUTTON', 'label' => $this->l('Button text'), 'value' => $homeCopy['guide']['button'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_GUIDE_BACKGROUND_IMAGE', 'label' => $this->l('Background image path'), 'value' => $homeCopy['guide']['background_image'], 'type' => 'text'),
        ),
      ),

      array(
        'title' => $this->l('Running Rigging Packages content'),
        'fields' => array(
          array('name' => 'MLMR_HOME_PACKAGE_HEADING', 'label' => $this->l('Heading'), 'value' => $homeCopy['package']['heading'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_PACKAGE_TEXT', 'label' => $this->l('Description'), 'value' => $homeCopy['package']['text'], 'type' => 'textarea'),
          array('name' => 'MLMR_HOME_PACKAGE_MANUFACTURER_PLACEHOLDER', 'label' => $this->l('Manufacturer placeholder'), 'value' => $homeCopy['package']['manufacturer_placeholder'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_PACKAGE_MODEL_PLACEHOLDER', 'label' => $this->l('Model placeholder'), 'value' => $homeCopy['package']['model_placeholder'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_PACKAGE_BUTTON', 'label' => $this->l('Button text'), 'value' => $homeCopy['package']['button'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_PACKAGE_BACKGROUND_IMAGE', 'label' => $this->l('Background image path'), 'value' => $homeCopy['package']['background_image'], 'type' => 'text'),
        ),
      ),

      array(
        'title' => $this->l('Can’t find your yacht? message'),
        'fields' => array(
          array('name' => 'MLMR_HOME_CONTACT_HEADING', 'label' => $this->l('Heading'), 'value' => $homeCopy['contact']['heading'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_CONTACT_TEXT', 'label' => $this->l('Message'), 'value' => $homeCopy['contact']['text'], 'type' => 'textarea'),
          array('name' => 'MLMR_HOME_CONTACT_LINK_TEXT', 'label' => $this->l('Link text'), 'value' => $homeCopy['contact']['link_text'], 'type' => 'text'),
          array('name' => 'MLMR_HOME_CONTACT_URL', 'label' => $this->l('Link URL'), 'value' => $homeCopy['contact']['url'], 'type' => 'text'),
        ),
      ),
    );

    foreach ($homeFieldGroups as $group) {

      $output .= '<hr />';
      $output .= '<h4>'.htmlspecialchars($group['title'], ENT_QUOTES, 'UTF-8').'</h4>';

      foreach ($group['fields'] as $field) {

        $output .= '<div class="form-group">';
        $output .= '<label>'.htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8').'</label>';

        $safeName = htmlspecialchars(
          $field['name'],
          ENT_QUOTES,
          'UTF-8'
        );

        $safeValue = htmlspecialchars(
          (string)$field['value'],
          ENT_QUOTES,
          'UTF-8'
        );

        if ($field['type'] === 'textarea') {
          $output .= '<textarea name="'.$safeName.'" rows="3" class="form-control">'.$safeValue.'</textarea>';
        } else {
          $output .= '<input type="text" name="'.$safeName.'" class="form-control" value="'.$safeValue.'" />';
        }

        $output .= '</div>';
      }
    }


    // Standing rigging banner
    $output .= '<hr />';
    $output .= '<h4>'.$this->l('Supply-Only Standing Rigging banner').'</h4>';

    $output .= '<div class="form-group">';
    $output .= '<label>'.$this->l('Enabled').'</label>';
    $output .= '<select name="MLMR_HOME_STANDING_BANNER_ENABLED" class="fixed-width-lg">';
    $output .= '<option value="1"'.(!empty($homeCopy['banner']['enabled']) ? ' selected="selected"' : '').'>'.$this->l('Enabled').'</option>';
    $output .= '<option value="0"'.(empty($homeCopy['banner']['enabled']) ? ' selected="selected"' : '').'>'.$this->l('Disabled').'</option>';
    $output .= '</select>';
    $output .= '</div>';

    $bannerFields = array(
      array('name' => 'MLMR_HOME_STANDING_BANNER_EYEBROW', 'label' => $this->l('Small heading'), 'value' => $homeCopy['banner']['eyebrow'], 'type' => 'text'),
      array('name' => 'MLMR_HOME_STANDING_BANNER_HEADING', 'label' => $this->l('Main heading'), 'value' => $homeCopy['banner']['heading'], 'type' => 'text'),
      array('name' => 'MLMR_HOME_STANDING_BANNER_INTRO', 'label' => $this->l('Intro text'), 'value' => $homeCopy['banner']['intro'], 'type' => 'textarea'),
      array('name' => 'MLMR_HOME_STANDING_OPTION1_HEADING', 'label' => $this->l('Option 1 heading'), 'value' => $homeCopy['banner']['option1_heading'], 'type' => 'text'),
      array('name' => 'MLMR_HOME_STANDING_OPTION1_TEXT', 'label' => $this->l('Option 1 text'), 'value' => $homeCopy['banner']['option1_text'], 'type' => 'textarea'),
      array('name' => 'MLMR_HOME_STANDING_OPTION2_HEADING', 'label' => $this->l('Option 2 heading'), 'value' => $homeCopy['banner']['option2_heading'], 'type' => 'text'),
      array('name' => 'MLMR_HOME_STANDING_OPTION2_TEXT', 'label' => $this->l('Option 2 text'), 'value' => $homeCopy['banner']['option2_text'], 'type' => 'textarea'),
      array('name' => 'MLMR_HOME_STANDING_BANNER_BUTTON', 'label' => $this->l('Button text'), 'value' => $homeCopy['banner']['button'], 'type' => 'text'),
      array('name' => 'MLMR_HOME_STANDING_BANNER_URL', 'label' => $this->l('Button URL'), 'value' => $homeCopy['banner']['url'], 'type' => 'text'),
      array('name' => 'MLMR_HOME_STANDING_BANNER_IMAGE', 'label' => $this->l('Background image path'), 'value' => $homeCopy['banner']['background_image'], 'type' => 'text'),
    );

    foreach ($bannerFields as $field) {

      $output .= '<div class="form-group">';
      $output .= '<label>'.htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8').'</label>';

      $safeName = htmlspecialchars(
        $field['name'],
        ENT_QUOTES,
        'UTF-8'
      );

      $safeValue = htmlspecialchars(
        (string)$field['value'],
        ENT_QUOTES,
        'UTF-8'
      );

      if ($field['type'] === 'textarea') {
        $output .= '<textarea name="'.$safeName.'" rows="3" class="form-control">'.$safeValue.'</textarea>';
      } else {
        $output .= '<input type="text" name="'.$safeName.'" class="form-control" value="'.$safeValue.'" />';
      }

      $output .= '</div>';
    }

    $output .= '<button type="submit" name="submitHomeFinderForm" class="btn btn-primary"><i class="icon-save"></i> '.$this->l('Save homepage content').'</button>';

    $output .= '</form>';
    $output .= '</div>';
    // Inject small JS helper so model list and tabs update automatically
    $jsModels = json_encode($modelsByManu);
    $jsActiveTab = json_encode($activeTab);

    $output .= '<script type="text/javascript">
      (function() {
        if (typeof document === "undefined") { return; }

        // Manufacturer -> model dependency
        var manuSelect = document.getElementById("rs_manufacturer") || document.querySelector("select[name=\'rs_manufacturer\']");
        var modelSelect = document.getElementById("rs_model") || document.querySelector("select[name=\'rs_model\']");
        var mapping = ' . $jsModels . ';
        function rebuildModels() {
          if (!modelSelect) { return; }
          var manu = manuSelect ? manuSelect.value || "" : "";
          var models = mapping && mapping[manu] ? mapping[manu] : {};
          var current = modelSelect.value;
          while (modelSelect.firstChild) {
            modelSelect.removeChild(modelSelect.firstChild);
          }
          var opt = document.createElement("option");
          opt.value = "";
          opt.textContent = "' . $this->l('-- choose --') . '";
          modelSelect.appendChild(opt);
          for (var key in models) {
            if (!Object.prototype.hasOwnProperty.call(models, key)) { continue; }
            var m = models[key];
            var o = document.createElement("option");
            o.value = m;
            o.textContent = m;
            if (m === current) {
              o.selected = true;
            }
            modelSelect.appendChild(o);
          }
        }
        if (manuSelect) {
          manuSelect.addEventListener("change", function() {
            if (modelSelect) { modelSelect.value = ""; }
            rebuildModels();
          });
        }
        rebuildModels();

        // Tabs
        var tabButtons = document.querySelectorAll(".rs-tab-button");
        var panels = document.querySelectorAll(".rs-tab-panel");
        function setActive(tab) {
          for (var i=0;i<panels.length;i++) {
            var p = panels[i];
            if (p.className.indexOf("rs-tab-panel-"+tab) !== -1) {
              p.style.display = "";
            } else {
              p.style.display = "none";
            }
          }
          for (var j=0;j<tabButtons.length;j++) {
            var b = tabButtons[j];
            var t = b.getAttribute("data-rs-tab");
            if (t === tab) {
              b.className = b.className.replace(/\bbtn-default\b/, "btn-primary");
            } else {
              b.className = b.className.replace(/\bbtn-primary\b/, "btn-default");
            }
          }
        }
        for (var k=0;k<tabButtons.length;k++) {
          (function(btn){
            btn.addEventListener("click", function(e){
              e.preventDefault();
              var tab = btn.getAttribute("data-rs-tab") || "boats";
              setActive(tab);
            });
          })(tabButtons[k]);
        }
        var initialTab = ' . $jsActiveTab . ' || "boats";
        setActive(initialTab);
      })();
    </script>';

    return $output;
  }




}
