<section class="rs-seo-fallback"
         data-rs-server-rendered="1"
         data-manufacturer="{$rs_seo.manufacturer|escape:'htmlall':'UTF-8'}"
         data-model="{$rs_seo.model|escape:'htmlall':'UTF-8'}"
         data-rs-render-mode="{$rs_render_mode|default:'unknown'|escape:'htmlall':'UTF-8'}">
  

  {if $rs_seo.short_description}
    <p>{$rs_seo.short_description|escape:'htmlall':'UTF-8'}</p>
  {/if}

  <h2>Yacht and Rig Details</h2>
  <table class="rs-seo-table">
    <tbody>
      {if $rs_seo.production}<tr><th scope="row">Production</th><td>{$rs_seo.production|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.loa}<tr><th scope="row">LOA</th><td>{$rs_seo.loa|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.beam}<tr><th scope="row">Beam</th><td>{$rs_seo.beam|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.displacement}<tr><th scope="row">Displacement</th><td>{$rs_seo.displacement|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.rig}<tr><th scope="row">Rig</th><td>{$rs_seo.rig|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.stepping}<tr><th scope="row">Mast stepping</th><td>{$rs_seo.stepping|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.spreaders}<tr><th scope="row">Spreaders</th><td>{$rs_seo.spreaders|escape:'htmlall':'UTF-8'}</td></tr>{/if}
    </tbody>
  </table>

  <h2>{$rs_seo.title|escape:'htmlall':'UTF-8'} standing rigging</h2>
  {if !empty($rs_seo.rig_variants)}
    {if $rs_seo.standing_cost}<p>{$rs_seo.standing_cost|escape:'htmlall':'UTF-8'}</p>{/if}
    {foreach from=$rs_seo.rig_variants item=variant}
      <h3>{$variant.label|escape:'htmlall':'UTF-8'} – {$variant.spreader_sets|escape:'htmlall':'UTF-8'} spreader sets – {$variant.material|escape:'htmlall':'UTF-8'}</h3>
      {if !empty($variant.standing_rigging)}
      <table class="rs-seo-table">
        <thead><tr><th>Stay</th><th>Qty</th><th>{if !empty($variant.show_size_labels)}Size{else}Diameter{/if}</th></tr></thead>
        <tbody>
          {foreach from=$variant.standing_rigging item=stay}
            <tr><td>{$stay.stay|escape:'htmlall':'UTF-8'}</td><td>{$stay.qty|escape:'htmlall':'UTF-8'}</td><td>{if !empty($stay.size_label)}{$stay.size_label|escape:'htmlall':'UTF-8'}{elseif isset($stay.diameter_mm)}{$stay.diameter_mm|escape:'htmlall':'UTF-8'} mm{else}Confirm on yacht{/if}</td></tr>
          {/foreach}
        </tbody>
      </table>
      {else}<p>Individual stay diameters and finished lengths require measurement.</p>{/if}
    {/foreach}
    {if $rs_seo.rig_variant_confirmation}<p>{$rs_seo.rig_variant_confirmation|escape:'htmlall':'UTF-8'}</p>{/if}
  {else}
  <table class="rs-seo-table">
    <tbody>
      {if $rs_seo.wire_diameter}<tr><th scope="row">Indicative forestay/backstay/shroud diameter</th><td>{$rs_seo.wire_diameter|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.rigging_type}<tr><th scope="row">Rigging type</th><td>{$rs_seo.rigging_type|escape:'htmlall':'UTF-8'}</td></tr>{/if}
      {if $rs_seo.standing_cost}<tr><th scope="row">Indicative standing rigging cost</th><td>{$rs_seo.standing_cost|escape:'htmlall':'UTF-8'}</td></tr>{/if}
    </tbody>
  </table>
  {/if}

    <p class="rs-seo-standing-links">
      Need replacement standing rigging for your <strong>{$rs_seo.title|escape:'htmlall':'UTF-8'}</strong>? Choose the rigging options you want included, then use the <strong>Request Estimate</strong> button to send us your yacht details and selected items. You can also explore our <a href="/113-standing-rigging">yacht standing rigging replacement options</a>, or see our <a href="/content/27-how-much-does-it-cost-to-replace-standing-rigging">standing rigging replacement cost guide</a>.
    </p>

  {if $rs_seo.furler_label || $rs_seo.rodkicker}
    <h2>Furler and kicker recommendations</h2>
    <table class="rs-seo-table">
      <tbody>
        {if $rs_seo.furler_label}
          <tr>
            <th scope="row">Genoa furler</th>
            <td>
              {if $rs_seo.furler_link}<a href="{$rs_seo.furler_link|escape:'htmlall':'UTF-8'}">{/if}
              {$rs_seo.furler_label|escape:'htmlall':'UTF-8'}
              {if $rs_seo.furler_link}</a>{/if}
            </td>
          </tr>
        {/if}
        {if $rs_seo.rodkicker}
          <tr>
            <th scope="row">Rodkicker</th>
            <td>
              {if $rs_seo.rodkicker_url}<a href="{$rs_seo.rodkicker_url|escape:'htmlall':'UTF-8'}">{/if}
              {$rs_seo.rodkicker|escape:'htmlall':'UTF-8'}
              {if $rs_seo.rodkicker_url}</a>{/if}
            </td>
          </tr>
        {/if}
      </tbody>
    </table>
  {/if}

  {if $rs_seo.mast_section || $rs_seo.mast_height || $rs_seo.boom_section || $rs_seo.reefing}
    <h2>Mast and boom recommendations</h2>
    <table class="rs-seo-table">
      <tbody>
        {if $rs_seo.mast_section}
          <tr><th scope="row">Suggested mast section</th><td>{if $rs_seo.mast_url}<a href="{$rs_seo.mast_url|escape:'htmlall':'UTF-8'}">{/if}{$rs_seo.mast_section|escape:'htmlall':'UTF-8'}{if $rs_seo.mast_url}</a>{/if}</td></tr>
        {/if}
        {if $rs_seo.mast_height}<tr><th scope="row">Indicative mast height</th><td>{$rs_seo.mast_height|escape:'htmlall':'UTF-8'}</td></tr>{/if}
        {if $rs_seo.boom_section}
          <tr><th scope="row">Suggested boom section</th><td>{if $rs_seo.boom_url}<a href="{$rs_seo.boom_url|escape:'htmlall':'UTF-8'}">{/if}{$rs_seo.boom_section|escape:'htmlall':'UTF-8'}{if $rs_seo.boom_url}</a>{/if}</td></tr>
        {/if}
        {if $rs_seo.boom_foot}<tr><th scope="row">Indicative boom foot length</th><td>{$rs_seo.boom_foot|escape:'htmlall':'UTF-8'}</td></tr>{/if}
        {if $rs_seo.reefing}<tr><th scope="row">Reefing</th><td>{$rs_seo.reefing|escape:'htmlall':'UTF-8'}{if $rs_seo.reef_lines} ({$rs_seo.reef_lines|escape:'htmlall':'UTF-8'} reef lines){/if}</td></tr>{/if}
      </tbody>
    </table>
    <p>Suggested mast and boom sections are indicative and must be verified against the individual yacht before manufacture. Explore <a href="/content/567-replacement-yacht-mast-costs">replacement yacht mast costs</a>, <a href="/content/568-replacement-yacht-boom-costs">replacement yacht boom costs</a>, <a href="/content/571-obsolete-yacht-mast-boom-sections">replacing obsolete mast and boom sections</a>, <a href="/content/572-complete-yacht-mast-boom-replacement-project">planning a complete mast and boom replacement</a>, <a href="/content/573-mast-boom-inspection-findings-examples">mast and boom inspection findings</a>.</p>
  {/if}

  {if $rs_seo.running}
    <h2>{$rs_seo.title|escape:'htmlall':'UTF-8'} running rigging</h2>
    <table class="rs-seo-table">
      <thead>
        <tr><th>Line</th><th>Diameter</th><th>Length</th><th>Suggested rope</th></tr>
      </thead>
      <tbody>
        {foreach from=$rs_seo.running item=line}
          <tr>
            <td>{$line.label|escape:'htmlall':'UTF-8'}</td>
            <td>{$line.diameter|escape:'htmlall':'UTF-8'}</td>
            <td>{$line.length|escape:'htmlall':'UTF-8'}</td>
            <td>{if $line.url}<a href="{$line.url|escape:'htmlall':'UTF-8'}">{/if}{if isset($line.link_label)}{$line.link_label|escape:'htmlall':'UTF-8'}{else}{$line.rope|escape:'htmlall':'UTF-8'}{/if}{if $line.url}</a>{/if}</td>
          </tr>
        {/foreach}
      </tbody>
    </table>

    {if !empty($rs_seo.package_url)}
      <p class="rs-seo-running-package-link">
        <a href="{$rs_seo.package_url|escape:'htmlall':'UTF-8'}">
          <strong>Build your {$rs_seo.title|escape:'htmlall':'UTF-8'} Running Rigging Package &rarr;</strong>
        </a>
      </p>
    {/if}

    <p class="rs-seo-running-links">
      Need replacement running rigging for your <strong>{$rs_seo.title|escape:'htmlall':'UTF-8'}</strong>? Choose the running rigging you want included, then use the <strong>Request Estimate</strong> button to include it in your enquiry. You can also explore our <a href="/11-running-rigging">yacht and dinghy running rigging replacement options</a>, or read our <a href="/content/72-running-rigging-complete-guide-to-sailboat-control-performance">complete guide to running rigging</a>.
    </p>
  {/if}

  <p class="rs-seo-note">
    These specifications and prices are indicative only and should be verified against the rig and existing equipment on the individual yacht.
  </p>

  <script type="application/json" id="rs-server-boat-data">{$rs_server_boat_json nofilter}</script>
  <script type="application/json" id="rs-server-pricing-data">{$rs_server_pricing_json nofilter}</script>
  <script type="application/json" id="rs-server-benchmarks-data">{$rs_server_benchmarks_json nofilter}</script>
  <script type="application/json" id="rs-server-text-data">{$rs_server_text_json nofilter}</script>
</section>
