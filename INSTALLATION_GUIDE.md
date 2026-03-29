# 📖 دليل التثبيت التفصيلي - DentalEduPro

## المتطلبات الأساسية

### الخادم (Server Requirements)
- **PHP**: 8.0 أو أحدث
- **MySQL**: 5.7 أو أحدث (أو MariaDB 10.3+)
- **Web Server**: Apache 2.4+ أو Nginx 1.18+
- **Composer**: أحدث إصدار
- **Node.js**: 16.x أو أحدث
- **NPM**: 8.x أو أحدث

### إضافات PHP المطلوبة
```bash
php-mysql
php-mbstring
php-xml
php-curl
php-zip
php-gd
php-bcmath
php-json
```

---

## طريقة التثبيت على XAMPP/WAMP/Laragon (للتطوير المحلي)

### الخطوة 1: تحميل المشروع
```bash
# استنساخ المشروع من Git
git clone <repository-url>
cd DentalEduPro
```

### الخطوة 2: تثبيت تبعيات PHP
```bash
composer install --no-dev --optimize-autoloader
```

### الخطوة 3: إعداد ملف البيئة
```bash
cp .env.example .env
php artisan key:generate
```

### الخطوة 4: تكوين قاعدة البيانات

#### إنشاء قاعدة البيانات عبر phpMyAdmin:
1. افتح `http://localhost/phpmyadmin`
2. انقر على "New" لإنشاء قاعدة بيانات جديدة
3. اسم القاعدة: `dentaledupro`
4. الترميز: `utf8mb4_unicode_ci`

#### أو عبر سطر الأوامر:
```bash
mysql -u root -p
CREATE DATABASE dentaledupro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

#### تعديل ملف `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dentaledupro
DB_USERNAME=root
DB_PASSWORD=
```

### الخطوة 5: تشغيل الترحيلات
```bash
php artisan migrate
```

### الخطوة 6: تعبئة البيانات التجريبية (اختياري)
```bash
php artisan db:seed
```

### الخطوة 7: تثبيت وتجميع الأصول الأمامية
```bash
npm install
npm run dev
# أو للإنتاج
npm run build
```

### الخطوة 8: ربط مجلد التخزين
```bash
php artisan storage:link
```

### الخطوة 9: تشغيل الخادم
```bash
php artisan serve
```

الآن يمكنك الوصول للموقع على: `http://localhost:8000`

---

## طريقة التثبيت على خادم إنتاجي (Linux/Apache)

### الخطوة 1: رفع الملفات
```bash
# رفع جميع ملفات المشروع إلى /var/www/dentaledupro
```

### الخطوة 2: تثبيت التبعيات
```bash
cd /var/www/dentaledupro
composer install --no-dev --optimize-autoloader
```

### الخطوة 3: إعداد البيئة
```bash
cp .env.example .env
php artisan key:generate
```

### الخطوة 4: إنشاء قاعدة البيانات
```bash
mysql -u root -p
CREATE DATABASE dentaledupro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON dentaledupro.* TO 'dentaledupro_user'@'localhost' IDENTIFIED BY 'strong_password';
FLUSH PRIVILEGES;
EXIT;
```

### الخطوة 5: تحديث ملف .env
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dentaledupro.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_DATABASE=dentaledupro
DB_USERNAME=dentaledupro_user
DB_PASSWORD=strong_password
```

### الخطوة 6: تشغيل الترحيلات والبذور
```bash
php artisan migrate --force
php artisan db:seed --class=RolePermissionSeeder --force
```

### الخطوة 7: تجميع الأصول
```bash
npm install
npm run build
```

### الخطوة 8: إعداد الصلاحيات
```bash
chown -R www-data:www-data /var/www/dentaledupro
chmod -R 755 /var/www/dentaledupro/storage
chmod -R 755 /var/www/dentaledupro/bootstrap/cache
```

### الخطوة 9: إعداد Apache Virtual Host

إنشاء ملف `/etc/apache2/sites-available/dentaledupro.conf`:
```apache
<VirtualHost *:80>
    ServerName dentaledupro.com
    ServerAlias www.dentaledupro.com
    DocumentRoot /var/www/dentaledupro/public

    <Directory /var/www/dentaledupro/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/dentaledupro_error.log
    CustomLog ${APACHE_LOG_DIR}/dentaledupro_access.log combined
</VirtualHost>
```

تفعيل الموقع:
```bash
a2ensite dentaledupro.conf
a2enmod rewrite
systemctl restart apache2
```

### الخطوة 10: تثبيت شهادة SSL (Let's Encrypt)
```bash
apt install certbot python3-certbot-apache
certbot --apache -d dentaledupro.com -d www.dentaledupro.com
```

---

## طريقة التثبيت على Nginx

### إعداد Nginx Server Block

إنشاء ملف `/etc/nginx/sites-available/dentaledupro`:
```nginx
server {
    listen 80;
    server_name dentaledupro.com www.dentaledupro.com;
    root /var/www/dentaledupro/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

تفعيل الموقع:
```bash
ln -s /etc/nginx/sites-available/dentaledupro /etc/nginx/sites-enabled/
nginx -t
systemctl reload nginx
```

---

## التحقق من التثبيت

### اختبر الوصول للصفحة الرئيسية
```
http://localhost:8000
```

### سجل الدخول بأحد الحسابات التجريبية:
| الدور | البريد الإلكتروني | كلمة المرور |
|-------|------------------|-------------|
| مدير عام | superadmin@dentaledupro.com | password123 |
| طالب | student@dentaledupro.com | password123 |

---

## استكشاف الأخطاء الشائعة

### خطأ: Permission denied
```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### خطأ: SQLSTATE HY000
تحقق من إعدادات قاعدة البيانات في ملف `.env`

### خطأ: Class not found
```bash
composer dump-autoload
```

### خطأ: 500 Internal Server Error
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## النسخ الاحتياطي

### نسخ احتياطي لقاعدة البيانات
```bash
mysqldump -u root -p dentaledupro > backup_$(date +%Y%m%d).sql
```

### استعادة قاعدة البيانات
```bash
mysql -u root -p dentaledupro < backup_20240101.sql
```

---

## التحديث

عند وجود تحديثات جديدة:
```bash
git pull origin main
composer install --no-dev --optimize-autoloader
npm install && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## الدعم الفني

لأي مشاكل أو استفسارات:
- 📧 support@dentaledupro.com
- 📚 https://dentaledupro.com/docs
