@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Étape 2 : Signature</h4>
        </div>
        <div class="card-body">
            <div class="row text-center mb-4 {{ $operation_type == 'E-PRESTATION' || $operation_type == 'E-SINISTRE' ? 'd-none' : ''}}">
                <div class="col">
                    <h6>Recto</h6>
                    <img src="{{ asset('storage/' . $rectoPath) }}" class="img-thumbnail" style="max-width: 150px;">
                </div>
                <div class="col">
                    <h6>Verso</h6>
                    <img src="{{ asset('storage/' . $versoPath) }}" class="img-thumbnail" style="max-width: 150px;">
                </div>
            </div>

            <form action="{{ route('signature.store') }}" method="POST">
                @csrf
                <input type="hidden" name="email" value="{{ $email ?? '' }}">
                <input type="hidden" name="rectoPath" value="{{ $rectoPath ?? '' }}">
                <input type="hidden" name="versoPath" value="{{ $versoPath ?? '' }}">
                <input type="hidden" name="operation_type" value="{{ $operation_type ?? '' }}">
                <input type="hidden" name="key_uuid" value="{{ $key_uuid ?? '' }}">

                <div class="mb-3">
                    <label class="form-label">Votre signature</label>
                    <div class="border rounded bg-light" style="width: 100%; height: 200px; position: relative;">
                        <canvas id="signatureCanvas" style="width: 100%; height: 100%; touch-action: none;"></canvas>
                    </div>
                    
                    <input type="hidden" name="signature" id="signatureData">
                </div>

                <div class="d-flex justify-content-between">
                    <button type="button" id="clearSignature" class="btn btn-outline-secondary btn-sm">Effacer</button>
                    <button type="submit" class="btn btn-outline-success btn-sm">Valider la signature</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('signatureCanvas');
        const signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });

        document.getElementById('clearSignature').addEventListener('click', () => signaturePad.clear());

        document.querySelector('form').addEventListener('submit', function(e) {
            if (signaturePad.isEmpty()) {
                e.preventDefault();
                alert('Veuillez fournir votre signature');
            } else {
                document.getElementById('signatureData').value = signaturePad.toDataURL();
            }
        });

        function resizeCanvas() {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext('2d').scale(ratio, ratio);
            signaturePad.clear();
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();
    });
</script>
@endsection