# الخطوة 1: تصميم قاعدة البيانات وERD لمنصة AdzAir

> هذه الوثيقة تشرح البنية الأولية لقاعدة البيانات الخاصة بمنصة شبكة إعلانية متعددة الأدوار، مع التركيز على القابلية للتوسع، الأداء العالي، ودعم متطلبات المعلنين والناشرين والإدارة.

## 1) نظرة معمارية سريعة

المنصة مبنية حول ثلاثة محاور رئيسية:

1. **إدارة الهوية والصلاحيات**: المستخدمون، الأدوار، التحقق، الأمان.
2. **محرك الإعلانات والقياس**: الحملات، المواد الإعلانية، المناطق الإعلانية، الانطباعات، النقرات، الإحصاءات.
3. **المعاملات والتشغيل**: المحافظ، الإيداعات، السحوبات، التذاكر، الإشعارات، الإعدادات، مكافحة الاحتيال.

## 2) القرارات التصميمية الأساسية

- استخدام جدول `users` موحد مع حقل `role` بدل جداول منفصلة للمعلنين والناشرين لتبسيط المصادقة وإدارة الصلاحيات.
- فصل البيانات التشغيلية الحساسة في جداول مستقلة مثل المحافظ والمعاملات والسحوبات والإيداعات.
- فصل السجلات عالية الحجم (`impressions`, `clicks`) عن الجداول التحليلية المجمعة (`hourly_stats`, `daily_stats`) لتحسين الأداء.
- دعم التوسع مستقبلًا عبر تقسيم جداول التتبع زمنيًا أو أرشفتها لاحقًا.
- اعتماد جداول مرجعية للفئات، اللغات، والدول متى احتجنا إلى توسيع المنظومة.

## 3) مخطط العلاقات ERD

```mermaid
erDiagram
    users ||--o{ domains : owns
    users ||--o{ ad_zones : creates
    users ||--o{ campaigns : owns
    users ||--o{ deposits : makes
    users ||--o{ withdrawals : requests
    users ||--o{ transactions : has
    users ||--o{ support_tickets : opens
    users ||--o{ notifications : receives
    users ||--o{ activity_logs : generates
    users ||--o{ api_keys : owns
    users ||--o{ two_factor_secrets : secures

    domains ||--o{ domain_verifications : verifies
    domains ||--o{ ad_zones : contains

    campaigns ||--o{ ad_creatives : contains
    campaigns ||--o{ campaign_targeting_rules : targets
    campaigns ||--o{ campaign_budgets : limits
    campaigns ||--o{ impressions : serves
    campaigns ||--o{ clicks : receives
    campaigns ||--o{ conversion_pixels : tracks

    ad_zones ||--o{ impressions : renders
    ad_zones ||--o{ clicks : clicks

    ad_creatives ||--o{ impressions : shown
    ad_creatives ||--o{ clicks : clicked

    deposits ||--|| transactions : records
    withdrawals ||--|| transactions : records

    support_tickets ||--o{ ticket_replies : contains

    users ||--o{ fraud_logs : flagged
    campaigns ||--o{ fraud_logs : impacted
    ip_blacklist ||--o{ fraud_logs : matches

    languages ||--o{ pages : localizes
    languages ||--o{ blog_posts : localizes

    pricing_rules }o--|| countries : applies_to
    revenue_shares }o--|| countries : applies_to
```

## 4) الوحدات الأساسية والجداول المقترحة

### أ) الهوية والمستخدمون
- `users`: الحسابات الأساسية لكل الأدوار.
- `user_profiles`: البيانات الشخصية الإضافية.
- `kyc_verifications`: ملفات التحقق للمعلنين/الناشرين.
- `api_keys`: مفاتيح API.
- `two_factor_secrets`: إعدادات 2FA.

### ب) الناشرون والمواقع والمناطق الإعلانية
- `domains`: المواقع المضافة من قبل الناشرين.
- `domain_verifications`: سجلات التحقق عبر DNS أو meta tag.
- `ad_zones`: مناطق عرض الإعلانات داخل مواقع الناشرين.

### ج) المعلنون والحملات
- `campaigns`: الحملات الإعلانية.
- `ad_creatives`: المواد الإبداعية.
- `campaign_targeting_rules`: قواعد الاستهداف المرنة.
- `campaign_budgets`: حدود الميزانيات والإنفاق اليومي.
- `conversion_pixels`: وحدات تتبع التحويل.

