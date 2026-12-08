/*
 * MLMR_HOME_YACHT_FINDERS_JS_V1
 *
 * Manufacturer -> Model homepage finders.
 * URLs are supplied by the server; this script does not construct them.
 */
(function () {
    'use strict';

    function parseSource(id) {
        var el = document.getElementById(id);

        if (!el) {
            return [];
        }

        try {
            var data = JSON.parse(el.textContent || '[]');
            return Array.isArray(data) ? data : [];
        } catch (e) {
            return [];
        }
    }


    function uniqueManufacturers(data) {
        var seen = {};
        var result = [];

        data.forEach(function (item) {
            var manufacturer =
                item && item.manufacturer
                    ? String(item.manufacturer).trim()
                    : '';

            if (!manufacturer || seen[manufacturer]) {
                return;
            }

            seen[manufacturer] = true;
            result.push(manufacturer);
        });

        result.sort(function (a, b) {
            return a.localeCompare(
                b,
                undefined,
                { numeric: true, sensitivity: 'base' }
            );
        });

        return result;
    }


    function modelsForManufacturer(data, manufacturer) {
        var seen = {};
        var result = [];

        data.forEach(function (item) {
            if (
                !item ||
                String(item.manufacturer || '') !== manufacturer
            ) {
                return;
            }

            var model = String(item.model || '').trim();

            if (!model || seen[model]) {
                return;
            }

            seen[model] = true;
            result.push(model);
        });

        result.sort(function (a, b) {
            return a.localeCompare(
                b,
                undefined,
                { numeric: true, sensitivity: 'base' }
            );
        });

        return result;
    }


    function addOption(select, value, label) {
        var option = document.createElement('option');

        option.value = value;
        option.textContent = label;

        select.appendChild(option);
    }


    function resetModel(modelSelect) {
        var card = modelSelect.closest(
            '.mlmr-yacht-finder-card'
        );

        var placeholder = card
            ? card.getAttribute(
                'data-mlmr-model-placeholder'
            )
            : '';

        modelSelect.innerHTML = '';

        addOption(
            modelSelect,
            '',
            placeholder || 'Select model'
        );

        modelSelect.disabled = true;
    }


    function disableAction(action) {
        action.setAttribute('href', '#');
        action.setAttribute('aria-disabled', 'true');
        action.classList.add('is-disabled');
    }


    function enableAction(action, url) {
        action.setAttribute('href', url);
        action.setAttribute('aria-disabled', 'false');
        action.classList.remove('is-disabled');
    }


    function initialiseCard(card) {
        var sourceId =
            card.getAttribute('data-mlmr-finder-source');

        var data = parseSource(sourceId);

        var manufacturerSelect =
            card.querySelector(
                '.mlmr-yacht-finder-manufacturer'
            );

        var modelSelect =
            card.querySelector(
                '.mlmr-yacht-finder-model'
            );

        var action =
            card.querySelector(
                '.mlmr-yacht-finder-action'
            );

        if (
            !manufacturerSelect ||
            !modelSelect ||
            !action ||
            !data.length
        ) {
            return;
        }

        uniqueManufacturers(data).forEach(
            function (manufacturer) {
                addOption(
                    manufacturerSelect,
                    manufacturer,
                    manufacturer
                );
            }
        );


        manufacturerSelect.addEventListener(
            'change',
            function () {
                var manufacturer =
                    manufacturerSelect.value;

                resetModel(modelSelect);
                disableAction(action);

                if (!manufacturer) {
                    return;
                }

                modelsForManufacturer(
                    data,
                    manufacturer
                ).forEach(function (model) {
                    addOption(
                        modelSelect,
                        model,
                        model
                    );
                });

                modelSelect.disabled = false;
            }
        );


        modelSelect.addEventListener(
            'change',
            function () {
                var manufacturer =
                    manufacturerSelect.value;

                var model =
                    modelSelect.value;

                disableAction(action);

                if (!manufacturer || !model) {
                    return;
                }

                var match = null;

                for (var i = 0; i < data.length; i++) {
                    if (
                        String(
                            data[i].manufacturer || ''
                        ) === manufacturer &&
                        String(
                            data[i].model || ''
                        ) === model
                    ) {
                        match = data[i];
                        break;
                    }
                }

                if (
                    match &&
                    match.url
                ) {
                    enableAction(
                        action,
                        String(match.url)
                    );
                }
            }
        );


        action.addEventListener(
            'click',
            function (event) {
                if (
                    action.getAttribute(
                        'aria-disabled'
                    ) === 'true'
                ) {
                    event.preventDefault();
                }
            }
        );
    }


    /*
     * MLMR HOMEPAGE YACHT FINDER LAZY INIT V2
     *
     * Banner setup remains immediate.
     * Each finder initialises only when that finder is first used.
     */

    function initialiseBanner() {
        var banner = document.querySelector(
            '.mlmr-home-standing-banner'
        );

        if (banner) {
            var image = (
                banner.getAttribute(
                    'data-mlmr-banner-image'
                ) || ''
            ).trim();

            if (image) {
                banner.style.setProperty(
                    '--mlmr-standing-banner-image',
                    'url(' + JSON.stringify(image) + ')'
                );
            }
        }
    }


    function initialiseFinderCardLazy(card) {
        if (!card) {
            return;
        }

        if (
            card.getAttribute(
                'data-mlmr-finder-initialised'
            ) === '1'
        ) {
            return;
        }

        card.setAttribute(
            'data-mlmr-finder-initialised',
            '1'
        );

        initialiseCard(card);
    }


    function handleFinderInteraction(event) {
        var target = event.target;

        if (
            !target ||
            typeof target.closest !== 'function'
        ) {
            return;
        }

        var card = target.closest(
            '.mlmr-yacht-finder-card'
        );

        if (!card) {
            return;
        }

        initialiseFinderCardLazy(card);
    }


    function attachLazyFinderListeners() {
        document.addEventListener(
            'pointerdown',
            handleFinderInteraction,
            true
        );

        document.addEventListener(
            'focusin',
            handleFinderInteraction,
            true
        );

        document.addEventListener(
            'keydown',
            handleFinderInteraction,
            true
        );
    }


    function initialiseHomepageFinderShell() {
        initialiseBanner();
        attachLazyFinderListeners();
    }


    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialiseHomepageFinderShell
        );
    } else {
        initialiseHomepageFinderShell();
    }

})();
