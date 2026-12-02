<?php

use App\Models\TblSignature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Sign\SignatureController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/get-signature/{reference}/{operation_type}', [SignatureController::class, 'getSignature']);
Route::get('/get-piece/{reference}/{operation_type}', [SignatureController::class, 'getPiece']);

Route::get('/check-signature-status/{key_uuid}/{operation_type}', function ($key_uuid, $operation_type) {
    $record = TblSignature::where(['key_uuid'=> $key_uuid, 'operation_type' => $operation_type])->first();
    return response()->json(['status' => $record?->status ?? 'pending']);
});

Route::get('storage/{file}', function ($file) {
    $path = base_path(env('UPLOADS_PIECES_PATH') . $file);

    if (!file_exists($path)) {
        abort(404);
    }

    $fileContents = file_get_contents($path);
    $mimeType = mime_content_type($path);

    return Response::make($fileContents, 200, ['Content-Type' => $mimeType]);
    
})->where('file', '.*');