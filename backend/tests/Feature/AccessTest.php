<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_logout_and_lockout(): void
    {
        $user = User::factory()->create();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'correct-horse-battery'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();

        foreach (range(1, 4) as $i) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        }
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'correct-horse-battery'])->assertTooManyRequests();
    }

    public function test_password_reset(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post('/admin/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status');
        $this->post('/admin/forgot-password', ['email' => $user->email])->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use ($user) {
            $this->get("/admin/reset-password/$n->token?email=$user->email")->assertOk();
            $this->post('/admin/reset-password', ['token' => $n->token, 'email' => $user->email, 'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass'])->assertRedirect('/admin/login');

            return true;
        });
        $this->assertTrue(Hash::check('brand-new-pass', $user->fresh()->password));
    }

    public function test_account_change_needs_current_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $data = ['name' => 'New', 'email' => $user->email, 'password' => 'brand-new-pass', 'password_confirmation' => 'brand-new-pass'];
        $this->put('/admin/account', $data + ['current_password' => 'wrong'])->assertSessionHasErrors('current_password');
        $this->put('/admin/account', $data + ['current_password' => 'correct-horse-battery'])->assertSessionHasNoErrors();
        $this->assertSame('New', $user->fresh()->name);
        $this->get('/admin/account')->assertOk();
    }

    public function test_installer_runs_once_with_the_right_token(): void
    {
        $this->get('/setup')->assertNotFound();

        config(['supra.setup_token' => 'secret-token']);
        $data = ['name' => 'Owner', 'email' => 'owner@example.com', 'password' => 'long-password', 'password_confirmation' => 'long-password'];
        $this->get('/setup')->assertOk();
        $this->post('/setup', $data + ['token' => 'wrong'])->assertSessionHasErrors('token');
        $this->assertSame(0, User::count());

        $this->post('/setup', $data + ['token' => 'secret-token'])->assertRedirect('/admin/login');
        $this->assertTrue(User::sole()->isAdmin());
        $this->assertSame(7, Product::count());

        $this->get('/setup')->assertNotFound();
        $this->post('/setup', $data + ['token' => 'secret-token'])->assertNotFound();
    }

    public function test_command_creates_administrator(): void
    {
        $this->artisan('supra:admin', ['email' => 'cli@example.com'])->expectsQuestion('Password (at least 10 characters)', 'long-password')->assertSuccessful();
        $this->assertTrue(User::sole()->isAdmin());
    }
}
