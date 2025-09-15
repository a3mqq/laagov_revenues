<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLandingBillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('landing_bills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('flight_company_id')->constrained()->onDelete('cascade');
            $table->string('flight_company_name')->nullable();
            $table->string('flight_company_code')->nullable();
            $table->foreignId('airport_id')->constrained()->onDelete('cascade');
            $table->integer('airplane_id')->nullable();
            $table->string('airplane_model_name')->nullable();
            $table->string('airplane_model_type')->nullable();
            $table->float('airplane_model_weight')->nullable();
            $table->string('pilot_name')->nullable();
            $table->integer('journey_number')->nullable();
            $table->string('deposit_number')->nullable();
            $table->string('pledge_number')->nullable();
            $table->string('call_sign')->nullable();
            $table->string('purpose')->nullable();
            $table->string('departure_point')->nullable();
            $table->string('destination')->nullable();
            $table->string('destination_type')->nullable();
            $table->integer('departure_minute')->nullable();
            $table->integer('departure_hour')->nullable();
            $table->integer('arrival_minute')->nullable();
            $table->integer('arrival_hour')->nullable();
            $table->string('renewal_message')->nullable();
            $table->boolean('cash')->nullable();
            $table->boolean('stamp')->nullable();

            $table->integer('total_minutes')->nullable();
            $table->integer('total_hours')->nullable();

            $table->double('landing_fee')->nullable()->default(0.0);
            $table->double('navigation_fee')->nullable()->default(0.0);
            $table->double('brefing_fee')->nullable()->default(0.0);
            $table->double('day_light_fee')->nullable()->default(0.0);
            $table->double('morning_light_fee')->nullable()->default(0.0);
            $table->double('sky_walk_fee')->nullable()->default(0.0);
            $table->double('sky_walk_power_fee')->nullable()->default(0.0);
            $table->double('parking_fee')->nullable()->default(0.0);
            $table->double('vip_parking_fee')->nullable()->default(0.0);
            $table->double('waiting_fee')->nullable()->default(0.0);
            $table->double('overnight_fee')->nullable()->default(0.0);
            $table->double('ground_guidance_service_Fee')->nullable()->default(0.0);
            $table->double('discount')->nullable()->default(0.0);
            $table->double('stamp_fee')->nullable()->default(0.0);
            $table->double('navagation_fee')->nullable()->default(0.0);
            $table->double('firefighting_service_fee')->nullable()->default(0.0);
            $table->double('cars')->nullable()->default(0.0);
            $table->double('usd_exchange_rate')->nullable()->default(0.0);
            $table->double('total')->nullable()->default(0.0);
            $table->double('full_total')->nullable()->default(0.0);
            $table->double('usd_total')->nullable()->default(0.0);
            $table->BigInteger('status_id');
            $table->string('mng_notes')->nullable();
            $table->string('airport_mng_notes')->nullable();
            $table->date('arrival_time')->nullable();
            $table->date('departure_time')->nullable();
            $table->date('create_date')->nullable();
            $table->date('pledge_date')->nullable();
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
        Schema::dropIfExists('landing_bills');
    }
}
