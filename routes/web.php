<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RegistrationRequestController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\IndustryController;
use App\Http\Controllers\BlogController;

// Dynamic XML Sitemap Route
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Registration Request page
Route::get('/registration-request', function () {
    return view('request');
})->name('registration.request');

Route::post(
    '/registration-request',
    [RegistrationRequestController::class, 'store']
)->name('registration.request.store');

Route::get('/', function () {
    return view('home');
});
Route::get('/our-products', function () {
    return view('ourproduct');
});

Route::get('/brands', function () {
    return view('brands');
})->name('brands');

Route::get('/clients', function () {
    return view('clients');
})->name('clients');

Route::get('/project-procurement', function () {
    return view('project-procurement');
})->name('project.procurement');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/process', function () {
    return view('process');
})->name('process');

Route::get('/industries/{slug}', [IndustryController::class, 'show'])
    ->name('industries.show');

Route::get('/blogs', [BlogController::class, 'index'])->name('blogs.index');
Route::get('/blogs/{slug}', [BlogController::class, 'show'])->name('blogs.show');

// Chatbot Submit Route
Route::post('/chatbot-submit', [ChatbotController::class, 'store'])
    ->name('chatbot.submit');

/*
|--------------------------------------------------------------------------
| Secret Admin Panel Routes (/pearlcon-admin-secure)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminRequestsController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminContactsController;
use App\Http\Controllers\Admin\AdminBlogsController;

Route::prefix('pearlcon-admin-secure')->group(function () {
    // Secret One-Click Database Setup & Migration Route
    Route::get('/run-migrations', function () {
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $migrateOutput = \Illuminate\Support\Facades\Artisan::output();

            \Illuminate\Support\Facades\Artisan::call('db:seed', [
                '--class' => 'AdminUserSeeder',
                '--force' => true
            ]);
            $seedOutput = \Illuminate\Support\Facades\Artisan::output();

            return response("<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 800px; margin: 40px auto; border: 1px solid #10b981; border-radius: 10px; background: #ecfdf5; color: #065f46;'>"
                . "<h2 style='margin-top:0; color:#047857;'>✅ Database Migration & Admin Seeding Completed Successfully!</h2>"
                . "<p><strong>Migrate Output:</strong></p><pre style='background:#ffffff; padding:15px; border-radius:6px; border:1px solid #a7f3d0;'>" . e($migrateOutput ?: 'Already up to date.') . "</pre>"
                . "<p><strong>Seeder Output:</strong></p><pre style='background:#ffffff; padding:15px; border-radius:6px; border:1px solid #a7f3d0;'>" . e($seedOutput ?: 'Seeded successfully.') . "</pre>"
                . "<p style='margin-top:20px;'><a href='" . route('admin.login') . "' style='display:inline-block; background:#047857; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px; font-weight:bold;'>Go to Admin Login Page &rarr;</a></p>"
                . "</div>");
        } catch (\Throwable $e) {
            return response("<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 800px; margin: 40px auto; border: 1px solid #ef4444; border-radius: 10px; background: #fef2f2; color: #991b1b;'>"
                . "<h2 style='margin-top:0; color:#b91c1c;'>❌ Migration Failed!</h2>"
                . "<p><strong>Error Details:</strong></p><pre style='background:#ffffff; padding:15px; border-radius:6px; border:1px solid #fca5a5;'>" . e($e->getMessage()) . "</pre>"
                . "</div>", 500);
        }
    })->name('admin.run_migrations');

    // Secret One-Click Blogs Table Setup Route (Live Database)
    Route::get('/setup-blogs-table', function () {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('blogs')) {
                \Illuminate\Support\Facades\Schema::create('blogs', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->id();
                    $table->string('title');
                    $table->string('slug')->unique();
                    $table->string('category')->nullable();
                    $table->text('excerpt')->nullable();
                    $table->longText('content');
                    $table->string('image')->nullable();
                    $table->string('status', 20)->default('active')->index();
                    $table->date('publish_date')->nullable()->index();
                    $table->string('author_name')->nullable()->default('Pearlcon Editorial');
                    $table->timestamps();
                });
                $statusMsg = 'Blogs table created successfully in live database!';
            } else {
                $statusMsg = 'Blogs table already exists in database.';
            }

            \Illuminate\Support\Facades\Artisan::call('route:clear');
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('cache:clear');

            return response("<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 800px; margin: 40px auto; border: 1px solid #10b981; border-radius: 10px; background: #ecfdf5; color: #065f46;'>"
                . "<h2 style='margin-top:0; color:#047857;'>✅ " . e($statusMsg) . "</h2>"
                . "<p>All caches cleared. You can now manage blogs from Admin Panel and view them on Frontend.</p>"
                . "<p style='margin-top:20px;'>"
                . "<a href='" . route('admin.blogs') . "' style='display:inline-block; background:#047857; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px; font-weight:bold; margin-right:10px;'>Go to Admin Blogs &rarr;</a>"
                . "<a href='" . route('blogs.index') . "' style='display:inline-block; background:#0a1626; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px; font-weight:bold;'>View Frontend Blogs &rarr;</a>"
                . "</p></div>");
        } catch (\Throwable $e) {
            return response("<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 800px; margin: 40px auto; border: 1px solid #ef4444; border-radius: 10px; background: #fef2f2; color: #991b1b;'>"
                . "<h2 style='margin-top:0; color:#b91c1c;'>❌ Blogs Table Setup Failed!</h2>"
                . "<pre style='background:#ffffff; padding:15px; border-radius:6px; border:1px solid #fca5a5;'>" . e($e->getMessage()) . "</pre>"
                . "</div>", 500);
        }
    })->name('admin.setup_blogs_table');

    // Secret One-Click Sitemap Generation & Cache Clear Route
    Route::get('/update-sitemap', function () {
        try {
            \Illuminate\Support\Facades\Artisan::call('route:clear');
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('cache:clear');

            \Illuminate\Support\Facades\Artisan::call('sitemap:generate');
            $sitemapOutput = \Illuminate\Support\Facades\Artisan::output();

            return response("<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 800px; margin: 40px auto; border: 1px solid #10b981; border-radius: 10px; background: #ecfdf5; color: #065f46;'>"
                . "<h2 style='margin-top:0; color:#047857;'>✅ XML Sitemap Generated & Cache Cleared Successfully!</h2>"
                . "<p><strong>Sitemap Output:</strong></p><pre style='background:#ffffff; padding:15px; border-radius:6px; border:1px solid #a7f3d0;'>" . e($sitemapOutput ?: 'Sitemap file updated successfully.') . "</pre>"
                . "<p style='margin-top:20px;'><a href='/sitemap.xml' target='_blank' style='display:inline-block; background:#047857; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px; font-weight:bold;'>View Live sitemap.xml &rarr;</a></p>"
                . "</div>");
        } catch (\Throwable $e) {
            return response("<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 800px; margin: 40px auto; border: 1px solid #ef4444; border-radius: 10px; background: #fef2f2; color: #991b1b;'>"
                . "<h2 style='margin-top:0; color:#b91c1c;'>❌ Sitemap Generation Failed!</h2>"
                . "<p><strong>Error Details:</strong></p><pre style='background:#ffffff; padding:15px; border-radius:6px; border:1px solid #fca5a5;'>" . e($e->getMessage()) . "</pre>"
                . "</div>", 500);
        }
    })->name('admin.update_sitemap');

    // Secret Login Routes
    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('admin.login')->middleware('guest:admin');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit')->middleware('guest:admin');

    // Protected Admin Routes
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', function () {
            return redirect()->route('admin.requests');
        })->name('admin.dashboard');

        // Requests Management
        Route::get('/requests', [AdminRequestsController::class, 'index'])->name('admin.requests');
        Route::post('/requests/{id}/status', [AdminRequestsController::class, 'updateStatus'])->name('admin.requests.status');
        Route::get('/requests/export', [AdminRequestsController::class, 'exportCsv'])->name('admin.requests.export');

        // Contact Messages Management
        Route::get('/contacts', [AdminContactsController::class, 'index'])->name('admin.contacts');
        Route::post('/contacts/{id}/status', [AdminContactsController::class, 'updateStatus'])->name('admin.contacts.status');
        Route::get('/contacts/export', [AdminContactsController::class, 'exportCsv'])->name('admin.contacts.export');

        // Visit Analytics
        Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('admin.analytics');

        // Blogs Management (CRUD + Status Toggle)
        Route::get('/blogs', [AdminBlogsController::class, 'index'])->name('admin.blogs');
        Route::get('/blogs/create', [AdminBlogsController::class, 'create'])->name('admin.blogs.create');
        Route::post('/blogs', [AdminBlogsController::class, 'store'])->name('admin.blogs.store');
        Route::get('/blogs/{id}/edit', [AdminBlogsController::class, 'edit'])->name('admin.blogs.edit');
        Route::put('/blogs/{id}', [AdminBlogsController::class, 'update'])->name('admin.blogs.update');
        Route::post('/blogs/{id}/toggle-status', [AdminBlogsController::class, 'toggleStatus'])->name('admin.blogs.toggle');
        Route::delete('/blogs/{id}', [AdminBlogsController::class, 'destroy'])->name('admin.blogs.destroy');

        // Logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    });
});




