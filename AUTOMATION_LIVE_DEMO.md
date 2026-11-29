# د AWCC Automation خوندي ژوندۍ ننداره

## مهم بدلون

پخوانۍ لاسي `awcc:automation-demo` قومانده او د **Run Demo** تڼۍ د Production-oriented Automation Center څخه لرې شوې دي. پخوانی `automation_demo_bills` جدول او تاریخي معلومات نه دي حذف شوي، خو نور باید د نوې نندارې لپاره ونه کارول شي.

اوسنی Automation Center یوازې د اتومات اجراوو د څارنې لپاره دی؛ له Web پاڼې څخه Production Command نه چلوي.

## ۱. پروژه چالانول

```powershell
cd D:\phpLaravel\server
php artisan serve
```

د فعال Admin حساب په وسیله Login وکړئ او دا پته خلاصه کړئ:

```text
http://127.0.0.1:8000/manage/automation
```

## ۲. د Automation Center ننداره

استاد ته دا برخې وښایئ:

- Billing Automation؛
- SIM Lifecycle؛
- Package Lifecycle؛
- Queue Health؛
- Automatic Execution History؛
- Audit History.

تشریح کړئ چې Manual Run تڼۍ نشته او هر Run د Scheduler یا Queue د سرچینې له مخې جلا ثبتېږي.

## ۳. د Scheduler تنظیم تاییدول

```powershell
php artisan schedule:list
```

دا قومانده یوازې تنظیم شوي وختونه ښيي او هېڅ Production Record نه بدلوي.

## ۴. خوندي Automated Tests

```powershell
php artisan test --compact
```

Tests په SQLite `:memory:` کې اجرا کېږي؛ موجود `awcc_management` معلومات نه بدلوي. د ۲۰۲۶-۱۱-۲۵ وروستۍ تایید شوې نتیجه:

```text
100 tests passed
836 assertions
0 failures
```

## ۵. د Production خوندیتوب

- Real SIM deactivation غیرفعال دی؛
- SMS او Email delivery غیرفعال دي؛
- Paid auto-renewal غیرفعال دی؛
- Unverified activity د SIM د فعالیت په توګه نه منل کېږي؛
- د Queue شپږ موجود Jobs د جلا اجازې پرته نه اجرا کېږي؛
- په Windows کې Scheduler او Queue Worker لا د OS په کچه نصب شوي نه دي.

د بشپړ مهالویش، Windows configuration او خوندي نندارې لپاره [docs/AUTOMATION_GUIDE.md](docs/AUTOMATION_GUIDE.md) او [docs/PRESENTATION_GUIDE_PS.md](docs/PRESENTATION_GUIDE_PS.md) وګورئ.
