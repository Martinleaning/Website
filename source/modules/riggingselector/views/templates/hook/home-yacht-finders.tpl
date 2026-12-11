{*
 * MLMR homepage yacht finders
 * Uses data prepared by the existing Rigging Selector module.
 *}

<section class="mlmr-home-yacht-finders">
  {* MLMR_HOME_FINDER_BACKGROUNDS_V1 *}
  <div class="container">

    <div class="mlmr-home-yacht-finders__grid">

      {if $mlmr_home_guide_enabled}
        <article
          class="mlmr-yacht-finder-card mlmr-yacht-finder-card--guide"
          data-mlmr-finder-url="/modules/riggingselector/views/data/mlmr-home-guide-choices-v1.json?v=20261210-r16combined"
          data-mlmr-manufacturers-url="/modules/riggingselector/views/data/mlmr-home-guide-manufacturers-v1.json"
          data-mlmr-manufacturer-placeholder="{$mlmr_home_copy.guide.manufacturer_placeholder|escape:'html':'UTF-8'}"
          data-mlmr-model-placeholder="{$mlmr_home_copy.guide.model_placeholder|escape:'html':'UTF-8'}"
        >
          <span
            class="mlmr-yacht-finder-card__background"
            aria-hidden="true"
            style="background-image:url('{$mlmr_home_copy.guide.background_image|escape:'htmlall':'UTF-8'}');"
          ></span>

          <div class="mlmr-yacht-finder-card__content">

            <h2>{$mlmr_home_copy.guide.heading|escape:'html':'UTF-8'}</h2>

            <p>
              {$mlmr_home_copy.guide.text|escape:'html':'UTF-8'}
            </p>

            <div class="mlmr-yacht-finder-card__controls">

              <div class="mlmr-yacht-finder-field">
                <label for="mlmr-guide-manufacturer">
                  Manufacturer
                </label>

                <select
                  id="mlmr-guide-manufacturer"
                  class="form-control mlmr-yacht-finder-manufacturer"
                >
                  <option value="">{$mlmr_home_copy.guide.manufacturer_placeholder|escape:'html':'UTF-8'}</option>
                </select>
              </div>

              <div class="mlmr-yacht-finder-field">
                <label for="mlmr-guide-model">
                  Model
                </label>

                <select
                  id="mlmr-guide-model"
                  class="form-control mlmr-yacht-finder-model"
                  disabled
                >
                  <option value="">{$mlmr_home_copy.guide.model_placeholder|escape:'html':'UTF-8'}</option>
                </select>
              </div>

            </div>

            <a
              href="#"
              class="btn btn-primary mlmr-yacht-finder-action is-disabled"
              aria-disabled="true"
            >
              {$mlmr_home_copy.guide.button|escape:'html':'UTF-8'}
            </a>

          </div>
        </article>
      {/if}


      {if $mlmr_home_package_enabled}
        <article
          class="mlmr-yacht-finder-card mlmr-yacht-finder-card--package"
          data-mlmr-finder-url="/modules/riggingselector/views/data/mlmr-home-package-choices-v1.json?v=20261210-r153"
          data-mlmr-manufacturers-url="/modules/riggingselector/views/data/mlmr-home-package-manufacturers-v1.json"
          data-mlmr-manufacturer-placeholder="{$mlmr_home_copy.package.manufacturer_placeholder|escape:'html':'UTF-8'}"
          data-mlmr-model-placeholder="{$mlmr_home_copy.package.model_placeholder|escape:'html':'UTF-8'}"
        >
          <span
            class="mlmr-yacht-finder-card__background"
            aria-hidden="true"
            style="background-image:url('{$mlmr_home_copy.package.background_image|escape:'htmlall':'UTF-8'}');"
          ></span>

          <div class="mlmr-yacht-finder-card__content">

            <h2>{$mlmr_home_copy.package.heading|escape:'html':'UTF-8'}</h2>

            <p>
              {$mlmr_home_copy.package.text|escape:'html':'UTF-8'}
            </p>

            <div class="mlmr-yacht-finder-card__controls">

              <div class="mlmr-yacht-finder-field">
                <label for="mlmr-package-manufacturer">
                  Manufacturer
                </label>

                <select
                  id="mlmr-package-manufacturer"
                  class="form-control mlmr-yacht-finder-manufacturer"
                >
                  <option value="">{$mlmr_home_copy.package.manufacturer_placeholder|escape:'html':'UTF-8'}</option>
                </select>
              </div>

              <div class="mlmr-yacht-finder-field">
                <label for="mlmr-package-model">
                  Model
                </label>

                <select
                  id="mlmr-package-model"
                  class="form-control mlmr-yacht-finder-model"
                  disabled
                >
                  <option value="">{$mlmr_home_copy.package.model_placeholder|escape:'html':'UTF-8'}</option>
                </select>
              </div>

            </div>

            <a
              href="#"
              class="btn btn-primary mlmr-yacht-finder-action is-disabled"
              aria-disabled="true"
            >
              {$mlmr_home_copy.package.button|escape:'html':'UTF-8'}
            </a>

          </div>
        </article>
      {/if}

    </div>


    <div class="mlmr-home-yacht-finders__contact">
      <strong>{$mlmr_home_copy.contact.heading|escape:'html':'UTF-8'}</strong>
      <span>
        {$mlmr_home_copy.contact.text|escape:'html':'UTF-8'}
      </span>
      <a href="{$mlmr_home_copy.contact.url|escape:'html':'UTF-8'}">
        {$mlmr_home_copy.contact.link_text|escape:'html':'UTF-8'}
      </a>
    </div>


    {if !empty($mlmr_home_copy.banner.enabled)}
      <section
        class="mlmr-home-standing-banner"
        data-mlmr-banner-image="{$mlmr_home_copy.banner.background_image|escape:'html':'UTF-8'}"
      >

        <div class="mlmr-home-standing-banner__content">

          <div class="mlmr-home-standing-banner__eyebrow">
            {$mlmr_home_copy.banner.eyebrow|escape:'html':'UTF-8'}
          </div>

          <h2>
            {$mlmr_home_copy.banner.heading|escape:'html':'UTF-8'}
          </h2>

          <p class="mlmr-home-standing-banner__intro">
            {$mlmr_home_copy.banner.intro|escape:'html':'UTF-8'}
          </p>

          <div class="mlmr-home-standing-banner__options">

            <div class="mlmr-home-standing-banner__option">
              <h3>
                {$mlmr_home_copy.banner.option1_heading|escape:'html':'UTF-8'}
              </h3>
              <p>
                {$mlmr_home_copy.banner.option1_text|escape:'html':'UTF-8'}
              </p>
            </div>

            <div class="mlmr-home-standing-banner__option">
              <h3>
                {$mlmr_home_copy.banner.option2_heading|escape:'html':'UTF-8'}
              </h3>
              <p>
                {$mlmr_home_copy.banner.option2_text|escape:'html':'UTF-8'}
              </p>
            </div>

          </div>

          <a
            class="btn btn-primary mlmr-home-standing-banner__button"
            href="{$mlmr_home_copy.banner.url|escape:'html':'UTF-8'}"
          >
            {$mlmr_home_copy.banner.button|escape:'html':'UTF-8'}
          </a>

        </div>

      </section>
    {/if}

  </div>
</section>

<script
  src="/modules/riggingselector/views/js/home-yacht-finders-static-v1.js?v=1.0.0"
  defer
></script>
