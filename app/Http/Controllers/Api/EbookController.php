<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ebook;

class EbookController extends Controller
{
    public function index()
    {
        $ebooks = Ebook::all();

        return response()->json([
            'status' => 'success',
            'data' => $ebooks,
        ]);
    }
}
