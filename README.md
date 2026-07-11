# نظام رعاية

نظام متكامل لإدارة وتشغيل أعمال العناية بالمساجد. ويب أبلكيشن مبني على Laravel، واجهة عربية من اليمين لليسار، صلاحيات متعددة الأدوار، وسجل عمليات شامل.

---

## البنية المعمارية

```
┌──────────────────────────────────────────────────────────────┐
│                    واجهات العرض (Blade)                       │
│              المساجد · البلاغات · الزيارات · المشاريع ·       │
│           المصروفات · الملفات · الحوكمة · المستخدمون · سجل     │
├──────────────────────────────────────────────────────────────┤
│                    مسارات التنقل (routes/web.php)              │
│     برمجة وسيطة للصلاحية على كل مسار في النظام بالكامل        │
│        mosques.view · mosques.create · mosques.edit            │
├──────────────┬───────────────┬───────────────┬───────────────┤
│  برمجة       │  برمجة        │  خدمة         │  خدمة         │
│  وسيطة      │  وسيطة       │  سجل العمليات │  مزامنة       │
│  المصادقة    │  الصلاحيات   │  (AuditLog-   │  ووردبريس     │
│  (auth)      │  (Check-      │  Service)     │ (WordPress-   │
│              │  Permission)  │               │  SyncService) │
├──────────────┴───────────────┴───────────────┴───────────────┤
│                    المتحكمات (14 ملف)                         │
│  AuthController · DashboardController · MosqueController ·    │
│  ReportController · VisitController · ProjectController ·     │
│  ExpenseController · FilesReportController ·                  │
│  GovernanceController · UserController · RoleController ·     │
│  AuditLogController · SettingController                       │
├──────────────────────────────────────────────────────────────┤
│                    النماذج (16 ملف)                           │
│  User · Role · Permission · Region · Mosque ·                 │
│  MosqueAttachment · MaintenanceReport ·                       │
│  MaintenanceReportAttachment · FieldVisit · VisitPhoto ·      │
│  Project · Expense · FilesReport · GovernanceRecord ·         │
│  Setting · AuditLog                                           │
├──────────────────────────────────────────────────────────────┤
│                    قاعدة البيانات (21 ترحيل)                   │
│  roles · permissions · role_permissions · regions · users ·   │
│  mosques · mosque_attachments · maintenance_reports ·         │
│  maintenance_report_attachments · field_visits ·              │
│  visit_photos · projects · project_mosques · expenses ·       │
│  files_reports · governance_records · settings ·              │
│  audit_logs · sessions · cache · jobs                         │
├──────────────────────────────────────────────────────────────┤
│                    التخزين الخاص للملفات                       │
│            storage/app/private/ (بدون رابط رمزي عام)           │
│      يتم التقديم عبر مسار مصادق فقط /files/download/          │
└──────────────────────────────────────────────────────────────┘
```

### قرارات التصميم الرئيسية

- **صلاحيات فردية لكل مسار**: كل مسار له برمجة وسيطة خاصة به (`عرض`، `إنشاء`، `تعديل`، `حذف`، `اعتماد`، `نشر`) — لا توجد مجموعات مسارات مشتركة
- **تخزين خاص**: جميع الملفات المرفوعة (صور، ملفات PDF، مرفقات) محفوظة في `storage/app/private/` بدون رابط رمزي عام. يتم تقديم الملفات فقط عبر مسار مصادق
- **سجل العمليات**: كل عملية كتابة (إضافة/تعديل/حذف/تغيير حالة) تُسجَّل تلقائياً عبر `AuditLogService` مع المستخدم والإجراء والوحدة والقيم القديمة/الجديدة
- **مزامنة ووردبريس**: `WordPressSyncService` يُفعَّل عند أحداث النشر، جاهز للإرسال إلى `WORDPRESS_SYNC_URL` المُعرَّف في ملف `.env`

---

## هيكل المشروع

