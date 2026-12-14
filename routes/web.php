<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\CsrfLabController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\IdorLabController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SqlInjectionLabController;
use App\Http\Controllers\SsrfLabController;
use App\Http\Controllers\XssLabController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $achievements = $user->achievements()
        ->orderByDesc('achieved_at')
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();
    $goals = $user->goals()
        ->orderByDesc('created_at')
        ->limit(3)
        ->get();

    return view('dashboard', [
        'user' => $user,
        'achievements' => $achievements,
        'totalAchievements' => $user->achievements()->count(),
        'goals' => $goals,
        'totalGoals' => $user->goals()->count(),
        'activeGoals' => $user->goals()->where('status', 'active')->count(),
        'completedGoals' => $user->goals()->where('status', 'completed')->count(),
        'goalCompletionPercentage' => (int) round($user->goals()->avg('progress') ?? 0),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('achievements', AchievementController::class);
    Route::resource('goals', GoalController::class);
    Route::get('/lab/sql-injection', SqlInjectionLabController::class)
        ->name('lab.sql-injection');
    Route::get('/lab/xss', XssLabController::class)
        ->name('lab.xss');
    Route::get('/lab/idor', [IdorLabController::class, 'index'])
        ->name('lab.idor');
    Route::get('/lab/idor/secure/{recordId}', [IdorLabController::class, 'secure'])
        ->whereNumber('recordId')
        ->name('lab.idor.secure');
    Route::get('/lab/csrf', [CsrfLabController::class, 'index'])
        ->name('lab.csrf');
    Route::post('/lab/csrf/submit', [CsrfLabController::class, 'submit'])
        ->name('lab.csrf.submit');
    Route::get('/lab/ssrf', [SsrfLabController::class, 'index'])
        ->name('lab.ssrf');
    Route::post('/lab/ssrf/compare', [SsrfLabController::class, 'compare'])
        ->name('lab.ssrf.compare');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
