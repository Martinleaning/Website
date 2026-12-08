{**
* 2007-2021 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License 3.0 (AFL-3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* https://opensource.org/licenses/AFL-3.0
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
* @author PrestaShop SA <contact@prestashop.com>
    * @copyright 2007-2021 PrestaShop SA
    * @license https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
    * International Registered Trademark & Property of PrestaShop SA
    *}
{block name='header_banner'}
    <div class="header-banner">
        <div class="container header-contact-info">
            <div class="d-block d-xl-none" id="_mobile_logo">
                <div>
                    <a href="{$urls.base_url}">
                        {* MLMR LOGO CLS V1 *}
                        {* MLMR MOBILE LOGO WEBP V1 *}
                        <picture>
                            <source
                                media="(max-width: 1199px)"
                                type="image/webp"
                                srcset="/themes/child_SmartStore/assets/img/mlmr-logo-mobile-400.webp">
                            <img class="logo mlmr-logo-stable"
                                 src="{$shop.logo}"
                                 alt="{$shop.name}"
                                 width="800"
                                 height="286">
                        </picture>
                    </a>
                </div>
            </div>
            <div class="header-contact left-block">
                {hook h='displayBanner'}
            </div>
            <ul class="header-contact right-block">
                <li class="header_adsress"><i
                        class="material-icons location_on">location_on</i><span>{$shop.name} {$shop.address.address1}
                        {$shop.address.address2}
                        {$shop.address.postcode} {$shop.address.city} {$shop.address.state} {$shop.address.country}</span>
                </li>
                <li>{hook h='displayBonCallBack'}</li>
            </ul>
        </div>
    </div>
{/block}

{block name='header_top'}
    <div class="header-top revealOnScroll animated fadeInUp" data-animation="fadeInUp">
        <div class="container">
            <div class="row">
                <div class="col-12 position-static">
                    <div class="d-none d-xl-block" id="_desktop_logo">
                        <div>
                            <a href="{$urls.base_url}">
                                {* MLMR LOGO CLS V1 *}
                        <img class="logo mlmr-logo-stable"
                             src="{$shop.logo}"
                             alt="{$shop.name}"
                             width="800"
                             height="286">
                            </a>
                        </div>
                    </div>
                    {hook h='displayBonSearch'}
                    <div class="bon-nav-bar">
                        <div class="bon-search-icon d-md-none"><i class="fl-outicons-magnifying-glass34"></i></div>
                        {hook h='displayTop'}
                    
                     {block name='header_nav'}
  
                    <div class="navigation">
                        {hook h='displayNav2'}
                    </div>
                {/block}
                </div>
                    {widget name='bonmegamenu' hook='displayCustomBonmegamenu'}

                </div>
            </div>
            {* <div  class="d-block d-xl-none">
                 {hook h='displayBonCallMobile'}
            </div> *}
        </div>
    </div>
   
    {hook h='displayNavFullWidth'}
{/block}
