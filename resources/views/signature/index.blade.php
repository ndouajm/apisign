@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            @if($operation_type == 'E-PRESTATION')
                <h4 class="mb-0">Étape 1 : Votre adresse email</h4>
            @else 
                <h4 class="mb-0">Étape 1 : Envoi des pièces d'identité</h4>
            @endif
        </div>
        <div class="card-body">
            <form action="{{ route('signature.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-5">
                    <label for="email" class="form-label">Adresse email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                    <input type="hidden" name="operation_type" value="{{ $operation_type ?? '' }}">
                    <input type="hidden" name="key_uuid" value="{{ $key_uuid ?? '' }}">
                </div>

                <div class="row {{ $operation_type == 'E-PRESTATION' || $operation_type == 'E-SINISTRE' ? 'd-none' : '' }}">
                    <div class="col-md-6 mb-3">
                        <label for="recto" class="form-label">Recto de la pièce</label>
                        <input type="file" class="form-control" id="recto" name="recto" accept="image/*" capture="environment" {{ $operation_type == 'E-PRESTATION' || $operation_type == 'E-SINISTRE' ? ''  : 'required ' }}>
                        @error('recto')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="verso" class="form-label">Verso de la pièce</label>
                        <input type="file" class="form-control" id="verso" name="verso" accept="image/*" capture="environment" {{ $operation_type != 'E-PRESTATION' || $operation_type != 'E-SINISTRE' ? ''  : 'required ' }}>
                        @error('verso')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="d-flex justify-content-end"> 
                    <button type="submit" class="btn btn-outline-warning btn-sm">Continuer vers la signature</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection