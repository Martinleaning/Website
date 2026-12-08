<?php

class RiggingselectorHomefinderModuleFrontController extends ModuleFrontController
{
    public $ajax = true;

    public function initContent()
    {
        parent::initContent();

        $type = (string)Tools::getValue('type');

        header(
            'Content-Type: application/json; charset=utf-8'
        );

        header(
            'Cache-Control: public, max-age=3600, stale-while-revalidate=86400'
        );

        if (!in_array($type, array('guide', 'package'), true)) {
            http_response_code(400);

            echo Tools::jsonEncode(array(
                'ok' => false,
                'error' => 'Invalid finder type',
                'items' => array(),
            ));

            exit;
        }

        $items = $this->module
            ->getHomepageFinderChoicesForAjax($type);

        echo Tools::jsonEncode(array(
            'ok' => true,
            'type' => $type,
            'items' => array_values($items),
        ));

        exit;
    }
}
