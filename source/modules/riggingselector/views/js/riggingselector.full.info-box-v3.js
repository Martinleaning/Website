/* RS: bootstrap globals */
var ENQUIRY_URL = (typeof window !== 'undefined' && window.ENQUIRY_URL) ? window.ENQUIRY_URL : '/content/435-rigging-replacement-enquiry-form';
/*! Rigging Selector — UI tidy-ups (2025-11-04, rev per user) */

/* === Hard kill for unwanted H2 headings === */
(function(){
  function killH2s(root){
    try {
      var scope = root || document;
      var hs = scope.querySelectorAll ? scope.querySelectorAll('h2') : [];
      for (var i=0;i<hs.length;i++){
        var t = (hs[i].textContent||'').trim();
        if (
          t === 'STANDING RIGGING, RUNNING RIGGING AND DECK HARDWARE INDICATIVE COSTS' ||
          /^Indicative\s+Standing\s+Rigging,\s+Running\s+Rigging\s+and\s+Deck\s+Hardware\s+Costs$/i.test(t)
        ){
          try { hs[i].parentNode && hs[i].parentNode.removeChild(hs[i]); } catch(_e){}
        }
      }
    } catch(_e) {}
  }
  // initial pass
  try { killH2s(document); }catch(_e){}
  // hook DOMContentLoaded
  try {
    if (document.readyState === 'loading'){
      document.addEventListener('DOMContentLoaded', function(){ try{ killH2s(document); }catch(_e){} }, {once:true});
    }
  }catch(_e){}
  // observe for re-insertions
  try {
    var mo = new MutationObserver(function(muts){
      for (var m=0;m<muts.length;m++){
        var n = muts[m].addedNodes || [];
        for (var k=0;k<n.length;k++){
          if (n[k] && n[k].nodeType === 1){ killH2s(n[k]); }
        }
      }
    });
    mo.observe(document.documentElement || document.body, {subtree:true, childList:true});
  }catch(_e){}
})();
;(function(){
  
// ===== RS PATCH: robust placeholder detection =====
function __rs_isPlaceholderVal(v){
  try{
    var s = (''+(v||'')).trim().toLowerCase().replace(/\u2013|\u2014/g,'-');
    return (!s) || s==='-' || s==='name' || s==='manufacturer' || s==='model' ||
           /^select\b/.test(s) || s==='a manufacturer/model' || s==='a manufacture/model';
  }catch(_e){ return true; }
}
'use strict';

// RS_TEXT: centralised copy for top headings and paragraphs.
// Defaults here can be overridden by rs-text.json at runtime.
var RS_TEXT = {
  intro_flat_long: 'If you would like a detailed estimate of costs for your yacht, please press REQUEST ESTIMATE.',
  intro_flat_short: 'If you would like a detailed estimate, please press REQUEST ESTIMATE.',
  intro_dynamic: 'If your yacht manufacturer or model is not listed, press REQUEST ESTIMATE.',
  h2_main: 'STANDING RIGGING, RUNNING RIGGING AND DECK HARDWARE INDICATIVE COSTS',
  tip_plain: 'Click on the options Include in estimate in each section if you want additional items such as a replacement Furler, Kicker or rope splicing added to your estimate.  The default suggestions shown are based on average usage.',
  disc_main: 'All dimensions and prices shown here are indicative only and serve as a guide; they should be verified for your specific yacht.',
  select_line: 'Select the Manufacturer and Model of your yacht to see indicative rigging and deck hardware costs. '
};

/* RS TEXT STATIC v2 (externalised copy via RS_TEXT + optional rs-text.json overrides) */
(function(){
  try{
    function apply(){
      var scope = document.querySelector('.riggingselector-scope') || document;
      var isFlat = (window.__RS_IS_FLAT === true);
      var topLeft = scope.querySelector('.rs-top-left') || scope;

      var h2 = topLeft.querySelector('.rs-h2') || topLeft.querySelector('h2');
      if (h2 && typeof RS_TEXT !== 'undefined' && RS_TEXT.h2_main){
        h2.innerHTML = RS_TEXT.h2_main;
      }


      var intro = topLeft.querySelector('.rs-top-intro');
      if (intro && typeof RS_TEXT !== 'undefined'){
        var text = '';
        var extra = isFlat ? RS_TEXT.intro_flat_long : RS_TEXT.intro_dynamic;
        if (extra){
          text = extra;
        }
        intro.innerHTML = text;
      }

      var tip  = topLeft.querySelector('.rs-top-tip');
      if (tip && typeof RS_TEXT !== 'undefined' && RS_TEXT.tip_plain){
        tip.innerHTML = RS_TEXT.tip_plain;
      }

      var disc = topLeft.querySelector('.rs-top-disclaimer');
      if (disc && typeof RS_TEXT !== 'undefined' && RS_TEXT.disc_main){
        disc.innerHTML = RS_TEXT.disc_main;
      }
    }

    function loadOverridesAndApply(){
      // Static yacht pages receive rs-text.json inline from PHP so text is
      // available before the selector's first render. This avoids a later
      // copy update changing row/heading geometry after paint.
      try {
        var embeddedText = document.getElementById('rs-server-text-data');
        if (embeddedText && embeddedText.textContent) {
          var embeddedOverrides = JSON.parse(embeddedText.textContent);
          if (embeddedOverrides) {
            for (var ek in embeddedOverrides) {
              if (Object.prototype.hasOwnProperty.call(embeddedOverrides, ek)) {
                RS_TEXT[ek] = embeddedOverrides[ek];
              }
            }
          }
          apply();
          return;
        }
      } catch(_e) {}

      var jsonUrl;
      try{
        var scripts = document.getElementsByTagName('script') || [];
        for (var i = scripts.length - 1; i >= 0; i--){
          var src = scripts[i].src || '';
          if (src.indexOf('riggingselector.full.js') !== -1){
            jsonUrl = src.replace('riggingselector.full.js', 'rs-text.json');
            break;
          }
        }
      }catch(_e){}
      if (!jsonUrl){
        jsonUrl = '/modules/riggingselector/views/js/rs-text.json';
      }

      if (typeof fetch === 'function'){
        fetch(jsonUrl)
          .then(function(r){ if (!r || !r.ok) return null; return r.json(); })
          .then(function(over){
            if (over){
              for (var k in over){
                if (Object.prototype.hasOwnProperty.call(over, k)){
                  RS_TEXT[k] = over[k];
                }
              }
            }
            apply();
          })["catch"](function(e){
            if (window.console && console.warn){ console.warn('[RS TEXT] JSON override failed', e); }
            apply();
          });
      } else {
        apply();
      }
    }

    if (document.readyState === 'loading'){
      document.addEventListener('DOMContentLoaded', loadOverridesAndApply, {once:true});
    } else {
      loadOverridesAndApply();
    }
  }catch(e){
    if (window.console && console.warn){ console.warn('[RS TEXT STATIC] error', e); }
  }
})();;



/* RS PRICING LOADER v4 (JSON -> mutate tables + re-render + verbose logs) */
(function(){
  try {
    // On static yacht CMS pages pricing is embedded by PHP and consumed by
    // the main selector defaults below. Do not fetch/rerender pricing later.
    if (document.getElementById('rs-server-pricing-data')) {
      window.__RS_PRICING_EMBEDDED = true;
      return;
    }

    var PRICING_URLS = [
      '/modules/riggingselector/views/js/pricing.json'
    ];

    function applyPricing(p){
      if (!p) { console.warn('[RS PRICING] No JSON payload'); return false; }
      try{
        // VAT/LABOUR — try direct assign (var), else fallback to window.*
        if (typeof p.VAT === 'number'){
          try { VAT = p.VAT; } catch(_e){ window.VAT = p.VAT; }
        }
        if (typeof p.LABOUR === 'number'){
          try { LABOUR = p.LABOUR; } catch(_e){ window.LABOUR = p.LABOUR; }
        }

        // Tables — prefer in-place mutation to cope with const/closed-over refs
        ['WIRE','SWAGE','RIGSCREW','EYE','TTERM','FORK','STBALL'].forEach(function(k){
          if (!p[k]) return;
          try {
            if (typeof window[k] === 'object' && window[k] !== null){
              // mutate keys in place
              var target = window[k];
              // wipe then copy to avoid residual keys
              Object.keys(target).forEach(function(key){ delete target[key]; });
              Object.keys(p[k]).forEach(function(key){ target[key] = p[k][key]; });
            } else {
              // no target found, set new
              window[k] = p[k];
            }
          } catch(e){ console.warn('[RS PRICING] Failed applying table', k, e); }
        });

        // Fire a custom event for any listeners
        try {
          document.dispatchEvent(new CustomEvent('rs:pricing-applied', {detail:{source:'json', payload:p}}));
        } catch(_e){}
        return true;
      }catch(e){
        console.warn('[RS PRICING] apply failed', e);
        return false;
      }
    }

    function rerender(){
      try {
        if (typeof window.renderAll      === 'function') { window.renderAll();      return; }
        if (typeof window.__rs_renderAll === 'function') { window.__rs_renderAll(); return; }
        if (typeof window.__RS_RERENDER  === 'function') { window.__RS_RERENDER();  return; }
        if (typeof window.rsRenderAll    === 'function') { window.rsRenderAll();    return; }
        // Fallbacks
        var manu  = document.querySelector('.rs-topbar select, .rs-manufacturer select');
        var model = document.querySelector('.rs-model select, .rs-topbar .rs-model select');
        if (manu)  manu.dispatchEvent(new Event('change', {bubbles:true}));
        if (model) model.dispatchEvent(new Event('change', {bubbles:true}));
        var out = document.getElementById('rs-output') || document.querySelector('.riggingselector-scope');
        if (out) out.setAttribute('data-rs-refresh', String(Date.now()));
      } catch(e){
        console.warn('[RS PRICING] refresh failed', e);
      }
    }

    function tryFetch(urls){
      if (!urls || !urls.length) { console.warn('[RS PRICING] no URLs to fetch'); return; }
      var u = urls[0];
      function onOk(j){ if (applyPricing(j)) setTimeout(rerender, 0); else console.warn('[RS PRICING] JSON applied=false'); }
      function onFail(err){ console.warn('[RS PRICING] fetch fail', u, err||''); tryFetch(urls.slice(1)); }

      if (typeof fetch === 'function'){
        fetch(u, {cache:'no-store'}).then(function(r){
          if (!r.ok) throw new Error('HTTP ' + r.status);
          return r.json();
        }).then(onOk).catch(onFail);
      } else {
        try {
          var x = new XMLHttpRequest();
          x.open('GET', u + (u.indexOf('?')>-1 ? '&' : '?') + 'ts=' + Date.now(), true);
          x.onreadystatechange = function(){
            if (x.readyState === 4){
              if (x.status >=200 && x.status < 300){
                try { onOk(JSON.parse(x.responseText)); } catch(_e){ onFail('parse'); }
              } else { onFail('status ' + x.status); }
            }
          };
          x.send();
        } catch(_e){ onFail('xhr'); }
      }
    }

    // Kick off fetch
    setTimeout(function(){ tryFetch(PRICING_URLS); }, 0);
  } catch(e){ console.warn('[RS PRICING] loader error', e); }
})();



/* Legacy pricing loaders v3/v2 removed in v1.6.4; v4 above is authoritative. */

  var BOATS_URL = '/modules/riggingselector/views/data/boats.json?v=20261210-r16combined';


  // === Standing-rigging benchmark override ===
  // Looks for /modules/riggingselector/views/data/rigging-benchmarks.json
  // If a matching manufacturer+model exists, we use its standing_rigging_cost_ex_vat figure instead of the calculated range.
  var BENCHMARKS_URL = '/modules/riggingselector/views/data/rigging-benchmarks.json';
  var RS_BENCHMARKS = null;
  var RS_BENCHMARKS_MAP = null;

  function rs_normKey(s){
    return (s||'').toString().toLowerCase().replace(/\s+/g,' ').trim();
  }
  function rs_buildBenchMap(arr){
    var map = {};
    try{
      for (var i=0;i<(arr||[]).length;i++){
        var it = arr[i] || {};
        var k = rs_normKey(it.manufacturer) + '|' + rs_normKey(it.model);
        if (!k || k==='|') continue;
        map[k] = it;
      }
    }catch(_e){}
    return map;
  }
  function rs_loadBenchmarks(){
    if (RS_BENCHMARKS_MAP) return Promise.resolve(RS_BENCHMARKS_MAP);
    if (rs_loadBenchmarks._p) return rs_loadBenchmarks._p;

    // Static yacht pages receive the small benchmark file inline. Build the
    // lookup synchronously so the first table render already has final values.
    try {
      var embeddedBench = document.getElementById('rs-server-benchmarks-data');
      if (embeddedBench && embeddedBench.textContent) {
        var embeddedArr = JSON.parse(embeddedBench.textContent);
        RS_BENCHMARKS = Array.isArray(embeddedArr) ? embeddedArr : [];
        RS_BENCHMARKS_MAP = rs_buildBenchMap(RS_BENCHMARKS);
        window.__RS_BENCHMARKS_EMBEDDED = true;
        return Promise.resolve(RS_BENCHMARKS_MAP);
      }
    } catch(_e) {}

    // Try localStorage cache first (fast restore on back/forward + repeat visits)
    try{
      var LS_KEY = 'riggingselector.benchmarks.cache.v1';
      var TTL_MS = 7 * 24 * 60 * 60 * 1000;
      var raw = localStorage.getItem(LS_KEY);
      if (raw){
        var cached = JSON.parse(raw);
        if (cached && cached.ts && (Date.now() - cached.ts) < TTL_MS && Array.isArray(cached.data)){
          RS_BENCHMARKS = cached.data;
          RS_BENCHMARKS_MAP = rs_buildBenchMap(RS_BENCHMARKS);
        }
      }
    }catch(_e){}

    // Always attempt a refresh fetch (but don't block initial render if cache exists)
    rs_loadBenchmarks._p = fetch(BENCHMARKS_URL, {cache:'no-cache'})
      .then(function(r){ return (r && r.ok) ? r.json() : []; })
      .then(function(arr){
        RS_BENCHMARKS = Array.isArray(arr) ? arr : [];
        RS_BENCHMARKS_MAP = rs_buildBenchMap(RS_BENCHMARKS);
        try{
          localStorage.setItem('riggingselector.benchmarks.cache.v1', JSON.stringify({ts: Date.now(), data: RS_BENCHMARKS}));
        }catch(_e){}
        return RS_BENCHMARKS_MAP;
      })
      .catch(function(_e){
        // If we already have a cache-derived map, keep it
        if (RS_BENCHMARKS_MAP) return RS_BENCHMARKS_MAP;
        RS_BENCHMARKS = [];
        RS_BENCHMARKS_MAP = {};
        return RS_BENCHMARKS_MAP;
      });

    return rs_loadBenchmarks._p;
  }
  function rs_getBenchmark(manufacturer, model){
    var k = rs_normKey(manufacturer) + '|' + rs_normKey(model);
    return (RS_BENCHMARKS_MAP && RS_BENCHMARKS_MAP[k]) ? RS_BENCHMARKS_MAP[k] : null;
  }



  (function injectStyles(){
    var css = `
      .riggingselector-scope{font-family:inherit}
      /* Layout width & centering */
      .riggingselector-scope{max-width:100%;margin:0;width:100%}
      @media (min-width: 1200px){ .riggingselector-scope{width:100%} }

      /* Top search row */
      .rs-row{display:flex;flex-wrap:wrap;gap:1rem;align-items:center;margin-bottom:.75rem;justify-content:flex-start}
      .riggingselector-scope > .rs-row,
      .riggingselector-scope > .rs-top-helper{padding-left:0;padding-right:0}
      .rs-field{display:flex;flex-direction:row;align-items:center;gap:8px;min-width:260px}
      .rs-label{font-weight:600;margin:0 8px 0 0}
      .rs-input{min-width:260px;padding:.45rem .55rem;border:1px solid #ddd;border-radius:6px;background:#fff}
      .rs-row .rs-input{text-align:left;text-align-last:left}
      .rs-row .rs-input option[disabled][hidden]{color:#888}
      .rs-actions{margin-left:auto;display:flex;align-items:flex-end;justify-content:flex-end}
      .riggingselector-scope .rs-actions--bottom{
        box-sizing:border-box!important;
        position:static!important;
        display:flex!important;
        float:none!important;
        clear:both!important;
        width:100%!important;
        min-height:48px!important;
        justify-content:flex-end!important;
        align-items:center!important;
        margin:18px 0 8px!important;
        padding:12px 15px 0!important;
        visibility:visible!important;
        opacity:1!important;
        border-top:1px solid #dce6eb!important;
      }
      .riggingselector-scope .rs-actions--bottom .rs-request-btn--bottom{
        position:static!important;
        display:inline-flex!important;
        float:none!important;
        visibility:visible!important;
        opacity:1!important;
        min-width:165px!important;
        align-items:center!important;
        justify-content:center!important;
        margin:0!important;
        transform:none!important;
      }
      /* Request Estimate button: base on bonsearch, recoloured */
      .rs-request-btn{
        display:inline-block; font-weight:400; text-decoration:none; border:1px solid transparent;
        padding:.55rem 1rem; border-radius:8px; background-color:#40ccff; color:#fff;
        box-shadow:0 1px 1px rgba(0,0,0,.04), 0 2px 4px rgba(0,0,0,.06);
        transition:filter .15s ease, transform .05s ease;
       text-transform: uppercase; text-shadow: 2px 2px 3px #00000040; }
      .rs-request-btn:hover{ background-color:#336796; color:#fff }
      .rs-request-btn:active{ transform:translateY(1px) }

      /* Flat yacht pages: H1 and estimate button on one clean row */
      .page-header.rs-page-header-with-estimate{
        box-sizing:border-box!important;
        margin:0 0 6px!important;
        padding:10px 14px!important;
        min-height:0!important;
        background:#efefef!important;
        border:1px solid #ddd!important;
      }
      .page-header.rs-page-header-with-estimate .rs-h1-row{
        display:flex!important;
        align-items:center!important;
        justify-content:space-between!important;
        gap:18px!important;
        width:100%!important;
      }
      .page-header.rs-page-header-with-estimate .rs-h1-row h1{
        margin:0!important;
        padding:0!important;
        flex:1 1 auto!important;
        min-width:0!important;
        background:transparent!important;
      }
      .page-header.rs-page-header-with-estimate .rs-request-btn--page-header{
        position:static!important;
        flex:0 0 auto!important;
        align-self:center!important;
        margin:0 0 0 auto!important;
        padding:6px 14px!important;
        min-height:30px!important;
        height:auto!important;
        transform:none!important;
        white-space:nowrap!important;
      }
      @media (max-width:600px){
        .page-header.rs-page-header-with-estimate .rs-h1-row{
          flex-wrap:wrap!important;
        }
        .page-header.rs-page-header-with-estimate .rs-request-btn--page-header{
          margin:0 0 0 auto!important;
        }
      }

      .riggingselector-scope .rs-top-tip{display:none!important}
#rs-output .rs-top-tip{display:block!important}
      .rs-top-tip{padding:calc(.5rem - 3px) 0 .75rem 16px}
      .rs-top-intro{margin:6px 0 6px;font-size:inherit;opacity:.95}
.rs-top-disclaimer{margin:0 0 12px;font-size:inherit;opacity:.85}
/* .rs-top-helper deprecated */

      /* MLMR_FLAT_INTRO_SPACING */
      @media (min-width:601px){
        .rs-model-copy--intro{
          margin-top:4px!important;
          margin-bottom:12px!important;
          padding-right:190px;
        }
      }
      @media (max-width:600px){
        .rs-model-copy--intro{
          margin-top:8px!important;
          padding-right:0;
        }
      }
      /* Cards (reduced vertical spacing to ~15px) */
      .rs-card{margin:5px 0;padding:16px;border:1px solid #eee;border-radius:10px;background:#fff}
      .rs-card.rs-grid{display:grid;grid-template-columns:minmax(220px,0.55fr) 1.45fr;gap:12px}
      @media (max-width: 900px){ .rs-card.rs-grid{grid-template-columns:1fr} }

      /* Yacht model summary: heading/Production, then full-width unique copy,
         then the specification table. Other cards retain the standard grid. */
      .rs-card.rs-grid.rs-boat-summary{grid-template-columns:1fr;gap:10px}
      .rs-boat-summary .rs-col1{width:100%}
      .rs-boat-summary .rs-col1 .rs-sub, .rs-boat-summary > .rs-sub{margin:4px 0 0;color:#666}
      .rs-boat-summary .rs-model-copy{margin:0;max-width:none;line-height:1.5;color:inherit}
      .rs-boat-summary .rs-col2{width:100%;gap:0}
      .rs-boat-summary .rs-col2-head:empty{display:none}

      .rs-col1 h3{margin:0 0 2px;font-size:1.15rem}
      .rs-col1 .rs-sub{margin:4px 30px 0 0;color:#666}
      .rs-col2{display:flex;flex-direction:column;gap:8px}
      .rs-col2-head{display:flex;justify-content:flex-end;gap:12px;align-items:center;flex-wrap:wrap}
      .rs-card-body{width:100%}
      .rs-card.rs-standing-rigging .rs-col2{
        padding-top:7px;
      }

      /* H4 spacing increased 8px → 12px */
      .rs-card .rs-card-body > h4{margin:0 0 12px;font-size:1rem}

      /* Inline rows & grids for headings */
      .rs-h4row{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:0 0 12px}
      .rs-h4row h4{margin:0}

      /* Three-column H4 row for Mast & Boom (left: Mast, middle: Boom, right: toggle) */
      .rs-h4row-3{display:grid;grid-template-columns:1fr 1fr auto;align-items:center;column-gap:12px;margin:0 0 12px}
      .rs-h4row-3 h4{margin:0}
      .rs-h4row-3 h4:nth-child(1){text-align:left}
      /* Align Boom H4 to the left edge of its table/column */
      .rs-h4row-3 h4:nth-child(2){text-align:left}

      /* Two-column body layout for Mast & Boom tables */
      .rs-two{display:grid;grid-template-columns:1fr 1fr;gap:12px}
      @media (max-width:900px){ .rs-two{grid-template-columns:1fr} }

      /* Include in estimate */
      .rs-est-ctl{font-size:.95em;opacity:.95;display:inline-flex;align-items:center;gap:8px}
      .rs-est-ctl label{display:inline-flex;align-items:center;gap:6px;margin:0}
      .rs-est-ctl input.rs-est{margin:0}
      .rs-est-price{font-weight:700}

      /* Tables */
      .rs-table{width:100%;border-collapse:separate;border-spacing:0 0}
      .rs-table thead th{font-weight:700;text-align:left;border-bottom:1px solid #eee;padding:.55rem .45rem}
      .rs-table tbody td{padding:.6rem .45rem;border-bottom:1px solid #f3f3f3}
      .rs-table a{text-decoration:none}
      /* Measurement guidance following standing-rigging tables. */
      .rs-standing-rigging .rs-card-body > .rs-table + .rs-sub{margin-top:10px}

      /* Link colours (module scope), excluding primary buttons */
      .riggingselector-scope a:not(.rs-request-btn):link,
      .riggingselector-scope a:not(.rs-request-btn):visited{ color:#40ccFF !important; font-weight: 400; }
      .riggingselector-scope a:not(.rs-request-btn):hover,
      .riggingselector-scope a:not(.rs-request-btn):focus{ color:#0a58ca !important; }
      .riggingselector-scope a:not(.rs-request-btn):active{ color:#0a4fb3 !important; }

      /* Cost lines */
      .rs-cost-line{margin:0 0 8px}
      .rs-cost-line--ex{color:#666;font-weight:400}
    
      .riggingselector-scope .rs-cost-line--inc{ font-weight:700 }

      .riggingselector-scope .rs-card .rs-cost-line{ margin:0 10 0 0; padding-left:.45rem }

      .rs-actions--bottom{ margin-top:10px; justify-content:flex-end }

      .riggingselector-scope .rs-label{ text-align:left; min-width:9px; font-weight:600 }

      .riggingselector-scope .rs-card{ margin: 0px; }

@media (min-width: 601px) {
    .rs-top-right .rs-request-btn {
        margin-top: 0;
        text-transform: uppercase;
    }
}

@media (max-width: 600px) {
    .rs-top-left .rs-request-btn {
        float: right;
        margin-left: 8px;
        display: inline-block;
        text-transform: uppercase;
    }
}
`;
    var s=document.createElement('style'); s.textContent=css; document.head.appendChild(s);
  })();

  var CURRENCY = Intl.NumberFormat('en-GB', {style:'currency', currency:'GBP'});

  var __RS_SERVER_PRICING = null;
  try {
    var __rsPricingNode = document.getElementById('rs-server-pricing-data');
    if (__rsPricingNode && __rsPricingNode.textContent) {
      __RS_SERVER_PRICING = JSON.parse(__rsPricingNode.textContent);
    }
  } catch(_e) { __RS_SERVER_PRICING = null; }

  var VAT=(__RS_SERVER_PRICING && typeof __RS_SERVER_PRICING.VAT==='number') ? __RS_SERVER_PRICING.VAT : 0.20;
  var LABOUR=(__RS_SERVER_PRICING && typeof __RS_SERVER_PRICING.LABOUR==='number') ? __RS_SERVER_PRICING.LABOUR : 80;
  var WIRE=(__RS_SERVER_PRICING && __RS_SERVER_PRICING.WIRE) ? __RS_SERVER_PRICING.WIRE : {3:1.408,4:2.574,5:4.004,6:5.72,7:7.766,8:9.812,10:13.22,12:19,14:21,16:30.16};
  var SWAGE=(__RS_SERVER_PRICING && __RS_SERVER_PRICING.SWAGE) ? __RS_SERVER_PRICING.SWAGE : {3:5.50,4:7.00,5:8.50,6:10.00,7:11.50,8:13.00,10:16.00,12:19.00};
  var RIGSCREW=(__RS_SERVER_PRICING && __RS_SERVER_PRICING.RIGSCREW) ? __RS_SERVER_PRICING.RIGSCREW : {3:64.47,4:63.91,5:69.53,6:90.21,7:107.24,8:132.76,10:180.21,12:314.83,14:340.66};
  var EYE=(__RS_SERVER_PRICING && __RS_SERVER_PRICING.EYE) ? __RS_SERVER_PRICING.EYE : {2.5:9.56,3:8.03,4:7.95,5:10.00,6:14.18,7:14.85,8:24.29,10:34.43,12:54.67};
  var TTERM=(__RS_SERVER_PRICING && __RS_SERVER_PRICING.TTERM) ? __RS_SERVER_PRICING.TTERM : {3:10.00,4:15.34,5:20.43,6:30.27,7:46.00,8:52.84,10:91.21};
  var FORK=(__RS_SERVER_PRICING && __RS_SERVER_PRICING.FORK) ? __RS_SERVER_PRICING.FORK : {2.5:33.25,3:18.03,4:18.63,5:18.63,6:18.95,7:32.42,8:46.38,10:61.68,12:108.96};
  var STBALL=(__RS_SERVER_PRICING && __RS_SERVER_PRICING.STBALL) ? __RS_SERVER_PRICING.STBALL : {3:44.16,4:22.00,5:16.74,6:26.26,7:32.00,8:53.90,10:84.38,12:154.40};

  var COUNTRY_CODES = { 'FR':'France','GB':'United Kingdom','UK':'United Kingdom','DE':'Germany','CH':'Switzerland', 'IT':'Italy','SE':'Sweden','NO':'Norway','FI':'Finland','ES':'Spain','PT':'Portugal', 'NL':'Netherlands','BE':'Belgium','DK':'Denmark','IE':'Ireland','US':'United States', 'CA':'Canada','AU':'Australia','NZ':'New Zealand', 'Slovenia':'Slovenia' };
  function decodeCountry(v){
    if (!v) return '—';
    var s = String(v).trim();
    if (s.length===2){ var up = s.toUpperCase(); if (COUNTRY_CODES[up]) return COUNTRY_CODES[up]; }
    return s;
  }


  function isSelected(b){ return !!(b && b.manufacturer); }

  function nearest(tbl,d){ if(d in tbl) return tbl[d]; var ks=Object.keys(tbl).map(Number),best=ks[0],gap=Math.abs(d-best); for(var i=1;i<ks.length;i++){var k=ks[i],g=Math.abs(d-k); if(g<gap||(g===gap&&k>best)){best=k;gap=g;}} return tbl[best]; }
  function norm(s){ return (s==null?'':String(s)).replace(/\\s+/g,' ').trim(); }
  function lc(s){ return norm(s).toLowerCase(); }
  function qs(sel,root){ return (root||document).querySelector(sel); }
  function el(tag, cls){ var n=document.createElement(tag); if (cls) n.className=cls; return n; }
  function toNum(x){ if (x==null) return null; if (typeof x==='number') return isFinite(x)?x:null; var m=String(x).replace(/,/g,'').match(/-?\\d+(\\.\\d+)?/); return m?parseFloat(m[0]):null; }
  function pickCI(obj, keys) {
  if (!obj || !keys) return undefined;
  for (var i = 0; i < keys.length; i++) {
    var k = keys[i];
    if (Object.prototype.hasOwnProperty.call(obj, k) && obj[k] !== undefined && obj[k] !== null && obj[k] !== "") {
      return obj[k];
    }
    var found = Object.keys(obj).find(function(ok){ return ok.toLowerCase() === String(k).toLowerCase(); });
    if (found && obj[found] !== undefined && obj[found] !== null && obj[found] !== "") return obj[found];
  }
  return undefined;
}
  function getPath(obj, path){
    var cur=obj;
    for (var i=0;i<path.length;i++){
      if (!cur || typeof cur!=='object') return undefined;
      var key=path[i];
      if (key in cur){ cur=cur[key]; continue; }
      var low=String(key).toLowerCase(), found=false;
      for (var k in cur){
        if (!Object.prototype.hasOwnProperty.call(cur,k)) continue;
        if (String(k).toLowerCase()===low){ cur=cur[k]; found=true; break; }
      }
      if (!found) return undefined;
    }
    return cur;
  }
  function getFirstPath(obj, paths){ for (var i=0;i<paths.length;i++){ var v=getPath(obj, paths[i]); if (v!=null) return v; } }
  function cellLink(label, url){
    var text = norm(label||'') || '\—';
    if (url && norm(url)){ var a=el('a'); a.href=url; a.target='_blank'; a.rel='noopener'; a.textContent=text; return a; }
    var s=el('span'); s.textContent=text; return s;
  }
  function dedupeSorted(arr){
    var seen=Object.create(null), out=[];
    for (var i=0;i<arr.length;i++){ var v=norm(arr[i]); if(!v) continue; var k=lc(v); if(!seen[k]){seen[k]=1; out.push(v); } }
    out.sort(function(a,b){ return a.localeCompare(b); }); return out;
  }
  function rigType(s){ s=(s||'').toLowerCase(); if (s.includes('fraction')) return 'fractional'; if (s.includes('masthead')) return 'masthead'; return 'unknown'; }
  function num(x){ return toNum(x); }
  function estMast(b){ var loa=num(b.loa_m); if(!loa) return null; var coef=(rigType(b.rig)==='fractional')?1.35:1.40; return loa*coef; }
  function estForestay(b){
    if (num(b.forestay_length_mm)) return num(b.forestay_length_mm)/1000;
    if (num(b.forestay_length_m))  return num(b.forestay_length_m);
    var mh=estMast(b); return mh?mh*0.95:null;
  }
  function forestayWire(b){
    if (num(b.forestay_diameter_mm)) return Math.round(num(b.forestay_diameter_mm));
    if (num(b.forestay_wire_mm))     return Math.round(num(b.forestay_wire_mm));
    if (num(b.wire_diameter_mm))     return Math.round(num(b.wire_diameter_mm));
    var loa=num(b.loa_m)||10;
    return loa<=7.5?4:loa<=8.5?5:loa<=10?6:loa<=11.5?7:loa<=13?8:loa<=16.5?10:loa<=18.5?12:14;
  }

  
/* === RS Flat helpers & normalizers === */
function detectFlatConfig(){
  var holder = document.querySelector('[class*="riggingselector-placeholder"]');
  if (!holder) return null;
  var cls = holder.getAttribute('class') || '';
  var q = cls.indexOf('?');
  if (q < 0) return null;
  var embedded = window.__RS_EMBEDDED_BOAT__;
  if (embedded && embedded.selected_rig_variant) return {manufacturer: embedded.manufacturer, model: embedded.model, slug: embedded.guide_slug};
  var token = cls.slice(q+1).trim();
  var fromPage = (token === 'page_name' || token === 'page-name');
  var slug = null;
  if (fromPage){
    try {
      var path = decodeURIComponent((window.location && window.location.pathname) || '');
      var segs = path.split('/').filter(function(s){ return !!s; });
      var last = segs.length ? segs[segs.length-1] : '';
      last = last.replace(/\.(html?|php)$/i, '');
      slug = last;
    } catch(e){ slug = null; }
  } else if (token){
    slug = token;
  }
  if (!slug) return null;
  slug = slug.replace(/^\d+-/, '');
  var parts = slug.split('-').filter(function(p){ return p && p.length; });
  if (!parts.length) return null;
  var manufacturer = parts[0].replace(/_/g,' ').trim();
  var model = parts.slice(1).join(' ').replace(/_/g,' ').trim().replace(/\s+/g,' ');
  return { manufacturer: manufacturer, model: model, slug: slug };
}
function __norm1(x){ return (x||'').toString().trim().toLowerCase(); }
function __norm2(x){ return __norm1(x).replace(/[^a-z0-9]+/g,''); }

/* === RS Country decode + Production line === */
var RS_COUNTRIES = { "BE":"Belgium", 
  "SE":"Sweden","GB":"United Kingdom","UK":"United Kingdom","DE":"Germany","FR":"France","NL":"Netherlands","NO":"Norway","DK":"Denmark","FI":"Finland","ES":"Spain","IT":"Italy","US":"United States","CA":"Canada"
};
function decodeCountry(c){ c=(c||'').toString().toUpperCase(); return RS_COUNTRIES[c] || c || '—'; }

function updateProductionLine(b){
  try {
    var el = document.getElementById('rs-prodline');
    if (!el){
      el = document.createElement('div');
      el.id = 'rs-prodline';
      el.className = 'rs-prod';
      var holder = document.getElementById('rs-output');
      if (holder && holder.parentNode){ holder.parentNode.insertBefore(el, holder); }
    }
    var has = b && b.manufacturer;
    el.textContent = '';
    if (!has) return; // blank when no selection

    var parts = [];
    var country = (b && b.country) ? decodeCountry(b.country) : null;
    if (country) parts.push(country);

    // Robust year handling – only show a year range if we actually have usable years.
    var ysRaw = (b && b.year_start != null) ? b.year_start : null;
    var yeRaw = (b && b.year_end   != null) ? b.year_end   : null;

    function isRealYear(v){
      if (v == null) return false;
      var s = String(v).trim();
      if (!s) return false;
      if (s === '—' || s === '-' || s.toLowerCase() === 'n/a') return false;
      // accept simple 4‑digit years
      return /^\d{4}$/.test(s);
    }

    var hasYs = isRealYear(ysRaw);
    var hasYe = isRealYear(yeRaw);

    if (hasYs || hasYe){
      var isFlat = (typeof window !== 'undefined' && window.__RS_IS_FLAT);
      var ys = hasYs ? ysRaw : '—';
      var yeText;

      // Dynamic mode: if we have a start year but no end year, treat as "Current"
      if (!isFlat && hasYs && !hasYe){
        yeText = 'Current';
      } else {
        yeText = hasYe ? yeRaw : '—';
      }
      parts.push(ys + ' – ' + (b.production_end_unverified ? 'End unverified' : yeText));
    }

    el.textContent = parts.length ? ('Production: ' + parts.join(', ')) : '';

    // Append short_description on the next line if present
    if (b && b.short_description){
      var sd = document.createElement('div');
      sd.className = 'rs-shortdesc';
      var sdText = String(b.short_description || '').replace(/\s{2,}/g,' ').trim();
      sd.textContent = sdText;
      el.appendChild(sd);
    }
  } catch(_e){}
}

/*
   * MLMR BASE REQUEST ESTIMATE
   * Single owner for the native bottom CTA.
   * It always lives immediately after #rs-output.
   */
  /* MLMR_NATIVE_BOTTOM_RELIABILITY_V12
   * Native module owns this CTA. Watch only direct scope children,
   * so a theme/result re-render cannot permanently remove the button.
   * This does not alter yacht selection, pricing or enquiry binding.
   */
  function ensureBottomEstimate(scope){
    try {
      if (!scope || !scope.querySelector) return null;
      var out = scope.querySelector('#rs-output');
      if (!out || out.parentNode !== scope) return null;

      var actionsBottom = scope.querySelector('.rs-actions--bottom');
      if (!actionsBottom) {
        actionsBottom = el('div', 'rs-actions rs-actions--bottom');
      }
      var btnBottom = actionsBottom.querySelector('.rs-request-btn--bottom');
      if (!btnBottom) {
        btnBottom = el('a', 'rs-request-btn rs-request-btn--bottom');
        btnBottom.textContent = 'Request Estimate';
        btnBottom.href =
          (typeof ENQUIRY_URL !== 'undefined' && ENQUIRY_URL)
            ? ENQUIRY_URL
            : '/content/435-rigging-replacement-enquiry-form';
        actionsBottom.appendChild(btnBottom);
      }

      if (actionsBottom.parentNode !== scope ||
          out.nextElementSibling !== actionsBottom) {
        scope.insertBefore(actionsBottom, out.nextSibling);
      }

      // One observer per scope; limited to direct children, not every
      // mutation in the results. This prevents feedback loops and overhead.
      if (!scope.__mlmrNativeBottomObserver && typeof MutationObserver !== 'undefined') {
        var observer = new MutationObserver(function (mutations) {
          var relevant = mutations.some(function (m) {
            return m.type === 'childList';
          });
          if (relevant && scope.querySelector('#rs-output')) {
            if (!scope.querySelector('.rs-actions--bottom') ||
                scope.querySelector('#rs-output').nextElementSibling !==
                scope.querySelector('.rs-actions--bottom')) {
              ensureBottomEstimate(scope);
            }
          }
        });
        observer.observe(scope, {childList:true});
        scope.__mlmrNativeBottomObserver = observer;
      }
      return actionsBottom;
    } catch (error) {
      console.warn('[MLMR native bottom CTA] unable to place button', error);
      return null;
    }
  }

function ensureUI(){
    try{
      var kill = function(el){ try{ el.parentNode && el.parentNode.removeChild(el); }catch(_e){} };
      var bads = [];
      try{ bads = Array.prototype.slice.call(document.querySelectorAll('h2.rs-h2')); }catch(_e){}
      // Also remove any H2 whose text matches the legacy heading
      try{
        var hs = Array.prototype.slice.call(document.querySelectorAll('h2'));
        for (var i=0;i<hs.length;i++){
          var t = (hs[i].textContent||'').trim();
          if (/^Indicative\s+Standing\s+Rigging,\s+Running\s+Rigging\s+and\s+Deck\s+Hardware\s+Costs$/i.test(t)
            || t === 'STANDING RIGGING, RUNNING RIGGING AND DECK HARDWARE INDICATIVE COSTS') {
            bads.push(hs[i]);
          }
        }
      }catch(_e){}
      for (var j=0;j<bads.length;j++){ kill(bads[j]); }
    }catch(_e){}

    if (qs('#rs-manu') && qs('#rs-model') && qs('#rs-output')) {
      var existingOutput = qs('#rs-output');
      var existingScope =
        qs('.riggingselector-scope') ||
        (existingOutput ? existingOutput.parentNode : null);

      ensureBottomEstimate(existingScope);
      return;
    }
    var holder = qs('[class*="riggingselector-placeholder"]');
    var rsReservedHeight = 0;
    try {
      if (holder && holder.querySelector && holder.querySelector('[data-rs-server-rendered="1"]')) {
        rsReservedHeight = Math.ceil(holder.getBoundingClientRect().height || 0);
        if (rsReservedHeight > 0) {
        }
      }
    } catch(_e) {}
    var wrap = el('div','riggingselector-scope');
    if (rsReservedHeight > 0) {
      // Keep at least the initial server-rendered height while JS enhances the
      // block. This prevents content below the selector jumping upward/downward
      // during the server-summary -> interactive-selector handover.
      wrap.style.minHeight = rsReservedHeight + 'px';
      wrap.setAttribute('data-rs-stable-layout','1');
    }
    var topTip = el('p','rs-top-tip');

    
    var topBar = el('div','rs-topbar');
    var topIntro = el('p','rs-top-intro');
    var topDisc = el('p','rs-top-disclaimer');

    var topLeft = el('div','rs-top-left');
    var topRight = el('div','rs-top-right rs-actions rs-actions--top');

    var topBtn = el('a','rs-request-btn rs-request-btn--intro'); topBtn.textContent='Request Estimate';
    topBtn.href = (typeof ENQUIRY_URL!=='undefined' && ENQUIRY_URL) ? ENQUIRY_URL : '/content/435-rigging-replacement-enquiry-form';

    topLeft.appendChild(topIntro);
    topLeft.appendChild(topDisc);
    // Flat mode: add tip directly under disclaimer inside top-left
    try{ if (typeof window !== 'undefined'){ try{ ensureTipFlat(); }catch(_e){}
      
      topLeft.appendChild(topTip);
    }}catch(_e){}
    topRight.appendChild(topBtn);

    topBar.appendChild(topLeft);
    topBar.appendChild(topRight);

    wrap.appendChild(topBar);
    // Tip sits below disclaimer in flat mode
    if (typeof flatCfg !== 'undefined' && flatCfg){ wrap.appendChild(topTip); }
    

    var topIntro = el('p','rs-top-intro');
    var topDisc = el('p','rs-top-disclaimer');

        var row  = el('div','rs-row');

    var flatCfg = (typeof detectFlatConfig==='function') ? detectFlatConfig() : null;

    /*
     * MLMR STANDARD CTA OWNERSHIP
     * Dynamic page = selector CTA only.
     * Flat yacht page = H1 CTA only.
     */
    if (!flatCfg && topRight && topRight.parentNode){
      topRight.parentNode.removeChild(topRight);
    }

    /* Flat yacht page: move the existing top estimate button beside CMS H1 */
    try {
      if (flatCfg && topBtn) {
        var pageHeader = document.querySelector('#main > .page-header') ||
                         document.querySelector('.page-header');

        if (pageHeader) {
          pageHeader.classList.add('rs-page-header-with-estimate');
          topBtn.classList.add('rs-request-btn--page-header');

          var pageH1 = pageHeader.querySelector('h1');
          var h1Row = pageHeader.querySelector('.rs-h1-row');

          if (!h1Row && pageH1) {
            h1Row = document.createElement('div');
            h1Row.className = 'rs-h1-row';
            pageH1.parentNode.insertBefore(h1Row, pageH1);
            h1Row.appendChild(pageH1);
          }

          if (h1Row) {
            h1Row.appendChild(topBtn);
          } else {
            pageHeader.appendChild(topBtn);
          }

          if (topRight && topRight.parentNode) {
            topRight.parentNode.removeChild(topRight);
          }
        }
      }
    } catch(_e) {}

    /* MLMR_FLAT_TOPBAR_CLEANUP_V1 */
    if (flatCfg && topBar && topBar.parentNode) {
      topBar.parentNode.removeChild(topBar);
    }

    try{ window.__RS_IS_FLAT = !!flatCfg; if (flatCfg){ window.__RS_FLAT_MANU = flatCfg.manufacturer; window.__RS_FLAT_MODEL = flatCfg.model; } }catch(_e){}

    

    var field1 = el('div','rs-field');
    var l1=el('label','rs-label'); l1.textContent='Manufacturer';

    var field2 = el('div','rs-field');
    var l2=el('label','rs-label'); l2.textContent='Model';

    if (flatCfg){
      // Hidden selects to preserve downstream logic
      var hidden = el('div'); hidden.style.display='none'; hidden.id='rs-hidden-selects';
      var manu=el('select','rs-input'); manu.id='rs-manu';
      var model=el('select','rs-input'); model.id='rs-model';
      var o1=el('option'); o1.value=flatCfg.manufacturer; o1.textContent=flatCfg.manufacturer; manu.appendChild(o1); manu.selectedIndex=0; manu.value=flatCfg.manufacturer; //tContent=flatCfg.manufacturer; manu.appendChild(o1); manu.value=flatCfg.manufacturer;
      var o2=el('option'); o2.value=flatCfg.model;        o2.textContent=flatCfg.model;        model.appendChild(o2); model.selectedIndex=0; model.value=flatCfg.model; //tContent=flatCfg.model;        model.appendChild(o2); model.value=flatCfg.model;
      hidden.appendChild(manu); hidden.appendChild(model);
      wrap.appendChild(hidden);

      // Visible read-only labels
      var manuTxt = el('div'); manuTxt.textContent = flatCfg.manufacturer; manuTxt.className='rs-input'; manuTxt.style.border='none'; manuTxt.style.padding='0';
      var modelTxt= el('div'); modelTxt.textContent= flatCfg.model;        modelTxt.className='rs-input'; modelTxt.style.border='none'; modelTxt.style.padding='0';

      field1.appendChild(l1); field1.appendChild(manuTxt);
      field2.appendChild(l2); field2.appendChild(modelTxt);
    } else {
    try{ ensureCSS(); }catch(_e){}
      // Dynamic selects
      var manu=el('select','rs-input'); manu.id='rs-manu';
      var ph = el('option'); ph.value=''; ph.textContent='Select manufacturer…'; ph.disabled=true; ph.selected=true; ph.hidden=true; manu.appendChild(ph);
      field1.appendChild(l1); field1.appendChild(manu);

      var model=el('select','rs-input'); model.id='rs-model';
      field2.appendChild(l2); field2.appendChild(model);
    }

    var actions = el('div','rs-actions'); try{actions.style.marginLeft='auto'; actions.style.justifyContent='flex-end';}catch(_e){}
    var btn = el('a','rs-request-btn rs-request-btn--selector');
    btn.href = (typeof ENQUIRY_URL!=='undefined' && ENQUIRY_URL) ? ENQUIRY_URL : '/content/435-rigging-replacement-enquiry-form';
    btn.textContent = 'Request Estimate';
    actions.appendChild(btn);

    row.appendChild(field1);
    row.appendChild(field2);

    /*
     * Dynamic selector owns this CTA.
     * Flat yacht pages instead use topBtn beside the CMS H1.
     */
    if (!flatCfg) {
      row.appendChild(actions);
    }

    if (typeof flatCfg !== 'undefined' && flatCfg) { 
      try { field1.style.display='none'; field2.style.display='none'; actions.style.marginLeft='auto'; actions.style.justifyContent='flex-end'; } catch(_e){}
    }
    
    // Flat guides already have hidden selects; an empty flex row only adds vertical space.
    if (!flatCfg) wrap.appendChild(row);

    // Data Loaded note row (always present, content set after boats load)
    if (!flatCfg) {
    var row2 = el('div','rs-row'); row2.style.marginTop='4px';
    var f = el('div','rs-field');
    var note = el('div','rs-data-note'); note.id='rs-data-note';
    note.style.marginTop='0'; note.style.lineHeight='1.2'; note.style.fontStyle='italic'; note.style.fontSize='0.9em'; note.style.color='#666';
    // "Data Loaded" non-italic
    var spanHead = el('span'); spanHead.textContent = 'Data Loaded: '; spanHead.style.fontStyle='normal';
    note.appendChild(spanHead);
    // trailing content filled later
    f.appendChild(note); row2.appendChild(f); wrap.appendChild(row2);
      // Tip sits below Data Loaded note in dynamic mode
      if (!flatCfg){ wrap.appendChild(topTip); }
    }

    var out = el('div','rs-output'); out.id='rs-output';
    wrap.appendChild(out);

    ensureBottomEstimate(wrap);

    if (holder && holder.parentNode) holder.parentNode.replaceChild(wrap, holder);
    else (qs('#content')||document.body).appendChild(wrap);
  }

  // Expand only the selector catalogue; the master JSON and package catalogue remain one yacht.
  function expandGuideRigVariants(boats){
    var result = [];
    boats.forEach(function(b){
      var variants = b && Array.isArray(b.rig_variants) ? b.rig_variants.filter(function(v){ return v.guide_slug && v.model_suffix; }) : [];
      if (!variants.length || b.selected_rig_variant){ result.push(b); return; }
      variants.forEach(function(v){
        var row = Object.assign({}, b, {
          base_model: b.model, model: b.model + ' – ' + v.model_suffix,
          display_name: b.manufacturer + ' ' + b.model + ' – ' + v.model_suffix,
          selected_rig_variant: v.id, guide_slug: v.guide_slug,
          rig_variants: [v], rig_variant_cost_text: v.cost_text,
          rig_variant_confirmation: v.confirmation, short_description: v.description,
          no_of_spreaders: v.spreader_sets, mast: Object.assign({}, b.mast, {no_of_spreaders: v.spreader_sets}),
          forestay_type: v.material, furler: v.furler_guidance,
          furlers: Object.assign({}, b.furlers, {furler_label: v.furler_guidance})
        });
        (v.standing_rigging || []).forEach(function(stay){ if(stay.stay === 'Forestay' && stay.diameter_mm != null) row.forestay_diameter_mm = stay.diameter_mm; });
        ["rig", "year_start", "year_end", "displacement_kg", "displacement_t", "loa_m", "beam_m", "I_m", "J_m", "P_m", "E_m", "estimated_P_m", "estimated_E_m", "mainsail_area_est_m2", "mainsail_area_brochure_m2", "mast_height_m", "mast", "deck_or_keel_stepped", "no_of_spreaders", "boom", "reefing_type", "no_of_reef_lines", "forestay_diameter_mm", "forestay_length_m", "forestay_type", "standing_rigging_type", "standing_rigging", "standing_stay_counts", "mast_section_suggested", "boom_section_suggested", "mast_section_adjusted", "boom_section_adjusted", "furler_recommendation", "furler_compatibility", "furlers", "rod_kicker_model", "rod_kicker_url", "rod_kicker_gas_url", "winches", "running_rigging", "running_rigging_measurement_note", "rig_dimensions_reference_m", "rig_dimensions_source", "data_quality"].forEach(function(k){ if(v.guide_overrides && Object.prototype.hasOwnProperty.call(v.guide_overrides,k)) row[k]=v.guide_overrides[k]; });
        result.push(row);
      });
    });
    return result;
  }

  function fetchBoats(cb){
    // Static yacht CMS pages receive the exact selected boat from PHP.
    // start() captures it before ensureUI() removes the original placeholder.
    try{
      if (window.__RS_EMBEDDED_BOAT__ &&
          window.__RS_EMBEDDED_BOAT__.manufacturer &&
          window.__RS_EMBEDDED_BOAT__.model) {
        cb([window.__RS_EMBEDDED_BOAT__]);
        return;
      }

      // Fallback for unusual DOM flows where the script is still present.
      var embedded = document.getElementById('rs-server-boat-data');
      if (embedded && embedded.textContent){
        var selectedText = embedded.textContent;
        var selected = JSON.parse(selectedText);
        if (selected && selected.manufacturer && selected.model){
          window.__RS_EMBEDDED_BOAT__ = selected;
          window.__RS_SERVER_RENDERED = true;
          cb([selected]);
          return;
        }
      }
    }catch(_e){}

    try {
    } catch(_e) {}

    var x=new XMLHttpRequest();
    var url = BOATS_URL + (BOATS_URL.indexOf('?')>-1 ? '&_=' : '?_=') + Date.now();
    x.open('GET', url, true);
    x.onreadystatechange=function(){
      if (x.readyState===4){
        try {
        } catch(_e) {}
        if (x.status>=200 && x.status<300){
          try{ var j=JSON.parse(x.responseText); cb(expandGuideRigVariants(Array.isArray(j)?j:[])); return; }catch(e){}
        }
        cb([]);
      }
    };
    try{x.send();}catch(e){ cb([]); }
  }
  function clearOutput(scope){
    try{
      var target = null;

      if (scope && scope.id === 'rs-output'){
        target = scope;
      } else if (scope && scope.querySelector){
        target = scope.querySelector('#rs-output');
      }

      if (!target){
        target = qs('#rs-output');
      }

      if (target){
        target.innerHTML = '';
      }

      /*
       * Reassert the native CTA after every render clear.
       */
      var rsScope =
        qs('.riggingselector-scope');

      if (rsScope){
        ensureBottomEstimate(rsScope);
      }

    }catch(_e){}
  }
  function makeCard(title, sub){
    var sec=el('section','rs-card rs-grid');
    var c1=el('div','rs-col1'); var h3=el('h3'); h3.textContent=title; c1.appendChild(h3);
    if (sub){ var p=el('p','rs-sub'); p.textContent=sub; c1.appendChild(p); }
    var c2=el('div','rs-col2'); var c2Head=el('div','rs-col2-head'); var body=el('div','rs-card-body');
    c2.appendChild(c2Head); c2.appendChild(body); sec.appendChild(c1); sec.appendChild(c2);
    return {section:sec, body:body, headLeft:c1, headRight:c2Head};
  }
  function makeTable(){ var tbl=el('table','rs-table'); var thead=el('thead'), tr=el('tr'); for (var i=0;i<arguments.length;i++){ var th=el('th'); th.textContent=arguments[i]; tr.appendChild(th);} thead.appendChild(tr); var tbody=el('tbody'); tbl.append(thead,tbody); return {table:tbl, tbody:tbody}; }
  function makeTable2col(h1,h2){ var tbl=el('table','rs-table'); var thead=el('thead'), tr=el('tr'); var th1=el('th'); th1.textContent=h1; tr.appendChild(th1); var th2=el('th'); th2.textContent=h2; tr.appendChild(th2); thead.appendChild(tr); var tbody=el('tbody'); tbl.append(thead,tbody); return {table:tbl, tbody:tbody}; }
  function addRow(tbody,cells){ var tr=el('tr'); for (var i=0;i<cells.length;i++){ var td=el('td'); var v=cells[i]; if (v instanceof Node) td.appendChild(v); else td.innerHTML=String(v==null? '—' : v); tr.appendChild(td);} tbody.appendChild(tr); }

  /* === Estimate toggle helpers === */
  function estToggleEl(sectionName){
    var wrap = el('div','rs-est-ctl');
    var label = el('label');
    var input = el('input'); input.type='checkbox'; input.className='rs-est'; input.setAttribute('data-section', sectionName||'');
    label.appendChild(input);
    var strong = document.createElement('strong');
    strong.textContent = ' Include in estimate';
    strong.style.color = '#000';
    label.appendChild(strong);
    wrap.appendChild(label);
    return wrap;
  }
  function addEstToggle(headRight, sectionName){
    headRight.appendChild(estToggleEl(sectionName));
  }
  function addEstText(headRight, text){
    var wrap = el('div','rs-est-ctl');
    wrap.textContent = text || 'Included in estimate';
    headRight.appendChild(wrap);
  }

/* === Top intro/disclaimer updater === */
function updateTopIntro(b){
  // Top copy now driven entirely by RS_TEXT / rs-text.json
  return;
}



  /* === Post-render link scrubber: open in same tab === */
  function scrubLinks(){
    try {
      var scope = qs('.riggingselector-scope');
      if (!scope) return;
      var as = scope.querySelectorAll('a');
      for (var i=0;i<as.length;i++){
        as[i].removeAttribute('target');
        as[i].removeAttribute('rel');
      }
    } catch(_e){}
  }
  // Ensure the tip paragraph exists directly under the disclaimer in flat mode
  function ensureTipFlat(){
  try{
    var left = qs('.rs-top-left') || qs('.riggingselector-scope');
    if (!left) return;
    var disc = left.querySelector('.rs-top-disclaimer');
    if (!disc) return;
    var tip = left.querySelector('.rs-top-tip');
    if (!tip){
      tip = el('p','rs-top-tip');
    }
    // Do NOT set tip.textContent here – RS_TEXT/rs-text.json owns the copy.
    if (tip.parentNode !== left || tip.previousElementSibling !== disc){
      // place immediately after disclaimer
      if (typeof disc.after === 'function'){ disc.after(tip); }
      else { disc.parentNode.insertBefore(tip, disc.nextSibling); }
    }
  }catch(_e){}
}



  function renderBoat(scope, b){
    var title=(b && (b.display_name || (norm(b.manufacturer)+' '+norm(b.model))).trim()) || 'Select a Manufacturer/Model';
    var _dc = (typeof decodeCountry==='function') ? decodeCountry(b && b.country) : ((b && b.country) || '—');
    var _ys = (b && (b.year_start!=null)) ? b.year_start : '—';
    var _ye = (b && (b.year_end!=null)) ? b.year_end : '—';
    var _isFlat = (typeof window !== 'undefined' && window.__RS_IS_FLAT);
    var _yeText = (!_isFlat && (b && b.year_end==null) && (b && b.year_start!=null)) ? 'Current' : _ye;
    var _prodLine = 'Production: ' + _dc + ', ' + _ys + ' \u2013 ' + (b && b.production_end_unverified ? 'End unverified' : _yeText);
    var _hasSel = !!(b && ((b.display_name && String(b.display_name).trim()!=='') || (b.manufacturer && b.model)));
    var subtitle = (typeof flatCfg !== 'undefined' && flatCfg)
      ? _prodLine                             // flat/page mode: always show
      : (_hasSel ? _prodLine : null);        // dynamic mode: blank until a real selection is made
    var card = makeCard(_isFlat ? 'Yacht and Rig Details' : title, subtitle);
    card.section.classList.add('rs-boat-summary');

    if (b && b.short_description){
      var p2 = el('p','rs-model-copy');
      var sdText2 = String(b.short_description || '').replace(/\s{2,}/g,' ').trim();
      p2.textContent = sdText2;

      // makeCard() creates the heading/Production block followed by the
      // specification block. Insert the unique copy between them.
      if (_isFlat){
        p2.classList.add('rs-model-copy--intro');
        scope.appendChild(p2);
      } else {
        card.section.insertBefore(p2, card.section.children[1]);
      }
    }
    // MLMR_PRODUCTION_BELOW_TITLE_V1
    // Dynamic calculator only; flat yacht pages unchanged.
    if (!_isFlat && subtitle){
      var production = card.headLeft.querySelector('.rs-sub');
      if (production){
        card.section.insertBefore(
          production,
          card.section.children[1]
        );
      }
    }
    try{ updateTopIntro(b); }catch(_e){}
    try{ if (b){ window.__RS_FLAT_MANU = b.manufacturer || window.__RS_FLAT_MANU; window.__RS_FLAT_MODEL = b.model || window.__RS_FLAT_MODEL; } }catch(_e){}

    var t = makeTable('LOA (m)','Beam (m)','Displacement','Rig');
    var loa = (b && b.loa_m!=null) ? Number(b.loa_m).toFixed(2) : '\—';
    var beam= (b && b.beam_m!=null) ? Number(b.beam_m).toFixed(2) : '\—';
    var disp= '\—';
    if (b && b.displacement_kg!=null) disp = Number(b.displacement_kg).toLocaleString('en-GB')+' kg';
    else if (b && b.displacement_t!=null) disp = Number(b.displacement_t).toLocaleString('en-GB')+' t';
    var rig = (b && b.rig!=null) ? b.rig : '\—';
    var country = (typeof decodeCountry==='function') ? decodeCountry(b && b.country) : ((b && b.country) || '—');
    var ys = (b && (b.year_start!=null)) ? b.year_start : '\—';
    var ye = (b && (b.year_end!=null)) ? b.year_end : '\—';
    addRow(t.tbody, [loa, beam, disp, rig]);
    card.body.appendChild(t.table);
    scope.appendChild(card.section);
  }

  // R16.2A: identical scope to server policy; never match Rodkicker or arbitrary notes.
  function boatHasRodStandingRigging(b){
    b=b||{};
    function rod(v){return typeof v==='string' && /\brod\b/i.test(v);}
    function stayRod(s){return !!(s && typeof s==='object' && (rod(s.material)||rod(s.type)||s.rod_size));}
    if(Array.isArray(b.rig_variants)&&b.rig_variants.length){
      if(!b.selected_rig_variant) return false;
      var v=b.rig_variants.find(function(x){return x.id===b.selected_rig_variant;});
      if(v) return rod(v.material)||(v.standing_rigging||[]).some(stayRod);
    }
    if(['standing_rigging_type','standing_rigging_material','forestay_type'].some(function(k){return rod(b[k]);})) return true;
    if(b.rod_rigging_reference && typeof b.rod_rigging_reference==='object' && Object.keys(b.rod_rigging_reference).length) return true;
    return ['standing_rigging','standing_rigging_reference'].some(function(k){
      var s=b[k]; if(!s||typeof s!=='object')return false;
      return ['material','type','forestay_and_shrouds','forestay','backstay','shrouds'].some(function(f){return rod(s[f]);})||Object.keys(s).some(function(f){return stayRod(s[f]);});
    });
  }

  function renderStanding(scope, b){
  // A factory-variant record has no single safe wire estimate.
  if (isSelected(b) && Array.isArray(b.rig_variants) && b.rig_variants.length){
    var variantCard = makeCard('Standing Rigging', b.selected_rig_variant ? 'Original rig specification – confirm the rig fitted to your yacht' : 'Original rig configurations – confirm the rig fitted to your yacht');
    variantCard.section.classList.add('rs-standing-rigging');
    var cost = el('p','rs-sub rs-cost-line rs-cost-line--inc');
    cost.textContent = boatHasRodStandingRigging(b) ? 'Request Quote' : (b.rig_variant_cost_text || 'Quote required – confirm rig configuration');
    variantCard.body.appendChild(cost);
    b.rig_variants.forEach(function(v){
      if (!(v.standing_rigging || []).length) {
        // Use the existing shared table layout even when dimensions are not verified.
        var details = makeTable('Rig configuration','Rigging Type','Stay diameters');
        var row = el('tr');
        [v.label + ' – ' + v.spreader_sets + ' spreader sets', v.material, 'Confirm on yacht'].forEach(function(value){
          var td = el('td'); td.textContent = value; row.appendChild(td);
        });
        details.tbody.appendChild(row);
        variantCard.body.appendChild(details.table);
        var unknown = el('p','rs-sub'); unknown.textContent = 'Individual stay diameters and finished lengths require measurement.'; variantCard.body.appendChild(unknown); return;
      }
      var heading = el('p','rs-sub');
      heading.textContent = v.label + ' – ' + v.spreader_sets + ' spreader sets – ' + v.material;
      variantCard.body.appendChild(heading);
      var table = makeTable('Stay','Qty',(v.standing_rigging||[]).some(function(stay){return !!stay.size_label;})?'Size':'Diameter');
      (v.standing_rigging || []).forEach(function(stay){
        var tr = el('tr');
        [stay.stay, stay.qty, stay.size_label || (stay.diameter_mm != null ? stay.diameter_mm + ' mm' : 'Confirm on yacht')].forEach(function(value){
          var td = el('td'); td.textContent = value; tr.appendChild(td);
        });
        table.tbody.appendChild(tr);
      });
      variantCard.body.appendChild(table.table);
    });
    var note = el('p','rs-sub');
    note.textContent = b.rig_variant_confirmation || 'Confirm your rig configuration before requesting a quotation.';
    variantCard.body.appendChild(note);
    scope.appendChild(variantCard.section);
    return;
  }
  if (isSelected(b) && boatHasRodStandingRigging(b)) {
    var rodCard=makeCard('Standing Rigging','Confirm fitted stay material and terminal specification before manufacture');
    rodCard.section.classList.add('rs-standing-rigging');
    var rodCost=el('p','rs-sub rs-cost-line rs-cost-line--inc');
    rodCost.textContent='Request Quote'; rodCard.body.appendChild(rodCost);
    var details = makeTable('Item','Diameter','Rigging Type');
    var row = el('tr');
    ['Standing rigging', 'Confirm on yacht', b.standing_rigging_type || 'Rod rigging (all or part of stay set)'].forEach(function(value){
      var td = el('td'); td.textContent = value; row.appendChild(td);
    });
    details.tbody.appendChild(row);
    rodCard.body.appendChild(details.table);
    var rodNote=el('p','rs-sub'); rodNote.textContent='Use Request Estimate to confirm the fitted rig, rod sizes, finished lengths and terminal arrangements.'; rodCard.body.appendChild(rodNote);
    scope.appendChild(rodCard.section); return;
  }
  if (isSelected(b) && b.standing_budget && b.standing_budget.cost_text) {
    var budget = b.standing_budget;
    var bc = makeCard('Standing Rigging','Indicative Costs (exc. Delivery and Fitting), with some example diameters');
    bc.section.classList.add('rs-standing-rigging');
    var p = el('p','rs-sub rs-cost-line rs-cost-line--inc'); p.textContent=budget.cost_text; bc.body.appendChild(p);
    var bt=makeTable('Item','Diameter (estimated)','Rigging Type');
    (budget.rows||[]).forEach(function(r){
      var tr=el('tr'); [r.stay+(r.qty>1?' (x '+r.qty+')':''),r.material==='SOFT'?'Confirm on yacht':r.diameter_mm+' mm',r.material==='SOFT'?'Soft backstay':budget.material_label].forEach(function(value){var td=el('td');td.textContent=value;tr.appendChild(td);});bt.tbody.appendChild(tr);
    });
    bc.body.appendChild(bt.table); var n=el('p','rs-sub');n.textContent=budget.public_note;bc.body.appendChild(n);scope.appendChild(bc.section);return;
  }
  var card = makeCard('Standing Rigging','Indicative Costs (exc. Delivery and Fitting), with some example diameters');
  card.section.classList.add('rs-standing-rigging');

  // Cost line (inc VAT only) — hidden until a numeric price is set
  var inc = el('p');
  inc.className = 'rs-sub rs-cost-line rs-cost-line--inc';
  inc.textContent = '\u2014 inc VAT';      // placeholder
  inc.style.display = 'none';              // hide by default
  card.body.appendChild(inc);

  // Benchmark match (ex VAT) by manufacturer+model
  var bench = (typeof rs_getBenchmark === 'function') ? rs_getBenchmark(b && b.manufacturer, b && b.model) : null;
  var benchEx = bench && isFinite(Number(bench.standing_rigging_cost_ex_vat)) ? Number(bench.standing_rigging_cost_ex_vat) : null;
  var benchUsed = (benchEx !== null);

  // If we have a benchmark, show it using the SAME inc-VAT range format as calculated estimates
  if (benchUsed && isSelected(b)){
    var exMinB = benchEx;
    var exMaxB = benchEx * 1.10; // same spread used elsewhere
    var incMinB = exMinB * (1 + VAT);
    var incMaxB = exMaxB * (1 + VAT);
    inc.textContent = CURRENCY.format(incMinB)+' – '+CURRENCY.format(incMaxB)+' inc VAT';
    inc.style.display = '';
  }

  // Table
  var t = makeTable('Item','Diameter','Rigging Type');

  var up = null, low = null, L = {forestay:null, backstay:null, upper:null, lower:null};

  if (isSelected(b)){
    var mast = estMast(b);
    var fs   = estForestay(b);
    var back = fs;
    up  = forestayWire(b);
    low = Math.max(4, (up||0)-1 || 3);
    L   = { forestay: fs, backstay: back, upper: (mast? 0.90*mast : null), lower: (mast? 0.80*mast : null) };
  }

  function dia(n){ return (n===0||n)?(Number(n).toFixed(0)+' mm'):'—'; }

  // Rod rigs have already returned; preserve existing wire wording for the legacy estimate.
  var rigText = isSelected(b) ? ((typeof RS_TEXT !== 'undefined' && RS_TEXT && RS_TEXT['1x19_text']) || '1x19 stainless wire standing rigging') : '\u2014';

  // Build three rows: Forestay, Backstay and Shrouds (x2) with diameters,
  // and show Rigging Type text in the right-hand column (top-aligned).
  var rigCellText = String(rigText == null ? '\u2014' : rigText);

  var tr1 = el('tr');
  var tdItem1 = el('td');
  tdItem1.textContent = 'Forestay';
  tr1.appendChild(tdItem1);
  var tdDia1 = el('td');
  tdDia1.textContent = dia(up);
  tr1.appendChild(tdDia1);
  var tdRig1 = el('td');
  tdRig1.innerHTML = rigCellText;
  tdRig1.style.verticalAlign = 'top';
  tdRig1.style.borderBottom = 'none';
  tr1.appendChild(tdRig1);
  t.tbody.appendChild(tr1);

  var tr2 = el('tr');
  var tdItem2 = el('td');
  tdItem2.textContent = 'Backstay';
  tr2.appendChild(tdItem2);
  var tdDia2 = el('td');
  tdDia2.textContent = dia(up);
  tr2.appendChild(tdDia2);
  var tdRig2 = el('td');
  tdRig2.innerHTML = '';
  tdRig2.style.borderTop = 'none';
  tdRig2.style.borderBottom = 'none';
  tr2.appendChild(tdRig2);
  t.tbody.appendChild(tr2);

  var tr3 = el('tr');
  var tdItem3 = el('td');
  tdItem3.textContent = 'Shroud (x 2)';
  tr3.appendChild(tdItem3);
  var tdDia3 = el('td');
  tdDia3.textContent = dia(up);
  tr3.appendChild(tdDia3);
  var tdRig3 = el('td');
  tdRig3.innerHTML = '';
  tdRig3.style.borderTop = 'none';
  tdRig3.style.borderBottom = 'none';
  tr3.appendChild(tdRig3);
  t.tbody.appendChild(tr3);

  
/* Calculate price ranges only if we have all numeric lengths */
  if (!benchUsed && isSelected(b) && L.forestay && L.backstay && L.upper && L.lower){
    var stays = { forestay:1, backstay:1, upper:2, lower:2 };

    function per(d,l,rec){
      return l*nearest(WIRE,d) + 2*nearest(SWAGE,d) + nearest(RIGSCREW,d) +
             ((rec==='max')?nearest(STBALL,d):nearest(TTERM,d)) +
             ((rec==='max')?nearest(FORK,d):nearest(EYE,d));
    }

    var min = stays.forestay*per(up,L.forestay,'min')
            + stays.backstay*per(up,L.backstay,'min')
            + stays.upper   *per(up,L.upper,'min')
            + stays.lower   *per(low,L.lower,'min');

    var max = stays.forestay*per(up,L.forestay,'max')
            + stays.backstay*per(up,L.backstay,'max')
            + stays.upper   *per(up,L.upper,'max')
            + stays.lower   *per(low,L.lower,'max');

    max *= 1.10; // spread
    var hours   = ((num(b && b.loa_m)||0) <= 11.5 ? 2 : 4);
    var labourEx= hours * LABOUR;
    var exMin   = (min + labourEx);
    var exMax   = (max + labourEx);
    var incMin  = exMin * (1 + VAT);
    var incMax  = exMax * (1 + VAT);

    // Set cost text and reveal the line now that we have numbers
    inc.textContent = CURRENCY.format(incMin)+' – '+CURRENCY.format(incMax)+' inc VAT';
    inc.style.display = '';
  }

  card.body.appendChild(t.table);
  scope.appendChild(card.section);
}



  function findRunning(b){
    return getFirstPath(b||{}, [['running_rigging'],['running'],['ropes'],['lines'],['deck_hardware','running_rigging']]);
  }
  function renderRunning(scope, b){
    var rr=findRunning(b||{});
    var yachtName=[b.manufacturer,b.model].filter(Boolean).join(' ');
    var card=makeCard((yachtName ? yachtName + ' ' : '') + 'Running Rigging','Line diameters, lengths & rope suggestions');
    var t=makeTable('Line','Diameter','Length','Rope');
    addEstToggle(card.headRight, 'Running Rigging');
    if (b.running_rigging_measurement_note) {
      var notice = el('p','rs-sub'); notice.textContent=b.running_rigging_measurement_note; card.body.appendChild(notice);
      // Keep the normal table and package CTA visible below the measurement note.
    }

    function ropeCell(o,lineTitle){
      var label=(o&&(o.rope_type||o.name))||'Open';
      var url=o&&(o.url||o.link||o.href||o.product_url);
      var title=String(lineTitle||'').toLowerCase();
      // MLMR_RS_D2_SOURCE_R2: generate the final link text at render time.
      if (url && String(url).indexOf('/running-rigging/') !== -1) {
        if (/marlow\s+d2\s+club/i.test(label)) {
          var kind = /main[\s_-]*sheet/.test(title) ? 'mainsheet'
            : (/sheet/.test(title) ? 'sheet' : (/halyard/.test(title) ? 'halyard' : 'line'));
          label = 'Configure Marlow D2 Club ' + kind + ' →';
        } else if (/dyneema/i.test(label)) {
          label = /halyard/.test(title) ? 'Configure this Dyneema halyard →' : 'Configure this Dyneema line →';
        } else if (/ocean braid/i.test(label)) {
          label = /main\s*sheet/.test(title) ? 'Configure this Ocean Braid mainsheet →'
            : (/sheet/.test(title) ? 'Configure this Ocean Braid sheet →' : 'Configure this Ocean Braid line →');
        }
      }
      return cellLink(label,url).outerHTML;
    }

    function lineRow(title,rec){
      if(!rec||typeof rec!=='object'){
        addRow(t.tbody,[title,'—','—','—']);
        return;
      }

      var dia = rec.diameter_mm!=null ? (rec.diameter_mm+' mm') : '—';

      var len = rec.length_text ?
                  String(rec.length_text) :
                (rec.length_per_sheet_m!=null ?
                  (rec.length_per_sheet_m+' m per sheet') :
                (rec.length_m!=null ?
                  (rec.length_m+' m') :
                  '—'));

      addRow(t.tbody, [title, dia, len, ropeCell(rec,title)]);
    }

    if(!rr){
      addRow(t.tbody,['—','—','—','—']);
    }
    else if(Array.isArray(rr)){
      for (var i=0;i<rr.length;i++){
        var r=rr[i]||{};
        var name=pickCI(r,['line','key','name','label'])||'Line';
        lineRow(name,r);
      }
    }
    else {
      /*
       * Legacy boats use the original five fixed running-rigging keys.
       * Traditional/custom rigs can supply explicit labels or additional keys.
       * Only those custom records use the generic renderer below.
       */
      var legacyKeys = {
        main_halyard:1,
        main:1,
        main_h:1,
        genoa_halyard:1,
        jib_halyard:1,
        foresail_halyard:1,
        spinnaker_halyard:1,
        spin_halyard:1,
        genoa_sheets:1,
        jib_sheets:1,
        foresail_sheets:1,
        gen_sheets:1,
        main_sheet:1
      };

      var keys = Object.keys(rr);
      var custom = false;

      for (var k=0;k<keys.length;k++){
        var rec = rr[keys[k]];
        if ((rec && typeof rec==='object' && rec.label) ||
            !legacyKeys[keys[k]]) {
          custom = true;
          break;
        }
      }

      if (custom){
        for (var j=0;j<keys.length;j++){
          var key = keys[j];
          var row = rr[key];

          if(!row || typeof row!=='object') continue;

          var title = row.label ||
            key.replace(/_/g,' ')
               .replace(/\b\w/g,function(c){ return c.toUpperCase(); });

          var qty = row.number_of_sheets || row.qty || null;

          if (qty &&
              Number(qty) > 1 &&
              /sheets?/i.test(title) &&
              title.indexOf('(x') === -1) {
            title += ' (x'+qty+')';
          }

          lineRow(title,row);
        }
      }
      else {
        lineRow('Main halyard', rr.main_halyard || rr.main || rr.main_h);
        lineRow('Genoa halyard', rr.genoa_halyard || rr.jib_halyard || rr.foresail_halyard);
        lineRow('Spinnaker halyard', rr.spinnaker_halyard || rr.spin_halyard);

        var gs=rr.genoa_sheets || rr.jib_sheets || rr.foresail_sheets || rr.gen_sheets;

        if (gs){
          var n = gs.number_of_sheets || gs.qty || 2;
          var diaS = gs.diameter_mm ? (gs.diameter_mm+' mm') : '—';

          var lenS = gs.length_text ?
                       String(gs.length_text) :
                     (gs.length_per_sheet_m ?
                       (gs.length_per_sheet_m+' m per sheet') :
                     (gs.length_m ?
                       (gs.length_m+' m') :
                       '—'));

          addRow(t.tbody, ['Genoa sheets (x'+n+')', diaS, lenS, ropeCell(gs,'Genoa sheets')]);
        }

        lineRow('Main sheet', rr.main_sheet);
      }
    }

    card.body.appendChild(t.table);
        /* MLMR_RUNNING_PACKAGE_INFO_BOX_V3
     * Shown for every yacht with a rendered Running Rigging table.
     * It is deliberately independent of the recommended rope type.
     */
    var runningInfo = document.createElement('div');

    runningInfo.className = 'rs-dyneema-cta';

    runningInfo.style.cssText =
      'margin-top:16px;padding:16px;border:1px solid #d9d9d9;border-radius:4px;';

    var runningText = document.createElement('div');

    runningText.textContent =
      'Recommended running rigging for this yacht is shown above. '
      + 'Use the Configure links in the table to select individual '
      + 'replacement halyards, sheets and lines.';

    runningInfo.appendChild(runningText);

    if (b && b.manufacturer && b.model) {

      var packageName =
        String(b.manufacturer).trim()
        + ' '
        + String(b.base_model || b.model).trim();

      var packageSlug = packageName
        .replace(/[øØ]/g, 'o')
        .replace(/[æÆ]/g, 'ae')
        .replace(/[åÅ]/g, 'a')
        .replace(/[ß]/g, 'ss');

      if (packageSlug.normalize) {
        packageSlug =
          packageSlug.normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
      }

      packageSlug =
        packageSlug
          .toLowerCase()
          .replace(/[^a-z0-9]+/g, '-')
          .replace(/^-+|-+$/g, '');

      if (packageSlug) {

        var packagePrompt =
          document.createElement('div');

        packagePrompt.style.cssText =
          'margin-top:10px;';

        var packageLead =
          document.createElement('span');

        packageLead.textContent =
          'Want to replace the complete running rigging package? ';

        var packageLink =
          document.createElement('a');

        packageLink.href =
          window.location.origin
          + '/running-rigging-packages/'
          + packageSlug;

        packageLink.style.cssText =
          'font-weight:600;';

        packageLink.textContent =
          'Build your '
          + packageName
          + ' Running Rigging Package →';

        packagePrompt.appendChild(packageLead);
        packagePrompt.appendChild(packageLink);
        runningInfo.appendChild(packagePrompt);
      }
    }

    card.body.appendChild(runningInfo);
    scope.appendChild(card.section);
  }

  function renderFurler(scope, b){
  /* === Shim: map new nested `furlers` structure onto legacy flat fields (no layout changes) === */
  try {
    var __fr = (b && b.furlers) ? b.furlers : null;
    if (__fr) {
      // Manual
      if (__fr.furler_label != null && __fr.furler_label !== '') b.furler_label = __fr.furler_label;
      if (__fr.furler_link  != null && __fr.furler_link  !== '') b.furler_link  = (''+__fr.furler_link).replace('.html/#/', '.html#/');
      // Electric
      if (__fr.electric_furler_label != null && __fr.electric_furler_label !== '') b.electric_furler_label = __fr.electric_furler_label;
      if (__fr.electric_furler_url   != null && __fr.electric_furler_url   !== '') b.electric_furler_url   = (''+__fr.electric_furler_url).replace('.html/#/', '.html#/');
      // Manual -> Electric upgrade
      if (__fr.manual_electric_upgrade_label != null && __fr.manual_electric_upgrade_label !== '') b.manual_electric_upgrade_label = __fr.manual_electric_upgrade_label;
      if (__fr.manual_electric_upgrade_url   != null && __fr.manual_electric_upgrade_url   !== '') b.manual_electric_upgrade_url   = (''+__fr.manual_electric_upgrade_url).replace('.html/#/', '.html#/');
    }
  } catch(__e) { /* no-op */ }

    var card=makeCard('Genoa Furler','Selden Furler Recommendations including both Manual and Electric');
    var t=makeTable('Type','Recommendation');
    addEstToggle(card.headRight, 'Genoa Furler');
    if (b.running_rigging_measurement_note) { var guidance=el('p','rs-sub'); guidance.textContent=b.furler_compatibility || 'Confirm forestay dimensions and compatibility before ordering.'; card.body.appendChild(guidance); }

    var man_label=pickCI(b||{},['furler_label']);
    var man_url  =pickCI(b||{},['furler_link']);
    var ele_label=pickCI(b||{},['electric_furler_label','Electric_furler_label','furler_electric_label']);
    var ele_url  =pickCI(b||{},['furler_electric_url','electric_furler_url']);
    var up_label =pickCI(b||{},['manual_electric_upgrade_label','Manual_electric_upgrade_label']);
    var up_url   =pickCI(b||{},['manual_electric_upgrade_url','Manual_electric_upgrade_url']);

    addRow(t.tbody,['Manual', cellLink(man_label,man_url).outerHTML]);
    addRow(t.tbody,['Electric', cellLink(ele_label,ele_url).outerHTML]);
    addRow(t.tbody,['Manual → Electric upgrade', cellLink(up_label,up_url).outerHTML]);
    card.body.appendChild(t.table); scope.appendChild(card.section);
  }

  /* ===== Winches ===== (single table per doc spec) */
  function renderWinches(scope, b){
    var card=makeCard('Winches','Recommended Primary and Halyard Winches (Manual & Electric)');
    addEstToggle(card.headRight, 'Winches');
    if (b.running_rigging_measurement_note) { var guidance=el('p','rs-sub'); guidance.textContent='Indicative model-level recommendation; confirm suitability for this rig variant and existing equipment before ordering.'; card.body.appendChild(guidance); }

    var d = (b && b.winches) || {};
    var harken = d.harken || {};
    var selden = d.selden || {};

    function anchor(url,label){ return url ? '<a href="'+url+'" target="_blank" rel="noopener">'+(label||'Open')+'</a>' : (label||'—'); }

    var tbl = document.createElement('table'); tbl.className='rs-table';
    var thead = document.createElement('thead');
    var tr1 = document.createElement('tr');
    tr1.innerHTML = '<th rowspan="2">Brand</th><th colspan="2">Manual</th><th colspan="2">Electric</th>';
    var tr2 = document.createElement('tr');
    tr2.innerHTML = '<th>Primary</th><th>Halyard</th><th>Primary</th><th>Halyard</th>';
    thead.appendChild(tr1); thead.appendChild(tr2);

    var tbody = document.createElement('tbody');

    // Harken row (map to fields from the doc)
    var hpEleTxt = pickCI(harken,['primary-electric']);
    var hpEleUrl = pickCI(harken,['primary-url-electric']);
    var hhEleTxt = pickCI(harken,['halyard-electric']);
    var hhEleUrl = pickCI(harken,['halyard-url-electric']);

    var hRow = document.createElement('tr');
    hRow.innerHTML =
      '<td>Harken</td>' +
      '<td>'+ anchor(pickCI(harken,['primary_url']), pickCI(harken,['primary'])||'—') +'</td>' +
      '<td>'+ anchor(pickCI(harken,['halyard_url']), pickCI(harken,['halyard'])||'—') +'</td>' +
      '<td>'+ anchor(hpEleUrl, hpEleTxt||'—') +'</td>' +
      '<td>'+ anchor(hhEleUrl, hhEleTxt||'—') +'</td>';

    // Selden row
    var spEleTxt = pickCI(selden,['primary-electric']);
    var spEleUrl = pickCI(selden,['primary-url-electric']);
    var shEleTxt = pickCI(selden,['halyard-electric']);
    var shEleUrl = pickCI(selden,['halyard-url-electric']);

    var sRow = document.createElement('tr');
    sRow.innerHTML =
      '<td>Selden</td>' +
      '<td>'+ anchor(pickCI(selden,['primary_url']), pickCI(selden,['primary'])||'—') +'</td>' +
      '<td>'+ anchor(pickCI(selden,['halyard_url']), pickCI(selden,['halyard'])||'—') +'</td>' +
      '<td>'+ anchor(spEleUrl, spEleTxt||'—') +'</td>' +
      '<td>'+ anchor(shEleUrl, shEleTxt||'—') +'</td>';

    tbl.appendChild(thead); tbody.appendChild(hRow); tbody.appendChild(sRow); tbl.appendChild(tbody);

    card.body.appendChild(tbl);
    scope.appendChild(card.section);
  }

  /* ===== Rodkicker ===== */
  function renderRodkicker(scope, b){
    var card=makeCard('Rodkicker','Recommended Selden Rod Kicker and Replacement Gas');
    var t=makeTable('Recommendation','Replacement Gas');
    addEstToggle(card.headRight, 'Rodkicker');
    if (b.running_rigging_measurement_note) { var guidance=el('p','rs-sub'); guidance.textContent='Indicative model-level recommendation; confirm suitability for this rig variant and existing equipment before ordering.'; card.body.appendChild(guidance); }

    var model = pickCI(b||{},['rod_kicker_model','rod_kicker_label','rod_kicker','rodkicker_label']);
    var url   = pickCI(b||{},['rod_kicker_url','rod_kicker_link','rodkicker_url']);
    var gasUrl= pickCI(b||{},['rod_kicker_gas_url','rod_kicker_gas_link','rodkicker_gas_url']);

    var gasLabel = b && b.running_rigging_measurement_note && !model ? '—' : 'Normal';
    var mtxt = (model||'').toLowerCase();
    if (mtxt.indexOf('extra')>=0 && mtxt.indexOf('hard')>=0) gasLabel='Extra Hard';
    else if (mtxt.indexOf('hard')>=0) gasLabel='Hard';

    addRow(t.tbody, [cellLink(model,url).outerHTML, cellLink(gasLabel, gasUrl).outerHTML]);
    card.body.appendChild(t.table);
    scope.appendChild(card.section);
  }

  /* ===== Mast & Boom ===== */
  function dims(b){
    function getM(obj, keysM, keysMM){
      var v=pickCI(obj, keysM); var n=toNum(v);
      if (n==null){ var mm=pickCI(obj, keysMM); var nmm=toNum(mm); if (nmm!=null) n=nmm/1000; }
      return n;
    }
    return { I: getM(b||{}, ['I','i','I_m','i_m','foretriangle_height_m'], ['I_mm','i_mm']),
             P: getM(b||{}, ['P','p','P_m','p_m'], ['P_mm','p_mm']),
             E: getM(b||{}, ['E','e','E_m','e_m'], ['E_mm','e_mm']) };
  }
  function estMastSection(I){ var m=toNum(I)||11;
    return (m<=9?'D172': m<=10.5?'D190': m<=12?'D216': m<=13.5?'D242': m<=15?'D260': m<=16.5?'D299':'D336'); }
  function estBoomSection(E){ var e=toNum(E)||3.8;
    return (e<=3.2?'B120': e<=3.8?'B140': e<=4.3?'B160': e<=4.8?'B180':'B200'); }

  function renderMastBoom(scope, b){
    var card=makeCard('Mast & Boom','Recommended Selden Mast and Booms if a replacement is being considered. Other mast manufacturers can also be supplied including Z-Spar and Sparcraft.');
    var d=isSelected(b)?dims(b||{}):{I:null,P:null,E:null};

    // Build Mast table
    var mt=makeTable2col('Mast','');
    var mastObj = getFirstPath(b||{}, [['mast']]) || {};
    
    var mastSection = (function(){
      var fromBoat = pickCI(b||{},['mast_section','mast_label']);
      if (fromBoat) return fromBoat;

      var fromObj = pickCI(mastObj,['section','label']);
      if (fromObj) return fromObj;

      var suggested = null;
      if (b && typeof b === 'object' && b.mast_section_suggested){
        suggested = b.mast_section_suggested.section || b.mast_section_suggested.label || null;
      }
      if (suggested) return suggested;

      // No mast section information in JSON => no recommendation
      return null;
    })();
addRow(mt.tbody, ['Recommended Section', mastSection || '—']);
    var mastHeight = toNum(pickCI(mastObj,['height'])) || toNum(isSelected(b) && b.mast_height_m);
    addRow(mt.tbody, ['Mast Height', (toNum(pickCI(mastObj,['height']))!=null ? (toNum(pickCI(mastObj,['height'])).toFixed(2)+' m') : '—')]);
var spreaders = pickCI(mastObj,['spreaders']) || pickCI(b||{},['spreaders','spreader_count','spreaders_count']);
    var step = pickCI(mastObj,['stepped','step']) || pickCI(b||{},['mast_step','mast_stepped','stepped']);
    var stepText = step ? (/keel/i.test(step)?'Keel Stepped' : /deck/i.test(step)?'Deck Stepped' : step) : '—';

    // Build Boom table
    var bt=makeTable2col('Boom','');
    var boomObj = getFirstPath(b||{}, [['boom']]) || {};
    
    var boomSection = (function(){
      var fromBoat = pickCI(b||{},['boom_section','boom_label']);
      if (fromBoat) return fromBoat;

      var fromObj = pickCI(boomObj,['section','label']);
      if (fromObj) return fromObj;

      var suggested = null;
      if (b && typeof b === 'object' && b.boom_section_suggested){
        suggested = b.boom_section_suggested.section || b.boom_section_suggested.label || null;
      }
      if (suggested) return suggested;

      // No boom section information in JSON => no recommendation
      return null;
    })();
addRow(bt.tbody, ['Recommended Section', boomSection || '—']);
    var footLen = toNum(pickCI(boomObj,['Foot Length']));
    addRow(bt.tbody, ['Approx. Foot Length (E)', footLen!=null ? (footLen.toFixed(2)+' m') : '—']);
    var reefing = pickCI(boomObj,['reefing']);
    var reefLines = pickCI(boomObj,['Reef Lines']);
    addEstToggle(card.headRight, 'Mast & Boom');
// Two-column tables under the titles
    var two = el('div','rs-two');
    var c1 = el('div','rs-col'); c1.appendChild(mt.table);
    var c2 = el('div','rs-col'); c2.appendChild(bt.table);
    two.appendChild(c1); two.appendChild(c2);

    card.body.appendChild(two);
    scope.appendChild(card.section);
  


// --- Patch: new Mast & Boom keys (with fallback to legacy) ---
    try {
      var spreaders = pickCI(mastObj, ['no_of_spreaders','spreaders']) 
                   || pickCI((b || {}), ['no_of_spreaders','spreaders','spreader_count','spreaders_count']);
      if (b && Array.isArray(b.rig_variants) && b.rig_variants.length) {
        spreaders = Array.from(new Set(b.rig_variants.map(function(v){return v.spreader_sets;}))).join(' or ');
      }
      addRow(mt.tbody, ['No. of Spreaders', (spreaders !== undefined && spreaders !== null && String(spreaders).trim() !== '') ? spreaders : '—']);

      var step = pickCI(mastObj, ['deck_or_keel_stepped','stepped','step']) 
              || pickCI((b || {}), ['mast_step','mast_stepped','stepped']);
      var stepText = step ? (/keel/i.test(step)?'Keel Stepped' : /deck/i.test(step)?'Deck Stepped' : step) : '—';
      addRow(mt.tbody, ['Deck or Keel Stepped', stepText]);

      var reefing = pickCI(boomObj, ['reefing_type','reefing']);
      addRow(bt.tbody, ['Reefing Type', (reefing && String(reefing).trim() !== '') ? reefing : '—']);

      var reefLines = pickCI(boomObj, ['no_of_reef_lines','Reef Lines']);
      addRow(bt.tbody, ['No. of Reef Lines', (reefLines !== undefined && reefLines !== null && String(reefLines).trim() !== '') ? reefLines : '—']);
    } catch (e) {
      console.warn('[RS] Mast/Boom patch skipped:', e);
    }
    // --- End Patch ---
}

  /* MLMR_YACHT_GUIDES_START */
  function renderUsefulGuides(scope, b){
    if(!b || !b.manufacturer || !b.model) return;

    var yachtName=[
      b && b.manufacturer,
      b && b.model
    ].filter(Boolean).join(" ");

    var card=makeCard(
      "Useful Rigging Guides for " + yachtName,
      "Further information to help plan replacement rigging and equipment"
    );

    var list=el("ul","rs-useful-guides-list");

    function addGuide(label,url){
      var li=el("li");
      var a=el("a");
      a.href=url;
      a.textContent=label;
      li.appendChild(a);
      list.appendChild(li);
    }

    addGuide(
      "Standing rigging replacement and cost guide",
      "/content/27-how-much-does-it-cost-to-replace-standing-rigging"
    );

    if(typeof findRunning==="function" && findRunning(b||{})){
      addGuide(
        "Running rigging guide: halyards, sheets & control lines",
        "/content/72-running-rigging-complete-guide-to-sailboat-control-performance"
      );
    }

    var hasFurler=!!getFirstPath(b||{},[
      ["furlers"],
      ["furler"],
      ["furler_label"],
      ["furler_recommendation"]
    ]);

    var hasRodkicker=!!getFirstPath(b||{},[
      ["rod_kicker"],
      ["rodkicker"],
      ["rod_kicker_model"],
      ["deck_hardware","rod_kicker"]
    ]);

    if(hasFurler){
      addGuide(
        "Choosing the right headsail furler for your yacht",
        "/content/507-how-to-choose-the-right-headsail-furler"
      );
    }
    else if(hasRodkicker){
      addGuide(
        "Rodkicker service and gas strut guide",
        "/content/62-how-to-replace-a-selden-rodkicker-gas-strut"
      );
    }
    else {
      addGuide(
        "Yacht deck hardware guide",
        "/content/508-yacht-deck-hardware-guide-blocks-winches-cleats-travellers"
      );
    }

    addGuide("Replacement yacht mast costs", "/content/567-replacement-yacht-mast-costs");
    addGuide("Replacement yacht boom costs", "/content/568-replacement-yacht-boom-costs");
    addGuide("Replacing obsolete mast and boom sections", "/content/571-obsolete-yacht-mast-boom-sections");
    addGuide("Planning a complete mast and boom replacement", "/content/572-complete-yacht-mast-boom-replacement-project");
    addGuide("Mast and boom inspection findings", "/content/573-mast-boom-inspection-findings-examples");

    card.body.appendChild(list);

    var hub=el("p","rs-useful-guides-hub");
    var hubLink=el("a");
    hubLink.href="/content/category/2-rigging-knowledge-centre";
    hubLink.textContent="View the Rigging Knowledge Centre";
    hub.appendChild(hubLink);
    card.body.appendChild(hub);

    scope.appendChild(card.section);
  }
  /* MLMR_YACHT_GUIDES_END */
  function renderAll(getSelectedBoat){
    var scope = qs('#rs-output'); if (!scope) return;
    clearOutput(scope);
    var b = getSelectedBoat();
    /* Always render all sections (empty placeholders if no selection) */
    renderBoat(scope, b);

    renderStanding(scope, b);
    try{
      var tip=document.querySelector('.rs-top-tip');
      if(!tip){ tip=document.createElement('p'); tip.className='rs-top-tip'; }
      if (typeof RS_TEXT !== 'undefined' && RS_TEXT.tip_plain){ tip.innerHTML = RS_TEXT.tip_plain; }
      var out=document.getElementById('rs-output'); if(out) out.appendChild(tip);
    }catch(_e){}
    renderRunning(scope, b);
    renderFurler(scope, b);
    renderRodkicker(scope, b);
    renderWinches(scope, b);
    renderMastBoom(scope, b);
    renderUsefulGuides(scope, b);

    /* MLMR_UNIFIED_CTA_FINALISE_V2 */
    try{
      var rsScope = scope.parentNode;

      if (rsScope) {
        ensureBottomEstimate(rsScope);
      }

      if (
        typeof window.__RS_BIND_ESTIMATE_BUTTONS ===
        'function'
      ) {
        window.__RS_BIND_ESTIMATE_BUTTONS();
      }

      scrubLinks();
    }catch(_e){}
  }

  function populateSelectors(boats){
    var manuSel=qs('#rs-manu'), modelSel=qs('#rs-model');
    if (!manuSel||!modelSel) return function(){return{}};

    var manus = dedupeSorted(boats.map(function(b){ return b && b.manufacturer; }));
    manuSel.innerHTML='';
    var ph = el('option'); ph.value=''; ph.textContent='Select manufacturer…'; ph.disabled=true; ph.selected=true; ph.hidden=true;
    manuSel.appendChild(ph);

    if (!manus.length){
      var op0=el('option'); op0.disabled=true; op0.textContent='No manufacturers found';
      manuSel.appendChild(op0); modelSel.innerHTML='';
      return function(){return{}};
    }
    manus.forEach(function(m){ var o=el('option'); o.value=m; o.textContent=m; manuSel.appendChild(o); });

    function modelsFor(m){ var ms=[]; for (var i=0;i<boats.length;i++){ var b=boats[i]||{}; if (lc(b.manufacturer||'')===lc(m)) ms.push(b.model); } return dedupeSorted(ms); }
    function fillModels(){
      var manu=manuSel.value, models=modelsFor(manu);
      modelSel.innerHTML='';
      if (!models.length){ var op1=el('option'); op1.disabled=true; op1.selected=true; op1.textContent='No models found'; modelSel.appendChild(op1); }
      else { models.forEach(function(m){ var o=el('option'); o.value=m; o.textContent=m; modelSel.appendChild(o); }); modelSel.value=models[0]; }
      try{ modelSel.dispatchEvent(new Event('change',{bubbles:true})); }catch(e){}
    }
    manuSel.addEventListener('change', fillModels);

    return function getSelectedBoat(){
      var manu=manuSel.value, model=modelSel.value;
      for (var i=0;i<boats.length;i++){ var b=boats[i]||{}; if (lc(b.manufacturer||'')===lc(manu) && lc(b.model||'')===lc(model)) return b; }
      return {}; // empty -> renders placeholders
    };
  }

  function start(){
    // Capture the PHP-embedded yacht BEFORE ensureUI() replaces the CMS
    // placeholder. This is what lets static yacht pages avoid boats.json.
    try {
      var rsEmbedded = document.getElementById('rs-server-boat-data');
      var rsServerSection = document.querySelector('[data-rs-server-rendered="1"]');
      if (rsServerSection) {
      }
      if (rsEmbedded && rsEmbedded.textContent) {
        var rsEmbeddedText = rsEmbedded.textContent;
        var rsEmbeddedBoat = JSON.parse(rsEmbeddedText);
        if (rsEmbeddedBoat && rsEmbeddedBoat.manufacturer && rsEmbeddedBoat.model) {
          window.__RS_EMBEDDED_BOAT__ = rsEmbeddedBoat;
          window.__RS_SERVER_RENDERED = true;
        }
      }
    } catch(_e) {}

    // FTP bootstrap only: on the very first request after uploading 1.6.9,
    // filterCmsContent may have just been self-registered and therefore cannot
    // have run yet. In that one-request fallback case, the existing footer hook
    // supplies the embedded boat record. Remove only that footer-host copy. On
    // subsequent requests the summary is already inside the CMS placeholder.
    try {
      var rsFooterHost = document.getElementById('rs-server-footer-host');
      if (rsFooterHost && rsFooterHost.parentNode) {
        rsFooterHost.parentNode.removeChild(rsFooterHost);
      }
    } catch(_e) {}

    ensureUI();
    fetchBoats(function(boats){
      
        // Static CMS yacht pages already contain the exact server-resolved boat.
        // Prefer that embedded record instead of reconstructing manufacturer/model
        // from legacy or duplicated CMS URL slugs.
        try {
          if (window.__RS_IS_FLAT &&
              window.__RS_EMBEDDED_BOAT__ &&
              window.__RS_EMBEDDED_BOAT__.manufacturer &&
              window.__RS_EMBEDDED_BOAT__.model) {
            window.__RS_FLAT_SELECTED__ = window.__RS_EMBEDDED_BOAT__;
          }
        } catch(_e) {}
// Count manufacturers & models for Data Loaded
      try {
        var mans = new Set(), models = 0;
        for (var i=0;i<boats.length;i++){
          var b = boats[i]||{};
          if (b.manufacturer) mans.add((b.manufacturer+'').toLowerCase());
          if (b.model) models++;
        }
        var note = document.getElementById('rs-data-note');
        if (note){
          // Build "Manufacturers - XX: Models - YY" in italics (except "Data Loaded:")
          var tail = document.createElement('span');
          tail.textContent = 'Manufacturers - ' + mans.size + ': Models - ' + models;
          tail.style.fontStyle='italic';
          note.appendChild(tail);
        }
      } catch(_e) {}

      // Robust slug resolver (handles manufacturers with series word, e.g. "Beneteau Sense" + "Sense 46")
      try {
        // derive page key from boot or URL
        var pageKey = (function(){
          try {
            var k = (typeof window!=='undefined' && (window.RS_PAGE_KEY||'')).trim();
            if (k === 'page-name' || k === 'page_name') k = '';
            if (k) { k = k.replace(/^\d+-/, ''); }
            if (!k){
              var path = (location && location.pathname || '').split('/').filter(Boolean);
              var last = decodeURIComponent(path[path.length-1]||'').toLowerCase();
              k = last.replace(/^\d+-/, '');
            }
            // normalize
            return (function(s){
              s = (s||'').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
              s = s.replace(/['’]s\b/g, 's').replace(/['’]/g,'');
              s = s.replace(/&/g,' and ').replace(/\//g,'-').replace(/[()]/g,'');
              s = s.replace(/[^a-z0-9]+/g,'-').replace(/-+/g,'-').replace(/(^-|-$)/g,'');
              return s;
            })(k);
          } catch(_e){ return ''; }
        })();

        if (pageKey){
          var exactMap = Object.create(null);
          var relaxedMap = Object.create(null);
          function relax(sl){ return sl.replace(/\b(mk|mark)\d+\b/g,'$1').replace(/\b(yacht|yachts|class)\b/g,'').replace(/-+/g,'-').replace(/(^-|-$)/g,''); }

          for (var iM=0;iM<boats.length;iM++){
            var b = boats[iM]||{};
            if (!b.manufacturer || !b.model) continue;
            // normalize manu & model
            var m1 = (b.manufacturer+'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
            m1 = m1.replace(/['’]s\b/g,'s').replace(/['’]/g,'');
            m1 = m1.replace(/&/g,' and ').replace(/\//g,'-').replace(/[()]/g,'');
            m1 = m1.replace(/[^a-z0-9]+/g,'-').replace(/-+/g,'-').replace(/(^-|-$)/g,'');

            var m2 = (b.model+'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
            m2 = m2.replace(/['’]s\b/g,'s').replace(/['’]/g,'');
            m2 = m2.replace(/&/g,' and ').replace(/\//g,'-').replace(/[()]/g,'');
            m2 = m2.replace(/[^a-z0-9]+/g,'-').replace(/-+/g,'-').replace(/(^-|-$)/g,'');

            var slug = m1 + '-' + m2;
            // Decimal-alias fix: if model part is numeric segments (e.g., '36-25' or '39-0'),
            // also index a collapsed-digits alias (e.g., '3625', '390') so flat page slugs resolve.
            (function(){
              try{
                if (/^\d+(?:-\d+)+$/.test(m2)){
                  var m2digits = m2.replace(/-/g,'');
                  var slugAlt = m1 + '-' + m2digits;
                  exactMap[slugAlt] = b;
                }
              }catch(_e){}
            })();

            exactMap[slug] = b;
            if (b.guide_slug) exactMap[b.guide_slug] = b;
            relaxedMap[relax(slug)] = b;

            // ALT: if model starts with a token already present in manufacturer, also index alias without that leading token
            var firstTok = m2.split('-')[0];
            if (firstTok && ('-' + m1 + '-').indexOf('-' + firstTok + '-') > -1){
              var m2alt = m2.replace(new RegExp('^' + firstTok + '-'), '');
              if (m2alt && m2alt !== m2){
                var alt = m1 + '-' + m2alt;
                exactMap[alt] = b;
                relaxedMap[relax(alt)] = b;
              }
            }

          /* === RS PATCH: Hunter manufacturer variants + numeric collapse + dup-token strip === */
          (function(){
            try{
              function uniq(a){
                var s = Object.create(null), out = [];
                for (var i = 0; i < a.length; i++){
                  var v = a[i];
                  if (!v || s[v]) continue;
                  s[v] = 1;
                  out.push(v);
                }
                return out;
              }
              function manuVariants(mm){
                var out = [mm];
                var t = mm.replace(/-(?:uk|us|usa)$/, '');
                if (t !== mm) out.push(t);
                var t2 = t.replace(/-marine$/, '');
                if (t2 !== t) out.push(t2);
                var t3 = t2.replace(/-yachts?$/, '');
                if (t3 !== t2) out.push(t3);
                if (/^hunter(?:-|$)/.test(mm)) out.push('hunter');
                return uniq(out);
              }
              function stripDupManuToken(mm, model){
                var first = (model || '').split('-')[0] || '';
                return (first && ('-' + mm + '-').indexOf('-' + first + '-') > -1)
                  ? model.replace(new RegExp('^' + first + '-'), '')
                  : model;
              }
              function collapseNumericAnywhere(model){
                var parts = String(model || '').split('-');
                var firstNum = -1;
                for (var i = 0; i < parts.length; i++){
                  if (/^\d+$/.test(parts[i])){
                    firstNum = i;
                    break;
                  }
                }
                if (firstNum === -1) return null;
                var numericCount = 0;
                for (var j = firstNum; j < parts.length; j++){
                  if (/^\d+$/.test(parts[j])) numericCount++;
                }
                if (numericCount < 2) return null;
                var head = parts.slice(0, firstNum).join('-');
                var digits = parts.slice(firstNum).join('');
                return (head ? head + '-' : '') + digits;
              }

              // For each boat we already computed m1/m2 in the loop above.
              // Re-iterate over boats to build extra Hunter-friendly aliases.
              for (var iH = 0; iH < boats.length; iH++){
                var bH = boats[iH] || {};
                if (!bH.manufacturer || !bH.model) continue;
                var m1H = (bH.manufacturer+'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
                m1H = m1H.replace(/['’]s\b/g,'s').replace(/['’]/g,'');
                m1H = m1H.replace(/&/g,' and ').replace(/\//g,'-').replace(/[()]/g,'');
                m1H = m1H.replace(/[^a-z0-9]+/g,'-').replace(/-+/g,'-').replace(/(^-|-$)/g,'');

                var m2H = (bH.model+'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
                m2H = m2H.replace(/['’]s\b/g,'s').replace(/['’]/g,'');
                m2H = m2H.replace(/&/g,' and ').replace(/\//g,'-').replace(/[()]/g,'');
                m2H = m2H.replace(/[^a-z0-9]+/g,'-').replace(/-+/g,'-').replace(/(^-|-$)/g,'');

                var m1Vars = manuVariants(m1H);
                var m2Base = m2H;
                var m2NoDup = stripDupManuToken(m1H, m2Base);
                var m2Coll = collapseNumericAnywhere(m2Base);
                var m2NoDupColl = collapseNumericAnywhere(m2NoDup);
                var m2Vars = uniq([m2Base, m2NoDup, m2Coll, m2NoDupColl]);

                for (var iA = 0; iA < m1Vars.length; iA++){
                  for (var iB = 0; iB < m2Vars.length; iB++){
                    var k = m1Vars[iA] + '-' + m2Vars[iB];
                    try { exactMap[k] = bH; } catch(_e){}
                    try { relaxedMap[relax(k)] = bH; } catch(_e){}
                  }
                }
              }
            }catch(_e){}
          })();

          /* Extra fallback: direct search for Hunter Pilot 27 if still not matched */
          if (!exactMap[pageKey] && pageKey === 'hunter-pilot-27'){
            try{
              var bestHP = null;
              for (var iHP = 0; iHP < boats.length; iHP++){
                var bHP = boats[iHP] || {};
                var manu = (bHP.manufacturer || '').toLowerCase();
                var model = (bHP.model || '').toLowerCase();
                if (manu.indexOf('hunter') !== -1 &&
                    model.indexOf('pilot') !== -1 &&
                    model.indexOf('27') !== -1){
                  bestHP = bHP;
                  break;
                }
              }
              if (bestHP){
                exactMap[pageKey] = bestHP;
                try { relaxedMap[relax(pageKey)] = bestHP; } catch(_e){}
              }
            }catch(_e){}
          }

          }

          var match = exactMap[pageKey];
          if (!match){
            var rk = relax(pageKey);
            match = exactMap[rk] || relaxedMap[rk];
            if (!match){
              var keys = Object.keys(exactMap);
              for (var ii=0; ii<keys.length; ii++){
                var kk = keys[ii], rr = relax(kk);
                if (rr === rk || rr.startsWith(rk) || rk.startsWith(rr)){ match = exactMap[kk]; break; }
              }
            }
          }
          if (match){
            window.__RS_FLAT_SELECTED__ = match;
} else {
}
        }
      } catch(e){ try{ console.warn('[RS] Flat resolver error', e); }catch(_){}} 

      // Flat page forced selection (exact match on normed manufacturer+model)
      try {
        var cfg = (typeof detectFlatConfig==='function') ? detectFlatConfig() : null;
        if (cfg){
          var wantM = __norm1(cfg.manufacturer);
          var wantMoTok = __norm2(cfg.model);
          var best = null;
          for (var i2=0; i2<boats.length; i2++){
            var bb = boats[i2] || {};
            if (__norm1(bb.manufacturer) === wantM && __norm2(bb.model) === wantMoTok){ best = bb; break; }
          }
          if (best){
            // Override getSel later
            window.__RS_FLAT_SELECTED__ = best;
          }
        }
      } catch(_e) {}

      var getSel = populateSelectors(boats); if (window.__RS_FLAT_SELECTED__) { getSel = function(){ return window.__RS_FLAT_SELECTED__; }; }
      window.__RS_ESTIMATE_SELECTED_BOAT = getSel;

      /* === RS STATE PERSISTENCE (localStorage) ============================
         Persists selected Manufacturer/Model + "Include in estimate" checks
         across navigation (even after closing/reopening the tab/browser).
      ==================================================================== */
      (function(){
        try{
          if (window.__RS_FLAT_SELECTED__) return; // don't override forced flat pages

          var LS_KEY = 'riggingselector.state.v1';
          var scope = qs('.riggingselector-scope') || document;

          function safeParse(s){ try{ return JSON.parse(s||''); }catch(_e){ return null; } }
          function optText(sel){
            try{
              if (!sel || sel.selectedIndex == null || sel.selectedIndex < 0) return '';
              var o = sel.options[sel.selectedIndex];
              return (o && (o.text || o.value)) ? String(o.text || o.value) : '';
            }catch(_e){ return ''; }
          }
          function isPlaceholderText(t){ return __rs_isPlaceholderVal(t); }
          function setSelectByTextOrValue(sel, want){
            if (!sel || want == null) return false;
            var w = String(want);
            // try direct value match first
            try{ sel.value = w; if (String(sel.value) === w) return true; }catch(_e){}
            // fallback: iterate options by text/value
            try{
              var opts = sel.options || [];
              for (var i=0;i<opts.length;i++){
                var o = opts[i];
                var tv = String((o && (o.text || o.value)) ? (o.text || o.value) : '');
                if (tv === w){ sel.selectedIndex = i; return true; }
              }
            }catch(_e){}
            return false;
          }

          function collectChecks(){
            var out = {};
            try{
              var cbs = scope.querySelectorAll('input[type="checkbox"]');
              for (var i=0;i<cbs.length;i++){
                var cb = cbs[i];
                // only persist estimate toggles (heuristic: label contains "Include" or class/id hints)
                var id = cb.id || cb.name || '';
                var cls = cb.className || '';
                var keep = false;
                if (id && /estimate|include/i.test(id)) keep = true;
                if (!keep && cls && /estimate|include/i.test(cls)) keep = true;
                if (!keep){
                  // check nearest label text
                  var lab = null;
                  try{ lab = cb.closest ? cb.closest('label') : null; }catch(_e){}
                  var lt = lab ? String(lab.textContent||'') : '';
                  if (/include\s+in\s+estimate/i.test(lt)) keep = true;
                }
                if (keep){
                  var key = id || ('idx_'+i);
                  out[key] = !!cb.checked;
                }
              }
            }catch(_e){}
            return out;
          }

          function saveState(){
            try{
              var manuSel = qs('#rs-manu');
              var modelSel = qs('#rs-model');
              if (!manuSel || !modelSel) return;

              var manu = optText(manuSel);
              var model = optText(modelSel);

              // don't overwrite with placeholders
              if (isPlaceholderText(manu)) manu = '';
              if (isPlaceholderText(model)) model = '';

              var payload = {
                manu: manu,
                model: model,
                checks: collectChecks(),
                ts: Date.now()
              };
              localStorage.setItem(LS_KEY, JSON.stringify(payload));
            }catch(_e){}
          }

          function applyChecks(saved){
            try{
              if (!saved || !saved.checks) return;
              var cbs = scope.querySelectorAll('input[type="checkbox"]');
              for (var i=0;i<cbs.length;i++){
                var cb = cbs[i];
                var key = cb.id || cb.name || ('idx_'+i);
                if (Object.prototype.hasOwnProperty.call(saved.checks, key)){
                  cb.checked = !!saved.checks[key];
                }
              }
            }catch(_e){}
          }

          function restoreState(){
            try{
              var raw = localStorage.getItem(LS_KEY);
              if (!raw) return false;
              var saved = safeParse(raw);
              if (!saved) return false;

              var manuSel = qs('#rs-manu');
              var modelSel = qs('#rs-model');
              if (!manuSel || !modelSel) return false;

              if (!saved.manu && !saved.model) return false;

              function dispatchChange(el){
                try{ el.dispatchEvent(new Event('change', {bubbles:true})); }
                catch(_e){ try{ el.onchange && el.onchange(); }catch(_e2){} }
              }

              function currentOptText(sel){
                try{
                  if (!sel || sel.selectedIndex == null || sel.selectedIndex < 0) return '';
                  var o = sel.options[sel.selectedIndex];
                  return String((o && (o.text || o.value)) ? (o.text || o.value) : '');
                }catch(_e){ return ''; }
              }

              function trySetModelAndFinish(){
                try{
                  if (saved.model){
                    setSelectByTextOrValue(modelSel, saved.model);
                    dispatchChange(modelSel);
                  }
                  // apply checkbox states after the UI has had a moment to render
                  setTimeout(function(){ applyChecks(saved); }, 80);
                }catch(_e){}
              }

              // Set manufacturer first (to repopulate model list)
              if (saved.manu){
                setSelectByTextOrValue(manuSel, saved.manu);
                dispatchChange(manuSel);
              }

              // Models are sometimes populated asynchronously (after JSON fetch / render),
              // so retry setting the model until the option exists (or we give up).
              var wantModel = saved.model ? String(saved.model) : '';
              if (!wantModel){
                setTimeout(function(){ applyChecks(saved); }, 80);
                return true;
              }

              var maxTries = 40;          // ~4 seconds total
              var delayMs  = 100;

              (function retry(i){
                try{
                  // if model list is still placeholder/empty, keep waiting
                  var hasOptions = !!(modelSel.options && modelSel.options.length > 1);
                  var curTxt = currentOptText(modelSel);
                  var curVal = '';
                  try{ curVal = String(modelSel.value||''); }catch(_e){}

                  // attempt set
                  setSelectByTextOrValue(modelSel, wantModel);

                  var afterTxt = currentOptText(modelSel);
                  var afterVal = '';
                  try{ afterVal = String(modelSel.value||''); }catch(_e){}

                  var matched =
                    (afterVal && afterVal === wantModel) ||
                    (afterTxt && afterTxt === wantModel);

                  // if we matched, or the wanted option exists (even if select didn't stick),
                  // trigger change and finish.
                  if (matched){
                    dispatchChange(modelSel);
                    trySetModelAndFinish();
                    return;
                  }

                  // If options haven't loaded yet, or we didn't match, try again.
                  if (i < maxTries){
                    setTimeout(function(){ retry(i+1); }, delayMs);
                  }else{
                    // give up gracefully: still apply checks
                    setTimeout(function(){ applyChecks(saved); }, 80);
                  }
                }catch(_e){
                  if (i < maxTries) setTimeout(function(){ retry(i+1); }, delayMs);
                }
              })(0);

              return true;
            }catch(_e){ return false; }
          }

          // Save on key lifecycle moments
          try{
            scope.addEventListener('change', function(e){
              var t = e && e.target;
              if (!t) return;
              if (t.matches && (t.matches('#rs-manu') || t.matches('#rs-model') || t.matches('input[type="checkbox"]'))){
                saveState();
              }
            }, true);
          }catch(_e){}

          // Save before following any link on the page (capture phase)
          try{
            document.addEventListener('click', function(e){
              var a = e && e.target;
              if (!a) return;
              // climb up to nearest <a>
              while (a && a !== document && a.tagName !== 'A'){ a = a.parentNode; }
              if (!a || a.tagName !== 'A') return;
              var href = a.getAttribute('href') || '';
              if (!href || href.charAt(0) === '#') return;
              saveState();
            }, true);
          }catch(_e){}

          try{ window.addEventListener('beforeunload', saveState); }catch(_e){}
          try{ document.addEventListener('visibilitychange', function(){ if (document.visibilityState === 'hidden') saveState(); }); }catch(_e){}
          try{
            window.addEventListener('pageshow', function(){
              restoreState();

              setTimeout(function(){
                try{ renderAll(getSel); }catch(_e){}
              }, 0);
            });
          }catch(_e){}

          // Initial restore
          restoreState();

          setTimeout(function(){
            try{ renderAll(getSel); }catch(_e){}
          }, 0);
        }catch(_e){}
      })();

      var modelSel=qs('#rs-model'); if (modelSel && modelSel.offsetParent!==null) modelSel.addEventListener('change', function(){ renderAll(getSel); if (window.rs_rewriteAllRopeLinks) window.rs_rewriteAllRopeLinks(document); });
var manuSel=qs('#rs-manu'); if (manuSel && manuSel.offsetParent!==null) manuSel.addEventListener('change', function(){ renderAll(getSel); if (window.rs_rewriteAllRopeLinks) window.rs_rewriteAllRopeLinks(document); });

      /* MLMR analytics: yacht selected by user */
      function mlmrTrackYachtSelected(ev){
        if (!ev || ev.isTrusted !== true) return;

        var __manu = manuSel ? String(manuSel.value || '').trim() : '';
        var __model = modelSel ? String(modelSel.value || '').trim() : '';

        if (!__manu || !__model) return;

        try{
          window.dataLayer = window.dataLayer || [];
          window.dataLayer.push({
            event: 'yacht_selected',
            manufacturer: __manu,
            model: __model,
            source: 'rigging_selector'
          });
        }catch(_e){}
      }

      if (modelSel) modelSel.addEventListener('change', mlmrTrackYachtSelected);
var rsBenchPromise = null;
try{ if (typeof rs_loadBenchmarks==='function') rsBenchPromise = rs_loadBenchmarks(); }catch(_e){}
renderAll(getSel);
      // Master selector pages still refresh when an async benchmark fetch completes.
      // Static yacht pages already have the benchmark data synchronously, so a
      // second table render would only create avoidable layout shift.
      try{ if (rsBenchPromise && !window.__RS_BENCHMARKS_EMBEDDED) rsBenchPromise.then(function(){ try{ renderAll(getSel); if (window.rs_rewriteAllRopeLinks) window.rs_rewriteAllRopeLinks(document); }catch(_e){} }); }catch(_e){}
      try{ if (window.rs_rewriteAllRopeLinks) window.rs_rewriteAllRopeLinks(document); attach(); updateTopIntro(getSel()); ensureTipFlat(); scrubLinks(); var mo=new MutationObserver(function(){ if (window.rs_rewriteAllRopeLinks) window.rs_rewriteAllRopeLinks(document); scrubLinks(); attach(); ensureTipFlat();}); var scope=qs('.riggingselector-scope'); if(scope) mo.observe(scope,{subtree:true, childList:true}); }catch(_e){}
    });
  }

  if (document.readyState==='complete'||document.readyState==='interactive'){ setTimeout(start,0); }
  else { document.addEventListener('DOMContentLoaded', start, {once:true}); }
})();

/* === RS Enquiry: Multi-button + Always-pass Flags (2025-10-27) ============ */
(function(){
  'use strict';

  var ENQ_BASE = '/content/435-rigging-replacement-enquiry-form';

  function qs(sel, root){ return (root||document).querySelector(sel); }
  function qsa(sel, root){ return Array.prototype.slice.call((root||document).querySelectorAll(sel)); }
  function sectionParamKey(sectionName){
    var s = String(sectionName || '').toLowerCase();
    if (!s) return null;
    if (s.indexOf('running')>-1) return 'RunningRigging';
    if (s.indexOf('genoa')>-1 || s.indexOf('furler')>-1) return 'GenoaFurler';
    if (s.indexOf('kicker')>-1 || s.indexOf('rodkicker')>-1) return 'KickerSystems'; // normalized to KickerSystems for outbound
    if (s.indexOf('winch')>-1) return 'Winches';
    if (s.indexOf('mast')>-1 || s.indexOf('boom')>-1) return 'MastBoom';
    return null;
  }

  function collectParams(){
    var manuSel  = qs('#rs-manu');
    var modelSel = qs('#rs-model');

    var Manufacturer = '';
    var Model        = '';

    if (manuSel && manuSel.selectedIndex != null && manuSel.selectedIndex >= 0){
      var opt = manuSel.options[manuSel.selectedIndex];
      Manufacturer = opt ? (opt.text || opt.value || '') : '';
    }
    if (modelSel && modelSel.selectedIndex != null && modelSel.selectedIndex >= 0){
      var opt2 = modelSel.options[modelSel.selectedIndex];
      Model = opt2 ? (opt2.text || opt2.value || '') : '';
    }

    // Clean placeholders (e.g., "Select manufacturer…")
    var lowM = (Manufacturer||'').toLowerCase();
    var lowMd = (Model||'').toLowerCase();
    var isManuPlaceholder = (lowM.indexOf('select manufacturer') !== -1);
    var isModelPlaceholder = (lowMd.indexOf('select model') !== -1);
    if (isManuPlaceholder) Manufacturer = '';
    if (isModelPlaceholder) Model = '';

// Flat-mode/global fallbacks
    try{
      if (!Manufacturer && typeof window !== 'undefined' && window.__RS_FLAT_MANU) Manufacturer = window.__RS_FLAT_MANU;
      if (!Model && typeof window !== 'undefined' && window.__RS_FLAT_MODEL) Model = window.__RS_FLAT_MODEL;
    }catch(_e){}

    // As a last resort, parse the current boat title (e.g., "Albin Alpha 29")
    if ((!Manufacturer || !Model)){
      var h = qs('.rs-col1 h3');
      if (h){
        var t = String(h.textContent||'').trim();
        if (t){
          var sp = t.indexOf(' ');
          if (sp > 0){
            if (!Manufacturer) Manufacturer = t.slice(0, sp);
            if (!Model) Model = t.slice(sp+1);
          } else {
            if (!Model) Model = t;
          }
        }
      }
    }

    var incLine = qs('.rs-cost-line--inc');
    var exLine  = qs('.rs-cost-line--ex');
    var RiggingCost = incLine && incLine.textContent && incLine.textContent.trim() ? incLine.textContent.trim()
                      : (exLine && exLine.textContent && exLine.textContent.trim() ? exLine.textContent.trim() : '');

    var flags = {};
    qsa('input.rs-est[type="checkbox"]').forEach(function(cb){
      var name = cb.getAttribute('data-section') || '';
      var key  = sectionParamKey(name);
      if (!key) return;
      if (cb.checked) flags[key] = 1;
    });

    return { Manufacturer: Manufacturer, Model: Model, RiggingCost: RiggingCost, flags: flags };
  }

  function buildURLFull(params){
    var u = new URL(ENQ_BASE, (typeof window!=='undefined' && window.location && window.location.origin) ? window.location.origin : 'https://martinleaning.co.uk');
    if (params.Manufacturer) u.searchParams.set('Manufacturer', params.Manufacturer);
    if (params.Model)        u.searchParams.set('Model',        params.Model);
    if (params.RiggingCost)  u.searchParams.set('RiggingCost',  params.RiggingCost);
    Object.keys(params.flags||{}).forEach(function(k){
      if (params.flags[k]) u.searchParams.set(k, '1');
    });
    return u.toString();
  }

  function buildURLFlagsOnly(params){
    try{
      var m  = String(params.Manufacturer||'').trim();
      var md = String(params.Model||'').trim();
      if (!m && !md){
        return ENQ_BASE;
      }
    }catch(_e){}
    var u = new URL(ENQ_BASE, (typeof window!=='undefined' && window.location && window.location.origin) ? window.location.origin : 'https://martinleaning.co.uk');
    Object.keys(params.flags||{}).forEach(function(k){
      if (params.flags[k]) u.searchParams.set(k, '1');
    });
    return u.toString();
  }

  function attach(){
    var buttons = qsa('.rs-request-btn');
    if (!buttons.length) return;

    buttons.forEach(function(btn){
      if (btn._rsBound) return;
      btn._rsBound = true;
      btn.addEventListener('click', function(ev){
        try{
          var params = collectParams();
    // SAFE GUARD: ensure __rs_isPlaceholderVal exists before use
    if (typeof __rs_isPlaceholderVal !== 'function'){
      window.__rs_isPlaceholderVal = function(v){
        try{
          var s = (''+(v||'')).trim().toLowerCase().replace(/\u2013|\u2014/g,'-');
          return (!s) || s==='-' || s==='name' || s==='manufacturer' || s==='model' ||
                 /^select\b/.test(s) || s==='a manufacturer/model' || s==='a manufacture/model';
        }catch(_e){ return true; }
      };
    }

    // [RS v12 PATCH] Flat-mode param fix: ensure Manufacturer/Model come from resolved boat
    try{
      if (typeof window !== 'undefined' && window.__RS_IS_FLAT && window.__RS_FLAT_SELECTED__){
        var __b = window.__RS_FLAT_SELECTED__;
        if (__b){
          if (__b.manufacturer){ params.Manufacturer = __b.manufacturer; }
          if (__b.model || __b.name){ params.Model = (__b.model || __b.name); }
          // In flat mode with a resolved boat, treat as non-placeholder
          isPlaceholder = false;
        }
      }
    }catch(_e){}
    // [RS v12 PATCH] Dynamic-mode blank guard (no params if both are placeholders)
    var __dynBlank = (!window.__RS_IS_FLAT) &&
                     __rs_isPlaceholderVal(params.Manufacturer) &&
                     __rs_isPlaceholderVal(params.Model);
    if (__dynBlank){ isPlaceholder = true; }

          if (typeof window !== 'undefined'){ try{ ensureTipFlat(); }catch(_e){}
            if ((!params.Manufacturer || params.Manufacturer.toLowerCase().indexOf('select manufacturer')!==-1) && window.__RS_FLAT_MANU) params.Manufacturer = window.__RS_FLAT_MANU;
            if ((!params.Model || params.Model.toLowerCase().indexOf('select model')!==-1) && window.__RS_FLAT_MODEL) params.Model = window.__RS_FLAT_MODEL;
          }
          var m = String(params.Manufacturer||'').trim().toLowerCase();
          var isPlaceholder = (!m || m.indexOf('select manufacturer') !== -1);

          var url = (typeof window !== 'undefined' && window.__RS_IS_FLAT) ? buildURLFull(params) : (isPlaceholder ? buildURLFlagsOnly(params) : buildURLFull(params));
    // [RS v12 PATCH] If dynamic & blank, force base URL (no params)
    if (typeof __dynBlank !== 'undefined' && __dynBlank){ url = ENQ_BASE; }


          console.groupCollapsed('%cRS Enquiry','background:#222;color:#0ff;padding:2px 6px;border-radius:4px');
          console.groupEnd();

          /* R6.3.3: consent-gated attribution from resolved catalogue selection. */
          try {
            if (typeof window.mlmrRememberEstimate === 'function') {
              window.mlmrRememberEstimate(
                typeof window.__RS_ESTIMATE_SELECTED_BOAT === 'function' ? window.__RS_ESTIMATE_SELECTED_BOAT() : null,
                window.__RS_IS_FLAT ? 'rigging_guide' : 'rigging_selector', url);
            }
          } catch (_e) {}
          /* MLMR analytics: Request Estimate click */
          ev.preventDefault();

          var __mlmrNavigated = false;
          var __mlmrGo = function(){
            if (__mlmrNavigated) return;
            __mlmrNavigated = true;
            window.location.href = url;
          };

          try{
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
              event: 'request_estimate_click',
              manufacturer: String(params.Manufacturer || '').trim(),
              model: String(params.Model || '').trim(),
              source: (window.__RS_IS_FLAT ? 'rigging_guide' : 'rigging_selector'),
              eventCallback: __mlmrGo,
              eventTimeout: 600
            });

            setTimeout(__mlmrGo, 700);
          }catch(_e){
            __mlmrGo();
          }
        }catch(e){
          console.error('RS Enquiry error:', e);
          // let default click proceed if something fails
        }
      }, { passive:false });
    });
  }

  /* MLMR_SHARED_ESTIMATE_BINDER_V2 */
  window.__RS_BIND_ESTIMATE_BUTTONS = attach;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function(){ setTimeout(attach, 50); });
  } else {
    try{ ensureCSS(); }catch(_e){}
    setTimeout(attach, 50);
  }
})();
/* === End RS Enquiry: Multi-button + Always-pass Flags ====================== */


/* === Minimal VAT tweak (no ex-VAT; inc-VAT hides when empty) ============== */
(function(){
  'use strict';
  function qsa(sel, root){ return Array.prototype.slice.call((root||document).querySelectorAll(sel)); }
  function hasDigits(t){ return /\d/.test(String(t||'')); }

  function applyToInc(inc){
    if (!inc) return;
    var toggle = function(){
      var txt = inc.textContent || '';
      inc.style.display = (hasDigits(txt) || /^Request Quote\s*$/i.test(txt.trim())) ? '' : 'none';
    };
    toggle();
    try{
      var mo = new MutationObserver(toggle);
      mo.observe(inc, { childList:true, characterData:true, subtree:true });
    }catch(_){}
  }

  
  function ensureCSS(){
    try{
      var id='rs-dynamic-css';
      if (document.getElementById(id)) return;
      var style=document.createElement('style');
      style.id=id; style.type='text/css';
      var cssLines = [
  ".rs-topbar{margin:0 0 4px; position:relative}",
  ".rs-topbar::after{content:\"\"; display:block; clear:both}",
  "/* Top area: paragraphs left (normal flow), button floats right */",
  ".rs-top-left{float:none}",
  ".rs-top-right{float:right; margin-left:12px}",
  ".rs-top-right .rs-request-btn{white-space:nowrap}",
  "/* Keep paragraphs consistent */",
  ".rs-top-intro,.rs-top-disclaimer,.rs-top-tip{margin:0 0 6px;font-size:inherit;line-height:1.3}",
  "/* Panels and tables */",
  ".rs-card{margin:5px 0 !important}",
  ".rs-table thead th{background:#f5f5f5 !important;}",
  ".rs-table{border-radius:8px;overflow:hidden;}",
  "/* Mobile float wrap (button inside left) */",
  "@media (max-width: 600px){ .rs-topbar{ display:block; margin-bottom:6px } .rs-top-right{ float:none } .rs-top-left .rs-request-btn{ float:right; margin-left:8px; display:inline-block } }",
  "/* Desktop flex alignment */",
  "@media (min-width: 601px){ .rs-topbar{ display:flex; align-items:flex-start } .rs-top-left{ float:none; flex:1 1 auto; min-width:0 } .rs-top-right{ float:none; margin-left:12px } .rs-top-right .rs-request-btn{ margin-top:0 } }"
];
      style.appendChild(document.createTextNode(cssLines.join("\n")));      document.head.appendChild(style);
    }catch(_e){}
  }
function bootstrap(){
    ensureCSS();
    // remove ex-VAT lines entirely
    qsa('.rs-cost-line--ex').forEach(function(ex){
      try{ ex.remove(); }catch(_){ if (ex && ex.parentNode) ex.parentNode.removeChild(ex); }
    });
    // setup inc-VAT autohide
    qsa('.rs-cost-line--inc').forEach(applyToInc);
  }

  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', bootstrap);
  } else {
    try{ ensureCSS(); }catch(_e){}
    bootstrap();
  }
})();




// Ensure mobile button-first order for float-wrap behavior
(function(){
  function ensureMobileButtonFirst(){
    try{
      var bar = document.querySelector('.rs-topbar');
      if (!bar) return;
      var left = bar.querySelector('.rs-top-left');
      var right = bar.querySelector('.rs-top-right');
      if (!left || !right) return;

      var isMobile = window.matchMedia('(max-width: 600px)').matches;

      // If mobile, move the button container before the text container
      if (isMobile){
        if (right.nextElementSibling !== left){
          // Place right before left
          if (bar.firstElementChild !== right){
            bar.insertBefore(right, bar.firstElementChild);
          }
        }
      } else {
        // Desktop: ensure left then right
        if (left.nextElementSibling !== right){
          bar.insertBefore(right, left.nextElementSibling);
        }
      }
    }catch(e){}
  }

  // Run on load and on resize/orientation change
  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', ensureMobileButtonFirst);
  } else {
    try{ ensureMobileButtonFirst(); }catch(e){}
  }
  window.addEventListener('resize', ensureMobileButtonFirst);
  window.addEventListener('orientationchange', ensureMobileButtonFirst);
})();


// Ensure topbar order for mobile wrapping: move button before text at <=600px
(function(){
  function ensureTopbarOrder(){
    try{
      var scopes = document.querySelectorAll('.riggingselector-scope');
      scopes.forEach(function(scope){
        var bar   = scope.querySelector('.rs-topbar');
        var left  = bar ? bar.querySelector('.rs-top-left') : null;
        var right = bar ? bar.querySelector('.rs-top-right') : null;
        var btn   = bar ? bar.querySelector('.rs-request-btn') : null;
        if (!bar || !left || !right || !btn) return;
        if (window.matchMedia('(max-width: 600px)').matches){
          // Mobile: ensure button is the first child inside left (floats right) so text wraps under it
          if (btn.parentNode !== left || left.firstChild !== btn){
            left.insertBefore(btn, left.firstChild);
          }
        } else {
          // Desktop: restore button into right and order left then right
          if (btn.parentNode !== right){
            right.appendChild(btn);
          }
          if (left.nextSibling !== right){
            bar.insertBefore(left, right);
          }
        }
      });
    }catch(e){}
  }
  // Run on load and resize
  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', ensureTopbarOrder);
  } else {
    ensureTopbarOrder();
  }
  window.addEventListener('resize', ensureTopbarOrder);
})();


/* --- RS: Rope link parameter helper --- */
(function(){
  function rs_parseNum(txt){
    if(!txt) return "";
    var m = String(txt).replace(',', '.').match(/(\d+(?:\.\d+)?)/);
    return m ? m[1] : "";
  }
  function rs_rewriteRopeAnchor(a){
    try{
      var tr = a.closest('tr');
      if(!tr) return;
      var tds = tr.querySelectorAll('td');
      if(tds.length < 4) return;
      var dia = rs_parseNum((tds[1].textContent||'').trim());   // "10 mm" -> "10"
      var len = rs_parseNum((tds[2].textContent||'').trim());   // "30.2 m" or "14.1 m per sheet" -> "30.2" / "14.1"
      var href = a.getAttribute('href') || "";
      if(!href) return;
      var u = new URL(href, window.location.origin);
      if(dia) u.searchParams.set('Diameter', dia);
      if(len) u.searchParams.set('Length', len);
      a.setAttribute('href', u.toString());

    }catch(e){}
  }
  function rs_rewriteAllRopeLinks(scope){
    try{
      scope = scope || document;
      var links = scope.querySelectorAll('.rs-output a[href*="/running-rigging/"]');
      links.forEach(rs_rewriteRopeAnchor);

      /* MLMR running-rigging commercial presentation */
      var runningTables = scope.querySelectorAll('.rs-output table');

      runningTables.forEach(function(table){
        var headers = table.querySelectorAll('th');

        if (
          headers.length >= 4 &&
          /^rope$/i.test((headers[3].textContent || '').trim())
        ) {
          headers[3].textContent = 'Recommended Rope';
        }
      });

    }catch(e){}
  }
  // Initial pass once DOM is interactive/ready
  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', function(){ rs_rewriteAllRopeLinks(document); }, {once:true});
  } else {
    rs_rewriteAllRopeLinks(document);
  }
  // Delegated click to ensure params exist even if hrefs are touched later
  document.addEventListener('click', function(ev){
    var a = ev.target && ev.target.closest && ev.target.closest('a[href*="/running-rigging/"]');
    if(!a) return;
    rs_rewriteRopeAnchor(a);
  }, true);
  // Expose for manual calls after re-render
  window.rs_rewriteAllRopeLinks = rs_rewriteAllRopeLinks;
})();



/* ==========================================================================
   RS FULL PATCH REV4 2025-11-11
   Integrated text fixes + Production normalization + Rodkicker gas rule + H2 restore.
   This block is self-contained and will survive dynamic re-renders.
   ========================================================================== */
(function(){
  const REV = 'RS FULL PATCH REV4 2025-11-11';
  if (window.__RS_FULL_PATCH_REV4__) { return; }
  window.__RS_FULL_PATCH_REV4__ = true;

  // ---------- helpers ----------
  const MAP = { 'BE':'Belgium', 'Fr':'France','FR':'France','ITALY':'Italy' };
  function titleCase(s){ return s.replace(/\w\S*/g, t=>t[0].toUpperCase()+t.slice(1).toLowerCase()); }
  function normalizeCountryToken(tok){
    const t = (tok||'').trim();
    if (MAP[t]) return MAP[t];
    if (/^[A-Z]{3,}$/.test(t)) return titleCase(t);
    return t;
  }

  function ensureH2(){
    try{
      var left = document.querySelector('.rs-top-left');
      if (!left){ return false; }
      var h2 = left.querySelector('h2.rs-h2') || left.querySelector('h2');
      if (!h2){
        h2 = document.createElement('h2');
        h2.className = 'rs-h2';
        left.prepend(h2);
      }
      if (typeof RS_TEXT !== 'undefined' && typeof RS_TEXT.h2_main === 'string'){
        if (h2.textContent !== RS_TEXT.h2_main){
          h2.innerHTML = RS_TEXT.h2_main;
        }
      }
      return true;
    }catch(e){
      console.warn('[RS REV4] ensureH2 error', e);
      return false;
    }
  }


  function fixIntro(){
    const el = document.querySelector('.rs-top-left .rs-top-intro');
    if (!el) return false;
    let html = el.innerHTML;

    // Remove sentences/phrases per spec
    html = html.replace(/Indicative rigging and deck hardware costs are shown below\.?\s*/i,'');
    html = html.replace(/to see indicative rigging and deck hardware costs\.?\s*/i,'');

    // Country short code -> full
    html = html.replace(/(manufactured in\s+)([A-Za-z\.]+)(\s+from)/i,
      (m,p1,c,p3)=> p1 + normalizeCountryToken(c) + p3);

    if (el.innerHTML !== html){ el.innerHTML = html; return true; }
    return false;
  }

  function normalizeProduction(){
    const nodes = [...document.querySelectorAll('.rs-col1 .rs-sub, .rs-boat-summary > .rs-sub, .rs-top-left .rs-sub')];
    let normalized = 0;
    nodes.forEach(n=>{
      let txt = n.textContent;

      // Normalize "Production : COUNTRY: yyyy - —" -> "Production : Country: yyyy - Current"
      if (/^Production\s*:/i.test(txt)){
        txt = txt.replace(/^(Production\s*:\s*)([^:]+)(\s*:)/i, (m,p1,country,p3)=> p1 + normalizeCountryToken(country) + p3);
        // dash to Current (— or - )
        txt = txt.replace(/-\s*[—-]\s*$/,'- Current');
        // uppercase COUNTRY forms
        txt = txt.replace(/Production\s*:\s*([A-Z]{3,})\s*:/, (m,cc)=> 'Production : ' + titleCase(cc) + ' :');
      }

      // Also catch "manufactured in XX from ..."
      txt = txt.replace(/(manufactured in\s+)([A-Za-z\.]+)(\s+from)/i,
        (m,p1,c,p3)=> p1 + normalizeCountryToken(c) + p3);

      if (n.textContent !== txt){ n.textContent = txt; normalized++; }
    });
  }

  function fixCopy(){
    let count = 0;
    const textNodes = [];
    document.querySelectorAll('.rs-card, .rs-card-body, .rs-grid, .rs-table').forEach(w=>{
      w.querySelectorAll('*').forEach(node=>{
        if (node.childNodes && node.childNodes.length===1 && node.childNodes[0].nodeType===3){
          textNodes.push(node);
        }
      });
    });

    textNodes.forEach(node=>{
      const t = node.textContent.trim();

      // ISSUE 2
      if (/^Indicative Costs\s*\/\s*Details are provided\. Exc\. fitting and delivery\.?$/i.test(t)){
        node.textContent = 'Indicative Costs exc. Delivery and Fitting, Diameters and Lengths';
        count++;
      }

      // ISSUE 3
      if (/^Line diameters, lengths & rope suggestions\.$/i.test(t)){
        node.textContent = 'Line diameters, lengths & rope suggestions';
        count++;
      }
    });

    
  }

  // Rodkicker gas rule:
  // If Recommendation cell is em dash "—" (no rod) OR gas URL absent in markup context, show "-" in Replacement Gas cell.
  // Else derive gas type from "Seldén Rodkicker X (Normal/Hard/Extra Hard)" if present.
  function fixRodkicker(){
    const card = [...document.querySelectorAll('.rs-card')].find(function(c){
      var h = c.querySelector('h3');
      return h && /^\s*Rodkicker\s*$/.test((h.textContent || ''));
    });
    if (!card){
      
      return;
    }

    var row = card.querySelector('tbody tr');
    if (!row){
      
      return;
    }

    var recCell = row.querySelector('td:first-child') || (row.cells && row.cells[0]);
    var gasCellTd = row.querySelector('td:nth-child(2)') || (row.cells && row.cells[1]);
    if (!recCell || !gasCellTd){
      
      return;
    }

    var recText = (recCell.textContent || '').trim();
    var gasNode = gasCellTd.querySelector('a, span') || gasCellTd;
    var gasText = (gasNode.textContent || '').trim();

    var gasLink = gasCellTd.querySelector('a');
    var hasGasUrl = !!(gasLink && (gasLink.getAttribute('href') || '').trim());
    var isRod50 = /rodkicker\s*50/i.test(recText) || /\b50\b/.test(recText);

    // If no recommendation, no gas URL, or Rodkicker 50 -> show em dash
    if (recText === '—' || recText === '\u2014' || !hasGasUrl || isRod50){
      gasCellTd.textContent = '—';
      
      return;
    }

    // Try to derive gas from model string in recText e.g., "Seldén Rodkicker 30 (Normal Gas)"
    var m = recText.match(/\(([^)]+)\)/);
    if (m){
      var inside = m[1];
      var type = /extra\s*hard/i.test(inside) ? 'Extra Hard'
               : /hard/i.test(inside) && !/extra/i.test(inside) ? 'Hard'
               : /normal/i.test(inside) ? 'Normal'
               : null;
      if (type && gasText !== type){
        var target = gasLink || gasCellTd;
        target.textContent = type;
        
      }
    }
  }

  function runAll(){
    ensureH2();
    fixIntro();
    normalizeProduction();
    fixCopy();
    fixRodkicker();
  }

  // initial passes
  document.addEventListener('DOMContentLoaded', runAll);
  window.addEventListener('load', runAll);

  // re-apply on DOM changes
  const mo = new MutationObserver((muts)=>{
    let changed = false;
    for (const m of muts){
      if (m.type==='childList' && m.addedNodes && m.addedNodes.length){
        for (const n of m.addedNodes){
          if (n.nodeType===1 && (n.matches?.('.rs-top-left, .rs-card, .rs-grid, .rs-table') || n.querySelector?.('.rs-top-left, .rs-card, .rs-grid, .rs-table'))){
            changed = true; break;
          }
        }
      }
      if (changed) break;
    }
    if (changed) runAll();
  });
  mo.observe(document.documentElement, {childList:true, subtree:true});
})();