### د) المحفظة والماليات
- `wallets`: رصيد كل مستخدم.
- `transactions`: سجل مالي موحد.
- `deposits`: طلبات شحن الرصيد.
- `withdrawals`: طلبات السحب للناشرين.
- `invoices`: فواتير قابلة للتوليد PDF.

### هـ) التتبع والتحليلات
- `impressions`: سجل الانطباعات عالي الحجم.
- `clicks`: سجل النقرات عالي الحجم.
- `hourly_stats`: إحصاءات مجمعة لكل ساعة.
- `daily_stats`: إحصاءات مجمعة يومية.

### و) التشغيل والدعم
- `support_tickets`
- `ticket_replies`
- `notifications`
- `activity_logs`
- `settings`
- `languages`
- `pages`
- `blog_posts`

### ز) مكافحة الاحتيال والتسعير
- `fraud_logs`
- `ip_blacklist`
- `pricing_rules`
- `revenue_shares`
- `countries`

## 5) تفصيل أهم العلاقات

### المستخدمون
- المستخدم الواحد يمكن أن يكون **معلنًا** أو **ناشرًا** أو **مشرفًا** عبر الحقل `role`.
- لكل مستخدم محفظة واحدة `wallets`.
- يمكن للمستخدم امتلاك عدة حملات أو عدة مواقع حسب دوره.

### الحملات
- كل حملة ترتبط بمعلن واحد.
- كل حملة قد تحتوي على عدة مواد إعلانية.
- كل حملة تملك قواعد استهداف متعددة بدل تخزين كل شيء في أعمدة كثيرة غير مرنة.

### المواقع والمناطق الإعلانية
- كل ناشر يضيف عدة نطاقات.
- كل نطاق يحتوي على عدة مناطق إعلانية.
- المنطقة الإعلانية تحدد المقاسات والأنواع المسموحة وفلترة المحتوى.

### القياس
- الانطباع والنقرة يرتبطان غالبًا بـ:
  - الحملة
  - المادة الإعلانية
  - المنطقة الإعلانية
  - النطاق
  - عنوان IP / User Agent / البلد / الجهاز
- الإحصاءات اليومية/الساعة تُبنى من هذه السجلات عبر الـ queues والـ scheduled jobs.

## 6) اعتبارات الأداء

- جداول `impressions` و`clicks` يجب أن تُقسَّم لاحقًا حسب التاريخ مثلًا بالشهر.
- إضافة فهارس مركبة على:
  - `campaign_id, created_at`
  - `zone_id, created_at`
  - `publisher_id, date`
  - `advertiser_id, date`
- تخزين الإحصاءات المجمعة لتسريع التقارير بدل القراءة المباشرة من السجلات الخام.
- استخدام Redis لتخزين نتائج الاستهداف والإعدادات العامة والـ rate limiting.

## 7) اعتبارات الأمان

- تخزين كلمات المرور عبر Laravel Hashing.
- تخزين `api_keys` بشكل مُهشَّم وليس كنص خام.
- تسجيل البصمات المهمة مثل IP وUser-Agent داخل السجلات المالية وسجلات الاحتيال.
- استخدام Soft Deletes في الجداول التشغيلية الحساسة عند الحاجة.

## 8) خطة التنفيذ بعد هذه الخطوة

بعد اعتماد هذا التصميم، الخطوة التالية ستكون:
1. تثبيت Laravel 11 وإعداد MySQL/Redis.
2. توليد الموديلات، الـ migrations، والـ enums الأساسية.
3. بناء نظام التسجيل متعدد الأدوار والتحقق من البريد.
4. ثم الانتقال إلى لوحة المعلن والناشر والإدارة بشكل تدريجي.

## 9) ملاحظات مهمة قبل بدء Step 2

- لأن المستودع الحالي لا يحتوي بعد على مشروع Laravel كامل، تم في هذه الخطوة تجهيز **تصميم ERD + ملفات migrations أولية** كأساس معماري.
- في الخطوة التالية يمكنني إنشاء مشروع Laravel كامل وربط هذه الجداول داخله إذا أردت.
