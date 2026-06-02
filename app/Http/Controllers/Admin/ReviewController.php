<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(['user', 'tutor'])
            ->when($request->search, function ($q) use ($request) {
                $q->whereHas('user', fn($u) =>
                    $u->where('name', 'like', '%' . $request->search . '%')
                )->orWhereHas('tutor', fn($t) =>
                    $t->where('name', 'like', '%' . $request->search . '%')
                );
            })
            ->when($request->rating, fn($q) =>
                $q->where('rating', $request->rating)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.rating', compact('reviews'));
    }

    public function destroy($id)
    {
        Review::findOrFail($id)->delete();

        return redirect()->route('admin.rating');
    }
}
