<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\RegistrationController;

Route::get('/', function () {
    return view('main_page'); })->name("home");

    //CONTROLLER mají jen  ty, co zpracovavaji formulare, zapisuje/cte data z db, mají logiku (valide, prihlaseni, upload...)
Route::get("/registration",[RegistrationController::class, "create"])->name("register");
Route::post("/registration",[RegistrationController::class, "processRegisterForm"])->name("register.form");

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate']);

    //CONTROLLER NEMAJÍ - mají STATICKÝ OBSAH
//NAVIGATION
Route::view("/about", "about_us")->name("about");
Route::view("/helpdesk","helpdesk")->name("helpdesk");
Route::view("/news", "news")->name("news");

//FOOTER
Route::view("/contact","contact")->name("contact");
Route::view("/our-team","our_team")->name("our_team");


//DASHBOARD
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    // Facilities menu
    Route::get('/facilities', [FacilityController::class, 'index']);
    Route::get('/facilities/{facility}/examinations', [FacilityController::class, 'examinations']);

    // Examination slide-over
    Route::get('/examinations/{examination}', [ExaminationController::class, 'show']);

    // Procedures – detail obrázků a výsledku
    Route::get('/procedures/{procedure}', [ProcedureController::class, 'show']);

});
