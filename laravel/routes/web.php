<?php

use App\Http\Controllers\BoardController;
use App\Http\Controllers\HobbiesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorksController;
use Illuminate\Support\Facades\Route;

// スキルスタック・略歴などは、就活用のクエリが付いたときだけ出す（config/profile.php）
Route::get('/', [ProfileController::class, 'show'])->name('profile');
// トップページと同じ内容だった /profile は、重複させないようトップページへ恒久的に転送する
Route::permanentRedirect('/profile', '/');

Route::get('/hobbies', [HobbiesController::class, 'show'])->name('hobbies');

Route::view('/privacy', 'privacy')->name('privacy');

// 作品（成果物）。一覧は config/works.php
Route::prefix('works')->name('works.')->group(function () {
    Route::get('/', [WorksController::class, 'index'])->name('index');
    Route::get('/rain-and-realms', [WorksController::class, 'rainAndRealms'])->name('rain-and-realms');
    // 2 作目以降のアルバム（キーは config/rain-and-realms.php の albums）
    Route::get('/rain-and-realms/{album}', [WorksController::class, 'rainAndRealms'])->where('album', '[a-z0-9-]+')->name('rain-and-realms.album');
});

Route::prefix('games')->name('games.')->group(function () {
    Route::view('/tetris', 'games.tetris')->name('tetris');
    Route::view('/puyo', 'games.puyo')->name('puyo');
});

Route::prefix('tools')->name('tools.')->group(function () {
    Route::view('/', 'tools.index')->name('index');
    Route::view('/warikan', 'tools.warikan')->name('warikan');
    Route::view('/json', 'tools.json')->name('json');
    Route::view('/datetime', 'tools.datetime')->name('datetime');
    Route::view('/regex', 'tools.regex')->name('regex');
    Route::view('/lifespan', 'tools.lifespan')->name('lifespan');
    Route::view('/countdown', 'tools.countdown')->name('countdown');
    Route::view('/pixel-art', 'tools.pixel-art')->name('pixel-art');
    Route::view('/chord-player', 'tools.chord-player')->name('chord-player');
    Route::view('/metronome', 'tools.metronome')->name('metronome');
    Route::view('/char-count', 'tools.char-count')->name('char-count');
    Route::view('/qr', 'tools.qr')->name('qr');
    Route::view('/diff', 'tools.diff')->name('diff');
    Route::get('/board', [BoardController::class, 'create'])->name('board');
    Route::get('/board/room', [BoardController::class, 'room'])->name('board.room');
});
