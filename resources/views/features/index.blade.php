@extends('layouts.management')

@section('title', __('ui.features').' | AWCC')
@section('topbar_title', __('ui.features'))
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/crud.css') }}">
@endpush

@section('content')
<div class="page-heading">
        <div>
            <h1>{{ __('ui.features') }}</h1>
            <p class="muted">{{ __('ui.feature_description') }}</p>
        </div>

        <a class="admin-button"
           href="{{ route('features.create') }}">
            + {{ __('ui.add_feature') }}
        </a>
    </div>

    @if(session('success'))
        <div class="card">
            @include('partials.table-tools', ['filters' => [], 'sorts' => ['id' => __('ui.id'), 'title' => __('ui.title'), 'created_at' => __('ui.created')]])
            <span class="badge">{{ session('success') }}</span>
        </div>
    @endif

    <div class="card">
        <div class="admin-table-wrap" role="region" aria-label="{{ __('ui.feature_record_region') }}" tabindex="0">
        <table>
            <thead>
                <tr>
                    <th>{{ __('ui.id') }}</th>
                    <th>{{ __('ui.icon') }}</th>
                    <th>{{ __('ui.title') }}</th>
                    <th>{{ __('ui.description') }}</th>
                    <th>{{ __('ui.points') }}</th>
                    <th class="admin-actions-column">{{ __('ui.actions') }}</th>
                </tr>
            </thead>

            <tbody>
                @forelse($features as $feature)
                    <tr>
                        <td>{{ $feature['id'] }}</td>
                        <td>{{ $feature['icon'] ?? '—' }}</td>
                        <td>{{ $feature['title'] }}</td>
                        <td>{{ $feature['description'] }}</td>
                        <td>
                            {{ is_array($feature['points'] ?? null)
                                ? implode(', ', $feature['points'])
                                : ($feature['points'] ?? '—') }}
                        </td>

                        <td class="admin-actions-cell">
                            <div class="admin-row-actions">
                            <a class="admin-button admin-button-view admin-button-compact"
                               href="{{ route('features.show', $feature['id']) }}">
                                {{ __('ui.view') }}
                            </a>

                            <a class="admin-button admin-button-edit admin-button-compact"
                               href="{{ route('features.edit', $feature['id']) }}">
                                {{ __('ui.edit') }}
                            </a>

                            <form action="{{ route('features.destroy', $feature['id']) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="admin-button admin-button-delete admin-button-compact"
                                        onclick="return confirm(@json(__('ui.confirm_delete_feature')))">
                                    {{ __('ui.delete') }}
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">{{ __('ui.feature_empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="table-pagination features-pagination">{{ $features->links() }}</div>
    </div>
@endsection
