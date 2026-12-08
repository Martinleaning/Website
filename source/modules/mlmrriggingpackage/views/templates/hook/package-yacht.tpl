<div
    class="mlmr-rigging-package mlmr-rigging-package--five-lines mlmr-rigging-package--yacht"
    data-endpoint="{$mlmr_cart_endpoint|escape:'htmlall':'UTF-8'}"
    data-token="{$mlmr_cart_token|escape:'htmlall':'UTF-8'}"
    data-manufacturer="{$mlmr_manufacturer|escape:'htmlall':'UTF-8'}"
    data-model="{$mlmr_model|escape:'htmlall':'UTF-8'}"
    data-tax-multiplier="{$mlmr_tax_multiplier|escape:'htmlall':'UTF-8'}"
    data-tax-label="{$mlmr_tax_label|escape:'htmlall':'UTF-8'}"
>

{* Keep the full internal header on standalone package products. Yacht-specific
   pages already show this instruction in the introduction above the builder. *}
{if empty($mlmr_package_hide_internal_title)}
<div class="mlmr-rigging-package__header">
    <h3>
        {$mlmr_manufacturer|escape:'htmlall':'UTF-8'}
        {$mlmr_model|escape:'htmlall':'UTF-8'}
        Running Rigging Package
    </h3>

    <p>
        This is a starting specification for your yacht. Choose the rope
        performance for each halyard and sheet, then check the finished
        lengths, diameters, fittings and end finishes against your own
        yacht before ordering. The rope choices and prices update for
        each line as you make your selections.
    </p>
</div>
{/if}

{if $mlmr_source_ready}

{* MLMR_R61B_THREE_ROPE_TIERS: shared wording, selector logic unchanged. *}
<div class="mlmr-package-rope-guide" aria-label="Choose your rope performance">
    <div class="mlmr-package-rope-guide__intro">
        <strong>Three rope choices for your halyards and sheets</strong>
        <span>Choose the rope for each line using its Rope Performance dropdown: cruising polyester, performance cruising or low-stretch performance. Each line can have a different option, and its price updates automatically.</span>
    </div>
    <div class="mlmr-package-rope-guide__tiers" aria-label="Rope options">
        <span><b>Cruising</b> Marlow Blue Ocean Doublebraid (polyester)</span>
        <span><b>Performance Cruising</b> Marlow D2 Club (SK75 blend)</span>
        <span><b>Performance</b> Custom Dyneema SK78 (low stretch)</span>
    </div>
</div>

<div id="mlmr-package-yacht-headings" class="mlmr-package-grid mlmr-package-grid--head mlmr-package-grid--yacht">
    <div>Line</div>
    <div>Rope Performance</div>
    <div>Qty</div>
    <div>Diameter</div>
    <div>Length</div>
    <div>Colour</div>
    <div>Fitting</div>
    <div>End 1 Finish</div>
    <div>End 2 Finish</div>
    <div>Total</div>
</div>

{foreach from=$mlmr_package_lines item=line}

<div
    class="mlmr-package-line"
    data-line="{$line.key|escape:'htmlall':'UTF-8'}"
    data-source-product="{$line.source_product_id|intval}"
    data-rope-type="{$line.rope_type|escape:'htmlall':'UTF-8'}"
    data-default-rope="{$line.rope_type|escape:'htmlall':'UTF-8'}"
>

<div class="mlmr-package-grid mlmr-package-grid--yacht">

    <div class="mlmr-package-line__name">
        <strong>{$line.label|escape:'htmlall':'UTF-8'}</strong>

        {if $line.key == 'main' || $line.key == 'genoa' || $line.key == 'spinnaker'}
            <div class="mlmr-package-shackle-prompt" {if $line.rope_type == 'ocean_braid'}hidden{/if}>
                Need a shackle? <a href="https://martinleaning.co.uk/38-shackles" title="Yacht Shackles & Marine Rigging Hardware">View yacht shackles &rarr;</a>
            </div>
        {/if}
<label class="mlmr-package-include">
            <input
                type="checkbox"
                class="mlmr-include"
                checked
            >
            <span>Include in package</span>
        </label>
    </div>

    <div class="mlmr-package-field">
        <label>Rope performance</label>
        <select class="mlmr-package-control mlmr-rope-type" aria-label="Change rope performance for {$line.label|escape:'htmlall':'UTF-8'}">
            <option value="ocean_braid" {if $line.rope_type == 'ocean_braid'}selected{/if}>Marlow Blue Ocean Doublebraid</option>
            <option value="d2_club" {if $line.rope_type == 'd2_club'}selected{/if}>Marlow D2 Club</option>
            <option value="dyneema" {if $line.rope_type == 'dyneema'}selected{/if}>Custom Dyneema SK78</option>
        </select>
        <span class="mlmr-rope-default-note" aria-live="polite">Recommended</span>
