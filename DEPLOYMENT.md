# دليل تشغيل ونشر نظام رعاية — Care System

## المتطلبات
- PHP 8.2+ (مع الإضافات: pdo_mysql, mbstring, openssl, tokenizer, fileinfo, bcmath, xml)
- MySQL 5.7+ أو 8.0+
- Composer 2.x

---

## التشغيل المحلي

### 1. تثبيت المتطلبات
```bash
composer install
cp .env .env   # (أو استخدم .env.local)
php artisan key:generate
```

### 2. إعداد قاعدة البيانات
- أنشئ قاعدة بيانات فارغة اسمها `masajed_db`
- عدّل بيانات الاتصال في `.env`:

```
DB_DATABASE=masajed_db
DB_USERNAME=root
DB_PASSWORD=
```

### 3. تشغيل الترحيل والبيانات التجريبية
```bash
php artisan migrate:fresh --seed
```

### 4. تشغيل السيرفر
```bash
php artisan serve --port=8000
```
الموقع: http://localhost:8000

### بيانات الدخول التجريبية
| البريد | كلمة المرور | الدور |
|--------|-------------|-------|
| admin@mosques-care.sa | password | مدير عام |
| abdullah.s@mosques-care.sa | password | مدير إداري |
| saeed.m@mosques-care.sa | password | مشرف قطاع |
| fahad.o@mosques-care.sa | password | باحث ميداني |

---

## النشر على الاستضافة

### 1. رفع الملفات
ارفع مجلد `backend` بالكامل على الاستضافة (إلا `.env`).

### 2. إعداد قاعدة البيانات
- أنشئ قاعدة بيانات على الاستضافة
- عدّل `.env.production` ببيانات الاستضافة:
  - `APP_URL` = رابط الموقع
  - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
  - `APP_KEY` = أبقِه فارغاً (سيُولَّد تلقائياً)

### 3. تشغيل أوامر الإعداد
```bash
cp .env.production .env
php artisan key:generate
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --seed
php artisan storage:link   # لا يحتاج بعد الآن — الملفات في storage/private
```

### 4. صلاحيات المجلدات
```bash
chmod -R 775 storage bootstrap/cache
chmod -R 775 storage/app/private
chmod -R 775 storage/framework
chmod -R 775 storage/logs
chmod -R 775 database
```

### 5. إعادة تشغيل PHP-FPM
```bash
sudo service php-fpm restart
```

---

## هيكل المشروع
```
backend/
├── app/
│   ├── Http/Controllers/     # 10 Controllers
│   ├── Models/               # 14 Models
│   └── Services/             # AuditLogService, WordPressSyncService
├── config/
├── database/
│   ├── migrations/           # 21 migrations
│   └── seeders/              # 11 seeders
├── resources/views/          # 40+ Blade views
├── routes/web.php            # جميع المسارات مع صلاحيات فردية
├── storage/app/private/      # الملفات المرفوعة (محفوظة بصلاحية)
└── .env.production           # قالب بيئة الإنتاج
```

## وحدات النظام
| الوحدة | الصلاحيات |
|--------|-----------|
| إدارة المساجد | view, create, edit, delete |
| البلاغات والصيانة | view, create, edit, delete, approve |
| الزيارات الميدانية | view, create, edit, delete |
| المشاريع والمبادرات | view, create, edit, delete |
| التكاليف والمصروفات | view, create, delete |
| الملفات والتقارير | view, create, approve, publish |
| الحوكمة والإفصاح | view, create, edit, delete, publish |
| المستخدمون والصلاحيات | view, create, edit, delete |
| سجل العمليات | view |
| الإعدادات | view, edit |

## الأدوار الخمسة
1. **مدير عام** — صلاحية كاملة على كل الوحدات
2. **مدير إداري** — إدارة تشغيلية شاملة (باستثناء حذف المستخدمين والنشر النهائي للحوكمة)
3. **مشرف قطاع** — يتابع مساجد قطاعه فقط
4. **باحث ميداني** — ينشئ بلاغات ويسجل زيارات ميدانية فقط
5. **مطّلع** — عرض فقط، بدون أي تعديل

---

## ملاحظات تقنية
- **أمان الملفات**: جميع الملفات المرفوعة محفوظة في `storage/app/private/` ولا تُقدَّم إلا عبر مسار مصادق عليه (`/files/download/`)
- **سجل العمليات**: كل عملية إضافة/تعديل/حذف/تغيير حالة تُسجَّل تلقائياً في `audit_logs`
- **النشر على ووردبريس**: خدمة `WordPressSyncService` جاهزة لكنها تتطلب تكوين `WORDPRESS_SYNC_URL` في `.env`
- **لا يوجد public/storage symlink** — هذا مقصود لأمان الملفات
