@extends('layouts.app')

@section('title', 'Buat Surat Dinas Baru')
@section('subtitle', 'Lengkapi formulir naskah dinas, atur kop surat, dan pantau hierarki ACC divisi')

@section('content')

<style>
.section-title {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    border-bottom: 2px solid #edf2ed;
    padding-bottom: 10px;
}

.kop-selector-card {
    border: 2px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 16px;
    cursor: pointer;
    transition: all 0.2s;
    height: 100%;
    background: #fff;
}

.kop-selector-card:hover {
    border-color: #75ad8d;
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

.kop-selector-card.active {
    border-color: #247a55;
    background: #f0fdf4;
    box-shadow: 0 0 0 3px rgba(36, 122, 85, 0.12);
}

.kop-preview-container {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: inset 0 2px 6px rgba(0,0,0,0.02);
}

.hierarchy-step-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 10px;
    transition: all 0.2s;
}

.hierarchy-step-card:hover {
    background: #fff;
    border-color: #cbd5e1;
    box-shadow: 0 3px 10px rgba(0,0,0,0.04);
}

.step-number {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #315b45;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.step-info {
    flex-grow: 1;
}

.step-role-title {
    font-weight: 700;
    font-size: 0.9rem;
    color: #1e293b;
    margin: 0;
}

.step-person-name {
    font-size: 0.82rem;
    color: #64748b;
    margin: 2px 0 0;
}

.step-badge {
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 50px;
}

