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
        Schema::create('mobile_infos', function (Blueprint $table) {
            $table->id();
            $table->text("contact_us_photo");
            $table->text("contact_us_details_ar");
            $table->text("contact_us_details_en");

            
            $table->text("about_us_details_ar");
            $table->text("about_us_details_en");

            
            $table->text("about_us_points_ar");
            $table->text("about_us_points_en");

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
        Schema::dropIfExists('mobile_infos');
    }
};
