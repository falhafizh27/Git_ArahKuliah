<?php

namespace App\Http\Controllers;

use App\Models\AiConsultation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request, AiConsultation $consultation): RedirectResponse
    {
        abort_unless($consultation->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $consultation->feedback()->updateOrCreate([], $data);

        return back()->with('success', 'Terima kasih atas masukan Anda.');
    }
}
