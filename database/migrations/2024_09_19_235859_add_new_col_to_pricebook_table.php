<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColToPricebookTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('pricebook')) {
            if (!Schema::hasColumn('pricebook', 'special_price')) {
                Schema::table('pricebook', function (Blueprint $table) {
                    $table->tinyInteger('special_price')->default(0)->nullable()->after('name');
                });
            }
            if (!Schema::hasColumn('pricebook', 'special_price_start')) {
                Schema::table('pricebook', function (Blueprint $table) {
                    $table->date('special_price_start')->nullable()->after('special_price');
                });
            }
            if (!Schema::hasColumn('pricebook', 'special_price_end')) {
                Schema::table('pricebook', function (Blueprint $table) {
                    $table->date('special_price_end')->nullable()->after('special_price_start');
                });
            }
            if (!Schema::hasColumn('pricebook', 'vendor_only')) {
                Schema::table('pricebook', function (Blueprint $table) {
                    $table->tinyInteger('vendor_only')->default(0)->nullable()->after('special_price_end');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('pricebook', 'special_price')) {
            Schema::table('pricebook', function (Blueprint $table) {
                $table->dropColumn('special_price');
            });
        }
        if (Schema::hasColumn('pricebook', 'special_price_start')) {
            Schema::table('pricebook', function (Blueprint $table) {
                $table->dropColumn('special_price_start');
            });
        }
        if (Schema::hasColumn('pricebook', 'special_price_end')) {
            Schema::table('pricebook', function (Blueprint $table) {
                $table->dropColumn('special_price_end');
            });
        }
        if (Schema::hasColumn('pricebook', 'vendor_only')) {
            Schema::table('pricebook', function (Blueprint $table) {
                $table->dropColumn('vendor_only');
            });
        }
    }
}
