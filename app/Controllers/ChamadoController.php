<?php
declare(strict_types=1);

namespace app\Controllers;

use app\Models\Chamado;

class ChamadoController
{
    public function index(): void
    {
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status): void
    {
        $chamadoModel = new Chamado();
        $lista = $chamadoModel->listarPorStatus(urldecode($status));

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}