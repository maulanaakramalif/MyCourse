/* peserta-pendaftaran - dipindahkan dari views/Peserta/pendaftaran.php */

document.getElementById('documentUpload').addEventListener('change', function() {
    const file = this.files[0];
    const uploadBox = document.getElementById('uploadBox');
    const icon = document.getElementById('fileUploadIcon');
    const titleText = document.getElementById('fileUploadText');
    const subText = document.getElementById('fileUploadSubtext');

    if (file) {
        // Validasi Ukuran File (Maksimal 5MB)
        const maxSizeMB = 5;
        const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);

        if (fileSizeMB > maxSizeMB) {
            alert(`Ukuran file terlalu besar (${fileSizeMB} MB)! Maksimal ${maxSizeMB} MB.`);
            this.value = ''; // Reset input file
            return;
        }

        // Tampilan saat file Berhasil Terpilih
        uploadBox.style.borderColor = '#16a34a'; // Warna hijau success
        uploadBox.style.backgroundColor = '#f0fdf4'; // Background hijau muda

        icon.className = 'fa-solid fa-circle-check';
        icon.style.color = '#16a34a';
        icon.style.transform = 'scale(1.1)';

        titleText.innerHTML = `<span style="color:#16a34a;">✓ File Terpilih:</span> ${file.name}`;
        subText.innerHTML = `Ukuran File: <strong>${fileSizeMB} MB</strong> — Klik untuk mengganti file`;
    } else {
        // Reset ke tampilan awal jika dibatalkan
        uploadBox.style.borderColor = '#cbd5e1';
        uploadBox.style.backgroundColor = 'transparent';

        icon.className = 'fa-solid fa-cloud-arrow-up';
        icon.style.color = '#2563eb';
        icon.style.transform = 'scale(1)';

        titleText.textContent = 'Klik untuk mengunggah file';
        subText.textContent = 'Keterangan: Scan pas photo, scan KTM/KTP jadikan 1 file (PDF/ZIP, Maks. 5MB)';
    }
});
