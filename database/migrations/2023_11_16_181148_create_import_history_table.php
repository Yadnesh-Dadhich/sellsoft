<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('import_history')){
            Schema::create('import_history', function (Blueprint $table) {
                $table->id();
                $table->string('file_name')->nullable();
                $table->date('upload_date')->nullable();
                $table->integer('uploaded_by_user_id')->nullable();
                $table->string('uploaded_by_user_name')->nullable();
                $table->string('module_name')->nullable();
                $table->text('success_records')->nullable();
                $table->integer('failed_records')->nullable();
                $table->text('error')->nullable();
                $table->timestamps();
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
        if(Schema::hasTable('import_history')){
            Schema::dropIfExists('import_history');
        }
    }
}
