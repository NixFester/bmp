<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        $donations = auth()->user()
            ->donations()
            ->with('campaign')
            ->orderByDesc('donated_at')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('history', compact('donations'));
    }
}
