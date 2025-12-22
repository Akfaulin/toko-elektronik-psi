# Cara Install Filament untuk Mengatasi Error "Class Filament\PanelProvider not found"

## Masalah
Error terjadi karena Filament belum terinstall di composer.json. Composer mungkin memblokir instalasi karena security advisories.

## Solusi

### Opsi 1: Install dengan mengabaikan security advisories (Recommended)

Jalankan command berikut di terminal:

```bash
composer require filament/filament --ignore-platform-reqs
```

Jika masih error karena security advisories, edit file `composer.json` dan tambahkan konfigurasi audit:

```json
{
    "config": {
        "allow-plugins": {
            "pestphp/pest-plugin": true,
            "php-http/discovery": true
        },
        "audit": {
            "ignore": ["PKSA-jyd3-2srm-pfqd"]
        }
    }
}
```

Kemudian jalankan:
```bash
composer require filament/filament --ignore-platform-reqs
composer dump-autoload
```

### Opsi 2: Install versi spesifik yang lebih stabil

```bash
composer require filament/filament:"^3.2" --ignore-platform-reqs
composer dump-autoload
```

### Opsi 3: Install manual dengan edit composer.json

1. Edit `composer.json` dan tambahkan di bagian `require`:
```json
"require": {
    "filament/filament": "^3.2",
    ...
}
```

2. Jalankan:
```bash
composer update --ignore-platform-reqs
composer dump-autoload
```

## Setelah Install Berhasil

1. Aktifkan kembali PanelProvider di `bootstrap/providers.php`:
```php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\AdminPanelProvider::class,
    App\Providers\KasirPanelProvider::class,
];
```

2. Clear cache:
```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

3. Test:
```bash
php artisan about
```

Jika tidak ada error, berarti Filament sudah terinstall dengan benar!

## Verifikasi

Cek apakah Filament terinstall:
```bash
composer show filament/filament
```

Atau cek di `vendor/filament/filament/` apakah folder tersebut ada.

## Troubleshooting

Jika masih error setelah install:
1. Pastikan PHP version >= 8.2
2. Pastikan semua dependencies terinstall: `composer install`
3. Clear semua cache: `php artisan optimize:clear`
4. Rebuild autoload: `composer dump-autoload`



