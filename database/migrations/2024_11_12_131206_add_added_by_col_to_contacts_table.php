<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAddedByColToContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('contacts')) {
            if (!Schema::hasColumn('contacts', 'added_by')) {
                Schema::table('contacts', function (Blueprint $table) {
                    $table->bigInteger('added_by')->nullable()->after('description');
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
        if (Schema::hasColumn('contacts', 'added_by')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->dropColumn('added_by');
            });
        }
    }
}
