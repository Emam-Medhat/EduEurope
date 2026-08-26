<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Spatie\Permission\Models\Role;

// Create roles if not exist
Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
echo "Roles ready." . PHP_EOL;

// Create admin user
$admin = User::updateOrCreate(
    ['email' => 'admin@edugate.com'],
    [
        'name'     => 'Admin',
        'email'    => 'admin@edugate.com',
        'password' => bcrypt('Admin@123456'),
        'email_verified_at' => now(),
    ]
);

$admin->assignRole('super_admin');

echo "✅ Admin created!" . PHP_EOL;
echo "   Email   : admin@edugate.com" . PHP_EOL;
echo "   Password: Admin@123456" . PHP_EOL;
