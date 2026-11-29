# د AWCC پروژې ژوندۍ ننداره — د پوهنتون لپاره

## د نندارې هدف

په دې ننداره کې باید استاد ته په عملي ډول ثابته شي چې Authentication، Roles، Dashboard، CRUD، Relationships، Automation، Reports او Tests واقعاً کار کوي. یوازې تڼۍ مه ښایئ؛ د هرې برخې تر شا Route، Database او نتیجه هم تشریح کړئ.

## له نندارې مخکې

په PowerShell کې:

```powershell
cd D:\phpLaravel\server
php artisan serve
```

په بل PowerShell کې د وضعیت خوندي کتنه:

```powershell
php artisan migrate:status
php artisan schedule:list
```

`migrate:fresh`، `migrate:refresh`، `db:wipe` او `queue:work` مه اجرا کوئ.

## ۱. Login، Register او Role-based Access

1. د فعال Admin حساب په وسیله Login وکړئ.
2. وښایئ چې Login وروسته Session بدلېږي او Dashboard ته ځي.
3. په Sidebar کې Customers، SIM Cards، Billing، Services، Reports، Users او Automation Center وښایئ.
4. تشریح کړئ چې Admin ټولې اداري برخې ویني، Employee محدود Management ته داخلېږي، او Customer `/manage` ته 403 اخلي.
5. Logout د POST او CSRF له لارې اجرا کېږي.

استاد ته ووایئ:

> سیستم درې Role لري: Admin، Employee او Customer. Middleware د User حالت او Role دواړه په Server کې ګوري؛ یوازې د Menu پټول امنیت نه دی.

## ۲. Dashboard او حقیقي معلومات

`http://127.0.0.1:8000/manage` خلاص کړئ.

دا موارد وښایئ:

- د Customers، SIMs، Services او Bills شمېر؛
- Paid، Pending او Overdue حالتونه؛
- Revenue او Collection Rate؛
- Monthly Revenue او Billing Status charts؛
- د period filter بدلون.

تشریح کړئ چې `DashboardController` معلومات له MySQL څخه راټولوي؛ fake statistics نه کارول کېږي.

## ۳. CRUD، Search، Filter، Sort او Pagination

Customers، SIM Cards او Billing پاڼې پرانیزئ.

1. Search وکاروئ.
2. Status یا Date filter وکاروئ.
3. Sort direction بدله کړئ.
4. Pagination وښایئ.
5. Create/Edit form validation وښایئ، خو د نندارې لپاره اصلي production record مه حذف کوئ.

تشریح کړئ چې ټول query parameters په Server کې whitelist او validate کېږي.

## ۴. Models او Relationships

د یوه Customer detail page کې د هغه SIMs او Bills وښایئ.

د Many-to-Many لپاره دا څلور شواهد بیان کړئ:

1. Pivot table: `service_simcard`
2. Foreign keys: `simcard_id` او `service_id`
3. Models: `Simcard::services()` او `Service::simcards()`
4. عملي استعمال: Admin package activation، expiration date، warning او lifecycle processing

د production معلوماتو له بدلولو پرته test اجرا کړئ:

```powershell
php artisan test --filter=test_simcards_and_services_have_a_real_many_to_many_package_relationship
```

تمه شوې نتیجه: test بریالی کېږي، package په in-memory database کې فعالېږي، دواړه relationship directions ثابتېږي، او duplicate pair رد کېږي.

## ۵. Automation

لومړی مهالویش وښایئ:

```powershell
php artisan schedule:list
```

مهم وختونه:

- Overdue status update: `00:05`
- Due bill notifications: `08:00`
- Overdue Admin notifications: `08:00`
- Daily billing report: `23:55`

یوازې خوندي heartbeat اجرا کړئ:

```powershell
php artisan schedule:test --name=awcc:automation-heartbeat --no-interaction
```

