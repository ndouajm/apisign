@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4>Étape 3 : Confirmation</h4>
        </div>
        <div class="card-body">
            <p><strong>Email :</strong> {{ $signature->email ?? '' }}</p>

            <div class="row text-center mb-4 {{ $signature->operation_type == 'E-PRESTATION' || $signature->operation_type == 'E-SINISTRE' ? 'd-none' : '' }}">
                <div class="col">
                    <h6>Recto</h6>
                    <img src="{{ asset('storage/' . $signature->recto_path) }}" class="img-thumbnail" style="max-width: 150px;">
                </div>
                <div class="col">
                    <h6>Verso</h6>
                    <img src="{{ asset('storage/' . $signature->verso_path) }}" class="img-thumbnail" style="max-width: 150px;">
                </div>
            </div>

            <div class="mt-3 row">
                <div class="col-md-12">
                    <h6>Votre signature</h6>
                    <img src="{{ route('signature.view', basename($signature->signature_path)) }}" class="img-fluid img-thumbnail" alt="Signature">
                </div>
            </div>

            <form action="{{ route('signature.finalize', $signature) }}" method="POST" class="mt-4">
                @csrf
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success btn-sm">Confirmer la signature</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection