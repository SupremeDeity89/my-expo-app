<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flashcard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FlashcardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->flashcards()->latest('id');

        if ($request->filled('deck')) {
            $query->where('deck', $request->query('deck'));
        }

        return response()->json(['data' => $query->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'deck' => ['required', 'string', 'max:80'],
            'question' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string', 'max:2000'],
        ]);

        $card = $request->user()->flashcards()->create($data);

        return response()->json(['data' => $card->fresh()], 201);
    }

    public function show(Request $request, string $flashcard): JsonResponse
    {
        return response()->json(['data' => $this->owned($request, $flashcard)]);
    }

    public function update(Request $request, string $flashcard): JsonResponse
    {
        $card = $this->owned($request, $flashcard);

        $data = $request->validate([
            'deck' => ['sometimes', 'required', 'string', 'max:80'],
            'question' => ['sometimes', 'required', 'string', 'max:1000'],
            'answer' => ['sometimes', 'required', 'string', 'max:2000'],
            'is_mastered' => ['sometimes', 'required', 'boolean'],
        ]);

        $card->update($data);

        return response()->json(['data' => $card->fresh()]);
    }

    public function destroy(Request $request, string $flashcard): Response
    {
        $this->owned($request, $flashcard)->delete();

        return response()->noContent();
    }

    private function owned(Request $request, string $id): Flashcard
    {
        return $request->user()->flashcards()->findOrFail($id);
    }
}