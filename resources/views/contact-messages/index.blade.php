@extends('layouts.management')

@section('title', __('ui.contact_messages').' | AWCC')
@section('topbar_title', __('ui.contact_messages'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<div class="page-heading">
        <div>
            <h1>{{ __('ui.contact_messages') }}</h1>
            <p class="muted">{{ __('ui.contact_messages_description') }}</p>
        </div>
        <a class="admin-button" href="{{ route('contact-messages.create') }}">
            + {{ __('ui.add_message') }}
        </a>
    </div>

    @if (session('success'))
        <div class="card">{{ session('success') }}</div>
    @endif

    <div class="card">
        @include('partials.table-tools', ['filters' => ['status' => ['New', 'Read', 'Replied']], 'sorts' => ['id' => __('ui.id'), 'name' => __('ui.name'), 'email' => __('ui.email'), 'subject' => __('ui.subject'), 'status' => __('ui.status'), 'created_at' => __('ui.created')]])
        <div class="admin-table-wrap" role="region" aria-label="{{ __('ui.contact_messages_region') }}" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.id') }}</th>
                    <th>{{ __('ui.name') }}</th>
                    <th>{{ __('ui.email') }}</th>
                    <th>{{ __('ui.subject') }}</th>
                    <th>{{ __('ui.status') }}</th>
                    <th class="admin-actions-column">{{ __('ui.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr>
                        <td>{{ $message['id'] }}</td>
                        <td>{{ $message['name'] }}</td>
                        <td>{{ $message['email'] }}</td>
                        <td>{{ $message['subject'] }}</td>
                        <td>{{ __('ui.'.strtolower($message['status'])) }}</td>
                        <td class="admin-actions-cell">
                            <div class="admin-row-actions">
                            <a class="admin-button admin-button-view admin-button-compact"
                               href="{{ route('contact-messages.show', $message['id']) }}">
                                {{ __('ui.view') }}
                            </a>

                            <a class="admin-button admin-button-edit admin-button-compact"
                               href="{{ route('contact-messages.edit', $message['id']) }}">
                                {{ __('ui.edit') }}
                            </a>

                            <form action="{{ route('contact-messages.destroy', $message['id']) }}"
                                  method="POST"
                                  style="display:inline">
                                @csrf
                                @method('DELETE')

                                <button class="admin-button admin-button-delete admin-button-compact"
                                        type="submit"
                                        onclick="return confirm(@json(__('ui.confirm_delete_message')))">
                                    {{ __('ui.delete') }}
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">{{ __('ui.no_contact_messages_found') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="table-pagination compact-pagination">{{ $messages->links() }}</div>
    </div>
@endsection
