<form class="table-tools" method="GET" action="{{ url()->current() }}">
    <label>
        {{ __('ui.search_label') }}
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_placeholder') }}">
    </label>
    @foreach (($filters ?? []) as $name => $options)
        <label>
            {{ __('ui.'.$name) }}
            <select name="{{ $name }}">
                <option value="">{{ __('ui.all_label') }}</option>
                @foreach ($options as $option)
                    @php($optionLocaleKey = match ($option) {
                        'Active', 'Inactive' => 'status_'.strtolower($option),
                        'Admin', 'Employee', 'Customer' => 'role_'.strtolower($option),
                        default => strtolower($option),
                    })
                    <option value="{{ $option }}" @selected(request($name) === $option)>{{ __('ui.'.$optionLocaleKey) }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    @foreach (($dateFilters ?? []) as $name => $label)
        <label>
            {{ $label }}
            <input type="date" name="{{ $name }}" value="{{ old($name, request($name)) }}">
            @error($name)
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </label>
    @endforeach
    <label>
        {{ __('ui.sort_by_label') }}
        <select name="sort">
            @foreach ($sorts as $column => $label)
                <option value="{{ $column }}" @selected(request('sort', 'id') === $column)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>
        {{ __('ui.order_label') }}
        <select name="direction">
            <option value="asc" @selected(request('direction') === 'asc')>{{ __('ui.ascending_label') }}</option>
            <option value="desc" @selected(request('direction', 'desc') === 'desc')>{{ __('ui.descending_label') }}</option>
        </select>
    </label>
    <button class="admin-button" type="submit">{{ __('ui.apply_label') }}</button>
    <a class="admin-button admin-button-cancel" href="{{ url()->current() }}">{{ __('ui.reset_label') }}</a>
</form>
