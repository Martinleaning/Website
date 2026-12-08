<?php
if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_6_5($module)
{
    // No new hooks are required in 1.6.5. This version adds the temporary
    // opt-in diagnostic overlay and improves embedded-boat reuse.
    return true;
}
