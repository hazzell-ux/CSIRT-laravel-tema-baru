/* Modal "Lapor insiden" + pengiriman formulir ke Laravel (menggantikan penanganan lama di tiap halaman) */
(function () {
  'use strict';
  var modal = document.getElementById('incidentModal');
  var form = document.getElementById('incidentForm');
  var toast = document.getElementById('toastNotif');
  var toastMsg = document.getElementById('toastMessage');
  var lastTrigger = null, timer;

  function showToast(msg) {
    if (!toast || !toastMsg) return;
    toastMsg.textContent = msg;
    toast.classList.add('show');
    clearTimeout(timer);
    timer = setTimeout(function () { toast.classList.remove('show'); }, 5000);
  }
  function openModal(t) {
    if (!modal) return;
    lastTrigger = t || null;
    // Tutup menu mobile bila tombol ditekan dari dalam menu
    var menu = document.getElementById('navLinks'), menuBtn = document.getElementById('mobileMenuBtn');
    if (menu && menuBtn && menu.classList.contains('open')) { menuBtn.click(); lastTrigger = menuBtn; }
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
    var f = form && form.querySelector('input, select, textarea');
    if (f) f.focus();
  }
  function closeModal() {
    if (!modal) return;
    modal.classList.remove('show');
    document.body.style.overflow = '';
    if (lastTrigger && lastTrigger.focus) lastTrigger.focus();
    lastTrigger = null;
  }
  function csrf() { var m = document.querySelector('meta[name="csrf-token"]'); return m ? m.content : ''; }
  function post(url, data) {
    return fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() },
      body: JSON.stringify(data)
    }).then(function (r) {
      return r.json().catch(function () { return {}; }).then(function (j) {
        if (!r.ok) throw new Error(r.status === 422 ? 'Periksa kembali isian formulir.' : (j.message || 'Terjadi kesalahan server.'));
        return j;
      });
    });
  }
  function val(id) { var el = document.getElementById(id); return el ? el.value.trim() : ''; }

  document.addEventListener('click', function (e) {
    var open = e.target.closest('.open-incident-modal');
    if (open) { e.preventDefault(); e.stopImmediatePropagation(); openModal(open); return; }
    if (e.target.closest('#closeModalBtn')) { e.stopImmediatePropagation(); closeModal(); return; }
    if (modal && e.target === modal) closeModal();
  }, true);

  document.addEventListener('keydown', function (e) {
    if (!modal || !modal.classList.contains('show')) return;
    if (e.key === 'Escape') { closeModal(); return; }
    if (e.key !== 'Tab') return;
    var items = modal.querySelectorAll('button, input, select, textarea, a[href]');
    if (!items.length) return;
    var first = items[0], last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  });

  document.addEventListener('submit', function (e) {
    var f = e.target;
    if (f.id === 'incidentForm') {
      e.preventDefault(); e.stopImmediatePropagation();
      var btn = f.querySelector('button[type="submit"]'); if (btn) btn.disabled = true;
      post('/lapor', {
        pelapor: val('pelapor'), tlp: val('klasifikasiTlp'), kritikalitas: val('kritikalitas'),
        jenis: val('jenisInsiden'), kronologi: val('kronologi')
      }).then(function (j) { f.reset(); closeModal(); showToast(j.message); })
        .catch(function (err) { showToast(err.message + ' Untuk kondisi darurat hubungi 150-CSIRT.'); })
        .then(function () { if (btn) btn.disabled = false; });
    } else if (f.id === 'reportForumForm') {
      e.preventDefault(); e.stopImmediatePropagation();
      post('/forum', {
        nama: val('forumNama'), instansi: val('forumInstansi'), email: val('forumEmail'),
        kategori: val('forumKategori'), judul: val('forumJudul'), isi: val('forumIsi')
      }).then(function (j) { showToast(j.message); setTimeout(function () { location.reload(); }, 800); })
        .catch(function (err) { showToast(err.message); });
    }
  }, true);
})();
