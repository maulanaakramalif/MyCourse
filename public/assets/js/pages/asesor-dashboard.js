/* asesor-dashboard - dipindahkan dari views/Asesor/dashboard_asesor.php */

const labelNamaPeserta = document.getElementById('nama_peserta');
const labelSertifikasi = document.getElementById('nama_sertifikasi');
const modalIdPendaftaran = document.getElementById('modal_id_pendaftaran');

const inputNilai = document.getElementById('nilai');
const inputStatus = document.getElementById('status');
const inputStatusTampil = document.getElementById('status_tampil');

const prefixNama = labelNamaPeserta.textContent;
const prefixSertifikasi = labelSertifikasi.textContent;

function updateStatusOtomatis() {
    const nilai = inputNilai.value.trim();

    if (nilai === '') {
        inputStatus.value = '';
        return;
    }

    inputStatus.value = nilai >= 70 ? 'lulus' : 'tidak_lulus';
    inputStatusTampil.value = nilai >= 70 ? 'Lulus' : 'Tidak lulus';
}

inputNilai.addEventListener('input', updateStatusOtomatis);
inputNilai.addEventListener('change', updateStatusOtomatis);

document.querySelectorAll('.btn-input-nilai').forEach((button) => {
    button.addEventListener('click', () => {
        modalIdPendaftaran.value = button.dataset.idPendaftaran || '';
        labelNamaPeserta.textContent = prefixNama + (button.dataset.namaPeserta || '');
        labelSertifikasi.textContent = prefixSertifikasi + (button.dataset.namaSertifikasi || '');
    });
})



// function showPage(pageId) {
//     document.querySelectorAll('.page').forEach(page => {
//         page.classList.remove('active');
//     });

//     const selectedPage = document.getElementById(pageId);
//     if (selectedPage) {
//         selectedPage.classList.add('active');
//     }
// }

function openScoreForm() {
    document.getElementById('scorePanel').classList.add('active');

}

function closeScoreForm() {
    document.getElementById('scorePanel').classList.remove('active');
}
