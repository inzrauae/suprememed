<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Quote;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuoteController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);

        return view('admin.quotes.index', [
            'quotes' => Quote::filter($filters)->latest()->latest('id')->paginate(25)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function show(Quote $quote)
    {
        return view('admin.quotes.show', ['quote' => $quote->load('notes.user', 'quotations')]);
    }

    public function update(Request $request, Quote $quote)
    {
        $quote->update($request->validate(['status' => ['required', Rule::in(array_keys(Quote::STATUSES))]]));

        return back()->with('status', 'Status updated.');
    }

    public function note(Request $request, Quote $quote)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);
        $quote->notes()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('status', 'Note added.');
    }

    public function destroy(Quote $quote)
    {
        // Invoices are tax records, so a request that has one is kept.
        if ($invoice = Invoice::where('quote_id', $quote->id)->first()) {
            return back()->withErrors(['quote' => 'This request cannot be deleted because invoice '.$invoice->number().' was made from it.']);
        }
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('status', $quote->reference().' deleted.');
    }

    public function export(Request $request)
    {
        $filters = $this->filters($request);

        return response()->streamDownload(function () use ($filters) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // so Excel reads UTF-8
            $this->row($out, ['Reference', 'Received', 'Status', 'Channel', 'Name', 'Company', 'Email', 'Phone', 'Country', 'Products', 'Quantity', 'Message']);
            foreach (Quote::filter($filters)->lazyByIdDesc(200) as $q) {
                $this->row($out, [
                    $q->reference(), $q->created_at->format('Y-m-d H:i'), Quote::STATUSES[$q->status] ?? $q->status, $q->channel, $q->name,
                    $q->company, $q->email, $q->phone, $q->country, implode(', ', $q->products), $q->quantity, $q->message,
                ]);
            }
            fclose($out);
        }, 'supra-quotes-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function row($out, array $cells): void
    {
        // Visitors write these values: a leading quote stops spreadsheets running them as formulas.
        fputcsv($out, array_map(fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : (string) $v, $cells), ',', '"', '');
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Quote::STATUSES))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);
    }
}
