<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('visitors', function (Blueprint $table) {
        $table->id();
        
        // Basic Info
        $table->string('ip_address');
        $table->string('user_agent');
        $table->string('referrer')->nullable();
        
        // Device Info
        $table->string('device_type');
        $table->string('device_brand')->nullable();
        $table->string('device_model')->nullable();
        $table->string('browser');
        $table->string('os');
        $table->integer('storage_capacity')->nullable();
        
        // Location Info
        $table->string('country')->nullable();
        $table->string('city')->nullable();
        $table->string('region')->nullable();
        $table->decimal('latitude', 10, 7)->nullable();
        $table->decimal('longitude', 10, 7)->nullable();
        $table->string('map_image')->nullable();
        
        // Network Info
        $table->string('isp')->nullable();
        $table->string('asn')->nullable();
        $table->string('network_type')->nullable();
        
        // Hardware Info (client-side)
        $table->integer('screen_width')->nullable();
        $table->integer('screen_height')->nullable();
        $table->integer('ram')->nullable();
        
        // JSON Data
        $table->text('device_details')->nullable();
        $table->text('cookies')->nullable();
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
