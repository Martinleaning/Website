{* MLMR_ADMIN_ORDER_PACKAGES_V2 *}

{if !empty($mlmr_packages)}
<div class="card mt-3">
    <h3 class="card-header">
        <i class="material-icons">build</i>
        Running Rigging Package
    </h3>

    <div class="card-body">

        {foreach from=$mlmr_packages item=package}

            <div class="mb-4">

                <h4 class="mb-3">
                    {$package.title|escape:'htmlall':'UTF-8'}
                </h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Line</th>
                                <th>Rope Type</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Diameter</th>
                                <th class="text-center">Length</th>
                                <th class="text-center">Colour</th>
                                <th>Fitting</th>
                                <th>End 1 Finish</th>
                                <th>End 2 Finish</th>
                            </tr>
                        </thead>

                        <tbody>
                            {foreach from=$package.spec item=line}
                                <tr>
                                    <th scope="row">
                                        {$line.label|escape:'htmlall':'UTF-8'}
                                    </th>

                                    <td>
                                        {$line.rope_type|default:'—'|escape:'htmlall':'UTF-8'}
                                    </td>

                                    <td class="text-center">
                                        {$line.qty|default:'—'}
                                    </td>

                                    <td class="text-center">
                                        {$line.diameter|default:'—'|escape:'htmlall':'UTF-8'}
                                    </td>

                                    <td class="text-center">
                                        {$line.length|default:'—'|escape:'htmlall':'UTF-8'}
                                    </td>

                                    <td class="text-center">
                                        {$line.colour|default:'—'|escape:'htmlall':'UTF-8'}
                                    </td>

                                    <td>
                                        {$line.fitting|default:'—'|escape:'htmlall':'UTF-8'}
                                    </td>

                                    <td>
                                        {$line.end1|default:'—'|escape:'htmlall':'UTF-8'}
                                    </td>

                                    <td>
                                        {$line.end2|default:'—'|escape:'htmlall':'UTF-8'}
                                    </td>
                                </tr>
                            {/foreach}
                        </tbody>
                    </table>
                </div>

            </div>

        {/foreach}

    </div>
</div>
{/if}
