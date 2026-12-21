/* operator-jadwal - dipindahkan dari views/Operator/hasil_jadwal.php */

const updateModal = document.getElementById('updateSertifikasiModal');
const updateForm = document.getElementById('formUpdateJadwal');

function normalizeTimeValue(rawTime) {
    if (!rawTime) return '';
    const trimmed = rawTime.trim();
    const match = trimmed.match(/^(\d{1,2}):(\d{2})(?::(\d{2}))?/);
    if (!match) return trimmed;
    const hh = match[1].padStart(2, '0');
    const mm = match[2];
    const ss = match[3] ?? '00';
    return `${hh}:${mm}:${ss}`;
}

function normalizeDateValue(rawDate) {
    if (!rawDate) return '';
    const trimmed = rawDate.trim();
    if (/^\d{4}-\d{2}-\d{2}$/.test(trimmed)) return trimmed;
    const parsed = new Date(trimmed);
    if (Number.isNaN(parsed.getTime())) return '';
    const year = parsed.getFullYear();
    const month = String(parsed.getMonth() + 1).padStart(2, '0');
    const day = String(parsed.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

function selectAssessorOption(selectEl, idUser, namaLengkap) {
    if (!selectEl) return;

    if (idUser && Array.from(selectEl.options).some((opt) => opt.value === String(idUser))) {
        selectEl.value = String(idUser);
        return;
    }

    const cleanName = (namaLengkap || '').trim().toLowerCase();
    if (cleanName) {
        const matched = Array.from(selectEl.options).find(
            (opt) => opt.textContent.trim().toLowerCase() === cleanName
        );
        if (matched) {
            selectEl.value = matched.value;
            return;
        }
    }

    selectEl.selectedIndex = 0;
}

function openUpdateModal(button) {
    if (!updateModal || !button) return;

    if (updateForm) {
        updateForm.reset();
    }

    const {
        id = '',
            idUser = '',
            namaJadwal = '',
            waktu = '',
            tanggal = '',
            tempat = '',
            namaLengkap = '',
            status = ''
    } = button.dataset;

    const idInput = document.getElementById('edit_id_jadwal');
    const namaJadwalInput = document.getElementById('edit_nama_jadwal');
    const waktuInput = document.getElementById('edit_waktu');
    const tanggalInput = document.getElementById('edit_tanggal');
    const tempatInput = document.getElementById('edit_tempat');
    const asesorSelect = document.getElementById('input_asesor_jadwal');
    const statusSelect = document.getElementById('edit_status');

    if (idInput) idInput.value = id;
    if (namaJadwalInput) namaJadwalInput.value = namaJadwal;
    if (waktuInput) waktuInput.value = normalizeTimeValue(waktu);
    if (tanggalInput) tanggalInput.value = normalizeDateValue(tanggal);
    if (tempatInput) tempatInput.value = tempat;

    selectAssessorOption(asesorSelect, idUser, namaLengkap);

    if (statusSelect) {
        Array.from(statusSelect.options).forEach((opt) => {
            if (opt.dataset.customOption === 'true') {
                opt.remove();
            }
        });

        const cleanStatus = status.trim();
        const matchedOption = Array.from(statusSelect.options).find(
            (opt) => opt.value.toLowerCase() === cleanStatus.toLowerCase()
        );

        if (matchedOption) {
            statusSelect.value = matchedOption.value;
        } else if (cleanStatus !== '') {
            const customOption = new Option(cleanStatus, cleanStatus, true, true);
            customOption.dataset.customOption = 'true';
            statusSelect.add(customOption);
        } else {
            statusSelect.selectedIndex = 0;
        }
    }

    updateModal.classList.add('is-open', 'active', 'show');
    updateModal.setAttribute('aria-hidden', 'false');
}

function closeUpdateModal() {
    if (!updateModal) return;

    updateModal.classList.remove('is-open', 'active', 'show');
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
