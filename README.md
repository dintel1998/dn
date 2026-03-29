# 🦷 DentalEduPro - منصة تعليم طب الأسنان

## نظرة عامة
منصة تعليمية متكاملة لتعليم طلاب طب الأسنان، تجمع بين النظرية والتطبيق العملي عبر محاكاة تفاعلية وفيديوهات تعليمية.

## الميزات الرئيسية

### للطلاب:
- ✅ مكتبة شاملة من الدروس والفيديوهات التعليمية
- ✅ معمل محاكاة افتراضي ثلاثي الأبعاد
- ✅ حالات سريرية تفاعلية
- ✅ اختبارات وشهادات إتمام
- ✅ جلسات مباشرة مع المدربين
- ✅ متجر إلكتروني للمنتجات التعليمية
- ✅ منصة توظيف خاصة بطب الأسنان
- ✅ منتدى مجتمعي للنقاش

### للمدربين:
- ✅ إنشاء وإدارة المحتوى التعليمي
- ✅ رفع الفيديوهات والنماذج ثلاثية الأبعاد
- ✅ إنشاء الاختبارات وتصحيحها تلقائياً
- ✅ إدارة الجلسات المباشرة
- ✅ متابعة تقدم الطلاب
- ✅ تقارير تفصيلية عن أداء المحتوى

### للمشرفين:
- ✅ إدارة المستخدمين والصلاحيات (RBAC)
- ✅ إدارة المحتوى بكافة أنواعه
- ✅ إدارة الاشتراكات والمدفوعات
- ✅ إدارة المتجر والطلبات
- ✅ إدارة الإعلانات والرعايات
- ✅ تقارير وتحليلات شاملة

## التقنيات المستخدمة

| التقنية | الإصدار |
|---------|---------|
| PHP | 8.0+ |
| Laravel | 10.x |
| MySQL | 5.7+ |
| Bootstrap | 5.x |
| JavaScript | ES6+ |
| Vue.js | 3.x (اختياري) |

## هيكل قاعدة البيانات

### الجداول الرئيسية (27 جدول):

#### نظام المستخدمين والصلاحيات
- `users` - بيانات المستخدمين
- `roles` - الأدوار
- `permissions` - الصلاحيات
- `role_user` - ربط المستخدمين بالأدوار
- `permission_role` - ربط الأدوار بالصلاحيات

#### المحتوى التعليمي
- `categories` - الفئات التعليمية
- `lessons` - الدروس
- `videos` - مكتبة الفيديوهات
- `3d_models` - النماذج ثلاثية الأبعاد
- `quizzes` - الاختبارات
- `quiz_questions` - أسئلة الاختبارات
- `question_options` - خيارات الأسئلة
- `quiz_attempts` - محاولات الاختبارات

#### التطبيق العملي
- `clinical_cases` - الحالات السريرية
- `case_discussions` - مناقشات الحالات
- `virtual_lab` - معمل المحاكاة
- `simulation_progress` - تقدم المحاكاة

#### الاشتراكات والمدفوعات
- `subscriptions` - باقات الاشتراك
- `payments` - المدفوعات
- `live_sessions` - الجلسات المباشرة
- `session_registrations` - تسجيلات الجلسات
- `certificates` - الشهادات

#### المتجر والتوظيف
- `products` - المنتجات
- `orders` - الطلبات
- `order_items` - تفاصيل الطلبات
- `jobs` - الوظائف
- `job_applications` - طلبات التوظيف

#### النظام العام
- `advertisements` - الإعلانات
- `notifications` - الإشعارات
- `settings` - إعدادات الموقع

## دليل التثبيت

### المتطلبات الأساسية
- PHP 8.0 أو أحدث
- Composer
- MySQL 5.7 أو أحدث
- Node.js & NPM (للأصول الأمامية)
- Apache/Nginx

### خطوات التثبيت

#### 1. استنساخ المشروع
```bash
git clone <repository-url>
cd DentalEduPro
```

#### 2. تثبيت تبعيات PHP
```bash
composer install
```

