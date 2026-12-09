<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        $this->chamadoModel = new Chamado();
    }

    public function index(): void
    {
        $lista = $this->chamadoModel->listarTodos();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function filtrar(string $status): void
    {
        $lista = $this->chamadoModel->listarPorStatus(urldecode($status));

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function editar(string $id = '0'): void
    {
        $idInt = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($idInt);

        if ($chamado === null) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_erros']);

        $this->render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => $chamado,
            'erros' => $erros,
        ]);
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método HTTP não permitido.');
        }

        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? ''));
        $status = trim((string) ($_POST['status'] ?? ''));

        if ($id === false || $id === null || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID inválido para atualização.';
            $this->redirect('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId($id);
        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        $erros = [];
        if ($titulo === '') {
            $erros[] = 'O título é obrigatório.';
        }
        if ($descricao === '') {
            $erros[] = 'A descrição é obrigatória.';
        }
        if (!in_array($prioridade, ['Alta', 'Media', 'Baixa'], true)) {
            $erros[] = 'Prioridade informada é inválida.';
        }

        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $statusPermitidos, true)) {
            $erros[] = 'Status informado é inválido.';
        }

        if (
            $chamadoAtual['status'] === 'Concluido'
            && $chamadoAtual['prioridade'] !== $prioridade
        ) {
            $erros[] = 'Não é permitido alterar a prioridade de um chamado já concluído.';
        }

        if ($erros !== []) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirect("?url=chamado/editar/{$id}");
        }

        if (!$this->chamadoModel->atualizar($id, $titulo, $descricao, $prioridade, $status)) {
            $_SESSION['flash_erros'] = ['Não foi possível atualizar o chamado.'];
            $this->redirect("?url=chamado/editar/{$id}");
        }

        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
        $this->redirect('?url=chamado/index');
    }

    public function excluir(string $id = '0'): void
    {
        $idInt = filter_var($id, FILTER_VALIDATE_INT);
        if ($idInt === false || $idInt === null || $idInt <= 0) {
            $_SESSION['flash_mensagem'] = 'ID inválido para exclusão.';
            $this->redirect('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId($idInt);
        if ($chamadoAtual === null) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirect('?url=chamado/index');
        }

        if ($chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Operação bloqueada: chamados concluídos não podem ser excluídos.';
            $this->redirect('?url=chamado/index');
        }

        if (!$this->chamadoModel->excluir($idInt)) {
            $_SESSION['flash_mensagem'] = 'Não foi possível excluir o chamado.';
            $this->redirect('?url=chamado/index');
        }

        $_SESSION['flash_mensagem'] = "Chamado #{$idInt} excluído com sucesso.";
        $this->redirect('?url=chamado/index');
    }

    public function apiListar(): void
    {
        $chamados = $this->chamadoModel->listarTodos();
        $this->jsonResponse([
            'sucesso' => true,
            'total' => count($chamados),
            'dados' => $chamados,
        ]);
    }
}