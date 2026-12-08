{extends file=$layout}
{block name='page_title'}{$page_title|default:'Rigging Selector'|escape}{/block}
{block name='page_content'}
<div class="rigsel">
  <div class="rigsel__wrap">
    <h1 class="rigsel__h1">
      Rigging Selector
      <span class="rigsel__pill">UK boats since 1970</span>
      <span class="rigsel__pill rigsel__pill--muted" style="margin-left:.5rem">Server: {$sel_manu|escape} → {$sel_model|escape}</span>
    </h1>
    {include file='module:riggingselector/views/templates/front/selector_inner.tpl'}
  </div>
</div>
{/block}
