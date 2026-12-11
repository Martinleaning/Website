{**
 * 2007-2021 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/AFL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to http://www.prestashop.com for more information.
 *
 * @author    PrestaShop SA <contact@prestashop.com>
 * @copyright 2007-2021 PrestaShop SA
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 * International Registered Trademark & Property of PrestaShop SA
 *}
{extends file='page.tpl'}

{block name='page_title'}
  {$cms_category.name}
{/block}

{*
 * MLMR_KNOWLEDGE_SERVER_RENDER_V1
 * Knowledge title treatment exists in initial HTML.
 *}
{block name='page_header_container'}
  {if $cms_category.id == 2
        || $cms_category.id == 4
        || $cms_category.id == 39
        || $cms_category.id == 40
        || $cms_category.id == 41
        || $cms_category.id == 42
        || $cms_category.id == 49
        || $cms_category.id == 50
        || $cms_category.id == 53
        || $cms_category.id == 54}

    <div class="mlmr-knowledge-section-page
                mlmr-shared-cms-layout
                mlmr-knowledge-category-{$cms_category.id}
                mlmr-knowledge-scope">

      {if $cms_category.id == 2}

        {* MLMR_KC_LANDING_HERO_V1 *}
        <section class="mlmr-kc-landing-hero-v1">

          <div class="mlmr-kc-landing-hero__content">

            {$smarty.block.parent}

            <p class="mlmr-kc-landing-hero__description">
              Expert guides, practical advice and technical information
              on yacht rigging, masts, furling systems and deck hardware.
              Explore our database of more than 400 production yachts.
            </p>

          </div>

          <div class="mlmr-kc-landing-hero__art" aria-hidden="true">

            <svg xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 190 150"
                 fill="none">

              <!-- Open technical manual -->
              <path d="M20 89 Q53 79 94 98
                       L94 137 Q55 117 20 128 Z"
                    stroke="#FFFFFF"
                    stroke-width="3"
                    stroke-linejoin="round"/>

              <path d="M94 98 Q134 79 170 89
                       L170 128 Q134 117 94 137 Z"
                    stroke="#FFFFFF"
                    stroke-width="3"
                    stroke-linejoin="round"/>

              <path d="M94 98 V137"
                    stroke="#FFFFFF"
                    stroke-width="2"/>

              <!-- Mast and standing rigging -->
              <path d="M95 13 V92"
                    stroke="#FFFFFF"
                    stroke-width="3"
                    stroke-linecap="round"/>

              <path d="M95 17 L48 87 M95 17 L142 87"
                    stroke="#84D5F3"
                    stroke-width="2"
                    stroke-linecap="round"/>

              <path d="M67 52 H123"
                    stroke="#FFFFFF"
                    stroke-width="3"
                    stroke-linecap="round"/>

              <path d="M95 41 L67 52 L95 70
                       L123 52 L95 41"
                    stroke="#84D5F3"
                    stroke-width="1.6"
                    stroke-linejoin="round"/>

              <!-- Technical reference lines -->
              <path d="M35 103 Q57 100 78 111
                       M35 114 Q57 111 78 122
                       M110 111 Q132 100 155 103
                       M110 122 Q132 111 155 114"
                    stroke="#84D5F3"
                    stroke-width="2"
                    stroke-linecap="round"/>

            </svg>

          </div>

        </section>

      {else}

        <div class="mlmr-knowledge-titlebar mlmr-shared-page-hero">
          {$smarty.block.parent}
        </div>

      {/if}

    </div>

  {else}
    {$smarty.block.parent}
  {/if}
{/block}

