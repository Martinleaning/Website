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

<div id="js-product-list-header" class="revealOnScroll animated fadeInUp{if isset($category.id) && ($category.id == 11 || $category.id == 113)} mlmr-rigging-list-header{/if}{if isset($category.id) && (
    $category.id == 9 ||
    $category.id == 104 ||
    $category.id == 105 ||
    $category.id == 106 ||
    $category.id == 107 ||
    $category.id == 108 ||
    $category.id == 119 ||
    $category.id == 120 ||
    $category.id == 121 ||
    $category.id == 124
)} mlmr-category-furling-v1 mlmr-furling-family-v1{/if}{if isset($category.id) && $category.id == 11} mlmr-running-r50{/if}{if isset($category.id) && $category.id == 185} mlmr-halyards-r50{/if}{if isset($category.id) && $category.id == 186} mlmr-sheets-r50-2{/if}{if isset($category.id) && $category.id == 113} mlmr-standing-r503{/if}" data-animation="fadeInUp">
    {if isset($category.id) && $category.id == 2}
      {* MLMR_PRODUCTS_LANDING_HERO_V1 *}
      <section class="mlmr-products-landing-hero-v1"
               aria-labelledby="mlmr-products-landing-title">

        <div class="mlmr-products-landing-hero__content">

          <h1 id="mlmr-products-landing-title">
            Yacht Rigging &amp; Deck Hardware
          </h1>

          <p>
            Explore our range of standing rigging, running rigging,
            masts, booms, furling systems and deck hardware.
            Quality equipment and fittings for yacht maintenance,
            replacement and upgrades.
          </p>

        </div>

        <div class="mlmr-products-landing-hero__image"
             aria-hidden="true">
          <img src="{$urls.base_url}img/cms/mlmr-products-najad-410-r43.jpg"
               alt=""
               loading="eager"
               decoding="async">
        </div>

      </section>
    {/if}

    {* MLMR_MASTS_V1: stronger generic H1 on the main mast hub only. *}
    {if isset($category.id) && $category.id == 2}
      {* H1 is included in the Products landing hero. *}
    {elseif isset($category.id) && $category.id == 3}
      <h1 class="h1">Yacht Masts &amp; Keelboat Masts</h1>
    {elseif isset($category.id) && ($category.id == 11 || $category.id == 113)}
      {* MLMR_RIGGING_H1_FROM_CMS_V1:
         H1 is contained in the CMS category description. *}
    {elseif isset($category.id) && $category.id == 185}
      {* MLMR_RUNNING_HALYARDS_R50_1: category 185 hero, single existing H1 *}
      <section class="mlmr-r50-halyards-hero" aria-labelledby="mlmr-r50-halyards-title">
        <h1 id="mlmr-r50-halyards-title" class="h1">{$category.name}</h1>
        <p>Custom yacht halyards for cruising and racing. Choose the construction that suits your sailing, then configure the required diameter, finished length and fittings.</p>
      </section>
    {elseif isset($category.id) && $category.id == 186}
      {* MLMR_R50_2_SHEETS: one H1, child-theme category layout *}
      <section class="mlmr-r50-sheets-hero" aria-labelledby="mlmr-r50-sheets-title">
        <h1 id="mlmr-r50-sheets-title" class="h1">{$category.name}</h1>
        <p>Custom mainsheets, genoa, jib and spinnaker sheets &mdash; made to your required length and professionally finished.</p>
      </section>
    {else}
      <h1 class="h1">{if isset($category.id) && $category.id == 230}Rope Clutches{else}{$category.name}{/if}</h1>
    {/if}

    
    {* MLMR_CATEGORY_DESIGN_STANDARD_V1 *}

    {assign var=mlmr_category_standard_enabled value=false}
    {assign var=mlmr_category_standard_subheading value=''}
    {assign var=mlmr_category_standard_intro value=''}

    {if isset($category.id)}

      {if $category.id == 12}

        {assign var=mlmr_category_standard_enabled value=true}

        {assign var=mlmr_category_standard_subheading value='Reliable boom support and precise mainsail control for easier reefing and better trim'}

        {assign var=mlmr_category_standard_intro value='Seldén Rodkicker, Gnav and hydraulic kicker systems provide reliable boom support and precise mainsail control, helping make reefing safer and trim more consistent. We can help select, supply and install the right system for your boom, yacht and sailing loads.'}

      {elseif $category.id == 109}

        {assign var=mlmr_category_standard_enabled value=true}

        {assign var=mlmr_category_standard_subheading value='Efficient manual and electric sail handling with upgradeable power options'}

        {assign var=mlmr_category_standard_intro value='Seldén manual and electric winches combine efficient line handling with practical upgrade options for easier sail control. We can help specify, supply and install the right winch sizes, electric drives and power system for your yacht.'}

      {elseif $category.id == 123}

        {assign var=mlmr_category_standard_enabled value=true}

        {assign var=mlmr_category_standard_subheading value='Smooth, dependable sail handling with proven Harken Radial winch technology'}

        {assign var=mlmr_category_standard_intro value='Harken Radial winches deliver dependable grip, smooth operation and low line wear for cruising and performance sailing. We can help size, supply and install manual or electric winches to suit your sail plan, sailing loads and deck layout.'}

      {/if}

    {/if}



    {* =====================================================
       MLMR_SIMPLE_CATEGORY_FAMILY_V2_RECURSIVE_44

       COMPLETE RECURSIVE ROLLOUT

       Uses existing adaptive MORE / LESS rule:
       - meaningful / structured description => MORE / LESS
       - genuinely short description => fully visible

       44 categories in total.
       ===================================================== *}

    {assign var=mlmr_simple_category_enabled value=false}
    {assign var=mlmr_simple_category_subheading value=''}
    {assign var=mlmr_simple_category_intro value=''}


    {if isset($category.id)}


      {* ===================================================
         PLAIN BEARING BLOCKS — FAMILY 57
         =================================================== *}

      {if $category.id == 57}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Reliable, compact blocks for control lines, tackles and general deck hardware'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén and Harken plain bearing blocks for dependable line handling in control systems, tackles and general deck applications. Choose the block size and configuration that best suits your line diameter, load and installation.'}


      {elseif $category.id == 75}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact 16/20 mm plain-bearing blocks for lightweight control-line systems'}
        {assign var=mlmr_simple_category_intro value='Seldén 16 mm and 20 mm plain-bearing blocks provide compact, straightforward line handling for lighter control-line and deck-hardware applications.'}


      {elseif $category.id == 76}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact 40 mm Seldén plain-bearing blocks for dependable everyday line handling'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 40 mm plain-bearing blocks for control lines, tackles and deck systems where compact dimensions and reliable operation are important.'}


      {elseif $category.id == 77}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Versatile 50 mm Seldén plain-bearing blocks for yacht control systems'}
        {assign var=mlmr_simple_category_intro value='Seldén 50 mm plain-bearing blocks offer a practical size for a wide range of yacht control-line and tackle arrangements.'}


      {elseif $category.id == 78}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Robust 60 mm Seldén plain-bearing blocks for general yacht applications'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 60 mm plain-bearing blocks for reliable line handling in larger control systems, tackles and deck-hardware arrangements.'}


      {elseif $category.id == 79}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='70 mm Seldén plain-bearing blocks for larger control-line and tackle systems'}
        {assign var=mlmr_simple_category_intro value='Seldén 70 mm plain-bearing blocks provide a larger sheave option for yacht line-handling systems requiring greater capacity while retaining a simple, dependable design.'}


      {elseif $category.id == 80}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='80 mm Seldén plain-bearing blocks for substantial yacht line-handling loads'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 80 mm plain-bearing blocks for larger yacht control systems and tackles where a substantial, reliable block is required.'}


      {elseif $category.id == 81}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='100 mm Seldén plain-bearing blocks for larger yacht deck systems'}
        {assign var=mlmr_simple_category_intro value='Seldén 100 mm plain-bearing blocks provide a large-format option for substantial line-handling and tackle applications on larger yachts.'}


      {elseif $category.id == 128}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact 45 mm Harken Element blocks for straightforward, dependable line handling'}
        {assign var=mlmr_simple_category_intro value='Browse Harken 45 mm Element blocks for compact control-line and deck-hardware applications where simple, durable construction is preferred.'}


      {elseif $category.id == 129}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Versatile 60 mm Harken Element blocks for yacht control lines and tackles'}
        {assign var=mlmr_simple_category_intro value='Harken 60 mm Element blocks provide robust, straightforward line handling for a broad range of yacht control systems and tackle arrangements.'}


      {elseif $category.id == 130}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='80 mm Harken Element blocks for larger yacht line-handling systems'}
        {assign var=mlmr_simple_category_intro value='Browse Harken 80 mm Element blocks for larger control-line and tackle applications where durable, uncomplicated hardware is required.'}


      {* ===================================================
         ROLLER BEARING BLOCKS — FAMILY 58
         =================================================== *}

      {elseif $category.id == 58}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Smooth roller-bearing blocks for efficient line handling under higher loads'}
        {assign var=mlmr_simple_category_intro value='Seldén roller-bearing blocks combine smooth operation with good load capacity for sheets, control lines and yacht deck systems where reduced friction is important.'}


      {elseif $category.id == 82}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='60 mm roller-bearing blocks for smooth, efficient yacht line handling'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 60 mm roller-bearing blocks for sheets and control systems where smooth running and efficient load handling are important.'}


      {elseif $category.id == 83}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='80 mm roller-bearing blocks for smooth line handling on larger yacht systems'}
        {assign var=mlmr_simple_category_intro value='Seldén 80 mm roller-bearing blocks provide smooth, efficient line handling for larger sheet and control systems where reduced friction and reliable operation are required.'}


      {elseif $category.id == 84}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='100 mm roller-bearing blocks for substantial yacht sheet and control loads'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 100 mm roller-bearing blocks for larger yacht line-handling systems requiring smooth operation and increased working capacity.'}


      {elseif $category.id == 85}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='130 mm roller-bearing blocks for large-yacht line-handling systems'}
        {assign var=mlmr_simple_category_intro value='Seldén 130 mm roller-bearing blocks provide a large-format solution for substantial sheet and control-line applications on larger yachts.'}


      {* ===================================================
         BALL BEARING BLOCKS — FAMILY 59
         =================================================== *}

      {elseif $category.id == 59}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Low-friction ball-bearing blocks for fast-running sheets and control lines'}
        {assign var=mlmr_simple_category_intro value='Seldén ball-bearing blocks are designed for low-friction operation where sheets and control lines need to run freely and respond quickly.'}


      {elseif $category.id == 86}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact 20 mm ball-bearing blocks for responsive lightweight control systems'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 20 mm ball-bearing blocks for small, fast-running control lines where compact dimensions and low friction are important.'}


      {elseif $category.id == 87}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Soft-attachment ball-bearing blocks for lightweight, flexible rigging layouts'}
        {assign var=mlmr_simple_category_intro value='Seldén soft-attachment ball-bearing blocks combine low-friction line handling with flexible attachment options for modern control-line and deck layouts.'}


      {elseif $category.id == 88}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='30 mm ball-bearing blocks for smooth and responsive control-line systems'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 30 mm ball-bearing blocks for compact yacht and dinghy control systems requiring smooth, low-friction movement.'}


      {elseif $category.id == 90}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='40 mm ball-bearing blocks for efficient sheets and yacht control lines'}
        {assign var=mlmr_simple_category_intro value='Seldén 40 mm ball-bearing blocks provide smooth-running line handling for a wide range of sheet and control-line applications.'}


      {elseif $category.id == 92}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='60 mm ball-bearing blocks for larger low-friction yacht control systems'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén 60 mm ball-bearing blocks for larger sheet and control-line systems where smooth operation and reduced friction are important.'}


      {elseif $category.id == 93}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Heavy-duty 60 mm ball-bearing blocks for higher-load applications'}
        {assign var=mlmr_simple_category_intro value='Seldén heavy-duty 60 mm ball-bearing blocks combine low-friction operation with a more substantial format for demanding yacht line-handling applications.'}


      {* ===================================================
         RATCHET BLOCKS — FAMILY 62
         =================================================== *}

      {elseif $category.id == 62}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Controlled sheet handling with dependable ratchet grip under load'}
        {assign var=mlmr_simple_category_intro value='Ratchet blocks add controlled resistance to loaded sheets while allowing easier adjustment, making them particularly useful for frequently trimmed sail-control systems.'}


      {elseif $category.id == 94}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='45 mm automatic ratchet blocks for responsive sheet control'}
        {assign var=mlmr_simple_category_intro value='Automatic ratchet blocks provide additional holding assistance when line load increases while retaining responsive sheet handling during adjustment.'}


      {elseif $category.id == 95}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='60 mm manual ratchet blocks for controlled sheet handling under load'}
        {assign var=mlmr_simple_category_intro value='Manual 60 mm ratchet blocks provide positive, selectable resistance for sheet systems where the sailor wants direct control over ratchet operation.'}


      {elseif $category.id == 96}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='R60 ratchet blocks for dependable grip and easier sheet control'}
        {assign var=mlmr_simple_category_intro value='Browse R60 ratchet blocks for sail-control systems where additional grip helps reduce effort while maintaining responsive sheet adjustment.'}


      {* ===================================================
         HIGH LOAD BLOCKS — FAMILY 61
         =================================================== *}

      {elseif $category.id == 61}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact high-load blocks for demanding rigging and deck applications'}
        {assign var=mlmr_simple_category_intro value='Seldén high-load blocks provide strong, compact line handling for yacht applications where working loads exceed those of standard control-line hardware.'}


      {elseif $category.id == 97}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Plain-bearing high-load blocks from 45–130 mm for demanding yacht systems'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén plain-bearing high-load blocks across a wide range of sizes for substantial yacht control, tackle and deck-hardware applications.'}


      {elseif $category.id == 98}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact 25 mm ball-bearing high-load blocks for demanding control systems'}
        {assign var=mlmr_simple_category_intro value='Seldén 25 mm ball-bearing high-load blocks combine compact dimensions, low-friction movement and increased load capability for demanding control-line applications.'}


      {* ===================================================
         CLEATS / ORGANISERS / LEADS / TACKLES / SWIVELS
         =================================================== *}

      {elseif $category.id == 68}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Lead multiple control lines cleanly aft with compact Seldén deck organisers'}
        {assign var=mlmr_simple_category_intro value='Deck organisers route halyards and control lines neatly from the mast area towards cockpit clutches and winches. Select the number of sheaves and capacity to suit your yacht and deck layout.'}


      {elseif $category.id == 66}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Secure, quick-release line control with Seldén cam cleats and accessories'}
        {assign var=mlmr_simple_category_intro value='Seldén cam cleats provide fast, positive rope holding while allowing a control line to be released immediately when required.'}


      {elseif $category.id == 67}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact rope cleats for simple, reliable line control on deck and in the cockpit'}
        {assign var=mlmr_simple_category_intro value='Browse compact valley and clam-style cleats for securing control lines quickly with simple, dependable hardware.'}


      {elseif $category.id == 70}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Guide sheets and control lines cleanly with durable fairleads and sheet leads'}
        {assign var=mlmr_simple_category_intro value='Seldén fairleads and sheet leads help maintain a clean line path, control lead angles and reduce unnecessary rope movement across the deck or cockpit.'}


      {elseif $category.id == 71}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Practical tackle systems for lifting, tensioning and temporary control'}
        {assign var=mlmr_simple_category_intro value='Seldén tackle and Handy Billy systems provide portable mechanical advantage for lifting, tensioning and adjustment around the yacht.'}


      {elseif $category.id == 103}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact swivels for clean alignment and reliable movement in control systems'}
        {assign var=mlmr_simple_category_intro value='Seldén swivels allow blocks, cleats and control hardware to align naturally with changing line directions, helping create cleaner and more efficient deck-control arrangements.'}


      {* ===================================================
         TRACKS & TRAVELLERS — FAMILY 8
         =================================================== *}

      {elseif $category.id == 8}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Low-friction Seldén track and traveller systems for precise sail control'}
        {assign var=mlmr_simple_category_intro value='Seldén tracks and travellers provide smooth, adjustable sail-control systems for dinghies, keelboats and yachts. Choose the system size and arrangement according to yacht size, sailing loads and application.'}


      {elseif $category.id == 64}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Self-tacking track systems for easier headsail handling and cleaner manoeuvres'}
        {assign var=mlmr_simple_category_intro value='Seldén self-tacking systems simplify headsail handling by allowing the sail to transfer automatically during a tack, reducing sheet handling and making short-handed sailing easier.'}


      {elseif $category.id == 65}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Seldén track systems and fittings for adjustable sail-control installations'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén track systems, travellers and associated fittings for mainsheet, genoa and other adjustable sail-control applications.'}


      {elseif $category.id == 99}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Compact System 15 track hardware for dinghies, keelboats and light control applications'}
        {assign var=mlmr_simple_category_intro value='Seldén System 15 provides compact track, traveller and fitting options for lighter sail-control applications where low weight and smooth adjustment are important.'}


      {elseif $category.id == 100}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Versatile System 22 track and traveller hardware for keelboats and yachts'}
        {assign var=mlmr_simple_category_intro value='Seldén System 22 combines manageable dimensions with increased capacity for mainsheet travellers and other adjustable deck systems.'}


      {elseif $category.id == 101}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Higher-capacity System 30 track systems for larger yacht sail-control loads'}
        {assign var=mlmr_simple_category_intro value='Seldén System 30 track and traveller hardware provides smooth adjustment and robust fittings for larger yacht sail-control installations.'}


      {elseif $category.id == 102}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Heavy-duty System 42 track systems for high-load yacht applications'}
        {assign var=mlmr_simple_category_intro value='Seldén System 42 provides heavy-duty track and traveller components for larger yachts and applications requiring greater working capacity.'}


      {* ===================================================
         SAIL HARDWARE — FAMILY 15
         =================================================== *}

      {elseif $category.id == 15}

        {assign var=mlmr_simple_category_enabled value=true}
        {assign var=mlmr_simple_category_subheading value='Seldén sail hardware for mainsail handling, batten systems and sail attachment'}
        {assign var=mlmr_simple_category_intro value='Browse Seldén sail hardware for mainsail handling and attachment, including batten cars, sliders, receptacles, headboard fittings and associated components.'}

      {/if}

    {/if}



    {* =====================================================
       MLMR_CATEGORY_BATCH_V3_RECURSIVE_115

       Seven complete recursive families:
       10  Rigging Hardware
       24  Mast Parts & Spares
       13  Booms & Spares
       5   Dinghy Spars & Rig Packs
       131 Furlex Spare Parts
       14  Downwind Kit
       122 RS Elite Spares

       Existing adaptive MORE / LESS logic applies.
       ===================================================== *}


    {if isset($category.id) && !$mlmr_simple_category_enabled}


      {* ===================================================
         ROOT 10 — RIGGING HARDWARE
         =================================================== *}

      {if $category.id == 10}

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Yacht and dinghy rigging hardware for reliable standing and running rigging installations'}

        {assign var=mlmr_simple_category_intro value='Browse rigging screws, wire terminals, toggles, shackles, guard-wire fittings and associated yacht rigging hardware. We supply professional-grade components for new rigging, replacement work and ongoing maintenance.'}


      {elseif
          $category.id == 33 ||
          $category.id == 34 ||
          $category.id == 35 ||
          $category.id == 36 ||
          $category.id == 37 ||
          $category.id == 38 ||
          $category.id == 39 ||
          $category.id == 73 ||
          $category.id == 125 ||
          $category.id == 126 ||
          $category.id == 127
      }

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Professional rigging fittings for dependable yacht and dinghy rigging systems'}

        {assign var=mlmr_simple_category_intro value="Browse {$category.name} for standing rigging, running rigging and deck-hardware installations. Martin Leaning Masts & Rigging can help identify the correct fitting, size and arrangement for replacement or new-build work."}


      {* ===================================================
         ROOT 24 — MAST PARTS & SPARES
         =================================================== *}

      {elseif $category.id == 24}

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Genuine Seldén mast parts and fittings for repair, maintenance and refit projects'}

        {assign var=mlmr_simple_category_intro value='Browse mast fittings and replacement components including headboxes, deck rings, mast bases, forestay fittings, halyard-routing hardware, goosenecks, spreader ends and dinghy mast spares.'}


      {elseif
          $category.id == 25 ||
          $category.id == 26 ||
          $category.id == 27 ||
          $category.id == 28 ||
          $category.id == 29 ||
          $category.id == 30 ||
          $category.id == 31 ||
          $category.id == 74 ||
          $category.id == 114 ||
          $category.id == 115 ||
          $category.id == 117
      }

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Genuine Seldén mast fittings and replacement parts for repair and refit'}

        {assign var=mlmr_simple_category_intro value="Browse {$category.name} for Seldén mast repair, servicing and refit work. We can help identify compatible components and replacement parts for yacht and dinghy spars."}


      {* ===================================================
         ROOT 13 — BOOMS
         =================================================== *}

      {elseif $category.id == 13}

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Yacht and dinghy booms, replacement systems and genuine Seldén boom spares'}

        {assign var=mlmr_simple_category_intro value='Browse aluminium and carbon yacht booms, dinghy booms and genuine replacement components. Martin Leaning Masts & Rigging can help specify complete boom systems or identify the correct spare parts for repair and refit.'}


      {elseif
          $category.id == 18 ||
          $category.id == 19 ||
          $category.id == 20 ||
          $category.id == 32 ||
          $category.id == 116
      }

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Seldén boom systems and spares for reliable mainsail handling'}

        {assign var=mlmr_simple_category_intro value="Browse {$category.name} for yacht and dinghy boom installations, replacements and repairs. We can help identify the correct boom or genuine spare components for your existing spar system."}


      {* ===================================================
         ROOT 5 — DINGHY SPARS & RIG PACKS
         =================================================== *}

      {elseif $category.id == 5}

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Class-specific Seldén dinghy masts, booms, poles and complete rig packs'}

        {assign var=mlmr_simple_category_intro value='Find class-specific Seldén dinghy spars and rigging packages, including masts, booms, spinnaker poles and complete rig packs. Select your dinghy class to see compatible equipment and replacement options.'}


      {elseif
          $category.id >= 187 &&
          $category.id <= 224
      }

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value="Class-specific Seldén spars and rigging equipment for the {$category.name}"}

        {assign var=mlmr_simple_category_intro value="Browse Seldén masts, booms, poles, rig packs and compatible spar equipment for the {$category.name}. Class-specific products make it easier to identify the correct replacement or complete rigging package."}


      {* ===================================================
         ROOT 131 — FURLEX SPARES
         =================================================== *}

      {elseif $category.id == 131}

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Genuine Seldén Furlex spare parts organised by furler model'}

        {assign var=mlmr_simple_category_intro value='Find genuine spare parts for current and earlier Seldén Furlex systems, including manual, electric, through-deck and hydraulic furlers. Select your Furlex model to identify compatible service and replacement components.'}


      {elseif
          $category.id == 133 ||
          $category.id == 134 ||
          $category.id == 135 ||
          $category.id == 136 ||
          $category.id == 137 ||
          $category.id == 138 ||
          $category.id == 139 ||
          $category.id == 140 ||
          $category.id == 141 ||
          $category.id == 142 ||
          $category.id == 143 ||
          $category.id == 144 ||
          $category.id == 145 ||
          $category.id == 146 ||
          $category.id == 147 ||
          $category.id == 150 ||
          $category.id == 151 ||
          $category.id == 152 ||
          $category.id == 153 ||
          $category.id == 154 ||
          $category.id == 155 ||
          $category.id == 156 ||
          $category.id == 157 ||
          $category.id == 158 ||
          $category.id == 159 ||
          $category.id == 160 ||
          $category.id == 161 ||
          $category.id == 162 ||
          $category.id == 163 ||
          $category.id == 164
      }

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Genuine Seldén Furlex service and replacement components'}

        {assign var=mlmr_simple_category_intro value="Browse genuine replacement parts for {$category.name}. Use the model-specific parts range to identify service components, replacement fittings and hardware for maintaining or repairing your Furlex system."}


      {* ===================================================
         ROOT 14 — DOWNWIND KIT
         =================================================== *}

      {elseif $category.id == 14}

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Spinnaker, gennaker and Code Zero handling equipment for easier downwind sailing'}

        {assign var=mlmr_simple_category_intro value='Browse Seldén spinnaker poles, bowsprits, downwind furlers, pole fittings and associated sail-handling hardware for cruising and performance yachts. We can help specify the correct system for your sail plan and deck arrangement.'}


      {elseif
          $category.id == 45 ||
          $category.id == 46 ||
          $category.id == 47 ||
          $category.id == 48 ||
          $category.id == 49 ||
          $category.id == 50 ||
          $category.id == 51 ||
          $category.id == 52 ||
          $category.id == 53 ||
          $category.id == 54 ||
          $category.id == 55 ||
          $category.id == 118 ||
          $category.id == 166
      }

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='Seldén downwind sail-handling equipment for reliable spinnaker and gennaker control'}

        {assign var=mlmr_simple_category_intro value="Browse {$category.name} for spinnaker, gennaker and Code Zero handling systems. We can help identify compatible equipment, fittings and replacement parts for your yacht or dinghy."}


      {* ===================================================
         ROOT 122 — RS ELITE
         =================================================== *}

      {elseif $category.id == 122}

        {assign var=mlmr_simple_category_enabled value=true}

        {assign var=mlmr_simple_category_subheading value='RS Elite one-design spares and replacement sailing hardware'}

        {assign var=mlmr_simple_category_intro value='Browse replacement parts and sailing hardware for the RS Elite one-design keelboat. Find class-specific components for maintenance, repair and ongoing race preparation.'}

      {/if}


    {/if}


