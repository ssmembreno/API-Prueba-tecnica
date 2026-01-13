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
    Schema::table('properties', function (Blueprint $table) {
         $table->string('zone_type')->nullable()->after('property_type_id');
        $table->unsignedBigInteger('zone_id')->nullable()->after('zone_type');
        $table->foreign('zone_id')->references('id')->on('zones');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('zone_type');
            $table->dropColumn('zone_id');
            $table->dropForeign(['zone_id']);
        });
    }
};
