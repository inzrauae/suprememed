<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_request_with_an_invoice_is_kept(): void
    {
        $this->actingAs(User::factory()->create());
        $quote = Quote::create(['name' => 'Buyer', 'email' => 'a@example.com']);
        $this->post('/admin/invoices', ['quote_id' => $quote->id, 'issued_on' => '2026-12-26', 'customer_name' => 'Buyer', 'currency' => 'LKR',
            'vat_rate' => 18, 'items' => [['description' => 'Caps', 'qty' => 1, 'price' => 1]]])->assertSessionHasNoErrors();
        $this->delete("/admin/quotes/$quote->id")->assertSessionHasErrors('quote');
        $this->assertModelExists($quote);

        $this->delete('/admin/invoices/'.Invoice::sole()->id);
        $this->delete("/admin/quotes/$quote->id")->assertSessionHasNoErrors();
        $this->assertModelMissing($quote);
    }

    public function test_invoice_generator_saves_calculates_and_prints(): void
    {
        $this->get('/admin/invoices')->assertRedirect('/admin/login');
        $this->actingAs(User::factory()->staff()->create());
        $this->get('/admin/invoices/create')->assertOk()->assertSee('P.O. number');
        $data = ['issued_on' => '2026-12-26', 'delivery_on' => '2026-12-25', 'po_number' => '14977',
            'place_of_supply' => 'Makumbura', 'customer_name' => 'Example Hospital', 'currency' => 'LKR',
            'vat_rate' => 18, 'items' => [['description' => 'Hair Caps', 'pack' => '100', 'qty' => 10000, 'price' => '5.50']]];
        $this->post('/admin/invoices', $data)->assertSessionHasNoErrors();
        $invoice = Invoice::sole();
        $this->assertSame(6490000, $invoice->totalCents());
        $this->get('/admin/invoices')->assertOk()->assertSee($invoice->number());
        $this->get('/admin/invoices/'.$invoice->id)->assertOk()->assertSee('TAX INVOICE')->assertSee('64,900.00')->assertSee('14977')->assertSee('Makumbura');
        $this->get('/admin/invoices/'.$invoice->id.'/edit')->assertOk();
        $this->put('/admin/invoices/'.$invoice->id, array_replace($data, ['vat_rate' => 0]))->assertSessionHasNoErrors();
        $this->assertSame(5500000, $invoice->fresh()->totalCents());
        $this->post('/admin/invoices', array_replace($data, ['items' => []]))->assertSessionHasErrors('items');
        $this->delete('/admin/invoices/'.$invoice->id)->assertForbidden();
    }
}
