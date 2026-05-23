<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CharacterGroup;

class LearningController extends Controller
{
    public function select($type)
    {
        if (!in_array($type, ['hiragana', 'katakana'])) {
            abort(404);
        }

        $groups = CharacterGroup::where('type', $type)
                    ->orderBy('order')
                    ->get();

        return view('select', compact('groups', 'type'));
    }

    public function learn(Request $request, $type)
    {
        if (!in_array($type, ['hiragana', 'katakana'])) {
            abort(404);
        }

        $slugs = $request->input('groups', []);

        if (empty($slugs)) {
            return redirect("/select/{$type}")->with('error', 'Pilih minimal satu grup!');
        }

        $groups = CharacterGroup::where('type', $type)
                    ->whereIn('slug', $slugs)
                    ->with(['characters' => function($q) {
                        $q->orderBy('order');
                    }])
                    ->orderBy('order')
                    ->get();

        return view('learn', compact('groups', 'type'));
    }
}