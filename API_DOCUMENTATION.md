# NARASI Backend API Documentation

## Overview
Backend untuk Sistem Manajemen Arsip Digital NARASI dengan fitur upload file, CRUD operations, dan role-based access control.

## Stack Teknologi
- Laravel 12.0
- PHP 8.2+
- SQLite / MySQL
- Spatie Laravel Permission
- Laravel Sanctum (Token Authentication)

## Setup & Installation

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- Node.js (untuk build assets)

### Installation Steps

1. **Clone Repository**
```bash
git clone <repo-url>
cd backend
```

2. **Install Dependencies**
```bash
composer install
npm install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database Migration**
```bash
php artisan migrate
php artisan db:seed
```

5. **Run Development Server**
```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

## Roles & Permissions

### Available Roles
1. **admin** - Akses penuh ke semua fitur
2. **pimpinan** - Bisa melihat dan membuat disposisi
3. **staff** - Bisa membuat dan upload arsip

### Default Users (dari seeder)
- **Admin**: admin@narasi.com / admin123456
- **Pimpinan**: pimpinan@narasi.com / pimpinan123456
- **Staff**: staff1@narasi.com / staff123456 (dan staff2, staff3)

## API Endpoints

### Authentication

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@narasi.com",
  "password": "admin123456"
}
```

**Response:**
```json
{
  "token": "1|abc123...",
  "user": {
    "id": 1,
    "name": "Administrator",
    "email": "admin@narasi.com",
    "roles": [
      {
        "id": 1,
        "name": "admin"
      }
    ]
  }
}
```

#### Logout
```http
POST /api/auth/logout
Authorization: Bearer {token}
```

---

### Users Management

#### Get All Users
```http
GET /api/users
```

#### Get Current User
```http
GET /api/users/me
Authorization: Bearer {token}
```

#### Create User
```http
POST /api/users
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "New User",
  "email": "newuser@narasi.com",
  "password": "password123",
  "password_confirmation": "password123",
  "role": "staff"
}
```

#### Update User
```http
PUT /api/users/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Name",
  "email": "updated@narasi.com",
  "role": "pimpinan"
}
```

#### Update Profile
```http
PUT /api/users/me/profile
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "My Name",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

#### Delete User
```http
DELETE /api/users/{id}
Authorization: Bearer {token}
```

---

### Categories

#### Get All Categories
```http
GET /api/categories
```

#### Get Category with Archives
```http
GET /api/categories/{id}
```

#### Create Category
```http
POST /api/categories
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Kategori Baru",
  "description": "Deskripsi kategori"
}
```

#### Update Category
```http
PUT /api/categories/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Updated Name",
  "description": "Updated description"
}
```

#### Delete Category
```http
DELETE /api/categories/{id}
Authorization: Bearer {token}
```

**Default Categories (seeded):**
- Surat Masuk
- Surat Keluar
- Laporan
- Arsip Statis
- Arsip Dinamis
- Lainnya

---

### Archives (File Upload - Main Feature)

#### Get All Archives
```http
GET /api/archives?page=1
```

#### Get Archive Detail
```http
GET /api/archives/{id}
```

#### Search Archives
```http
GET /api/archives/search?q=surat masuk
```

#### Get Archives by Category
```http
GET /api/archives/category/{categoryId}
```

#### Upload Archive File ⭐ (MAIN FEATURE)
```http
POST /api/archives
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "archive_number": "ARS-2026-001",
  "title": "Surat Penting",
  "description": "Surat penting dari kantor pusat",
  "category_id": 1,
  "archive_date": "2026-06-21",
  "file": <binary file data>
}
```

**Supported File Types:**
- pdf, doc, docx, xls, xlsx, zip, jpg, jpeg, png

**Maximum File Size:** 10 MB

**Response:**
```json
{
  "success": true,
  "message": "Archive berhasil dibuat",
  "data": {
    "id": 1,
    "archive_number": "ARS-2026-001",
    "title": "Surat Penting",
    "description": "Surat penting dari kantor pusat",
    "file_path": "archives/surat-penting_1718976000_abc123.pdf",
    "archive_date": "2026-06-21",
    "category_id": 1,
    "user_id": 1,
    "created_at": "2026-06-21T10:00:00Z",
    "updated_at": "2026-06-21T10:00:00Z",
    "category": {...},
    "user": {...}
  }
}
```

#### Update Archive
```http
POST /api/archives/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "title": "Updated Title",
  "description": "Updated description",
  "file": <optional new file>
}
```

#### Download File
```http
GET /api/archives/{id}/download
Authorization: Bearer {token}
```

#### Delete Archive
```http
DELETE /api/archives/{id}
Authorization: Bearer {token}
```

---

### Dispositions

#### Get All Dispositions
```http
GET /api/dispositions
Authorization: Bearer {token}
```

#### Get Dispositions by Archive
```http
GET /api/dispositions/archive/{archiveId}
Authorization: Bearer {token}
```

#### Create Disposition
```http
POST /api/dispositions
Authorization: Bearer {token}
Content-Type: application/json

{
  "archive_id": 1,
  "description": "Disposisi pengerjaan dokumen",
  "disposition_date": "2026-06-21"
}
```

