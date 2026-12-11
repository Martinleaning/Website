<?php
/** Martin Leaning Masts and Rigging - public homepage and CMS representation (R4.4.5). */
if (!defined('_PS_VERSION_')) { exit; }
class Mlmraiaccessibility extends Module
{
    public function __construct()
    {
        $this->name = 'mlmraiaccessibility';
        $this->tab = 'seo';
        $this->version = '1.0.0';
        $this->author = 'Martin Leaning Masts and Rigging';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '8.2.0', 'max' => '8.2.99'];
        parent::__construct();
        $this->displayName = 'AI accessibility';
        $this->description = 'Public homepage and technical CMS Markdown representation and resource discovery headers.';
    }

    public function install()
    {
        if (!parent::install()) { return false; }
        if (!$this->registerHook('actionOutputHTMLBefore')) {
            parent::uninstall();
            return false;
        }
        return true;
    }

    public static function wantsMarkdown($accept)
    {
        // Explicit opt-in; HTML wins a tie, and wildcard alone is never opt-in.
        $markdown = -1.0; $html = -1.0;
        foreach (explode(',', strtolower((string) $accept)) as $entry) {
            $parts = array_map('trim', explode(';', $entry));
            $type = array_shift($parts); $q = 1.0;
            foreach ($parts as $parameter) {
                if (preg_match('/^q\s*=\s*(.*)$/D', $parameter, $m)) {
                    $q = preg_match('/^(?:0(?:\.\d{0,3})?|1(?:\.0{0,3})?)$/D', $m[1]) ? (float) $m[1] : 0.0;
                }
            }
            if ($type === 'text/markdown') { $markdown = max($markdown, $q); }
            if ($type === 'text/html' || $type === 'application/xhtml+xml') { $html = max($html, $q); }
        }
        return $markdown > 0 && $markdown > $html;
    }

    private static function plain($value)
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    private static function escape($value)
    {
        return strtr($value, ['\\'=>'\\\\','['=>'\\[',']'=>'\\]','*'=>'\\*','_'=>'\\_','`'=>'\\`','<'=>'&lt;','>'=>'&gt;']);
    }

    // Deliberately do not serialize the entire response, customer data, scripts or forms.
    public static function homepageMarkdown($html)
    {
        if (!preg_match('~<h1\b[^>]*>(.*?)</h1\s*>~is', $html, $heading)) { return null; }
        $title = self::plain($heading[1]);
        if (strcasecmp($title, 'Rigging & Deck Hardware Services') !== 0) { return null; }
        if (!preg_match('~<nav\b[^>]*class=["\'][^"\']*\bmlmr-home-pricing\b[^"\']*["\'][^>]*>(.*?)</nav\s*>~is', $html, $nav)) { return null; }
        $base = 'https://martinleaning.co.uk';
        $paths = [
            '/content/27-how-much-does-it-cost-to-replace-standing-rigging',
            '/content/541-yacht-running-rigging-replacement-costs',
            '/content/434-rigging-cost-guide',
            '/content/536-what-happens-during-a-yacht-rig-inspection',
        ];
        $links = [];
        preg_match_all('~<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)</a\s*>~is', $nav[1], $matches, PREG_SET_ORDER);
        foreach ($matches as $a) {
            $url = html_entity_decode($a[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            foreach ($paths as $path) {
                if ($url === $base.$path) {
                    $label = self::plain($a[2]);
                    if ($label !== '' && strlen($label) < 200) { $links[$path] = '- ['.self::escape($label).']('.$url.')'; }
                }
            }
        }
        if (count($links) !== count($paths)) { return null; }
        $md = "# Martin Leaning Masts and Rigging\n\n## ".self::escape($title)."\n\n";
        $md .= "Yacht mast and rigging specialists based at Port Solent, Portsmouth, UK. Professional rigging services, standing and running rigging, masts, booms, furling systems and deck hardware.\n\n";
        $md .= "This is a concise public homepage guide. For the full shop, live product options and ordering, visit [the HTML website]($base/).\n\n## Estimate your yacht rigging costs\n\n";
        foreach ($paths as $path) { $md .= $links[$path]."\n"; }
        $md .= "\nYacht-specific estimates are indicative. Confirm dimensions, fittings and the equipment actually fitted to your yacht before ordering.\n\n";
        $md .= "## Services and technical information\n\n";
        $md .= "- [Rigging services]($base/content/6-rigging-services)\n- [Rig inspections]($base/content/7-rig-inspections)\n- [Contact and rigging enquiries]($base/content/14-contact-us)\n- [Knowledge Centre]($base/content/category/2-rigging-knowledge-centre)\n- [Example yacht-specific running rigging package]($base/running-rigging-packs/bavaria-30-cruiser)\n- [AI content navigation resource]($base/llms.txt)\n- [XML sitemap]($base/1_index_sitemap.xml)\n";
        return $md;
    }

    // Recognise only canonical, already classified public CMS content.
    public static function cmsDocument($html, $url)
    {
        if (!class_exists('DOMDocument') || strlen($html)>4000000) return null;
        $doc = new DOMDocument();
        $old = libxml_use_internal_errors(true);
        try { $ok=$doc->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING); }
        finally { libxml_clear_errors(); libxml_use_internal_errors($old); }
        if (!$ok) return null;
        $xp = new DOMXPath($doc);
        $canonical=$xp->query('//head/link[@rel="canonical"]');
        if ($canonical->length!==1 || $canonical->item(0)->getAttribute('href')!==$url) return null;
        foreach ($xp->query('//head/meta[@name="robots" or @name="googlebot"]') as $meta) {
            if (stripos($meta->getAttribute('content'),'noindex')!==false) return null;
        }
        $title=''; $yacht=false;
        foreach ($xp->query('//head/script[@type="application/ld+json"]') as $script) {
            $j=json_decode($script->textContent,true);
            if (!is_array($j)) continue;
            if ($script->getAttribute('id')==='mlmr-kc-article-jsonld' && ($j['@type']??'')==='Article' && ($j['url']??'')===$url) $title=$j['headline']??'';
            if (($j['@type']??'')==='WebPage' && ($j['@id']??'')===$url && ($j['url']??'')===$url && ($j['about']['@type']??'')==='Thing' && !empty($j['about']['name']) && !empty($j['keywords'])) {
                $yacht=true; $title=$j['name']??$j['about']['name'];
            }
        }
        if (!is_string($title) || trim($title)==='') return null;
        $nodes=$xp->query('//section[@id="content" and contains(concat(" ",normalize-space(@class)," ")," page-cms ")]');
        if ($nodes->length!==1) return null;
        return [$nodes->item(0),$title,$yacht];
    }
    private static function mdText($s) { return self::escape(preg_replace('/[\t\r\n ]+/u',' ',$s)); }
    private static function mdUrl($url,$base)
    {
        $url=trim($url);
        if (strpos($url,'/')===0 && strpos($url,'//')!==0) $url='https://martinleaning.co.uk'.$url;
        if (strpos($url,'#')===0) $url=$base.$url;
        if (!preg_match('~^https?://[^\s<>"\x00-\x1f]+$~i',$url)) return '';
        $parts=parse_url($url);
        if (!$parts || isset($parts['user']) || isset($parts['pass'])) return '';
        if (isset($parts['query'])) {
            // Preserve public YouTube watch URLs only; exclude session/query-bearing links.
            $host=strtolower($parts['host']??'');
            if (!in_array($host,['www.youtube.com','youtube.com'],true) || ($parts['path']??'')!=='/watch' || !preg_match('/^v=([A-Za-z0-9_-]{11})(?:&.*)?$/D',$parts['query'],$v)) return '';
            $url='https://www.youtube.com/watch?v='.$v[1];
        }
        return str_replace(['(',')'],['%28','%29'],$url);
    }
    private static function renderNode($n,$url,$depth=0)
    {
        if ($depth>90) return '';
        if ($n instanceof DOMText) return self::mdText($n->nodeValue);
        if (!($n instanceof DOMElement)) return '';
        $tag=strtolower($n->tagName);
        if (in_array($tag,['script','style','noscript','template','svg','object','embed','form','input','select','option','textarea','button','footer','canvas','video','audio'],true)) return '';
        if ($n->hasAttribute('hidden') || strtolower($n->getAttribute('aria-hidden'))==='true' || preg_match('/(?:display\s*:\s*none|visibility\s*:\s*hidden)/i',$n->getAttribute('style'))) return '';
        $classes=$n->getAttribute('class').' '.$n->getAttribute('id');
        if (preg_match('/(?:^|\s)(?:d-none|hidden|sr-only|visually-hidden|modal|cookie[^\s]*|cart[^\s]*|customer[^\s]*)(?:\s|$)/i',$classes)) return '';
        if ($tag==='iframe') {
            $src=$n->getAttribute('src');
            if (preg_match('~^https://(?:www\.)?youtube(?:-nocookie)?\.com/embed/([A-Za-z0-9_-]{11})(?:[?&#].*)?$~D',$src,$m)) return "\n\n[Technical video](https://www.youtube.com/watch?v=".$m[1].")\n\n";
            return '';
        }
        if ($tag==='img') { $alt=trim($n->getAttribute('alt')); $src=self::mdUrl($n->getAttribute('src'),$url); return $alt!=='' ? ($src!==''?'!['.self::mdText($alt).']('.$src.')':self::mdText($alt)) : ''; }
        if ($tag==='br') return "\n";
        if ($tag==='hr') return "\n\n---\n\n";
        if ($tag==='table') {
            $rows=[]; $complex=false; $occupied=[];
            foreach ($n->getElementsByTagName('tr') as $tr) {
                // Do not consume rows of nested tables twice.
                $parent=$tr->parentNode; while ($parent instanceof DOMElement && strtolower($parent->tagName)!=='table') $parent=$parent->parentNode;
                if (!$parent || !$parent->isSameNode($n)) continue;
                $cells=[]; $positions=[]; $column=1; $ri=count($rows)+1; $head=true;
                foreach ($tr->childNodes as $cell) if ($cell instanceof DOMElement && in_array(strtolower($cell->tagName),['td','th'],true)) {
                    while (($occupied[$column]??0)>=$ri) $column++;
                    $v=trim(self::renderNode($cell,$url,$depth+1)); $v=preg_replace('/\s+/u',' ',$v);
                    $cs=max(1,min(100,(int)$cell->getAttribute('colspan'))); $rs=max(1,min(100,(int)$cell->getAttribute('rowspan')));
                    if ($cs>1||$rs>1) $complex=true;
                    $positions[]='column '.$column.($cs>1?'–'.($column+$cs-1):'').($rs>1?' (spans '.$rs.' rows)':'').': '.$v;
                    for ($i=$column;$i<$column+$cs;$i++) if ($rs>1) $occupied[$i]=$ri+$rs-1;
                    $column+=$cs; $cells[]=str_replace('|','\\|',$v); $head=$head && strtolower($cell->tagName)==='th';
                }
                if ($cells) $rows[]=['cells'=>$cells,'positions'=>$positions,'head'=>$head];
            }
            if (!$rows) return '';
            if ($complex) {
                // Markdown tables cannot represent merged cells reliably. Preserve their positions explicitly.
                $out=[]; foreach ($rows as $i=>$row) $out[]='- Row '.($i+1).': '.implode('; ',$row['positions']);
                return "\n\n".implode("\n",$out)."\n\n";
            }
            $width=max(array_map(function($row){return count($row['cells']);},$rows)); $out=[];
            if (!$rows[0]['head']) { $out[]='| '.implode(' | ',array_fill(0,$width,'')).' |'; $out[]='| '.implode(' | ',array_fill(0,$width,'---')).' |'; }
            foreach ($rows as $i=>$row) { $out[]='| '.implode(' | ',array_pad($row['cells'],$width,'')).' |'; if ($i===0 && $rows[0]['head']) $out[]='| '.implode(' | ',array_fill(0,$width,'---')).' |'; }
            return "\n\n".implode("\n",$out)."\n\n";
        }
        $out=''; foreach ($n->childNodes as $child) $out.=self::renderNode($child,$url,$depth+1);
        if (preg_match('/^h([1-6])$/',$tag,$m)) return "\n\n".str_repeat('#',max(2,(int)$m[1])).' '.trim($out)."\n\n";
        if ($tag==='a') { $href=self::mdUrl($n->getAttribute('href'),$url); $label=trim($out); return $href!=='' && $label!==''?(preg_match('/^\s/u',$out)?' ':'').'['.$label.']('.$href.')'.(preg_match('/\s$/u',$out)?' ':''):$out; }
        if (in_array($tag,['b','strong','i','em'],true) && trim($out)!=='') {
            $mark=in_array($tag,['b','strong'],true)?'**':'*';
            return (preg_match('/^\s/u',$out)?' ':'').$mark.trim($out).$mark.(preg_match('/\s$/u',$out)?' ':'');
        }
        if ($tag==='li') return "\n- ".trim($out)."\n";
        if (in_array($tag,['p','div','section','article','header','aside','nav','ul','ol','dl','dt','dd','figure','figcaption','blockquote','pre'],true)) return "\n\n".trim($out)."\n\n";
        return $out;
    }
    public static function cmsMarkdown($html,$url,$data=null)
    {
        if ($data===null) $data=self::cmsDocument($html,$url); if (!$data) return null;
        [$node,$title,$yacht]=$data;
        $body=trim(preg_replace('/\n{3,}/',"\n\n",self::renderNode($node,$url)));
        if (strlen($body)<250 || strlen($body)>1000000) return null;
        return '# '.self::mdText($title)."\n\nSource: [Martin Leaning Masts and Rigging]($url)\n\n".$body."\n";
    }
    public static function webMcpScript()
    {
        return <<<'WEBMCP'
<script id="mlmr-webmcp">
(() => {
  'use strict';
  const modern = document.modelContext;
  const context = modern && typeof modern.registerTool === 'function' ? modern : navigator.modelContext;
  if (!context || typeof context.registerTool !== 'function' || window.top !== window) return;
  const origin = 'https://martinleaning.co.uk';
  const cms = /^\/content\/\d+-[A-Za-z0-9%_-]+$/;
  const pack = /^\/running-rigging-packs\/[A-Za-z0-9%_-]+$/;
  const normalize = s => s.normalize('NFKD').replace(/\p{M}/gu,'').toLowerCase().replace(/[^a-z0-9]+/g,' ').trim();
  let cached = null, busy = false;
  function safeUrl(value, pattern) {
    try { const u = new URL(value); return u.origin === origin && !u.username && !u.password && !u.search && !u.hash && pattern.test(u.pathname) ? u.href : null; } catch (_) { return null; }
  }
  async function read(url, accept, limit) {
    const r = await fetch(url,{method:'GET',credentials:'omit',redirect:'error',headers:{Accept:accept},signal:AbortSignal.timeout(12000)});
    if (!r.ok || r.url !== url) throw new Error('Public resource unavailable');
    if (Number(r.headers.get('content-length')) > limit) throw new Error('Response too large');
    const reader=r.body.getReader(), decoder=new TextDecoder(); let text='', size=0;
    try { while(true) { const {done,value}=await reader.read(); if(done) break; size+=value.byteLength; if(size>limit) throw new Error('Response too large'); text+=decoder.decode(value,{stream:true}); } text+=decoder.decode(); }
    finally { await reader.cancel().catch(()=>{}); }
    return {text,type:(r.headers.get('content-type')||'').split(';')[0].trim().toLowerCase()};
  }
  async function sitemap() {
    if (cached && Date.now()-cached.time<300000) return cached.urls;
    const r=await read(origin+'/1_en_0_sitemap.xml','application/xml,text/xml',2000000);
    const urls=[...r.text.matchAll(/<loc>\s*(?:<!\[CDATA\[([^]*?)\]\]>|([^<]+))\s*<\/loc>/g)].map(m=>(m[1]||m[2]).trim().replace(/&amp;/g,'&'));
    const publicUrls=[...new Set(urls.map(u=>safeUrl(u,cms)||safeUrl(u,pack)).filter(Boolean))];
    if(!publicUrls.length) throw new Error('Public sitemap unavailable');
    cached={time:Date.now(),urls:publicUrls}; return publicUrls;
  }
  function query(value) {
    if(typeof value!=='string'||value.length>100||!normalize(value)) throw new Error('Enter a manufacturer/model or technical topic, up to 100 characters');
    const q=normalize(value); if(q.length<2||q.split(' ').length>12) throw new Error('Enter a more specific query'); return q;
  }
  function rank(urls,q,pattern,aliases=new Map()) {
    return urls.filter(u=>pattern.test(new URL(u).pathname)).map(url=>{
      const slug=normalize(decodeURIComponent(new URL(url).pathname.split('/').pop()).replace(/^\d+-/,''));
      const words=slug.split(' '), tokens=q.split(' ');
      const alias=aliases.get(url)||'', aw=alias.split(' ');
      const score=(name,parts)=>tokens.every(t=>parts.includes(t))?(name===q?1000:100+tokens.length-parts.length):0;
      return {url,slug,score:Math.max(score(slug,words),score(alias,aw))};
    }).filter(x=>x.score>0).sort((a,b)=>b.score-a.score||a.url.localeCompare(b.url));
  }
  async function classify(url,kind) {
    const r=await read(url,'text/html',4000000); if(r.type!=='text/html') return null;
    const head=r.text.split(/<\/head\s*>/i)[0];
    for(const m of head.matchAll(/<script\b([^>]*)>([\s\S]*?)<\/script\s*>/gi)) {
      if(!/\btype\s*=\s*["']application\/ld\+json["']/i.test(m[1])) continue;
      let j; try {j=JSON.parse(m[2]);} catch(_) {continue;}
      if(!j||j.url!==url) continue;
      if(kind==='yacht'&&j['@type']==='WebPage'&&j['@id']===url&&j.about?.['@type']==='Thing'&&typeof j.about.name==='string'&&j.keywords) return {name:j.about.name,manufacturerCategory:j.keywords,url};
      if(kind==='article'&&j['@type']==='Article'&&/\bid\s*=\s*["']mlmr-kc-article-jsonld["']/i.test(m[1])) return {name:j.headline,section:j.articleSection,url};
    } return null;
  }
  async function search(q,kind) {
    const aliases=new Map();
    if(kind==='yacht') {try {
      const r=await read(origin+'/modules/riggingselector/views/data/mlmr-home-guide-choices-v1.json?v=20261210-r16combined','application/json',1000000);
      for(const row of JSON.parse(r.text)) {const url=safeUrl(row.url,cms); if(url&&typeof row.manufacturer==='string'&&typeof row.model==='string') aliases.set(url,normalize(row.manufacturer+' '+row.model));}
    } catch(_) { /* sitemap slug lookup remains available */ }}
    const ranked=rank(await sitemap(),q,kind==='package'?pack:cms,aliases).slice(0,5);
    if(kind==='package') return ranked.map(x=>({name:x.slug,url:x.url}));
    const out=[]; for(const x of ranked) {try {const item=await classify(x.url,kind); if(item) out.push(item);} catch(_) { /* skip unavailable public page */ }} return out;
  }
  async function estimate(q) {
    const matches=await search(q,'yacht');
    const exact=matches.filter(x=>normalize(x.name)===q);
    if(exact.length!==1) return {status:'select_model',matches,note:'Specify the exact model from these results; no price inferred.',calculator:origin+'/content/434-rigging-cost-guide'};
    const item=exact[0]; const r=await read(item.url,'text/markdown',1100000);
    if(r.type==='text/markdown'&&r.text.includes(item.url)&&r.text.includes('Confirm fitted rig material before estimating')) return {status:'material_confirmation_pending',...item,note:'Confirm standing rigging material. No price inferred.'};
    if(r.type==='text/markdown'&&r.text.includes(item.url)&&r.text.length<=60000&&/^(?:\| Indicative standing rigging cost \| )?Request Quote(?: \||$)/mi.test(r.text)) return {status:'quote_required',...item,note:'Rod standing rigging requires an individual quote. Do not infer a price.',publishedGuide:r.text};
    if(r.type!=='text/markdown'||!r.text.includes(item.url)||!/(£|GBP)/.test(r.text)) return {status:'price_not_available',...item,note:'No verified server-rendered GBP price was retrieved.',calculator:origin+'/content/434-rigging-cost-guide'};
    if(r.text.length>60000) return {status:'source_too_long',...item,note:'Read the source guide for current indicative pricing; no price inferred.'};
    return {status:'source_retrieved',...item,note:'Published guide, not a quotation. Preserve price labels, scope and VAT wording. Confirm actual rig specification before ordering.',publishedGuide:r.text};
  }
  function register(name,description,fn) {
    const tool={name,description,inputSchema:{type:'object',properties:{query:{type:'string',minLength:2,maxLength:100}},required:['query'],additionalProperties:false},execute:async args=>{
      let result;
      if(busy) result={error:'Another read-only lookup is running. Try again afterwards.'};
      else {busy=true;try {if(!args||Object.keys(args).some(k=>k!=='query')) throw new Error('Only query is accepted'); result=await fn(query(args.query));} catch(e){result={error:e.message||'Public lookup failed'};} finally {busy=false;}}
      const text=JSON.stringify(result); return context===modern?text:{content:[{type:'text',text}]};
    }};
    try { const p=context.registerTool(tool); if(p&&typeof p.catch==='function') p.catch(()=>{}); } catch(_) { /* optional browser capability */ }
  }
  register('find_yacht','Find public yacht rigging guides by manufacturer and model; returns verified model names and source URLs.',q=>search(q,'yacht'));
  register('estimate_rigging_costs','Retrieve the published indicative rigging cost guide for an exact yacht model. Not a quote or live calculator.',estimate);
  register('find_running_rigging_package','Find matching public running rigging package links by yacht manufacturer and model. Confirm configuration on the product page.',q=>search(q,'package'));
  register('search_knowledge_centre','Find public technical Knowledge Centre articles by topic keywords, with source URLs.',q=>search(q,'article'));
})();
</script>
WEBMCP;
    }
    public function hookActionOutputHTMLBefore($params)
    {
        if (!isset($params['html']) || !is_string($params['html']) || headers_sent()
            || !in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)
            || strtolower($_SERVER['HTTP_HOST'] ?? '') !== 'martinleaning.co.uk'
            || !isset($this->context->controller)
            || !in_array(http_response_code(), [false, 200], true)) return;
        $path=$_SERVER['REQUEST_URI']??''; $type=$this->context->controller->php_self;
        $home=$path==='/' && $type==='index';
        $cms=$type==='cms' && preg_match('~^/content/[0-9]+-[A-Za-z0-9%_-]+$~D',$path);
        if (!$home && !$cms) return;
        $url='https://martinleaning.co.uk'.$path;
        $data=null;
        if ($cms) { try { $data=self::cmsDocument($params['html'],$url); if (!$data) return; } catch (Throwable $e) { return; } }
        foreach (headers_list() as $header) if (stripos($header,'X-Robots-Tag:')===0 && stripos($header,'noindex')!==false) return;
        header('Vary: Accept', false);
        header('Cache-Control: private, no-store, max-age=0, must-revalidate', true);
        header('Link: <https://martinleaning.co.uk/llms.txt>; rel="describedby"; type="text/plain"', false);
        header('Link: <'.$url.'>; rel="alternate"; type="text/markdown"', false);
        if ($home && !self::wantsMarkdown($_SERVER['HTTP_ACCEPT'] ?? '') && stripos($params['html'], '</body>')!==false) {
            $params['html']=preg_replace_callback('~</body>~i', function($m){return self::webMcpScript().$m[0];}, $params['html'], 1);
        }
        if (!self::wantsMarkdown($_SERVER['HTTP_ACCEPT'] ?? '')
            || !empty($_SERVER['HTTP_AUTHORIZATION']) || !empty($_SERVER['PHP_AUTH_USER'])
            || (isset($this->context->customer) && $this->context->customer->isLogged())) return;
        try { $markdown=$home?self::homepageMarkdown($params['html']):self::cmsMarkdown($params['html'],$url,$data); }
        catch (Throwable $e) { return; }
        if ($markdown===null) return;
        header_remove('Content-Length'); header_remove('ETag'); header_remove('Last-Modified');
        header('Content-Type: text/markdown; charset=utf-8', true);
        $params['html']=$markdown;
    }
}
