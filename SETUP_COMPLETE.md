# Setup Lengkap Backend NARASI

## Langkah 1: Preparasi Database

```bash
# Jika menggunakan SQLite
touch database/database.sqlite

# Atau edit .env untuk MySQL
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=narasi
# DB_USERNAME=root
# DB_PASSWORD=
```

## Langkah 2: Run Migration

```bash
# Jalankan semua migrations
php artisan migrate

# Jika error, rollback dulu
php artisan migrate:rollback
php artisan migrate
```

## Langkah 3: Seed Database

```bash
# Seed roles, users, dan categories
php artisan db:seed

# Atau seed spesifik
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=CategorySeeder
```

## Langkah 4: Setup File Storage

```bash
# Buat direktori penyimpanan jika belum ada
mkdir -p storage/app/private/archives
mkdir -p storage/app/public

# Set permission
chmod -R 775 storage/
chmod -R 775 bootstrap/cache
```

## Langkah 5: Run Development Server

```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Queue listener (optional)
php artisan queue:listen

# Terminal 3 - Build assets
npm run dev
```

## Langkah 6: Verify Setup

```bash
# Test API
curl http://localhost:8000/api/test

# Response should be:
# {"message":"API Working"}
```

## Langkah 7: Login & Test Upload

```bash
# Login dengan admin
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@narasi.com",
    "password": "admin123456"
  }'

# Response akan memberikan token, copy untuk testing
```

## Langkah 8: Test Upload File

```bash
# Ganti TOKEN dengan token dari login
TOKEN="your_token_here"

curl -X POST http://localhost:8000/api/archives \
  -H "Authorization: Bearer $TOKEN" \
  -F "archive_number=ARS-2026-001" \
  -F "title=Test Archive" \
  -F "description=Test upload file" \
  -F "category_id=1" \
  -F "archive_date=2026-06-21" \
  -F "file=@/path/to/your/file.pdf"
```

## Langkah 9: Git Commit & Push

```bash
# Add semua file
git add .

# Commit dengan pesan deskriptif
git commit -m "feat: complete backend setup with file upload capability

- 3 roles: admin, pimpinan, staff
- File upload support: pdf, doc, docx, xls, xlsx, zip, jpg, jpeg, png
- Max 10MB file size
- Full CRUD operations for archives, categories, dispositions
- Authorization policies
- Database migrations and seeders"

# Push ke repository
git push origin main
```

## Troubleshooting

### 1. Error: SQLSTATE[HY000]: General error: 1 table archive_histories not found

**Solusi:**
```bash
php artisan migrate:rollback
php artisan migrate
```

### 2. Error: The key path "storage/oauth-public.key" does not exist

**Solusi:**
```bash
php artisan passport:install
# atau jika menggunakan sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

### 3. Error: File system disk [private] does not exist

**Solusi:**
- Edit config/filesystems.php
- Pastikan 'private' disk sudah dikonfigurasi
- Check apakah sudah di-run: `php artisan config:cache`

### 4. Permission denied pada storage folder

**Solusi:**
```bash
sudo chmod -R 775 storage/
sudo chown -R www-data:www-data storage/
```

### 5. Token tidak bekerja

**Solusi:**
- Pastikan middleware 'auth:sanctum' terpasang
- Regenerate key: `php artisan key:generate`
- Clear cache: `php artisan cache:clear`

## Seeder Data

### Users yang dibuat:
- admin@narasi.com (Role: admin)
- pimpinan@narasi.com (Role: pimpinan)
- staff1@narasi.com (Role: staff)
- staff2@narasi.com (Role: staff)
- staff3@narasi.com (Role: staff)

Semua password: `123456` (sesuaikan dengan AdminSeeder.php)

### Categories yang dibuat:
1. Surat Masuk
2. Surat Keluar
3. Laporan
4. Arsip Statis
5. Arsip Dinamis
6. Lainnya

## Testing dengan Postman

1. Create Postman collection
2. Set base URL: `http://localhost:8000/api`
3. Create Authorization tab dengan Bearer Token
4. Import endpoints dari API_DOCUMENTATION.md
5. Test semua endpoints

## Performance Tips

1. Use pagination: `?page=1`
2. Cache categories: `php artisan cache:put categories:all`
3. Use database indexing: `$table->index('archive_number');`
4. Enable query logging (development only)

## Production Deployment

```bash
# Build for production
npm run build

# Set environment
export APP_ENV=production
export APP_DEBUG=false

# Run migrations
php artisan migrate --force

# Cache everything
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

**Status:** ✅ Backend Complete
**Last Updated:** 2026-06-21
**Ready for:** Frontend Integration
