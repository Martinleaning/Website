<?php

class MlmrsearchAjaxModuleFrontController
    extends ModuleFrontController
{
    public $ajax = true;

    public function initContent()
    {
        parent::initContent();

        $query =
            trim(
                (string)Tools::getValue(
                    'search_key',
                    Tools::getValue('q', '')
                )
            );

        header(
            'Content-Type: text/html; charset=utf-8'
        );

        if (
            Tools::strlen($query) < 3
        ) {
            echo
                '<div class="mlmr-search-empty">'
                . 'Type at least 3 characters.'
                . '</div>';

            exit;
        }

        echo $this->module->renderGroups(
            $this->module->searchAll(
                $query,
                5
            ),
            false
        );

        exit;
    }
}
