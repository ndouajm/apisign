<?php

namespace App\Http\Controllers\Sign;

// use App\Models\Signature;


use App\Models\TblSignature;
// use Intervention\Image\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;

class SignatureController extends Controller
{
    // public function index()
    // {
    //     return view('signature.index');
    // }
      public function index($token, $operation_type, $key_uuid)
    {
        return view('signature.index', compact('token', 'operation_type', 'key_uuid'));
    }

//     public function upload(Request $request)
// {
//     Log::info("debut requete");

//     $request->validate([
//         'recto' => 'image|mimes:jpeg,png,jpg',
//         'verso' => 'image|mimes:jpeg,png,jpg',
//     ]);

//     Log::info("after validate");

//     // Stockage temporaire avec noms uniques
//     $rectoPath = $request->file('recto')->storeAs('temp', uniqid() . '_recto.jpg', 'public');
//     $versoPath = $request->file('verso')->storeAs('temp', uniqid() . '_verso.jpg', 'public');

//     Log::info("after path recto");

//     return view('signature.sign', [
//         'rectoPath' => $rectoPath,  // Ex: temp/recto.jpg
//         'versoPath' => $versoPath,
//         'email' => $request->email
//     ]);
// }

// public function store(Request $request)
// {
//     $validated = $request->validate([
//         'signature' => 'required|string',
//     ]);

//     $signaturePath = $this->createSignatureImage($validated['signature']);

//     $signatureRecord = TblSignature::create([
//         'email' => $request->email,
//         'signature_path' => '',
//         'recto_path' => '',
//         'verso_path' => '',
//         'status' => 'pending',
//     ]);

//     Log::info('Signature record created:', $signatureRecord->toArray());

//     // Noms uniques pour les fichiers finaux
//     $finalRectoPath = 'pieces/' . uniqid() . '_recto.jpg';
//     $finalVersoPath = 'pieces/' . uniqid() . '_verso.jpg';

//     // Déplacement depuis "temp" vers "pieces" dans le disque public
//     Storage::disk('public')->move($request->rectoPath, $finalRectoPath);
//     Storage::disk('public')->move($request->versoPath, $finalVersoPath);

//     // Mise à jour de l'enregistrement
//     $signatureRecord->update([
//         'signature_path' => $signaturePath,
//         'recto_path' => $finalRectoPath,
//         'verso_path' => $finalVersoPath,
//     ]);

//     Log::info('Signature record updated:', $signatureRecord->toArray());

//     return redirect()->route('signature.confirm', $signatureRecord);
// }

//         public function upload(Request $request)
// {
//     Log::info("debut requete");

//     $request->validate([
//         'recto' => 'image|mimes:jpeg,png,jpg',
//         'verso' => 'image|mimes:jpeg,png,jpg',
//     ]);

//     Log::info("after validate");

//     // Stockage temporaire avec noms uniques
//     $rectoPath = $request->file('recto')->storeAs('temp', uniqid() . '_recto.jpg', 'public');
//     $versoPath = $request->file('verso')->storeAs('temp', uniqid() . '_verso.jpg', 'public');

//     Log::info("after path recto");

//     return view('signature.sign', [
//         'rectoPath' => $rectoPath,  // Ex: temp/recto.jpg
//         'versoPath' => $versoPath,
//         'email' => $request->email,
//         'key_uuid' => $request->key_uuid,
//         'operation_type' => $request->operation_type
//     ]);
// }

// public function store(Request $request)
// {
//     $validated = $request->validate([
//         'signature' => 'required|string',
//     ]);

//     $signaturePath = $this->createSignatureImage($validated['signature']);

//     $signatureRecord = TblSignature::create([
//         'email' => $request->email,
//         'key_uuid' => $request->key_uuid,
//         'operation_type' => $request->operation_type,
//         'signature_path' => '',
//         'recto_path' => '',
//         'verso_path' => '',
//         'status' => 'pending',
//     ]);

//     Log::info('Signature record created:', $signatureRecord->toArray());

//     // Noms uniques pour les fichiers finaux
//     $finalRectoPath = 'pieces/' . uniqid() . '_recto.jpg';
//     $finalVersoPath = 'pieces/' . uniqid() . '_verso.jpg';

//     // Déplacement depuis "temp" vers "pieces" dans le disque public
//     Storage::disk('public')->move($request->rectoPath, $finalRectoPath);
//     Storage::disk('public')->move($request->versoPath, $finalVersoPath);

//     // Mise à jour de l'enregistrement
//     $signatureRecord->update([
//         'signature_path' => $signaturePath,
//         'recto_path' => $finalRectoPath,
//         'verso_path' => $finalVersoPath,
//     ]);

//     Log::info('Signature record updated:', $signatureRecord->toArray());

//     return redirect()->route('signature.confirm', $signatureRecord);
// }

