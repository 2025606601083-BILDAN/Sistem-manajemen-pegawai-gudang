function toggleDarkMode() {
  const body   = document.body;
  const toggle = document.getElementById('darkToggle');
  body.classList.toggle('dark-mode');
  if (toggle) toggle.classList.toggle('on');
  localStorage.setItem('darkMode', body.classList.contains('dark-mode') ? '1' : '0');
}
(function() {
  if (localStorage.getItem('darkMode') === '1') {
    document.body.classList.add('dark-mode');
    const t = document.getElementById('darkToggle');
    if (t) t.classList.add('on');
  }
})();
function toggleSidebar() {
  const sidebar  = document.getElementById('sidebar');
  const overlay  = document.getElementById('sidebarOverlay');
  if (!sidebar) return;
  const isOpen = sidebar.classList.contains('open');
  if (isOpen) {
    closeSidebar();
  } else {
    sidebar.classList.add('open');
    if (overlay) overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}
function closeSidebar() {
  const sidebar  = document.getElementById('sidebar');
  const overlay  = document.getElementById('sidebarOverlay');
  if (sidebar)  sidebar.classList.remove('open');
  if (overlay)  overlay.classList.remove('active');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeSidebar();
});
function showToast(type, message, duration) {
  duration = duration || 4000;
  const container = document.getElementById('toast-container');
  if (!container) return;
  const toast = document.createElement('div');
  toast.className = 'toast toast-' + type;
  const icons = { success: '✅', danger: '❌', warning: '⚠️', info: 'ℹ️' };
  toast.innerHTML = '<span>' + (icons[type] || 'ℹ️') + '</span><span>' + message + '</span>';
  container.appendChild(toast);
  setTimeout(function() {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity .3s';
    setTimeout(function() { if (toast.parentNode) toast.remove(); }, 300);
  }, duration);
}
function openModal(id) {
  const el = document.getElementById(id);
  if (el) {
    el.style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }
}
function closeModal(id) {
  const el = document.getElementById(id);
  if (el) {
    el.style.display = 'none';
    document.body.style.overflow = '';
  }
}
document.addEventListener('click', function(e) {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.style.display = 'none';
    document.body.style.overflow = '';
  }
});
function konfirmasiHapus(id, nama, url) {
  if (confirm('Yakin ingin menghapus "' + nama + '"?\nTindakan ini tidak bisa dibatalkan!')) {
    window.location.href = url + '?id=' + id + '&hapus=1';
  }
}
function liveSearch(inputId, tableId) {
  var input = document.getElementById(inputId);
  var table = document.getElementById(tableId);
  if (!input || !table) {
    console.warn('liveSearch: element tidak ditemukan -', inputId, tableId);
    return;
  }
  function doSearch() {
    var kata = input.value.toLowerCase().trim();
    var rows  = table.querySelectorAll('tbody tr');
    var found = 0;
    rows.forEach(function(row) {
      var teks = row.textContent.toLowerCase();
      if (teks.indexOf(kata) !== -1) {
        row.style.display = '';
        found++;
      } else {
        row.style.display = 'none';
      }
    });
    var emptyRow = table.querySelector('tr.empty-search');
    if (kata && found === 0) {
      if (!emptyRow) {
        var cols = table.querySelectorAll('thead th').length;
        emptyRow = document.createElement('tr');
        emptyRow.className = 'empty-search';
        emptyRow.innerHTML = '<td colspan="' + cols + '" style="text-align:center;padding:20px;color:var(--text-muted)">🔍 Tidak ada data yang cocok dengan "<strong>' + kata + '</strong>"</td>';
        table.querySelector('tbody').appendChild(emptyRow);
      }
    } else if (emptyRow) {
      emptyRow.remove();
    }
  }
  input.addEventListener('input', doSearch);
  input.addEventListener('keyup', doSearch);
  input.addEventListener('focus', function() {
    this.select();
  });
}
function toggleNotifPanel() {
  showToast('info', 'Cek halaman Data Barang untuk melihat stok menipis.');
}
function formatAngka(n) {
  return new Intl.NumberFormat('id-ID').format(n);
}
document.addEventListener('DOMContentLoaded', function() {
  var params = new URLSearchParams(window.location.search);
  if (params.get('success')) {
    showToast('success', decodeURIComponent(params.get('success').replace(/\+/g,' ')));
  }
  if (params.get('error')) {
    showToast('danger', decodeURIComponent(params.get('error').replace(/\+/g,' ')));
  }
  liveSearch('searchInput',  'tblBarang');
  liveSearch('searchPeg',    'tblPegawai');
  liveSearch('searchLog',    'tblLog');
  liveSearch('searchUser',   'tblUser');
  liveSearch('searchLaporan','tblLaporan');
  liveSearch('searchAbsensi','tblAbsensi');
});