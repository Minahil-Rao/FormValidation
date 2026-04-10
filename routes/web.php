<?php
use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/form');
});

Route::get('/form', [FormController::class, 'show']);
Route::post('/form', [FormController::class, 'submit']);