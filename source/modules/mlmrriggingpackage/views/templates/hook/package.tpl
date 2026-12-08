<div
    class="mlmr-rigging-package mlmr-rigging-package--five-lines"
    data-endpoint="{$mlmr_cart_endpoint|escape:'htmlall':'UTF-8'}"
    data-token="{$mlmr_cart_token|escape:'htmlall':'UTF-8'}"
    data-tax-multiplier="{$mlmr_tax_multiplier|escape:'htmlall':'UTF-8'}"
    data-tax-label="{$mlmr_tax_label|escape:'htmlall':'UTF-8'}"
>

    <div class="mlmr-rigging-package__header">
        <h3>Running Rigging Package</h3>
        <p>Configure each line in your yacht running rigging package.</p>
    </div>

    {if $mlmr_source_ready}

        <div class="mlmr-package-grid mlmr-package-grid--head">
            <div>Line</div>
            <div>Diameter</div>
            <div>Length</div>
            <div>Colour</div>
            <div>Fitting</div>
            <div>Fitting End</div>
            <div>Other End</div>
            <div>Total</div>
        </div>

        {foreach from=$mlmr_package_lines item=line}

            <div
                class="mlmr-package-line"
                data-line="{$line.key|escape:'htmlall':'UTF-8'}"
            >

                <div class="mlmr-package-grid">

                    <div class="mlmr-package-line__name">
                        <strong>
                            {$line.label|escape:'htmlall':'UTF-8'}
                        </strong>
                    </div>


                    <div class="mlmr-package-field">
                        <label>Diameter</label>

                        <select
                            id="mlmr-{$line.key}-diameter"
                            class="mlmr-package-control mlmr-diameter"
                        >
                            {foreach from=$mlmr_diameter_options item=option}
                                <option
                                    value="{$option.value}"
                                    data-price="{$option.price}"
                                    {if $option.value == $line.diameter_value}
                                        selected
                                    {/if}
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
                                id="mlmr-{$line.key}-length"
                                class="mlmr-package-control mlmr-length"
                                type="number"
                                min="0"
                                step="0.1"
                                value="{$line.length|escape:'htmlall':'UTF-8'}"
                            >
                            <span>m</span>
                        </div>
                    </div>


                    <div class="mlmr-package-field">
                        <label>Colour</label>

                        <select
                            id="mlmr-{$line.key}-colour"
                            class="mlmr-package-control mlmr-colour"
                        >
                            {foreach from=$mlmr_colour_options item=option}
                                <option
                                    value="{$option.value}"
                                    data-price="{$option.price}"
                                    {if $option.value == $line.colour_value}
                                        selected
                                    {/if}
                                >
                                    {$option.label|escape:'htmlall':'UTF-8'}
                                </option>
                            {/foreach}
                        </select>
                    </div>


                    <div class="mlmr-package-field">
                        <label>Fitting</label>

                        <select
                            id="mlmr-{$line.key}-fitting"
                            class="mlmr-package-control mlmr-fitting"
                        >
                            {foreach from=$mlmr_fitting_options item=option}
                                <option
                                    value="{$option.id_option}"
                                    data-price="{$option.price}"
                                    data-fitting-value="{$option.value}"
                                    data-hidden-for="{$option.hidden_for_csv|escape:'htmlall':'UTF-8'}"
                                    {if $option.id_option == $line.fitting_id}
                                        selected
                                    {/if}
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
                        <label>Fitting End</label>

                        <select
                            id="mlmr-{$line.key}-left-end"
                            class="mlmr-package-control mlmr-left-end"
                        >
                            {foreach from=$mlmr_left_end_options item=option}
                                <option
                                    value="{$option.value}"
                                    data-price="{$option.price}"
                                    {if $option.value == $line.left_end_value}
                                        selected
                                    {/if}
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
                        <label>Other End</label>

                        <select
                            id="mlmr-{$line.key}-right-end"
                            class="mlmr-package-control mlmr-right-end"
                        >
                            {foreach from=$mlmr_right_end_options item=option}
                                <option
                                    value="{$option.value}"
                                    data-price="{$option.price}"
                                    {if $option.value == $line.right_end_value}
                                        selected
                                    {/if}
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
                        <span id="mlmr-{$line.key}-price">
                            £0.00
                        </span>
                        <small>{$mlmr_tax_label|escape:'htmlall':'UTF-8'}</small>
                    </div>

                </div>


                <div class="mlmr-package-build">
