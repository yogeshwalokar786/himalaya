<?php

use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DirectorController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FileManagerController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MediaItemController;
use App\Http\Controllers\Admin\NriCornerController;
use App\Http\Controllers\Admin\PageHeaderController;
use App\Http\Controllers\Admin\PolicyPageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SchemeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SitemapController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TrackingController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{slug}/brochure', [PageController::class, 'downloadBrochures'])->name('project.brochure');
Route::get('/projects/{slug}', [PageController::class, 'projectShow'])->name('project.show');
Route::get('/project', [PageController::class, 'project'])->name('project');
Route::get('/media', [PageController::class, 'media'])->name('media');
Route::get('/career', [PageController::class, 'career'])->name('career');
Route::post('/career/apply', [PageController::class, 'submitCareerApplication'])->name('career.apply');
Route::get('/blogs', [PageController::class, 'blogs'])->name('blogs');
Route::get('/blogs/category/{slug}', [PageController::class, 'blogCategory'])->name('blogs.category');
Route::get('/blogs/{slug}', [PageController::class, 'blogShow'])->name('blog.show');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/directors', [PageController::class, 'directors'])->name('directors');
Route::get('/nri-corner', [PageController::class, 'nriCorner'])->name('nri-corner');
Route::get('/faqs', [PageController::class, 'faqs'])->name('faqs');
Route::get('/policy/{slug}', [PageController::class, 'policyShow'])->name('policy.show');
Route::get('/sitemap.xml', [SitemapController::class, 'publicXml'])->name('sitemap.xml');
Route::get('/privacy-policy', fn () => redirect()->route('policy.show', ['slug' => 'privacy-policy'], 301));
Route::get('/terms-and-conditions', fn () => redirect()->route('policy.show', ['slug' => 'terms-and-conditions'], 301));
Route::get('/rera-compliance', fn () => redirect()->route('policy.show', ['slug' => 'rera-compliance'], 301));

