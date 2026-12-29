# Object-Oriented PHP and the MVC Pattern: Online Programs

These programs continue Section 19.12.

### Program 19.5 A Controller with a Form

**Problem.** Write an MVC action for a feedback form. GET displays the form, and POST validates and stores the message. The input is given to the controller as an argument, so that it can be tested without a browser.

```php
<?php
declare(strict_types=1);

readonly class Response
{
    public function __construct(
        public int $status,
        public string $body = '',
        public ?string $location = null,
    ) {
    }
}

class FeedbackStore
{
    public array $messages = [];

    public function add(string $message): void
    {
        $this->messages[] = $message;
    }
}

class FeedbackController
{
    public function __construct(private FeedbackStore $store)
    {
    }

    public function form(string $message = '', string $error = ''): string
    {
        return '<form method="post"><p>' . htmlspecialchars($error) . '</p>'
            . '<textarea name="message">' . htmlspecialchars($message) . '</textarea>'
            . '<button>Send</button></form>';
    }

    public function show(): Response
    {
        return new Response(200, $this->form());
    }

    public function save(array $input): Response
    {
        $message = is_string($input['message'] ?? null) ? trim($input['message']) : '';
        if (mb_strlen($message) < 10) {
            return new Response(422, $this->form($message, 'Write at least 10 characters.'));
        }
        $this->store->add($message);
        return new Response(303, location: '/feedback');
    }
}

$store = new FeedbackStore();
$controller = new FeedbackController($store);
echo $controller->show()->status, "\n";

$wrong = $controller->save(['message' => '<b>Hi']);
echo $wrong->status, ' ', str_contains($wrong->body, '&lt;b&gt;Hi') ? 'escaped' : 'unsafe', "\n";

$right = $controller->save(['message' => 'The library was very useful.']);
echo $right->status, ' ', $right->location, ', stored: ', count($store->messages), "\n";
```

**Output**

```text
200
422 escaped
303 /feedback, stored: 1
```

**Explanation.** The controller returns an object `Response` with the status, the target of a redirect and the body. It does not send anything itself. The program at the end can therefore check three requests in the terminal. Laravel works in the same way: an action returns a response, and the framework sends it.

### Program 19.6 Result with an Enumeration

**Problem.** Define the grades of an examination as an enumeration with the lowest percentage and a description, and find the grade for given percentages.

```php
<?php
declare(strict_types=1);

enum Grade: string
{
    case A = 'Very good';
    case B = 'Good';
    case C = 'Pass';
    case F = 'Fail';

    public function limit(): int
    {
        return match ($this) {
            self::A => 80,
            self::B => 60,
            self::C => 40,
            self::F => 0,
        };
    }

    public static function forPercent(float $percent): self
    {
        if ($percent < 0 || $percent > 100) {
            throw new ValueError('A percentage from 0 to 100 is needed');
        }
        return array_find(self::cases(), fn (self $g): bool => $percent >= $g->limit());
    }
}

foreach ([91.5, 80, 79.9, 12] as $percent) {
    $grade = Grade::forPercent($percent);
    echo $percent, ': ', $grade->name, ', ', $grade->value, "\n";
}
try {
    Grade::forPercent(101);
} catch (ValueError $error) {
    echo $error->getMessage(), "\n";
}
```

**Output**

```text
91.5: A, Very good
80: A, Very good
79.9: B, Good
12: F, Fail
A percentage from 0 to 100 is needed
```

**Explanation.** The cases are written in descending order. `forPercent` returns the first case whose limit is reached. The limit and the text belong to the grade itself, so they are written only once in the program.
