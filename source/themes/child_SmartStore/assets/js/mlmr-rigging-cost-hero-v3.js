/* MLMR_RIGGING_COST_HERO_V3_JS */
/* MLMR_COST434_MANUFACTURER_ASYNC_R1: observe manufacturer as well as model options */
(function () {
  'use strict';
  if (!document.body || document.body.id !== 'cms') return;
  var hero = document.querySelector('.mlmr-rc-hero-v3');
  if (!hero) return;
  var heroManu = document.getElementById('mlmr-rc-manu');
  var heroModel = document.getElementById('mlmr-rc-model');
  var originalManu, originalModel, observer;
  var syncing = false;

  function copyOptions(from, to) {
    if (!from || !to) return;
    var html = from.innerHTML;
    if (to.innerHTML !== html) to.innerHTML = html;
    if (to.value !== from.value) to.value = from.value;
  }
  function refresh() {
    if (syncing || !originalManu || !originalModel) return;
    copyOptions(originalManu, heroManu);
    copyOptions(originalModel, heroModel);
    // Boat data is fetched asynchronously. Until it has populated the
    // original selector, keep the hero controls unusable rather than showing
    // a permanently empty list on slow connections.
    heroManu.disabled = originalManu.options.length < 2;
    heroModel.disabled = !originalManu.value || originalModel.options.length === 0;
  }
  function init() {
    if (hero.dataset.mlmrReady === '1') return true;
    originalManu = document.getElementById('rs-manu');
    originalModel = document.getElementById('rs-model');
    if (!originalManu || !originalModel || !originalManu.options.length) return false;
    copyOptions(originalManu, heroManu);
    copyOptions(originalModel, heroModel);
    heroManu.addEventListener('change', function () {
      syncing = true;
      originalManu.value = heroManu.value;
      originalManu.dispatchEvent(new Event('change', {bubbles: true}));
      syncing = false;
      setTimeout(refresh, 60);
      setTimeout(refresh, 250);
      setTimeout(refresh, 650);
    });
    heroModel.addEventListener('change', function () {
      syncing = true;
      originalModel.value = heroModel.value;
      originalModel.dispatchEvent(new Event('change', {bubbles: true}));
      syncing = false;
      setTimeout(refresh, 80);
    });
    originalManu.addEventListener('change', function () {setTimeout(refresh, 0);});
    originalModel.addEventListener('change', function () {setTimeout(refresh, 0);});
    observer = new MutationObserver(function () {setTimeout(refresh, 0);});
    // Critical: boats.json completes after the native selector exists. The
    // manufacturer list fills without a model-list mutation on initial load.
    observer.observe(originalManu, {childList: true, subtree: true});
    observer.observe(originalModel, {childList: true, subtree: true});
    var topbar = originalManu.closest('.rs-topbar');
    if (topbar && topbar.contains(originalModel)) {
      topbar.classList.add('mlmr-rc-original-topbar-concealed');
    } else {
      var a = originalManu.closest('.rs-field');
      var b = originalModel.closest('.rs-field');
      if (a) a.classList.add('mlmr-rc-original-field-concealed');
      if (b) b.classList.add('mlmr-rc-original-field-concealed');
    }
    hero.dataset.mlmrReady = '1';
    refresh();
    return true;
  }
  function start() {
    var attempts = 0;
    if (init()) return;
    var timer = setInterval(function () {
      if (init() || ++attempts >= 50) clearInterval(timer);
    }, 200);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, {once: true});
  else start();
})();
