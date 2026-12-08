{extends file='page.tpl'}

{block name='page_title'}{/block}

{block name='page_content'}

<div class="mlmr-running-package-index">

  {* =========================================================
      MLMR_RRP_INDEX_HERO_FINDER_V1
      Hero + direct yacht package finder.
      Existing crawlable package directory remains below.
      ========================================================= *}

  <section class="mlmr-rrp-index__hero">

    <div class="mlmr-rrp-index__hero-copy">

      <div class="mlmr-rrp-index__eyebrow">
        {$mlmr_rp_copy.packs_eyebrow|escape:'htmlall':'UTF-8'}
      </div>

      {* MLMR_RRP_VISUAL_V3 *}

      <h1 class="mlmr-rrp-index__hero-title">
        {$mlmr_rp_copy.packs_title|escape:'htmlall':'UTF-8'}
      </h1>

      <p class="mlmr-rrp-index__hero-lead">
        {$mlmr_rp_copy.packs_lead|escape:'htmlall':'UTF-8'}
      </p>

      <p>
        {$mlmr_rp_copy.packs_intro|escape:'htmlall':'UTF-8'}
      </p>




      {* END MLMR_RRP_VISUAL_V3 *}

      {* MLMR_RRP_HERO_FINDER_V2 *}

      <div class="mlmr-rrp-index__hero-finder">

        <h2>{$mlmr_rp_copy.packs_finder_heading|escape:'htmlall':'UTF-8'}</h2>

        <div class="mlmr-rrp-finder__controls">

          <div class="mlmr-rrp-finder__field">

            <label for="mlmr-rrp-manufacturer">
              {$mlmr_rp_copy.packs_manufacturer_label|escape:'htmlall':'UTF-8'}
            </label>

            <select id="mlmr-rrp-manufacturer">

              <option value="">
                {$mlmr_rp_copy.packs_manufacturer_placeholder|escape:'htmlall':'UTF-8'}
              </option>

              {foreach
                from=$mlmr_package_groups
                key=manufacturer
                item=packages
              }

                <option
                  value="{$manufacturer|escape:'htmlall':'UTF-8'}"
                >
                  {$manufacturer|escape:'htmlall':'UTF-8'}
                </option>

              {/foreach}

            </select>

          </div>


          <div class="mlmr-rrp-finder__field">

            <label for="mlmr-rrp-model">
              {$mlmr_rp_copy.packs_model_label|escape:'htmlall':'UTF-8'}
            </label>

            <select
              id="mlmr-rrp-model"
              disabled
            >
              <option value="">
                {$mlmr_rp_copy.packs_model_placeholder|escape:'htmlall':'UTF-8'}
              </option>
            </select>

          </div>


          <div class="mlmr-rrp-finder__submit">

            <button
              type="button"
              id="mlmr-rrp-view-package"
              class="btn btn-primary mlmr-rrp-finder__button"
              disabled
            >
              {$mlmr_rp_copy.packs_submit|escape:'htmlall':'UTF-8'}
            </button>

          </div>

        </div>


        <p class="mlmr-rrp-finder__contact">
          <strong>{$mlmr_rp_copy.packs_help_lead|escape:'htmlall':'UTF-8'}</strong>
          <a href="{$mlmr_rp_copy.packs_help_link_url|escape:'htmlall':'UTF-8'}">{$mlmr_rp_copy.packs_help_link|escape:'htmlall':'UTF-8'}</a>
          {$mlmr_rp_copy.packs_help_tail|escape:'htmlall':'UTF-8'}
        </p>

      </div>

      {* END MLMR_RRP_HERO_FINDER_V2 *}

    </div>

    <figure class="mlmr-rrp-index__hero-media">

      <img
        src="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp?v=20261123-r620"
                                srcset="/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-450.webp?v=20261123-r620 450w, /themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-700.webp?v=20261123-r620 700w, /themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp?v=20261123-r620 900w"
                                sizes="(max-width: 767px) 100vw, 450px"
        alt="{$mlmr_rp_copy.packs_image_alt|escape:'htmlall':'UTF-8'}"
        width="900"
        height="900"
        loading="eager"
        decoding="async"
        fetchpriority="high"
      >

    </figure>

  </section>





  <section class="mlmr-rrp-index__overview">

    <h2>{$mlmr_rp_copy.packs_overview_heading|escape:'htmlall':'UTF-8'}</h2>

    <p>
      {$mlmr_rp_overview_html nofilter}
    </p>

    <p class="mlmr-rrp-index__note">
      {$mlmr_rp_copy.packs_disclaimer|escape:'htmlall':'UTF-8'}
    </p>

  </section>

  {* END MLMR_RRP_INDEX_HERO_FINDER_V1 *}


  <nav
    class="mlmr-rrp-index__manufacturer-nav"
    aria-label="Running rigging package manufacturers"
  >

    <h2>{$mlmr_rp_copy.packs_browse_heading|escape:'htmlall':'UTF-8'}</h2>

    <div class="mlmr-rrp-index__manufacturer-links">

      {foreach
        from=$mlmr_package_groups
        key=manufacturer
        item=packages
        name=manufacturer_nav
      }

        <a href="#rrp-manufacturer-{$smarty.foreach.manufacturer_nav.iteration}">
          {$manufacturer|escape:'htmlall':'UTF-8'}
        </a>

      {/foreach}

    </div>

  </nav>


  <div class="mlmr-rrp-index__manufacturers">

    {foreach
      from=$mlmr_package_groups
      key=manufacturer
      item=packages
      name=manufacturer_sections
    }

      <section
        class="mlmr-rrp-index__manufacturer"
        id="rrp-manufacturer-{$smarty.foreach.manufacturer_sections.iteration}"
      >

        <div class="mlmr-rrp-index__manufacturer-heading">

          <h2>
            {$manufacturer|escape:'htmlall':'UTF-8'}
            {$mlmr_rp_copy.packs_manufacturer_suffix|escape:'htmlall':'UTF-8'}
          </h2>

          <a
            class="mlmr-rrp-index__back"
            href="#top"
          >
            {$mlmr_rp_copy.packs_back|escape:'htmlall':'UTF-8'}
          </a>

        </div>


        <div class="mlmr-rrp-index__grid">

          {foreach from=$packages item=package}

            <a
              class="mlmr-rrp-index__card"
              href="{$package.url|escape:'htmlall':'UTF-8'}"
              data-manufacturer="{$package.manufacturer|escape:'htmlall':'UTF-8'}"
              data-model="{$package.model|escape:'htmlall':'UTF-8'}"
            >

              <span class="mlmr-rrp-index__card-title">
                {$package.manufacturer|escape:'htmlall':'UTF-8'}
                {$package.model|escape:'htmlall':'UTF-8'}
              </span>

              <span class="mlmr-rrp-index__card-action">
                {$mlmr_rp_copy.packs_card_cta|escape:'htmlall':'UTF-8'} &rarr;
              </span>

            </a>

          {/foreach}

        </div>

      </section>

    {/foreach}

  </div>

