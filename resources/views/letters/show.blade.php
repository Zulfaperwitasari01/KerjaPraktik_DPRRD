@extends('layouts.app')

@section('title', 'Detail & Pengesahan Surat Dinas')
@section('subtitle', 'Pemeriksaan naskah dinas, verifikasi lembar paraf, dan pengesahan (ACC) berjenjang')

@section('content')

<style>
.letter-view-container {
    background: #525659;
    padding: 30px 20px;
    border-radius: var(--radius-md);
    display: flex;
    justify-content: center;
    box-shadow: inset 0 2px 10px rgba(0,0,0,0.3);
}

.letter-sheet-card {
    background: #ffffff;
    max-width: 820px;
    width: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    border-radius: 2px;
}

.approval-tracker-card {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 20px;
    margin-bottom: 24px;
}

.timeline-step-item {
    display: flex;
    gap: 16px;
    position: relative;
    padding-bottom: 24px;
}

.timeline-step-item:last-child {
    padding-bottom: 0;
}

.timeline-step-item::before {
    content: '';
    position: absolute;
    left: 17px;
    top: 36px;
    bottom: 0;
    width: 2px;
    background: #e2e8f0;
}

.timeline-step-item:last-child::before {
    display: none;
}

.step-node {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    font-weight: 700;
    flex-shrink: 0;
    z-index: 2;
}