```
backend/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # 14 ملف تحكم
│   │   │   ├── AuthController.php           # المصادقة
│   │   │   ├── DashboardController.php      # لوحة المؤشرات
│   │   │   ├── MosqueController.php         # إدارة المساجد
│   │   │   ├── ReportController.php         # البلاغات والصيانة
│   │   │   ├── VisitController.php          # الزيارات الميدانية
│   │   │   ├── ProjectController.php        # المشاريع والمبادرات
│   │   │   ├── ExpenseController.php        # التكاليف والمصروفات
│   │   │   ├── FilesReportController.php    # الملفات والتقارير
│   │   │   ├── GovernanceController.php     # الحوكمة والإفصاح
│   │   │   ├── UserController.php           # إدارة المستخدمين
│   │   │   ├── RoleController.php           # الأدوار والصلاحيات
│   │   │   ├── AuditLogController.php       # سجل العمليات
│   │   │   └── SettingController.php        # الإعدادات
│   │   └── Middleware/
│   │       └── CheckPermission.php          # التحقق من الصلاحية
│   ├── Models/                   # 16 نموذج Eloquent
│   └── Services/
│       ├── AuditLogService.php               # خدمة سجل العمليات
│       └── WordPressSyncService.php          # خدمة مزامنة ووردبريس
├── config/                        # ملفات الإعدادات
├── database/
│   ├── migrations/                # 21 ملف ترحيل
│   └── seeders/                   # 11 ملف بيانات تجريبية
│       ├── DatabaseSeeder.php                # المُرحّل الرئيسي
│       ├── RegionSeeder.php                  # المناطق
│       ├── RoleSeeder.php                    # الأدوار
│       ├── UserSeeder.php                    # المستخدمون
│       ├── PermissionSeeder.php              # الصلاحيات + المصفوفة
│       ├── MosqueSeeder.php                  # المساجد
│       ├── ProjectSeeder.php                 # المشاريع + المصروفات
│       ├── MaintenanceReportSeeder.php       # بلاغات الصيانة
│       ├── FieldVisitSeeder.php              # الزيارات الميدانية
│       ├── GovernanceSeeder.php              # سجلات الحوكمة
│       └── FilesReportSeeder.php             # الملفات والتقارير
├── resources/views/               # أكثر من 40 واجهة عرض Blade
│   ├── layouts/app.blade.php                 # التخطيط الرئيسي (شريط جانبي + شريط علوي)
│   ├── auth/login.blade.php                  # صفحة تسجيل الدخول
│   ├── dashboard.blade.php                   # لوحة المؤشرات
│   ├── mosques/                              # المساجد: قائمة، إنشاء، تعديل، عرض
│   ├── reports/                              # البلاغات: قائمة، إنشاء، تعديل، عرض
│   ├── visits/                               # الزيارات: قائمة، إنشاء، تعديل، عرض
│   ├── projects/                             # المشاريع: قائمة، إنشاء، تعديل، عرض
│   ├── expenses/                             # المصروفات: قائمة، إنشاء
│   ├── files/                                # الملفات: قائمة، إنشاء
│   ├── governance/                           # الحوكمة: قائمة، إنشاء، تعديل، عرض
│   ├── users/                                # المستخدمون: قائمة، إنشاء، تعديل، الأدوار
│   ├── audit/index.blade.php                 # سجل العمليات
│   └── settings/index.blade.php              # الإعدادات
├── routes/web.php                 # جميع المسارات مع برمجة وسيطة للصلاحيات
├── storage/app/private/           # الملفات المرفوعة (بدون وصول عام)
├── .env.production                # قالب بيئة الإنتاج
├── DEPLOYMENT.md                  # دليل التثبيت والنشر
└── DEVIATIONS.md                  # توثيق الانحرافات عن المواصفات
```

---

## نقاط الوصول

جميع نقاط الوصول تتطلب مصادقة (برمجة وسيطة `auth`) ما لم يُذكر خلاف ذلك. كل نقطة لها برمجة وسيطة صلاحية خاصة بها.

