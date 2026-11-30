@extends('layouts.app')

@section('title', 'Disposisi & Presensi')
@section('subtitle', 'Tugaskan kehadiran dan pantau konfirmasi staff')

@section('content')

<style>
    .attendance-dialog {
        width: min(520px, calc(100% - 2rem));
        max-width: 900px;
        max-height: calc(100dvh - 2rem);
        padding: 0;
        border: 0;
        border-radius: 22px;
        background: #fff;
        color: #0f172a;
        overflow: auto;
        box-shadow: 0 28px 80px rgba(15, 23, 42, 0.3);
    }

    .attendance-dialog::backdrop {
        background: rgba(15, 23, 42, 0.62);
        backdrop-filter: blur(5px);
    }

    .attendance-dialog .modal-content {
        border: 0;
        border-radius: 22px;
        overflow: hidden;
    }

    .attendance-photo-dialog {
        width: min(900px, calc(100% - 2rem));
    }

    .attendance-dialog-header {
        padding: 22px 24px;
        color: #fff;
        background: linear-gradient(135deg, #15803d, #166534);
    }

    .attendance-dialog-header .modal-title {
        color: inherit;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .attendance-dialog-header .attendance-subtitle {
        margin: 4px 0 0;
        color: rgba(255, 255, 255, 0.82);
        font-size: 0.85rem;
    }

    .attendance-dialog-header .btn-close {
        filter: brightness(0) invert(1);
    }

    .attendance-dialog-body {
        padding: 22px 24px;
    }

    .attendance-source-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 16px;
    }

    .attendance-source-button {
        min-height: 76px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #fff;
        color: #334155;
        font-weight: 600;
        transition: border-color 0.2s, background 0.2s, transform 0.2s;
    }

    .attendance-source-button:hover,
    .attendance-source-button.active {
        border-color: #16a34a;
        background: #f0fdf4;
        color: #166534;
    }

    .attendance-source-button:hover {
        transform: translateY(-1px);
    }

    .attendance-source-button i {
        display: block;
        margin-bottom: 6px;
        font-size: 1.15rem;
    }

    .attendance-camera-stage {
        position: relative;
        display: grid;
        min-height: 230px;
        place-items: center;
        overflow: hidden;
        border-radius: 16px;
        background: #0f172a;
    }

    .attendance-camera-stage video,
    .attendance-camera-stage img {
        display: block;
        width: 100%;
        max-height: 360px;
        object-fit: contain;
    }

    .attendance-camera-placeholder {
        padding: 28px;
        color: #cbd5e1;
        text-align: center;
    }

    .attendance-camera-placeholder i {
        display: block;
        margin-bottom: 10px;
        color: #86efac;
        font-size: 2rem;
    }

    .attendance-camera-actions {
        display: flex;
        justify-content: center;
        gap: 10px;
        padding-top: 14px;
    }

    .attendance-upload-input {
        display: none;
    }

    .attendance-upload-hint {
        margin: 12px 0 0;
        color: #64748b;
        font-size: 0.8rem;
        text-align: center;
    }

    .minutes-upload-panel {
        padding: 16px;
        border: 1px dashed #c9d9ce;
        border-radius: 14px;
        background: #f7faf8;
    }

    .attendance-dialog-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 16px 24px;
        border-top: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    /* NARASI botanical workspace styling */
    .content-card:has(#dispositionTable) {
        border: 1px solid #e5eae3 !important; border-radius: 22px !important;
        background: #fffdf8; box-shadow: 0 12px 34px rgba(39,66,48,.055) !important; overflow:hidden;
    }
    .content-card:has(#dispositionTable) > .card-body { padding: clamp(1rem, 2.8vw, 2rem); }
    .disposition-heading { display:flex; align-items:flex-start; gap:14px; }
    .disposition-heading-icon { width:50px; height:50px; flex:0 0 50px; display:grid; place-items:center; border-radius:16px; background:#e8efe6; color:#315b45; font-size:1.15rem; }
    .disposition-heading h3 { color:#244b38; font-weight:800; letter-spacing:-.035em; margin-bottom:.35rem; }
    .disposition-heading p { color:#788579 !important; font-size:.9rem; line-height:1.6; max-width:620px; }
    #btnCreateDisposition { border:0; border-radius:999px; padding:.72rem 1.1rem; background:#315b45; box-shadow:0 6px 14px rgba(49,91,69,.15); }
    #btnCreateDisposition:hover { background:#244b38; transform:translateY(-1px); }
    #staffReadOnlyLabel { border-radius:999px; padding:.55rem .85rem; background:#f1f4ed; color:#667565; border:1px solid #e3e9df; }
    #dispositionForm { border:1px solid #e3eae0 !important; border-radius:18px !important; background:linear-gradient(145deg,#fbfcf8,#f5f8f2); padding:1.35rem !important; }
    #dispositionForm h4 { color:#294b38; font-size:1.05rem; font-weight:800; }
    #dispositionForm .form-label { color:#526756; font-size:.82rem; font-weight:700; }
    #dispositionForm .form-control, #dispositionForm .form-select { min-height:44px; border:1px solid #dfe7dc; border-radius:11px; background-color:#fff; color:#405247; }
    #dispositionForm textarea.form-control { min-height:104px; }
    #dispositionForm .form-control:focus, #dispositionForm .form-select:focus { border-color:#8ca88e; box-shadow:0 0 0 .2rem rgba(120,148,122,.14); }
    #saveDispositionButton { border:0; border-radius:999px; padding:.65rem 1rem; background:#315b45; }
    #cancelDispositionButton { border-radius:999px; padding:.65rem 1rem; }
    #dispositionTable { min-width:900px; }
    #dispositionTable thead th { padding:15px 14px; background:#f3f6ef; color:#526756; border-bottom:1px solid #e4eae1; font-size:.72rem; font-weight:800; letter-spacing:.055em; text-transform:uppercase; white-space:nowrap; }
    #dispositionTable tbody td { padding:15px 14px; color:#536257; border-bottom:1px solid #eff2ed; vertical-align:middle; font-size:.85rem; line-height:1.55; }
    #dispositionTable tbody tr:last-child td { border-bottom:0; }
    #dispositionTable tbody tr:hover { background:#fbfcf8; }
    #dispositionTable tbody td strong { color:#294b38; font-weight:750; }
    #dispositionTable .badge { display:inline-flex; align-items:center; border-radius:999px; padding:.45rem .72rem; font-size:.72rem; font-weight:750; }
    #dispositionTable .btn { border-radius:999px; font-size:.76rem; font-weight:650; padding:.48rem .75rem; }
    .content-card:has(#dispositionTable) .table-responsive { border:1px solid #e8ede6; border-radius:16px; background:#fff; }
    .attendance-dialog { border:1px solid #e3eae0; }
    .attendance-dialog-header { background:linear-gradient(135deg,#315b45,#52765a); }
    .minutes-upload-panel { border-color:#d5e1d3; background:#f7f9f4; }
    .attendance-source-button { border-color:#e0e8de; border-radius:15px; }
    .attendance-source-button:hover, .attendance-source-button.active { border-color:#8ca88e; background:#eef4eb; color:#315b45; }
    @media(max-width:767px){ .disposition-heading{gap:10px;} .disposition-heading-icon{width:44px;height:44px;flex-basis:44px;} }

    @media (max-width: 480px) {
        .attendance-dialog-body {
            padding: 18px;
        }

        .attendance-dialog-header {
            padding: 18px;
        }

        .attendance-dialog-footer {
            padding: 14px 18px;
        }

        .attendance-camera-stage {
            min-height: 190px;
        }
    }
</style>

<div class="card content-card">

    <div class="card-body">

        <div class="page-header-row">

            <div>
                <div class="disposition-heading">
                    <span class="disposition-heading-icon"><i class="fa-solid fa-clipboard-check"></i></span>
                    <div>
                        <h3>Disposisi & Presensi</h3>
                        <p class="mb-0">Kelola penugasan, pantau konfirmasi kehadiran, dan temukan bukti kegiatan dalam satu tempat.</p>
                    </div>
                </div>
            </div>

            <button id="btnCreateDisposition" class="btn btn-success d-none" type="button">
                <i class="fa-solid fa-plus me-2"></i>
                Buat Disposisi
            </button>

            <span id="staffReadOnlyLabel" class="read-only-badge d-none">
                <i class="fa-solid fa-lock"></i>
                Hanya Lihat
            </span>

        </div>

        <form id="dispositionForm" class="border rounded-3 p-3 mb-4 d-none">
            <h4 class="mb-3">Buat Penugasan Presensi</h4>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="archiveId">Arsip / Kegiatan</label>
                    <select id="archiveId" class="form-select" required>
                        <option value="">Pilih arsip</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="recipientId">Kepada (Staff)</label>
                    <select id="recipientId" class="form-select" required>
                        <option value="">Pilih staff</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="dispositionDate">Tanggal kegiatan</label>
                    <input id="dispositionDate" type="date" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label" for="dispositionDescription">Instruksi / keterangan</label>
                    <textarea id="dispositionDescription" class="form-control" rows="3" maxlength="2000" required></textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <button id="saveDispositionButton" type="submit" class="btn btn-success">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Simpan
                </button>
                <button id="cancelDispositionButton" type="button" class="btn btn-outline-secondary">Batal</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Arsip / Kegiatan</th>
                        <th>Instruksi</th>
                        <th>Dari</th>
                        <th>Kepada</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi / Bukti</th>
                    </tr>
                </thead>
                <tbody id="dispositionTable">
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Memuat disposisi...</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>

<dialog class="attendance-dialog" id="attendanceModal" aria-labelledby="attendanceModalTitle">
    <div class="modal-content">
        <form id="attendanceForm" enctype="multipart/form-data">
            <div class="attendance-dialog-header d-flex align-items-start justify-content-between">
                <div>
                    <h5 class="modal-title" id="attendanceModalTitle">Konfirmasi Kehadiran</h5>
                    <p class="attendance-subtitle">Unggah foto bukti kehadiran dan notulensi kegiatan.</p>
                </div>
                <button type="button" class="btn-close" data-close-dialog aria-label="Tutup"></button>
            </div>
            <div class="attendance-dialog-body">
                <div class="attendance-source-options">
                    <button type="button" id="openCameraButton" class="attendance-source-button">
                        <i class="fa-solid fa-camera"></i>
                        Gunakan Kamera
                    </button>
                    <button type="button" id="choosePhotoButton" class="attendance-source-button">
                        <i class="fa-solid fa-image"></i>
                        Upload Foto
                    </button>
                </div>

                <input id="attendancePhoto" class="attendance-upload-input" type="file" accept="image/jpeg,image/png,image/webp" capture="environment">

                <div class="attendance-camera-stage">
                    <div id="cameraPlaceholder" class="attendance-camera-placeholder">
                        <i class="fa-regular fa-image"></i>
                        <span>Pilih kamera atau upload foto sebagai bukti kehadiran.</span>
                    </div>
                    <video id="attendanceVideo" class="d-none" autoplay playsinline muted></video>
                    <img id="attendancePreview" class="d-none" alt="Pratinjau foto bukti kehadiran">
                </div>

                <div class="attendance-camera-actions">
                    <button type="button" id="capturePhotoButton" class="btn btn-success d-none">
                        <i class="fa-solid fa-circle-dot me-2"></i>Ambil Foto
                    </button>
                    <button type="button" id="retakePhotoButton" class="btn btn-outline-secondary d-none">
                        <i class="fa-solid fa-rotate-left me-2"></i>Ambil Ulang
                    </button>
                </div>

                <div id="attendanceError" class="alert alert-danger mt-3 mb-0 d-none" role="alert"></div>
                <p class="attendance-upload-hint">Format JPG, PNG, atau WEBP · Maksimal 5 MB</p>

                <div class="minutes-upload-panel mt-4">
                    <label class="form-label" for="attendanceMinutes"><i class="fa-solid fa-file-lines me-2"></i>File Notulensi <span class="text-danger">*</span></label>
                    <input id="attendanceMinutes" class="form-control" type="file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required>
                    <small class="text-muted d-block mt-2">Format PDF, DOC, atau DOCX · Maksimal 10 MB</small>
                    <div id="minutesFileName" class="small text-success mt-2 d-none"></div>
                </div>
            </div>
            <div class="attendance-dialog-footer">
                <button type="button" class="btn btn-outline-secondary" data-close-dialog>Batal</button>
                <button id="confirmAttendanceButton" type="submit" class="btn btn-success" disabled>
                    <i class="fa-solid fa-check me-2"></i>Kirim Bukti & Konfirmasi
                </button>
            </div>
        </form>
    </div>
</dialog>

<dialog class="attendance-dialog attendance-photo-dialog" id="photoModal" aria-labelledby="photoModalTitle">
    <div class="modal-content">
        <div class="attendance-dialog-header d-flex align-items-center justify-content-between">
            <h5 class="modal-title" id="photoModalTitle">Bukti Kehadiran</h5>
            <button type="button" class="btn-close" data-close-dialog aria-label="Tutup"></button>
        </div>
        <div class="attendance-dialog-body text-center">
            <img id="attendancePhotoPreview" class="img-fluid rounded-3" alt="Foto bukti kehadiran">
        </div>
        <div class="attendance-dialog-footer">
            <button type="button" class="btn btn-outline-secondary" data-close-dialog>Tutup</button>
        </div>
    </div>
</dialog>

@endsection

<script>
document.addEventListener('DOMContentLoaded', () => {
    let initialized = false;
    let activeAttendanceId = null;
    let photoObjectUrl = null;
    let selectedPhoto = null;
    let selectedMinutes = null;
    let selectedPhotoUrl = null;
    let cameraStream = null;
    const token = () => localStorage.getItem('token');
    const authHeaders = () => ({
        'Authorization': 'Bearer ' + token(),
        'Accept': 'application/json'
    });

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function formatDate(value, includeTime = false) {
        if (!value) return '-';

        const dateOnly = String(value).match(/^(\d{4})-(\d{2})-(\d{2})/);
        const date = dateOnly
            ? new Date(Number(dateOnly[1]), Number(dateOnly[2]) - 1, Number(dateOnly[3]))
            : new Date(value);

        if (Number.isNaN(date.getTime())) return '-';

        return new Intl.DateTimeFormat('id-ID', includeTime
            ? {day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'}
            : {day: 'numeric', month: 'long', year: 'numeric'}
        ).format(date);
    }

    async function apiRequest(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                ...authHeaders(),
                ...(options.headers || {})
            }
        });
        const result = await response.json().catch(() => ({}));

        if (!response.ok) {
            const validationMessage = result.errors
                ? Object.values(result.errors).flat().join(' ')
                : '';
            throw new Error(validationMessage || result.message || 'Permintaan gagal diproses.');
        }

        return result;
    }

    function setFormVisible(visible) {
        document.getElementById('dispositionForm').classList.toggle('d-none', !visible);
    }

    function showAttendanceError(message) {
        const error = document.getElementById('attendanceError');
        error.textContent = message;
        error.classList.remove('d-none');
    }

    function clearAttendanceError() {
        const error = document.getElementById('attendanceError');
        error.textContent = '';
        error.classList.add('d-none');
    }

    function stopCamera() {
        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
        }
        const video = document.getElementById('attendanceVideo');
        video.srcObject = null;
        video.classList.add('d-none');
    }

    function clearPhotoPreview() {
        if (selectedPhotoUrl) {
            URL.revokeObjectURL(selectedPhotoUrl);
            selectedPhotoUrl = null;
        }
        document.getElementById('attendancePreview').removeAttribute('src');
        document.getElementById('attendancePreview').classList.add('d-none');
    }

    function showSelectedPhoto(file) {
        selectedPhoto = file;
        stopCamera();
        clearPhotoPreview();

        selectedPhotoUrl = URL.createObjectURL(file);
        const preview = document.getElementById('attendancePreview');
        preview.src = selectedPhotoUrl;
        preview.classList.remove('d-none');
        document.getElementById('cameraPlaceholder').classList.add('d-none');
        document.getElementById('capturePhotoButton').classList.add('d-none');
        document.getElementById('retakePhotoButton').classList.remove('d-none');
        document.getElementById('confirmAttendanceButton').disabled = !selectedMinutes;
        document.getElementById('openCameraButton').classList.remove('active');
        document.getElementById('choosePhotoButton').classList.add('active');
        clearAttendanceError();
    }

    function resetAttendanceCapture() {
        stopCamera();
        clearPhotoPreview();
        selectedPhoto = null;
        document.getElementById('attendancePhoto').value = '';
        selectedMinutes = null;
        document.getElementById('attendanceMinutes').value = '';
        document.getElementById('minutesFileName').classList.add('d-none');
        document.getElementById('minutesFileName').textContent = '';
        document.getElementById('cameraPlaceholder').classList.remove('d-none');
        document.getElementById('capturePhotoButton').classList.add('d-none');
        document.getElementById('retakePhotoButton').classList.add('d-none');
        document.getElementById('confirmAttendanceButton').disabled = true;
        document.getElementById('openCameraButton').classList.remove('active');
        document.getElementById('choosePhotoButton').classList.remove('active');
        clearAttendanceError();
    }

    async function startAttendanceCamera() {
        if (!navigator.mediaDevices?.getUserMedia) {
            showAttendanceError('Kamera memerlukan HTTPS atau localhost. Silakan upload foto dari perangkat.');
            return;
        }

        try {
            stopCamera();
            clearPhotoPreview();
            clearAttendanceError();
            selectedPhoto = null;
            document.getElementById('attendancePhoto').value = '';
            document.getElementById('confirmAttendanceButton').disabled = true;
            document.getElementById('choosePhotoButton').classList.remove('active');
            document.getElementById('openCameraButton').classList.add('active');
            document.getElementById('retakePhotoButton').classList.add('d-none');

            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {facingMode: {ideal: 'environment'}},
                audio: false
            });
            const video = document.getElementById('attendanceVideo');
            video.srcObject = cameraStream;
            video.classList.remove('d-none');
            document.getElementById('cameraPlaceholder').classList.add('d-none');
            document.getElementById('capturePhotoButton').classList.remove('d-none');
            await video.play();
        } catch (error) {
            stopCamera();
            document.getElementById('openCameraButton').classList.remove('active');
            document.getElementById('cameraPlaceholder').classList.remove('d-none');
            showAttendanceError(error.name === 'NotAllowedError'
                ? 'Izin kamera ditolak. Izinkan akses kamera di browser atau upload foto.'
                : 'Kamera tidak dapat dibuka. Periksa kamera dan izin browser Anda, atau upload foto.');
        }
    }

    async function loadOptions() {
        const result = await apiRequest('/api/dispositions/options');
        const archives = document.getElementById('archiveId');
        const recipients = document.getElementById('recipientId');

        result.data.archives.forEach(archive => {
            archives.insertAdjacentHTML('beforeend', `<option value="${archive.id}">${escapeHtml(archive.archive_number)} - ${escapeHtml(archive.title)}</option>`);
        });
        result.data.recipients.forEach(user => {
            recipients.insertAdjacentHTML('beforeend', `<option value="${user.id}">${escapeHtml(user.name)} (${escapeHtml(user.email)})</option>`);
        });

        if (!result.data.archives.length || !result.data.recipients.length) {
            NarasiSwal.fire({
                icon: 'info',
                title: 'Data belum tersedia',
                text: !result.data.archives.length
                    ? 'Tambahkan arsip terlebih dahulu sebelum membuat disposisi.'
                    : 'Belum ada staff yang dapat dipilih sebagai penerima.'
            });
        }
    }

    async function loadDispositions() {
        const result = await apiRequest('/api/dispositions');
        renderDispositions(result.data.data || []);
    }

    function renderDispositions(dispositions) {
        const table = document.getElementById('dispositionTable');
        const currentUserId = Number(getAuthUser()?.id);

        if (!dispositions.length) {
            table.innerHTML = '<tr><td colspan="7"><div class="empty-state"><i class="fa-solid fa-clipboard-check d-block"></i>Belum ada disposisi presensi</div></td></tr>';
            return;
        }

        table.innerHTML = dispositions.map(item => {
            const status = String(item.status || '').toLowerCase();
            const recipientId = item.recipient_user_id ?? item.recipient?.id;
            const statusClass = status === 'hadir' ? 'bg-success' : (status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary');
            const statusText = status === 'hadir' ? 'Hadir' : (status === 'pending' ? 'Menunggu' : escapeHtml(item.status || '-'));
            const canConfirm = Number(recipientId) === currentUserId && status === 'pending';
            const evidenceActions = status === 'hadir'
                ? `<div class="d-flex flex-wrap gap-2">${item.attendance_photo_path ? `<button type="button" class="btn btn-sm btn-outline-success" data-photo-id="${item.id}"><i class="fa-solid fa-image me-1"></i>Foto</button>` : ''}${item.minutes_path ? `<button type="button" class="btn btn-sm btn-outline-primary" data-minutes-id="${item.id}"><i class="fa-solid fa-file-lines me-1"></i>Notulensi</button>` : ''}</div>`
                : (canConfirm
                    ? `<button type="button" class="btn btn-sm btn-success" data-attendance-id="${item.id}"><i class="fa-solid fa-camera me-1"></i>Konfirmasi & Upload</button>`
                    : '<span class="text-muted">-</span>');
            const deleteAction = isAdmin()
                ? `<button type="button" class="btn btn-sm btn-outline-danger" data-delete-disposition-id="${item.id}" title="Hapus disposisi"><i class="fa-solid fa-trash-can me-1"></i>Hapus</button>`
                : '';
            const action = `<div class="d-flex flex-wrap align-items-center gap-2">${evidenceActions}${deleteAction}</div>`;

            return `<tr>
                <td><strong>${escapeHtml(item.archive?.archive_number || '-')}</strong><br><span>${escapeHtml(item.archive?.title || 'Arsip tidak tersedia')}</span></td>
                <td>${escapeHtml(item.description)}</td>
                <td>${escapeHtml(item.user?.name || '-')}</td>
                <td>${escapeHtml(item.recipient?.name || 'Belum ditentukan')}</td>
                <td>${escapeHtml(formatDate(item.disposition_date))}</td>
                <td><span class="badge ${statusClass}">${statusText}</span>${item.attended_at ? `<br><small class="text-muted">${escapeHtml(formatDate(item.attended_at, true))}</small>` : ''}</td>
                <td>${action}</td>
            </tr>`;
        }).join('');
    }


    async function deleteDisposition(id, button) {
        if (!isAdmin()) return;

        const confirmation = await NarasiSwal.fire({
            title: 'Hapus disposisi?',
            text: 'Data disposisi beserta foto presensi dan file notulensi terkait akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626'
        });

        if (!confirmation.isConfirmed) return;

        button.disabled = true;
        try {
            const result = await apiRequest(`/api/dispositions/${id}`, {method: 'DELETE'});
            await loadDispositions();
            NarasiSwal.fire({icon: 'success', title: 'Berhasil', text: result.message || 'Disposisi berhasil dihapus.'});
        } catch (error) {
            button.disabled = false;
            NarasiSwal.fire({icon: 'error', title: 'Gagal menghapus disposisi', text: error.message});
        }
    }

    async function initPage() {
        if (initialized) return;
        initialized = true;

        const createAllowed = canCreateDisposition();
        document.getElementById('btnCreateDisposition').classList.toggle('d-none', !createAllowed);
        document.getElementById('staffReadOnlyLabel').classList.toggle('d-none', createAllowed);

        try {
            if (createAllowed) {
                await loadOptions();
            }
            await loadDispositions();
        } catch (error) {
            NarasiSwal.fire({icon: 'error', title: 'Gagal memuat disposisi', text: error.message});
        }
    }

    document.addEventListener('narasi:auth-ready', initPage, {once: true});
    if (getAuthUser()?.roles?.length) {
        initPage();
    }

    document.getElementById('btnCreateDisposition').addEventListener('click', () => setFormVisible(true));
    document.getElementById('cancelDispositionButton').addEventListener('click', () => {
        document.getElementById('dispositionForm').reset();
        setFormVisible(false);
    });

    document.getElementById('dispositionForm').addEventListener('submit', async event => {
        event.preventDefault();
        const button = document.getElementById('saveDispositionButton');
        button.disabled = true;

        try {
            const result = await apiRequest('/api/dispositions', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    archive_id: document.getElementById('archiveId').value,
                    recipient_user_id: document.getElementById('recipientId').value,
                    disposition_date: document.getElementById('dispositionDate').value,
                    description: document.getElementById('dispositionDescription').value
                })
            });
            document.getElementById('dispositionForm').reset();
            setFormVisible(false);
            await loadDispositions();
            NarasiSwal.fire({icon: 'success', title: 'Berhasil', text: result.message});
        } catch (error) {
            NarasiSwal.fire({icon: 'error', title: 'Disposisi gagal dibuat', text: error.message});
        } finally {
            button.disabled = false;
        }
    });

    document.getElementById('dispositionTable').addEventListener('click', event => {
        const deleteButton = event.target.closest('[data-delete-disposition-id]');
        if (deleteButton) {
            deleteDisposition(deleteButton.dataset.deleteDispositionId, deleteButton);
            return;
        }

        const attendanceButton = event.target.closest('[data-attendance-id]');
        if (attendanceButton) {
            activeAttendanceId = attendanceButton.dataset.attendanceId;
            document.getElementById('attendanceForm').reset();
            resetAttendanceCapture();
            document.getElementById('attendanceModal').showModal();
            return;
        }

        const photoButton = event.target.closest('[data-photo-id]');
        if (photoButton) {
            showAttendancePhoto(photoButton.dataset.photoId);
            return;
        }
        const minutesButton = event.target.closest('[data-minutes-id]');
        if (minutesButton) {
            downloadMinutes(minutesButton.dataset.minutesId);
        }
    });

    document.getElementById('attendanceForm').addEventListener('submit', async event => {
        event.preventDefault();
        if (!activeAttendanceId) return;
        if (!selectedPhoto) {
            showAttendanceError('Ambil foto dengan kamera atau upload foto terlebih dahulu.');
            return;
        }
        if (!selectedMinutes) {
            showAttendanceError('Upload file notulensi terlebih dahulu.');
            return;
        }

        const button = document.getElementById('confirmAttendanceButton');
        button.disabled = true;
        const formData = new FormData();
        formData.append('photo', selectedPhoto, selectedPhoto.name || 'bukti-kehadiran.jpg');
        formData.append('minutes', selectedMinutes, selectedMinutes.name);

        try {
            const result = await apiRequest(`/api/dispositions/${activeAttendanceId}/attendance`, {
                method: 'POST',
                body: formData
            });
            document.getElementById('attendanceModal').close();
            activeAttendanceId = null;
            await loadDispositions();
            NarasiSwal.fire({icon: 'success', title: 'Kehadiran dikonfirmasi', text: result.message});
        } catch (error) {
            showAttendanceError(error.message);
        } finally {
            button.disabled = !selectedPhoto || !selectedMinutes;
        }
    });

    document.getElementById('openCameraButton').addEventListener('click', startAttendanceCamera);
    document.getElementById('choosePhotoButton').addEventListener('click', () => {
        document.getElementById('attendancePhoto').click();
    });

    document.getElementById('attendancePhoto').addEventListener('change', event => {
        const file = event.target.files?.[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            event.target.value = '';
            showAttendanceError('Format foto tidak valid. Pilih gambar JPG, PNG, atau WEBP.');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            event.target.value = '';
            showAttendanceError('Ukuran foto maksimal 5 MB. Silakan pilih foto yang lebih kecil.');
            return;
        }

        showSelectedPhoto(file);
    });

    document.getElementById('attendanceMinutes').addEventListener('change', event => {
        const file = event.target.files?.[0];
        if (!file) {
            selectedMinutes = null;
            document.getElementById('minutesFileName').classList.add('d-none');
            document.getElementById('confirmAttendanceButton').disabled = true;
            return;
        }
        const allowed = /\.(pdf|doc|docx)$/i.test(file.name);
        if (!allowed) {
            event.target.value = '';
            selectedMinutes = null;
            document.getElementById('confirmAttendanceButton').disabled = true;
            showAttendanceError('Format notulensi harus PDF, DOC, atau DOCX.');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            event.target.value = '';
            selectedMinutes = null;
            document.getElementById('confirmAttendanceButton').disabled = true;
            showAttendanceError('Ukuran file notulensi maksimal 10 MB.');
            return;
        }
        selectedMinutes = file;
        const label = document.getElementById('minutesFileName');
        label.textContent = `File dipilih: ${file.name}`;
        label.classList.remove('d-none');
        document.getElementById('confirmAttendanceButton').disabled = !selectedPhoto;
        clearAttendanceError();
    });

    document.getElementById('capturePhotoButton').addEventListener('click', () => {
        const video = document.getElementById('attendanceVideo');
        if (!video.videoWidth || !video.videoHeight) {
            showAttendanceError('Kamera belum siap. Tunggu sampai pratinjau kamera tampil, lalu ambil foto.');
            return;
        }

        const canvas = document.createElement('canvas');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const context = canvas.getContext('2d');
        if (!context) {
            showAttendanceError('Fitur kamera tidak tersedia di browser ini. Silakan upload foto.');
            return;
        }
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        canvas.toBlob(blob => {
            if (!blob) {
                showAttendanceError('Gagal mengambil foto. Silakan coba lagi atau upload foto dari perangkat.');
                return;
            }

            if (blob.size > 5 * 1024 * 1024) {
                showAttendanceError('Ukuran foto hasil kamera melebihi 5 MB. Silakan ambil ulang atau upload foto yang lebih kecil.');
                return;
            }

            showSelectedPhoto(new File([blob], `bukti-kehadiran-${Date.now()}.jpg`, {type: 'image/jpeg'}));
        }, 'image/jpeg', 0.82);
    });

    document.getElementById('retakePhotoButton').addEventListener('click', resetAttendanceCapture);

    async function downloadMinutes(id) {
        try {
            const response = await fetch(`/api/dispositions/${id}/minutes`, {headers: authHeaders()});
            if (!response.ok) {
                const result = await response.json().catch(() => ({}));
                throw new Error(result.message || 'File notulensi tidak dapat diunduh.');
            }
            const blob = await response.blob();
            const disposition = response.headers.get('Content-Disposition') || '';
            const match = disposition.match(/filename\*=UTF-8''([^;]+)|filename="?([^";]+)"?/i);
            const filename = match ? decodeURIComponent(match[1] || match[2]) : `notulensi-disposisi-${id}`;
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename;
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        } catch (error) {
            NarasiSwal.fire({icon: 'error', title: 'Gagal mengunduh notulensi', text: error.message});
        }
    }

    async function showAttendancePhoto(id) {
        try {
            const response = await fetch(`/api/dispositions/${id}/attendance-photo`, {headers: authHeaders()});
            if (!response.ok) {
                const result = await response.json().catch(() => ({}));
                throw new Error(result.message || 'Foto bukti tidak dapat dimuat.');
            }

            if (photoObjectUrl) URL.revokeObjectURL(photoObjectUrl);
            photoObjectUrl = URL.createObjectURL(await response.blob());
            document.getElementById('attendancePhotoPreview').src = photoObjectUrl;
            document.getElementById('photoModal').showModal();
        } catch (error) {
            NarasiSwal.fire({icon: 'error', title: 'Gagal membuka foto', text: error.message});
        }
    }

    document.querySelectorAll('[data-close-dialog]').forEach(button => {
        button.addEventListener('click', () => button.closest('dialog').close());
    });

    document.querySelectorAll('.attendance-dialog').forEach(dialog => {
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
    });

    document.getElementById('photoModal').addEventListener('close', () => {
        if (photoObjectUrl) {
            URL.revokeObjectURL(photoObjectUrl);
            photoObjectUrl = null;
        }
        document.getElementById('attendancePhotoPreview').removeAttribute('src');
    });

    document.getElementById('attendanceModal').addEventListener('close', () => {
        resetAttendanceCapture();
        activeAttendanceId = null;
    });
});
</script>
