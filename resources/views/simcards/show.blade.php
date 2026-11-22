@extends('layouts.management')

@section('title', __('ui.sim_card_details').' | AWCC')
@section('page_heading', __('ui.sim_card_details'))
@section('topbar_title', __('ui.sim_cards'))
@section('page_description', __('ui.simcard_details_description'))

@section('breadcrumb')
    <a href="{{ route('manage.dashboard') }}">{{ __('ui.management') }}</a>
    <span aria-hidden="true">/</span>
    <a href="{{ route('simcards.index') }}">{{ __('ui.sim_cards') }}</a>
    <span aria-hidden="true">/</span>
    <span aria-current="page">{{ __('ui.details') }}</span>
@endsection

@section('content')
    <section class="admin-panel" aria-labelledby="simcard-details-heading">
        <div class="admin-panel-heading">
            <div>
                <h2 id="simcard-details-heading">{{ __('ui.simcard_info') }}</h2>
                <p>{{ __('ui.simcard_record_number', ['id' => $simcard['id']]) }}</p>
            </div>
            <a class="admin-button admin-button-edit" href="{{ route('simcards.edit', $simcard['id']) }}">{{ __('ui.edit_sim_card') }}</a>
        </div>
        <dl class="admin-detail-grid">
            <div class="admin-detail-card"><dt>{{ __('ui.sim_card_id') }}</dt><dd>{{ $simcard['id'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.phone_number') }}</dt><dd dir="ltr">{{ $simcard['number'] }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.customer') }}</dt><dd>{{ $simcard->customer?->name ?? __('ui.no_customer_linked') }}</dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.sim_type') }}</dt><dd><span class="admin-type-badge">{{ __('ui.'.strtolower($simcard['type'])) }}</span></dd></div>
            <div class="admin-detail-card"><dt>{{ __('ui.status') }}</dt><dd><span class="admin-status-badge {{ $simcard['status'] === 'Active' ? 'admin-status-active' : 'admin-status-inactive' }}">{{ __('ui.status_'.strtolower($simcard['status'])) }}</span></dd></div>
        </dl>
    </section>

    @if ($lifecycleAvailable)
        <section class="admin-panel" aria-labelledby="sim-lifecycle-details-heading">
            <div class="admin-panel-heading">
                <div>
                    <h2 id="sim-lifecycle-details-heading">SIM Lifecycle</h2>
                    <p>Verified activity only; record edits never count as telecom usage.</p>
                </div>
            </div>
            <dl class="admin-detail-grid">
                <div class="admin-detail-card"><dt>Last verified activity</dt><dd>{{ $simcard->last_activity_at?->format('Y-m-d H:i:s') ?? 'Not available' }}</dd></div>
                <div class="admin-detail-card"><dt>Activity source</dt><dd>{{ $simcard->last_activity_source ?? 'None' }}</dd></div>
                <div class="admin-detail-card"><dt>Warning recorded</dt><dd>{{ $simcard->inactivity_warning_sent_at?->format('Y-m-d H:i:s') ?? 'No' }}</dd></div>
                <div class="admin-detail-card"><dt>Dormant candidate</dt><dd>{{ $simcard->dormant_candidate_at?->format('Y-m-d H:i:s') ?? 'No' }}</dd></div>
                <div class="admin-detail-card"><dt>Automatic exemption</dt><dd>{{ $simcard->automatic_inactivation_exempt ? 'Protected' : 'Policy eligible' }}</dd></div>
                <div class="admin-detail-card"><dt>Automated deactivation</dt><dd>Disabled</dd></div>
            </dl>
        </section>

        <section class="admin-panel" aria-labelledby="sim-packages-heading">
            <div class="admin-panel-heading">
                <div><h2 id="sim-packages-heading">Packages</h2><p>{{ $simcard->services->count() }} linked package(s)</p></div>
            </div>

            <div class="admin-table-wrap" role="region" aria-label="SIM packages" tabindex="0">
                <table class="admin-table">
                    <thead><tr><th>Service</th><th>Activated</th><th>Expires</th><th>Status</th><th>Auto renew</th><th>Renewal failure</th></tr></thead>
                    <tbody>
                        @forelse ($simcard->services as $service)
                            <tr>
                                <td>{{ $service->name }}</td>
                                <td>{{ $service->pivot->activated_at?->format('Y-m-d H:i') ?? '—' }}</td>
                                <td>{{ $service->pivot->expires_at?->format('Y-m-d H:i') ?? 'No expiry' }}</td>
                                <td>{{ $service->pivot->status }}</td>
                                <td>{{ $service->pivot->auto_renew ? 'Requested' : 'No' }}</td>
                                <td>{{ $service->pivot->renewal_failure_reason ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="admin-table-empty">No packages are linked to this SIM card.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if (auth()->user()?->role === 'Admin' && $availableServices->isNotEmpty())
                <form method="POST" action="{{ route('simcards.packages.store', $simcard) }}" class="admin-form-grid">
                    @csrf
                    <div class="admin-form-field">
                        <label for="service_id">Service</label>
                        <select id="service_id" name="service_id" required>
                            <option value="">Select service</option>
                            @foreach ($availableServices as $service)
                                <option value="{{ $service->id }}" @selected((int) old('service_id') === $service->id)>{{ $service->name }} — {{ number_format((float) $service->price, 2) }} AFN</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="admin-form-field">
                        <label for="activated_at">Activation date</label>
                        <input id="activated_at" name="activated_at" type="datetime-local" value="{{ old('activated_at', now()->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="admin-form-field">
                        <label for="expires_at">Expiration date</label>
                        <input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at') }}">
                    </div>
                    <label class="admin-checkbox-option">
                        <input name="auto_renew" type="checkbox" value="1" @checked(old('auto_renew'))>
                        <span>Request renewal eligibility checks (no automatic payment)</span>
                    </label>
                    @error('package')<span class="admin-field-error">{{ $message }}</span>@enderror
                    <div class="admin-form-actions"><button class="admin-button" type="submit">Activate Package</button></div>
                </form>
            @endif
        </section>
    @endif

    <div class="admin-form-actions admin-detail-actions">
        <a class="admin-button admin-button-cancel" href="{{ route('simcards.index') }}">{{ __('ui.back_to_simcards') }}</a>
    </div>
@endsection
