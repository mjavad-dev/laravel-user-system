# User System — Laravel

سیستم کاربری کامل ساخته‌شده با **Laravel 11** + **Breeze (Blade)**

---

## ویژگی‌ها

| دسته | قابلیت‌ها |
|------|----------|
| Authentication | ثبت‌نام، ورود با Remember Me، خروج، تأیید ایمیل |
| Profile | ویرایش اطلاعات، آپلود آواتار، تغییر پسورد، حذف اکانت |
| Role System | نقش‌های `user` / `admin`، Admin Middleware |
| Admin Panel | داشبورد آماری، لیست کاربران، جستجو/فیلتر، تغییر نقش |
| Security | CSRF، Rate Limiting، Password Hashing، Session Security |

---

## نصب و راه‌اندازی

```bash
# ۱. ایجاد پروژه لاراول
composer create-project laravel/laravel user-system
cd user-system

# ۲. نصب Breeze
composer require laravel/breeze --dev
php artisan breeze:install blade

# ۳. نصب وابستگی‌های فرانت‌اند
npm install && npm run build

# ۴. تنظیم .env
cp .env.example .env
php artisan key:generate
# ویرایش DB_DATABASE, DB_USERNAME, DB_PASSWORD در .env

# ۵. اجرای migrations
php artisan migrate

# ۶. ایجاد symbolic link برای storage
php artisan storage:link

# ۷. Seed کردن دیتابیس (ادمین + ۲۰ کاربر تستی)
php artisan db:seed

# ۸. اجرای سرور
php artisan serve
```

---

## ساختار فایل‌های سفارشی

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AdminController.php       ← پنل مدیریت
│   │   └── ProfileController.php     ← پروفایل کاربر
│   ├── Middleware/
│   │   └── AdminMiddleware.php       ← کنترل دسترسی ادمین
│   └── Requests/
│       └── ProfileUpdateRequest.php  ← validation پروفایل
├── Models/
│   └── User.php                      ← مدل کاربر با helper های isAdmin/getAvatarUrl
database/
├── factories/
│   └── UserFactory.php
├── migrations/
│   └── *_add_role_to_users_table.php
└── seeders/
    └── DatabaseSeeder.php
resources/views/
├── admin/
│   ├── dashboard.blade.php
│   └── users.blade.php
├── profile/
│   └── edit.blade.php
└── dashboard.blade.php
routes/
└── web.php
bootstrap/
└── app.php                           ← ثبت alias برای admin middleware
```

---

## اکانت پیش‌فرض ادمین

| فیلد | مقدار |
|------|-------|
| Email | admin@example.com |
| Password | password |

---

## نکات امنیتی

- تمام فرم‌ها دارای `@csrf` هستند.
- Rate Limiting توسط Breeze روی روت‌های auth اعمال می‌شود.
- آپلود فایل محدود به تصاویر (jpg/jpeg/png/webp) حداکثر ۲ مگابایت است.
- قبل از حذف آواتار قبلی از storage پاک می‌شود تا فایل‌های یتیم باقی نماند.
- ادمین نمی‌تواند نقش خودش را تغییر دهد.
