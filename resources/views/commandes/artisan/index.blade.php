@extends('layouts.app')

@section('title', 'Commandes Reçues')

@section('content')
<section class="py-5" style="padding-top: 100px !important; background: #fafafa;">
    <div class="container">
        <h2 class="fw-bold mb-4" style="color: var(--primary-color);">
            <i class="bi bi-inbox me-2"></i>Commandes Reçues
        </h2>

        @if($commandes->count() > 0)
            <div class="table-responsive bg-white rounded-4 shadow-sm p-4">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Produit</th>
                            <th>Qté</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commandes as $commande)
                            <tr>
                                <td>
                                    <strong>{{ $commande->client->name }}</strong><br>
                                    <small class="text-muted">{{ $commande->client->email }}</small>
                                </td>
                                <td>{{ $commande->produit->nom }}</td>
                                <td>{{ $commande->quantite }}</td>
                               <td class="fw-bold">{{ number_format($commande->montant_total, 0, ',', ' ') }} FCFA</td>
                                    <span class="badge {{ $commande->statut_badge_class }}">
                                        {{ $commande->statut_label }}
                                    </span>
                                </td>
                                <td>
                                    @if($commande->statut === 'en_attente')
                                        <form method="POST" action="{{ route('artisan.commandes.updateStatut', $commande) }}" class="d-inline">
                                            @csrf
                                            <button name="statut" value="acceptee" class="btn btn-sm btn-success" title="Accepter">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button name="statut" value="refusee" class="btn btn-sm btn-danger" title="Refuser">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                <td>
    @if($commande->message_client)
        <small class="text-muted d-block mb-2">
            <i class="bi bi-chat-left-text"></i> "{{ $commande->message_client }}"
        </small>
    @endif
    
    @if($commande->statut === 'en_attente')
        <form method="POST" action="{{ route('artisan.commandes.updateStatut', $commande) }}" class="d-inline">
            @csrf
            <button name="statut" value="acceptee" class="btn btn-sm btn-success" title="Accepter">
                <i class="bi bi-check-lg"></i>
            </button>
            <button name="statut" value="refusee" class="btn btn-sm btn-danger" title="Refuser">
                <i class="bi bi-x-lg"></i>
            </button>
        </form>
    @endif
</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #ddd;"></i>
                <h4 class="mt-3 text-muted">Aucune commande reçue</h4>
            </div>
        @endif
    </div>
</section>
@endsection