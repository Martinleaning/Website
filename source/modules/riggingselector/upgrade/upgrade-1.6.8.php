<?php
if (!defined('_PS_VERSION_')) { exit; }

function upgrade_module_1_6_8($module)
{
    // 1.6.8 intentionally relies only on header/displayHeader/displayFooter,
    // which have been registered since the original 1.6.3 installation.
    return true;
}