{* MLMR_MOORING_CLUTCHES_EXISTING_FAMILY_V2 *}
{if isset($category.id) && $category.id == 226}
  {assign var=mlmr_simple_category_enabled value=true}
  {assign var=mlmr_simple_category_subheading value='Secure mooring for cruising yachts and marina berths'}
  {assign var=mlmr_simple_category_intro value='Explore mooring warps, bridles and strops tailored to your yacht and berth.'}
{/if}
{if isset($category.id) && $category.id == 227}
  {assign var=mlmr_simple_category_enabled value=true}
  {assign var=mlmr_simple_category_subheading value='Mooring ropes made to your required length and specification'}
  {assign var=mlmr_simple_category_intro value='Choose rope diameter, finished length and suitable end fittings for your mooring warps.'}
{/if}
{if isset($category.id) && $category.id == 228}
  {assign var=mlmr_simple_category_enabled value=true}
  {assign var=mlmr_simple_category_subheading value='Custom three-leg mooring bridles'}
  {assign var=mlmr_simple_category_intro value='Three equal-length legs with thimble-ended connections for your mooring arrangement.'}
{/if}
{if isset($category.id) && $category.id == 229}
  {assign var=mlmr_simple_category_enabled value=true}
  {assign var=mlmr_simple_category_subheading value='Custom multiplait mooring strops'}
  {assign var=mlmr_simple_category_intro value='Made-to-measure multiplait strops for secure mooring connections.'}
{/if}
{if isset($category.id) && $category.id == 230}
  {assign var=mlmr_simple_category_enabled value=true}
  {assign var=mlmr_simple_category_subheading value='Spinlock XAS and XTS rope clutches'}
  {assign var=mlmr_simple_category_intro value='Choose single, double or triple clutches to suit your halyard, reefing and control-line diameters.'}
{/if}
{* END MLMR_MOORING_CLUTCHES_EXISTING_FAMILY_V2 *}
    {if $mlmr_simple_category_enabled}

      <p class="mlmr-category-standard-subheading-v1 mlmr-simple-category-subheading-v1">
        {$mlmr_simple_category_subheading|escape:'html':'UTF-8'}
      </p>

    {/if}


    {if $mlmr_category_standard_enabled}

      <p class="mlmr-category-standard-subheading-v1">
        {$mlmr_category_standard_subheading|escape:'html':'UTF-8'}
      </p>

    {/if}

