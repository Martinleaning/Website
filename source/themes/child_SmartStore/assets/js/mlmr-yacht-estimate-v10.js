
/* MLMR_YACHT_ESTIMATE_V10 */

(function () {
    'use strict';

    function synchronise() {

        var page = document.querySelector(
            '.mlmr-rigging-cost-page'
        );

        if (!page) return;

        var scope = page.querySelector(
            '.riggingselector-scope'
        );

        if (!scope) return;

        var output = scope.querySelector('.rs-output');

        if (!output || !output.querySelector('.rs-card')) {
            return;
        }

        var existing = page.querySelector(
            '.mlmr-bottom-estimate-v10'
        );

        /*
         * If the module has generated its own bottom
         * button, do not create a second one.
         */

        var nativeBottom = scope.querySelector(
            '.rs-request-btn--bottom'
        );

        if (nativeBottom) {

            if (existing) existing.remove();

            return;
        }

        /*
         * Use the original enquiry action rather than
         * constructing a new URL.
         */

        var source = page.querySelector(
            '.mlmr-cost-selector-help .rs-request-btn'
        );

        if (!source) {

            source = page.querySelector(
                '.mlmr-rc-estimate-in-title'
            );
        }

        if (!source) return;

        if (!existing) {

            existing = document.createElement('div');

            existing.className =
                'mlmr-bottom-estimate-v10';

            var button = document.createElement('a');

            button.className =
                'rs-request-btn rs-request-btn--bottom-v10';

            button.textContent = 'Request Estimate';

            button.addEventListener('click', function (event) {

                event.preventDefault();

                var original = page.querySelector(
                    '.mlmr-cost-selector-help .rs-request-btn'
                );

                if (!original) {
                    original = page.querySelector(
                        '.mlmr-rc-estimate-in-title'
                    );
                }

                if (original) {
                    original.click();
                }
            });

            existing.appendChild(button);
        }

        var button = existing.querySelector('a');

        if (button) {
            button.href = source.href;
        }

        /*
         * Keep the button after the generated results.
         * Move the same element, never create duplicates.
         */

        if (existing.previousElementSibling !== output) {
            output.insertAdjacentElement(
                'afterend',
                existing
            );
        }
    }

    function start() {

        var page = document.querySelector(
            '.mlmr-rigging-cost-page'
        );

        if (!page) return;

        var scheduled = false;

        var observer = new MutationObserver(function () {

            if (scheduled) return;

            scheduled = true;

            requestAnimationFrame(function () {

                scheduled = false;
                synchronise();
            });
        });

        observer.observe(page, {
            childList: true,
            subtree: true
        });

        synchronise();

        window.addEventListener(
            'pageshow',
            synchronise
        );

        /*
         * Catch delayed initial yacht rendering.
         */

        var attempts = 0;

        var timer = setInterval(function () {

            synchronise();

            attempts++;

            if (attempts >= 30) {
                clearInterval(timer);
            }

        }, 250);
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            start
        );

    } else {

        start();
    }

})();
