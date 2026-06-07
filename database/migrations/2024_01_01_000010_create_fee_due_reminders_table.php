<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('fee_due_reminders')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        Schema::create('fee_due_reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained();
            $table->date('due_date');
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->enum('notification_mode', ['WhatsApp', 'SMS', 'Email']);
            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_due_reminders');
    }
};
