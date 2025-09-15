<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAirplanesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('airplanes', function (Blueprint $table) {
            $table->id();
            $table->string('registration_id');
            $table->foreignId('airplane_model_id')->nullable()->constrained('airplane_models')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('airplane_manufacturer_id')->nullable()->constrained('airplane_manufacturers')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('flight_company_id')->nullable()->constrained('flight_companies')->onDelete('set null')->onUpdate('cascade');
            $table->string('notes');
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
        Schema::dropIfExists('airplanes');
    }
}
