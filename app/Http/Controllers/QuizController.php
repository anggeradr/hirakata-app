<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CharacterGroup;
use App\Models\Character;
use App\Models\QuizResult;

class QuizController extends Controller
{
    public function index(Request $request, $type)
    {
        if (!in_array($type, ['hiragana', 'katakana'])) {
            abort(404);
        }

        $slugs = $request->input('groups', []);

        if (empty($slugs)) {
            return redirect("/select/{$type}")->with('error', 'Pilih minimal satu grup!');
        }

        $characters = Character::whereHas('group', function($q) use ($type, $slugs) {
                $q->where('type', $type)->whereIn('slug', $slugs);
            })
            ->with('group')
            ->get()
            ->shuffle();

        // Buat pilihan jawaban (4 opsi)
        $allCharacters = Character::whereHas('group', function($q) use ($type) {
                $q->where('type', $type);
            })->get();

        $questions = $characters->map(function($char) use ($allCharacters) {
            $wrong = $allCharacters->where('id', '!=', $char->id)
                        ->random(3)
                        ->pluck('romaji')
                        ->toArray();

            $options = array_merge($wrong, [$char->romaji]);
            shuffle($options);

            return [
                'id'        => $char->id,
                'character' => $char->character,
                'answer'    => $char->romaji,
                'options'   => $options,
            ];
        })->values()->toArray();

        return view('quiz', compact('questions', 'type', 'slugs'));
    }

    public function result(Request $request, $type)
{
    $answers   = $request->input('answers', []);
    $questions = json_decode(html_entity_decode($request->input('questions', '[]')), true);
    $slugs     = json_decode($request->input('slugs', '[]'), true);

    // debug sementara, hapus setelah berhasil
    // dd($questions);

    $correct = 0;
    $wrong   = 0;
    $details = [];

    foreach ($questions as $q) {
        $userAnswer = $answers[$q['id']] ?? null;
        $isCorrect  = $userAnswer === $q['answer'];
        $isCorrect ? $correct++ : $wrong++;

        $details[] = [
            'character'   => $q['character'],
            'answer'      => $q['answer'],
            'user_answer' => $userAnswer,
            'correct'     => $isCorrect,
        ];
    }

    QuizResult::create([
        'type'        => $type,
        'group_slugs' => $slugs,
        'total'       => count($questions),
        'correct'     => $correct,
        'wrong'       => $wrong,
    ]);

    return view('quiz_result', compact('details', 'correct', 'wrong', 'type', 'slugs'));
}

public function typing(Request $request, $type)
{
    if (!in_array($type, ['hiragana', 'katakana'])) {
        abort(404);
    }

    $slugs = $request->input('groups', []);

    if (empty($slugs)) {
        return redirect("/select/{$type}")->with('error', 'Pilih minimal satu grup!');
    }

    $characters = Character::whereHas('group', function($q) use ($type, $slugs) {
            $q->where('type', $type)->whereIn('slug', $slugs);
        })
        ->with('group')
        ->get()
        ->shuffle();

    $questions = $characters->map(function($char) {
        return [
            'id'        => $char->id,
            'character' => $char->character,
            'answer'    => $char->romaji,
        ];
    })->values()->toArray();

    return view('quiz_typing', compact('questions', 'type', 'slugs'));
}

public function typingResult(Request $request, $type)
{
    $answers   = $request->input('answers', []);
    $questions = json_decode(html_entity_decode($request->input('questions', '[]')), true);
    $slugs     = json_decode($request->input('slugs', '[]'), true);

    $correct = 0;
    $wrong   = 0;
    $details = [];

    foreach ($questions as $q) {
        $userAnswer = strtolower(trim($answers[$q['id']] ?? ''));
        $isCorrect  = $userAnswer === $q['answer'];
        $isCorrect ? $correct++ : $wrong++;

        $details[] = [
            'character'   => $q['character'],
            'answer'      => $q['answer'],
            'user_answer' => $userAnswer,
            'correct'     => $isCorrect,
        ];
    }

    QuizResult::create([
        'type'        => $type,
        'group_slugs' => $slugs,
        'total'       => count($questions),
        'correct'     => $correct,
        'wrong'       => $wrong,
    ]);

    return view('quiz_typing_result', compact('details', 'correct', 'wrong', 'type', 'slugs'));
}

public function race(Request $request, $type)
{
    if (!in_array($type, ['hiragana', 'katakana'])) {
        abort(404);
    }

    $slugs = $request->input('groups', []);

    if (empty($slugs)) {
        return redirect("/select/{$type}")->with('error', 'Pilih minimal satu grup!');
    }

    $characters = Character::whereHas('group', function($q) use ($type, $slugs) {
            $q->where('type', $type)->whereIn('slug', $slugs);
        })
        ->get();

    // 10 sesi, tiap sesi 5-8 karakter random
    $questions = collect(range(0, 9))->map(function($index) use ($characters) {
    $count  = rand(5, 8);
    $picked = $characters->shuffle()->take($count);

    return [
        'id'           => $index,
        'word'         => $picked->pluck('character')->join(''),
        'word_romaji'  => $picked->pluck('romaji')->join(''),
        'word_meaning' => '',
    ];
})->values()->toArray();

    return view('quiz_race', compact('questions', 'type', 'slugs'));
}

public function raceResult(Request $request, $type)
{
    $answers   = $request->input('answers', []);
    $questions = json_decode(html_entity_decode($request->input('questions', '[]')), true);
    $slugs     = json_decode($request->input('slugs', '[]'), true);
    $totalTime = $request->input('total_time', 0);

    $correct = 0;
    $wrong   = 0;
    $details = [];

    foreach ($questions as $q) {
        $userAnswer = strtolower(trim($answers[$q['id']] ?? ''));
        $isCorrect  = $userAnswer === $q['word_romaji'];
        $isCorrect ? $correct++ : $wrong++;

        $details[] = [
            'character'   => $q['word'],
            'answer'      => $q['word_romaji'],
            'meaning'     => $q['word_meaning'],
            'user_answer' => $userAnswer,
            'correct'     => $isCorrect,
        ];
    }

    QuizResult::create([
        'type'        => $type,
        'group_slugs' => $slugs,
        'total'       => count($questions),
        'correct'     => $correct,
        'wrong'       => $wrong,
    ]);

    return view('quiz_race_result', compact('details', 'correct', 'wrong', 'type', 'slugs', 'totalTime'));
}
}