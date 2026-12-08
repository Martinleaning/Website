/*
 * MLMR_HOME_YACHT_FINDERS_STATIC_V1
 *
 * Initial homepage work:
 *   fetch only the small manufacturer lists.
 *
 * Full resolved yacht data:
 *   fetched only when the visitor uses a finder.
 */
(function () {
    'use strict';


    function addOption(select, value, label) {
        var option =
            document.createElement('option');

        option.value = value;
        option.textContent = label;

        select.appendChild(option);
    }


    function resetModel(modelSelect) {
        var card =
            modelSelect.closest(
                '.mlmr-yacht-finder-card'
            );

        var placeholder =
            card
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
        action.setAttribute(
            'href',
            '#'
        );

        action.setAttribute(
            'aria-disabled',
            'true'
        );

        action.classList.add(
            'is-disabled'
        );
    }


    function enableAction(action, url) {
        action.setAttribute(
            'href',
            url
        );

        action.setAttribute(
            'aria-disabled',
            'false'
        );

        action.classList.remove(
            'is-disabled'
        );
    }


    function fetchJson(url) {
        return fetch(
            url,
            {
                credentials:
                    'same-origin',
                cache:
                    'force-cache',
                headers: {
                    'Accept':
                        'application/json'
                }
            }
        ).then(function (response) {

            if (!response.ok) {
                throw new Error(
                    'HTTP '
                    + response.status
                );
            }

            return response.json();
        });
    }


    function initialiseCard(card) {

        var manufacturerUrl =
            card.getAttribute(
                'data-mlmr-manufacturers-url'
            );

        var dataUrl =
            card.getAttribute(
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
            !manufacturerUrl
            || !dataUrl
            || !manufacturerSelect
            || !modelSelect
            || !action
        ) {
            return;
        }

        var fullData = null;
        var dataPromise = null;

        resetModel(modelSelect);
        disableAction(action);


        fetchJson(
            manufacturerUrl
        ).then(function (manufacturers) {

            if (
                !Array.isArray(
                    manufacturers
                )
            ) {
                return;
            }

            var placeholder =
                card.getAttribute(
                    'data-mlmr-manufacturer-placeholder'
                )
                || 'Select manufacturer';

            manufacturerSelect.innerHTML =
                '';

            addOption(
                manufacturerSelect,
                '',
                placeholder
            );

            manufacturers.forEach(
                function (manufacturer) {
                    addOption(
                        manufacturerSelect,
                        manufacturer,
                        manufacturer
                    );
                }
            );

        }).catch(function () {

            card.setAttribute(
                'data-mlmr-finder-error',
                'manufacturers'
            );
        });


        function ensureFullData() {

            if (fullData) {
                return Promise.resolve(
                    fullData
                );
            }

            if (dataPromise) {
                return dataPromise;
            }

            card.setAttribute(
                'aria-busy',
                'true'
            );

            dataPromise =
                fetchJson(
                    dataUrl
                )
                .then(function (data) {

                    fullData =
                        Array.isArray(data)
                            ? data
                            : [];

                    return fullData;
                })
                .catch(function () {

                    dataPromise = null;

                    card.setAttribute(
                        'data-mlmr-finder-error',
                        'data'
                    );

                    return [];
                })
                .then(function (data) {

                    card.removeAttribute(
                        'aria-busy'
                    );

                    return data;
                });

            return dataPromise;
        }


        /*
         * Begin the full dataset request as the
         * visitor opens Manufacturer.
         */
        manufacturerSelect.addEventListener(
            'pointerdown',
            function () {
                ensureFullData();
            },
            {
                once: true,
                passive: true
            }
        );


        manufacturerSelect.addEventListener(
            'focus',
            function () {
                ensureFullData();
            },
            {
                once: true,
                passive: true
            }
        );


        manufacturerSelect.addEventListener(
            'change',
            function () {

                var manufacturer =
                    manufacturerSelect.value;

                resetModel(
                    modelSelect
                );

                disableAction(
                    action
                );

                if (!manufacturer) {
                    return;
                }

                ensureFullData()
                    .then(function (data) {

                        var seen = {};
                        var models = [];

                        data.forEach(
                            function (item) {

                                if (
                                    !item
                                    || String(
                                        item.manufacturer
                                        || ''
                                    ) !== manufacturer
                                ) {
                                    return;
                                }

                                var model =
                                    String(
                                        item.model
                                        || ''
                                    ).trim();

                                if (
                                    !model
                                    || seen[model]
                                ) {
                                    return;
                                }

                                seen[model] = true;
                                models.push(model);
                            }
                        );

                        models.sort(
                            function (a, b) {
                                return a.localeCompare(
                                    b,
                                    undefined,
                                    {
                                        numeric: true,
                                        sensitivity:
                                            'base'
                                    }
                                );
                            }
                        );

                        models.forEach(
                            function (model) {
                                addOption(
                                    modelSelect,
                                    model,
                                    model
                                );
                            }
                        );

                        modelSelect.disabled =
                            false;
                    });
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
                    !manufacturer
                    || !model
                    || !fullData
                ) {
                    return;
                }

                var match = null;

                for (
                    var i = 0;
                    i < fullData.length;
                    i++
                ) {
                    if (
                        String(
                            fullData[i]
                                .manufacturer
                            || ''
                        ) === manufacturer
                        &&
                        String(
                            fullData[i].model
                            || ''
                        ) === model
                    ) {
                        match =
                            fullData[i];

                        break;
                    }
                }

                if (
                    match
                    && match.url
                ) {
                    enableAction(
                        action,
                        String(
                            match.url
                        )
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

        var banner =
            document.querySelector(
                '.mlmr-home-standing-banner'
            );

        if (!banner) {
            return;
        }

        var image = (
            banner.getAttribute(
                'data-mlmr-banner-image'
            )
            || ''
        ).trim();

        if (image) {
            banner.style.setProperty(
                '--mlmr-standing-banner-image',
                'url('
                + JSON.stringify(image)
                + ')'
            );
        }
    }


    function initialise() {

        var cards =
            document.querySelectorAll(
                '.mlmr-yacht-finder-card'
            );

        for (
            var i = 0;
            i < cards.length;
            i++
        ) {
            initialiseCard(
                cards[i]
            );
        }

        initialiseBanner();
    }


    if (
        document.readyState
        === 'loading'
    ) {
        document.addEventListener(
            'DOMContentLoaded',
            initialise
        );
    } else {
        initialise();
    }

})();
