@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')
<section class="produit-form-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-card p-4">
                    <h2 class="fw-bold mb-4" style="color: var(--primary-color);">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter un produit
                    </h2>

                    {{-- ✅ FORMULAIRE CORRECT --}}
                    <form method="POST" action="{{ route('artisan.produits.store') }}" enctype="multipart/form-data">
                        @csrf

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                          {{-- Catégorie --}}
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Catégorie *</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Sélectionner</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nom --}}
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom du produit *</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required>
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                        </div>

                        {{-- Prix --}}
                        <div class="mb-3">
                            <label for="prix" class="form-label">Prix (FCFA) *</label>
                            <input type="number" class="form-control" id="prix" name="prix" value="{{ old('prix') }}" min="0" required>
                        </div>

                        {{-- Type --}}
                        <div class="mb-3">
                            <label for="type" class="form-label">Type *</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="produit">📦 Produit</option>
                                <option value="service">🔧 Service</option>
                            </select>
                        </div>

                        {{-- Stock --}}
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock *</label>
                            <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock', 1) }}" min="0" required>
                        </div>

                      

                        {{-- Images --}}
                        <div class="mb-3">
                            <label for="images" class="form-label">Images * (max 5)</label>
                            <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*" required>
                            <small class="text-muted">Maintenez Ctrl pour sélectionner plusieurs images</small>
                        </div>

                        {{-- Boutons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-madin flex-grow-1">
                                <i class="bi bi-check-circle me-2"></i>Enregistrer
                            </button>
                            <a href="{{ route('artisan.produits.index') }}" class="btn btn-outline-madin">
                                Annuler
                            </a>
                        </div>
                    </form>
                    {{-- ✅ FIN DU FORMULAIRE --}}
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .produit-form-section {
        background: #fafafa;
        padding-top: 100px !important;
    }
    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 5px 25px rgba(139, 69, 19, 0.08);
    }
</style>
@endpush