<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\JuriController;
use App\Http\Controllers\CompetitionController;
use App\Models\Competition;

/*
|--------------------------------------------------------------------------
| PUBLIC (LANDING)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $lomba = Competition::latest()->get();
    return view('welcome', compact('lomba'));
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/register', [RegisteredUserController::class, 'create']);
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::view('/register/success', 'auth.register-success');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| USER (PESERTA)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard-user', function () {
        $lomba = Competition::latest()->get();
        return view('user.dashboard', compact('lomba'));
    });

    // WAITING
    Route::get('/waiting', function () {
        return view('submissions.waiting');
    });
    Route::get('/rejected', function () {
    return view('auth.rejected'); // sesuaikan nama file blade kamu
})->middleware('auth');


    // LOMBA
    Route::get('/lomba', [CompetitionController::class, 'index']);

    // UPLOAD
    Route::get('/upload/{id}', [SubmissionController::class, 'create']);
    Route::post('/submission', [SubmissionController::class, 'store']);

    // SUCCESS PAGE
    Route::get('/upload-success', function () {
        return view('submissions.success');
    });

    // ✅ RANKING USER (FIX DI SINI)
    Route::get('/ranking', [CompetitionController::class, 'rankingUser']);
    Route::get('/ranking/{id}', [CompetitionController::class, 'rankingDetail']);
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::post('/admin/lomba/{id}/finish', [CompetitionController::class, 'finish']);

    // DASHBOARD
    Route::get('/', [AdminController::class, 'dashboard']);

    // PESERTA
    Route::get('/peserta', [AdminController::class, 'peserta']);
    Route::post('/users/{id}/accept', [AdminController::class, 'accept']);
    Route::post('/users/{id}/reject', [AdminController::class, 'reject']);

    // LOMBA
    Route::get('/lomba', [CompetitionController::class, 'admin']);
    Route::post('/lomba', [CompetitionController::class, 'store']);
    Route::post('/lomba/{id}/finish', [CompetitionController::class, 'finish']);
    Route::post('/lomba/{id}/update', [CompetitionController::class, 'update']);
    Route::post('/lomba/{id}/delete', [CompetitionController::class, 'delete']);

    // KARYA
    Route::get('/karya', [AdminController::class, 'karya']);
    Route::get('/karya/{id}', [AdminController::class, 'karyaByLomba']);
    Route::post('/karya/{id}/delete', [AdminController::class, 'deleteKarya']);

    // PENILAIAN
    Route::get('/penilaian/{id}', [AdminController::class, 'penilaian']);

    // RANKING ADMIN (TETAP)
    Route::get('/ranking', [AdminController::class, 'rankingList']);
    Route::get('/ranking/{id}', [AdminController::class, 'ranking']);
    Route::post('/publish/{id}', [AdminController::class, 'publish']);

    // JURI
    Route::get('/juri', [AdminController::class, 'juri']);
    Route::post('/juri', [AdminController::class, 'storeJuri']);
    Route::post('/juri/{id}/delete', [AdminController::class, 'deleteJuri']);
});

/*
|--------------------------------------------------------------------------
| JURI
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('juri')->group(function () {

    // DASHBOARD
    Route::get('/', [JuriController::class, 'dashboard']);

    // LIST KARYA
    Route::get('/karya/{id}', [JuriController::class, 'karya']);

    // NILAI
    Route::get('/nilai/{id}', [JuriController::class, 'nilai']);
    Route::post('/nilai/{id}', [JuriController::class, 'store']);

    // SELESAI
    Route::get('/selesai/{id}', [JuriController::class, 'selesai']);

    // 🔥 RANKING (FIX DI SINI)
    Route::get('/ranking', [JuriController::class, 'ranking']);
    Route::get('/ranking/{id}', [JuriController::class, 'rankingDetail']);


});
    
    