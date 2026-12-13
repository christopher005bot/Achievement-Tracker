<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    if ($request->user()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $achievements = $user->achievements()
        ->orderByDesc('achieved_at')
        ->orderByDesc('created_at')
        ->limit(5)
        ->get();

    return view('dashboard', [
        'user' => $user,
        'achievements' => $achievements,
        'totalAchievements' => $user->achievements()->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

    Route::middleware('auth')->group(function () {
    Route::resource('achievements', AchievementController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
