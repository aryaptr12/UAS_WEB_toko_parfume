# Laravel Parfum

Toko parfum e-commerce dengan **Laravel** + **AdminLTE**.

## Fitur

- **Toko online** — desain elegan dark/gold
- **Katalog parfum** — filter kategori & pencarian
- **Panel admin** (`/admin`) — Kategori, Jasa, Parfum (CRUD + DataTables + modal)

## Instalasi

```bash
git clone https://github.com/aryaptr12/pengembangan_layanan_web_parfum.git
cd pengembangan_layanan_web_parfum
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

Buka: **http://localhost:8000**

## URL

| Halaman | URL |
|---------|-----|
| Toko | `/` |
| Katalog | `/katalog` |
| Admin | `/admin` |
| Kelola Parfum | `/admin/produk` |

## XAMPP

Salin ke `htdocs/laravel_parfum`, lalu akses:
`http://localhost/laravel_parfum/public`

## Teknologi

- Laravel 13
- AdminLTE 2
- DataTables
- SQLite / MySQL

## Pengembang

Mata Kuliah: Pengembangan Layanan Tek WEB