</div>

    <div class="mlmr-package-field">
        <label>Qty</label>
        <input
            class="mlmr-package-control mlmr-qty"
            type="number"
            min="1"
            max="20"
            step="1"
            value="{$line.qty|intval}"
        >
    </div>

    <div class="mlmr-package-field">
        <label>Diameter</label>
        <select class="mlmr-package-control mlmr-diameter">
            {foreach from=$line.diameter_options item=option}
                <option
                    value="{$option.value}"
                    data-price="{$option.price}"
                    {if $option.value == $line.diameter_value}selected{/if}
                >
                    {$option.label|escape:'htmlall':'UTF-8'}
                </option>
            {/foreach}
        </select>
    </div>

    <div class="mlmr-package-field">
        <label>Length</label>
        <div class="mlmr-package-length">
            <input
                class="mlmr-package-control mlmr-length"
                type="number"
                min="0.1"
                max="500"
                step="0.1"
                value="{$line.length|escape:'htmlall':'UTF-8'}"
            >
            <span>m</span>
        </div>
    </div>

    <div class="mlmr-package-field">
        <label>Colour</label>

        <div class="mlmr-colour-wrap">
            <img
                class="mlmr-colour-swatch"
                {if $line.colour_preview}
                    src="/dynamicproduct/images/radio/{$line.colour_preview|escape:'htmlall':'UTF-8'}"
                {else}
                    src=""
                {/if}
                alt=""
            >

            <select class="mlmr-package-control mlmr-colour">
                {foreach from=$line.colour_options item=option}
                    <option
                        value="{$option.value}"
                        data-price="{$option.price}"
                        data-preview="{$option.preview|escape:'htmlall':'UTF-8'}"
                        {if $option.value == $line.colour_value}selected{/if}
                    >
                        {$option.label|escape:'htmlall':'UTF-8'}
                    </option>
                {/foreach}
            </select>
        </div>
    </div>

    <div class="mlmr-package-field">
        <label>Fitting</label>

        <select class="mlmr-package-control mlmr-fitting" {if !$line.fitting_options}hidden disabled{/if}>
            {foreach from=$line.fitting_options item=option}
                <option
                    value="{$option.id_option|intval}"
                    data-price="{$option.price|escape:'htmlall':'UTF-8'}"
                    data-fitting-value="{$option.value|escape:'htmlall':'UTF-8'}"
                    data-hidden-for="{$option.hidden_for_csv|escape:'htmlall':'UTF-8'}"
                    {if $option.id_option == $line.fitting_id}selected{/if}
                >
                    {$option.label|escape:'htmlall':'UTF-8'}
                    {if $option.price > 0}(+£{$option.price|string_format:"%.2f"}){/if}
                </option>
            {/foreach}
        </select>
        <div class="mlmr-package-static mlmr-fitting-static" {if $line.fitting_options}hidden{/if}>
            {if $line.fitting_options}None{else}N/A{/if}
        </div>
    </div>

    <div class="mlmr-package-field">
        <label>End 1 Finish</label>

        <select class="mlmr-package-control mlmr-left-end">
            {foreach from=$line.left_end_options item=option}
                <option
                    value="{$option.value}"
                    data-price="{$option.price}"
                    data-preview="{$option.preview|escape:'htmlall':'UTF-8'}"
                    {if $option.value == $line.left_end_value}selected{/if}
                >
                    {$option.label|escape:'htmlall':'UTF-8'}
                    {if $option.price > 0}
                        (+£{$option.price|string_format:"%.2f"})
                    {/if}
                </option>
            {/foreach}
        </select>
    </div>

    <div class="mlmr-package-field">
        <label>End 2 Finish</label>

        <select class="mlmr-package-control mlmr-right-end">
            {foreach from=$line.right_end_options item=option}
                <option
                    value="{$option.value}"
                    data-price="{$option.price}"
                    data-preview="{$option.preview|escape:'htmlall':'UTF-8'}"
                    {if $option.value == $line.right_end_value}selected{/if}
                >
                    {$option.label|escape:'htmlall':'UTF-8'}
                    {if $option.price > 0}
                        (+£{$option.price|string_format:"%.2f"})
                    {/if}
                </option>
            {/foreach}
        </select>
    </div>

    <div class="mlmr-package-line__total">
        <span>£0.00</span>
        <small>{$mlmr_tax_label|escape:'htmlall':'UTF-8'}</small>
    </div>

</div>

<div class="mlmr-package-build">
    <div class="mlmr-package-build__images">

        <img
            class="mlmr-package-build__image mlmr-build-left"
            alt=""
            hidden
        >

        <img
            class="mlmr-package-build__image mlmr-build-rope-colour"
            alt=""
            hidden
        >

        <img
            class="mlmr-package-build__image mlmr-build-right"
            alt=""
            hidden
        >

    </div>
</div>
</div>

{/foreach}

<div class="mlmr-package-footer">

    <div class="mlmr-package-subtotal">
        Package subtotal:
        <strong id="mlmr-package-subtotal">
            {$mlmr_default_price_display|escape:'htmlall':'UTF-8'} {$mlmr_tax_label|escape:'htmlall':'UTF-8'}
        </strong>
    </div>

    {if $mlmr_cart_enabled}
        {* MLMR_D2_CART_ALIGN_R1_6: decorative inline cart icon; accessible button name unchanged. *}
        <button
            type="button"
            class="btn btn-primary"
            id="mlmr-package-add-to-cart"
        >
            <svg class="mlmr-package-cart-icon" aria-hidden="true" focusable="false"
                 width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.75 3.5H5.3L7.55 14.6a2 2 0 0 0 1.95 1.6h8.7a2 2 0 0 0 1.95-1.58L21.4 8.2H6.25"
                      stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="9.7" cy="20.1" r="1.25" fill="currentColor"/>
                <circle cx="18.6" cy="20.1" r="1.25" fill="currentColor"/>
            </svg>
            <span>Add Running Rigging Package to Basket</span>
        </button>

        <div
            id="mlmr-package-cart-status"
            aria-live="polite"
        ></div>
    {/if}

    <p class="mlmr-package-check-note">
        Please check your specification before ordering.
        All measurements and fittings should be confirmed
        against the yacht.
    </p>

</div>

{* MLMR_RRP_STICKY_R1: native package checkout controls are moved into this
   R58-style bar ONLY after the original basket handler is attached. If JS
   fails, the working checkout controls remain in the normal page footer. *}
{if $mlmr_cart_enabled}
<div class="mlmr-r58-purchase-bar mlmr-package-purchase-bar"
     id="mlmr-package-purchase-bar" hidden aria-label="Running rigging package purchase">
    <div class="mlmr-r58-purchase-bar__inner mlmr-package-purchase-bar__inner">
        <div class="mlmr-package-purchase-bar__product">
            <strong class="mlmr-r590-bar-title">
                {$mlmr_manufacturer|escape:'htmlall':'UTF-8'}
                {$mlmr_model|escape:'htmlall':'UTF-8'} Running Rigging Package
            </strong>
            <div class="mlmr-package-purchase-bar__note" id="mlmr-package-sticky-note"></div>
        </div>
        <div class="mlmr-r58-purchase-bar__price mlmr-package-purchase-bar__price">
            <span>Package total · {$mlmr_tax_label|escape:'htmlall':'UTF-8'}</span>
            <strong id="mlmr-package-sticky-price">{$mlmr_default_price_display|escape:'htmlall':'UTF-8'}</strong>
        </div>
        <div class="mlmr-package-purchase-bar__action" id="mlmr-package-sticky-action"></div>
        <div class="mlmr-package-purchase-bar__status" id="mlmr-package-sticky-status"></div>
    </div>
</div>
{/if}

