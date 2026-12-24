/* peserta-pendaftaran - dipindahkan dari views/Peserta/pendaftaran.php */

document
  .getElementById("documentUpload")
  .addEventListener("change", function () {
    const file = this.files[0];
    const uploadBox = document.getElementById("uploadBox");
    const icon = document.getElementById("fileUploadIcon");
    const titleText = document.getElementById("fileUploadText");
    const subText = document.getElementById("fileUploadSubtext");

    if (file) {
      // Validasi Ukuran File (Maksimal 5MB)
      const maxSizeMB = 5;
      const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);

      if (fileSizeMB > maxSizeMB) {
        Swal.fire({
          icon: "error",
          title: "Ukuran Berkas Terlalu Besar",
          text: `Ukuran file ${fileSizeMB} MB melebihi batas maksimal ${maxSizeMB} MB.`,
          confirmButtonText: "OK",
        });
        this.value = ""; // Reset input file
        return;
      }

      // Tampilan saat file Berhasil Terpilih
      uploadBox.style.borderColor = "#16a34a"; // Warna hijau success
      uploadBox.style.backgroundColor = "#f0fdf4"; // Background hijau muda

      icon.className = "fa-solid fa-circle-check";
      icon.style.color = "#16a34a";
      icon.style.transform = "scale(1.1)";

      titleText.innerHTML = `<span style="color:#16a34a;">✓ File Terpilih:</span> ${file.name}`;
      subText.innerHTML = `Ukuran File: <strong>${fileSizeMB} MB</strong> — Klik untuk mengganti file`;
    } else {
      // Reset ke tampilan awal jika dibatalkan
      uploadBox.style.borderColor = "#cbd5e1";
      uploadBox.style.backgroundColor = "transparent";

      icon.className = "fa-solid fa-cloud-arrow-up";
      icon.style.color = "#2563eb";
      icon.style.transform = "scale(1)";

      titleText.textContent = "Klik untuk mengunggah file";
      subText.textContent =
        "Keterangan: Scan pas photo, scan KTM/KTP jadikan 1 file (PDF, Maks. 5MB)";
    }
  });
(function () {
  var form = document.getElementById("registrationForm");
  if (!form) return;

  var select = document.getElementById("schemeSelect");
  var fileInput = document.getElementById("documentUpload");
  var btn = document.getElementById("submitBtn");
  var MAX_SIZE = 5 * 1024 * 1024; // 5 MB

  function showError(title, text) {
    Swal.fire({
      icon: "error",
      title: title,
      text: text,
      confirmButtonText: "OK",
    });
  }

  function resetFile() {
    fileInput.value = "";
    // memicu handler di peserta-pendaftaran.js agar tampilan kotak upload kembali ke awal
    fileInput.dispatchEvent(new Event("change"));
  }

  // true jika berkas valid atau belum dipilih
  function validateFile() {
    var f = fileInput.files[0];
    if (!f) return true;
    if (!/\.pdf$/i.test(f.name)) {
      showError("Format Berkas Salah", "Berkas harus berformat PDF.");
      resetFile();
      return false;
    }
    if (f.size > MAX_SIZE) {
      showError("Ukuran Berkas Terlalu Besar", "Ukuran berkas maksimal 5 MB.");
      resetFile();
      return false;
    }
    return true;
  }

  function updateButton() {
    btn.disabled = !(select.value && fileInput.files.length > 0);
  }

  select.addEventListener("change", updateButton);
  fileInput.addEventListener("change", function () {
    validateFile();
    updateButton();
  });

  form.addEventListener("submit", function (e) {
    if (!select.value) {
      e.preventDefault();
      showError(
        "Data Belum Lengkap",
        "Silakan pilih skema sertifikasi terlebih dahulu.",
      );
      return;
    }
    if (!fileInput.files.length) {
      e.preventDefault();
      showError(
        "Data Belum Lengkap",
        "Silakan unggah berkas persyaratan terlebih dahulu.",
      );
      return;
    }
    if (!validateFile()) {
      e.preventDefault();
      updateButton();
    }
  });

  updateButton(); // status awal (skema bisa sudah terpilih lewat ?id=)
})();
