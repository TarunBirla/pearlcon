<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class SetupDatabaseController extends Controller
{
    /**
     * One-click full database creation, migration, seeding, and cache setup.
     * Safe to hit on any fresh or existing server.
     */
    public function setup()
    {
        $steps = [];

        try {
            $connection = config('database.default');
            $dbConfig = config("database.connections.{$connection}", []);
            $dbName = $dbConfig['database'] ?? null;

            // 1. Attempt to create MySQL database automatically if it does not exist yet
            if ($connection === 'mysql' && !empty($dbName)) {
                $host = $dbConfig['host'] ?? '127.0.0.1';
                $port = $dbConfig['port'] ?? '3306';
                $username = $dbConfig['username'] ?? '';
                $password = $dbConfig['password'] ?? '';
                $charset = $dbConfig['charset'] ?? 'utf8mb4';
                $collation = $dbConfig['collation'] ?? 'utf8mb4_unicode_ci';
                $safeDbName = str_replace('`', '', $dbName);

                try {
                    $pdo = new \PDO(
                        "mysql:host={$host};port={$port}",
                        $username,
                        $password,
                        [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
                    );
                    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$safeDbName}` CHARACTER SET {$charset} COLLATE {$collation}");
                    $steps[] = "Database `{$safeDbName}` verified / created on MySQL server ({$host}).";
                } catch (\Throwable $pdoEx) {
                    // Shared cPanel hosts often require creating the empty DB via cPanel MySQL Wizard
                    $steps[] = "MySQL server note: " . $pdoEx->getMessage() . " (Proceeding with existing DB `{$safeDbName}`).";
                }
            }

            // 2. Connect Laravel to configured database
            DB::purge($connection);
            DB::connection($connection)->getPdo();
            $steps[] = "Connected successfully to database `" . ($dbName ?: $connection) . "`.";

            // 3. Run all Laravel migrations
            Artisan::call('migrate', ['--force' => true]);
            $migrateOutput = trim(Artisan::output()) ?: 'All migrations are up to date.';

            // 4. Run AdminUserSeeder (idempotent via updateOrCreate)
            Artisan::call('db:seed', [
                '--class' => 'AdminUserSeeder',
                '--force' => true,
            ]);
            $seedOutput = trim(Artisan::output()) ?: 'AdminUserSeeder completed.';

            // 5. Ensure public/uploads/blogs directory exists for blog images
            $uploadDir = public_path('uploads/blogs');
            if (!File::isDirectory($uploadDir)) {
                @File::makeDirectory($uploadDir, 0755, true);
            }
            $steps[] = "Uploads directory checked: public/uploads/blogs";

            // 6. Clear caches & regenerate sitemap
            Artisan::call('route:clear');
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            try {
                Artisan::call('sitemap:generate');
                $steps[] = "XML Sitemap regenerated.";
            } catch (\Throwable $smEx) {
                $steps[] = "Sitemap note: " . $smEx->getMessage();
            }

            // 7. Verify all expected tables exist
            $expectedTables = [
                'migrations',
                'users',
                'password_reset_tokens',
                'failed_jobs',
                'personal_access_tokens',
                'admin_users',
                'registration_requests',
                'contact_messages',
                'chatbot_requests',
                'page_visits',
                'ip_geo_caches',
                'blogs',
            ];

            $tableRowsHtml = '';
            foreach ($expectedTables as $table) {
                $exists = Schema::hasTable($table);
                $badge = $exists
                    ? "<span style='color:#047857; font-weight:bold;'>✅ Ready</span>"
                    : "<span style='color:#b91c1c; font-weight:bold;'>❌ Missing</span>";
                $tableRowsHtml .= "<tr><td style='padding:6px 10px; border-bottom:1px solid #d1fae5; font-family:monospace;'>{$table}</td><td style='padding:6px 10px; border-bottom:1px solid #d1fae5;'>{$badge}</td></tr>";
            }

            $stepsHtml = implode('', array_map(fn ($s) => '<li>' . e($s) . '</li>', $steps));

            return response(
                "<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 840px; margin: 40px auto; border: 1px solid #10b981; border-radius: 12px; background: #ecfdf5; color: #065f46;'>"
                . "<h2 style='margin-top:0; color:#047857;'>✅ Full Database Setup &amp; Migrations Completed!</h2>"
                . "<ul style='margin:0 0 18px 20px; padding:0;'>{$stepsHtml}</ul>"
                . "<p><strong>Tables Verified:</strong></p>"
                . "<table style='width:100%; background:#fff; border-collapse:collapse; border-radius:8px; overflow:hidden; border:1px solid #a7f3d0; margin-bottom:18px;'>{$tableRowsHtml}</table>"
                . "<p><strong>Migrate Output:</strong></p>"
                . "<pre style='background:#ffffff; padding:14px; border-radius:6px; border:1px solid #a7f3d0; overflow-x:auto;'>" . e($migrateOutput) . "</pre>"
                . "<p><strong>Seeder Output:</strong></p>"
                . "<pre style='background:#ffffff; padding:14px; border-radius:6px; border:1px solid #a7f3d0; overflow-x:auto;'>" . e($seedOutput) . "</pre>"
                . "<div style='margin-top:22px; display:flex; gap:10px; flex-wrap:wrap;'>"
                . "<a href='" . route('admin.login') . "' style='display:inline-block; background:#047857; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px; font-weight:bold;'>Admin Login &rarr;</a>"
                . "<a href='" . route('admin.blogs') . "' style='display:inline-block; background:#0a1626; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px; font-weight:bold;'>Manage Blogs &rarr;</a>"
                . "<a href='/' style='display:inline-block; background:#e98423; color:#1a1005; text-decoration:none; padding:10px 20px; border-radius:6px; font-weight:bold;'>View Website &rarr;</a>"
                . "</div></div>"
            );
        } catch (\Throwable $e) {
            return response(
                "<div style='font-family: sans-serif; padding: 30px; line-height: 1.6; max-width: 840px; margin: 40px auto; border: 1px solid #ef4444; border-radius: 12px; background: #fef2f2; color: #991b1b;'>"
                . "<h2 style='margin-top:0; color:#b91c1c;'>❌ Database Setup Failed!</h2>"
                . "<p>Please check your <code>.env</code> database credentials (<code>DB_HOST</code>, <code>DB_DATABASE</code>, <code>DB_USERNAME</code>, <code>DB_PASSWORD</code>).</p>"
                . "<p><strong>Error Details:</strong></p>"
                . "<pre style='background:#ffffff; padding:15px; border-radius:6px; border:1px solid #fca5a5; white-space:pre-wrap;'>" . e($e->getMessage()) . "</pre>"
                . "</div>",
                500
            );
        }
    }
}
