# تدقيق وفحص واجهات المستخدم (UI/UX Audit) — المرحلة 1

تاريخ الفحص: 2026-10-12
المشروع: دليل أطباء Laravel (Blade RTL)

---

## 1. جرد ملفات CSS و JS الحالية

### ملفات CSS الرئيسية في `public/css/`:
- **الأساس والمشترك**:
  - `public/css/base/tokens.css` (تعريف متغيرات قديمة وبسيطة)
  - `public/css/layouts/public-nav.css`
- **الموقع العام**:
  - `public/css/home/test.css` (ملف ضخم 90KB يحوي تنسيقات مختلطة)
  - `public/css/home/doctor_details.css` (112KB يحوي تفاصيل الطبيب والحجز)
  - `public/css/home/settings.css` (36KB إعدادات الحساب)
  - `public/css/home/pagination.css`
  - `public/css/public/` (`cards-doctor.css`, `cards-job.css`, `contact.css`, `faq.css`, `job-details.css`, `job-form.css`, `refine.css`, `responsive.css`, `search-ui.css`, `theme.css`, `type-scale.css`, `ui-enhancements.css`, `auth-pages.css`)
  - `public/css/auth/auth.css` (75KB صفحات تسجيل الدخول وإنشاء الحساب)
- **داشبورد الطبيب**:
  - `public/css/doctor/theme.css`, `public/css/doctor/responsive.css`
  - `public/css/doctor/dashboard/` (`app.css` 64KB, `sidebar.css` 32KB, `topbar.css`, `stats.css`, `subscription.css`, `plans.css`, `ratings.css`, `reviews-page.css`, `help.css`, `account&notification.css`, `no_results.css`, `ux.css`)
  - `public/css/doctor/dashboard/readability/` (ملفات patch إضافية فوق app و sidebar و ratings و subscription)
- **نظام العيادة**:
  - `public/css/clinic/theme.css`, `public/css/clinic/responsive.css`, `public/css/clinic/modal_variants.css`
  - `public/css/doctor/clinic/` (`style.css` 34KB, `print.css` 21KB, `clinic-live-messages.css` 11KB, `patient-files.css`, `clinic-assistants.css`, `clinic-payments.css`, `visits.css` 0KB)
- **داشبورد الأدمن**:
  - `public/css/admin/` (`admin.css` 200KB, `admin-pro.css` 16KB, `edit.css` 26KB, `extra-storage.css` 15KB, `subscriptions.css` 17KB, `notifications.css` 14KB, `plans.css` 9KB, `job-details.css`, `site-stats.css`, `message.css`, `theme.css`, `responsive.css`)

### ملفات JS في `public/js/`:
- **نواة وأساس**:
  - `public/js/core/admin-nav.js`
  - `public/js/core/public-nav.js`
  - `public/js/core/table-cards.js`
  - `public/js/app.js`
  - `public/js/app_admin.js`
  - `public/js/app_doctor.js`
- **الموقع العام والميزات المشتركة**:
  - `public/js/doctor_details.js`
  - `public/js/password_strength.js`
  - `public/js/push-notifications.js`
  - `public/js/search_doctor.js`
  - `public/js/search_jobs.js`
  - `public/js/search_specialties.js`
- **الأدمن**:
  - `public/js/admin/extra-storage.js`
  - `public/js/admin/finance.js`
  - `public/js/admin/image-lightbox.js`
  - `public/js/admin/live-search.js`
  - `public/js/admin/plans.js`
  - `public/js/admin/site-stats.js`
  - `public/js/admin/subscriptions.js`
- **العيادة والطبيب**:
  - `public/js/clinic/app.js`, `assistants.js`, `booking-index.js`, `booking_user.js`, `clinic-payments.js`, `live-messages.js`, `live_search.js`, `patient_search.js`, `patients_index.js`, `print.js`
  - `public/js/doctor/stats.js`

---

## 2. المشكلات المكتشفة والأكواد المكررة

