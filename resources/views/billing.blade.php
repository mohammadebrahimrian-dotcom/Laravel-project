<!DOCTYPE html>
<html lang="ps" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بیل- AWCC سیستم</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}"></head>

<body>
    <!-- Header -->
    <header>
        <div class="container header-container">

            <a href="{{ url('/index') }}" class="logo">
                <span class="logo-icon">📡</span>
                <span>AWCC سیستم</span>
            </a>

            <!-- ✅ Hidden Checkbox -->
            <input type="checkbox" id="menu-toggle">

            <!-- ✅ Hamburger -->
            <label for="menu-toggle" class="mobile-menu-toggle">
<span></span>
<span></span>
<span></span>
</label>

            <nav>
                <ul class="nav-links">
                    <li><a href="{{ url('/index') }}">کور پاڼه</a></li>
                    <li><a href="{{ url('/features') }}">ځانګړتیاوې</a></li>
                    <li><a href="{{ url('/customers') }}">مشتریان</a></li>
                    <li><a href="{{ url('/simcards') }}">سیمکارتونه</a></li>
                    <li><a href="{{ url('/billing') }}">بیل</a></li>
                    <li><a href="{{ url('/contact') }}">اړیکه</a></li>
                </ul>

                <div class="nav-buttons">
                    <a href="{{ route('manage.login') }}" class="btn btn-secondary">مدیریت</a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">ننوتل</a>
                    <a href="{{ route('register') }}" class="btn btn-highlight">نوم لیکنه</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>بیل سیستم</h1>
            <p>د مشتریانو بیلونو،حسابونو او تایداتو مدیریت</p>
        </div>
    </section>

    <!-- Billing Table -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>بیل حسابونه </h2>
                <p>د ټولو مشتریانو بیل تفصیلات</p>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>حساب آی ډی</th>
                            <th>مشتری نوم</th>
                            <th>تلیفون شمېره</th>
                            <th>د تایدیې مبلغ</th>
                            <th>تایدشوی</th>
                            <th>بیلانس</th>
                            <th>حالت</th>
                            <th>نیټه</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>INV001</td>
                            <td>احمد خان</td>
                            <td>0700123456</td>
                            <td>1,500 افغانی</td>
                            <td>1,500 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">تایدشوی</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV002</td>
                            <td> محمدی</td>
                            <td>0700234567</td>
                            <td>2,300 افغانی</td>
                            <td>0 افغانی</td>
                            <td>2,300 افغانی</td>
                            <td><span class="billing-status pending">پاتې</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV003</td>
                            <td>محمد </td>
                            <td>0700345678</td>
                            <td>500 افغانی</td>
                            <td>0 افغانی</td>
                            <td>500 افغانی</td>
                            <td><span class="billing-status overdue">دوخت تیر</td>span></td>
