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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
        
            $table->string("code");
            $table->string("type");
            $table->string("valid_till");
            $table->integer("usage_number");
            $table->integer("available_usage_number");
            $table->string("discount_type");
            $table->integer("discount_value");
            $table->unsignedBigInteger("foot_ball_match_id");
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
        Schema::dropIfExists('coupons');
    }
};
