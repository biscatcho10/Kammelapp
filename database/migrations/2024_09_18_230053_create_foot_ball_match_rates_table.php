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
        Schema::create('foot_ball_match_rates', function (Blueprint $table) {
            $table->id();
            $table->text("name_ar");
            $table->text("name_en");
            $table->text("description_ar");
            $table->text("description_en");
            $table->unsignedBigInteger("foot_ball_match_id");
            $table->foreign("foot_ball_match_id")->references("id")->on("foot_ball_matches")->onDelete("cascade");
            $table->integer("active")->default(1);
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
        Schema::dropIfExists('foot_ball_match_rates');
    }
};
