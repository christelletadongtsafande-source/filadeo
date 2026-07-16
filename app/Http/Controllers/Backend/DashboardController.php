<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Offre;
use App\Models\Pays;
use App\Models\Pole;
use App\Models\Section;
use App\Models\Tarification;
use App\Models\Testimonial;
use App\Models\Partner;
use App\Models\Team;
use App\Models\Equipe;
use App\Models\SiteSetting;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Post;
use App\Models\Demande;

class DashboardController extends Controller
{
    public function index()
    {
        $usersCount = User::count();
        $offresCount = Offre::count();
        $paysCount = Pays::count();
        $polesCount = Pole::count();
        $sectionsCount = Section::count();
        $tarificationsCount = Tarification::count();
        $temoignagesCount = Testimonial::count();
        $partnersCount = Partner::count();
        $teamsCount = Team::count();
        $equipesCount = Equipe::count();
        $siteSettingCount = SiteSetting::count();
        $categoriesCount = Category::count();
        $tagsCount = Tag::count();
        $postsCount = Post::count();

        $demandesCount = Demande::count();
        $demandesEnAttenteCount = Demande::where('status', 'EN_ATTENTE')->count();
        $demandesTraiteesCount = Demande::where('status', 'TRAITEE')->count();
        $demandesRejeteesCount = Demande::where('status', 'REJETEE')->count();

        $dernieresDemandes = Demande::with(['offre', 'tarification'])
            ->latest()
            ->take(5)
            ->get();

        $offresParPole = Pole::withCount('offres')->get();

        return view('backend.dashboard', compact(
            'usersCount',
            'offresCount',
            'paysCount',
            'polesCount',
            'sectionsCount',
            'tarificationsCount',
            'temoignagesCount',
            'partnersCount',
            'teamsCount',
            'equipesCount',
            'siteSettingCount',
            'categoriesCount',
            'tagsCount',
            'postsCount',
            'demandesCount',
            'demandesEnAttenteCount',
            'demandesTraiteesCount',
            'demandesRejeteesCount',
            'dernieresDemandes',
            'offresParPole'
        ));
    }
}