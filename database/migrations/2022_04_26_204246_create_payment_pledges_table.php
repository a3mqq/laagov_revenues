<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentPledgesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_pledges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flight_company_id')->nullable()->constrained('flight_companies')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('airport_id')->nullable()->constrained('airports')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->onUpdate('cascade');
            $table->string('pilot_name');
            $table->string('journey_number');
            $table->string('signal_call');
            $table->string('journey_goal');
            $table->string('exit_point');
            $table->string('departure_date');
            $table->string('landing_date');
            $table->string('destination');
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
        Schema::dropIfExists('payment_pledges');
    }
}
