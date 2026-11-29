# د پوهنتون د پریزنټېشن لارښود

## ۱. د پروژې لنډه پېژندنه

السلام علیکم! زما د پروژې نوم **AWCC Telecom Management System** دی. دا پروژه مې د Laravel 13، PHP 8.3 او MySQL په وسیله جوړه کړې ده. موخه یې دا ده چې د مخابراتي شرکت مشتریان، سیمکارتونه، خدمات، بسته‌جات، بیلونه، کارنان، راپورونه او اتومات کارونه په یوه خوندي سیسټم کې مدیریت شي.

## ۲. اصلي ستونزه

که معلومات په جلا فایلونو یا کاغذي بڼه وساتل شي، د مشتری، سیمکارت، خدمت او بیل ترمنځ اړیکه روښانه نه وي. د overdue بیلونو معلومول، راپور جوړول او د لاسرسي کنټرول هم ستونزمن کېږي. زما پروژه دا معلومات په `awcc_management` ډیټابیس کې منظم او د Laravel د اصولو له مخې اداره کوي.

## ۳. مهم اهداف

- د Laravel MVC عملي کول
- خوندي CRUD عملیات
- د Admin، Employee او Customer رولونه
- د حقیقي database معلوماتو Dashboard
- د SIM او Service Many-to-Many اړیکه
- د Billing راپورونه او automation
- پښتو، دري او انګلیسي ژبې
- Responsive او AWCC-branded UI

## ۴. د MVC تشریح

**Model** له ډیټابیس سره اړیکه لري؛ لکه `Customer`, `Simcard`, `Billing`, `Service` او `User`.

**View** د Blade پاڼې دي چې کارن ته فورمونه، جدولونه او Dashboard ښيي.

**Controller** د request، validation، business flow او response مسؤلیت لري.

Routes درخواست مناسب Controller ته لېږي، Middleware امنیت تطبیقوي، او Eloquent Models له MySQL سره کار کوي.

## ۵. د Database اړیکې

- یو User کېدای شي یو Customer profile ولري.
- یو Customer ډېر SIM Cards او ډېر Billings لري.
- Customers او Services د `customer_service` له لارې Many-to-Many دي.
- SIM Cards او Services د `service_simcard` له لارې Many-to-Many دي.
- په package pivot کې activation، expiration، status، warning او renewal معلومات ساتل کېږي.

استاد ته ووایاست چې foreign keys، unique constraints او indexes د data integrity ساتنه کوي.

## ۶. د رولونو عملي Demo

1. د Admin حساب سره Login شئ.
2. `/manage` Dashboard وښایئ.
3. **Users & Roles** او **Automation Center** خلاص کړئ.
4. تشریح کړئ چې Employee operational CRUD او reports لیدلی شي، خو Users او Automation Center نه شي خلاصولی.
5. تشریح کړئ چې Customer ته `/manage` کې 403 ورکول کېږي.

رول middleware په سخت ډول د رول نوم پرتله کوي، او `active` middleware غیر فعال کارن logout کوي.

## ۷. د CRUD Demo

د تولیدي معلوماتو د بې‌ځایه بدلون پر ځای له مخکې موجود record وښایئ:

- Customers list: search، sorting او pagination
- Customer details: SIMs، Bills او Services
- SIM detail: مالک او package relationship
- Billing detail: amount، status او due date
- Reports: filter او export

که استاد د Create/Edit/Delete پوښتنه وکړي، فورمونه وښایئ خو د حقیقي record حذف مه کوئ.

## ۸. د Dashboard تشریح

Dashboard fake statistics نه کاروي. Controller له MySQL څخه Customers، SIMs، Services، Bills، Paid Revenue، Overdue او Package معلومات راټولوي. Charts ته معلومات د server له خوا د JSON په بڼه ورکول کېږي. د ۳، ۶ او ۱۲ میاشتو filter ملاتړ شته.

## ۹. د راپورونو Demo

1. **Reports** خلاص کړئ.
2. د نېټې، status یا customer filter وکاروئ.
3. HTML summary او AFN totals وښایئ.
4. CSV، Excel او PDF buttons تشریح کړئ.

CSV د formula injection مخنیوی لري، XLSX حقیقي Open XML فایل دی، او PDF کې remote resources بند دي.

