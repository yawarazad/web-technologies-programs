<?php
declare(strict_types=1);

namespace App;

use RuntimeException;

class HttpError extends RuntimeException             // the code is the HTTP status
{
}
