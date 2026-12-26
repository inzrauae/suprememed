<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Models\Quote;
use App\Support\ProductOptions;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuotationController extends Controller
{
    /** Starts from what the customer asked for; prices and quantities are left for the team. */
    public function create(Quote $quote)
    {
        $options = ProductOptions::all();
        $packs = array_column($options['products'], 'pack', 'name');
        $quotation = new Quotation([
            'issued_on' => today(),
            'valid_until' => today()->addDays(30),
            'customer_name' => $quote->company ?: $quote->name,
            'customer_address' => $quote->country,
            'customer_phone' => $quote->phone,
            'vat_rate' => config('supra.document.vat_rate'),
            'payment_terms' => config('supra.document.payment_terms'),
            'items' => array_map(fn ($name) => ['description' => $name, 'pack' => $packs[$name] ?? ''], $quote->products),
        ]);

        return view('admin.quotations.form', compact('quote', 'quotation', 'options'));
    }

    public function store(Request $request, Quote $quote)
    {
        $quotation = $quote->quotations()->make($this->validated($request));
        $quotation->user_id = $request->user()->id;
        $quotation->save();
        if (in_array($quote->status, ['new', 'contacted'], true)) {
            $quote->update(['status' => 'quoted']);
        }

        return redirect()->route('admin.quotations.show', $quotation)->with('status', 'Quotation '.$quotation->number().' created.');
    }

    public function show(Quotation $quotation)
    {
        return view('admin.quotations.show', ['quotation' => $quotation->load('quote', 'user')]);
    }

    public function edit(Quotation $quotation)
    {
        return view('admin.quotations.form', ['quote' => $quotation->quote, 'quotation' => $quotation, 'options' => ProductOptions::all()]);
    }

    public function update(Request $request, Quotation $quotation)
    {
        $quotation->update($this->validated($request));

        return redirect()->route('admin.quotations.show', $quotation)->with('status', 'Quotation saved.');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->delete();

        return redirect()->route('admin.quotes.show', $quotation->quote_id)->with('status', $quotation->number().' deleted.');
    }

    private function validated(Request $request): array
    {
        // Removed rows leave gaps; renumber so error messages name the right line.
        $request->merge(['items' => array_values((array) $request->input('items'))]);
        $data = $request->validate([
            'issued_on' => ['required', 'date'],
            'valid_until' => ['required', 'date', 'after_or_equal:issued_on'],
            'customer_name' => ['required', 'string', 'max:190'],
            'customer_tin' => ['nullable', 'string', 'max:60'],
            'customer_address' => ['nullable', 'string', 'max:500'],
            'customer_phone' => ['nullable', 'string', 'max:60'],
            'currency' => ['required', Rule::in(array_keys(Quotation::CURRENCIES))],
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
            'items.required' => 'Add at least one item.',
            'items.*.description.required' => 'Item :position needs a description.',
            'items.*.qty.*' => 'Item :position needs a whole-number quantity of 1 or more.',
            'items.*.price.*' => 'Item :position needs a unit price with at most two decimals.',
        ]);
        $data['items'] = array_values(array_map(fn ($i) => [
            'description' => $i['description'], 'pack' => $i['pack'] ?? '', 'qty' => (int) $i['qty'], 'price' => (float) $i['price'],
        ], $data['items']));

        return $data;
    }
}