بیا `/manage/automation` کې Scheduler/Queue history وښایئ. که د persistent log تازه ثبت عملي ښودل غواړئ، `schedule:run` یوازې هغه وخت اجرا کړئ چې `schedule:list` ثابت کړي په همدې دقیقه کې بل production task Due نه دی. عادي ننداره کې `schedule:test` خوندي انتخاب دی.

د شپږو موجودو Queue Jobs لپاره `queue:work` مه چلوئ. دا Jobs د overdue bills لپاره Admin in-app notifications او reminder-cycle records جوړوي.

تشریح کړئ:

> Scheduler کارونه په ټاکلي وخت Queue ته سپاري. Job د اجرا پر مهال د Bill حالت بیا ګوري. Unique job ID او `billing_reminder_cycles` د تکراري notification مخه نیسي. Execution Store د success، failure، timestamp او processed count log ساتي.

## ۶. Reports، PDF او Excel

`/manage/reports` خلاص کړئ.

1. Date، Status او Customer filters وکاروئ.
2. AFN totals او status summary وښایئ.
3. **Download PDF** وکاروئ او فایل خلاص کړئ.
4. **Export Excel** وکاروئ او `.xlsx` فایل په Excel یا compatible viewer کې خلاص کړئ.
5. CSV export هم وښایئ.

مهم توپیر:

- **Download PDF**: Laravel په Server کې د DomPDF له لارې مستقیم PDF جوړوي.
- **Print Report / Save as PDF**: Browser print dialog کاروي؛ دا جلا Print-to-PDF لاره ده.

د ارزونې پر مهال تولید شوی مستقیم PDF د PDF 1.7، A4 او valid file په توګه پرانیستل شوی، او XLSX د OOXML ZIP/XML workbook په توګه تایید شوی.

مهمه رښتینې یادونه: د English مستقیم PDF سم دی. DomPDF د پښتو/دري ځینې نښلېدونکي توري سم نه shape کوي؛ د پښتو/دري لپاره **Print Report / Save as PDF** وکاروئ، ځکه Browser RTL HTML سم چاپوي. دا محدودیت له استاد څخه مه پټوئ.

## ۷. Automated Tests

```powershell
php artisan test
```

تایید شوې وروستۍ نتیجه:

```text
100 tests passed
836 assertions
0 failures
```

تشریح کړئ چې tests په SQLite `:memory:` کې اجرا کېږي او `awcc_management` نه بدلوي.

## د استاد احتمالي پوښتنې

### ولې Many-to-Many حقیقي دی؟

ځکه یو SIM څو Packages لرلی شي او یو Service د څو SIM کارتونو لپاره فعالېدای شي. Pivot table یوازې IDs نه، بلکې activation، expiration، status، renewal او warning state هم ساتي.

### Duplicate Notification څنګه بندېږي؟

د Queue unique ID، `billing_reminder_cycles` unique pair، lifecycle timestamp او audit deduplication key په وسیله.

### Automation ولې AI نه دی؟

پروژې د rubric له دوو انتخابونو Automation غوره کړی. Scheduler، Queue Jobs، Notifications، status updates، reports او logs د همدې انتخاب عملي implementation دی.

### ولې Real SIM نه غیرفعالېږي؟

ځکه verified telecom activity provider او رسمي approval نه شته. سیستم simulation/safety mode ساتي او `updated_at` د network activity په توګه نه مني.

### PDF او Print-to-PDF څه توپیر لري؟

Direct PDF په Server کې د DomPDF له لارې جوړېږي او download کېږي. Print-to-PDF د Browser چاپ dialog دی. پروژه دواړه لري، خو د PDF mark لپاره direct server export ثبوت دی.

## وروستۍ جمله

> د AWCC سیستم یوازې ښکلی Dashboard نه دی؛ Authentication، Roles، CRUD، Eloquent Relationships، Scheduler، Queue، Notifications، PDF/XLSX Reports او ۱۰۰ automated tests لري. ټولې نمرې د اجرا کېدونکي code او database evidence پر بنسټ ثابتې دي.
