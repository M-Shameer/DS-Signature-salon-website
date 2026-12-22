<?php

namespace Tests\Feature\Site;

use App\View\Components\Site\Logo;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class NavbarBrandAndLoginTest extends TestCase
{
    use SeedsSiteData;

    public static function names(): array
    {
        return [
            'split before Hair' => ['D | S Signature Hair & Beauty Salon', ['D | S Signature', 'Hair & Beauty Salon']],
            'no Hair: old rule' => ['Glow Beauty Studio Auckland', ['Glow Beauty', 'Studio Auckland']],
            'Hair is first word: old rule' => ['Hair Studio Auckland', ['Hair Studio', 'Auckland']],
            'short name' => ['Salon', ['Salon', '']],
        ];
    }

    #[DataProvider('names')]
    public function test_brand_name_split(string $name, array $expected): void
    {
        $this->assertSame($expected, Logo::splitName($name));
    }

    // GET /login only forwards to the existing admin login page.
    public function test_login_redirects_to_admin_login(): void
    {
        $this->get(route('login.redirect'))->assertRedirect(route('admin.login'));
    }

    public function test_footer_has_staff_login_link(): void
    {
        $this->get('/')->assertSee('href="'.route('login.redirect').'"', false)->assertSee('Staff Login');
    }
}
