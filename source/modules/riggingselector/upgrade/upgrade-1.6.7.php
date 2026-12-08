<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_6_7($module)
{
    $ok = true;

    // Defensive repair of SEO/performance hooks regardless of previous
    // temporary diagnostic upgrade history.
    if (!$module->isRegisteredInHook('filterCmsContent')) {
        $ok = $module->registerHook('filterCmsContent') && $ok;
    }

    if (!$module->isRegisteredInHook('actionFrontControllerSetMedia')) {
        $ok = $module->registerHook('actionFrontControllerSetMedia') && $ok;
    }

    return $ok;
}
