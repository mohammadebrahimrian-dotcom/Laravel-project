<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TableQuery
{
    /**
     * @param  array<string, list<string>>  $filters
     */
    public static function paginate(
        Builder $query,
        Request $request,
        array $searchColumns,
        array $filters,
        string $defaultSort,
        array $sortableColumns,
    ): LengthAwarePaginator {
        $term = trim((string) $request->query('q', ''));
        if ($term !== '') {
            $query->where(function (Builder $builder) use ($searchColumns, $term): void {
                foreach ($searchColumns as $column) {
                    $builder->orWhere($column, 'like', "%{$term}%");
                }
            });
        }

        foreach ($filters as $parameter => $values) {
            $value = (string) $request->query($parameter, '');
            if ($value !== '' && in_array($value, $values, true)) {
                $query->where($parameter, $value);
            }
        }

        $sort = (string) $request->query('sort', $defaultSort);
        $sort = in_array($sort, $sortableColumns, true) ? $sort : $defaultSort;
        $direction = strtolower((string) $request->query('direction', 'desc')) === 'asc'
            ? 'asc'
            : 'desc';

        return $query->orderBy($sort, $direction)->paginate(10)->withQueryString();
    }
}
