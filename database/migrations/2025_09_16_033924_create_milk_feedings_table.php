<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMilkFeedingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('milk_feedings', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agency_id')->unsigned()->nullable(); //foreign
            $table->integer('supplier_id')->unsigned()->nullable(); //foreign
            $table->integer('year');
            $table->string('regCode', 255)->nullable(); //foreign
            $table->string('provCode', 255)->nullable(); //foreign
            $table->string('citymunCode', 255)->nullable(); //foreign
            $table->string('brgyCode', 255)->nullable(); //foreign
            $table->integer('number_beneficiaries')->nullable();
            $table->integer('number_feedings_days')->nullable();
            $table->double('milk_price', 18, 2)->nullable();
            $table->double('milk_volume', 18, 2)->nullable();
            $table->double('milk_funds', 18, 2)->nullable();
            $table->double('admin_fee', 18, 2)->nullable();
            $table->double('total_funds', 18, 2)->nullable();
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
        Schema::dropIfExists('milk_feedings');
    }
}
