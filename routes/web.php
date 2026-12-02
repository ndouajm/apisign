<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Sign\SignatureController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/signature/{token}/{operation_type}/{key_uuid}', [SignatureController::class, 'index'])->name('signature.index');
Route::post('/signature/upload', [SignatureController::class, 'upload'])->name('signature.upload');
Route::post('/signature/store', [SignatureController::class, 'store'])->name('signature.store');
Route::get('/signature/confirm/{signature}', [SignatureController::class, 'confirm'])->name('signature.confirm');
Route::post('/signature/finalize/{signature}', [SignatureController::class, 'finalize'])->name('signature.finalize');



// routes/web.php
Route::get('/signature/{filename}', function ($filename) {
    $path = storage_path('app/signatures/' . $filename);

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path);
})->name('signature.view');

Route::get('storage/{file}', function ($file) {
    $path = base_path(env('UPLOADS_PIECES_PATH') . $file);

    if (!file_exists($path)) {
        abort(404);
    }

    $fileContents = file_get_contents($path);
    $mimeType = mime_content_type($path);

    return Response::make($fileContents, 200, ['Content-Type' => $mimeType]);
    
})->where('file', '.*');

