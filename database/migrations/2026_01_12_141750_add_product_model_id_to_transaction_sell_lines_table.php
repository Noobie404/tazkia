<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductModelIdToTransactionSellLinesTable extends Migration
{
    public function up()
    {
        Schema::table('transaction_sell_lines', function (Blueprint $table) {
            $table->integer('product_model_id')->unsigned()->nullable()->after('variation_id');
            $table->foreign('product_model_id')->references('id')->on('product_models')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('transaction_sell_lines', function (Blueprint $table) {
            $table->dropForeign(['product_model_id']);
            $table->dropColumn('product_model_id');
        });
    }
}