<div class="mlmr-package-build__images">

                        <img
                            class="mlmr-package-build__image mlmr-build-left"
                            src=""
                            alt=""
                        >

                        <img
                            class="mlmr-package-build__image mlmr-build-right"
                            src=""
                            alt=""
                        >

                    </div>

                </div>

            </div>

        {/foreach}


        <div class="mlmr-package-footer">

            <div class="mlmr-package-subtotal">
                Package subtotal:
                <strong id="mlmr-package-subtotal">
                    £0.00 {$mlmr_tax_label|escape:'htmlall':'UTF-8'}
                </strong>
            </div>


            {if $mlmr_cart_enabled}

                <button
                    type="button"
                    class="btn btn-primary"
                    id="mlmr-package-add-to-cart"
                >
                    Add Running Rigging Package to Basket
                </button>

                <div
                    id="mlmr-package-cart-status"
                    aria-live="polite"
                ></div>

            {else}

                <div class="alert alert-info">
                    Package ordering is currently disabled.
                </div>

            {/if}

        </div>


        <script>
        {literal}
        (function () {

            document.body.classList.add('mlmr-package-product');

            var root =
                document.querySelector('.mlmr-rigging-package');

            if (!root) {
                return;
            }


            function selectedPrice(select) {

                if (!select || !select.options.length) {
                    return 0;
                }

                return parseFloat(
                    select.options[
                        select.selectedIndex
                    ].getAttribute('data-price')
                ) || 0;
            }


            function money(value) {

                return new Intl.NumberFormat('en-GB', {
                    style: 'currency',
                    currency: 'GBP'
                }).format(value);
            }


            function imageUrl(id) {

                return id
                    ? '/dynamicproduct/images/dropdown/' +
                        id +
                        '-thumb.jpg'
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
                                .indexOf(
                                    diameterValue
                                ) !== -1;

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


            function updatePreview(line) {

                var fitting =
                    line.querySelector('.mlmr-fitting');

                var left =
                    line.querySelector('.mlmr-left-end');

                var right =
                    line.querySelector('.mlmr-right-end');

                var fittingOption =
                    fitting.options[fitting.selectedIndex];

                var fittingValue =
                    fittingOption.getAttribute(
                        'data-fitting-value'
                    );

                var leftId =
                    fittingSummaryImage(
                        fittingValue,
                        left.value
                    );

                var rightId =
                    rightSummaryImage(right.value);

                var leftImage =
                    line.querySelector('.mlmr-build-left');

                var rightImage =
                    line.querySelector('.mlmr-build-right');

                leftImage.src = imageUrl(leftId);
                rightImage.src = imageUrl(rightId);

                leftImage.style.display =
                    leftId ? 'block' : 'none';

                rightImage.style.display =
                    rightId ? 'block' : 'none';
            }


            function updateLine(line) {

                updateFittings(line);

                var diameter =
                    line.querySelector('.mlmr-diameter');

                var length =
                    parseFloat(
                        line.querySelector(
                            '.mlmr-length'
                        ).value
                    ) || 0;

                var colour =
                    line.querySelector('.mlmr-colour');

                var fitting =
                    line.querySelector('.mlmr-fitting');

                var left =
                    line.querySelector('.mlmr-left-end');

                var right =
                    line.querySelector('.mlmr-right-end');

                var total = 0;

                if (length > 0) {
                    total =
                        selectedPrice(diameter) * length
                        + selectedPrice(colour)
                        + selectedPrice(fitting)
                        + selectedPrice(left)
                        + selectedPrice(right);
                }

                line.dataset.total = total;

                var displayTotal = total * (parseFloat(root.dataset.taxMultiplier) || 1);

                line.querySelector(
                    '.mlmr-package-line__total span'
                ).textContent = money(displayTotal);

                updatePreview(line);
            }


            function updateAll() {

                var total = 0;

                document
                    .querySelectorAll('.mlmr-package-line')
                    .forEach(function (line) {

                        updateLine(line);

                        total +=
                            parseFloat(
                                line.dataset.total
                            ) || 0;
                    });

                document.getElementById(
                    'mlmr-package-subtotal'
                ).textContent =
                    money(total * (parseFloat(root.dataset.taxMultiplier) || 1)) + ' ' + (root.dataset.taxLabel || 'Inc VAT');
            }


            root.addEventListener(
                'change',
                updateAll
            );

            root.addEventListener(
                'input',
                updateAll
            );


            var button =
                document.getElementById(
                    'mlmr-package-add-to-cart'
                );

            if (button) {

                button.addEventListener(
                    'click',
                    function () {

                        var data = new FormData();

                        data.append('ajax', '1');

                        data.append(
                            'token',
                            root.getAttribute('data-token')
                        );

                        var missingLength = false;

                        document
                            .querySelectorAll(
                                '.mlmr-package-line'
                            )
                            .forEach(function (line) {

                                var key =
                                    line.getAttribute(
                                        'data-line'
                                    );

                                var fields = {
                                    diameter: '.mlmr-diameter',
                                    length: '.mlmr-length',
                                    colour: '.mlmr-colour',
                                    fitting: '.mlmr-fitting',
                                    left_end: '.mlmr-left-end',
                                    right_end: '.mlmr-right-end'
                                };

                                Object.keys(fields)
                                    .forEach(function (name) {

                                        var control =
                                            line.querySelector(
                                                fields[name]
                                            );

                                        data.append(
                                            key + '_' + name,
                                            control.value
                                        );
                                    });

                                if (
                                    parseFloat(
                                        line.querySelector(
                                            '.mlmr-length'
                                        ).value
                                    ) <= 0
                                ) {
                                    missingLength = true;
                                }
                            });


                        var status =
                            document.getElementById(
                                'mlmr-package-cart-status'
                            );

                        if (missingLength) {

                            status.textContent =
                                'Please enter a length for every line.';

                            return;
                        }


                        button.disabled = true;

                        status.textContent =
                            'Adding package to basket...';


                        fetch(
                            root.getAttribute(
                                'data-endpoint'
                            ),
                            {
                                method: 'POST',
                                body: data,
                                credentials: 'same-origin'
                            }
                        )
                        .then(function (response) {

                            return response.text()
                                .then(function (text) {

                                    var result = null;

                                    if (text) {
                                        try {
                                            result = JSON.parse(text);
                                        } catch (e) {
                                            throw new Error(
                                                'Server returned HTTP ' +
                                                response.status +
                                                ': ' +
                                                text.substring(0, 500)
                                            );
                                        }
                                    }

                                    if (!result) {
                                        throw new Error(
                                            'Server returned HTTP ' +
                                            response.status +
                                            ' with an empty response.'
                                        );
                                    }

                                    return result;
                                });
                        })
                        .then(function (result) {

                            if (!result.success) {
                                throw new Error(
                                    result.message
                                    || 'Could not add package.'
                                );
                            }

                            if (result.cart_url) {
                                window.location.href =
                                    result.cart_url;
                            }
                        })
                        .catch(function (error) {

                            status.textContent =
                                error.message;

                            button.disabled = false;
                        });
                    }
                );
            }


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


            updateAll();

        })();
        {/literal}
        </script>

    {else}

        <div class="alert alert-warning">
            Live Ocean Braid configuration data could not be loaded.
        </div>

    {/if}

</div>
