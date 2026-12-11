{extends file='page.tpl'}

{* MLMR_RRP_ASK_R1: reuse the Bonask modal used by normal product pages. *}
{block name='page_header_container'}
<header class="page-header mlmr-rrp-ask-heading">
    <h1>{$mlmr_h1|escape:'htmlall':'UTF-8'}</h1>
    <a href="#bonask-wrapper"
       class="title-popup-1 a-bon-ask bon-product-popup mlmr-rrp-ask-button"
       data-toggle="modal" data-target="#bonask-wrapper"
       aria-controls="bonask-wrapper" aria-haspopup="dialog">
        <span>Ask a Question</span>
    </a>
</header>
{/block}

{block name='page_content'}

<div class="mlmr-yacht-package-landing">

    <div class="mlmr-yacht-package-intro">

        <p>
            Build a complete running rigging package for your
            <strong>
                {$mlmr_manufacturer|escape:'htmlall':'UTF-8'}
                {$mlmr_model|escape:'htmlall':'UTF-8'}
            </strong>
            using our yacht-specific starting specification.
            Choose the rope type, diameter, colour and end
            finishes for each halyard and sheet, with the
            package price updating as you make your selections.
        </p>

        <p>
            The lengths and diameters shown are based on our
            yacht rigging database and provide a practical
            starting point for replacement running rigging.
            Yachts can vary through production changes and
            previous-owner modifications, so please check the
            measurements and fittings against your own yacht
            before ordering.
        </p>

        {if !empty($mlmr_running_package_variant_warning)}
          <p><strong>{$mlmr_running_package_variant_warning|escape:'htmlall':'UTF-8'}</strong></p>
        {/if}
    </div>

    {include
        file='module:mlmrriggingpackage/views/templates/hook/package-yacht.tpl'
    }

    {if $mlmr_package_information_html}

        <div class="mlmr-yacht-package-information">
            {$mlmr_package_information_html nofilter}
        </div>

    {/if}

    {* R1.1: KC-standard related-guide CTA after the entire package editorial,
       not between the introduction and the configurator. *}
    <nav class="mlmr-related-guides mlmr-yacht-package-related-guides"
         aria-label="More running rigging guidance">
        <h2>Looking for more guidance?</h2>
        <ul class="mlmr-related-guides__list">
            {if $mlmr_guide_url}
                <li><a href="{$mlmr_guide_url|escape:'htmlall':'UTF-8'}">
                    View the {$mlmr_manufacturer|escape:'htmlall':'UTF-8'}
                    {$mlmr_model|escape:'htmlall':'UTF-8'} rigging guide
                </a></li>
            {/if}
            <li><a href="/running-rigging-packages">Browse all yacht running rigging packages</a></li>
            <li><a href="/11-running-rigging">Explore our yacht running rigging range</a></li>
            <li><a href="/content/72-running-rigging-complete-guide-to-sailboat-control-performance">Read our complete guide to running rigging</a></li>
        </ul>
    </nav>

</div>

{if $mlmr_schema_json}
<script type="application/ld+json">
{$mlmr_schema_json nofilter}
</script>
{/if}

{/block}
