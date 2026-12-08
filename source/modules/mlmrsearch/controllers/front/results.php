<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class MlmrsearchResultsModuleFrontController
    extends ModuleFrontController
{
    /*
     * MLMR SEARCH RESULTS PAGE V1.3
     *
     * Follow the same normal ModuleFrontController pattern
     * as the working MLMR running-rigging package pages.
     *
     * Important:
     * Do NOT override getLayout().
     * Allow SmartStore / PrestaShop to provide the normal
     * site header, footer and full page shell.
     */

    public $ssl = true;

    private $mlmrTitle = '';
    private $mlmrDescription = '';


    public function initContent()
    {
        parent::initContent();

        $query =
            trim(
                (string)Tools::getValue(
                    'q',
                    Tools::getValue(
                        'search_query',
                        ''
                    )
                )
            );


        if ($query !== '') {

            $this->mlmrTitle =
                'Search results for '
                . $query
                . ' | Martin Leaning';

            $this->mlmrDescription =
                'Search Martin Leaning Masts & Rigging for '
                . $query
                . ', including yacht rigging guides, '
                . 'technical advice, services, categories '
                . 'and products.';
        }
        else {

            $this->mlmrTitle =
                'Search | Martin Leaning';

            $this->mlmrDescription =
                'Search yacht rigging guides, technical advice, '
                . 'services, categories and products from '
                . 'Martin Leaning Masts & Rigging.';
        }


        $groups =
            Tools::strlen($query) >= 3

            ? $this->module->searchAll(
                $query,
                12
            )

            : [
                'yachts' => [],
                'packs' => [],
                'content' => [],
                'categories' => [],
                'products' => [],
            ];


        /*
         * Build the standard PrestaShop page variables,
         * just as the working mlmrriggingpackage controller does.
         */
        $page =
            $this->getTemplateVarPage();

        if (
            !isset($page['body_classes'])
            || !is_array(
                $page['body_classes']
            )
        ) {
            $page['body_classes'] = [];
        }

        $page['body_classes']
            ['mlmr-search-results-page'] = true;


        $this->context->smarty->assign(
            'page',
            $page
        );


        $this->context->smarty->assign([
            'mlmr_search_query' =>
                $query,

            'mlmr_search_html' =>
                $this->module->renderGroups(
                    $groups,
                    true
                ),
        ]);


        $this->setTemplate(
            'module:mlmrsearch/views/templates/front/results.tpl'
        );
    }


    public function getTemplateVarPage()
    {
        $page =
            parent::getTemplateVarPage();

        if ($this->mlmrTitle !== '') {

            $page['meta']['title'] =
                $this->mlmrTitle;
        }

        if (
            $this->mlmrDescription
            !== ''
        ) {

            $page['meta']['description'] =
                $this->mlmrDescription;
        }

        return $page;
    }
}
