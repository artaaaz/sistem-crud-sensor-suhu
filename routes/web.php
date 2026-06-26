<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\MqttController;
use App\Http\Controllers\ServoController;

// Main Route
Route::get('/', function () {
    return view('welcome');
});

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['verified'])
        ->name('dashboard');

    Route::get('/api/dashboard/stats', [DashboardController::class, 'apiStats'])
        ->name('api.dashboard.stats');

    Route::resource('sensors', SensorController::class);
    Route::resource('devices', DeviceController::class);
    Route::resource('devices', DeviceController::class)->middleware('auth');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');

    // Tambah di paling bawah file web.php (hanya untuk testing!)
    Route::get('/test-mqtt', function () {
        return response()->json([
            'host' => config('mqtt.host'),
            'port' => config('mqtt.port'),
            'username' => config('mqtt.username'),
            'password' => config('mqtt.password') ? '***HIDDEN***' : null,
            'client_id' => config('mqtt.client_id'),
        ]);
    });

    // MQTT Publish from Web
    Route::post('/mqtt/publish', [MqttController::class, 'publish'])
        ->name('mqtt.publish');

    Route::get('/api/dashboard/stats', [DashboardController::class, 'apiStats'])
        ->name('api.dashboard.stats');

    Route::get('/servo', [ServoController::class, 'index'])->name('servo.index');
    Route::post('/servo/control', [ServoController::class, 'control'])->name('servo.control');

});
