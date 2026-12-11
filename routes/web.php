<?php

use App\Http\Controllers\FilmController;
use App\Http\Middleware\ValidateYear;
use App\Http\Middleware\ValidateUrl;
use Illuminate\Support\Facades\Route;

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
    return view('welcome');
});

Route::middleware('year')->group(function () {
    Route::group(['prefix' => 'filmout'], function () {
        // Routes included with prefix "filmout"
        Route::get('oldFilms/{year?}', [FilmController::class, "listOldFilms"])->name('oldFilms');
        Route::get('newFilms/{year?}', [FilmController::class, "listNewFilms"])->name('newFilms');
        Route::get('films/{year?}/{genre?}', [FilmController::class, "listFilms"])->name('listFilms');
        Route::get('filmsByYear/{year?}', [FilmController::class, "filmByYear"])->name('listFilmsByYear');
        Route::get('filmsByGenre/{genre?}', [FilmController::class, "filmByGenre"])->name('listFilmsByGenre');
        Route::get('sortFilmsYear', [FilmController::class, "sortFilmsYear"])->name('listSortFilmsYear');
        Route::get('countFilm', [FilmController::class, "countFilm"])->name('countFilm');
    });
});

Route::middleware('url')->group(function () {
    Route::group(['prefix' => 'filmin'], function () {
        // Routes included with prefix "filmout"  
        Route::post('film/', [FilmController::class, "createFilm"])->name('film');
    });
});
