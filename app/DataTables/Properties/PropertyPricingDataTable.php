<?php

namespace App\DataTables\Properties;

use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use App\Models\RoomPricing;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;

class PropertyPricingDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<RoomPricing> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('room_type', fn($row) => $row->roomType->localized_name ?? '-')
            ->addColumn('price', fn($row) => number_format($row->price, 2))
            ->addColumn('pricing_type', fn($row) => RoomPricing::getPricingTypes()[$row->pricing_type] ?? $row->pricing_type)
            ->addColumn('currency', fn($row) => $row->currency)
            ->addColumn('effective_from', fn($row) => $row->effective_from?->format(config('init.datetime.display_format')))
            ->addColumn('effective_to', fn($row) => $row->effective_to?->format(config('init.datetime.display_format')) ?? '-')
            ->addColumn('is_active', fn($row) => badge($row->is_active ? 'active' : 'inactive'))
            ->editColumn('created_at', function (RoomPricing $model) {
                return $model->created_at?->format(config('init.datetime.display_format'));
            })
            ->addColumn('action', fn($row) => view('properties.pricing.action', compact('row')))
            ->rawColumns(['action', 'is_active'])
            ->orderColumn('room_type', function ($query, $order) {
                $query->leftJoin('room_types', 'room_pricings.room_type_id', '=', 'room_types.id')
                      ->orderBy('room_types.name_en', $order)
                      ->select('room_pricings.*');
            })
            ->orderColumn('price', 'room_pricings.price $1')
            ->orderColumn('pricing_type', 'room_pricings.pricing_type $1')
            ->orderColumn('currency', 'room_pricings.currency $1')
            ->orderColumn('effective_from', 'room_pricings.effective_from $1')
            ->orderColumn('is_active', 'room_pricings.is_active $1')
            ->orderColumn('created_at', 'room_pricings.created_at $1');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<RoomPricing>
     */
    public function query(RoomPricing $model): QueryBuilder
    {
        $query = $model->newQuery()->with('roomType');

        $filtersHeader = request()->header('filters');
        if ($filtersHeader) {
            $filters = json_decode(urldecode($filtersHeader), true);

            if (is_array($filters)) {
                if (!empty($filters['search'])) {
                    $query->where(function ($q) use ($filters) {
                        $q->where('currency', 'like', '%' . $filters['search'] . '%')
                          ->orWhere('pricing_type', 'like', '%' . $filters['search'] . '%')
                          ->orWhereHas('roomType', function ($subQuery) use ($filters) {
                              $subQuery->where('name_en', 'like', '%' . $filters['search'] . '%')
                                       ->orWhere('name_kh', 'like', '%' . $filters['search'] . '%');
                          });
                    });
                }

                if (!empty($filters['room_type_id'])) {
                    if (is_array($filters['room_type_id'])) {
                        $query->whereIn('room_type_id', $filters['room_type_id']);
                    } else {
                        $query->where('room_type_id', $filters['room_type_id']);
                    }
                }

                if (!empty($filters['pricing_type'])) {
                    if (is_array($filters['pricing_type'])) {
                        $query->whereIn('pricing_type', $filters['pricing_type']);
                    } else {
                        $query->where('pricing_type', $filters['pricing_type']);
                    }
                }

                if (!empty($filters['currency'])) {
                    if (is_array($filters['currency'])) {
                        $query->whereIn('currency', $filters['currency']);
                    } else {
                        $query->where('currency', $filters['currency']);
                    }
                }

                if (!empty($filters['is_active'])) {
                    $is_active = $filters['is_active'];
                    if (is_array($is_active)) {
                        $query->whereIn('is_active', array_filter($is_active, 'strlen'));
                    } else {
                        $query->where('is_active', $is_active);
                    }
                }

                if (!empty($filters['created_from'])) {
                    $query->whereDate('created_at', '>=', parse_date_input($filters['created_from']));
                }

                if (!empty($filters['created_to'])) {
                    $query->whereDate('created_at', '<=', parse_date_input($filters['created_to']));
                }
            }
        }

        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('room-pricing-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1, 'asc')
                    ->selectStyleSingle();
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')->title('#')->searchable(false)->orderable(false),
            Column::make('room_type')->title(__('properties.room_type')),
            Column::make('price')->title(__('properties.price')),
            Column::make('pricing_type')->title(__('properties.pricing_type')),
            Column::make('currency')->title(__('properties.currency')),
            Column::make('effective_from')->title(__('properties.effective_from')),
            Column::make('effective_to')->title(__('properties.effective_to')),
            Column::make('is_active')->title(__('form.is_active')),
            Column::make('created_at')->title(__('form.created_at')),
            Column::computed('action')->title(__('global.action'))->exportable(false)->printable(false)->searchable(false)->orderable(false)->addClass('text-center'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'PropertyPricing_' . date('YmdHis');
    }
}
