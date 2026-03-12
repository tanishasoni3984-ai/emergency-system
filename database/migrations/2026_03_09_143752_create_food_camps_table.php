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
    Schema::create('food_camps', function (Blueprint $table) {
        $table->id();
        $table->string('location');
        $table->integer('food_stock');
        $table->integer('water_stock');
        $table->string('status');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_camps');
    }
};
