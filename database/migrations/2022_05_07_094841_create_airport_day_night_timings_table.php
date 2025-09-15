<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAirportDayNightTimingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('airport_day_night_timings', function (Blueprint $table) {
            $table->id();
            $table->integer('month');
            $table->foreignId('airport_id')->constrained()->onDelete('cascade');
            $table->time('first_half_sun_rise');
            $table->time('first_half_sun_set');
            $table->time('second_half_sun_rise');
            $table->time('second_half_sun_set');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('airport_day_night_timings');
    }
}