/* === [RS FULL PATCH REV7 2025-11-11] mode-aware UI fixes === */
(function(){
  try{
    if (document.getElementById('rs-rev7-style')) return; // already applied
    var css = [
      '.rs h2, .rs .rs-h2, .rs .rs-title{margin-top:15px !important;margin-bottom:15px !important;}',
      /* force uppercase for Request Estimate button and links */
      '.rs .rs-btn-estimate, .rs a.rs-estimate, .rs button.rs-estimate, .rs .rs-estimate-btn{ text-transform: uppercase !important; }'
    ].join('\n');
    var st = document.createElement('style'); st.id='rs-rev7-style'; st.textContent = css; document.head.appendChild(st);

    
function isDynamic(){
      return !!document.querySelector('.rs-manufacturer') || !!document.querySelector('.rs-controls .rs-manufacturer');
    }
    function normText(el){ return (el && el.textContent || '').replace(/\s+/g,' ').trim(); }

    // Simplified: no SELECT_LINE injection or stripping.
    function fixTopAreas(){
      var topLeft = document.querySelector('.rs-top-left') || document.querySelector('.rs-top');
      var note  = document.querySelector('.rs-data-note');
      var disc  = document.querySelector('.rs-top-disclaimer');
      var dyn = isDynamic();

      if (dyn){
        // Ensure .rs-data-note exists, and keep disclaimer directly under it.
        if (!note && topLeft){
          note = document.createElement('div');
          note.className = 'rs-data-note';
          topLeft.appendChild(note);
        }
        if (note && disc && disc.nextSibling !== note.nextSibling){
          try { note.after(disc); } catch(e){}
        }
      } else {
        // Flat mode: nothing special to do here now.
      }
    }

    function fixSubtitles(){
      // Flat mode: remove specific subtitle sentence
      if (!isDynamic()){
        var subs = document.querySelectorAll('.rs-sub');
        subs.forEach(function(el){
          var t = normText(el);
          if (t === 'Indicative Costs exc. Delivery and Fitting, Diameters and Lengths'){
            el.parentNode && el.parentNode.removeChild(el);
          }
        });
      }
    }

    function uppercaseRequestEstimate(){
      var SELS = [
        '.rs .rs-btn-estimate',
        '.rs a.rs-estimate',
        '.rs button.rs-estimate',
        '.rs .rs-estimate-btn',
        '.rs a',
        '.rs button',
        '.rs .rs-card a',
        '.rs .rs-card button'
      ];
      var seen = new WeakSet();
      SELS.forEach(function(sel){
        document.querySelectorAll(sel).forEach(function(el){
          if (seen.has(el)) return;
          var text = normText(el);
          if (!text) return;
          if (/^request estimate$/i.test(text)){
            if (el.textContent !== 'REQUEST ESTIMATE') {
              el.textContent = 'REQUEST ESTIMATE';
            }
            seen.add(el);
          }
        });
      });
      // also inline mentions
      document.querySelectorAll('.rs, .rs-top, .rs-card').forEach(function(scope){
        scope.querySelectorAll('*').forEach(function(n){
          if (n.childNodes && n.childNodes.length===1 && n.firstChild.nodeType===3){
            var tt = n.textContent;
            if (tt && tt.match(/request estimate/i)){
              var normalized = tt.replace(/request estimate/ig, 'REQUEST ESTIMATE');
              if (normalized !== tt) {
                n.textContent = normalized;
              }
            }
          }
        });
      });
    }

    function runAll(){
      fixTopAreas();
      fixSubtitles();
      uppercaseRequestEstimate();
    }

    // Initial run (after next frame to let theme lay out)
    requestAnimationFrame(runAll);
    // Observe for re-renders
    var obs = new MutationObserver(function(muts){ runAll(); });
    obs.observe(document.documentElement, {subtree:true, childList:true, characterData:true});

    // expose for diagnostics
    window.__RS_REV7 = { runAll: runAll, isDynamic: isDynamic };
    
  }catch(e){
    console.warn('[RS REV7] patch error', e);
  }
})();

