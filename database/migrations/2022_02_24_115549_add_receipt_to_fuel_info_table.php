<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddReceiptToFuelInfoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fuel_info', function (Blueprint $table) {
            $table->string('receipt_image')->nullable();
        });
        Schema::table('vehicle_parts_cost_info', function (Blueprint $table) {
            $table->string('receipt_image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fuel_info', function (Blueprint $table) {
            //
        });
    }
}
