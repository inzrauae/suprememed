<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    private function data(array $override = []): array
    {
        return $override + ['title' => 'Choosing "gloves" & masks', 'body' => "# Intro\n\nSee [products](products.html) and [us](https://example.com).\n\n<script>alert(1)</script>",
            'published_on' => today()->format('Y-m-d'), 'is_published' => '1'];
    }

    private function freshGet(string $url)
    {
        $this->app->forgetScopedInstances();

        return $this->get($url);
    }

    public function test_post_is_written_published_and_deleted(): void
    {
        $this->get('/blog.html')->assertOk()->assertSee('no articles here yet');
        $this->freshGet('/')->assertDontSee('blog.html');
        $this->actingAs(User::factory()->create());
        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/posts/create')->assertOk();
        $this->post('/admin/posts', $this->data())->assertSessionHasNoErrors();
        $this->post('/admin/posts', $this->data())->assertSessionHasNoErrors();
        [$post, $twin] = Post::orderBy('id')->get()->all();
        $this->assertSame(['choosing-gloves-masks', 'choosing-gloves-masks-2'], [$post->slug, $twin->slug]);
        $this->assertStringStartsWith('Intro See products and us.', $post->excerpt);
        $this->get("/admin/posts/$post->id/edit")->assertOk()->assertSee('View on site');

        auth()->logout();
        $this->flushSession();
        $html = $this->freshGet('/blog/'.$post->slug)->assertOk()->assertSee('<h2>Intro</h2>', false)
            ->assertSee('href="'.url('products.html').'"', false)->assertSee('href="https://example.com"', false)
            ->assertDontSee('<script>alert', false)->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);
        $types = array_map(fn ($j) => json_decode($j, true, flags: JSON_THROW_ON_ERROR)['@type'], $blocks[1]);
        $this->assertContains('BlogPosting', $types);
        $this->freshGet('/')->assertSee('blog.html');
        $this->freshGet('/blog.html')->assertSee($post->path());
        $this->get('/sitemap.xml')->assertSee($post->path().'</loc>', false);
        $this->get('/blog')->assertRedirect('/blog.html');

        $this->actingAs(User::factory()->create());
        $this->delete("/admin/posts/$post->id")->assertRedirect('/admin/posts');
        $this->get('/blog/'.$post->slug)->assertNotFound();
    }

    public function test_drafts_and_scheduled_posts_are_hidden_from_visitors(): void
    {
        $admin = User::factory()->create();
        $this->actingAs($admin);
        $this->post('/admin/posts', $this->data(['title' => 'Draft one', 'is_published' => '0']));
        $this->post('/admin/posts', $this->data(['title' => 'Later one', 'published_on' => today()->addDays(2)->format('Y-m-d')]));
        $this->freshGet('/blog/draft-one')->assertOk()->assertSee('only administrators can see this page');

        auth()->logout();
        $this->flushSession();
        foreach (['draft-one', 'later-one'] as $slug) {
            $this->freshGet("/blog/$slug")->assertNotFound();
        }
        $this->freshGet('/blog.html')->assertDontSee('Draft one')->assertDontSee('Later one');
        $this->get('/sitemap.xml')->assertDontSee('/blog', false);
        $this->travel(2)->days();
        $this->freshGet('/blog/later-one')->assertOk();
        $this->freshGet('/blog/draft-one')->assertNotFound();
    }

    public function test_cover_photo_and_access_rules(): void
    {
        $public = sys_get_temp_dir().'/supra-blog-'.uniqid();
        foreach (['assets/css/admin.css', 'assets/css/style.css', 'assets/js/main.js'] as $file) {
            File::ensureDirectoryExists(dirname("$public/$file"));
            File::copy(base_path("public/$file"), "$public/$file");
        }
        $this->app->usePublicPath($public);
        try {
            $this->get('/admin/posts')->assertRedirect('/admin/login');
            $this->actingAs(User::factory()->staff()->create());
            $this->get('/admin/posts')->assertForbidden();

            $this->flushSession();
            $this->actingAs(User::factory()->create());
            $this->post('/admin/posts', $this->data(['title' => '', 'photo' => UploadedFile::fake()->create('x.pdf', 5)]))->assertSessionHasErrors(['title', 'photo']);
            $this->post('/admin/posts', $this->data(['photo' => UploadedFile::fake()->image('cover.jpg', 1600, 900)]))->assertSessionHasNoErrors();
            $post = Post::sole();
            $this->assertFileExists("$public/$post->image.webp");
            $this->get('/'.$post->path())->assertSee($post->image.'.webp', false);
            $this->put("/admin/posts/$post->id", $this->data(['remove_photo' => '1']))->assertSessionHasNoErrors();
            $this->assertNull($post->fresh()->image);
            $this->assertFileDoesNotExist("$public/$post->image.webp");
        } finally {
            File::deleteDirectory($public);
        }
    }
}
