<?php

namespace App\Repository;

use App\Contract\CatalogRepositoryInterface;
use PDO;

class CatalogRepository extends BaseRepository implements CatalogRepositoryInterface
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'catalog');
    }

    // -----------------------------
    // SINGLE ITEM (UNCHANGED NAME)
    // -----------------------------
    public function getSingleItem(int $id): ?array
    {
        $stmt = $this->execute(
            "CALL sp_get_item_full_detail(?)",
            [$id]
        );

        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            return null;
        }

        // keep relation mapping inside repository (DB concern)
        $stmt->nextRowset();

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $role = strtolower($row['role']);

            // safer initialization (avoid undefined index warnings)
            if (!isset($item[$role])) {
                $item[$role] = [];
            }

            $item[$role][] = $row['fullname'];
        }

        return $item;
    }

    // -----------------------------
    // COUNT (UNCHANGED NAME)
    // -----------------------------
    public function getCatalogCount(?string $category, ?string $search): int
    {
        return (int) $this->execute(
            "CALL sp_search_catalog_count(?, ?)",
            [$search, $category]
        )->fetchColumn();
    }

    // -----------------------------
    // MAIN CATALOG (UNCHANGED NAME)
    // -----------------------------
    public function getCatalog(
        ?string $section,
        ?string $search,
        int $limit,
        int $offset
    ): array {

        $sql = $this->resolveCatalogQuery($section, $search);
        $params = $this->resolveCatalogParams($section, $search, $limit, $offset);

        $stmt = $this->execute($sql, $params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // -----------------------------
    // RANDOM (UNCHANGED NAME)
    // -----------------------------
    public function getRandomCatalog(): array
    {
        return $this->execute("SELECT * FROM view_random")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    // ==================================================
    // INTERNAL HELPERS (NEW — safe to add)
    // ==================================================

    private function resolveCatalogQuery(?string $section, ?string $search): string
    {
        if ($search && $section) {
            return "CALL sp_search_catalog(?, ?, ?, ?)";
        }

        if ($search) {
            return "CALL sp_search_catalog(?, NULL, ?, ?)";
        }

        if ($section) {
            return "CALL sp_get_catalog(?, ?, ?)";
        }

        return "CALL sp_get_full_catalog(?, ?)";
    }

    private function resolveCatalogParams(
        ?string $section,
        ?string $search,
        int $limit,
        int $offset
    ): array {
        if ($search && $section) {
            return [$search, $section, $limit, $offset];
        }

        if ($search) {
            return [$search, $limit, $offset];
        }

        if ($section) {
            return [$section, $limit, $offset];
        }

        return [$limit, $offset];
    }
}
