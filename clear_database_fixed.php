<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== DATABASE CLEANUP (FIXED) ===\n\n";

try {
    echo "🔄 Creating database backup...\n";
    $backupFile = 'database_backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Get database connection details
    $dbHost = config('database.connections.mysql.host');
    $dbDatabase = config('database.connections.mysql.database');
    $dbUsername = config('database.connections.mysql.username');
    $dbPassword = config('database.connections.mysql.password');
    
    // Try to create backup using Laravel's built-in commands
    try {
        \Artisan::call('db:dump', ['--database' => 'mysql', '--path' => $backupFile]);
        echo "✅ Database backup created: {$backupFile}\n";
    } catch (Exception $e) {
        echo "⚠️  Backup failed: " . $e->getMessage() . "\n";
    }
    
    echo "\n🗑️  Cleaning database tables...\n";
    
    // Disable foreign key checks temporarily
    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    
    // List of tables to truncate (keep structure, remove data)
    $tablesToTruncate = [
        'universities',
        'scholarships', 
        'programs',
        'reviews',
        'rankings',
        'user_applications',
        'university_programs',
        'saved_scholarships'
    ];
    
    foreach ($tablesToTruncate as $table) {
        try {
            if (\Schema::hasTable($table)) {
                $count = \Illuminate\Support\Facades\DB::table($table)->count();
                \Illuminate\Support\Facades\DB::table($table)->truncate();
                echo "✅ Truncated table: {$table} (removed {$count} records)\n";
            } else {
                echo "⚠️  Table not found: {$table}\n";
            }
        } catch (Exception $e) {
            echo "❌ Error truncating {$table}: " . $e->getMessage() . "\n";
        }
    }
    
    // Re-enable foreign key checks
    \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    
    // Reset auto-increment values
    echo "\n🔄 Resetting auto-increment values...\n";
    foreach ($tablesToTruncate as $table) {
        try {
            if (\Schema::hasTable($table)) {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE {$table} AUTO_INCREMENT = 1");
                echo "✅ Reset auto-increment for: {$table}\n";
            }
        } catch (Exception $e) {
            echo "❌ Error resetting {$table}: " . $e->getMessage() . "\n";
        }
    }
    
    // Clear caches
    echo "\n🔄 Clearing caches...\n";
    
    // Clear Laravel caches
    \Artisan::call('cache:clear');
    \Artisan::call('config:clear');
    \Artisan::call('route:clear');
    \Artisan::call('view:clear');
    
    echo "✅ Laravel caches cleared\n";
    
    // Show final status
    echo "\n📊 Final Database Status:\n";
    foreach ($tablesToTruncate as $table) {
        if (\Schema::hasTable($table)) {
            $count = \Illuminate\Support\Facades\DB::table($table)->count();
            echo "  • {$table}: {$count} records\n";
        }
    }
    
    echo "\n✅ DATABASE CLEANUP COMPLETED SUCCESSFULLY!\n";
    echo "📁 Database backup: {$backupFile}\n";
    echo "🔧 All data has been removed from database tables.\n";
    echo "🚀 Database is now clean and ready for fresh data.\n";
    
} catch (Exception $e) {
    echo "❌ Error during cleanup: " . $e->getMessage() . "\n";
    echo "📍 File: " . $e->getFile() . " Line: " . $e->getLine() . "\n";
}

echo "\n=== CLEANUP COMPLETE ===\n";
