/* operator-sertifikasi - dipindahkan dari views/Operator/hasil_sertifikasi.php */

const updateModal = document.getElementById('updateSertifikasiModal');
const editId = document.getElementById('edit_id_sertifikasi');
const editNama = document.getElementById('edit_nama_sertifikasi');
const editDeskripsi = document.getElementById('edit_deskripsi');
const editPersyaratan = document.getElementById('edit_persyaratan');
const editJadwal = document.getElementById('edit_id_jadwal');
const editKuota = document.getElementById('edit_kuota');

function openUpdateModal() {
    updateModal.classList.add('active');
    updateModal.setAttribute('aria-hidden', 'false');
}

function closeUpdateModal() {
    updateModal.classList.remove('active');
    updateModal.setAttribute('aria-hidden', 'true');
}

document.querySelectorAll('.btn-update-data').forEach((button) => {
    button.addEventListener('click', () => {
        editId.value = button.dataset.id || '';
        editNama.value = button.dataset.nama || '';
        editDeskripsi.value = button.dataset.deskripsi || '';
        editPersyaratan.value = button.dataset.persyaratan || '';
        editJadwal.value = button.dataset.idJadwal || '';
        editKuota.value = button.dataset.kuota || '';

        openUpdateModal();
    });
});

updateModal.addEventListener('click', (event) => {
    if (event.target === updateModal) {
        closeUpdateModal();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && updateModal.classList.contains('active')) {
        closeUpdateModal();
    }
});
