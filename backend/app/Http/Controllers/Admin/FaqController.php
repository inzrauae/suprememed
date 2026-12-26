<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        return view('admin.faqs.index', ['faqs' => Faq::orderBy('sort')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.faqs.form', ['faq' => new Faq(['is_active' => true, 'sort' => (Faq::max('sort') ?? 0) + 10])]);
    }

    public function store(Request $request)
    {
        Faq::create($this->data($request));

        return redirect()->route('admin.faqs.index')->with('status', 'Question added.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->data($request));

        return redirect()->route('admin.faqs.index')->with('status', 'Question saved.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('status', 'Question deleted.');
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'question' => ['required', 'string', 'max:190'],
            'answer' => ['required', 'string', 'max:5000'],
            'sort' => ['required', 'integer', 'min:0', 'max:100000'],
        ]) + ['show_on_home' => $request->boolean('show_on_home'), 'is_active' => $request->boolean('is_active')];
    }
}
