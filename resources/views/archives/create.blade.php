@extends('layouts.app')

@php
    $divisions = ['Sub Bagian Umum dan Kepegawaian', 'Sub Bagian Keuangan', 'Tim Kerja Perencanaan Evaluasi dan Pelaporan', 'Administrasi Umum'];
    $selectedDivision = request('division', 'Sub Bagian Umum dan Kepegawaian');
    $selectedStatus = request('status', 'aktif');
@endphp
@section('title', 'Tambah Arsip')
@section('subtitle', 'Unggah dokumen arsip baru ke sistem')

@section('content')

<div class="card content-card">

    <div class="card-body">

        @if(!$selectedStatus || !in_array($selectedStatus, ['aktif', 'tidak aktif'], true))
            <div class="alert alert-warning">
                Pilih status surat terlebih dahulu. <a href="/archives">Kembali ke pilihan status</a>.
            </div>
        @else

        <form id="archiveForm" enctype="multipart/form-data">

            @if(in_array($selectedDivision, $divisions, true))
            <div class="alert alert-success mb-4"><i class="fa-solid fa-folder me-2"></i><strong>Bagian:</strong> {{ $selectedDivision }}</div>
            @else
            <div class="alert alert-warning">Pilih bagian arsip terlebih dahulu. <a href="/archives?status={{ urlencode($selectedStatus) }}">Kembali ke pilihan divisi</a>.</div>
            @endif

            <div class="alert alert-info mb-4"><i class="fa-solid fa-toggle-on me-2"></i><strong>Status Surat:</strong> {{ $selectedStatus === 'aktif' ? 'Surat Aktif' : 'Surat Tidak Aktif' }}</div>

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label">
                        <i class="fa-solid fa-hashtag me-1 text-secondary"></i>
                        Nomor Arsip
                    </label>

                    <input
                        type="text"
                        id="archive_number"
                        class="form-control"
                        placeholder="Contoh: ARS/001/2026"
                        required>

                </div>

                <div class="col-md-6">

                    <label class="form-label">
                        <i class="fa-solid fa-calendar me-1 text-secondary"></i>
                        Tanggal Arsip
                    </label>

                    <input
                        type="date"
                        id="archive_date"
                        class="form-control"
                        required>
                    <div id="retentionBadge" class="small mt-2 text-muted">
                        <i class="fa-solid fa-circle-info me-1"></i> Surat bertanggal lebih dari 2 tahun lalu otomatis diklasifikasikan sebagai <strong>Arsip Tidak Aktif</strong>.
                    </div>

                </div>

                <div class="col-12">

                    <label class="form-label">
                        <i class="fa-solid fa-heading me-1 text-secondary"></i>
                        Judul Arsip
                    </label>

                    <input
                        type="text"
                        id="title"
                        class="form-control"
                        placeholder="Masukkan judul arsip"
                        required>

                </div>

                <div class="col-md-6">

                    <label class="form-label">
                        <i class="fa-solid fa-tags me-1 text-secondary"></i>
                        Kategori
                    </label>

                    <select
                        id="category_id"
                        class="form-select"
                        required>

                        <option value="">
                            Pilih Kategori
                        </option>

                    </select>

                </div>

                <div class="col-12">

                    <label class="form-label">
                        <i class="fa-solid fa-align-left me-1 text-secondary"></i>
                        Deskripsi
                    </label>

                    <textarea
                        id="description"
                        rows="4"
                        class="form-control"
                        placeholder="Deskripsi arsip (opsional)"></textarea>

                </div>

                <div class="col-12">

                    <label class="form-label">
                        <i class="fa-solid fa-file-arrow-up me-1 text-secondary"></i>
                        Upload File
                    </label>

                    <input
                        type="file"
                        id="file"
                        class="form-control"
                        required>

                    <small class="text-muted mt-1 d-block">

                        Format: PDF, DOC, DOCX, XLS, XLSX, ZIP, JPG, PNG
                        &mdash; Maks. 10 MB

                    </small>

                </div>

            </div>

            <div class="d-flex gap-2 mt-4 pt-3 border-top">

                <button
                    type="submit"
                    class="btn btn-success">

                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Simpan Arsip

                </button>

                <a
                    href="/archives?division={{ urlencode($selectedDivision ?? '') }}&status={{ urlencode($selectedStatus ?? '') }}"
                    class="btn btn-secondary">

                    <i class="fa-solid fa-arrow-left me-2"></i>
                    Kembali

                </a>

            </div>

        </form>

        @endif

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', () => {

    let initialized = false;

    function initPage(){

        if(initialized){
            return;
        }

        initialized = true;

        if(!canUploadArchive()){

            NarasiSwal.fire({
                icon: 'warning',
                title: 'Akses Ditolak',
                text: 'Anda tidak memiliki izin untuk mengunggah arsip.'
            }).then(() => {
                window.location.href = '/archives?division=' + encodeURIComponent(division);
            });

            return;

        }

        loadCategories();

        const dateInput = document.getElementById('archive_date');
        if (dateInput) {
            dateInput.addEventListener('change', function() {
                const val = this.value;
                const badge = document.getElementById('retentionBadge');
                if (!val || !badge) return;
                const twoYearsAgo = new Date();
                twoYearsAgo.setFullYear(twoYearsAgo.getFullYear() - 2);
                if (new Date(val) <= twoYearsAgo) {
                    badge.innerHTML = '<span class="badge bg-secondary p-2"><i class="fa-solid fa-box-archive me-1"></i> Terdeteksi > 2 Tahun: Otomatis Disimpan sebagai Arsip Tidak Aktif (Inaktif)</span>';
                } else {
                    badge.innerHTML = '<span class="badge bg-success p-2"><i class="fa-solid fa-check-circle me-1"></i> Terdeteksi <= 2 Tahun: Disimpan sebagai Arsip Aktif</span>';
                }
            });
        }
    }

    document.addEventListener('narasi:auth-ready', initPage);

    if(getAuthUser()?.roles?.length){
        initPage();
    }

});