## ۱۰. د Automation خوندي Demo

Automation Center یوازې Admin ته او read-only دی. هېڅ Run Demo button نه لري.

په PowerShell کې:

```powershell
Set-Location D:\phpLaravel\server
php artisan schedule:list
php artisan awcc:billing-overdue-notifications
```

دوهم command یوازې dry-run دی؛ `--dispatch` مه ورزیاتوئ.

بیا isolated tests وښایئ:

```powershell
php artisan test --compact tests\Feature\AutomationCenterTest.php
php artisan test --compact tests\Feature\SimPackageLifecycleTest.php
```

تشریح: tests د memory SQLite کاروي، نو اصلي MySQL records نه بدلوي.

## ۱۱. د Billing Automation تشریح

- `00:05` — د تېرې due date Pending بیل Overdue کوي.
- `08:00` — eligible customer reminders ګوري.
- `08:00` — Admin ته duplicate-safe in-app notification برابروي.
- `23:55` — ورځنی billing CSV report جوړوي.

Duplicate مخنیوی د unique job ID او `billing_reminder_cycles` unique constraint په وسیله کېږي.

## ۱۲. د SIM او Package Lifecycle تشریح

- یوازې verified telecom activity منل کېږي؛ `updated_at` usage نه ګڼل کېږي.
- په ۷۵ ورځو کې warning policy ارزول کېږي.
- په ۹۰ ورځو کې dormant candidate پېژندل کېږي.
- حقیقي SIM په اتومات ډول نه غیرفعالېږي.
- Package reminder د expiry درې calendar ورځې مخکې محاسبه کېږي.
- Paid renewal د verified payment پرته نه ترسره کېږي.

ټول خطرناک production flags بند دي.

## ۱۳. Security تشریح

- Laravel authentication او hashed passwords
- CSRF tokens
- Server-side validation
- Role او Active middleware
- Login rate limit
- Eloquent query bindings د SQL injection پر وړاندې
- Blade escaping د XSS پر وړاندې
- Private profile photos
- Masked public customer phone numbers
- `.env` په Git کې نشته

## ۱۴. د ازموینو پایله

د ۲۰۲۶ د نومبر په ۲۵مه وروستۍ نتیجه:

- ټول tests: **۱۰۰**
- بریالي: **۱۰۰**
- ناکام: **۰**
- Assertions: **۸۳۶**
- Pint: بریالی
- Blade compilation: بریالی
- Composer validation: بریالی

## ۱۵. رښتینی پاتې محدودیت

Laravel schedules تعریف شوي، خو په Windows کې Task Scheduler او دوامداره Queue Worker د audit پر وخت فعال ونه لیدل شول. شپږ پخواني Admin notification jobs pending دي. تر worker مخکې باید وکتل شي. دا د deployment کار دی، نه د Laravel د business logic نیمګړتیا.

## ۱۶. احتمالي شفاهي پوښتنې

### ولې MVC؟

ځکه چې data، UI او request logic جلا کوي؛ testing او maintenance اسانه کېږي.

### Middleware څه کوي؟

د request له Controller مخکې authentication، role، status او locale کنټرولوي.

### Many-to-Many څه ده؟

یو SIM ډېر Services او یو Service ډېر SIMs لرلای شي؛ منځنی `service_simcard` جدول اړیکه او lifecycle معلومات ساتي.

### Duplicate notification څنګه بندېږي؟

Unique queued job او database unique cycle/deduplication key کارول کېږي.

### ولې automation بشپړ production نه بولئ؟

ځکه real network activity، payment، SMS provider او Windows runners لا نه دي تایید او فعال شوي. سیستم safety-first دی او غلط ادعا نه کوي.

### SQL injection ولې نه کېږي؟

Eloquent او Query Builder bound parameters کاروي، او sort/filter columns allowlist شوي دي.

### Tests اصلي database خرابوي؟

نه. `phpunit.xml` د in-memory SQLite کاروي.

## ۱۷. پایله

دا پروژه د پوهنتون د code submission او خوندي local presentation لپاره چمتو ده. CRUD، roles، reports، localization، relationships، dashboard، security او automation architecture تایید شوي دي. پاتې کار د production deployment او حقیقي مخابراتي/تادیاتي provider integration دی.
