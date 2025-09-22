<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('workshop_id')->nullable()->constrained()->onDelete('set null');

            $table->decimal('amount', 10, 2); // The payment amount
            $table->string('payment_method')->default('manual'); // Payment method, e.g., cash, mpesa, bank
            $table->date('paid_at')->nullable(); // The date when payment was made
            $table->string('status')->default('pending'); // The status of the payment (e.g., pending, completed)
            
            $table->date('payment_date')->nullable(); // New field for payment date (e.g., when the payment is logged or expected)
            
            $table->text('notes')->nullable(); // Optional notes related to the payment

            $table->timestamps(); // Created at & Updated at timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