{block name='page_content'}

  {if $cms_category.id == 2
        || $cms_category.id == 4
        || $cms_category.id == 39
        || $cms_category.id == 40
        || $cms_category.id == 41
        || $cms_category.id == 42
        || $cms_category.id == 49
        || $cms_category.id == 50
        || $cms_category.id == 53
        || $cms_category.id == 54}
    <div class="mlmr-knowledge-section-page
                mlmr-shared-cms-layout
                mlmr-knowledge-category-{$cms_category.id}">
  {/if}
  {block name='cms_sub_categories'}
    {if $sub_categories}

      {if $cms_category.id != 2}
        <p>{l s='%description%' d='Shop.Theme.Global' sprintf=['%description%' => $cms_category.description]}</p>
      {/if}

      <div class="row cms-subpages has-images{if $cms_category.id == 2
        || $cms_category.id == 4
        || $cms_category.id == 39
        || $cms_category.id == 40
        || $cms_category.id == 41
        || $cms_category.id == 42
        || $cms_category.id == 49
        || $cms_category.id == 50
        || $cms_category.id == 53
        || $cms_category.id == 54} mlmr-link-grid mlmr-link-grid--knowledge{elseif $cms_category.id_parent == 4} mlmr-link-grid mlmr-link-grid--yachts{/if}">
        {foreach from=$sub_categories item=sub_category}
          <div class="col-12 col-md-3">
            <div class="cms-subpage{if $cms_category.id == 2 || $cms_category.id == 4} mlmr-unified-card{/if}">
              {if $cms_category.id == 2 || $cms_category.id == 4}<div class="mlmr-unified-panel">{/if}
              <div class="cms-subpage-text">
                <a href="{$sub_category.link}">{$sub_category.name}</a>
                {if $cms_category.id == 2}

                  {if $sub_category.id_cms_category == 4}
                    <p>Find indicative standing and running rigging costs, specifications and equipment guidance for more than 400 production yachts sold in the UK.</p>

                  {elseif $sub_category.id_cms_category == 39}
                    <p>Guides to standing-rigging replacement, wire and Dyform selection, terminals, rigging screws, measurement, inspection and replacement costs.</p>

                  {elseif $sub_category.id_cms_category == 40}
                    <p>Practical guidance on halyards, sheets and control lines, including rope construction, sizing, break loads, Dyneema and accurate measurement.</p>

                  {elseif $sub_category.id_cms_category == 41}
                    <p>Guidance on yacht deck hardware including winches, blocks, organisers, cleats, tracks, travellers and kicker systems.</p>

                  {elseif $sub_category.id_cms_category == 42}
                    <p>Guides to choosing, sizing, maintaining and replacing headsail furling systems, including Seldén Furlex and Harken MKIV Ocean.</p>

                  {else}
                    <p>{$sub_category.description|strip_tags|truncate:220:'…'}</p>
                  {/if}

                {elseif $cms_category.id == 4}
                  <p>{$sub_category.description|strip_tags|truncate:220:'…'}</p>

                {else}
                  <p>{l s='%description%' d='Shop.Theme.Global' sprintf=['%description%' => $sub_category.description]}</p>
                {/if}
                <a class="btnx" href="{$sub_category.link}">Read More</a>
              </div>
              <div class="cms-subpage-image">
                <a href="{$sub_category.link}">
                  <img
                    src="{$urls.base_url}images/cms_cat_{$sub_category.id_cms_category}.webp"
                    alt="{$sub_category.name|escape:'html':'UTF-8'}"
                    class="cms-cat-image-right"
                    data-fallback="1"
                    onerror="if (this.getAttribute('data-fallback') === '1') &#123; this.setAttribute('data-fallback', '0'); this.src = '{$urls.base_url}images/cms_cat_{$sub_category.id_cms_category}.png'; &#125; else &#123; this.style.display='none'; if (this.parentNode) this.parentNode.style.display='none'; &#125;"
                  />
                </a>
              </div>
              {if $cms_category.id == 2 || $cms_category.id == 4}</div>{/if}
            </div>
          </div>
        {/foreach}
      </div>

    {/if}
  {/block}

  {block name='cms_sub_pages'}
    
{if $cms_category.id == 2}
<!-- MLMR_KC_POPULAR_GUIDES -->
<div class="mlmr-article-cta">
  <h2>Popular Guides &amp; Tools</h2>

  <p>Quick routes to some of our most useful rigging, deck-hardware and furling resources.</p>

  <div class="mlmr-article-cta__options">

    <div class="mlmr-article-cta__option">
      <h3>Rigging Cost Guide</h3>
      <p>Find indicative replacement rigging information and costs for your yacht.</p>
      <a class="mlmr-article-cta__link" href="/content/434-rigging-cost-guide">
        Check Your Yacht &rarr;
      </a>
    </div>

    <div class="mlmr-article-cta__option">
      <h3>When Should Rigging Be Replaced?</h3>
      <p>Understand age, inspection findings and other factors that affect replacement decisions.</p>
      <a class="mlmr-article-cta__link" href="/content/26-when-should-you-replace-your-standing-rigging">
        Read the Standing Rigging Guide &rarr;
      </a>
    </div>

    <div class="mlmr-article-cta__option">
      <h3>Running Rigging Guides</h3>
      <p>Explore guidance on halyards, sheets, rope selection, sizing and replacement.</p>
      <a class="mlmr-article-cta__link" href="/content/category/40-running-rigging">
        Explore Running Rigging &rarr;
      </a>
    </div>

    <div class="mlmr-article-cta__option">
      <h3>Choosing Yacht Winches</h3>
      <p>Compare Harken winch options and understand the features relevant to your yacht.</p>
      <a class="mlmr-article-cta__link" href="/content/67-comparison-of-harken-winches-function-meets-innovation">
        Read the Winch Guide &rarr;
      </a>
    </div>

    <div class="mlmr-article-cta__option">
      <h3>Choosing a Headsail Furler</h3>
      <p>See how forestay size, fittings and installation geometry affect furler selection.</p>
      <a class="mlmr-article-cta__link" href="/content/507-how-to-choose-the-right-headsail-furler">
        Choose the Right Furler &rarr;
      </a>
    </div>

    <div class="mlmr-article-cta__option">
      <h3>Furlex Parts &amp; Manuals</h3>
      <p>Find Seldén Furlex spare-parts lists and manuals for current and earlier systems.</p>
      <a class="mlmr-article-cta__link" href="/content/77-furlex-spare-parts-lists">
        Find Furlex Parts &amp; Manuals &rarr;
      </a>
    </div>

  </div>
