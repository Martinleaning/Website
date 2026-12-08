
/*
 * MLMR DESIGN RATIONALISATION V1
 *
 * Presentation-only enhancement.
 * Does not alter product, yacht or pricing data.
 */

(function () {
    'use strict';

    var PATH =
        (window.location.pathname || '')
        .replace(/\/+$/, '');


    function q(selector, root) {
        return (root || document)
            .querySelector(selector);
    }


    function qa(selector, root) {
        return Array.prototype.slice.call(
            (root || document)
            .querySelectorAll(selector)
        );
    }


    /* =====================================================
       3. STANDING / RUNNING RIGGING
       ===================================================== */

    function initRiggingCategory() {

        var hero =
            q(
                'body#category ' +
                '.mlmr-rigging-list-header ' +
                '.mlmr-rigging-choice-hero'
            );

        if (
            !hero ||
            hero.getAttribute(
                'data-mlmr-design-v1'
            ) === '1'
        ) {
            return !!hero;
        }


        var title =
            q(
                '.mlmr-rigging-category-title',
                hero
            );

        var titleText =
            title
                ? title.textContent
                    .toLowerCase()
                : '';


        var standing =
            /\/113-standing-rigging(?:\/|$)/i
                .test(PATH) ||
            titleText.indexOf(
                'standing rigging'
            ) !== -1;


        var running =
            /\/11-running-rigging(?:\/|$)/i
                .test(PATH) ||
            titleText.indexOf(
                'running rigging'
            ) !== -1;


        if (!standing && !running) {
            return false;
        }


        var intro =
            q(
                '.mlmr-rigging-choice-hero__intro',
                hero
            );

        var introH =
            intro
                ? q('h2', intro)
                : null;

        var introP =
            intro
                ? q('p', intro)
                : null;

        var cards =
            qa(
                '.mlmr-rigging-choice-card',
                hero
            );


        function setCard(
            card,
            heading,
            copy
        ) {

            if (!card) {
                return;
            }

            var h =
                q('h3', card);

            var p =
                q('p', card);

            if (h) {
                h.textContent = heading;
            }

            if (p) {
                p.textContent = copy;
            }
        }


        if (standing) {

            if (introH) {
                introH.textContent =
                    'Replace your standing rigging';
            }

            if (introP) {
                introP.textContent =
                    'Order from your measurements, or use our guides and estimate service if you need help.';
            }

            setCard(
                cards[0],
                'I have my measurements',
                'Configure wire size, finished length and terminals online.'
            );

            setCard(
                cards[1],
                'I need help measuring',
                'Use our measurement guide or request a rigging estimate.'
            );
        }


        if (running) {

            if (introH) {
                introH.textContent =
                    'Replace your running rigging';
            }

            if (introP) {
                introP.textContent =
                    'Build from your measurements, find a yacht-specific pack, or ask us to help specify the right lines.';
            }

            setCard(
                cards[0],
                'I know my measurements',
                'Configure halyards, sheets and control lines online.'
            );

            setCard(
                cards[1],
                'I need help specifying lines',
                'Ask us to help identify suitable ropes, diameters and lengths.'
            );


            var pack =
                q(
                    '.mlmr-rigging-choice-hero__package',
                    hero
                );

            if (pack) {

                var strong =
                    q('strong', pack);

                var span =
                    q('span', pack);

                if (strong) {
                    strong.textContent =
                        'Shop by yacht';
                }

                if (span) {
                    span.textContent =
                        'Find recommended starting lengths and diameters for your yacht.';
                }
            }
        }


        hero.setAttribute(
            'data-mlmr-design-v1',
            '1'
        );

        return true;
    }


    /* =====================================================
       4. COST CALCULATOR
       ===================================================== */

    function initCostGuide() {

        if (
            !/\/content\/434(?:-|$)/i
                .test(PATH) &&
            !q('.mlmr-rigging-cost-page')
        ) {
            return false;
        }


        var page =
            q('.mlmr-rigging-cost-page');

        var hero =
            q(
                '.mlmr-rigging-cost-page ' +
                '.mlmr-standard-hero'
            );

        var scope =
            q(
                '.mlmr-rigging-cost-page ' +
                '.riggingselector-scope'
            ) ||
            q('.riggingselector-scope');


        if (
            !page ||
            !hero ||
            !scope
        ) {
            return false;
        }


        if (
            hero.getAttribute(
                'data-mlmr-cost-v1'
            ) === '1'
        ) {
            return true;
        }


        var topbar =
            q('.rs-topbar', scope);

        var topLeft =
            topbar
                ? q('.rs-top-left', topbar)
                : null;

        var topIntro =
            topbar
                ? q('.rs-top-intro', topbar)
                : null;

        var topDisc =
            topbar
                ? q(
                    '.rs-top-disclaimer',
                    topbar
                )
                : null;

        var manu =
            q('#rs-manu', scope);

        var row =
            manu
                ? manu.closest('.rs-row')
                : null;


        if (
            !topbar ||
            !topLeft ||
            !row
        ) {
            return false;
        }


        if (topIntro) {
            topIntro.textContent =
                'Select your yacht';
        }

        if (topDisc) {
            topDisc.textContent =
                'Choose the manufacturer and model to view indicative rigging costs and the available yacht-specific guidance.';
        }


        row.classList.add(
            'mlmr-cost-selector-row'
        );

        topLeft.appendChild(row);


        var dataNote =
            q('#rs-data-note', scope);

        if (dataNote) {

            var dataRow =
                dataNote.closest('.rs-row');

            if (dataRow) {
                topLeft.appendChild(
                    dataRow
                );
            }
        }


        var tip =
            q(
                '.rs-top-tip',
                scope
            );

        if (tip) {
            topLeft.appendChild(tip);
        }


        qa(
            '.rs-actions--bottom',
            page
        ).forEach(function (node) {
            node.remove();
        });


        hero.appendChild(topbar);

        hero.classList.add(
            'mlmr-standard-hero--with-selector'
        );

        scope.classList.add(
            'rs-cost-guide-panel'
        );

        scope.style.minHeight = '0px';


        hero.setAttribute(
            'data-mlmr-cost-v1',
            '1'
        );

        return true;
    }


    /* =====================================================
       5. CMS / KNOWLEDGE / MANUFACTURER CARDS
       ===================================================== */

    function initCmsCards() {

        var rows =
            qa('.row.cms-subpages');

        if (!rows.length) {
            return false;
        }


        var isKnowledge =
            /\/content\/category\/2(?:-|$)/i
                .test(PATH);

        var changed = false;


        rows.forEach(function (row) {

            if (isKnowledge) {

                row.classList.add(
                    'mlmr-link-grid',
                    'mlmr-link-grid--knowledge'
                );

                changed = true;
            }


            if (
                q(
                    '.rigging-guide-cta',
                    row
                )
            ) {

                row.classList.add(
                    'mlmr-link-grid',
                    'mlmr-link-grid--yachts'
                );

                changed = true;


                qa(
                    '.mlmr-running-package-cta .btnx',
                    row
                ).forEach(
                    function (link) {

                        link.textContent =
                            'Running Rigging Pack';
                    }
                );
            }
        });


        if (changed) {

            document.body.classList.add(
                'mlmr-shared-cms-layout'
            );


            var header =
                q(
                    '#main > .page-header'
                ) ||
                q('.page-header');

            if (header) {
                header.classList.add(
                    'mlmr-shared-page-hero'
                );
            }
        }


        return changed;
    }


    /* =====================================================
       6. ABOUT US
       ===================================================== */

    function initAbout() {

        if (
            !/\/content\/4(?:-|$)/i
                .test(PATH)
        ) {
            return false;
        }


        var root =
            q('.page-cms-4') ||
            q('body#cms .page-cms');


        if (!root) {
            return false;
        }


        if (
            root.getAttribute(
                'data-mlmr-about-v1'
            ) === '1'
        ) {
            return true;
        }


        var existingImage =
            q('img', root);

        var imageClone =
            existingImage
                ? existingImage.cloneNode(true)
                : null;


        if (imageClone) {

            imageClone.removeAttribute(
                'style'
            );

            imageClone.removeAttribute(
                'class'
            );

            imageClone.setAttribute(
                'loading',
                'eager'
            );

            imageClone.setAttribute(
                'decoding',
                'async'
            );

            if (
                !imageClone.getAttribute(
                    'alt'
                )
            ) {
                imageClone.setAttribute(
                    'alt',
                    'Martin Leaning Masts and Rigging'
                );
            }
        }


        var originalHeader =
            q(
                'body#cms #main > .page-header'
            ) ||
            q(
                'body#cms .page-header'
            );


        if (
            originalHeader &&
            !root.contains(originalHeader)
        ) {
            originalHeader.classList.add(
                'mlmr-about-original-header'
            );
        }


        root.innerHTML = `
<section class="mlmr-about-hero">

    <div class="mlmr-about-hero__media"></div>

    <div class="mlmr-about-hero__copy">

        <span class="mlmr-about-hero__eyebrow">
            Port Solent · Portsmouth
        </span>

        <h1>
            About Martin Leaning Masts &amp; Rigging
        </h1>

        <p>
            Specialist mast and rigging services for yachts and
            dinghies, combining practical workshop experience
            with clear technical advice from specification
            through to installation.
        </p>

    </div>

</section>


<section class="mlmr-about-services">

    <article class="mlmr-about-card">

        <h2>
            Standing &amp; Running Rigging
        </h2>

        <p>
            Replacement standing rigging, running rigging,
            professional splicing, inspections, measurement
            support and complete re-rig projects.
        </p>

    </article>


    <article class="mlmr-about-card">

        <h2>
            Masts, Booms &amp; Furling
        </h2>

        <p>
            Masts, booms, furling systems, rod kickers,
            replacement components and support for both
            new installations and existing rigs.
        </p>

    </article>


    <article class="mlmr-about-card">

        <h2>
            Deck Hardware
        </h2>

        <p>
            Winches, blocks, tracks, travellers and related
            deck hardware, with practical help selecting
            equipment that suits the yacht and how it is sailed.
        </p>

    </article>

</section>


<section class="mlmr-about-detail">

    <h2>
        Workshop, supply and installation
    </h2>

    <p>
        Based at Port Solent in Portsmouth, we support yacht
        and dinghy owners with everything from individual
        replacement lines and fittings to complete standing
        and running rigging packages.
    </p>

    <p>
        Customers can configure products online, send existing
        rigging to our workshop as a template, or arrange
        installation and re-rigging work with our team.
    </p>

    <p>
        Our approach combines hands-on rigging experience with
        marine engineering and naval architecture, providing
        practical advice on loads, materials, fittings and how
        the complete rigging system works together.
    </p>

</section>


<section class="mlmr-about-cta">

    <div class="mlmr-about-cta__copy">

        <h2>
            Need help with your rig?
        </h2>

        <p>
            Tell us about your yacht and what you are
            planning to replace.
        </p>

    </div>

    <div class="mlmr-about-cta__actions">

        <a
            class="btn btn-primary"
            href="/content/435-rigging-replacement-enquiry-form">
            Request Estimate
        </a>

        <a
            class="btn btn-secondary"
            href="/contact-us">
            Contact Us
        </a>

    </div>

</section>
`;


        var media =
            q(
                '.mlmr-about-hero__media',
                root
            );

        if (
            media &&
            imageClone
        ) {
            media.appendChild(
                imageClone
            );
        }


        root.classList.add(
            'mlmr-about-page'
        );

        root.setAttribute(
            'data-mlmr-about-v1',
            '1'
        );

        document.body.classList.add(
            'mlmr-about-active'
        );

        return true;
    }


    /* =====================================================
       INITIALISE
       ===================================================== */

    function initAll() {

        try {
            initRiggingCategory();
        } catch (e) {}

        try {
            initCostGuide();
        } catch (e) {}

        try {
            initCmsCards();
        } catch (e) {}

        try {
            initAbout();
        } catch (e) {}
    }


    if (
        document.readyState ===
        'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            initAll
        );

    } else {

        initAll();
    }


    window.addEventListener(
        'load',
        initAll
    );


    /*
     * Riggingselector builds its UI dynamically,
     * so allow a short enhancement window.
     */
    var count = 0;

    var timer =
        window.setInterval(
            function () {

                initAll();

                count += 1;

                if (count >= 40) {
                    window.clearInterval(
                        timer
                    );
                }
            },
            200
        );

})();












