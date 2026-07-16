@extends('layouts.backend')

@section('content')
<style>
    .dash-card {
        border: none;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,.07);
        transition: .3s;
        height: 100%;
    }

    .dash-card:hover {
        transform: translateY(-5px);
    }

    .dash-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #EEF6E5;
        color: #76A336;
        font-size: 24px;
    }

    .dash-number {
        font-size: 32px;
        font-weight: 800;
        color: #2F3E46;
    }

    .dash-title {
        color: #6C757D;
        margin-bottom: 0;
    }

    .dash-section-title {
        font-weight: 700;
        color: #2F3E46;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
    }

    .status-en-attente {
        background: #fff3cd;
        color: #856404;
    }

    .status-traitee {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-rejetee {
        background: #f8d7da;
        color: #842029;
    }
</style>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-1">Tableau de bord</h1>
            <p class="text-muted mb-0">
                Vue d’ensemble de l’activité Filadeo Corporate.
            </p>
        </div>

        <a href="{{ route('admin.offres.index') }}" class="btn btn-success">
            Gérer les offres
        </a>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-6">
            <div class="card dash-card p-4">
                <h4 class="dash-section-title mb-4">Répartition des demandes</h4>
                <canvas id="chartDemandes" style="max-height: 300px;"></canvas>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card dash-card p-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="dash-title">Offres</p>
                        <div class="dash-number">{{ $offresCount }}</div>
                    </div>
                    <div class="dash-icon">
                        <i class="bi bi-briefcase"></i>
                    </div>
                </div>
                <a href="{{ route('admin.offres.index') }}" class="mt-3 text-success">
                    Voir les offres →
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dash-card p-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="dash-title">Demandes</p>
                        <div class="dash-number">{{ $demandesCount ?? 0 }}</div>
                    </div>
                    <div class="dash-icon">
                        <i class="bi bi-envelope-paper"></i>
                    </div>
                </div>
                <a href="{{ route('admin.demandes.index') }}" class="mt-3 text-success">
                    Voir les demandes →
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dash-card p-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="dash-title">Pôles</p>
                        <div class="dash-number">{{ $polesCount }}</div>
                    </div>
                    <div class="dash-icon">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                </div>
                <a href="{{ route('admin.poles.index') }}" class="mt-3 text-success">
                    Voir les pôles →
                </a>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card dash-card p-4">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="dash-title">Pays</p>
                        <div class="dash-number">{{ $paysCount }}</div>
                    </div>
                    <div class="dash-icon">
                        <i class="bi bi-globe-europe-africa"></i>
                    </div>
                </div>
                <a href="{{ route('admin.pays.index') }}" class="mt-3 text-success">
                    Voir les pays →
                </a>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card dash-card p-4">
                <h4 class="dash-section-title mb-4">Dernières demandes</h4>

                @if(isset($dernieresDemandes) && $dernieresDemandes->count())
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Offre</th>
                                    <th>Email</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dernieresDemandes as $demande)
                                    <tr>
                                        <td>{{ $demande->name }}</td>
                                        <td>{{ $demande->offre->name ?? 'Non précisé' }}</td>
                                        <td>{{ $demande->email }}</td>
                                        <td>
                                            @if($demande->status == 'EN_ATTENTE')
                                                <span class="status-badge status-en-attente">En attente</span>
                                            @elseif($demande->status == 'TRAITEE')
                                                <span class="status-badge status-traitee">Traitée</span>
                                            @else
                                                <span class="status-badge status-rejetee">Rejetée</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <a href="{{ route('admin.demandes.index') }}" class="btn btn-outline-success mt-3">
                        Voir toutes les demandes
                    </a>
                @else
                    <div class="alert alert-info mb-0">
                        Aucune demande enregistrée pour le moment.
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card dash-card p-4">
                <h4 class="dash-section-title mb-4">Statut des demandes</h4>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>En attente</span>
                        <strong>{{ $demandesEnAttenteCount ?? 0 }}</strong>
                    </div>
                    <div class="progress mt-2">
                        <div class="progress-bar bg-warning"
                            style="width: {{ ($demandesCount ?? 0) > 0 ? (($demandesEnAttenteCount ?? 0) / $demandesCount) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Traitées</span>
                        <strong>{{ $demandesTraiteesCount ?? 0 }}</strong>
                    </div>
                    <div class="progress mt-2">
                        <div class="progress-bar bg-success"
                            style="width: {{ ($demandesCount ?? 0) > 0 ? (($demandesTraiteesCount ?? 0) / $demandesCount) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between">
                        <span>Rejetées</span>
                        <strong>{{ $demandesRejeteesCount ?? 0 }}</strong>
                    </div>
                    <div class="progress mt-2">
                        <div class="progress-bar bg-danger"
                            style="width: {{ ($demandesCount ?? 0) > 0 ? (($demandesRejeteesCount ?? 0) / $demandesCount) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        @php
            $smallCards = [
                ['label' => 'Tarifications', 'count' => $tarificationsCount, 'route' => 'admin.tarifications.index', 'icon' => 'bi-cash-coin'],
                ['label' => 'Sections', 'count' => $sectionsCount, 'route' => 'admin.sections.index', 'icon' => 'bi-folder'],
                ['label' => 'Témoignages', 'count' => $temoignagesCount, 'route' => 'admin.testimonials.index', 'icon' => 'bi-chat-quote'],
                ['label' => 'Partenaires', 'count' => $partnersCount, 'route' => 'admin.partners.index', 'icon' => 'bi-handshake'],
                ['label' => 'Articles', 'count' => $postsCount, 'route' => 'admin.posts.index', 'icon' => 'bi-newspaper'],
                ['label' => 'Catégories', 'count' => $categoriesCount, 'route' => 'admin.categories.index', 'icon' => 'bi-tags'],
                ['label' => 'Tags', 'count' => $tagsCount, 'route' => 'admin.tags.index', 'icon' => 'bi-tag'],
                ['label' => 'Équipe', 'count' => $equipesCount, 'route' => 'admin.equipes.index', 'icon' => 'bi-people'],
            ];
        @endphp

        @foreach($smallCards as $card)
            <div class="col-xl-3 col-md-6">
                <div class="card dash-card p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="dash-title">{{ $card['label'] }}</p>
                            <div class="dash-number">{{ $card['count'] }}</div>
                        </div>
                        <div class="dash-icon">
                            <i class="bi {{ $card['icon'] }}"></i>
                        </div>
                    </div>

                    <a href="{{ route($card['route']) }}" class="mt-3 text-success">
                        Voir →
                    </a>
                </div>
            </div>
        @endforeach

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>

const ctx1 = document.getElementById('chartDemandes');

if(ctx1){

new Chart(ctx1,{

type:'doughnut',

data:{

labels:['En attente','Traitées','Rejetées'],

datasets:[{

data:[
{{ $demandesEnAttenteCount }},
{{ $demandesTraiteesCount }},
{{ $demandesRejeteesCount }}
],

backgroundColor:[
'#FFC107',
'#198754',
'#DC3545'
]

}]

},

options:{
responsive:true,
plugins:{
legend:{
position:'bottom'
}
}

}

});

}

</script>
@endsection