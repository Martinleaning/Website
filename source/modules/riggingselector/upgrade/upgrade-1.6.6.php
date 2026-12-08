<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_6_6($module)
{
    $ok = true;

    // Defensive registration: the temporary 1.6.4 baseline diagnostics build
    // intentionally did not register these SEO/performance hooks. If that
    // baseline was installed before 1.6.5, PrestaShop could skip the original
    // 1.6.4 SEO upgrade script. Register them again here so 1.6.6 repairs the
    // upgrade path regardless of installation history.
    if (!$module->isRegisteredInHook('filterCmsContent')) {
        $ok = $module->registerHook('filterCmsContent') && $ok;
    }

    if (!$module->isRegisteredInHook('actionFrontControllerSetMedia')) {
        $ok = $module->registerHook('actionFrontControllerSetMedia') && $ok;
    }

    return $ok;
}
