<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('foot_ball_match_user_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("user_id");
            $table->unsignedBigInteger("foot_ball_match_id");
            $table->unsignedBigInteger("foot_ball_match_rate_id");
            $table->foreign("user_id")->references("id")->on("users")->onDelete("cascade");
            $table->foreign("foot_ball_match_id")->references("id")->on("foot_ball_matches")->onDelete("cascade");
            $table->foreign("foot_ball_match_rate_id")->references("id")->on("foot_ball_match_rates")->onDelete("cascade");
            $table->integer("rate");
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
        Schema::dropIfExists('foot_ball_match_user_rates');
    }
};
