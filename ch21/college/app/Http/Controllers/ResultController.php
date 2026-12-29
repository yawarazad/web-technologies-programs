<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function __invoke(): View
    {
        $rows = DB::table('departments AS d')
            ->leftJoin('students AS s', 's.department_id', '=', 'd.id')
            ->select('d.code')
            ->selectRaw('COUNT(s.id) AS students, COUNT(s.marks) AS present')
            ->selectRaw('ROUND(AVG(s.marks), 1) AS average, MAX(s.marks) AS highest')
            ->groupBy('d.id', 'd.code')->orderBy('d.code')->get();
        return view('results', ['rows' => $rows]);
    }
}