<script type="application/json" class="mlmr-rope-catalog">{$mlmr_rope_catalog_json nofilter}</script>
<script>
{literal}
(function () {

    document.body.classList.add('mlmr-package-product');

    var root =
        document.querySelector('.mlmr-rigging-package--yacht');

    if (!root) {
        return;
    }

    /* MLMR_D2_PACK_V1 — all three rope families share one source catalog. */
    var catalogNode = document.querySelector('.mlmr-rope-catalog');
    var ropeCatalog = {};
    try {
        ropeCatalog = JSON.parse(catalogNode ? catalogNode.textContent : '{}');
    } catch (error) {
        console.error('[MLMR D2] Invalid rope options catalog', error);
    }
    root.querySelectorAll('.mlmr-package-line').forEach(function (line) {
        line.mlmrRopeSelections = {};
        var select = line.querySelector('.mlmr-rope-type');
        Array.prototype.forEach.call(select.options, function (option) {
            var spec = ropeCatalog[option.value];
            if (!spec || !spec.available) {
                option.disabled = true;
                option.textContent += ' — unavailable';
            }
        });
    });

    function money(value) {
        return new Intl.NumberFormat('en-GB', {
            style: 'currency',
            currency: 'GBP'
        }).format(value);
    }

    function selectedPrice(control) {

        if (!control) {
            return 0;
        }

        if (
            control.tagName === 'SELECT'
            && control.options.length
        ) {
            return parseFloat(
                control.options[
                    control.selectedIndex
                ].getAttribute('data-price')
            ) || 0;
        }

        return 0;
    }

    function updateSwatch(line) {

        var colour =
            line.querySelector('.mlmr-colour');

        var swatch =
            line.querySelector('.mlmr-colour-swatch');

        if (!colour || !swatch) {
            return;
        }

        var option =
            colour.options[colour.selectedIndex];

        var preview =
            option.getAttribute('data-preview') || '';

        if (preview) {
            swatch.src =
                '/dynamicproduct/images/radio/' + preview;

            swatch.style.display = 'block';
        } else {
            swatch.style.display = 'none';
        }
    }

    function dropdownImageUrl(id) {
        return id
            ? '/dynamicproduct/images/dropdown/' +
                id + '-thumb.jpg'
            : '';
    }

    function radioPreviewUrl(filename) {
        return filename
            ? '/dynamicproduct/images/radio/' + filename
            : '';
    }

    function fittingSummaryImage(
        fittingValue,
        leftValue
    ) {
        fittingValue = parseInt(fittingValue, 10);
        leftValue = parseInt(leftValue, 10);

        var base = {
            1: 3625,
            2: 3626,
            3: 3627,
            4: 3624,
            5: 3628
        };

        var splice = {
            1: {3:3644, 4:3654, 5:3649},
            2: {3:3659, 4:3669, 5:3664},
            3: {3:3674, 4:3684, 5:3679},
            4: {3:3629, 4:3639, 5:3634},
            5: {3:3689, 4:3699, 5:3694}
        };

        var noFitting = {
            0: 3704,
            1: 3709,
            2: 3714,
            3: 3719,
            4: 3724,
            5: 3729,
            6: 3714
        };

        if (fittingValue === 0) {
            return noFitting[leftValue] || 0;
        }

        if (
            splice[fittingValue]
            && splice[fittingValue][leftValue]
        ) {
            return splice[fittingValue][leftValue];
        }

        return base[fittingValue] || 0;
    }

    function rightSummaryImage(value) {

        var map = {
            1: 3736,
            2: 3738,
            3: 3737,
            4: 3739
        };

        return map[parseInt(value, 10)] || 0;
    }

    function updatePreview(line) {

        var source =
            parseInt(
                line.getAttribute('data-source-product'),
                10
            ) || 0;

        var colour =
            line.querySelector('.mlmr-colour');

        var left =
            line.querySelector('.mlmr-left-end');

        var right =
            line.querySelector('.mlmr-right-end');

        var leftImage =
            line.querySelector('.mlmr-build-left');

        var ropeImage =
            line.querySelector('.mlmr-build-rope-colour');

        var rightImage =
            line.querySelector('.mlmr-build-right');

        var build =
            line.querySelector('.mlmr-package-build');

        if (
            !left
            || !right
            || !leftImage
            || !ropeImage
            || !rightImage
        ) {
            return;
        }

        var leftUrl = '';
        var ropeUrl = '';
        var rightUrl = '';

        /*
         * Product 1270 - Dyneema.
         *
         * MLMR_DYNEEMA_SINGLE_SUMMARY_V1
         *
         * Product 1270 uses one finished summary image for
         * the complete End 1 + End 2 + Colour combination.
         */
        if (source === 1270) {

            var colourValue =
                parseInt(colour.value, 10) || 0;

            var leftValue =
                parseInt(left.value, 10);

            var rightValue =
                parseInt(right.value, 10);

            /*
             * Summary option IDs from Product 1270.
             *
             * End 1 = 5 : Long (Cow Hitch) Eye
             * End 1 = 0 : None / Hot Knife Cut
             *
             * End 2:
             * 1 = None / Hot Knife Cut
             * 2 = Heat Shrink
             * 3 = Whipping
             * 4 = Whipping + Pulling Eye
             */
            var summaryMap = {

                '5:1': {
                    1:1878,
                    2:1879,
                    3:1880,
                    4:1881,
                    5:1882,
                    6:3455
                },

                '5:2': {
                    1:1883,
                    2:1884,
                    3:1885,
                    4:1886,
                    5:1887,
                    6:1891
                },

                '5:3': {
                    1:1888,
                    2:1889,
                    3:1890,
                    4:1892,
                    5:3457,
                    6:3456
                },

                '5:4': {
                    1:1893,
                    2:1894,
                    3:1895,
                    4:1896,
                    5:1897,
                    6:3458
                },

                '0:1': {
                    1:3779,
                    2:3780,
                    3:3781,
                    4:3782,
                    5:3783,
                    6:3784
                }
            };

            var combination =
                String(leftValue) +
                ':' +
                String(rightValue);

            var summaryId = 0;

            if (
                summaryMap[combination]
                && summaryMap[combination][colourValue]
            ) {
                summaryId =
                    summaryMap[combination][colourValue];
            }

            leftUrl =
                summaryId
                ? dropdownImageUrl(summaryId)
                : '';

            ropeUrl = '';
            rightUrl = '';

            if (build) {
                build.classList.add(
                    'mlmr-package-build--single'
                );
            }
        }

        /*
         * Product 1876 - Ocean Braid.
         */
        if (source === 1876) {

            if (build) {
                build.classList.remove(
                    'mlmr-package-build--single'
                );
            }

            var fitting =
                line.querySelector('.mlmr-fitting');

            var fittingValue = 0;

            if (fitting) {

                var fittingOption =
                    fitting.options[
                        fitting.selectedIndex
                    ];

                fittingValue =
                    fittingOption.getAttribute(
                        'data-fitting-value'
                    ) || 0;
            }

            leftUrl = dropdownImageUrl(
                fittingSummaryImage(
                    fittingValue,
                    left.value
                )
            );

            rightUrl = dropdownImageUrl(
                rightSummaryImage(right.value)
            );
        }

        /* MLMR_D2_PREVIEW_R1_1 — use only the live end-finish previews.
           The Product 2021 cover image is a collage showing multiple
           rope/termination options, not a continuous rope illustration.
           It must never appear between the two selected ends. */
        if (build) {
            build.classList.toggle('mlmr-package-build--d2-club', source === 2021);
        }
        if (source === 2021) {
            if (build) {
                build.classList.remove('mlmr-package-build--single');
            }
            var leftSelected = left.options[left.selectedIndex];
            var rightSelected = right.options[right.selectedIndex];
            ropeUrl = ''; // No product gallery/cover image in rope preview.
            leftUrl = leftSelected
                ? radioPreviewUrl(leftSelected.getAttribute('data-preview')) : '';
            rightUrl = rightSelected
                ? radioPreviewUrl(rightSelected.getAttribute('data-preview')) : '';
        }

        /* MLMR_D2_PREVIEW_R1_2 — image geometry only.  Product 1270's
         * End 1=0 / End 2=1 is the two hot-knife-cut combination.
         * Mark only that image for compact centred presentation; never
         * change the selected end options or source image URL. */
        if (build) {
            build.classList.toggle(
                'mlmr-package-build--hot-knife-both',
                source === 1270
                && String(left.value) === '0'
                && String(right.value) === '1'
            );
        }

        /*
         * MLMR_PACKAGE_SUMMARY_FALLBACK_V1
         *
         * Where Product 1270 has a genuine complete summary
         * image, show it. Where no genuine image exists,
         * describe the selected end combination instead.
         */
        var fallback = null;
        var fallbackText = '';

        if (build) {

            fallback =
                build.querySelector(
                    '.mlmr-package-build__fallback'
                );

            if (!fallback) {

                fallback =
                    document.createElement('div');

                fallback.className =
                    'mlmr-package-build__fallback';

                build.appendChild(fallback);
            }
        }

        if (
            source === 1270
            && !leftUrl
            && !ropeUrl
            && !rightUrl
        ) {

            var leftOption =
                left.options[left.selectedIndex];

            var rightOption =
                right.options[right.selectedIndex];

            var leftLabel =
                leftOption
                ? leftOption.textContent.trim()
                : '';

            var rightLabel =
                rightOption
                ? rightOption.textContent.trim()
                : '';

            /*
             * Remove any displayed option-price suffix from the
             * descriptive fallback text.
             */
            leftLabel =
                leftLabel.replace(
                    /\s*[\(\{]\s*\+?£[^)\}]*[\)\}]\s*$/,
                    ''
                ).trim();

            rightLabel =
                rightLabel.replace(
                    /\s*[\(\{]\s*\+?£[^)\}]*[\)\}]\s*$/,
                    ''
                ).trim();

            if (leftLabel || rightLabel) {

                fallbackText =
                    'No summary image available — ' +
                    leftLabel +
                    (
                        leftLabel && rightLabel
                        ? ' – '
                        : ''
                    ) +
                    rightLabel;
            }
        }

        /*
         * MLMR_SUMMARY_IMAGE_STATE_V2
         *
         * Never leave an empty src on a summary image.
         * This prevents the browser trying to render the
         * current page as an image.
         */
        if (leftUrl) {
            leftImage.src = leftUrl;
            leftImage.removeAttribute('hidden');
        } else {
            leftImage.removeAttribute('src');
            leftImage.setAttribute('hidden', 'hidden');
        }

        if (ropeUrl) {
            ropeImage.src = ropeUrl;
            ropeImage.removeAttribute('hidden');
        } else {
            ropeImage.removeAttribute('src');
            ropeImage.setAttribute('hidden', 'hidden');
        }

        if (rightUrl) {
            rightImage.src = rightUrl;
            rightImage.removeAttribute('hidden');
        } else {
            rightImage.removeAttribute('src');
            rightImage.setAttribute('hidden', 'hidden');
        }

        /*
         * MLMR_D2_PREVIEW_R1_3: the existing blue split/divider belongs
         * between two actual end preview images, for Ocean Braid AND D2
         * Club. Never draw it over a single-image or missing-end preview.
         */
        if (build) {
            var hasTwoEnds = !!leftUrl && !!rightUrl;
            build.classList.toggle(
                'mlmr-package-build--ocean',
                source === 1876 && hasTwoEnds
            );
            build.classList.toggle(
                'mlmr-package-build--d2-split',
                source === 2021 && hasTwoEnds
            );
        }

        if (fallback) {

            fallback.textContent =
                fallbackText;

            fallback.style.display =
                fallbackText
                ? 'flex'
                : 'none';
        }

        if (build) {
            build.style.display =
                (
                    leftUrl
                    || ropeUrl
                    || rightUrl
                    || fallbackText
                )
                ? 'block'
                : 'none';
        }
    }
    function updateFittings(line) {

        var diameter =
            line.querySelector('.mlmr-diameter');

        var fitting =
            line.querySelector('.mlmr-fitting');

        if (!diameter || !fitting) {
            return;
        }

        var diameterValue =
            String(diameter.value);

        var invalid = false;

        Array.prototype.forEach.call(
            fitting.options,
            function (option) {

                var hidden =
                    option.getAttribute(
                        'data-hidden-for'
                    ) || '';

                var unavailable =
                    hidden
                    && hidden.split(',')
                        .indexOf(diameterValue) !== -1;

                option.disabled = unavailable;
                option.hidden = unavailable;

                if (
                    option.selected
                    && unavailable
                ) {
                    invalid = true;
                }
            }
        );

        if (invalid) {
            for (
                var i = 0;
                i < fitting.options.length;
                i++
            ) {
                if (!fitting.options[i].disabled) {
                    fitting.selectedIndex = i;
                    break;
                }
            }
        }
    }

    /*
     * MLMR_PACKAGE_INCLUDE_V1
     */
    function lineIncluded(line) {

        var include =
            line.querySelector('.mlmr-include');

        return !include || include.checked;
    }


    function syncIncludedState(line) {

        var included =
            lineIncluded(line);

        line.classList.toggle(
            'mlmr-package-line--excluded',
            !included
        );

        line.setAttribute(
            'aria-disabled',
            included ? 'false' : 'true'
        );

        line.querySelectorAll(
            '.mlmr-package-control'
        ).forEach(function (control) {
            control.disabled = !included || (
                control.classList.contains('mlmr-fitting')
                && control.hidden
            );
        });

        return included;
    }


    function updateLine(line) {

        var included =
            syncIncludedState(line);

        updateFittings(line);
        updateSwatch(line);
        updatePreview(line);

        if (!included) {

            line.dataset.total = 0;

            line.querySelector(
                '.mlmr-package-line__total span'
            ).textContent =
                money(0);

            return;
        }

        var qty =
            parseInt(
                line.querySelector('.mlmr-qty').value,
                10
            ) || 1;

        var length =
            parseFloat(
                line.querySelector('.mlmr-length').value
            ) || 0;

        var diameter =
            line.querySelector('.mlmr-diameter');

        var colour =
            line.querySelector('.mlmr-colour');

        var fitting =
            line.querySelector('.mlmr-fitting');

        var left =
            line.querySelector('.mlmr-left-end');

        var right =
            line.querySelector('.mlmr-right-end');

        var unitTotal = 0;

        if (length > 0) {
            unitTotal =
                selectedPrice(diameter) * length
                + selectedPrice(colour)
                + selectedPrice(fitting)
                + selectedPrice(left)
                + selectedPrice(right);
        }

        var total = unitTotal * qty;

        line.dataset.total = total;

        line.querySelector(
            '.mlmr-package-line__total span'
        ).textContent =
            money(total * (parseFloat(root.dataset.taxMultiplier) || 1));
    }

    function updateAll() {

        var total = 0;

        root.querySelectorAll(
            '.mlmr-package-line'
        ).forEach(function (line) {

            /* MLMR_D2_ROPE_UPGRADE_R1_5 — the note follows the currently
               selected rope, not an out-of-date original selection. */
            var ropeSelect = line.querySelector('.mlmr-rope-type');
            var ropeNote = line.querySelector('.mlmr-rope-default-note');
            if (ropeSelect && ropeNote) {
                var onDefault = ropeSelect.value === line.getAttribute('data-default-rope');
                var performanceTiers = {
                    ocean_braid: 'Cruising',
                    d2_club: 'Performance cruising',
                    dyneema: 'Performance'
                };
                ropeNote.textContent = (performanceTiers[ropeSelect.value] || 'Rope')
                    + (onDefault ? ' · Recommended' : ' · Your selection');
                ropeNote.classList.toggle('mlmr-rope-default-note--custom', !onDefault);
            }

            updateLine(line);

            total +=
                parseFloat(line.dataset.total) || 0;
        });

        var displayedTotal = money(total * (parseFloat(root.dataset.taxMultiplier) || 1));
        document.getElementById('mlmr-package-subtotal').textContent =
            displayedTotal + ' ' + (root.dataset.taxLabel || 'Inc VAT');
        var stickyTotal = document.getElementById('mlmr-package-sticky-price');
        if (stickyTotal) { stickyTotal.textContent = displayedTotal; }
    }

    /*
     * MLMR_OCEAN_DEFAULTS_V4
     *
     * Keep Product 1876 "None" fitting (value 0)
     * available at every rope diameter without modifying
     * the proven pricing/preview functions.
     */
    var mlmrOriginalUpdateFittings =
        updateFittings;

    updateFittings = function (line) {

        var fitting =
            line.querySelector(
                '.mlmr-fitting'
            );

        if (fitting) {

            Array.prototype.forEach.call(
                fitting.options,
                function (option) {

                    var fittingValue =
                        parseInt(
                            option.getAttribute(
                                'data-fitting-value'
                            ),
                            10
                        );

                    if (
                        !isNaN(fittingValue)
                        && fittingValue === 0
                    ) {
                        /*
                         * None has no diameter restriction.
                         */
                        option.setAttribute(
                            'data-hidden-for',
                            ''
                        );

                        option.disabled = false;
                        option.hidden = false;
                    }
                }
            );
        }

        mlmrOriginalUpdateFittings(
            line
        );
    };


    /*
     * MLMR_OCEAN_INITIAL_SOFT_EYE_V1
     *
     * On initial page load, if an Ocean Braid line already
     * has a real fitting selected, default End 1 to the
     * Product 1876 Soft Eye Splice (value 3).
     *
     * This runs once only. Later manual End 1 selections
     * remain under the customer's control.
     */
    setTimeout(
        function () {

            var changed = false;

            root.querySelectorAll(
                '.mlmr-package-line'
            ).forEach(
                function (line) {

                    var source =
                        parseInt(
                            line.getAttribute(
                                'data-source-product'
                            ),
                            10
                        ) || 0;

                    if (source !== 1876) {
                        return;
                    }

                    var fitting =
                        line.querySelector(
                            '.mlmr-fitting'
                        );

                    var left =
                        line.querySelector(
                            '.mlmr-left-end'
                        );

                    if (
                        !fitting
                        || !left
                        || fitting.selectedIndex < 0
                    ) {
                        return;
                    }

                    var selected =
                        fitting.options[
                            fitting.selectedIndex
                        ];

                    if (!selected) {
                        return;
                    }

                    var fittingValue =
                        parseInt(
                            selected.getAttribute(
                                'data-fitting-value'
                            ),
                            10
                        );

                    /*
                     * None = 0.
                     * Only a real hardware fitting needs
                     * the Soft Eye default.
                     */
                    if (
                        isNaN(fittingValue)
                        || fittingValue === 0
                    ) {
                        return;
                    }

                    var softEyeExists = false;

                    Array.prototype.forEach.call(
                        left.options,
                        function (option) {

                            if (
                                String(option.value) === '3'
                            ) {
                                softEyeExists = true;
                            }
                        }
                    );

                    if (
                        softEyeExists
                        && String(left.value) !== '3'
                    ) {
                        left.value = '3';
                        changed = true;
                    }
                }
            );

            if (changed) {
                updateAll();
            }
        },
        0
    );


    /*
     * If the customer chooses a real Ocean Braid fitting,
     * default End 1 to Soft Eye Splice.
     *
     * Product 1876:
     * Soft Eye Splice = End 1 value 3.
     *
     * This happens only when the fitting itself changes,
     * so a later manual End 1 choice is not overwritten.
     */
    root.addEventListener(
        'change',
        function (event) {

            var target =
                event.target;

            if (
                !target
                || !target.classList
                || !target.classList.contains(
                    'mlmr-fitting'
                )
            ) {
                return;
            }

            var line =
                target.closest(
                    '.mlmr-package-line'
                );

            if (!line) {
                return;
            }

            var source =
                parseInt(
                    line.getAttribute(
                        'data-source-product'
                    ),
                    10
                ) || 0;

            if (source !== 1876) {
                return;
            }

            var selected =
                target.options[
                    target.selectedIndex
                ];

            if (!selected) {
                return;
            }

            var fittingValue =
                parseInt(
                    selected.getAttribute(
                        'data-fitting-value'
                    ),
                    10
                );

            /*
             * None selected - do not alter End 1.
             */
            if (
                isNaN(fittingValue)
                || fittingValue === 0
            ) {
                return;
            }

            var left =
                line.querySelector(
                    '.mlmr-left-end'
                );

            if (!left) {
                return;
            }

            for (
                var i = 0;
                i < left.options.length;
                i++
            ) {
                if (
                    String(
                        left.options[i].value
                    ) === '3'
                ) {
                    left.selectedIndex = i;
                    break;
                }
            }
        }
    );


    /* All source option IDs/prices are product-specific. Rebuild the field
       controls, never reuse identifiers or price attributes from the old rope. */
    function currentOption(select) {
        return select && select.selectedIndex >= 0
            ? select.options[select.selectedIndex] : null;
    }

    function readChoice(line) {
        var keys = ['diameter', 'colour', 'left-end', 'right-end', 'fitting'];
        var data = {};
        keys.forEach(function (name) {
            var el = line.querySelector('.mlmr-' + name);
            var opt = currentOption(el);
            data[name] = {
                value: el ? String(el.value) : '',
                label: opt ? opt.textContent.replace(/\s*\(\+£[^)]*\)/, '').trim() : '',
                diameter: opt ? parseFloat(opt.textContent) || 0 : 0
            };
        });
        return data;
    }

    function chooseOption(select, options, wanted, mode, defaultValue) {
        var chosen = null;
        if (wanted && wanted.value !== undefined) {
            chosen = options.filter(function (o) {
                return String(mode === 'fitting' ? o.id_option : o.value) === String(wanted.value);
            })[0];
        }
        if (!chosen && wanted && wanted.label) {
            chosen = options.filter(function (o) {
                return String(o.label).trim().toLowerCase() === wanted.label.toLowerCase();
            })[0];
        }
        if (!chosen && wanted && mode === 'diameter' && wanted.diameter > 0) {
            var sorted = options.slice().sort(function (a, b) {
                return Math.abs(a.diameter - wanted.diameter)
                    - Math.abs(b.diameter - wanted.diameter);
            });
            chosen = sorted[0];
        }
        if (!chosen && defaultValue !== undefined) {
            chosen = options.filter(function (o) {
                return String(mode === 'fitting' ? o.id_option : o.value)
                    === String(defaultValue);
            })[0];
        }
        if (!chosen && mode === 'fitting') {
            chosen = options.filter(function (o) { return Number(o.value) === 0; })[0];
        }
        if (!chosen) {
            chosen = options.filter(function (o) { return o.is_default == 1; })[0]
                || options[0] || null;
        }
        return chosen ? String(mode === 'fitting' ? chosen.id_option : chosen.value) : '';
    }

    function renderOptions(select, options, selectedValue, mode) {
        if (!select) { return; }
        select.textContent = '';
        options.forEach(function (item) {
            var opt = document.createElement('option');
            opt.value = String(mode === 'fitting' ? item.id_option : item.value);
            opt.textContent = String(item.label || '');
            if (Number(item.price) > 0 && mode !== 'diameter') {
                opt.textContent += ' (+£' + Number(item.price).toFixed(2) + ')';
            }
            opt.setAttribute('data-price', String(item.price || 0));
            opt.setAttribute('data-preview', String(item.preview || ''));
            if (mode === 'fitting') {
                opt.setAttribute('data-fitting-value', String(item.value || 0));
                opt.setAttribute('data-hidden-for', String(item.hidden_for_csv || ''));
            }
            select.appendChild(opt);
        });
        select.value = selectedValue;
        if (select.selectedIndex < 0 && select.options.length) {
            select.selectedIndex = 0;
        }
    }

    function changeRope(line, target) {
        var previous = line.getAttribute('data-rope-type');
        var next = target.value;
        if (!ropeCatalog[next] || !ropeCatalog[next].available) {
            target.value = previous;
            return;
        }
        if (next === previous) { return; }
        var oldSelections = readChoice(line);
        line.mlmrRopeSelections[previous] = oldSelections;
        var saved = line.mlmrRopeSelections[next] || {};
        var chosen = ropeCatalog[next];
        var defaults = (chosen.defaults || {})[line.getAttribute('data-line')] || {};
        var oldDiameter = oldSelections.diameter;
        var oldColour = oldSelections.colour;
        var previousLeft = oldSelections['left-end'];
        var previousRight = oldSelections['right-end'];
        var desired = [
            ['diameter', chosen.diameters || [], saved.diameter || { label: oldDiameter.label, diameter: oldDiameter.diameter }, 'diameter', null],
            ['colour', chosen.colours || [], saved.colour || { label: oldColour.label }, 'colour', null],
            ['left-end', chosen.left_ends || [], saved['left-end'] || {}, 'left', defaults.left_end],
            ['right-end', chosen.right_ends || [], saved['right-end'] || {}, 'right', defaults.right_end],
            ['fitting', chosen.fittings || [], saved.fitting || {}, 'fitting', 0]
        ];
        desired.forEach(function (row) {
            var el = line.querySelector('.mlmr-' + row[0]);
            var defaultVal = row[4];
            var val = chooseOption(el, row[1], row[2], row[3], defaultVal);
            renderOptions(el, row[1], val, row[3]);
        });
        var fittingSelect = line.querySelector('.mlmr-fitting');
        var fittingStatic = line.querySelector('.mlmr-fitting-static');
        if (fittingSelect) {
            fittingSelect.hidden = !chosen.supports_fitting;
            fittingSelect.disabled = !chosen.supports_fitting;
        }
        if (fittingStatic) {
            fittingStatic.hidden = !!chosen.supports_fitting;
            fittingStatic.textContent = chosen.supports_fitting ? 'None' : 'N/A';
        }
        var prompt = line.querySelector('.mlmr-package-shackle-prompt');
        if (prompt) {
            prompt.hidden = next === 'ocean_braid';
        }
        line.setAttribute('data-rope-type', next);
        line.setAttribute('data-source-product', String(chosen.product_id));
        var swatch = line.querySelector('.mlmr-colour-swatch');
        if (swatch) { swatch.removeAttribute('src'); }
        updateAll();
    }

    root.addEventListener('change', function (event) {
        if (event.target && event.target.classList.contains('mlmr-rope-type')) {
            var line = event.target.closest('.mlmr-package-line');
            if (line) { changeRope(line, event.target); }
        }
    });

    root.addEventListener('change', updateAll);
    root.addEventListener('input', updateAll);

    updateAll();

    var button =
        document.getElementById(
            'mlmr-package-add-to-cart'
        );

    if (button) {

        button.addEventListener(
            'click',
            function () {

                var status =
                    document.getElementById(
                        'mlmr-package-cart-status'
                    );

                var data = new FormData();

                data.append('ajax', '1');

                data.append(
                    'token',
                    root.getAttribute('data-token')
                );

                data.append(
                    'manufacturer',
                    root.getAttribute('data-manufacturer')
                );

                data.append(
                    'model',
                    root.getAttribute('data-model')
                );

                var invalid = false;
                var includedCount = 0;

                root.querySelectorAll(
                    '.mlmr-package-line'
                ).forEach(function (line) {

                    var key =
                        line.getAttribute('data-line');

                    var include =
                        line.querySelector('.mlmr-include');

                    var isIncluded =
                        !include || include.checked;

                    data.append(
                        key + '_include',
                        isIncluded ? '1' : '0'
                    );

                    if (!isIncluded) {
                        return;
                    }

                    includedCount += 1;

                    var qty =
                        line.querySelector('.mlmr-qty');

                    var diameter =
                        line.querySelector('.mlmr-diameter');

                    var length =
                        line.querySelector('.mlmr-length');

                    var colour =
                        line.querySelector('.mlmr-colour');

                    var fitting =
                        line.querySelector('.mlmr-fitting');

                    var left =
                        line.querySelector('.mlmr-left-end');

                    var right =
                        line.querySelector('.mlmr-right-end');

                    if (
                        !length
                        || parseFloat(length.value) <= 0
                    ) {
                        invalid = true;
                    }

                    data.append(
                        key + '_qty',
                        qty ? qty.value : '1'
                    );

                    data.append(key + '_rope_type',
                        line.getAttribute('data-rope-type') || '');

                    data.append(
                        key + '_diameter',
                        diameter.value
                    );

                    data.append(
                        key + '_length',
                        length.value
                    );

                    data.append(
                        key + '_colour',
                        colour.value
                    );

                    data.append(
                        key + '_fitting',
                        fitting ? fitting.value : '0'
                    );

                    data.append(
                        key + '_left_end',
                        left.value
                    );

                    data.append(
                        key + '_right_end',
                        right.value
                    );
                });

                if (includedCount < 1) {
                    status.textContent =
                        'Please include at least one running rigging line.';
                    return;
                }

                if (invalid) {
                    status.textContent =
                        'Please check all rope lengths.';
                    return;
                }

                button.disabled = true;

                status.textContent =
                    'Adding package to basket...';

                fetch(
                    root.getAttribute('data-endpoint'),
                    {
                        method: 'POST',
                        body: data
                    }
                )
                .then(function (response) {
                    return response.json();
                })
                .then(function (result) {

                    if (!result.success) {
                        throw new Error(
                            result.message
                            || 'Package could not be added.'
                        );
                    }

                    status.textContent =
                        'Package added to basket.';

                    if (result.cart_url) {
                        window.location.href =
                            result.cart_url;
                    }
                })
                .catch(function (error) {

                    status.textContent =
                        error.message
                        || 'Package could not be added.';
                })
                .finally(function () {
                    button.disabled = false;
                });
            }
        );
    }


    /* MLMR_RRP_STICKY_R1: use the ONE existing, proven basket button and
       handler. No duplicate button or AJAX checkout is created. The entire
       native footer is preserved as a no-JavaScript fallback. */
    (function activatePackagePurchaseBar() {
        var bar = root.querySelector('#mlmr-package-purchase-bar');
        var action = root.querySelector('#mlmr-package-sticky-action');
        var noteTarget = root.querySelector('#mlmr-package-sticky-note');
        var statusTarget = root.querySelector('#mlmr-package-sticky-status');
        var inner = bar && bar.querySelector('.mlmr-package-purchase-bar__inner');
        var footer = root.querySelector('.mlmr-package-footer');
        var note = footer && footer.querySelector('.mlmr-package-check-note');
        var status = footer && footer.querySelector('#mlmr-package-cart-status');
        if (!button || !bar || !action || !noteTarget || !statusTarget ||
            !footer || !note || !status) { return; }

        action.appendChild(button);
        var buttonText = button.querySelector('span');
        if (buttonText) { buttonText.textContent = 'Add Package to Basket'; }
        noteTarget.appendChild(note);
        statusTarget.appendChild(status);
        document.body.appendChild(bar);
        bar.hidden = false;
        document.body.classList.add('mlmr-package-sticky-active');

        /* R1.1: align the purchase contents with THIS package's actual
           content box, not the full browser width. The shared fixed R58
           surface remains full-width, as it is on Dynamic Products. */
        function alignWithPackage() {
            if (!inner) { return; }
            var rect = root.getBoundingClientRect();
            var barRect = bar.getBoundingClientRect();
            var style = window.getComputedStyle(bar);
            var paddingLeft = parseFloat(style.paddingLeft) || 0;
            var paddingRight = parseFloat(style.paddingRight) || 0;
            var availableLeft = barRect.left + paddingLeft;
            var availableRight = barRect.right - paddingRight;
            var targetWidth = Math.min(1280, Math.max(0, rect.width));
            var idealLeft = rect.left + (Math.max(0, rect.width - targetWidth) / 2);
            var targetLeft = Math.max(availableLeft, Math.min(idealLeft, availableRight - 200));
            targetWidth = Math.max(0, Math.min(targetWidth, availableRight - targetLeft));
            inner.style.maxWidth = 'none';
            inner.style.width = Math.floor(targetWidth) + 'px';
            inner.style.marginLeft = Math.round(targetLeft - availableLeft) + 'px';
            inner.style.marginRight = '0';
            bar.classList.toggle('mlmr-package-purchase-bar--compact', targetWidth < 650);
        }
        function reserveBarSpace() {
            alignWithPackage();
            document.documentElement.style.setProperty(
                '--mlmr-package-bar-height',
                Math.ceil(bar.getBoundingClientRect().height) + 'px'
            );
        }
        reserveBarSpace();
        window.addEventListener('resize', reserveBarSpace, { passive: true });
        window.addEventListener('orientationchange', reserveBarSpace, { passive: true });
        if ('ResizeObserver' in window) {
            new ResizeObserver(reserveBarSpace).observe(bar);
            new ResizeObserver(alignWithPackage).observe(root);
        }
        // Initial price has been computed by updateAll() above.
    })();

    /* MLMR_RRP_STICKY_R1_1: keep per-yacht customisations across basket ->
       browser Back, including when a fresh page load replaces the bfcache.
       sessionStorage is tab-scoped, never posted to the server; pricing still
       uses the existing catalog and updateAll() on every restoration. */
    (function preservePackageSelections() {
        var key = 'mlmr-rrp-selections-v1:' + window.location.pathname
            + ':' + root.getAttribute('data-manufacturer')
            + ':' + root.getAttribute('data-model');
        var storage;
        try { storage = window.sessionStorage; } catch (_error) { return; }
        var restoring = false;
        var inputTimer = null;
        var fields = ['diameter', 'colour', 'fitting', 'left-end', 'right-end'];

        function snapshot() {
            return {
                version: 1,
                savedAt: Date.now(),
                lines: Array.prototype.map.call(
                    root.querySelectorAll('.mlmr-package-line'), function (line) {
                        var values = {};
                        fields.forEach(function (field) {
                            var control = line.querySelector('.mlmr-' + field);
                            values[field] = control ? String(control.value) : '';
                        });
                        var include = line.querySelector('.mlmr-include');
                        var ropeType = line.querySelector('.mlmr-rope-type');
                        var qty = line.querySelector('.mlmr-qty');
                        var length = line.querySelector('.mlmr-length');
                        return {
                            key: line.getAttribute('data-line'),
                            ropeType: ropeType ? ropeType.value : '',
                            include: !include || include.checked,
                            qty: qty ? qty.value : '',
                            length: length ? length.value : '',
                            values: values,
                            ropeSelections: line.mlmrRopeSelections || {}
                        };
                    }
                )
            };
        }
        function save() {
            if (restoring) { return; }
            try { storage.setItem(key, JSON.stringify(snapshot())); }
            catch (_error) { /* Storage blocked/full: native checkout unaffected. */ }
        }
        function selectedIfAvailable(element, value) {
            if (!element || value === undefined || value === null) { return; }
            var str = String(value);
            for (var i = 0; i < element.options.length; i++) {
                if (element.options[i].value === str && !element.options[i].disabled) {
                    element.value = str;
                    return;
                }
            }
        }
        function restore() {
            var state;
            try { state = JSON.parse(storage.getItem(key) || 'null'); }
            catch (_error) { return; }
            if (!state || state.version !== 1 || !Array.isArray(state.lines)
                || typeof state.savedAt !== 'number'
                || Date.now() - state.savedAt > 86400000
                || state.savedAt - Date.now() > 60000) { return; }
            restoring = true;
            try {
                state.lines.forEach(function (saved) {
                    if (!saved || typeof saved.key !== 'string') { return; }
                    var line = Array.prototype.find.call(
                        root.querySelectorAll('.mlmr-package-line'),
                        function (candidate) {
                            return candidate.getAttribute('data-line') === saved.key;
                        }
                    );
                    if (!line) { return; }
                    var type = line.querySelector('.mlmr-rope-type');
                    if (type && ropeCatalog[saved.ropeType] && ropeCatalog[saved.ropeType].available) {
                        type.value = saved.ropeType;
                        if (line.getAttribute('data-rope-type') !== saved.ropeType) {
                            changeRope(line, type);
                        }
                    }
                    /* changeRope rebuilds source-specific option IDs and prices.
                       Never reuse stale IDs against a different rope family. */
                    fields.forEach(function (field) {
                        if (!saved.values || !Object.prototype.hasOwnProperty.call(saved.values, field)) { return; }
                        selectedIfAvailable(line.querySelector('.mlmr-' + field), saved.values[field]);
                    });
                    var qty = line.querySelector('.mlmr-qty');
                    var length = line.querySelector('.mlmr-length');
                    var include = line.querySelector('.mlmr-include');
                    if (qty && Number(saved.qty) >= 1 && Number(saved.qty) <= 20) { qty.value = saved.qty; }
                    if (length && Number(saved.length) >= 0.1 && Number(saved.length) <= 500) { length.value = saved.length; }
                    if (include && typeof saved.include === 'boolean') { include.checked = saved.include; }
                    if (saved.ropeSelections && typeof saved.ropeSelections === 'object'
                        && !Array.isArray(saved.ropeSelections)) {
                        line.mlmrRopeSelections = saved.ropeSelections;
                    }
                });
                updateAll();
            } finally { restoring = false; }
        }
        root.addEventListener('change', function () { window.setTimeout(save, 0); });
        root.addEventListener('input', function () {
            window.clearTimeout(inputTimer);
            inputTimer = window.setTimeout(save, 120);
        });
        window.addEventListener('pagehide', save);
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) { restore(); }
        });
        /* Run after the pre-existing Ocean Braid initial Soft Eye default. */
        window.setTimeout(restore, 0);
    })();

    /*
     * Match the full-width MLMR custom-product layout.
     */
    var node = root;

    while (node && node !== document.body) {

        var parent = node.parentElement;

        if (parent) {

            var columns =
                Array.prototype.filter.call(
                    parent.children,
                    function (child) {
                        return /(^|\s)col-(xs|sm|md|lg|xl|xxl)-\d+(\s|$)|(^|\s)col-\d+(\s|$)/
                            .test(
                                child.className || ''
                            );
                    }
                );

            if (
                columns.length >= 2
                && columns.indexOf(node) !== -1
            ) {
                break;
            }

            if (
                columns.length >= 2
                && columns.indexOf(
                    node.parentElement
                ) !== -1
            ) {
                node = node.parentElement;
                break;
            }
        }

        node = parent;
    }

    if (
        node
        && node.parentElement
        && node !== document.body
    ) {
        Array.prototype.forEach.call(
            node.parentElement.children,
            function (column) {

                if (column === node) {
                    column.classList.add(
                        'mlmr-package-full-column'
                    );
                } else {
                    column.classList.add(
                        'mlmr-package-hidden-column'
                    );
                }
            }
        );
    }

    /* RRP_COLUMNS_R1_4: keep the original cookie-preferences button accessible,
       but move it from its floating body position into the site footer so it
       never competes with the package purchase bar on mobile. Never clone it:
       existing consent click handlers and keyboard support must survive. */
    function movePackageCookiePreferencesToFooter() {
        var button = document.querySelector('.mlmr-cookie-preferences-trigger');
        var footer = document.querySelector('#footer, footer[role="contentinfo"], body > footer');
        if (!button || !footer) { return; }
        if (footer.contains(button) || button.closest('.mlmr-consent')) { return; }
        footer.appendChild(button);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', movePackageCookiePreferencesToFooter, { once: true });
    } else {
        movePackageCookiePreferencesToFooter();
    }

})();
{/literal}
</script>

{else}

<div class="alert alert-warning">
    Running rigging package data could not be loaded.
</div>

{/if}

</div>
