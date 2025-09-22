<?php
// database/migrations/2025_09_16_000005_create_workshop_driver_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('workshop_driver', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->onDelete('cascade');
            $table->foreignId('driver_id')->constrained()->onDelete('cascade');
            $table->foreignId('vehicle_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->boolean('attended')->default(false);
            $table->timestamps();

            // Add unique constraint to prevent duplicate assignments
            $table->unique(['workshop_id', 'driver_id']);

            // Optional: Add indexes for faster querying
            $table->index('driver_id');
            $table->index('workshop_id');
            $table->index('vehicle_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('workshop_driver');
    }
};
