<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailSetting;
use App\Models\Faq;
use App\Models\Package;
use App\Models\PackagePhase;
use App\Models\SiteSetting;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a default test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('Pa$$w0rd!') // Always hash passwords
        ]);

        // Pages & FAQs
        $this->call(PagesSeeder::class);
        Faq::factory(20)->create();

        // Site & Email Settings
        SiteSetting::factory()->create();
        EmailSetting::factory()->create();

        // --- Seed Packages with Phases ---
        Package::factory(5)->create()->each(function ($package) {
            // For each package, create 2-4 phases
            $phaseCount = rand(2, 4);

            for ($i = 1; $i <= $phaseCount; $i++) {
                PackagePhase::factory()->create([
                    'package_id' => $package->id,
                    'phase_number' => $i,
                ]);
            }
        });
    }
}
