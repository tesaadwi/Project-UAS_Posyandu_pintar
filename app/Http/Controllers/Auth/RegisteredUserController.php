<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Balita;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        // VALIDASI
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:orangtua,kader'],

            // optional (khusus orang tua)
            'nama_anak' => ['nullable', 'string', 'max:255'],
            'tgl_lahir' => ['nullable', 'date'],
        ]);

        // BUAT USER
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // BUAT BALITA JIKA ORANG TUA
        if ($request->role === 'orangtua') {
            if ($request->nama_anak && $request->tgl_lahir) {
                Balita::create([
                    'user_id' => $user->id,
                    'nama' => $request->nama_anak,
                    'tanggal_lahir' => $request->tgl_lahir,
                    'jenis_kelamin' => $request->jenis_kelamin ?? 'L',
                    'nama_ortu' => $request->name,
                    'alamat' => $request->alamat ?? '-',
                ]);
            }
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}