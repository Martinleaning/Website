<form id="rig-form" method="get" action="{$selector_url|escape:'htmlall':'UTF-8'}">
  <div class="rigsel__card rigsel__grid rigsel__grid--3" style="margin-bottom:1rem">
    <div>
      <label class="rigsel__label">Manufacturer</label>
      <select name="manu" id="manu" class="rigsel__input" onchange="this.form.submit()">
        {foreach from=$manufacturers item=m}
          <option value="{$m|escape:'htmlall':'UTF-8'}" {if $m == $sel_manu}selected{/if}>{$m|escape:'htmlall':'UTF-8'}</option>
        {/foreach}
      </select>
    </div>
    <div>
      <label class="rigsel__label">Model</label>
      <select name="model" id="model" class="rigsel__input" onchange="this.form.submit()">
        {foreach from=$models item=mm}
          <option value="{$mm|escape:'htmlall':'UTF-8'}" {if $mm == $sel_model}selected{/if}>{$mm|escape:'htmlall':'UTF-8'}</option>
        {/foreach}
      </select>
    </div>
    <div>
      <label class="rigsel__label">Forestay length override (m) — optional</label>
      <input id="fst" name="fst" type="number" step="0.01" placeholder="e.g. 12.8" value="{$sel_fst|escape:'htmlall':'UTF-8'}" class="rigsel__input" />
    </div>
  </div>
</form>

<div class="rigsel__grid rigsel__grid--2">
  <div class="rigsel__card">
    <div class="rigsel__stack">
      <div class="rigsel__big" id="title">{if $boat_row}{$boat_row.manufacturer|escape} — {$boat_row.model|escape}{else}—{/if}</div>
      <span class="rigsel__pill rigsel__pill--muted" id="country">{if $boat_row && $boat_row.country}{$boat_row.country|escape}{else}—{/if}</span>
    </div>
    <div class="rigsel__hr"></div>
    <table class="rigsel__table">
      <tr><td class="rigsel__td rigsel__td--label">LOA (m)</td><td class="rigsel__td" id="loa">{if $calc && $calc.loa}{$calc.loa|escape}{else}—{/if}</td></tr>
      <tr><td class="rigsel__td rigsel__td--label">Wire size assumed</td><td class="rigsel__td" id="wire">{if $calc && $calc.wire_mm}{$calc.wire_mm|escape} mm{else}—{/if}</td></tr>
      <tr><td class="rigsel__td rigsel__td--label">Terminal mix</td><td class="rigsel__td" id="mix">{if $calc && $calc.terminal_mix}{$calc.terminal_mix|escape}{else}—{/if}</td></tr>
      <tr><td class="rigsel__td rigsel__td--label">Counts (swage / eye / T / fork / stemball / screws)</td><td class="rigsel__td" id="counts">{if $calc && $calc.counts}{$calc.counts|escape}{else}—{/if}</td></tr>
    </table>
    <div class="rigsel__hr"></div>
    <div>
      <div class="rigsel__muted" style="margin-bottom:.4rem">Furlex recommendation</div>
      <table class="rigsel__table">
        <tr><td class="rigsel__td rigsel__td--label">Forestay length used (m)</td><td class="rigsel__td" id="fst_used">{if $calc && $calc.fst_used}{$calc.fst_used|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">Series (by wire size)</td><td class="rigsel__td" id="fur_series">{if $calc && $calc.fur_series}{$calc.fur_series|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">Kit length option</td><td class="rigsel__td" id="fur_length">{if $calc && $calc.fur_length}{$calc.fur_length|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">Exact model</td><td class="rigsel__td" id="fur_model">{if $calc && $calc.fur_model}{$calc.fur_model|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">Buy on Martin Leaning</td><td class="rigsel__td"><a id="fur_link" class="rigsel__link" target="_blank" rel="noopener" href="{if $calc && $calc.fur_link}{$calc.fur_link|escape}{else}#{/if}">{if $calc && $calc.fur_series}Open {$calc.fur_series|escape} on Martin Leaning{else}—{/if}</a></td></tr>
      </table>
    </div>
  </div>

  <div class="rigsel__card">
    <div class="rigsel__big">Rigging cost (calc. ex VAT → inc VAT)</div>
    <div class="rigsel__hr"></div>
    <table class="rigsel__table">
      <thead><tr><th class="rigsel__th">Line</th><th class="rigsel__th">Qty</th><th class="rigsel__th">Unit £ ex</th><th class="rigsel__th">Subtotal £ ex</th></tr></thead>
      <tbody id="cost_lines">
        {if $calc && $calc.lines}
          {foreach from=$calc.lines item=l}
            <tr>
              <td class="rigsel__td rigsel__td--label">{$l.label|escape}</td>
              <td class="rigsel__td">{if $l.qty}{$l.qty|escape}{else}—{/if}</td>
              <td class="rigsel__td">£{if $l.unit}{$l.unit|escape}{else}—{/if}</td>
              <td class="rigsel__td rigsel__td--money">£{if $l.subtotal}{$l.subtotal|escape}{else}—{/if}</td>
            </tr>
          {/foreach}
        {else}
          <tr><td colspan="4" class="rigsel__td rigsel__muted">No cost data available.</td></tr>
        {/if}
      </tbody>
      <tfoot>
        <tr><td class="rigsel__td rigsel__td--label">Labour (min)</td><td class="rigsel__td" id="lb_min_h">{if $calc && $calc.lb_min_h}{$calc.lb_min_h|escape}{else}—{/if}</td><td class="rigsel__td" id="lb_rate">{if $calc && $calc.lab_rate}{$calc.lab_rate|escape}{else}—{/if}</td><td class="rigsel__td rigsel__td--money" id="lb_min">{if $calc && $calc.lb_min}{$calc.lb_min|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">Labour (max)</td><td class="rigsel__td" id="lb_max_h">{if $calc && $calc.lb_max_h}{$calc.lb_max_h|escape}{else}—{/if}</td><td class="rigsel__td" id="lb_rate2">{if $calc && $calc.lab_rate}{$calc.lab_rate|escape}{else}—{/if}</td><td class="rigsel__td rigsel__td--money" id="lb_max">{if $calc && $calc.lb_max}{$calc.lb_max|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">TOTAL ex-VAT (min)</td><td class="rigsel__td"></td><td class="rigsel__td"></td><td class="rigsel__td rigsel__td--money" id="ex_min">{if $calc && $calc.ex_min}{$calc.ex_min|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">TOTAL ex-VAT (max)</td><td class="rigsel__td"></td><td class="rigsel__td"></td><td class="rigsel__td rigsel__td--money" id="ex_max">{if $calc && $calc.ex_max}{$calc.ex_max|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">TOTAL inc-VAT (min)</td><td class="rigsel__td"></td><td class="rigsel__td"></td><td class="rigsel__td rigsel__td--money" id="inc_min">{if $calc && $calc.inc_min}{$calc.inc_min|escape}{else}—{/if}</td></tr>
        <tr><td class="rigsel__td rigsel__td--label">TOTAL inc-VAT (max)</td><td class="rigsel__td"></td><td class="rigsel__td"></td><td class="rigsel__td rigsel__td--money" id="inc_max">{if $calc && $calc.inc_max}{$calc.inc_max|escape}{else}—{/if}</td></tr>
      </tfoot>
    </table>
    <div class="rigsel__muted" style="margin-top:.5rem">Assumptions: wire waste 10%, labour £80/hr, VAT 20%.</div>
  </div>
</div>