{* MLMR_FURLING_FAMILY_DESIGN_V1 *}

    {assign var=mlmr_furling_subheading value=''}
    {assign var=mlmr_furling_intro value=''}

    {if isset($category.id)}

      {if $category.id == 9}

        {assign var=mlmr_furling_subheading value='Headsail furling systems for cruising yachts, performance yachts and refit projects'}

        {assign var=mlmr_furling_intro value='Choose from premium yacht headsail furling and reefing systems from Seldén Furlex and Harken MKIV Ocean. Whether you are replacing an existing furler, fitting a new forestay or upgrading to electric or hydraulic operation, the correct system depends on your yacht, forestay specification, sail plan and installation arrangement.'}

      {elseif $category.id == 104}

        {assign var=mlmr_furling_subheading value='Lightweight jib furling for dinghies, keelboats and small multihulls'}

        {assign var=mlmr_furling_intro value='Seldén Furlex 20S, 30S and 40S provide lightweight jib furling for smaller sailing boats, using the forestay itself as the furling axis for a simple, compact installation.'}

      {elseif $category.id == 105}

        {assign var=mlmr_furling_subheading value='Compact furling and reefing for 18–26 ft yachts with 4–5 mm forestays'}

        {assign var=mlmr_furling_intro value='Furlex 50S combines compact dimensions with a proper luff extrusion and reefing capability, making it well suited to smaller yachts using 4 mm or 5 mm forestays.'}

      {elseif $category.id == 106}

        {assign var=mlmr_furling_subheading value='Complete Furlex systems matched to yachts from 22–60 ft'}

        {assign var=mlmr_furling_intro value='Compare Furlex 104S, 204S, 304S and 404S systems by forestay diameter and yacht size, then select a complete furling system matched to your yacht and installation.'}

      {elseif $category.id == 107}

        {assign var=mlmr_furling_subheading value='Push-button headsail furling for easier short-handed sailing'}

        {assign var=mlmr_furling_intro value='Seldén Furlex Electric provides powered headsail furling and reefing with push-button control, reducing manual effort and making sail handling easier for short-handed crews.'}

      {elseif $category.id == 119}

        {assign var=mlmr_furling_subheading value='Upgrade compatible Furlex systems to powered furling without replacing the complete installation'}

        {assign var=mlmr_furling_intro value='Seldén Furlex Electric retrofit kits convert compatible manual Furlex systems to powered operation, allowing easier sail handling while retaining suitable parts of the existing furling installation.'}

      {elseif $category.id == 108}

        {assign var=mlmr_furling_subheading value='Below-deck furling for a cleaner foredeck and lower headsail tack'}

        {assign var=mlmr_furling_intro value='Seldén Furlex TD places the furling drum below deck, reducing equipment above deck and creating a cleaner foredeck while retaining dependable manual Furlex operation.'}

      {elseif $category.id == 121}

        {assign var=mlmr_furling_subheading value='Push-button electric furling with the drive concealed below deck'}

        {assign var=mlmr_furling_intro value='Seldén Furlex TDE combines electric headsail furling with a through-deck installation, providing powered sail handling while keeping the drive below deck.'}

      {elseif $category.id == 120}

        {assign var=mlmr_furling_subheading value='Hydraulic headsail furling for larger yachts and higher sailing loads'}

        {assign var=mlmr_furling_intro value='Seldén Furlex Hydraulic provides cockpit-controlled powered headsail furling for larger yacht installations, with the hydraulic drive selected to suit the forestay and expected sailing loads.'}

      {elseif $category.id == 124}

        {assign var=mlmr_furling_subheading value='Reliable cruising furling with race-proven Harken engineering'}

        {assign var=mlmr_furling_intro value='Harken MKIV Ocean combines proven Harken furling engineering with cruising-focused reliability, providing dependable headsail handling with straightforward operation and servicing.'}

      {/if}

    {/if}

    {if $mlmr_furling_subheading}
      <p class="mlmr-category-subheading-v1">
        {$mlmr_furling_subheading|escape:'html':'UTF-8'}
      </p>
    {/if}




