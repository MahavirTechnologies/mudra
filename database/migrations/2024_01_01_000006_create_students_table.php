<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('students')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('admission_number', 50)->unique();
            $table->string('name', 200);
            $table->date('dob');
            $table->foreignId('standard_id')->constrained();
            $table->foreignId('division_id')->constrained();
            $table->foreignId('academic_session_id')->constrained();
            $table->string('parent_name', 200);
            $table->string('parent_contact', 20);
            $table->longText('address')->nullable();
            $table->enum('status', ['active', 'inactive', 'alumni'])->default('active');
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
