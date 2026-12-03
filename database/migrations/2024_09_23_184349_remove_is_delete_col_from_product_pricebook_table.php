<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveIsDeleteColFromProductPricebookTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(Schema::hasTable('product_pricebook')){
            Schema::table('product_pricebook', function (Blueprint $table) {
                if(Schema::hasColumn('product_pricebook','is_delete')){
                    $table->dropColumn('is_delete');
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
        Schema::table('product_pricebook', function (Blueprint $table) {
            //
        });
    }
}
