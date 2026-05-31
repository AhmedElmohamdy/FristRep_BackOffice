<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with('user')
            ->when(request('status') == 'pending', fn($q) => $q->where('is_approved', false))
            ->when(request('status') == 'approved', fn($q) => $q->where('is_approved', true))
            ->latest()
            ->paginate(15);

        return view('Reviews.Index', compact('reviews'));
    }

    public function approve(string $id): RedirectResponse
    {
        Review::findOrFail($id)->update(['is_approved' => true]);

        return back()->with('success', 'Review approved!');
    }

    public function reject(string $id): RedirectResponse
    {
        Review::findOrFail($id)->delete();

        return back()->with('success', 'Review rejected!');
    }
}