#### 3. إعداد ملف البيئة
```bash
cp .env.example .env
php artisan key:generate
```

#### 4. تكوين قاعدة البيانات
قم بتعديل ملف `.env` بإعدادات قاعدة البيانات:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dentaledupro
DB_USERNAME=root
DB_PASSWORD=your_password
```

#### 5. إنشاء قاعدة البيانات
```bash
mysql -u root -p
CREATE DATABASE dentaledupro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

#### 6. تشغيل الترحيلات (Migrations)
```bash
php artisan migrate
```

#### 7. تعبئة البيانات التجريبية (اختياري)
```bash
php artisan db:seed
```

#### 8. تثبيت تبعيات الواجهة الأمامية
```bash
npm install
npm run dev
```

#### 9. تشغيل الخادم المحلي
```bash
php artisan serve
```

الآن يمكنك الوصول للموقع على: `http://localhost:8000`

## بيانات الدخول للتجربة

بعد تشغيل الـ Seeder، يمكنك استخدام الحسابات التالية:

| الدور | البريد الإلكتروني | كلمة المرور |
|-------|------------------|-------------|
| مدير عام | superadmin@dentaledupro.com | password123 |
| مشرف | admin@dentaledupro.com | password123 |
| مدرب | instructor@dentaledupro.com | password123 |
| طالب | student@dentaledupro.com | password123 |

## هيكل المشروع

```
DentalEduPro/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   ├── Instructor/
│   │   │   └── Student/
│   │   └── Middleware/
│   │       ├── CheckRole.php
│   │       └── CheckPermission.php
│   └── Models/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   ├── public/
│   │   ├── student/
│   │   ├── instructor/
│   │   └── admin/
│   └── js/
├── routes/
│   └── web.php
├── public/
└── config/
```

## المسارات الرئيسية

### العامة
- `/` - الصفحة الرئيسية
- `/library` - المكتبة التعليمية
- `/lessons/{slug}` - صفحة الدرس
- `/videos/{id}` - صفحة الفيديو
- `/clinical-cases` - الحالات السريرية
- `/virtual-lab` - معمل المحاكاة
- `/quizzes` - الاختبارات
- `/store` - المتجر الإلكتروني
- `/careers` - منصة التوظيف
- `/community` - المنتدى

### لوحة الطالب
- `/student/dashboard` - لوحة التحكم
- `/student/my-lessons` - دروسي
- `/student/my-progress` - تقدمي
- `/student/my-quizzes` - اختباراتي
- `/student/my-simulations` - محاكياتي
- `/student/my-subscription` - اشتراكي

### لوحة المدرب
- `/instructor/dashboard` - لوحة التحكم
- `/instructor/lessons` - إدارة الدروس
- `/instructor/videos` - إدارة الفيديوهات
- `/instructor/cases` - إدارة الحالات
- `/instructor/quizzes` - إدارة الاختبارات
- `/instructor/sessions` - إدارة الجلسات

### لوحة المشرف
- `/admin/dashboard` - لوحة التحكم
- `/admin/users` - إدارة المستخدمين
- `/admin/content` - إدارة المحتوى
- `/admin/subscriptions` - إدارة الاشتراكات
- `/admin/payments` - المدفوعات
- `/admin/store` - إدارة المتجر
- `/admin/jobs` - إدارة التوظيف
- `/admin/settings` - إعدادات الموقع

## الأمان

- تشفير كلمات المرور باستخدام bcrypt
- حماية من SQL Injection
- حماية من XSS و CSRF
- نظام صلاحيات RBAC متقدم
- تسجيل جميع النشاطات الحساسة

## الأداء

- استخدام التخزين المؤقت (Caching)
- تحسين الاستعلامات بقاعدة البيانات
- ضغط الصور والفيديوهات
- دعم CDN للملفات الثابتة

## الترخيص
جميع الحقوق محفوظة © 2024 DentalEduPro

## الدعم الفني
للدعم والاستفسارات:
- البريد: support@dentaledupro.com
- الموقع: https://dentaledupro.com
