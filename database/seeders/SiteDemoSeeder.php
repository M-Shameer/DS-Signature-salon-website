<?php

namespace Database\Seeders;

use App\Models\BusinessHour;
use App\Models\Category;
use App\Models\Faq;
use App\Models\GalleryImage;
use App\Models\Offer;
use App\Models\Package;
use App\Models\Service;
use App\Models\Staff;
use App\Models\StaffSchedule;
use App\Models\Testimonial;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * The same demo content the customer website shows today (its DummyData), saved as real rows.
 * After integration the website looks the same, but everything is now editable in the admin panel.
 *
 * Run ONLY on a fresh demo database:  php artisan db:seed --class=SiteDemoSeeder
 * Rows are matched by slug / name and updated, so real data with the same slugs would be overwritten.
 */
class SiteDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([SettingSeeder::class, BusinessHourSeeder::class]);

        $categories = $this->categories();
        $services = $this->services($categories);
        $this->staff($services);
        $this->packages($services);
        $this->offers($services);
        $this->testimonials();
        $this->faqs();
        $this->gallery();
    }

    // Five categories with the icons used on the home page.
    private function categories(): array
    {
        $rows = [
            ['Hair Styling & Cutting', 'hair-styling-cutting', 'scissors'],
            ['Hair Colouring', 'hair-colouring', 'palette'],
            ['Beauty Treatments & Facials', 'beauty-treatments-facials', 'flower1'],
            ['Makeup', 'makeup', 'brush'],
            ['Nail Care', 'nail-care', 'gem'],
        ];

        $categories = [];
        foreach ($rows as $order => [$name, $slug, $icon]) {
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'icon' => $icon, 'sort_order' => $order + 1, 'is_active' => true]
            );
        }

        return $categories;
    }

    // Twelve services (prices in NZD, GST incl.).
    private function services(array $categories): array
    {
        $rows = [
            ["Women's Cut & Blow Dry", 'womens-cut-blow-dry', 'hair-styling-cutting', 60, 85, true, 'Consultation, wash, precision cut and a smooth blow-dry finish.'],
            ["Men's Cut", 'mens-cut', 'hair-styling-cutting', 30, 40, false, 'Classic or modern cut, finished with styling.'],
            ["Kids' Cut", 'kids-cut', 'hair-styling-cutting', 30, 30, false, 'A gentle, patient cut for children under 12.'],
            ['Full Head Colour', 'full-head-colour', 'hair-colouring', 120, 160, true, 'Rich, even colour from roots to ends with a gloss finish.'],
            ['Root Touch-Up', 'root-touch-up', 'hair-colouring', 75, 95, false, 'Cover regrowth and blend it with your current colour.'],
            ['Balayage', 'balayage', 'hair-colouring', 180, 220, false, 'Hand-painted, natural-looking highlights.'],
            ['Signature Facial', 'signature-facial', 'beauty-treatments-facials', 75, 120, true, 'Deep cleanse, exfoliation, mask and relaxing massage.'],
            ['Express Facial', 'express-facial', 'beauty-treatments-facials', 30, 70, false, 'A quick refresh when you are short on time.'],
            ['Event Makeup', 'event-makeup', 'makeup', 45, 90, false, 'A polished look for parties, balls and photos.'],
            ['Bridal Makeup', 'bridal-makeup', 'makeup', 90, 180, false, 'Long-lasting wedding day makeup.'],
            ['Gel Manicure', 'gel-manicure', 'nail-care', 45, 55, true, 'Nail shaping, cuticle care and long-lasting gel colour.'],
            ['Gel Pedicure', 'gel-pedicure', 'nail-care', 60, 70, false, 'Soak, shaping, heel care and gel colour for your feet.'],
        ];

        $services = [];
        foreach ($rows as $order => [$name, $slug, $category, $minutes, $price, $featured, $summary]) {
            $services[$slug] = Service::withTrashed()->updateOrCreate(['slug' => $slug], [
                'category_id' => $categories[$category]->id,
                'name' => $name,
                'summary' => $summary,
                'description' => $summary.' Your stylist starts with a short chat about what you would like, and finishes with simple tips for looking after the result at home.',
                'price' => $price,
                'duration_minutes' => $minutes,
                'is_featured' => $featured,
                'is_active' => true,
                'sort_order' => $order + 1,
                'deleted_at' => null,
            ]);
        }

        return $services;
    }

    // One stylist who does every service, working the salon's opening hours.
    private function staff(array $services): Staff
    {
        $aroha = Staff::withTrashed()->updateOrCreate(['slug' => 'aroha'], [
            'name' => 'Aroha',
            'role' => 'Senior Stylist',
            'specialties' => 'Cuts, colour, facials, makeup, nails',
            'bio' => 'Aroha looks after every service, from a sharp cut to a relaxing facial.',
            'photo' => $this->copyPhoto('aroha', 'staff'),
            'is_active' => true,
            'sort_order' => 1,
            'deleted_at' => null,
        ]);

        $aroha->services()->sync(collect($services)->pluck('id')->all());

        foreach (BusinessHour::all() as $hour) {
            StaffSchedule::updateOrCreate(
                ['staff_id' => $aroha->id, 'day_of_week' => $hour->day_of_week],
                ['is_working' => $hour->is_open, 'start_time' => $hour->open_time, 'end_time' => $hour->close_time]
            );
        }

        return $aroha;
    }

    // Three packages; "You save $X" is worked out by the Package model.
    private function packages(array $services): array
    {
        $rows = [
            ['Bridal Glow', 'bridal-glow', 'Everything you need to glow on your big day.', 310, ['bridal-makeup', 'signature-facial', 'gel-manicure']],
            ['Colour Refresh', 'colour-refresh', 'New colour and a fresh cut in one visit.', 220, ['full-head-colour', 'womens-cut-blow-dry']],
            ['Pamper Day', 'pamper-day', 'Relax from face to feet.', 215, ['signature-facial', 'gel-manicure', 'gel-pedicure']],
        ];

        $packages = [];
        foreach ($rows as $order => [$name, $slug, $description, $price, $serviceSlugs]) {
            $package = Package::withTrashed()->updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => $order + 1,
                'deleted_at' => null,
            ]);
            $package->services()->sync(collect($serviceSlugs)->map(fn ($s) => $services[$s]->id)->all());
            $packages[$slug] = $package;
        }

        return $packages;
    }

    // Promo codes stored in CAPITALS (the website upper-cases what the customer types).
    // Both codes are for the listed services only (applies_to = services).
    private function offers(array $services): void
    {
        $tz = 'Pacific/Auckland';
        $rows = [
            ['New Client Welcome', 'new-client-welcome', 'Your first visit? Enjoy 20% off any hair service.', 'percent', 20, 'WELCOME20',
                ['womens-cut-blow-dry', 'mens-cut', 'kids-cut', 'full-head-colour', 'root-touch-up', 'balayage'],
                Carbon::create(2026, 11, 1, 0, 0, 0, $tz), Carbon::create(2027, 1, 31, 23, 59, 59, $tz)],
            ['Summer Glow Facial', 'summer-glow-facial', 'Save $20 on our Signature Facial this summer.', 'fixed', 20, 'GLOW20',
                ['signature-facial'],
                Carbon::create(2026, 12, 1, 0, 0, 0, $tz), Carbon::create(2027, 2, 28, 23, 59, 59, $tz)],
        ];

        foreach ($rows as [$title, $slug, $description, $type, $value, $code, $serviceSlugs, $start, $end]) {
            $offer = Offer::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'description' => $description,
                'discount_type' => $type,
                'discount_value' => $value,
                'applies_to' => 'services',
                'code' => $code,
                'starts_at' => $start,
                'ends_at' => $end,
                'is_active' => true,
            ]);
            $offer->services()->sync(collect($serviceSlugs)->map(fn ($s) => $services[$s]->id)->all());
        }
    }

    private function testimonials(): void
    {
        $rows = [
            ['Emma W.', 'Best haircut I have had in years. Friendly team and a beautiful salon.', 5],
            ['Hana T.', 'Aroha nailed the colour I wanted. Booking online was quick and easy.', 5],
            ['Olivia M.', 'Lovely relaxing facial. I will definitely be back next month.', 4],
        ];

        foreach ($rows as $order => [$name, $message, $rating]) {
            Testimonial::updateOrCreate(['customer_name' => $name], [
                'message' => $message, 'rating' => $rating, 'is_approved' => true, 'sort_order' => $order + 1,
            ]);
        }
    }

    private function faqs(): void
    {
        $rows = [
            ['How do I book an appointment?', 'Press "Book Appointment", choose a service or package, a stylist, a date and a time, then enter your details.'],
            ['Can I choose my stylist?', 'Yes. You can pick a stylist who does your service, or choose "Any stylist".'],
            ['How do I cancel my booking?', 'Go to "My Booking" (top menu) and enter your booking reference and phone number. Please give at least 24 hours notice.'],
            ['What if I am running late?', 'Please phone us. We will try to fit you in, but we may need to shorten or move your appointment.'],
            ['How do I pay?', 'You pay at the salon after your appointment. No payment is taken online.'],
            ['Are your prices GST inclusive?', 'Yes. All prices are in New Zealand dollars and include GST.'],
            ['Is there parking nearby?', 'There is street parking close to the salon. Please allow a few extra minutes at busy times.'],
            ['Can I bring my children?', 'Yes. We offer a kids\' cut. For other treatments, please arrange care for young children so everyone stays safe.'],
            ['Do you do bridal and event makeup?', 'Yes. Please book early, especially during wedding season.'],
        ];

        foreach ($rows as $order => [$question, $answer]) {
            Faq::updateOrCreate(['question' => $question], ['answer' => $answer, 'is_active' => true, 'sort_order' => $order + 1]);
        }
    }

    // Gallery rows only for photos that exist in the website's demo photo folder.
    private function gallery(): void
    {
        $rows = [
            ['Layered cut and blow-dry', 'hair-styling-cutting'], ['Soft waves', 'hair-styling-cutting'],
            ['Caramel balayage', 'hair-colouring'], ['Rich brunette colour', 'hair-colouring'],
            ['Facial treatment room', 'beauty-treatments-facials'], ['Glowing skin facial', 'beauty-treatments-facials'],
            ['Bridal makeup', 'makeup'], ['Evening makeup look', 'makeup'],
            ['Blush gel nails', 'nail-care'], ['Classic red manicure', 'nail-care'],
            ['Sleek bob', 'hair-styling-cutting'], ['Sun-kissed highlights', 'hair-colouring'],
        ];

        foreach ($rows as $index => [$title, $category]) {
            $path = $this->copyPhoto('gallery-'.($index + 1), 'gallery');
            if ($path === null) {
                continue;
            }
            GalleryImage::updateOrCreate(['title' => $title], [
                'category' => $category, 'image' => $path, 'sort_order' => $index + 1, 'is_active' => true,
            ]);
        }
    }

    // Copy public/images/site/photos/{name}.webp to the public disk (storage/app/public/{folder}).
    // Returns the stored path, or null when the website photo is not there.
    private function copyPhoto(string $name, string $folder): ?string
    {
        $source = public_path('images/site/photos/'.$name.'.webp');
        if (! File::exists($source)) {
            return null;
        }

        $target = $folder.'/demo-'.$name.'.webp';
        Storage::disk('public')->put($target, File::get($source));

        return $target;
    }
}
