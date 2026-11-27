<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ActionHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('action_history', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->index();
            $table->integer('menu_id')->index();
            $table->integer('permission_id')->index();
            $table->integer('website_id')->index();
            $table->string('user_name')->nullable();
            $table->string('menu_name')->nullable();
            $table->string('permission_name')->nullable();
            $table->string('website_name');
            $table->timestamp('datetime')->nullable();
            //
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('action_history');
    }
}
