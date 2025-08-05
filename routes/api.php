
<?php

use App\Http\Controllers\FeriadosApiController;
use Illuminate\Support\Facades\Route;

Route::get("/feriados/{data}", [FeriadosApiController::class, 'show']);
Route::post("/feriados", [FeriadosApiController::class, 'store']);
