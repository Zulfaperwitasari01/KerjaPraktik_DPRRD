@extends('layouts.app')

@section('title', 'Manajemen Arsip')
@section('subtitle', 'Kelola dan cari dokumen arsip digital')

@section('content')

<style>
/* NARASI archive workspace — botanical editorial */
.archive-page .content-card, .content-card:has(.archive-division-card) {
    border: 1px solid #e5eae3 !important;
    border-radius: 22px !important;
    background: #fffdf8;
    box-shadow: 0 12px 34px rgba(39, 66, 48, .055) !important;
    overflow: hidden;
}
.content-card:has(.archive-division-card) > .card-body { padding: clamp(1.25rem, 3vw, 2rem); }
.content-card:has(.archive-division-card) h3 { color: #244b38; font-weight: 750; letter-spacing: -.035em; }
.content-card:has(.archive-division-card) .text-secondary { color: #788579 !important; }
.archive-division-card {
    border: 1px solid #e7ece5 !important; border-radius: 18px !important;
    background: linear-gradient(145deg, #fffefa, #f7f8f1);
    box-shadow: 0 5px 16px rgba(36,75,56,.035) !important;
    transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
}
.archive-division-card:hover { transform: translateY(-4px); border-color: #a9bea9 !important; box-shadow: 0 14px 28px rgba(36,75,56,.10) !important; }
.archive-division-card .card-body { padding: 1.55rem !important; }
.archive-division-card .rounded-3 { width: 52px !important; height: 52px !important; border-radius: 16px !important; background: #e8efe6 !important; color: #315b45 !important; }
.archive-division-card h5 { color: #294b38; font-size: 1.02rem; line-height: 1.5; letter-spacing: -.015em; }
.archive-division-card .small { color: #7b897c !important; }
.archive-toolbar { display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding:1.2rem 1.35rem; margin:1.1rem 0 1rem; border:1px solid #e7ece5; border-radius:16px; background:#f8faf5; }
.archive-toolbar .search-box { width:min(100%, 560px); }
.archive-toolbar .form-control { min-height:44px; border-radius:12px; border-color:#e0e7dd; background:#fff; }
.archive-toolbar .form-control:focus { border-color:#8ca88e; box-shadow:0 0 0 .2rem rgba(120,148,122,.14); }
.table-responsive { border:1px solid #e8ede6; border-radius:16px; background:#fff; }
.table-modern { min-width:850px; border-collapse:separate; border-spacing:0; }
.table-modern thead th { padding:15px 14px; background:#f3f6ef; color:#526756; border-bottom:1px solid #e4eae1; font-size:.72rem; font-weight:800; letter-spacing:.055em; text-transform:uppercase; white-space:nowrap; }
.table-modern tbody td { padding:15px 14px; color:#536257; border-bottom:1px solid #eff2ed; vertical-align:middle; font-size:.86rem; }
.table-modern tbody tr:last-child td { border-bottom:0; }
.table-modern tbody tr:hover { background:#fbfcf8; }
.table-modern tbody td strong { color:#294b38; font-weight:700; }
.table-modern .badge { border-radius:999px; padding:.45rem .7rem; font-size:.72rem; font-weight:700; }
.archive-back-link { border-radius:999px !important; border-color:#dce5d9 !important; color:#49664f !important; padding:.45rem .9rem !important; }
.archive-primary-btn { border:0 !important; border-radius:999px !important; padding:.72rem 1.1rem !important; background:#315b45 !important; box-shadow:0 6px 14px rgba(49,91,69,.15); }
.archive-primary-btn:hover { background:#244b38 !important; transform:translateY(-1px); }
@media(max-width:767px){ .content-card:has(.archive-division-card) > .card-body{padding:1rem;} .archive-toolbar{padding:1rem;} }
</style>

@php
    $selectedDivision = request('division');
    $selectedStatus = request('status');
    $divisions = [
        'Sub Bagian Umum dan Kepegawaian',
        'Sub Bagian Keuangan',
        'Tim Kerja Perencanaan Evaluasi dan Pelaporan',
        'Administrasi Umum',
    ];
    $statuses = [
        'aktif' => 'Surat Aktif',
        'tidak aktif' => 'Surat Tidak Aktif',
    ];
@endphp

@if(!$selectedStatus || !array_key_exists($selectedStatus, $statuses))
<div class="card content-card">
    <div class="card-body">
        <div class="page-header-row mb-2">
            <h3><i class="fa-solid fa-toggle-on me-2 text-success"></i>Pilih Jenis Surat</h3>
        </div>
        <p class="text-secondary mb-4">Pilih status surat terlebih dahulu, lalu pilih divisi tujuan arsip.</p>
        <div class="row g-3">
            @foreach($statuses as $statusKey => $statusLabel)
                <div class="col-md-6">
                    <a href="/archives?status={{ urlencode($statusKey) }}" class="text-decoration-none text-reset">
                        <div class="card h-100 border shadow-sm archive-division-card">
                            <div class="card-body p-4">
                                <div class="rounded-3 bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px">
                                    <i class="fa-solid {{ $statusKey === 'aktif' ? 'fa-check-circle' : 'fa-circle-xmark' }} fa-lg"></i>
                                </div>
                                <h5 class="fw-bold">{{ $statusLabel }}</h5>
                                <span class="small text-secondary">Lanjutkan ke pemilihan divisi <i class="fa-solid fa-arrow-right ms-1"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@elseif(!$selectedDivision || !in_array($selectedDivision, $divisions, true))
<div class="card content-card">
    <div class="card-body">
        <div class="page-header-row mb-2">
            <div>
                <a href="/archives" class="btn btn-sm btn-outline-secondary mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Kembali</a>
                <h3><i class="fa-solid fa-folder-open me-2 text-success"></i>{{ $statuses[$selectedStatus] }}</h3>
            </div>
        </div>
        <p class="text-secondary mb-4">Pilih divisi untuk arsip {{ strtolower($statuses[$selectedStatus]) }}.</p>
        <div class="row g-3">
            @foreach($divisions as $division)
                <div class="col-md-6 col-xl-3">
                    <a href="/archives?status={{ urlencode($selectedStatus) }}&division={{ urlencode($division) }}" class="text-decoration-none text-reset">
                        <div class="card h-100 border shadow-sm archive-division-card">
                            <div class="card-body p-4">
                                <div class="rounded-3 bg-success bg-opacity-10 text-success d-inline-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px">
                                    <i class="fa-solid {{ $loop->iteration === 1 ? 'fa-users' : ($loop->iteration === 2 ? 'fa-wallet' : ($loop->iteration === 3 ? 'fa-clipboard-list' : 'fa-folder')) }} fa-lg"></i>
                                </div>
                                <h5 class="fw-bold">{{ $division }}</h5>
                                <span class="small text-secondary">Lihat dan tambah arsip <i class="fa-solid fa-arrow-right ms-1"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@else
<div class="card content-card">
    <div class="card-body">
        <div class="page-header-row">
            <div>
                <a href="/archives?status={{ urlencode($selectedStatus) }}" class="btn btn-sm btn-outline-secondary mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Semua Divisi</a>
                <h3><i class="fa-solid fa-folder-open me-2 text-success"></i>{{ $selectedDivision }}</h3>
                <p class="text-secondary mb-0">Daftar arsip {{ strtolower($statuses[$selectedStatus]) }} pada divisi ini.</p>
            </div>
            <div class="d-flex gap-2">
                @if($selectedStatus === 'tidak aktif')
                    <button type="button" id="btnSearchArchive" class="btn btn-outline-primary"><i class="fa-solid fa-magnifying-glass me-2"></i>Cari Surat</button>
                @endif
                <a href="/archives/create?division={{ urlencode($selectedDivision) }}&status={{ urlencode($selectedStatus) }}" id="btnAddArchive" class="btn btn-success d-none"><i class="fa-solid fa-plus me-2"></i>Tambah Surat</a>
            </div>
        </div>
        <div class="archive-toolbar">
            <div>
                <div class="fw-bold" style="color:#315b45">Ruang Arsip</div>
                <small class="text-secondary">Temukan dan kelola dokumen dengan mudah</small>
            </div>
            <div class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input type="text" id="searchInput" class="form-control" placeholder="Cari nomor, judul, kategori, atau deskripsi..."></div>
        </div>
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead><tr><th>No</th><th>Nomor Arsip</th><th>Judul</th><th>Bagian</th><th>Status</th><th>Kategori</th><th>Tanggal Arsip</th><th>Uploader</th><th width="140">Aksi</th></tr></thead>
                <tbody id="archiveTable"><tr><td colspan="9" class="text-center py-4"><span class="text-secondary"><i class="fa-solid fa-spinner fa-spin me-2"></i>Memuat data...</span></td></tr></tbody>
            </table>
        </div>
    </div>
</div>
@endif

<script>

let archiveData = [];
const selectedDivision = @json($selectedDivision);
const selectedStatus = @json($selectedStatus);

document.addEventListener('DOMContentLoaded', () => {

    let initialized = false;

    function initPage(){

        if(initialized){
            return;
        }

        initialized = true;

        if (!selectedDivision) return;

        const addButton = document.getElementById('btnAddArchive');
        if(addButton && canUploadArchive()){
            addButton.classList.remove('d-none');
        }

        loadArchives();

    }

    document.addEventListener('narasi:auth-ready', initPage);

    if(getAuthUser()?.roles?.length){
        initPage();
    }

});

async function loadArchives(keyword = ''){

    const token =
        localStorage.getItem('token');

    try{

        let url = '/api/archives?division=' + encodeURIComponent(selectedDivision);
        if (selectedStatus) {
            url += '&status=' + encodeURIComponent(selectedStatus);
        }
        if (keyword.trim()) {
            url += '&q=' + encodeURIComponent(keyword.trim());
        }

        const response =
            await fetch(url,{

                headers:{

                    'Authorization':
                        'Bearer ' + token,

                    'Accept':
                        'application/json'

                }

            });

        const result =
            await response.json();

        archiveData =
            result.data.data;

        renderTable(archiveData);

    }
    catch(error){

        console.log(error);

        NarasiSwal.fire({
            icon:'error',
            title:'Error',
            text:'Gagal mengambil data arsip'
        });

    }

}

function renderTable(data){

    const table =
        document.getElementById('archiveTable');

    if(data.length === 0){

        table.innerHTML = `
            <tr>
                <td colspan="9">
                    <div class="empty-state">
                        <i class="fa-solid fa-folder-open d-block"></i>
                        Tidak ada data arsip
                    </div>
                </td>
            </tr>
        `;

        return;
    }

    table.innerHTML = '';

    data.forEach((item, index) => {

        table.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td><strong>${item.archive_number}</strong></td>
                <td>${item.title}</td>
                <td>${item.division ?? '-'}</td>
                <td>
                    <span class="badge ${item.status === 'aktif' ? 'bg-success' : 'bg-secondary'}">
                        ${item.status ?? 'aktif'}
                    </span>
                </td>
                <td>
                    <span class="badge bg-light text-dark">
                        ${item.category?.name ?? '-'}
                    </span>
                </td>
                <td>
                    ${new Date(item.archive_date)
                        .toLocaleDateString('id-ID',{
                            day:'2-digit',
                            month:'long',
                            year:'numeric'
                        })}
                </td>
                <td>${item.user?.name ?? '-'}</td>
                <td>
                    <div class="action-group">
                        <button
                            onclick="showDetail(${item.id})"
                            class="btn-action btn-action-view"
                            title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                        <button
                            onclick="downloadFile(${item.id})"
                            class="btn-action btn-action-download"
                            title="Download">
                            <i class="fa-solid fa-download"></i>
                        </button>
                        ${canDeleteArchive() ? `
                        <button
                            onclick="deleteArchive(${item.id})"
                            class="btn-action btn-action-delete"
                            title="Hapus">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                        ` : ''}
                    </div>
                </td>
            </tr>
        `;

    });

}

const searchInput = document.getElementById('searchInput');
if (searchInput) {
    searchInput.addEventListener('input', function(){
        loadArchives(this.value);
    });
}

const btnSearchArchive = document.getElementById('btnSearchArchive');
if (btnSearchArchive && searchInput) {
    btnSearchArchive.addEventListener('click', () => {
        searchInput.focus();
        searchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
}

async function showDetail(id){

    const token =
        localStorage.getItem('token');

    const response =
        await fetch(`/api/archives/${id}`,{

            headers:{
                'Authorization':
                    'Bearer ' + token,

                'Accept':
                    'application/json'
            }

        });

    const result =
        await response.json();

    const data =
        result.data;

    let previewHtml = '';

    if(data.file_path){

        const extension =
            data.file_path
                .split('.')
                .pop()
                .toLowerCase();

        if(extension === 'pdf'){

            try{

                const previewResponse =
                    await fetch(
                        `/api/archives/${id}/preview`,
                        {
                            headers:{
                                'Authorization':
                                    'Bearer ' + token
                            }
                        }
                    );

                if(previewResponse.ok){

                    const blob =
                        await previewResponse.blob();

                    const pdfUrl =
                        URL.createObjectURL(blob);

                    previewHtml = `
                        <div class="mt-4">
                            <label style="
                                display:block;
                                font-size:.75rem;
                                font-weight:700;
                                color:#64748b;
                                margin-bottom:10px;
                                text-transform:uppercase;
                            ">
                                Preview Dokumen
                            </label>

                            <iframe
                                src="${pdfUrl}"
                                style="
                                    width:100%;
                                    height:600px;
                                    border:1px solid #e2e8f0;
                                    border-radius:12px;
                                    background:#fff;
                                ">
                            </iframe>
                        </div>
                    `;

                }else{

                    previewHtml = `
                        <div class="alert alert-warning mt-3">
                            Preview PDF tidak dapat ditampilkan.
                        </div>
                    `;

                }

            }catch(error){

                console.error(error);

                previewHtml = `
                    <div class="alert alert-danger mt-3">
                        Gagal memuat preview PDF.
                    </div>
                `;

            }

        }else{

            previewHtml = `
                <div class="alert alert-info mt-3">
                    Preview hanya tersedia untuk file PDF.
                </div>
            `;

        }

    }

    NarasiSwal.fire({

        title: data.title,

        width: 1000,

        showConfirmButton: true,

        confirmButtonText:
            '<i class="fa-solid fa-xmark me-1"></i> Tutup',

        html: `
            <div class="text-start">

                <div class="detail-grid">

                    <div class="detail-item">
                        <label>Nomor Arsip</label>
                        <span>${data.archive_number}</span>
                    </div>

                    <div class="detail-item">
                        <label>Kategori</label>
                        <span>${data.category?.name ?? '-'}</span>
                    </div>

                    <div class="detail-item">
                        <label>Status Surat</label>
                        <span>
                            <span class="badge ${data.status === 'aktif' ? 'bg-success' : 'bg-secondary'}">
                                ${data.status ?? 'aktif'}
                            </span>
                        </span>
                    </div>

                    <div class="detail-item">
                        <label>Tanggal Arsip</label>
                        <span>
                            ${new Date(
                                data.archive_date
                            ).toLocaleDateString(
                                'id-ID',
                                {
                                    day:'2-digit',
                                    month:'long',
                                    year:'numeric'
                                }
                            )}
                        </span>
                    </div>

                    <div class="detail-item">
                        <label>Uploader</label>
                        <span>${data.user?.name ?? '-'}</span>
                    </div>

                </div>

                <div class="detail-description mt-3">

                    <label style="
                        display:block;
                        font-size:.75rem;
                        font-weight:700;
                        color:#64748b;
                        margin-bottom:8px;
                        text-transform:uppercase;
                    ">
                        Deskripsi
                    </label>

                    <p class="mb-0">
                        ${data.description ?? '-'}
                    </p>

                </div>

                ${previewHtml}

            </div>
        `

    });

}

async function downloadFile(id){

    const token =
        localStorage.getItem('token');

    try{

        const response =
            await fetch(
                `/api/archives/${id}/download`,
                {
                    headers:{
                        'Authorization':
                            'Bearer ' + token
                    }
                }
            );

        if(!response.ok){

            throw new Error(
                'Gagal download file'
            );

        }

        const blob =
            await response.blob();

        const url =
            window.URL.createObjectURL(blob);

        const a =
            document.createElement('a');

        a.href = url;

        a.download = '';

        document.body.appendChild(a);

        a.click();

        a.remove();

        window.URL.revokeObjectURL(url);

    }
    catch(error){

        NarasiSwal.fire({
            icon:'error',
            title:'Gagal',
            text:'File tidak dapat didownload'
        });

    }

}

async function deleteArchive(id){

    const confirm =
        await NarasiSwal.fire({

            title:'Hapus Arsip?',

            text:'Data tidak dapat dikembalikan setelah dihapus',

            icon:'warning',

            showCancelButton:true,

            confirmButtonText:'Ya, Hapus',

            cancelButtonText:'Batal',

            confirmButtonColor:'#dc2626'

        });

    if(!confirm.isConfirmed){
        return;
    }

    const token =
        localStorage.getItem('token');

    const response =
        await fetch(`/api/archives/${id}`,{

            method:'DELETE',

            headers:{

                'Authorization':
                    'Bearer ' + token,

                'Accept':
                    'application/json'

            }

        });

    const result =
        await response.json();

    NarasiSwal.fire({
        icon:'success',
        title:'Berhasil',
        text: result.message
    });

    loadArchives();

}

</script>

@endsection
