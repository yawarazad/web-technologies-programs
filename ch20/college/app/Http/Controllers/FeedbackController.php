<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'mark' => 'required|integer|between:1,5',
            'comment' => 'required|string|min:10|max:500',
        ]);
        // $data is stored in the database here (Chapter 21)
        return to_route('feedback')->with('message', "Thank you, {$data['name']}.");
    }
}
