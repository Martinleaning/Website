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
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2021 PrestaShop SA
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 * International Registered Trademark & Property of PrestaShop SA
 *}
<div class="footer-container {if $page.page_name == 'product'}custom-footer{/if}">
  <div class="container">
    <div class="row">
      {block name='hook_footer'}
        {hook h='displayFooter'}
      {/block}
    </div>
    <div class="row">
      {block name='hook_footer_after'}
        {hook h='displayFooterAfter'}
      {/block}
    </div>
    
  </div>
</div>
<div class="footer-container-bottom">
  <div class="container">
    <div class="row">
      {block name='copyright_link'}
        <div class="col-sm-12 col-md-6 revealOnScroll animated fadeInUp" data-animation="fadeInUp">
          <a class="_blank" href="http://www.prestashop.com" target="_blank">
            {l s='%copyright% %year% - Ecommerce software by %prestashop%' sprintf=['%prestashop%' => 'PrestaShop™', '%year%' => 'Y'|date, '%copyright%' => '©'] d='Shop.Theme.Global'}
          </a>
        </div>
        <div class="col-sm-12 col-md-6 revealOnScroll animated fadeInUp" data-animation="fadeInUp">
          <div class="footer-payment">
              <img src="{$urls.css_url|replace:'css/':''}img/payment_icons.png" width="228" height="25" alt="{l s='Payment' d='Shop.Theme.Actions'}" />
          </div>
        </div>
        {/block}
    </div>
  </div>
</div>
{literal}
<script>
(function () {
  // Only run on pages that include the placeholder
  if (!document.getElementById('rope-param-helper')) {
    return;
  }

  // Normalise "14.6", "14,6", "14.600m" -> "14.6"
  function parseNum(x) {
    if (!x) return "";
    var m = String(x).replace(',', '.').match(/(\d+(?:\.\d+)?)/);
    return m ? m[1] : "";
  }

  // Case-insensitive URL parameter getter
  function getParamInsensitive(name) {
    var search = window.location.search || "";
    if (!search || search.indexOf("?") === -1) return null;

    var params = new URLSearchParams(search);
    name = name.toLowerCase();
    var out = null;

    params.forEach(function (value, key) {
      if (out !== null) return;
      if (String(key).toLowerCase() === name) {
        out = value;
      }
    });

    return out;
  }

  function triggerAll(el) {
    ['change', 'input', 'keyup'].forEach(function (evtName) {
      try {
        var evt = new Event(evtName, { bubbles: true });
        el.dispatchEvent(evt);
      } catch (e) {
        // IE fallback
        var evtLegacy = document.createEvent('Event');
        evtLegacy.initEvent(evtName, true, true);
        el.dispatchEvent(evtLegacy);
      }
    });
  }

  function applyParamsOnce() {
    try {
      var diaRaw = getParamInsensitive('Diameter');
      var lenRaw = getParamInsensitive('Length');

      if (!diaRaw && !lenRaw) {
        // Nothing to do
        return true;
      }

      console.log('[ROPE PARAM] Diameter=', diaRaw, 'Length=', lenRaw);

      var sel = document.getElementById('dp_thickness_diameter');
      var inp = document.getElementById('dp_length');

      // If the DPF hasn't rendered yet, try again later
      if ((!sel && diaRaw) || (!inp && lenRaw)) {
        console.log('[ROPE PARAM] DPF fields not ready yet');
        return false;
      }

      // ---- DIAMETER -> match by TEXT, not value ----
      if (diaRaw && sel) {
        var dia = parseNum(diaRaw);
        var needle = dia.replace(/\.0+$/, ''); // 12.0 -> 12
        var targetOpt = null;

        Array.prototype.forEach.call(sel.options, function (opt) {
          var text = (opt.textContent || '')
            .replace(/\s+/g, ' ')
            .trim()
            .toLowerCase();

          if (
            text.indexOf(needle.toLowerCase() + 'mm') !== -1 ||
            text.indexOf(needle.toLowerCase() + ' mm') !== -1
          ) {
            targetOpt = opt;
          }
        });

        if (targetOpt) {
          if (sel.value !== targetOpt.value) {
            console.log(
              '[ROPE PARAM] setting diameter to option',
              targetOpt.value,
              targetOpt.textContent
            );
            sel.value = targetOpt.value; // e.g. "4" for 12mm
            triggerAll(sel);
          }
        } else {
          console.log('[ROPE PARAM] no matching diameter option for', dia);
        }
      }

      // ---- LENGTH -> dp_length input ----
      if (lenRaw && inp) {
        var len = parseNum(lenRaw);
        if (len) {
          console.log('[ROPE PARAM] setting length to', len);
          inp.value = len; // e.g. "14.6"
          triggerAll(inp);
        }
      }

      return true; // done, stop polling

    } catch (e) {
      console.error('[ROPE PARAM] error applying params', e);
      // try again on next tick in case it was timing-related
      return false;
    }
  }

  function startApplyLoop() {
    var tries = 0;
    var maxTries = 25; // ~5s at 200ms
    var timer = setInterval(function () {
      tries++;
      var done = applyParamsOnce();
      if (done || tries >= maxTries) {
        clearInterval(timer);
      }
    }, 200);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', startApplyLoop);
  } else {
    startApplyLoop();
  }
})();
</script>{/literal}
