@extends('layouts.management')

@section('title', __('ui.user_management').' | AWCC')
@section('topbar_title', __('ui.user_management'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<div class="page-heading"><div><h1>{{ __('ui.users_management') }}</h1><p class="muted">{{ __('ui.manage_account_roles') }}</p></div>
        <a class="admin-button" href="{{ route('users.create') }}">{{ __('ui.add_user') }}</a></div>
    @if (session('success'))<p class="card">{{ session('success') }}</p>@endif
    <div class="card">
        @include('partials.table-tools', ['filters' => ['role' => ['Admin', 'Employee', 'Customer'], 'status' => ['Active', 'Inactive']], 'sorts' => ['id' => __('ui.id'), 'name' => __('ui.name'), 'email' => __('ui.email'), 'role' => __('ui.role'), 'status' => __('ui.status'), 'created_at' => __('ui.created')]])
        <div class="admin-table-wrap" role="region" aria-label="{{ __('ui.users_table_region') }}" tabindex="0">
        <table>
            <thead><tr><th>{{ __('ui.id') }}</th><th>{{ __('ui.name') }}</th><th>{{ __('ui.email') }}</th><th>{{ __('ui.phone') }}</th><th>{{ __('ui.role') }}</th><th>{{ __('ui.status') }}</th><th class="admin-actions-column">{{ __('ui.actions') }}</th></tr></thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td><td>{{ $user->name }}</td><td>{{ $user->email }}</td>
                    <td dir="ltr">{{ $user->phone }}</td><td>{{ __('ui.role_'.strtolower($user->role)) }}</td><td>{{ __('ui.status_'.strtolower($user->status)) }}</td>
                    <td class="admin-actions-cell">
                        <div class="admin-row-actions">
                        <a class="admin-button admin-button-view admin-button-compact" href="{{ route('users.show', $user) }}">{{ __('ui.view') }}</a>
                        <a class="admin-button admin-button-edit admin-button-compact" href="{{ route('users.edit', $user) }}">{{ __('ui.edit') }}</a>
                        @unless ($user->is(auth()->user()))
                            <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                                <button class="admin-button admin-button-delete admin-button-compact" type="submit" onclick="return confirm(@json(__('ui.confirm_delete_user')))">{{ __('ui.delete') }}</button>
                            </form>
                        @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">{{ __('ui.user_table_empty') }}</td></tr>
            @endforelse
            </tbody>
        </table>
        </div>
        <div class="table-pagination compact-pagination">{{ $users->links() }}</div>
    </div>
@endsection
