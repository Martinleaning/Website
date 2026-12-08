{* MLMR R8.2: a single shared, server-rendered preferred-image selector.
   Explicit article image mapping from the audited CMS/image library; category fallbacks
   never identify an unrelated yacht as the model being researched. No product changes. *}
{assign var="mlmrR82Image" value=""}
{assign var="mlmrR82Alt" value=""}
{if !isset($product) && $page.page_name != 'product' && $page.meta.robots == 'index'}
  {if $page.page_name == 'index'}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/rigging-services-hero.png'}
    {assign var="mlmrR82Alt" value='Yacht rigger working aloft on a mast'}
  {elseif $page.page_name == 'module-mlmrriggingpackage-yachtpackage' || (isset($page.canonical) && $page.canonical == 'https://martinleaning.co.uk/running-rigging-packs')}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp'}
    {assign var="mlmrR82Alt" value='Examples of yacht halyards and sheets with different end fittings'}
  {elseif $page.page_name == 'cms' && isset($cms.id) && isset($cms.id_cms_category)}
    {if $cms.id == 6}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/rigging-services-hero.png'}
    {assign var="mlmrR82Alt" value='Yacht rigger working aloft on a mast'}
    {elseif $cms.id == 7}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/rig-inspect-300px.jpg'}
    {assign var="mlmrR82Alt" value='Yacht rig inspection with a rigger working aloft'}
    {elseif $cms.id == 21}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/CUT_LENGTH_WIRE%20.jpg'}
    {assign var="mlmrR82Alt" value='Rigging Bearing Points'}
    {elseif $cms.id == 22}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/DINGY%20RINGING%20MEASURE.png'}
    {assign var="mlmrR82Alt" value='DINGY%20RINGING%20MEASURE.png'}
    {elseif $cms.id == 23}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/DINGY%20RINGING%20MEASURE.png'}
    {assign var="mlmrR82Alt" value='DINGY%20RINGING%20MEASURE.png'}
    {elseif $cms.id == 24}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/GUARD%20RAIL%20MEASURE.png'}
    {assign var="mlmrR82Alt" value='Guard WIre Example'}
    {elseif $cms.id == 25}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/WIRES_MEASURE_%20BEARING_EDGE_1.jpg'}
    {assign var="mlmrR82Alt" value='Compacted Strand Measurement Advice'}
    {elseif $cms.id == 26}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/storm-stay-rubbing-on-spreader.jpg'}
    {assign var="mlmrR82Alt" value='Storm stay rubbing on spreader — original inspection photograph'}
    {elseif $cms.id == 66}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/halyard-splice-clearance.jpg'}
    {assign var="mlmrR82Alt" value='Halyard splice clearance — original inspection photograph'}
    {elseif $cms.id == 76}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/step1.webp'}
    {assign var="mlmrR82Alt" value='Sta-lok Step 1'}
    {elseif $cms.id == 79}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/bavaria-30-cruiser-halyard.jpg'}
    {assign var="mlmrR82Alt" value='bavaria 30 cruiser: main halyard splice — original inspection photograph'}
    {elseif $cms.id == 192}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/moody-34-divider.jpg'}
    {assign var="mlmrR82Alt" value='moody 34: masthead divider plate — original inspection photograph'}
    {elseif $cms.id == 203}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/hallberg-rassy-352-mast-join.jpg'}
    {assign var="mlmrR82Alt" value='hallberg rassy 352: mast section join — original inspection photograph'}
    {elseif $cms.id == 212}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/sigma-38-backing-plate.jpg'}
    {assign var="mlmrR82Alt" value='sigma 38: intermediate shroud backing plate — original inspection photograph'}
    {elseif $cms.id == 217}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/sadler-26-foil.jpg'}
    {assign var="mlmrR82Alt" value='sadler 26: furling foil contact — original inspection photograph'}
    {elseif $cms.id == 221}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/dehler-34-kicker.jpg'}
    {assign var="mlmrR82Alt" value='dehler 34: kicker bracket washers — original inspection photograph'}
    {elseif $cms.id == 434}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rigging-cost/rigging-hero-photo.png'}
    {assign var="mlmrR82Alt" value='Yacht mast and rigging viewed from the deck'}
    {elseif $cms.id == 516}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/mast-backing-plate-corrosion.jpg'}
    {assign var="mlmrR82Alt" value='Backing plate corrosion — original inspection photograph'}
    {elseif $cms.id == 519}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/masthead-sheave-assembly.jpg'}
    {assign var="mlmrR82Alt" value='Masthead sheave assembly'}
    {elseif $cms.id == 526}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/worn-kicker-washer.jpg'}
    {assign var="mlmrR82Alt" value='Worn kicker washer — original inspection photograph'}
    {elseif $cms.id == 529}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/reefing/single-line-reef-lines-v3.png'}
    {assign var="mlmrR82Alt" value='Seldén single-line reefing schematic showing blue first reef, red second reef and outhaul line positions'}
    {elseif $cms.id == 530}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rod-rigging/navtec-f220-stemball.webp'}
    {assign var="mlmrR82Alt" value='NAVTEC F220 Rod Stemball'}
    {elseif $cms.id == 536}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/mast-backing-plate-corrosion.jpg'}
    {assign var="mlmrR82Alt" value='Corrosion at mast backing plate'}
    {elseif $cms.id == 537}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/WIRES_MEASURE_%20BEARING_EDGE.jpg'}
    {assign var="mlmrR82Alt" value='Yacht Rigging Bearing Surfaces'}
    {elseif $cms.id == 538}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/storm-stay-rubbing-on-spreader.jpg'}
    {assign var="mlmrR82Alt" value='Storm stay rubbing on spreader — original inspection photograph'}
    {elseif $cms.id == 539}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/mast-backing-plate-corrosion.jpg'}
    {assign var="mlmrR82Alt" value='Backing plate corrosion — original inspection photograph'}
    {elseif $cms.id == 542}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/wear-through-spinnaker-halyard-outer-jacket.jpg'}
    {assign var="mlmrR82Alt" value='Wear through spinnaker halyard outer jacket'}
    {elseif $cms.id == 544}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/halyard-splice-clearance.jpg'}
    {assign var="mlmrR82Alt" value='Halyard splice clearance — original inspection photograph'}
    {elseif $cms.id == 546}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-r71-masthead-approved.webp'}
    {assign var="mlmrR82Alt" value='Masthead rig: labelled backstay, runners and checkstay to stern (left), and forestay, cutter stay, inner forestay and baby stay to bow (right)'}
    {elseif $cms.id == 548}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/gooseneck-wear.jpg'}
    {assign var="mlmrR82Alt" value='Gooseneck wear — original inspection photograph'}
    {elseif $cms.id == 549}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/gooseneck-wear.jpg'}
    {assign var="mlmrR82Alt" value='Gooseneck wear — original inspection photograph'}
    {elseif $cms.id == 550}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/cracked-spreader.jpg'}
    {assign var="mlmrR82Alt" value='Cracked spreader — original inspection photograph'}
    {elseif $cms.id == 551}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/mast-backing-plate-corrosion.jpg'}
    {assign var="mlmrR82Alt" value='Backing plate corrosion — original inspection photograph'}
    {elseif $cms.id == 552}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/worn-kicker-washer.jpg'}
    {assign var="mlmrR82Alt" value='Worn kicker washer — original inspection photograph'}
    {elseif $cms.id == 553}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/masthead-sheave-assembly.jpg'}
    {assign var="mlmrR82Alt" value='Masthead sheave assembly'}
    {elseif $cms.id == 554}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/crazed-steaming-light-lens-on-yacht-mast.jpg'}
    {assign var="mlmrR82Alt" value='Crazed steaming light lens on yacht mast'}
    {elseif $cms.id == 555}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/cracked-spreader.jpg'}
    {assign var="mlmrR82Alt" value='Cracked spreader — original inspection photograph'}
    {elseif $cms.id == 556}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/furling-system-gear-with-dirty-grease-and-apparent-damage.jpg'}
    {assign var="mlmrR82Alt" value='Furling system gear with dirty grease and apparent damage'}
    {elseif $cms.id == 557}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/storm-stay-rubbing-on-spreader.jpg'}
    {assign var="mlmrR82Alt" value='Storm stay rubbing on spreader — original inspection photograph'}
    {elseif $cms.id == 558}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/forestay-halyard-wrap.jpg'}
    {assign var="mlmrR82Alt" value='Upper furling assembly and forestay photographed during the inspection.'}
    {elseif $cms.id == 559}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/furler-foil-shackle-wear.jpg'}
    {assign var="mlmrR82Alt" value='Halyard attachment and foil at the reported contact area.'}
    {elseif $cms.id == 560}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/lazy-jack-block-wear.jpg'}
    {assign var="mlmrR82Alt" value='Lazy jack block at the mast during the inspection.'}
    {elseif $cms.id == 561}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/sail-entry-gate.jpg'}
    {assign var="mlmrR82Alt" value='Sail entry gate photographed on the mast.'}
    {elseif $cms.id == 562}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/mast-section-join.jpg'}
    {assign var="mlmrR82Alt" value='Mast section join and fasteners photographed during the inspection.'}
    {elseif $cms.id == 563}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/deck-winch.jpg'}
    {assign var="mlmrR82Alt" value='Deck winch from one of the reports; stiffness was recorded during the inspection, not diagnosed from the photograph.'}
    {elseif $cms.id == 564}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/shroud-coquille-mast-wall.jpg'}
    {assign var="mlmrR82Alt" value='Cap shroud attachment and adjacent mast wall from an inspection recording cracking.'}
    {elseif $cms.id == 566}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/priority-cracked-backing-plate.jpg'}
    {assign var="mlmrR82Alt" value='Small crack in a shroud backing plate.'}
    {elseif $cms.id == 567}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-mast-range-selden-yacht-v23.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative aluminium yacht mast and spreaders'}
    {elseif $cms.id == 568}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/aluminium-boom.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative aluminium yacht boom cutaway'}
    {elseif $cms.id == 569}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-mast-range-selden-yacht-v23.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative aluminium yacht mast and spreaders'}
    {elseif $cms.id == 570}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/rigging-services-hero.png'}
    {assign var="mlmrR82Alt" value='Yacht rigger working aloft on a mast'}
    {elseif $cms.id == 571}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/zspar-factory.webp'}
    {assign var="mlmrR82Alt" value='Aluminium mast sections in a spar manufacturing facility'}
    {elseif $cms.id == 572}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-mast-range-selden-yacht-v23.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative aluminium yacht mast and spreaders'}
    {elseif $cms.id == 573}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/mast-backing-plate-corrosion.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative mast backing plate corrosion from our rig inspection work'}
    {elseif $cms.id == 574}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/rigging-services-hero.png'}
    {assign var="mlmrR82Alt" value='Yacht rigger working aloft on a mast'}
    {elseif $cms.id == 575}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rig-inspections/mast-backing-plate-corrosion.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative mast backing plate corrosion from our rig inspection work'}
    {elseif $cms.id == 576}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/zspar-factory.webp'}
    {assign var="mlmrR82Alt" value='Illustrative Z-Spar mast manufacturing facility, not the specific replacement project'}
    {elseif $cms.id == 577}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-mast-range-selden-yacht-v23.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative aluminium yacht mast and spreaders'}
    {elseif $cms.id == 578}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/mast-replacement-projects/selden-furling-section.jpg'}
    {assign var="mlmrR82Alt" value='Seldén manufacturer illustration of an in-mast furling mast cross-section'}
    {/if}
    {if $mlmrR82Image == ''}
      {if $cms.id_cms_category == 7 || $cms.id_cms_category == 8 || $cms.id_cms_category == 9 || $cms.id_cms_category == 10 || $cms.id_cms_category == 11 || $cms.id_cms_category == 12 || $cms.id_cms_category == 13 || $cms.id_cms_category == 14 || $cms.id_cms_category == 15 || $cms.id_cms_category == 16 || $cms.id_cms_category == 17 || $cms.id_cms_category == 18 || $cms.id_cms_category == 19 || $cms.id_cms_category == 20 || $cms.id_cms_category == 21 || $cms.id_cms_category == 22 || $cms.id_cms_category == 23 || $cms.id_cms_category == 24 || $cms.id_cms_category == 25 || $cms.id_cms_category == 26 || $cms.id_cms_category == 27 || $cms.id_cms_category == 28 || $cms.id_cms_category == 29 || $cms.id_cms_category == 30 || $cms.id_cms_category == 31 || $cms.id_cms_category == 32 || $cms.id_cms_category == 33 || $cms.id_cms_category == 35 || $cms.id_cms_category == 36 || $cms.id_cms_category == 37 || $cms.id_cms_category == 38 || $cms.id_cms_category == 43 || $cms.id_cms_category == 44 || $cms.id_cms_category == 45 || $cms.id_cms_category == 46 || $cms.id_cms_category == 47}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rigging-cost/rigging-hero-photo.png'}
    {assign var="mlmrR82Alt" value='Yacht mast and rigging viewed from the deck'}
      {elseif $cms.id_cms_category == 39}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rigging-cost/rigging-hero-photo.png'}
    {assign var="mlmrR82Alt" value='Yacht mast and rigging viewed from the deck'}
      {elseif $cms.id_cms_category == 40}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp'}
    {assign var="mlmrR82Alt" value='Examples of yacht halyards and sheets with different end fittings'}
      {elseif $cms.id_cms_category == 41}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/deck-hardware.jpg'}
    {assign var="mlmrR82Alt" value='Yacht deck hardware and running rigging'}
      {elseif $cms.id_cms_category == 42}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/9.jpg'}
    {assign var="mlmrR82Alt" value='Yacht headsail furling equipment'}
      {elseif $cms.id_cms_category == 49}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-mast-range-selden-yacht-v23.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative aluminium yacht mast and spreaders'}
      {elseif $cms.id_cms_category == 50}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-kc-kicker-systems.webp'}
    {assign var="mlmrR82Alt" value='Yacht boom kicker system illustration'}
      {elseif $cms.id_cms_category == 53}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-kc-reefing-systems.webp'}
    {assign var="mlmrR82Alt" value='Yacht mainsail reefing system illustration'}
      {elseif $cms.id_cms_category == 54}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-kc-downwind-kit.webp'}
    {assign var="mlmrR82Alt" value='Yacht downwind sail handling illustration'}
      {/if}
    {/if}
  {elseif $page.page_name == 'cms' && isset($page.canonical) && stripos($page.canonical, 'https://martinleaning.co.uk/content/category/') === 0}
    {assign var="mlmrR82Category" value=$page.canonical|regex_replace:'~^https://martinleaning\.co\.uk/content/category/([0-9]+)-.*$~':'$1'}
    {if $mlmrR82Category == 2 || $mlmrR82Category == 4 || $mlmrR82Category == 7 || $mlmrR82Category == 8 || $mlmrR82Category == 9 || $mlmrR82Category == 10 || $mlmrR82Category == 11 || $mlmrR82Category == 12 || $mlmrR82Category == 13 || $mlmrR82Category == 14 || $mlmrR82Category == 15 || $mlmrR82Category == 16 || $mlmrR82Category == 17 || $mlmrR82Category == 18 || $mlmrR82Category == 19 || $mlmrR82Category == 20 || $mlmrR82Category == 21 || $mlmrR82Category == 22 || $mlmrR82Category == 23 || $mlmrR82Category == 24 || $mlmrR82Category == 25 || $mlmrR82Category == 26 || $mlmrR82Category == 27 || $mlmrR82Category == 28 || $mlmrR82Category == 29 || $mlmrR82Category == 30 || $mlmrR82Category == 31 || $mlmrR82Category == 32 || $mlmrR82Category == 33 || $mlmrR82Category == 35 || $mlmrR82Category == 36 || $mlmrR82Category == 37 || $mlmrR82Category == 38 || $mlmrR82Category == 43 || $mlmrR82Category == 44 || $mlmrR82Category == 45 || $mlmrR82Category == 46 || $mlmrR82Category == 47}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rigging-cost/rigging-hero-photo.png'}
    {assign var="mlmrR82Alt" value='Yacht mast and rigging viewed from the deck'}
    {elseif $mlmrR82Category == 39}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-knowledge/rigging-cost/rigging-hero-photo.png'}
    {assign var="mlmrR82Alt" value='Yacht mast and rigging viewed from the deck'}
    {elseif $mlmrR82Category == 40}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp'}
    {assign var="mlmrR82Alt" value='Examples of yacht halyards and sheets with different end fittings'}
    {elseif $mlmrR82Category == 41}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/deck-hardware.jpg'}
    {assign var="mlmrR82Alt" value='Yacht deck hardware and running rigging'}
    {elseif $mlmrR82Category == 42}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/9.jpg'}
    {assign var="mlmrR82Alt" value='Yacht headsail furling equipment'}
    {elseif $mlmrR82Category == 49}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-mast-range-selden-yacht-v23.jpg'}
    {assign var="mlmrR82Alt" value='Illustrative aluminium yacht mast and spreaders'}
    {elseif $mlmrR82Category == 50}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-kc-kicker-systems.webp'}
    {assign var="mlmrR82Alt" value='Yacht boom kicker system illustration'}
    {elseif $mlmrR82Category == 53}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-kc-reefing-systems.webp'}
    {assign var="mlmrR82Alt" value='Yacht mainsail reefing system illustration'}
    {elseif $mlmrR82Category == 54}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-kc-downwind-kit.webp'}
    {assign var="mlmrR82Alt" value='Yacht downwind sail handling illustration'}
    {elseif $mlmrR82Category == 48}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/cms/mlmr-kc-downwind-kit.webp'}
    {assign var="mlmrR82Alt" value='Yacht downwind sail handling illustration'}
    {/if}
  {elseif $page.page_name == 'category' && isset($category.id)}
    {if $category.id == 9}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/9.jpg'}
    {assign var="mlmrR82Alt" value='Yacht headsail furling equipment'}
    {elseif $category.id == 11}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp'}
    {assign var="mlmrR82Alt" value='Examples of yacht halyards and sheets with different end fittings'}
    {elseif $category.id == 12}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/12.jpg'}
    {assign var="mlmrR82Alt" value='Seldén kicker systems'}
    {elseif $category.id == 46}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/46.jpg'}
    {assign var="mlmrR82Alt" value='Seldén carbon spinnaker poles'}
    {elseif $category.id == 48}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/48.jpg'}
    {assign var="mlmrR82Alt" value='Seldén telescopic and jockey poles'}
    {elseif $category.id == 55}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/55.jpg'}
    {assign var="mlmrR82Alt" value='Code Zero and gennaker furling equipment'}
    {elseif $category.id == 107}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/107.jpg'}
    {assign var="mlmrR82Alt" value='Seldén Furlex electric furling equipment'}
    {elseif $category.id == 113}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/113.jpg'}
    {assign var="mlmrR82Alt" value='Yacht and dinghy standing rigging'}
    {elseif $category.id == 123}
    {assign var="mlmrR82Image" value='https://martinleaning.co.uk/img/c/123.jpg'}
    {assign var="mlmrR82Alt" value='Harken yacht winches'}
    {/if}
  {/if}
{/if}
{assign var="mlmrPreviewImage" value=$mlmrR82Image scope=parent}
{assign var="mlmrPreviewAlt" value=$mlmrR82Alt scope=parent}
