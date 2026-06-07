<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('class_fee_structures')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        Schema::create('class_fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('standard_id')->constrained();
            $table->foreignId('academic_session_id')->constrained();
            $table->decimal('amount', 10, 2);
            $table->json('fee_breakdown');
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('class_fee_structures');
    }
};