    public function upload(Request $request)
{
    Log::info("debut requete");

    $request->validate([
        'recto' => 'image|mimes:jpeg,png,jpg',
        'verso' => 'image|mimes:jpeg,png,jpg',
    ]);

    Log::info("after validate");

    // Stockage temporaire avec noms uniques
    $rectoPath = ($request->hasFile('recto')) ? $request->file('recto')->storeAs('temp', uniqid() . '_recto.jpg', 'public') : '';
    $versoPath = ($request->hasFile('verso')) ? $request->file('verso')->storeAs('temp', uniqid() . '_verso.jpg', 'public') : '';
    // $rectoPath = $request->file('recto')->storeAs('temp', uniqid() . '_recto.jpg', 'public');
    // $versoPath = $request->file('verso')->storeAs('temp', uniqid() . '_verso.jpg', 'public');

    Log::info("after path recto");

    return view('signature.sign', [
        'rectoPath' => $rectoPath,  // Ex: temp/recto.jpg
        'versoPath' => $versoPath,
        'email' => $request->email,
        'key_uuid' => $request->key_uuid,
        'operation_type' => $request->operation_type
    ]);
}

public function store(Request $request)
{
    $validated = $request->validate([
        'signature' => 'required|string',
    ]);
    $signaturePath = $this->createSignatureImage($validated['signature']);


    $signatureRecord = TblSignature::create([
        'email' => $request->email,
        'key_uuid' => $request->key_uuid,
        'operation_type' => $request->operation_type,
        'signature_path' => '',
        'recto_path' => '',
        'verso_path' => '',
        'status' => 'pending',
    ]);

    Log::info('Signature record created:', $signatureRecord->toArray());

    // // Noms uniques pour les fichiers finaux
    // $finalRectoPath =  'pieces/' . uniqid() . '_recto.jpg';
    // $finalVersoPath = 'pieces/' . uniqid() . '_verso.jpg';

    // // Déplacement depuis "temp" vers "pieces" dans le disque public
    // Storage::disk('public')->move($request->rectoPath, $finalRectoPath);
    // Storage::disk('public')->move($request->versoPath, $finalVersoPath);

    $finalRectoPath = null;
    $finalVersoPath = null;

    if (!empty($request->rectoPath) && Storage::disk('public')->exists($request->rectoPath)) {
        $finalRectoPath = 'pieces/' . uniqid() . '_recto.jpg';
        Storage::disk('public')->move($request->rectoPath, $finalRectoPath);
    }

    if (!empty($request->versoPath) && Storage::disk('public')->exists($request->versoPath)) {
        $finalVersoPath = 'pieces/' . uniqid() . '_verso.jpg';
        Storage::disk('public')->move($request->versoPath, $finalVersoPath);
    }

    $signatureRecord->update([
        'signature_path' => $signaturePath,
        'recto_path' => $finalRectoPath ?? '',
        'verso_path' => $finalVersoPath ?? '',
    ]);


    // Mise à jour de l'enregistrement
    // $signatureRecord->update([
    //     'signature_path' => $signaturePath,
    //     'recto_path' => $finalRectoPath,
    //     'verso_path' => $finalVersoPath,
    // ]);

    Log::info('Signature record updated:', $signatureRecord->toArray());

    return redirect()->route('signature.confirm', $signatureRecord->id);
}


    
    public function confirm(TblSignature $signature)
    {
        return view('signature.confirm', compact('signature'));
    }

    public function finalize(TblSignature $signature, Request $request)
    {
        $signature->update(['status' => 'completed']);
        
        
        return view('signature.success');
    }

   

    private function createSignatureImage($signatureDataUrl)
    {
        $manager = new ImageManager(new GdDriver());
        $image = $manager->read($signatureDataUrl);
        $filename = 'signatures/' . uniqid() . '.png';

        Storage::put($filename, (string) $image->toPng());

        return $filename;
    }


    public function moveFiles($signatureRecord, $rectoPath, $versoPath, $signature)
    {
        // Définir les nouveaux chemins dans le dossier public
        $finalRectoPath = 'signatures/' . uniqid() . '_recto.png';
        $finalVersoPath = 'signatures/' . uniqid() . '_verso.png';
        $finalSignaturePath = 'signatures/' . uniqid() . '_signature.png';

        // Déplacer les fichiers vers leur emplacement permanent dans public
        Storage::disk('public')->move($rectoPath, $finalRectoPath);
        Storage::disk('public')->move($versoPath, $finalVersoPath);

        // Mettre à jour les chemins dans la base de données
        $signatureRecord->update([
            'signature_path' => $signature,
            'recto_path' => $finalRectoPath,
            'verso_path' => $finalVersoPath,
        ]);

        // Sauvegarder l'image de la signature
        // $signature->save(public_path('storage/' . $finalSignaturePath));
    }
    
    public function getSignature($reference, $operation_type)
    {
        $signature = TblSignature::where(['reference_key'=> $reference, 'operation_type' => $operation_type])->first();

        // if (!$signature || !$signature->signature_path) {
        //     return response()->json(['message' => 'Signature non trouvée'], 404);
        // }

        // // Chemin absolu vers le fichier
        // $path = storage_path('app/' . $signature->signature_path);

        // if (!file_exists($path)) {
        //     return response()->json(['message' => 'Fichier de signature introuvable'], 404);
        // }
        
        if (!$signature || !$signature->signature_path) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Signature non trouvée'],
                 404);
        }

        // Chemin absolu vers le fichier
        $path = storage_path('app/' . $signature->signature_path);

        if (!file_exists($path)) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Fichier de signature introuvable'
            ], 404);
        }

        return response()->file($path);
    }
    
    public function getPiece($reference, $operation_type)
    {
        $piece = TblSignature::where(['reference_key'=> $reference, 'operation_type' => $operation_type])->first();

        if (!$piece || !$piece->recto_path || !$piece->verso_path) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'piece non trouvée'],
                 404);
        }

        // Chemin absolu vers le fichier
        $recto_path = storage_path('app/public/' . $piece->recto_path);
        $verso_path = storage_path('app/public/' . $piece->verso_path);

        $recto_file = url('storage/' . $piece->recto_path);
        $verso_file = url('storage/' . $piece->verso_path);
        $path = [$recto_path, $verso_path];
        
        if (!file_exists($recto_path) || !file_exists($verso_path)) {
            return response()->json([
                'status' => 404,
                'error' => true,
                'message' => 'Piece introuvable'
            ], 404);
        }

        return response([
                'status' => 200,
                'error' => false,
                'recto_path' => $recto_file,
                'verso_path' => $verso_file,
                'path' => $path,
                'message' => 'Piece trouvée'
            ], 200);
    }

}