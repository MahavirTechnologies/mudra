<?php

namespace Mahavirtech\Mudra\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;
use Mahavirtech\Mudra\Models\FeePayment;
use Mahavirtech\Mudra\Models\Student;

class DashboardStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $todayTotal = FeePayment::query()
            ->whereDate('payment_date', today())
            ->sum('amount_paid');

        $monthTotal = FeePayment::query()
            ->whereBetween('payment_date', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('amount_paid');

        $studentCount = Student::query()->count();

        return [
            Stat::make('Today\'s collection', $this->formatInr($todayTotal))
                ->description('Fees collected today')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->icon('heroicon-o-banknotes')
                ->color('success'),
            Stat::make('This month\'s collection', $this->formatInr($monthTotal))
                ->description(now()->format('F Y'))
                ->icon('heroicon-o-calendar-days')
                ->color('primary'),
            Stat::make('Total students', Number::format($studentCount))
                ->description('Active records in the system')
                ->icon('heroicon-o-users')
                ->color('info'),
        ];
    }

    private function formatInr(float|int|string $amount): string
    {
        return '₹ '.Number::format((float) $amount, precision: 2);
    }
}
