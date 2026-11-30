@extends('layouts.app')

@section('title','Manajemen Kategori')
@section('subtitle','Kelola kategori arsip dokumen')

@section('content')

<div class="card content-card">

    <div class="card-body">

        <div class="page-header-row">

            <h3>
                <i class="fa-solid fa-tags me-2 text-success"></i>
                Data Kategori
            </h3>

            <button
                id="btnAddCategory"
                class="btn btn-success d-none"
                onclick="showCreateModal()">

                <i class="fa-solid fa-plus me-2"></i>
                Tambah Kategori

            </button>

            <span id="staffReadOnlyLabel" class="read-only-badge d-none">
                <i class="fa-solid fa-lock"></i>
                Hanya Lihat
            </span>

        </div>

        <div class="table-responsive">

            <table class="table table-modern mb-0">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Total Arsip</th>
                        <th width="120">Aksi</th>
                    </tr>

                </thead>

                <tbody id="categoryTable">

                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <span class="text-secondary">
                                <i class="fa-solid fa-spinner fa-spin me-2"></i>
                                Memuat data...
                            </span>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

let categories = [];

const categoryFormHtml = (data = {}) => `
    <div class="text-start">
        <div class="modal-form-group">
            <label>Nama Kategori</label>
            <input id="name" class="form-control"
                placeholder="Contoh: Surat Masuk"
                value="${data.name || ''}">
        </div>
        <div class="modal-form-group">
            <label>Deskripsi</label>
            <textarea id="description" class="form-control" rows="3"
                placeholder="Deskripsi kategori (opsional)">${data.description || ''}</textarea>
        </div>
    </div>
`;

document.addEventListener('DOMContentLoaded', () => {

    let initialized = false;

    function initPage(){

        if(initialized){
            return;
        }

        initialized = true;

        if(canManageSystem()){
            document.getElementById('btnAddCategory').classList.remove('d-none');
        } else {
            document.getElementById('staffReadOnlyLabel').classList.remove('d-none');
        }

        loadCategories();

    }

    document.addEventListener('narasi:auth-ready', initPage);

    if(getAuthUser()?.roles?.length){
        initPage();
    }

});

async function loadCategories(){

    const token =
        localStorage.getItem('token');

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

    categories =
        result.data.data;

    renderTable();

}

function renderTable(){

    const table =
        document.getElementById('categoryTable');

    table.innerHTML = '';

    if(categories.length === 0){

        table.innerHTML = `
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <i class="fa-solid fa-tags d-block"></i>
                        Belum ada kategori
                    </div>
                </td>
            </tr>
        `;

        return;

    }

    categories.forEach(category => {

        table.innerHTML += `
            <tr>
                <td><strong>#${category.id}</strong></td>
                <td>${category.name}</td>
                <td>${category.description ?? '-'}</td>
                <td>
                    <span class="badge bg-light text-dark">
                        ${category.archives_count} arsip
                    </span>
                </td>
                <td>
                    ${canManageSystem() ? `
                    <div class="action-group">
                        <button
                            class="btn-action btn-action-edit"
                            title="Edit"
                            onclick="editCategory(${category.id})">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button
                            class="btn-action btn-action-delete"
                            title="Hapus"
                            onclick="deleteCategory(${category.id})">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                    ` : '<span class="text-secondary">—</span>'}
                </td>
            </tr>
        `;

    });

}

async function showCreateModal(){

    const result =
        await NarasiSwal.fire({

            title: '<i class="fa-solid fa-tag me-2 text-success"></i> Tambah Kategori',

            confirmButtonText: '<i class="fa-solid fa-check me-1"></i> Simpan',

            cancelButtonText: 'Batal',

            showCancelButton: true,

            html: categoryFormHtml()

        });

    if(!result.isConfirmed){
        return;
    }

    const token =
        localStorage.getItem('token');

    try{

        const response =
            await fetch('/api/categories',{

                method:'POST',

                headers:{

                    'Authorization':
                        'Bearer ' + token,

                    'Accept':
                        'application/json',

                    'Content-Type':
                        'application/json'

                },

                body:JSON.stringify({

                    name:
                        document.getElementById('name').value,

                    description:
                        document.getElementById('description').value

                })

            });

        const data =
            await response.json();

        if(response.ok){

            NarasiSwal.fire({
                icon:'success',
                title:'Berhasil',
                text:'Kategori berhasil ditambahkan'
            });

            loadCategories();

        }else{

            NarasiSwal.fire({
                icon:'error',
                title:'Gagal',
                text: data.message ?? 'Terjadi kesalahan'
            });

        }

    }catch(error){

        console.error(error);

        NarasiSwal.fire({
            icon:'error',
            title:'Error',
            text: error.message
        });

    }

}

async function editCategory(id){

    const item =
        categories.find(c => c.id == id);

    const result =
        await NarasiSwal.fire({

            title: '<i class="fa-solid fa-pen me-2 text-warning"></i> Edit Kategori',

            confirmButtonText: '<i class="fa-solid fa-check me-1"></i> Simpan',

            cancelButtonText: 'Batal',

            showCancelButton: true,

            html: categoryFormHtml({
                name: item.name,
                description: item.description
            })

        });

    if(!result.isConfirmed){
        return;
    }

    const token =
        localStorage.getItem('token');

    await fetch(`/api/categories/${id}`,{

        method:'PUT',

        headers:{

            'Authorization':
                'Bearer ' + token,

            'Accept':
                'application/json',

            'Content-Type':
                'application/json'

        },

        body:JSON.stringify({

            name:
                document.getElementById('name').value,

            description:
                document.getElementById('description').value

        })

    });

    NarasiSwal.fire({
        icon:'success',
        title:'Berhasil',
        text:'Kategori berhasil diperbarui'
    });

    loadCategories();

}

async function deleteCategory(id){

    const confirm =
        await NarasiSwal.fire({

            title:'Hapus Kategori?',

            text:'Kategori yang masih memiliki arsip tidak dapat dihapus',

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

    await fetch(`/api/categories/${id}`,{

        method:'DELETE',

        headers:{

            'Authorization':
                'Bearer ' + token,

            'Accept':
                'application/json'

        }

    });

    NarasiSwal.fire({
        icon:'success',
        title:'Berhasil',
        text:'Kategori berhasil dihapus'
    });

    loadCategories();

}

</script>

@endsection
