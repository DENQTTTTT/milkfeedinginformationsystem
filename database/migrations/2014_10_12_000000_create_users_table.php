<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id', 11);
            $table->integer('area_id')->unsigned()->nullable();
            $table->string('code');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('mobile_number', 50)->nullable();
            $table->string('designation', 255)->nullable();
            $table->string('regCode', 255)->nullable();
            $table->string('provCode', 255)->nullable();
            $table->string('citymunCode', 255)->nullable();
            $table->string('brgyCode', 255)->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('username')->unique();
            $table->string('password');
            $table->string('type', 20);
            $table->integer('secret_question_id')->nullable();
            $table->string('secret_password')->nullable();
            $table->boolean('is_email')->default(0);
            $table->string('file_path')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->integer('created_by');
            $table->timestamp('updated_at')->nullable();
            $table->integer('updated_by')->nullable();
            $table->boolean('is_active')->default(1);
            $table->rememberToken();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
