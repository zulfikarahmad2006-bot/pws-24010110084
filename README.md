# REST API Wilayah: Province, City, dan District

- Nama: Zulfikar Ahmad
- NIM: 24010110084

## Perhitungan Nomor Provinsi

84 mod 38 = 8, nomor provinsi = 8 + 1 = 9 (Kep. Bangka Belitung, kode wilayah 19)

## Daftar Endpoint

Semua URL diawali `/api` dan dikirim dengan header `Accept: application/json`.

### City

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /cities | Daftar kota, paginasi 10 per halaman, urut code | 200 |
| GET | /provinces/{province}/cities | Daftar kota di satu provinsi | 200 / 404 |
| GET | /cities/{city} | Detail kota beserta data province | 200 / 404 |
| POST | /cities | Tambah kota | 201 / 422 |
| PUT / PATCH | /cities/{city} | Ubah kota (PUT wajib lengkap, PATCH boleh sebagian) | 200 / 422 |
| DELETE | /cities/{city} | Hapus kota (soft delete) | 204 / 409 |

### District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /districts | Daftar kecamatan, paginasi 10 per halaman, urut code | 200 |
| GET | /cities/{city}/districts | Daftar kecamatan di satu kota | 200 / 404 |
| GET | /districts/{district} | Detail kecamatan beserta data city | 200 / 404 |
| POST | /districts | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | /districts/{district} | Ubah kecamatan (PUT wajib lengkap, PATCH boleh sebagian) | 200 / 422 |
| DELETE | /districts/{district} | Hapus kecamatan (soft delete) | 204 |

## Aturan Penghapusan

- Province yang masih punya City tidak dapat dihapus (409, `Province still has cities.`).
- City yang masih punya District tidak dapat dihapus (409, `City still has districts.`).

## Menjalankan Project

1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu atur database (`DB_CONNECTION=mariadb`, `DB_DATABASE=webservice-laravel`)
3. `php artisan key:generate`
4. `php artisan jwt:secret`
5. `php artisan migrate:fresh --seed`
6. `php artisan serve`


## Tugas 3: JWT dan Hak Akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | ✓ |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | ✓ | ✓ |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | ✓ |

Akun uji:

| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Contoh restore berhasil (200)

`POST /api/cities/6/restore` dengan token admin:

```json
{
  "data": {
    "id": 6,
    "province_id": 3,
    "code": "99.99",
    "name": "Kota Uji"
  }
}
```

### Contoh restore ditolak (409)

`POST /api/cities/8/restore` dengan token admin, ketika provinsinya sudah dihapus:

```json
{
  "message": "Province is deleted."
}
```