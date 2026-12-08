<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class Mlmrsearch extends Module
{
    public function __construct()
    {
        $this->name = 'mlmrsearch';
        $this->tab = 'search_filter';
        $this->version = '1.1.0';
        $this->author = 'Martin Leaning Masts & Rigging';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName =
            'MLMR Comprehensive Site Search';

        $this->description =
            'Search products, yacht rigging guides, running rigging packs, CMS guides, services and categories.';
    }

    public function install()
    {
        return
            parent::install()
            && $this->registerHook('displayHeader');
    }

    public function hookDisplayHeader()
    {
        $this->context->controller->addJS(
            $this->_path
            . 'views/js/mlmrsearch.js'
        );

        $this->context->controller->addCSS(
            $this->_path
            . 'views/css/mlmrsearch.css'
        );

        Media::addJsDef([
            'mlmr_search_ajax_url' =>
                $this->context->link->getModuleLink(
                    $this->name,
                    'ajax',
                    [],
                    true
                ),

            'mlmr_search_results_url' =>
                $this->context->link->getModuleLink(
                    $this->name,
                    'results',
                    [],
                    true
                ),
        ]);

        return '';
    }


    /* =====================================================
       MAIN SEARCH
       ===================================================== */


    /*
     * MLMR SEARCH STRICT RELEVANCE V1.1B
     *
     * The underlying PrestaShop/CMS searches deliberately
     * collect a broad candidate pool.
     *
     * These helpers then ensure autocomplete only displays
     * results which genuinely contain every part of the
     * customer's query in the result title/snippet.
     */

    protected function mlmrRelevanceTokens($text)
    {
        $normal =
            $this->normalise(
                $text
            );

        $raw =
            array_values(
                array_filter(
                    explode(
                        ' ',
                        $normal
                    ),
                    function ($token) {
                        return
                            Tools::strlen(
                                $token
                            ) >= 2;
                    }
                )
            );

        $out = [];

        foreach ($raw as $token) {

            /*
             * Small amount of stemming for the terms
             * customers commonly use on the MLMR site.
             *
             * We use word roots deliberately:
             * rig       -> rig / rigging
             * inspect   -> inspect / inspection / inspections
             */
            if (
                in_array(
                    $token,
                    [
                        'rig',
                        'rigs',
                        'rigged',
                        'rigging'
                    ],
                    true
                )
            ) {
                $token = 'rig';
            }
            elseif (
                strpos(
                    $token,
                    'inspect'
                ) === 0
            ) {
                $token = 'inspect';
            }
            elseif (
                $token === 'services'
            ) {
                $token = 'service';
            }
            elseif (
                $token === 'guides'
            ) {
                $token = 'guide';
            }
            elseif (
                $token === 'packs'
            ) {
                $token = 'pack';
            }
            elseif (
                $token === 'winches'
            ) {
                $token = 'winch';
            }
            elseif (
                $token === 'halyards'
            ) {
                $token = 'halyard';
            }
            elseif (
                $token === 'sheets'
            ) {
                $token = 'sheet';
            }
            elseif (
                $token === 'furlers'
            ) {
                $token = 'furler';
            }

            if (
                !in_array(
                    $token,
                    $out,
                    true
                )
            ) {
                $out[] = $token;
            }
        }

        return $out;
    }


    protected function filterAndRankSearchItems(
        $query,
        array $items,
        $limit
    ) {
        $tokens =
            $this->mlmrRelevanceTokens(
                $query
            );

        if (!$tokens) {
            return [];
        }

        $queryNormal =
            $this->normalise(
                $query
            );

        $ranked = [];

        foreach ($items as $item) {

            $title =
                trim(
                    (string)(
                        $item['title']
                        ?? ''
                    )
                );

            $snippet =
                trim(
                    (string)(
                        $item['snippet']
                        ?? ''
                    )
                );

            if ($title === '') {
                continue;
            }

            $titleNormal =
                $this->normalise(
                    $title
                );

            $combined =
                $this->normalise(
                    $title
                    . ' '
                    . $snippet
                );

            /*
             * EVERY query term must genuinely occur
             * in the visible search result.
             */
            $matchesAll = true;

            foreach ($tokens as $token) {

                if (
                    strpos(
                        $combined,
                        $token
                    ) === false
                ) {
                    $matchesAll = false;
                    break;
                }
            }

            if (!$matchesAll) {
                continue;
            }


            /*
             * Rank title matches far above snippet matches.
             */
            $score = 0;

            if (
                $titleNormal
                ===
                $queryNormal
            ) {
                $score += 500;
            }

            if (
                $queryNormal !== ''
                &&
                strpos(
                    $titleNormal,
                    $queryNormal
                ) !== false
            ) {
                $score += 250;
            }

            $allInTitle = true;

            foreach ($tokens as $token) {

                if (
                    strpos(
                        $titleNormal,
                        $token
                    ) !== false
                ) {
                    $score += 80;
                }
                else {
                    $allInTitle = false;
                    $score += 5;
                }
            }

            if ($allInTitle) {
                $score += 200;
            }

            $item['_mlmr_score'] =
                $score;

            $ranked[] = $item;
        }


        usort(
            $ranked,
            function ($a, $b) {

                $scoreCompare =
                    ($b['_mlmr_score'] ?? 0)
                    <=>
                    ($a['_mlmr_score'] ?? 0);

                if ($scoreCompare !== 0) {
                    return $scoreCompare;
                }

                return strcasecmp(
                    $a['title'] ?? '',
                    $b['title'] ?? ''
                );
            }
        );


        $ranked =
            array_slice(
                $ranked,
                0,
                (int)$limit
            );

        foreach ($ranked as &$item) {
            unset(
                $item['_mlmr_score']
            );
        }

        unset($item);

        return $ranked;
    }


    public function searchAll(
        $query,
        $limit = 5
    ) {
        $query = trim((string)$query);

        if (Tools::strlen($query) < 3) {
            return [
                'yachts' => [],
                'packs' => [],
                'content' => [],
                'categories' => [],
                'products' => [],
            ];
        }


        /*
         * Yacht/model matching is already intentionally
         * strict, so it does not require post filtering.
         */
        $yachts =
            $this->searchYachts(
                $query,
                $limit
            );


        $excludedCms = [];

        foreach ($yachts as $item) {

            if (!empty($item['id_cms'])) {

                $excludedCms[] =
                    (int)$item['id_cms'];
            }
        }


        $packs =
            $this->searchRunningPacks(
                $yachts,
                $limit
            );


        /*
         * Fetch a broader candidate pool than we display.
         * Then apply MLMR strict relevance.
         */
        $candidateLimit =
            max(
                20,
                ((int)$limit * 4)
            );


        $content =
            $this->filterAndRankSearchItems(
                $query,

                $this->searchContent(
                    $query,
                    $candidateLimit,
                    $excludedCms
                ),

                $limit
            );



        /*
         * MLMR SEARCH MANUFACTURER HUB DEDUPE V1
         *
         * If yacht-guide results already exist for a manufacturer,
         * suppress that manufacturer's generic
         * "Replacement Rigging Costs & Recommendations" hub.
         *
         * Keep genuinely different knowledge/advice articles.
         */
        if ($yachts && $content) {

            $matchedManufacturers = [];

            foreach ($yachts as $yacht) {

                $manufacturer =
                    trim(
                        (string)(
                            $yacht['manufacturer']
                            ?? ''
                        )
                    );

                if ($manufacturer !== '') {

                    $matchedManufacturers[] =
                        $this->normalise(
                            $manufacturer
                        );
                }
            }

            $matchedManufacturers =
                array_values(
                    array_unique(
                        $matchedManufacturers
                    )
                );


            $content =
                array_values(
                    array_filter(
                        $content,
                        function ($item)
                        use ($matchedManufacturers) {

                            if (
                                ($item['type'] ?? '')
                                !== 'Knowledge Section'
                            ) {
                                return true;
                            }

                            $title =
                                $this->normalise(
                                    $item['title']
                                    ?? ''
                                );

                            /*
                             * Only target the standard
                             * manufacturer replacement-rigging hub.
                             */
                            $looksLikeManufacturerHub =
                                strpos(
                                    $title,
                                    'replacement'
                                ) !== false

                                && strpos(
                                    $title,
                                    'rigging'
                                ) !== false

                                && (
                                    strpos(
                                        $title,
                                        'recommendation'
                                    ) !== false

                                    || strpos(
                                        $title,
                                        'cost'
                                    ) !== false
                                );

                            if (
                                !$looksLikeManufacturerHub
                            ) {
                                return true;
                            }

                            foreach (
                                $matchedManufacturers
                                as $manufacturer
                            ) {
                                if (
                                    $manufacturer !== ''
                                    && strpos(
                                        $title,
                                        $manufacturer
                                    ) !== false
                                ) {
                                    return false;
                                }
                            }

                            return true;
                        }
                    )
                );
        }


        $categories =
            $this->filterAndRankSearchItems(
                $query,

                $this->searchCategories(
                    $query,
                    $candidateLimit
                ),

                $limit
            );


        $products =
            $this->filterAndRankSearchItems(
                $query,

                $this->searchProducts(
                    $query,
                    $candidateLimit
                ),

                $limit
            );


        return [
            'yachts' => $yachts,
            'packs' => $packs,
            'content' => $content,
            'categories' => $categories,
            'products' => $products,
        ];
    }


    /* =====================================================
       NORMALISATION / RANKING
       ===================================================== */

    protected function normalise($text)
    {
        $text =
            html_entity_decode(
                strip_tags(
                    (string)$text
                ),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );

        if (function_exists('iconv')) {
            $ascii =
                @iconv(
                    'UTF-8',
                    'ASCII//TRANSLIT//IGNORE',
                    $text
                );

            if ($ascii !== false) {
                $text = $ascii;
            }
        }

        $text =
            Tools::strtolower(
                $text
            );

        $text =
            preg_replace(
                '/[^a-z0-9]+/i',
                ' ',
                $text
            );

        return trim(
            preg_replace(
                '/\s+/',
                ' ',
                $text
            )
        );
    }

    protected function queryTokens($query)
    {
        return array_values(
            array_filter(
                explode(
                    ' ',
                    $this->normalise($query)
                ),
                function ($token) {
                    return
                        Tools::strlen($token)
                        >= 2;
                }
            )
        );
    }

    protected function scoreText(
        $query,
        $title,
        $body = ''
    ) {
        $q =
            $this->normalise($query);

        $titleN =
            $this->normalise($title);

        $bodyN =
            $this->normalise($body);

        if ($q === '') {
            return 0;
        }

        $score = 0;

        if ($titleN === $q) {
            $score += 200;
        }
        elseif (
            strpos($titleN, $q) === 0
        ) {
            $score += 140;
        }
        elseif (
            strpos($titleN, $q) !== false
        ) {
            $score += 110;
        }

        if (
            strpos($bodyN, $q) !== false
        ) {
            $score += 30;
        }

        $tokens =
            $this->queryTokens($query);

        $allInTitle = true;

        foreach ($tokens as $token) {

            if (
                strpos(
                    $titleN,
                    $token
                ) !== false
            ) {
                $score += 18;
            }
            else {
                $allInTitle = false;
            }

            if (
                strpos(
                    $bodyN,
                    $token
                ) !== false
            ) {
                $score += 4;
            }
        }

        if (
            $tokens
            && $allInTitle
        ) {
            $score += 50;
        }

        return $score;
    }

    protected function makeSnippet(
        $html,
        $length = 135
    ) {
        $text =
            html_entity_decode(
                strip_tags(
                    (string)$html
                ),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            );

        $text =
            trim(
                preg_replace(
                    '/\s+/u',
                    ' ',
                    $text
                )
            );

        if (
            Tools::strlen($text)
            <= $length
        ) {
            return $text;
        }

        return
            Tools::substr(
                $text,
                0,
                $length - 1
            )
            . '…';
    }


    /* =====================================================
       CMS RESOLVER DATA
       ===================================================== */

    protected function getCmsResolverRows()
    {
        $idLang =
            (int)$this->context
                ->language->id;

        $idShop =
            (int)$this->context
                ->shop->id;

        $p = _DB_PREFIX_;

        $sql = "
            SELECT
                c.id_cms,
                cl.meta_title,
                cl.link_rewrite
            FROM `{$p}cms` c

            INNER JOIN `{$p}cms_lang` cl
                ON cl.id_cms = c.id_cms
                AND cl.id_lang = {$idLang}
                AND cl.id_shop = {$idShop}

            WHERE c.active = 1

            ORDER BY c.id_cms ASC
        ";

        $rows =
            Db::getInstance()->executeS(
                $sql
            );

        return
            is_array($rows)
            ? $rows
            : [];
    }

    protected function resolveBoatCms(
        $manufacturer,
        $model,
        array $cmsRows
    ) {
        $boatName =
            trim(
                $manufacturer
                . ' '
                . $model
            );

        $boatN =
            $this->normalise(
                $boatName
            );

        $manufacturerN =
            $this->normalise(
                $manufacturer
            );

        $modelN =
            $this->normalise(
                $model
            );

        $best = null;
        $bestScore = 0;

        foreach ($cmsRows as $row) {

            $haystack =
                $this->normalise(
                    ($row['meta_title'] ?? '')
                    . ' '
                    . ($row['link_rewrite'] ?? '')
                );

            $score = 0;

            if (
                $boatN !== ''
                &&
                strpos(
                    $haystack,
                    $boatN
                ) !== false
            ) {
                $score += 200;
            }

            if (
                $manufacturerN !== ''
                &&
                strpos(
                    $haystack,
                    $manufacturerN
                ) !== false
            ) {
                $score += 50;
            }

            if (
                $modelN !== ''
                &&
                strpos(
                    $haystack,
                    $modelN
                ) !== false
            ) {
                $score += 100;
            }

            $modelTokens =
                array_filter(
                    explode(
                        ' ',
                        $modelN
                    )
                );

            $allModelTokens = true;

            foreach (
                $modelTokens as $token
            ) {
                if (
                    strpos(
                        $haystack,
                        $token
                    ) === false
                ) {
                    $allModelTokens = false;
                    break;
                }
            }

            if (
                $allModelTokens
                && $modelTokens
            ) {
                $score += 60;
            }

            if (
                $score > $bestScore
            ) {
                $bestScore = $score;
                $best = $row;
            }
        }

        if (
            !$best
            || $bestScore < 150
        ) {
            return null;
        }

        return $best;
    }


    /* =====================================================
       YACHT RIGGING GUIDES
       ===================================================== */

    protected function searchYachts(
        $query,
        $limit
    ) {
        $file =
            _PS_MODULE_DIR_
            . 'riggingselector/'
            . 'views/data/boats.json';

        if (!is_file($file)) {
            return [];
        }

        $boats =
            json_decode(
                file_get_contents($file),
                true
            );

        if (!is_array($boats)) {
            return [];
        }

        $q =
            $this->normalise($query);

        $tokens =
            $this->queryTokens($query);

        $matches = [];

        foreach ($boats as $boat) {

            $manufacturer =
                trim(
                    (string)(
                        $boat['manufacturer']
                        ?? ''
                    )
                );

            $model =
                trim(
                    (string)(
                        $boat['model']
                        ?? ''
                    )
                );

            if (
                $manufacturer === ''
                || $model === ''
            ) {
                continue;
            }

            $display =
                trim(
                    (string)(
                        $boat['display_name']
                        ?? ''
                    )
                );

            if ($display === '') {
                $display =
                    $manufacturer
                    . ' '
                    . $model;
            }

            $nameN =
                $this->normalise(
                    $display
                );

            $score = 0;

            if ($nameN === $q) {
                $score = 300;
            }
            elseif (
                strpos($nameN, $q)
                === 0
            ) {
                $score = 240;
            }
            elseif (
                strpos($nameN, $q)
                !== false
            ) {
                $score = 210;
            }
            else {

                $all = true;

                foreach (
                    $tokens as $token
                ) {
                    if (
                        strpos(
                            $nameN,
                            $token
                        ) === false
                    ) {
                        $all = false;
                        break;
                    }
                }

                if (
                    $all
                    && $tokens
                ) {
                    $score = 160;
                }
            }

            if ($score <= 0) {
                continue;
            }

            $matches[] = [
                'score' => $score,
                'boat' => $boat,
                'manufacturer' =>
                    $manufacturer,
                'model' => $model,
                'title' => $display,
            ];
        }

        usort(
            $matches,
            function ($a, $b) {

                if (
                    $a['score']
                    ===
                    $b['score']
                ) {
                    return
                        strcmp(
                            $a['title'],
                            $b['title']
                        );
                }

                return
                    $b['score']
                    <=>
                    $a['score'];
            }
        );

        $cmsRows =
            $this->getCmsResolverRows();

        $results = [];

        foreach ($matches as $match) {

            $cms =
                $this->resolveBoatCms(
                    $match['manufacturer'],
                    $match['model'],
                    $cmsRows
                );

            if (!$cms) {
                continue;
            }

            $url =
                $this->context
                    ->link
                    ->getCMSLink(
                        (int)$cms['id_cms'],
                        $cms['link_rewrite']
                    );

            $results[] = [
                'title' =>
                    $match['title']
                    . ' Rigging Guide',

                'url' => $url,

                'snippet' =>
                    $this->makeSnippet(
                        $match['boat']
                            ['short_description']
                        ?? 'Standing and running rigging information, specifications and replacement planning.'
                    ),

                'type' =>
                    'Yacht Rigging Guide',

                'id_cms' =>
                    (int)$cms['id_cms'],

                'manufacturer' =>
                    $match[
                        'manufacturer'
                    ],

                'model' =>
                    $match['model'],

                'boat' =>
                    $match['boat'],
            ];

            if (
                count($results)
                >= $limit
            ) {
                break;
            }
        }

        return $results;
    }


    /* =====================================================
       RUNNING RIGGING PACKS
       ===================================================== */

    protected function searchRunningPacks(
        array $yachts,
        $limit
    ) {
        $module =
            Module::getInstanceByName(
                'mlmrriggingpackage'
            );

        if (
            !$module
            || !$module->active
            || !method_exists(
                $module,
                'getYachtPackageUrl'
            )
        ) {
            return [];
        }

        $results = [];

        foreach ($yachts as $yacht) {

            $boat =
                $yacht['boat'] ?? [];

            $running =
                $boat['running_rigging']
                ?? null;

            if (
                !$running
                || (
                    is_array($running)
                    && count($running) === 0
                )
            ) {
                continue;
            }

            $url =
                $module->getYachtPackageUrl(
                    $yacht['manufacturer'],
                    $yacht['model']
                );

            if (!$url) {
                continue;
            }

            $results[] = [
                'title' =>
                    $yacht['manufacturer']
                    . ' '
                    . $yacht['model']
                    . ' Running Rigging Pack',

                'url' => $url,

                'snippet' =>
                    'Build a yacht-specific package for replacement halyards, sheets and control lines.',

                'type' =>
                    'Running Rigging Pack',
            ];

            if (
                count($results)
                >= $limit
            ) {
                break;
            }
        }

        return $results;
    }


    /* =====================================================
       CMS PAGES + KNOWLEDGE CENTRE
       ===================================================== */

    protected function searchContent(
        $query,
        $limit,
        array $excludedCms = []
    ) {
        $idLang =
            (int)$this->context
                ->language->id;

        $idShop =
            (int)$this->context
                ->shop->id;

        $p = _DB_PREFIX_;

        $tokens =
            $this->queryTokens($query);

        if (!$tokens) {
            return [];
        }

        $conditions = [];

        foreach ($tokens as $token) {

            $like =
                pSQL($token);

            $conditions[] = "
                (
                    cl.meta_title LIKE '%{$like}%'
                    OR cl.meta_description LIKE '%{$like}%'
                    OR cl.link_rewrite LIKE '%{$like}%'
                    OR cl.content LIKE '%{$like}%'
                )
            ";
        }

        $where =
            implode(
                ' AND ',
                $conditions
            );

        $sql = "
            SELECT
                c.id_cms,
                cl.meta_title,
                cl.meta_description,
                cl.link_rewrite,
                cl.content
            FROM `{$p}cms` c

            INNER JOIN `{$p}cms_lang` cl
                ON cl.id_cms = c.id_cms
                AND cl.id_lang = {$idLang}
                AND cl.id_shop = {$idShop}

            WHERE
                c.active = 1
                AND {$where}

            LIMIT 40
        ";

        $rows =
            Db::getInstance()->executeS(
                $sql
            );

        if (!is_array($rows)) {
            $rows = [];
        }

        $items = [];

        foreach ($rows as $row) {

            $idCms =
                (int)$row['id_cms'];

            if (
                in_array(
                    $idCms,
                    $excludedCms,
                    true
                )
            ) {
                continue;
            }

            $title =
                trim(
                    (string)$row[
                        'meta_title'
                    ]
                );

            if ($title === '') {
                continue;
            }

            $score =
                $this->scoreText(
                    $query,
                    $title,
                    ($row[
                        'meta_description'
                    ] ?? '')
                    . ' '
                    . ($row[
                        'content'
                    ] ?? '')
                );

            $type =
                in_array(
                    $idCms,
                    [6, 7, 8, 12, 14],
                    true
                )
                ? 'Service'
                : 'Guide & Advice';

            $snippet =
                trim(
                    (string)(
                        $row[
                            'meta_description'
                        ]
                        ?? ''
                    )
                );

            if ($snippet === '') {
                $snippet =
                    $this->makeSnippet(
                        $row['content']
                        ?? ''
                    );
            }

            $items[] = [
                'score' => $score,

                'title' => $title,

                'url' =>
                    $this->context
                        ->link
                        ->getCMSLink(
                            $idCms,
                            $row[
                                'link_rewrite'
                            ]
                        ),

                'snippet' =>
                    $this->makeSnippet(
                        $snippet
                    ),

                'type' => $type,
            ];
        }


        /* CMS categories, including Knowledge Centre */
        $categoryConditions = [];

        foreach ($tokens as $token) {

            $like = pSQL($token);

            $categoryConditions[] = "
                (
                    ccl.name LIKE '%{$like}%'
                    OR ccl.meta_description LIKE '%{$like}%'
                    OR ccl.description LIKE '%{$like}%'
                    OR ccl.link_rewrite LIKE '%{$like}%'
                )
            ";
        }

        $categoryWhere =
            implode(
                ' AND ',
                $categoryConditions
            );

        $cmsCategoryRows =
            Db::getInstance()->executeS("
                SELECT
                    cc.id_cms_category,
                    ccl.name,
                    ccl.meta_description,
                    ccl.description,
                    ccl.link_rewrite

                FROM `{$p}cms_category` cc

                INNER JOIN
                    `{$p}cms_category_lang` ccl
                    ON ccl.id_cms_category
                        = cc.id_cms_category
                    AND ccl.id_lang
                        = {$idLang}
                    AND ccl.id_shop
                        = {$idShop}

                WHERE
                    cc.active = 1
                    AND {$categoryWhere}

                LIMIT 20
            ");

        if (
            is_array($cmsCategoryRows)
        ) {
            foreach (
                $cmsCategoryRows
                as $row
            ) {
                $title =
                    trim(
                        (string)$row[
                            'name'
                        ]
                    );

                if ($title === '') {
                    continue;
                }

                $score =
                    $this->scoreText(
                        $query,
                        $title,
                        ($row[
                            'meta_description'
                        ] ?? '')
                        . ' '
                        . ($row[
                            'description'
                        ] ?? '')
                    );

                $items[] = [
                    'score' =>
                        $score + 10,

                    'title' => $title,

                    'url' =>
                        $this->context
                            ->link
                            ->getCMSCategoryLink(
                                (int)$row[
                                    'id_cms_category'
                                ],
                                $row[
                                    'link_rewrite'
                                ]
                            ),

                    'snippet' =>
                        $this->makeSnippet(
                            $row[
                                'meta_description'
                            ]
                            ?: (
                                $row[
                                    'description'
                                ]
                                ?? ''
                            )
                        ),

                    'type' =>
                        'Knowledge Section',
                ];
            }
        }

        usort(
            $items,
            function ($a, $b) {

                return
                    $b['score']
                    <=>
                    $a['score'];
            }
        );

        $out = [];

        $seen = [];

        foreach ($items as $item) {

            if (
                isset(
                    $seen[$item['url']]
                )
            ) {
                continue;
            }

            $seen[$item['url']] = true;

            unset(
                $item['score']
            );

            $out[] = $item;

            if (
                count($out)
                >= $limit
            ) {
                break;
            }
        }

        return $out;
    }


    /* =====================================================
       PRODUCT CATEGORIES
       ===================================================== */

    protected function searchCategories(
        $query,
        $limit
    ) {
        $idLang =
            (int)$this->context
                ->language->id;

        $idShop =
            (int)$this->context
                ->shop->id;

        $p = _DB_PREFIX_;

        $tokens =
            $this->queryTokens($query);

        if (!$tokens) {
            return [];
        }

        $conditions = [];

        foreach ($tokens as $token) {

            $like = pSQL($token);

            $conditions[] = "
                (
                    cl.name LIKE '%{$like}%'
                    OR cl.description LIKE '%{$like}%'
                    OR cl.meta_description LIKE '%{$like}%'
                    OR cl.link_rewrite LIKE '%{$like}%'
                )
            ";
        }

        $where =
            implode(
                ' AND ',
                $conditions
            );

        $rows =
            Db::getInstance()->executeS("
                SELECT
                    c.id_category,
                    cl.name,
                    cl.description,
                    cl.meta_description,
                    cl.link_rewrite

                FROM `{$p}category` c

                INNER JOIN `{$p}category_lang` cl
                    ON cl.id_category
                        = c.id_category
                    AND cl.id_lang
                        = {$idLang}
                    AND cl.id_shop
                        = {$idShop}

                WHERE
                    c.active = 1
                    AND c.id_category > 2
                    AND {$where}

                LIMIT 30
            ");

        if (!is_array($rows)) {
            return [];
        }

        $items = [];

        foreach ($rows as $row) {

            $title =
                trim(
                    (string)$row['name']
                );

            $score =
                $this->scoreText(
                    $query,
                    $title,
                    ($row[
                        'meta_description'
                    ] ?? '')
                    . ' '
                    . ($row[
                        'description'
                    ] ?? '')
                );

            $items[] = [
                'score' => $score,

                'title' => $title,

                'url' =>
                    $this->context
                        ->link
                        ->getCategoryLink(
                            (int)$row[
                                'id_category'
                            ],
                            $row[
                                'link_rewrite'
                            ]
                        ),

                'snippet' =>
                    $this->makeSnippet(
                        $row[
                            'meta_description'
                        ]
                        ?: (
                            $row[
                                'description'
                            ]
                            ?? ''
                        )
                    ),

                'type' =>
                    'Product Category',
            ];
        }

        usort(
            $items,
            function ($a, $b) {
                return
                    $b['score']
                    <=>
                    $a['score'];
            }
        );

        $items =
            array_slice(
                $items,
                0,
                $limit
            );

        foreach (
            $items as &$item
        ) {
            unset(
                $item['score']
            );
        }

        return $items;
    }


    /* =====================================================
       PRODUCTS — EXISTING PRESTASHOP SEARCH INDEX
       ===================================================== */

    protected function searchProducts(
        $query,
        $limit
    ) {
        $raw =
            Search::find(
                (int)$this->context
                    ->language->id,
                $query,
                1,
                $limit
            );

        $products = [];

        if (
            isset($raw['result'])
            && is_array(
                $raw['result']
            )
        ) {
            $products =
                $raw['result'];
        }
        elseif (
            isset($raw[1])
            && is_array($raw[1])
        ) {
            $products = $raw[1];
        }
        elseif (is_array($raw)) {

            foreach (
                array_reverse($raw)
                as $candidate
            ) {
                if (
                    is_array($candidate)
                    && (
                        !$candidate
                        || isset(
                            $candidate[0]
                        )
                    )
                ) {
                    $products =
                        $candidate;
                    break;
                }
            }
        }

        if (!is_array($products)) {
            return [];
        }

        $results = [];

        foreach (
            array_slice(
                $products,
                0,
                $limit
            )
            as $product
        ) {
            if (
                !is_array($product)
            ) {
                continue;
            }

            $idProduct =
                (int)(
                    $product[
                        'id_product'
                    ]
                    ?? 0
                );

            $title =
                trim(
                    (string)(
                        $product['name']
                        ?? ''
                    )
                );

            if (
                !$idProduct
                || $title === ''
            ) {
                continue;
            }

            $url =
                $product['link']
                ?? $this->context
                    ->link
                    ->getProductLink(
                        $idProduct
                    );

            $bits = [];

            if (
                !empty(
                    $product['reference']
                )
            ) {
                $bits[] =
                    'Ref '
                    . $product[
                        'reference'
                    ];
            }

            if (
                isset(
                    $product['price']
                )
                && is_numeric(
                    $product['price']
                )
            ) {
                $bits[] =
                    Tools::displayPrice(
                        (float)$product[
                            'price'
                        ]
                    );
            }

            $results[] = [
                'title' => $title,
                'url' => $url,

                'snippet' =>
                    implode(
                        ' · ',
                        $bits
                    ),

                'type' => 'Product',
            ];
        }

        return $results;
    }


    /* =====================================================
       HTML RENDERER
       ===================================================== */

    public function renderGroups(
        array $groups,
        $fullPage = false
    ) {
        $labels = [
            'yachts' =>
                'Yacht Rigging Guides',

            'packs' =>
                'Running Rigging Packs',

            'content' =>
                'Knowledge, Guides & Services',

            'categories' =>
                'Categories',

            'products' =>
                'Products',
        ];

        $html =
            '<div class="mlmr-search-results'
            . ($fullPage
                ? ' mlmr-search-results--page'
                : '')
            . '">';

        $hasResults = false;

        foreach (
            $labels as
            $key => $label
        ) {
            if (
                empty($groups[$key])
            ) {
                continue;
            }

            $hasResults = true;

            $html .=
                '<section class="mlmr-search-group">';

            $html .=
                '<div class="mlmr-search-group__title">'
                . htmlspecialchars(
                    $label,
                    ENT_QUOTES,
                    'UTF-8'
                )
                . '</div>';

            foreach (
                $groups[$key]
                as $item
            ) {
                $url =
                    htmlspecialchars(
                        $item['url'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                $title =
                    htmlspecialchars(
                        $item['title'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                $type =
                    htmlspecialchars(
                        $item['type'],
                        ENT_QUOTES,
                        'UTF-8'
                    );

                $snippet =
                    htmlspecialchars(
                        $item['snippet']
                        ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                $html .=
                    '<a class="mlmr-search-item" '
                    . 'href="'
                    . $url
                    . '">';

                $html .=
                    '<span class="mlmr-search-item__type">'
                    . $type
                    . '</span>';

                $html .=
                    '<strong class="mlmr-search-item__title">'
                    . $title
                    . '</strong>';

                if ($snippet !== '') {
                    $html .=
                        '<span class="mlmr-search-item__snippet">'
                        . $snippet
                        . '</span>';
                }

                $html .=
                    '<span class="mlmr-search-item__arrow">'
                    . '→'
                    . '</span>';

                $html .= '</a>';
            }

            $html .= '</section>';
        }

        if (!$hasResults) {

            $html .=
                '<div class="mlmr-search-empty">'
                . 'No matching products, yacht guides, '
                . 'services or advice found.'
                . '</div>';
        }

        $html .= '</div>';

        return $html;
    }
}
