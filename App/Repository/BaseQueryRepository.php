<?php

namespace App\Repository;

use App\Contract\BaseQueryInterface;
use PDO;
use PDOStatement;
//require_once __DIR__ . '/../Contract/BaseQueryInterface.php';
abstract class BaseQueryRepository implements BaseQueryInterface
{
    // protected PDO $db;

    // public function __construct(PDO $db)
    // {
    //     $this->db = $db;
    // }

    // public function execute(string $sql, array $params = []): PDOStatement
    // {
    //     $stmt = $this->db->prepare($sql);

    //     foreach ($params as $i => $value) {
    //         $type = match (true) {
    //             is_int($value) => PDO::PARAM_INT,
    //             is_null($value) => PDO::PARAM_NULL,
    //             default => PDO::PARAM_STR
    //         };

    //         $stmt->bindValue($i + 1, $value, $type);
    //     }

    //     $stmt->execute();

    //     return $stmt;
    // }

    // public function callProcedure(string $sql, array $params = []): array
    // {
    //     $stmt = $this->execute($sql, $params);
    //     $data = $stmt->fetchAll();
    //     $stmt->closeCursor();
    //     return $data;
    // }

    // public function callSingle(string $sql, array $params = []): ?array
    // {
    //     $stmt = $this->execute($sql, $params);
    //     $data = $stmt->fetch(PDO::FETCH_ASSOC);
    //     $stmt->closeCursor();
    //     return $data ?: null;
    // }

    // public function callCount(string $sql, array $params = []): int
    // {
    //     $stmt = $this->execute($sql, $params);
    //     $count = (int) $stmt->fetchColumn();
    //     $stmt->closeCursor();
    //     return $count;
    // }
}
