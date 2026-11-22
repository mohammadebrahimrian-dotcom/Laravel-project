@extends('layouts.management')

@section('title', __('ui.services').' | AWCC')
@section('topbar_title', __('ui.services'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<div class="page-heading">
        <div>
            <h1>{{ __('ui.service_page_title') }}</h1>
            <p class="muted">{{ __('ui.service_description') }}</p>
        </div>
        <a class="admin-button" href="{{ route('services.create') }}">
            + {{ __('ui.add_service') }}
        </a>
    </div>

    @if (session('success'))
        <div class="card">{{ session('success') }}</div>
    @endif

    <div class="card">
        @include('partials.table-tools', ['filters' => ['status' => ['Active', 'Inactive']], 'sorts' => ['id' => __('ui.id'), 'name' => __('ui.name'), 'price' => __('ui.price'), 'status' => __('ui.status'), 'created_at' => __('ui.created')]])
        <div class="admin-table-wrap" role="region" aria-label="{{ __('ui.service_record_region') }}" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.id') }}</th>
                    <th>{{ __('ui.name') }}</th>
                    <th>{{ __('ui.description') }}</th>
                    <th>{{ __('ui.price_afn') }}</th>
                    <th>{{ __('ui.status') }}</th>
                    <th class="admin-actions-column">{{ __('ui.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td>{{ $service['id'] }}</td>
                        <td>{{ $service['name'] }}</td>
                        <td>{{ $service['description'] }}</td>
                        <td>{{ number_format($service['price'], 2) }}</td>
                        <td>{{ __('ui.status_'.strtolower($service['status'])) }}</td>
                        <td class="admin-actions-cell">
                            <div class="admin-row-actions">
                            <a class="admin-button admin-button-view admin-button-compact"
                               href="{{ route('services.show', $service['id']) }}">
                                {{ __('ui.view') }}
                            </a>

                            <a class="admin-button admin-button-edit admin-button-compact"
                               href="{{ route('services.edit', $service['id']) }}">
                                {{ __('ui.edit') }}
                            </a>

                            <form action="{{ route('services.destroy', $service['id']) }}"
                                  method="POST"
                                  style="display:inline">
                                @csrf
                                @method('DELETE')

                                <button class="admin-button admin-button-delete admin-button-compact"
                                        type="submit"
                                        onclick="return confirm(@json(__('ui.confirm_delete_service')))">
                                    {{ __('ui.delete') }}
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">{{ __('ui.service_empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="table-pagination services-pagination">{{ $services->links() }}</div>
    </div>
@endsection
