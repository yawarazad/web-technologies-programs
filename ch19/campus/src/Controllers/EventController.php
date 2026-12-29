<?php
declare(strict_types=1);

namespace App\Controllers;

use App\HttpError;
use App\Models\EventRepository;
use App\View;

class EventController
{
    public function __construct(private EventRepository $events)
    {
    }

    public function index(): string
    {
        $word = $this->word();
        return View::render('events/index', ['title' => 'Campus Events',
            'word' => $word, 'events' => $this->events->search($word)]);
    }

    public function show(string $id): string
    {
        $event = $this->events->find((int) $id)
            ?? throw new HttpError('There is no such event.', 404);
        return View::render('events/show',
            ['title' => $event->title, 'event' => $event]);
    }

    public function json(): string
    {
        header('Content-Type: application/json');
        return json_encode($this->events->search($this->word()), JSON_THROW_ON_ERROR);
    }

    private function word(): string
    {
        $word = $_GET['word'] ?? '';
        return is_string($word) ? trim($word) : '';
    }
}
