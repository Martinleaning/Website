
<div class="wrap">
  <h1>Rigging Selector <span class="pill">UK boats since 1970</span></h1>
  <div class="card grid grid-3" style="margin-bottom:16px">
    <div><label>Manufacturer</label><select id="manu"></select></div>
    <div><label>Model</label><select id="model"></select></div>
    <div><label>Forestay length override (m) — optional</label><input id="fst" type="number" step="0.01" placeholder="e.g. 12.8" /></div>
  </div>
  <div class="grid grid-2">
    <div class="card">
      <div class="stack"><div class="big" id="title">—</div><span class="pill" id="country">—</span></div>
      <div class="hr"></div>
      <table>
        <tr><td class="label">LOA (m)</td><td class="value" id="loa">—</td></tr>
        <tr><td class="label">LWL (m)</td><td class="value" id="lwl">—</td></tr>
        <tr><td class="label">Beam (m)</td><td class="value" id="beam">—</td></tr>
        <tr><td class="label">Displacement (kg)</td><td class="value" id="disp">—</td></tr>
        <tr><td class="label">Rig type</td><td class="value" id="rig">—</td></tr>
        <tr><td class="label">Keel type</td><td class="value" id="keel">—</td></tr>
        <tr><td class="label">Wire size assumed</td><td class="value" id="wire">—</td></tr>
        <tr><td class="label">Terminal mix</td><td class="value" id="mix">—</td></tr>
        <tr><td class="label">Counts (swage / eye / T / fork / stemball / screws)</td><td class="value" id="counts">—</td></tr>
      </table>
      <div class="hr"></div>
      <div>
        <div class="muted" style="margin-bottom:6px">Furlex recommendation</div>
        <table>
          <tr><td class="label">Forestay length used (m)</td><td class="value" id="fst_used">—</td></tr>
          <tr><td class="label">Series (by wire size)</td><td class="value" id="fur_series">—</td></tr>
          <tr><td class="label">Kit length option</td><td class="value" id="fur_length">—</td></tr>
          <tr><td class="label">Exact model</td><td class="value" id="fur_model">—</td></tr>
          <tr><td class="label">Buy on Martin Leaning</td><td class="value"><a id="fur_link" class="link" target="_blank" rel="noopener">—</a></td></tr>
        </table>
      </div>
    </div>
    <div class="card">
      <div class="big">Rigging cost (calc. ex VAT → inc VAT)</div>
      <div class="hr"></div>
      <table>
        <thead><tr><th>Line</th><th>Qty</th><th>Unit £ ex</th><th>Subtotal £ ex</th></tr></thead>
        <tbody id="cost_lines"></tbody>
        <tfoot>
          <tr><td class="label">Labour (min)</td><td id="lb_min_h">—</td><td id="lb_rate">—</td><td class="money" id="lb_min">—</td></tr>
          <tr><td class="label">Labour (max)</td><td id="lb_max_h">—</td><td id="lb_rate2">—</td><td class="money" id="lb_max">—</td></tr>
          <tr><td class="label">TOTAL ex-VAT (min)</td><td></td><td></td><td class="money" id="ex_min">—</td></tr>
          <tr><td class="label">TOTAL ex-VAT (max)</td><td></td><td></td><td class="money" id="ex_max">—</td></tr>
          <tr><td class="label">TOTAL inc-VAT (min)</td><td></td><td></td><td class="money" id="inc_min">—</td></tr>
          <tr><td class="label">TOTAL inc-VAT (max)</td><td></td><td></td><td class="money" id="inc_max">—</td></tr>
        </tfoot>
      </table>
      <div class="muted" style="margin-top:8px">Assumptions: wire waste 10%, labour £80/hr, VAT 20%.</div>
    </div>
  </div>
</div>
<script>window.RIG_BASE = '{$rig_base|escape:'javascript'}';</script>
