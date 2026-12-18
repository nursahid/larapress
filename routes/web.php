<?php

use App\Http\Controllers\Admin\BlogAdminController;
use App\Http\Controllers\Admin\CategoryTagController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\ConfigController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FileManagerController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PluginController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Public Blog & Editorial Routes
Route::get('/', [BlogController::class, 'home'])->name('home');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/tag/{slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/attachment/{id}', [BlogController::class, 'downloadAttachment'])->name('blog.attachment');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{slug}/comments', [BlogController::class, 'storeComment'])->name('blog.comment.store');
Route::get('/author/{username}', [BlogController::class, 'author'])->name('blog.author');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('page.show');

// Auth & Author Profile
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
});

// Admin Editorial CMS Panel
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin.access'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Articles CRUD
        Route::middleware('admin.access:blogs.manage')->group(function () {
            Route::get('/blogs', [BlogAdminController::class, 'index'])->name('blogs.index');
            Route::get('/blogs/create', [BlogAdminController::class, 'create'])->name('blogs.create');
            Route::post('/blogs', [BlogAdminController::class, 'store'])->name('blogs.store');
            Route::get('/blogs/{blog}/edit', [BlogAdminController::class, 'edit'])->name('blogs.edit');
            Route::put('/blogs/{blog}', [BlogAdminController::class, 'update'])->name('blogs.update');
            Route::delete('/blogs/{blog}', [BlogAdminController::class, 'destroy'])->name('blogs.destroy');
        });

        // Categories & Tags
        Route::middleware('admin.access:categories.manage')->group(function () {
            Route::get('/taxonomy', [CategoryTagController::class, 'index'])->name('taxonomy.index');
            Route::post('/categories', [CategoryTagController::class, 'storeCategory'])->name('categories.store');
            Route::put('/categories/{category}', [CategoryTagController::class, 'updateCategory'])->name('categories.update');
            Route::delete('/categories/{category}', [CategoryTagController::class, 'destroyCategory'])->name('categories.destroy');
            Route::post('/tags', [CategoryTagController::class, 'storeTag'])->name('tags.store');
            Route::delete('/tags/{tag}', [CategoryTagController::class, 'destroyTag'])->name('tags.destroy');
        });

        // Comments Moderation
        Route::middleware('admin.access:comments.moderate')->group(function () {
            Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
            Route::patch('/comments/{comment}/toggle', [CommentController::class, 'toggle'])->name('comments.toggle');
            Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
        });

        // Centralized File Manager
        Route::middleware('admin.access:files.manage')->group(function () {
            Route::get('/files', [FileManagerController::class, 'index'])->name('files.index');
            Route::get('/files/picker', [FileManagerController::class, 'picker'])->name('files.picker');
            Route::post('/files/folders', [FileManagerController::class, 'storeFolder'])->name('files.folders.store');
            Route::post('/files/upload', [FileManagerController::class, 'upload'])->name('files.upload');
            Route::post('/files/upload-chunk', [FileManagerController::class, 'uploadChunk'])->name('files.upload-chunk');
            Route::post('/files/sync', [FileManagerController::class, 'syncUnregistered'])->name('files.sync');
            Route::put('/files/{file}', [FileManagerController::class, 'update'])->name('files.update');
            Route::delete('/files/{file}', [FileManagerController::class, 'destroy'])->name('files.destroy');
        });

        // Static Pages
        Route::middleware('admin.access:pages.manage')->group(function () {
            Route::get('/pages', [AdminPageController::class, 'index'])->name('pages.index');
            Route::get('/pages/create', [AdminPageController::class, 'create'])->name('pages.create');
            Route::post('/pages', [AdminPageController::class, 'store'])->name('pages.store');
            Route::get('/pages/{page}/edit', [AdminPageController::class, 'edit'])->name('pages.edit');
            Route::put('/pages/{page}', [AdminPageController::class, 'update'])->name('pages.update');
            Route::delete('/pages/{page}', [AdminPageController::class, 'destroy'])->name('pages.destroy');
        });

        // Theme Manager
        Route::middleware('admin.access:themes.manage')->group(function () {
            Route::get('/themes', [ThemeController::class, 'index'])->name('themes.index');
            Route::post('/themes/activate', [ThemeController::class, 'activate'])->name('themes.activate');
            Route::post('/themes/upload', [ThemeController::class, 'upload'])->name('themes.upload');
            Route::delete('/themes/{slug}', [ThemeController::class, 'destroy'])->name('themes.destroy');
        });

        // Plugin Manager
        Route::middleware('admin.access:plugins.manage')->group(function () {
            Route::get('/plugins', [PluginController::class, 'index'])->name('plugins.index');
            Route::post('/plugins/discover', [PluginController::class, 'discover'])->name('plugins.discover');
            Route::post('/plugins/upload', [PluginController::class, 'upload'])->name('plugins.upload');
            Route::post('/plugins/{slug}/toggle', [PluginController::class, 'toggle'])->name('plugins.toggle');
            Route::put('/plugins/{slug}/options', [PluginController::class, 'updateOptions'])->name('plugins.options.update');
            Route::delete('/plugins/{slug}', [PluginController::class, 'destroy'])->name('plugins.destroy');
        });

        // Navigation Menus (with FontAwesome IconPickerDropdown)
        Route::middleware('admin.access:menus.manage')->group(function () {
            Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
            Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
            Route::put('/menus/{menu}', [MenuController::class, 'update'])->name('menus.update');
            Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');
        });

        // Users & Contributor Applications
        Route::middleware('admin.access:users.manage')->group(function () {
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::put('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
            Route::put('/applications/{application}', [UserController::class, 'reviewApplication'])->name('applications.review');
        });

        // Site Configuration
        Route::middleware('admin.access:config.manage')->group(function () {
            Route::get('/config', [ConfigController::class, 'index'])->name('config.index');
            Route::put('/config', [ConfigController::class, 'update'])->name('config.update');
        });
    });
