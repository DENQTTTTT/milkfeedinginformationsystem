<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('classification_id')->unsigned()->nullable(); //foreign
            $table->integer('production_type_id')->unsigned()->nullable(); //foreign
            $table->string('code', 40);
            $table->string('name', 100);
            $table->text('description')->nullable();

            $table->boolean('has_PhilGeps')->default(0);
            $table->boolean('has_FFEDIS')->default(0);
            $table->boolean('has_NDALTO')->default(0);
            $table->boolean('has_DFALTO')->default(0);

            $table->boolean('has_pasteurizer')->default(0);
            $table->integer('number_pasteurizer')->nullable();
            $table->integer('pasteurizer_type_id')->unsigned()->nullable(); //foreign
            $table->integer('number_capacity_pasteurizer')->nullable();
            $table->integer('unit_type_id_pasteurizer')->unsigned()->nullable(); //foreign
            $table->integer('total_capacity_pasteurizer')->nullable();

            $table->boolean('has_homogenizer')->default(0);

            $table->text('kitchen_type_capacity_batch')->nullable();

            $table->boolean('has_seal_machine_pouch')->default(0);
            $table->integer('number_capacity_seal_machine_pouch')->nullable();
            $table->integer('unit_type_id_seal_machine_pouch')->unsigned()->nullable(); //foreign

            $table->boolean('has_seal_machine_bottle')->default(0);
            $table->integer('number_capacity_seal_manual')->nullable();
            $table->integer('unit_type_id_seal_manual')->unsigned()->nullable(); //foreign

            $table->integer('number_bacth_per_shift')->nullable();
            $table->integer('number_shifts_per_day')->nullable();
            $table->integer('number_week_production')->nullable();
            $table->integer('number_quality_check_officer')->nullable();
            $table->integer('delivery_vehicle_id')->unsigned()->nullable(); //foreign

            $table->double('avg_raw_milk_accepted', 18, 2)->nullable();
            $table->double('avg_raw_milk_mfp_allotment', 18, 2)->nullable();

            $table->integer('number_coop')->nullable();
            $table->integer('number_member')->nullable();
            $table->integer('number_farmworker')->nullable();
            $table->integer('number_plantworker')->nullable();
            $table->integer('number_oncall')->nullable();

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
        Schema::dropIfExists('suppliers');
    }
}
