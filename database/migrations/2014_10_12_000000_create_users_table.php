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
            $table->id();

            $table->string('name')->nullable();
            $table->string('photo')->nullable();
            $table->string('zip')->nullable();
            $table->string('city')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->string('fax')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('password')->nullable();
            $table->string('role')->default('user');

            $table->enum('notificaion_status', ['Yes', 'No'])->default('Yes');
            $table->string('google_id')->nullable();
            $table->boolean('is_provider')->default(0);
            $table->integer('status')->default(0);
            $table->text('verification_link')->nullable();
            $table->enum('email_verified', ['Yes', 'No'])->default('No');
            $table->text('affilate_code')->nullable();
            $table->double('affilate_income')->default(0);
            $table->text('shop_name')->nullable();
            $table->text('owner_name')->nullable();
            $table->text('shop_number')->nullable();
            $table->text('shop_address')->nullable();
            $table->text('reg_number')->nullable();
            $table->text('shop_message')->nullable();
            $table->text('shop_details')->nullable();
            $table->string('shop_image')->nullable();
            $table->text('f_url')->nullable();
            $table->text('g_url')->nullable();
            $table->text('t_url')->nullable();
            $table->text('l_url')->nullable();
            $table->boolean('is_vendor')->default(0);
            $table->boolean('f_check')->default(0);
            $table->boolean('g_check')->default(0);
            $table->boolean('t_check')->default(0);
            $table->boolean('l_check')->default(0);
            $table->boolean('mail_sent')->default(0);
            $table->double('shipping_cost')->default(0);
            $table->double('current_balance')->default(0);
            $table->date('date')->nullable();
            $table->boolean('ban')->default(0);
            $table->integer('currency_id')->default(1);
            $table->string('account_type')->default('login-normal');
            $table->string('token', 512)->nullable();
            $table->string('country_code')->nullable();
            $table->integer('is_support')->default(0);
            $table->rememberToken();
            $table->timestamps();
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
