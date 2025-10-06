# Course Management System 🎓

یک پروژه‌ی تمرینی توسعه‌ی API با استفاده از Laravel برای مدیریت دوره‌های آموزشی، با قابلیت‌های مختلف برای نقش‌های مختلف از جمله مدیر، استاد و دانشجو.

## 📦 تکنولوژی‌ها و ابزارها

- **Backend:** Laravel 10/12 (PHP)
- **Authentication:** Laravel Sanctum
- **Database:** MySQL
- **Testing:** Laravel Telescope (برای مشاهده‌ی کوئری‌ها و دیباگ)
- **API Format:** JSON API with Resource & Collection
- **Postman:** برای تست APIها

## 👤 نقش‌ها (Roles)

- **Admin:** مدیریت کلی سیستم (دسته‌بندی‌ها، کاربران، دوره‌ها)
- **Teacher:** ایجاد و مدیریت دوره‌ها، مشاهده‌ی نمرات
- **Student:** ثبت‌نام در دوره‌ها، مشاهده نمرات و اطلاعات

## 🧩 ویژگی‌های کلیدی

- ثبت‌نام و لاگین با احراز هویت Sanctum
- مدیریت کامل دوره‌ها (CRUD)
- مدیریت دسته‌بندی‌ها
- نمره‌دهی به دانشجوها توسط اساتید (Rating System)
- سطح دسترسی برای هر نقش (Middleware + Policy)
- ایجاد خودکار slug برای دسته‌بندی‌ها
- نمایش پاسخ‌ها به صورت JSON ساختار یافته
- ولیدیشن فرم‌ها و پیام‌های خطای شخصی‌سازی شده
- مستندسازی اولیه برای استفاده از API

## ⚙️ مسیرهای مهم API

| Method | URI                        | Action             |
|--------|----------------------------|--------------------|
| POST   | /api/register              | ثبت‌نام کاربر       |
| POST   | /api/login                 | ورود کاربر         |
| GET    | /api/courses               | لیست دوره‌ها       |
| POST   | /api/courses               | ساخت دوره (اساتید) |
| GET    | /api/categories            | لیست دسته‌بندی‌ها  |
| POST   | /api/ratings               | نمره‌دهی به دانشجو |
| POST   | /api/logout                | خروج از حساب       |

> نکته: تمام مسیرهای اصلی محافظت‌شده‌اند و نیاز به توکن احراز هویت دارند.

## ✅ اجرای پروژه

```bash
git clone https://github.com/username/CourseManagementSystem.git
cd CourseManagementSystem
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

🧪 تست پروژه
از طریق Postman یا ابزار مشابه، هدر زیر را اضافه کنید:
Accept: application/json
Authorization: Bearer {your_token}

ساختار کلی پروژه :

- app/
- database/
    - migrations/
    - seeders/
- routes/
    - api.php
- app/Http/Controllers/
- app/Models/

📌 نکات تکمیلی
برای مشاهده کوئری‌ها از Laravel Telescope استفاده شده است.

برخی فیلدها به صورت fake مقداردهی شده‌اند (مانند slug).

ولیدیشن‌ها با FormRequest انجام می‌شوند.