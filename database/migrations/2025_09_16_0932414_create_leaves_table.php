<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    // Leave table
    Schema::create('leaves', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')->constrained();
        $table->date('start_date');
        $table->date('end_date');
        $table->string('type');
        $table->string('status')->default('pending');
        $table->text('reason')->nullable();
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
