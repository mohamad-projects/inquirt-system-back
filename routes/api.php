<?php


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;


Route::post('/login', [AuthController::class, 'login']);
Route::get('/inquiry', [EmployeeController::class, 'currentStaff']);

Route::get('/time-test', function () {

    $now = now();

    return [
        'laravel_time' => $now->format('H:i:s'),
        'laravel_time_full' => $now->format('Y-m-d H:i:s'),
        'php_time' => date('H:i:s'),
    ];
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/employees', [EmployeeController::class, 'index']);

    Route::post('/create-manager', [AuthController::class, 'createManager']);
Route::get('/departments', [EmployeeController::class, 'getDepartments']);

    // عرض جميع موظفي المدير الحالي
    Route::get('/employees', [EmployeeController::class, 'index']);

    Route::post('/employees', [EmployeeController::class, 'store']);

    Route::get('/employees/{employee}', [EmployeeController::class, 'show']);

    // تعديل بيانات موظف (التي طلبتها بشكل خاص)
    Route::post('/employees/{employee}', [EmployeeController::class, 'update']);

    // حذف موظف نهائياً
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy']);

});
