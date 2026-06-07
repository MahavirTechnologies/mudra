<?php

namespace Mahavirtech\Mudra\Tests\Feature;

use Livewire\Livewire;
use Mahavirtech\Mudra\Filament\Resources\Students\Pages\CreateStudent;
use Mahavirtech\Mudra\Models\Student;
use Mahavirtech\Mudra\Tests\Concerns\CreatesMudraTestData;
use Mahavirtech\Mudra\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class CreateStudentTest extends TestCase
{
    use CreatesMudraTestData;

    #[Test]
    public function it_creates_a_student_from_the_filament_form(): void
    {
        $setup = $this->createAcademicSetup();
        $this->actingAs($setup['user']);

        Livewire::test(CreateStudent::class)
            ->fillForm([
                'admission_number' => 'ADM-NEW-001',
                'name' => 'Aarav Sharma',
                'dob' => '2015-06-15',
                'standard_id' => $setup['standard']->id,
                'division_id' => $setup['division']->id,
                'academic_session_id' => $setup['session']->id,
                'parent_name' => 'Rohit Sharma',
                'parent_contact' => '9876543210',
                'address' => '123 Main Street',
                'status' => 'active',
                'user_id' => $setup['user']->id,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertNotified()
            ->assertRedirect();

        $this->assertDatabaseHas('students', [
            'admission_number' => 'ADM-NEW-001',
            'name' => 'Aarav Sharma',
            'standard_id' => $setup['standard']->id,
            'division_id' => $setup['division']->id,
            'academic_session_id' => $setup['session']->id,
            'status' => 'active',
            'user_id' => $setup['user']->id,
        ]);

        $this->assertSame(1, Student::query()->count());
    }
}
