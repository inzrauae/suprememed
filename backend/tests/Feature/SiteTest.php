<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], ['/', '/products.html', '/industries.html', '/wholesale.html', '/about.html', '/contact.html', '/privacy.html']);
    }

    #[DataProvider('pages')]
    public function test_page_renders_with_valid_structured_data(string $path): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);
        $this->assertNotEmpty($blocks[1]);
        foreach ($blocks[1] as $json) {
            $this->assertSame('https://schema.org', json_decode($json, true, flags: JSON_THROW_ON_ERROR)['@context']);
        }
        $this->assertDoesNotMatchRegularExpression('/\{\{|@(if|foreach|endif|include|php)\b/', $html);

        // Every local file the page refers to must exist.
        preg_match_all('#http://localhost(?::\d+)?/(assets/[\w/.-]+)#', $html, $files);
        foreach (array_unique($files[1]) as $file) {
            $this->assertFileExists(public_path($file));
        }
    }

    public function test_old_addresses_redirect_and_unknown_ones_give_404(): void
    {
        $this->get('/index.html')->assertMovedPermanently();
        $this->get('/products')->assertRedirect('/products.html');
        $this->get('/no/such/page')->assertNotFound()->assertSee('Page not found');
        $this->get('/sitemap.xml')->assertOk()->assertSee('products.html</loc>', false);
    }

    public function test_hidden_products_disappear_everywhere(): void
    {
        Product::where('slug', 'gown')->update(['is_active' => false]);

        foreach (['/', '/products.html', '/industries.html', '/wholesale.html', '/contact.html'] as $path) {
            $this->app->forgetScopedInstances();
            $this->get($path)->assertOk()->assertDontSee('Non-woven Gown')->assertDontSee('#gowns');
        }
    }

    public function test_settings_change_contact_details_on_the_site(): void
    {
        app(Site::class)->save(['phone' => '+94 11 000 1111', 'whatsapp' => '+94 77 222 3333']);

        $this->get('/contact.html')->assertSee('tel:+94110001111', false)->assertSee('https://wa.me/94772223333', false)
            ->assertDontSee('083 2859')->assertDontSee('94716943886');
    }

    public function test_quote_link_preselects_products(): void
    {
        $html = $this->get('/contact.html?product=gown,apron')->getContent();
        $this->assertSame(2, preg_match_all('/name="products\[\]"[^>]*\schecked/', $html));
    }

    public function test_seeding_again_keeps_edits(): void
    {
        Category::where('slug', 'masks')->update(['name' => 'Edited']);
        $this->seed();
        $this->assertSame(5, Category::count());
        $this->assertDatabaseHas('categories', ['name' => 'Edited']);
    }
}
