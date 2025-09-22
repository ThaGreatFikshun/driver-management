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
        // Create drivers table
        Schema::create('drivers', function (Blueprint $table) {
            $table->id(); // Primary key (auto-incrementing ID)
            $table->string('name'); // Driver's name
            $table->string('contact_info'); // Driver's contact info (could be phone number or email)
            $table->string('license_number')->unique(); // Add unique constraint to the license_number // Driver's license number
            $table->boolean('active')->default(true); // Whether the driver is active (default is true)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Foreign key to the users table, nullable, cascades on delete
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
        // Drop the drivers table if rolling back the migration
        Schema::dropIfExists('drivers');
    }
};
