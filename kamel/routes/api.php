<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FootBallMatchesController;
use App\Http\Controllers\Api\LookupsController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Notification;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get("not_authenticated",function(){


$notification = Notification::CreateNotification(["user_id" => 91, "title"=>"تم تأكيد المباراة","body"=>"لقد انتقلت من قائمة الانتظار الي لاعبين المباراة","type"=>"APP"]);
dd($notification);
        return ["code"=>401,"success"=>false];
    
})->name("not_authenticated");
Route::middleware("localization")->group(function () {


Route::get("/app_link",[LookupsController::class,"AppLink"]);


Route::post("/send_otp",[AuthController::class,"SetOtp"]);


Route::post("/login",[AuthController::class,"login"]);


Route::get("/best_players",[FootBallMatchesController::class,"GetBestPlayers"]);



Route::get("/areas",[LookupsController::class,"AreasIndex"]);
Route::get("/cities",[LookupsController::class,"CitiesIndex"]);

Route::get("/stadiums",[LookupsController::class,"StadiumsIndex"]);
Route::get("/contact_us_topics",[LookupsController::class,"ContactUsTopics"]);
Route::get("/contact_us_data",[LookupsController::class,"ContactUsData"]);


Route::get("/banners",[LookupsController::class,"BannersIndex"]);


Route::middleware("auth:api")->group(function () {

    Route::get("/my_points",[FootBallMatchesController::class,"MyPoints"]);
    Route::post("/check_coupon",[FootBallMatchesController::class,"CheckCoupon"]);
    Route::get("/my_football_matches",[FootBallMatchesController::class,"MyFootBallMatches"]);
    Route::post("/update_profile",[AuthController::class,"UpdateProfile"]);
    Route::get("/logout",[AuthController::class,"Logout"]);
    Route::post("/contact_us",[LookupsController::class,"StoreContactUs"]);

    Route::get("/pending_rate_matches",[FootBallMatchesController::class,"PendingRateMatches"]);

    Route::get("/convert_points_to_coupon",[FootBallMatchesController::class,"ConvertPointsToCoupon"]);
    Route::get("/user/coupons",[FootBallMatchesController::class,"UserCoupons"]);

    
});

Route::group(["prefix"=>"football_matches"],function(){

        Route::get("/",[FootBallMatchesController::class,"index"]);
        Route::get("/auth",[FootBallMatchesController::class,"index"])->middleware("auth:api");

        Route::get("/reserve/{id}",[FootBallMatchesController::class,"Reserve"])->middleware("auth:api");
        Route::get("/cancel_reservation/{id}",[FootBallMatchesController::class,"CancelReservation"])->middleware("auth:api");

        Route::get("/{id}",[FootBallMatchesController::class,"show"]);
        Route::get("auth/{id}",[FootBallMatchesController::class,"show"])->middleware("auth:api");

        Route::get("/{id}/required_rates",[FootBallMatchesController::class,"FootBallMatchRates"])->middleware("auth:api");
        Route::post("/{id}/rate",[FootBallMatchesController::class,"Rate"])->middleware("auth:api");
        Route::get("/{id}/user_rates",[FootBallMatchesController::class,"MatchUserRates"])->middleware("auth:api");

        
});




});