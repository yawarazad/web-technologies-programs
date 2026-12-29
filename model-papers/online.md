# Model Question Papers: Online Programs

These are the complete programs for Model Paper 2.

### Question 11 (a)

**The file `bill.php`**

```php
<?php
declare(strict_types=1);

function bill(int $units): int
{
    return 3 * min($units, 100)
        + 5 * max(0, min($units, 300) - 100)
        + 8 * max(0, $units - 300);
}

$text = (string) ($_GET['units'] ?? '');
$units = filter_var($text, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100000]]);
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Electricity bill</title></head>
<body>
<form>
  <label>Units <input name="units" value="<?= htmlspecialchars($text) ?>"></label>
  <button>Calculate</button>
</form>
<?php if ($units !== false): ?>
<p>Amount: Rs. <?= bill($units) ?></p>
<?php elseif ($text !== ''): ?>
<p>Enter a whole number that is not negative.</p>
<?php endif; ?>
</body>
</html>
```

### Question 11 (b)

**The file `visitors.php`**

```php
<?php
declare(strict_types=1);

$lines = @file(__DIR__ . '/visitors.txt', FILE_IGNORE_NEW_LINES);
if ($lines === false) {
    exit("The file cannot be read.\n");
}
$days = [];
foreach ($lines as $line) {
    if (preg_match('/^(\d{4}-\d{2}-\d{2}) \S/', $line, $match)) {
        $days[$match[1]] = ($days[$match[1]] ?? 0) + 1;
    }
}
ksort($days);
foreach ($days as $day => $number) {
    echo "$day  $number\n";
}
echo 'Total: ', array_sum($days), "\n";
```

### Question 12 (a)

**The file `cart.php`**

```php
<?php
declare(strict_types=1);

class Cart implements Countable
{
    private array $items = [];

    public function add(string $name, int $price, int $quantity = 1): void
    {
        if ($price < 0 || $quantity < 1) {
            throw new InvalidArgumentException('Wrong price or quantity');
        }
        $quantity += $this->items[$name]['quantity'] ?? 0;
        $this->items[$name] = ['price' => $price, 'quantity' => $quantity];
    }

    public function remove(string $name): void
    {
        unset($this->items[$name]);
    }

    public function count(): int
    {
        return array_sum(array_column($this->items, 'quantity'));
    }

    public function total(): int
    {
        return array_sum(array_map(fn ($item) => $item['price'] * $item['quantity'], $this->items));
    }
}

$cart = new Cart();
$cart->add('Pen', 10, 5);
$cart->add('Notebook', 60);
$cart->add('Pen', 10);
echo count($cart), ' articles, Rs. ', $cart->total(), "\n";
$cart->remove('Notebook');
echo count($cart), ' articles, Rs. ', $cart->total(), "\n";
try {
    $cart->add('Eraser', 5, 0);
} catch (InvalidArgumentException $error) {
    echo $error->getMessage(), "\n";
}
```

### Question 12 (b)

**The file `move.php`**

```php
<?php
declare(strict_types=1);

// Table stock(branch, book_id, copies), primary key (branch, book_id)
function moveCopies(PDO $db, int $book, string $from, string $to, int $copies): bool
{
    if ($copies < 1 || $from === $to) {
        return false;
    }
    $db->beginTransaction();
    try {
        $take = $db->prepare('UPDATE stock SET copies = copies - ?
            WHERE branch = ? AND book_id = ? AND copies >= ?');
        $take->execute([$copies, $from, $book, $copies]);
        $give = $db->prepare('UPDATE stock SET copies = copies + ? WHERE branch = ? AND book_id = ?');
        $give->execute([$copies, $to, $book]);
        if ($take->rowCount() !== 1 || $give->rowCount() !== 1) {
            $db->rollBack();
            return false;
        }
        $db->commit();
        return true;
    } catch (PDOException $error) {
        $db->rollBack();
        throw $error;
    }
}
```

### Question 13 (a)