</div>

<script>
(function () {
  'use strict';

  var manufacturer =
    document.getElementById('mlmr-rrp-manufacturer');

  var model =
    document.getElementById('mlmr-rrp-model');

  var button =
    document.getElementById('mlmr-rrp-view-package');

  if (!manufacturer || !model || !button) {
    return;
  }

  var cards = Array.prototype.slice.call(
    document.querySelectorAll(
      '.mlmr-rrp-index__card[data-manufacturer][data-model]'
    )
  );

  function resetModels() {
    model.innerHTML = '';

    var placeholder =
      document.createElement('option');

    placeholder.value = '';
    placeholder.textContent = '{$mlmr_rp_copy.packs_model_placeholder|escape:'javascript'}';

    model.appendChild(placeholder);
    model.disabled = true;

    button.disabled = true;
  }

  manufacturer.addEventListener(
    'change',
    function () {

      resetModels();

      if (!manufacturer.value) {
        return;
      }

      cards.forEach(function (card) {

        if (
          card.getAttribute('data-manufacturer')
          !== manufacturer.value
        ) {
          return;
        }

        var option =
          document.createElement('option');

        option.value =
          card.getAttribute('href');

        option.textContent =
          card.getAttribute('data-model');

        model.appendChild(option);
      });

      if (model.options.length > 1) {
        model.disabled = false;
      }
    }
  );

  model.addEventListener(
    'change',
    function () {
      button.disabled = !model.value;
    }
  );

  button.addEventListener(
    'click',
    function () {
      if (model.value) {
        window.location.assign(model.value);
      }
    }
  );

  resetModels();
})();
</script>

{/block}