/**
 * OutfitMaker - Interaksi Modal Detail Outfit & Konfirmasi Hapus Outfit
 */

document.addEventListener('DOMContentLoaded', function () {
  var outfitsMap = window.OUTFITS_DETAIL_MAP || {};

  // 1. Modal Detail Outfit
  var detailModal = document.getElementById('detailOutfitModal');
  var detailTitle = document.getElementById('detailOutfitTitle');
  var detailOccasion = document.getElementById('detailOutfitOccasion');
  var detailDate = document.getElementById('detailOutfitDate');
  var detailDesc = document.getElementById('detailOutfitDesc');
  var detailItemsList = document.getElementById('detailOutfitItems');
  var detailEditLink = document.getElementById('detailEditLink');
  var closeDetailBtn = document.getElementById('closeDetailModal');

  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  document.querySelectorAll('.btn-view-outfit').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      var outfit = outfitsMap[id];
      if (!outfit || !detailModal) return;

      detailTitle.textContent = outfit.name;
      detailOccasion.textContent = outfit.occasion;
      detailDate.textContent = 'Dibuat: ' + outfit.created_formatted;
      detailDesc.textContent = outfit.description || 'Tidak ada deskripsi tambahan.';
      if (detailEditLink) {
        detailEditLink.href = 'outfit-creator.php?id=' + encodeURIComponent(id);
      }

      var html = '';
      if (outfit.items && outfit.items.length > 0) {
        outfit.items.forEach(function (item) {
          html += '<div class="detail-item-row">';
          html += '  <div class="detail-item-img"><img src="' + escapeHtml(item.image_path) + '" alt="' + escapeHtml(item.name) + '"></div>';
          html += '  <div style="min-width: 0;">';
          html += '    <div class="slot-category-label">' + escapeHtml(item.slot_type) + '</div>';
          html += '    <div class="slot-item-name">' + escapeHtml(item.name) + '</div>';
          html += '    <div class="slot-item-meta">' + escapeHtml(item.color_name) + '</div>';
          html += '  </div>';
          html += '</div>';
        });
      } else {
        html = '<p class="text-muted">Komponen pakaian pada outfit ini telah dihapus dari lemari.</p>';
      }
      detailItemsList.innerHTML = html;

      detailModal.classList.add('open');
    });
  });

  if (closeDetailBtn && detailModal) {
    closeDetailBtn.addEventListener('click', function () {
      detailModal.classList.remove('open');
    });
    detailModal.addEventListener('click', function (e) {
      if (e.target === detailModal) detailModal.classList.remove('open');
    });
  }

  // 2. Modal Konfirmasi Hapus Outfit
  var deleteModal = document.getElementById('deleteOutfitModal');
  var deleteNameEl = document.getElementById('deleteOutfitName');
  var deleteIdInput = document.getElementById('deleteOutfitId');
  var cancelDeleteBtn = document.getElementById('cancelDeleteOutfit');

  document.querySelectorAll('.btn-delete-outfit').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!deleteModal) return;
      deleteIdInput.value = btn.getAttribute('data-id');
      deleteNameEl.textContent = btn.getAttribute('data-name');
      deleteModal.classList.add('open');
    });
  });

  if (cancelDeleteBtn && deleteModal) {
    cancelDeleteBtn.addEventListener('click', function () {
      deleteModal.classList.remove('open');
    });
    deleteModal.addEventListener('click', function (e) {
      if (e.target === deleteModal) deleteModal.classList.remove('open');
    });
  }
});
