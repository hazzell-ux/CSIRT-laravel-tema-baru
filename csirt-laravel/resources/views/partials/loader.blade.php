<div id="pageLoader" class="pl" role="status" aria-live="polite">
  <div class="pl-box">
    <div class="pl-ring"><span></span><span></span></div>
    <div class="pl-logo"><img src="{{ asset('img/logo-radnext.png') }}" alt="radneXt" width="376" height="200"></div>
    <div class="pl-text">Memuat<i>.</i><i>.</i><i>.</i></div>
    <div class="pl-bar"><b></b></div>
  </div>
</div>
<noscript><style>#pageLoader{display:none!important}</style></noscript>
<script>
(function(){
  var el=document.getElementById('pageLoader'),t0=Date.now(),done=false;
  function hide(){
    if(done)return;done=true;
    var wait=Math.max(0,700-(Date.now()-t0));
    setTimeout(function(){el.classList.add('out');setTimeout(function(){el.remove()},500)},wait);
  }
  if(document.readyState==='complete')hide();else window.addEventListener('load',hide);
  setTimeout(hide,5000);
})();
</script>
