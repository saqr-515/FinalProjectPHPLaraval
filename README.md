# Laravel E-Commerce Store

متجر إلكتروني متكامل تم بناؤه باستخدام Laravel 11، يحتوي على نظام منتجات، تصنيفات، ولوحة تحكم للأدمن.

## المتطلبات الأساسية
- PHP 8.2+
- Composer
- MySQL (XAMPP)

## خطوات التشغيل (Setup)

1. **تحميل المكتبات:**
   ```bash
   composer install --ignore-platform-reqs
   ```

2. **إعداد قاعدة البيانات:**
   - قم بإنشاء قاعدة بيانات باسم `final_project_db`.
   - قم بتشغيل التهجير (Migration) مع البيانات التجريبية:
     ```bash
     php artisan migrate --seed
     ```

3. **تشغيل المشروع:**
   ```bash
   php artisan serve
   ```

## بيانات الدخول للتجربة
- **الأدمن (Admin):** `admin@admin.com` | كلمة السر: `password`
- **المستخدم (User):** `user@user.com` | كلمة السر: `password`

## المميزات
- نظام CRUD للمنتجات والتصنيفات.
- لوحة تحكم لإدارة الطلبات.
- نظام صلاحيات (Admin & User).
- عرض المنتجات والفلترة حسب القسم.
