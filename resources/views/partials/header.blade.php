

<header class="main-header">
    <div class="container header-container">

        <a href="{{ url('/index') }}" class="logo">
            <span class="logo-icon" aria-hidden="true">📡</span>
            <span>AWCC سیستم</span>
        </a>

        <input type="checkbox" id="menu-toggle">

        <label for="menu-toggle" class="mobile-menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <nav class="main-nav">
            <ul class="nav-links">
                <li><a href="{{ url('/index') }}">کور پاڼه</a></li>
                <li><a href="{{ url('/features') }}">ځانګړتیاوې</a></li>
                <li><a href="{{ url('/customers') }}">مشتریان</a></li>
                <li><a href="{{ url('/simcards') }}">سیمکارتونه</a></li>
                <li><a href="{{ url('/billing') }}">بیل</a></li>
                <li><a href="{{ url('/contact') }}">اړیکه</a></li>
            </ul>

            <div class="nav-buttons">
                @auth
                    @if (in_array(auth()->user()->role, ['Admin', 'Employee'], true))
                        <a href="{{ route('manage.dashboard') }}" class="btn btn-secondary">مدیریت</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-highlight">وتل</button>
                    </form>
                @else
                    <a href="{{ route('manage.login') }}" class="btn btn-secondary">مدیریت</a>
                    <a href="{{ route('login') }}" class="btn btn-secondary">ننوتل</a>
                    <a href="{{ route('register') }}" class="btn btn-highlight">نوم لیکنه</a>
                @endauth
            </div>
        </nav>

    </div>
</header>
