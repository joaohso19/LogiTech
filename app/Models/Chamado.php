<?php
declare(strict_types=1);

namespace app\Models;

use PDO;

class Chamado extends BaseModel
{
    protected string $tabela = 'chamados';

    /**
     * READ (Todos): Retorna todos os chamados com o nome do técnico responsável
     */
    public function listarTodos(): array
    {
        $sql = "SELECT c.id, c.titulo, c.descricao, c.prioridade, c.status, c.criado_em, 
                       c.tecnico_id, t.nome AS tecnico_nome
                FROM chamados c
                LEFT JOIN tecnicos t ON c.tecnico_id = t.id
                ORDER BY c.id DESC";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * READ (Por Status): Retorna os chamados filtrados pelo status desejado
     */
    public function listarPorStatus(string $status): array
    {
        $sql = "SELECT id, titulo, descricao, prioridade, status, criado_em, tecnico_id 
                FROM chamados 
                WHERE status = :status 
                ORDER BY id DESC";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * CREATE: Insere um novo chamado no banco de dados
     */
    public function criar(string $titulo, string $descricao, string $prioridade = 'Media'): bool
    {
        $sql = "INSERT INTO chamados (titulo, descricao, prioridade) 
                VALUES (:titulo, :descricao, :prioridade)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);

        return $stmt->execute();
    }

    /**
     * UPDATE: Atualiza os dados e o status de um chamado existente
     */
    public function atualizar(int $id, string $titulo, string $descricao, string $prioridade, string $status): bool
    {
        $sql = "UPDATE chamados 
                SET titulo = :titulo, 
                    descricao = :descricao, 
                    prioridade = :prioridade, 
                    status = :status 
                WHERE id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':titulo', $titulo, PDO::PARAM_STR);
        $stmt->bindValue(':descricao', $descricao, PDO::PARAM_STR);
        $stmt->bindValue(':prioridade', $prioridade, PDO::PARAM_STR);
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);

        return $stmt->execute();
    }
}