1. **تحميل ستايلات الصفحات في الـ Layout العام**:
   - `resources/views/home/layout/app.blade.php` يقوم بتحميل أكثر من 18 ملف CSS دفعة واحدة في كل صفحة (مثل `job-form.css`, `job-details.css`, `contact.css`, `auth.css`, `settings.css`) رغم أنها تابعة لصفحات فردية!
   - `resources/views/admin/layout/app.blade.php` يحمل `admin.css` و `edit.css` و `ratings.css` و `settings.css` و `tokens.css` و `theme.css` و `responsive.css` و `admin-pro.css` معاً.
2. **تضارب وتكرار الـ Design Tokens**:
   - وجود قيم ألوان متعددة (رماديات مختلفة، أزرقات بدرجات متنافرة مثل `#2563eb`, `#1d4ed8`, `#0284c7`, `#007bff`).
   - تباين الـ Border Radiuses والـ Box Shadows في كل ملف دون معيار مركزي.
3. **ملفات patch تراكمية**:
   - مجلد `readability` في الطبيب يحمل ملفات صغيرة تصحح كلاسات سابقة بدلاً من توحيدها.
   - ملف `test.css` في `home/` يحوي آلاف الأسطر المكررة والمختلطة.
4. **استجابة الشاشات (Mobile Breakpoints)**:
   - بعض الجداول في لوحة الأدمن تسبب تمرير أفقي أو تتشوه في شاشات الموبايل الضيقة (320-412px).
   - بطاقات الأطباء في صفحة البحث العام غير مضغوطة على الموبايل وتأخذ ارتفاعاً مبالغاً فيه لكل طبيب.

---

## 3. قائمة صريحة بما يمنع لمسه نهائياً (الوظائف واللوجيك)

### أ. ملفات JS الوظيفية (محظورة من التعديل المنطقي):
- `public/js/clinic/booking-index.js` (إدارة الحجوزات، المواعيد، الفلترة وحالات الحجز)
- `public/js/clinic/booking_user.js` (حجز المريض واختيار المواعيد والتحقق من الهاتف والـ CSRF)
- `public/js/clinic/live_search.js` & `patient_search.js` (البحث التفاعلي اللحظي عن المرضى)
- `public/js/clinic/live-messages.js` (نظام رسائل العيادة المباشرة و WebSocket/Polling)
- `public/js/clinic/assistants.js` (إدارة المساعدين وصلاحياتهم)
- `public/js/clinic/clinic-payments.js` (إدارة الدفعات وحساب المبالغ)
- `public/js/clinic/print.js` (معالجة إعدادات الطباعة والروشتات)
- `public/js/admin/finance.js` (حسابات وأرقام المالية)
- `public/js/admin/plans.js` (تفعيل الباقات والاشتراكات)
- `public/js/admin/subscriptions.js` & `extra-storage.js`
- `public/js/search_doctor.js`, `search_jobs.js`, `search_specialties.js` (البحث والفلاتر وإرسال الطلبات)
- `public/js/push-notifications.js` (WebPush اشتراكات الإشعارات)

### ب. المودالات وعناصر Blade المحمية بالكامل:
- مودالات المساعدين `modal-add-assistant`, `modal-edit-assistant-...`
- مودال دفعات المرضى `edit-payment-modal`
- مودالات الزيارات والروشتات ورفع الملفات (`file-upload-modal`, `file-viewer-modal`)
- مودالات مواعيد العيادة `modal-new-day`, `modal-edit-...`, `modal-delete-...`, `closeReasonModal`
- مودال اعتماد/رفض الطبيب في الأدمن `doctor_pending_modal`
- مودال حجز المريض في صفحة الطبيب `medPatientBookingModal` وجميع حقوله
- مودال حذف الحساب في الإعدادات `confirm-user-deletion`
- جميع معرّفات الـ IDs وحقول الـ inputs (name, value, csrf, method) وأماكن رسائل التحقق `$errors` و `@error`.

---

## 4. خطة الانتقال للمرحلة 2
- إنشاء هيكل المجلدات المنظم تحت `public/css/` (`core/`, `components/`, `layouts/`, `pages/`).
- بناء ملف الـ Design Tokens الموحد `variables.css` مع دعم الوضع الليلي Dark Mode.
- تفكيك التبعيات بحيث يحمل كل layout الملفات المشتركة فقط، وتوجيه كل صفحة لتحميل ملف الـ page الخاص بها عبر `@push('extra_style')`.
