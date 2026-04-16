# 1. Extract ZIP, masuk folder

cd file_name

# 2. Install dependencies Laravel

composer install

# 3. Copy & edit .env

cp .env.example .env

# → edit DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 4. Generate key

php artisan key:generate

# 5. Buat database MySQL: katalog_produk

# 6. Migrasi + seed data contoh

php artisan migrate --seed

# 7. Link storage untuk gambar

php artisan storage:link

# 8. Jalankan

php artisan serve

# 9. Note

Untuk image bisa upload dari local laptop (misal edit product atau create new product)
