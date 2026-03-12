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
    Schema::create('shelters', function (Blueprint $table) {
        $table->id();

$table->string('name');
$table->string('location');

$table->double('latitude');
$table->double('longitude');

$table->integer('capacity');
$table->integer('current_people')->default(0);

$table->integer('food_packets')->default(0);
$table->string('food_start_time')->nullable();
$table->string('food_end_time')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shelters');
    }
};
