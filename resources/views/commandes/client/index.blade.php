@extends('layouts.app')

@section('title', 'Mes Commandes')

@section('content')
@section('content')
<section class="py-5" style="padding-top: 100px !important; background: #fafafa;">
    <div class="container">
        {{-- ✅ Header avec boutons --}}
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h2 class="fw-bold mb-0" style="color: var(--primary-color);">
                <i class="bi bi-bag me-2"></i>Mes Commandes
            </h2>
            <div class="d-flex gap-2 flex-wrap">
                {{-- ✅ Bouton Retour au Dashboard --}}
                <a href="{{ route('client.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </a>
                {{-- Bouton Catalogue --}}
                <a href="{{ route('catalogue') }}" class="btn btn-outline-madin">
                    <i class="bi bi-grid me-2"></i>Voir le catalogue
                </a>
            </div>
        </div>

        @if($commandes->count() > 0)
            <div class="row g-4">
                @foreach($commandes as $commande)
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge {{ $commande->statut_badge_class }} fs-6">
                                        {{ $commande->statut_label }}
                                    </span>
                                    <small class="text-muted">{{ $commande->created_at->format('d/m/Y') }}</small>
                                </div>
                                
                                <h5 class="fw-bold">{{ $commande->produit->nom }}</h5>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-person"></i> {{ $commande->artisan->user->name }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                    <div>
                                      <small class="text-muted">Quantité: {{ $commande->quantite }}</small>
                                       <h5 class="fw-bold text-primary mb-0">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</h5>
                                    </div>
                                    <div class="d-flex gap-2">
    <a href="{{ route('produit.show', $commande->produit) }}" class="btn btn-sm btn-outline-madin">
        Voir
    </a>
    
    @if($commande->statut === 'terminee' && !$commande->est_evaluee)
        <a href="{{ route('evaluations.create', $commande) }}" class="btn btn-sm btn-warning">
            <i class="bi bi-star-fill me-1"></i>Évaluer
        </a>
    @elseif($commande->est_evaluee)
        <span class="btn btn-sm btn-success disabled">
            <i class="bi bi-check-circle me-1"></i>Évalué
        </span>
    @endif
</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $commandes->links() }}</div>
        @else
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-bag-x" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3 text-muted">Aucune commande pour le moment</h4>
                <a href="{{ route('catalogue') }}" class="btn btn-madin mt-3">Découvrir le catalogue</a>
            </div>
        @endif
    </div>
</section>
@endsection