/* MLMR_CMS434_TOP_COPY_CLEANUP */
(function () {
  if (!document.body || !document.body.classList.contains('cms-id-434')) return;

  function cleanCms434TopCopy() {
    var scope = document.querySelector('.riggingselector-scope');
    if (!scope) return;

    var nodes = scope.querySelectorAll('h2, p');

    for (var i = 0; i < nodes.length; i++) {
      var t = (nodes[i].textContent || '').trim();

      if (
        t === 'STANDING RIGGING, RUNNING RIGGING AND DECK HARDWARE INDICATIVE COSTS' ||
        t === 'Select the Manufacturer/Model of your yacht below, if it is not listed, press REQUEST ESTIMATE.' ||
        t === 'Select the Manufacturer and Model of your yacht to see indicative rigging and deck hardware costs.' ||
        t === 'All specifications and prices shown here are indicative only and serve as a guide; they should be verified for your specific yacht.' ||
        t === 'All dimensions and prices shown here are indicative only and serve as a guide; they should be verified for your specific yacht.'
      ) {
        nodes[i].remove();
      }
    }
  }

  cleanCms434TopCopy();

  new MutationObserver(cleanCms434TopCopy).observe(
    document.querySelector('.riggingselector-scope') || document.body,
    { childList: true, subtree: true }
  );
})();

