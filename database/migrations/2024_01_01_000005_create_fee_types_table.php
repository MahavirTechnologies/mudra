<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('fee_types')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->boolean('is_mandatory')->default(false);
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_types');
    }
};
