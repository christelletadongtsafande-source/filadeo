<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Pays;
use App\Models\Section;
use App\Models\Pole;
use App\Models\Offre;

class OffresParPays extends Component
{
    use WithPagination;

    public $paysList;
    public $sections;
    public $poles = [];

    public $paysSelectionnes = [];
    public $sectionsSelectionnees = [];
    public $polesSelectionnes = [];

    public function mount()
    {
        $this->paysList = Pays::orderBy('name')->get();
        $this->sections = Section::orderBy('name')->get();
    }

    public function updatingPaysSelectionnes() {
        $this->resetPage(); 
    }

    public function updatingSectionsSelectionnees() { 
        $this->resetPage(); 
        $this->poles = Pole::whereIn('id_section', $this->sectionsSelectionnees)->orderBy('name')->get();
    }
    public function updatingPolesSelectionnes() { 
        $this->resetPage(); 
    }

    // Reinitialisé les filtres
    public function resetFiltres()
    {
        $this->reset([
            'paysSelectionnes',
            'sectionsSelectionnees',
            'polesSelectionnes',
            'poles',
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $offres = collect();

        if (!empty($this->paysSelectionnes)) {
            $paysIds = Pays::whereIn('iso_code', $this->paysSelectionnes)->pluck('id');

            $query = Offre::with([
                'pole.section',
                'tarifications' => function ($q) use ($paysIds) {
                    $q->whereIn('id_pays', $paysIds)->orderBy('sequence');
                }
            ])->where('published', true);

            if (!empty($this->sectionsSelectionnees)) {
                $query->whereHas('pole', fn($q) => $q->whereIn('id_section', $this->sectionsSelectionnees));
            }

            if (!empty($this->polesSelectionnes)) {
                $query->whereIn('id_pole', $this->polesSelectionnes);
            }

            $offres = $query->paginate(6);
        }

        return view('livewire.offres-par-pays', [
            'offres' => $offres,
            'paysActuels' => Pays::whereIn('iso_code', $this->paysSelectionnes)->get(),
        ]);
    }
}
