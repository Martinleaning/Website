/* MLMR_RIGGING_COST_RESULTS_LAYOUT_V4 */

(function () {
    'use strict';

    if (!document.body || document.body.id !== 'cms') {
        return;
    }

    if (!document.querySelector('.mlmr-rigging-cost-page')) {
        return;
    }

    function updateResultsHeading() {

        var output = document.querySelector('#rs-output');

        if (!output) {
            return;
        }

        var heading = output.querySelector('.rs-col1 h3');

        if (!heading) {
            return;
        }

        var container = heading.parentElement;

        if (!container) {
            return;
        }

        container.classList.add('mlmr-rc-results-heading');

        var existingButton =
            container.querySelector('.mlmr-rc-estimate-in-title');

        if (existingButton) {
            return;
        }

        /*
         * Find original enquiry action.
         */

        var originalButton = document.querySelector(
            '.mlmr-cost-selector-help .rs-request-btn'
        );

        if (!originalButton) {
            return;
        }

        /*
         * Create visible button beside yacht name.
         * Delegate clicks to the original link so its
         * existing selected-yacht behaviour is retained.
         */

        var button = document.createElement('a');

        button.className =
            'mlmr-rc-estimate-in-title';

        button.href = originalButton.href;

        button.textContent = 'REQUEST ESTIMATE';

        button.addEventListener('click', function (event) {

            event.preventDefault();

            var currentOriginal = document.querySelector(
                '.mlmr-cost-selector-help .rs-request-btn'
            );

            if (currentOriginal) {
                currentOriginal.click();
            } else {
                window.location.assign(button.href);
            }
        });

        container.appendChild(button);
    }

    function initialise() {

        var output = document.querySelector('#rs-output');

        if (!output) {
            return false;
        }

        updateResultsHeading();

        /*
         * Yacht results are regenerated whenever
         * the selected manufacturer/model changes.
         */

        var scheduled = false;

        var observer = new MutationObserver(function () {

            if (scheduled) {
                return;
            }

            scheduled = true;

            requestAnimationFrame(function () {
                scheduled = false;
                updateResultsHeading();
            });
        });

        observer.observe(output, {
            childList: true,
            subtree: true
        });

        return true;
    }

    if (!initialise()) {

        var attempts = 0;

        var timer = setInterval(function () {

            attempts++;

            if (initialise() || attempts >= 40) {
                clearInterval(timer);
            }

        }, 250);
    }

})();