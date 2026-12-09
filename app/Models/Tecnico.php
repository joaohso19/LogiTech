<?php
declare(strict_types=1);

namespace app\Models;

use PDO;

class Tecnico extends BaseModel
{
    protected string $tabela = 'tecnicos';

    /**
     * READ (Ativos): Retorna todos os técnicos ativos ordenados por nome
     */
    public function listarAtivos(): array
    {
        $sql = "SELECT id, nome, especialidade, ativo 
                FROM tecnicos 
                WHERE ativo = 1 
                ORDER BY nome ASC";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * CREATE: Cadastra um novo técnico no banco de dados
     */
    public function criar(string $nome, string $especialidade): bool
    {
        $sql = "INSERT INTO tecnicos (nome, especialidade) 
                VALUES (:nome, :especialidade)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome, PDO::PARAM_STR);
        $stmt->bindValue(':especialidade', $especialidade, PDO::PARAM_STR);

        return $stmt->execute();
    }
}