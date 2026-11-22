@extends('layouts.management')

@section('title', __('ui.sim_cards').' | AWCC')
@section('page_heading', __('ui.sim_cards'))
@section('topbar_title', __('ui.sim_cards'))
@section('page_description', __('ui.simcard_page_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.sim_cards') }}</span>
@endsection

@section('content')
    <div class="admin-page-actions">
        <a class="admin-button" href="{{ route('simcards.create') }}">
            <x-icon name="plus" />
            {{ __('ui.add_sim_card') }}
        </a>
    </div>

    <section class="admin-stat-grid admin-record-summary" aria-label="{{ __('ui.sim_card_records') }}">
        <article class="admin-stat-card">
            <span class="admin-stat-icon" aria-hidden="true">
                <x-icon name="sim-card" />
            </span>
            <div><p class="admin-stat-label">{{ __('ui.matching_simcards') }}</p><p class="admin-stat-value">{{ number_format($simcards->total()) }}</p></div>
        </article>
        <article class="admin-stat-card">
            <span class="admin-stat-icon is-success" aria-hidden="true">
                <x-icon name="contact" />
            </span>
            <div><p class="admin-stat-label">{{ __('ui.on_this_page') }}</p><p class="admin-stat-value">{{ number_format($simcards->count()) }}</p></div>
        </article>
    </section>

    <section class="admin-panel" aria-labelledby="simcards-table-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="simcards-table-heading">{{ __('ui.simcard_directory') }}</h2>
                <p>{{ __('ui.simcard_filter_help') }}</p>
            </div>
        </div>

        @include('partials.table-tools', ['filters' => ['type' => ['Prepaid', 'Postpaid'], 'status' => ['Active', 'Inactive']], 'sorts' => ['id' => __('ui.id'), 'number' => __('ui.number'), 'type' => __('ui.type'), 'status' => __('ui.status'), 'created_at' => __('ui.created')]])

        @if ($simcards->count() === 0)
            <div class="admin-empty-state">
                <span class="admin-empty-icon" aria-hidden="true">
                    <x-icon name="sim-card" />
                </span>
                <h3>{{ __('ui.no_simcards_found') }}</h3>
                <p>{{ __('ui.simcard_empty_help') }}</p>
                <a class="admin-button" href="{{ route('simcards.create') }}">{{ __('ui.add_sim_card') }}</a>
            </div>
        @else
            <div class="admin-table-wrap" role="region" aria-label="{{ __('ui.simcard_record_region') }}" tabindex="0">
                <table class="admin-table admin-data-table">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('ui.id') }}</th>
                            <th scope="col">{{ __('ui.sim_number') }}</th>
                            <th scope="col">{{ __('ui.customer') }}</th>
                            <th scope="col">{{ __('ui.type') }}</th>
                            <th scope="col">{{ __('ui.status') }}</th>
                            <th class="admin-actions-column" scope="col">{{ __('ui.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($simcards as $simcard)
                            <tr>
                                <td><span class="admin-record-id">#{{ $simcard['id'] }}</span></td>
                                <td><span class="admin-record-primary">{{ $simcard['number'] }}</span></td>
                                <td>{{ $simcard->customer?->name ?? '—' }}</td>
                                <td><span class="admin-type-badge">{{ __('ui.'.strtolower($simcard['type'])) }}</span></td>
                                <td>
                                    <span class="admin-status-badge {{ $simcard['status'] === 'Active' ? 'admin-status-active' : 'admin-status-inactive' }}">
                                        {{ __('ui.status_'.strtolower($simcard['status'])) }}
                                    </span>
                                </td>
                                <td class="admin-actions-cell">
                                    <div class="admin-row-actions">
                                        <a class="admin-button admin-button-view admin-button-compact" href="{{ route('simcards.show', $simcard['id']) }}">{{ __('ui.view') }}</a>
                                        <a class="admin-button admin-button-edit admin-button-compact" href="{{ route('simcards.edit', $simcard['id']) }}">{{ __('ui.edit') }}</a>
                                        <form action="{{ route('simcards.destroy', $simcard['id']) }}" method="POST" onsubmit="return confirm(@json(__('ui.confirm_delete_simcard')))">
                                            @csrf
                                            @method('DELETE')
                                            <button class="admin-button admin-button-delete admin-button-compact" type="submit">{{ __('ui.delete') }}</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <div class="table-pagination admin-table-pagination">{{ $simcards->links() }}</div>
    </section>
@endsection
