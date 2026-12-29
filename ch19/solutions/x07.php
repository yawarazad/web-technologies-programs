<?php
declare(strict_types=1);

class Validator
{
    public function __construct(private array $rules)        // field => 'required|min:3'
    {
    }

    public function check(array $input): array               // field => message
    {
        $errors = [];
        foreach ($this->rules as $field => $rules) {
            $value = is_string($input[$field] ?? null) ? trim($input[$field]) : '';
            foreach (explode('|', $rules) as $rule) {
                [$name, $limit] = [...explode(':', $rule, 2), ''];
                if ($value === '' && $name !== 'required') {
                    continue;                                // an empty optional field
                }
                $message = match ($name) {
                    'required' => $value === '' ? 'is required' : null,
                    'min' => mb_strlen($value) < (int) $limit ? "needs $limit characters" : null,
                    'email' => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : 'is not an address',
                };
                if ($message !== null) {
                    $errors[$field] = "$field $message";
                    break;
                }
            }
        }
        return $errors;
    }
}
$v = new Validator(['name' => 'required|min:3', 'email' => 'required|email', 'city' => 'min:3']);
echo json_encode($v->check(['name' => 'Al', 'email' => 'x'])), "\n";
echo json_encode($v->check(['name' => 'Asha', 'email' => 'a@example.edu', 'city' => ''])), "\n";
echo json_encode($v->check([])), "\n";
