# Admin QLSP Filament

Phan he Admin duoc xay dung bang Laravel 11 va Filament 3.2 de quan ly danh muc va san pham.

## Cau hinh chinh

- Database mac dinh: SQLite tai `database/database.sqlite`
- Prefix MSSV: cau hinh qua bien `APP_MSSV` trong file `.env`
- Mau primary cua Filament: `#0F766E`
- Tai khoan admin mac dinh:
  - Email: `admin@example.com`
  - Password: `password`

## Chuc nang da lam

- Quan ly danh muc:
  - Tu dong tao slug theo ten
  - Loc theo `is_visible`
- Quan ly san pham:
  - Form dung Grid layout
  - Rich Editor cho mo ta
  - Upload 1 anh dai dien
  - Tim kiem theo ten
  - Loc theo danh muc
  - Dinh dang gia VNÐ
- Truong sang tao:
  - `discount_percent`
  - Tu dong tinh `discounted_price` de hien thi gia sau giam

## Cach chay

```bash
composer install
php artisan storage:link
php artisan migrate:fresh --seed
php artisan serve
```

Dang nhap admin tai:

```text
http://127.0.0.1:8000/admin
```

## Luu y

- Truoc khi nop bai, hay doi `APP_MSSV` thanh MSSV that cua ban roi chay lai:

```bash
php artisan migrate:fresh --seed
```
