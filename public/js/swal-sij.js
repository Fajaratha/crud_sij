/**
 * SweetAlert2 — flash session + konfirmasi data-swal-confirm
 */
(function () {
  'use strict';

  function showFlash() {
    var f = window.__SijFlash || {};
    if (f.success) {
      Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: f.success,
        confirmButtonColor: '#1a4a78',
      });
      return;
    }
    if (f.error) {
      Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: f.error,
        confirmButtonColor: '#1a4a78',
      });
      return;
    }
    if (f.warning) {
      Swal.fire({
        icon: 'warning',
        title: 'Perhatian',
        text: f.warning,
        confirmButtonColor: '#1a4a78',
      });
    }
  }

  document.addEventListener('DOMContentLoaded', showFlash);

  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[data-swal-confirm]');
    if (!a || !a.getAttribute('href')) return;
    e.preventDefault();
    var msg = a.getAttribute('data-swal-confirm') || 'Lanjutkan?';
    Swal.fire({
      icon: 'question',
      title: 'Konfirmasi',
      text: msg,
      showCancelButton: true,
      confirmButtonText: 'Ya',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#1a4a78',
      cancelButtonColor: '#6c757d',
    }).then(function (r) {
      if (r.isConfirmed) window.location.href = a.href;
    });
  });

  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.tagName !== 'FORM' || !form.hasAttribute('data-swal-confirm')) return;
    e.preventDefault();
    var msg = form.getAttribute('data-swal-confirm') || 'Lanjutkan?';
    Swal.fire({
      icon: 'question',
      title: 'Konfirmasi',
      text: msg,
      showCancelButton: true,
      confirmButtonText: 'Ya',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#1a4a78',
      cancelButtonColor: '#6c757d',
    }).then(function (r) {
      if (r.isConfirmed) {
        HTMLFormElement.prototype.submit.call(form);
      }
    });
  });
})();