### المصادقة

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/login` | — | صفحة تسجيل الدخول |
| إرسال | `/login` | — | معالجة تسجيل الدخول |
| إرسال | `/logout` | — | تسجيل الخروج |

### لوحة المؤشرات

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/dashboard` | — | لوحة المؤشرات (تتطلب مصادقة) |

### إدارة المساجد

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/mosques` | mosques.view | قائمة المساجد (بحث + فلترة حسب المدينة/الحالة + ترقيم) |
| الحصول على | `/mosques/create` | mosques.create | نموذج الإنشاء |
| إرسال | `/mosques` | mosques.create | حفظ المسجد |
| الحصول على | `/mosques/{id}` | mosques.view | عرض الملف التفصيلي (4 تبويبات) |
| الحصول على | `/mosques/{id}/edit` | mosques.edit | نموذج التعديل |
| تحديث | `/mosques/{id}` | mosques.edit | تحديث المسجد |
| حذف | `/mosques/{id}` | mosques.delete | حذف المسجد |
| إرسال | `/mosques/{id}/attachments` | mosques.edit | رفع مرفق |

### البلاغات والصيانة

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/reports` | reports.view | قائمة البلاغات (فلترة حسب الحالة/المسجد) |
| الحصول على | `/reports/create` | reports.create | نموذج الإنشاء |
| إرسال | `/reports` | reports.create | حفظ البلاغ |
| الحصول على | `/reports/{id}` | reports.view | عرض تفاصيل البلاغ |
| الحصول على | `/reports/{id}/edit` | reports.edit | نموذج التعديل |
| تحديث | `/reports/{id}` | reports.edit | تحديث البلاغ |
| حذف | `/reports/{id}` | reports.delete | حذف البلاغ |
| إرسال | `/reports/{id}/approve` | reports.approve | اعتماد البلاغ |
| إرسال | `/reports/{id}/reject` | reports.approve | رفض البلاغ |

### الزيارات الميدانية

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/visits` | visits.view | قائمة الزيارات (فلترة حسب الحالة/المسجد) |
| الحصول على | `/visits/create` | visits.create | نموذج الإنشاء |
| إرسال | `/visits` | visits.create | حفظ الزيارة |
| الحصول على | `/visits/{id}` | visits.view | عرض تفاصيل الزيارة (صور قبل/بعد) |
| الحصول على | `/visits/{id}/edit` | visits.edit | نموذج التعديل |
| تحديث | `/visits/{id}` | visits.edit | تحديث الزيارة |
| حذف | `/visits/{id}` | visits.delete | حذف الزيارة |
| إرسال | `/visits/{id}/photos` | visits.edit | رفع صور قبل/بعد |
| حذف | `/visit-photos/{id}` | visits.delete | حذف صورة زيارة |

### المشاريع والمبادرات

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/projects` | projects.view | قائمة المشاريع (فلترة حسب التصنيف/الحالة/التاريخ) |
| الحصول على | `/projects/create` | projects.create | نموذج الإنشاء |
| إرسال | `/projects` | projects.create | حفظ المشروع (ربط بمسجد أو أكثر) |
| الحصول على | `/projects/{id}` | projects.view | عرض المشروع + تبويب المصروفات |
| الحصول على | `/projects/{id}/edit` | projects.edit | نموذج التعديل |
| تحديث | `/projects/{id}` | projects.edit | تحديث المشروع |
| حذف | `/projects/{id}` | projects.delete | حذف المشروع |

### التكاليف والمصروفات

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/expenses` | expenses.view | قائمة المصروفات (فلترة حسب المشروع/المسجد/التاريخ) |
| الحصول على | `/expenses/create` | expenses.create | نموذج الإنشاء |
| إرسال | `/expenses` | expenses.create | حفظ المصروف + مرفق |
| حذف | `/expenses/{id}` | expenses.delete | حذف المصروف |

### الملفات والتقارير

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/files` | files.view | قائمة الملفات (فلترة حسب النوع/الحالة) |
| الحصول على | `/files/create` | files.create | نموذج الإنشاء |
| إرسال | `/files` | files.create | حفظ الملف + رفع |
| إرسال | `/files/{id}/approve` | files.approve | اعتماد الملف |
| إرسال | `/files/{id}/reject` | files.approve | رفض الملف |
| إرسال | `/files/{id}/publish` | files.publish | نشر الملف (يُفعّل مزامنة ووردبريس) |

