<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InterestController extends Controller
{
    public function show(Request $request)
    {
        $interest = null;
        if ($request->hasAny(['principal', 'rate', 'years'])) {
            $data = $request->validate([
                'principal' => 'required|numeric|min:1',
                'rate' => 'required|numeric|between:0,100',
                'years' => 'required|integer|between:1,30',
            ]);
            $interest = $data['principal'] * $data['rate'] * $data['years'] / 100;
        }
        return view('interest', ['interest' => $interest]);
    }
}
