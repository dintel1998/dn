# DentalEduPro - دليل التثبيت والإعداد

## متطلبات النظام

### الحد الأدنى للمتطلبات
- **PHP**: 8.0 أو أحدث
- **MySQL**: 5.7 أو أحدث (أو MariaDB 10.3+)
- **Web Server**: Apache أو Nginx
- **RAM**: 2GB على الأقل
- **مساحة التخزين**: 5GB على الأقل

### المتطلبات الموصى بها
- **PHP**: 8.1 أو أحدث
- **MySQL**: 8.0 أو أحدث
- **Web Server**: Nginx مع PHP-FPM
- **RAM**: 4GB أو أكثر
- **مساحة التخزين**: 20GB SSD

## خطوات التثبيت

### 1. تحميل المشروع

```bash
cd /var/www/html
git clone <repository-url> DentalEduPro
cd DentalEduPro
```

### 2. تثبيت تبعيات PHP

```bash
composer install --optimize-autoloader --no-dev
```

### 3. إعداد ملف البيئة

```bash
cp .env.example .env
php artisan key:generate
```

### 4. تكوين قاعدة البيانات

قم بتعديل ملف `.env` وإضافة بيانات الاتصال بقاعدة البيانات:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dentaledupro
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. إنشاء قاعدة البيانات وتشغيل الترحيلات

```bash
mysql -u root -p -e "CREATE DATABASE dentaledupro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate --force
```

أو يمكنك استخدام ملف SQL المباشر:

```bash
mysql -u root -p dentaledupro < database/schema.sql
```

### 6. ربط مجلد التخزين

```bash
php artisan storage:link
```

### 7. ضبط الصلاحيات

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 8. إعداد قائمة الانتظار (اختياري)

لإرسال الإشعارات والبريد الإلكتروني في الخلفية:

```bash
php artisan queue:table
php artisan migrate
```

### 9. إعداد المهام المجدولة (اختياري)

أضف الأمر التالي إلى crontab:

```bash
* * * * * cd /var/www/html/DentalEduPro && php artisan schedule:run >> /dev/null 2>&1
```

## إعداد الخادم

### Apache

تأكد من تفعيل `mod_rewrite`:

```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

تكوين VirtualHost:

```apache
<VirtualHost *:80>
    ServerName dentaledupro.com
    DocumentRoot /var/www/html/DentalEduPro/public
    
    <Directory /var/www/html/DentalEduPro/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/dentaledupro_error.log
    CustomLog ${APACHE_LOG_DIR}/dentaledupro_access.log combined
</VirtualHost>
```

### Nginx

تكوين Server Block:

```nginx
server {
    listen 80;
    server_name dentaledupro.com;
    root /var/www/html/DentalEduPro/public;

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
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## إعداد SSL (HTTPS)

استخدم Let's Encrypt للحصول على شهادة SSL مجانية:

```bash
sudo apt install certbot python3-certbot-apache  # لـ Apache
sudo apt install certbot python3-certbot-nginx   # لـ Nginx

sudo certbot --apache  # أو --nginx
```

## إعداد البريد الإلكتروني

في ملف `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@dentaledupro.com
MAIL_FROM_NAME="${APP_NAME}"
```

## بوابات الدفع

### PayPal

```env
PAYPAL_CLIENT_ID=your-paypal-client-id
PAYPAL_SECRET=your-paypal-secret
PAYPAL_MODE=sandbox  # أو 'live' للإنتاج
```

### Stripe

```env
STRIPE_KEY=your-stripe-publishable-key
STRIPE_SECRET=your-stripe-secret-key
```

## الاختبار والتحقق

1. افتح المتصفح وانتقل إلى: `http://your-domain.com`
2. تحقق من ظهور الصفحة الرئيسية بشكل صحيح
3. جرب تسجيل حساب جديد
4. تحقق من وصول رسالة التحقق عبر البريد الإلكتروني

## المستخدم الافتراضي (Super Admin)

بعد تثبيت قاعدة البيانات، قم بإنشاء حساب المشرف العام:

```bash
php artisan tinker
```

```php
$user = App\Models\User::create([
    'username' => 'admin',
    'email' => 'admin@dentaledupro.com',
    'password' => bcrypt('password'),
    'full_name' => 'مدير النظام',
    'user_type' => 'super_admin',
    'is_active' => true,
    'email_verified_at' => now(),
]);
```

## الأمان

### حماية الملفات الحساسة

تأكد من أن المجلدات التالية غير قابلة للوصول مباشرة:
- `/app`
- `/bootstrap`
- `/config`
- `/database`
- `/resources`
- `/storage`
- `/vendor`
- `.env`
- `.git`

### تحديث دوري

```bash
# تحديث التبعيات
composer update --no-dev

# تشغيل الترحيلات الجديدة
php artisan migrate --force

# مسح الذاكرة المؤقتة
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## الدعم الفني

للحصول على المساعدة:
- البريد الإلكتروني: support@dentaledupro.com
- الوثائق: https://docs.dentaledupro.com

---

**آخر تحديث**: {{ date('Y-m-d') }}
**الإصدار**: 1.0.0