### الحوكمة والإفصاح

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/governance` | governance.view | قائمة السجلات (فلترة حسب النوع/الحالة) |
| الحصول على | `/governance/create` | governance.create | نموذج الإنشاء |
| إرسال | `/governance` | governance.create | حفظ السجل + ملف |
| الحصول على | `/governance/{id}` | governance.view | عرض تفاصيل السجل |
| الحصول على | `/governance/{id}/edit` | governance.edit | نموذج التعديل |
| تحديث | `/governance/{id}` | governance.edit | تحديث السجل |
| حذف | `/governance/{id}` | governance.delete | حذف السجل |
| إرسال | `/governance/{id}/publish` | governance.publish | نشر السجل (يُفعّل مزامنة ووردبريس) |

### المستخدمون والأدوار

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/users` | users.view | قائمة المستخدمين |
| الحصول على | `/users/create` | users.create | نموذج الإنشاء |
| إرسال | `/users` | users.create | حفظ المستخدم |
| الحصول على | `/users/{id}` | users.view | عرض المستخدم |
| الحصول على | `/users/{id}/edit` | users.edit | نموذج التعديل |
| تحديث | `/users/{id}` | users.edit | تحديث المستخدم |
| حذف | `/users/{id}` | users.delete | حذف المستخدم |
| الحصول على | `/roles` | users.view | عرض الأدوار + مصفوفة الصلاحيات |

### سجل العمليات

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/audit-logs` | audit.view | عرض جميع سجلات العمليات |

### الإعدادات

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/settings` | settings.view | صفحة الإعدادات |
| تحديث | `/settings` | settings.edit | تحديث الإعدادات |

### تحميل الملفات (التخزين الخاص)

| الطريقة | المسار | الصلاحية | الوصف |
|---------|--------|----------|-------|
| الحصول على | `/files/download/{path}` | — (مصادقة مطلوبة) | تقديم ملف من التخزين الخاص |

---

## مصفوفة الأدوار والصلاحيات

| الوحدة | مدير عام (R1) | مدير إداري (R2) | مشرف قطاع (R3) | باحث ميداني (R4) | مطّلع (R5) |
|--------|:---:|:---:|:---:|:---:|:---:|
| المساجد | عرض إنشاء تعديل حذف | عرض إنشاء تعديل حذف | عرض تعديل | عرض | عرض |
| البلاغات | عرض إنشاء تعديل حذف اعتماد | عرض إنشاء تعديل اعتماد | عرض إنشاء تعديل اعتماد | عرض إنشاء | عرض |
| الزيارات | عرض إنشاء تعديل حذف اعتماد | عرض اعتماد | عرض إنشاء تعديل اعتماد | عرض إنشاء تعديل | عرض |
| المشاريع | عرض إنشاء تعديل حذف اعتماد | عرض إنشاء تعديل اعتماد | عرض | — | عرض |
| المصروفات | عرض إنشاء تعديل حذف اعتماد | عرض إنشاء تعديل اعتماد | عرض إنشاء | — | عرض |
| الملفات | عرض إنشاء تعديل حذف اعتماد نشر | عرض إنشاء تعديل اعتماد نشر | عرض إنشاء | — | عرض |
| الحوكمة | عرض إنشاء تعديل حذف نشر | عرض إنشاء تعديل نشر | — | — | عرض |
| المستخدمون | عرض إنشاء تعديل حذف | عرض إنشاء تعديل | — | — | — |
| سجل العمليات | عرض | عرض | — | — | — |
| الإعدادات | عرض تعديل | عرض تعديل | — | — | — |
