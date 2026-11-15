<!DOCTYPE html>
<html lang="ps" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشتریان - AWCC سیستم</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>
    @include('partials.header')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>مشتریان</h1>
            <p>د افغان وایرلس ټول مشتریانو لیست</p>
        </div>
    </section>
    <!-- Customers Table -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>مشتریانو لیست</h2>
                <p>د ټولو مشتریانو تفصیلي معلومات</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>آی ډی</th>
                            <th>نوم</th>
                            <th>تلیفون شمېره</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                            <tr>
                                <td>{{ $customer->id }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->phone }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">تر اوسه مشتریان نشته</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
                    <a href="{{ url('/simcards') }}">سیم کارتونه</a>
                </div>

                <div class="footer-section">
                    <h3>قانوني معلومات</h3>
                    <a href="#">د محرمیت پالیسي</a>
                    <a href="#">د کارونې شرایط</a>
                    <a href="#">د تایدشرایط</a>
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