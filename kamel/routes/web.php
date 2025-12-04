<?php

use App\Http\Livewire\Areas\Index as AreasIndex;
use App\Http\Livewire\Auth\Login;
use App\Http\Livewire\Banners\Index as BannersIndex;
use App\Http\Livewire\BestPlayers\Index as BestPlayersIndex;
use App\Http\Livewire\Cities\Index as CitiesIndex;
use App\Http\Livewire\Coupons\Index as CouponsIndex;
use App\Http\Livewire\Managers\Index as ManagersIndex;
use App\Http\Livewire\Players\Index;
use App\Http\Livewire\Matches\Index as FootBallIndex;
use App\Http\Livewire\MobileInfo\Index as MobileInfoIndex;
use App\Http\Livewire\Notifications\Index as NotificationsIndex;
use App\Http\Livewire\RegulatorMatches\Index as RegulatorMatchesIndex;
use App\Http\Livewire\RegulatorReservations\Index as RegulatorReservationsIndex;
use App\Http\Livewire\Regulators\Index as RegulatorsIndex;
use App\Http\Livewire\Reports\CitiesIndex as ReportsCitiesIndex;
use App\Http\Livewire\Reports\PlayerMatchesIndex;
use App\Http\Livewire\Reports\RegulatorsIndex as ReportsRegulatorsIndex;
use App\Http\Livewire\Reports\StadiumsIndex as ReportsStadiumsIndex;
use App\Http\Livewire\Reservations\Index as ReservationsIndex;
use App\Http\Livewire\Stadiums\Index as StadiumsIndex;
use App\Http\Livewire\Users\Index as UsersIndex;
use Illuminate\Support\Facades\Route;

use App\Jobs\SendNotifications;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    
            SendNotifications::dispatch(5);

    return view('welcome');
});


Route::group(["middleware"=>"localization"],function(){
    
    
Route::get("login",Login::class)->name("login");

Route::get("logout",Login::class)->name("logout");

Route::group(["middleware"=>"auth","prefix"=>"admin"],function(){


    Route::get("notifications",NotificationsIndex::class)->name("notifications.index");

    Route::get("users",UsersIndex::class)->name("users.index");

    Route::get("players",Index::class)->name("players.index");
    
    
    Route::get("matches",FootBallIndex::class)->name("matches.index");

    Route::get("regulators",RegulatorsIndex::class)->name("regulators.index");

    Route::get("stadiums",StadiumsIndex::class)->name("stadiums.index");

    Route::get("areas",AreasIndex::class)->name("areas.index");

    Route::get("reservations",ReservationsIndex::class)->name("reservations.index");

    Route::get("coupons",CouponsIndex::class)->name("coupons.index");
    Route::get("managers",ManagersIndex::class)->name("managers.index");
    Route::get("banners",BannersIndex::class)->name("banners.index");

    Route::get("best_players",BestPlayersIndex::class)->name("best_players.index");
    Route::get("cities",CitiesIndex::class)->name("cities.index");
    Route::get("mobile_info",MobileInfoIndex::class)->name("mobile_info.index");


    Route::group(["middleware"=>"auth","prefix"=>"reports"],function(){

        Route::get("player_matches",PlayerMatchesIndex::class)->name("reports.player_matches");

        Route::get("cities_report",ReportsCitiesIndex::class)->name("reports.cities");

        Route::get("regulators_report",ReportsRegulatorsIndex::class)->name("reports.regulators");

        Route::get("stadiums_report",ReportsStadiumsIndex::class)->name("reports.stadiums");


        
    });



});



Route::group(["middleware"=>"auth","prefix"=>"regulator"],function(){

    Route::get("matches",RegulatorMatchesIndex::class)->name("regulator_matches.index");

    Route::get("reservations",RegulatorReservationsIndex::class)->name("regulator_reservations.index");

});

});


    