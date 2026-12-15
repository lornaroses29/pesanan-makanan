# Pesan Makanan (Laravel + Bootstrap) - rebuild dari `pesanan-makanan`

Isi zip ini adalah file overlay (sama seperti proyek sebelumnya): salin ke atas instalasi Laravel 11/12 baru.

## Setup
```bash
composer create-project laravel/laravel pesanan-makanan
# salin isi zip ini ke folder pesanan-makanan (timpa routes/web.php dan DatabaseSeeder.php)
cd pesanan-makanan
# .env: DB_CONNECTION=sqlite (atau mysql), APP_TIMEZONE=Asia/Jakarta
php artisan migrate:fresh --seed
php artisan serve
```

## Alur
`/` pilih Admin/Customer -> `/customer` Dine In/Take Away -> `/customer/menu/{type}` pilih menu
-> `/customer/review` ringkasan + total (bisa "Ubah pesanan") -> konfirmasi -> `/customer/receipt/{id}` struk.

## Catatan
- Harga di `database/seeders/data/menu_items.csv` adalah harga contoh (dataset lama tidak punya harga).
- Biaya kemasan Take Away: kolom `restaurants.packaging_fee` (default Rp 5.000 per pesanan).
- Admin masih placeholder di `/admin`.
