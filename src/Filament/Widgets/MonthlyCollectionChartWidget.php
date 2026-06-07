<?php

namespace Mahavirtech\Mudra\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Mahavirtech\Mudra\Models\FeePayment;

class MonthlyCollectionChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Monthly collection';

    protected ?string $description = 'Total amount paid per calendar month';

    public ?string $filter = '12';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getFilters(): ?array
    {
        return [
            '6' => 'Last 6 months',
            '12' => 'Last 12 months',
            '24' => 'Last 24 months',
        ];
    }

    public function updatedFilter(): void
    {
        $this->cachedData = null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function getData(): array
    {
        $months = (int) ($this->filter ?? '12');
        if (! in_array($months, [6, 12, 24], true)) {
            $months = 12;
        }

        $labels = [];
        $values = [];

        $start = now()->subMonths($months - 1)->startOfMonth();

        for ($cursor = $start->copy(); $cursor->lte(now()->startOfMonth()); $cursor->addMonth()) {
            $monthStart = $cursor->copy();

            $total = FeePayment::query()
                ->whereBetween('payment_date', [
                    $monthStart->startOfMonth(),
                    $monthStart->copy()->endOfMonth(),
                ])
                ->sum('amount_paid');

            $labels[] = $monthStart->format('M Y');
            $values[] = round((float) $total, 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Collected (₹)',
                    'data' => $values,
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }
}
