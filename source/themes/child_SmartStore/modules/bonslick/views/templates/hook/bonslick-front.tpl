{*
* 2015-2020 Bonpresta
*
* Bonpresta Awesome Image Slider
*
* NOTICE OF LICENSE
*
* This source file is subject to the General Public License (GPL 2.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/GPL-2.0
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade the module to newer
* versions in the future.
*
* @author Bonpresta
* @copyright 2015-2020 Bonpresta
* @license http://opensource.org/licenses/GPL-2.0 General Public License (GPL 2.0)
*}

{if isset($items) && $items}
    <div class="clearfix"></div>
    <section id="bonslick">
        <ul class="bonslick-slider">
            {foreach from=$items item=item name=item}
                {if $item.type == 'image'}
                    <li>
                        <a class="link-bonslick" href="{$item.url|escape:'htmlall':'UTF-8'}">
                            {if isset($item.image) && $item.image}
                                {* MLMR HOMEPAGE IMAGE STABILITY V1 *}
                                {* MLMR BONSLICK WEBP V2 - CMS ORIGINAL REMAINS FALLBACK *}

                                {assign var="mlmr_bonslick_webp" value=""}

                                {if $item.image == 'c9a11dd34592532734d1fd69e3abfde1a8e00dcd_Furlers-offer.png'}
                                    {assign var="mlmr_bonslick_webp" value='c9a11dd34592532734d1fd69e3abfde1a8e00dcd_Furlers-offer.webp'}
                                {elseif $item.image == '05ecd72cb4ca560872ebfa5a52873e62dc3c5019_harken-winches.png'}
                                    {assign var="mlmr_bonslick_webp" value='05ecd72cb4ca560872ebfa5a52873e62dc3c5019_harken-winches.webp'}
                                {elseif $item.image == 'cb78ed0022f99ae6e9c2ce1624d07fdc7bdd0206_Services-banner.png'}
                                    {assign var="mlmr_bonslick_webp" value='cb78ed0022f99ae6e9c2ce1624d07fdc7bdd0206_Services-banner.webp'}
                                {elseif $item.image == 'da28e973ef90f4649d0665ca784250fcc22642d4_carbon-spinnaker-poles.png'}
                                    {assign var="mlmr_bonslick_webp" value='da28e973ef90f4649d0665ca784250fcc22642d4_carbon-spinnaker-poles.webp'}
                                {elseif $item.image == 'a57acfc6469057689a06ccedea088a67afa79096_martin leaning rigging port solent banner 3.jpg'}
                                    {assign var="mlmr_bonslick_webp" value='a57acfc6469057689a06ccedea088a67afa79096_martin leaning rigging port solent banner 3.webp'}
                                {/if}

                                {if $mlmr_bonslick_webp}
                                <picture>
                                    {* MLMR_RESPONSIVE_BONSLICK_V1 *}
                                    <source
                                        type="image/webp"
                                        srcset="{$image_baseurl|escape:'htmlall':'UTF-8'}{$mlmr_bonslick_webp|replace:'.webp':'-800.webp'|replace:' ':'%20'|escape:'htmlall':'UTF-8'} 800w,
                                                {$image_baseurl|escape:'htmlall':'UTF-8'}{$mlmr_bonslick_webp|replace:' ':'%20'|escape:'htmlall':'UTF-8'} 1600w"
                                        sizes="100vw">
                                {/if}

                                <img class="img-responsive mlmr-bonslick-image"
                                    src="{$image_baseurl|escape:'htmlall':'UTF-8'}{$item.image|escape:'htmlall':'UTF-8'}"
                                    alt="{$item.title|escape:'htmlall':'UTF-8'}"
                                    width="1600"
                                    height="490"
                                    {if $smarty.foreach.item.first}
                                        loading="eager"
                                    {else}
                                        loading="lazy"
                                        fetchpriority="low"
                                    {/if}
                                />

                                {if $mlmr_bonslick_webp}
                                </picture>
                                {/if}
                            {/if}
                            <section class="box-bonslick">
                                {if isset($item.description) && $item.description}
                                    <div class="container">
                                        <div class="bonslick-caption col-7">
                                            {if $page.page_name == 'index' && $item.image == 'cb78ed0022f99ae6e9c2ce1624d07fdc7bdd0206_Services-banner.png'}
                                                {$item.description|regex_replace:'~<h2(\b[^>]*)>(\s*(?:<[^>]+>\s*)*Rigging\s*(?:&amp;|&)\s*Deck\s+Hardware\s+Services\s*(?:</[^>]+>\s*)*)</h2\s*>~i':'<h1$1>$2</h1>' nofilter}
                                            {else}
                                                {$item.description nofilter}
                                            {/if}
                                        </div>
                                    </div>
                                {/if}
                            </section>
                        </a>
                    </li>
                {else}
                    <li>
                        <div id="video-container">
                            <a class="link-bonslick" href="{$item.url|escape:'htmlall':'UTF-8'}">
                                <video id="video-element" class="bonslick-video" loop="loop">
                                    <source src="{$image_baseurl|escape:'htmlall':'UTF-8'}{$item.image|escape:'htmlall':'UTF-8'}"
                                        type="video/mp4">
                                </video>
                                <section class="box-bonslick">
                                    {if isset($item.description) && $item.description}
                                        <div class="container">
                                            <div class="bonslick-caption col-7">
                                                {$item.description nofilter}
                                            </div>
                                        </div>
                                    {/if}
                                </section>
                            </a>
                            <div id="controls">
                                <button id='btnPlayPause' class='play' accesskey="P" onclick='playPauseVideo();'></button>
                                <button id='btnMute' class='mute' onclick='muteVolume();'></button>
                            </div>
                        </div>
                    </li>
                {/if}
            {/foreach}
        </ul>
        <script>
            var player = document.getElementById('video-element');
            var btnPlayPause = document.getElementById('btnPlayPause');
            var btnMute = document.getElementById('btnMute');

            if (player != null) {
                playVideo();

            }

            function playVideo() {
                player.addEventListener('play', function() {
                    changeButtonType(btnPlayPause, 'pause');
                }, false);

                player.addEventListener('pause', function() {
                    changeButtonType(btnPlayPause, 'play');
                }, false);


                player.addEventListener('ended', function() {
                    this.pause();
                }, false);
            }

            function playPauseVideo() {
                if (player.paused || player.ended) {
                    changeButtonType(btnPlayPause, 'pause');
                    player.play();
                } else {
                    changeButtonType(btnPlayPause, 'play');
                    player.pause();
                }
            }

            function stopVideo() {
                player.pause();
                if (player.currentTime) player.currentTime = 0;
            }

            function muteVolume() {
                if (player.muted) {
                    // Change the button to a mute button
                    changeButtonType(btnMute, 'mute');
                    player.muted = false;
                } else {
                    // Change the button to an unmute button
                    changeButtonType(btnMute, 'unmute');
                    player.muted = true;
                }
            }

            function changeButtonType(btn, value) {
                btn.innerHTML = value;
                btn.className = value;
            }
        </script>
    </section>
{/if}
{if $page.page_name == 'index' && isset($items) && $items}
    <nav class="mlmr-home-pricing" aria-label="Yacht rigging costs">
        <h2>Estimate your yacht rigging costs</h2>
        <div class="mlmr-home-pricing-links">
            <a href="https://martinleaning.co.uk/content/27-how-much-does-it-cost-to-replace-standing-rigging">Standing rigging costs</a>
            <a href="https://martinleaning.co.uk/content/541-yacht-running-rigging-replacement-costs">Running rigging costs</a>
            <a href="https://martinleaning.co.uk/content/434-rigging-cost-guide">Find costs for your yacht</a>
            <a class="mlmr-home-inspection-price" href="https://martinleaning.co.uk/content/536-what-happens-during-a-yacht-rig-inspection">Rig inspections <strong>from £240</strong></a>
        </div>
    </nav>
{/if}
