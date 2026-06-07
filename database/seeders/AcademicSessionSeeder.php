<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Mahavirtech\Mudra\Models\AcademicSession;

class AcademicSessionSeeder extends Seeder
{
    public function run(): void
    {
        $userModel = config('auth.providers.users.model', User::class);
        $user = $userModel::query()->firstOrFail();

        [$startDate, $endDate] = $this->currentAcademicYearRange();

        AcademicSession::query()->updateOrCreate(
            ['name' => sprintf('%d-%d', $startDate->year, $endDate->year)],
            [
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'status' => 'active',
                'user_id' => $user->id,
            ],
        );
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    protected function currentAcademicYearRange(): array
    {
        $today = CarbonImmutable::today();
        $startYear = $today->month >= 5 ? $today->year : $today->subYear()->year;
        $startDate = CarbonImmutable::create($startYear, 5, 1)->startOfDay();
        $endDate = $startDate->addYear()->subDay()->endOfDay();

        return [$startDate, $endDate];
    }
}
