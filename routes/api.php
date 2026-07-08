<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'index']);
Route::post('/students', [StudentController::class, 'store']);
Route::put('/update/{id}', [StudentController::class, 'update']);
Route::delete('/delete/{id}', [StudentController::class, 'destroy']);

use App\Http\Controllers\EmailController;
Route::post('/email', [EmailController::class, 'sendingEmail']);

use App\Http\Controllers\MemberController;
Route::post('/members', [MemberController::class, 'receiveMembers']);