// Admin Authentication & Dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => auth('admin')->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('admin.login')
    )->name('index');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/hero-slides', [HeroSlideController::class, 'index'])->name('hero-slides.index');
        Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::patch('/hero-slides/{slide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::delete('/hero-slides/{slide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

        Route::get('/file-manager', [FileManagerController::class, 'index'])->name('filemanager.index');
        Route::post('/file-manager/upload', [FileManagerController::class, 'upload'])->name('filemanager.upload');
        Route::post('/file-manager/save-edited', [FileManagerController::class, 'saveEdited'])->name('filemanager.save-edited');
        Route::delete('/file-manager', [FileManagerController::class, 'destroy'])->name('filemanager.destroy');

        Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
        Route::post('/testimonials', [TestimonialController::class, 'store'])->name('testimonials.store');
        Route::patch('/testimonials/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
        Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

        Route::get('/schemes', [SchemeController::class, 'index'])->name('schemes.index');
        Route::post('/schemes', [SchemeController::class, 'store'])->name('schemes.store');
        Route::patch('/schemes/{scheme}', [SchemeController::class, 'update'])->name('schemes.update');
        Route::delete('/schemes/{scheme}', [SchemeController::class, 'destroy'])->name('schemes.destroy');

        Route::get('/directors', [DirectorController::class, 'index'])->name('directors.index');
        Route::get('/directors/create', [DirectorController::class, 'create'])->name('directors.create');
        Route::post('/directors', [DirectorController::class, 'store'])->name('directors.store');
        Route::get('/directors/{director}/edit', [DirectorController::class, 'edit'])->name('directors.edit');
        Route::put('/directors/{director}', [DirectorController::class, 'update'])->name('directors.update');
        Route::delete('/directors/{director}', [DirectorController::class, 'destroy'])->name('directors.destroy');

        Route::get('/media', [MediaItemController::class, 'index'])->name('media.index');
        Route::post('/media', [MediaItemController::class, 'store'])->name('media.store');
        Route::patch('/media/{mediaItem}', [MediaItemController::class, 'update'])->name('media.update');
        Route::delete('/media/{mediaItem}', [MediaItemController::class, 'destroy'])->name('media.destroy');

        Route::get('/faqs', [FaqController::class, 'index'])->name('faqs.index');
        Route::post('/faqs', [FaqController::class, 'store'])->name('faqs.store');
        Route::patch('/faqs/{faq}', [FaqController::class, 'update'])->name('faqs.update');
        Route::delete('/faqs/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
        Route::put('/tracking', [TrackingController::class, 'update'])->name('tracking.update');

        Route::get('/sitemap', [SitemapController::class, 'index'])->name('sitemap.index');
        Route::post('/sitemap/generate', [SitemapController::class, 'generate'])->name('sitemap.generate');
        Route::get('/sitemap/download', [SitemapController::class, 'download'])->name('sitemap.download');

        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

        Route::get('/nri-corner', [NriCornerController::class, 'index'])->name('nri-corner.index');
        Route::put('/nri-corner', [NriCornerController::class, 'update'])->name('nri-corner.update');

        Route::get('/about-page', [AboutPageController::class, 'index'])->name('about-page.index');
        Route::put('/about-page', [AboutPageController::class, 'update'])->name('about-page.update');

        Route::get('/policy-pages', [PolicyPageController::class, 'index'])->name('policy-pages.index');
        Route::get('/policy-pages/create', [PolicyPageController::class, 'create'])->name('policy-pages.create');
        Route::post('/policy-pages', [PolicyPageController::class, 'store'])->name('policy-pages.store');
        Route::get('/policy-pages/{policyPage}/edit', [PolicyPageController::class, 'edit'])->name('policy-pages.edit');
        Route::put('/policy-pages/{policyPage}', [PolicyPageController::class, 'update'])->name('policy-pages.update');
        Route::delete('/policy-pages/{policyPage}', [PolicyPageController::class, 'destroy'])->name('policy-pages.destroy');

        Route::get('/page-headers', [PageHeaderController::class, 'index'])->name('page-headers.index');
        Route::patch('/page-headers/{pageHeader}', [PageHeaderController::class, 'update'])->name('page-headers.update');

        Route::middleware('admin.permission:admins.manage')->group(function () {
            Route::get('/staff', [DashboardController::class, 'staff'])->name('staff');
            Route::post('/staff', [DashboardController::class, 'storeStaff'])->name('staff.store');
            Route::patch('/staff/{member}', [DashboardController::class, 'updateStaff'])->name('staff.update');
            Route::delete('/staff/{member}', [DashboardController::class, 'destroyStaff'])->name('staff.destroy');
        });

        Route::middleware('admin.permission:roles.manage')->group(function () {
            Route::get('/roles', [DashboardController::class, 'roles'])->name('roles');
            Route::post('/roles', [DashboardController::class, 'storeRole'])->name('roles.store');
            Route::put('/roles/{role}/permissions', [DashboardController::class, 'updateRolePermissions'])->name('roles.permissions');
            Route::delete('/roles/{role}', [DashboardController::class, 'destroyRole'])->name('roles.destroy');
        });

        Route::middleware('admin.permission:projects.manage')->group(function () {
            Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
            Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
            Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
            Route::get('/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
            Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
            Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        });

        Route::middleware('admin.permission:blogs.manage')->group(function () {
            Route::get('/posts/blogs', [BlogController::class, 'index'])->name('blogs.index');
            Route::get('/posts/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
            Route::post('/posts/blogs', [BlogController::class, 'store'])->name('blogs.store');
            Route::get('/posts/blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
            Route::put('/posts/blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
            Route::delete('/posts/blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');

            Route::get('/posts/categories', [BlogController::class, 'categories'])->name('blog-categories.index');
            Route::get('/posts/categories/create', [BlogController::class, 'createCategory'])->name('blog-categories.create');
            Route::post('/posts/categories', [BlogController::class, 'storeCategory'])->name('blog-categories.store');
            Route::get('/posts/categories/{category}/edit', [BlogController::class, 'editCategory'])->name('blog-categories.edit');
            Route::put('/posts/categories/{category}', [BlogController::class, 'updateCategory'])->name('blog-categories.update');
            Route::delete('/posts/categories/{category}', [BlogController::class, 'destroyCategory'])->name('blog-categories.destroy');
        });

        Route::middleware('admin.permission:careers.manage')->group(function () {
            Route::get('/careers/jobs', [CareerController::class, 'jobs'])->name('careers.jobs.index');
            Route::post('/careers/jobs', [CareerController::class, 'storeJob'])->name('careers.jobs.store');
            Route::patch('/careers/jobs/{job}', [CareerController::class, 'updateJob'])->name('careers.jobs.update');
            Route::delete('/careers/jobs/{job}', [CareerController::class, 'destroyJob'])->name('careers.jobs.destroy');

            Route::get('/careers/applications', [CareerController::class, 'applications'])->name('careers.applications.index');
            Route::patch('/careers/applications/{application}', [CareerController::class, 'updateApplicationStatus'])->name('careers.applications.update');
            Route::delete('/careers/applications/{application}', [CareerController::class, 'destroyApplication'])->name('careers.applications.destroy');
        });
    });
});

// Graceful redirects from legacy static .html URLs
Route::redirect('/index.html', '/', 301);
Route::redirect('/about.html', '/about', 301);
Route::redirect('/projects.html', '/projects', 301);
Route::redirect('/project.html', '/project', 301);
Route::redirect('/media.html', '/media', 301);
Route::redirect('/career.html', '/career', 301);
Route::redirect('/blogs.html', '/blogs', 301);
Route::redirect('/blog.html', '/blog', 301);
Route::redirect('/contact.html', '/contact', 301);
Route::redirect('/directors.html', '/directors', 301);
