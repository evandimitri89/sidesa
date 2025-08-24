<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\UserController;
use App\Models\Resident;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout']);
Route::get('/register', [AuthController::class, 'registerView']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->middleware('role:admin,user');

Route::get('/resident', [ResidentController::class, 'index'])->middleware('role:admin');
Route::get('/resident/create', [ResidentController::class, 'create'])->middleware('role:admin');
Route::get('/resident/{id}', [ResidentController::class, 'edit'])->middleware('role:admin');
Route::post('/resident', [ResidentController::class, 'store'])->middleware('role:admin');
Route::put('/resident/{id}', [ResidentController::class, 'update'])->middleware('role:admin');
Route::delete('/resident/{id}', [ResidentController::class, 'destroy'])->middleware('role:admin');

Route::get('/account-list', [UserController::class, 'account_list_view'])->middleware('role:admin');

Route::get('/account-request', [UserController::class, 'account_request_view'])->middleware('role:admin');
Route::post('/account-request/approval/{id}', [UserController::class, 'account_approval'])->middleware('role:admin');

Route::get('/profile', [UserController::class, 'profile_view'])->middleware('role:admin,user');
Route::post('/profile/{id}', [UserController::class, 'update_profile'])->middleware('role:admin,user');
Route::get('/change-password', [UserController::class, 'change_password_view'])->middleware('role:admin,user');
Route::post('/change-password/{id}', [UserController::class, 'change_password'])->middleware('role:admin,user');

Route::get('/complaint', [ComplaintController::class, 'index'])->middleware('role:admin,user');
Route::get('/complaint/create', [ComplaintController::class, 'create'])->middleware('role:user');
Route::get('/complaint/{id}', [ComplaintController::class, 'edit'])->middleware('role:user');
Route::post('/complaint', [ComplaintController::class, 'store'])->middleware('role:user');
Route::put('/complaint/{id}', [ComplaintController::class, 'update'])->middleware('role:user');
Route::delete('/complaint/{id}', [ComplaintController::class, 'destroy'])->middleware('role:user');

Route::post('/complaint/update-status/{id}', [ComplaintController::class, 'update_status'])->middleware('role:admin');

Route::post('/notification/{id}/read', function ($id) {
    $notification = \Illuminate\Support\Facades\DB::table('notifications')->where('id', $id);
    $notification->update([
        'read_at' => \Illuminate\Support\Facades\DB::raw('CURRENT_TIMESTAMP'),
    ]);
    $dataArray = json_decode($notification->firstOrFail()->data, true);
    if (isset($dataArray['complain_id'])) {
        return redirect('/complaint');
    }
    return back();
})->middleware('role:admin,user');
Route::get('/notifications', function () {
    return view('pages.notifications');
});