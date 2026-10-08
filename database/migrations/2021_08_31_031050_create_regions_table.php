<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRegionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('refregion', function (Blueprint $table) {
            $table->increments('id');
            $table->string('psgcCode', 255)->nullable();
            $table->text('regDesc')->nullable();
            $table->string('regCode', 255)->nullable();
            $table->string('color', 40)->nullable();
            $table->string('lat', 40)->nullable();
            $table->string('lng', 40)->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->integer('created_by')->unsigned();
            $table->timestamp('updated_at')->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->boolean('is_active')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('refregion');
    }
}