#### Update Disposition
```http
PUT /api/dispositions/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "description": "Updated description",
  "disposition_date": "2026-06-22"
}
```

#### Delete Disposition
```http
DELETE /api/dispositions/{id}
Authorization: Bearer {token}
```

---

### Activity Logs

#### Get All Logs
```http
GET /api/logs
Authorization: Bearer {token}
```

#### Get User Logs
```http
GET /api/logs/user/{userId}
Authorization: Bearer {token}
```

---

## File Storage Structure

```
storage/
├── app/
│   ├── private/          # Private files (archives)
│   │   └── archives/     # Uploaded archive files
│   └── public/           # Public files
└── logs/                 # Application logs
```

File yang diupload tersimpan di: `storage/app/private/archives/`

---

## Error Handling

### Common Error Responses

#### 401 Unauthorized
```json
{
  "message": "Unauthenticated"
}
```

#### 403 Forbidden
```json
{
  "message": "Unauthorized action"
}
```

#### 422 Validation Error
```json
{
  "message": "The email field is required",
  "errors": {
    "email": ["The email field is required"]
  }
}
```

#### 404 Not Found
```json
{
  "success": false,
  "message": "Resource not found"
}
```

---

## Best Practices

1. **Always Include Authorization Header**
   - Gunakan token dari login response
   - Format: `Authorization: Bearer {token}`

2. **File Upload Tips**
   - Gunakan form-data untuk upload
   - Jangan lupa `archive_number` harus unique
   - Pastikan format tanggal: YYYY-MM-DD

3. **Pagination**
   - Default 15 items per page
   - Gunakan `?page=1` untuk pagination

4. **Search**
   - Search mencari di title, archive_number, dan description
   - Gunakan `?q=keyword` untuk search

---

## Database Schema Highlights

### Letters (Pembuat Surat & Alur ACC Divisi DPRD) ⭐ NEW FEATURE

#### Get All Letters
```http
GET /api/letters?page=1&status=menunggu_acc&division=Bagian%20Persidangan&q=undangan
Authorization: Bearer {token}
```

#### Get Letter Options & DPRD Profile
```http
GET /api/letters/options
Authorization: Bearer {token}
```

#### Get Approval Hierarchy by Division
```http
GET /api/letters/hierarchy/{division}
Authorization: Bearer {token}
```

#### Create Letter (with optional Kop upload & auto ACC)
```http
POST /api/letters
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
  "title": "Undangan Rapat Kerja Komisi",
  "letter_type": "undangan",
  "division": "Bagian Persidangan dan Perundang-undangan",
  "letter_date": "2026-11-25",
  "urgency": "Penting",
  "attachment": "1 Berkas",
  "recipient": "Yth. Pimpinan Komisi B DPRD Kota Yogyakarta",
  "recipient_address": "di Yogyakarta",
  "opening": "Mengharap kehadiran Bapak/Ibu pada:",
  "content": "Rincian acara rapat kerja...",
  "closing": "Demikian disampaikan.",
  "kop_type": "default", // default | dprd_dewan | custom
  "kop_file": (binary image, optional if custom),
  "status": "menunggu_acc"
}
```

#### Get Letter Detail
```http
GET /api/letters/{id}
Authorization: Bearer {token}
```

#### Approve / ACC Step
```http
POST /api/letters/{id}/approve
Authorization: Bearer {token}
Content-Type: application/json

{
  "notes": "Telah diperiksa dan disetujui (ACC)."
}
```

#### Reject / Request Revision
```http
POST /api/letters/{id}/reject
Authorization: Bearer {token}
Content-Type: application/json

{
  "notes": "Format lampiran dan tanggal harap diperbaiki."
}
```

#### One-Click Convert to Archive
```http
POST /api/letters/{id}/archive
Authorization: Bearer {token}
```

---

### Archives Table
- `archive_number` (unique)
- `title`
- `description`
- `file_path` (lokasi file di storage)
- `archive_date`
- `category_id` (FK)
- `user_id` (FK - pembuat)

### Dispositions Table
- `archive_id` (FK)
- `user_id` (FK - penanggungjawab)
- `description`
- `disposition_date`
- `status` (pending, approved, rejected)

### Activity Logs Table
- `user_id` (FK)
- `action` (login, upload, delete, dll)
- `description`
- `archive_id` (FK - optional)

---

## Development Notes

### Running Tests
```bash
php artisan test
```

### Clear Cache
```bash
php artisan cache:clear
```

### Create Backup
```bash
php artisan db:seed
```

### View Logs
```bash
tail -f storage/logs/laravel.log
```

---

## Support & Troubleshooting

### Issue: File upload gagal
- Pastikan folder `storage/app/private/archives/` ada dan writable
- Check permission: `chmod -R 775 storage/`

### Issue: Database error saat migrate
- Clear cache: `php artisan cache:clear`
- Rollback: `php artisan migrate:rollback`
- Retry: `php artisan migrate`

### Issue: Token invalid
- Login ulang dan dapatkan token baru
- Token tidak ada expire time di production setup ini

---

**Last Updated:** 2026-06-21
**Version:** 1.0.0