{* MLMR_RUNNING_HALYARDS_R50_1: category 185 selector only, no JS or measurement duplicate *}
{if isset($category.id) && $category.id == 185}
  <section class="mlmr-r50-halyards" aria-labelledby="mlmr-r50-choose">
    <h2 id="mlmr-r50-choose">Choose your halyard</h2>
    <div class="mlmr-r50-halyards__cards">
      <a class="mlmr-r50-halyards__card" href="{$urls.base_url}running-rigging/1876-marlow-ocean-double-braid-halyards.html">
        <span class="mlmr-r50-halyards__photo"><img src="{$urls.base_url}img/p/2/7/0/9/2709-small_default2x.jpg" width="84" height="84" alt="Marlow Blue Ocean Doublebraid rope" loading="lazy" decoding="async"></span>
        <span class="mlmr-r50-halyards__copy"><span class="mlmr-r50-halyards__tier">Cruising</span><strong>Marlow Blue Ocean</strong><span class="mlmr-r50-halyards__detail">Recycled polyester double braid. Durable, easy to handle and good value for everyday cruising.</span><span class="mlmr-r50-halyards__cta">Shop cruising <span aria-hidden="true">&rarr;</span></span></span>
      </a>
      <a class="mlmr-r50-halyards__card mlmr-r50-halyards__card--upgrade" href="{$urls.base_url}running-rigging/2021-marlow-D2-club-halyards.html">
        <span class="mlmr-r50-halyards__photo"><img src="{$urls.base_url}img/p/2/9/7/9/2979-small_default2x.jpg" width="84" height="84" alt="Marlow D2 Club rope" loading="lazy" decoding="async"></span>
        <span class="mlmr-r50-halyards__copy"><span class="mlmr-r50-halyards__tier">Performance cruising</span><strong>Marlow D2 Club</strong><span class="mlmr-r50-halyards__detail">Dyneema SK75 blended core for lower stretch and improved sail control in club racing and cruising.</span><span class="mlmr-r50-halyards__cta">Recommended upgrade <span aria-hidden="true">&rarr;</span></span></span>
      </a>
      <a class="mlmr-r50-halyards__card" href="{$urls.base_url}running-rigging/1270-racing-dyneema-halyards.html">
        <span class="mlmr-r50-halyards__photo"><img src="{$urls.base_url}img/p/2/0/8/2/2082-small_default2x.jpg" width="84" height="84" alt="Custom Dyneema SK78 halyard" loading="lazy" decoding="async"></span>
        <span class="mlmr-r50-halyards__copy"><span class="mlmr-r50-halyards__tier">Performance</span><strong>Custom Dyneema SK78</strong><span class="mlmr-r50-halyards__detail">High-strength, low-stretch halyards for performance sailing and racing, with professional terminations.</span><span class="mlmr-r50-halyards__cta">Shop performance <span aria-hidden="true">&rarr;</span></span></span>
      </a>
    </div>
  </section>
{/if}
{* END MLMR_RUNNING_HALYARDS_R50_1 HALYARDS *}