<td>2026-03-15</td>
</tr>
<tr>
<td>INV004</td>
<td> احمد</td>
<td>0700456789</td>
<td>3,200 افغانی</td>
<td>3,200 افغانی</td>
<td>0 افغانی</td>
<td><span class="billing-status paid">تایدشوی</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV005</td>
                            <td>عبدالله </td>
                            <td>0700567890</td>
                            <td>1,800 افغانی</td>
                            <td>1,000 افغانی</td>
                            <td>800 افغانی</td>
                            <td><span class="billing-status pending">پاتې</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV006</td>
                            <td> کریم</td>
                            <td>0700678901</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">تایدشوی</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV007</td>
                            <td>عمر </td>
                            <td>0700789012</td>
                            <td>4,500 افغانی</td>
                            <td>4,500 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">تایدشوی</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV008</td>
                            <td> حسن</td>
                            <td>0700890123</td>
                            <td>2,100 افغانی</td>
                            <td>2,100 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">تایدشوی</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV009</td>
                            <td>یوسف </td>
                            <td>0700901234</td>
                            <td>1,600 افغانی</td>
                            <td>500 افغانی</td>
                            <td>1,100 افغانی</td>
                            <td><span class="billing-status pending">پاتې</span></td>
                            <td>2026-04-01</td>
                        </tr>
                        <tr>
                            <td>INV010</td>
                            <td> احمد</td>
                            <td>0701012345</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td>0 افغانی</td>
                            <td><span class="billing-status paid">تایدشوی</span></td>
                            <td>2026-04-01</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Billing Cards -->
    <section class="billing-section">
        <div class="container">
            <div class="section-title">
                <h2>بیل کارتونه</h2>
                <p>د بیل ساده لید</p>
            </div>

            <div class="billing-grid">
                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">احمدخان</span>
                        <span class="billing-status paid">تاید شوی</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">د تایدیې مبلغ</span>
                            <span class="billing-value amount">1,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">تایدشوی</span>
                            <span class="billing-value">1,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">بیلانس</span>
                            <span class="billing-value balance">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">نیټه</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer"> محمدی</span>
                        <span class="billing-status pending">پاتې</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">د تایدیې مبلغ</span>
                            <span class="billing-value amount">2,300 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">تایدشوی</span>
                            <span class="billing-value">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">بیلانس</span>
                            <span class="billing-value balance">2,300 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">نیټه</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">محمد</span>
                        <span class="billing-status overdue">دوخت تیر</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">د تایدمبلغ</span>
                            <span class="billing-value amount">500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">تایدشوی</span>
                            <span class="billing-value">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">بیلانس</span>
                            <span class="billing-value balance">500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">نیټه</span>
                            <span class="billing-value">2026-03-15</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">احمد</span>
                        <span class="billing-status paid">تاید شوی</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">د تایدیې مبلغ</span>
                            <span class="billing-value amount">3,200 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">تایدشوی</span>
                            <span class="billing-value">3,200 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">بیلانس</span>
                            <span class="billing-value balance">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">نیټه</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">عبدالله </span>
                        <span class="billing-status pending">پاتې</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">د تایدیې مبلغ</span>
                            <span class="billing-value amount">1,800 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">تاید شوی</span>
                            <span class="billing-value">1,000 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">بیلانس</span>
                            <span class="billing-value balance">800 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">نیټه</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>

                <div class="billing-card">
                    <div class="billing-header">
                        <span class="billing-customer">عمر </span>
                        <span class="billing-status paid">تاید شوی</span>
                    </div>
                    <div class="billing-details">
                        <div class="billing-item">
                            <span class="billing-label">د تادیې مبلغ</span>
                            <span class="billing-value amount">4,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">تاید شوی</span>
                            <span class="billing-value">4,500 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">بیلانس</span>
                            <span class="billing-value balance">0 افغانی</span>
                        </div>
                        <div class="billing-item">
                            <span class="billing-label">نیټه</span>
                            <span class="billing-value">2026-04-01</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>د اړیکې معلومات</h3>
                    <p>📶 کابل، افغانستان</p>
                    <p>📞 0700123456</p>
                    <p>✉️ info@awcc.af</p>
                </div>

                <div class="footer-section">
                    <h3>تړل شوي لینکونه</h3>
                    <a href="{{ url('/index') }}">کور پاڼه</a>
                    <a href="{{ url('/features') }}">ځانګړتیاوې</a>
                    <a href="{{ url('/customers') }}">مشتریان</a>
                    <a href="{{ url('/simcards') }}">سیمکارتونه</a>
                </div>
                <div class="footer-section">
                    <h3>قانوني معلومات</h3>
                    <a href="#">د محرمیت پالیسي</a>
                    <a href="#">د کارونې شرایط</a>
                    <a href="#">د تایدیې شرایط</a>
                </div>
                <div class="footer-section">
                    <h3>ټولې اړیکی</h3>
                    <div class="social-links">
                        <span class="social-link" aria-hidden="true">f</span>
                        <span class="social-link" aria-hidden="true">X</span>
                        <span class="social-link" aria-hidden="true">◎</span>
                        <span class="social-link" aria-hidden="true">in</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2026 د افغان وایرلس مخابراتي شرکت. ټول حقونه خوندي دي.</p>
            </div>
        </div>
    </footer>
</body>

</html>