<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MarksController extends Controller
{
    public function __invoke(): View
    {
        $marks = collect(['HTML' => 78, 'CSS' => 36, 'PHP' => 71, 'Databases' => 64]);
        $percent = $marks->avg();
        return view('marks', [
            'name' => 'Asha Verma',
            'marks' => $marks,
            'percent' => $percent,
            'grade' => match (true) {
                $marks->min() < 40 => 'F',
                $percent >= 80 => 'A',
                $percent >= 60 => 'B',
                default => 'C',
            },
        ]);
    }
}
