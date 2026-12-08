/*
 * MLMR_HOME_YACHT_FINDERS_FETCH_V1
 *
 * Yacht datasets are no longer embedded in homepage HTML.
 * Each card fetches its own resolved dataset only when needed.
 */
(function () {
    'use strict';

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
        var url = card.getAttribute(
            'data-mlmr-finder-url'
        );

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
            !url ||
            !manufacturerSelect ||
            !modelSelect ||
            !action
        ) {
            return;
        }

        var data = null;
        var loadPromise = null;

        resetModel(modelSelect);
        disableAction(action);


        function populateManufacturers(items) {
            var placeholder =
                card.getAttribute(
                    'data-mlmr-manufacturer-placeholder'
                ) || 'Select manufacturer';

            manufacturerSelect.innerHTML = '';

            addOption(
                manufacturerSelect,
                '',
                placeholder
            );

            uniqueManufacturers(items).forEach(
                function (manufacturer) {
                    addOption(
                        manufacturerSelect,
                        manufacturer,
                        manufacturer
                    );
                }
            );
        }


        function ensureData() {
            if (data) {
                return Promise.resolve(data);
            }

            if (loadPromise) {
                return loadPromise;
            }

            card.setAttribute('aria-busy', 'true');

            loadPromise = fetch(
                url,
                {
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            )
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error(
                            'Finder request failed: ' +
                            response.status
                        );
                    }

                    return response.json();
                })
                .then(function (payload) {
                    var items =
                        payload &&
                        payload.ok &&
                        Array.isArray(payload.items)
                            ? payload.items
                            : [];

                    data = items;

                    populateManufacturers(data);

                    card.setAttribute(
                        'data-mlmr-finder-loaded',
                        '1'
                    );

                    return data;
                })
                .catch(function () {
                    loadPromise = null;

                    card.setAttribute(
                        'data-mlmr-finder-error',
                        '1'
                    );

                    return [];
                })
                .finally(function () {
                    card.removeAttribute('aria-busy');
                });

            return loadPromise;
        }


        /*
         * Load just before the visitor reaches the finder.
         * This keeps the dataset out of initial page HTML and
         * normally has it ready before the first selection.
         */
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) {
                            return;
                        }

                        observer.disconnect();
                        ensureData();
                    });
                },
                {
                    rootMargin: '250px 0px'
                }
            );

            observer.observe(card);
        }


        /*
         * Interaction fallback for browsers without
         * IntersectionObserver, or very fast scrolling.
         */
        ['pointerenter', 'pointerdown', 'focusin'].forEach(
            function (eventName) {
                card.addEventListener(
                    eventName,
                    ensureData,
                    { once: true, passive: true }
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

                if (!manufacturer || !data) {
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

                if (
                    !manufacturer ||
                    !model ||
                    !data
                ) {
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

                if (match && match.url) {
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


    function initialiseBanner() {
        var banner = document.querySelector(
            '.mlmr-home-standing-banner'
        );

        if (!banner) {
            return;
        }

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


    function initialise() {
        var cards =
            document.querySelectorAll(
                '.mlmr-yacht-finder-card'
            );

        for (var i = 0; i < cards.length; i++) {
            initialiseCard(cards[i]);
        }

        initialiseBanner();
    }


    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initialise
        );
    } else {
        initialise();
    }

})();