{* MLMR_R50_6_SHEETS: three existing ropes, reused R50 halyard-card styles; no additional measurement system *}
{if isset($category.id) && $category.id == 186}
  <section class="mlmr-r50-sheets mlmr-r50-halyards" aria-labelledby="mlmr-r506-sheets-heading">
    <h2 id="mlmr-r506-sheets-heading">Choose your yacht sheets</h2>
    <div class="mlmr-r50-halyards__cards">
      <a class="mlmr-r50-halyards__card" href="{$urls.base_url}running-rigging/1876-marlow-ocean-double-braid-halyards.html">
        <span class="mlmr-r50-halyards__photo"><img src="{$urls.base_url}img/p/2/7/0/9/2709-small_default2x.jpg" width="84" height="84" alt="Marlow Blue Ocean Doublebraid rope" loading="lazy" decoding="async"></span>
        <span class="mlmr-r50-halyards__copy"><span class="mlmr-r50-halyards__tier">Cruising</span><strong>Marlow Blue Ocean</strong><span class="mlmr-r50-halyards__detail">Durable recycled polyester double braid with comfortable handling for everyday yacht sheets.</span><span class="mlmr-r50-halyards__cta">Shop cruising <span aria-hidden="true">&rarr;</span></span></span>
      </a>
      <a class="mlmr-r50-halyards__card mlmr-r50-halyards__card--upgrade" href="{$urls.base_url}running-rigging/2021-marlow-D2-club-halyards.html">
        <span class="mlmr-r50-halyards__photo"><img src="{$urls.base_url}img/p/2/9/7/9/2979-small_default2x.jpg" width="84" height="84" alt="Marlow D2 Club rope" loading="lazy" decoding="async"></span>
        <span class="mlmr-r50-halyards__copy"><span class="mlmr-r50-halyards__tier">Performance cruising</span><strong>Marlow D2 Club</strong><span class="mlmr-r50-halyards__detail">Lower-stretch SK75 blended core for improved sail control. Check suitability for your deck hardware.</span><span class="mlmr-r50-halyards__cta">Recommended upgrade <span aria-hidden="true">&rarr;</span></span></span>
      </a>
      <a class="mlmr-r50-halyards__card" href="{$urls.base_url}running-rigging/1270-racing-dyneema-halyards.html">
        <span class="mlmr-r50-halyards__photo"><img src="{$urls.base_url}img/p/2/0/8/2/2082-small_default2x.jpg" width="84" height="84" alt="Custom Dyneema SK78 rope with professional termination" loading="lazy" decoding="async"></span>
        <span class="mlmr-r50-halyards__copy"><span class="mlmr-r50-halyards__tier">Performance</span><strong>Custom Dyneema SK78</strong><span class="mlmr-r50-halyards__detail">Premium low-stretch rope for performance sheet systems, with selectable professional terminations.</span><span class="mlmr-r50-halyards__cta">Shop performance <span aria-hidden="true">&rarr;</span></span></span>
      </a>
    </div>
    <p class="mlmr-r50-sheets__help">Not sure of the length, diameter or fittings? <a href="{$urls.base_url}content/528-how-to-measure-new-halyards-and-sheets">How to measure halyards and sheets</a> or <a href="{$urls.base_url}content/78-rigging-cost-enquiry">ask our riggers</a>.</p>
  </section>
{/if}
{* END MLMR_R50_6_SHEETS *}


