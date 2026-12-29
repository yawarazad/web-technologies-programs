<?php
declare(strict_types=1);

namespace App;

class View
{
    public static function render(string $name, array $data): string
    {
        $data['content'] = self::file($name, $data);
        return self::file('layout', $data);
    }

    private static function file(string $viewName, array $viewData): string
    {
        extract($viewData, EXTR_SKIP);
        ob_start();
        require __DIR__ . "/../views/$viewName.php";
        return ob_get_clean();
    }
}
