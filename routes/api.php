<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GatewayController;


//API VERSION 1 (v1)

Route::prefix('v1')->group(function () {

    //Basic Route
    Route::get('/ping', function () {
        return response()->json([
            'version' => 'v1',
            'message' => 'pong'
        ]);
    });

    //Authentication
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    //Protected Route (JWT)
    Route::middleware(['dummy.jwt'])->group(function () {
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    //Role Authorization
    Route::middleware(['dummy.jwt', 'role:user'])->group(function () {
        Route::get('/user/dashboard', function () {
            return response()->json([
                'version' => 'v1',
                'message' => 'Welcome User Dashboard'
            ]);
        });
    });

    Route::middleware(['dummy.jwt', 'role:admin'])->group(function () {
        Route::get('/admin/dashboard', function () {
            return response()->json([
                'version' => 'v1',
                'message' => 'Welcome Admin Dashboard'
            ]);
        });
    });

    Route::middleware(['dummy.jwt', 'role:manager'])->group(function () {
        Route::get('/manager/dashboard', function () {
            return response()->json([
                'version' => 'v1',
                'message' => 'Welcome Manager Dashboard'
            ]);
        });
    });

    //Student API (Direct Database Access)
    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/{nim}', [StudentController::class, 'show']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::put('/students/{nim}', [StudentController::class, 'update']);
    Route::patch('/students/{nim}', [StudentController::class, 'update']);
    Route::delete('/students/{nim}', [StudentController::class, 'destroy']);
    Route::get('/students/{nim}/courses', [StudentController::class, 'mataKuliahByStudent']);

    //API Gateway
    Route::middleware(['dummy.jwt'])->prefix('gateway')->group(function () {
        Route::get('/profile', [GatewayController::class, 'profile']);

        //role admin,user untuk GET students via gateway
        Route::get('/students', [GatewayController::class, 'getStudents']);

        Route::post('/students', [GatewayController::class, 'storeStudent'])
            ->middleware('role:admin');

        Route::get('/admin/dashboard', [GatewayController::class, 'adminDashboard'])
            ->middleware('role:admin');

        Route::get('/user/dashboard', [GatewayController::class, 'userDashboard'])
            ->middleware('role:user');

        Route::get('students/{nim}', [GatewayController::class, 'getStudentByNim']);
        Route::put('students/{nim}', [GatewayController::class, 'updateStudent'])->middleware('role:admin');
        Route::delete('students/{nim}', [GatewayController::class, 'deleteStudent'])->middleware('role:admin');
    });
});



//API VERSION 2 (v2)

Route::prefix('v2')->group(function () {

    // Basic Route
    Route::get('/ping', function () {
        return response()->json([
            'version' => 'v2',
            'message' => 'pong',
            'documentation' => 'This is API version 2'
        ]);
    });

   //Student API v2
    Route::get('/students', [StudentController::class, 'indexV2']);
});