**The file `app/Http/Controllers/InterestController.php`**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InterestController extends Controller
{
    public function show(Request $request)
    {
        $interest = null;
        if ($request->hasAny(['principal', 'rate', 'years'])) {
            $data = $request->validate([
                'principal' => 'required|numeric|min:1',
                'rate' => 'required|numeric|between:0,100',
                'years' => 'required|integer|between:1,30',
            ]);
            $interest = $data['principal'] * $data['rate'] * $data['years'] / 100;
        }
        return view('interest', ['interest' => $interest]);
    }
}
```

**The file `resources/views/interest.blade.php`**

```php
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Simple interest</title></head>
<body>
<form action="/interest">
  @foreach (['principal' => 'Principal', 'rate' => 'Rate', 'years' => 'Years'] as $name => $label)
    <p><label>{{ $label }} <input name="{{ $name }}" value="{{ old($name, request($name)) }}"></label>
      @error($name) {{ $message }} @enderror</p>
  @endforeach
  <button>Calculate</button>
</form>
@isset($interest)
  <p>Interest: Rs. {{ number_format($interest, 2) }}</p>
@endisset
</body>
</html>
```

### Question 13 (b)

**The file `router.php`**

```php
<?php
declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, callable $action): void
    {
        $pattern = '#^' . preg_replace('/\{(\w+)\}/', '(?<$1>\d+)', $path) . '$#D';
        $this->routes[] = [$method, $pattern, $action];
    }

    public function run(string $method, string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH);
        foreach ($this->routes as [$m, $pattern, $action]) {
            if ($m === $method && preg_match($pattern, (string) $path, $match)) {
                return $action(...array_filter($match, 'is_string', ARRAY_FILTER_USE_KEY));
            }
        }
        http_response_code(404);
        return 'Page not found';
    }
}

$router = new Router();
$router->add('GET', '/', fn () => 'Home');
$router->add('GET', '/books/{id}', fn (string $id) => "Book $id");
echo $router->run($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
```

### Question 14 (a)

**The file `app/Http/Controllers/BookController.php`**

```php
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    private function data(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:100',
            'copies' => 'required|integer|min:0|max:1000',
        ]);
    }

    public function index()
    {
        return view('books.index', ['books' => Book::orderBy('title')->paginate(10)]);
    }

    public function create()
    {
        return view('books.form', ['book' => new Book()]);
    }

    public function store(Request $request)
    {
        Book::create($this->data($request));
        return redirect()->route('books.index')->with('status', 'The book was added.');
    }

    public function edit(Book $book)
    {
        return view('books.form', ['book' => $book]);
    }

    public function update(Request $request, Book $book)
    {
        $book->update($this->data($request));
        return redirect()->route('books.index')->with('status', 'The book was changed.');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('status', 'The book was deleted.');
    }
}
```

### Question 14 (b)

**The file `app/Services/Lending.php`**

```php
<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class Lending
{
    public function borrow(User $user, int $bookId): void
    {
        DB::transaction(function () use ($user, $bookId) {
            $book = Book::lockForUpdate()->findOrFail($bookId);
            if ($book->loans()->where('user_id', $user->id)->exists()) {
                throw new DomainException('You already have this book.');
            }
            if ($book->loans()->count() >= $book->copies) {
                throw new DomainException('No copy is available.');
            }
            $book->loans()->create(['user_id' => $user->id]);
        });
    }
}
```

### Question 15 (a)

**The file `routes/api.php`**

```php
<?php

use App\Http\Controllers\BookApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('books', BookApiController::class)
    ->only(['index', 'show', 'store'])
    ->names('api.books');
```

**The file `app/Http/Controllers/BookApiController.php`**

```php
<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    public function index()
    {
        return Book::select('id', 'title', 'copies')->orderBy('id')->paginate(20);
    }

    public function show(Book $book)
    {
        return $book->only(['id', 'title', 'copies']);
    }

    public function store(Request $request)
    {
        $book = Book::create($request->validate([
            'title' => 'required|string|max:100',
            'copies' => 'required|integer|min:0|max:1000',
        ]));
        return response()->json($book->only(['id', 'title', 'copies']), 201);
    }
}
```

**The file `tests/Feature/BookApiTest.php`**

```php
<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_book_is_stored_and_returned(): void
    {
        $this->postJson('/api/books', ['title' => 'Networks', 'copies' => 2])
            ->assertStatus(201)->assertJsonPath('title', 'Networks');
        $this->getJson('/api/books')->assertOk()->assertJsonPath('data.0.copies', 2);
    }

    public function test_wrong_data_are_refused(): void
    {
        $this->postJson('/api/books', ['title' => ''])
            ->assertStatus(422)->assertJsonValidationErrors(['title', 'copies']);
        $this->assertDatabaseCount('books', 0);
    }

    public function test_an_unknown_book_gives_404(): void
    {
        $this->getJson('/api/books/99')->assertNotFound();
    }
}
```
