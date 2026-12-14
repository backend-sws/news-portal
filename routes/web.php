<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\CustomAuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\Panel\AdController;
use App\Http\Controllers\Panel\ArticleController;
use App\Http\Controllers\Panel\CareerController;
use App\Http\Controllers\Panel\CategoryController;
use App\Http\Controllers\Panel\CommentController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\InquiryController;
use App\Http\Controllers\Panel\PollController;
use App\Http\Controllers\Panel\SettingsController;
use App\Http\Controllers\Panel\UserController;
use App\Http\Controllers\Panel\WebStoryController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\PagesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public News Portal Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category/{slug}', [HomeController::class, 'category'])->name('portal.category');
Route::get('/news/{slug}', [HomeController::class, 'show'])->name('portal.article');
Route::post('/news/{article}/read-ping', [HomeController::class, 'readPing'])->name('portal.article.read-ping');
Route::get('/search', [HomeController::class, 'search'])->name('portal.search');
Route::get('/author/{user}', [HomeController::class, 'author'])->name('portal.author');
Route::post('/poll/{option}/vote', [HomeController::class, 'votePoll'])->name('portal.poll.vote');
Route::post('/news/{article}/react', [HomeController::class, 'react'])->name('portal.article.react');
Route::post('/news/{article}/comment', [HomeController::class, 'storeComment'])->name('portal.article.comment');

// Public Legal, Sitemap, Contact, Advertise & Careers Pages
Route::get('/storage/{path}', MediaController::class)->where('path', '.*')->name('media.serve');
Route::get('/sitemap.xml', [PagesController::class, 'sitemap'])->name('portal.sitemap');
Route::get('/privacy-policy', [PagesController::class, 'privacy'])->name('portal.privacy');
Route::get('/terms-and-conditions', [PagesController::class, 'terms'])->name('portal.terms');
Route::get('/contact-us', [PagesController::class, 'contact'])->name('portal.contact');
Route::post('/contact-us', [PagesController::class, 'storeContact'])->name('portal.contact.store');
Route::get('/advertise-with-us', [PagesController::class, 'advertise'])->name('portal.advertise');
Route::post('/advertise-with-us', [PagesController::class, 'storeAdvertise'])->name('portal.advertise.store');
Route::get('/careers', [PagesController::class, 'careers'])->name('portal.careers');
Route::post('/careers/{job}/apply', [PagesController::class, 'applyJob'])->name('portal.careers.apply');

/*
|--------------------------------------------------------------------------
| Custom Authentication & Reporter Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest.custom')->group(function (): void {
    Route::get('/login', [CustomAuthController::class, 'showLoginForm'])->name('auth.login');
    Route::post('/login', [CustomAuthController::class, 'login'])->name('auth.login.attempt');
    Route::get('/register', [CustomAuthController::class, 'showRegisterForm'])->name('auth.register');
    Route::get('/apply-author', [CustomAuthController::class, 'showRegisterForm'])->name('auth.apply');
    Route::post('/register', [CustomAuthController::class, 'register'])->name('auth.register.store');
});

Route::post('/logout', [CustomAuthController::class, 'logout'])
    ->middleware('auth.custom')
    ->name('auth.logout');

/*
|--------------------------------------------------------------------------
| Multi-Author Newsroom Panel (Admin, Editor, Author)
|--------------------------------------------------------------------------
*/
Route::prefix('panel')
    ->name('panel.')
    ->middleware('auth.custom')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [CustomAuthController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [CustomAuthController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [CustomAuthController::class, 'changePassword'])->name('profile.password');
        Route::post('/impersonate/leave', [UserController::class, 'leaveImpersonation'])->name('impersonate.leave');

        Route::post('/editor/upload', [ArticleController::class, 'uploadEditorImage'])->name('editor.upload');
        Route::get('/articles/{article}/preview', [ArticleController::class, 'preview'])->name('articles.preview');
        Route::resource('articles', ArticleController::class)->except(['show']);

        // Editor & Admin Panel Routes
        Route::middleware('role:admin,editor')->group(function (): void {
            Route::get('/review-queue', [ArticleController::class, 'reviewQueue'])->name('articles.review-queue');
            Route::post('/articles/{article}/publish', [ArticleController::class, 'publish'])->name('articles.publish');
            Route::post('/articles/{article}/reject', [ArticleController::class, 'reject'])->name('articles.reject');
            Route::post('/articles/{article}/archive', [ArticleController::class, 'archive'])->name('articles.archive');

            Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
            Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
            Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
            Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggle'])->name('categories.toggle');
            Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

            Route::get('/web-stories', [WebStoryController::class, 'index'])->name('web-stories.index');
            Route::post('/web-stories', [WebStoryController::class, 'store'])->name('web-stories.store');
            Route::put('/web-stories/{webStory}', [WebStoryController::class, 'update'])->name('web-stories.update');
            Route::patch('/web-stories/{webStory}/toggle', [WebStoryController::class, 'toggle'])->name('web-stories.toggle');
            Route::delete('/web-stories/{webStory}', [WebStoryController::class, 'destroy'])->name('web-stories.destroy');

            Route::get('/polls', [PollController::class, 'index'])->name('polls.index');
            Route::post('/polls', [PollController::class, 'store'])->name('polls.store');
            Route::put('/polls/{poll}', [PollController::class, 'update'])->name('polls.update');
            Route::patch('/polls/{poll}/toggle', [PollController::class, 'toggle'])->name('polls.toggle');
            Route::delete('/polls/{poll}', [PollController::class, 'destroy'])->name('polls.destroy');

            Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
            Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
            Route::patch('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
            Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
        });

        // Admin-only Staff, Applications & Site Settings
        Route::middleware('role:admin')->group(function (): void {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
            Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle');
            Route::post('/users/{user}/impersonate', [UserController::class, 'impersonate'])->name('users.impersonate');

            Route::get('/author-applications', [UserController::class, 'applications'])->name('users.applications');
            Route::post('/author-applications/{user}/approve', [UserController::class, 'approveApplication'])->name('users.applications.approve');
            Route::post('/author-applications/{user}/reject', [UserController::class, 'rejectApplication'])->name('users.applications.reject');

            Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

            Route::get('/ads', [AdController::class, 'index'])->name('ads.index');
            Route::post('/ads', [AdController::class, 'store'])->name('ads.store');
            Route::patch('/ads/{ad}/toggle', [AdController::class, 'toggle'])->name('ads.toggle');
            Route::delete('/ads/{ad}', [AdController::class, 'destroy'])->name('ads.destroy');

            Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
            Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');
            Route::delete('/inquiries/{inquiry}', [InquiryController::class, 'destroy'])->name('inquiries.destroy');

            Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
            Route::post('/careers', [CareerController::class, 'storeJob'])->name('careers.store');
            Route::put('/careers/{job}', [CareerController::class, 'updateJob'])->name('careers.update');
            Route::patch('/careers/{job}/toggle', [CareerController::class, 'toggleJob'])->name('careers.toggle');
            Route::delete('/careers/{job}', [CareerController::class, 'destroyJob'])->name('careers.destroy');
            Route::patch('/careers/applications/{application}/status', [CareerController::class, 'updateApplicationStatus'])->name('careers.applications.status');
        });
    });
