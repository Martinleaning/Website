<?php
if (!defined('_PS_VERSION_')) { exit; }

function upgrade_module_1_6_9($module)
{
    // Back-office upgrades get the normal registration path. FTP-only
    // deployments are handled defensively from the already-registered header
    // hook in riggingselector.php.
    if (!$module->isRegisteredInHook('filterCmsContent')) {
        return (bool)$module->registerHook('filterCmsContent');
    }

    return true;
}
