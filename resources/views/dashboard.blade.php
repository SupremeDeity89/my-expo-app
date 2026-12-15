@extends('layouts.base')
@section('title', 'Dashboard · Flashcards')

@section('content')
<header class="topbar">
    <strong>Flashcards</strong>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <span>{{ auth()->user()->name }}</span>
        <button type="submit" class="btn-ghost btn-small">Log out</button>
    </form>
</header>

<div class="layout">
    <aside class="sheet">
        <div class="sheet-head">
            <h2>New card</h2>
            <p>Add it to an existing deck or start a new one.</p>
        </div>
        <div class="sheet-body">
            <form method="POST" action="{{ route('flashcards.store') }}"
                  onsubmit="var b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Saving…';">
                @csrf

                <label for="deck">Deck</label>
                <input id="deck" name="deck" value="{{ old('deck') }}" maxlength="80" list="deck-list" required>
                <datalist id="deck-list">
                    @foreach ($decks->keys() as $name)
                        <option value="{{ $name }}">
                    @endforeach
                </datalist>
                @error('deck') <p class="field-error">{{ $message }}</p> @enderror

                <label for="question">Question</label>
                <textarea id="question" name="question" maxlength="1000" required>{{ old('question') }}</textarea>
                @error('question') <p class="field-error">{{ $message }}</p> @enderror

                <label for="answer">Answer</label>
                <textarea id="answer" name="answer" maxlength="2000" required>{{ old('answer') }}</textarea>
                @error('answer') <p class="field-error">{{ $message }}</p> @enderror

                <button type="submit" class="btn-block">Save card</button>
            </form>
        </div>
    </aside>

    <main>
        @if (session('status'))
            <div class="notice" role="status">{{ session('status') }}</div>
        @endif

        <h1>Your decks</h1>
        <p class="summary">{{ $mastered }} of {{ $total }} {{ Str::plural('card', $total) }} mastered.</p>

        @forelse ($decks as $name => $cards)
            <section class="deck">
                <div class="deck-tab">{{ $name }}<span>{{ $cards->where('is_mastered', true)->count() }}/{{ $cards->count() }}</span></div>
                <div class="deck-cards">
                    @foreach ($cards as $card)
                        <article class="card {{ $card->is_mastered ? 'done' : '' }}">
                            <p class="q">{{ $card->question }}</p>
                            <p class="a">{{ $card->answer }}</p>
                            <div class="actions">
                                <form method="POST" action="{{ route('flashcards.update', $card) }}"
                                      onsubmit="this.querySelector('button').disabled=true;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn-ghost btn-small">
                                        {{ $card->is_mastered ? 'Mark as learning' : 'Mark mastered' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('flashcards.destroy', $card) }}"
                                      onsubmit="this.querySelector('button').disabled=true;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger btn-small">Delete</button>
                                </form>
                                @if ($card->is_mastered) <span class="badge">Mastered</span> @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="sheet"><div class="empty">No cards yet. Add your first one on the left.</div></div>
        @endforelse
    </main>
</div>
@endsection