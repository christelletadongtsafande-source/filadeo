<?php

namespace Database\Seeders;

use App\Models\Offre;
use App\Models\Pays;
use App\Models\Pole;
use App\Models\Section;
use App\Models\Tarification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FiladeoDataSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/filadeo_data.json');

        if (! file_exists($path)) {
            $this->command?->error('Le fichier filadeo_data.json est introuvable.');
            return;
        }

        $data = json_decode(file_get_contents($path), true);

        if (! is_array($data)) {
            $this->command?->error('Le fichier filadeo_data.json est invalide.');
            return;
        }

        DB::transaction(function () use ($data) {

            Tarification::query()->delete();
            Offre::query()->delete();
            Pole::query()->delete();
            Section::query()->delete();
            Pays::query()->delete();

            foreach ($data['pays'] ?? [] as $item) {
                Pays::create($this->clean($item));
            }

            foreach ($data['sections'] ?? [] as $item) {
                Section::create($this->clean($item));
            }

            foreach ($data['poles'] ?? [] as $item) {
                Pole::create($this->clean($item));
            }

            foreach ($data['offres'] ?? [] as $item) {
                Offre::create($this->clean($item));
            }

            foreach ($data['tarifications'] ?? [] as $item) {
                Tarification::create($this->clean($item));
            }
        });

        $this->command?->info('Les données Filadeo ont été importées.');
    }

    private function clean(array $item): array
    {
        unset($item['created_at'], $item['updated_at']);

        return $item;
    }
}