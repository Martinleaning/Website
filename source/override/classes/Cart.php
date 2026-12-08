<?php
/**
 * 2007-2024 TuniSoft
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    TuniSoft (tunisoft.solutions@gmail.com)
 * @copyright 2007-2024 TuniSoft
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 *  International Registered Trademark & Property of PrestaShop SA
 */
if (!defined('_PS_VERSION_')) {
    exit;
}
class Cart extends CartCore
{
    /*
    * module: dynamicproduct
    * date: 2025-03-25 17:57:02
    * version: 3.21.34
    */
    public function duplicate()
    {
        $id_cart_old = (int) $this->id;
        $result = parent::duplicate();
        $id_cart_new = (int) $result['cart']->id;
        Module::getInstanceByName('dynamicproduct');
        if (Module::isEnabled('dynamicproduct')) {
            
            $module = Module::getInstanceByName('dynamicproduct');
            $module->hookCartDuplicated([
                'id_cart_old' => $id_cart_old,
                'id_cart_new' => $id_cart_new,
            ]);
        }
        return $result;
    }
}