/* MLMR LAYOUT CONSISTENCY V4 SHORT */
(function(){
'use strict';

function run(){
  var path=(location.pathname||'').replace(/\/+$/,'');

  /* Cost guide: retain one Request Estimate button */
  if(/\/content\/434(?:-|$)/i.test(path)){
    var page=document.querySelector('.mlmr-rigging-cost-page');
    if(page){
      var buttons=[].slice.call(page.querySelectorAll('.rs-request-btn'));
      var keep=page.querySelector(
        '.mlmr-standard-hero .rs-request-btn'
      ) || buttons[0];

      buttons.forEach(function(b){
        if(b!==keep){
          var a=b.closest('.rs-actions');
          if(a && a!==keep.closest('.rs-actions')) a.remove();
          else b.remove();
        }
      });
    }
  }

  /* Running Rigging Packs virtual card */
  var card=document.querySelector('.mlmr-running-packs-card');
  if(card){
    var img=card.querySelector('.thumbnail.product-thumbnail img');
    if(img){
      img.src='/themes/child_SmartStore/assets/img/mlmr-running-rigging-packs-by-yacht.webp';
      img.style.setProperty('display','block','important');
      img.style.setProperty('opacity','1','important');
      img.style.setProperty('visibility','visible','important');
    }
    var cta=card.querySelector('.btn-row .btn');
    if(cta) cta.textContent='Find Your Yacht';
  }

}

if(document.readyState==='loading')
  document.addEventListener('DOMContentLoaded',run);
else run();

window.addEventListener('load',run);

var n=0,t=setInterval(function(){
  run();
  if(++n>=25) clearInterval(t);
},200);

})();
/* END MLMR LAYOUT CONSISTENCY V4 SHORT */


/* =========================================================
   MLMR LAYOUT CORRECTION V5
   ========================================================= */

(function(){
'use strict';

function runV5(){

    var path=(location.pathname||'').replace(/\/+$/,'');


    /* -----------------------------------------------------
       Calculator Estimate buttons
       ----------------------------------------------------- */

    if(
        /\/content\/434(?:-|$)/i.test(path) ||
        document.querySelector('.mlmr-rigging-cost-page')
    ){

        var page=
            document.querySelector(
                '.mlmr-rigging-cost-page'
            );

        if(page){

            var controls=
                [].slice.call(
                    page.querySelectorAll(
                        'a, button'
                    )
                );


            controls.forEach(function(el){

                var text=
                    (el.textContent||'')
                    .replace(/\s+/g,' ')
                    .trim();


                if(
                    /^request\s+(an\s+)?estimate$/i
                    .test(text)
                ){

                    el.textContent=
                        'Request Estimate';

                    el.classList.add(
                        'mlmr-cost-estimate-v5'
                    );
                }
            });
        }
    }


    /* -----------------------------------------------------
       Yacht guide spacing
       ----------------------------------------------------- */

    var yachtHeader=
        document.querySelector(
            '.page-header.rs-page-header-with-estimate'
        );


    if(yachtHeader){

        document.body.classList.add(
            'mlmr-yacht-guide-v5'
        );
    }


    /* -----------------------------------------------------
       Running Rigging Packs CTA:
       copy real Add to Cart button geometry.
       ----------------------------------------------------- */

    var card=
        document.querySelector(
            '.mlmr-running-packs-card'
        );


    if(card){

        var cta=
            card.querySelector(
                '.btn-row .btn'
            );


        var ref=
            document.querySelector(
                '.product-miniature:not(.mlmr-running-packs-card) .add-to-cart'
            );


        if(cta){

            cta.textContent=
                'Find Your Yacht';


            if(ref){

                try{

                    var cs=
                        window.getComputedStyle(ref);


                    var height=
                        parseFloat(
                            cs.getPropertyValue(
                                'height'
                            )
                        );


                    /*
                     * Only copy a sensible rendered height.
                     * Hidden catalogue controls occasionally
                     * report 0px.
                     */
                    if(
                        isFinite(height) &&
                        height >= 30
                    ){

                        cta.style.setProperty(
                            'height',
                            height+'px',
                            'important'
                        );

                        cta.style.setProperty(
                            'min-height',
                            height+'px',
                            'important'
                        );

                        cta.style.setProperty(
                            'max-height',
                            height+'px',
                            'important'
                        );
                    }


                    [
                        'padding-left',
                        'padding-right',
                        'font-size',
                        'font-weight',
                        'line-height',
                        'border-radius'
                    ].forEach(function(prop){

                        var value=
                            cs.getPropertyValue(
                                prop
                            );


                        if(value){

                            cta.style.setProperty(
                                prop,
                                value,
                                'important'
                            );
                        }
                    });

                }catch(e){}
            }
        }
    }
}


if(document.readyState==='loading'){

    document.addEventListener(
        'DOMContentLoaded',
        runV5
    );

}else{

    runV5();
}


window.addEventListener(
    'load',
    runV5
);


/*
 * Allow dynamically rendered calculator/product
 * controls to settle before final matching.
 */
var runs=0;

var timer=setInterval(function(){

    runV5();

    runs++;

    if(runs>=30){

        clearInterval(timer);
    }

},200);

})();

/* END MLMR LAYOUT CORRECTION V5 */


/* MLMR PRODUCT RANGE COMPACT V7 */
(function(){
'use strict';

function run(){

    if(!document.body || document.body.id!=='category'){
        return;
    }

    var headings=
        [].slice.call(
            document.querySelectorAll(
                'h1,h2,h3,.h1,.h2,.h3'
            )
        );

    var heading=headings.find(function(el){
        return (el.textContent||'')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase()==='product range';
    });

    if(!heading){
        return;
    }

    heading.classList.add(
        'mlmr-product-range-heading-v7'
    );

    /*
     * Compact the blocks immediately following
     * Product Range, normally the subcategory links.
     */
    var node=heading.nextElementSibling;
    var n=0;

    while(node && n<3){

        if(
            node.id==='js-product-list-top' ||
            node.classList.contains('products-selection')
        ){
            break;
        }

        node.classList.add(
            'mlmr-product-range-links-v7'
        );

        node=node.nextElementSibling;
        n++;
    }

    var toolbar=
        document.querySelector(
            '#js-product-list-top'
        ) ||
        document.querySelector(
            '.products-selection'
        );

    if(toolbar){
        toolbar.classList.add(
            'mlmr-products-toolbar-v7'
        );
    }
}

if(document.readyState==='loading'){
    document.addEventListener(
        'DOMContentLoaded',
        run
    );
}else{
    run();
}

window.addEventListener('load',run);

})();
/* END MLMR PRODUCT RANGE COMPACT V7 */


/* =========================================================
   MLMR_FURLING_FAMILY_REFINEMENT_V2
   Semantic visual enhancement of existing furling content
   ========================================================= */

(function () {

    function normaliseText(value) {
        return (value || '')
            .replace(/\s+/g, ' ')
            .trim()
            .toLowerCase();
    }


    function enhanceFurlingFamily() {

        var root =
            document.querySelector(
                '#js-product-list-header.mlmr-furling-family-v1'
            );

        if (!root) {
            return;
        }


        var content =
            root.querySelector(
                '.mlmr-category-furling-expanded-v2'
            );

        if (!content) {
            return;
        }


        var headings =
            content.querySelectorAll(
                'h2, h3, h4'
            );


        Array.prototype.forEach.call(
            headings,
            function (heading) {

                var text =
                    normaliseText(
                        heading.textContent
                    );


                /*
                 * Selection / model-choice lists.
                 *
                 * Examples:
                 * Which Furlex Is Right for You?
                 * Which Furlex Electric model do I need?
                 * Which Furlex electric retrofit do I need?
                 */

                if (
                    text.indexOf('which furlex') !== -1 ||
                    text.indexOf('compare furlex') !== -1
                ) {

                    var next =
                        heading.nextElementSibling;

                    /*
                     * Skip one short explanatory paragraph
                     * where present.
                     */
                    while (
                        next &&
                        next.tagName === 'P' &&
                        next.textContent.trim().length < 180
                    ) {
                        next = next.nextElementSibling;
                    }

                    if (
                        next &&
                        next.tagName === 'UL'
                    ) {
                        next.classList.add(
                            'mlmr-furlex-choice-grid-v2'
                        );
                    }
                }


                /*
                 * Closing recommendation.
                 */

                if (
                    text === 'final thoughts' ||
                    text.indexOf('final thoughts') !== -1
                ) {

                    var sibling =
                        heading.nextElementSibling;

                    while (
                        sibling &&
                        !/^H[1-6]$/.test(
                            sibling.tagName
                        )
                    ) {

                        if (
                            sibling.tagName === 'P'
                        ) {
                            sibling.classList.add(
                                'mlmr-furling-final-copy-v2'
                            );
                        }

                        sibling =
                            sibling.nextElementSibling;
                    }
                }

            }
        );
    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            enhanceFurlingFamily
        );

    } else {

        enhanceFurlingFamily();

    }

})();

/* END MLMR_FURLING_FAMILY_REFINEMENT_V2 */


/* =========================================================
   MLMR_FURLING_BENEFITS_FINAL_V3
   ========================================================= */

