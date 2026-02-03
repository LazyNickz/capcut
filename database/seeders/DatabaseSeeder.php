<?php

namespace Database\Seeders;

use App\Enums\AdminRole;
use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create default super admin
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => AdminRole::SUPER_ADMIN,
            'is_active' => true,
        ]);

        // Create default settings
        Setting::set('expiring_soon_threshold_hours', 24);
        Setting::set('mother_account_lifespan_days', 7);
        Setting::set('max_accounts_per_mother', 30);
        Setting::set('backup_retention_days', 30);
    }
}
