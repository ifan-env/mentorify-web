<?php

namespace App\Http\Controllers;

use App\Models\Ebook;

class EbookController extends Controller
{
    public function index()
    {
        $ebooks = Ebook::latest()->paginate(10);

        return view('admin.ebook', compact('ebooks'));
    }
}
