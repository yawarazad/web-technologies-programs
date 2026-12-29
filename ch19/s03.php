<?php
declare(strict_types=1);

interface Channel
{
    public function send(string $to, string $text): void;
}

class EmailChannel implements Channel
{
    public function send(string $to, string $text): void
    {
        echo "Email to $to@example.edu: $text\n";
    }
}

class SmsChannel implements Channel
{
    public function send(string $to, string $text): void
    {
        echo "SMS to $to: ", mb_strimwidth($text, 0, 20, '...'), "\n";
    }
}

class MemoryChannel implements Channel
{
    public array $sent = [];

    public function send(string $to, string $text): void
    {
        $this->sent[] = [$to, $text];
    }
}

class NoticeBoard
{
    private array $channels;

    public function __construct(Channel ...$channels)
    {
        $this->channels = $channels;
    }

    public function announce(string $text, string ...$people): void
    {
        foreach ($people as $person) {
            foreach ($this->channels as $channel) {
                $channel->send($person, $text);
            }
        }
    }
}

$board = new NoticeBoard(new EmailChannel(), new SmsChannel());
$board->announce('The workshop begins at 10 am.', 'asha', 'ravi');

$memory = new MemoryChannel();                       // a test without sending
(new NoticeBoard($memory))->announce('Test', 'neha');
echo count($memory->sent) === 1 ? "Test passed\n" : "Test failed\n";