/* =========================================================
   MLMR_COST_SELECTOR_LAYOUT_V1
   Additive master calculator presentation only.
   Existing RiggingSelector selection/render/enquiry logic retained.
   ========================================================= */
(function () {
  'use strict';

  if (window.__MLMR_COST_SELECTOR_LAYOUT_V1) return;
  window.__MLMR_COST_SELECTOR_LAYOUT_V1 = true;

  var attempts = 0;

  function enhanceCostSelector() {
    attempts++;

    var page = document.querySelector('.mlmr-rigging-cost-page');
    if (!page) return;

    var scope = page.querySelector('.riggingselector-scope');

    if (!scope) {
      if (attempts < 30) {
        window.setTimeout(enhanceCostSelector, 100);
      }
      return;
    }

    if (scope.querySelector('.mlmr-cost-selector-panel')) {
      return;
    }

    /* Never alter individual/static yacht guide pages. */
    if (window.__RS_IS_FLAT) {
      return;
    }

    var manu = scope.querySelector('#rs-manu');
    var model = scope.querySelector('#rs-model');

    if (!manu || !model) {
      if (attempts < 30) {
        window.setTimeout(enhanceCostSelector, 100);
      }
      return;
    }

    /*
     * Find the existing row containing the live Manufacturer/Model selects.
     * Move it; do not recreate it.
     */
    var row = manu.closest('.rs-row');

    if (!row) return;

    var panel = document.createElement('div');
    panel.className = 'mlmr-cost-selector-panel';

    var title = document.createElement('h2');
    title.className = 'mlmr-cost-selector-title';
    title.textContent = 'Find Your Yacht Rigging Guide';
    panel.appendChild(title);

    var copy = document.createElement('p');
    copy.className = 'mlmr-cost-selector-copy';
    copy.textContent =
      'Select your yacht manufacturer and model. The guide below updates automatically.';
    panel.appendChild(copy);

    row.parentNode.insertBefore(panel, row);
    panel.appendChild(row);

    /*
     * STANDARDISED REQUEST ESTIMATE HANDLING
     *
     * The base RiggingSelector owns all Request Estimate buttons.
     * This calculator enhancement only relocates the selector button.
     *
     * It does NOT touch rs-request-btn--bottom.
     */

    var selectorEstimateButton =
      scope.querySelector(
        '.rs-request-btn--selector'
      );

    if (selectorEstimateButton) {

      var selectorActions =
        selectorEstimateButton.parentNode;

      var help =
        document.createElement('div');

      help.className =
        'mlmr-cost-selector-help';

      var helpCopy =
        document.createElement('div');

      helpCopy.className =
        'mlmr-cost-selector-help-copy';

      var helpStrong =
        document.createElement('strong');

      helpStrong.textContent =
        'Need a detailed estimate?';

      var helpText =
        document.createElement('span');

      helpText.textContent =
        ' Request an estimate whether your yacht is listed or not. If selected above, the yacht details are included automatically.';

      helpCopy.appendChild(helpStrong);
      helpCopy.appendChild(helpText);

      help.appendChild(helpCopy);

      selectorEstimateButton.textContent =
        'Request Estimate';

      selectorEstimateButton.classList.remove(
        'mlmr-cost-selector-estimate'
      );

      /*
       * Moving the ORIGINAL node preserves its existing
       * RiggingSelector parameter-aware click handler.
       */
      help.appendChild(
        selectorEstimateButton
      );

      panel.appendChild(help);

      /*
       * Remove only the now-empty selector action wrapper.
       * No Request Estimate button is deleted.
       */
      if (
        selectorActions &&
        selectorActions.parentNode &&
        selectorActions.children.length === 0
      ) {
        selectorActions.parentNode.removeChild(
          selectorActions
        );
      }
    }

  }

  if (document.readyState === 'loading') {
    document.addEventListener(
      'DOMContentLoaded',
      function () {
        window.setTimeout(enhanceCostSelector, 0);
      },
      { once: true }
    );
  } else {
    window.setTimeout(enhanceCostSelector, 0);
  }
})();
/* END MLMR_COST_SELECTOR_LAYOUT_V1 */

