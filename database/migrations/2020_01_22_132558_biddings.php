<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class Biddings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('biddings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('fk_game_timer_id');
            $table->foreign('fk_game_timer_id')->references('id')->on('game_times');
            $table->unsignedBigInteger('fk_user_id');
            $table->foreign('fk_user_id')->references('id')->on('users');
            $table->unsignedBigInteger('fk_schedule_id');
            $table->foreign('fk_schedule_id')->references('id')->on('game_schedules');
            $table->unsignedBigInteger('fk_number_id');
            $table->foreign('fk_number_id')->references('id')->on('numbers');
            $table->unsignedBigInteger('fk_wallet_id')->nullable();
            $table->foreign('fk_wallet_id')->references('id')->on('wallets');
            $table->unsignedBigInteger('fk_result_id')->nullable();
            $table->foreign('fk_result_id')->references('id')->on('results');
            $table->float('amount',8,2);
            $table->enum('status', ['loss', 'win']);
            $table->timestamp('created_at')->default(\DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('updated_at')->default(\DB::raw('CURRENT_TIMESTAMP on update CURRENT_TIMESTAMP'));
            $table->softdeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('biddings');
    }
}
