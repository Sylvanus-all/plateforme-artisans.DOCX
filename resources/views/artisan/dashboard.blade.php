@extends('layouts.app')

@section('title', 'Dashboard Artisan')

@section('sidebar-menu')
    <div class="nav-section">
        <div class="nav-section-title">Mon Espace</div>
        
        <a href="{{ route('artisan.produits.index') }}" class="nav-link {{ request()->routeIs('artisan.produits.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Mes Produits</span>
        </a>
        <a href="{{ route('artisan.commandes.index') }}" class="nav-link {{ request()->routeIs('artisan.commandes.*') ? 'active' : '' }}">
            <i class="bi bi-bag"></i>
            <span>Mes Commandes</span>
        </a>
        <a href="{{ route('artisan.profil.edit') }}" class="nav-link {{ request()->routeIs('artisan.profil.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle"></i>
            <span>Mon Profil</span>
        </a>
    </div>
@endsection

@section('content')
    <div class="topbar">
        <div>
            <h1 class="page-title">Tableau de bord</h1>
            <p class="page-subtitle">Bienvenue, <strong>{{ auth()->user()->name }}</strong> 👋</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('artisan.produits.create') }}" class="btn-artisan">
                <i class="bi bi-plus-circle"></i> Ajouter un produit
            </a>
        </div>
    </div>

    {{-- STATISTIQUES --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(44, 62, 80, 0.1); color: var(--indigo);">
                    <i class="bi bi-box-seam"></i>
                </div>
                <p class="stat-value">{{ $totalProduits ?? 0 }}</p>
                <p class="stat-label">Produits</p>
                @if(isset($produitsEnAttente) && $produitsEnAttente > 0)
                    <small class="text-warning"><i class="bi bi-hourglass-split"></i> {{ $produitsEnAttente }} en attente</small>
                @endif
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(201, 169, 97, 0.2); color: var(--gold);">
                    <i class="bi bi-bag"></i>
                </div>
                <p class="stat-value">{{ $totalCommandes ?? 0 }}</p>
                <p class="stat-label">Commandes</p>
                @if(isset($commandesEnAttente) && $commandesEnAttente > 0)
                    <small class="text-danger"><i class="bi bi-exclamation-circle"></i> {{ $commandesEnAttente }} à traiter</small>
                @endif
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10B981;">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <p class="stat-value">{{ number_format($chiffreAffaires ?? 0, 0, ',', ' ') }}</p>
                <p class="stat-label">Chiffre d'affaires (F)</p>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #3B82F6;">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
                <p class="stat-value">{{ $messagesNonLus ?? 0 }}</p>
                <p class="stat-label">Messages non lus</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- COMMANDES RÉCENTES --}}
        <div class="col-lg-7">
            <div class="card-artisan">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="serif fw-bold mb-0" style="color: var(--indigo);">
                        <i class="bi bi-clock-history me-2"></i>Commandes récentes
                    </h4>
                    <a href="{{ route('artisan.commandes.index') }}" class="btn-outline-artisan btn-sm">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if(isset($commandesRecentes) && $commandesRecentes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-artisan mb-0">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Client</th>
                                    <th>Total</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($commandesRecentes as $commande)
                                    <tr>
                                        <td>
                                            <strong>{{ $commande->produit->nom ?? 'Supprimé' }}</strong>
                                            <br><small class="text-muted">Qté: {{ $commande->quantite }}</small>
                                        </td>
                                        <td>
                                            <small><i class="bi bi-person me-1"></i>{{ $commande->client->name ?? 'Client' }}</small>
                                        </td>
                                        <td>
                                            <strong style="color: var(--terracotta);">{{ number_format($commande->montant_total, 0, ',', ' ') }} F</strong>
                                        </td>
                                        <td>
                                            @switch($commande->statut)
                                                @case('en_attente')
                                                    <span class="badge-status badge-warning">En attente</span>
                                                    @break
                                                @case('acceptee')
                                                    <span class="badge-status badge-info">Acceptée</span>
                                                    @break
                                                @case('terminee')
                                                    <span class="badge-status badge-success">Terminée</span>
                                                    @break
                                                @case('refusee')
                                                    <span class="badge-status badge-danger">Refusée</span>
                                                    @break
                                                @default
                                                    <span class="badge-status badge-secondary">{{ $commande->statut }}</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            @if($commande->statut === 'en_attente')
                                                <div class="d-flex gap-1">
                                                    <form method="POST" action="{{ route('artisan.commandes.updateStatut', $commande) }}" class="d-inline">
                                                        @csrf
                                                        <button name="statut" value="acceptee" class="btn btn-sm btn-success rounded-pill px-2" title="Accepter">
                                                            <i class="bi bi-check-lg"></i>
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('artisan.commandes.updateStatut', $commande) }}" class="d-inline">
                                                        @csrf
                                                        <button name="statut" value="refusee" class="btn btn-sm btn-danger rounded-pill px-2" title="Refuser">
                                                            <i class="bi bi-x-lg"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ddd;"></i>
                        <p class="text-muted mt-2 mb-0">Aucune commande reçue</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- PRODUITS RÉCENTS --}}
        <div class="col-lg-5">
            <div class="card-artisan">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="serif fw-bold mb-0" style="color: var(--indigo);">
                        <i class="bi bi-box-seam me-2"></i>Mes Produits
                    </h4>
                    <a href="{{ route('artisan.produits.index') }}" class="btn-outline-artisan btn-sm">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if(isset($produitsRecents) && $produitsRecents->count() > 0)
                    @foreach($produitsRecents as $produit)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                @if($produit->image_principale)
                                    <img src="{{ $produit->image_principale }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 12px;">
                                @else
                                    <div style="width: 50px; height: 50px; background: var(--ivory-dark); border-radius: 12px;" class="d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-muted"></i>
                                    </div>
                                @endif
                                <div>
                                    <h6 class="mb-0 fw-bold" style="font-size: 0.9rem;">{{ Str::limit($produit->nom, 25) }}</h6>
                                    <small class="text-muted">{{ number_format($produit->prix, 0, ',', ' ') }} F</small>
                                </div>
                            </div>
                            <div>
                                @if($produit->is_validated)
                                    <span class="badge-status badge-success">Validé</span>
                                @else
                                    <span class="badge-status badge-warning">En attente</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-box" style="font-size: 2.5rem; color: #ddd;"></i>
                        <p class="text-muted mt-2 mb-3 small">Aucun produit</p>
                        <a href="{{ route('artisan.produits.create') }}" class="btn-artisan btn-sm">
                            <i class="bi bi-plus-circle"></i> Ajouter
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection