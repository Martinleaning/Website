<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class Mlmrtracking extends Module
{
    const CONFIG_GTM_ID = 'MLMR_TRACKING_GTM_ID';

    public function __construct()
    {
        $this->name = 'mlmrtracking';
        $this->tab = 'analytics_stats';
        $this->version = '1.1.12';
        $this->author = 'Martin Leaning Masts & Rigging';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = 'MLMR Tracking';
        $this->description = 'GTM, Google Consent Mode v2, ecommerce and lead tracking for MLMR.';
        $this->ps_versions_compliancy = [
            'min' => '8.0.0',
            'max' => _PS_VERSION_,
        ];
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('displayHeader')
            && $this->registerHook('displayAfterBodyOpeningTag')
            && $this->registerHook('displayFooterProduct')
            && $this->registerHook('displayBeforeBodyClosingTag')
            && $this->registerHook('actionCarrierProcess')
            && $this->registerHook('displayOrderConfirmation');
    }

    public function uninstall()
    {
        Configuration::deleteByName(self::CONFIG_GTM_ID);

        return parent::uninstall();
    }

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submitMlmrTracking')) {
            $gtmId = strtoupper(trim((string) Tools::getValue(self::CONFIG_GTM_ID)));

            if ($gtmId !== '' && !preg_match('/^GTM-[A-Z0-9]+$/', $gtmId)) {
                $output .= $this->displayError(
                    'Invalid GTM container ID. Expected format: GTM-XXXXXXX'
                );
            } else {
                Configuration::updateValue(self::CONFIG_GTM_ID, $gtmId);
                $output .= $this->displayConfirmation('MLMR Tracking settings saved.');
            }
        }

        $gtmId = (string) Configuration::get(self::CONFIG_GTM_ID);

        $output .= '
        <div class="panel">
            <h3>MLMR Tracking</h3>

            <p>
                Provides the MLMR consent banner, Google Consent Mode v2,
                dataLayer and Google Tag Manager loader.
            </p>

            <form method="post">
                <div class="form-group">
                    <label for="' . self::CONFIG_GTM_ID . '">
                        Google Tag Manager Container ID
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        id="' . self::CONFIG_GTM_ID . '"
                        name="' . self::CONFIG_GTM_ID . '"
                        value="' . htmlspecialchars($gtmId, ENT_QUOTES, 'UTF-8') . '"
                        placeholder="GTM-XXXXXXX"
                    >
                </div>

                <button
                    type="submit"
                    name="submitMlmrTracking"
                    class="btn btn-primary"
                >
                    Save
                </button>
            </form>
        </div>';

        return $output;
    }

    public function hookDisplayHeader($params)
    {
        $gtmId = strtoupper(trim((string) Configuration::get(self::CONFIG_GTM_ID)));

        if (!$this->isValidGtmId($gtmId)) {
            return '';
        }

        $gtmIdJson = json_encode($gtmId, JSON_UNESCAPED_SLASHES);

        return '
<!-- MLMR Tracking | R6.3.3 -->
<script id="mlmr-tracking-bootstrap">
(function (w, d, gtmId) {
    "use strict";

    var CONSENT_COOKIE = "mlmr_cookie_consent";
    var CONSENT_VERSION = 1;
    var CONSENT_DAYS = 180;

    w.dataLayer = w.dataLayer || [];

    function gtag() {
        w.dataLayer.push(arguments);
    }

    w.gtag = w.gtag || gtag;

    function readCookie(name) {
        var prefix = name + "=";
        var parts = d.cookie ? d.cookie.split(";") : [];

        for (var i = 0; i < parts.length; i++) {
            var item = parts[i].trim();

            if (item.indexOf(prefix) === 0) {
                return item.substring(prefix.length);
            }
        }

        return null;
    }

    function writeCookie(name, value) {
        var expires = new Date(
            Date.now() + (CONSENT_DAYS * 86400000)
        ).toUTCString();

        d.cookie =
            name + "=" + encodeURIComponent(value) +
            "; expires=" + expires +
            "; path=/" +
            "; SameSite=Lax" +
            "; Secure";
    }

    function deleteCookie(name) {
        d.cookie =
            name +
            "=; Max-Age=0; path=/; SameSite=Lax; Secure";

        d.cookie =
            name +
            "=; Max-Age=0; path=/; domain=.martinleaning.co.uk; SameSite=Lax; Secure";
    }

    function readConsent() {
        var raw = readCookie(CONSENT_COOKIE);

        if (!raw) {
            return null;
        }

        try {
            var value = JSON.parse(decodeURIComponent(raw));

            if (
                value &&
                value.version === CONSENT_VERSION &&
                typeof value.analytics === "boolean" &&
                typeof value.marketing === "boolean"
            ) {
                return value;
            }
        } catch (e) {
        }

        return null;
    }

    function stateFromConsent(consent) {
        var analyticsGranted =
            consent && consent.analytics === true;

        var marketingGranted =
            consent && consent.marketing === true;

        return {
            analytics_storage:
                analyticsGranted ? "granted" : "denied",

            ad_storage:
                marketingGranted ? "granted" : "denied",

            ad_user_data:
                marketingGranted ? "granted" : "denied",

            ad_personalization:
                marketingGranted ? "granted" : "denied"
        };
    }

    function clearGoogleCookies(state) {
        if (state.analytics_storage === "denied") {
            deleteCookie("_ga");
            deleteCookie("_gid");

            var cookies = d.cookie ? d.cookie.split(";") : [];

            cookies.forEach(function (cookie) {
                var name = cookie.split("=")[0].trim();

                if (name.indexOf("_ga_") === 0) {
                    deleteCookie(name);
                }
            });
        }

        if (state.ad_storage === "denied") {
            deleteCookie("_gcl_au");
            deleteCookie("_gcl_aw");
            deleteCookie("_gcl_dc");
        }
    }

    var ESTIMATE_CONTEXT = "mlmr_estimate_context_r633";
    var CONTEXT_AGE = 1800000;
    function clearEstimateContext() {
        try { w.sessionStorage.removeItem(ESTIMATE_CONTEXT); } catch (e) {}
    }
    function analyticsAllowed() {
        var consent = readConsent();
        return !!(consent && consent.analytics === true);
    }
    function validContext(c) {
        return c && typeof c.manufacturer === "string" && c.manufacturer.length <= 100
            && c.manufacturer.length > 0 && typeof c.model === "string" && c.model.length <= 100
            && c.model.length > 0 && !/[@<>\r\n]/.test(c.manufacturer + c.model)
            && (c.enquiry_origin === "rigging_guide" || c.enquiry_origin === "rigging_selector")
            && (c.origin_page_type === "yacht_guide" || c.origin_page_type === "rigging_cost_calculator" || c.origin_page_type === "rigging_selector")
            && Date.now() - c.created_at >= 0 && Date.now() - c.created_at <= CONTEXT_AGE;
    }
    w.mlmrRememberEstimate = function (boat, source, destination) {
        clearEstimateContext();
        if (!analyticsAllowed() || !boat) { return; }
        try {
            var target = new w.URL(destination, w.location.origin);
            var c = {manufacturer: String(boat.manufacturer || "").trim(),
                model: String(boat.model || "").trim(), enquiry_origin: source,
                origin_page_type: source === "rigging_guide" ? "yacht_guide" :
                    (/^\/content\/434(?:-|$)/.test(w.location.pathname) ? "rigging_cost_calculator" : "rigging_selector"),
                created_at: Date.now()};
            if (target.origin !== w.location.origin || target.pathname !== "/content/435-rigging-replacement-enquiry-form"
                || target.searchParams.get("Manufacturer") !== c.manufacturer
                || target.searchParams.get("Model") !== c.model || !validContext(c)) { return; }
            w.sessionStorage.setItem(ESTIMATE_CONTEXT, JSON.stringify(c));
        } catch (e) {}
    };
    function currentEstimateContext() {
        if (!analyticsAllowed()) { clearEstimateContext(); return null; }
        try {
            var c = JSON.parse(w.sessionStorage.getItem(ESTIMATE_CONTEXT) || "null");
            var u = new w.URL(w.location.href);
            if (validContext(c) && u.pathname === "/content/435-rigging-replacement-enquiry-form"
                && u.searchParams.get("Manufacturer") === c.manufacturer
                && u.searchParams.get("Model") === c.model) { return c; }
        } catch (e) {}
        clearEstimateContext();
        return null;
    }

    function saveConsent(analytics, marketing) {
        if (!analytics) {
            clearEstimateContext();
            try {
                var pending = JSON.parse(w.sessionStorage.getItem("mlmr_rigging_estimate_pending") || "null");
                if (pending) { pending.context = null; w.sessionStorage.setItem("mlmr_rigging_estimate_pending", JSON.stringify(pending)); }
            } catch (e) {}
        }
        var consent = {
            version: CONSENT_VERSION,
            analytics: !!analytics,
            marketing: !!marketing,
            updated_at: new Date().toISOString()
        };

        writeCookie(
            CONSENT_COOKIE,
            JSON.stringify(consent)
        );

        var state = stateFromConsent(consent);

        publishTrafficType(state);
        w.gtag("consent", "update", state);

        clearGoogleCookies(state);

        w.dataLayer.push({
            event: "mlmr_consent_update",
            mlmr_consent_analytics:
                state.analytics_storage,
            mlmr_consent_ads:
                state.ad_storage
        });

        return consent;
    }

    /*
     * Consent is established BEFORE GTM loads.
     *
     * New visitors default to denied.
     * Returning visitors receive their saved choice.
     */
    /* MLMR R63 staff classification: browser-local, no identity data. */
    var STAFF_COOKIE = "mlmr_staff_mode";
    var staffCommand = w.location.hash;
    var staffOn = "#mlmr-staff-on-7058715ecf36ef57088254796fc59a4c";
    var staffOff = "#mlmr-staff-off-7058715ecf36ef57088254796fc59a4c";
    var staffNotice = "";
    if (staffCommand === staffOn || staffCommand === staffOff) {
        try {
            w.history.replaceState(w.history.state, "", w.location.pathname + w.location.search);
            if (staffCommand === staffOn) {
                d.cookie = STAFF_COOKIE + "=1; Max-Age=31536000; path=/; SameSite=Lax; Secure";
            } else {
                deleteCookie(STAFF_COOKIE);
            }
            staffNotice = staffCommand === staffOn ? "Staff mode enabled" : "Staff mode disabled";
        } catch (e) {
            staffNotice = "Staff mode could not be changed";
        }
    }
    var staffMode = readCookie(STAFF_COOKIE) === "1";
    if (staffNotice && ((staffCommand === staffOn && !staffMode) || (staffCommand === staffOff && staffMode))) {
        staffNotice = "Staff mode could not be changed";
    }
    function publishTrafficType(state) {
        var type = state.analytics_storage === "granted" ? (staffMode ? "staff" : "external") : "unknown";
        w.gtag("set", {mlmr_traffic_type: type});
        w.dataLayer.push({mlmr_traffic_type: type});
    }
    ready(function () {
        if (!staffMode && !staffNotice) { return; }
        var badge = d.createElement("div");
        badge.id = "mlmr-staff-status";
        badge.setAttribute("role", "status");
        badge.textContent = staffNotice || "STAFF MODE";
        badge.style.cssText = "position:fixed;top:0;left:0;z-index:10000;background:#17364a;color:white;padding:4px 8px;font:12px sans-serif;pointer-events:none";
        d.body.appendChild(badge);
        if (staffNotice) {
            w.setTimeout(function () {
                if (staffMode) { badge.textContent = "STAFF MODE"; }
                else { badge.remove(); }
            }, 4000);
        }
    });

    var initialConsent = readConsent();
    var initialState = stateFromConsent(initialConsent);

    w.gtag(
        "consent",
        "default",
        initialState
    );

    publishTrafficType(initialState);

    w.dataLayer.push({
        event: "mlmr_consent_initialised",
        mlmr_consent_analytics:
            initialState.analytics_storage,
        mlmr_consent_ads:
            initialState.ad_storage
    });

    /*
     * MLMR HOMEPAGE GTM DELAY V2
     *
     * Consent defaults and all MLMR events continue to enter
     * dataLayer immediately.
     *
     * Non-homepage pages:
     *   GTM loads exactly as before.
     *
     * Homepage:
     *   GTM loads after window.load + browser idle time,
     *   or immediately on the first meaningful interaction.
     */
    function mlmrLoadGtmNow() {

        if (w.__mlmrGtmLoaded) {
            return;
        }

        w.__mlmrGtmLoaded = true;

        (function (w, d, s, l, i) {
            w[l] = w[l] || [];

            w[l].push({
                "gtm.start": new Date().getTime(),
                event: "gtm.js"
            });

            var firstScript =
                d.getElementsByTagName(s)[0];

            var script =
                d.createElement(s);

            var dl =
                l !== "dataLayer"
                    ? "&l=" + l
                    : "";

            script.async = true;

            script.src =
                "https://www.googletagmanager.com/gtm.js?id=" +
                i +
                dl;

            firstScript.parentNode.insertBefore(
                script,
                firstScript
            );

        })(w, d, "script", "dataLayer", gtmId);
    }

    function mlmrScheduleGtm() {

        var path =
            (w.location.pathname || "/")
                .replace(/\/+$/, "") || "/";

        /*
         * Preserve current immediate behaviour everywhere
         * except the public homepage.
         */
        if (path !== "/") {
            mlmrLoadGtmNow();
            return;
        }

        function afterLoad() {

            /*
             * MLMR HOMEPAGE GTM DELAY V2
             *
             * The homepage now reaches window.load much sooner.
             * requestIdleCallback can therefore run GTM inside
             * the critical Lighthouse / rendering window.
             *
             * Hold GTM until well after initial rendering.
             * Existing dataLayer events remain queued, while
             * pointer/keyboard interaction below can still
             * trigger GTM immediately.
             */
            w.setTimeout(
                mlmrLoadGtmNow,
                10000
            );
        }

        if (d.readyState === "complete") {
            afterLoad();
        } else {
            w.addEventListener(
                "load",
                afterLoad,
                { once: true }
            );
        }

        /*
         * Do not delay tracking for a visitor who starts
         * interacting before the scheduled idle load.
         */
        w.addEventListener(
            "pointerdown",
            mlmrLoadGtmNow,
            {
                once: true,
                passive: true
            }
        );

        w.addEventListener(
            "keydown",
            mlmrLoadGtmNow,
            { once: true }
        );
    }

    mlmrScheduleGtm();

    function ready(fn) {
        if (d.readyState === "loading") {
            d.addEventListener(
                "DOMContentLoaded",
                fn
            );
        } else {
            fn();
        }
    }

    ready(function () {
        var banner =
            d.getElementById("mlmr-consent-banner");

        var preferences =
            d.getElementById("mlmr-consent-preferences");

        var analyticsCheckbox =
            d.getElementById("mlmr-consent-analytics");

        var marketingCheckbox =
            d.getElementById("mlmr-consent-marketing");

        var openButton =
            d.getElementById("mlmr-cookie-preferences");

        var manageButton =
            d.getElementById("mlmr-consent-manage");

        var acceptButton =
            d.getElementById("mlmr-consent-accept-all");

        var rejectButton =
            d.getElementById("mlmr-consent-reject-all");

        var saveButton =
            d.getElementById("mlmr-consent-save");

        if (
            !banner ||
            !preferences ||
            !analyticsCheckbox ||
            !marketingCheckbox
        ) {
            return;
        }

        function populatePreferences() {
            var consent = readConsent();

            analyticsCheckbox.checked =
                !!(consent && consent.analytics);

            marketingCheckbox.checked =
                !!(consent && consent.marketing);
        }

        function showBanner(showPreferences) {
            populatePreferences();

            banner.hidden = false;
            preferences.hidden = !showPreferences;
        }

        function hideBanner() {
            banner.hidden = true;
            preferences.hidden = true;
        }

        function applyConsent(analytics, marketing) {
            saveConsent(
                analytics,
                marketing
            );

            hideBanner();
        }

        if (!readConsent()) {
            showBanner(false);
        }

        if (openButton) {
            openButton.addEventListener(
                "click",
                function () {
                    showBanner(true);
                }
            );
        }

        if (manageButton) {
            manageButton.addEventListener(
                "click",
                function () {
                    preferences.hidden = false;
                    populatePreferences();
                }
            );
        }

        if (acceptButton) {
            acceptButton.addEventListener(
                "click",
                function () {
                    applyConsent(true, true);
                }
            );
        }

        if (rejectButton) {
            rejectButton.addEventListener(
                "click",
                function () {
                    applyConsent(false, false);
                }
            );
        }

        if (saveButton) {
            saveButton.addEventListener(
                "click",
                function () {
                    applyConsent(
                        analyticsCheckbox.checked,
                        marketingCheckbox.checked
                    );
                }
            );
        }
    });

    /*
     * MLMR LEAD TRACKING V3
     * Contact Form Ultimate forms 2 and 4 = Rigging Cost Enquiry.
     * Uses the confirmed CFU AJAX success response.
     */
    ready(function () {
        var KEY = "mlmr_rigging_estimate_pending";
        var MAX_AGE = 600000;
        var handledResponses = typeof WeakSet === "function" ? new WeakSet() : null;
        function firstResponse(xhr) {
            if (!handledResponses || !xhr || typeof xhr !== "object") { return true; }
            if (handledResponses.has(xhr)) { return false; }
            handledResponses.add(xhr);
            return true;
        }

        function isRiggingForm(id) {
            id = String(id || "");
            return id === "2" || id === "4";
        }

        function pushLead(id, context) {
            var c = analyticsAllowed() && validContext(context) ? context : null;
            w.dataLayer.push({
                event: "mlmr_generate_lead",
                lead_type: "rigging_estimate",
                form_id: String(id),
                manufacturer: c ? c.manufacturer : "unknown",
                model: c ? c.model : "unknown",
                enquiry_origin: c ? c.enquiry_origin : "unknown",
                origin_page_type: c ? c.origin_page_type : "unknown"
            });
            clearEstimateContext();
        }

        function clearPending() {
            try {
                w.sessionStorage.removeItem(KEY);
            } catch (e) {}
        }

        /*
         * Consume a recent one-use success record only on the exact
         * thank-you path returned by Contact Form Ultimate.
         */
        try {
            var pending = JSON.parse(
                w.sessionStorage.getItem(KEY) || "null"
            );

            if (pending && isRiggingForm(pending.form_id)) {
                var age = Date.now() - Number(pending.created_at || 0);
                var currentPath =
                    String(w.location.pathname || "").toLowerCase();
                var expectedPath =
                    String(pending.expected_path || "").toLowerCase();

                if (
                    age >= 0
                    && age <= MAX_AGE
                    && expectedPath
                    && currentPath === expectedPath
                ) {
                    clearPending();
                    pushLead(pending.form_id, pending.context);
                } else if (age < 0 || age > MAX_AGE) {
                    clearPending();
                }
            }
        } catch (e) {
            clearPending();
        }

        if (typeof w.jQuery !== "function") {
            return;
        }

        w.jQuery(d)
            .off("ajaxSuccess.mlmrTracking")
            .on(
                "ajaxSuccess.mlmrTracking",
                function (event, xhr, settings, data) {
                    if (
                        !settings
                        || !settings.url
                        || String(settings.url).indexOf(
                            "/module/ets_cfultimate/submit"
                        ) === -1
                    ) {
                        return;
                    }

                    var formId = null;

                    try {
                        if (
                            settings.data
                            && typeof settings.data.get === "function"
                        ) {
                            formId = settings.data.get("_wpcfu");
                        }
                    } catch (e) {}

                    if (!isRiggingForm(formId)) {
                        return;
                    }

                    var status =
                        data && data.status ? String(data.status) : "";

                    if (status === "mail_sent") {
                        if (!firstResponse(xhr)) { return; }
                        var context = currentEstimateContext();
                        clearPending();
                        pushLead(formId, context);
                        return;
                    }

                    if (
                        status !== "load_thank_page"
                        && status !== "mail_redirect"
                    ) {
                        return;
                    }

                    var expectedPath = "";

                    try {
                        var redirect = new w.URL(String(data.message || ""), w.location.origin);
                        if (redirect.origin === w.location.origin) { expectedPath = redirect.pathname; }
                    } catch (e) {}

                    if (!expectedPath || !firstResponse(xhr)) {
                        return;
                    }

                    var context = currentEstimateContext();
                    try {
                        w.sessionStorage.setItem(
                            KEY,
                            JSON.stringify({
                                form_id: String(formId),
                                expected_path: expectedPath,
                                context: context,
                                created_at: Date.now()
                            })
                        );
                    } catch (e) {
                        pushLead(formId, context);
                    }
                    clearEstimateContext();
                }
            );
    });

})(window, document, ' . $gtmIdJson . ');
</script>
<!-- /MLMR Tracking -->
';
    }

    public function hookDisplayAfterBodyOpeningTag($params)
    {
        $gtmId = strtoupper(trim((string) Configuration::get(self::CONFIG_GTM_ID)));

        if (!$this->isValidGtmId($gtmId)) {
            return '';
        }

        return '
<!-- Google Tag Manager (noscript) -->
<noscript>
    <iframe
        src="https://www.googletagmanager.com/ns.html?id=' .
        htmlspecialchars($gtmId, ENT_QUOTES, 'UTF-8') . '"
        height="0"
        width="0"
        style="display:none;visibility:hidden"
        title="Google Tag Manager"
    ></iframe>
</noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- MLMR Cookie Consent -->
<div
    id="mlmr-consent-banner"
    class="mlmr-consent"
    role="dialog"
    aria-modal="true"
    aria-labelledby="mlmr-consent-title"
    hidden
>
    <div class="mlmr-consent__inner">

        <div class="mlmr-consent__copy">
            <div
                id="mlmr-consent-title"
                class="mlmr-consent__title"
            >
                Cookie preferences
            </div>

            <p>
                We use necessary cookies to make our website work.
                With your permission, we also use analytics cookies
                to understand how the site is used and marketing
                cookies to measure advertising performance.
            </p>
        </div>

        <div class="mlmr-consent__actions">
            <button
                type="button"
                id="mlmr-consent-reject-all"
                class="mlmr-consent__button mlmr-consent__button--secondary"
            >
                Reject optional cookies
            </button>

            <button
                type="button"
                id="mlmr-consent-manage"
                class="mlmr-consent__button mlmr-consent__button--secondary"
            >
                Manage preferences
            </button>

            <button
                type="button"
                id="mlmr-consent-accept-all"
                class="btn btn-primary mlmr-consent__button"
            >
                Accept all
            </button>
        </div>

        <div
            id="mlmr-consent-preferences"
            class="mlmr-consent__preferences"
            hidden
        >
            <div class="mlmr-consent__preference">
                <div>
                    <strong>Necessary cookies</strong>
                    <span>
                        Required for the website, basket and checkout to work.
                    </span>
                </div>

                <span class="mlmr-consent__always">
                    Always active
                </span>
            </div>

            <label class="mlmr-consent__preference">
                <div>
                    <strong>Analytics cookies</strong>
                    <span>
                        Help us understand how visitors use the website.
                    </span>
                </div>

                <input
                    type="checkbox"
                    id="mlmr-consent-analytics"
                >
            </label>

            <label class="mlmr-consent__preference">
                <div>
                    <strong>Marketing cookies</strong>
                    <span>
                        Help us measure advertising and campaign performance.
                    </span>
                </div>

                <input
                    type="checkbox"
                    id="mlmr-consent-marketing"
                >
            </label>

            <div class="mlmr-consent__preferences-actions">
                <button
                    type="button"
                    id="mlmr-consent-save"
                    class="btn btn-primary mlmr-consent__button"
                >
                    Save preferences
                </button>
            </div>
        </div>

    </div>
</div>

<button
    type="button"
    id="mlmr-cookie-preferences"
    class="mlmr-cookie-preferences-trigger"
    aria-label="Open cookie preferences"
>
    Cookie preferences
</button>
<!-- /MLMR Cookie Consent -->
';
    }


    /**
     * SmartStore compatibility bridge for ps_googleanalytics.
     *
     * SmartStore passes the product into displayFooterProduct, while
     * ps_googleanalytics 5.0.2 expects to retrieve it from Smarty.
     */
    public function hookDisplayFooterProduct($params)
    {
        if (!empty($params['product'])) {
            $this->context->smarty->assign(
                'product',
                $params['product']
            );
        }

        return '';
    }

    /**
     * SmartStore cart compatibility bridge for ps_googleanalytics.
     *
     * ps_googleanalytics expects the standard presented cart to be available
     * in Smarty when displayBeforeBodyClosingTag runs.
     */
    public function hookDisplayBeforeBodyClosingTag($params)
    {
        $controller = isset($this->context->controller->php_self)
            ? (string) $this->context->controller->php_self
            : '';

        if (!in_array($controller, ['cart', 'order', 'orderopc', 'checkout'], true)) {
            return '';
        }

        if (
            empty($this->context->cart)
            || !(int) $this->context->cart->id
        ) {
            return '';
        }

        try {
            $presenter =
                new \PrestaShop\PrestaShop\Adapter\Presenter\Cart\CartPresenter();

            $presentedCart = $presenter->present(
                $this->context->cart
            );

            /*
             * Materialise PrestaShop's CartLazyArray before handing it
             * to ps_googleanalytics.
             */
            $cartArray = [];

            foreach ($presentedCart as $key => $value) {
                $cartArray[$key] = $value;
            }

            /*
             * Use ps_googleanalytics' own ProductWrapper so our item
             * formatting remains identical to the official module.
             */
            $gaModule = Module::getInstanceByName('ps_googleanalytics');

            $wrapperClass =
                '\PrestaShop\Module\Ps_Googleanalytics\Wrapper\ProductWrapper';

            $items = [];
            $itemValue = 0.0;

            $rawCartProducts = $this->context->cart->getProducts();

            if (
                $gaModule
                && class_exists($wrapperClass)
                && !empty($rawCartProducts)
            ) {
                $wrapper = new $wrapperClass($this->context);

                /*
                 * Raw Cart::getProducts() exposes PrestaShop's
                 * tax-exclusive reduced unit price in `price`.
                 * ProductWrapper accepts raw cart products and falls
                 * back to that field when price_amount is absent.
                 */
                $items = $wrapper->prepareItemListFromProductList(
                    $rawCartProducts,
                    true
                );

                /*
                 * Give ps_googleanalytics the same ex-VAT product
                 * source for view_cart.
                 */
                $cartArray['products'] = $rawCartProducts;

                foreach ($items as $item) {
                    $price = isset($item['price'])
                        ? (float) $item['price']
                        : 0.0;

                    $quantity = isset($item['quantity'])
                        ? (int) $item['quantity']
                        : 1;

                    $itemValue += $price * $quantity;
                }

                $itemValue = round($itemValue, 2);

                /*
                 * GA4 ecommerce value should represent the item value.
                 * Do not include shipping in view_cart/begin_checkout.
                 */
                if (isset($cartArray['totals']['total']['amount'])) {
                    $cartArray['totals']['total']['amount'] = $itemValue;
                }
            }

            $this->context->smarty->assign(
                'cart',
                $cartArray
            );

            /*
             * MLMR owns begin_checkout on checkout pages.
             *
             * ps_googleanalytics runs immediately after this hook and
             * otherwise generates its own begin_checkout whenever cart
             * products are present. Hide products from that downstream
             * checkout-only renderer while leaving its stored-event
             * flushing intact.
             */
            if (
                in_array($controller, ['order', 'orderopc', 'checkout'], true)
            ) {
                $officialGaCart = $cartArray;
                $officialGaCart['products'] = [];

                $this->context->smarty->assign(
                    'cart',
                    $officialGaCart
                );
            }

            /*
             * ps_googleanalytics 5.0.2 is not reliably producing
             * begin_checkout on this SmartStore checkout.
             *
             * Add a guarded fallback. It runs after normal DOMContentLoaded
             * handlers and only sends if begin_checkout is still absent.
             */
            $requestPath = isset($_SERVER['REQUEST_URI'])
                ? (string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)
                : '';

            $refererPath = isset($_SERVER['HTTP_REFERER'])
                ? (string) parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH)
                : '';

            $sameCheckoutRequest = (
                $requestPath !== ''
                && $refererPath !== ''
                && rtrim($requestPath, '/') === rtrim($refererPath, '/')
            );

            if (
                in_array($controller, ['order', 'orderopc', 'checkout'], true)
                && $gaModule
                && !empty($items)
            ) {
                $beginCheckoutJs = '';

                if (!$sameCheckoutRequest) {
                    $eventData = [
                        'currency' => $this->context->currency->iso_code,
                        'value' => $itemValue,
                        'items' => $items,
                    ];

                    $beginCheckoutJs = $gaModule->getTools()->renderEvent(
                        'begin_checkout',
                        $eventData
                    );
                }

                $paymentBaseData = [
                    'send_to' => (string) Configuration::get('GA_ACCOUNT_ID'),
                    'currency' => $this->context->currency->iso_code,
                    'value' => $itemValue,
                    'items' => $items,
                ];

                $paymentBaseJson = json_encode(
                    $paymentBaseData,
                    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
                );

                if ($paymentBaseJson === false) {
                    $paymentBaseJson = '{}';
                }

                return '
<script>
document.addEventListener("DOMContentLoaded", function () {

    /*
     * begin_checkout - once per cart/session.
     */
    window.setTimeout(function () {
        var storageKey = "mlmr_begin_checkout_cart_' . (int) $this->context->cart->id . '";

        var alreadySent = (window.dataLayer || []).some(function (entry) {
            try {
                var data = Array.from(entry);
                return data[0] === "event"
                    && data[1] === "begin_checkout";
            } catch (e) {
                return false;
            }
        });

        var alreadyStored = false;

        try {
            alreadyStored = window.sessionStorage.getItem(storageKey) === "1";
        } catch (e) {}

        if (alreadySent) {
            try {
                window.sessionStorage.setItem(storageKey, "1");
            } catch (e) {}

            return;
        }

        if (
            !alreadyStored
            && typeof window.gtag === "function"
            && ' . json_encode($beginCheckoutJs !== '') . '
        ) {
            ' . $beginCheckoutJs . '

            try {
                window.sessionStorage.setItem(storageKey, "1");
            } catch (e) {}
        }
    }, 0);

    /*
     * add_payment_info
     *
     * Track one event per payment method per cart/session.
     * Also initialise Stripe when Pay online is already selected.
     */
    if (!window.mlmrPaymentInfoListenerBound) {
        window.mlmrPaymentInfoListenerBound = true;

        var mlmrTrackPaymentInfo = function (target) {
            if (
                !target
                || !target.matches
                || !target.matches("input[name=payment-option]")
                || !target.checked
            ) {
                return;
            }

            var paymentType =
                target.getAttribute("data-module-name") || "";

            if (!paymentType) {
                return;
            }

            var paymentStorageKey =
                "mlmr_add_payment_info_cart_' . (int) $this->context->cart->id . '_"
                + paymentType;

            try {
                if (
                    window.sessionStorage.getItem(paymentStorageKey) === "1"
                ) {
                    return;
                }
            } catch (e) {}

            if (typeof window.gtag !== "function") {
                return;
            }

            var paymentData = ' . $paymentBaseJson . ';
            paymentData.payment_type = paymentType;

            window.gtag(
                "event",
                "add_payment_info",
                paymentData
            );

            try {
                window.sessionStorage.setItem(
                    paymentStorageKey,
                    "1"
                );
            } catch (e) {}
        };

        document.addEventListener("change", function (event) {
            mlmrTrackPaymentInfo(event.target);
        });

        var mlmrInitialPaymentHandled = false;

        var mlmrHandleInitialPayment = function () {
            if (mlmrInitialPaymentHandled) {
                return;
            }

            var selectedPayment =
                document.querySelector(
                    "input[name=payment-option]:checked"
                );

            if (!selectedPayment) {
                return;
            }

            mlmrInitialPaymentHandled = true;

            if (
                selectedPayment.getAttribute("data-module-name")
                === "stripe_official"
            ) {
                selectedPayment.dispatchEvent(
                    new Event("change", { bubbles: true })
                );
                return;
            }

            mlmrTrackPaymentInfo(selectedPayment);
        };

        if (document.readyState === "complete") {
            window.setTimeout(mlmrHandleInitialPayment, 0);
        } else {
            window.addEventListener(
                "load",
                function () {
                    window.setTimeout(mlmrHandleInitialPayment, 0);
                },
                { once: true }
            );
        }
    }
});
</script>
';
            }
        } catch (\Throwable $e) {
            return '';
        }

        return '';
    }

    /**
     * GA4 shipping-step compatibility handler.
     *
     * The official ps_googleanalytics carrier handler fires whenever the
     * delivery step is handled, which can create duplicate events and uses
     * the cart total including shipping as the ecommerce value.
     *
     * Only track the explicit delivery Continue action. Use the GA4 item
     * value and include the normal ps_googleanalytics item structure.
     */
    public function hookActionCarrierProcess($params)
    {
        static $handled = false;

        if (
            $handled
            || !Tools::getValue('confirmDeliveryOption')
        ) {
            return '';
        }

        $handled = true;

        $cart = isset($params['cart']) && $params['cart'] instanceof Cart
            ? $params['cart']
            : $this->context->cart;

        if (
            !$cart
            || !(int) $cart->id
            || !(int) $cart->id_carrier
        ) {
            return '';
        }

        try {
            $carrier = new Carrier(
                (int) $cart->id_carrier,
                (int) $this->context->language->id
            );

            $carrierName = trim((string) $carrier->name);

            if ($carrierName === '') {
                return '';
            }

            $gaModule = Module::getInstanceByName('ps_googleanalytics');

            $wrapperClass =
                '\PrestaShop\Module\Ps_Googleanalytics\Wrapper\ProductWrapper';

            if (
                !$gaModule
                || !class_exists($wrapperClass)
            ) {
                return '';
            }

            $rawCartProducts = $cart->getProducts();

            if (empty($rawCartProducts)) {
                return '';
            }

            $wrapper = new $wrapperClass($this->context);

            /*
             * Use raw cart products so GA4 item prices and value are
             * tax-exclusive and consistent with purchase.
             */
            $items = $wrapper->prepareItemListFromProductList(
                $rawCartProducts,
                true
            );

            if (empty($items)) {
                return '';
            }

            $itemValue = 0.0;

            foreach ($items as $item) {
                $price = isset($item['price'])
                    ? (float) $item['price']
                    : 0.0;

                $quantity = isset($item['quantity'])
                    ? (int) $item['quantity']
                    : 1;

                $itemValue += $price * $quantity;
            }

            $itemValue = round($itemValue, 2);

            $eventData = [
                'currency' => $this->context->currency->iso_code,
                'value' => $itemValue,
                'shipping_tier' => $carrierName,
                'items' => $items,
            ];

            $eventJs = $gaModule->getTools()->renderEvent(
                'add_shipping_info',
                $eventData
            );

            $gaModule->getDataHandler()->persistData($eventJs);
        } catch (\Throwable $e) {
            return '';
        }

        return '';
    }

    /**
     * GA4 purchase compatibility handler.
     *
     * Uses ps_googleanalytics' own repository, wrappers and purchase
     * renderer so its order-sent callback/deduplication remains intact.
     *
     * MLMR intentionally does not emit add_payment_info here because
     * payment selection is already tracked during checkout.
     */
    public function hookDisplayOrderConfirmation($params)
    {
        $order = isset($params['order'])
            ? $params['order']
            : null;

        if (
            !$order
            || !Validate::isLoadedObject($order)
            || $order->getCurrentState()
                == (int) Configuration::get('PS_OS_ERROR')
        ) {
            return '';
        }

        try {
            $gaModule = Module::getInstanceByName('ps_googleanalytics');

            $repositoryClass =
                '\PrestaShop\Module\Ps_Googleanalytics\Repository\GanalyticsRepository';

            $handlerClass =
                '\PrestaShop\Module\Ps_Googleanalytics\Handler\GanalyticsJsHandler';

            $productWrapperClass =
                '\PrestaShop\Module\Ps_Googleanalytics\Wrapper\ProductWrapper';

            $orderWrapperClass =
                '\PrestaShop\Module\Ps_Googleanalytics\Wrapper\OrderWrapper';

            if (
                !$gaModule
                || !class_exists($repositoryClass)
                || !class_exists($handlerClass)
                || !class_exists($productWrapperClass)
                || !class_exists($orderWrapperClass)
            ) {
                return '';
            }

            $repository = new $repositoryClass();
            $gaTagHandler = new $handlerClass(
                $gaModule,
                $this->context
            );

            $productWrapper = new $productWrapperClass(
                $this->context
            );

            $orderWrapper = new $orderWrapperClass(
                $this->context
            );

            /*
             * Preserve ps_googleanalytics' order repository and
             * purchase deduplication behaviour.
             */
            if (
                empty(
                    $repository->findGaOrderByOrderId(
                        (int) $order->id
                    )
                )
            ) {
                $repository->addOrder(
                    (int) $order->id,
                    (int) $order->id_shop
                );
            }

            if (
                $repository->hasOrderBeenAlreadySent(
                    (int) $order->id
                )
            ) {
                return '';
            }

            $orderData = $orderWrapper->wrapOrder($order);

            $orderProducts = [];

            $cart = new Cart((int) $order->id_cart);

            if (Validate::isLoadedObject($cart)) {
                $orderProducts =
                    $productWrapper->prepareItemListFromProductList(
                        $cart->getProducts(),
                        true
                    );
            }

            /*
             * GA4 purchase.value must equal the sum of item
             * price x quantity and must exclude shipping and tax.
             */
            $itemValue = 0.0;

            foreach ($orderProducts as $item) {
                $price = isset($item['price'])
                    ? (float) $item['price']
                    : 0.0;

                $quantity = isset($item['quantity'])
                    ? (int) $item['quantity']
                    : 1;

                $itemValue += $price * $quantity;
            }

            $orderData['value'] = round($itemValue, 2);

            $purchaseJs =
                $gaModule->getTools()->renderPurchaseEvent(
                    $orderProducts,
                    $orderData,
                    $this->context->link->getModuleLink(
                        'ps_googleanalytics',
                        'ajax',
                        [],
                        true
                    )
                );

            return $gaTagHandler->generate($purchaseJs);

        } catch (\Throwable $e) {
            return '';
        }
    }
    private function isValidGtmId($gtmId)
    {
        return (bool) preg_match(
            '/^GTM-[A-Z0-9]+$/',
            (string) $gtmId
        );
    }
}
