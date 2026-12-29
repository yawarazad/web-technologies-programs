<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Number;
use Illuminate\View\View;

class TableController extends Controller
{
    public function show(Request $request, int $number): View
    {
        $rows = Number::clamp($request->integer('rows', 10), 1, 20);
        return view('table', ['number' => $number, 'rows' => $rows]);
    }
}
