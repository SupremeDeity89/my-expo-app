<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class FlashcardController extends Controller
{
    public function index(Request $request): View
    {
        $cards = $request->user()->flashcards()->latest()->get();

        return view('dashboard', [
            'decks' => $cards->groupBy('deck'),
            'total' => $cards->count(),
            'mastered' => $cards->where('is_mastered', true)->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'deck' => ['required', 'string', 'max:80'],
            'question' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string', 'max:2000'],
        ]);

        // Not released on purpose: an identical card is rejected for 5 seconds.
        $lock = Cache::lock(
            'flashcard:store:'.$request->user()->id.':'.sha1(json_encode($data)),
            5
        );

        if (! $lock->get()) {
            return redirect()->route('dashboard')->with('status', 'That card was already saved.');
        }

        $request->user()->flashcards()->create($data);

        return redirect()->route('dashboard')->with('status', 'Card added.'); // PRG
    }

    public function update(Request $request, string $flashcard): RedirectResponse
    {
        $card = $request->user()->flashcards()->findOrFail($flashcard);
        $card->update(['is_mastered' => ! $card->is_mastered]);

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request, string $flashcard): RedirectResponse
    {
        $request->user()->flashcards()->findOrFail($flashcard)->delete();

        return redirect()->route('dashboard')->with('status', 'Card deleted.');
    }
}