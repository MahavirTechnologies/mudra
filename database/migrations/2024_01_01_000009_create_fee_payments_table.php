<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('fee_payments')) {
            return;
        }

        Schema::disableForeignKeyConstraints();

        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_fee_assignment_id')->constrained();
            $table->decimal('amount_payable', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('amount_paid', 10, 2);
            $table->enum('payment_mode', ['cash', 'bank_transfer', 'upi', 'other']);
            $table->string('transaction_reference', 100)->nullable();
            $table->date('payment_date');
            $table->decimal('penalty_paid', 10, 2)->default(0);
            $table->json('payment_details');
            $table->enum('status', ['pending', 'completed', 'failed'])->default('pending');
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_payments');
    }
};
