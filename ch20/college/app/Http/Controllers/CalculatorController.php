<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CalculatorController extends Controller
{
    public const OPERATIONS = ['add' => '+', 'subtract' => '−',
                               'multiply' => '×', 'divide' => '÷'];

    public function __invoke(Request $request): View
    {
        $result = null;
        if ($request->has('a')) {
            $request->flash();                       // for old() in the form
            $data = $request->validate([
                'a' => 'required|numeric',
                'operation' => ['required', Rule::in(array_keys(self::OPERATIONS))],
                'b' => ['required', 'numeric',
                    Rule::when($request->input('operation') === 'divide', 'not_in:0')],
            ], ['b.not_in' => 'Division by zero is not possible.']);

            $a = (float) $data['a'];
            $b = (float) $data['b'];
            $result = match ($data['operation']) {
                'add' => $a + $b,
                'subtract' => $a - $b,
                'multiply' => $a * $b,
                'divide' => $a / $b,
            };
        }
        return view('calculator',
            ['operations' => self::OPERATIONS, 'result' => $result]);
    }
}
