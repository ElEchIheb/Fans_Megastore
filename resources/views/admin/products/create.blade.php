@extends('layouts.app')

@section('content')
<style>
    .form-control {
        border-radius: 10px;
        padding: 10px;
        background-color: #f0f0f0;
        color: #333;
    }

    .form-control:focus {
        border-color: #00ff00;
        box-shadow: 0 0 5px rgba(0, 255, 0, 0.7);
    }
</style>

<div class="container">
    <h2 class="my-4"><i class="bi bi-box-seam"></i> Ajouter un produit</h2>
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.products.form')
                <button class="btn btn-success mt-3"><i class="bi bi-save"></i> Enregistrer</button>
            </form>
        </div>
    </div>
</div>
@endsection
