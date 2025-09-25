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
        Schema::create('pickups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('food_donation_id')->constrained('food_donations')->cascadeOnDelete();
            $table->string('volunteer_name')->nullable();
            $table->string('volunteer_phone')->nullable();
            $table->timestamp('pickup_time')->nullable();
            $table->enum('status', ['pending','scheduled','picked_up','delivered','completed'])->default('pending')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pickups');
    }
};
