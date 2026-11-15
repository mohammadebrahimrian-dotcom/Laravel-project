<form class="table-tools" method="GET" action="{{ url()->current() }}">
    <label>
        Search
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search records">
    </label>
    @foreach (($filters ?? []) as $name => $options)
        <label>
            {{ ucfirst($name) }}
            <select name="{{ $name }}">
                <option value="">All</option>
                @foreach ($options as $option)
                    <option value="{{ $option }}" @selected(request($name) === $option)>{{ $option }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    <label>
        Sort by
        <select name="sort">
            @foreach ($sorts as $column => $label)
                <option value="{{ $column }}" @selected(request('sort', 'id') === $column)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>
        Order
        <select name="direction">
            <option value="asc" @selected(request('direction') === 'asc')>Ascending</option>
            <option value="desc" @selected(request('direction', 'desc') === 'desc')>Descending</option>
        </select>
    </label>
    <button class="btn btn-primary" type="submit">Apply</button>
    <a class="btn btn-secondary" href="{{ url()->current() }}">Reset</a>
</form>
