<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function create(): View
    {
        return view('register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $lock = Cache::lock('register:'.sha1(Str::lower($data['email'])), 10);

        if (! $lock->get()) {
            return back()
                ->withErrors(['email' => 'Your registration is already being processed.'])
                ->onlyInput('name', 'email');
        }

        try {
            if (User::where('email', $data['email'])->exists()) {
                return back()
                    ->withErrors(['email' => 'This email is already registered.'])
                    ->onlyInput('name', 'email');
            }

            $user = User::create($data);
        } finally {
            $lock->release();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard'); // PRG
    }
}