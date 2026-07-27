<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        $validated['subject'] = 'Pesan dari Website Utama';
        Feedback::create($validated);

        return back()->with('success', 'Pesan kamu berhasil dikirim! Terima kasih.');
    }
}
