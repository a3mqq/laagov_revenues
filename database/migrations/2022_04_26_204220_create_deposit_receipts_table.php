<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepositReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deposit_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flight_company_id')->nullable()->constrained('flight_companies')->onDelete('set null')->onUpdate('cascade');
            $table->string('deposit_number');
            $table->timestamp('payment_date');
            $table->float('amount')->default(0);
            $table->float('amount_usd')->default(0);

            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('airport_id')->nullable()->constrained('airports')->onDelete('set null')->onUpdate('cascade');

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
        Schema::dropIfExists('deposit_receipts');
    }
}
