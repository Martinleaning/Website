/*
 * MLMR COMPREHENSIVE SEARCH V1
 *
 * Leaves BON Search installed as the visible search box,
 * but replaces its product-only AJAX endpoint and full
 * search submission with MLMR comprehensive search.
 */

(function ($) {
    'use strict';

    var timer = null;

    function bindMlmrSearch() {

        var $input =
            $('#input_search');

        var $form =
            $('#searchbox');

        var $popup =
            $('#search_popup');

        if (
            !$input.length
            || !$form.length
            || !$popup.length
            || typeof mlmr_search_ajax_url
                === 'undefined'
        ) {
            return;
        }

        /*
         * BON's microphone function references
         * bon_search_url at call time, so point it at
         * the MLMR endpoint as well.
         */
        window.bon_search_url =
            mlmr_search_ajax_url;


        /*
         * Remove BON's product-only keyup handler.
         */
        $input.off('keyup');


        $input.on(
            'keyup.mlmrsearch',
            function (event) {

                if (
                    event.key === 'ArrowUp'
                    || event.key === 'ArrowDown'
                    || event.key === 'Enter'
                    || event.key === 'Escape'
                ) {
                    return;
                }

                clearTimeout(timer);

                var query =
                    $.trim(
                        $input.val()
                    );

                if (query.length < 3) {

                    if (query.length === 0) {
                        $popup.empty();
                    }
                    else {
                        $popup.html(
                            '<div class="mlmr-search-empty">'
                            + 'Type at least 3 characters.'
                            + '</div>'
                        );
                    }

                    return;
                }

                timer =
                    setTimeout(
                        function () {

                            $.ajax({
                                type: 'GET',

                                url:
                                    mlmr_search_ajax_url,

                                data: {
                                    search_key:
                                        query
                                },

                                success:
                                    function (html) {
                                        $popup.html(
                                            html
                                        );
                                    },

                                error:
                                    function () {
                                        $popup.html(
                                            '<div class="mlmr-search-empty">'
                                            + 'Search is temporarily unavailable.'
                                            + '</div>'
                                        );
                                    }
                            });

                        },
                        280
                    );
            }
        );


        /*
         * Enter / search button:
         * use comprehensive results page.
         */
        $form.off(
            'submit.mlmrsearch'
        );

        $form.on(
            'submit.mlmrsearch',
            function (event) {

                var query =
                    $.trim(
                        $input.val()
                    );

                if (
                    query.length < 3
                    || typeof
                        mlmr_search_results_url
                        === 'undefined'
                ) {
                    return;
                }

                event.preventDefault();

                window.location.href =
                    mlmr_search_results_url
                    + '?q='
                    + encodeURIComponent(
                        query
                    );
            }
        );
    }


    $(function () {

        /*
         * BON binds its own handler on DOM ready.
         * Run just afterwards and replace only the
         * search-input handler.
         */
        window.setTimeout(
            bindMlmrSearch,
            120
        );
    });

})(jQuery);

/* MLMR_MOBILE_SEARCH_PORTAL_V1
 * Search overlay on phones: capture the mobile icon click, move the
 * existing BON search widget above the mobile navigation stacking context,
 * then return it to its original header position when closed.
 * The input/form and MLMR autocomplete handlers are preserved.
 */
