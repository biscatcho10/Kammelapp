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
        Schema::create('match_infos', function (Blueprint $table) {
            $table->id();
            $table->text("winner_team");
            $table->text("loser_team");
            $table->integer("winner_score");
            $table->integer("loser_score");
            $table->unsignedBigInteger("user_id");
            $table->unsignedBigInteger("foot_ball_match_id");
            $table->foreign("user_id")->references("id")->on("users")->onDelete("cascade");
            $table->foreign("foot_ball_match_id")->references("id")->on("foot_ball_matches")->onDelete("cascade");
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
        Schema::dropIfExists('match_infos');
    }
};
