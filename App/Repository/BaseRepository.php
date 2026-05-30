<?php

namespace App\Repository;

use App\Contract\BaseInterface;
use App\Exception\DatabaseException;
use PDO;
use PDOStatement;

abstract class BaseRepository implements BaseInterface
{
    protected PDO $db;
    protected string $table;

    public function __construct(PDO $db, string $table)
    {
        $this->db = $db;
        $this->table = $table;
    }

    protected function execute(string $sql, array $params = []): PDOStatement
    {
        try {

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);

            return $stmt;
        } catch (\PDOException $e) {

            throw new DatabaseException(
                $e->getMessage(),
                0,
                $e
            );
        }
        return $stmt;
    }

    public function insert(array $data): bool
    {
        $cols = implode(',', array_keys($data));
        $vals = implode(',', array_fill(0, count($data), '?'));

        $sql = "INSERT INTO {$this->table} ($cols) VALUES ($vals)";
        return $this->execute($sql, array_values($data))->rowCount() > 0;
    }

    public function update(int $id, array $data): bool
    {
        $set = implode(',', array_map(fn($c) => "$c = ?", array_keys($data)));

        $sql = "UPDATE {$this->table} SET $set WHERE id = ?";
        $params = array_values($data);
        $params[] = $id;

        return $this->execute($sql, $params)->rowCount() > 0;
    }

    public function delete(int $id): bool
    {
        return $this->execute(
            "DELETE FROM {$this->table} WHERE id = ?",
            [$id]
        )->rowCount() > 0;
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->execute($sql, $params);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }
}
