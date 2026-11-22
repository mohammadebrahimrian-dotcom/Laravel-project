@extends('layouts.app')

@section('title', 'ننوتل - AWCC سیستم')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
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
@endsection
