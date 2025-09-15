<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccontedAmountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acconted_amounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_pledge_id')->nullable()->constrained('payment_pledges')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('airport_id')->nullable()->constrained('airports')->onDelete('set null')->onUpdate('cascade');

            $table->float('total')->default(0);
            $table->float('exchange_rate')->default(0);
            $table->float('total_usd')->default(0);

            $table->timestamp('account_date');
            $table->timestamp('pledge_date');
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
        Schema::dropIfExists('acconted_amounts');
    }
}
