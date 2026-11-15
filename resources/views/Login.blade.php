<!DOCTYPE html>
<html lang="ps" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ننوتل - AWCC سیستم</title>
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
<a href="{{ route('login') }}" class="btn btn-secondary">ننوتل</a>
<a href="{{ route('register') }}" class="btn btn-highlight">نوم لیکنه</a>
</div>
</nav>

</div>
</header>

                      <!-- Login Section -->
<section class="login-container">
<div class="login-box">
<div class="login-header">
<h1>سیستم ته ننوتل</h1>
<p>خپل حساب ته ننوځئ</p>
</div>

<form class="login-form" action="#" method="post">
<div class="form-group">
<label for="username">یوزر نوم</label>
<input type="text" id="username" name="username" placeholder="خپل کارن نوم ولیکئ" required>
</div>

<div class="form-group">
<label for="password">پټنوم</label>
<input type="password" id="password" name="password" placeholder="خپل پټنوم ولیکئ" required>
</div>

<div class="form-group">
<label>
<input type="checkbox" name="remember"> زه یاد وساتم
</label>
</div>

<a href="{{ url('/index') }}" class="btn btn-primary">کور پاڼه</a>
</form>

<div class="login-footer">
<p><a href="#">پټنوم مو هیر شوی؟</a></p>
<p>حساب نلرئ؟ <a href="#">نوم لیکنه</a></p>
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
<a href="#">د تایدی شرایط</a>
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
<p>© 2026د افغان وایرلس مخابراتي شرکت. ټول حقونه خوندي دي.</p>
</div>
</div>
</footer>
</body>
</html>
