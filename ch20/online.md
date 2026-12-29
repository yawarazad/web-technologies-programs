# Laravel Fundamentals: Online Programs

These programs continue Section 20.13.

### Program 20.5 Task List in the Session

**Problem.** The user can add tasks to a list and delete them. The list is kept in the session.

**Routes**

```php
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::delete('/tasks/{key}', [TaskController::class, 'destroy'])->name('tasks.destroy');
```

**The controller**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        return view('tasks', ['tasks' => session('tasks', [])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['text' => 'required|string|max:80']);
        session()->put('tasks.' . Str::random(8), $data['text']);
        return to_route('tasks.index');
    }

    public function destroy(string $key): RedirectResponse
    {
        abort_if(!isset(session('tasks', [])[$key]), 404);
        session()->forget("tasks.$key");
        return to_route('tasks.index')->with('message', 'The task has been deleted.');
    }
}
```

**The view `tasks.blade.php`**

```php
<x-layout title="Tasks">
  <ul>
    @forelse ($tasks as $key => $text)
      <li>{{ $text }}
        <form method="post" action="{{ route('tasks.destroy', $key) }}">
          @csrf
          @method('DELETE')
          <button>Delete</button>
        </form></li>
    @empty
      <li>No tasks</li>
    @endforelse
  </ul>
  <form method="post" action="{{ route('tasks.store') }}">
    @csrf
    <label>New task: <input name="text" value="{{ old('text') }}"></label>
    <button>Add</button>
    @error('text') <span class="error">{{ $message }}</span> @enderror
  </form>
</x-layout>
```

**Browser View**

![A task list with two tasks, each with a Delete button, and a form for a new task](figures/tasks.png)

**Explanation.** Each task has a random key, so that the deletion of one task does not change the keys of the others. The form for deleting uses `@method('DELETE')`. `forget` with a dot in the name deletes one element of the stored array.

### Program 20.6 A Component for Messages

**Problem.** Write a component that displays a message of the kind *info*, *success* or *error*, with a heading and any contents.

**The component `components/alert.blade.php`**

```php
@props(['kind' => 'info', 'heading' => null])
@php
  $words = ['info' => 'Note', 'success' => 'Success', 'error' => 'Error'];
@endphp
<div {{ $attributes->merge(['class' => 'alert']) }}
     role="{{ $kind === 'error' ? 'alert' : 'status' }}">
  <p><strong>{{ $heading ?? $words[$kind] }}</strong></p>
  {{ $slot }}
</div>
```

**The view `messages.blade.php`**

```php
<x-layout title="Messages">
  <x-alert kind="success" heading="Saved" id="saved">
    <p>The marks have been stored.</p>
  </x-alert>
  <x-alert kind="error">
    <ul><li>The name is missing.</li><li>The date is missing.</li></ul>
  </x-alert>
</x-layout>
```

**Browser View**

![Two boxes: Saved with the text The marks have been stored, and Error with a list of two missing fields](figures/messages.png)

**Explanation.** `@props` gives the attribute `kind` a default value. All other attributes, such as `id`, are contained in `$attributes`, which `merge` combines with those of the component. The heading is given either by the attribute or by the kind. The kind is shown by a word and not only by a colour.
