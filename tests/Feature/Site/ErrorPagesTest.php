<?php

namespace Tests\Feature\Site;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use SeedsSiteData;

    public static function errorCodes(): array
    {
        return [
            '404' => [404, 'Page not found'],
            '419' => [419, 'please try again'],
            '429' => [429, 'please wait a minute'],
            '500' => [500, 'Something went wrong'],
            '503' => [503, 'Back soon'],
        ];
    }

    // Each error has our own page with Home and Contact links.
    #[DataProvider('errorCodes')]
    public function test_error_page_is_shown(int $code, string $text): void
    {
        Route::get('/test-error', fn () => abort($code));

        $this->get('/test-error')
            ->assertStatus($code)
            ->assertSee($text)
            ->assertSee(route('home'))
            ->assertSee(route('contact'));
    }

    // An unknown address shows the 404 page.
    public function test_unknown_url_shows_404_page(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('Page not found');
    }

    // The visitor never sees the technical message.
    public function test_500_page_hides_technical_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/test-crash', fn () => throw new RuntimeException('secret database password'));

        $this->get('/test-crash')
            ->assertStatus(500)
            ->assertSee('Something went wrong')
            ->assertDontSee('secret database password');
    }
}