async function loadCategories(){

    const token =
        localStorage.getItem('token');

    try{

        const response =
            await fetch('/api/categories',{

                headers:{

                    'Authorization':
                        'Bearer ' + token,

                    'Accept':
                        'application/json'

                }

            });

        const result =
            await response.json();

        const select =
            document.getElementById('category_id');

        result.data.data.forEach(category => {

            select.innerHTML += `
                <option value="${category.id}">
                    ${category.name}
                </option>
            `;

        });

    }
    catch(error){

        console.log(error);

    }

}

document
.getElementById('archiveForm')
.addEventListener('submit', async function(e){

    e.preventDefault();

    const token =
        localStorage.getItem('token');

    const formData =
        new FormData();

    const division = @json($selectedDivision);
    if (!division) {
        NarasiSwal.fire({icon:'warning', title:'Bagian belum dipilih', text:'Silakan pilih bagian arsip terlebih dahulu.'});
        return;
    }
    formData.append('division', division);

    formData.append(
        'archive_number',
        document.getElementById('archive_number').value
    );

    formData.append(
        'title',
        document.getElementById('title').value
    );

    formData.append(
        'description',
        document.getElementById('description').value
    );

    formData.append(
        'category_id',
        document.getElementById('category_id').value
    );

    const archiveDateVal = document.getElementById('archive_date').value;
    const twoYearsAgo = new Date();
    twoYearsAgo.setFullYear(twoYearsAgo.getFullYear() - 2);
    const isInactive = archiveDateVal && (new Date(archiveDateVal) <= twoYearsAgo);
    formData.append('status', isInactive ? 'tidak aktif' : 'aktif');

    formData.append(
        'archive_date',
        archiveDateVal
    );

    formData.append(
        'file',
        document.getElementById('file').files[0]
    );

    try{

        const response =
            await fetch('/api/archives',{

                method:'POST',

                headers:{

                    'Authorization':
                        'Bearer ' + token,

                    'Accept':
                        'application/json'

                },

                body: formData

            });

        const result =
            await response.json();

        if(response.ok){

            await NarasiSwal.fire({
                icon:'success',
                title:'Berhasil',
                text: result.message
            });

            window.location.href = '/archives?division=' + encodeURIComponent(division);

        }
        else{

            NarasiSwal.fire({
                icon:'error',
                title:'Gagal',
                text: result.message ?? 'Terjadi kesalahan'
            });

        }

    }
    catch(error){

        console.log(error);

        NarasiSwal.fire({
            icon:'error',
            title:'Error',
            text:'Gagal terhubung ke server'
        });

    }

});

</script>

@endsection
