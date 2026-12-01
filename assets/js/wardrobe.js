/**
 * OutfitMaker - Interaksi Halaman My Wardrobe & Tambah/Edit Pakaian
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Preview Upload Foto Pakaian
  var photoInput = document.getElementById('photoInput');
  var photoPreview = document.getElementById('photoPreview');
  var photoPlaceholder = document.getElementById('photoPlaceholder');
  var choosePhotoBtn = document.getElementById('choosePhotoBtn');
  var removePhotoBtn = document.getElementById('removePhotoBtn');
  var hasExistingPhoto = document.getElementById('hasExistingPhoto');

  if (choosePhotoBtn && photoInput) {
    choosePhotoBtn.addEventListener('click', function () {
      photoInput.click();
    });

    photoInput.addEventListener('change', function () {
      var file = photoInput.files[0];
      if (!file) return;

      var allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
      if (allowedTypes.indexOf(file.type) === -1) {
        alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
        photoInput.value = '';
        return;
      }

      if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto maksimal 2 MB.');
        photoInput.value = '';
        return;
      }

      var reader = new FileReader();
      reader.onload = function (e) {
        photoPreview.src = e.target.result;
        photoPreview.style.display = 'block';
        if (photoPlaceholder) photoPlaceholder.style.display = 'none';
      };
      reader.readAsDataURL(file);
    });
  }

  if (removePhotoBtn && photoInput) {
    removePhotoBtn.addEventListener('click', function () {
      photoInput.value = '';
      if (hasExistingPhoto && hasExistingPhoto.value === '1') {
        // Pada mode edit, kembalikan ke foto asli yang tersimpan atau kosongkan preview
        var originalSrc = photoPreview.getAttribute('data-original-src');
        if (originalSrc) {
          photoPreview.src = originalSrc;
          photoPreview.style.display = 'block';
          return;
        }
      }
      photoPreview.src = '';
      photoPreview.style.display = 'none';
      if (photoPlaceholder) photoPlaceholder.style.display = 'block';
    });
  }

  // 2. Sinkronisasi Kategori Utama ke sub_category hidden
  var categoryRadios = document.querySelectorAll('input[name="category"]');
  var subCategoryHidden = document.getElementById('sub_category_hidden');
  var defaultSubCategoryMap = {
    'Atasan': 'Kemeja Casual / Formal',
    'Bawahan': 'Celana Panjang / Trouser',
    'Sepatu': 'Sneakers',
    'Aksesori': 'Tas'
  };

  if (categoryRadios.length > 0 && subCategoryHidden) {
    categoryRadios.forEach(function (radio) {
      radio.addEventListener('change', function () {
        subCategoryHidden.value = defaultSubCategoryMap[radio.value] || radio.value;
      });
    });
  }

  // 3. Pemilih Warna Dominan Manual (Color Picker & HEX)
  var colorPickerInput = document.getElementById('colorPickerInput');
  var colorHexInput = document.getElementById('color_hex');
  var manualColorDot = document.getElementById('manualColorDot');

  function syncManualColor(hexVal) {
    if (!hexVal) return;
    var normalized = hexVal.trim().toUpperCase();
    if (normalized.charAt(0) !== '#') {
      normalized = '#' + normalized;
    }
    if (/^#[0-9A-F]{6}$/.test(normalized)) {
      if (colorHexInput && colorHexInput.value.toUpperCase() !== normalized) {
        colorHexInput.value = normalized;
      }
      if (colorPickerInput && colorPickerInput.value.toUpperCase() !== normalized) {
        colorPickerInput.value = normalized;
      }
      if (manualColorDot) {
        manualColorDot.style.backgroundColor = normalized;
      }
    }
  }

  if (colorPickerInput) {
    colorPickerInput.addEventListener('input', function () {
      syncManualColor(colorPickerInput.value);
    });
  }

  if (colorHexInput) {
    colorHexInput.addEventListener('input', function () {
      syncManualColor(colorHexInput.value);
    });
  }

  // 4. Modal Konfirmasi Hapus Pakaian (My Wardrobe)
  var deleteModal = document.getElementById('deleteClothesModal');
  var deleteNameEl = document.getElementById('deleteClothesName');
  var deleteWarningEl = document.getElementById('deleteClothesWarning');
  var deleteIdInput = document.getElementById('deleteClothesId');
  var cancelDeleteBtn = document.getElementById('cancelDeleteClothes');

  document.querySelectorAll('.btn-delete-clothes').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      var name = btn.getAttribute('data-name');
      var outfitCount = parseInt(btn.getAttribute('data-outfit-count') || '0', 10);

      deleteIdInput.value = id;
      deleteNameEl.textContent = name;

      if (outfitCount > 0) {
        deleteWarningEl.textContent = 'Pakaian ini sedang digunakan dalam ' + outfitCount + ' outfit. Jika dihapus, komponen tersebut juga akan terhapus dari outfit terkait.';
      } else {
        deleteWarningEl.textContent = 'Pakaian ini mungkin digunakan dalam outfit lain. Jika dihapus, pakaian beserta relasinya pada outfit terkait juga akan ikut terhapus.';
      }

      deleteModal.classList.add('open');
    });
  });

  if (cancelDeleteBtn && deleteModal) {
    cancelDeleteBtn.addEventListener('click', function () {
      deleteModal.classList.remove('open');
    });

    deleteModal.addEventListener('click', function (e) {
      if (e.target === deleteModal) {
        deleteModal.classList.remove('open');
      }
    });
  }
});