</div>
<!-- /MLMR_KC_POPULAR_GUIDES -->

{/if}
{if $cms_pages}
    
{if $cms_category.id == 39 || $cms_category.id == 40 || $cms_category.id == 41 || $cms_category.id == 42 || $cms_category.id == 49 || $cms_category.id == 50 || $cms_category.id == 53 || $cms_category.id == 54}
  <div class="mlmr-kc-category-intro">{$cms_category.description nofilter}</div>
  <section class="mlmr-kc-catalogue-heading" aria-labelledby="mlmr-kc-all-articles">
    <h2 id="mlmr-kc-all-articles">All {$cms_category.name|escape:'html':'UTF-8'} Articles</h2>
    <p>Browse our complete collection of guides and practical advice on {$cms_category.name|lower|escape:'html':'UTF-8'}.</p>
  </section>
{else}
  
<p>{l s='%description%' d='Shop.Theme.Global' sprintf=['%description%' => $cms_category.description]}</p>
{/if}


      <div class="row cms-subpages{if $cms_category.id == 2
        || $cms_category.id == 4
        || $cms_category.id == 39
        || $cms_category.id == 40
        || $cms_category.id == 41
        || $cms_category.id == 42
        || $cms_category.id == 49
        || $cms_category.id == 50
        || $cms_category.id == 53
        || $cms_category.id == 54} mlmr-link-grid mlmr-link-grid--knowledge{elseif $cms_category.id_parent == 4} mlmr-link-grid mlmr-link-grid--yachts{/if}">
        {foreach from=$cms_pages item=cms_page}
          <div class="col-12 col-md-3">
            <div class="cms-subpage">
              <div class="cms-subpage-text">
                <a href="{$cms_page.link}">{$cms_page.meta_title}</a>
                {if $cms_category.id_parent == 4}
                  <div class="rigging-guide-cta">
                    <a class="btnx" href="{$cms_page.link}">View Rigging Guide</a>
                  </div>

                  <div class="rigging-guide-cta mlmr-running-package-cta">
                    <a
                      class="btnx"
                      href="{$cms_page.link|regex_replace:'~^https?://[^/]+/content/[0-9]+-~':'/running-rigging-packages/'|regex_replace:'~-rig-variant-[a-z0-9-]+$~':''}"
                    >Running Rigging Package</a>
                  </div>
                {else}
                  <p>{$cms_page.head_seo_title|regex_replace:'/^[^:;]*[:;]\s*/':''}</p>
                  <a class="btnx" href="{$cms_page.link}">Read More</a>
                {/if}
              </div>
            </div>
          </div>
        {/foreach}
      </div>
    {/if}
  {/block}

   {literal}
  <script>
    // After the full page (including images) has loaded
    window.addEventListener('load', function () {
      var rows = document.querySelectorAll('.row.cms-subpages');

      rows.forEach(function (row) {
        var imgs = row.querySelectorAll('.cms-subpage-image img.cms-cat-image-right');

        // Detect if this row actually has a visible image
        var hasVisibleImage = Array.prototype.some.call(imgs, function (img) {
          var w = img.naturalWidth || img.offsetWidth;
          var h = img.naturalHeight || img.offsetHeight;
          return w > 0 && h > 0;
        });

        if (hasVisibleImage) {
          row.classList.add('has-images');
        }

        // Reveal the row once everything is ready
        row.classList.remove('cms-subpages--loading');
        row.classList.add('cms-subpages--loaded');
      });
    });
  </script>
  {/literal}
  {if $cms_category.id == 2
        || $cms_category.id == 4
        || $cms_category.id == 39
        || $cms_category.id == 40
        || $cms_category.id == 41
        || $cms_category.id == 42
        || $cms_category.id == 49
        || $cms_category.id == 50
        || $cms_category.id == 53
        || $cms_category.id == 54}
    </div>
  {/if}

{/block}
