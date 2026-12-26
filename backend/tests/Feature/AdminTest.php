<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private string $public;

    protected function setUp(): void
    {
        parent::setUp();
        // Uploads go to a throwaway folder, with only the stylesheet files the layouts need.
        $this->public = sys_get_temp_dir().'/supra-test-'.Str::random(10);
        foreach (['assets/css/admin.css', 'assets/css/style.css', 'assets/js/main.js'] as $file) {
            File::ensureDirectoryExists(dirname("$this->public/$file"));
            File::copy(base_path("public/$file"), "$this->public/$file");
        }
        $this->app->usePublicPath($this->public);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->public);
        parent::tearDown();
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }

    private function product(array $override = []): array
    {
        return $override + [
            'name' => 'Arm Sleeve', 'slug' => 'arm-sleeve', 'category_id' => Category::first()->id, 'description' => 'Covers arms.',
            'features' => "Elastic\n\nLight", 'specs' => "Material: PE\nRatio: 1:2", 'colours' => ['Blue', 'Green'], 'material' => 'PE',
            'sort' => 50, 'is_active' => '1',
        ];
    }

    public function test_every_admin_page_loads(): void
    {
        $user = $this->admin();
        $quote = Quote::create(['name' => 'A', 'email' => 'a@example.com', 'phone' => '0771234567', 'products' => ['Hairnet']]);
        $quote->notes()->create(['body' => 'Called', 'user_id' => $user->id]);
        $pages = ['', 'account', 'quotes', "quotes/$quote->id", 'products', 'products/create', 'products/'.Product::first()->id.'/edit', 'categories',
            'categories/create', 'categories/'.Category::first()->id.'/edit', 'faqs', 'faqs/create', 'faqs/'.Faq::first()->id.'/edit', 'users',
            'users/create', "users/$user->id/edit", 'settings', 'quotes?q=SQ-00001&status=new&from=2020-01-01&to=2099-01-01'];
        foreach ($pages as $page) {
            $this->get("/admin/$page")->assertOk()->assertHeader('Cache-Control', 'no-store, private');
        }
        $this->get("/admin/quotes/$quote->id")->assertSee('https://wa.me/94771234567', false)->assertSee('Called');
    }

    public function test_guests_and_staff_are_kept_out(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/quotes/export')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->staff()->create());
        $quote = Quote::create(['name' => 'A', 'email' => 'a@example.com']);
        $this->get('/admin')->assertOk();
        $this->put("/admin/quotes/$quote->id", ['status' => 'won'])->assertSessionHasNoErrors();
        foreach (['products', 'categories', 'faqs', 'users', 'settings'] as $page) {
            $this->get("/admin/$page")->assertForbidden();
        }
        $this->delete("/admin/quotes/$quote->id")->assertForbidden();
        $this->post('/admin/users', [])->assertForbidden();
        $this->assertSame('won', $quote->fresh()->status);
    }

    public function test_product_can_be_added_edited_and_deleted_with_photo(): void
    {
        $this->admin();
        $this->post('/admin/products', $this->product(['photo' => UploadedFile::fake()->image('a.jpg', 1500, 1500)]))->assertSessionHasNoErrors();
        $product = Product::where('slug', 'arm-sleeve')->sole();
        $this->assertSame(['Elastic', 'Light'], $product->features);
        $this->assertSame(['label' => 'Ratio', 'value' => '1:2'], $product->specs[1]);
        foreach (['' => 1254, '-sm' => 720, '-xs' => 160] as $size => $width) {
            $this->assertSame($width, getimagesize(public_path($product->image.$size.'.webp'))[0]);
        }
        $this->app->forgetScopedInstances();
        $this->get('/products.html')->assertSee('id="arm-sleeve"', false)->assertSee('Blue / Green');

        $first = $product->image;
        $this->put("/admin/products/$product->id", $this->product(['slug' => 'changed', 'is_active' => null, 'photo' => UploadedFile::fake()->image('b.png', 300, 200)]))->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertSame('arm-sleeve', $product->slug);
        $this->assertFalse($product->is_active);
        $this->assertFileDoesNotExist(public_path($first.'.webp'));

        $this->delete("/admin/products/$product->id");
        $this->assertModelMissing($product);
        $this->assertFileDoesNotExist(public_path($product->image.'.webp'));
    }

    public function test_bad_product_input_is_rejected(): void
    {
        $this->admin();
        $this->post('/admin/products', $this->product(['photo' => UploadedFile::fake()->create('shell.php', 5, 'application/x-php')]))->assertSessionHasErrors('photo');
        $this->post('/admin/products', $this->product(['specs' => 'no colon']))->assertSessionHasErrors('specs');
        $this->post('/admin/products', $this->product(['slug' => 'gown']))->assertSessionHasErrors('slug');
        $this->assertSame(7, Product::count());
    }

    public function test_categories_and_faqs(): void
    {
        $this->admin();
        $this->delete('/admin/categories/'.Category::first()->id)->assertSessionHasErrors('category');
        $this->post('/admin/categories', ['name' => 'Sleeves', 'slug' => 'sleeves', 'label' => 'Sleeves', 'sort' => 60, 'home_sort' => 60])->assertSessionHasNoErrors();
        $this->delete('/admin/categories/'.Category::where('slug', 'sleeves')->sole()->id);
        $this->assertSame(5, Category::count());

        $this->post('/admin/faqs', ['question' => 'New one?', 'answer' => 'See <script>x</script> [here](javascript:alert(1)) **yes**', 'sort' => 1, 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->get('/wholesale.html')->assertSee('New one?')->assertSee('<strong>yes</strong>', false)
            ->assertDontSee('<script>x', false)->assertDontSee('href="javascript', false);
    }

    public function test_settings_and_catalogue_upload(): void
    {
        $this->admin();
        $defaults = collect(config('supra.defaults'))->except('catalogue_path', 'send_acknowledgement')->all();
        $this->put('/admin/settings', ['phone' => '0750832859'] + $defaults)->assertSessionHasErrors('phone');
        $this->put('/admin/settings', $defaults + ['catalogue' => UploadedFile::fake()->createWithContent('c.pdf', "%PDF-1.4\n%%EOF")])->assertSessionHasNoErrors();
        $this->app->forgetScopedInstances();
        $path = app(Site::class)->get('catalogue_path');
        $this->assertStringStartsWith('uploads/docs/', $path);
        $this->assertFileExists(public_path($path));
        $this->assertSame('0', app(Site::class)->get('send_acknowledgement'));
        $this->post('/admin/settings/test-mail')->assertSessionHasNoErrors()->assertSessionHas('status');
    }

    public function test_export_is_filtered_and_safe_for_spreadsheets(): void
    {
        $this->admin();
        Quote::create(['name' => '=HYPERLINK("http://x")', 'email' => 'a@example.com', 'status' => 'new']);
        Quote::create(['name' => 'Hidden', 'email' => 'b@example.com', 'status' => 'lost']);
        $csv = $this->get('/admin/quotes/export?status=new')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('Hidden', $csv);
    }

    public function test_an_administrator_always_remains(): void
    {
        $me = $this->admin();
        $this->delete("/admin/users/$me->id")->assertSessionHasErrors('user');
        $this->put("/admin/users/$me->id", ['name' => 'Me', 'email' => $me->email, 'role' => 'staff'])->assertSessionHasErrors('role');
        $this->assertTrue($me->fresh()->isAdmin());
        $this->post('/admin/users', ['name' => 'S', 'email' => 's@example.com', 'role' => 'staff', 'password' => 'longenough1', 'password_confirmation' => 'longenough1'])->assertSessionHasNoErrors();
        $this->assertFalse(User::where('email', 's@example.com')->sole()->isAdmin());
    }
}
