<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        return view('tasks', ['tasks' => session('tasks', [])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['text' => 'required|string|max:80']);
        session()->put('tasks.' . Str::random(8), $data['text']);
        return to_route('tasks.index');
    }

    public function destroy(string $key): RedirectResponse
    {
        abort_if(!isset(session('tasks', [])[$key]), 404);
        session()->forget("tasks.$key");
        return to_route('tasks.index')->with('message', 'The task has been deleted.');
    }
}
