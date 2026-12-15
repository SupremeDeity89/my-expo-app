@extends('layouts.base')
@section('title', 'Log in · Flashcards')

@section('content')
<main class="auth">
    <section class="sheet">
        <div class="sheet-head">
            <h1>Log in</h1>
            <p>Pick up your decks where you left off.</p>
        </div>
        <div class="sheet-body">
            <form method="POST" action="{{ route('login.store') }}"
                  onsubmit="var b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Logging in…';">
                @csrf

                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                @error('email') <p class="field-error">{{ $message }}</p> @enderror

                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror

                <button type="submit" class="btn-block">Log in</button>
            </form>
            <p class="alt">New here? <a href="{{ route('register') }}">Create an account</a></p>
        </div>
    </section>
</main>
@endsection