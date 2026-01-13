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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->string('ulid')->unique();
            $table->string('intern_reference')->unique();
            $table->string('title');
            $table->string('street');
            $table->string('number')->nullable();
            $table->string('zip_code')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_sell')->default(false);
            $table->boolean('is_rent')->default(false);
            $table->decimal('sell_price', 12, 2)->nullable();
            $table->decimal('rental_price', 12, 2)->nullable();
            $table->decimal('built_m2', 8, 2)->nullable();
            $table->integer('office_id');
            $table->integer('property_type_id');
            $table->integer('user_id');
            $table->integer('secondary_user_id')->nullable();
            $table->integer('neighborhood_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->integer('municipality_id')->nullable();
            $table->integer('region_id')->nullable();
            $table->integer('location_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
