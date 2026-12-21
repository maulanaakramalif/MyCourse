/* operator-sertifikat - dipindahkan dari views/Operator/hasil_sertifikat.php */

const updateModal = document.getElementById('updateSertifikatModal');
const updateForm = document.getElementById('formUpdateSertifikat');

function openUpdateModal(button) {
    if (!updateModal || !button) return;

    if (updateForm) {
        updateForm.reset();
    }

    const {
        id = '',
        nama = '',
        nim = '',
        sertifikasi = '',
        nilai = '',
        status = '',
        nomor = ''
    } = button.dataset;

    document.getElementById('edit_id_pendaftaran').value = id;
    document.getElementById('edit_nama_peserta').value = nama;
    document.getElementById('edit_nim_peserta').value = nim;
    document.getElementById('edit_nama_sertifikasi').value = sertifikasi;
    document.getElementById('edit_nilai').value = nilai;
    document.getElementById('edit_status').value = status;
    document.getElementById('edit_nomor_sertifikat').value = nomor;

    updateModal.classList.add('active');
    updateModal.setAttribute('aria-hidden', 'false');
}

function closeUpdateModal() {
    if (!updateModal) return;

    updateModal.classList.remove('active');
    updateModal.setAttribute('aria-hidden', 'true');
}

document.addEventListener('click', function(event) {
    const btn = event.target.closest('.btn-update-data');
    if (btn) {
        openUpdateModal(btn);
        return;
    }

    if (event.target === updateModal) {
        closeUpdateModal();
    }
});

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && updateModal && updateModal.getAttribute('aria-hidden') === 'false') {
        closeUpdateModal();
    }
});
