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
