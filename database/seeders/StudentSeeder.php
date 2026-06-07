<?php

namespace Mahavirtech\Mudra\Database\Seeders;

use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Mahavirtech\Mudra\Database\Seeders\Concerns\ResolvesMudraUser;
use Mahavirtech\Mudra\Models\AcademicSession;
use Mahavirtech\Mudra\Models\Standard;
use Mahavirtech\Mudra\Models\Student;

class StudentSeeder extends Seeder
{
    use ResolvesMudraUser;

    protected const STUDENTS_PER_STANDARD = 1000;

    protected const INSERT_CHUNK_SIZE = 500;

    public function run(): void
    {
        $academicSession = AcademicSession::query()->where('status', 'active')->firstOrFail();

        if (Student::query()->where('academic_session_id', $academicSession->id)->exists()) {
            $this->command?->warn('Students already exist for the active academic session. Skipping StudentSeeder.');

            return;
        }

        $user = $this->mudraUser();
        $faker = fake('en_IN');
        $standards = Standard::query()
            ->with(['divisions' => fn ($query) => $query->orderBy('name')])
            ->orderByRaw('CAST(name AS UNSIGNED) asc')
            ->get();

        $records = [];
        $serial = 1;
        $now = now();

        foreach ($standards as $standard) {
            $divisionIds = $standard->divisions->pluck('id')->values()->all();
            $standardNumber = (int) $standard->name;

            if ($divisionIds === []) {
                throw new \RuntimeException("Standard {$standard->name} does not have divisions seeded.");
            }

            foreach (range(1, self::STUDENTS_PER_STANDARD) as $index) {
                $divisionId = $divisionIds[($index - 1) % count($divisionIds)];

                $records[] = [
                    'admission_number' => $this->admissionNumber($academicSession->start_date, $serial),
                    'name' => $faker->name(),
                    'dob' => $this->dateOfBirth($academicSession->start_date, $standardNumber)->toDateString(),
                    'standard_id' => $standard->id,
                    'division_id' => $divisionId,
                    'academic_session_id' => $academicSession->id,
                    'parent_name' => $faker->name(),
                    'parent_contact' => '9'.str_pad((string) random_int(0, 999999999), 9, '0', STR_PAD_LEFT),
                    'address' => $faker->address(),
                    'status' => 'active',
                    'user_id' => $user->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                $serial++;

                if (count($records) >= self::INSERT_CHUNK_SIZE) {
                    DB::table('students')->insert($records);
                    $records = [];
                }
            }
        }

        if ($records !== []) {
            DB::table('students')->insert($records);
        }
    }

    protected function admissionNumber($sessionStartDate, int $serial): string
    {
        $year = CarbonImmutable::parse($sessionStartDate)->format('Y');

        return sprintf('ADM%s%05d', $year, $serial);
    }

    protected function dateOfBirth($sessionStartDate, int $standardNumber): CarbonImmutable
    {
        $baseAge = $standardNumber + 5;
        $sessionStart = CarbonImmutable::parse($sessionStartDate);

        return $sessionStart
            ->subYears($baseAge)
            ->subDays(random_int(30, 330));
    }
}
