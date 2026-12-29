<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index()
    {
        return view('notices', ['notices' => Notice::latest('id')->get()]);
    }

    public function store(Request $request)
    {
        Notice::create($request->validate(['title' => 'required|string|max:100']));
        return redirect('/notices');
    }
}
