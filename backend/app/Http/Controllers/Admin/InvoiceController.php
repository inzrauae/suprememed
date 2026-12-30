<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Quote;
use App\Support\ProductOptions;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    public function index()
    {
        return view('admin.invoices.index', ['invoices' => Invoice::latest('id')->paginate(20)]);
    }

    /** Starts from what the customer asked for; prices and quantities are left for the team. */
    public function create(Request $request)
    {
        $quote = Quote::find($request->query("quote"));
        $options = ProductOptions::all();
        $packs = array_column($options['products'], 'pack', 'name');
        $invoice = new Invoice([
            'issued_on' => today(),
            'delivery_on' => today(),
            'customer_name' => $quote?->company ?: $quote?->name,
            'customer_address' => $quote?->country,
            'customer_phone' => $quote?->phone,
            'vat_rate' => config('supra.document.vat_rate'),
            'payment_terms' => config('supra.document.payment_terms'),
            'items' => array_map(fn ($name) => ['description' => $name, 'pack' => $packs[$name] ?? ''], ($quote?->products ?? [])),
        ]);

        return view('admin.invoices.form', compact('quote', 'invoice', 'options'));
    }

    public function store(Request $request)
    {
        $request->validate(['quote_id' => ['nullable', 'exists:quotes,id']]);
        $invoice = new Invoice($this->validated($request));
        $invoice->quote_id = $request->input('quote_id');
        $invoice->user_id = $request->user()->id;
        $invoice->save();

        return redirect()->route('admin.invoices.show', $invoice)->with('status', 'Invoice '.$invoice->number().' created.');
    }

    public function show(Invoice $invoice)
    {
        return view('admin.invoices.show', ['invoice' => $invoice->load('quote', 'user')]);
    }

    public function edit(Invoice $invoice)
    {
        return view('admin.invoices.form', ['quote' => $invoice->quote, 'invoice' => $invoice, 'options' => ProductOptions::all()]);
    }

    public function update(Request $request, Invoice $invoice)
    {
        $invoice->update($this->validated($request, $invoice));

        return redirect()->route('admin.invoices.show', $invoice)->with('status', 'Invoice saved.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();

        return redirect()->route('admin.invoices.index')->with('status', $invoice->number().' deleted.');
    }

    private function validated(Request $request, ?Invoice $invoice = null): array
    {
        // Removed rows leave gaps; renumber so error messages name the right line.
        $request->merge(['items' => array_values((array) $request->input('items'))]);
        $data = $request->validate([
            'invoice_number' => ['nullable', 'string', 'max:60', Rule::unique('invoices')->ignore($invoice)],
            'issued_on' => ['required', 'date'],
            'delivery_on' => ['nullable', 'date'],
            'po_number' => ['nullable', 'string', 'max:100'],
            'place_of_supply' => ['nullable', 'string', 'max:500'],
            'customer_name' => ['required', 'string', 'max:190'],
            'customer_tin' => ['nullable', 'string', 'max:60'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'customer_phone' => ['nullable', 'string', 'max:60'],
            'currency' => ['required', Rule::in(array_keys(Invoice::CURRENCIES))],
            'vat_rate' => ['required', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'payment_terms' => ['nullable', 'string', 'max:190'],
            'delivery' => ['nullable', 'string', 'max:190'],
            'notes' => ['nullable', 'string', 'max:3000'],
            'items' => ['required', 'array', 'max:50'],
            'items.*.description' => ['required', 'string', 'max:190'],
            'items.*.pack' => ['nullable', 'string', 'max:40'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:100000000'],
            'items.*.price' => ['required', 'numeric', 'min:0', 'max:10000000', 'decimal:0,2'],
        ], [
            'invoice_number.unique' => 'Another invoice already uses this number.',
            'items.required' => 'Add at least one item.',
            'items.*.description.required' => 'Item :position needs a description.',
            'items.*.qty.*' => 'Item :position needs a whole-number quantity of 1 or more.',
            'items.*.price.*' => 'Item :position needs a unit price with at most two decimals.',
        ]);
        $data['items'] = array_values(array_map(fn ($i) => [
            'description' => $i['description'], 'pack' => $i['pack'] ?? '', 'qty' => (int) $i['qty'], 'price' => (float) $i['price'],
        ], $data['items']));

        // Left blank: a new invoice is numbered automatically, an existing one keeps its number.
        if (blank($data['invoice_number'] ?? null)) {
            unset($data['invoice_number']);
        }

        return $data;
    }
}
