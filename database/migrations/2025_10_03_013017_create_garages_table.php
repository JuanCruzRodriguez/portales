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
        Schema::create('garages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100); 
            $table->text('description')->nullable();
            $table->string('address', 255);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('phone', 20)->nullable();
            $table->unsignedInteger('capacity');
            $table->unsignedInteger('price_hour');
            $table->unsignedInteger('available_spots')->default(0);
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->string('img')->nullable();
            $table->string('img_description')->nullable();
            $table->timestamps();
        });

        Schema::create('garage_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('garage_id')->constrained('garages')->onDelete('cascade');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garage_user');
        Schema::dropIfExists('garages');
    }
};
