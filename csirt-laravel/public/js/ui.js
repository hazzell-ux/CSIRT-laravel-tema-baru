/* UI tambahan: modal untuk FAQ/kamus dan animasi muncul saat scroll */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Modal ---------- */
  var modal = document.createElement('div');
  modal.className = 'ui-modal';
  modal.hidden = true;
  modal.innerHTML = '<div class="ui-modal-bg" data-close></div>' +
    '<div class="ui-modal-box" role="dialog" aria-modal="true" aria-labelledby="uiModalTitle">' +
    '<button type="button" class="ui-modal-x" data-close aria-label="Tutup">&times;</button>' +
    '<span class="ui-modal-tag" id="uiModalTag"></span>' +
    '<h3 id="uiModalTitle"></h3><div class="ui-modal-body" id="uiModalBody"></div>' +
    '<button type="button" class="btn-primary ui-modal-ok" data-close>Mengerti</button></div>';
  document.body.appendChild(modal);
  var last = null;

  function open(d) {
    var sum = d.querySelector('summary'), p = d.querySelector('p');
    if (!sum || !p) return;
    last = document.activeElement;
    document.getElementById('uiModalTag').textContent = d.closest('#faq') ? 'FAQ siber' : 'Kamus siber';
    document.getElementById('uiModalTitle').textContent = sum.textContent.trim();
    document.getElementById('uiModalBody').innerHTML = p.innerHTML;
    modal.hidden = false;
    document.body.classList.add('ui-lock');
    requestAnimationFrame(function () { modal.classList.add('on'); });
    modal.querySelector('.ui-modal-ok').focus();
  }
  function close() {
    modal.classList.remove('on');
    document.body.classList.remove('ui-lock');
    setTimeout(function () { modal.hidden = true; }, reduce ? 0 : 200);
    if (last) last.focus();
  }
  modal.addEventListener('click', function (e) { if (e.target.hasAttribute('data-close')) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) close(); });

  document.querySelectorAll('.edu-faq details').forEach(function (d) {
    d.removeAttribute('open');
    d.classList.add('is-modal');
    var s = d.querySelector('summary');
    s.setAttribute('role', 'button');
    s.addEventListener('click', function (e) { e.preventDefault(); open(d); });
  });

  /* ---------- Muncul saat scroll ---------- */
  if (!reduce && 'IntersectionObserver' in window) {
    var targets = document.querySelectorAll('.section-header,.service-card,.guide-card,.article-card,.alert-card,.team-card,.lp-kpi,.lp-card,.edu-faq details,.footer-col');
    var io = new IntersectionObserver(function (en) {
      en.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); } });
    }, { threshold: .12 });
    targets.forEach(function (t, i) { t.classList.add('rv'); t.style.transitionDelay = (i % 4) * 60 + 'ms'; io.observe(t); });
  }
})();
