<?php

namespace Tests\Feature\Site;

use App\Models\BusinessHour;
use App\Models\Setting;
use Database\Seeders\SiteDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

/**
 * Website tests: a fresh test database with the demo catalogue (categories, services, Aroha,
 * packages, offers, reviews, FAQs, gallery) from SiteDemoSeeder.
 *
 * The seeder also saves settings and business hours. They are removed again, so the contact
 * details and opening hours still come from config/salon.php and each test can change them
 * with config([...]). (IntegrationContractTest checks that saved admin settings reach the site.)
 */
trait SeedsSiteData
{
    use RefreshDatabase;

    // Laravel runs this automatically before each test (setUp + trait name).
    protected function setUpSeedsSiteData(): void
    {
        Storage::fake('public'); // seeded photos go to a temporary disk, not storage/app/public

        $this->seed(SiteDemoSeeder::class);

        Setting::query()->delete();
        BusinessHour::query()->delete();
    }
}
