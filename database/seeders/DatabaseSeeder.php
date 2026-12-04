<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@bmp.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('admin123'),
            ]
        );
        $admin->is_admin = true;
        $admin->verification_status = 'verified';
        $admin->save();

        $testUser = User::firstOrCreate(
            ['email' => 'test@contoh.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('contoh123'),
            ]
        );
        $testUser->is_admin = false;
        $testUser->verification_status = 'verified';
        $testUser->save();

        $this->call([
            CampaignSeeder::class,
            ProductionDataSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
