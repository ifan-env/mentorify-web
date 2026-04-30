<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'tutor'])
            ->latest()
            ->paginate(10);

        return view('admin.rating', compact('reviews'));
    }
}