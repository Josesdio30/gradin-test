# Courier Master Data API (Laravel)

REST API untuk manajemen master data **Kurir (Courier)** menggunakan Laravel 12.

## Fitur Utama

- **Master Data Kurir**: Tabel `couriers` dengan level `1–5`, informasi identitas, kendaraan, area layanan, status, dan tanggal pendaftaran (`registered_at`).
- **CRUD API**: `index`, `store`, `show`, `update`, `destroy`.
- **Listing (`GET /api/couriers`)**:
  - Pagination (`per_page`, default `15`, maksimal `100`).
  - Default sorting berdasarkan `name` (`asc`).
  - Override sorting berdasarkan tanggal didaftarkan (`?sort_by=registered_at&sort_dir=asc|desc` atau `?sort=registered_at`).
  - Pencarian multi-kata (`?search=budi+agung` dapat mencocokkan nama seperti `"Budiono Hadi Agung"`).
  - Filter berdasarkan level (`?level=2,3` atau `?level[]=2&level[]=3`).
- **Validasi Lengkap**: Form Request (`StoreCourierRequest`, `UpdateCourierRequest`) dengan validasi tipe, format, uniqueness, dan range level `1–5`.
- **Testing**: Feature tests & Unit tests lengkap menggunakan SQLite in-memory.

---

## Struktur Database (`couriers`)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `bigint` (PK) | Auto increment |
| `code` | `string(30)` (Unique) | Kode unik kurir (contoh: `KUR-001`) |
| `name` | `string(150)` (Index) | Nama lengkap kurir |
| `email` | `string(150)` (Unique) | Alamat email kurir |
| `phone` | `string(25)` (Unique) | Nomor telepon/WhatsApp |
| `level` | `tinyInteger` (Index) | Level kurir (`1` sampai `5`) |
| `vehicle_type` | `string(30)` | `motorcycle`, `car`, `van`, `truck`, `bicycle` |
| `vehicle_plate` | `string(20)` (Nullable) | Plat nomor kendaraan |
| `service_area` | `string(100)` (Nullable) | Area/kota layanan |
| `status` | `string(20)` (Index) | `active`, `inactive`, `suspended` |
| `registered_at` | `timestamp` (Index) | Tanggal kurir didaftarkan |
| `created_at` / `updated_at` | `timestamp` | Timestamps Laravel |

---

## Instalasi & Menjalankan Lokal

```bash
# 1. Install dependencies
composer install

# 2. Setup environment
cp .env.example .env
php artisan key:generate

# 3. Buat file SQLite (jika menggunakan SQLite) & jalankan migrasi
touch database/database.sqlite
php artisan migrate

# 4. (Opsional) Isi data dummy kurir
php artisan db:seed --class=CourierSeeder

# 5. Jalankan server lokal
php artisan serve
```

---

## Dokumentasi Endpoint

Base URL: `/api/couriers`

### 1. List Kurir (`GET /api/couriers`)

Query parameters yang tersedia:
- `page`: nomor halaman (default: `1`)
- `per_page`: jumlah item per halaman, `1–100` (default: `15`)
- `search`: pencarian multi-kata pada nama kurir (contoh: `?search=budi+agung`)
- `level`: filter level `1–5`, bisa koma-separated (contoh: `?level=2,3`)
- `sort_by` / `sort`: kolom pengurutan (`name`, `registered_at`, `created_at`, `level`; default: `name`)
- `sort_dir` / `direction`: arah pengurutan (`asc` atau `desc`; default: `asc`)

Contoh:
```bash
GET /api/couriers?search=budi+agung&level=2,3&sort_by=registered_at&sort_dir=desc&per_page=10
```

### 2. Detail Kurir (`GET /api/couriers/{id}`)

Mengembalikan seluruh data kurir berdasarkan `id`.

### 3. Tambah Kurir (`POST /api/couriers`)

Contoh body JSON:
```json
{
  "code": "KUR-100",
  "name": "Budiono Hadi Agung",
  "email": "budi.agung@example.com",
  "phone": "081298765432",
  "level": 3,
  "vehicle_type": "motorcycle",
  "vehicle_plate": "B 1234 XYZ",
  "service_area": "Jakarta Selatan",
  "status": "active"
}
```

### 4. Update Kurir (`PUT/PATCH /api/couriers/{id}`)

Mendukung partial update (`PATCH`) maupun full update (`PUT`) dengan validasi unik yang mengabaikan record saat ini.

### 5. Hapus Kurir (`DELETE /api/couriers/{id}`)

Menghapus data kurir dari database secara permanen dan mengembalikan pesan konfirmasi.

---

## Menjalankan Test & Code Style

```bash
# Menjalankan seluruh unit & feature test
php artisan test

# Mengecek standar penulisan kode (Laravel Pint)
./vendor/bin/pint --test
```
