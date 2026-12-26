<?php

namespace Tests\Feature;

use App\Mail\QuoteAcknowledgement;
use App\Mail\QuoteReceived;
use App\Models\Quote;
use App\Support\Site;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class QuoteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private array $form = ['name' => 'Nimal', 'email' => 'buyer@example.com', 'company' => 'Clinic', 'products' => ['gown', 'made-up'], 'message' => 'Blue', 'via' => 'website'];

    public function test_request_is_saved_and_emailed(): void
    {
        Mail::fake();
        $this->postJson('/quote', $this->form)->assertCreated()->assertJsonFragment(['message' => 'Thank you. Your request has been sent (reference SQ-00001). Our sales team will reply by email.']);

        $quote = Quote::sole();
        $this->assertSame(['Non-woven Gown'], $quote->products);
        $this->assertSame('new', $quote->status);
        $this->assertNotNull($quote->notified_at);
        Mail::assertSent(QuoteReceived::class, fn ($m) => $m->hasTo('info@suprememed.net') && $m->hasReplyTo('buyer@example.com'));
        Mail::assertSent(QuoteAcknowledgement::class, fn ($m) => $m->hasTo('buyer@example.com'));
    }

    public function test_emails_render_and_escape_visitor_input(): void
    {
        $quote = Quote::create(['name' => '<b>X</b>', 'email' => 'a@example.com', 'message' => '<script>alert(1)</script>']);
        (new QuoteReceived($quote))->assertDontSeeInHtml('<script>', false)->assertSeeInHtml('SQ-00001');
        (new QuoteAcknowledgement($quote))->assertDontSeeInHtml('X')->assertSeeInText('SQ-00001');
    }

    public function test_mail_failure_does_not_lose_the_request(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('smtp down'));
        $this->postJson('/quote', $this->form)->assertCreated();
        $this->assertNull(Quote::sole()->notified_at);
    }

    public function test_acknowledgement_can_be_switched_off(): void
    {
        Mail::fake();
        app(Site::class)->save(['send_acknowledgement' => '0']);
        $this->postJson('/quote', $this->form)->assertCreated();
        Mail::assertSent(QuoteReceived::class);
        Mail::assertNotSent(QuoteAcknowledgement::class);
    }

    public function test_invalid_requests_and_bots_are_not_saved(): void
    {
        Mail::fake();
        $this->postJson('/quote', ['name' => '', 'email' => 'nope'])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email']);
        $this->postJson('/quote', $this->form + ['website' => 'http://spam.test'])->assertCreated();
        $this->assertSame(0, Quote::count());
        Mail::assertNothingSent();
    }

    public function test_form_works_without_javascript(): void
    {
        Mail::fake();
        $this->from('/contact.html')->followingRedirects()->post('/quote', $this->form)->assertOk()->assertSee('reference SQ-00001');
        $this->assertStringStartsWith('https://wa.me/94716943886?text=', $this->post('/quote', ['via' => 'whatsapp'] + $this->form)->headers->get('Location'));
        $this->assertSame('whatsapp', Quote::latest('id')->first()->channel);
    }

    public function test_sending_is_rate_limited(): void
    {
        Mail::fake();
        foreach (range(1, 5) as $i) {
            $this->postJson('/quote', $this->form)->assertCreated();
        }
        $this->postJson('/quote', $this->form)->assertTooManyRequests();
    }
}