{if $category.description}
  {assign var=desc value=$category.description}
  {* MLMR_R50_6_CATEGORY11_HERO_RENDER_WRAPPER: display-only, no CMS/DB write. *}
  {if isset($category.id) && $category.id == 11}
    {assign var=desc value=$desc|replace:'<div class="mlmr_read_more_less"></div>':'</div><div class="mlmr_read_more_less"></div>'}
    {assign var=desc value='<div class="mlmr-rigging-choice-hero">'|cat:$desc}
  {/if}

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

  {* MLMR_CATEGORY_FURLING_DESIGN_V2 *}
  
  {* MLMR_SIMPLE_CATEGORY_ADAPTIVE_MORELESS_V2 *}

  {if $mlmr_simple_category_enabled}

    <div class="category-description mlmr-category-standard-content-v1 mlmr-simple-category-content-v1">

      <div class="mlmr-category-standard-intro-v1">
        <p>
          {$mlmr_simple_category_intro|escape:'html':'UTF-8'}
        </p>
      </div>

      {if $desc}

        <div
          class="mlmr-category-standard-toggle-row-v1 mlmr-simple-category-toggle-row-v2"
          hidden
        >

          <button
            type="button"
            class="toggle-description mlmr-toggle-description btn btn-primary mlmr-simple-category-toggle-v2"
            aria-controls="category-description-content"
            aria-expanded="false"
            data-more-label="MORE"
            data-less-label="LESS"
          >
            MORE
          </button>

        </div>

        <div
          id="category-description-content"
          class="description-content mlmr-category-standard-expanded-v1 mlmr-simple-category-expanded-v1"
        >
          {$desc nofilter}
        </div>

      {/if}

    </div>

  {elseif $mlmr_category_standard_enabled}

    <div class="category-description mlmr-category-standard-content-v1">

      <div class="mlmr-category-standard-intro-v1">
        <p>
          {$mlmr_category_standard_intro|escape:'html':'UTF-8'}
        </p>
      </div>

      <div class="mlmr-category-standard-toggle-row-v1">

        <button
          type="button"
          class="toggle-description mlmr-toggle-description btn btn-primary"
          aria-controls="category-description-content"
          aria-expanded="false"
          data-more-label="MORE"
          data-less-label="LESS"
        >
          MORE
        </button>

      </div>

      <div
        id="category-description-content"
        class="description-content mlmr-category-standard-expanded-v1 is-collapsed"
      >
        {$desc nofilter}
      </div>

    </div>

  {elseif isset($category.id) && (
      $category.id == 9 ||
      $category.id == 104 ||
      $category.id == 105 ||
      $category.id == 106 ||
      $category.id == 107 ||
      $category.id == 108 ||
      $category.id == 119 ||
      $category.id == 120 ||
      $category.id == 121 ||
      $category.id == 124
  )}

    <div class="category-description mlmr-category-furling-content-v2">

      <div class="mlmr-category-furling-intro-v2">
        <p>
          {$mlmr_furling_intro|escape:'html':'UTF-8'}
        </p>
      </div>

      {* MLMR_FURLING_FAMILY_REFINEMENT_V2 *}

      {if isset($category.id) && (
          $category.id == 107 ||
          $category.id == 119 ||
          $category.id == 121
      )}
        <div class="mlmr-furling-electric-service-v2">
          <div class="mlmr-furling-electric-service-v2__title">
            Complete Electric Furling Design &amp; Installation
          </div>

          <p>
            We can design the complete electric furling installation to suit your yacht,
            including the Furlex system or retrofit, control pack, power supply,
            forestay specification and terminations, then supply and install the
            complete system.
          </p>
        </div>
      {/if}

      <div class="mlmr-category-furling-toggle-row-v2">
        <button
          type="button"
          class="toggle-description mlmr-toggle-description btn btn-primary"
          aria-controls="category-description-content"
          aria-expanded="false"
          data-more-label="MORE"
          data-less-label="LESS"
        >
          MORE
        </button>
      </div>

      <div
        id="category-description-content"
        class="description-content mlmr-category-furling-expanded-v2 is-collapsed"
      >
        {$desc nofilter}
      </div>

    </div>

  {elseif $mlmr_mast_full_description}
    <div class="category-description mlmr-mast-category-description">
      {$desc nofilter}
    </div>
  {elseif $desc_length <= 600 && !$mlmr_has_read_more_marker && !(isset($category.id) && $category.id == 9)}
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
        {* MLMR_STANDING_R503_YACHT_JOURNEY: inject before the one CMS hero closing tag on category 113 only *}
        {if isset($category.id) && $category.id == 113}
          {assign var=mlmr_standing_r503_package value='<div class="mlmr-rigging-choice-hero__package mlmr-standing-r503__package"><div><strong>Know your yacht but not your standing rigging specification?</strong><span>Select the manufacturer and model for indicative rigging specifications and replacement costs. Confirm actual fitted equipment before ordering.</span></div><a href="/content/434-rigging-cost-guide" class="btn mlmr-rigging-choice-card__secondary">Find Your Yacht</a></div>'}
          {assign var=mlmr_standing_r503_hero_close value=$mlmr_standing_r503_package|cat:'</section>'}
          {$desc|replace:'</section>':$mlmr_standing_r503_hero_close nofilter}
        {else}
          {$desc nofilter}
        {/if}
        {* END MLMR_STANDING_R503_YACHT_JOURNEY *}
      </div>

      {* MLMR_RIGGING_SINGLE_TOGGLE_SOURCE_V7
         Categories 11 and 113 use the dedicated MLMR
         lower-editorial MORE / LESS control instead.
         Do not render the legacy whole-description toggle. *}

      {if !isset($category.id) || ($category.id != 11 && $category.id != 113)}
        <button type="button"
                class="toggle-description mlmr-toggle-description btn btn-link"
                aria-controls="category-description-content"
                aria-expanded="false"
                data-more-label="{if isset($category.id) && $category.id == 9}MORE{else}Read More{/if}"
                data-less-label="{if isset($category.id) && $category.id == 9}LESS{else}Read Less{/if}">
          {if isset($category.id) && $category.id == 9}MORE{else}Read More{/if}
        </button>
      {/if}
    </div>
  {/if}
{/if}

