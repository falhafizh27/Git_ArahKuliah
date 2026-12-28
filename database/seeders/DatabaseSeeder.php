<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'student']);

        if (config('app.admin_email') && config('app.admin_password')) {
            User::updateOrCreate(
                ['email' => config('app.admin_email')],
                [
                    'name' => 'Administrator',
                    'password' => config('app.admin_password'),
                    'role_id' => $adminRole->id,
                ],
            );
        }
    }
}
