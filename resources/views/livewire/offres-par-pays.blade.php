<div class="max-w-6xl mx-auto p-6 bg-white rounded shadow">

    <h2 class="text-2xl font-bold mb-6 text-gray-800">Filtrer les offres</h2>

    {{-- Filtres --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        {{-- Pays --}}
        <div>
            <label class="block mb-2 font-semibold text-gray-700">Pays (multi-sélection)</label>
            <select wire:model="paysSelectionnes" multiple
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @foreach ($paysList as $pays)
                    <option value="{{ $pays->iso_code }}">{{ $pays->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Sections --}}
        <div>
            <label class="block mb-2 font-semibold text-gray-700">Sections (multi-sélection)</label>
            <select wire:model="sectionsSelectionnees" multiple
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                @foreach ($sections as $section)
                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Pôles --}}
        @if (!empty($poles))
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Pôles (multi-sélection)</label>
                <select wire:model="polesSelectionnes" multiple
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @foreach ($poles as $pole)
                        <option value="{{ $pole->id }}">{{ $pole->name }}</option>
                    @endforeach
                </select>
            </div>
        @endif
    </div>
    {{-- Bouton reinitialisé les filtres --}}
    <div class="flex justify-end mb-4">
        <button wire:click="resetFiltres" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
            Réinitialiser les filtres
        </button>
    </div>

    <hr class="mb-6">
    {{-- Ajouter des loaders (animations Livewire) --}}
    <div wire:loading.flex class="justify-center items-center my-6">
        <svg class="animate-spin h-5 w-5 text-indigo-600 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
            </circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
        </svg>
        <span class="text-indigo-600 font-medium">Chargement des offres...</span>
    </div>
    {{-- Offres --}}
    @if (!empty($paysSelectionnes) && $offres->count())
        <h3 class="text-xl font-semibold mb-4 text-gray-700">Offres trouvées ({{ $offres->total() }}) :</h3>

        <div class="space-y-6">
            @foreach ($offres as $offre)
                <div
                    class="p-5 border border-gray-200 rounded shadow-sm hover:shadow-md transition-shadow duration-300">
                    <h4 class="text-lg font-bold text-indigo-600">{{ $offre->name }}</h4>
                    <p class="text-gray-600"><span class="font-semibold">Pôle :</span> {{ $offre->pole->name }}
                        ({{ $offre->pole->section->name }})
                    </p>
                    <p class="text-gray-600"><span class="font-semibold">Objectif :</span> {{ $offre->objectif }}</p>
                    <p class="text-gray-600 mb-3"><span class="font-semibold">Cible :</span> {{ $offre->cible }}</p>

                    @if ($offre->tarifications->count())
                        <h5 class="font-semibold text-gray-700 mb-2">Tarifications :</h5>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($offre->tarifications as $tarif)
                                @php
                                    $pays = $paysActuels->firstWhere('id', $tarif->id_pays);
                                @endphp
                                <li class="text-gray-700">
                                    {{ $tarif->libelle }} :
                                    <span class="font-semibold">
                                        {{ number_format($tarif->montant, 2, ',', ' ') }}
                                        {{ $pays?->symbole_devise ?? '' }}
                                    </span>
                                    <span class="italic text-sm text-gray-500">({{ $tarif->type }})</span> -
                                    <span class="text-gray-500 italic">{{ $pays?->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="italic text-gray-500">Pas de tarification pour les pays sélectionnés.</p>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $offres->links() }}
        </div>
    @elseif(!empty($paysSelectionnes))
        <p class="text-gray-600 italic">Aucune offre trouvée avec ces critères.</p>
    @endif

</div>
