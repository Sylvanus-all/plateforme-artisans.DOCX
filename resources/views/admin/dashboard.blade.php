@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('sidebar-menu')
    <div class="nav-section">
        <div class="nav-section-title">Administration</div>
        
        <a href="{{ route('admin.produits.index') }}" class="nav-link {{ request()->routeIs('admin.produits.*') ? 'active' : '' }}">
            <i class="bi bi-check2-square"></i>
            <span>Validation Produits</span>
            @if(isset($produitsEnAttente) && $produitsEnAttente > 0)
                <span class="badge-count">{{ $produitsEnAttente }}</span>
            @endif
        </a>
    </div>
@endsection

@section('content')
    <div class="topbar">
        <div>
            <h1 class="page-title">Administration</h1>
            <p class="page-subtitle">Bienvenue, <strong>{{ auth()->user()->name }}</strong> 👑</p>
        </div>
        <a href="{{ route('admin.produits.index') }}" class="btn-artisan position-relative">
            <i class="bi bi-check2-square"></i> Validation des produits
            @if(isset($produitsEnAttente) && $produitsEnAttente > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ $produitsEnAttente }}
                </span>
            @endif
        </a>
    </div>

    {{-- STATISTIQUES --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4 col-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(44, 62, 80, 0.1); color: var(--indigo);">
                    <i class="bi bi-people-fill"></i>
                </div>
                <p class="stat-value">{{ $totalUsers ?? 0 }}</p>
                <p class="stat-label">Utilisateurs</p>
                <small class="text-muted">{{ $totalArtisans ?? 0 }} artisans</small>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(201, 169, 97, 0.2); color: var(--gold);">
                    <i class="bi bi-box-seam-fill"></i>
                </div>
                <p class="stat-value">{{ $totalProduits ?? 0 }}</p>
                <p class="stat-label">Produits</p>
                @if(isset($produitsEnAttente) && $produitsEnAttente > 0)
                    <small class="text-danger">⚠️ {{ $produitsEnAttente }} en attente</small>
                @endif
            </div>
        </div>
        <div class="col-md-4 col-12">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.15); color: #10B981;">
                    <i class="bi bi-bag-check-fill"></i>
                </div>
                <p class="stat-value">{{ $totalCommandes ?? 0 }}</p>
                <p class="stat-label">Commandes</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #3B82F6;">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <p class="stat-value">{{ number_format($chiffreAffairesTotal ?? 0, 0, ',', ' ') }}</p>
                <p class="stat-label">Chiffre d'affaires total (FCFA)</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card" style="border: 2px solid #EF4444;">
                <div class="stat-icon" style="background: rgba(239, 68, 68, 0.15); color: #EF4444;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <p class="stat-value">{{ $produitsEnAttente ?? 0 }}</p>
                <p class="stat-label">Produits à valider</p>
                <a href="{{ route('admin.produits.index') }}" class="btn-artisan btn-sm mt-2" style="font-size: 0.8rem;">
                    Voir la liste <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- PRODUITS EN ATTENTE --}}
        <div class="col-lg-8">
            <div class="card-artisan">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="serif fw-bold mb-0" style="color: var(--indigo);">
                        <i class="bi bi-hourglass-split text-warning me-2"></i>Produits en attente
                    </h4>
                    <a href="{{ route('admin.produits.index') }}" class="btn-outline-artisan btn-sm">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if(isset($produitsEnAttenteListe) && $produitsEnAttenteListe->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-artisan mb-0">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Artisan</th>
                                    <th>Prix</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produitsEnAttenteListe as $produit)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($produit->image_principale)
                                                    <img src="{{ $produit->image_principale }}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 10px;">
                                                @endif
                                                <strong>{{ Str::limit($produit->nom, 25) }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <small><i class="bi bi-person me-1"></i>{{ $produit->artisan->user->name ?? 'Inconnu' }}</small>
                                        </td>
                                        <td>
                                            <strong style="color: var(--terracotta);">{{ number_format($produit->prix, 0, ',', ' ') }} F</strong>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <form method="POST" action="{{ route('admin.produits.valider', $produit) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                                                        <i class="bi bi-check-lg me-1"></i>Valider
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.produits.rejeter', $produit) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                                                        <i class="bi bi-x-lg me-1"></i>Rejeter
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle" style="font-size: 3rem; color: #10B981;"></i>
                        <p class="text-muted mt-2 mb-0">Tous les produits sont validés ! 🎉</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- UTILISATEURS RÉCENTS --}}
        <div class="col-lg-4">
            <div class="card-artisan">
                <h4 class="serif fw-bold mb-4" style="color: var(--indigo);">
                    <i class="bi bi-person-plus me-2"></i>Utilisateurs récents
                </h4>

                @if(isset($usersRecents) && $usersRecents->count() > 0)
                    @foreach($usersRecents as $user)
                        <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: var(--terracotta); color: white; font-weight: 700; flex-shrink: 0;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="flex-grow-1">
                                <strong class="d-block" style="font-size: 0.9rem;">{{ $user->name }}</strong>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                            <span class="badge-status @if($user->role === 'admin') badge-danger @elseif($user->role === 'artisan') badge-warning @else badge-info @endif">
                                {{ $user->role }}
                            </span>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">Aucun utilisateur</p>
                @endif
            </div>
        </div>
    </div>
@endsection