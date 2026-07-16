<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SiteSetting;

class InitSiteSettings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:init-site-settings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer les paramètres par défaut du site si aucun n’existe';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (SiteSetting::exists()) {
            $this->info('Les paramètres du site existent déjà.');
            return;
        }

        SiteSetting::create([
            'site_name' => 'Filadeo corporate',
            'slogan' => 'Pour un monde nouveau',
            'email' => 'jfiladeo@gmail.com',
            'phone1' => '+33 7 80 74 07 81',
            'phone2' => '+33 6 95 78 38 54',
            'address' => 'France',
            'facebook' => 'https://www.facebook.com/filadeocorporate',
            'twitter' => 'https://twitter.com/filadeocorporate',
            'linkedin' => 'https://fr.linkedin.com/company/filadeo-corporate',
            'instagram' => 'https://instagram.com/filadeocorporate',
            'youtube' => 'https://youtube.com/filadeocorporate',
            'logo' => null, // Ou une valeur par défaut si tu as un logo de base
        ]);

        $this->info('Les paramètres du site ont été créés avec succès.');
    }
}
