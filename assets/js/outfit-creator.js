/**
 * OutfitMaker - Interaksi Halaman Outfit Creator & Modal Pilih Pakaian
 */

document.addEventListener('DOMContentLoaded', function () {
  var data = window.OUTFIT_CREATOR_DATA || { clothes: [], initialSlots: {} };
  var allClothes = data.clothes || [];

  // Peta ID -> objek pakaian untuk akses cepat
  var clothesById = {};
  allClothes.forEach(function (item) {
    clothesById[parseInt(item.id, 10)] = item;
  });

  // State slot terpilih
  var state = {
    Atasan: data.initialSlots.Atasan || null,
    Bawahan: data.initialSlots.Bawahan || null,
    Sepatu: data.initialSlots.Sepatu || null,
    Aksesori: Array.isArray(data.initialSlots.Aksesori) ? data.initialSlots.Aksesori.slice() : []
  };

  var slotListContainer = document.getElementById('slotListContainer');
  var hiddenSlotInputs = document.getElementById('hiddenSlotInputs');
  var flatlayCanvas = document.getElementById('flatlayCanvas');
  var previewOccasionBadge = document.getElementById('previewOccasionBadge');
  var previewCountBadge = document.getElementById('previewCountBadge');
  var occasionSelect = document.getElementById('outfitOccasion');
  var resetBtn = document.getElementById('resetOutfitBtn');
  var creatorForm = document.getElementById('outfitCreatorForm');

  // Elemen Modal Pilih Pakaian
  var pickerModal = document.getElementById('selectClothesModal');
  var pickerTitle = document.getElementById('pickerModalTitle');
  var pickerSubtitle = document.getElementById('pickerModalSubtitle');
  var pickerCountBadge = document.getElementById('pickerCountBadge');
  var pickerSearchInput = document.getElementById('pickerSearchInput');
  var pickerItemsContainer = document.getElementById('pickerItemsContainer');
  var closePickerBtn = document.getElementById('closePickerModal');
  var cancelPickerBtn = document.getElementById('cancelPickerModal');
  var confirmPickerBtn = document.getElementById('confirmPickerModal');

  var activePicker = {
    category: 'Atasan',
    accessoryIndex: null, // null untuk slot tunggal atau tambah aksesori baru; angka untuk ganti aksesori tertentu
    selectedId: null,
    search: ''
  };

  function escapeHtml(str) {
    if (!str) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getSelectedItemCount() {
    var count = 0;
    if (state.Atasan) count++;
    if (state.Bawahan) count++;
    if (state.Sepatu) count++;
    count += state.Aksesori.length;
    return count;
  }

  // Render hidden input form agar terkirim ke actions/outfit_save.php
  function syncHiddenInputs() {
    var html = '';
    html += '<input type="hidden" name="atasan_id" value="' + (state.Atasan || '') + '">';
    html += '<input type="hidden" name="bawahan_id" value="' + (state.Bawahan || '') + '">';
    html += '<input type="hidden" name="sepatu_id" value="' + (state.Sepatu || '') + '">';
    state.Aksesori.forEach(function (accId) {
      html += '<input type="hidden" name="aksesori_ids[]" value="' + accId + '">';
    });
    hiddenSlotInputs.innerHTML = html;
  }

  // Render daftar slot di panel kiri
  function renderSlotList() {
    var html = '';
    var displayLabels = {
      'Atasan': 'Atasan',
      'Bawahan': 'Bawahan',
      'Sepatu': 'Alas Kaki'
    };

    ['Atasan', 'Bawahan', 'Sepatu'].forEach(function (cat) {
      var itemId = state[cat];
      var item = itemId ? clothesById[itemId] : null;
      var label = displayLabels[cat] || cat;

      html += '<div class="slot-row">';
      html += '  <div class="slot-row-left">';
      html += '    <div class="slot-thumb">';
      if (item) {
        html += '      <img src="' + escapeHtml(item.image_path) + '" alt="' + escapeHtml(item.name) + '">';
      } else {
        html += '      <span>+</span>';
      }
      html += '    </div>';
      html += '    <div class="slot-info">';
      html += '      <div class="slot-category-label">' + label + '</div>';
      if (item) {
        html += '      <div class="slot-item-name">' + escapeHtml(item.name) + '</div>';
        html += '      <div class="slot-item-meta">' + escapeHtml(item.color_name) + '</div>';
      } else {
        html += '      <div class="slot-item-name slot-item-empty">Belum dipilih</div>';
      }
      html += '    </div>';
      html += '  </div>';
      html += '  <div class="slot-row-actions">';
      if (item) {
        html += '    <button type="button" class="slot-clear-btn" data-clear-slot="' + cat + '" title="Hapus dari slot">&times;</button>';
      }
      html += '    <button type="button" class="btn btn-slot-action" data-open-picker="' + cat + '">' + (item ? '&#8644; Ganti' : '+ Pilih') + '</button>';
      html += '  </div>';
      html += '</div>';
    });

    // Slot Aksesori (boleh lebih dari satu)
    state.Aksesori.forEach(function (accId, index) {
      var accItem = clothesById[accId];
      if (!accItem) return;
      html += '<div class="slot-row">';
      html += '  <div class="slot-row-left">';
      html += '    <div class="slot-thumb"><img src="' + escapeHtml(accItem.image_path) + '" alt="' + escapeHtml(accItem.name) + '"></div>';
      html += '    <div class="slot-info">';
      html += '      <div class="slot-category-label">Aksesori ' + (index + 1) + '</div>';
      html += '      <div class="slot-item-name">' + escapeHtml(accItem.name) + '</div>';
      html += '      <div class="slot-item-meta">' + escapeHtml(accItem.color_name) + '</div>';
      html += '    </div>';
      html += '  </div>';
      html += '  <div class="slot-row-actions">';
      html += '    <button type="button" class="slot-clear-btn" data-remove-acc="' + index + '" title="Hapus aksesori">&times;</button>';
      html += '    <button type="button" class="btn btn-slot-action" data-open-picker="Aksesori" data-acc-index="' + index + '">&#8644; Ganti</button>';
      html += '  </div>';
      html += '</div>';
    });

    // Tombol tambah aksesori lain
    html += '<button type="button" class="slot-add-acc-btn" data-open-picker="Aksesori">+ Tambah Aksesori Lain</button>';

    slotListContainer.innerHTML = html;
  }

  // Render kartu item pada pratinjau flat-lay studio
  function buildFlatlayCard(item, label, extraClass) {
    return (
      '<div class="flatlay-card ' + extraClass + '">' +
        '<div class="flatlay-img-wrap">' +
          '<img src="' + escapeHtml(item.image_path) + '" alt="' + escapeHtml(item.name) + '">' +
          '<span class="flatlay-slot-tag">' + escapeHtml(label) + '</span>' +
        '</div>' +
        '<div class="flatlay-item-name">' + escapeHtml(item.name) + '</div>' +
        '<div class="flatlay-item-color">' + escapeHtml(item.color_name) + '</div>' +
      '</div>'
    );
  }

  // Render Pratinjau Komposisi Outfit di panel kanan
  function renderPreview() {
    var count = getSelectedItemCount();
    previewCountBadge.innerHTML = '&#10003; ' + count + ' Item Terpilih';

    var headerHtml =
      '<div class="flatlay-watermark" aria-hidden="true">ATELIER</div>';

    if (count === 0) {
      flatlayCanvas.innerHTML =
        headerHtml +
        '<div class="flatlay-empty">' +
          '<strong>Kanvas Komposisi Masih Kosong</strong>' +
          'Pilih pakaian dari slot di sebelah kiri untuk melihat pratinjau kombinasi outfit secara langsung.' +
        '</div>';
      return;
    }

    var atasan = state.Atasan ? clothesById[state.Atasan] : null;
    var bawahan = state.Bawahan ? clothesById[state.Bawahan] : null;
    var sepatu = state.Sepatu ? clothesById[state.Sepatu] : null;
    var aksesoriList = state.Aksesori.map(function (id) { return clothesById[id]; }).filter(Boolean);

    var mainCards = [];
    if (atasan) mainCards.push(buildFlatlayCard(atasan, 'Atasan', 'flatlay-card-main'));
    if (bawahan) mainCards.push(buildFlatlayCard(bawahan, 'Bawahan', 'flatlay-card-main'));
    if (sepatu) mainCards.push(buildFlatlayCard(sepatu, 'Alas Kaki', 'flatlay-card-shoe'));

    var hasAcc = aksesoriList.length > 0;
    var html = headerHtml;
    html += '<div class="flatlay-studio-grid' + (hasAcc ? '' : ' single-col') + '">';

    if (mainCards.length > 0) {
      html += '<div class="flatlay-main-stack">';
      mainCards.forEach(function (cardHtml, idx) {
        if (idx > 0) {
          html += '<div class="flatlay-connector" aria-hidden="true"></div>';
        }
        html += cardHtml;
      });
      html += '</div>';
    }

    if (hasAcc) {
      html += '<div class="flatlay-accessories-stack">';
      aksesoriList.forEach(function (acc, idx) {
        html += buildFlatlayCard(acc, 'Aksesori ' + (idx + 1), 'flatlay-card-acc');
      });
      html += '</div>';
    }

    html += '</div>';
    flatlayCanvas.innerHTML = html;
  }

  function renderAll() {
    syncHiddenInputs();
    renderSlotList();
    renderPreview();
  }

  // Buka Modal Pilih Pakaian
  function openPickerModal(category, accIndex) {
    activePicker.category = category;
    activePicker.accessoryIndex = typeof accIndex === 'number' ? accIndex : null;
    activePicker.search = '';
    if (category === 'Aksesori') {
      activePicker.selectedId = activePicker.accessoryIndex !== null ? (state.Aksesori[activePicker.accessoryIndex] || null) : null;
    } else {
      activePicker.selectedId = state[category] || null;
    }
    pickerSearchInput.value = '';
    pickerSearchInput.placeholder = 'Cari ' + category.toLowerCase() + '...';

    pickerTitle.textContent = 'Pilih ' + category + ' untuk Outfit';
    pickerSubtitle.textContent = 'Pilih satu item dari lemari digitalmu untuk mengisi slot ' + category + '.';

    renderPickerModalContent();
    pickerModal.classList.add('open');
  }

  function closePickerModal() {
    pickerModal.classList.remove('open');
  }

  function renderPickerModalContent() {
    var catItems = allClothes.filter(function (c) {
      return c.category === activePicker.category;
    });

    pickerCountBadge.textContent = catItems.length + ' Pilihan';

    if (catItems.length === 0) {
      pickerItemsContainer.innerHTML =
        '<div class="empty-state wardrobe-empty-state" style="padding: 40px 20px;">' +
          '<h3>Belum ada ' + escapeHtml(activePicker.category) + ' di lemarimu.</h3>' +
          '<p>Tambahkan pakaian kategori ' + escapeHtml(activePicker.category) + ' terlebih dahulu di My Wardrobe agar bisa dipadukan.</p>' +
          '<a href="wardrobe-form.php" class="btn btn-primary">+ Tambah Pakaian Sekarang</a>' +
        '</div>';
      return;
    }

    var filtered = catItems.filter(function (item) {
      var q = activePicker.search.toLowerCase();
      return !q ||
        item.name.toLowerCase().indexOf(q) !== -1 ||
        item.color_name.toLowerCase().indexOf(q) !== -1 ||
        (item.sub_category && item.sub_category.toLowerCase().indexOf(q) !== -1);
    });

    if (filtered.length === 0) {
      pickerItemsContainer.innerHTML =
        '<div class="empty-state wardrobe-empty-state" style="padding: 36px 20px;">' +
          '<h3>Pakaian tidak ditemukan.</h3>' +
          '<p>Coba kata kunci pencarian lainnya.</p>' +
        '</div>';
      return;
    }

    var gridHtml = '<div class="picker-grid">';
    filtered.forEach(function (item) {
      var itemId = parseInt(item.id, 10);
      var isCurrentSelected = activePicker.selectedId === itemId;
      var isAlreadyUsedElsewhere = false;

      if (activePicker.category === 'Aksesori' && !isCurrentSelected) {
        if (state.Aksesori.indexOf(itemId) !== -1) {
          isAlreadyUsedElsewhere = true;
        }
      }

      var cardClass = 'picker-item-card' + (isCurrentSelected ? ' selected' : '') + (isAlreadyUsedElsewhere ? ' disabled' : '');

      gridHtml += '<div class="' + cardClass + '">';
      gridHtml += '  <div class="picker-item-img">';
      gridHtml += '    <img src="' + escapeHtml(item.image_path) + '" alt="' + escapeHtml(item.name) + '">';
      if (isCurrentSelected) {
        gridHtml += '    <span class="picker-selected-check" aria-hidden="true">&#10003;</span>';
      }
      gridHtml += '  </div>';
      gridHtml += '  <div class="picker-item-info">';
      gridHtml += '    <div class="picker-item-title">' + escapeHtml(item.name) + '</div>';
      gridHtml += '    <div class="picker-item-meta">' + escapeHtml(item.color_name) + '</div>';
      gridHtml += '  </div>';

      if (isAlreadyUsedElsewhere) {
        gridHtml += '  <button type="button" class="btn picker-pick-btn" disabled>Sudah Dipilih</button>';
      } else if (isCurrentSelected) {
        gridHtml += '  <button type="button" class="btn picker-pick-btn active" data-pick-id="' + itemId + '">' +
          '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>' +
          'Pilihan Aktif</button>';
      } else {
        gridHtml += '  <button type="button" class="btn picker-pick-btn" data-pick-id="' + itemId + '">+ Pilih Item Ini</button>';
      }

      gridHtml += '</div>';
    });
    gridHtml += '</div>';

    pickerItemsContainer.innerHTML = gridHtml;
  }

  // Event delegation pada daftar slot
  slotListContainer.addEventListener('click', function (e) {
    var openBtn = e.target.closest('[data-open-picker]');
    if (openBtn) {
      var cat = openBtn.getAttribute('data-open-picker');
      var accIdxAttr = openBtn.getAttribute('data-acc-index');
      var accIdx = accIdxAttr !== null ? parseInt(accIdxAttr, 10) : null;
      openPickerModal(cat, accIdx);
      return;
    }

    var clearBtn = e.target.closest('[data-clear-slot]');
    if (clearBtn) {
      var clearCat = clearBtn.getAttribute('data-clear-slot');
      state[clearCat] = null;
      renderAll();
      return;
    }

    var removeAccBtn = e.target.closest('[data-remove-acc]');
    if (removeAccBtn) {
      var idx = parseInt(removeAccBtn.getAttribute('data-remove-acc'), 10);
      state.Aksesori.splice(idx, 1);
      renderAll();
    }
  });

  // Event pada modal pilih pakaian
  pickerSearchInput.addEventListener('input', function () {
    activePicker.search = pickerSearchInput.value.trim();
    renderPickerModalContent();
  });

  pickerItemsContainer.addEventListener('click', function (e) {
    var pickBtn = e.target.closest('[data-pick-id]');
    if (!pickBtn) return;

    activePicker.selectedId = parseInt(pickBtn.getAttribute('data-pick-id'), 10);
    renderPickerModalContent();
  });

  if (confirmPickerBtn) {
    confirmPickerBtn.addEventListener('click', function () {
      if (activePicker.selectedId) {
        if (activePicker.category === 'Aksesori') {
          if (activePicker.accessoryIndex !== null) {
            state.Aksesori[activePicker.accessoryIndex] = activePicker.selectedId;
          } else if (state.Aksesori.indexOf(activePicker.selectedId) === -1) {
            state.Aksesori.push(activePicker.selectedId);
          }
        } else {
          state[activePicker.category] = activePicker.selectedId;
        }
      }
      closePickerModal();
      renderAll();
    });
  }

  closePickerBtn.addEventListener('click', closePickerModal);
  cancelPickerBtn.addEventListener('click', closePickerModal);
  pickerModal.addEventListener('click', function (e) {
    if (e.target === pickerModal) closePickerModal();
  });

  // Update badge acara secara live
  if (occasionSelect && previewOccasionBadge) {
    occasionSelect.addEventListener('change', function () {
      previewOccasionBadge.textContent = 'Acara: ' + occasionSelect.value;
    });
  }

  // Tombol Reset
  if (resetBtn) {
    resetBtn.addEventListener('click', function () {
      state.Atasan = null;
      state.Bawahan = null;
      state.Sepatu = null;
      state.Aksesori = [];
      renderAll();
    });
  }

  // Validasi ringan di frontend sebelum submit
  if (creatorForm) {
    creatorForm.addEventListener('submit', function (e) {
      if (getSelectedItemCount() === 0) {
        e.preventDefault();
        alert('Pilih minimal satu pakaian dari lemari sebelum menyimpan outfit.');
      }
    });
  }

  // Render awal
  renderAll();
});
