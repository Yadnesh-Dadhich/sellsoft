<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBarcodeColToItemMastersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('item_masters')) {
            Schema::table('item_masters', function (Blueprint $table) {
                if(!Schema::hasColumn('item_masters','barcode')){
                    $table->string('barcode')->nullable()->after('qty_unit');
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
        if (Schema::hasTable('item_masters')) {
            Schema::table('item_masters', function (Blueprint $table) {
                if(!Schema::hasColumn('item_masters','barcode')){
                    $table->dropColumn('barcode');
                }
            });
        }
    }
}
