<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class KaderController extends Controller
{
    public function index()
    {
        $kader = User::where('role', 'kader')->latest()->get();

        return view('admin.kader.index', compact('kader'));
    }

    public function create()
    {
        return view('admin.kader.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'kader'
        ]);

        return redirect()->route('admin.kader.index')
        ->with('success', 'Kader berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kader = User::findOrFail($id);

        return view('admin.kader.edit', compact('kader'));
    }

    public function update(Request $request, $id)
    {
        $kader = User::findOrFail($id);

        $kader->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return redirect()->route('kader.index')->with('success', 'Data kader berhasil diupdate');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->route('kader.index')->with('success', 'Kader dihapus');
    }
}
