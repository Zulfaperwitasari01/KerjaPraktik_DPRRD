@extends('layouts.app')

@section('title', 'Pembuat Surat & Tata Naskah Dinas')
@section('subtitle', 'Penyusunan surat dinas resmi, pengaturan kop surat, dan alur ACC berjenjang DPRD Kota Yogyakarta')

@section('content')

<style>
.stat-summary-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-bottom: 24px;
}

.stat-box {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    box-shadow: var(--shadow-sm);
    transition: transform 0.2s, box-shadow 0.2s;
}

.stat-box:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}

.stat-box-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.stat-box-icon.total { background: #e0f2fe; color: #0284c7; }
.stat-box-icon.pending { background: #fef3c7; color: #d97706; }
.stat-box-icon.approved { background: #dcfce7; color: #16a34a; }
.stat-box-icon.archived { background: #ede9fe; color: #7c3aed; }

.stat-box-info h4 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: 800;
    color: var(--text-primary);
}

.stat-box-info p {
    margin: 0;
    font-size: 0.8rem;
    color: var(--text-secondary);
    font-weight: 600;
}

.filter-card {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    padding: 16px 20px;
    margin-bottom: 20px;
}

.badge-acc-step {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    color: #334155;
    padding: 4px 10px;
    border-radius: 50px;
    font-size: 0.72rem;
    font-weight: 700;
}

.badge-status-draft { background: #f1f5f9; color: #64748b; }
.badge-status-menunggu_acc { background: #fef3c7; color: #b45309; }
.badge-status-disetujui { background: #dcfce7; color: #15803d; }
.badge-status-ditolak { background: #fee2e2; color: #b91c1c; }
.badge-status-diarsipkan { background: #ede9fe; color: #6d28d9; }
</style>

<!-- Stat Cards -->
<div class="stat-summary-row">
    <div class="stat-box">
        <div class="stat-box-icon total">
            <i class="fa-solid fa-file-signature"></i>
        </div>
        <div class="stat-box-info">
            <h4 id="statTotal">0</h4>
            <p>Total Surat Dibuat</p>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-box-icon pending">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div class="stat-box-info">
            <h4 id="statPending">0</h4>
            <p>Menunggu ACC Divisi</p>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-box-icon approved">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div class="stat-box-info">
            <h4 id="statApproved">0</h4>
            <p>Disetujui (Siap Diterbitkan)</p>
        </div>
    </div>
    <div class="stat-box">
        <div class="stat-box-icon archived">
            <i class="fa-solid fa-box-archive"></i>
        </div>
        <div class="stat-box-info">
            <h4 id="statArchived">0</h4>
            <p>Telah Masuk Arsip</p>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card content-card">
    <div class="card-body">
        
        <div class="page-header-row">
            <div>
                <h3 class="fw-bold mb-1">
                    <i class="fa-solid fa-envelopes-bulk me-2 text-success"></i>
                    Daftar Surat & Status Pengesahan
                </h3>
                <span class="text-secondary small">Alur terintegrasi Sekretariat & Anggota DPRD Kota Yogyakarta</span>
            </div>
            <div>
                <a href="/letters/create" class="btn btn-success">
                    <i class="fa-solid fa-feather me-2"></i>
                    Buat Surat Baru
                </a>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-card">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input
                            type="text"
                            id="searchKeyword"
                            class="form-control"
                            placeholder="Cari nomor, perihal, atau tujuan surat...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filterDivision" class="form-select">
                        <option value="">Semua Divisi DPRD</option>
                        <option value="Sub Bagian Umum dan Kepegawaian">Sub Bagian Umum dan Kepegawaian</option>
                        <option value="Sub Bagian Keuangan">Sub Bagian Keuangan</option>
                        <option value="Tim Kerja Perencanaan Evaluasi dan Pelaporan">Tim Perencanaan Evaluasi & Pelaporan</option>
                        <option value="Administrasi Umum">Administrasi Umum</option>
                        <option value="Pimpinan DPRD / Sekretariat Dewan">Pimpinan DPRD / Sekretariat Dewan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filterStatus" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu_acc">Menunggu ACC</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak / Perlu Revisi</option>
                        <option value="diarsipkan">Diarsipkan</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button id="btnResetFilter" class="btn btn-outline-secondary w-100">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Letters Table -->
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nomor & Jenis Surat</th>
                        <th>Perihal & Tujuan</th>
                        <th>Bagian / Divisi</th>
                        <th>Tanggal</th>
                        <th>Alur ACC & Status</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="lettersTableBody">
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <span class="text-secondary">
                                <i class="fa-solid fa-spinner fa-spin me-2"></i>
                                Memuat daftar surat...
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3" id="paginationWrapper">
            <div id="paginationInfo" class="small text-secondary"></div>
            <ul id="paginationList" class="pagination mb-0"></ul>
        </div>

    </div>
</div>

<script>
let currentPage = 1;

document.addEventListener('DOMContentLoaded', () => {
    loadLetters();

    document.getElementById('searchKeyword').addEventListener('input', debounce(() => {
        currentPage = 1;
        loadLetters();
    }, 400));

    document.getElementById('filterDivision').addEventListener('change', () => {
        currentPage = 1;
        loadLetters();
    });

    document.getElementById('filterStatus').addEventListener('change', () => {
        currentPage = 1;
        loadLetters();
    });

    document.getElementById('btnResetFilter').addEventListener('click', () => {
        document.getElementById('searchKeyword').value = '';
        document.getElementById('filterDivision').value = '';
        document.getElementById('filterStatus').value = '';
        currentPage = 1;
        loadLetters();
    });
});

async function loadLetters(page = 1) {
    currentPage = page;
    const token = localStorage.getItem('token');
    const q = document.getElementById('searchKeyword').value.trim();
    const division = document.getElementById('filterDivision').value;
    const status = document.getElementById('filterStatus').value;

    const url = new URL('/api/letters', window.location.origin);
    url.searchParams.set('page', page);
    if(q) url.searchParams.set('q', q);
    if(division) url.searchParams.set('division', division);
    if(status) url.searchParams.set('status', status);

    try {
        const response = await fetch(url.toString(), {
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            }
        });

        if(!response.ok) throw new Error('Gagal memuat data surat');

        const result = await response.json();
        const data = result.data.data || [];
        const meta = result.data;

        renderLettersTable(data, (page - 1) * meta.per_page);
        renderPagination(meta);
        updateStatistics(data);

    } catch (error) {
        console.error(error);
        document.getElementById('lettersTableBody').innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4 text-danger">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Gagal memuat surat. Silakan coba lagi.
                </td>
            </tr>
        `;
    }
}

function renderLettersTable(letters, offsetIndex) {
    const tbody = document.getElementById('lettersTableBody');

    if(letters.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="empty-state">
                    <i class="fa-solid fa-envelope-open-text d-block mb-3" style="font-size:2.5rem; opacity:0.3;"></i>
                    <h5 class="fw-bold mb-1">Belum Ada Surat</h5>
                    <p class="text-secondary small mb-3">Klik tombol "Buat Surat Baru" untuk mulai menyusun naskah dinas resmi DPRD.</p>
                    <a href="/letters/create" class="btn btn-sm btn-success">
                        <i class="fa-solid fa-plus me-1"></i> Buat Surat Sekarang
                    </a>
                </td>
            </tr>
        `;
        return;
    }

    const typeIcons = {
        'undangan': 'fa-envelope-open-text',
        'tugas': 'fa-briefcase',
        'nota_dinas': 'fa-note-sticky',
        'keputusan': 'fa-stamp',
        'biasa': 'fa-file-lines'
    };

    const statusLabels = {
        'draft': 'Draft',
        'menunggu_acc': 'Menunggu ACC',
        'disetujui': 'Disetujui',
        'ditolak': 'Perlu Revisi',
        'diarsipkan': 'Diarsipkan'
    };

    let html = '';
    letters.forEach((l, idx) => {
        const icon = typeIcons[l.letter_type] || 'fa-file-lines';
        const statusClass = `badge-status-${l.status}`;
        const statusLabel = statusLabels[l.status] || l.status;

        // Current approver label
        let approverText = '-';
        if(l.approvals && l.approvals.length > 0) {
            const current = l.approvals.find(a => a.step_order === l.current_step);
            if(current && l.status === 'menunggu_acc') {
                approverText = `<span class="badge-acc-step"><i class="fa-solid fa-user-clock text-warning"></i> ACC Tahap ${current.step_order}: ${current.approver_title}</span>`;
            } else if (l.status === 'disetujui' || l.status === 'diarsipkan') {
                approverText = `<span class="badge-acc-step text-success" style="background:#dcfce7; border-color:#86efac;"><i class="fa-solid fa-check-double"></i> Selesai Semua ACC (${l.total_steps} Tahap)</span>`;
            } else if (l.status === 'ditolak') {
                approverText = `<span class="badge-acc-step text-danger" style="background:#fee2e2; border-color:#fca5a5;"><i class="fa-solid fa-triangle-exclamation"></i> Revisi Diperlukan</span>`;
            } else {
                approverText = `<span class="text-secondary small">Konsep Surat</span>`;
            }
        }

        const dateFormatted = new Date(l.letter_date).toLocaleDateString('id-ID', {
            day: 'numeric', month: 'short', year: 'numeric'
        });

        html += `
            <tr>
                <td class="text-center fw-bold text-secondary">${offsetIndex + idx + 1}</td>
                <td>
                    <div class="fw-bold text-success">${escapeHtml(l.letter_number)}</div>
                    <span class="badge bg-light text-secondary border small mt-1">
                        <i class="fa-solid ${icon} me-1"></i> ${capitalize(l.letter_type.replace('_', ' '))}
                    </span>
                    <span class="badge bg-light text-secondary border small mt-1 ms-1">${escapeHtml(l.urgency || 'Biasa')}</span>
                </td>
                <td>
                    <div class="fw-bold" style="max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        ${escapeHtml(l.title)}
                    </div>
                    <div class="small text-secondary mt-1">
                        <i class="fa-solid fa-location-arrow me-1"></i> <strong>Kpd:</strong> ${escapeHtml(l.recipient).split('\n')[0]}
                    </div>
                </td>
                <td>
                    <div class="small fw-semibold text-secondary">
                        <i class="fa-solid fa-building-columns me-1 text-success"></i> ${escapeHtml(l.division)}
                    </div>
                    <div class="small text-muted mt-1">
                        Oleh: ${escapeHtml(l.user ? l.user.name : '-')}
                    </div>
                </td>
                <td class="small text-secondary">${dateFormatted}</td>
                <td>
                    <div class="mb-1">
                        <span class="badge ${statusClass}">${statusLabel}</span>
                    </div>
                    <div>${approverText}</div>
                </td>
                <td>
                    <div class="action-group justify-content-center">
                        <a href="/letters/${l.id}" class="btn-action btn-action-view" title="Lihat & ACC Surat">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <a href="/letters/${l.id}/print" target="_blank" class="btn-action btn-action-download" title="Cetak Naskah Dinas Resmi">
                            <i class="fa-solid fa-print"></i>
                        </a>
                        ${canDeleteLetter(l) ? `
                            <button onclick="confirmDeleteLetter(${l.id}, '${escapeHtml(l.letter_number)}')" class="btn-action btn-action-delete" title="Hapus Surat">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
}

function canDeleteLetter(letter) {
    const role = getUserRole();
    const user = getAuthUser();
    if(role === 'admin') return true;
    if(letter.user_id === user?.id && letter.status === 'draft') return true;
    return false;
}

function renderPagination(meta) {
    const info = document.getElementById('paginationInfo');
    const list = document.getElementById('paginationList');

    if(!meta || meta.total === 0) {
        info.innerText = '';
        list.innerHTML = '';
        return;
    }

    info.innerText = `Menampilkan ${meta.from || 0} - ${meta.to || 0} dari ${meta.total} surat`;

    let html = '';
    if(meta.prev_page_url) {
        html += `<li class="page-item"><button class="page-link" onclick="loadLetters(${meta.current_page - 1})"><i class="fa-solid fa-chevron-left"></i></button></li>`;
    }

    for(let i = 1; i <= meta.last_page; i++) {
        if(i === 1 || i === meta.last_page || (i >= meta.current_page - 2 && i <= meta.current_page + 2)) {
            html += `<li class="page-item ${i === meta.current_page ? 'active' : ''}">
                <button class="page-link" onclick="loadLetters(${i})">${i}</button>
            </li>`;
        } else if (i === meta.current_page - 3 || i === meta.current_page + 3) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }

    if(meta.next_page_url) {
        html += `<li class="page-item"><button class="page-link" onclick="loadLetters(${meta.current_page + 1})"><i class="fa-solid fa-chevron-right"></i></button></li>`;
    }

    list.innerHTML = html;
}

async function updateStatistics(letters) {
    // Quick counting from loaded dataset or query
    const total = letters.length;
    let pending = 0, approved = 0, archived = 0;
    letters.forEach(l => {
        if(l.status === 'menunggu_acc') pending++;
        if(l.status === 'disetujui') approved++;
        if(l.status === 'diarsipkan') archived++;
    });

    document.getElementById('statTotal').innerText = total;
    document.getElementById('statPending').innerText = pending;
    document.getElementById('statApproved').innerText = approved;
    document.getElementById('statArchived').innerText = archived;
}

function confirmDeleteLetter(id, letterNumber) {
    NarasiSwal.fire({
        title: 'Hapus Surat Ini?',
        html: `Apakah Anda yakin ingin menghapus surat <strong>${letterNumber}</strong>? Data yang dihapus tidak dapat dipulihkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626'
    }).then(async (result) => {
        if(result.isConfirmed) {
            const token = localStorage.getItem('token');
            try {
                const response = await fetch(`/api/letters/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                if(data.success) {
                    NarasiSwal.fire('Terhapus!', data.message, 'success');
                    loadLetters(currentPage);
                } else {
                    NarasiSwal.fire('Gagal', data.message, 'error');
                }
            } catch (error) {
                NarasiSwal.fire('Error', 'Terjadi kesalahan sistem saat menghapus.', 'error');
            }
        }
    });
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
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
