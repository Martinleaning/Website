/* MLMR_PRODUCT_INTRO_R51 — presentational enhancement ONLY.
 * Runs on eligible full product pages; never touches configurator, price,
 * cart, product images, JSON-LD, CMS text or category listings.
 * Exact product IDs are supplied from read-only PrestaShop category data
 * by the deployment prepare step. No analytics/network requests are made.
 */
(function () {
  'use strict';
  /* __MLMR_R51_PRODUCT_MAP__ — substituted with JSON object at prepare. */
  var eligibleProducts = {"1120":"standing","1121":"standing","1122":"standing","1123":"standing","1124":"standing","1125":"standing","1126":"standing","1127":"standing","1128":"standing","1129":"standing","1130":"standing","1216":"standing","1217":"standing","1218":"standing","1219":"standing","1220":"standing","1221":"standing","1222":"standing","1241":"standing","1242":"standing","1243":"standing","1244":"standing","1245":"standing","1246":"standing","1247":"standing","1248":"standing","1249":"standing","1259":"running","1264":"standing","1266":"standing","1267":"standing","1270":"running","1271":"standing","1272":"standing","1274":"running","1275":"running","1276":"running","1876":"running","1879":"running","2021":"running","2022":"running","2029":"running","2030":"running","2031":"running"};
  var marker = 'mlmr-rigging-product-intro-r51';

  function element(tag, className, text) {
    var node = document.createElement(tag);
    if (className) node.className = className;
    if (text !== undefined && text !== null) node.textContent = text;
    return node;
  }

  function productId() {
    var m = document.body.className.match(/(?:^|\s)product-id-(\d+)(?:\s|$)/);
    if (m) return m[1];
    var value = document.querySelector('main input[name="id_product"], #product input[name="id_product"]');
    if (value && /^\d+$/.test(value.value)) return value.value;
    try {
      var info = window.prestashop && window.prestashop.page && window.prestashop.page.product;
      if (info && /^\d+$/.test(String(info.id))) return String(info.id);
    } catch (_) { /* no-op */ }
    var canonical = document.querySelector('link[rel="canonical"]');
    var path = canonical ? canonical.getAttribute('href') : location.pathname;
    var urlId = String(path || '').match(/\/(\d{3,7})-[^/]+/);
    if (urlId) return urlId[1];
    return null;
  }

  function measurementImage(description) {
    var images = Array.prototype.slice.call(description.querySelectorAll('img'));
    var candidates = images.filter(function (img) {
      return /measur|bearing|dimension|length.diagram|rigging.*diagram/i.test(
        (img.getAttribute('alt') || '') + ' ' + (img.getAttribute('src') || '') + ' ' +
        (img.getAttribute('title') || '')
      );
    });
    // Accept a single image where it has a usable source: some old product
    // descriptions have unlabelled measurement diagrams.
    if (candidates.length === 1) return candidates[0];
    if (candidates.length === 0 && images.length === 1 &&
        /(?:shown in|using|see) (?:the |an |our )?(?:example|diagram|image)|measurement (?:image|diagram)|illustrated (?:above|below)/i.test(description.textContent || '')) return images[0];
    return null; // Uncertain: leave the original page entirely untouched.
  }

  function removeImageWithoutDroppingText(img, root) {
    var node = img.parentElement;
    img.remove();
    while (node && node !== root) {
      if (!/^(P|DIV|SPAN|FIGURE|A)$/i.test(node.tagName)) break;
      if ((node.textContent || '').trim() || node.querySelector('img,video,iframe,svg,br,hr')) break;
      var next = node.parentElement;
      node.remove();
      node = next;
    }
  }

  function makeStep(number, headline, detail) {
    var step = element('div', 'mlmr-r51-step');
    step.appendChild(element('span', 'mlmr-r51-step__number', number));
    var text = element('div', 'mlmr-r51-step__copy');
    text.appendChild(element('strong', 'mlmr-r51-step__title', headline));
    text.appendChild(element('span', 'mlmr-r51-step__detail', detail));
    step.appendChild(text);
    return step;
  }

  // MLMR_DYNAMIC_PRODUCT_HEADER_R51_2 — repair on existing eligible products.
  // Reposition ORIGINAL live nodes. Never clone review links or product metadata.
  // Also runs independently of the measurement-diagram enhancement.
  function alignTitleMeta(id) {
    var dynamicIds = {
      '1259':true, '1264':true, '1266':true, '1267':true,
      '1270':true, '1271':true, '1272':true, '1274':true,
      '1275':true, '1276':true, '1876':true, '2021':true, '2022':true
    , '2029':true, '2030':true, '2031':true};
    if (!Object.prototype.hasOwnProperty.call(dynamicIds, String(id))) return false;
    if (document.body.id !== 'product' || document.body.classList.contains('quickview')) return false;
    var root = document.querySelector('.product-page-right.mlmr-rigging-full-width') ||
               document.querySelector('.product-page-right');
    if (!root) return false;
    // R51.1 expected direct children; in SmartStore these nodes may be nested.
    var title = root.querySelector('h1.h1');
    var brand = root.querySelector('.product-brand');
    var reviews = root.querySelector('.comments_note.bon-review-button');
    if (!title || (!brand && !reviews)) return false;
    var row = root.querySelector('.mlmr-r511-header');
    var meta;
    if (row) {
      meta = row.querySelector('.mlmr-r511-header__meta');
      if (!meta) return false;
      // A third-party review widget might render after the first pass.
      if (brand && !meta.contains(brand)) meta.appendChild(brand);
      if (reviews && !meta.contains(reviews)) meta.appendChild(reviews);
      return true;
    }
    if (!title.parentNode) return false;
    row = document.createElement('div');
    row.className = 'mlmr-r511-header';
    meta = document.createElement('div');
    meta.className = 'mlmr-r511-header__meta';
    // Insert next to title, even if theme wraps it in a nested element.
    title.parentNode.insertBefore(row, title);
    row.appendChild(title);
    if (brand) meta.appendChild(brand);
    if (reviews) meta.appendChild(reviews);
    row.appendChild(meta);
    root.classList.add('mlmr-r511-product-header-ready');
    return true;
  }

  function bootHeaderR512() {
    if (document.body.id !== 'product' || document.body.classList.contains('quickview')) return;
    var id = productId();
    if (!id || !Object.prototype.hasOwnProperty.call(eligibleProducts, id)) return;
    var apply = function () { alignTitleMeta(id); };
    apply();
    // Recheck after theme / product review widgets finish initialising.
    window.addEventListener('load', apply, { once:true });
    [120, 500, 1200].forEach(function (delay) { setTimeout(apply, delay); });
    var root = document.querySelector('.product-page-right.mlmr-rigging-full-width') ||
               document.querySelector('.product-page-right');
    if (root && typeof MutationObserver === 'function') {
      var queued = false;
      var observer = new MutationObserver(function () {
        if (queued) return;
        // Only reapply if theme recreated the header or inserted missing metadata.
        var row = root.querySelector('.mlmr-r511-header');
        var meta = row && row.querySelector('.mlmr-r511-header__meta');
        var brand = root.querySelector('.product-brand');
        var reviews = root.querySelector('.comments_note.bon-review-button');
        if (row && meta && (!brand || meta.contains(brand)) &&
            (!reviews || meta.contains(reviews))) return;
        queued = true;
        requestAnimationFrame(function () { queued = false; apply(); });
      });
      observer.observe(root, {childList:true, subtree:true});
      setTimeout(function () { observer.disconnect(); }, 8000);
    }
  }

  function transform() {
    if (document.body.id !== 'product' || document.body.classList.contains('quickview')) return;
    var id = productId();
    if (!id || !Object.prototype.hasOwnProperty.call(eligibleProducts, id)) return;
    var rigType = eligibleProducts[id];
    if (rigType !== 'running' && rigType !== 'standing') return;
    alignTitleMeta(id);

    var candidates = document.querySelectorAll(
      '.product-description-short, [id^="product-description-short-"]'
    );
    var description = null;
    for (var i = 0; i < candidates.length; i++) {
      if (candidates[i].closest('.modal, .quickview, .product-miniature, .product-flags')) continue;
      if (!candidates[i].closest('main, #content-wrapper')) continue;
      if (!candidates[i].getClientRects().length || getComputedStyle(candidates[i]).display === 'none') continue;
      if ((candidates[i].textContent || '').trim().length >= 90) {
        description = candidates[i];
        break;
      }
    }
    if (!description || description.querySelector('.' + marker)) return;
    if (description.querySelector('form, input, select, button, script, iframe, .product-customization')) return;

    var imageInOriginal = measurementImage(description);
    if (!imageInOriginal) return; // Fail closed: no trustworthy measurement graphic.
    var source = description.cloneNode(true);
    var imageInCopy = measurementImage(source);
    if (!imageInCopy) return;

    // Keep the EXACT original graphic, alt text and dimensions. Strip only
    // obsolete float/pixel sizing from its clone to make it responsive.
    var graphic = imageInCopy.cloneNode(true);
    graphic.removeAttribute('style');
    graphic.removeAttribute('width');
    graphic.removeAttribute('height');
    graphic.classList.add('mlmr-r51-diagram__image');
    graphic.loading = 'eager';
    removeImageWithoutDroppingText(imageInCopy, source);

    var container = element('section', marker);
    container.setAttribute('aria-label', 'Custom rigging specification and measurement');
    var top = element('div', 'mlmr-r51-heading');
    var title = rigType === 'running' ? 'Configure your replacement rope' : 'Configure your standing rigging';
    top.appendChild(element('span', 'mlmr-r51-heading__eyebrow', rigType === 'running' ? 'CUSTOM RUNNING RIGGING' : 'CUSTOM STANDING RIGGING'));
    top.appendChild(element('h2', 'mlmr-r51-heading__title', title));
    top.appendChild(element('p', 'mlmr-r51-heading__subtitle',
      'Check the specification, choose the required options below and use the measurement reference before ordering.'));
    container.appendChild(top);

    var steps = element('div', 'mlmr-r51-steps');
    if (rigType === 'running') {
      steps.appendChild(makeStep('01', 'ROPE & DIAMETER', 'Choose the construction and size.'));
      steps.appendChild(makeStep('02', 'FINISHED LENGTH', 'Enter the required finished length.'));
      steps.appendChild(makeStep('03', 'ENDS & FITTINGS', 'Select the appropriate finish.'));
    } else {
      steps.appendChild(makeStep('01', 'MATERIAL & SIZE', 'Check wire or rod specification.'));
      steps.appendChild(makeStep('02', 'TERMINALS', 'Choose the required end fittings.'));
      steps.appendChild(makeStep('03', 'FINISHED LENGTH', 'Check bearing-to-bearing dimensions.'));
    }
    container.appendChild(steps);

    var body = element('div', 'mlmr-r51-body');
    var copy = element('div', 'mlmr-r51-body__copy');
    copy.appendChild(element('h3', 'mlmr-r51-body__heading', 'HOW TO CONFIGURE'));
    // Transfer the cloned *description text and links*, rather than copywriting
    // over technical instructions that vary between products.
    while (source.firstChild) copy.appendChild(source.firstChild);
    body.appendChild(copy);

    var measure = element('aside', 'mlmr-r51-diagram');
    measure.appendChild(element('h3', 'mlmr-r51-diagram__heading',
      rigType === 'running' ? 'MEASURING YOUR ROPE' : 'MEASURING YOUR RIGGING'));
    var figure = element('figure', 'mlmr-r51-diagram__figure');
    figure.appendChild(graphic);
    measure.appendChild(figure);
    measure.appendChild(element('p', 'mlmr-r51-diagram__note',
      'Follow the dimensions indicated in the diagram. If the datum or fittings are unclear, ask our riggers before ordering.'));
    body.appendChild(measure);
    container.appendChild(body);

    // Replacement occurs only AFTER the whole component is constructed.
    // The original content remains intact if any guard above fails.
    description.replaceChildren(container);
    description.classList.add('mlmr-r51-ready');
    description.dataset.mlmrR51 = rigType;
  }

  // MLMR_DYNAMIC_PRODUCT_HEADER_R51_2: retry independently of description setup.
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootHeaderR512, { once:true });
  } else {
    bootHeaderR512();
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', transform, { once: true });
  } else {
    transform();
  }
})();
