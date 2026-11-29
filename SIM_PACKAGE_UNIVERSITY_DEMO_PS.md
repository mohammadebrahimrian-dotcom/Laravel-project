# د AWCC د SIM او Package Lifecycle ژوندۍ ننداره

## د نندارې هدف

په دې ننداره کې استاد ته ښودل کېږي چې سیستم څنګه:

- د SIM کارت ۷۵ ورځنۍ بې‌فعالیتي تشخیصوي؛
- په ۹۰ ورځو کې SIM د Dormant Candidate په توګه پېژني؛
- د نوي تایید شوي فعالیت په راتلو سره پخوانی Warning او Dormant حالت لغوه کوي؛
- SIM کارت له Package/Service سره د `service_simcard` Pivot Table له لارې نښلوي؛
- د Package د ختمېدو خبرتیا او Expiration محاسبه کوي؛
- د تکراري Audit Event مخه نیسي؛
- اصلي SIM، Customer، Service، Billing او User معلومات نه بدلوي.

## ۱. سیستم چالانول

په PowerShell کې:

```powershell
cd D:\phpLaravel\server
php artisan serve
```

بیا په Browser کې دا پته خلاصه کړئ:

```text
http://127.0.0.1:8000/manage/automation
```

د فعال Admin حساب په وسیله Login وکړئ.

## ۲. د امنیت تنظیمات ښودل

د Automation Center په SIM Lifecycle برخه کې دا موارد استاد ته وښایئ:

- Mode: `Simulation`
- Automatic SIM Inactivation: `Disabled`
- Activity Import: `Disabled`
- Email: `Disabled`
- SMS: `Disabled`
- Paid Auto-Renewal: `Disabled`

تشریح کړئ چې تر واقعي Telecom Activity Integration پورې سیستم اصلي SIM نه غیرفعالوي.

## ۳. د خوندي ژوندۍ نندارې اجرا

Automation Center اوس قصداً `read-only` دی. پخوانۍ **Run Lifecycle Simulation** تڼۍ او لاسي Demo Command لرې شوي، څو Manual اجرا د Automatic اجرا په نوم ونه ښودل شي.

په PowerShell کې لومړی مهالویش وښایئ:

```powershell
php artisan schedule:list
```

بیا خوندي Lifecycle Tests اجرا کړئ:

```powershell
php artisan test --filter=SimPackageLifecycleTest
```

Tests په SQLite `:memory:` کې اجرا کېږي او د Production Business Tables معلومات نه بدلوي. په Automation Center کې موجود timestamp لرونکي Scheduler/Queue History او `automation_audit_logs` استاد ته وښایئ.

## ۴. د SIM د ۷۵ ورځو سناریو

په Audit History یا د Test output کې دا Event/قاعده وښایئ:

```text
SIM Inactivity Warning
```

Before حالت کې:

- SIM فعال دی؛
- وروستی تایید شوی فعالیت ۹۱ ورځې پخوانی دی؛
- Warning نشته.

After حالت کې:

- د ۷۵ ورځو Warning Timestamp موجود دی؛
- SIM لا هم `Active` دی؛
- هېڅ SMS یا Email نه دی استول شوی.

## ۵. د SIM د ۹۰ ورځو سناریو

دا Event وښایئ:

```text
SIM Dormant Candidate
```

تشریح کړئ:

- په ۹۰ ورځو کې SIM یوازې Dormant Candidate کېږي؛
- SIM `Inactive` نه کېږي؛
- `inactivated_at` خالي پاتې کېږي؛
- د Approval او Grace Period پرته غیرفعالول منع دي.

## ۶. د نوي فعالیت له امله Cancellation

دا Event وښایئ:

```text
Verified Activity Cancelled Inactivity
```

Before حالت کې Warning او Dormant Candidate موجود وي.

After حالت کې:

- نوی تایید شوی Activity Timestamp ثبت شوی وي؛
- Warning پاک شوی وي؛
- Dormant Candidate پاک شوی وي؛
- په Footer کې **Pending inactivity cancelled** ښکاري.

## ۷. د SIM او Package د Many-to-Many اړیکه

دا Event وښایئ:

```text
Package Activated
```

After حالت کې دا معلومات ښکاري:

```text
relationship: belongsToMany
pivot_table: service_simcard
linked: true
status: Active
```

تشریح کړئ چې:

- یو SIM څو Services/Packages لرلی شي؛
- یو Service له څو SIM کارتونو سره تړل کېدای شي؛
- اړیکه په `service_simcard` Pivot Table کې ساتل کېږي.

## ۸. Package Warning او Expiration

لومړی دا Event وښایئ:

```text
Package Expiration Warning
```

بیا دا Event وښایئ:

```text
Package Expired
```

Before حالت `Active` او After حالت `Expired` وي.

تشریح کړئ:

- له Customer Balance څخه پیسې نه دي کمې شوې؛
- Paid Renewal نه دی ادعا شوی؛
- Auto-Renewal غیرفعال دی؛
- ټول بدلونونه یوازې Simulation Audit State دي.

## ۹. د Duplicate Prevention ثبوت

دا Event وښایئ:

```text
Duplicate Event Prevented
```

په Footer کې **Duplicate prevented** ښکاري.

تشریح کړئ چې د `deduplication_key` Unique Index د یوه Event د بیا ثبت مخه نیسي. د `SIM Inactivity Warning` Event باید یوازې یو ځل موجود وي.

## ۱۰. Audit History

د Audit History په جدول کې دا معلومات وښایئ:

- Category: `lifecycle_demo`
- Mode: `Simulation`
- Source: `university_demo`
- Event Type
- دقیق Timestamp

هر ثبت شوی automatic run خپله Source او Timestamp لري؛ زاړه simulation events هم په روښانه `Simulation` Mode پېژندل کېږي.

## لنډه پایله

استاد ته ووایئ:

> دا سیستم د Production په شان Lifecycle Rules، Scheduler، Queue، Audit Log، Idempotency او Many-to-Many Relationship لري؛ خو د پوهنتون ننداره په Simulation Mode کې ده او هېڅ اصلي SIM یا د مشتری معلومات نه بدلوي.
