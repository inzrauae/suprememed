<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $counts = Quote::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $popular = Quote::where('status', '!=', 'spam')->where('created_at', '>=', now()->subDays(90))->pluck('products')
            ->flatten()->countBy()->sortDesc()->take(7);

        return view('admin.dashboard', [
            'counts' => $counts,
            'thisMonth' => Quote::where('status', '!=', 'spam')->where('created_at', '>=', now()->startOfMonth())->count(),
            'recent' => Quote::where('status', '!=', 'spam')->latest()->latest('id')->take(8)->get(),
            'popular' => $popular,
            'unsent' => Quote::whereNull('notified_at')->where('created_at', '>=', now()->subDays(30))->count(),
        ]);
    }
}
