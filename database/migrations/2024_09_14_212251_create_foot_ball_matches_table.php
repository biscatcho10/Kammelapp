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
        Schema::create('foot_ball_matches', function (Blueprint $table) {
            $table->id();
            $table->date("date");
            $table->string("time");
            $table->string("duration_en");
            $table->string("duration_ar");
            $table->string("price");
            $table->unsignedBigInteger("currency_id");
            $table->foreign("currency_id")->references("id")->on("currencies")->onDelete("cascade");
            $table->text("details_en");
            $table->text("details_ar");
            $table->integer("max_number_of_players");
            $table->unsignedBigInteger("stadium_id");
            $table->foreign("stadium_id")->references("id")->on("stadiums")->onDelete("cascade");
            $table->unsignedBigInteger("match_regulator_id");
            $table->foreign("match_regulator_id")->references("id")->on("match_regulators")->onDelete("cascade");
           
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
        Schema::dropIfExists('foot_ball_matches');
    }
};
