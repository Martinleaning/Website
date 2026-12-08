<?php
if (!defined('_PS_VERSION_')) { exit; }

function upgrade_module_1_6_10($module)
{
    if (!$module->isRegisteredInHook('filterCmsContent')) {
        return (bool)$module->registerHook('filterCmsContent');
    }
    return true;
}
