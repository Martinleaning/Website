<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_6_4($module)
{
    return $module->registerHook('filterCmsContent')
        && $module->registerHook('actionFrontControllerSetMedia');
}
