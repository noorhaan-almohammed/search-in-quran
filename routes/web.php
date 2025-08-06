<?php

use App\Http\Controllers\TafsirController;
use App\Models\Tafsir;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/**
 * endpoint take number of sura and aya
 * and return tafsir
 */
Route::get('/tafsir/quran/{sura}/{aya}', function ($sura, $aya) {
    $key = "$sura:$aya";

    $tafsir = Tafsir::where('ayah_key', $key)->first();

    if (! $tafsir) {
        return response()->json(['message' => 'تفسير غير موجود.'], 404);
    }

    $ayat = $tafsir->getQuranAyat();

    return response()->json([
        'tafsir' => $tafsir->text,
        'verses' => $ayat->map(function ($verse) {
            return [
                'sura' => $verse->sura,
                'aya' => $verse->aya,
                'text' => $verse->text,
            ];
        }),
    ]);
});
Route::post('/semantic-search', [TafsirController::class, 'search']);

Auth::routes();

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
