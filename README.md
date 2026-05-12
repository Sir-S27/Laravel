# Toko Online - Laravel E-Commerce

Aplikasi e-commerce berbasis Laravel untuk mengelola produk, brand, kategori, variant, ukuran, dan gambar produk.

## Fitur

- Manajemen Brand (nama, deskripsi, logo)
- Manajemen Kategori
- Manajemen Produk (nama, harga, deskripsi, status)
- Manajemen Variant Produk (warna)
- Manajemen Ukuran Produk (per produk)
- Manajemen Gambar Produk (primary image)
- Detail Produk lengkap dengan variant, ukuran, dan gambar

## Teknologi

- PHP / Laravel
- MySQL
- Tailwind CSS
- Blade Template

## Screenshot

![Detail](app/screnshoot/detail.png)

## Instalasi

1. Clone repository
2. Jalankan `composer install`
3. Copy `.env.example` ke `.env` lalu jalankan `php artisan key:generate`
4. Setting database di `.env` lalu jalankan `php artisan migrate`
5. Jalankan `php artisan serve`