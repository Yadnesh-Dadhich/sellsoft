<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColumnsToIntInPurchaseOrderTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('purchase_order')) { // changes in the purchase order table columns
            Schema::table('purchase_order', function (Blueprint $table) {
                if (Schema::hasColumn('purchase_order', 'Carrier')) {
                    $table->integer('Carrier')->unsigned()->nullable()->change();
                }
                if (Schema::hasColumn('purchase_order', 'ship_method')) {
                    $table->integer('ship_method')->unsigned()->nullable()->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //   
    }
}
