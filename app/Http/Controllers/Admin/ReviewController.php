<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with([
            'booking.student',
            'booking.schedule.tutor'
        ])
        ->latest()
        ->paginate(10);

        return view('admin.rating', compact('reviews'));
    }

    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        $review->delete();

        return redirect()
            ->back()
            ->with('success', 'Review berhasil dihapus');
    }
}
