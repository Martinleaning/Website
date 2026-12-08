

/* RS CSS ensure external stylesheet once */
(function(){
  try{
    var id = 'rs-css-link';
    if (!document.getElementById(id)){
      var l = document.createElement('link');
      l.id = id;
      l.rel = 'stylesheet';
      l.href = '/modules/riggingselector/views/css/riggingselector.css';
      document.head.appendChild(l);
      // Retry once if head not ready
      setTimeout(function(){
        if (!document.getElementById(id) && document.head){
          try{ document.head.appendChild(l.cloneNode(true)); }catch(_e){}
        }
      }, 50);
    }
  }catch(_e){}
})();


(function(){
  try{ console.log("[RS] BOOT LOADED"); }catch(_){}
  function loadScript(src, onload){
    var s = document.createElement('script');
    s.src = src;
    s.defer = true;
    s.onload = function(){ try{ console.log("[RS] FULL LOADED event for", src); }catch(_e){}; if(onload) onload(); };
    s.onerror = function(e){ try{ console.warn("[RS] FULL LOAD ERROR", src, e); }catch(_e){} };
    document.head.appendChild(s);
  }
  function ready(fn){ if(document.readyState!=="loading") fn(); else document.addEventListener("DOMContentLoaded", fn); }
  ready(function(){
    try{ console.log("[RS] DOM ready"); }catch(_){}
    var holder = document.querySelector('[class*="riggingselector-placeholder"]');
    if (!holder){
      try{ console.warn("[RS] No placeholder found"); }catch(_){}
      return;
    }
    var cls = holder.getAttribute('class')||'';
    var isFlat = cls.indexOf('?') > -1;
    try{ console.log("[RS] placeholder class =", cls, "isFlat =", isFlat); }catch(_){}

    // --- CHANGE THIS PATH if needed to your module location ---
    var fullPath = "/modules/riggingselector/views/js/riggingselector.full.js";
    loadScript(fullPath);
  });
})();

try{console.log("[RS BOOT PATCH] ISSUE1 styles applied 2025-11-12T14:49:15Z");}catch(_e){}
