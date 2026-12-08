
/* MLMR_RIGGING_COST_COMPACT_V7 */

(function () {
    'use strict';

    function update() {

        var page = document.querySelector('.mlmr-rigging-cost-page');
        var isFlat = !page && window.__RS_IS_FLAT === true;

        if (!page && !isFlat) return;

        var root = page || document;

        // Retain the existing source on the main calculator.
        var source = page
            ? page.querySelector('.mlmr-rc-hero__disclaimer')
            : null;

        var card = root.querySelector(
            '.riggingselector-scope .rs-output .rs-boat-summary'
        );

        var table = card && card.querySelector(
            '.rs-card-body > table.rs-table'
        );

        if (!table || (page && !source)) return;

        // Individual yacht pages have no photographic hero.
        var text = source
            ? source.textContent.trim()
            : "Estimates are indicative and subject to verification of the yacht's fitted equipment.";

        if (!text) return;

        var existing = card.querySelector(
            '.mlmr-rc-table-disclaimer'
        );

        if (!existing) {
            existing = document.createElement('p');
            existing.className = 'mlmr-rc-table-disclaimer';
        }

        // Move only if necessary; prevent observer feedback loops.
        if (
            existing.parentNode !== table.parentNode ||
            existing.previousElementSibling !== table
        ) {
            table.insertAdjacentElement('afterend', existing);
        }

        // Avoid rewriting unchanged text.
        if (existing.textContent !== text) {
            existing.textContent = text;
        }

        document.body.classList.add(
            'mlmr-rc-disclaimer-relocated'
        );
    }

    function init() {

        var page = document.querySelector('.mlmr-rigging-cost-page');

        if (!page && window.__RS_IS_FLAT !== true) return false;

        var output = (page || document).querySelector(
            '.riggingselector-scope .rs-output'
        );

        if (!output) return false;

        update();

        var scheduled = false;

        var observer = new MutationObserver(function () {

            if (scheduled) return;

            scheduled = true;

            requestAnimationFrame(function () {
                scheduled = false;
                update();
            });
        });

        observer.observe(output, {
            childList: true,
            subtree: true
        });

        return true;
    }

    if (!init()) {

        var attempts = 0;

        var timer = setInterval(function () {

            attempts++;

            if (init() || attempts >= 40) {
                clearInterval(timer);
            }

        }, 250);
    }

})();
