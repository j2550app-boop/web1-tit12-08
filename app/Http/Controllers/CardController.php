<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->hasAny(['to', 'from', 'wish'])) {
            $validated = $request->validate([
                'to' => ['required', 'string', 'max:255'],
                'from' => ['required', 'string', 'max:255'],
                'wish' => ['required', 'string', 'max:1000'],
            ]);

            return redirect()->route('card.show', [
                'to' => $validated['to'],
                'from' => $validated['from'],
                'wish' => $validated['wish'],
            ]);
        }

        return view('card.index');
    }

    public function show(Request $request, string $to, string $from, string $wish)
    {
        return view('card.show', compact('to', 'from', 'wish'));
    }
}
