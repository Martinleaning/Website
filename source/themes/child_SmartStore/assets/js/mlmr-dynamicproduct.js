/*
 * MLMR Dynamic Product enhancements
 *
 * Shared across ALL Dynamic Product / custom-product pages.
 * Behaviour only. Styling belongs in custom.css.
 */

(function () {
    'use strict';

    function formatOptionPrices(root) {
        if (!root) return;

        var labels = root.querySelectorAll('.radio-label');

        for (var i = 0; i < labels.length; i += 1) {
            var label = labels[i];

            if (label.querySelector('.mlmr-option-price')) {
                continue;
            }

            var text = String(label.textContent || '')
                .replace(/\s+/g, ' ')
                .trim();

            var match = text.match(
                /^(.*?)\s*\(\s*([+-]?\s*[£€$]\s*\d[\d,]*(?:\.\d{1,2})?)\s*\)\s*$/
            );

            if (!match) continue;

            var description = match[1].trim();
            var priceText = match[2].replace(/\s+/g, '');

            var priceGroup = document.createElement('span');
            priceGroup.className = 'mlmr-option-price-group';

            var price = document.createElement('strong');
            price.className = 'mlmr-option-price';
            price.textContent = priceText;

            priceGroup.appendChild(document.createTextNode('('));
            priceGroup.appendChild(price);
            priceGroup.appendChild(document.createTextNode(')'));

            label.textContent = '';

            if (description) {
                label.appendChild(
                    document.createTextNode(description + ' ')
                );
            }

            label.appendChild(priceGroup);
        }
    }

    function bindDynamicProduct() {
        var root = document.getElementById('dp_product');
        if (!root || root._mlmrEnhancementsBound) return false;
        root._mlmrEnhancementsBound = true;
        formatOptionPrices(root);
        var observer = new MutationObserver(function () {
            formatOptionPrices(root);
        });
        observer.observe(root, {childList:true,subtree:true,characterData:true});
        return true;
    }

    function start() {
        if (bindDynamicProduct()) return;

        var waiting = new MutationObserver(function () {
            if (bindDynamicProduct()) {
                waiting.disconnect();
            }
        });

        waiting.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();

/* MLMR R58: migrated R51 shared Dynamic Product presentation (no per-product script). */
(function () {
  'use strict';

  var FIELD_CLASS = 'mlmr-radio-preview-field';
  var ROW_CLASS = 'mlmr-radio-option-row';
  var LABEL_CLASS = 'mlmr-radio-option-label';
  var PREVIEW_CLASS = 'mlmr-radio-option-preview';
  var SELECTED_CLASS = 'mlmr-radio-option-selected';
  var observer = null;
  var startupTimer = null;
  var startupCount = 0;
  var refreshScheduled = false;
  var loaderSlowTimer = null;

  function normalise(value) {
    return String(value || '')
      .toLowerCase()
      .replace(/&amp;/g, ' and ')
      .replace(/[_\-]+/g, ' ')
      .replace(/[^a-z0-9]+/g, ' ')
      .replace(/\s+/g, ' ')
      .trim();
  }

  function activateRiggingPage() {
    document.documentElement.classList.add('mlmr-rigging-product', 'mlmr-r58-dynamic-product');

    if (document.body) {
      document.body.classList.add('mlmr-rigging-product', 'mlmr-r58-dynamic-product');
    }

    var main = document.getElementById('main');
    if (main) main.classList.add('mlmr-rigging-page');

    var right = document.querySelector('#product .product-page-right');
    if (right) right.classList.add('mlmr-rigging-full-width');

    var loader = document.getElementById('mlmr-configurator-loading');
    if (loader) loader.hidden = false;
  }

  function markRiggingDetectionComplete(isDynamicProduct) {
    document.documentElement.classList.add(
      'mlmr-rigging-detection-complete'
    );

    if (document.body) {
      document.body.classList.add('mlmr-rigging-detection-complete');
    }

    var preload = document.getElementById(
      'mlmr-rigging-detection-loading'
    );

    if (preload) {
      preload.setAttribute('aria-hidden', 'true');
      preload.style.display = 'none';
    }

    if (!isDynamicProduct) {
      document.documentElement.classList.remove('mlmr-rigging-product', 'mlmr-r58-dynamic-product');

      if (document.body) {
        document.body.classList.remove('mlmr-rigging-product', 'mlmr-r58-dynamic-product');
      }

      var main = document.getElementById('main');
      if (main) main.classList.remove('mlmr-rigging-page');

      var right = document.querySelector('#product .product-page-right');
      if (right) right.classList.remove('mlmr-rigging-full-width');
    }
  }

  /* R58: selection uses actual TuniSoft product markup, never category IDs. */
  function isRiggingCategoryCandidate() {
    return Boolean(document.getElementById('dp_product'));
  }

  function isTuniSoftDynamicProduct() {
    var configurator = document.getElementById('dp_product');

    if (!configurator) return false;

    var application = configurator.querySelector(
      '.dp_container[role="application"], .dp_container'
    );

    return Boolean(
      application &&
      configurator.querySelector('.dp-controls-container') &&
      configurator.querySelector('.dp_field_container')
    );
  }


  /* MLMR_DYNAMIC_REFERENCE_HIDE_V1
     Hide SKU only after the existing Dynamic Product
     detector confirms that the configurator has loaded.
     Standard products remain unchanged.
  */
  var mlmrSkuReference = document.querySelector(
    '[data-mlmr-sku-reference="1"]'
  );

  var mlmrSkuConfigurator = document.getElementById('dp_product');

  if (mlmrSkuReference && mlmrSkuConfigurator) {
    var mlmrSkuObserver;

    var mlmrHideSkuIfDynamic = function () {
      if (!isTuniSoftDynamicProduct()) return;

      mlmrSkuReference.style.setProperty(
        'display', 'none', 'important'
      );

      if (mlmrSkuObserver) mlmrSkuObserver.disconnect();
    };

    mlmrSkuObserver = new MutationObserver(mlmrHideSkuIfDynamic);

    mlmrSkuObserver.observe(mlmrSkuConfigurator, {
      childList: true,
      subtree: true
    });

    mlmrHideSkuIfDynamic();
  }
  /* END MLMR_DYNAMIC_REFERENCE_HIDE_V1 */

  function productRoot() {
    return document.getElementById('dp_product') ||
      document.getElementById('add-to-cart-or-refresh') ||
      document.getElementById('product') ||
      document.body;
  }

  function loadingElement() {
    return document.getElementById('mlmr-configurator-loading');
  }

  function setLoadingMessage(message) {
    var loader = loadingElement();
    if (!loader || loader.classList.contains('is-ready')) return;

    var output = loader.querySelector('.mlmr-configurator-loading-text');
    if (output) output.textContent = message;
  }

  function removeLoadingPanel() {
    var loader = loadingElement();
    if (!loader) return;

    loader.classList.add('is-ready');
    loader.setAttribute('aria-hidden', 'true');

    window.setTimeout(function () {
      if (loader && loader.parentNode) loader.parentNode.removeChild(loader);
    }, 220);
  }

  function markConfiguratorReady() {
    removeLoadingPanel();

    var configurator = document.getElementById('dp_product');
    if (configurator) configurator.classList.add('mlmr-configurator-ready');

    if (loaderSlowTimer) {
      window.clearTimeout(loaderSlowTimer);
      loaderSlowTimer = null;
    }
  }

  function configuratorHasFields() {
    return isTuniSoftDynamicProduct();
  }

  function showLoadingPanel() {
    var loader = loadingElement();

    if (!loader || loader.classList.contains('is-ready')) return;

    loader.hidden = false;
  }

  function scheduleEnhance(delay) {
    if (refreshScheduled) return;

    refreshScheduled = true;
    window.setTimeout(function () {
      refreshScheduled = false;
      enhanceAll();
    }, typeof delay === 'number' ? delay : 0);
  }

  function fieldIdentity(field) {
    if (!field) return '';

    var label = field.querySelector(
      ':scope > label, :scope > div > label, .attribute_label, legend'
    );

    return normalise([
      field.getAttribute('data-name') || '',
      field.id || '',
      typeof field.className === 'string' ? field.className : '',
      label ? label.textContent : ''
    ].join(' '));
  }

  function isPreviewRadioField(field) {
    if (!field || !field.querySelector('input[type="radio"]')) return false;
    if (field.closest('.dp_group_Summary, .dp_group_Divider')) return false;

    var dataName = normalise(field.getAttribute('data-name'));
    var identity = fieldIdentity(field);

    if (/^(summary|divider|price|vat)( |$)/.test(dataName)) return false;
    if (/(^| )(summary|divider)( |$)/.test(identity)) return false;
    if (field.classList.contains('dp_hidden')) return false;

    return true;
  }

  function findPreviewRadioFields() {
    var root = productRoot();
    if (!root || !root.querySelectorAll) return [];

    var fields = root.querySelectorAll('.dp_field_container');
    var output = [];

    for (var i = 0; i < fields.length; i += 1) {
      if (isPreviewRadioField(fields[i])) output.push(fields[i]);
    }

    return output;
  }

  function classifyField(field) {
    var identity = fieldIdentity(field);

    field.classList.toggle(
      'mlmr-colour-preview-field',
      /(^| )(colour|color)( |$)/.test(identity)
    );

    field.classList.toggle(
      'mlmr-end-preview-field',
      /(^| )(left|right) end( |$)/.test(identity) ||
      /(^| )(end finish|end splice)( |$)/.test(identity)
    );

    field.classList.toggle(
      'mlmr-fitting-preview-field',
      /(^| )(fitting|shackle|termination)( |$)/.test(identity)
    );
  }

  function radioImageId(input) {
    if (!input) return '';

    var idMatch = String(input.id || '').match(/dp-radio-(\d+)(?:-|$)/i);
    if (idMatch) return idMatch[1];

    var value = String(input.value || '').trim();
    return /^\d+$/.test(value) ? value : '';
  }

  function optionRow(input, field) {
    if (!input || !input.closest) return null;

    var row = input.closest('li.input-container, li, .input-container');
    return row && field.contains(row) ? row : null;
  }

  function optionLabel(input, row, field) {
    if (!input) return null;

    var label = input.closest('label');
    if (label && field.contains(label)) return label;

    if (input.id) {
      var escapedId = input.id.replace(/([:\\.\[\],#])/g, '\\$1');
      label = field.querySelector('label[for="' + escapedId + '"]');
      if (label) return label;
    }

    return row ? row.querySelector('label') : null;
  }

  function previewCandidates(imageId) {
    var base = window.location.origin + '/dynamicproduct/images/radio/' +
      encodeURIComponent(imageId);

    return [
      base + '-preview.webp',
      base + '-preview.jpg',
      base + '-preview.png',
      base + '-thumb.webp',
      base + '-thumb.jpg',
      base + '-thumb.png'
    ];
  }

  function setPreviewSource(img, holder, candidates, index) {
    if (!img || !holder || !candidates || index >= candidates.length) {
      if (holder) holder.classList.add('mlmr-preview-unavailable');
      return;
    }

    img.onerror = function () {
      setPreviewSource(img, holder, candidates, index + 1);
    };

    img.onload = function () {
      holder.classList.remove('mlmr-preview-unavailable');
    };

    img.src = candidates[index];
  }

  function ensureOptionPreview(input, field) {
    var imageId = radioImageId(input);
    if (!imageId) return;

    var row = optionRow(input, field);
    var label = optionLabel(input, row, field);
    if (!label) return;

    if (row) {
      row.classList.add(ROW_CLASS);
      row.classList.toggle(
        'mlmr-none-option',
        normalise(label.textContent).indexOf('none') === 0
      );
    }

    label.classList.add(LABEL_CLASS);

    var preview = label.querySelector(':scope > .' + PREVIEW_CLASS);

    if (!preview) {
      preview = document.createElement('span');
      preview.className = PREVIEW_CLASS;
      preview.setAttribute('aria-hidden', 'true');

      var image = document.createElement('img');
      image.alt = '';
      image.loading = 'lazy';
      image.decoding = 'async';
      preview.appendChild(image);
      label.appendChild(preview);

      setPreviewSource(image, preview, previewCandidates(imageId), 0);
    } else if (preview.getAttribute('data-image-id') !== imageId) {
      var existingImage = preview.querySelector('img');
      if (existingImage) {
        preview.classList.remove('mlmr-preview-unavailable');
        setPreviewSource(existingImage, preview, previewCandidates(imageId), 0);
      }
    }

    preview.setAttribute('data-image-id', imageId);
  }

  function updateSelected(field) {
    if (!field) return;

    var previous = field.querySelectorAll('.' + SELECTED_CLASS);
    var i;

    for (i = 0; i < previous.length; i += 1) {
      previous[i].classList.remove(SELECTED_CLASS);
    }

    var checked = field.querySelectorAll('input[type="radio"]:checked');

    for (i = 0; i < checked.length; i += 1) {
      var row = optionRow(checked[i], field);
      var label = optionLabel(checked[i], row, field);

      /*
       * Apply the selected state only to the outer option row.
       * Applying it to both the row and label produced overlapping outlines
       * and visually uneven spacing around the inner option button.
       */
      if (row) row.classList.add(SELECTED_CLASS);

      if (label) {
        label.classList.remove(SELECTED_CLASS);
      }
    }
  }

  function enhanceField(field) {
    if (!field) return;

    field.classList.add(FIELD_CLASS);
    classifyField(field);

    var radios = field.querySelectorAll('input[type="radio"]');

    var previewEligible = /(^| )(colour|color|fitting|shackle|termination|splice|finish|end)( |$)/
      .test(fieldIdentity(field));
    for (var i = 0; i < radios.length; i += 1) {
      var row = optionRow(radios[i], field);
      if (row) row.classList.add(ROW_CLASS); // Anchor selected tick even for text-only radios.
      if (previewEligible) ensureOptionPreview(radios[i], field);
    }

    updateSelected(field);

    if (!field._mlmrRadioPreviewBound) {
      field._mlmrRadioPreviewBound = true;

      field.addEventListener('change', function () {
        updateSelected(field);
      }, true);

      field.addEventListener('click', function () {
        window.setTimeout(function () {
          updateSelected(field);
        }, 0);
      }, true);
    }
  }

  function isColourIdentity(field) {
    return /(^| )(colour|color)( |$)/.test(fieldIdentity(field));
  }

  function mainColourField() {
    var root = productRoot();
    if (!root || !root.querySelectorAll) return null;

    var fields = root.querySelectorAll('.dp_field_container');

    for (var i = 0; i < fields.length; i += 1) {
      if (fields[i].closest('.dp_group_Summary, .dp_group_Divider')) {
        continue;
      }

      if (
        isColourIdentity(fields[i]) &&
        fields[i].querySelector('input[type="radio"]')
      ) {
        return fields[i];
      }
    }

    return null;
  }

  function summaryColourField() {
    var root = productRoot();
    if (!root || !root.querySelectorAll) return null;

    var summaries = root.querySelectorAll(
      'fieldset.dp_group_Summary, ' +
      'fieldset[class*="dp_group_Summary"]'
    );

    for (var i = 0; i < summaries.length; i += 1) {
      var fields = summaries[i].querySelectorAll('.dp_field_container');

      for (var j = 0; j < fields.length; j += 1) {
        if (isColourIdentity(fields[j])) return fields[j];
      }
    }

    return null;
  }

  function selectedColourInput() {
    var mainField = mainColourField();

    if (mainField) {
      var checkedMain = mainField.querySelector(
        'input[type="radio"]:checked'
      );

      if (checkedMain) return checkedMain;
    }

    var summaryField = summaryColourField();

    return summaryField
      ? summaryField.querySelector('input[type="radio"]:checked')
      : null;
  }

  function selectedColourPreviewSource(input) {
    if (!input) return '';
    var field = input.closest('.dp_field_container');
    var row = field ? optionRow(input, field) : null;
    // Never construct an image URL from an option ID or assume extensions.
    // The selected option row itself determines the correct preview.
    if (!row) return '';
    var images = row.querySelectorAll('.mlmr-radio-option-preview img, img');
    for (var i = 0; i < images.length; i += 1) {
      if (!images[i].complete || !images[i].naturalWidth) continue;
      var source = images[i].currentSrc || images[i].getAttribute('src') || '';
      if (source) return source;
    }
    return '';
  }

  function ensureSummaryColourPreview() {
    var summaryField = summaryColourField();

    if (!summaryField) return false;

    summaryField.classList.add('mlmr-summary-colour-field');

    var holder = summaryField.querySelector(
      ':scope > .mlmr-summary-colour-preview'
    );

    if (!holder) {
      holder = document.createElement('div');
      holder.className = 'mlmr-summary-colour-preview';
      holder.setAttribute('aria-live', 'polite');

      var inputContainer = summaryField.querySelector(
        ':scope > .dp_input_container'
      );

      if (inputContainer) {
        summaryField.insertBefore(holder, inputContainer);
      } else {
        summaryField.appendChild(holder);
      }

      var image = document.createElement('img');
      image.alt = 'Selected rope colour';
      image.loading = 'eager';
      image.decoding = 'async';
      holder.appendChild(image);
    }

    var selected = selectedColourInput();
    var source = selectedColourPreviewSource(selected);
    var output = holder.querySelector('img');

    if (output && source && output.getAttribute('src') !== source) {
      output.src = source;
    }

    holder.classList.toggle('has-image', Boolean(source));
    if (output) {
      if (!source) output.removeAttribute('src');
      output.hidden = !source;
    }
    return Boolean(source);
  }

  function markCustomBuildSummaryBox() {
    var root = productRoot();

    if (!root || !root.querySelectorAll) return false;

    var oldDividers = root.querySelectorAll(
      '.mlmr-custom-build-divider'
    );
    var oldSummaries = root.querySelectorAll(
      '.mlmr-custom-build-summary'
    );

    for (var i = 0; i < oldDividers.length; i += 1) {
      oldDividers[i].classList.remove(
        'mlmr-custom-build-divider'
      );
    }

    for (var j = 0; j < oldSummaries.length; j += 1) {
      oldSummaries[j].classList.remove(
        'mlmr-custom-build-summary'
      );
    }

    var labels = root.querySelectorAll(
      'label.attribute_label, .attribute_label'
    );
    var divider = null;

    for (var k = 0; k < labels.length; k += 1) {
      var headingText = normalise(labels[k].textContent);

      if (
        headingText.indexOf(
          'your custom build is shown below'
        ) !== -1
      ) {
        divider = labels[k].closest('fieldset');

        if (!divider) {
          divider = labels[k].closest('.dp_group');
        }

        break;
      }
    }

    if (!divider) return false;

    divider.classList.add('mlmr-custom-build-divider');

    /*
     * Find the summary independently of immediate sibling position.
     * Tuni-Soft may insert helper fieldsets or rebuild the group structure.
     */
    var allGroups = root.querySelectorAll(
      'fieldset, .dp_group'
    );
    var dividerIndex = -1;

    for (var m = 0; m < allGroups.length; m += 1) {
      if (allGroups[m] === divider) {
        dividerIndex = m;
        break;
      }
    }

    var summary = null;

    if (dividerIndex !== -1) {
      for (
        var n = dividerIndex + 1;
        n < allGroups.length && n <= dividerIndex + 8;
        n += 1
      ) {
        var candidate = allGroups[n];

        if (
          candidate.classList.contains('dp_group_Summary') ||
          String(candidate.className || '').indexOf(
            'dp_group_Summary'
          ) !== -1 ||
          candidate.querySelector('.thumb_div') ||
          candidate.querySelector('.dp_field_container[data-name^="summary_"] .thumb_div')
        ) {
          summary = candidate;
          break;
        }
      }
    }

    if (!summary) {
      var explicitSummaries = root.querySelectorAll(
        'fieldset.dp_group_Summary, ' +
        'fieldset[class*="dp_group_Summary"]'
      );

      for (var p = 0; p < explicitSummaries.length; p += 1) {
        if (
          divider.compareDocumentPosition(
            explicitSummaries[p]
          ) & Node.DOCUMENT_POSITION_FOLLOWING
        ) {
          summary = explicitSummaries[p];
          break;
        }
      }
    }

    if (!summary) return false;

    summary.classList.add('mlmr-custom-build-summary');

    return true;
  }

  function cleanCustomBuildHeading() {
    var root = productRoot();

    if (!root || !root.querySelectorAll) return false;

    var dividers = root.querySelectorAll(
      '.mlmr-custom-build-divider, ' +
      'fieldset.dp_group_Divider, ' +
      'fieldset[class*="dp_group_Divider"]'
    );

    var cleaned = false;

    for (var i = 0; i < dividers.length; i += 1) {
      var divider = dividers[i];
      var labels = divider.querySelectorAll(
        'label.attribute_label, .attribute_label'
      );

      for (var j = 0; j < labels.length; j += 1) {
        var label = labels[j];
        var labelText = normalise(label.textContent);

        if (
          labelText.indexOf('your custom build is shown below') === -1
        ) {
          continue;
        }

        /*
         * Replace all label children with plain text. This removes tooltip
         * buttons/icons even when Tuni-Soft renders them inside the label.
         */
        var cleanHeading =
          'Your CUSTOM BUILD is shown below (not to scale)';

        if (
          label.textContent.trim() !== cleanHeading ||
          label.children.length
        ) {
          label.textContent = cleanHeading;
          cleaned = true;
        }

        label.classList.add('mlmr-clean-custom-build-heading');
      }

      /*
       * Remove tooltip controls rendered as siblings or elsewhere within the
       * divider field. The divider contains no user input that needs them.
       */
      var tooltipNodes = divider.querySelectorAll([
        'span[slot="tooltip"]',
        '.dp_tooltip_btn',
        '[class*="tooltip"]',
        '[data-tooltip]',
        '[data-original-title]',
        'button[aria-label*="tooltip" i]',
        'button[aria-label*="help" i]',
        '.material-icons',
        '.material-symbols-outlined',
        'i.fa-info',
        'i.fa-info-circle',
        'i[class*="question"]'
      ].join(','));

      for (var k = 0; k < tooltipNodes.length; k += 1) {
        var node = tooltipNodes[k];

        if (
          node.closest &&
          node.closest('.mlmr-clean-custom-build-heading')
        ) {
          continue;
        }

        if (node.parentNode) {
          node.parentNode.removeChild(node);
          cleaned = true;
        }
      }
    }

    return cleaned;
  }

  function bindSummaryColourUpdates() {
    var root = productRoot();

    if (!root || root._mlmrSummaryColourBound) return;

    root._mlmrSummaryColourBound = true;

    root.addEventListener('change', function (event) {
      var target = event.target;

      if (
        target &&
        target.matches &&
        target.matches('input[type="radio"]')
      ) {
        var field = target.closest('.dp_field_container');

        if (field && isColourIdentity(field)) {
          window.setTimeout(ensureSummaryColourPreview, 0);
        }
      }
    }, true);

    root.addEventListener('click', function (event) {
      var target = event.target;

      if (!target || !target.closest) return;

      var field = target.closest('.dp_field_container');

      if (field && isColourIdentity(field)) {
        window.setTimeout(ensureSummaryColourPreview, 40);
      }
    }, true);
  }

  function moveShortDescription(field) {
    if (!field || !field.querySelector) return false;

    var inputContainer = field.querySelector(':scope > .dp_input_container');
    if (!inputContainer) return false;

    var incoming = inputContainer.querySelectorAll('.dp-short-description');
    var holder = field.querySelector(':scope > .mlmr-field-short-description-row');
    var hasExisting = Boolean(holder && holder.querySelector('.dp-short-description'));

    if (!incoming.length) {
      field.classList.toggle('mlmr-has-short-description', hasExisting);
      return hasExisting;
    }

    if (!holder) {
      holder = document.createElement('div');
      holder.className = 'mlmr-field-short-description-row';
      field.insertBefore(holder, inputContainer);
    } else {
      while (holder.firstChild) holder.removeChild(holder.firstChild);
    }

    for (var i = 0; i < incoming.length; i += 1) {
      holder.appendChild(incoming[i]);
    }

    field.classList.add('mlmr-has-short-description');
    return true;
  }

  function removeReadMoreTrailingDots(root) {
    if (!root || !root.querySelectorAll) return false;

    var buttons = root.querySelectorAll('.dp-read-more');
    var changed = false;

    for (var i = 0; i < buttons.length; i += 1) {
      var nodes = buttons[i].childNodes;

      /*
       * Keep the database-supplied label intact and remove only a trailing
       * three-dot or single-character ellipsis added by the module output.
       * Working on the final text node preserves any nested markup/icons.
       */
      for (var j = nodes.length - 1; j >= 0; j -= 1) {
        if (nodes[j].nodeType !== 3 || !/\S/.test(nodes[j].nodeValue || '')) {
          continue;
        }

        var cleaned = nodes[j].nodeValue.replace(/\s*(?:\.{3}|…)[\s\u00a0]*$/, '');

        if (cleaned !== nodes[j].nodeValue) {
          nodes[j].nodeValue = cleaned;
          changed = true;
        }

        break;
      }
    }

    return changed;
  }

  function moveAllShortDescriptions() {
    var root = productRoot();
    if (!root || !root.querySelectorAll) return false;

    var fields = root.querySelectorAll('.dp_field_container');
    var moved = false;

    for (var i = 0; i < fields.length; i += 1) {
      if (moveShortDescription(fields[i])) moved = true;
    }

    removeReadMoreTrailingDots(root);
    return moved;
  }

  function enhanceAll() {
    /*
     * Both conditions must be true before any visible customisation is
     * activated:
     * TuniSoft Dynamic Product Fields must have rendered its application.
     * All Dynamic Products use the same rules, regardless of category.
     */
    if (!isRiggingCategoryCandidate()) return false;

    if (!isTuniSoftDynamicProduct()) {
      if (document.getElementById('dp_product')) showLoadingPanel();
      return false;
    }

    activateRiggingPage();
    moveAllShortDescriptions();

    var fields = findPreviewRadioFields();
    for (var i = 0; i < fields.length; i += 1) enhanceField(fields[i]);

    markCustomBuildSummaryBox();
    cleanCustomBuildHeading();
    bindSummaryColourUpdates();
    ensureSummaryColourPreview();

    /*
     * Run the marker again because the summary colour preview may have been
     * inserted during this enhancement pass.
     */
    markCustomBuildSummaryBox();

    /*
     * All visible class and field changes have now been applied. Reveal the
     * page in its customised state; the standard layout is never painted.
     */
    markRiggingDetectionComplete(true);

    window.requestAnimationFrame(function () {
      window.requestAnimationFrame(markConfiguratorReady);
    });

    return true;
  }

  function observeConfigurator() {
    var root = productRoot();
    if (!root || observer) return;

    observer = new MutationObserver(function (records) {
      for (var i = 0; i < records.length; i += 1) {
        if (records[i].type === 'childList' && records[i].addedNodes.length) {
          scheduleEnhance(0);
          break;
        }
      }
    });

    observer.observe(root, { childList: true, subtree: true });
  }

  function start() {
    if (!isRiggingCategoryCandidate()) {
      markRiggingDetectionComplete(false);
      return;
    }

    /*
     * Observe the product form while waiting for Tuni-Soft to insert
     * #dp_product and its Dynamic Product Fields application.
     */
    observeConfigurator();
    enhanceAll();

    startupTimer = window.setInterval(function () {
      startupCount += 1;

      if (document.getElementById('dp_product')) {
        showLoadingPanel();
      }

      var ready = enhanceAll();

      if (ready || startupCount >= 24) {
        window.clearInterval(startupTimer);
        startupTimer = null;

        /* Non-TuniSoft products retain the normal PrestaShop presentation. */
        if (!ready) {
          removeLoadingPanel();
          markRiggingDetectionComplete(false);
        }
      }
    }, 500);

    loaderSlowTimer = window.setTimeout(function () {
      if (document.getElementById('dp_product')) {
        setLoadingMessage('Still loading rigging options…');
      }
    }, 6000);

    if (window.prestashop && typeof window.prestashop.on === 'function') {
      window.prestashop.on('updatedProduct', function () {
        scheduleEnhance(30);
        window.setTimeout(function () { scheduleEnhance(0); }, 180);
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();

/* MLMR R58: migrated shared compact field grouping. */
(function () {
  'use strict';

  var COMPACT_FIELD_NAMES = {
    length: true,
    colour: true,
    color: true,
    fitting: true,
    fitting_copy: true,
    left_end_white: true,
    right_end_white: true
  };

  var refreshQueued = false;

  function normalise(value) {
    return String(value || '').toLowerCase().trim();
  }

  function isCompactField(field) {
    if (!field) return false;

    var name = normalise(field.getAttribute('data-name'));

    return Boolean(
      COMPACT_FIELD_NAMES[name] ||
      name.indexOf('left_end_') === 0 ||
      name.indexOf('right_end_') === 0
    );
  }

  function markCompactGroups() {
    var root = document.getElementById('dp_product');

    if (!root) return;

    var fields = root.querySelectorAll('.dp_field_container');

    for (var i = 0; i < fields.length; i += 1) {
      if (!isCompactField(fields[i])) continue;

      fields[i].classList.add('mlmr-compact-spacing-field');

      var group = fields[i].closest('fieldset.dp_group');

      if (group) {
        group.classList.add('mlmr-compact-spacing-group');
      }
    }
  }

  function queueRefresh() {
    if (refreshQueued) return;

    refreshQueued = true;

    window.requestAnimationFrame(function () {
      refreshQueued = false;
      markCompactGroups();
    });
  }

  function start() {
    markCompactGroups();

    var root = document.getElementById('dp_product') ||
      document.getElementById('add-to-cart-or-refresh');

    if (root && window.MutationObserver) {
      var observer = new MutationObserver(queueRefresh);

      observer.observe(root, {
        childList: true,
        subtree: true
      });
    }

    if (window.prestashop && typeof window.prestashop.on === 'function') {
      window.prestashop.on('updatedProduct', queueRefresh);
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', start);
  } else {
    start();
  }
})();

/* MLMR_R58_COMMON_DYNAMIC_PRODUCT_UI
 * One progressive enhancement for every product with a rendered TuniSoft
 * configurator. No option values, calculations, prices or permissions are set.
 * Native PrestaShop purchasing remains the only add-to-cart action.
 */
(function () {
  'use strict';

  var root = null;
  var pending = false;
  var purchaseBar = null;
  var barPrice = null;
  var barQuantity = null;
  var barQuantityWrap = null;
  var barAdd = null;
  var barAddLabel = null;
  var barDelivery = null;
  var barObserver = null;
  var currentDeliveryNote = '';
  var deliverySource = null;

  function norm(value) {
    return String(value == null ? '' : value).replace(/\s+/g, ' ').trim();
  }

  function present(field) {
    return field && !field.closest('.dp_hidden,[hidden],[aria-hidden="true"]') &&
      !field.classList.contains('dp-hidden-field') &&
      (!field.closest('fieldset') || !field.closest('fieldset').classList.contains('dp_hidden'));
  }

  function fieldName(field) {
    return norm(field.getAttribute('data-name') || '').toLowerCase();
  }

  function isLength(name) {
    return /^(?:finished_)?(?:rope_)?length(?:_m|_metres)?$/.test(name);
  }

  function isDiameter(name) {
    return /^(?:rope_)?(?:thickness_)?diameter(?:_mm)?$/.test(name) ||
      /^thickness(?:_diameter)?$/.test(name);
  }

  /* R58.20: the TuniSoft database is authoritative for field labels.
     Do not rewrite the rendered attribute_label (or its tooltip). Read it
     for the summary without changing the original nodes. Internal names
     remain authoritative for presentation roles, regardless of label wording. */
  function fieldLabel(field) {
    var label = field.querySelector(':scope > label.attribute_label, :scope > div > label.attribute_label, .attribute_label');
    var raw = '';
    if (label) {
      var copy = label.cloneNode(true);
      copy.querySelectorAll('.dp-required, .dp_tooltip_btn, [slot="tooltip"], .material-icons, [aria-hidden="true"]').forEach(function (node) {
        node.remove();
      });
      raw = norm(copy.textContent).replace(/\s*\*$/, '').trim();
    }
    return raw || fieldName(field).replace(/_/g, ' ');
  }

  function endSide(name, label) {
    if (/^(?:left_end|end_1)(?:_|$)/.test(name)) return 1;
    if (/^(?:right_end|end_2)(?:_|$)/.test(name)) return 2;
    if (/^(?:end\s*1\b|left\s*end\b)/i.test(label)) return 1;
    if (/^(?:end\s*2\b|right\s*end\b)/i.test(label)) return 2;
    return 0;
  }

  function markDimensions() {
    var fields = root.querySelectorAll('.dp_field_container');
    var length = null;
    var diameter = null;
    for (var i = 0; i < fields.length; i += 1) {
      if (!present(fields[i])) continue;
      if (isLength(fieldName(fields[i])) && !length) length = fields[i];
      if (isDiameter(fieldName(fields[i])) && !diameter) diameter = fields[i];
    }
    if (!length || !diameter) return;
    length.classList.add('mlmr-r58-length');
    diameter.classList.add('mlmr-r58-diameter');
    if (length.parentElement === diameter.parentElement) {
      length.parentElement.classList.add('mlmr-r58-dimension-pair');
      return;
    }
    var a = length.closest('fieldset.dp_group');
    var b = diameter.closest('fieldset.dp_group');
    if (a && b && a !== b && a.parentElement === b.parentElement &&
        a.querySelectorAll('.dp_field_container').length === 1 &&
        b.querySelectorAll('.dp_field_container').length === 1) {
      a.classList.add('mlmr-r58-dimension-fieldset');
      b.classList.add('mlmr-r58-dimension-fieldset');
      a.classList.add('mlmr-r58-dimension-first');
    }
  }

  /* TuniSoft's spinner and select labels can finish at slightly different
     heights (e.g. a 3px offset). Measure their actual CONTROL tops, rather
     than hard-code a product-specific correction. Only align side-by-side
     fields and never alter native values or widget handlers. */
  function alignDimensionControls() {
    var length = root.querySelector('.dp_field_container.mlmr-r58-length');
    var diameter = root.querySelector('.dp_field_container.mlmr-r58-diameter');
    if (!length || !diameter) return;
    var a = length.querySelector('.dp_input_container');
    var b = diameter.querySelector('.dp_input_container');
    if (!a || !b) return;
    var oldA = parseFloat(length.style.getPropertyValue('--mlmr-r583-align-offset')) || 0;
    var oldB = parseFloat(diameter.style.getPropertyValue('--mlmr-r583-align-offset')) || 0;
    var ar = a.getBoundingClientRect();
    var br = b.getBoundingClientRect();
    var baseA = ar.top - oldA;
    var baseB = br.top - oldB;
    var sideBySide = Math.abs(ar.left - br.left) > 40 &&
      Math.abs(baseA - baseB) <= 18 && ar.width > 0 && br.width > 0;
    var nextA = sideBySide ? Math.max(0,Math.round(baseB - baseA)) : 0;
    var nextB = sideBySide ? Math.max(0,Math.round(baseA - baseB)) : 0;
    if (oldA !== nextA) length.style.setProperty('--mlmr-r583-align-offset',nextA + 'px');
    if (oldB !== nextB) diameter.style.setProperty('--mlmr-r583-align-offset',nextB + 'px');
  }

  function textSelected(field) {
    var radio = field.querySelector('input[type="radio"]:checked');
    if (radio) {
      var label = radio.closest('label');
      if (!label && radio.id) {
        var escaped = window.CSS && CSS.escape ? CSS.escape(radio.id) : radio.id.replace(/[^a-zA-Z0-9_-]/g,'\\$&');
        label = field.querySelector('label[for="' + escaped + '"]');
      }
      var row = radio.closest('li, .mlmr-radio-option-row');
      var title = (label || row || field).querySelector('.radio-label, .option_label, .mlmr-radio-option-text');
      var value = norm(title ? title.textContent : label ? label.textContent : '');
      value = value.replace(/\s*\(\s*[+\-]?\s*[£€$]\s*[\d,.]+\s*\)\s*$/, '').trim();
      return value || radio.getAttribute('aria-label') || '';
    }
    var selected = field.querySelector('select');
    if (selected && selected.selectedOptions && selected.selectedOptions[0]) {
      return norm(selected.selectedOptions[0].textContent);
    }
    var checks = field.querySelectorAll('input[type="checkbox"]:checked');
    if (checks.length) {
      var values = [];
      for (var i = 0; i < checks.length; i += 1) {
        values.push(norm(checks[i].labels && checks[i].labels[0] ? checks[i].labels[0].textContent : checks[i].value));
      }
      return values.join(', ');
    }
    var input = field.querySelector('input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"]), textarea');
    return input ? norm(input.value) : '';
  }

  function summaryFieldset() {
    return root.querySelector('fieldset.dp_group_Summary, fieldset.mlmr-custom-build-summary');
  }

  // Crop only wide horizontal rope-end artwork; never crop square shackles.
  function markEndPreviewCrops() {
    var fields = root.querySelectorAll('.dp_field_container.mlmr-radio-preview-field');
    for (var i = 0; i < fields.length; i += 1) {
      var field = fields[i];
      var name = fieldName(field);
      var label = fieldLabel(field);
      var side = endSide(name, label);
      var isFirst = side === 1;
      var isSecond = side === 2;
      if (!isFirst && !isSecond) continue;
      field.classList.toggle('mlmr-r582-crop-end1', isFirst);
      field.classList.toggle('mlmr-r582-crop-end2', isSecond && !isFirst);
      var imgs = field.querySelectorAll('.mlmr-radio-option-preview img');
      for (var j = 0; j < imgs.length; j += 1) {
        (function (img) {
          var update = function () {
            // Crop frame displays 60% of the source width, enlarged by 5/3.
            // Only use where this keeps the rope detail legible.
            img.classList.toggle('mlmr-r582-wide-end-image',
              img.naturalWidth > 0 && img.naturalHeight > 0 &&
              img.naturalWidth / img.naturalHeight >= 2.3);
          };
          if (!img._mlmrR582CropBound) {
            img._mlmrR582CropBound = true;
            img.addEventListener('load', update);
          }
          update();
        })(imgs[j]);
      }
    }
  }

  // R627.3: one heading and toolbar in the summary, regardless of native divider.
  function ensureSummaryHeading() {
    var host = summaryFieldset();
    if (!host) return;
    var bar = host.querySelector(':scope > .mlmr-r627-summary-toolbar');
    if (!bar) {
      bar = document.createElement('div');
      bar.className = 'mlmr-r627-summary-toolbar';
      host.prepend(bar);
    }
    var title = bar.querySelector('.mlmr-r587-summary-title');
    if (!title) {
      title = document.createElement('div');
      title.className = 'mlmr-r587-summary-title';
      title.textContent = 'Your CUSTOM BUILD is shown below (not to scale)';
      bar.prepend(title);
    }
    // Suppress only verified heading-only native dividers. Never remove native DOM.
    var sections = root.querySelectorAll('fieldset.dp_group_Divider, .mlmr-custom-build-divider');
    for (var i = 0; i < sections.length; i++) {
      var section = sections[i];
      var fields = section.querySelectorAll('.dp_field_container');
      var label = section.querySelector('.attribute_label');
      var headingOnly = fields.length === 1 && fields[0].getAttribute('data-name') === 'divider' &&
        label && /your custom build is shown below/i.test(norm(label.textContent)) &&
        !section.querySelector('input,select,textarea,button,a,[contenteditable=true]') &&
        !!(section.compareDocumentPosition(host) & Node.DOCUMENT_POSITION_FOLLOWING);
      section.classList.toggle('mlmr-r6273-heading-only', !!headingOnly);
    }
    return bar;
  }

  function drawSummary() {
    var host = summaryFieldset();
    if (!host) return;
    var fields = root.querySelectorAll('.dp_field_container');
    var rows = [];
    var seen = Object.create(null);
    for (var i = 0; i < fields.length; i += 1) {
      var field = fields[i];
      if (field.closest('fieldset.dp_group_Summary,fieldset.mlmr-custom-build-summary,fieldset.dp_group_Divider')) continue;
      if (!present(field) || field.classList.contains('dp_weight')) continue;
      var name = fieldName(field);
      if (!name || /^(?:summary|divider|vat|price|inc_vat|price_inc_vat|product_price|product_weight|preview)/.test(name)) continue;
      var value = textSelected(field);
      if (!value || /^(?:please select|select an option|choose an option)$/i.test(value)) continue;
      var label = fieldLabel(field).replace(/:\s*$/, '');
      if (!label || seen[name]) continue;
      seen[name] = true;
      var side = endSide(name, label);
      var rank = isLength(name) ? 0 : isDiameter(name) ? 1 :
        /^(?:colour|color|rope_colour|rope_color)$/.test(name) ? 2 : 6;
      // Keep fitting / End 1 / End 2 ordering without rewriting their labels.
      if (rank === 6) {
        if (name === 'fitting' || name === 'fitting_copy' ||
            (side === 1 && /fitting|shackle/i.test(label))) rank = 3;
        else if (side === 1) rank = 4;
        else if (side === 2) rank = 5;
      }
      rows.push({name: name, label: label, value: value, rank: rank, index: i});
    }
    // Only omit a colour when its matching labelled swatch is actually visible
    // and loaded. If artwork fails or a product has no colour card, retain
    // the textual selection. Other configuration fields remain untouched.
    var swatchStrip = host.querySelector(':scope > .mlmr-r585-graphic-strip:not([hidden])');
    var swatchLabel = swatchStrip && swatchStrip.querySelector('.mlmr-r585-colour-card__label strong');
    var swatchImage = swatchStrip && swatchStrip.querySelector('.mlmr-r585-graphic-colour');
    if (swatchLabel && swatchImage && swatchImage.complete && swatchImage.naturalWidth &&
        swatchStrip.getClientRects().length && swatchImage.getClientRects().length) {
      var displayedColour = norm(swatchLabel.textContent).toLowerCase();
      rows = rows.filter(function (r) {
        return r.rank !== 2 || norm(r.value).toLowerCase() !== displayedColour;
      });
    }
    rows.sort(function (a,b) { return a.rank - b.rank || a.index - b.index; });
    var signature = rows.map(function (r) { return r.label + '\u0001' + r.value; }).join('\u0002');
    var out = host.querySelector(':scope > .mlmr-r58-build-details');
    if (!out) {
      out = document.createElement('div');
      out.className = 'mlmr-r58-build-details';
      out.setAttribute('aria-label', 'Selected configuration');
      host.appendChild(out);
    }
    if (out.dataset.spec === signature) return;
    out.dataset.spec = signature;
    var items = document.createElement('div');
    items.className = 'mlmr-r58-build-details__items';
    for (var j = 0; j < rows.length; j += 1) {
      var entry = document.createElement('span');
      entry.className = 'mlmr-r58-build-details__item';
      var label = document.createElement('b');
      var concise = rows[j].label;
      if (rows[j].rank === 0) concise = 'Length';
      else if (rows[j].rank === 1) concise = 'Diameter';
      else if (rows[j].rank === 2) concise = 'Colour';
      // End and fitting labels retain the full wording supplied by TuniSoft.
      label.textContent = concise.replace(/\s*\*$/, '').trim() + ':';
      var value = document.createElement('span');
      var displayed = rows[j].value;
      // Presentation only: preserve the real option and price calculations.
      // Show compact units (5m / 8mm), never repeat the dropdown's unit price.
      if (rows[j].rank === 0) {
        if (/^[+\-]?\d+(?:[.,]\d+)?$/.test(displayed)) displayed += 'm';
        displayed = displayed.replace(/(\d)\s+m\b/i, '$1m');
      }
      if (rows[j].rank === 1) {
        displayed = displayed.replace(/\s*\(\s*[+\-]?\s*[£€$]\s*[\d,.]+\s*\)\s*$/, '').trim();
        displayed = displayed.replace(/(\d)\s+mm\b/i, '$1mm');
      }
      value.textContent = displayed;
      entry.appendChild(label);
      entry.appendChild(value);
      items.appendChild(entry);
    }
    out.replaceChildren(items);
    out.hidden = rows.length === 0;
  }

  /* R58.5 — A compact presentation of the *existing* TuniSoft drawings.
     Original summary inputs and calculations remain untouched. We only show
     the compact strip when native summary art has actually loaded; otherwise
     TuniSoft's own summary remains visible. Applies equally to 1, 2 or more
     configurable ends, without any hard-coded product identifier. */
  var graphicCache = new WeakMap();
  function cropWhiteMargins(source) {
    if (!source || !source.complete || !source.naturalWidth || !source.naturalHeight) return null;
    var original = source.currentSrc || source.getAttribute('src') || '';
    var cached = graphicCache.get(source);
    if (cached && cached.src === original) return cached.url;
    var result = original;
    var artWidth = source.naturalWidth, artHeight = source.naturalHeight;
    var cropX=0, cropY=0, readable=false;
    try {
      var w = source.naturalWidth, h = source.naturalHeight;
      if (w > 3600 || h > 2400) throw new Error('oversize');
      var canvas = document.createElement('canvas');
      canvas.width = w; canvas.height = h;
      var ctx = canvas.getContext('2d', {willReadFrequently:true});
      ctx.drawImage(source,0,0,w,h);
      var pixels = ctx.getImageData(0,0,w,h).data;
      readable=true;
      var step = Math.max(1,Math.ceil(Math.max(w,h)/1200));
      var left=w,top=h,right=-1,bottom=-1;
      for (var y=0; y<h; y+=step) for (var x=0; x<w; x+=step) {
        var k=(y*w+x)*4;
        if (pixels[k+3] > 32 && (pixels[k]<235 || pixels[k+1]<235 || pixels[k+2]<235)) {
          if (x<left) left=x;
          if (y<top) top=y;
          if (x>right) right=x;
          if (y>bottom) bottom=y;
        }
      }
      if (right >= left && bottom >= top) {
        var padX = Math.max(2,Math.floor((right-left)*.012));
        var padY = Math.max(2,Math.floor((bottom-top)*.04));
        left=Math.max(0,left-padX); top=Math.max(0,top-padY);
        right=Math.min(w-1,right+padX+step); bottom=Math.min(h-1,bottom+padY+step);
        if ((right-left+1)<w*.94 || (bottom-top+1)<h*.94) {
          var target = document.createElement('canvas');
          target.width=right-left+1; target.height=bottom-top+1;
          target.getContext('2d').drawImage(canvas,left,top,target.width,target.height,0,0,target.width,target.height);
          result=target.toDataURL('image/png');
          artWidth=target.width; artHeight=target.height; cropX=left; cropY=top;
        }
      }
    } catch (_) {
      // CORS/tainted canvases or huge files: use native image without mutation.
      result=original; readable=false;
    }
    graphicCache.set(source,{src:original,url:result,width:artWidth,height:artHeight,x:cropX,y:cropY,readable:readable});
    return result;
  }

  // Align the *shaft*, not the centre of the bounding box (an eye or hook
  // can extend farther above than below it). Work only on a recognised pair
  // of horizontal end drawings with stable, similarly sized joining shafts.
  function joiningShaft(source, atRight) {
    var crop = graphicCache.get(source);
    if (!crop || !crop.readable || crop.width / crop.height < 2.3) return null;
    var w=crop.width, h=crop.height;
    var band=Math.min(w,Math.max(16,Math.ceil(w*.10)));
    var canvas=document.createElement('canvas');
    canvas.width=band; canvas.height=h;
    var ctx=canvas.getContext('2d',{willReadFrequently:true});
    var start=atRight?w-band:0;
    ctx.drawImage(source,crop.x+start,crop.y,band,h,0,0,band,h);
    var pixels=ctx.getImageData(0,0,band,h).data;
    function profile(distance) {
      var x=atRight?band-1-distance:distance, top=h, bottom=-1, count=0;
      for(var y=0;y<h;y++) {
        var i=(y*band+x)*4;
        if(pixels[i+3]>96 && Math.min(pixels[i],pixels[i+1],pixels[i+2])<225) {
          top=Math.min(top,y); bottom=y; count++;
        }
      }
      var diameter=bottom-top+1;
      return diameter>=4 && count>=diameter*.50 ? {top:top,bottom:bottom+1,diameter:diameter,centre:(top+bottom+1)/2}:null;
    }
    function median(values) { values.sort(function(a,b){return a-b;}); return values[Math.floor(values.length/2)]; }
    var samples=[];
    // Measure well inside the end to avoid the white margin and antialiasing.
    for(var d=Math.floor(band*.35);d<band;d++) {
      var p=profile(d); if(p) samples.push(p);
    }
    if(samples.length<Math.max(6,band*.40)) return null;
    var diameter=median(samples.map(function(p){return p.diameter;}));
    var centre=median(samples.map(function(p){return p.centre;}));
    var tolerance=Math.max(2,diameter*.12);
    function agrees(p) {return p && Math.abs(p.centre-centre)<=tolerance && Math.abs(p.diameter-diameter)<=tolerance;}
    if(samples.filter(agrees).length<samples.length*.80) return null;
    if(diameter>w*.18) return null;
    // Find the start of three consecutive full shaft columns. Discard only
    // the small white margin at the inward joint, never the outer fitting.
    for(var e=0;e<Math.floor(band*.60);e++) {
      if(agrees(profile(e)) && agrees(profile(e+1)) && agrees(profile(e+2))) {
        return {crop:crop,centre:centre,diameter:diameter,trim:e};
      }
    }
    return null;
  }

  function alignedEndArtwork(images) {
    if(images.length!==2) return null;
    // Generic field identities, not product IDs. Leave single/multi-branch
    // diagrams and other image groups untouched.
    var first=images[0].closest('.dp_field_container');
    var second=images[1].closest('.dp_field_container');
    if(!first || !second || endSide(fieldName(first).replace(/^summary_/,''),'')!==1 ||
        endSide(fieldName(second).replace(/^summary_/,''),'')!==2) return null;
    try {
      var a=joiningShaft(images[0],true), b=joiningShaft(images[1],false);
      if(!a || !b) return null;
      var ratio=a.diameter/b.diameter;
      // Only correct modest differences in otherwise matching artwork. A
      // genuine taper, unusual illustration or poor detection is left alone.
      if(ratio<.80 || ratio>1.25) return null;
      var scale=[1,Math.abs(a.diameter-b.diameter)<=1?1:ratio];
      var parts=[a,b];
      var above=Math.ceil(Math.max(a.centre,b.centre*scale[1]));
      var below=Math.ceil(Math.max(a.crop.height-a.centre,(b.crop.height-b.centre)*scale[1]));
      var height=above+below;
      return parts.map(function(p,i){
        var c=p.crop, s=scale[i], width=Math.round((c.width-p.trim)*s);
        if(width<1 || width>4500 || height>3000) throw new Error('artwork bounds');
        var canvas=document.createElement('canvas'); canvas.width=width; canvas.height=height;
        var ctx=canvas.getContext('2d');
        // Padding gives both components the same shaft centreline in CSS.
        ctx.drawImage(images[i],c.x+(i===1?p.trim:0),c.y,c.width-p.trim,c.height,
          0,above-p.centre*s,width,c.height*s);
        return {url:canvas.toDataURL('image/png'),width:width,height:height,shaftCentre:above,shaftDiameter:a.diameter};
      });
    } catch (_) { return null; } // Tainted or unavailable canvas: native crop fallback.
  }

  function selectedColourArtwork() {
    var fields=root.querySelectorAll('.dp_field_container');
    for (var i=0;i<fields.length;i++) {
      var field=fields[i];
      if (field.closest('fieldset.dp_group_Summary,fieldset.mlmr-custom-build-summary')) continue;
      if (!/(?:^|_)(?:colour|color)(?:$|_)/.test(fieldName(field))) continue;
      var checked=field.querySelector('input[type="radio"]:checked');
      if (!checked) continue;
      var row=checked.closest('.mlmr-radio-option-row,li,label');
      if (!row) continue;
      var images=row.querySelectorAll('.mlmr-radio-option-preview img, img');
      for (var j=0;j<images.length;j++) if (images[j].complete && images[j].naturalWidth) return images[j];
      for (var k=0;k<images.length;k++) bindGraphicLoad(images[k]);
    }
    return null;
  }

  function bindGraphicLoad(img) {
    if (!img || img._mlmrR585LoadBound) return;
    img._mlmrR585LoadBound = true;
    img.addEventListener('load',queue);
    img.addEventListener('error',queue);
  }

  function selectedColourName() {
    var fields = root.querySelectorAll('.dp_field_container');
    for (var i=0; i<fields.length; i++) {
      var field=fields[i];
      if (field.closest('fieldset.dp_group_Summary,fieldset.mlmr-custom-build-summary')) continue;
      if (!/(?:^|_)(?:colour|color)(?:$|_)/.test(fieldName(field))) continue;
      var value=textSelected(field);
      if (value) return value;
    }
    return '';
  }

  function renderGraphicStrip() {
    var host=summaryFieldset();
    if (!host) return;
    var fields=host.querySelectorAll('.dp_field_container[data-name="summary"],.dp_field_container[data-name^="summary_"]');
    var images=[];
    for (var i=0;i<fields.length;i++) {
      if (!present(fields[i])) continue;
      // Only the actual TuniSoft drawing, not product marketing images.
      var img=fields[i].querySelector('.thumb_div > img, .dp_input_container img');
      if (!img) continue;
      bindGraphicLoad(img);
      if (img.complete && img.naturalWidth) images.push(img);
    }
    var colour=selectedColourArtwork();
    var colourName=selectedColourName();
    var existing=host.querySelector(':scope > .mlmr-r585-graphic-strip');
    // A wire/rigging build may have no colour selector at all. Do not
    // require a rope swatch to use the shared responsive artwork strip.
    // Keep native fallback while an existing colour selector is loading.
    var expectsColour=Array.prototype.some.call(root.querySelectorAll('.dp_field_container'),function(field){
      return present(field) && (field.classList.contains('mlmr-summary-colour-field') ||
        /(?:^|_)(?:colour|color)(?:$|_)/.test(fieldName(field)));
    });
    if (!images.length || (!colour && expectsColour)) {
      host.classList.remove('mlmr-r585-compact-ready');
      if (existing) existing.hidden=true;
      return;
    }
    var signature=images.map(function (img) {return (img.currentSrc||img.src)+'|'+img.naturalWidth+'x'+img.naturalHeight;}).join('||') + '::' + (colour ? (colour.currentSrc||colour.src) : '') + '::' + colourName;
    if (existing && existing.dataset.sources===signature) {
      existing.hidden=false;
      host.classList.add('mlmr-r585-compact-ready');
      return;
    }
    var strip=existing||document.createElement('div');
    strip.className='mlmr-r585-graphic-strip';
    strip.setAttribute('aria-label','Graphical representation of your custom build');
    var ends=document.createElement('div');
    ends.className='mlmr-r585-graphic-ends';
    var dimensions=[], totalWidth=0, tallest=0;
    images.forEach(cropWhiteMargins);
    var aligned=alignedEndArtwork(images);
    for (var j=0;j<images.length;j++) {
      var graphic=document.createElement('img');
      graphic.src=aligned ? aligned[j].url : (cropWhiteMargins(images[j]) || (images[j].currentSrc||images[j].src));
      graphic.alt='Configured end '+(j+1);
      graphic.decoding='async';
      ends.appendChild(graphic);
      // Crop whitespace without changing the source pixel scale. The widest
      // and tallest drawings must not be independently fitted into equal boxes.
      var size=aligned ? aligned[j] : (graphicCache.get(images[j]) || {width:images[j].naturalWidth,height:images[j].naturalHeight});
      dimensions.push(size); totalWidth+=size.width; tallest=Math.max(tallest,size.height);
    }
    if ((images.length>1 || !colour) && totalWidth>0 && tallest>0) {
      ends.style.setProperty('--mlmr-art-ratio', String(totalWidth/tallest));
      for (var k=0;k<dimensions.length;k++) {
        ends.children[k].style.setProperty('--mlmr-art-width', (100*dimensions[k].width/totalWidth)+'%');
      }
    }
    // The supplied break graphic marks the actual join of exactly two displayed
    // end images. It is decorative and does not enter the image flex layout.
    if (images.length===2 && totalWidth>0 && tallest>0) {
      ends.classList.add('mlmr-summary-joined-pair');
      ends.style.setProperty('--mlmr-join-x', (100*dimensions[0].width/totalWidth)+'%');
      if (aligned) {
        ends.style.setProperty('--mlmr-join-y', (100*aligned[0].shaftCentre/tallest)+'%');
        // Marker height is about twice the shaft diameter, with CSS bounds.
        ends.style.setProperty('--mlmr-join-mark-width', (100*2*59/77*aligned[0].shaftDiameter/totalWidth)+'%');
      }
    }
    strip.replaceChildren(ends);
    if (colour) {
      // One restrained colour swatch card at the far right. The original radio,
      // its price and the original summary image all remain in native DOM.
      var card=document.createElement('div');
      card.className='mlmr-r585-colour-card';
      var title=document.createElement('div');
      title.className='mlmr-r585-colour-card__label';
      var label=document.createElement('span');
      label.textContent='Rope colour';
      title.appendChild(label);
      if (colourName) {
        var selected=document.createElement('strong');
        selected.textContent=colourName;
        title.appendChild(selected);
      }
      var swatch=document.createElement('img');
      swatch.className='mlmr-r585-graphic-colour';
      swatch.src=cropWhiteMargins(colour) || (colour.currentSrc||colour.src);
      swatch.alt=colourName ? colourName+' rope colour' : 'Selected rope colour';
      swatch.decoding='async';
      bindGraphicLoad(swatch); // Recheck duplicate text only after the new artwork is loaded.
      card.appendChild(title);
      card.appendChild(swatch);
      strip.appendChild(card);
    }
    strip.dataset.sources=signature;
    strip.hidden=false;
    var details=host.querySelector(':scope > .mlmr-r58-build-details');
    if (details) host.insertBefore(strip,details);
    else host.appendChild(strip);
    host.classList.add('mlmr-r585-compact-ready');
  }

  function moveQuestion() {
    var right = document.querySelector('#product .product-page-right');
    if (!right) return;
    var ask = right.querySelector('.a-bon-ask');
    if (!ask) {
      var links = right.querySelectorAll('a,button');
      for (var i = 0; i < links.length; i += 1) {
        if (!/^(?:ask a question|ask question)\s*$/i.test(norm(links[i].textContent))) continue;
        if (links[i].closest('#dp_product, .modal')) continue;
        ask = links[i]; break;
      }
    }
    if (!ask || ask.closest('#dp_product') || ask.closest('.modal')) return;
    // Move the ORIGINAL enquiry node into the existing grey configuration
    // heading. This keeps the brand and reviews alone on the title row.
    var grey = right.querySelector('.mlmr-r51-heading, .mlmr-mooring-v9-hero');
    var holder;
    if (grey) {
      holder = grey.querySelector(':scope > .mlmr-r58-header-question');
      if (!holder) {
        holder = document.createElement('div');
        holder.className = 'mlmr-r58-header-question';
        grey.appendChild(holder);
      }
    } else {
      // Universal fallback for Dynamic Products without the R51 hero.
      holder = right.querySelector('.mlmr-r58-question-strip');
      if (!holder) {
        holder = document.createElement('div');
        holder.className = 'mlmr-r58-question-strip';
        var anchor = right.querySelector('.product-information');
        if (anchor) anchor.parentNode.insertBefore(holder, anchor);
        else {
          var meta = right.querySelector('.mlmr-r511-header, h1.h1');
          if (!meta) return;
          meta.insertAdjacentElement('afterend', holder);
        }
      }
    }
    if (!holder.contains(ask)) holder.appendChild(ask);
    if (grey) {
      var fallback = right.querySelector('.mlmr-r58-question-strip');
      if (fallback && !norm(fallback.textContent)) fallback.remove();
    }
  }

  function reviewAndSave() {
    var right = document.querySelector('#product .product-page-right');
    if (right) {
      var links = right.querySelectorAll('a,button');
      for (var i = 0; i < links.length; i += 1) {
        if (/^(?:write|leave)(?:\s+a)?\s+review\b/i.test(norm(links[i].textContent))) {
          links[i].classList.add('mlmr-r58-hide-write-review');
        }
      }
    }
    var buttons = root.querySelectorAll('button');
    for (var j = 0; j < buttons.length; j += 1) {
      if (/save in my profile/i.test(norm(buttons[j].textContent))) {
        buttons[j].classList.add('mlmr-r58-save-button');
      }
    }
    var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    var node;
    while ((node = walker.nextNode())) {
      var original = node.nodeValue || '';
      if (!/Custom Builds saved by Admin can be viewed by anyone/i.test(original)) continue;
      node.nodeValue = original.replace(/Custom Builds saved by Admin can be viewed by anyone\.?/gi, '');
      var parent = node.parentElement;
      if (parent && !norm(parent.textContent) && !parent.querySelector('button,a,input')) {
        parent.classList.add('mlmr-r58-empty-save-note');
      }
    }
  }

  /* R58.8: place the ORIGINAL TuniSoft Save component at the top-left of
     the shared summary box. Move its whole component root (including the
     administrator link button and any share form), never clone a button or
     recreate its event handler. Fail closed on unknown markup. */
  // R627.3: classify the original native controls; never replace their handlers.
  var toolbarBound = new WeakSet();
  function syncBuildToolbar(component, save, link) {
    function visible(el) { return !!(el && el.getClientRects().length && getComputedStyle(el).visibility !== 'hidden'); }
    function panel(kind) {
      var inputs = component.querySelectorAll('input:not([type="hidden"])');
      for (var i = 0; i < inputs.length; i++) {
        var input = inputs[i];
        if (!visible(input)) continue;
        var isSave = /custom build description/i.test(input.getAttribute('placeholder') || '') ||
          /custom build description/i.test(input.getAttribute('aria-label') || '');
        var isShare = !isSave && (input.closest('.share-form') || /^https?:\/\//i.test(input.value) || input.type === 'url' || (input.parentElement && input.parentElement.querySelector('button[title="Copy link"],button[aria-label="Copy link"]')));
        if (!(kind === 'save' ? isSave : isShare)) continue;
        // Only recognise a bounded native panel with its own action and close.
        var group = input.parentElement;
        while (group && group !== component) {
          var controls = Array.prototype.filter.call(group.querySelectorAll('button'), visible);
          if (controls.length >= 2) {
            if (controls.length !== 2 || group.querySelectorAll('input:not([type="hidden"])').length !== 1) break;
            var primary = controls[0], close = controls[1];
            var primaryText = norm(primary.textContent + ' ' + (primary.title || '') + ' ' + (primary.getAttribute('aria-label') || ''));
            var closeText = norm(close.textContent + ' ' + (close.title || '') + ' ' + (close.getAttribute('aria-label') || ''));
            if (kind === 'save' && !/^save\b/i.test(primaryText)) break;
            if (kind === 'share' && !/copy/i.test(primaryText)) break;
            if (/^(save|copy)\b/i.test(closeText) || close.classList.contains('mlmr-r627-profile-action') || close.title === 'Get customization link') break;
            return {group:group, primary:primary, close:close};
          }
          group = group.parentElement;
        }
      }
      return null;
    }
    var savePanel = panel('save'), sharePanel = panel('share');
    component.classList.toggle('mlmr-r627-share-open', !!sharePanel);
    if (save) save.classList.add('mlmr-r627-profile-action');
    if (link && !link.hasAttribute('aria-label')) link.setAttribute('aria-label', 'Get customization link');
    [savePanel, sharePanel].forEach(function (p) {
      if (!p) return;
      p.group.classList.add('mlmr-r627-native-panel');
      p.close.classList.add('mlmr-r627-panel-close');
      if (p === sharePanel) {
        p.primary.classList.add('mlmr-r6273-copy-action');
        if (!p.primary.hasAttribute('aria-label')) p.primary.setAttribute('aria-label', 'Copy link');
      }
      if (!p.close.hasAttribute('aria-label')) p.close.setAttribute('aria-label', 'Close');
      if (!p.close.title) p.close.title = 'Close';
    });
    if (!toolbarBound.has(component)) {
      toolbarBound.add(component);
      component.addEventListener('click', function (event) {
        var button = event.target.closest('button');
        if (!button || !component.contains(button)) return;
        // Close the opposite panel with its original native close action.
        // The user's original click continues normally; no duplicate save/copy.
        var opposite = button.classList.contains('mlmr-r627-profile-action') ? panel('share') :
          button.title === 'Get customization link' ? panel('save') : null;
        if (opposite && opposite.close !== button) opposite.close.click();
      }, true);
    }
  }

  function moveSaveToSummary() {
    // MLMR_R6273_SHARED_CUSTOM_BUILD_TOOLBAR_20261201
    var host = summaryFieldset();
    if (!host) return;
    var buttons = root.querySelectorAll('button');
    var save = null, link = null;
    for (var i = 0; i < buttons.length; i++) {
      var parts = Array.prototype.filter.call(buttons[i].childNodes, function (node) {
        return node.nodeType === Node.TEXT_NODE;
      }).map(function (node) { return node.nodeValue; });
      var caption = norm(parts.join(' '));
      var fallback = norm(buttons[i].textContent).replace(/^save\s+(?=save in my profile)/i, '');
      if (!save && (/^save in my profile$/i.test(caption) || /^save in my profile$/i.test(fallback))) {
        save = buttons[i];
      }
      if (!link && buttons[i].getAttribute('title') === 'Get customization link') {
        link = buttons[i];
      }
    }
    var action = save || link;
    var existingSlot = root.querySelector('.mlmr-r588-save-slot');
    var component = action ? action.parentElement : existingSlot && existingSlot.firstElementChild;
    if (!component || component === root || component === host ||
        component.matches('fieldset,form,.dp_field_container,.dp_input_container') ||
        component.querySelector('.dp_field_container,fieldset,form') ||
        component.querySelectorAll('button').length > 6) return;
    // Profile persistence needs a customer account; sharing a link does not.
    // Do not infer "logged out" if PrestaShop has not supplied login state.
    if (save) {
      var customer = window.prestashop && window.prestashop.customer;
      var guest = customer && (customer.is_logged === false ||
        customer.is_logged === 0 || customer.is_logged === '0');
      save.classList.toggle('mlmr-r627-guest-profile', !!guest);
      if (guest && document.activeElement === save) save.blur();
    }
    var bar = host.querySelector(':scope > .mlmr-r627-summary-toolbar') || ensureSummaryHeading();
    if (!bar) return;
    var slot = bar.querySelector(':scope > .mlmr-r588-save-slot');
    if (!slot) {
      slot = document.createElement('div');
      slot.className = 'mlmr-r588-save-slot';
      bar.appendChild(slot);
    }
    if (component.parentElement !== slot) slot.appendChild(component);
    syncBuildToolbar(component, save, link);
  }

  /* R58.11: use the ORIGINAL policy links and icon branches, never copies.
     Move the policy row OUT of the reassurance hook so the hook's vertical
     list/column constraints cannot continue stacking the two items. */
  function alignPolicyLinks() {
    var right = document.querySelector('#product .product-page-right');
    if (!right) return;
    var block = right.querySelector('#block-reassurance, .block-reassurance');
    var nodes = right.querySelectorAll('a,button,span,p');
    var delivery = null, returns = null;
    for (var i = 0; i < nodes.length; i++) {
      var node = nodes[i];
      if (node.closest('#dp_product,.modal')) continue;
      var caption = norm(node.textContent);
      if (!delivery && /^Our Delivery Policy$/i.test(caption)) delivery = node;
      if (!returns && /^Returning Your Order\s*[-–]\s*Our policy$/i.test(caption)) returns = node;
    }
    if (!delivery || !returns || delivery === returns) return;
    var row = right.querySelector('.mlmr-r590-policy-row');
    if (!row) {
      row = document.createElement('div');
      row.className = 'mlmr-r590-policy-row';
      row.setAttribute('aria-label', 'Delivery and returns policies');
    }
    // Prefer full individual reassurance items, so the original icons stay.
    // When the provider has no per-item wrapper, preserve the link itself.
    function policyItem(node, other) {
      var item = node.closest('li,.block-reassurance-item,.reassurance-item');
      if (item && !item.contains(other) && !item.contains(root)) return item;
      var own = node;
      while (own.parentElement && own.parentElement !== right &&
             !own.parentElement.contains(other) &&
             !own.parentElement.contains(root) &&
             !own.parentElement.matches('ul,ol,form,.product-information')) {
        if (own.parentElement.querySelectorAll('a,button').length > 1) break;
        if (own.parentElement.querySelector('img,svg,i,.material-icons')) own = own.parentElement;
        else break;
      }
      return own;
    }
    var a = policyItem(delivery, returns);
    var b = policyItem(returns, delivery);
    if (a === b || a.contains(b) || b.contains(a) ||
        a.contains(root) || b.contains(root) ||
        a.querySelector('form,input,textarea') || b.querySelector('form,input,textarea')) return;

    // R58.14: locate the original policy row immediately after the native
    // form, which finishes with Notes / Requests. This avoids the large gap
    // SmartStore adds between the separate reassurance hook and product tabs.
    // Keep these ORIGINAL linked items outside the form (no duplicate handlers).
    var nativeForm = right.querySelector('form#add-to-cart-or-refresh');
    var actions = nativeForm && nativeForm.parentElement;
    if (nativeForm && actions && actions.classList.contains('product-actions')) {
      if (row.parentElement !== actions || row.previousElementSibling !== nativeForm) {
        nativeForm.insertAdjacentElement('afterend', row);
      }
    } else if (block && row.parentElement !== block.parentElement) {
      block.insertAdjacentElement('beforebegin', row);
    } else if (!row.isConnected) {
      right.appendChild(row);
    }
    if (a.parentElement !== row) row.appendChild(a);
    if (b.parentElement !== row) row.appendChild(b);
    a.classList.add('mlmr-r591-policy-item');
    b.classList.add('mlmr-r591-policy-item');
    // The CSS centres the original icon and link text as a single inline
    // flex item, with a small optical adjustment for the themed glyph's
    // transparent artwork margins. No DOM cloning or computed transforms.
    if (block) {
      var lists = block.querySelectorAll('ul');
      for (var j = 0; j < lists.length; j++) {
        if (!lists[j].children.length && !norm(lists[j].textContent)) {
          lists[j].classList.add('mlmr-r590-empty-policy-list');
        }
      }
      // Moving both real links can leave a visually empty SmartStore hook,
      // whose theme min-height/margins still reserve a large blank area.
      // Collapse it ONLY when no other reassurance content remains. The
      // original links now live in row, with their exact handlers preserved.
      var hookIsEmpty = !norm(block.textContent) &&
        !block.querySelector('a,button,img,svg,iframe,input,[role="button"]');
      block.classList.toggle('mlmr-r592-empty-reassurance', hookIsEmpty);
    }
  }

  /* R58.16: measure the remaining blank region in the actual rendered DOM.
     Native TuniSoft controls and reassurance links stay where R58.14 put
     them. Compensate only empty space, not any intervening notices, fields,
     buttons or other meaningful content. No product-specific offsets. */
  function compactPolicySpacing() {
    var right = document.querySelector('#product .product-page-right');
    var row = right && right.querySelector('.mlmr-r590-policy-row');
    if (!right || !root) return;
    var main = right.closest('#main') || right.parentElement;
    var tabs = main && main.querySelector('.tabs.product-tabs');
    if (!row || !row.getClientRects().length) {
      if (tabs && tabs.classList.contains('mlmr-r596-policy-tabs')) {
        tabs.style.removeProperty('--mlmr-r596-tabs-trim');
        tabs.classList.remove('mlmr-r596-policy-tabs');
      }
      return;
    }
    var notes = Array.prototype.filter.call(root.querySelectorAll('textarea'), function (el) {
      if (!el.getClientRects().length || el.closest('.modal,[hidden]')) return false;
      var field = el.closest('.dp_field_container');
      var label = field && field.querySelector('label, .attribute_label');
      var name = (field && field.getAttribute('data-name') || '') + ' ' +
        (label && label.textContent || '') + ' ' + (el.name || '') + ' ' + (el.id || '');
      if (!/notes?|requests?/i.test(name)) return false;
      var r = el.getBoundingClientRect();
      return r.width > 1 && r.height > 1 && getComputedStyle(el).visibility === 'visible';
    });
    var note = notes.length ? notes[notes.length - 1] : null;
    var scope = main || right;
    var areaRect = scope.getBoundingClientRect();
    function isBetween(el, after, before) {
      return el !== after && el !== before && !after.contains(el) && !before.contains(el) &&
        !el.contains(after) && !el.contains(before) &&
        !!(after.compareDocumentPosition(el) & Node.DOCUMENT_POSITION_FOLLOWING) &&
        !!(el.compareDocumentPosition(before) & Node.DOCUMENT_POSITION_FOLLOWING);
    }
    function visibleRect(r, low, high) {
      return r.width > 1 && r.height > 1 && r.right > areaRect.left + 1 &&
        r.left < areaRect.right - 1 && r.bottom > low + 1 && r.top < high - 1;
    }
    function hasContent(after, before, low, high) {
      if (high <= low) return false;
      // Actual rendered text (not padded wrapper rectangles), then graphics
      // and interactive elements. Off-screen native cart and hidden nodes
      // deliberately do not count as visible intervening content.
      var walker = document.createTreeWalker(scope, NodeFilter.SHOW_TEXT);
      var text;
      while ((text = walker.nextNode())) {
        var parent = text.parentElement;
        if (!norm(text.nodeValue) || !parent || !isBetween(text, after, before) ||
            parent.closest('script,style,template,.modal,[hidden]') ||
            getComputedStyle(parent).visibility !== 'visible') continue;
        var range = document.createRange();
        range.selectNodeContents(text);
        if (Array.prototype.some.call(range.getClientRects(), function (r) { return visibleRect(r,low,high); })) return true;
      }
      var controls = scope.querySelectorAll('a,button,input:not([type="hidden"]),select,textarea,img,svg,iframe,video,canvas,[role="button"],[role="alert"]');
      return Array.prototype.some.call(controls, function (el) {
        return isBetween(el, after, before) && !el.closest('.modal,[hidden]') &&
          getComputedStyle(el).visibility === 'visible' && visibleRect(el.getBoundingClientRect(),low,high);
      });
    }
    function trim(el, key, amount) {
      var value = Math.max(0, Math.min(96, Math.floor(amount))) + 'px';
      if (el.style.getPropertyValue(key) !== value) el.style.setProperty(key, value);
    }
    // Measure the unadjusted geometry, then collapse only the excess above
    // 10px. Resetting synchronously is not a visible scroll/position change.
    trim(row,'--mlmr-r596-policy-trim',0);
    if (tabs) {
      tabs.classList.add('mlmr-r596-policy-tabs');
      trim(tabs,'--mlmr-r596-tabs-trim',0);
    }
    if (note && (note.compareDocumentPosition(row) & Node.DOCUMENT_POSITION_FOLLOWING)) {
      var low = note.getBoundingClientRect().bottom;
      var high = row.getBoundingClientRect().top;
      if (high - low > 10 && !hasContent(note,row,low,high)) {
        trim(row,'--mlmr-r596-policy-trim',high-low-10);
      }
    }
    if (tabs && (row.compareDocumentPosition(tabs) & Node.DOCUMENT_POSITION_FOLLOWING)) {
      var end = row.getBoundingClientRect().bottom;
      var start = tabs.getBoundingClientRect().top;
      if (start - end > 10 && !hasContent(row,tabs,end,start)) {
        trim(tabs,'--mlmr-r596-tabs-trim',start-end-10);
      }
    }
  }

  // R58.7: reuse only the delivery message already supplied by this product.
  // Nothing is written to TuniSoft fields, pricing, cart, or the database.
  var deliveryPattern = /Typically\s+Custom\s+(?:Rigging|Built\s+items)\s+can\s+be\s+built\s+and\s+delivered\s+within\s+7\s*[-\u2013]\s*10\s+days\.?/i;
  function syncDeliveryNotes() {
    var host = summaryFieldset();
    if (!host) return;
    var area = document.querySelector('#product .product-page-right') || root;
    var walker = document.createTreeWalker(area, NodeFilter.SHOW_TEXT);
    var node, captured = null;
    while ((node = walker.nextNode())) {
      var parent = node.parentElement;
      if (!parent || parent.closest('.mlmr-r58-purchase-bar,.mlmr-r587-summary-delivery,script,style,textarea,button,a')) continue;
      var match = (node.nodeValue || '').match(deliveryPattern);
      if (!match) continue;
      captured = {node: node, text: norm(match[0])};
      break;
    }
    if (captured) {
      currentDeliveryNote = captured.text;
      var parent = captured.node.parentElement;
      // Hide only the original informational message. Never hide a container
      // that includes controls, other useful copy, or calculation fields.
      if (norm(parent.textContent) === currentDeliveryNote &&
          !parent.querySelector('input,select,button,a,textarea')) {
        deliverySource = parent;
      } else if (captured.node.nodeValue && norm(captured.node.nodeValue) === currentDeliveryNote) {
        deliverySource = null;
        // Mark the text node without moving the Svelte-controlled ancestor.
        if (!parent.classList.contains('mlmr-r587-original-delivery')) {
          var span = document.createElement('span');
          span.className = 'mlmr-r587-original-delivery';
          captured.node.parentNode.replaceChild(span,captured.node);
          span.appendChild(captured.node);
        }
      }
    }
    // The delivery estimate belongs only in the fixed purchase bar now.
    // Remove an existing R58.7 summary copy if this is a dynamic refresh.
    var note = host.querySelector(':scope > .mlmr-r587-summary-delivery');
    if (note) note.remove();
    if (barDelivery) {
      barDelivery.hidden = !currentDeliveryNote;
      if (barDelivery.textContent !== currentDeliveryNote) barDelivery.textContent = currentDeliveryNote;
    }
    if (deliverySource && currentDeliveryNote && barDelivery) {
      deliverySource.classList.add('mlmr-r587-original-delivery');
    }
  }

  function nativeCart() {
    var form = document.getElementById('add-to-cart-or-refresh');
    if (!form) return null;
    return form.querySelector('button[data-button-action="add-to-cart"]');
  }

  function nativeQty() {
    return document.querySelector('#add-to-cart-or-refresh #quantity_wanted');
  }

  /* MLMR_DP_STICKY_WIDTH_R1: match the purchase contents to the actual
     TuniSoft configurator, using the same left-anchored geometry as the
     Running Rigging Package sticky bar. The white fixed surface stays
     full-viewport. This adjusts presentation only, not the cart handler. */
  function alignPurchaseBarWithProduct() {
    if (!purchaseBar || !root || !document.contains(root)) return;
    var inner = purchaseBar.querySelector('.mlmr-r58-purchase-bar__inner');
    if (!inner) return;
    var rect = root.getBoundingClientRect();
    var barRect = purchaseBar.getBoundingClientRect();
    if (!rect.width || !barRect.width) return;
    var style = window.getComputedStyle(purchaseBar);
    var paddingLeft = parseFloat(style.paddingLeft) || 0;
    var paddingRight = parseFloat(style.paddingRight) || 0;
    var availableLeft = barRect.left + paddingLeft;
    var availableRight = barRect.right - paddingRight;
    if (availableRight <= availableLeft) return;
    var width = Math.min(1280, Math.max(0, rect.width));
    var idealLeft = rect.left + Math.max(0, rect.width - width) / 2;
    var targetLeft = Math.max(availableLeft,
      Math.min(idealLeft, availableRight - Math.min(200, width)));
    width = Math.max(0, Math.min(width, availableRight - targetLeft));
    var pixelWidth = Math.floor(width) + 'px';
    var pixelOffset = Math.round(targetLeft - availableLeft) + 'px';
    if (inner.style.width !== pixelWidth) inner.style.width = pixelWidth;
    if (inner.style.marginLeft !== pixelOffset) inner.style.marginLeft = pixelOffset;
    if (inner.style.marginRight !== '0px') inner.style.marginRight = '0';
    if (inner.style.maxWidth !== 'none') inner.style.maxWidth = 'none';
  }

  function createBar() {
    if (purchaseBar || !nativeCart()) return;
    purchaseBar = document.createElement('section');
    purchaseBar.className = 'mlmr-r58-purchase-bar';
    purchaseBar.setAttribute('aria-label', 'Purchase configured product');
    purchaseBar.hidden = true;
    purchaseBar.innerHTML = '<div class="mlmr-r58-purchase-bar__inner">' +
      '<div class="mlmr-r590-bar-product">' +
      '<strong class="mlmr-r590-bar-title"></strong>' +
      '<p class="mlmr-r587-bar-delivery" hidden></p>' +
      '</div>' +
      '<div class="mlmr-r58-purchase-bar__price"><span>Price</span><strong></strong></div>' +
      '<div class="mlmr-r58-purchase-bar__qty"><span>Quantity</span><div class="mlmr-r602-qty-stepper"><button type="button" class="btn btn-touchspin mlmr-r602-qty-minus" aria-label="Decrease quantity">−</button><input type="number" inputmode="numeric" aria-label="Quantity"><button type="button" class="btn btn-touchspin mlmr-r602-qty-plus" aria-label="Increase quantity">+</button></div></div>' +
      '<button type="button" class="btn btn-primary mlmr-r58-purchase-bar__add"><i class="fl-outicons-shopping-cart13 shopping-cart" aria-hidden="true"></i><span>Add to Cart</span></button>' +
      '</div>';
    barDelivery = purchaseBar.querySelector('.mlmr-r587-bar-delivery');
    barPrice = purchaseBar.querySelector('.mlmr-r58-purchase-bar__price strong');
    barQuantity = purchaseBar.querySelector('.mlmr-r58-purchase-bar__qty input');
    barQuantityWrap = purchaseBar.querySelector('.mlmr-r58-purchase-bar__qty');
    barAdd = purchaseBar.querySelector('.mlmr-r58-purchase-bar__add');
    barAddLabel = barAdd.querySelector('span');
    function commitQuantity() {
      var input = nativeQty();
      if (!input || input.disabled || !barQuantity.value || !barQuantity.validity.valid) return;
      if (input.value !== barQuantity.value) {
        input.value = barQuantity.value;
        input.dispatchEvent(new Event('input', {bubbles:true}));
        input.dispatchEvent(new Event('change', {bubbles:true}));
      }
      queue();
    }
    barQuantity.addEventListener('input', commitQuantity);
    barQuantity.addEventListener('change', function () {
      if (!barQuantity.value || !barQuantity.validity.valid) {
        var original = nativeQty();
        if (original) barQuantity.value = original.value;
      }
      commitQuantity();
    });
    function stepQuantity(direction) {
      var input = nativeQty();
      if (!input || input.disabled || barQuantityWrap.hidden || barQuantity.disabled) return;
      // The native input is authoritative; do not step from a stale mirror.
      barQuantity.value = input.value;
      try {
        if (direction > 0) barQuantity.stepUp(); else barQuantity.stepDown();
      } catch (e) { return; }
      commitQuantity();
    }
    barQuantityWrap.querySelector('.mlmr-r602-qty-minus').addEventListener('click', function () { stepQuantity(-1); });
    barQuantityWrap.querySelector('.mlmr-r602-qty-plus').addEventListener('click', function () { stepQuantity(1); });
    barAdd.addEventListener('click', function () {
      var real = nativeCart();
      if (!real || real.disabled) return;
      var input = nativeQty();
      if (input && !barQuantityWrap.hidden && (!barQuantity.value || !barQuantity.validity.valid)) {
        barQuantity.reportValidity(); return;
      }
      if (input && !barQuantityWrap.hidden && barQuantity.value !== input.value) {
        input.value = barQuantity.value;
        input.dispatchEvent(new Event('input', {bubbles:true}));
        input.dispatchEvent(new Event('change', {bubbles:true}));
      }
      real.click();  // TuniSoft/PrestaShop existing handler; no independent cart request.
    });
    document.body.appendChild(purchaseBar);
    // Track the REAL viewport bar height rather than leaving a fixed 208px
    // blank region on narrow displays. Does not affect price or native cart.
    function reserveBarSpace() {
      alignPurchaseBarWithProduct();
      if (!purchaseBar.hidden) {
        document.documentElement.style.setProperty('--mlmr-r594-bar-height',
          Math.ceil(purchaseBar.getBoundingClientRect().height) + 'px');
      }
    }
    if (window.ResizeObserver) {
      new ResizeObserver(reserveBarSpace).observe(purchaseBar);
      // Live TuniSoft fields can resize after their asynchronous load.
      new ResizeObserver(alignPurchaseBarWithProduct).observe(root);
    }
    window.addEventListener('resize', reserveBarSpace, {passive:true});
    window.addEventListener('orientationchange', reserveBarSpace, {passive:true});
    requestAnimationFrame(reserveBarSpace);
  }

  function currentPrice() {
    // Configurator price is the source of truth. Never calculate money in R58.
    var preferred = document.querySelector('#dp_product #dp_price_inc_vat');
    var value = preferred ? norm(preferred.textContent || preferred.value) : '';
    if (value && /[£€$]|\d+[,.]\d{2}/.test(value)) return value;
    var display = document.querySelector('#product .product-page-right > .product-prices .current-price, #product_custom_item .current-price, #product .product-page-right .product-prices .current-price');
    return display ? norm(display.textContent) : 'Configure for price';
  }

  function syncBar() {
    if (!root || !document.contains(root)) return;
    createBar();
    if (!purchaseBar) return;
    // R58.11: R51 can move the page H1 into a nested header wrapper.
    // Never require the H1 to be an immediate child of product-page-right.
    var heading = document.querySelector('#product .product-page-right h1.h1, #product .product-page-right h1, #product h1.h1, main h1.h1, body#product h1');
    var productTitle = heading ? norm(heading.textContent) : '';
    if (!productTitle) {
      var meta = document.querySelector('meta[property="og:title"]');
      if (meta) productTitle = norm(meta.getAttribute('content'));
    }
    // Presentation only: omit bracketed diameter/specification qualifiers.
    productTitle = productTitle.replace(/\s*[\(\[][\s\S]*?[\)\]]/g, '').replace(/\s+/g, ' ').trim();
    var titleNode = purchaseBar.querySelector('.mlmr-r590-bar-title');
    if (titleNode && titleNode.textContent !== productTitle) titleNode.textContent = productTitle;
    var price = currentPrice();
    if (barPrice.textContent !== price) barPrice.textContent = price;
    var originalQty = nativeQty();
    var hideQty = document.body.classList.contains('dp-hide-qty') ||
      !originalQty;
    barQuantityWrap.hidden = hideQty;
    if (originalQty && !hideQty) {
      ['min','max','step'].forEach(function (key) {
        if (originalQty.hasAttribute(key)) barQuantity.setAttribute(key, originalQty.getAttribute(key));
        else if (key === 'min') barQuantity.setAttribute(key,'1');
        else if (key === 'max') barQuantity.setAttribute(key,'1000000'); // native SmartStore TouchSpin limit
        else barQuantity.removeAttribute(key);
      });
      barQuantity.disabled = originalQty.disabled;
      var min = Number(barQuantity.min), max = Number(barQuantity.max), qty = Number(originalQty.value);
      barQuantityWrap.querySelector('.mlmr-r602-qty-minus').disabled = originalQty.disabled || qty <= min;
      barQuantityWrap.querySelector('.mlmr-r602-qty-plus').disabled = originalQty.disabled || qty >= max;
      if (document.activeElement !== barQuantity && barQuantity.value !== originalQty.value) {
        barQuantity.value = originalQty.value;
      }
    }
    var original = nativeCart();
    barAdd.disabled = !original || original.disabled;
    // Only update the text node, never remove the standard cart icon.
    var buttonLabel = original ? norm(original.textContent) : '';
    if (!buttonLabel) buttonLabel = 'Add to Cart';
    if (barAddLabel.textContent !== buttonLabel) barAddLabel.textContent = buttonLabel;
    updateBarVisibility();
  }

  function updateBarVisibility() {
    if (!purchaseBar) return;
    // R58.6: same fixed viewport purchase bar everywhere on the page.
    // Never hide based on scroll position or the native button's intersection.
    // The native button is deliberately retained as a safe fallback until the
    // sticky purchase workflow is proven on real customer configurations.
    var available=!!(root && document.contains(root) && nativeCart());
    purchaseBar.hidden=!available;
    document.body.classList.toggle('mlmr-r58-bar-visible',available);
    document.body.classList.toggle('mlmr-r587-native-purchase-active',available);
    if (available) {
      alignPurchaseBarWithProduct();
      document.documentElement.style.setProperty('--mlmr-r594-bar-height',
        Math.ceil(purchaseBar.getBoundingClientRect().height) + 'px');
    }
  }

  function refresh() {
    pending = false;
    if (!root || !document.contains(root)) return;
    markDimensions();
    alignDimensionControls();
    reviewAndSave();
    ensureSummaryHeading();
    moveSaveToSummary();
    renderGraphicStrip();
    drawSummary();
    markEndPreviewCrops();
    moveQuestion();
    alignPolicyLinks();
    syncBar();
    syncDeliveryNotes();
    compactPolicySpacing();
  }

  function queue() {
    if (pending) return;
    pending = true;
    requestAnimationFrame(refresh);
  }

  function activate() {
    if (document.body.id !== 'product' || document.body.classList.contains('quickview')) return false;
    var target = document.getElementById('dp_product');
    if (!target || !target.querySelector('.dp-controls-container,.dp_field_container')) return false;
    if (root === target) return true;
    root = target;
    root.addEventListener('change', queue, true);
    root.addEventListener('input', queue, true);
    root.addEventListener('click', queue, true);
    root.addEventListener('focusout', queue, true);
    var observer = new MutationObserver(queue);
    observer.observe(root, {childList:true,subtree:true,characterData:true});
    // Native cart price and disabled state may update outside the TuniSoft root.
    var form = document.getElementById('add-to-cart-or-refresh');
    if (form && !barObserver) {
      form.addEventListener('input', queue, true);
      form.addEventListener('change', queue, true);
      barObserver = new MutationObserver(queue);
      barObserver.observe(form, {childList:true,subtree:true,characterData:true,attributes:true,attributeFilter:['disabled','value']});
    }
    var productRight = document.querySelector('#product .product-page-right');
    if (productRight) {
      var lateHeaderObserver = new MutationObserver(function () {
        queue();
      });
      lateHeaderObserver.observe(productRight, {childList:true,subtree:true});
      window.setTimeout(function () { lateHeaderObserver.disconnect(); }, 12000);
    }
    window.addEventListener('resize', updateBarVisibility, {passive:true});
    window.addEventListener('resize', queue, {passive:true});
    window.addEventListener('focusin', updateBarVisibility);
    window.addEventListener('focusout', function () { setTimeout(updateBarVisibility, 100); });
    if (window.visualViewport) window.visualViewport.addEventListener('resize', updateBarVisibility);
    if (window.prestashop && typeof window.prestashop.on === 'function') {
      window.prestashop.on('updatedProduct', queue);
      window.prestashop.on('updateCart', queue);
    }
    queue();
    window.setTimeout(queue,250);
    window.setTimeout(queue,900);
    return true;
  }

  function protectInitialPosition() {
    var nav=performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
    if (!nav || nav.type !== 'navigate' || window.location.hash) return;
    var userMoved=false;
    ['wheel','touchstart','pointerdown','keydown'].forEach(function (type) {
      window.addEventListener(type,function () {userMoved=true;},{once:true,passive:true});
    });
    [120,450,950].forEach(function (delay) {
      window.setTimeout(function () {
        if (!userMoved && window.scrollY>40) window.scrollTo(0,0);
      },delay);
    });
  }

  function placeCookiePreferences() {
    if (document.body.id !== 'product' || document.body.classList.contains('quickview')) return;
    function move() {
      var button = document.querySelector('.mlmr-cookie-preferences-trigger');
      var footer = document.querySelector('#footer, footer[role="contentinfo"], body > footer');
      if (!button || !footer || footer.contains(button)) return !!(button && footer);
      // Move the original control, not a clone. Its consent handlers and
      // keyboard access are preserved. Leave the consent dialog untouched.
      if (button.closest('.mlmr-consent')) return true;
      footer.appendChild(button);
      return true;
    }
    if (move()) return;
    var observer = new MutationObserver(function () { if (move()) observer.disconnect(); });
    observer.observe(document.body, {childList:true,subtree:true});
    window.setTimeout(function () { observer.disconnect(); },15000);
  }

  // Standard product enquiry: retain the native trigger across price refreshes.
  // Only the top price block is used; the theme also renders a price inside the form.
  var standardQuestion = null, standardQuestionHolder = null;
  function placeStandardQuestion(right) {
    var fresh = right.querySelector('.product-tab-review-wrapper .a-bon-ask');
    var source = fresh && fresh.closest('.product-tab-review-wrapper');
    if (fresh && fresh !== standardQuestion) {
      if (standardQuestion) standardQuestion.remove();
      standardQuestion = fresh;
    }
    if (!standardQuestion) return;
    if (!standardQuestionHolder) {
      standardQuestionHolder = document.createElement('div');
      standardQuestionHolder.className = 'mlmr-r58-question-strip';
    }
    var price = right.querySelector(':scope > .product-prices');
    var line = price && price.querySelector('.product-price');
    var current = price && price.querySelector('.current-price');
    if (current && line) {
      // Group the native amount, VAT label, and existing enquiry on one row.
      // Leave discount/unit price markup, hook output and delivery below intact.
      var priceRow = line.querySelector(':scope > .mlmr-r603-price-row');
      if (!priceRow) return;
      if (standardQuestionHolder.parentElement !== priceRow) priceRow.appendChild(standardQuestionHolder);
    } else {
      var anchor = right.querySelector('.product-information');
      if (!anchor) return;
      if (standardQuestionHolder.parentElement !== right || standardQuestionHolder.nextElementSibling !== anchor)
        anchor.insertAdjacentElement('beforebegin', standardQuestionHolder);
    }
    if (!standardQuestionHolder.contains(standardQuestion)) standardQuestionHolder.appendChild(standardQuestion);
    if (source && !norm(source.textContent) && !source.querySelector('a,button,img,svg,input,iframe,[role="button"],.modal'))
      source.classList.add('mlmr-r601-empty-enquiry');
  }

  function layoutStandardPrice(right) {
    var price = right.querySelector(':scope > .product-prices');
    var current = price && price.querySelector('.current-price');
    var line = price && price.querySelector('.product-price');
    if (!current || !line) return;
    var row = line.querySelector(':scope > .mlmr-r603-price-row');
    if (!row) {
      row = document.createElement('div');
      row.className = 'mlmr-r603-price-row';
      var amount = document.createElement('div');
      amount.className = 'mlmr-r603-price-main';
      current.parentNode.insertBefore(row,current);
      row.appendChild(amount);
      amount.appendChild(current);
    }
    var amount = row.querySelector('.mlmr-r603-price-main');
    if (current.parentElement !== amount) amount.insertBefore(current,amount.firstChild);
    var vat = price.querySelector('.tax-shipping-delivery-label > .mlmr-r603-native-tax');
    if (vat) {
      var prior = amount.querySelector('.mlmr-r603-native-tax');
      if (prior) prior.remove();
      amount.appendChild(vat);
    }
  }

  function layoutStandardPolicies(right) {
    // SmartStore's real reassurance hook uses .blockreassurance_product,
    // direct clickable DIVs, span.item-product and an asynchronously replaced
    // inline SVG. Retain that ancestry so the module's icon CSS and SVG
    // replacement continue to work. Never extract or recreate the icons.
    var hook = right.querySelector('.blockreassurance_product');
    if (hook) {
      var items = Array.prototype.filter.call(hook.children, function (child) {
        return !!child.querySelector('.block-title');
      });
      var delivery = items.find(function (item) {
        return /^Our Delivery Policy$/i.test(norm(item.querySelector('.block-title').textContent));
      });
      var returns = items.find(function (item) {
        return /^Returning Your Order\s*[-–]\s*Our policy$/i.test(norm(item.querySelector('.block-title').textContent));
      });
      if (delivery && returns && items.length === 2) {
        hook.classList.add('mlmr-r590-policy-row');
        delivery.classList.add('mlmr-r591-policy-item');
        returns.classList.add('mlmr-r591-policy-item');
        return;
      }
      // Other reassurance content must not be moved out of its native hook.
      return;
    }
    // Alternate native list markup: retain the existing shared fallback.
    alignPolicyLinks();
  }

  // R58.21: native product header, price and reassurance layout.
  // Keep the original live nodes, form, combination controls, and review handlers.
  function startStandardProduct() {
    if (document.body.id !== 'product' || document.body.classList.contains('quickview') ||
        document.body.classList.contains('mlmr-package-product')) return false;
    var right = document.querySelector('#main .product-page-right[data-mlmr-standard-product="1"]');
    if (!right || document.getElementById('dp_product') ||
        document.documentElement.classList.contains('mlmr-r58-dynamic-product')) return false;
    document.documentElement.classList.add('mlmr-r601-standard-product');
    var scheduled = false;
    function layout() {
      scheduled = false;
      if (!right.isConnected || document.getElementById('dp_product') ||
          document.body.classList.contains('mlmr-package-product')) return;
      var title = right.querySelector('h1.h1');
      if (!title) return;
      var row = right.querySelector(':scope > .mlmr-r511-header');
      if (!row) {
        row = document.createElement('div');
        row.className = 'mlmr-r511-header';
        var meta = document.createElement('div');
        meta.className = 'mlmr-r511-header__meta';
        title.parentNode.insertBefore(row,title);
        row.appendChild(title);
        row.appendChild(meta);
      }
      var meta = row.querySelector('.mlmr-r511-header__meta');
      if (meta) {
        var brand = right.querySelector('.product-brand');
        var reviews = right.querySelector('.comments_note.bon-review-button');
        if (brand && !meta.contains(brand)) meta.insertBefore(brand,meta.firstChild);
        if (reviews && !meta.contains(reviews)) meta.appendChild(reviews);
      }
      var price = right.querySelector(':scope > .product-prices');
      if (price && row.nextElementSibling !== price) row.insertAdjacentElement('afterend', price);
      layoutStandardPrice(right);
      placeStandardQuestion(right);
      layoutStandardPolicies(right);
      var nativeStepper = right.querySelector('#add-to-cart-or-refresh .product-quantity .qty > .bootstrap-touchspin');
      if (nativeStepper) {
        var decrement = nativeStepper.querySelector('button.bootstrap-touchspin-down');
        var increment = nativeStepper.querySelector('button.bootstrap-touchspin-up');
        if (decrement) {
          if (decrement.textContent.trim() === '-') decrement.textContent = '−';
          if (!decrement.hasAttribute('aria-label')) decrement.setAttribute('aria-label', 'Decrease quantity');
        }
        if (increment && !increment.hasAttribute('aria-label')) increment.setAttribute('aria-label', 'Increase quantity');
      }
    }
    function schedule() {
      if (scheduled) return;
      scheduled = true;
      requestAnimationFrame(layout);
    }
    layout();
    // Product combination refreshes replace price/variant/add-to-cart fragments.
    var observer = new MutationObserver(schedule);
    observer.observe(right, {childList:true,subtree:true});
    window.addEventListener('load', schedule, {once:true});
    if (window.prestashop && typeof window.prestashop.on === 'function')
      window.prestashop.on('updatedProduct',schedule);
    return true;
  }

  function start() {
    placeCookiePreferences();
    protectInitialPosition();
    if (activate()) return;
    if (startStandardProduct()) return;
    var waiting = new MutationObserver(function () {
      if (activate()) waiting.disconnect();
    });
    waiting.observe(document.body, {childList:true,subtree:true});
    // Non-TuniSoft products don't get any visual changes.
    window.setTimeout(function () { waiting.disconnect(); }, 15000);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start);
  else start();
})();
