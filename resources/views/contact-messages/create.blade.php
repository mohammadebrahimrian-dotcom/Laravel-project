@extends('layouts.management')

@section('title', __('ui.add_contact_message').' | AWCC')
@section('topbar_title', __('ui.add_contact_message'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<h1>{{ __('ui.add_contact_message') }}</h1>

    @if ($errors->any())
        <div class="card">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('contact-messages.store') }}" method="POST">
            @csrf

            <p>
                <label>{{ __('ui.name') }}</label><br>
                <input type="text" name="name"
                       value="{{ old('name') }}" required>
            </p>

            <p>
                <label>{{ __('ui.email') }}</label><br>
                <input type="email" name="email"
                       value="{{ old('email') }}" required>
            </p>

            <p>
                <label>{{ __('ui.subject') }}</label><br>
                <input type="text" name="subject"
                       value="{{ old('subject') }}" required>
            </p>

            <p>
                <label>{{ __('ui.message') }}</label><br>
                <textarea name="message" required>{{ old('message') }}</textarea>
            </p>

            <p>
                <label>{{ __('ui.status') }}</label><br>
                <select name="status" required>
                    <option value="New" {{ old('status', 'New') == 'New' ? 'selected' : '' }}>{{ __('ui.status_new') }}</option>
                    <option value="Read" {{ old('status') == 'Read' ? 'selected' : '' }}>{{ __('ui.read') }}</option>
                    <option value="Replied" {{ old('status') == 'Replied' ? 'selected' : '' }}>{{ __('ui.replied') }}</option>
                </select>
            </p>

            <button class="admin-button" type="submit">{{ __('ui.save_message') }}</button>
            <a class="admin-button admin-button-cancel" href="{{ route('contact-messages.index') }}">{{ __('ui.cancel') }}</a>
        </form>
    </div>
@endsection
