<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    //  TAMPIL DATA
    public function index(Request $request)
    {
        $users = User::with('role')
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna', compact('users'));
    }

    //  SIMPAN DATA (CREATE)
    public function store(Request $request)
    {
        $roleId = match($request->role_id) {
            'admin' => 1,
            'user' => 2,
            default => (int) $request->role_id
        };

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $roleId
        ]);

        return redirect()->route('admin.pengguna.index');
    }

    //  AMBIL DATA UNTUK EDIT
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    //  UPDATE DATA
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => (int) $request->role_id
        ]);

        return redirect()->route('admin.pengguna.index');
    }

    //  HAPUS DATA
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('admin.pengguna.index');
    }
}
