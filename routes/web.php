<?php
use App\Http\Controllers\Admin\{AuthController, CrudController, DashboardController};
use App\Http\Controllers\{PageController, SubmissionController};
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/log-pengaduan', [PageController::class, 'pantau'])->name('pantau');
Route::get('/peringatan-siber', [PageController::class, 'peringatan'])->name('peringatan');
Route::get('/edukasi', [PageController::class, 'edukasi'])->name('edukasi');
Route::get('/hubungi-kami', [PageController::class, 'hubungi'])->name('hubungi');

Route::post('/lapor', [SubmissionController::class, 'report'])->middleware('throttle:8,1');
Route::post('/forum', [SubmissionController::class, 'forum'])->middleware('throttle:8,1');

// Alamat lama (.html) diarahkan ke alamat baru
foreach (['beranda' => '/', 'profile' => '/profil', 'pantau' => '/log-pengaduan', 'peringatansiber' => '/peringatan-siber', 'edukasi' => '/edukasi', 'hubungikami' => '/hubungi-kami'] as $old => $new) {
    Route::redirect("/$old.html", $new, 301);
}

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AuthController::class, 'form'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:6,1');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        $w = 'laporan|peringatan|artikel|forum|sop|tim';
        Route::patch('laporan/{id}/status', [CrudController::class, 'status'])->name('crud.status');
        Route::get('{res}', [CrudController::class, 'index'])->where('res', $w)->name('crud.index');
        Route::get('{res}/create', [CrudController::class, 'create'])->where('res', $w)->name('crud.create');
        Route::post('{res}', [CrudController::class, 'store'])->where('res', $w)->name('crud.store');
        Route::get('{res}/{id}/edit', [CrudController::class, 'edit'])->where('res', $w)->name('crud.edit');
        Route::put('{res}/{id}', [CrudController::class, 'update'])->where('res', $w)->name('crud.update');
        Route::delete('{res}/{id}', [CrudController::class, 'destroy'])->where('res', $w)->name('crud.destroy');
    });
});