.step-badge.creator { background: #dcfce7; color: #16a34a; }
.step-badge.verifier { background: #fef3c7; color: #b45309; }
.step-badge.signatory { background: #ede9fe; color: #7c3aed; }

.template-pill {
    cursor: pointer;
    transition: all 0.2s;
    font-size: 0.8rem;
    padding: 7px 14px;
    border-radius: 50px;
    border: 1px solid #d1d5db;
    background: #fff;
    color: #374151;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.template-pill:hover {
    border-color: #247a55;
    color: #247a55;
    background: #f0fdf4;
}

.dropzone-kop {
    border: 2px dashed #94a3b8;
    border-radius: var(--radius-md);
    padding: 24px;
    text-align: center;
    cursor: pointer;
    background: #f8fafc;
    transition: all 0.2s;
}

.dropzone-kop:hover {
    border-color: #247a55;
    background: #f0fdf4;
}
</style>

<div class="card content-card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="/letters" class="btn btn-sm btn-outline-secondary mb-2">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar Surat
                </a>
                <h3 class="fw-bold mb-0">Formulir Naskah Dinas Resmi</h3>
            </div>
            <div>
                <button type="button" class="btn btn-outline-secondary me-2" onclick="saveLetter('draft')">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Draft
                </button>
                <button type="button" class="btn btn-success" onclick="saveLetter('menunggu_acc')">
                    <i class="fa-solid fa-paper-plane me-1"></i> Ajukan ke Alur ACC
                </button>
            </div>
        </div>

        <form id="letterForm" enctype="multipart/form-data">

            <!-- BAGIAN 1: PENGATURAN KOP SURAT -->
            <div class="section-title">
                <i class="fa-solid fa-heading text-success"></i>
                1. Pengaturan Kop Surat (Letterhead)
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="kop-selector-card active" id="cardKopDefault" onclick="selectKopType('default')">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kop_type" id="kop_default" value="default" checked>
                            <label class="form-check-label fw-bold" for="kop_default">
                                Kop Sekretariat DPRD
                            </label>
                        </div>
                        <p class="small text-secondary mt-2 mb-0">
                            Format naskah dinas resmi Sekretariat DPRD Kota Yogyakarta (Surat Dinas, Undangan, Tugas).
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="kop-selector-card" id="cardKopDewan" onclick="selectKopType('dprd_dewan')">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kop_type" id="kop_dewan" value="dprd_dewan">
                            <label class="form-check-label fw-bold" for="kop_dewan">
                                Kop Dewan (DPRD Jogja)
                            </label>
                        </div>
                        <p class="small text-secondary mt-2 mb-0">
                            Format Kop Dewan Perwakilan Rakyat Daerah (Sidang Paripurna, Komisi, Keputusan Dewan).
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="kop-selector-card" id="cardKopCustom" onclick="selectKopType('custom')">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="kop_type" id="kop_custom" value="custom">
                            <label class="form-check-label fw-bold" for="kop_custom">
                                Upload Kop Surat Kustom
                            </label>
                        </div>
                        <p class="small text-secondary mt-2 mb-0">
                            Unggah gambar Kop Surat instansi atau divisi Anda sendiri (JPG, PNG, WebP).
                        </p>
                    </div>
                </div>
            </div>

            <!-- Upload Box (Shown when Custom Kop selected) -->
            <div id="customKopUploadBox" class="mb-4 d-none">
                <div class="dropzone-kop" onclick="document.getElementById('kopFileInput').click()">
                    <i class="fa-solid fa-cloud-arrow-up fa-2x text-success mb-2"></i>
                    <h6 class="fw-bold mb-1">Klik untuk Memilih File Gambar Kop Surat</h6>
                    <p class="small text-secondary mb-0">Format didukung: PNG, JPG, JPEG (Rekomendasi rasio horizontal, lebar min. 800px)</p>
                    <input type="file" id="kopFileInput" name="kop_file" class="d-none" accept="image/*" onchange="handleKopFilePreview(event)">
                </div>
            </div>

            <!-- LIVE KOP PREVIEW -->
            <div class="kop-preview-container" id="kopLivePreview">
                <div class="d-flex align-items-center text-center">
                    <div style="width: 85px; flex: 0 0 85px;">
                        <img src="{{ asset('images/logo_dprd.png') }}" alt="Logo" style="width: 78px;">
                    </div>
                    <div class="flex-grow-1" id="kopPreviewText">
                        <div style="font-size: 11pt; font-weight: 700; letter-spacing: 0.05em; font-family: 'Times New Roman';">
                            PEMERINTAH KOTA YOGYAKARTA
                        </div>
                        <div id="kopPreviewTitle" style="font-size: 13pt; font-weight: 800; font-family: 'Times New Roman';">
                            SEKRETARIAT DEWAN PERWAKILAN RAKYAT DAERAH
                        </div>
                        <div class="kop-javanese" style="font-family: 'Noto Sans Javanese', 'Times New Roman', serif; font-size: 11pt; font-weight: 600; margin: 1px 0 3px;">
                            ꦱꦼꦏꦿꦺꦠꦫꦶꦪꦠ꧀ ꦢꦥꦫꦢ
                        </div>
                        <div style="font-size: 8.5pt; font-family: 'Times New Roman'; line-height: 1.3;">
                            Jl. IPDA Tut Harsono No.43, Muja Muju, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55165
                        </div>
                        <div style="font-size: 8pt; font-family: 'Times New Roman';">
                            Telp. (0274) 540650 Fax. (0274)540651 &nbsp;|&nbsp; EMAIL: dprd@jogjakota.go.id
                        </div>
                        <div style="font-size: 7.5pt; font-family: 'Times New Roman'; color: #333;">
                            HOTLINE SMS : 08122780001 &nbsp;|&nbsp; HOTLINE EMAIL : upik@jogjakota.go.id &nbsp;|&nbsp; WEBSITE : www.setwan.jogjakota.go.id
                        </div>
                    </div>
                </div>
                <div style="border-top: 3px solid #000; border-bottom: 1px solid #000; height: 3px; margin-top: 8px;"></div>
            </div>


            <!-- BAGIAN 2: DIVISI & ALUR ACC OTOMATIS -->
            <div class="section-title">
                <i class="fa-solid fa-users-gear text-success"></i>
                2. Divisi Pengirim & Alur Peng-ACC-an (Paraf Hierarki Otomatis)
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-5">
                    <label class="form-label">
                        <i class="fa-solid fa-building-columns me-1 text-secondary"></i>
                        Pilih Bagian / Divisi DPRD Yogyakarta <span class="text-danger">*</span>
                    </label>
                    <select id="divisionSelect" class="form-select" onchange="onDivisionChange()" required>
                        <option value="Sub Bagian Umum dan Kepegawaian">Sub Bagian Umum dan Kepegawaian</option>
                        <option value="Sub Bagian Keuangan">Sub Bagian Keuangan</option>
                        <option value="Tim Kerja Perencanaan Evaluasi dan Pelaporan">Tim Kerja Perencanaan Evaluasi dan Pelaporan</option>
                        <option value="Administrasi Umum">Administrasi Umum</option>
                        <option value="Pimpinan DPRD / Sekretariat Dewan">Pimpinan DPRD / Sekretariat Dewan</option>
                    </select>
                    <p class="small text-secondary mt-2">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Alur persetujuan di sebelah kanan akan <strong>otomatis terkonfigurasi</strong> sesuai tata naskah dinas resmi divisi yang Anda pilih.
                    </p>

                    <div class="mt-4">
                        <label class="form-label">
                            <i class="fa-solid fa-signature me-1 text-secondary"></i>
                            Pejabat Penandatangan Akhir
                        </label>
                        <input type="text" id="signatoryTitle" class="form-control mb-2" value="Sekretaris DPRD Kota Yogyakarta" placeholder="Jabatan Pejabat">
                        <input type="text" id="signatoryName" class="form-control mb-2" value="Antonius Bambang Agung Adrijanto, S.I." placeholder="Nama Lengkap Pejabat">
                        <input type="text" id="signatoryNip" class="form-control" value="19700815 199603 1 004" placeholder="NIP Pejabat">
                    </div>
                </div>

                <div class="col-md-7">
                    <label class="form-label d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fa-solid fa-diagram-project me-1 text-secondary"></i>
                            Hierarki Peng-ACC-an Berjenjang
                        </span>
                        <span class="badge bg-success bg-opacity-10 text-success small" id="divisionBadge">
                            Sub Bagian Umum & Kepegawaian
                        </span>
                    </label>

                    <div id="hierarchyContainer">
                        <!-- Populated by JavaScript -->
                        <div class="text-center py-4 text-secondary">
                            <i class="fa-solid fa-spinner fa-spin me-2"></i> Memuat alur verifikasi...
                        </div>
                    </div>
                </div>
            </div>


            <!-- BAGIAN 3: TEMPLATE & DATA SURAT -->
            <div class="section-title">
                <i class="fa-solid fa-file-pen text-success"></i>
                3. Informasi & Isi Naskah Surat
            </div>

            <!-- Quick Template Selector -->
            <div class="mb-4">
                <label class="form-label d-block text-secondary small">
                    <i class="fa-solid fa-wand-magic-sparkles me-1 text-warning"></i>
                    Gunakan Template Format Cepat DPRD Kota Yogyakarta:
                </label>
                <div class="d-flex flex-wrap gap-2">
                    <span class="template-pill" onclick="applyTemplate('undangan_rapat')">
                        <i class="fa-solid fa-envelope-open-text text-primary"></i> Undangan Rapat Kerja (005)
                    </span>
                    <span class="template-pill" onclick="applyTemplate('surat_tugas')">
                        <i class="fa-solid fa-briefcase text-success"></i> Surat Perintah Tugas (090)
                    </span>
                    <span class="template-pill" onclick="applyTemplate('nota_dinas')">
                        <i class="fa-solid fa-note-sticky text-info"></i> Nota Dinas Internal (170)
                    </span>
                    <span class="template-pill" onclick="applyTemplate('surat_biasa')">
                        <i class="fa-solid fa-file-lines text-secondary"></i> Surat Pengantar / Biasa (045)
                    </span>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">
                        Nomor Surat <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="text" id="letterNumber" class="form-control" placeholder="005/0123/Setwan/XI/2026" required>
                        <button type="button" class="btn btn-outline-secondary" onclick="generateAutoNumber()" title="Generate Nomor Otomatis">
                            <i class="fa-solid fa-arrows-rotate"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Kode Klasifikasi</label>
                    <input type="text" id="classificationCode" class="form-control" value="005" placeholder="Contoh: 005">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jenis Surat <span class="text-danger">*</span></label>
                    <select id="letterType" class="form-select" required>
                        <option value="undangan">Surat Undangan</option>
                        <option value="tugas">Surat Perintah Tugas</option>
                        <option value="nota_dinas">Nota Dinas</option>
                        <option value="keputusan">Surat Keputusan</option>
                        <option value="biasa">Surat Biasa / Pengantar</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Surat <span class="text-danger">*</span></label>
                    <input type="date" id="letterDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sifat Surat</label>
                    <select id="urgency" class="form-select">
                        <option value="Biasa">Biasa</option>
                        <option value="Penting" selected>Penting</option>
                        <option value="Segera">Segera</option>
                        <option value="Sangat Segera">Sangat Segera</option>
                        <option value="Rahasia">Rahasia</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lampiran</label>
                    <input type="text" id="attachment" class="form-control" value="1 (satu) Berkas" placeholder="Contoh: - atau 1 Berkas">
                </div>

                <div class="col-12">
                    <label class="form-label">Perihal / Hal Surat <span class="text-danger">*</span></label>
                    <input type="text" id="title" class="form-control" placeholder="Masukkan perihal surat..." required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tujuan Surat (Kepada Yth.) <span class="text-danger">*</span></label>
                    <textarea id="recipient" class="form-control" rows="3" placeholder="Contoh: Yth. Kepala Dinas Kesehatan Kota Yogyakarta" required></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Alamat / Lokasi Tujuan</label>
                    <input type="text" id="recipientAddress" class="form-control mb-2" value="di Tempat" placeholder="Contoh: di Yogyakarta">
                    <label class="form-label">Tembusan (Bila ada)</label>
                    <textarea id="tembusan" class="form-control" rows="2" placeholder="1. Ketua DPRD Kota Yogyakarta&#10;2. Pertinggal"></textarea>
                </div>
            </div>

            <!-- BODY SURAT -->
            <div class="mb-4">
                <label class="form-label">Kalimat Pembuka</label>
                <input type="text" id="opening" class="form-control mb-3" placeholder="Contoh: Mengharap dengan hormat kehadiran Bapak/Ibu/Saudara pada rapat yang akan diselenggarakan pada:">

                <label class="form-label">Isi Surat / Rincian Naskah <span class="text-danger">*</span></label>
                <textarea id="letterContent" class="form-control" rows="8" placeholder="Tuliskan isi surat secara langsung menggunakan teks biasa. Cukup gunakan Enter untuk baris baru..." required></textarea>
                <span class="small text-muted mt-1 d-block">
                    <i class="fa-solid fa-circle-check text-success me-1"></i> <strong>Format Teks Biasa:</strong> Tidak perlu tag / kode HTML. Untuk rincian kegiatan atau undangan rapat, cukup ketik format baris seperti <em>Hari / Tanggal : ...</em> dan sistem akan merapikannya secara otomatis.
                </span>

                <label class="form-label mt-3">Kalimat Penutup</label>
                <input type="text" id="closing" class="form-control" placeholder="Contoh: Demikian atas perhatian dan kerjasamanya kami ucapkan terima kasih.">
            </div>

            <!-- ACTION BUTTONS -->
            <div class="d-flex justify-content-end gap-2 border-top pt-4">
                <a href="/letters" class="btn btn-outline-secondary">
                    Batal
                </a>
                <button type="button" class="btn btn-secondary" onclick="saveLetter('draft')">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Draft
                </button>
                <button type="button" class="btn btn-success" onclick="saveLetter('menunggu_acc')">
                    <i class="fa-solid fa-paper-plane me-1"></i> Terbitkan & Ajukan ke Alur ACC
                </button>
            </div>

        </form>

    </div>
</div>

<script>
let availableTemplates = {};
let currentHierarchy = [];
let customKopFile = null;

document.addEventListener('DOMContentLoaded', async () => {
    await loadInitialOptions();

    // Auto-select divisi berdasarkan akun staf / bagian yang login
    const authUser = typeof getAuthUser === 'function' ? getAuthUser() : null;
    if (authUser && authUser.division) {
        const divisionSelect = document.getElementById('divisionSelect');
        if (divisionSelect) {
            for (let i = 0; i < divisionSelect.options.length; i++) {
                if (divisionSelect.options[i].value === authUser.division) {
                    divisionSelect.selectedIndex = i;
                    break;
                }
            }
        }
    }

    onDivisionChange();
    applyTemplate('undangan_rapat');
});

async function loadInitialOptions() {
    const token = localStorage.getItem('token');
    try {
        const response = await fetch('/api/letters/options', {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        });
        if(response.ok) {
            const res = await response.json();
            availableTemplates = res.data.templates || {};
        }
    } catch(err) {
        console.error('Failed to load letter options', err);
    }
}

function selectKopType(type) {
    document.querySelectorAll('.kop-selector-card').forEach(c => c.classList.remove('active'));
    document.querySelectorAll('input[name="kop_type"]').forEach(r => r.checked = false);

    const uploadBox = document.getElementById('customKopUploadBox');
    const previewContainer = document.getElementById('kopLivePreview');

    if(type === 'default') {
        document.getElementById('cardKopDefault').classList.add('active');
        document.getElementById('kop_default').checked = true;
        uploadBox.classList.add('d-none');
        renderOfficialKopPreview('SEKRETARIAT DEWAN PERWAKILAN RAKYAT DAERAH', 'setwan@jogjakota.go.id', false);
    } else if(type === 'dprd_dewan') {
        document.getElementById('cardKopDewan').classList.add('active');
        document.getElementById('kop_dewan').checked = true;
        uploadBox.classList.add('d-none');
        renderOfficialKopPreview('DEWAN PERWAKILAN RAKYAT DAERAH', 'dprd@jogjakota.go.id', true);
    } else if(type === 'custom') {
        document.getElementById('cardKopCustom').classList.add('active');
        document.getElementById('kop_custom').checked = true;
        uploadBox.classList.remove('d-none');
        if(customKopFile) {
            renderCustomKopPreview(URL.createObjectURL(customKopFile));
        } else {
            previewContainer.innerHTML = `
                <div class="text-center py-4 text-secondary">
                    <i class="fa-solid fa-image fa-2x mb-2 text-muted"></i>
                    <p class="mb-0">Silakan unggah gambar Kop Surat pada kotak upload di atas untuk melihat preview.</p>
                </div>
            `;
        }
    }
}

function renderOfficialKopPreview(title, email, isDewan = false) {
    const previewContainer = document.getElementById('kopLivePreview');
    previewContainer.innerHTML = `
        <div class="d-flex align-items-center text-center">
            <div style="width: 85px; flex: 0 0 85px;">
                <img src="/images/logo_dprd.png" alt="Logo" style="width: 78px;">
            </div>
            <div class="flex-grow-1">
                <div style="font-size: 11pt; font-weight: 700; letter-spacing: 0.05em; font-family: 'Times New Roman';">
                    PEMERINTAH KOTA YOGYAKARTA
                </div>
                <div style="font-size: 13pt; font-weight: 800; font-family: 'Times New Roman';">
                    ${title}
                </div>
                ${isDewan ? '' : `
                <div class="kop-javanese" style="font-family: 'Noto Sans Javanese', 'Times New Roman', serif; font-size: 11pt; font-weight: 600; margin: 1px 0 3px;">
                    ꦱꦼꦏꦿꦺꦠꦫꦶꦪꦠ꧀ ꦢꦥꦫꦢ
                </div>`}
                <div style="font-size: 8.5pt; font-family: 'Times New Roman'; line-height: 1.3;">
                    Jl. IPDA Tut Harsono No.43, Muja Muju, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55165
                </div>
                <div style="font-size: 8pt; font-family: 'Times New Roman';">
                    Telp. (0274) 540650 Fax. (0274)540651 &nbsp;|&nbsp; EMAIL: ${email}
                </div>
                <div style="font-size: 7.5pt; font-family: 'Times New Roman'; color: #333;">
                    HOTLINE SMS : 08122780001 &nbsp;|&nbsp; HOTLINE EMAIL : upik@jogjakota.go.id &nbsp;|&nbsp; WEBSITE : www.setwan.jogjakota.go.id
                </div>
            </div>
        </div>
        <div style="border-top: 3px solid #000; border-bottom: 1px solid #000; height: 3px; margin-top: 8px;"></div>
    `;
}

function handleKopFilePreview(event) {
    const file = event.target.files[0];
    if(!file) return;
    customKopFile = file;
    const objectUrl = URL.createObjectURL(file);
    renderCustomKopPreview(objectUrl);
}

function renderCustomKopPreview(imgSrc) {
    const previewContainer = document.getElementById('kopLivePreview');
    previewContainer.innerHTML = `
        <div class="text-center">
            <img src="${imgSrc}" alt="Kop Surat Kustom" style="max-width: 100%; max-height: 140px; object-fit: contain;">
        </div>
        <div style="border-top: 2px solid #000; margin-top: 10px;"></div>
    `;
}

async function onDivisionChange() {
    const division = document.getElementById('divisionSelect').value;
    document.getElementById('divisionBadge').innerText = division;
    const token = localStorage.getItem('token');

    // Auto update signatory based on division
    if(division.includes('Pimpinan')) {
        document.getElementById('signatoryTitle').value = 'Ketua DPRD Kota Yogyakarta';
        document.getElementById('signatoryName').value = 'F.X. Wisnu Sabdono Putro, S.H.';
        document.getElementById('signatoryNip').value = '-';
        selectKopType('dprd_dewan');
    } else {
        document.getElementById('signatoryTitle').value = 'Sekretaris DPRD Kota Yogyakarta';
        document.getElementById('signatoryName').value = 'Antonius Bambang Agung Adrijanto, S.I.';
        document.getElementById('signatoryNip').value = '19700815 199603 1 004';
    }

    generateAutoNumber();

    // Fetch dynamic hierarchy
    try {
        const response = await fetch('/api/letters/hierarchy/' + encodeURIComponent(division), {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        });
        if(response.ok) {
            const data = await response.json();
            currentHierarchy = data.hierarchy || [];
            renderHierarchyList(currentHierarchy);
        }
    } catch(err) {
        console.error(err);
    }
}

function renderHierarchyList(steps) {
    const container = document.getElementById('hierarchyContainer');
    if(!steps || steps.length === 0) {
        container.innerHTML = '<div class="alert alert-warning">Alur hierarki tidak ditemukan.</div>';
        return;
    }

    let html = '';
    steps.forEach(s => {
        let badgeClass = 'verifier';
        let badgeLabel = 'Verifikator';

        if(s.role_type === 'konseptor') {
            badgeClass = 'creator';
            badgeLabel = 'Konseptor (Anda)';
        } else if(s.role_type === 'penandatangan') {
            badgeClass = 'signatory';
            badgeLabel = 'ACC Akhir (Tanda Tangan)';
        }

        html += `
            <div class="hierarchy-step-card">
                <div class="step-number">${s.step_order}</div>
                <div class="step-info">
                    <p class="step-role-title">${escapeHtml(s.approver_title)}</p>
                    <p class="step-person-name">
                        <i class="fa-solid fa-user-tie me-1"></i> ${escapeHtml(s.approver_name)}
                        ${s.approver_nip && s.approver_nip !== '-' ? `<span class="ms-2 text-muted">(${s.approver_nip})</span>` : ''}
                    </p>
                </div>
                <div>
                    <span class="step-badge ${badgeClass}">${badgeLabel}</span>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
}

function generateAutoNumber() {
    const classification = document.getElementById('classificationCode').value || '005';
    const division = document.getElementById('divisionSelect').value;
    const isDewan = division.includes('Pimpinan');
    const agency = isDewan ? 'DPRD' : 'Setwan';
    const randomSeq = Math.floor(100 + Math.random() * 900);
    const romanMonths = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
    const curMonth = romanMonths[new Date().getMonth()];
    const curYear = new Date().getFullYear();

    const fullNum = `${classification}/${randomSeq}/${agency}/${curMonth}/${curYear}`;
    document.getElementById('letterNumber').value = fullNum;
}

function applyTemplate(key) {
    const t = availableTemplates[key];
    if(!t) return;

    document.getElementById('classificationCode').value = t.classification_code || '005';
    document.getElementById('letterType').value = t.type || 'undangan';
    document.getElementById('title').value = t.title || '';
    document.getElementById('urgency').value = t.urgency || 'Biasa';
    document.getElementById('attachment').value = t.attachment || '-';
    document.getElementById('recipient').value = t.recipient || '';
    document.getElementById('recipientAddress').value = t.recipient_address || 'di Tempat';
    document.getElementById('opening').value = t.opening || '';
    document.getElementById('letterContent').value = t.content || '';
    document.getElementById('closing').value = t.closing || '';
    document.getElementById('tembusan').value = t.tembusan || '';

    generateAutoNumber();
}

async function saveLetter(targetStatus = 'menunggu_acc') {
    const title = document.getElementById('title').value.trim();
    const recipient = document.getElementById('recipient').value.trim();
    const content = document.getElementById('letterContent').value.trim();
    const letterNumber = document.getElementById('letterNumber').value.trim();

    if(!title || !recipient || !content || !letterNumber) {
        NarasiSwal.fire({
            icon: 'warning',
            title: 'Formulir Belum Lengkap',
            text: 'Harap isi Nomor Surat, Perihal, Tujuan, dan Isi Surat sebelum menyimpan.'
        });
        return;
    }

    const token = localStorage.getItem('token');
    const formData = new FormData();

    formData.append('title', title);
    formData.append('letter_number', letterNumber);
    formData.append('classification_code', document.getElementById('classificationCode').value);
    formData.append('letter_type', document.getElementById('letterType').value);
    formData.append('division', document.getElementById('divisionSelect').value);
    formData.append('letter_date', document.getElementById('letterDate').value);
    formData.append('urgency', document.getElementById('urgency').value);
    formData.append('attachment', document.getElementById('attachment').value);
    formData.append('recipient', recipient);
    formData.append('recipient_address', document.getElementById('recipientAddress').value);
    formData.append('opening', document.getElementById('opening').value);
    formData.append('content', content);
    formData.append('closing', document.getElementById('closing').value);
    formData.append('tembusan', document.getElementById('tembusan').value);
    formData.append('signatory_title', document.getElementById('signatoryTitle').value);
    formData.append('signatory_name', document.getElementById('signatoryName').value);
    formData.append('signatory_nip', document.getElementById('signatoryNip').value);
    formData.append('status', targetStatus);

    const kopType = document.querySelector('input[name="kop_type"]:checked').value;
    formData.append('kop_type', kopType);

    if(kopType === 'custom' && customKopFile) {
        formData.append('kop_file', customKopFile);
    }

    // Append approvals hierarchy
    currentHierarchy.forEach((step, index) => {
        formData.append(`approvals[${index}][step_order]`, step.step_order);
        formData.append(`approvals[${index}][role_type]`, step.role_type);
        formData.append(`approvals[${index}][approver_title]`, step.approver_title);
        formData.append(`approvals[${index}][approver_name]`, step.approver_name);
        formData.append(`approvals[${index}][approver_nip]`, step.approver_nip || '');
        if (step.user_id) {
            formData.append(`approvals[${index}][user_id]`, step.user_id);
        }
    });

    try {
        NarasiSwal.fire({
            title: 'Menyimpan Surat...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        const response = await fetch('/api/letters', {
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            },
            body: formData
        });

        const result = await response.json();

        if(response.ok && result.success) {
            NarasiSwal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: result.message,
                timer: 1800,
                showConfirmButton: false
            });
            setTimeout(() => {
                window.location.href = '/letters/' + result.data.id;
            }, 1800);
        } else {
            NarasiSwal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan',
                text: result.message || 'Terjadi kesalahan saat memproses data.'
            });
        }
    } catch(err) {
        NarasiSwal.fire({
            icon: 'error',
            title: 'Kesalahan Sistem',
            text: err.message
        });
    }
}

function escapeHtml(text) {
    if(!text) return '';
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return text.toString().replace(/[&<>"']/g, m => map[m]);
}
</script>

@endsection
