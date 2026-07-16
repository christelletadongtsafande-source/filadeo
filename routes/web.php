<?php
use App\Http\Controllers\Frontend\DemandeController as FrontDemandeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\OffreController;
use App\Http\Controllers\Backend\TarificationController;
use App\Http\Controllers\Backend\SectionController;
use App\Http\Controllers\Backend\PoleController;
use App\Http\Controllers\Backend\PaysController;
use App\Http\Controllers\Backend\DemandeController;
use App\Http\Controllers\Backend\EquipeController;

use App\Http\Controllers\Backend\PartnerController;
use App\Http\Controllers\Backend\TestimonialController;
use App\Http\Controllers\Backend\TeamController;
use App\Http\Controllers\Backend\SiteSettingController;

use App\Http\Controllers\Backend\PostController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\TagController;
use App\Http\Controllers\Backend\CommentController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\FrontOffreController;
use App\Http\Controllers\Frontend\EquipeMemberController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\FrontBlogController;
use App\Http\Controllers\Frontend\FrontCommentController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'en', 'es'])) {
        Session::put('locale', $locale);
        App::setLocale($locale);
    }

    return redirect()->back();
})->name('lang.switch');

// --- FRONTEND (public) ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/demandes/create/{offre}', [FrontDemandeController::class, 'create'])->name('demandes.create');

Route::post('/demandes', [FrontDemandeController::class, 'store'])->name('demandes.store');

Route::get('/admin', function () {return view('admin.dashboard');})->middleware(['auth']);

Route::resource('/offres', FrontOffreController::class);
//Route::get('/offres', [FrontOffreController::class, 'index'])->name('offres');
Route::get('/about', function () {return view('frontend.about');})->name('about');
Route::get('/teams', [EquipeMemberController::class, 'index'])->name('teams');
Route::get('/contact', function () {return view('frontend.contact');})->name('contact');
Route::post('/contact', [ContactController::class, 'sendEmail'])->name('contact.send');
Route::get('/politique-confidentialite', function () {return view('frontend.politique-confidentialite');})->name('politique-confidentialite');
Route::get('/cgv', function () {return view('frontend.cgv');})->name('cgv');

Route::resource('/blog', FrontBlogController::class);
Route::get('/blog/{slug}', [FrontBlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{slug}/comment', [FrontCommentController::class, 'store'])->middleware('auth')->name('comment.store');
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', function () {return view('admin.dashboard');});
});
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('users', \App\Http\Controllers\Admin\UsersController::class);
});



// --- BACKEND (dashboard protégé) ---
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    //Route::get('/dashboard', function () {return view('backend.dashboard');})->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tarifications', TarificationController::class);
    Route::resource('offres', OffreController::class);
    Route::resource('sections', SectionController::class);
    Route::resource('poles', PoleController::class);
    Route::resource('pays', PaysController::class);
    Route::resource('demandes', DemandeController::class)->only(['index','show','update','destroy']);
    //Route::post('demandes/{demande}/reply', [DemandeController::class, 'repondre'])->name('admin.demandes.repondre');

    Route::resource('partners', PartnerController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('equipes', EquipeController::class);
    Route::get('site-settings', [SiteSettingController::class, 'edit'])->name('site-settings.edit');
    Route::put('site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');
    
    Route::resource('tags', TagController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('posts', PostController::class);
    Route::post('/posts/{slug}/publish', [PostController::class, 'publish'])->name('post.publish');
    // Route::post('/comments/{post}', [CommentController::class, 'store'])->name('comments.store');
});

Route::view('/paiement', 'frontend.paiements.index')
    ->name('paiement');