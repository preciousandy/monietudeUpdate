<?php

namespace App\Livewire;

use Rappasoft\LaravelLivewireTables\DataTableComponent;
use Rappasoft\LaravelLivewireTables\Views\Column;
use App\Models\MerchantKyb;
use Illuminate\Database\Eloquent\Builder;

class KycTable extends DataTableComponent
{
    protected $model = MerchantKyb::class;

    public function configure(): void
    {
        $this->setPrimaryKey('id');
        $this->setDefaultSort('id', 'desc');
    }

    public function builder(): Builder
    {
        return MerchantKyb::query()
            ->with('user')
            ->select('merchant_kybs.*');
    }

    public function columns(): array
    {
        return [
            Column::make("Id", "id")
                ->sortable(),
            Column::make('First Name', 'first_name')
                ->format(fn($value, $row) => $row->first_name ?? $row->user?->first_name ?? 'N/A')
                ->sortable()
                ->searchable(),
            Column::make('Last Name', 'last_name')
                ->format(fn($value, $row) => $row->last_name ?? $row->user?->last_name ?? 'N/A')
                ->sortable()
                ->searchable(),
            Column::make('Business Name', 'business_name')
                ->format(fn($value, $row) => $row->business_name ?? 'N/A')
                ->sortable()
                ->searchable(),
            Column::make('Status', 'user.kyc_status')
                ->format(function ($value, $row) {
                    $status = strtolower($row->user?->kyc_status ?? 'pending');
                    $label = $status === 'incomplete'
                        ? 'Review Not Complete'
                        : ucfirst(str_replace('_', ' ', $status));

                    $badgeStyle = match ($status) {
                        'verified' => 'background-color: #d1fae5; color: #065f46;',
                        'incomplete' => 'background-color: #fef3c7; color: #92400e; border: 1px solid #f59e0b;',
                        'rejected' => 'background-color: #ffe4e6; color: #9f1239;',
                        default => 'background-color: #f1f5f9; color: #334155;',
                    };

                    return '<span style="' . $badgeStyle . '" class="px-2.5 py-1 text-xs font-bold rounded-full uppercase ' . $status . '">' . e($label) . '</span>';
                })->html(),

            Column::make("Submitted at", "created_at")
                ->sortable()->format(function ($value, $row) {
                    $date = $row->submitted_at ?? $value;
                    return $date ? $date->format('d M Y, H:i') : 'N/A';
                }),
            Column::make('Action')
                ->label(function ($row, Column $column) {
                    return view('admin.columns.verify-kyc-button', ['kyc' => $row]);
                }),
        ];
    }
}
