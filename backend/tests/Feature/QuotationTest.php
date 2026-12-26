<?php

namespace Tests\Feature;

use App\Models\Quotation;
use App\Models\Quote;
use App\Models\User;
use App\Support\Words;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotationTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function data(array $override = []): array
    {
        return $override + [
            'issued_on' => '2026-12-26', 'valid_until' => '2027-01-25', 'customer_name' => 'Example Hospital', 'customer_tin' => '123',
            'currency' => 'LKR', 'vat_rate' => '18', 'payment_terms' => '30 days Credit',
            'items' => [
                7 => ['description' => 'Disposable Hair Caps', 'pack' => '100', 'qty' => '10000', 'price' => '5.50'],
                9 => ['description' => 'Poly Seal Bag', 'pack' => '100', 'qty' => '5000', 'price' => '11'],
                12 => ['description' => 'Surgical Gloves', 'pack' => '', 'qty' => '3000', 'price' => '17.50'],
            ],
        ];
    }

    public function test_quotation_is_created_from_a_request_edited_and_deleted(): void
    {
        $this->actingAs(User::factory()->create());
        $quote = Quote::create(['name' => 'Buyer', 'company' => 'Example Hospital', 'email' => 'a@example.com', 'products' => ['Hairnet']]);

        $this->get("/admin/quotes/$quote->id")->assertOk()->assertSee('Create quotation');
        $this->get("/admin/quotes/$quote->id/quotations/create")->assertOk()->assertSee('value="Hairnet"', false)->assertSee('Example Hospital');
        $this->post("/admin/quotes/$quote->id/quotations", $this->data())->assertSessionHasNoErrors();

        $quotation = Quotation::sole();
        $this->assertSame('quoted', $quote->fresh()->status);
        // The figures on the company's sample tax invoice.
        $this->assertSame([16250000, 2925000, 19175000], [$quotation->subtotalCents(), $quotation->vatCents(), $quotation->totalCents()]);
        $this->get("/admin/quotations/$quotation->id")->assertOk()->assertSee($quotation->number())->assertSee('191,750.00')
            ->assertSee('One Hundred Ninety One Thousand Seven Hundred Fifty only');
        $this->get("/admin/quotes/$quote->id")->assertSee($quotation->number());

        $this->get("/admin/quotations/$quotation->id/edit")->assertOk()->assertSee('Surgical Gloves');
        $this->put("/admin/quotations/$quotation->id", $this->data(['vat_rate' => '0', 'currency' => 'USD']))->assertSessionHasNoErrors();
        $this->assertSame(16250000, $quotation->fresh()->totalCents());
        $this->delete("/admin/quotations/$quotation->id")->assertRedirect("/admin/quotes/$quote->id");
        $this->assertSame(0, Quotation::count());
    }

    public function test_bad_input_is_rejected_and_kept_in_the_form(): void
    {
        $this->actingAs(User::factory()->create());
        $quote = Quote::create(['name' => 'Buyer', 'email' => 'a@example.com', 'status' => 'won']);
        $create = "/admin/quotes/$quote->id/quotations/create";
        $this->from($create)->post("/admin/quotes/$quote->id/quotations", $this->data([
            'valid_until' => '2026-01-01', 'items' => [5 => ['description' => 'Kept item', 'qty' => '0', 'price' => '1.234']],
        ]))->assertRedirect($create)->assertSessionHasErrors(['valid_until', 'items.0.qty' => 'Item 1 needs a whole-number quantity of 1 or more.', 'items.0.price']);
        $this->get($create)->assertOk()->assertSee('Kept item');
        $this->post("/admin/quotes/$quote->id/quotations", $this->data(['items' => []]))->assertSessionHasErrors('items');
        $this->assertSame(0, Quotation::count());

        $this->post("/admin/quotes/$quote->id/quotations", $this->data())->assertSessionHasNoErrors();
        $this->assertSame('won', $quote->fresh()->status);
    }

    public function test_guests_are_kept_out_and_staff_cannot_delete(): void
    {
        $quote = Quote::create(['name' => 'Buyer', 'email' => 'a@example.com']);
        $this->get("/admin/quotes/$quote->id/quotations/create")->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->staff()->create());
        $this->post("/admin/quotes/$quote->id/quotations", $this->data())->assertSessionHasNoErrors();
        $id = Quotation::sole()->id;
        $this->get("/admin/quotations/$id")->assertOk();
        $this->delete("/admin/quotations/$id")->assertForbidden();
    }

    public function test_amounts_in_words(): void
    {
        $this->assertSame('Zero only', Words::money(0));
        $this->assertSame('One Million Two Thousand Fifteen and Cents Forty Five only', Words::money(100201545));
    }
}
