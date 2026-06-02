<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ebook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EbookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $query = Ebook::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('author', 'like', '%' . $search . '%');
            });
        }

        $ebooks = $query->orderBy('id', 'desc')->paginate(10);

        return view('admin.ebook', compact('ebooks', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'file' => 'required|mimes:pdf|max:10000',
        ]);

        $filePath = $request->file('file')->store('ebooks', 'public');

        Ebook::create([
            'title' => $request->title,
            'author' => $request->author,
            'file_path' => 'storage/' . $filePath,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Buku berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'file' => 'nullable|mimes:pdf|max:10000',
        ]);

        $ebook = Ebook::findOrFail($id);

        $data = [
            'title' => $request->title,
            'author' => $request->author,
        ];

        if ($request->hasFile('file')) {
            // hapus file lama
            if ($ebook->file_path) {
                $path = str_replace('storage/', '', $ebook->file_path);
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            // upload file baru
            $filePath = $request->file('file')->store('ebooks', 'public');
            $data['file_path'] = 'storage/' . $filePath;
        }

        $ebook->update($data);

        return back()->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        $ebook = Ebook::findOrFail($id);

        if ($ebook->file_path) {
            $path = str_replace('storage/', '', $ebook->file_path);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $ebook->delete();

        return back()->with('success', 'Buku berhasil dihapus');
    }
}
