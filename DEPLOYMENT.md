# دليل النشر — نظام رعاية

دليل تشغيل ونشر نظام إدارة المساجد على بيئة محلية أو إنتاجية.

---

## المتطلبات

| المكون | الإصدار |
|--------|---------|
| PHP | 8.3+ |
| MySQL | 8.0+ |
| Composer | 2.x |
| Docker (اختياري) | 24+ |

### إضافات PHP المطلوبة

```
pdo_mysql mbstring openssl tokenizer fileinfo
bcmath xml gd zip opcache exif pcntl
```

---

## 1. التشغيل المحلي — Docker (الموصى به)

### البدء

```bash
docker compose up -d --build
```

### التحقق

```bash
docker ps          # التأكد من تشغيل app + mysql
docker logs app    # مراجعة السجلات
```

### الوصول

```
http://localhost:8000
```

### إيقاف

```bash
docker compose down
```

> **ملاحظة**: `mysql-data/` يحتفظ ببيانات القاعدة بين التشغيلات. احذفه لإعادة التعيين.

---

## 2. التشغيل المحلي — بدون Docker

### الإعداد

```bash
composer install
cp .env .env
php artisan key:generate
```

### قاعدة البيانات

أنشئ قاعدة بيانات فارغة ثم عدّل `.env`:

```
DB_DATABASE=masajed_db
DB_USERNAME=root
DB_PASSWORD=
```

### الترحيل والبيانات التجريبية

```bash
php artisan migrate:fresh --seed
```

### التشغيل

```bash
php artisan serve --port=8000
```

---

## 3. النشر على Render.com

### الخطوات

1. **ربط المستودع** على GitLab
2. **إنشاء Web Service** مع إعدادات Docker:
   - **Environment**: Docker
   - **Dockerfile Path**: `./backend/Dockerfile`
   - **Port**: `80`
3. **تعيين متغيرات البيئة**:

| المتغير | القيمة |
|---------|--------|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://your-app.onrender.com` |
| `APP_KEY` | `base64:...` (يُولَّد تلقائياً) |
| `DB_CONNECTION` | `mysql` |
| `DB_HOST` | `mysql-aiven-host.aivencloud.com` |
| `DB_PORT` | `26379` |
| `DB_DATABASE` | `masajed_db` |
| `DB_USERNAME` | `avnadmin` |
| `DB_PASSWORD` | `your-password` |
| `DB_SSL` | `true` |
| `SESSION_DRIVER` | `file` |
| `CACHE_STORE` | `file` |

### شهادة SSL (Aiven)

الشهادة المجمّعة `database/aiven-ca.crt` موجودة في المستودع ومُنسّخة تلقائياً في Docker image. لا حاجة لإعداد يدوي.

---

## 4. النشر على خادم حقيقي (VPS)

### رفع الملفات

```bash
git clone https://gitlab.com/wehamed/masajed.git
cd masajed/backend
```

### الإعداد

```bash
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

### قاعدة البيانات

عدّل `.env` ببيانات الاستضافة ثم:

```bash
php artisan migrate --force
php artisan db:seed --force
```

### التحسين للإنتاج

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### الصلاحيات

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

### إعادة تشغيل PHP-FPM

```bash
sudo service php-fpm restart
```

---

## هيكل Docker

```
┌─────────────────────────────────────────┐
│              docker-compose.yml         │
│                                         │
│  ┌──────────────┐  ┌──────────────┐     │
│  │   app :8000  │  │  mysql:3307  │     │
│  │              │  │              │     │
│  │  PHP 8.3-FPM │  │  MySQL 8.0   │     │
│  │  + Nginx     │  │              │     │
│  │              │  │  volume:     │     │
│  │  volume:     │  │  mysql-data  │     │
│  │  storage     │  │              │     │
│  └──────┬───────┘  └──────────────┘     │
│         │                               │
│  ┌──────▼───────────────────────────┐   │
│  │        backend_default           │   │
│  │         (شبكة Docker)            │   │
│  └──────────────────────────────────┘   │
└─────────────────────────────────────────┘
```

### ملاحظات Docker

- **PHP-FPM + Nginx** (وليس `artisan serve`) — أداء أفضل وحل مشاكل DNS على Docker Desktop for Windows
- **`$http_host`** في `nginx.conf` — يمرر البورت الصحيح من المتصفح إلى PHP-FPM
- **`start.sh`** — ينتظر قاعدة البيانات، يشغّل الترحيل، يseed تلقائياً فقط عند فارغة القاعدة
- **`APP_URL=http://localhost:8000`** — ضروري لصحة روابط الفورم

---

## متغيرات البيئة

| المتغير | الوصف | القيمة الافتراضية |
|---------|-------|-------------------|
| `APP_ENV` | بيئة التشغيل | `local` |
| `APP_DEBUG` | وضع الأخطاء | `true` |
| `APP_URL` | رابط الموقع | `http://localhost:8000` |
| `APP_LOCALE` | اللغة | `ar` |
| `DB_CONNECTION` | نوع قاعدة البيانات | `mysql` |
| `DB_HOST` | خادم قاعدة البيانات | `mysql` |
| `DB_PORT` | بورت قاعدة البيانات | `3306` |
| `DB_DATABASE` | اسم القاعدة | `masajed_db` |
| `DB_USERNAME` | مستخدم القاعدة | `root` |
| `DB_PASSWORD` | كلمة مرور القاعدة | (من ملف `.env`) |
| `DB_SSL` | تشفير SSL | `false` |
| `SESSION_DRIVER` | تخزين الجلسة | `file` |
| `CACHE_STORE` | التخزين المؤقت | `file` |

---

## إدارة القاعدة

```bash
# إعادة بناء كاملة
php artisan migrate:fresh --seed

# ترحيل فقط
php artisan migrate

# إعادة ترحيل آخر ترحيل
php artisan migrate:rollback

# بيانات تجريبية فقط (إذا كانت القاعدة فارغة)
php artisan db:seed
```

---

## استكشاف الأخطاء

| المشكلة | الحل |
|---------|------|
| `Connection refused` | تأكد من تشغيل MySQL: `docker compose ps` |
| `Port 3307 already allocated` | أوقف الحاويات القديمة: `docker compose down` |
| `CSRF token mismatch` | تأكد من `APP_URL` في `.env` |
| `View not found` | امسح التخزين المؤقت: `docker exec app php artisan view:clear` |
| `SQLSTATE[HY000]` مع SSL | تأكد من `DB_SSL=true` ووجود شهادة Aiven |
| صفحات فارغة | تحقق من `docker logs app` |

---

## أوامر مفيدة

```bash
# مراجعة سجلات التطبيق
docker exec app cat storage/logs/laravel.log

# مسح التخزين المؤقت
docker exec app php artisan config:clear
docker exec app php artisan route:clear
docker exec app php artisan view:clear

# مراجعة المسارات
docker exec app php artisan route:list

# الدخول إلى قاعدة البيانات
docker exec -it backend-mysql-1 mysql -uroot -p"$MYSQL_ROOT_PASSWORD" masajed_db
```
