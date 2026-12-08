{**
 * 2007-2021 PrestaShop.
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

<div id="js-product-list-header" class="revealOnScroll animated fadeInUp{if isset($category.id) && ($category.id == 11 || $category.id == 113)} mlmr-rigging-list-header{/if}" data-animation="fadeInUp">
    {* MLMR_MASTS_V1: stronger generic H1 on the main mast hub only. *}
    {if isset($category.id) && $category.id == 3}
      <h1 class="h1">Yacht Masts &amp; Keelboat Masts</h1>
    {elseif isset($category.id) && ($category.id == 11 || $category.id == 113)}
      {* MLMR_RIGGING_H1_FROM_CMS_V1:
         H1 is contained in the CMS category description. *}
    {else}
      <h1 class="h1">{$category.name}</h1>
    {/if}




{if $category.description}
  {assign var=desc value=$category.description}
  {assign var=desc_plain value=$desc|strip_tags:"<br><p><ul><li><strong><em><b><i>"}
  {assign var=desc_length value=$desc_plain|strlen}

  {* MLMR_READ_MORE_MARKER_V2
     Optional content marker:
       <div class="mlmr_read_more_less"></div>

     If present, collapsed content ends at that marker.
     If absent, retain legacy first-paragraph behaviour.
  *}
  {assign var=mlmr_read_more_marker_pos value=strpos($desc, 'mlmr_read_more_less')}
  {assign var=mlmr_has_read_more_marker value=false}

  {if $mlmr_read_more_marker_pos !== false}
    {assign var=mlmr_has_read_more_marker value=true}
  {/if}

  {* MLMR_MASTS_V1:
     Masts categories are editorial landing pages and must display in full.
     All other categories retain the existing Read More / Read Less behaviour. *}
  {assign var=mlmr_mast_full_description value=false}
  {if isset($category.id) && (
      $category.id == 3 ||
      $category.id == 4 ||
      $category.id == 21 ||
      $category.id == 22 ||
      $category.id == 23 ||
      $category.id == 110 ||
      $category.id == 111 ||
      $category.id == 112
  )}
    {assign var=mlmr_mast_full_description value=true}
  {/if}

  {if $mlmr_mast_full_description}
    <div class="category-description mlmr-mast-category-description">
      {$desc nofilter}
    </div>
  {elseif $desc_length <= 600 && !$mlmr_has_read_more_marker}
    {* Short description with no explicit marker:
       render once, fully visible. *}
    <div class="category-description{if isset($category.id) && ($category.id == 11 || $category.id == 113)} mlmr-rigging-category-description{/if}">
      {$desc nofilter}
    </div>
  {else}
    {* Long description: render the HTML only once.
       In the collapsed state CSS hides all top-level content after the first paragraph.
       This avoids duplicating the first paragraph in the HTML/Google crawl. *}
    {assign var=pEndPos value=strpos($desc, '</p>')}

    <div class="category-description{if isset($category.id) && ($category.id == 11 || $category.id == 113)} mlmr-rigging-category-description{/if}">
      <div id="category-description-content"
           class="description-content is-collapsed{if $mlmr_has_read_more_marker} has-mlmr-read-more-marker{/if}{if $pEndPos === false && !$mlmr_has_read_more_marker} no-paragraph{/if}">
        {$desc nofilter}
      </div>

      <button type="button"
              class="toggle-description mlmr-toggle-description btn btn-link"
              aria-controls="category-description-content"
              aria-expanded="false">
        Read More
      </button>
    </div>
  {/if}
{/if}

</div>

{* MLMR: Single-DOM category description toggle.
   When collapsed, keep headings + first paragraph visible and hide later siblings.
   The no-paragraph fallback uses a clipped height. *}
<style>
  /*
   * MLMR_READ_MORE_MARKER_V2
   *
   * Explicit marker:
   *   <div class="mlmr_read_more_less"></div>
   *
   * When present, hide everything AFTER the marker.
   * When absent, retain the original first-paragraph fallback.
   */

  .category-description
  .description-content
  > .mlmr_read_more_less {
    display: none !important;
  }

  .category-description
  .description-content.is-collapsed:not(.has-mlmr-read-more-marker)
  > p:first-of-type ~ * {
    display: none;
  }

  .category-description
  .description-content.is-collapsed.has-mlmr-read-more-marker
  > .mlmr_read_more_less ~ * {
    display: none;
  }

  .category-description
  .description-content.is-collapsed.no-paragraph {
    max-height: 12rem;
    overflow: hidden;
  }
  /* END MLMR_READ_MORE_MARKER_V2 */
</style>

<script>
(function () {
  if (window.mlmrCategoryDescriptionToggleInit) {
    return;
  }

  window.mlmrCategoryDescriptionToggleInit = true;

  document.addEventListener('click', function (event) {
    var button = event.target.closest('.mlmr-toggle-description');
    if (!button) {
      return;
    }

    var wrapper = button.closest('.category-description');
    if (!wrapper) {
      return;
    }

    var content = wrapper.querySelector('.description-content');
    if (!content) {
      return;
    }

    var isCollapsed = content.classList.toggle('is-collapsed');

    button.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
    button.textContent = isCollapsed ? 'Read More' : 'Read Less';
  });
})();
</script>


{* =========================================================
   MLMR_RIGGING_HERO_COPY_V4
   Less compressed decision panels for categories 11 + 113
   ========================================================= *}
{if isset($category.id) && ($category.id == 11 || $category.id == 113)}
<script>
(function () {
    function mlmrRiggingHeroV4() {

        var hero =
            document.querySelector(
                '.mlmr-rigging-list-header .mlmr-rigging-choice-hero'
            );

        if (!hero || hero.getAttribute('data-mlmr-copy-v4') === '1') {
            return;
        }

        hero.setAttribute('data-mlmr-copy-v4', '1');

        var categoryId = {$category.id|intval};

        var intro =
            hero.querySelector(
                '.mlmr-rigging-choice-hero__intro'
            );

        var introHeading =
            intro ? intro.querySelector('h2') : null;

        var introText =
            intro ? intro.querySelector('p') : null;

        var cards =
            hero.querySelectorAll(
                '.mlmr-rigging-choice-card'
            );

        function setCard(card, heading, copy) {

            if (!card) {
                return;
            }

            var h3 = card.querySelector('h3');
            var p  = card.querySelector('p');

            if (h3) {
                h3.textContent = heading;
            }

            if (p) {
                p.textContent = copy;
            }
        }

        if (categoryId === 113) {

            if (introHeading) {
                introHeading.textContent =
                    'Replace your standing rigging';
            }

            if (introText) {
                introText.textContent =
                    'Order from your measurements, or use our guides and estimate service if you need help.';
            }

            setCard(
                cards[0],
                'I have my measurements',
                'Configure wire size, finished length and terminals online.'
            );

            setCard(
                cards[1],
                'I need help',
                'Use our measurement guide or request a rigging estimate.'
            );

        } else if (categoryId === 11) {

            if (introHeading) {
                introHeading.textContent =
                    'Replace your running rigging';
            }

            if (introText) {
                introText.textContent =
                    'Build from your measurements, find a yacht-specific pack, or ask us to help specify the right lines.';
            }

            setCard(
                cards[0],
                'I know my measurements',
                'Configure halyards, sheets and control lines online.'
            );

            setCard(
                cards[1],
                'I need help',
                'Send us your existing lines or request a rigging estimate.'
            );

            var packageStrip =
                hero.querySelector(
                    '.mlmr-rigging-choice-hero__package'
                );

            if (packageStrip) {

                var packageHeading =
                    packageStrip.querySelector('strong');

                var packageCopy =
                    packageStrip.querySelector('span');

                if (packageHeading) {
                    packageHeading.textContent =
                        'Shop by yacht';
                }

                if (packageCopy) {
                    packageCopy.textContent =
                        'Find recommended starting lengths and diameters for your yacht.';
                }
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            mlmrRiggingHeroV4
        );
    } else {
        mlmrRiggingHeroV4();
    }
})();
</script>
{* END MLMR_RIGGING_HERO_COPY_V4 *}
{/if}
