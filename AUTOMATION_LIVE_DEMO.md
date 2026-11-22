# د AWCC Automation ژوندۍ ننداره

دا ننداره یوازې د پوهنتون لپاره جوړه شوې ده. ټول ازمایښتي ریکارډونه په `automation_demo_bills` جدول کې ساتل کېږي. اصلي `billings` جدول، د کاروونکو رولونه، ایمیلونه او اصلي Notifications نه بدلېږي.

## ۱. د پروژې فولډر ته ننوتل

```powershell
cd D:\phpLaravel\server
```

## ۲. د Migration حالت کتل

```powershell
php artisan migrate:status
```

نوی Migration باید د `Pending` په حالت کې ښکاره شي. دا Migration یوازې `automation_demo_bills` جدول جوړوي.

## ۳. د SQL بدلون له تطبیق مخکې کتل

```powershell
php artisan migrate --pretend --path=database/migrations/2026_11_21_010000_create_automation_demo_bills_table.php
```

`--pretend` هېڅ جدول نه جوړوي؛ یوازې هغه SQL ښيي چې Laravel به یې اجرا کړي.

## ۴. یوازې د Demo جدول Migration تطبیقول

```powershell
php artisan migrate --path=database/migrations/2026_11_21_010000_create_automation_demo_bills_table.php
```

دا قومانده نوی Database نه جوړوي او یوازې په موجود `awcc_management` Database کې `automation_demo_bills` جدول زیاتوي.

## ۵. ژوندۍ Automation ننداره اجرا کول

```powershell
php artisan awcc:automation-demo
```

قوماندې به لاندې مراحل وښيي:

1. یو واضح Demo بل د `Pending` حالت او د پرون due date سره جوړېږي.
2. د اصلي سیستم د due-date قانون په کارولو سره `Overdue` کېږي.
3. Notification یوازې د `notified_at` وخت په ثبتولو سره په محلي ډول تمثیل کېږي.
4. دوهم Notification check ثابتوي چې تکراري notification نه ثبتېږي.

هیڅ ایمیل، Queue Job، Laravel Notification یا اصلي Billing ریکارډ نه کارول کېږي.

## ۶. Automated Tests اجرا کول

```powershell
php artisan test --filter=AutomationLiveDemoTest
```

Tests ثابتوي چې:

- اصلي `billings` ریکارډونه نه بدلېږي.
- حالت له `Pending` څخه `Overdue` ته بدلېږي.
- `notified_at` یوازې یو ځل ثبتېږي.
- ایمیل، Notification او Queue Job نه لېږل کېږي.

## مهم یادښت

هر ځل چې `php artisan awcc:automation-demo` اجرا شي، یو نوی او واضح نښه شوی Demo ریکارډ جوړوي. دا ریکارډونه یوازې په `automation_demo_bills` جدول کې وي.
