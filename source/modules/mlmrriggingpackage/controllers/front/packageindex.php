<?php

if (!defined("_PS_VERSION_")) {
    exit;
}

class MlmrriggingpackagePackageindexModuleFrontController
    extends ModuleFrontController
{
    public $ssl = true;

    private $mlmrTitle = "";
    private $mlmrDescription = "";
    private $mlmrCanonical = "";

    public function initContent()
    {
        parent::initContent();

        /* MLMR_R622_PAGE_COPY_ADMIN_V1 */
        $copy = $this->module->getEditablePageCopy();
        $overview = htmlspecialchars((string) $copy['packs_overview_body'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        $groups =
            $this->module
                ->getRunningPackageIndexGroups();

        $canonical =
            $this->module
                ->getRunningPackageIndexUrl();

        $count = 0;

        foreach ($groups as $packages) {
            if (is_array($packages)) {
                $count += count($packages);
            }
        }

        $overview = str_replace('{count}', '<strong>' . (int) $count . '</strong>', $overview);

        $this->mlmrTitle = $copy['packs_seo_title'];
        $this->mlmrDescription = $copy['packs_seo_description'];

        $this->mlmrCanonical =
            $canonical;

        $page =
            $this->getTemplateVarPage();

        $this->context->smarty->assign(
            "page",
            $page
        );

        $this->context->smarty->assign([
            "mlmr_package_groups" =>
                $groups,

            "mlmr_package_count" =>
                $count,

            "mlmr_canonical" =>
                $canonical,
            "mlmr_rp_copy" => $copy,
            "mlmr_rp_overview_html" => $overview,
        ]);

        $this->setTemplate(
            "module:mlmrriggingpackage/views/templates/front/package-index.tpl"
        );
    }

    /*
     * MLMR_RRP_INDEX_BREADCRUMB_V1
     *
     * Home > Running Rigging Packs
     */
    public function getBreadcrumbLinks()
    {
        $breadcrumb =
            parent::getBreadcrumbLinks();

        $breadcrumb['links'][] = [
            'title' => $this->module->getEditablePageCopy()['packs_breadcrumb'],
            'url' =>
                $this->module
                    ->getRunningPackageIndexUrl(),
        ];

        return $breadcrumb;
    }



    public function getTemplateVarPage()
    {
        $page =
            parent::getTemplateVarPage();

        if ($this->mlmrTitle !== "") {
            $page["meta"]["title"] =
                $this->mlmrTitle;
        }

        if ($this->mlmrDescription !== "") {
            $page["meta"]["description"] =
                $this->mlmrDescription;
        }

        if ($this->mlmrCanonical !== "") {
            $page["canonical"] =
                $this->mlmrCanonical;
        }

        return $page;
    }
}