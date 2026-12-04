# PromptPedia

Platform direktori artikel teknologi, tutorial praktis, dan kurasi prompt AI.
Dibangun dengan PHP 8 native dan MySQL, tanpa framework.

## Fitur
- Beranda dengan pagination
- Detail artikel, kategori, dan pencarian
- Tombol salin prompt satu klik
- (Segera) Komentar termoderasi dan panel admin

## Teknologi
PHP 8.3, MySQL 8, PDO, Bootstrap 5, JavaScript

## Instalasi lokal
1. Pasang Laragon (atau XAMPP) dan clone repo ini ke folder `www`.
2. Impor `database/schema.sql`, lalu `database/seed.sql` lewat HeidiSQL.
3. Salin `includes/config.example.php` menjadi `includes/config.php`, sesuaikan isinya.
4. Buka `http://localhost/promptpedia`.

## Keamanan
- Prepared statements (PDO) untuk mencegah SQL Injection
- Output di-escape dengan `htmlspecialchars` untuk mencegah XSS
- Kredensial database tidak masuk repo (`config.php` diabaikan Git)

## Status
Dalam pengembangan bertahap.