(function () {
    'use strict';

    function initMobileSearch() {
        var icon = document.querySelector('.bon-search-icon');
        var box = document.getElementById('_desktop_search_widget');

        if (!icon || !box || icon.getAttribute('data-mlmr-search-bound') === '1') {
            return;
        }
        icon.setAttribute('data-mlmr-search-bound', '1');
        icon.setAttribute('aria-expanded', 'false');

        var parent = box.parentNode;
        var next = box.nextSibling;
        var initialStyle = box.getAttribute('style');
        var mobile = window.matchMedia('(max-width: 767px)');

        function isOpen() {
            return box.classList.contains('mlmr-mobile-search-open');
        }

        function positionOverlay() {
            var rect = icon.getBoundingClientRect();
            var top = Math.min(
                Math.max(12, rect.bottom + 8),
                Math.max(12, window.innerHeight - 80)
            );
            var styles = {
                'position': 'fixed',
                'top': top + 'px',
                'left': '12px',
                'right': 'auto',
                'width': 'calc(100vw - 24px)',
                'max-width': 'none',
                'display': 'block',
                'visibility': 'visible',
                'opacity': '1',
                'transform': 'none',
                'z-index': '2147483000',
                'margin': '0',
                'padding': '12px',
                'box-sizing': 'border-box',
                'background': '#fff',
                'border': '0',
                'box-shadow': 'none'
            };
            Object.keys(styles).forEach(function (name) {
                box.style.setProperty(name, styles[name], 'important');
            });
        }

        function closeSearch() {
            if (!isOpen()) { return; }
            box.classList.remove('active', 'mlmr-mobile-search-open');
            if (initialStyle === null) {
                box.removeAttribute('style');
            } else {
                box.setAttribute('style', initialStyle);
            }
            if (next && next.parentNode === parent) {
                parent.insertBefore(box, next);
            } else {
                parent.appendChild(box);
            }
            icon.setAttribute('aria-expanded', 'false');
        }

        function openSearch() {
            document.body.appendChild(box);
            box.classList.add('active', 'mlmr-mobile-search-open');
            positionOverlay();
            icon.setAttribute('aria-expanded', 'true');
            window.requestAnimationFrame(function () {
                var input = box.querySelector('#input_search');
                if (input) { input.focus(); }
            });
        }

        // Capture before BON's optional jQuery bubble handler: no double toggle.
        icon.addEventListener('click', function (event) {
            if (!mobile.matches) { return; }
            event.preventDefault();
            event.stopImmediatePropagation();
            if (isOpen()) { closeSearch(); } else { openSearch(); }
        }, true);

        document.addEventListener('click', function (event) {
            if (isOpen() && !icon.contains(event.target) && !box.contains(event.target)) {
                closeSearch();
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { closeSearch(); }
        });
        window.addEventListener('resize', function () {
            if (!mobile.matches) { closeSearch(); }
            else if (isOpen()) { positionOverlay(); }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initMobileSearch);
    } else {
        initMobileSearch();
    }
})();

/* MLMR_SEARCH_RESULTS_ROUTE_V9 — mobile search results page-specific styling */
(function () {
    'use strict';
    function markMlmrSearchResultsRoute() {
        if (/\/module\/mlmrsearch\/results\/?$/i.test(window.location.pathname)) {
            document.body.classList.add('mlmr-search-results-route');
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', markMlmrSearchResultsRoute);
    } else {
        markMlmrSearchResultsRoute();
    }
})();

/* MLMR_MOBILE_SEARCH_VISUAL_V1 — placeholder only; existing search logic remains unchanged */
(function () {
  'use strict';
  function syncMobileSearchPlaceholder() {
    var root = document.getElementById('_desktop_search_widget');
    var input = root && root.querySelector('#input_search');
    if (!input) return;

    if (!input.hasAttribute('data-mlmr-original-placeholder-recorded')) {
      input.setAttribute('data-mlmr-original-placeholder-recorded', '1');
      input.setAttribute('data-mlmr-had-placeholder', input.hasAttribute('placeholder') ? '1' : '0');
      input.setAttribute('data-mlmr-original-placeholder', input.getAttribute('placeholder') || '');
    }

    if (window.matchMedia('(max-width: 767px)').matches) {
      input.setAttribute('placeholder', 'Enter Search');
    } else if (input.getAttribute('data-mlmr-had-placeholder') === '1') {
      input.setAttribute('placeholder', input.getAttribute('data-mlmr-original-placeholder') || '');
    } else {
      input.removeAttribute('placeholder');
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', syncMobileSearchPlaceholder);
  } else {
    syncMobileSearchPlaceholder();
  }
  window.addEventListener('resize', syncMobileSearchPlaceholder);
}());
/* END MLMR_MOBILE_SEARCH_VISUAL_V1 */