(function () {

    function tidy(value) {
        return (value || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function enhanceBenefits(root) {

        var content =
            root.querySelector(
                '.mlmr-category-furling-expanded-v2'
            );

        if (!content) {
            return;
        }


        /* -----------------------------------------------
           KEY FEATURES & BENEFITS
           ----------------------------------------------- */

        var headings =
            Array.prototype.slice.call(
                content.querySelectorAll('h2')
            );

        headings.forEach(function (heading) {

            var text=tidy(heading.textContent);

            if (
                text !== 'key features & benefits' &&
                text !== 'key features and benefits'
            ) {
                return;
            }


            if (
                heading.nextElementSibling &&
                heading.nextElementSibling.classList.contains(
                    'mlmr-benefits-grid-v3'
                )
            ) {
                return;
            }


            var grid=document.createElement('div');

            grid.className='mlmr-benefits-grid-v3';

            heading.parentNode.insertBefore(
                grid,
                heading.nextSibling
            );


            var node=grid.nextElementSibling;


            while (
                node &&
                node.tagName !== 'H2'
            ) {

                var next=node.nextElementSibling;


                /*
                 * Each H3/H4 starts a benefit card.
                 */

                if (
                    node.tagName === 'H3' ||
                    node.tagName === 'H4'
                ) {

                    var card=document.createElement('article');

                    card.className='mlmr-benefit-card-v3';

                    grid.appendChild(card);

                    card.appendChild(node);


                    var child=next;

                    while (
                        child &&
                        child.tagName !== 'H2' &&
                        child.tagName !== 'H3' &&
                        child.tagName !== 'H4'
                    ) {

                        var childNext=
                            child.nextElementSibling;

                        card.appendChild(child);

                        child=childNext;
                    }

                    node=child;

                    continue;
                }


                /*
                 * Any introductory content immediately after
                 * the H2 stays above the cards.
                 */

                if (
                    grid.children.length === 0
                ) {

                    grid.parentNode.insertBefore(
                        node,
                        grid
                    );

                } else {

                    grid.lastElementChild.appendChild(node);

                }

                node=next;
            }

        });


        /* -----------------------------------------------
           FINAL THOUGHTS
           ----------------------------------------------- */

        headings =
            Array.prototype.slice.call(
                content.querySelectorAll('h2')
            );

        headings.forEach(function (heading) {

            if (
                tidy(heading.textContent)
                    .indexOf('final thoughts') === -1
            ) {
                return;
            }


            if (
                heading.parentElement &&
                heading.parentElement.classList.contains(
                    'mlmr-final-thoughts-v3'
                )
            ) {
                return;
            }


            var box=document.createElement('section');

            box.className='mlmr-final-thoughts-v3';

            heading.parentNode.insertBefore(
                box,
                heading
            );


            var current=heading;

            while (
                current &&
                (
                    current === heading ||
                    current.tagName !== 'H2'
                )
            ) {

                var next=current.nextElementSibling;

                box.appendChild(current);

                current=next;

                if (
                    current &&
                    current.tagName === 'H2'
                ) {
                    break;
                }
            }

        });

    }


    function init() {

        var root=
            document.querySelector(
                '#js-product-list-header.mlmr-furling-family-v1'
            );

        if (!root) {
            return;
        }

        enhanceBenefits(root);
    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();

    }

})();

/* END MLMR_FURLING_BENEFITS_FINAL_V3 */


/* =========================================================
   MLMR_FURLING_KIT_GUIDE_V4
   Semantic regrouping of existing CMS content
   ========================================================= */

(function () {

    function clean(value) {
        return (value || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function initKitGuide() {

        var root=
            document.querySelector(
                '#js-product-list-header.mlmr-furling-family-v1'
            );

        if (!root) {
            return;
        }


        var content=
            root.querySelector(
                '.mlmr-category-furling-expanded-v2'
            );

        if (!content) {
            return;
        }


        if (
            content.querySelector(
                '.mlmr-kit-guide-grid-v4'
            )
        ) {
            return;
        }


        var paragraphs=
            Array.prototype.slice.call(
                content.querySelectorAll(':scope > p')
            );


        var kitP=null;
        var guideP=null;


        paragraphs.forEach(function (p) {

            var text=clean(p.textContent);

            if (
                !kitP &&
                text.indexOf('complete kit') !== -1
            ) {
                kitP=p;
            }


            if (
                !guideP &&
                (
                    text.indexOf(
                        'not sure which furlex'
                    ) !== -1 ||
                    text.indexOf(
                        'furler selection guide'
                    ) !== -1
                )
            ) {
                guideP=p;
            }

        });


        if (!kitP || !guideP) {
            return;
        }


        /*
         * Find first UL between the kit paragraph and the
         * next H2. It may be before or after the guide
         * paragraph depending on current CMS markup.
         */

        var kitList=null;
        var node=kitP.nextElementSibling;

        while (
            node &&
            node.tagName !== 'H2'
        ) {

            if (
                !kitList &&
                node.tagName === 'UL'
            ) {
                kitList=node;
                break;
            }

            node=node.nextElementSibling;
        }


        if (!kitList) {
            return;
        }


        var grid=document.createElement('section');

        grid.className='mlmr-kit-guide-grid-v4';


        var kit=document.createElement('div');

        kit.className='mlmr-kit-card-v4';


        var kitTitle=document.createElement('div');

        kitTitle.className='mlmr-kit-card-title-v4';
        kitTitle.textContent='Complete Kit Includes';


        var guide=document.createElement('aside');

        guide.className='mlmr-guide-card-v4';


        var guideTitle=document.createElement('div');

        guideTitle.className='mlmr-guide-card-title-v4';
        guideTitle.textContent=
            'Need Help Choosing the Right Furlex?';


        /*
         * Insert grid at the first of the related nodes.
         */

        kitP.parentNode.insertBefore(
            grid,
            kitP
        );


        grid.appendChild(kit);
        grid.appendChild(guide);


        kit.appendChild(kitTitle);

        kitP.classList.add(
            'mlmr-kit-intro-v4'
        );

        kit.appendChild(kitP);


        kitList.classList.add(
            'mlmr-kit-list-v4'
        );

        kit.appendChild(kitList);


        guide.appendChild(guideTitle);
        guide.appendChild(guideP);

    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            initKitGuide
        );

    } else {

        initKitGuide();

    }

})();

/* END MLMR_FURLING_KIT_GUIDE_V4 */

/* =========================================================
   MLMR_FURLING_SECTION_REFINEMENT_V5
   ========================================================= */

(function () {

    function txt(el) {
        return (el.textContent || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function isHeading(el) {
        return el && /^H[2-4]$/.test(el.tagName);
    }


    function init() {

        var root =
            document.querySelector(
                '#js-product-list-header.mlmr-furling-family-v1'
            );

        if (!root) return;


        var content =
            root.querySelector(
                '.mlmr-category-furling-expanded-v2'
            );

        if (!content) return;


        var headings =
            Array.prototype.slice.call(
                content.querySelectorAll('h2,h3,h4')
            );


        /* -----------------------------------------------
           CHOOSING THE RIGHT UNIT
           ----------------------------------------------- */

        headings.forEach(function (heading) {

            var t = txt(heading);

            if (
                t !== 'choosing the right unit' &&
                t.indexOf('choosing the right unit') === -1
            ) {
                return;
            }


            if (
                heading.parentElement &&
                heading.parentElement.classList.contains(
                    'mlmr-choice-section-v5'
                )
            ) {
                return;
            }


            var section =
                document.createElement('section');

            section.className =
                'mlmr-choice-section-v5';


            heading.parentNode.insertBefore(
                section,
                heading
            );

            section.appendChild(heading);


            var intro =
                section.nextElementSibling;

            if (
                intro &&
                intro.tagName === 'P'
            ) {
                section.appendChild(intro);
            }


            var grid =
                document.createElement('div');

            grid.className =
                'mlmr-choice-grid-v5';

            section.appendChild(grid);


            var node =
                section.nextElementSibling;


            while (
                node &&
                !isHeading(node)
            ) {

                var next =
                    node.nextElementSibling;


                if (
                    node.tagName === 'P'
                ) {

                    var strong =
                        node.querySelector(
                            ':scope > strong:first-child'
                        );

                    if (strong) {

                        var card =
                            document.createElement('div');

                        card.className =
                            'mlmr-choice-card-v5';

                        grid.appendChild(card);
                        card.appendChild(node);
                    }
                }

                node = next;
            }

        });


        /* -----------------------------------------------
           INSTALLATION & MAINTENANCE
           ----------------------------------------------- */

        headings =
            Array.prototype.slice.call(
                content.querySelectorAll('h2,h3,h4')
            );


        headings.forEach(function (heading) {

            if (
                txt(heading)
                    .indexOf('installation & maintenance') === -1 &&
                txt(heading)
                    .indexOf('installation and maintenance') === -1
            ) {
                return;
            }


            if (
                heading.parentElement &&
                heading.parentElement.classList.contains(
                    'mlmr-install-panel-v5'
                )
            ) {
                return;
            }


            var box =
                document.createElement('section');

            box.className =
                'mlmr-install-panel-v5';


            heading.parentNode.insertBefore(
                box,
                heading
            );


            var current = heading;


            while (
                current &&
                (
                    current === heading ||
                    !isHeading(current)
                )
            ) {

                var next =
                    current.nextElementSibling;

                box.appendChild(current);

                current = next;

                if (
                    current &&
                    isHeading(current)
                ) {
                    break;
                }
            }

        });


        /* -----------------------------------------------
           FINAL THOUGHTS
           Catch H2 / H3 / H4
           ----------------------------------------------- */

        headings =
            Array.prototype.slice.call(
                content.querySelectorAll('h2,h3,h4')
            );


        headings.forEach(function (heading) {

            if (
                txt(heading)
                    .indexOf('final thoughts') === -1
            ) {
                return;
            }


            if (
                heading.parentElement &&
                (
                    heading.parentElement.classList.contains(
                        'mlmr-final-thoughts-v5'
                    ) ||
                    heading.parentElement.classList.contains(
                        'mlmr-final-thoughts-v3'
                    )
                )
            ) {
                /*
                 * Upgrade old V3 wrapper to V5.
                 */
                if (
                    heading.parentElement.classList.contains(
                        'mlmr-final-thoughts-v3'
                    )
                ) {
                    heading.parentElement.classList.add(
                        'mlmr-final-thoughts-v5'
                    );
                }

                return;
            }


            var box =
                document.createElement('section');

            box.className =
                'mlmr-final-thoughts-v5';


            heading.parentNode.insertBefore(
                box,
                heading
            );


            var current = heading;


            while (
                current
            ) {

                var next =
                    current.nextElementSibling;

                box.appendChild(current);

                current = next;

                if (
                    current &&
                    isHeading(current)
                ) {
                    break;
                }
            }

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();

    }

})();

/* END MLMR_FURLING_SECTION_REFINEMENT_V5 */

/* =========================================================
   MLMR_FURLING_SELECTION_PANELS_V1
   ========================================================= */

(function(){

    function normalise(value){
        return (value || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }

    function init(){

        var root =
            document.querySelector(
                '#js-product-list-header.mlmr-furling-family-v1'
            );

        if(!root){
            return;
        }

        var content =
            root.querySelector(
                '.mlmr-category-furling-expanded-v2'
            );

        if(!content){
            return;
        }

        var paragraphs =
            content.querySelectorAll('p');

        Array.prototype.forEach.call(
            paragraphs,
            function(p){

                var text =
                    normalise(p.textContent);

                if(
                    text.indexOf(
                        'when selecting your mkiv ocean furler'
                    ) === -1
                ){
                    return;
                }

                var list =
                    p.nextElementSibling;

                if(
                    !list ||
                    list.tagName !== 'UL'
                ){
                    return;
                }

                list.classList.add(
                    'mlmr-selection-panels-v1'
                );

            }
        );

    }

    if(document.readyState === 'loading'){
        document.addEventListener(
            'DOMContentLoaded',
            init
        );
    }else{
        init();
    }

})();

/* END MLMR_FURLING_SELECTION_PANELS_V1 */

/* =========================================================
   MLMR_FURLING_CHOOSING_PANELS_V2
   Repair DOM produced by previous Choosing enhancement.
   ========================================================= */

(function () {

    function text(el) {
        return (el && el.textContent || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function isHeading(el) {
        return el && /^H[2-4]$/.test(el.tagName);
    }


    function init() {

        var root =
            document.querySelector(
                '#js-product-list-header.mlmr-furling-family-v1'
            );

        if (!root) {
            return;
        }


        var sections =
            root.querySelectorAll(
                '.mlmr-choice-section-v5'
            );


        Array.prototype.forEach.call(
            sections,
            function (section) {

                var heading =
                    section.querySelector(
                        'h2,h3,h4'
                    );

                if (
                    !heading ||
                    text(heading).indexOf(
                        'choosing the right unit'
                    ) === -1
                ) {
                    return;
                }


                /*
                 * Already corrected.
                 */
                if (
                    section.querySelector(
                        '.mlmr-selection-panels-v2'
                    )
                ) {
                    return;
                }


                /*
                 * V5 created an empty grid because the real
                 * content is a UL, not a set of paragraphs.
                 */
                var oldGrid =
                    section.querySelector(
                        '.mlmr-choice-grid-v5'
                    );


                /*
                 * Locate the original UL. It may be the
                 * immediate sibling of the section because
                 * V5 left it outside.
                 */
                var list =
                    section.querySelector('ul,ol');


                if (!list) {

                    var node =
                        section.nextElementSibling;

                    while (
                        node &&
                        !isHeading(node)
                    ) {

                        if (
                            node.tagName === 'UL' ||
                            node.tagName === 'OL'
                        ) {
                            list=node;
                            break;
                        }

                        var nested =
                            node.querySelector
                            ? node.querySelector('ul,ol')
                            : null;

                        if (nested) {
                            list=nested;
                            break;
                        }

                        node =
                            node.nextElementSibling;
                    }

                }


                if (!list) {
                    return;
                }


                list.classList.add(
                    'mlmr-selection-panels-v2'
                );


                /*
                 * Move the existing list into the section.
                 * No content is copied or deleted.
                 */
                section.appendChild(list);


                if (
                    oldGrid &&
                    oldGrid.children.length === 0
                ) {
                    oldGrid.remove();
                }

            }
        );

    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();

    }

})();

/* END MLMR_FURLING_CHOOSING_PANELS_V2 */


/* =========================================================
   MLMR_CATEGORY_DESIGN_STANDARD_V1
   IDs 12 / 109 / 123
   ========================================================= */

(function () {

    function tidy(value) {
        return (value || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function isHeading(el) {
        return el && /^H[2-4]$/.test(el.tagName);
    }


    function initCategoryStandard() {

        var root =
            document.querySelector(
                '#js-product-list-header'
            );

        if (!root) {
            return;
        }


        var content =
            root.querySelector(
                '.mlmr-category-standard-expanded-v1'
            );

        if (!content) {
            return;
        }


        /* ----------------------------------------------
           Hide leading CMS title/intro duplication.
           Content stays in the DOM.
           ---------------------------------------------- */

        var duplicatePhrases = [
            'seldén kicker systems',
            'selden kicker systems',
            'exploring the full range of seldén winches',
            'exploring the full range of selden winches',
            'precision power for every sailor'
        ];


        Array.prototype.slice.call(
            content.querySelectorAll('h2,h3,h4')
        ).forEach(function (heading) {

            var text=tidy(heading.textContent);

            var match=
                duplicatePhrases.some(
                    function (phrase) {
                        return text.indexOf(phrase) !== -1;
                    }
                );

            if (!match) {
                return;
            }

            heading.classList.add(
                'mlmr-standard-leading-duplicate-v1'
            );

            var next=heading.nextElementSibling;

            if (next && next.tagName === 'P') {
                next.classList.add(
                    'mlmr-standard-leading-duplicate-v1'
                );
            }

        });


        /* ----------------------------------------------
           Lists:
           link-heavy -> navigation cards
           strong-led -> information/benefit cards
           ---------------------------------------------- */

        Array.prototype.slice.call(
            content.querySelectorAll('ul')
        ).forEach(function (list) {

            var items=
                Array.prototype.slice.call(
                    list.children
                ).filter(function (li) {
                    return li.tagName === 'LI';
                });

            if (!items.length) {
                return;
            }


            var links=
                items.filter(function (li) {
                    return !!li.querySelector('a');
                }).length;


            var strongs=
                items.filter(function (li) {

                    var first=
                        li.firstElementChild;

                    return (
                        first &&
                        first.tagName === 'STRONG'
                    );
                }).length;


            if (
                links >= Math.ceil(items.length * .6)
            ) {

                list.classList.add(
                    'mlmr-standard-link-grid-v1'
                );

            } else if (
                strongs >= Math.ceil(items.length * .6)
            ) {

                list.classList.add(
                    'mlmr-standard-info-grid-v1'
                );

            }

        });


        /* ----------------------------------------------
           FINAL THOUGHTS
           Catch H2 / H3 / H4.
           ---------------------------------------------- */

        Array.prototype.slice.call(
            content.querySelectorAll('h2,h3,h4')
        ).forEach(function (heading) {

            if (
                tidy(heading.textContent)
                    .indexOf('final thoughts') === -1
            ) {
                return;
            }


            if (
                heading.parentElement &&
                heading.parentElement.classList.contains(
                    'mlmr-standard-final-v1'
                )
            ) {
                return;
            }


            var box=
                document.createElement('section');

            box.className=
                'mlmr-standard-final-v1';

            heading.parentNode.insertBefore(
                box,
                heading
            );


            var current=heading;

            while (current) {

                var next=current.nextElementSibling;

                box.appendChild(current);

                current=next;

                if (
                    current &&
                    isHeading(current)
                ) {
                    break;
                }
            }

        });


        /* ----------------------------------------------
           NEED HELP / NOT SURE paragraphs
           ---------------------------------------------- */

        Array.prototype.slice.call(
            content.querySelectorAll('p')
        ).forEach(function (p) {

            var text=tidy(p.textContent);

            if (
                text.indexOf('need help') === 0 ||
                text.indexOf('not sure') === 0
            ) {
                p.classList.add(
                    'mlmr-standard-help-v1'
                );
            }

        });

    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initCategoryStandard
        );

    } else {

        initCategoryStandard();

    }

})();

/* END MLMR_CATEGORY_DESIGN_STANDARD_V1 */


/* =========================================================
   MLMR_SIMPLE_CATEGORY_ADAPTIVE_MORELESS_V2

   Use MORE / LESS when editorial content is meaningful.
   Leave genuinely short descriptions fully visible.

   Substantial =
     100+ words
     OR H2/H3/H4
     OR UL/OL
     OR table
   ========================================================= */

(function () {

    function initSimpleCategoryMoreLess() {

        var root =
            document.querySelector(
                '.mlmr-simple-category-content-v1'
            );

        if (!root) {
            return;
        }


        var content =
            root.querySelector(
                '.mlmr-simple-category-expanded-v1'
            );

        var row =
            root.querySelector(
                '.mlmr-simple-category-toggle-row-v2'
            );

        var button =
            root.querySelector(
                '.mlmr-simple-category-toggle-v2'
            );


        if (!content || !row || !button) {
            return;
        }


        var rawText =
            (content.textContent || '')
                .replace(/\s+/g,' ')
                .trim();


        var wordCount =
            rawText
                ? rawText.split(/\s+/).length
                : 0;


        var hasStructure =
            !!content.querySelector(
                'h2,h3,h4,ul,ol,table'
            );


        var substantial =
            wordCount >= 100 ||
            hasStructure;


        /*
         * SHORT CONTENT
         *
         * Leave completely visible and don't show a
         * meaningless MORE button.
         */
        if (!substantial) {

            content.classList.remove(
                'is-collapsed'
            );

            row.hidden=true;

            button.setAttribute(
                'aria-expanded',
                'true'
            );

            return;
        }


        /*
         * MEANINGFUL CONTENT
         *
         * Existing MLMR category toggle behaviour handles
         * the MORE / LESS interaction.
         */
        content.classList.add(
            'is-collapsed'
        );

        row.hidden=false;

        button.hidden=false;

        button.setAttribute(
            'aria-expanded',
            'false'
        );

        button.textContent='MORE';

    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            initSimpleCategoryMoreLess
        );

    } else {

        initSimpleCategoryMoreLess();

    }

})();

/* END MLMR_SIMPLE_CATEGORY_ADAPTIVE_MORELESS_V2 */


/* =========================================================
   MLMR_SHACKLE_TYPES_V1
   Turn numbered shackle list into semantic H3 panels.
   ========================================================= */

(function(){

    function clean(v){
        return (v || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function init(){

        if(
            !document.body ||
            !document.body.classList.contains(
                'category-id-38'
            )
        ){
            return;
        }


        var content =
            document.querySelector(
                '.mlmr-category-standard-expanded-v1'
            ) ||
            document.querySelector(
                '.category-description'
            );

        if(!content){
            return;
        }


        if(
            content.querySelector(
                '.mlmr-shackle-types-v1'
            )
        ){
            return;
        }


        var headings =
            Array.prototype.slice.call(
                content.querySelectorAll(
                    'h2,h3,h4,h5'
                )
            );


        var heading =
            headings.find(function(h){
                return clean(h.textContent)
                    .indexOf(
                        'types of shackles available'
                    ) !== -1;
            });


        if(!heading){
            return;
        }


        /*
         * Upgrade the section title to a genuine H2.
         */
        if(heading.tagName !== 'H2'){

            var h2 =
                document.createElement('h2');

            h2.innerHTML=heading.innerHTML;

            heading.parentNode.replaceChild(
                h2,
                heading
            );

            heading=h2;
        }


        var list =
            heading.nextElementSibling;


        if(
            !list ||
            (
                list.tagName !== 'OL' &&
                list.tagName !== 'UL'
            )
        ){
            return;
        }


        var items =
            Array.prototype.slice.call(
                list.children
            ).filter(function(el){
                return el.tagName === 'LI';
            });


        if(items.length < 2){
            return;
        }


        var grid =
            document.createElement('div');

        grid.className =
            'mlmr-shackle-types-v1';


        items.forEach(function(item){

            var nested =
                item.querySelector(
                    ':scope > ul, :scope > ol'
                );


            /*
             * The category CMS currently stores the
             * shackle name as the text node before the
             * nested feature list.
             */
            var title='';

            Array.prototype.some.call(
                item.childNodes,
                function(node){

                    if(
                        node.nodeType === 3 &&
                        node.nodeValue.trim()
                    ){
                        title=
                            node.nodeValue
                                .replace(/^\s*\d+\.\s*/,'')
                                .trim();

                        return true;
                    }

                    if(
                        node.nodeType === 1 &&
                        node !== nested
                    ){
                        title=
                            node.textContent
                                .replace(/^\s*\d+\.\s*/,'')
                                .trim();

                        return true;
                    }

                    return false;
                }
            );


            if(!title){
                return;
            }


            var card =
                document.createElement('section');

            card.className =
                'mlmr-shackle-type-v1';


            var h3 =
                document.createElement('h3');

            h3.textContent=title;

            card.appendChild(h3);


            if(nested){
                card.appendChild(nested);
            }


            grid.appendChild(card);

        });


        if(!grid.children.length){
            return;
        }


        list.parentNode.insertBefore(
            grid,
            list
        );

        list.remove();

    }


    if(document.readyState === 'loading'){
        document.addEventListener(
            'DOMContentLoaded',
            init
        );
    }else{
        init();
    }

})();

/* END MLMR_SHACKLE_TYPES_V1 */

/* =========================================================
   MLMR_CATEGORY_NO_PRODUCTS_FULL_CONTENT_V3

   Rule:
   Categories with no rendered products must show their
   editorial description in full and must not use MORE/LESS.
   ========================================================= */

(function () {

    function initNoProductsRule() {

        var root =
            document.querySelector(
                '.mlmr-simple-category-content-v1'
            );

        if (!root) {
            return;
        }


        var content =
            root.querySelector(
                '.mlmr-simple-category-expanded-v1'
            );

        var row =
            root.querySelector(
                '.mlmr-simple-category-toggle-row-v2'
            );

        var button =
            root.querySelector(
                '.mlmr-simple-category-toggle-v2'
            );


        if (!content) {
            return;
        }


        /*
         * PrestaShop / SmartStore product-card selectors.
         *
         * Scope specifically to the main category product
         * listing so unrelated product widgets do not count.
         */
        var hasProducts =
            !!document.querySelector(
                '#js-product-list article.product-miniature,' +
                '#js-product-list .js-product-miniature,' +
                '#js-product-list .product-miniature'
            );


        /*
         * If products exist, leave the existing adaptive
         * MORE/LESS V2 logic completely untouched.
         */
        if (hasProducts) {
            return;
        }


        /*
         * No products:
         * editorial content becomes the main purpose of
         * the category page, so show it all.
         */
        content.classList.remove(
            'is-collapsed'
        );


        if (row) {
            row.hidden = true;
            row.style.display = 'none';
        }


        if (button) {

            button.hidden = true;

            button.setAttribute(
                'aria-expanded',
                'true'
            );
        }

    }


    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initNoProductsRule
        );

    } else {

        initNoProductsRule();

    }

})();

/* END MLMR_CATEGORY_NO_PRODUCTS_FULL_CONTENT_V3 */


/* =========================================================
   MLMR_RIGGING_EDITORIAL_REFINEMENT_V2

   Protects everything above the lower editorial boundary.
   ========================================================= */

(function(){

    function clean(value){
        return (value || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function directChildren(el){
        return Array.prototype.slice.call(
            el.children || []
        );
    }


    function findHeading(content, needle){

        return Array.prototype.slice.call(
            content.querySelectorAll('h2')
        ).find(function(h){

            return clean(h.textContent)
                .indexOf(needle) !== -1;

        }) || null;
    }


    function createEditorialWrapper(
        content,
        boundary
    ){

        /*
         * MLMR_RIGGING_EDITORIAL_PARENT_FIX_V3
         *
         * The category description contains an inner
         * .mlmr-rigging-category-detail wrapper.
         *
         * The lower editorial H2 is therefore NOT a direct
         * child of .description-content.
         *
         * Work from the boundary heading's real parent.
         */
        var parent =
            boundary.parentNode;

        if(!parent){
            return null;
        }


        var existing =
            parent.querySelector(
                ':scope > .mlmr-rigging-editorial-v2'
            );

        if(existing){
            return existing;
        }


        var wrapper =
            document.createElement('div');

        wrapper.className =
            'mlmr-rigging-editorial-v2';


        parent.insertBefore(
            wrapper,
            boundary
        );


        /*
         * Move the boundary H2 and every following sibling
         * into the editorial wrapper.
         *
         * Everything before the boundary remains untouched:
         * H1
         * measurement question
         * YES / NO choice cards
         * calculators / configurators
         */
        var node=boundary;

        while(node){

            var next=node.nextSibling;

            wrapper.appendChild(node);

            node=next;
        }


        return wrapper;
    }


    function makeFirstSectionCards(wrapper){

        var firstH2 =
            wrapper.querySelector(
                ':scope > h2'
            );

        if(!firstH2){
            return;
        }


        var nodes=[];
        var node=firstH2.nextElementSibling;

        while(
            node &&
            node.tagName !== 'H2'
        ){

            nodes.push(node);
            node=node.nextElementSibling;
        }


        var h3Indexes=[];

        nodes.forEach(function(el,index){

            if(el.tagName === 'H3'){
                h3Indexes.push(index);
            }

        });


        /*
         * Only transform sections that genuinely contain
         * several parallel H3 routes.
         */
        if(h3Indexes.length < 2){
            return;
        }


        var grid =
            document.createElement('div');

        grid.className =
            'mlmr-rigging-route-grid-v2';


        var firstH3=
            nodes[h3Indexes[0]];

        firstH3.parentNode.insertBefore(
            grid,
            firstH3
        );


        h3Indexes.forEach(
            function(startIndex,routeIndex){

                var endIndex =
                    routeIndex + 1 < h3Indexes.length
                    ? h3Indexes[routeIndex + 1]
                    : nodes.length;


                var card =
                    document.createElement('section');

                card.className =
                    'mlmr-rigging-route-card-v2';


                for(
                    var i=startIndex;
                    i<endIndex;
                    i++
                ){

                    if(nodes[i].parentNode){
                        card.appendChild(nodes[i]);
                    }
                }


                grid.appendChild(card);
            }
        );
    }


    function enhanceLists(
        wrapper,
        categoryId
    ){

        /*
         * Standing rigging:
         * an ordered list with several steps is a real
         * process, so retain numbering and improve it.
         */
        if(categoryId === 113){

            Array.prototype.slice.call(
                wrapper.querySelectorAll('ol')
            ).forEach(function(list){

                if(
                    list.closest(
                        '.mlmr-rigging-steps-v2'
                    )
                ){
                    return;
                }


                var direct =
                    directChildren(list)
                        .filter(function(li){
                            return li.tagName === 'LI';
                        });


                if(direct.length >= 4){

                    list.classList.add(
                        'mlmr-rigging-steps-v2'
                    );
                }

            });
        }


        /*
         * Short flat ULs become checklist / benefit cards.
         * Nested lists inside sequential steps are excluded.
         */
        Array.prototype.slice.call(
            wrapper.querySelectorAll('ul')
        ).forEach(function(list){

            if(
                list.closest(
                    '.mlmr-rigging-steps-v2'
                )
            ){
                return;
            }


            var direct =
                directChildren(list)
                    .filter(function(li){
                        return li.tagName === 'LI';
                    });


            if(
                direct.length >= 3 &&
                direct.length <= 8
            ){

                list.classList.add(
                    'mlmr-rigging-checklist-v2'
                );
            }

        });
    }


    function enhanceGuideLinks(wrapper){

        var sectionHeadings =
            Array.prototype.slice.call(
                wrapper.querySelectorAll(
                    ':scope > h2'
                )
            );


        sectionHeadings.forEach(function(h2){

            var title=clean(h2.textContent);

            if(
                title.indexOf(
                    'plan your standing rigging replacement'
                ) === -1 &&
                title.indexOf(
                    'more information'
                ) === -1 &&
                title.indexOf(
                    'guidance'
                ) === -1
            ){
                return;
            }


            var candidates=[];
            var node=h2.nextElementSibling;


            while(
                node &&
                node.tagName !== 'H2'
            ){

                var a=null;

                if(
                    node.tagName === 'H3' ||
                    node.tagName === 'H4'
                ){
                    a=node.querySelector('a');
                }


                if(
                    !a &&
                    node.tagName === 'P' &&
                    clean(node.textContent).length < 130
                ){
                    a=node.querySelector('a');
                }


                if(a){
                    candidates.push({
                        node:node,
                        link:a
                    });
                }


                node=node.nextElementSibling;
            }


            if(candidates.length < 2){
                return;
            }


            var grid =
                document.createElement('div');

            grid.className =
                'mlmr-rigging-link-grid-v2';


            candidates[0].node
                .parentNode
                .insertBefore(
                    grid,
                    candidates[0].node
                );


            candidates.forEach(function(item){

                var card =
                    document.createElement('div');

                card.className =
                    'mlmr-rigging-link-card-v2';


                /*
                 * Keep the existing link URL and text.
                 */
                card.appendChild(
                    item.link
                );

                grid.appendChild(card);

                if(
                    item.node.parentNode &&
                    item.node.textContent.trim() === ''
                ){
                    item.node.remove();
                }else if(
                    item.node.parentNode &&
                    (
                        item.node.tagName === 'H3' ||
                        item.node.tagName === 'H4'
                    )
                ){
                    item.node.remove();
                }

            });

        });
    }


    function enhanceClosing(wrapper){

        var paragraphs =
            Array.prototype.slice.call(
                wrapper.querySelectorAll(
                    ':scope > p'
                )
            );


        if(!paragraphs.length){
            return;
        }


        var finalP =
            paragraphs[paragraphs.length - 1];

        var text =
            clean(finalP.textContent);


        if(
            text.length > 80 &&
            (
                text.indexOf(
                    'martin leaning'
                ) !== -1 ||
                text.indexOf(
                    'contact'
                ) !== -1 ||
                text.indexOf(
                    'professional'
                ) !== -1 ||
                text.indexOf(
                    'help'
                ) !== -1
            )
        ){

            finalP.classList.add(
                'mlmr-rigging-final-v2'
            );
        }
    }


    function init(){

        if(!document.body){
            return;
        }


        var categoryId=null;
        var boundaryText='';


        if(
            document.body.classList.contains(
                'category-id-11'
            )
        ){

            categoryId=11;

            boundaryText=
                'running rigging replacement for yachts & dinghies';

        }else if(
            document.body.classList.contains(
                'category-id-113'
            )
        ){

            categoryId=113;

            boundaryText=
                'standing rigging replacement for yachts & dinghies';

        }else{

            return;
        }


        var content =
            document.querySelector(
                '.mlmr-rigging-category-description .description-content'
            );


        if(!content){
            return;
        }


        var boundary =
            findHeading(
                content,
                boundaryText
            );


        if(!boundary){
            return;
        }


        var wrapper =
            createEditorialWrapper(
                content,
                boundary
            );


        if(!wrapper){
            return;
        }


        makeFirstSectionCards(wrapper);

        enhanceLists(
            wrapper,
            categoryId
        );

        enhanceGuideLinks(wrapper);

        enhanceClosing(wrapper);

    }


    if(
        document.readyState === 'loading'
    ){

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    }else{

        init();
    }

})();

/* END MLMR_RIGGING_EDITORIAL_REFINEMENT_V2 */


/* =========================================================
   MLMR_CATEGORY_COMMERCIAL_RANGE_MORELESS_V4

   Supersedes the earlier no-products decision.

   RULE:
   - commercial range + substantial content = MORE / LESS
   - genuinely short content = fully visible
   - empty leaf category = fully visible

   A commercial range can be:
   - actual product cards
   - child-category Product Range
   - populated product listing

   Explicit correction IDs:
   5, 14, 57, 58, 59
   ========================================================= */

(function(){

    function clean(value){

        return (value || '')
            .replace(/\s+/g,' ')
            .trim()
            .toLowerCase();
    }


    function categoryId(){

        if(!document.body){
            return null;
        }

        var classes =
            Array.prototype.slice.call(
                document.body.classList
            );

        for(var i=0;i<classes.length;i++){

            var m =
                classes[i].match(
                    /^category-id-(\d+)$/
                );

            if(m){
                return parseInt(m[1],10);
            }
        }

        return null;
    }


    function hasProductRangeHeading(){

        var headings =
            document.querySelectorAll(
                'main h2, main h3, main h4'
            );

        for(var i=0;i<headings.length;i++){

            if(
                clean(headings[i].textContent) ===
                'product range'
            ){
                return true;
            }
        }

        return false;
    }


    function hasRenderedProducts(){

        return !!document.querySelector(
            '#js-product-list .product-miniature,' +
            '#js-product-list .js-product-miniature,' +
            '#js-product-list article,' +
            '.products .product-miniature,' +
            'article.product-miniature,' +
            '[data-id-product]'
        );
    }


    function hasPopulatedListingText(){

        var area =
            document.querySelector(
                '#js-product-list'
            ) ||
            document.querySelector(
                'main'
            );

        if(!area){
            return false;
        }

        var text =
            clean(area.textContent);

        /*
         * Covers SmartStore / PrestaShop:
         * "Showing 1-13 of 13 item(s)"
         */
        return /showing\s+\d+\s*-\s*\d+\s+of\s+\d+\s+item/.test(
            text
        );
    }


    function applyRule(){

        var root =
            document.querySelector(
                '.mlmr-simple-category-content-v1'
            );

        if(!root){
            return;
        }


        var content =
            root.querySelector(
                '.mlmr-simple-category-expanded-v1'
            );

        var row =
            root.querySelector(
                '.mlmr-simple-category-toggle-row-v2'
            );

        var button =
            root.querySelector(
                '.mlmr-simple-category-toggle-v2'
            );


        if(!content || !row || !button){
            return;
        }


        var raw =
            (content.textContent || '')
                .replace(/\s+/g,' ')
                .trim();


        var wordCount =
            raw
            ? raw.split(/\s+/).length
            : 0;


        var hasStructure =
            !!content.querySelector(
                'h2,h3,h4,ul,ol,table'
            );


        var substantial =
            wordCount >= 100 ||
            hasStructure;


        /*
         * These five were reviewed manually and definitely
         * represent populated commercial category/range pages.
         */
        var forceCommercial = [
            5,
            14,
            57,
            58,
            59
        ].indexOf(categoryId()) !== -1;


        var commercialRange =
            forceCommercial ||
            hasRenderedProducts() ||
            hasProductRangeHeading() ||
            hasPopulatedListingText();


        /*
         * COMMERCIAL + SUBSTANTIAL
         *
         * Collapse the detailed SEO/editorial content.
         */
        if(
            commercialRange &&
            substantial
        ){

            content.classList.add(
                'is-collapsed'
            );

            row.hidden=false;
            row.style.removeProperty(
                'display'
            );

            button.hidden=false;

            button.setAttribute(
                'aria-expanded',
                'false'
            );

            button.textContent='MORE';

            return;
        }


        /*
         * SHORT CONTENT OR TRUE EMPTY LEAF
         *
         * Keep fully visible.
         */
        content.classList.remove(
            'is-collapsed'
        );

        row.hidden=true;
        row.style.display='none';

        button.hidden=true;

        button.setAttribute(
            'aria-expanded',
            'true'
        );
    }


    /*
     * Run after the older adaptive/no-product rules.
     */
    if(document.readyState === 'loading'){

        document.addEventListener(
            'DOMContentLoaded',
            applyRule
        );

    }else{

        applyRule();
    }


    /*
     * Reconfirm after SmartStore/product modules have
     * completed their initial page rendering.
     */
    window.addEventListener(
        'load',
        applyRule
    );

})();

/* END MLMR_CATEGORY_COMMERCIAL_RANGE_MORELESS_V4 */

/* =========================================================
   MLMR_RIGGING_MORELESS_V4

   Keep approved measurement section permanently visible.
   Collapse only the lower editorial content.
   ========================================================= */

(function(){

    function init(){

        if(!document.body){
            return;
        }


        if(
            !document.body.classList.contains('category-id-11') &&
            !document.body.classList.contains('category-id-113')
        ){
            return;
        }


        var description =
            document.querySelector(
                '.category-description.mlmr-rigging-category-description'
            );

        var outerContent =
            description
            ? description.querySelector(
                ':scope > .description-content'
            )
            : null;

        var editorial =
            document.querySelector(
                '.mlmr-rigging-editorial-v2'
            );


        if(
            !description ||
            !outerContent ||
            !editorial
        ){
            return;
        }


        /*
         * The OLD system collapsed the complete category
         * description.
         *
         * We now keep that outer wrapper permanently open
         * and collapse only the lower editorial section.
         */

        outerContent.classList.remove(
            'is-collapsed'
        );


        /*
         * Avoid duplicate controls.
         */

        if(
            editorial.parentNode.querySelector(
                ':scope > .mlmr-rigging-editorial-toggle-row-v4'
            )
        ){
            return;
        }


        var row =
            document.createElement('div');

        row.className =
            'mlmr-rigging-editorial-toggle-row-v4';


        var button =
            document.createElement('button');

        button.type='button';

        button.className =
            'toggle-description mlmr-rigging-editorial-toggle-v4';

        button.textContent='MORE';

        button.setAttribute(
            'aria-expanded',
            'false'
        );


        row.appendChild(button);


        /*
         * Same logical location used on other categories:
         * visible intro / key content
         * MORE
         * detailed editorial content
         */

        editorial.parentNode.classList.add(
            'mlmr-rigging-toggle-parent-v9'
        );

        editorial.parentNode.insertBefore(
            row,
            editorial
        );


        /*
         * Start collapsed.
         */

        editorial.classList.add(
            'is-collapsed'
        );


        button.addEventListener(
            'click',
            function(){

                var collapsed =
                    editorial.classList.toggle(
                        'is-collapsed'
                    );


                button.textContent =
                    collapsed
                    ? 'MORE'
                    : 'LESS';


                button.setAttribute(
                    'aria-expanded',
                    collapsed
                    ? 'false'
                    : 'true'
                );

            }
        );

    }


    if(document.readyState === 'loading'){

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    }else{

        init();

    }

})();

/* END MLMR_RIGGING_MORELESS_V4 */

/* MLMR_RIGGING_MORELESS_V4_DUPLICATE_REMOVED_V9 */


/* =========================================================
   MLMR_CATEGORY_FAMILY_REFINEMENT_V12

   Families:
   - Rigging Hardware
   - Mast Parts & Spares
   - Kicker Systems

   Product/type alternatives are choices, not steps.
   ========================================================= */

(function () {

    var scopedCategoryIds = [
        /* Kicker Systems */
        12,

        /* Rigging Hardware family */
        10, 33, 34, 35, 36, 37, 38, 39, 73,
        125, 126, 127,

        /* Mast Parts & Spares family */
        24, 25, 26, 27, 28, 29, 30, 31, 74,
        114, 115, 117
    ];


    function getCategoryId() {

        var match =
            document.body.className.match(
                /(?:^|\s)category-id-(\d+)(?:\s|$)/
            );

        return match
            ? parseInt(match[1], 10)
            : null;
    }


    function cleanNumberPrefix(text) {

        return String(text || '').replace(
            /^\s*\d+\s*[\.\)\:\-]\s*/,
            ''
        );
    }


    function stripHeadingNumber(heading) {

        var walker =
            document.createTreeWalker(
                heading,
                NodeFilter.SHOW_TEXT
            );

        var node;

        while ((node = walker.nextNode())) {

            if (!node.nodeValue.trim()) {
                continue;
            }

            var cleaned =
                cleanNumberPrefix(node.nodeValue);

            if (cleaned !== node.nodeValue) {

                node.nodeValue = cleaned;

                heading.classList.add(
                    'mlmr-choice-heading-v12'
                );

                return true;
            }

            return false;
        }

        return false;
    }


    function previousHeading(element) {

        var node =
            element.previousElementSibling;

        while (node) {

            if (/^H[2-4]$/.test(node.tagName)) {
                return node;
            }

            node =
                node.previousElementSibling;
        }

        return null;
    }


    function isChoiceList(list) {

        var heading =
            previousHeading(list);

        if (!heading) {
            return false;
        }

        var text =
            heading.textContent
                .replace(/\s+/g, ' ')
                .trim()
                .toLowerCase();

        return (
            /product categor/.test(text) ||
            /key product/.test(text) ||
            /types? of .*available/.test(text) ||
            /types? available/.test(text) ||
            /hardware categor/.test(text) ||
            /component categor/.test(text) ||
            /system options?/.test(text)
        );
    }


    function extractListTitle(item) {

        var first =
            item.firstElementChild;

        if (
            first &&
            /^(STRONG|B)$/.test(first.tagName)
        ) {

            var strongTitle =
                cleanNumberPrefix(
                    first.textContent.trim()
                );

            first.remove();

            return strongTitle;
        }


        var nodes =
            Array.prototype.slice.call(
                item.childNodes
            );

        for (var i = 0; i < nodes.length; i++) {

            var node = nodes[i];

            if (
                node.nodeType === 1 &&
                /^(UL|OL|P|DIV)$/.test(node.tagName)
            ) {
                break;
            }

            if (node.nodeType === 3) {

                var raw =
                    node.nodeValue.trim();

                if (!raw) {
                    continue;
                }

                var title =
                    cleanNumberPrefix(raw);

                node.nodeValue =
                    node.nodeValue.replace(
                        raw,
                        ''
                    );

                return title;
            }
        }

        return '';
    }


    function convertChoiceLists(root) {

        var lists =
            Array.prototype.slice.call(
                root.querySelectorAll('ol')
            );

        lists.forEach(function (list) {

            if (
                list.classList.contains(
                    'mlmr-choice-grid-v12'
                )
            ) {
                return;
            }

            if (!isChoiceList(list)) {
                return;
            }

            var items =
                Array.prototype.slice.call(
                    list.children
                ).filter(function (item) {
                    return item.tagName === 'LI';
                });

            if (items.length < 2) {
                return;
            }


            var grid =
                document.createElement('div');

            grid.className =
                'mlmr-choice-grid-v12';


            items.forEach(function (item) {

                var title =
                    extractListTitle(item);

                if (!title) {
                    return;
                }


                var card =
                    document.createElement('div');

                card.className =
                    'mlmr-choice-card-v12';


                var heading =
                    document.createElement('h3');

                heading.className =
                    'mlmr-choice-card-title-v12';

                heading.textContent =
                    title;


                card.appendChild(heading);


                while (item.firstChild) {

                    card.appendChild(
                        item.firstChild
                    );
                }


                grid.appendChild(card);
            });


            if (grid.children.length) {

                list.parentNode.replaceChild(
                    grid,
                    list
                );
            }
        });
    }


    function removeInlineLinkUnderlines(root) {

        root.querySelectorAll(
            'a[style]'
        ).forEach(function (link) {

            var decoration =
                link.style.getPropertyValue(
                    'text-decoration'
                );

            var decorationLine =
                link.style.getPropertyValue(
                    'text-decoration-line'
                );


            if (/underline/i.test(decoration)) {

                link.style.removeProperty(
                    'text-decoration'
                );
            }


            if (/underline/i.test(decorationLine)) {

                link.style.removeProperty(
                    'text-decoration-line'
                );
            }


            var remaining =
                link.getAttribute('style');

            if (
                !remaining ||
                !remaining.trim()
            ) {

                link.removeAttribute(
                    'style'
                );
            }
        });
    }


    function wrapSectionBody(
        heading,
        wrapperClass
    ) {

        if (
            heading.nextElementSibling &&
            heading.nextElementSibling
                .classList.contains(
                    wrapperClass
                )
        ) {
            return;
        }


        var wrapper =
            document.createElement('div');

        wrapper.className =
            wrapperClass;


        var node =
            heading.nextSibling;

        var moved = false;


        while (node) {

            var next =
                node.nextSibling;


            if (
                node.nodeType === 1 &&
                /^H[1-4]$/.test(
                    node.tagName
                )
            ) {
                break;
            }


            wrapper.appendChild(node);

            moved = true;

            node = next;
        }


        if (moved) {

            heading.parentNode.insertBefore(
                wrapper,
                node
            );

        } else {

            wrapper.remove();
        }
    }


    function refineLowerSections(root) {

        var headings =
            Array.prototype.slice.call(
                root.querySelectorAll(
                    'h2,h3,h4'
                )
            );


        headings.forEach(function (heading) {

            var text =
                heading.textContent
                    .replace(/\s+/g, ' ')
                    .trim();

            var lower =
                text.toLowerCase();


            if (
                lower === 'conclusion' ||
                lower === 'final thoughts'
            ) {

                heading.textContent =
                    'Final Thoughts';

                heading.classList.add(
                    'mlmr-final-heading-v12'
                );

                wrapSectionBody(
                    heading,
                    'mlmr-final-panel-v12'
                );

                return;
            }


            if (
                /^additional /.test(lower) ||
                /^specialized /.test(lower) ||
                /^specialised /.test(lower) ||
                /^choosing /.test(lower) ||
                /^selection /.test(lower) ||
                /^which /.test(lower) ||
                /^need help/.test(lower)
            ) {

                heading.classList.add(
                    'mlmr-guidance-heading-v12'
                );

                wrapSectionBody(
                    heading,
                    'mlmr-guidance-panel-v12'
                );
            }
        });
    }


    function init() {

        var categoryId =
            getCategoryId();

        if (
            scopedCategoryIds.indexOf(
                categoryId
            ) === -1
        ) {
            return;
        }


        var root =
            document.querySelector(
                '.category-description.mlmr-simple-category-content-v1'
            ) ||
            document.querySelector(
                '.category-description'
            );


        if (!root) {
            return;
        }


        root.classList.add(
            'mlmr-category-family-refine-v12'
        );


        /*
         * Product/type choices are alternatives,
         * therefore numeric prefixes are inappropriate.
         *
         * Only H3/H4 are altered. Major H2 hierarchy
         * remains untouched.
         */

        root.querySelectorAll(
            'h3,h4'
        ).forEach(function (heading) {

            stripHeadingNumber(
                heading
            );
        });


        /*
         * Convert semantic choice OLs into H3 cards.
         * Genuine instructional / sequential OLs remain OLs.
         */

        convertChoiceLists(root);


        /*
         * Remove inline hyperlink underline declarations
         * while preserving every href and link.
         */

        removeInlineLinkUnderlines(root);


        /*
         * Standardise lower editorial sections.
         */

        refineLowerSections(root);
    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();
    }

})();

/* END MLMR_CATEGORY_FAMILY_REFINEMENT_V12 */

/* =========================================================
   MLMR_CATEGORY_REFINEMENT_V13

   Booms:
     18 Aluminium
     19 Carbon
     20 Dinghy
     32 Yacht Boom Spares

   Furling:
     9   Furling Systems
     131 Furlex Spares
     166 CX/GX Spares

   Block families:
     57 + descendants
     58 + descendants
     59 + descendants
   ========================================================= */

(function () {

    var blockIds = [
        57,75,76,77,78,79,80,81,128,129,130,
        58,82,83,84,85,
        59,86,87,88,90,92,93
    ];

    var scopedIds = [
        18,19,20,32,
        9,131,166
    ].concat(blockIds);


    function categoryId() {

        var m =
            document.body.className.match(
                /(?:^|\s)category-id-(\d+)(?:\s|$)/
            );

        return m
            ? parseInt(m[1],10)
            : null;
    }


    function rootDescription() {

        return (
            document.querySelector(
                '.category-description.mlmr-simple-category-content-v1'
            ) ||
            document.querySelector(
                '.category-description'
            )
        );
    }


    function cleanText(value) {

        return String(value || '')
            .replace(/\s+/g,' ')
            .trim();
    }


    function removeInlineUnderlines(root) {

        root.querySelectorAll(
            'a[style]'
        ).forEach(function (link) {

            [
                'text-decoration',
                'text-decoration-line'
            ].forEach(function (property) {

                var value =
                    link.style.getPropertyValue(
                        property
                    );

                if (/underline/i.test(value)) {

                    link.style.removeProperty(
                        property
                    );
                }
            });


            var style =
                link.getAttribute('style');

            if (!style || !style.trim()) {

                link.removeAttribute(
                    'style'
                );
            }
        });
    }


    function findHeading(root, regex) {

        var headings =
            root.querySelectorAll(
                'h2,h3,h4'
            );

        for (
            var i=0;
            i<headings.length;
            i++
        ) {

            if (
                regex.test(
                    cleanText(
                        headings[i].textContent
                    )
                )
            ) {

                return headings[i];
            }
        }

        return null;
    }


    function sectionNodes(heading) {

        var nodes = [];
        var level =
            parseInt(
                heading.tagName.substring(1),
                10
            );

        var node =
            heading.nextSibling;


        while (node) {

            if (
                node.nodeType === 1 &&
                /^H[2-4]$/.test(
                    node.tagName
                )
            ) {

                var nextLevel =
                    parseInt(
                        node.tagName.substring(1),
                        10
                    );

                if (nextLevel <= level) {
                    break;
                }
            }

            nodes.push(node);

            node =
                node.nextSibling;
        }

        return nodes;
    }


    function createSectionCard(
        heading,
        className
    ) {

        var card =
            document.createElement('section');

        card.className =
            className;


        var parent =
            heading.parentNode;

        var nodes =
            sectionNodes(heading);


        parent.insertBefore(
            card,
            heading
        );


        card.appendChild(
            heading
        );


        nodes.forEach(function (node) {

            card.appendChild(
                node
            );
        });


        return card;
    }


    /* -----------------------------------------------------
       BOOM IMAGE / COPY INTEGRATION
       Categories 18 + 19
       ----------------------------------------------------- */

    function improveBoomMedia(root) {

        var image =
            root.querySelector('img');

        if (!image) {
            return;
        }


        var imageBlock =
            image.closest('figure,p');

        if (!imageBlock) {

            imageBlock =
                image;
        }


        if (
            image.closest(
                '.mlmr-boom-media-v13'
            )
        ) {
            return;
        }


        var paragraphs = [];

        var previous =
            imageBlock.previousElementSibling;


        while (
            previous &&
            previous.tagName === 'P' &&
            paragraphs.length < 4
        ) {

            paragraphs.unshift(
                previous
            );

            previous =
                previous.previousElementSibling;
        }


        if (!paragraphs.length) {

            var next =
                imageBlock.nextElementSibling;

            while (
                next &&
                next.tagName === 'P' &&
                paragraphs.length < 3
            ) {

                paragraphs.push(
                    next
                );

                next =
                    next.nextElementSibling;
            }
        }


        if (!paragraphs.length) {
            return;
        }


        var wrapper =
            document.createElement('div');

        wrapper.className =
            'mlmr-boom-media-v13';


        var copy =
            document.createElement('div');

        copy.className =
            'mlmr-boom-media-copy-v13';


        var media =
            document.createElement('div');

        media.className =
            'mlmr-boom-media-image-v13';


        var first =
            paragraphs[0];


        first.parentNode.insertBefore(
            wrapper,
            first
        );


        wrapper.appendChild(copy);
        wrapper.appendChild(media);


        paragraphs.forEach(function (p) {

            copy.appendChild(p);
        });


        media.appendChild(
            imageBlock
        );
    }


    /* -----------------------------------------------------
       FURLING SYSTEM DECISION PANEL
       Category 9
       ----------------------------------------------------- */

    function improveFurlerDecision(root) {

        var lists =
            root.querySelectorAll(
                'ul,ol'
            );

        var target = null;


        for (
            var i=0;
            i<lists.length;
            i++
        ) {

            var text =
                cleanText(
                    lists[i].textContent
                ).toLowerCase();


            var hits = 0;

            [
                'forestay',
                'clevis',
                'sail area',
                'stem fitting',
                'electric',
                'hydraulic',
                'standing rigging'
            ].forEach(function (term) {

                if (
                    text.indexOf(term) !== -1
                ) {
                    hits++;
                }
            });


            if (
                hits >= 4 &&
                lists[i].children.length >= 5
            ) {

                target =
                    lists[i];

                break;
            }
        }


        if (!target) {
            return;
        }


        target.classList.add(
            'mlmr-furler-criteria-v13'
        );


        Array.prototype.forEach.call(
            target.children,
            function (item) {

                item.innerHTML =
                    item.innerHTML.replace(
                        /[;\.\s]+$/,
                        ''
                    );
            }
        );


        var before =
            target.previousElementSibling;

        if (
            before &&
            before.tagName === 'P'
        ) {

            before.classList.add(
                'mlmr-furler-criteria-intro-v13'
            );
        }


        var after =
            target.nextElementSibling;

        if (
            after &&
            after.tagName === 'P'
        ) {

            after.classList.add(
                'mlmr-furler-system-callout-v13'
            );
        }


        var heading =
            findHeading(
                root,
                /choosing.*(?:correct|right).*furler|choosing.*furler/i
            );


        if (heading) {

            heading.classList.add(
                'mlmr-furler-decision-heading-v13'
            );
        }
    }


    /* -----------------------------------------------------
       NEW BENEFIT-CARD TREATMENT
       Furlex / CX-GX spares
       ----------------------------------------------------- */

    function isLegacyBenefit(p) {

        return (
            p &&
            p.tagName === 'P' &&
            /^\s*(?:✅|✔️?|✓|☑️?|🔹)\s*/u.test(
                p.textContent || ''
            )
        );
    }


    function stripBenefitSymbol(p) {

        var walker =
            document.createTreeWalker(
                p,
                NodeFilter.SHOW_TEXT
            );

        var node;


        while (
            (node = walker.nextNode())
        ) {

            if (
                !node.nodeValue.trim()
            ) {
                continue;
            }


            node.nodeValue =
                node.nodeValue.replace(
                    /^\s*(?:✅|✔️?|✓|☑️?|🔹)\s*/u,
                    ''
                );

            break;
        }
    }


    function moderniseBenefits(root) {

        var paragraphs =
            Array.prototype.slice.call(
                root.querySelectorAll('p')
            );


        paragraphs.forEach(function (start) {

            if (
                !isLegacyBenefit(start) ||
                start.closest(
                    '.mlmr-benefit-grid-v13'
                )
            ) {
                return;
            }


            var run = [];
            var node = start;


            while (
                node &&
                isLegacyBenefit(node)
            ) {

                run.push(node);

                node =
                    node.nextElementSibling;
            }


            if (run.length < 2) {
                return;
            }


            var grid =
                document.createElement('div');

            grid.className =
                'mlmr-benefit-grid-v13';


            start.parentNode.insertBefore(
                grid,
                start
            );


            run.forEach(function (p) {

                stripBenefitSymbol(p);

                p.classList.add(
                    'mlmr-benefit-card-v13'
                );

                grid.appendChild(p);
            });
        });


        root.querySelectorAll('a').forEach(
            function (link) {

                var href =
                    link.getAttribute('href') || '';

                if (
                    /furlex.*spare.*parts.*list|spare-parts-lists/i.test(
                        href
                    )
                ) {

                    var p =
                        link.closest('p');

                    if (p) {

                        p.classList.add(
                            'mlmr-guidance-link-v13'
                        );
                    }
                }
            }
        );
    }


    /* -----------------------------------------------------
       CX/GX LEGACY CONTENT GRAPHICS
       Category 166
       ----------------------------------------------------- */

    function moderniseContentGraphics(root) {

        root.querySelectorAll(
            'img'
        ).forEach(function (img) {

            var declaredWidth =
                parseInt(
                    img.getAttribute('width') || '0',
                    10
                );


            /*
             * Avoid turning small icons into large images.
             */

            if (
                declaredWidth &&
                declaredWidth < 100
            ) {
                return;
            }


            img.classList.add(
                'mlmr-modern-content-image-v13'
            );


            [
                'border',
                'box-shadow',
                'background',
                'background-color',
                'padding',
                'float'
            ].forEach(function (property) {

                img.style.removeProperty(
                    property
                );
            });
        });
    }


    /* -----------------------------------------------------
       BLOCK FAMILIES:
       KEY FEATURES + COMMON USES / APPLICATIONS
       ----------------------------------------------------- */

    function pairBlockSections(root) {

        var features =
            findHeading(
                root,
                /key features/i
            );


        var uses =
            findHeading(
                root,
                /common uses|applications?/i
            );


        if (
            !features ||
            !uses ||
            features.parentNode !== uses.parentNode
        ) {
            return;
        }


        if (
            features.closest(
                '.mlmr-block-pair-v13'
            ) ||
            uses.closest(
                '.mlmr-block-pair-v13'
            )
        ) {
            return;
        }


        var parent =
            features.parentNode;


        var first =
            (
                features.compareDocumentPosition(uses) &
                Node.DOCUMENT_POSITION_FOLLOWING
            )
                ? features
                : uses;


        var pair =
            document.createElement('div');

        pair.className =
            'mlmr-block-pair-v13';


        parent.insertBefore(
            pair,
            first
        );


        var featureCard =
            createSectionCard(
                features,
                'mlmr-block-info-card-v13 mlmr-block-features-v13'
            );


        var useCard =
            createSectionCard(
                uses,
                'mlmr-block-info-card-v13 mlmr-block-uses-v13'
            );


        pair.appendChild(
            featureCard
        );

        pair.appendChild(
            useCard
        );
    }


    /* -----------------------------------------------------
       BALL BEARING ROOT - TECHNICAL FEATURE CARDS
       Category 59
       ----------------------------------------------------- */

    function improveBallBearingFeatures(root) {

        var heading =
            findHeading(
                root,
                /key features.*ball bearing|key features/i
            );

        if (!heading) {
            return;
        }


        var node =
            heading.nextElementSibling;

        var list = null;


        while (node) {

            if (
                /^H[2-4]$/.test(
                    node.tagName
                )
            ) {
                break;
            }

            if (
                node.tagName === 'OL' ||
                node.tagName === 'UL'
            ) {

                list = node;
                break;
            }

            node =
                node.nextElementSibling;
        }


        if (
            !list ||
            list.children.length < 3
        ) {
            return;
        }


        var grid =
            document.createElement('div');

        grid.className =
            'mlmr-ball-feature-grid-v13';


        Array.prototype.forEach.call(
            list.children,
            function (item) {

                var title = '';
                var body = '';


                var strong =
                    item.querySelector(
                        'strong,b'
                    );


                if (strong) {

                    title =
                        cleanText(
                            strong.textContent
                        );

                    var clone =
                        item.cloneNode(true);

                    var cloneStrong =
                        clone.querySelector(
                            'strong,b'
                        );

                    if (cloneStrong) {

                        cloneStrong.remove();
                    }

                    body =
                        cleanText(
                            clone.textContent
                                .replace(
                                    /^[\s–—\-:]+/,
                                    ''
                                )
                        );

                } else {

                    var raw =
                        cleanText(
                            item.textContent
                        );

                    var match =
                        raw.match(
                            /^(.+?)\s+[–—-]\s+(.+)$/
                        );

                    if (match) {

                        title =
                            match[1];

                        body =
                            match[2];

                    } else {

                        title = raw;
                    }
                }


                var card =
                    document.createElement(
                        'div'
                    );

                card.className =
                    'mlmr-ball-feature-card-v13';


                var h3 =
                    document.createElement(
                        'h3'
                    );

                h3.textContent =
                    title;


                card.appendChild(h3);


                if (body) {

                    var p =
                        document.createElement(
                            'p'
                        );

                    p.textContent =
                        body;

                    card.appendChild(p);
                }


                grid.appendChild(
                    card
                );
            }
        );


        list.parentNode.replaceChild(
            grid,
            list
        );
    }


    function init() {

        var id =
            categoryId();


        if (
            scopedIds.indexOf(id) === -1
        ) {
            return;
        }


        var root =
            rootDescription();


        if (!root) {
            return;
        }


        root.classList.add(
            'mlmr-category-refinement-v13'
        );


        /*
         * Remove inline hyperlink underlines from all
         * categories in this batch.
         */

        removeInlineUnderlines(root);


        /*
         * Boom image + copy integration.
         */

        if (
            id === 18 ||
            id === 19
        ) {

            improveBoomMedia(root);
        }


        /*
         * Furling decision criteria.
         */

        if (id === 9) {

            improveFurlerDecision(root);
        }


        /*
         * Furlex/CX-GX modern benefit treatment.
         */

        if (
            id === 131 ||
            id === 166
        ) {

            moderniseBenefits(root);
        }


        if (id === 166) {

            moderniseContentGraphics(root);
        }


        /*
         * Detailed Ball Bearing root first.
         */

        if (id === 59) {

            improveBallBearingFeatures(root);

        } else if (
            blockIds.indexOf(id) !== -1
        ) {

            pairBlockSections(root);
        }
    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();
    }

})();

/* END MLMR_CATEGORY_REFINEMENT_V13 */

/* =========================================================
   MLMR_LAYOUT_POLISH_V14

   - Sail Hardware panels
   - Brand / Shop title treatment
   - Aluminium + Carbon Booms always expanded
   - Rigging Hardware related-link cleanup
   - Standard category MORE spacing
   - Inline hyperlink underline cleanup
   ========================================================= */

(function () {

    function categoryId() {

        var m =
            document.body.className.match(
                /(?:^|\s)category-id-(\d+)(?:\s|$)/
            );

        return m
            ? parseInt(m[1],10)
            : null;
    }


    function categoryDescription() {

        return document.querySelector(
            '.category-description'
        );
    }


    function cleanText(value) {

        return String(value || '')
            .replace(/\s+/g,' ')
            .trim();
    }


    /* -----------------------------------------------------
       INLINE HYPERLINK UNDERLINES

       Apply this consistently to category editorial copy.
       Links themselves are retained.
       ----------------------------------------------------- */

    function removeInlineUnderlines() {

        document.querySelectorAll(
            '.category-description a[style]'
        ).forEach(function (link) {

            [
                'text-decoration',
                'text-decoration-line'
            ].forEach(function (property) {

                var value =
                    link.style.getPropertyValue(
                        property
                    );

                if (/underline/i.test(value)) {

                    link.style.removeProperty(
                        property
                    );
                }
            });


            var remaining =
                link.getAttribute('style');

            if (
                !remaining ||
                !remaining.trim()
            ) {

                link.removeAttribute(
                    'style'
                );
            }
        });
    }


    /* -----------------------------------------------------
       18 + 19 BOOMS

       These are editorial landing pages with no meaningful
       Product Range below the description.

       Full content should therefore remain visible.
       ----------------------------------------------------- */

    function fullBoomDescription(id) {

        if (
            id !== 18 &&
            id !== 19
        ) {
            return;
        }


        var root =
            categoryDescription();

        if (!root) {
            return;
        }


        root.classList.add(
            'mlmr-boom-full-description-v14'
        );


        var content =
            root.querySelector(
                '.description-content'
            );


        if (content) {

            content.classList.remove(
                'is-collapsed'
            );

            content.classList.remove(
                'no-paragraph'
            );
        }


        root.querySelectorAll(
            '.toggle-description,' +
            '.mlmr-toggle-description'
        ).forEach(function (button) {

            button.remove();
        });
    }


    /* -----------------------------------------------------
       SAIL HARDWARE - CATEGORY 15

       Convert the four sail-car systems into clean panels.
       ----------------------------------------------------- */

    function sailHardwarePanels(id) {

        if (id !== 15) {
            return;
        }


        var root =
            categoryDescription();

        if (!root) {
            return;
        }


        var headings =
            root.querySelectorAll(
                'h2,h3,h4'
            );

        var heading = null;


        for (
            var i=0;
            i<headings.length;
            i++
        ) {

            if (
                /sail cars.*full.?batten/i.test(
                    cleanText(
                        headings[i].textContent
                    )
                )
            ) {

                heading =
                    headings[i];

                break;
            }
        }


        if (!heading) {
            return;
        }


        var candidates = [];
        var node =
            heading.nextElementSibling;


        while (node) {

            if (
                /^H[1-4]$/.test(
                    node.tagName
                )
            ) {
                break;
            }


            if (
                node.classList &&
                node.classList.contains(
                    'mlmr_read_more_less'
                )
            ) {
                break;
            }


            if (node.tagName === 'P') {

                candidates.push(node);
            }


            node =
                node.nextElementSibling;
        }


        var cards = [];


        for (
            var j=0;
            j<candidates.length;
            j++
        ) {

            var titleText =
                cleanText(
                    candidates[j].textContent
                );


            if (
                !/^(IWS|MDS|RCB|OWS)\s*[–—-]/i.test(
                    titleText
                )
            ) {
                continue;
            }


            var description =
                candidates[j+1];


            if (
                !description ||
                description.tagName !== 'P'
            ) {
                continue;
            }


            cards.push({
                titleNode:candidates[j],
                bodyNode:description
            });

            j++;
        }


        if (cards.length < 3) {
            return;
        }


        var grid =
            document.createElement('div');

        grid.className =
            'mlmr-sail-hardware-grid-v14';


        heading.parentNode.insertBefore(
            grid,
            cards[0].titleNode
        );


        cards.forEach(function (pair) {

            var card =
                document.createElement('div');

            card.className =
                'mlmr-sail-hardware-card-v14';


            var h4 =
                document.createElement('h4');

            h4.innerHTML =
                pair.titleNode.innerHTML;


            var p =
                document.createElement('p');

            p.innerHTML =
                pair.bodyNode.innerHTML;


            card.appendChild(h4);
            card.appendChild(p);

            grid.appendChild(card);


            pair.titleNode.remove();
            pair.bodyNode.remove();
        });
    }


    /* -----------------------------------------------------
       CATEGORY 10

       Clean up the current loose related-link section.
       ----------------------------------------------------- */

    function riggingHardwareRelatedLinks(id) {

        if (id !== 10) {
            return;
        }


        var root =
            categoryDescription();

        if (!root) {
            return;
        }


        var paragraphs =
            root.querySelectorAll('p');

        var intro = null;


        for (
            var i=0;
            i<paragraphs.length;
            i++
        ) {

            if (
                /beyond hardware.*also supplies/i.test(
                    cleanText(
                        paragraphs[i].textContent
                    )
                )
            ) {

                intro =
                    paragraphs[i];

                break;
            }
        }


        if (!intro) {
            return;
        }


        var panel =
            intro.closest(
                '.mlmr-guidance-panel-v12'
            );


        if (!panel) {
            return;
        }


        var links =
            Array.prototype.slice.call(
                panel.querySelectorAll(
                    'a[href]'
                )
            );


        if (links.length < 4) {
            return;
        }


        var data =
            links.map(function (link) {

                return {
                    href:
                        link.getAttribute('href'),
                    html:
                        link.innerHTML
                };
            });


        /*
         * Remove the old punctuation / fragmented layout,
         * retaining only the clean introductory sentence.
         */

        Array.prototype.slice.call(
            panel.childNodes
        ).forEach(function (child) {

            if (child !== intro) {

                panel.removeChild(child);
            }
        });


        var grid =
            document.createElement('div');

        grid.className =
            'mlmr-related-link-grid-v14';


        data.forEach(function (item) {

            var link =
                document.createElement('a');

            link.className =
                'mlmr-related-link-card-v14';

            link.href =
                item.href;

            link.innerHTML =
                '<span>' +
                item.html +
                '</span>' +
                '<span aria-hidden="true">›</span>';


            grid.appendChild(link);
        });


        panel.appendChild(grid);

        panel.classList.add(
            'mlmr-related-links-panel-v14'
        );
    }


    /* -----------------------------------------------------
       BRAND PAGES + SHOP

       Restrained title treatment only.
       ----------------------------------------------------- */

    function pageTitleTreatment(id) {

        var isBrandPage =
            document.body.id === 'manufacturer' ||
            document.body.classList.contains(
                'page-manufacturer'
            );


        var isShop =
            id === 2;


        if (
            !isBrandPage &&
            !isShop
        ) {
            return;
        }


        var title =
            document.querySelector(
                '#main h1'
            ) ||
            document.querySelector(
                '.page-header h1'
            );


        if (title) {

            title.classList.add(
                'mlmr-simple-page-title-v14'
            );
        }
    }


    /* -----------------------------------------------------
       STANDARD MORE → PRODUCT COUNT SPACING

       Exclude bespoke rigging pages already individually
       tuned, plus boom pages which no longer use MORE.
       ----------------------------------------------------- */

    function standardMoreSpacing(id) {

        if (
            id === 11 ||
            id === 113 ||
            id === 18 ||
            id === 19
        ) {
            return;
        }


        document.querySelectorAll(
            '.category-description button'
        ).forEach(function (button) {

            var text =
                cleanText(
                    button.textContent
                ).toUpperCase();


            if (
                text !== 'MORE' &&
                text !== 'READ MORE' &&
                text !== 'LESS' &&
                text !== 'READ LESS'
            ) {
                return;
            }


            button.classList.add(
                'mlmr-standard-more-v14'
            );


            var parent =
                button.closest(
                    '.category-description'
                );


            if (parent) {

                parent.classList.add(
                    'mlmr-standard-more-parent-v14'
                );
            }
        });
    }


    function init() {

        var id =
            categoryId();


        removeInlineUnderlines();

        fullBoomDescription(id);

        sailHardwarePanels(id);

        riggingHardwareRelatedLinks(id);

        pageTitleTreatment(id);

        standardMoreSpacing(id);
    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();
    }

})();

/* END MLMR_LAYOUT_POLISH_V14 */

/* =========================================================
   MLMR_LAYOUT_POLISH_V15

   10  Rigging Hardware
   18  Aluminium Booms
   19  Carbon Booms
   2   Shop
   ========================================================= */

(function () {

    function categoryId() {

        var match =
            document.body.className.match(
                /(?:^|\s)category-id-(\d+)(?:\s|$)/
            );

        return match
            ? parseInt(match[1], 10)
            : null;
    }


    function cleanText(value) {

        return String(value || '')
            .replace(/\s+/g, ' ')
            .trim();
    }


    /* -----------------------------------------------------
       CATEGORY 10

       V14 retained the original link innerHTML.
       Some original links contained strong / underline tags.

       Convert every card label back to clean plain text.
       ----------------------------------------------------- */

    function normaliseRiggingHardwareLinks(id) {

        if (id !== 10) {
            return;
        }


        document.querySelectorAll(
            '.mlmr-related-link-card-v14'
        ).forEach(function (card) {

            var label =
                card.querySelector(
                    'span:first-child'
                );

            if (!label) {
                return;
            }


            var text =
                cleanText(
                    label.textContent
                );


            /*
             * Replacing textContent deliberately removes
             * inherited strong/u/span formatting but keeps
             * the link and URL completely unchanged.
             */

            label.textContent = text;


            card.classList.add(
                'mlmr-related-link-card-v15'
            );
        });
    }


    /* -----------------------------------------------------
       CATEGORIES 18 + 19

       Change rigid grid to real text wrapping.

       Move the following boom paragraphs into the same
       media section and put the image first so it can float
       right while all copy wraps naturally around it.
       ----------------------------------------------------- */

    function improveBoomWrap(id) {

        if (
            id !== 18 &&
            id !== 19
        ) {
            return;
        }


        var wrapper =
            document.querySelector(
                '.mlmr-boom-media-v13'
            );


        if (!wrapper) {
            return;
        }


        if (
            wrapper.classList.contains(
                'mlmr-boom-wrap-v15'
            )
        ) {
            return;
        }


        var copy =
            wrapper.querySelector(
                '.mlmr-boom-media-copy-v13'
            );


        var media =
            wrapper.querySelector(
                '.mlmr-boom-media-image-v13'
            );


        if (
            !copy ||
            !media
        ) {
            return;
        }


        /*
         * Include the immediately-following boom narrative
         * paragraphs in the wrap area.
         *
         * Stop at the next heading/section.
         */

        var next =
            wrapper.nextElementSibling;

        var moved = 0;


        while (
            next &&
            next.tagName === 'P' &&
            moved < 4
        ) {

            var after =
                next.nextElementSibling;


            copy.appendChild(
                next
            );


            moved++;

            next = after;
        }


        /*
         * Float must appear before the text it affects.
         */

        if (
            wrapper.firstElementChild !== media
        ) {

            wrapper.insertBefore(
                media,
                wrapper.firstElementChild
            );
        }


        wrapper.classList.add(
            'mlmr-boom-wrap-v15'
        );
    }


    function init() {

        var id =
            categoryId();


        normaliseRiggingHardwareLinks(id);

        improveBoomWrap(id);
    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();
    }

})();

/* END MLMR_LAYOUT_POLISH_V15 */

/* =========================================================
   MLMR_LAYOUT_REFINEMENT_V16
   ========================================================= */

(function () {

    function categoryId() {

        var match =
            document.body.className.match(
                /(?:^|\s)category-id-(\d+)(?:\s|$)/
            );

        return match
            ? parseInt(match[1],10)
            : null;
    }


    function tidyRiggingHardware(id) {

        if (id !== 10) {
            return;
        }


        var labels =
            document.querySelectorAll(
                '.mlmr-related-link-card-v14 span:first-child'
            );


        var replacements = {
            'masts':
                'Masts',

            'furling systems':
                'Furling Systems',

            'standing rigging':
                'Standing Rigging',

            'running rigging, including halyards, sheets, and lines.':
                'Running Rigging, Including Halyards, Sheets and Lines',

            'cleats':
                'Cleats',

            'blocks':
                'Blocks',

            'winches':
                'Winches'
        };


        labels.forEach(function (label) {

            var key =
                label.textContent
                    .replace(/\s+/g,' ')
                    .trim()
                    .toLowerCase();


            if (replacements[key]) {

                label.textContent =
                    replacements[key];
            }
        });
    }


    /* -----------------------------------------------------
       BOOMS

       Put the image at the category-description level.
       A float at this level allows subsequent paragraphs
       AND section headings to flow around the image.
       ----------------------------------------------------- */

    function boomFloat(id) {

        if (
            id !== 18 &&
            id !== 19
        ) {
            return;
        }


        var wrapper =
            document.querySelector(
                '.mlmr-boom-media-v13'
            );


        if (!wrapper) {
            return;
        }


        var media =
            wrapper.querySelector(
                '.mlmr-boom-media-image-v13'
            );


        if (!media) {
            return;
        }


        var parent =
            wrapper.parentNode;


        if (
            !media.classList.contains(
                'mlmr-boom-global-float-v16'
            )
        ) {

            parent.insertBefore(
                media,
                wrapper
            );


            media.classList.add(
                'mlmr-boom-global-float-v16'
            );
        }


        wrapper.classList.add(
            'mlmr-boom-copy-compact-v16'
        );
    }


    /* -----------------------------------------------------
       CMS 434 - RIGGING COST GUIDE

       Restore semantic visual hierarchy only.
       Do NOT rewrite calculator content.
       ----------------------------------------------------- */

    function riggingCostGuide() {

        if (
            !/\/content\/434-rigging-cost-guide(?:$|[?#])/i.test(
                window.location.pathname +
                window.location.search
            ) &&
            !/\/content\/434-rigging-cost-guide/i.test(
                window.location.href
            )
        ) {
            return;
        }


        document.body.classList.add(
            'mlmr-rigging-cost-guide-v16'
        );


        var main =
            document.querySelector('#main');

        if (!main) {
            return;
        }


        var h1 =
            main.querySelector('h1');

        if (h1) {

            h1.classList.add(
                'mlmr-cms434-title-v16'
            );
        }


        main.querySelectorAll(
            'h2'
        ).forEach(function (heading) {

            heading.classList.add(
                'mlmr-cms434-h2-v16'
            );
        });


        main.querySelectorAll(
            'h3'
        ).forEach(function (heading) {

            heading.classList.add(
                'mlmr-cms434-h3-v16'
            );
        });


        /*
         * First meaningful paragraph beneath the H1 gets
         * the standard introductory treatment.
         */

        var paragraphs =
            main.querySelectorAll('p');


        for (
            var i=0;
            i<paragraphs.length;
            i++
        ) {

            if (
                paragraphs[i].textContent.trim()
            ) {

                paragraphs[i].classList.add(
                    'mlmr-cms434-intro-v16'
                );

                break;
            }
        }
    }


    function init() {

        var id =
            categoryId();


        tidyRiggingHardware(id);

        boomFloat(id);

        riggingCostGuide();
    }


    if (
        document.readyState === 'loading'
    ) {

        document.addEventListener(
            'DOMContentLoaded',
            init
        );

    } else {

        init();
    }

})();

/* END MLMR_LAYOUT_REFINEMENT_V16 */


/* MLMR_SPARCRAFT_225_REMOVE_READ_MORE_V2 */
(function () {

    function mlmrFixSparcraftDescription() {

        if (
            !document.body ||
            !document.body.classList.contains('category-id-225')
        ) {
            return;
        }

        var content =
            document.getElementById('category-description-content');

        if (content) {
            content.style.maxHeight = 'none';
            content.style.height = 'auto';
            content.style.overflow = 'visible';
        }

        document.querySelectorAll(
            'button[aria-controls="category-description-content"],' +
            'button[data-more-label="Read More"],' +
            '.category-description .toggle-description'
        ).forEach(function (button) {
            button.remove();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            mlmrFixSparcraftDescription
        );
    } else {
        mlmrFixSparcraftDescription();
    }

    /*
     * SmartStore can initialise its category description control
     * after other DOM-ready handlers.
     */
    setTimeout(mlmrFixSparcraftDescription, 100);
    setTimeout(mlmrFixSparcraftDescription, 500);

}());
/* END MLMR_SPARCRAFT_225_REMOVE_READ_MORE_V2 */
