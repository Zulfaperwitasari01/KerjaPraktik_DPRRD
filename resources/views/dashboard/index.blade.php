@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Monitoring surat, disposisi, dan tindak lanjut')

@section('content')
<style>
    .dashboard-stat { border: 0; border-radius: 16px; box-shadow: 0 4px 18px rgba(15,23,42,.05); height:100%; }
    .dashboard-stat .stat-icon { width:44px;height:44px;border-radius:13px;display:grid;place-items:center;font-size:1.1rem; }
    .dashboard-stat .stat-label { color:#64748b;font-size:.82rem;font-weight:600; }
    .dashboard-stat .stat-value { font-size:1.8rem;font-weight:800;letter-spacing:-.04em;margin:.35rem 0 0; }
    .dashboard-panel { border:0;border-radius:16px;box-shadow:0 4px 18px rgba(15,23,42,.05); }
    .dashboard-panel .card-header { background:#fff;border-bottom:1px solid #eef2f7;padding:18px 20px;font-weight:700; }
    .task-item { border:1px solid #e8edf3;border-radius:12px;padding:14px;margin-bottom:10px; }
    .task-item:last-child { margin-bottom:0; }
    .task-dot { width:9px;height:9px;border-radius:50%;background:#f59e0b;display:inline-block; }
    .division-legend { display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 0;border-bottom:1px solid #f1f5f9;font-size:.85rem; }
    .division-legend:last-child { border-bottom:0; }
    .division-name { display:flex;align-items:center;gap:9px; }
    .division-swatch { width:10px;height:10px;border-radius:3px;flex:0 0 10px; }
    .muted-empty { text-align:center;color:#94a3b8;padding:28px 12px; }
    .muted-empty i { display:block;font-size:1.8rem;margin-bottom:8px; }
    .welcome-banner { position:relative;overflow:hidden;border:0;border-radius:20px;background:linear-gradient(120deg,#14532d 0%,#166534 52%,#0f766e 100%);color:#fff;box-shadow:0 8px 24px rgba(20,83,45,.16); }
    .welcome-banner:after { content:'';position:absolute;width:230px;height:230px;border:1px solid rgba(255,255,255,.10);border-radius:50%;right:-65px;top:-115px;box-shadow:0 0 0 24px rgba(255,255,255,.035),0 0 0 50px rgba(255,255,255,.025);pointer-events:none; }
    .welcome-greeting { font-size:clamp(1.45rem,3vw,2rem);font-weight:800;letter-spacing:-.04em; }
    .welcome-clock { font-size:clamp(1.65rem,4vw,2.35rem);font-weight:800;letter-spacing:.02em;font-variant-numeric:tabular-nums; }
    .welcome-quote { background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.15);border-radius:14px;padding:14px 16px;backdrop-filter:blur(4px); }
    /* Dashboard editorial polish */
    .welcome-banner {
        background: linear-gradient(118deg, #244735 0%, #315b45 58%, #52745d 100%);
        border-radius: 23px;
        box-shadow: 0 13px 30px rgba(36,71,53,.13);
        min-height: 218px;
    }
    .welcome-banner:before {
        content: '';
        position: absolute;
        width: 300px; height: 300px;
        right: 12%; bottom: -245px;
        border: 1px solid rgba(255,255,255,.13);
        border-radius: 50%;
        box-shadow: 0 0 0 24px rgba(255,255,255,.025), 0 0 0 52px rgba(255,255,255,.02);
        pointer-events: none;
    }
    .welcome-banner:after {
        width: 190px; height: 190px; right: -55px; top: -105px;
        border-color: rgba(255,255,255,.13);
        box-shadow: 0 0 0 22px rgba(255,255,255,.035), 0 0 0 46px rgba(255,255,255,.022);
    }
    .welcome-banner .card-body { padding: 30px 34px !important; }
    .welcome-greeting { font-size: clamp(1.65rem, 3vw, 2.2rem); font-weight: 750; letter-spacing: -.055em; }
    .welcome-quote { max-width: 590px; background: rgba(255,255,255,.105); border: 1px solid rgba(255,255,255,.17); border-radius: 15px; padding: 15px 18px; }
    .welcome-quote #dailyQuote { font-size: .94rem; line-height: 1.65; font-weight: 500 !important; }
    .welcome-clock { font-size: clamp(2rem, 4vw, 2.7rem); font-weight: 700; letter-spacing: -.045em; }
    .dashboard-stat { transition: transform .22s ease, box-shadow .22s ease; }
    .dashboard-stat:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(38,55,45,.075); }
    .dashboard-stat .card-body { padding: 21px 22px; }
    .dashboard-stat .stat-icon { width: 43px; height: 43px; border-radius: 14px; background: #e9f0e8 !important; color: #315b45 !important; }
    .dashboard-stat:nth-child(2) .stat-icon { background: #edf0e8 !important; }
    .dashboard-stat:nth-child(3) .stat-icon { background: #f0eee6 !important; }
    .dashboard-stat:nth-child(4) .stat-icon { background: #f5eee2 !important; color: #9a7440 !important; }
    .dashboard-stat .stat-label { color: #7b887e; font-size: .76rem; letter-spacing: .035em; }
    .dashboard-stat .stat-value { color: #2c4335; font-size: 1.9rem; font-weight: 750; }
    .dashboard-stat small { color: #8b958c !important; }
    .dashboard-panel { overflow: hidden; }
    .dashboard-panel .card-header { padding: 18px 21px; font-size: .94rem; }
    .dashboard-panel .card-body { padding: 22px; }
    .dashboard-panel .card-header i { color: #64846c !important; }
    .dashboard-panel .progress { background: #edf0e9; border-radius: 99px; }
    .dashboard-panel .progress-bar.bg-success { background: #6d9274 !important; border-radius: 99px; }
    .dashboard-panel .progress-bar.bg-secondary { background: #b8c2b8 !important; border-radius: 99px; }
    .division-legend { border-color: #eff0e9; color: #58685d; }
    .task-item { background: #fbfcf8; border-color: #e8ece4; }
    #latestArchives { color: #536258; }
    #latestArchives tr:last-child td { border-bottom: 0; }
    .table thead th { color: #7b887e; font-size: .74rem; letter-spacing: .07em; text-transform: uppercase; background: #f8f8f2; }
    .table tbody td { padding-top: 14px; padding-bottom: 14px; border-color: #eff0e9; }
    .muted-empty { color: #98a298; }
    @media (max-width: 767px) {
        .welcome-banner .card-body { padding: 23px !important; }
        .welcome-banner .col-lg-5 { text-align: left !important; }
        .welcome-clock { font-size: 2rem; }
        .welcome-quote { margin-top: 19px !important; }
    }

</style>

<div class="card welcome-banner mb-4">
    <div class="card-body p-4 p-lg-4 position-relative" style="z-index:1">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <div class="small text-white-50 mb-2" id="welcomeDate">Memuat tanggal...</div>
                <div class="welcome-greeting">Halo, <span id="welcomeUserName">Pengguna</span>! 👋</div>
                <div class="text-white-50 mt-1" id="welcomeGreeting">Selamat datang kembali di NARASI.</div>
                <div class="welcome-quote mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="small fw-bold" style="color:#fde68a">
                            <i class="fa-solid fa-quote-left me-2"></i><span id="quoteCategoryTitle">FALSAFAH LUHUR YOGYAKARTA</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" style="font-size:0.75rem; border-color: rgba(255,255,255,0.35);" onclick="nextDailyQuote()" title="Ganti Kutipan Motivasi">
                            <i class="fa-solid fa-arrows-rotate me-1"></i> Inspirasi Lain
                        </button>
                    </div>
                    <div class="fw-semibold" id="dailyQuote" style="transition: opacity 0.25s ease;">Arsip yang tertata adalah langkah awal menuju pengelolaan informasi yang berkualitas.</div>
                    <div class="small text-white-50 mt-2 text-end fst-italic" id="quoteAuthor">- Kearifan Budaya Yogyakarta</div>
                </div>
                <div class="mt-3">
                    <a href="/letters/create" class="btn btn-sm btn-light text-dark fw-bold me-2 shadow-sm">
                        <i class="fa-solid fa-feather me-1 text-success"></i> Buat Surat Baru
                    </a>
                    <a href="/letters" class="btn btn-sm btn-outline-light">
                        <i class="fa-solid fa-file-signature me-1"></i> Modul Pembuat Surat & ACC
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="small text-white-50 mb-1">WAKTU SAAT INI</div>
                <div class="welcome-clock" id="welcomeClock">00:00:00</div>
                <div class="text-white-50 small" id="welcomeDay">-</div>
            </div>
        </div>
    </div>
</div>

<!-- BANNER PEMBERITAHUAN ACC & PENGESAHAN SURAT (UNTUK PIMPINAN / PEJABAT VERIFIKATOR) -->
<div class="row g-3 mb-4" id="pimpinanAccRow" style="display:none">
    <div class="col-12">
        <div class="card dashboard-panel shadow-sm" style="border-left: 5px solid #d97706 !important; background: #fffdfa;">
            <div class="card-header bg-warning bg-opacity-10 d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-bell me-1"></i> Perhatian Pejabat</span>
                    <strong class="text-dark"><i class="fa-solid fa-file-signature me-1 text-warning"></i> Naskah Dinas Menunggu ACC & Pengesahan Anda</strong>
                </div>
                <a href="/letters?status=menunggu_acc" class="btn btn-sm btn-warning text-dark fw-bold">
                    Lihat Antrean Lengkap (<span id="pimpinanAccCountBadge">0</span>) <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="p-3 bg-light border-bottom small text-secondary">
                    <i class="fa-solid fa-circle-exclamation me-1 text-warning"></i>
                    Berikut surat dinas yang saat ini berada pada tahap verifikasi (paraf) atau tanda tangan pengesahan resmi wewenang Anda:
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-vcenter card-table mb-0">
                        <thead>
                            <tr>
                                <th>No. Surat</th>
                                <th>Perihal Naskah Dinas</th>
                                <th>Bagian / Divisi</th>
                                <th>Tahap Verifikasi</th>
                                <th>Sifat</th>
                                <th>Tanggal</th>
                                <th class="text-center" width="140">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="pimpinanAccTableBody">
                            <tr>
                                <td colspan="7" class="text-center py-3 text-muted">
                                    <i class="fa-solid fa-spinner fa-spin me-1"></i> Memeriksa antrean surat...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BANNER SURAT DITOLAK / MEMERLUKAN REVISI (UNTUK PEMOHON / KONSEPTOR SURAT) -->
<div class="row g-3 mb-4" id="rejectedLetterRow" style="display:none">
    <div class="col-12">
        <div class="card dashboard-panel shadow-sm border-danger" style="border-left: 5px solid #dc2626 !important; background: #fffbfb;">
            <div class="card-header bg-danger bg-opacity-10 d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger text-white"><i class="fa-solid fa-triangle-exclamation me-1"></i> Perlu Perbaikan</span>
                    <strong class="text-danger"><i class="fa-solid fa-circle-xmark me-1"></i> Naskah Dinas Anda Dikembalikan / Memerlukan Revisi</strong>
                </div>
                <span class="badge bg-danger-subtle text-danger border border-danger"><span id="rejectedCountBadge">0</span> Surat Perlu Revisi</span>
            </div>
            <div class="card-body p-0">
                <div class="p-3 bg-light border-bottom small text-secondary">
                    <i class="fa-solid fa-circle-info me-1 text-danger"></i>
                    Pejabat verifikator memberikan catatan revisi pada naskah dinas berikut. Silakan klik <strong>Perbaiki Naskah</strong> untuk memperbarui dan mengajukan kembali:
                </div>
                <div class="table-responsive">
                    <table class="table table-hover table-vcenter card-table mb-0">
                        <thead>
                            <tr>
                                <th>No. Surat</th>
                                <th>Perihal Naskah Dinas</th>
                                <th>Bagian</th>
                                <th>Catatan Revisi / Alasan Penolakan</th>
                                <th>Tanggal</th>
                                <th class="text-center" width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="rejectedTableBody">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BANNER KABAR BAIK: SURAT SELESAI DI-ACC PENUH (UNTUK PEMOHON / KONSEPTOR SURAT) -->
<div class="row g-3 mb-4" id="approvedLetterRow" style="display:none">
    <div class="col-12">
        <div class="card dashboard-panel shadow-sm border-success" style="border-left: 5px solid #16a34a !important; background: #fbfdfb;">
            <div class="card-header bg-success bg-opacity-10 d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success text-white"><i class="fa-solid fa-check-double me-1"></i> Selesai ACC</span>
                    <strong class="text-success"><i class="fa-solid fa-circle-check me-1"></i> Naskah Dinas Anda Telah Disetujui Penuh & Resmi Selesai</strong>
                </div>
                <span class="badge bg-success-subtle text-success border border-success"><span id="approvedCountBadge">0</span> Surat Selesai</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-vcenter card-table mb-0">
                        <thead>
                            <tr>
                                <th>No. Surat</th>
                                <th>Perihal Naskah Dinas</th>
                                <th>Bagian</th>
                                <th>Status Pengesahan</th>
                                <th>Waktu Disetujui</th>
                                <th class="text-center" width="220">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="approvedTableBody">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PANEL PANTAUAN PROGRES ACC BERTAHAP (UNTUK PEMOHON / KONSEPTOR SURAT) -->
<div class="row g-3 mb-4" id="creatorProgressRow" style="display:none">
    <div class="col-12">
        <div class="card dashboard-panel shadow-sm" style="border-left: 5px solid #2563eb !important;">
            <div class="card-header bg-primary bg-opacity-10 d-flex align-items-center justify-content-between py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary text-white"><i class="fa-solid fa-spinner fa-spin me-1"></i> Berjalan</span>
                    <strong class="text-primary"><i class="fa-solid fa-bars-progress me-1"></i> Pantauan Progres Naskah Dinas Anda (Alur ACC Bertahap)</strong>
                </div>
                <a href="/letters" class="btn btn-sm btn-outline-primary fw-bold">
                    Semua Surat Saya <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-vcenter card-table mb-0">
                        <thead>
                            <tr>
                                <th>No. Surat</th>
                                <th>Perihal Naskah Dinas</th>
                                <th>Progres Alur ACC</th>
                                <th>Pemeriksa Saat Ini</th>
                                <th>Terakhir Disetujui Oleh</th>
                                <th class="text-center" width="130">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="creatorProgressTableBody">
                            <!-- Injected by JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4 col-xl">
        <div class="card dashboard-stat"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="stat-label">Total Arsip</div><div class="stat-icon" style="background:#dcfce7;color:#15803d"><i class="fa-solid fa-envelope"></i></div>
            </div><div class="stat-value" id="totalArchives">-</div><small class="text-secondary">Seluruh arsip surat</small>
        </div></div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="card dashboard-stat"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="stat-label">Surat Aktif</div><div class="stat-icon" style="background:#dbeafe;color:#2563eb"><i class="fa-solid fa-folder-open"></i></div>
            </div><div class="stat-value" id="activeArchives">-</div><small class="text-secondary">Surat masih berlaku</small>
        </div></div>
    </div>
    <div class="col-6 col-lg-4 col-xl">
        <div class="card dashboard-stat"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="stat-label">Surat Tidak Aktif</div><div class="stat-icon" style="background:#f1f5f9;color:#64748b"><i class="fa-solid fa-box-archive"></i></div>
            </div><div class="stat-value" id="inactiveArchives">-</div><small class="text-secondary">Arsip inaktif (> 2 th)</small>
        </div></div>
    </div>

    <!-- KHUSUS PIMPINAN / ADMIN: STAT PERLU ACC -->
    <div class="col-6 col-lg-4 col-xl" id="statAccCol" style="display:none">
        <div class="card dashboard-stat" style="border-left: 3px solid #f59e0b;"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="stat-label">Perlu ACC Anda</div><div class="stat-icon" style="background:#fef3c7;color:#b45309"><i class="fa-solid fa-file-signature"></i></div>
            </div><div class="stat-value text-warning" id="pendingAccStat">0</div><small class="text-secondary">Menunggu pengesahan</small>
        </div></div>
    </div>

    <!-- KHUSUS STAFF: STAT SURAT YANG DIAJUKAN -->
    <div class="col-6 col-lg-4 col-xl" id="statStaffCol" style="display:none">
        <div class="card dashboard-stat" style="border-left: 3px solid #2563eb;"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="stat-label">Surat Diajukan</div><div class="stat-icon" style="background:#dbeafe;color:#1d4ed8"><i class="fa-solid fa-feather"></i></div>
            </div><div class="stat-value text-primary" id="staffSubmittedStat">0</div><small class="text-secondary">Konsep naskah dinas</small>
        </div></div>
    </div>

    <div class="col-6 col-lg-4 col-xl">
        <div class="card dashboard-stat"><div class="card-body">
            <div class="d-flex align-items-center justify-content-between">
                <div class="stat-label">Disposisi Menunggu</div><div class="stat-icon" style="background:#fee2e2;color:#b91c1c"><i class="fa-solid fa-bell"></i></div>
            </div><div class="stat-value" id="pendingDispositions">-</div><small class="text-secondary" id="pendingCaption">Perlu tindak lanjut</small>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-4" id="staffTaskRow" style="display:none">
    <div class="col-12">
        <div class="card dashboard-panel">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="fa-solid fa-bell me-2 text-warning"></i>Perintah Disposisi untuk Anda</span>
                <a href="/dispositions" class="btn btn-sm btn-outline-success">Lihat semua disposisi</a>
            </div>
            <div class="card-body" id="staffTasks">
                <div class="muted-empty"><i class="fa-solid fa-spinner fa-spin"></i>Memuat disposisi...</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card dashboard-panel h-100">
            <div class="card-header"><i class="fa-solid fa-chart-column me-2 text-success"></i>Jumlah Surat per Bagian</div>
            <div class="card-body">
                <div style="height:300px"><canvas id="archiveChart"></canvas></div>
                <div class="row g-2 mt-3" id="divisionLegend"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card dashboard-panel h-100">
            <div class="card-header"><i class="fa-solid fa-chart-pie me-2 text-success"></i>Ringkasan Status Surat</div>
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Surat aktif</span><strong id="activeSummary">-</strong></div>
                <div class="progress mb-4" style="height:10px"><div id="activeProgress" class="progress-bar bg-success" style="width:0%"></div></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-secondary">Surat tidak aktif</span><strong id="inactiveSummary">-</strong></div>
                <div class="progress" style="height:10px"><div id="inactiveProgress" class="progress-bar bg-secondary" style="width:0%"></div></div>
                <p class="text-secondary small mt-4 mb-0">Persentase dihitung dari seluruh surat yang tercatat dalam sistem.</p>
            </div>
        </div>
    </div>
</div>

<div class="card dashboard-panel">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="fa-solid fa-clock-rotate-left me-2 text-success"></i>Surat Terbaru</span>
        <a href="/archives" class="btn btn-sm btn-outline-success">Lihat semua surat</a>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter table-hover mb-0">
            <thead><tr><th>No. Surat</th><th>Judul Surat</th><th>Bagian</th><th>Status</th><th>Tanggal</th></tr></thead>
            <tbody id="latestArchives"><tr><td colspan="5" class="text-center text-secondary py-4">Memuat data...</td></tr></tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Sambutan, tanggal, jam digital, dan quotes harian.
    try {
        const savedUser = JSON.parse(localStorage.getItem('user') || '{}');
        const name = savedUser.name || 'Pengguna';
        document.getElementById('welcomeUserName').textContent = name;

        const dailyQuotes = [
            {
                quote: "Hamemayu Hayuning Bawana — Menjaga kelestarian, ketenteraman, dan keharmonisan bersama demi kemaslahatan dan kesejahteraan masyarakat Kota Yogyakarta.",
                category: "FALSAFAH LUHUR YOGYAKARTA",
                author: "Kearifan Budaya Keistimewaan"
            },
            {
                quote: "Golong Gilig — Kebersamaan dan persatuan tekad antara pimpinan, staf, dan segenap elemen mewujudkan pelayanan persuratan dan administrasi yang berkeadilan.",
                category: "SEMANGAT MANUNGGAL",
                author: "Nilai Budaya Keistimewaan"
            },
            {
                quote: "Sawiji, Greget, Sengguh, Ora Mingkuh — Konsentrasi penuh, semangat membara, percaya diri terukur, dan pantang mundur dalam menuntaskan amanah kedinasan.",
                category: "ETOS KEPEMIMPINAN",
                author: "Ajaran Sri Sultan Hamengku Buwono I"
            },
            {
                quote: "Tertib administrasi persuratan dan ketepatan alur verifikasi hari ini adalah benteng kepastian hukum dan warisan sejarah berharga bagi masa depan.",
                category: "MANAJEMEN KEARSIPAN",
                author: "Tata Kelola Sekretariat DPRD"
            },
            {
                quote: "Integritas birokrasi bermula dari ketelitian setiap paraf, keabsahan setiap naskah dinas, dan ketulusan dalam mengabdi kepada masyarakat.",
                category: "INTEGRITAS & PELAYANAN",
                author: "Etos Kerja Pemerintahan"
            },
            {
                quote: "Pelayanan yang cepat, akurat, dan akuntabel mencerminkan kewibawaan dan profesionalisme Sekretariat DPRD Kota Yogyakarta.",
                category: "BUDAYA KERJA PRIMA",
                author: "Sekretariat DPRD Kota Yogyakarta"
            },
            {
                quote: "Dokumentasi dan naskah dinas yang tersusun rapi memudahkan pengambilan keputusan strategis demi kemajuan Kota Yogyakarta.",
                category: "TRANSFORMASI DIGITAL",
                author: "Sistem Informasi NARASI"
            }
        ];

        let currentQuoteIndex = (new Date().getDate()) % dailyQuotes.length;
        window.renderDailyQuote = function(index) {
            const q = dailyQuotes[index % dailyQuotes.length];
            const quoteEl = document.getElementById('dailyQuote');
            const catEl = document.getElementById('quoteCategoryTitle');
            const authEl = document.getElementById('quoteAuthor');
            if (quoteEl) {
                quoteEl.style.opacity = '0';
                setTimeout(() => {
                    quoteEl.textContent = q.quote;
                    if (catEl) catEl.textContent = q.category;
                    if (authEl) authEl.textContent = '- ' + q.author;
                    quoteEl.style.opacity = '1';
                }, 150);
            }
        };
        window.nextDailyQuote = function() {
            currentQuoteIndex = (currentQuoteIndex + 1) % dailyQuotes.length;
            window.renderDailyQuote(currentQuoteIndex);
        };
        window.renderDailyQuote(currentQuoteIndex);

        const updateWelcomeClock = () => {
            const current = new Date();
            const hour = current.getHours();
            const greeting = hour < 11 ? 'Selamat pagi' : hour < 15 ? 'Selamat siang' : hour < 18 ? 'Selamat sore' : 'Selamat malam';
            document.getElementById('welcomeGreeting').textContent = greeting + ', selamat beraktivitas di NARASI.';
            document.getElementById('welcomeClock').textContent = current.toLocaleTimeString('id-ID', { hour:'2-digit', minute:'2-digit', second:'2-digit', hour12:false });
            document.getElementById('welcomeDate').textContent = current.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
            document.getElementById('welcomeDay').textContent = 'Semoga harimu produktif dan menyenangkan.';
        };
        updateWelcomeClock();
        setInterval(updateWelcomeClock, 1000);
    } catch (error) {
        console.warn('Tidak dapat memuat informasi sambutan dashboard:', error);
    }

    const token = localStorage.getItem('token');
    if (!token) { window.location.href = '/'; return; }

    const headers = { 'Accept': 'application/json', 'Authorization': 'Bearer ' + token };
    const divisions = [
        'Sub Bagian Umum dan Kepegawaian',
        'Sub Bagian Keuangan',
        'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
        'Administrasi Umum'
    ];
    const colors = ['#16a34a', '#2563eb', '#8b5cf6', '#f59e0b'];
    const escapeHtml = value => String(value ?? '-').replace(/[&<>"']/g, char => ({
        '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#039;'
    }[char]));
    const formatDate = value => value ? new Date(value).toLocaleDateString('id-ID', {
        day:'2-digit', month:'short', year:'numeric'
    }) : '-';

    try {
        const getJson = async url => {
            const response = await fetch(url, { headers });
            if (!response.ok) throw new Error('Gagal mengambil data: ' + url);
            return response.json();
        };

        const [allRes, activeRes, inactiveRes, dispositionRes, meRes, pendingAccRes, myTrackingRes, ...divisionResults] = await Promise.all([
            getJson('/api/archives'),
            getJson('/api/archives?status=aktif'),
            getJson('/api/archives?status=tidak%20aktif'),
            getJson('/api/dispositions?status=pending&per_page=100'),
            getJson('/api/users/me'),
            getJson('/api/letters/pending-acc').catch(() => ({ success: true, count: 0, data: [] })),
            getJson('/api/letters/my-tracking').catch(() => ({ success: true, summary: {}, data: { rejected: [], in_progress: [], approved: [] } })),
            ...divisions.map(name => getJson('/api/archives?division=' + encodeURIComponent(name)))
        ]);

        const allPage = allRes.data || {};
        const allItems = allPage.data || [];
        const total = Number(allPage.total || 0);
        const active = Number((activeRes.data || {}).total || 0);
        const inactive = Number((inactiveRes.data || {}).total || 0);
        const dispositionPage = dispositionRes.data || {};
        const dispositions = dispositionPage.data || [];
        const user = meRes.data || {};
        const roles = (user.roles || []).map(r => (typeof r === 'object' ? r.name : r).toLowerCase());
        const isStaff = roles.includes('staff');
        const isPimpinan = roles.includes('pimpinan');
        const isAdmin = roles.includes('admin');

        const pendingForMe = dispositions.filter(item =>
            Number(item.recipient_user_id) === Number(user.id) && item.status === 'pending'
        );
        const pendingAll = dispositions.filter(item => item.status === 'pending').length;

        document.getElementById('totalArchives').textContent = total;
        document.getElementById('activeArchives').textContent = active;
        document.getElementById('inactiveArchives').textContent = inactive;
        document.getElementById('pendingDispositions').textContent = isStaff ? pendingForMe.length : pendingAll;
        document.getElementById('pendingCaption').textContent = isStaff ? 'Disposisi untuk Anda' : 'Menunggu konfirmasi staff';
        document.getElementById('activeSummary').textContent = active;
        document.getElementById('inactiveSummary').textContent = inactive;
        document.getElementById('activeProgress').style.width = (total ? active / total * 100 : 0) + '%';
        document.getElementById('inactiveProgress').style.width = (total ? inactive / total * 100 : 0) + '%';

        // === 1. STAT CARD: "PERLU ACC ANDA" HANYA UNTUK PIMPINAN / ADMIN (BAGIAN STAFF GAUSAH) ===
        const pendingAccData = (pendingAccRes && pendingAccRes.data) || [];
        const pendingAccCount = (pendingAccRes && pendingAccRes.count) || 0;
        const myTrackingData = (myTrackingRes && myTrackingRes.data) || { rejected: [], in_progress: [], approved: [] };
        const myTrackingSummary = (myTrackingRes && myTrackingRes.summary) || {};

        const statAccCol = document.getElementById('statAccCol');
        const statStaffCol = document.getElementById('statStaffCol');

        if (isPimpinan || isAdmin) {
            if (statAccCol) {
                statAccCol.style.display = '';
                document.getElementById('pendingAccStat').textContent = pendingAccCount;
            }
            if (statStaffCol) statStaffCol.style.display = 'none';
        } else {
            // Bagian staff: Sembunyikan stat "Perlu ACC", ganti dengan "Surat Diajukan"
            if (statAccCol) statAccCol.style.display = 'none';
            if (statStaffCol) {
                statStaffCol.style.display = '';
                document.getElementById('staffSubmittedStat').textContent = myTrackingSummary.total_submitted || 0;
            }
        }

        // === 2. BANNER PIMPINAN: PERLU ACC (HANYA MUNCUL DI PIMPINAN / ADMIN JIKA ADA SURAT) ===
        const pimpinanAccRow = document.getElementById('pimpinanAccRow');
        const pimpinanAccBadge = document.getElementById('pimpinanAccCountBadge');
        const pimpinanAccTableBody = document.getElementById('pimpinanAccTableBody');

        if ((isPimpinan || isAdmin) && pendingAccCount > 0) {
            if (pimpinanAccRow) pimpinanAccRow.style.display = '';
            if (pimpinanAccBadge) pimpinanAccBadge.textContent = pendingAccCount;
            if (pimpinanAccTableBody) {
                pimpinanAccTableBody.innerHTML = pendingAccData.map(item => `
                    <tr>
                        <td class="fw-bold font-monospace text-primary">${escapeHtml(item.letter_number)}</td>
                        <td>
                            <div class="fw-semibold text-dark">${escapeHtml(item.title)}</div>
                            <div class="text-muted small">Konseptor: ${escapeHtml(item.creator_name)}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">${escapeHtml(item.division)}</span></td>
                        <td>
                            <span class="badge bg-warning bg-opacity-20 text-warning-emphasis border border-warning">
                                <i class="fa-solid fa-user-clock me-1"></i> ${escapeHtml(item.step_title)} (Tahap ${item.current_step}/${item.total_steps})
                            </span>
                        </td>
                        <td>
                            <span class="badge ${item.urgency === 'Segera' || item.urgency === 'Penting' ? 'bg-danger-lt text-danger' : 'bg-secondary-lt text-secondary'}">
                                ${escapeHtml(item.urgency || 'Biasa')}
                            </span>
                        </td>
                        <td class="text-muted small">${formatDate(item.letter_date)}</td>
                        <td class="text-center">
                            <a href="/letters/${item.id}" class="btn btn-sm btn-success shadow-sm">
                                <i class="fa-solid fa-pen-nib me-1"></i> Periksa & ACC
                            </a>
                        </td>
                    </tr>
                `).join('');
            }
        } else {
            if (pimpinanAccRow) pimpinanAccRow.style.display = 'none';
        }

        // === 3. BANNER SURAT DITOLAK (BAGI PEMOHON / PENGAJU SURAT) ===
        const rejectedRow = document.getElementById('rejectedLetterRow');
        const rejectedBadge = document.getElementById('rejectedCountBadge');
        const rejectedTableBody = document.getElementById('rejectedTableBody');
        const rejectedItems = myTrackingData.rejected || [];

        if (rejectedItems.length > 0) {
            if (rejectedRow) rejectedRow.style.display = '';
            if (rejectedBadge) rejectedBadge.textContent = rejectedItems.length;
            if (rejectedTableBody) {
                rejectedTableBody.innerHTML = rejectedItems.map(item => `
                    <tr>
                        <td class="fw-bold font-monospace text-danger">${escapeHtml(item.letter_number)}</td>
                        <td>
                            <div class="fw-semibold text-dark">${escapeHtml(item.title)}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">${escapeHtml(item.division)}</span></td>
                        <td>
                            <div class="p-2 bg-danger bg-opacity-10 text-danger rounded small">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i> ${escapeHtml(item.rejection_notes || 'Silakan cek perbaikan yang diminta')}
                            </div>
                        </td>
                        <td class="text-muted small">${formatDate(item.letter_date)}</td>
                        <td class="text-center">
                            <a href="/letters/${item.id}" class="btn btn-sm btn-danger shadow-sm fw-bold">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Perbaiki Naskah
                            </a>
                        </td>
                    </tr>
                `).join('');
            }
        } else {
            if (rejectedRow) rejectedRow.style.display = 'none';
        }

        // === 4. BANNER SURAT SELESAI DI-ACC PENUH (BAGI PEMOHON / PENGAJU SURAT) ===
        const approvedRow = document.getElementById('approvedLetterRow');
        const approvedBadge = document.getElementById('approvedCountBadge');
        const approvedTableBody = document.getElementById('approvedTableBody');
        const approvedItems = myTrackingData.approved || [];

        if (approvedItems.length > 0) {
            if (approvedRow) approvedRow.style.display = '';
            if (approvedBadge) approvedBadge.textContent = approvedItems.length;
            if (approvedTableBody) {
                approvedTableBody.innerHTML = approvedItems.slice(0, 5).map(item => `
                    <tr>
                        <td class="fw-bold font-monospace text-success">${escapeHtml(item.letter_number)}</td>
                        <td>
                            <div class="fw-semibold text-dark">${escapeHtml(item.title)}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border">${escapeHtml(item.division)}</span></td>
                        <td>
                            <span class="badge bg-success text-white">
                                <i class="fa-solid fa-check-double me-1"></i> ACC Lengkap (Disetujui Penuh)
                            </span>
                            ${item.is_archived ? '<span class="badge bg-primary-subtle text-primary border border-primary ms-1">Telah Diarsipkan</span>' : ''}
                        </td>
                        <td class="text-muted small">${item.approved_at || formatDate(item.letter_date)}</td>
                        <td class="text-center">
                            <a href="/letters/${item.id}" class="btn btn-sm btn-outline-success me-1">
                                <i class="fa-solid fa-eye me-1"></i> Detail
                            </a>
                            <a href="/letters/${item.id}/print" target="_blank" class="btn btn-sm btn-success shadow-sm">
                                <i class="fa-solid fa-print me-1"></i> Cetak Dokumen
                            </a>
                        </td>
                    </tr>
                `).join('');
            }
        } else {
            if (approvedRow) approvedRow.style.display = 'none';
        }

        // === 5. BANNER PROGRES BERJENJANG BERTAHAP (BAGI PEMOHON / PENGAJU SURAT) ===
        const progressRow = document.getElementById('creatorProgressRow');
        const progressTableBody = document.getElementById('creatorProgressTableBody');
        const inProgressItems = myTrackingData.in_progress || [];

        if (inProgressItems.length > 0) {
            if (progressRow) progressRow.style.display = '';
            if (progressTableBody) {
                progressTableBody.innerHTML = inProgressItems.map(item => `
                    <tr>
                        <td class="fw-bold font-monospace text-primary">${escapeHtml(item.letter_number)}</td>
                        <td>
                            <div class="fw-semibold text-dark">${escapeHtml(item.title)}</div>
                            <small class="text-muted">${escapeHtml(item.division)}</small>
                        </td>
                        <td style="min-width: 170px;">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <div class="progress flex-grow-1" style="height: 7px;">
                                    <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" style="width: ${item.progress_percent}%;"></div>
                                </div>
                                <span class="small fw-bold text-primary">${item.progress_percent}%</span>
                            </div>
                            <small class="text-secondary">Tahap ${item.current_step} dari ${item.total_steps}</small>
                        </td>
                        <td>
                            <span class="badge bg-warning bg-opacity-20 text-dark border border-warning">
                                <i class="fa-solid fa-user-clock me-1 text-warning"></i> ${escapeHtml(item.current_approver_title)}
                            </span>
                            <div class="small text-muted mt-1">${escapeHtml(item.current_approver_name)}</div>
                        </td>
                        <td>
                            ${item.last_approved_title ? `
                                <div class="small text-success fw-semibold">
                                    <i class="fa-solid fa-circle-check me-1"></i> ${escapeHtml(item.last_approved_title)}
                                </div>
                                <div class="small text-muted">${escapeHtml(item.last_approved_name || '')} ${item.last_approved_at ? `(${item.last_approved_at})` : ''}</div>
                            ` : '<span class="text-muted small fst-italic">Menunggu telaah tahap awal</span>'}
                        </td>
                        <td class="text-center">
                            <a href="/letters/${item.id}" class="btn btn-sm btn-outline-primary shadow-sm">
                                <i class="fa-solid fa-diagram-project me-1"></i> Pantau Alur
                            </a>
                        </td>
                    </tr>
                `).join('');
            }
        } else {
            if (progressRow) progressRow.style.display = 'none';
        }

        const counts = divisionResults.map(result => Number((result.data || {}).total || 0));
        new Chart(document.getElementById('archiveChart'), {
            type: 'bar',
            data: {
                labels: divisions.map((name, index) => ['Umum & Kepegawaian', 'Keuangan', 'Perencanaan, Evaluasi & Pelaporan', 'Administrasi Umum'][index]),
                datasets: [{
                    label: 'Jumlah surat',
                    data: counts,
                    backgroundColor: colors,
                    borderRadius: 8,
                    maxBarThickness: 58
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: {
                    label: context => context.parsed.y + ' surat'
                }}},
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#eef2f7' } },
                    x: { grid: { display: false }, ticks: { maxRotation: 0, minRotation: 0 } }
                }
            }
        });

        document.getElementById('divisionLegend').innerHTML = divisions.map((name, i) => `
            <div class="col-md-6"><div class="division-legend">
                <span class="division-name"><span class="division-swatch" style="background:${colors[i]}"></span>${escapeHtml(name)}</span>
                <strong>${counts[i]} surat</strong>
            </div></div>
        `).join('');

        if (isStaff) {
            document.getElementById('staffTaskRow').style.display = '';
            const tasks = pendingForMe;
            document.getElementById('staffTasks').innerHTML = tasks.length ? tasks.map(item => `
                <div class="task-item">
                    <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                        <div>
                            <div class="fw-bold">${escapeHtml(item.archive?.title || 'Surat tanpa judul')}</div>
                            <div class="small text-secondary mt-1">No. surat: ${escapeHtml(item.archive?.archive_number)} · Dari: ${escapeHtml(item.user?.name)}</div>
                            <div class="mt-2">${escapeHtml(item.description)}</div>
                            <div class="small text-secondary mt-2">Tanggal disposisi: ${formatDate(item.disposition_date)}</div>
                        </div>
                        <span class="badge bg-warning-lt text-warning"><span class="task-dot me-1"></span>Perlu ditindaklanjuti</span>
                    </div>
                </div>
            `).join('') : '<div class="muted-empty"><i class="fa-solid fa-circle-check text-success"></i>Tidak ada disposisi yang menunggu tindak lanjut. Pekerjaan Anda sudah diperbarui!</div>';
        }

        const latestBody = document.getElementById('latestArchives');
        latestBody.innerHTML = allItems.length ? allItems.slice(0, 5).map(item => `
            <tr>
                <td class="fw-semibold">${escapeHtml(item.archive_number)}</td>
                <td>${escapeHtml(item.title)}</td>
                <td><span class="text-secondary">${escapeHtml(item.division)}</span></td>
                <td><span class="badge ${item.status === 'aktif' ? 'bg-success-lt text-success' : 'bg-secondary-lt text-secondary'}">${escapeHtml(item.status)}</span></td>
                <td>${formatDate(item.archive_date)}</td>
            </tr>
        `).join('') : '<tr><td colspan="5"><div class="muted-empty"><i class="fa-solid fa-inbox"></i>Belum ada surat tersimpan</div></td></tr>';

    } catch (error) {
        console.error(error);
        if (window.NarasiSwal) {
            NarasiSwal.fire({ icon:'error', title:'Gagal Memuat Dashboard', text:'Periksa koneksi atau hak akses akun Anda, lalu muat ulang halaman.' });
        } else {
            alert('Gagal memuat dashboard. Silakan muat ulang halaman.');
        }
    }
});
</script>
@endsection
