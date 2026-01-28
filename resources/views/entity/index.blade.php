@php
    if (isset($buttons) === false) {
        $buttons = [
            ['name' => 'create', 'policy' => 'create', 'entityName' => $entityName ?? ''],
        ];
    }
@endphp
<div class="col-12">
    @if(empty($withFilter) === false)
        <div class="accordion mb-3" id="filter">
            <div class="accordion-item">
                <h2 class="accordion-header" id="filter-entities">
                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#filter-entity"
                            aria-expanded="false"
                            aria-controls="filter-entity"
                    >
                        Фильтр
                    </button>
                </h2>
                <div id="filter-entity" class="accordion-collapse collapse" aria-labelledby="filter-entities">
                    <div class="accordion-body">
                        <form method="get">
                            <input type="hidden" name="sort" value="{{ $data['sort'] ?? '' }}">
                            <input type="hidden" name="order" value="{{ $data['order'] ?? '' }}">
                            @yield('filter')
                            <div class="mb-3 d-flex">
                                <div class="me-3">
                                    <input type="submit" class="btn btn-primary" value="Фильтровать">
                                </div>
                                <div class="me-3">
                                    @php
                                        $currentSortParams = [
                                            'sort'  => $data['sort'] ?? '',
                                            'order' => $data['order'] ?? '',
                                        ];
                                    @endphp
                                    <a href="{{ route("{$entityName}.index", $currentSortParams) }}"
                                       class="btn btn-secondary"
                                    >Сбросить</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
    <div>
        <strong>Показано записей: {{ $entities->withQueryString()?->total() ?? 0 }}</strong>
    </div>
    <div class="card">
        @foreach($buttons as $button)
            @if(isset($button['condition']) === false || $button['condition'])
                @if(empty($withPolicy) === false && empty($button['policy']) === false)
                    @can($button['policy'], $entity)
                        @include("button.{$button['name']}", $button)
                    @endcan
                @else
                    @include("button.{$button['name']}", $button)
                @endif
            @endif
        @endforeach
        <!-- /.card-header -->
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        @foreach($values as $value)
                            <th>
                                @if(empty($data) || empty($value['with_sort']))
                                    {{ $value['title'] }}
                                @else
                                    @php
                                        $sort = $value['sort'] ?? $value['field'];
                                        $currentOrder = $data['order'] ?? 'asc';
                                        $isCurrentSort = isset($data['sort']) && $data['sort'] === $sort;
                                        $order = ($isCurrentSort && $currentOrder === 'asc') ? 'desc' : 'asc';
                                        $sortParams = [
                                            'sort'  => $sort,
                                            'order' => $order,
                                        ];
                                    @endphp
                                    <a href="{{ route("{$entityName}.index", array_merge($data, $sortParams)) }}"
                                       class="text-dark text-decoration-none"
                                    >
                                        {{ $value['title'] }}
                                        @if($isCurrentSort)
                                            @if($currentOrder === 'desc')
                                                <i class="bi bi-arrow-down"></i>
                                            @else
                                                <i class="bi bi-arrow-up"></i>
                                            @endif
                                        @endif
                                    </a>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @if(($entities->withQueryString()?->total() ?? 0) > 0)
                        @foreach($entities as $entityItem)
                            <tr>
                                @foreach($values as $value)
                                    @php
                                        $fieldKey = empty($value['is_multiple']) ? 'value' : 'values';
                                        if (isset($value['value'])) {
                                            $fieldValue = $value['value'];
                                        } elseif ($value['type'] === 'show') {
                                            $fieldValue = $entityItem;
                                        } else {
                                            $field = $value['field'];
                                            $fieldValue = $entityItem->$field;
                                        }
                                    @endphp
                                    <td>
                                        @include("index.{$value['type']}", array_merge($value, [
                                            $fieldKey => $fieldValue,
                                        ]))
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="{{ count($values) }}">Результаты не найдены</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        @if(empty($withPagination) === false && $entities->withQueryString()->lastPage() > 1)
            <div class="m-3 mb-0">
                {{ $entities->withQueryString()->links() }}
            </div>
        @endif
        <!-- /.card-body -->
    </div>
    <!-- /.card -->
</div>