{* MLMR_R622_PAGE_COPY_ADMIN_V1: editorial strings saved in MLMR Rigging Package admin. *}
{if isset($category.id) && $category.id == 11}
  <section class="mlmr-r50-running-nav" aria-labelledby="mlmr-r50-running-nav-title">
    <div class="mlmr-r50-running-nav__top">
      <div><h2 id="mlmr-r50-running-nav-title">{$mlmr_rp_copy.nav_heading|escape:'htmlall':'UTF-8'}</h2><p>{$mlmr_rp_copy.nav_intro|escape:'htmlall':'UTF-8'}</p></div>
      <a class="mlmr-r50-running-nav__measure" href="{$mlmr_rp_copy.nav_measure_url|escape:'htmlall':'UTF-8'}">{$mlmr_rp_copy.nav_measure_label|escape:'htmlall':'UTF-8'} <span aria-hidden="true">&rarr;</span></a>
    </div>
    <div class="mlmr-r50-running-nav__cards">
      <a class="mlmr-r50-running-nav__card mlmr-r50-running-nav__card--halyards" href="{$mlmr_rp_copy.nav_halyards_url|escape:'htmlall':'UTF-8'}">
        <img src="{$urls.base_url}img/p/2/0/8/2/2082-small_default2x.jpg" width="116" height="116" alt="{$mlmr_rp_copy.nav_halyards_alt|escape:'htmlall':'UTF-8'}" loading="lazy" decoding="async">
        <span class="mlmr-r50-running-nav__copy"><small>{$mlmr_rp_copy.nav_halyards_eyebrow|escape:'htmlall':'UTF-8'}</small><strong>{$mlmr_rp_copy.nav_halyards_title|escape:'htmlall':'UTF-8'}</strong><span>{$mlmr_rp_copy.nav_halyards_body|escape:'htmlall':'UTF-8'}</span><b>{$mlmr_rp_copy.nav_halyards_cta|escape:'htmlall':'UTF-8'} <span aria-hidden="true">&rarr;</span></b></span>
      </a>
      <a class="mlmr-r50-running-nav__card mlmr-r50-running-nav__card--sheets" href="{$mlmr_rp_copy.nav_sheets_url|escape:'htmlall':'UTF-8'}">
        <img src="{$urls.base_url}img/p/2/7/0/9/2709-small_default2x.jpg" width="116" height="116" alt="{$mlmr_rp_copy.nav_sheets_alt|escape:'htmlall':'UTF-8'}" loading="lazy" decoding="async">
        <span class="mlmr-r50-running-nav__copy"><small>{$mlmr_rp_copy.nav_sheets_eyebrow|escape:'htmlall':'UTF-8'}</small><strong>{$mlmr_rp_copy.nav_sheets_title|escape:'htmlall':'UTF-8'}</strong><span>{$mlmr_rp_copy.nav_sheets_body|escape:'htmlall':'UTF-8'}</span><b>{$mlmr_rp_copy.nav_sheets_cta|escape:'htmlall':'UTF-8'} <span aria-hidden="true">&rarr;</span></b></span>
      </a>
      <a class="mlmr-r50-running-nav__card mlmr-r50-running-nav__card--packages" href="{$mlmr_rp_copy.nav_packs_url|escape:'htmlall':'UTF-8'}">
        <img src="{$urls.base_url}themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht-450.webp?v=20261123-r619" width="116" height="116" alt="{$mlmr_rp_copy.nav_packs_alt|escape:'htmlall':'UTF-8'}" loading="lazy" decoding="async">
        <span class="mlmr-r50-running-nav__copy"><small>{$mlmr_rp_copy.nav_packs_eyebrow|escape:'htmlall':'UTF-8'}</small><strong>{$mlmr_rp_copy.nav_packs_title|escape:'htmlall':'UTF-8'}</strong><span>{$mlmr_rp_copy.nav_packs_body|escape:'htmlall':'UTF-8'}</span><b>{$mlmr_rp_copy.nav_packs_cta|escape:'htmlall':'UTF-8'} <span aria-hidden="true">&rarr;</span></b></span>
      </a>
    </div>
  </section>
{/if}
{* END MLMR_R622_PAGE_COPY_ADMIN_V1 *}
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
    var moreLabel =
      button.getAttribute('data-more-label') || 'Read More';

    var lessLabel =
      button.getAttribute('data-less-label') || 'Read Less';

    button.textContent =
      isCollapsed ? moreLabel : lessLabel;
  });
})();
</script>
