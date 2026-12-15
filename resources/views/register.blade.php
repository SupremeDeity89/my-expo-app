@extends('layouts.base')
@section('title', 'Create account · Flashcards')

@section('content')
    <main class="auth">
    <section class="sheet">
        <div class="sheet-head">
            <h1>Create your account</h1>
            <p>One account for the website and the mobile app.</p>
        </div>
        <div class="sheet-body">
            <form method="POST" action="{{ route('register.store') }}"
                  onsubmit="var b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Creating account…';">
                @csrf

                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>
                @error('name') <p class="field-error">{{ $message }}</p> @enderror

                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                @error('email') <p class="field-error">{{ $message }}</p> @enderror

                <label for="password">Password (8+ characters)</label>
                <input id="password" type="password" name="password" autocomplete="new-password" required>
                @error('password') <p class="field-error">{{ $message }}</p> @enderror

                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>

                <button type="submit" class="btn-block">Create account</button>
            </form>
            <p class="alt">Already registered? <a href="{{ route('login') }}">Log in</a></p>
        </div>
    </section>
</main>
@endsection