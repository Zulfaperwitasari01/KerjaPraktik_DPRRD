@extends('layouts.app')

@section('title','Manajemen User')
@section('subtitle','Kelola akun pengguna sistem')

@section('content')

<div class="card content-card">

    <div class="card-body">

        <div class="page-header-row">

            <h3>
                <i class="fa-solid fa-users-gear me-2 text-success"></i>
                Data User
            </h3>

            <button
                id="btnAddUser"
                onclick="showCreateModal()"
                class="btn btn-success d-none">

                <i class="fa-solid fa-plus me-2"></i>
                Tambah User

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
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="120">Aksi</th>
                    </tr>

                </thead>

                <tbody id="userTable">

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

let users = [];

function getRoleBadge(role){

    const r = (role || '').toLowerCase();

    const cls =
        r === 'admin' ? 'admin'
        : r === 'pimpinan' ? 'pimpinan'
        : 'staff';

    return `<span class="badge badge-role ${cls}">${role}</span>`;

}

document.addEventListener('DOMContentLoaded', () => {

    let initialized = false;

    function initPage(){

        if(initialized){
            return;
        }

        initialized = true;

        if(canManageSystem()){
            document.getElementById('btnAddUser').classList.remove('d-none');
        } else {
            document.getElementById('staffReadOnlyLabel').classList.remove('d-none');
        }

        loadUsers();

    }

    document.addEventListener('narasi:auth-ready', initPage);

    if(getAuthUser()?.roles?.length){
        initPage();
    }

});

async function loadUsers(){

    const token =
        localStorage.getItem('token');

    try{

        const response =
            await fetch('/api/users',{

                headers:{

                    'Authorization':
                        'Bearer ' + token,

                    'Accept':
                        'application/json'

                }

            });

        const result =
            await response.json();

        users =
            result.data.data;

        renderTable();

    }
    catch(error){

        console.log(error);

    }

}

function renderTable(){

    const table =
        document.getElementById('userTable');

    table.innerHTML = '';

    if(users.length === 0){

        table.innerHTML = `
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <i class="fa-solid fa-users d-block"></i>
                        Belum ada user
                    </div>
                </td>
            </tr>
        `;

        return;

    }

    users.forEach(user => {

        const role =
            user.roles.length > 0
            ? user.roles[0].name
            : '-';

        table.innerHTML += `
            <tr>
                <td><strong>#${user.id}</strong></td>
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td>${getRoleBadge(role)}</td>
                <td>
                    ${canManageSystem() ? `
                    <div class="action-group">
                        <button
                            class="btn-action btn-action-edit"
                            title="Edit"
                            onclick="editUser(${user.id})">
                            <i class="fa-solid fa-pen"></i>
                        </button>
                        <button
                            class="btn-action btn-action-delete"
                            title="Hapus"
                            onclick="deleteUser(${user.id})">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                    ` : '<span class="text-secondary">—</span>'}
                </td>
            </tr>
        `;

    });

}

const userFormHtml = (data = {}) => `
    <div class="container-fluid text-start">
        <div class="row">
            <div class="col-md-6">
                <div class="modal-form-group">
                    <label>Nama Lengkap</label>
                    <input id="name" class="form-control"
                        placeholder="Masukkan nama lengkap"
                        value="${data.name || ''}">
                </div>
            </div>
            <div class="col-md-6">
                <div class="modal-form-group">
                    <label>Email</label>
                    <input id="email" type="email" class="form-control"
                        placeholder="Masukkan email"
                        value="${data.email || ''}">
                </div>
            </div>
        </div>
        ${!data.isEdit ? `
        <div class="row">
            <div class="col-md-6">
                <div class="modal-form-group">
                    <label>Password</label>
                    <input id="password" type="password" class="form-control"
                        placeholder="Password">
                </div>
            </div>
            <div class="col-md-6">
                <div class="modal-form-group">
                    <label>Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" class="form-control"
                        placeholder="Ulangi password">
                </div>
            </div>
        </div>
        ` : ''}
        <div class="modal-form-group">
            <label>Role User</label>
            <select id="role" class="form-select">
                <option value="admin" ${data.role === 'admin' ? 'selected' : ''}>Admin</option>
                <option value="pimpinan" ${data.role === 'pimpinan' ? 'selected' : ''}>Pimpinan</option>
                <option value="staff" ${data.role === 'staff' ? 'selected' : ''}>Staff</option>
            </select>
        </div>
    </div>
`;

async function showCreateModal(){

    const result =
        await NarasiSwal.fire({

            title: '<i class="fa-solid fa-user-plus me-2 text-success"></i> Tambah User',

            width: '680px',

            confirmButtonText: '<i class="fa-solid fa-check me-1"></i> Simpan',

            cancelButtonText: 'Batal',

            showCancelButton: true,

            html: userFormHtml()

        });

    if(!result.isConfirmed){
        return;
    }

    const token =
        localStorage.getItem('token');

    const response =
        await fetch('/api/users',{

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

                email:
                    document.getElementById('email').value,

                password:
                    document.getElementById('password').value,

                password_confirmation:
                    document.getElementById('password_confirmation').value,

                role:
                    document.getElementById('role').value

            })

        });

    const data =
        await response.json();

    if(response.ok){

        NarasiSwal.fire({
            icon:'success',
            title:'Berhasil',
            text: data.message
        });

        loadUsers();

    }
    else{

        NarasiSwal.fire({
            icon:'error',
            title:'Gagal',
            text: data.message || 'Terjadi kesalahan'
        });

    }

}

async function editUser(id){

    const user =
        users.find(u => u.id == id);

    const role =
        user.roles.length
        ? user.roles[0].name.toLowerCase()
        : 'staff';

    const result =
        await NarasiSwal.fire({

            title: '<i class="fa-solid fa-user-pen me-2 text-warning"></i> Edit User',

            width: '680px',

            confirmButtonText: '<i class="fa-solid fa-check me-1"></i> Simpan',

            cancelButtonText: 'Batal',

            showCancelButton: true,

            html: userFormHtml({
                name: user.name,
                email: user.email,
                role: role,
                isEdit: true
            })

        });

    if(!result.isConfirmed){
        return;
    }

    const token =
        localStorage.getItem('token');

    await fetch(`/api/users/${id}`,{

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

            email:
                document.getElementById('email').value,

            role:
                document.getElementById('role').value

        })

    });

    NarasiSwal.fire({
        icon:'success',
        title:'Berhasil',
        text:'User berhasil diperbarui'
    });

    loadUsers();

}

async function deleteUser(id){

    const confirm =
        await NarasiSwal.fire({

            title:'Hapus User?',

            text:'Data user akan dihapus permanen',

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
        await fetch(`/api/users/${id}`,{

            method:'DELETE',

            headers:{

                'Authorization':
                    'Bearer ' + token,

                'Accept':
                    'application/json'

            }

        });

    const data =
        await response.json();

    NarasiSwal.fire({
        icon:'success',
        title:'Berhasil',
        text: data.message
    });

    loadUsers();

}

</script>

@endsection
