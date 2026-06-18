# tukitospace-ui

## نظرة عامة
تم إنشاء هذا المشروع تلقائياً باستخدام وكيل الذكاء الاصطناعي المتقدم.

## نوع المشروع
dashboard

## الوحدات الرئيسية
dashboard, settings, profile, notifications

## الجداول في قاعدة البيانات
module, page, permission, page_permission, user, user_permission, notification, setting, profile

## كيفية التشغيل
1. تأكد من تثبيت Docker و Docker Compose.
2. انتقل إلى مجلد المشروع:
   ```bash
   cd "tukitospace-ui"
   ```
3. شغل الحاويات:
   ```bash
   docker-compose up -d
   ```
4. افتح المتصفح على: [http://localhost](http://localhost)

## هيكل المشروع
- `database/schema.sql` – مخطط قاعدة البيانات
- `backend/` – واجهة برمجة التطبيقات (PHP)
- `frontend/` – الواجهة الأمامية (PHP + HTML + JS)
- `docker-compose.yml` – تشغيل المشروع بضغطة واحدة

## الصلاحيات المبدئية
- الضيف: ['home', 'login', 'register']...
- المستخدم: ['home', 'dashboard', 'settings']...
- المدير: ['dashboard', 'settings', 'profile']...

## ملاحظات
تم إنشاء هذا المشروع بواسطة وكيل master_agent. يمكنك تعديله يدوياً حسب الحاجة.


## 📧 للتواصل
almednyakrm@gmail.com
