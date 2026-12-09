<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class View
{
    public static function render(string $view, array $dados = []): void
    {
        $caminho = dirname(__DIR__) . '/Views/' . $view . '.php';
        if (!is_file($caminho)) {
            throw new RuntimeException("View não encontrada: {$view}");
        }

        extract($dados, EXTR_SKIP);
        require $caminho;
    }
}
