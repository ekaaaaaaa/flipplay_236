# FlipPlay REST API (Laravel 12)

Demo Praktikum Pemrograman Web - **Modul 4: Laravel REST API (CRUD, Eloquent ORM & Relationship)**.

Melanjutkan **FlipPlay** pada Modul 3 (simulasi OOP berbasis terminal). Entitas yang sama
(**Media** dan **Pengguna** beserta koleksinya) kini disimpan di database MySQL dan
diakses lewat endpoint REST API.

## Cara menjalankan

```bash
# 1. Buat database kosong bernama "flipplay" (HeidiSQL / phpMyAdmin)
# 2. Salin konfigurasi lalu sesuaikan DB_* bila perlu
copy .env.example .env          # Windows  (Linux/Mac: cp .env.example .env)

# 3. Install dependency & buat app key
composer install
php artisan key:generate

# 4. Buat tabel + isi data awal
php artisan migrate:fresh --seed

# 5. Jalankan server  ->  http://127.0.0.1:8000
php artisan serve

# 6. (opsional) lihat seluruh route
php artisan route:list
```

Pengujian: import **`FlipPlay-API.postman_collection.json`** ke Postman
(*Import -> pilih file*), lalu jalankan satu per satu atau lewat **Collection Runner**.
Semua request sudah memiliki test otomatis untuk status code yang diharapkan.

## Rancangan data

| Tabel | Kolom utama |
|---|---|
| `media` | `id`, `title` (unik), `type` (Anime / Manga / Drama / Light Novel), `genres` (JSON), `score`, `length`, `creator` |
| `users` | `id`, `name`, `email` (unik) |
| `media_user` (pivot) | `media_id`, `user_id` (+ unique gabungan keduanya) |

Relasi: **Media `belongsToMany` User** dan **User `belongsToMany` Media** (koleksi pribadi).

Pada Modul 3, `Anime`, `Manga`, `Drama`, `LightNovel` adalah class turunan `Media`.
Di sini keempatnya disatukan dalam satu Model + kolom `type`; perbedaan perilaku
(satuan *episode / chapter / volume*, label *Studio / Penulis / Negara*) ditangani
oleh accessor `length_info` dan `creator_label`.

## Daftar endpoint

Base URL: `http://127.0.0.1:8000/api` - kirim header `Accept: application/json`.

### Media (CRUD)

| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | `/media` | Daftar media (paginasi 10) + filter | 200 |
| GET | `/media/{media}` | Detail media + pengguna yang mengoleksi | 200 / 404 |
| POST | `/media` | Tambah media | 201 / 422 |
| PATCH | `/media/{media}` | Ubah sebagian data media | 200 / 404 / 422 |
| DELETE | `/media/{media}` | Hapus media | 200 / 404 |

Filter pada `GET /media` (semua opsional, bisa dikombinasikan):

| Query | Contoh | Keterangan |
|---|---|---|
| `search` | `?search=one piece` | cari berdasarkan judul |
| `aura` | `?aura=energy` | `energy` / `melancholy` / `binge` / `all` |
| `type` | `?type=Manga` | `Anime` / `Manga` / `Drama` / `Light Novel` |
| `per_page` | `?per_page=5` | 1 - 50 (default 10) |

Aura (sama seperti Modul 3): **energy** = genre Action/Adventure/Fantasy,
**melancholy** = genre Drama/Romance/Slice of Life, **binge** = durasi 1-24 unit.

Contoh body `POST /media`:

```json
{
  "title": "Demo Anime FlipPlay",
  "type": "Anime",
  "genres": ["Action", "Comedy"],
  "score": 8.25,
  "length": 12,
  "creator": "Studio Demo"
}
```

### Pengguna (CRUD)

| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | `/users` | Daftar pengguna (+ `media_count`) | 200 |
| GET | `/users/{user}` | Detail pengguna + koleksi medianya | 200 / 404 |
| POST | `/users` | Tambah pengguna | 201 / 422 |
| PATCH | `/users/{user}` | Ubah pengguna | 200 / 404 / 422 |
| DELETE | `/users/{user}` | Hapus pengguna | 200 / 404 |

### Custom action - koleksi media pengguna (relasi many-to-many)

| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | `/users/{user}/collection` | Tampilkan koleksi seorang pengguna | 200 / 404 |
| POST | `/users/{user}/collection` | Tambah media ke koleksi (`attach`), body `{"media_id": 4}` | 201 / 409 / 422 |
| DELETE | `/users/{user}/collection/{media}` | Hapus media dari koleksi (`detach`) | 200 / 404 |

## Ringkasan status code

| Kode | Arti | Contoh di API ini |
|---|---|---|
| 200 | OK | data berhasil diambil / diubah / dihapus |
| 201 | Created | media / pengguna baru dibuat, media masuk koleksi |
| 404 | Not Found | ID tidak ada, media tidak ada di koleksi, endpoint salah |
| 409 | Conflict | media sudah ada di koleksi pengguna |
| 422 | Unprocessable Entity | validasi gagal (judul kosong / duplikat, skor > 10, dst.) |

## Data awal (seeder)

- **Media #1-#7** - sama dengan data simulasi Modul 3 (Fullmetal Alchemist: Brotherhood,
  Violet Evergarden, Your Lie in April, One Piece, Orange, Crash Landing on You, Sword Art Online).
- **Pengguna** - `#1 Aira` (koleksi awal: media #2, #3, #6) dan `#2 Budi`.

## Alur demo yang disarankan

1. `GET /media` - daftar seluruh media, lalu `?search=one piece`, `?aura=binge`, `?type=Manga`
2. `GET /media/2` - detail media beserta pengguna yang mengoleksinya
3. `POST /media` - tambah media baru (201); ulangi dengan judul kosong dan judul yang sama (422)
4. `GET /users/1/collection` - koleksi Aira
5. `POST /users/1/collection` `{"media_id": 4}` - tambah ke koleksi (201), ulangi (409)
6. `DELETE /users/1/collection/4` - hapus dari koleksi (200), ulangi (404)

## Struktur kode penting

```
app/
  Models/            Media.php, User.php  (relasi, accessor/mutator, query scope)
  Http/
    Controllers/     MediaController.php, UserController.php
    Requests/        StoreMediaRequest, StoreUserRequest, AddToCollectionRequest
    Resources/       MediaResource, UserResource  (format JSON + whenLoaded)
database/
  migrations/        users, media, media_user (pivot)
  seeders/           MediaSeeder, UserSeeder
routes/api.php       seluruh endpoint
bootstrap/app.php    error di /api/* selalu dibalas JSON
FlipPlay-API.postman_collection.json
```