.step-node.approved { background: #16a34a; color: white; }
.step-node.pending { background: #f59e0b; color: white; }
.step-node.waiting { background: #e2e8f0; color: #64748b; }
.step-node.rejected { background: #dc2626; color: white; }

.step-content {
    flex-grow: 1;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 16px;
}

.step-content.active-step {
    background: #fff;
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
}

.step-title {
    font-weight: 700;
    font-size: 0.92rem;
    color: #1e293b;
    margin: 0;
}

.step-desc {
    font-size: 0.82rem;
    color: #64748b;
    margin: 3px 0 0;
}

.step-note-box {
    margin-top: 8px;
    padding: 6px 10px;
    background: #fff;
    border-left: 3px solid #16a34a;
    border-radius: 4px;
    font-size: 0.78rem;
    color: #334155;
    font-style: italic;
}

.step-note-box.rejected {
    border-left-color: #dc2626;
    background: #fef2f2;
    color: #991b1b;
}

.status-alert-banner {
    border-radius: var(--radius-md);
    padding: 16px 20px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.status-alert-banner.menunggu_acc {
    background: #fef3c7;
    border: 1px solid #fde68a;
    color: #92400e;
}

.status-alert-banner.disetujui {
    background: #dcfce7;
    border: 1px solid #bbf7d0;
    color: #166534;
}

.status-alert-banner.ditolak {
    background: #fee2e2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.status-alert-banner.diarsipkan {
    background: #ede9fe;
    border: 1px solid #ddd6fe;
    color: #5b21b6;
}

/* Letter Paper Styling */
.letter-paper {
    background: #ffffff;
    color: #000000;
    font-family: 'Times New Roman', Times, serif;
    font-size: 11pt;
    line-height: 1.5;
    padding: 30px 40px;
    box-sizing: border-box;
}

.kop-container {
    margin-bottom: 18px;
}

.custom-kop {
    text-align: center;
    border-bottom: 2px solid #000;
    padding-bottom: 10px;
}

.kop-custom-img {
    max-width: 100%;
    max-height: 140px;
    object-fit: contain;
}

.official-kop {
    display: flex;
    align-items: center;
    gap: 18px;
    text-align: center;
}

.kop-logo {
    width: 85px;
    flex: 0 0 85px;
    text-align: center;
}

.logo-img {
    width: 78px;
    height: auto;
    object-fit: contain;
}

.kop-text {
    flex-grow: 1;
}

.kop-gov {
    font-size: 12pt;
    font-weight: 700;
    margin: 0;
    letter-spacing: 0.05em;
    color: #000;
}

.kop-title {
    font-size: 14pt;
    font-weight: 800;
    margin: 2px 0 3px;
    letter-spacing: 0.02em;
    color: #000;
}

.kop-javanese {
    font-family: 'Noto Sans Javanese', 'Times New Roman', serif;
    font-size: 11pt;
    font-weight: 600;
    margin: 1px 0 3px;
    color: #000;
}

.kop-address {
    font-size: 9pt;
    margin: 0;
    line-height: 1.3;
    color: #000;
}

.kop-contact {
    font-size: 8.5pt;
    margin: 1px 0 0;
    line-height: 1.3;
    color: #000;
}

.kop-hotline {
    font-size: 8pt;
    margin: 1px 0 0;
    line-height: 1.3;
    color: #333;
}

.kop-line {
    border-top: 3px solid #000;
    border-bottom: 1px solid #000;
    height: 4px;
    margin-top: 8px;
    margin-bottom: 20px;
}

.letter-meta-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 16px;
}

.letter-attributes {
    flex-grow: 1;
}

.table-attr {
    border-collapse: collapse;
}

.table-attr td {
    padding: 2px 0;
    vertical-align: top;
}

.attr-lbl { width: 85px; }
.attr-sep { width: 16px; text-align: center; }
.attr-val { }

.letter-date-box {
    text-align: right;
    min-width: 200px;
}

.letter-place-date {
    margin: 0;
}

.letter-recipient-box {
    margin: 16px 0 20px;
    line-height: 1.4;
}

.recipient-to {
    margin: 0;
}

.recipient-name {
    font-weight: 700;
    margin: 2px 0;
}

.recipient-loc {
    margin: 2px 0 0;
}

.letter-body {
    margin-bottom: 24px;
    text-align: justify;
}

.body-opening, .body-closing {
    margin: 12px 0;
    text-align: justify;
    line-height: 1.6;
}

.body-main {
    margin: 12px 0;
    text-align: justify;
    line-height: 1.6;
}

.letter-inner-table {
    width: 100%;
    margin: 8px 0;
    border-collapse: collapse;
}

.letter-inner-table td {
    padding: 3px 0;
    vertical-align: top;
    font-family: inherit;
    font-size: inherit;
    line-height: 1.5;
}

.letter-signature-row {
    display: flex;
    justify-content: space-between;
    margin-top: 30px;
}

.signature-col-space {
    flex: 1;
}

.signature-col {
    width: 280px;
    text-align: center;
}

.sig-title {
    margin: 0 0 10px;
    font-weight: 600;
    line-height: 1.3;
}

.sig-space {
    min-height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.sig-stamp-badge {
    border: 2px dashed #15803d;
    background: #f0fdf4;
    color: #166534;
    padding: 6px 12px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-family: sans-serif;
    transform: rotate(-3deg);
}

.stamp-icon { font-size: 1.5rem; color: #16a34a; }
.stamp-info { text-align: left; line-height: 1.2; }
.stamp-approved { display: block; font-weight: 800; font-size: 0.75rem; letter-spacing: 0.05em; }
.stamp-agency { display: block; font-size: 0.65rem; font-weight: 600; color: #1e3a2b; }
.stamp-hash { display: block; font-size: 0.6rem; color: #52796f; font-family: monospace; }

.sig-pending-note {
    font-size: 0.8rem;
    color: #888;
    font-style: italic;
}

.sig-name {
    margin: 10px 0 2px;
}

.sig-nip {
    margin: 0;
    font-size: 9.5pt;
}

.letter-tembusan-box {
    margin-top: 25px;
    font-size: 9.5pt;
    line-height: 1.4;
}

.tembusan-header {
    margin: 0 0 4px;
    text-decoration: underline;
}

.tembusan-list {
    margin: 0;
}

.letter-paraf-matrix {
    margin-top: 40px;
    border-top: 1px dashed #cbd5e1;
    padding-top: 20px;
    font-family: system-ui, -apple-system, sans-serif;
    font-size: 9pt;
}

.paraf-matrix-header {
    background: #f1f5f9;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-bottom: none;
    font-weight: 700;
    color: #334155;
    font-size: 8.5pt;
    letter-spacing: 0.04em;
}

.table-paraf {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
}

.table-paraf th {
    background: #e2e8f0;
    color: #1e293b;
    border: 1px solid #cbd5e1;
    padding: 6px 8px;
    font-size: 8pt;
    text-align: center;
    font-weight: 700;
}

.table-paraf td {
    border: 1px solid #cbd5e1;
    padding: 6px 8px;
    vertical-align: middle;
}

.badge-paraf-approved {
    background: #dcfce7;
    color: #15803d;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 700;
    font-size: 0.75rem;
    display: inline-block;
}

.badge-paraf-rejected {
    background: #fee2e2;
    color: #b91c1c;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 700;
    font-size: 0.75rem;
    display: inline-block;
}

.badge-paraf-pending {
    background: #fef3c7;
    color: #b45309;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: 600;
    font-size: 0.75rem;
    display: inline-block;
}

.paraf-code {
    font-family: monospace;
    font-size: 0.7rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    padding: 2px 6px;
    border-radius: 4px;
    color: #0f172a;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <a href="/letters" class="btn btn-sm btn-outline-secondary mb-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Surat
        </a>
        <h3 class="fw-bold mb-0" id="letterNumberDisplay">Memuat Surat...</h3>
    </div>
    <div class="d-flex gap-2" id="topActionButtons">
        <a id="btnPrintLetter" href="/letters/{{ $id }}/print" target="_blank" class="btn btn-outline-secondary">
            <i class="fa-solid fa-print me-1"></i> Cetak Dokumen Resmi
        </a>
    </div>
</div>

<!-- STATUS BANNER -->
<div id="statusBanner" class="status-alert-banner d-none">
    <div class="d-flex align-items-center gap-3">
        <i id="statusBannerIcon" class="fa-solid fa-clock-rotate-left fa-2x"></i>
        <div>
            <h5 class="fw-bold mb-1" id="statusBannerTitle">Menunggu Verifikasi & ACC</h5>
            <p class="mb-0 small" id="statusBannerDesc">Surat sedang dalam proses verifikasi berjenjang oleh pejabat terkait.</p>
        </div>
    </div>
    <div id="statusBannerAction"></div>
</div>

<div class="row g-4">
    <!-- KOLOM KIRI: NASKAH DINAS -->
    <div class="col-lg-8">
        <div class="letter-view-container">
            <div class="letter-sheet-card" id="letterPaperPreview">
                <div class="p-5 text-center text-muted">
                    <i class="fa-solid fa-spinner fa-spin fa-2x mb-3"></i>
                    <p>Memuat naskah surat resmi...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- KOLOM KANAN: HIERARKI ACC & AKSI -->
    <div class="col-lg-4">
        
        <!-- CARD AKSI CEPAT ACC (JIKA USER BERWENANG) -->
        <div class="card content-card mb-4 d-none" id="actionAccCard">
            <div class="card-header bg-white border-bottom">
                <h5 class="fw-bold mb-0 text-success">
                    <i class="fa-solid fa-user-check me-2"></i> Tindakan ACC Pejabat
                </h5>
            </div>
            <div class="card-body">
                <p class="small text-secondary mb-3">
                    Anda memiliki hak akses untuk memeriksa dan memberikan persetujuan (ACC / Paraf) atau meminta revisi pada tahapan ini.
                </p>
                <div class="d-grid gap-2">
                    <button class="btn btn-success py-2" onclick="showApproveModal()">
                        <i class="fa-solid fa-check-circle me-1"></i> Berikan ACC / Paraf Resmi
                    </button>
                    <button class="btn btn-outline-danger" onclick="showRejectModal()">
                        <i class="fa-solid fa-circle-xmark me-1"></i> Minta Revisi / Tolak
                    </button>
                </div>
            </div>
        </div>

        <!-- CARD SATUKLIK KE ARSIP (JIKA SUDAH DISETUJUI) -->
        <div class="card content-card mb-4 d-none" id="actionArchiveCard">
            <div class="card-body text-center p-4">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3" style="width:52px;height:52px;">
                    <i class="fa-solid fa-box-archive fa-lg"></i>
                </div>
                <h5 class="fw-bold mb-1">Surat Siap Diarsipkan</h5>
                <p class="small text-secondary mb-3">
                    Surat telah disetujui oleh seluruh pejabat berwenang. Daftarkan surat ini ke sistem Arsip Digital NARASI sebagai Surat Keluar Aktif.
                </p>
                <button class="btn btn-success w-100" onclick="archiveCurrentLetter()">
                    <i class="fa-solid fa-folder-plus me-1"></i> Daftarkan ke Arsip Digital
                </button>
            </div>
        </div>

        <!-- HIERARKI APPROVAL TIMELINE -->
        <div class="approval-tracker-card">
            <h5 class="fw-bold mb-3 d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-network-wired me-2 text-success"></i> Alur ACC Divisi</span>
                <span class="badge bg-light text-secondary border small" id="divisionTag">Divisi</span>
            </h5>
            <div id="timelineContainer">
                <!-- Timeline items loaded by JS -->
            </div>
        </div>

        <!-- INFORMASI DOKUMEN -->
        <div class="card content-card">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0">Informasi Dokumen</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-secondary">Dibuat Oleh</span>
                    <span class="fw-bold" id="infoCreator">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-secondary">Waktu Pembuatan</span>
                    <span class="fw-bold" id="infoCreatedAt">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-secondary">Kop Surat</span>
                    <span class="fw-bold" id="infoKopType">-</span>
                </div>
                <div class="d-flex justify-content-between py-2 small" id="infoArchiveRow">
                    <span class="text-secondary">Status Arsip</span>
                    <span class="fw-bold text-success" id="infoArchiveStatus">Belum Diarsipkan</span>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
const letterId = {{ $id }};
let currentLetter = null;

document.addEventListener('DOMContentLoaded', () => {
    loadLetterDetail();
});

async function loadLetterDetail() {
    const token = localStorage.getItem('token');
    try {
        const response = await fetch(`/api/letters/${letterId}`, {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        });

        if(!response.ok) throw new Error('Surat tidak ditemukan');

        const result = await response.json();
        currentLetter = result.data;
        const permissions = result.permissions || {};

        document.getElementById('letterNumberDisplay').innerText = currentLetter.letter_number;
        document.getElementById('divisionTag').innerText = currentLetter.division;

        // Render Status Banner
        renderStatusBanner(currentLetter);

        // Render Action Cards
        if(permissions.can_approve) {
            document.getElementById('actionAccCard').classList.remove('d-none');
        } else {
            document.getElementById('actionAccCard').classList.add('d-none');
        }

        if(permissions.can_archive) {
            document.getElementById('actionArchiveCard').classList.remove('d-none');
        } else {
            document.getElementById('actionArchiveCard').classList.add('d-none');
        }

        // Render Document Info
        document.getElementById('infoCreator').innerText = currentLetter.user ? currentLetter.user.name : '-';
        document.getElementById('infoCreatedAt').innerText = new Date(currentLetter.created_at).toLocaleString('id-ID');
        
        let kopLabel = 'Setwan (Default)';
        if(currentLetter.kop_type === 'dprd_dewan') kopLabel = 'Dewan (DPRD Jogja)';
        if(currentLetter.kop_type === 'custom') kopLabel = 'Kustom (Gambar Upload)';
        document.getElementById('infoKopType').innerText = kopLabel;

        if(currentLetter.archive_id) {
            document.getElementById('infoArchiveStatus').innerHTML = `
                <a href="/archives" class="badge bg-purple text-white text-decoration-none">
                    <i class="fa-solid fa-box-archive me-1"></i> Terarsip (Lihat)
                </a>
            `;
        } else {
            document.getElementById('infoArchiveStatus').innerText = 'Belum Diarsipkan';
        }

        // Render Timeline
        renderTimeline(currentLetter.approvals || [], currentLetter.current_step, currentLetter.status);

        // Render Letter Sheet Preview
        renderLetterPaper(currentLetter);

    } catch(err) {
        console.error(err);
        document.getElementById('letterPaperPreview').innerHTML = `
            <div class="p-5 text-center text-danger">
                <i class="fa-solid fa-triangle-exclamation fa-2x mb-3"></i>
                <p>Gagal memuat surat: ${err.message}</p>
            </div>
        `;
    }
}

function renderStatusBanner(letter) {
    const banner = document.getElementById('statusBanner');
    const icon = document.getElementById('statusBannerIcon');
    const title = document.getElementById('statusBannerTitle');
    const desc = document.getElementById('statusBannerDesc');
    const action = document.getElementById('statusBannerAction');

    banner.className = `status-alert-banner ${letter.status}`;
    banner.classList.remove('d-none');
    action.innerHTML = '';

    if(letter.status === 'menunggu_acc') {
        icon.className = 'fa-solid fa-clock-rotate-left fa-2x text-warning';
        title.innerText = 'Menunggu Persetujuan (ACC)';
        const cur = letter.approvals ? letter.approvals.find(a => a.step_order === letter.current_step) : null;
        desc.innerText = cur ? `Saat ini menunggu ACC Tahap ${cur.step_order} oleh ${cur.approver_title}.` : 'Menunggu verifikasi berjenjang.';
    } else if(letter.status === 'disetujui') {
        icon.className = 'fa-solid fa-circle-check fa-2x text-success';
        title.innerText = 'Surat Resmi Telah Disetujui (Selesai)';
        desc.innerText = `Naskah dinas telah disetujui penuh pada ${letter.approved_at ? new Date(letter.approved_at).toLocaleString('id-ID') : 'hari ini'}. Siap diterbitkan atau diarsipkan.`;
    } else if(letter.status === 'ditolak') {
        icon.className = 'fa-solid fa-circle-xmark fa-2x text-danger';
        title.innerText = 'Surat Memerlukan Perbaikan (Ditolak)';
        desc.innerText = letter.rejection_notes || 'Surat dikembalikan untuk dilakukan revisi sebelum diajukan kembali.';
    } else if(letter.status === 'diarsipkan') {
        icon.className = 'fa-solid fa-box-archive fa-2x text-purple';
        title.innerText = 'Surat Telah Masuk Sistem Arsip Digital NARASI';
        desc.innerText = 'Dokumen telah didaftarkan sebagai Surat Keluar Aktif dan dapat didisposisikan kepada pihak terkait.';
        action.innerHTML = `
            <a href="/archives" class="btn btn-sm btn-dark">
                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i> Buka Modul Arsip
            </a>
        `;
    } else {
        icon.className = 'fa-solid fa-file-pen fa-2x text-secondary';
        title.innerText = 'Konsep Surat (Draft)';
        desc.innerText = 'Surat masih berstatus draft dan belum diajukan ke alur ACC.';
    }
}

function renderTimeline(approvals, currentStep, letterStatus) {
    const container = document.getElementById('timelineContainer');
    if(!approvals || approvals.length === 0) {
        container.innerHTML = '<p class="text-secondary small">Tidak ada alur approval.</p>';
        return;
    }

    let html = '';
    approvals.forEach(step => {
        let nodeClass = 'waiting';
        let nodeIcon = step.step_order;
        let isCurrent = (step.step_order === currentStep && letterStatus === 'menunggu_acc');

        if(step.status === 'approved') {
            nodeClass = 'approved';
            nodeIcon = '<i class="fa-solid fa-check"></i>';
        } else if(step.status === 'rejected') {
            nodeClass = 'rejected';
            nodeIcon = '<i class="fa-solid fa-xmark"></i>';
        } else if(isCurrent) {
            nodeClass = 'pending';
            nodeIcon = '<i class="fa-solid fa-ellipsis"></i>';
        }

        const actionDateFormatted = step.action_date ? new Date(step.action_date).toLocaleString('id-ID', {
            day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'
        }) : '';

        html += `
            <div class="timeline-step-item">
                <div class="step-node ${nodeClass}">${nodeIcon}</div>
                <div class="step-content ${isCurrent ? 'active-step' : ''}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="step-title">${escapeHtml(step.approver_title)}</p>
                            <p class="step-desc">
                                <i class="fa-solid fa-user me-1 text-secondary"></i>
                                ${escapeHtml(step.approver_name)}
                            </p>
                        </div>
                        <div>
                            ${step.status === 'approved' ? '<span class="badge bg-success small">Disetujui</span>' : ''}
                            ${step.status === 'rejected' ? '<span class="badge bg-danger small">Ditolak</span>' : ''}
                            ${step.status === 'pending' ? (isCurrent ? '<span class="badge bg-warning text-dark small">Menunggu ACC</span>' : '<span class="badge bg-light text-secondary border small">Antrean</span>') : ''}
                        </div>
                    </div>

                    ${step.notes ? `
                        <div class="step-note-box ${step.status === 'rejected' ? 'rejected' : ''}">
                            <i class="fa-solid fa-comment-dots me-1"></i> "${escapeHtml(step.notes)}"
                        </div>
                    ` : ''}

                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top" style="font-size: 0.72rem; color: #888;">
                        <span>${actionDateFormatted ? `<i class="fa-solid fa-calendar-check me-1"></i> ${actionDateFormatted}` : 'Menunggu giliran'}</span>
                        ${step.digital_signature ? `<span class="badge bg-light text-secondary border font-monospace">${step.digital_signature}</span>` : ''}
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function renderLetterPaper(letter) {
    const paper = document.getElementById('letterPaperPreview');

    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const d = new Date(letter.letter_date);
    const formattedDate = `Yogyakarta, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;

    const isCustomKop = (letter.kop_type === 'custom' && letter.kop_image_path);
    const isDewan = (letter.kop_type === 'dprd_dewan');

    let kopHtml = '';
    if(isCustomKop) {
        kopHtml = `
            <div class="custom-kop">
                <img src="/${letter.kop_image_path}" alt="Kop Surat" class="kop-custom-img">
            </div>
        `;
    } else {
        kopHtml = `
            <div class="official-kop">
                <div class="kop-logo">
                    <img src="/images/logo_dprd.png" alt="Logo Kota Yogyakarta" class="logo-img">
                </div>
                <div class="kop-text">
                    <h4 class="kop-gov">PEMERINTAH KOTA YOGYAKARTA</h4>
                    <h2 class="kop-title">
                        ${isDewan ? 'DEWAN PERWAKILAN RAKYAT DAERAH' : 'SEKRETARIAT DEWAN PERWAKILAN RAKYAT DAERAH'}
                    </h2>
                    ${isDewan ? '' : `
                    <div class="kop-javanese">
                        ꦱꦼꦏꦿꦺꦠꦫꦶꦪꦠ꧀ ꦢꦥꦫꦢ
                    </div>`}
                    <p class="kop-address">
                        Jl. IPDA Tut Harsono No.43, Muja Muju, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55165
                    </p>
                    <p class="kop-contact">
                        Telp. (0274) 540650 Fax. (0274)540651 &nbsp;|&nbsp; EMAIL: dprd@jogjakota.go.id
                    </p>
                    <p class="kop-hotline">
                        HOTLINE SMS : 08122780001 &nbsp;|&nbsp; HOTLINE EMAIL : upik@jogjakota.go.id &nbsp;|&nbsp; WEBSITE : www.setwan.jogjakota.go.id
                    </p>
                </div>
            </div>
            <div class="kop-line"></div>
        `;
    }

    let approvalsRows = '';
    if(letter.approvals) {
        letter.approvals.forEach(app => {
            const statusBadge = app.status === 'approved' 
                ? '<span class="badge-paraf-approved"><i class="fa-solid fa-check-circle me-1"></i> Disetujui</span>'
                : (app.status === 'rejected' ? '<span class="badge-paraf-rejected"><i class="fa-solid fa-circle-xmark me-1"></i> Ditolak</span>' : '<span class="badge-paraf-pending"><i class="fa-solid fa-clock me-1"></i> Menunggu</span>');

            const actDate = app.action_date ? new Date(app.action_date).toLocaleDateString('id-ID', {
                day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit'
            }) : '-';

            approvalsRows += `
                <tr>
                    <td class="text-center">${app.step_order}</td>
                    <td>
                        <strong>${escapeHtml(app.approver_title)}</strong>
                        <div class="text-muted small">Tahap ${app.step_order} (${capitalize(app.role_type)})</div>
                    </td>
                    <td>
                        <div>${escapeHtml(app.approver_name)}</div>
                        ${app.approver_nip && app.approver_nip !== '-' ? `<div class="text-muted small">NIP. ${escapeHtml(app.approver_nip)}</div>` : ''}
                    </td>
                    <td class="text-center">
                        ${statusBadge}
                        ${app.notes ? `<div class="small mt-1 text-start" style="font-size:0.75rem; color:#555;"><em>"${escapeHtml(app.notes)}"</em></div>` : ''}
                    </td>
                    <td class="text-center text-muted small">${actDate}</td>
                    <td class="text-center">
                        ${app.status === 'approved' ? `<span class="paraf-code">${app.digital_signature || 'ACC-VALID'}</span>` : '<span class="text-muted">-</span>'}
                    </td>
                </tr>
            `;
        });
    }

    paper.innerHTML = `
        <div class="letter-paper">
            <div class="kop-container">
                ${kopHtml}
            </div>

            <div class="letter-meta-row">
                <div class="letter-attributes">
                    <table class="table-attr">
                        <tr>
                            <td class="attr-lbl">Nomor</td>
                            <td class="attr-sep">:</td>
                            <td class="attr-val"><strong>${escapeHtml(letter.letter_number)}</strong></td>
                        </tr>
                        <tr>
                            <td class="attr-lbl">Sifat</td>
                            <td class="attr-sep">:</td>
                            <td class="attr-val">${escapeHtml(letter.urgency || 'Biasa')}</td>
                        </tr>
                        <tr>
                            <td class="attr-lbl">Lampiran</td>
                            <td class="attr-sep">:</td>
                            <td class="attr-val">${escapeHtml(letter.attachment || '-')}</td>
                        </tr>
                        <tr>
                            <td class="attr-lbl">Hal</td>
                            <td class="attr-sep">:</td>
                            <td class="attr-val"><strong>${escapeHtml(letter.title)}</strong></td>
                        </tr>
                    </table>
                </div>
                <div class="letter-date-box">
                    <p class="letter-place-date">${formattedDate}</p>
                </div>
            </div>

            <div class="letter-recipient-box">
                <p class="recipient-to">Kepada Yth.</p>
                <div class="recipient-name">${escapeHtml(letter.recipient).replace(/\n/g, '<br>')}</div>
                <p class="recipient-loc">${escapeHtml(letter.recipient_address || 'di Tempat')}</p>
            </div>

            <div class="letter-body">
                ${letter.opening ? `<p class="body-opening">${escapeHtml(letter.opening)}</p>` : ''}
                <div class="body-main">${formatLetterBody(letter.formatted_content || letter.content)}</div>
                ${letter.closing ? `<p class="body-closing">${escapeHtml(letter.closing)}</p>` : ''}
            </div>

            <div class="letter-signature-row">
                <div class="signature-col-space"></div>
                <div class="signature-col">
                    <p class="sig-title">${escapeHtml(letter.signatory_title)}</p>
                    <div class="sig-space">
                        ${letter.status === 'disetujui' || letter.status === 'diarsipkan' ? `
                            <div class="sig-stamp-badge">
                                <div class="stamp-icon"><i class="fa-solid fa-stamp"></i></div>
                                <div class="stamp-info">
                                    <span class="stamp-approved">TERVALIDASI RESMI</span>
                                    <span class="stamp-agency">DPRD KOTA YOGYAKARTA</span>
                                    <span class="stamp-hash">VALID-${letter.id}</span>
                                </div>
                            </div>
                        ` : `
                            <div class="sig-pending-note">(Menunggu Pengesahan Akhir)</div>
                        `}
                    </div>
                    <p class="sig-name"><strong><u>${escapeHtml(letter.signatory_name)}</u></strong></p>
                    ${letter.signatory_nip ? `<p class="sig-nip">NIP. ${escapeHtml(letter.signatory_nip)}</p>` : ''}
                </div>
            </div>

            ${letter.tembusan ? `
                <div class="letter-tembusan-box">
                    <p class="tembusan-header">Tembusan disampaikan kepada Yth. :</p>
                    <div class="tembusan-list">${escapeHtml(letter.tembusan).replace(/\n/g, '<br>')}</div>
                </div>
            ` : ''}

            <div class="letter-paraf-matrix">
                <div class="paraf-matrix-header">
                    <span>LEMBAR PARAF KOORDINASI (ACC BERJENJANG) — ${escapeHtml(letter.division.toUpperCase())}</span>
                </div>
                <table class="table-paraf">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th>Jabatan Pejabat</th>
                            <th>Nama Pejabat / Pegawai</th>
                            <th style="width: 140px;">Status ACC</th>
                            <th style="width: 130px;">Tanggal & Jam</th>
                            <th style="width: 140px;">Paraf Digital</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${approvalsRows}
                    </tbody>
                </table>
            </div>
        </div>
    `;
}

function showApproveModal() {
    const cur = currentLetter.approvals ? currentLetter.approvals.find(a => a.step_order === currentLetter.current_step) : null;
    const title = cur ? cur.approver_title : 'Pejabat Verifikator';

    NarasiSwal.fire({
        title: 'Berikan ACC / Paraf Resmi',
        html: `
            <p class="small text-secondary mb-3">
                Anda mengesahkan naskah dinas ini pada <strong>Tahap ${currentLetter.current_step}: ${title}</strong>.
            </p>
            <div class="text-start">
                <label class="form-label">Catatan ACC / Paraf (Opsional)</label>
                <textarea id="swalApproveNote" class="form-control" rows="3" placeholder="Contoh: Telah diperiksa, format sesuai tata naskah dinas. ACC."></textarea>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-check me-1"></i> Sahkan & ACC',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#16a34a',
        preConfirm: () => {
            return document.getElementById('swalApproveNote').value;
        }
    }).then(async (result) => {
        if(result.isConfirmed) {
            submitApproval(result.value);
        }
    });
}

async function submitApproval(notes) {
    const token = localStorage.getItem('token');
    try {
        NarasiSwal.fire({
            title: 'Memproses ACC...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const response = await fetch(`/api/letters/${letterId}/approve`, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ notes: notes || 'Telah diperiksa dan disetujui (ACC).' })
        });

        const data = await response.json();

        if(response.ok && data.success) {
            NarasiSwal.fire({
                icon: 'success',
                title: 'ACC Berhasil Disimpan',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
            loadLetterDetail();
        } else {
            NarasiSwal.fire({
                icon: 'error',
                title: 'Gagal ACC',
                text: data.message || 'Terjadi kesalahan sistem.'
            });
        }
    } catch(err) {
        NarasiSwal.fire({
            icon: 'error',
            title: 'Error',
            text: err.message
        });
    }
}

function showRejectModal() {
    const cur = currentLetter.approvals ? currentLetter.approvals.find(a => a.step_order === currentLetter.current_step) : null;
    const title = cur ? cur.approver_title : 'Pejabat Verifikator';

    NarasiSwal.fire({
        title: 'Minta Revisi / Tolak Surat',
        html: `
            <p class="small text-secondary mb-3">
                Kembalikan surat ke pembuat pada <strong>Tahap ${currentLetter.current_step}: ${title}</strong> dengan catatan perbaikan.
            </p>
            <div class="text-start">
                <label class="form-label text-danger">Alasan Penolakan / Catatan Revisi <span class="text-danger">*</span></label>
                <textarea id="swalRejectNote" class="form-control" rows="3" placeholder="Tuliskan bagian mana yang perlu diperbaiki..."></textarea>
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: '<i class="fa-solid fa-rotate-left me-1"></i> Kirim Catatan Revisi',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
        preConfirm: () => {
            const val = document.getElementById('swalRejectNote').value.trim();
            if(!val) {
                Swal.showValidationMessage('Catatan revisi wajib diisi!');
                return false;
            }
            return val;
        }
    }).then(async (result) => {
        if(result.isConfirmed) {
            submitRejection(result.value);
        }
    });
}

async function submitRejection(notes) {
    const token = localStorage.getItem('token');
    try {
        NarasiSwal.fire({
            title: 'Memproses Penolakan...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const response = await fetch(`/api/letters/${letterId}/reject`, {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ notes: notes })
        });

        const data = await response.json();

        if(response.ok && data.success) {
            NarasiSwal.fire({
                icon: 'info',
                title: 'Surat Dikembalikan',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
            loadLetterDetail();
        } else {
            NarasiSwal.fire({
                icon: 'error',
                title: 'Gagal',
                text: data.message
            });
        }
    } catch(err) {
        NarasiSwal.fire({
            icon: 'error',
            title: 'Error',
            text: err.message
        });
    }
}

async function archiveCurrentLetter() {
    NarasiSwal.fire({
        title: 'Daftarkan ke Arsip Digital?',
        text: 'Naskah dinas resmi ini akan disimpan ke dalam database Arsip NARASI sebagai Surat Keluar Aktif.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Arsipkan Sekarang',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#16a34a'
    }).then(async (result) => {
        if(result.isConfirmed) {
            const token = localStorage.getItem('token');
            try {
                NarasiSwal.fire({
                    title: 'Mengarsipkan Surat...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                const response = await fetch(`/api/letters/${letterId}/archive`, {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if(response.ok && data.success) {
                    NarasiSwal.fire({
                        icon: 'success',
                        title: 'Berhasil Diarsipkan!',
                        text: data.message,
                        timer: 2500,
                        showConfirmButton: false
                    });
                    loadLetterDetail();
                } else {
                    NarasiSwal.fire({
                        icon: 'error',
                        title: 'Gagal Mengarsipkan',
                        text: data.message
                    });
                }
            } catch(err) {
                NarasiSwal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: err.message
                });
            }
        }
    });
}

function formatLetterBody(content) {
    if(!content) return '';
    // Jika sudah berupa tag HTML (misal dari data lama atau hasil formatted_content), biarkan utuh
    if(/<[a-z][\s\S]*>/i.test(content)) {
        return content;
    }
    const blocks = content.trim().split(/(?:\r\n|\n|\r){2,}/);
    return blocks.map(block => {
        const lines = block.trim().split(/(?:\r\n|\n|\r)/);
        let isKv = lines.length > 0;
        let kvRows = [];
        for(const line of lines) {
            const trimmed = line.trim();
            if(!trimmed) continue;
            const match = trimmed.match(/^([^:]{2,45})\s*:\s*(.*)$/);
            if(match) {
                kvRows.push({ key: match[1].trim(), val: match[2].trim() });
            } else {
                isKv = false;
                break;
            }
        }
        if(isKv && kvRows.length > 0) {
            return `<table class="letter-inner-table" style="width: 100%; margin: 8px 0; border-collapse: collapse;"><tbody>` +
                kvRows.map(r => `<tr>
                    <td style="width: 140px; font-weight: 600; padding: 4px 0; vertical-align: top;">${escapeHtml(r.key)}</td>
                    <td style="width: 20px; padding: 4px 0; vertical-align: top;">:</td>
                    <td style="padding: 4px 0; vertical-align: top;">${escapeHtml(r.val)}</td>
                </tr>`).join('') +
                `</tbody></table>`;
        } else {
            return `<p style="margin-bottom: 10px; line-height: 1.6; text-align: justify;">${escapeHtml(block).replace(/\n/g, '<br>')}</p>`;
        }
    }).join('');
}

function escapeHtml(text) {
    if(!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text.toString().replace(/[&<>"']/g, m => map[m]);
}

function capitalize(str) {
    if(!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
}
</script>

@endsection
