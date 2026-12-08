{*
 * MLMR SEARCH RESULTS TEMPLATE V1.4
 *
 * Full SmartStore / PrestaShop page wrapper.
 * Autocomplete output is not affected by this template.
 *}

{extends file='page.tpl'}

{block name='page_title'}
{/block}

{block name='page_content_container'}

    <section
        id="content"
        class="page-content mlmr-search-page"
    >

        <div class="mlmr-search-page__heading">

            <div class="mlmr-search-page__eyebrow">
                MARTIN LEANING SITE SEARCH
            </div>

            <h1>
                {if $mlmr_search_query}

                    Search results for
                    “{$mlmr_search_query|escape:'html':'UTF-8'}”

                {else}

                    Search Martin Leaning

                {/if}
            </h1>

            <p>
                Search yacht rigging guides, running rigging packs,
                technical advice, services, categories and products.
            </p>

        </div>

        {$mlmr_search_html nofilter}

    </section>

{/block}
