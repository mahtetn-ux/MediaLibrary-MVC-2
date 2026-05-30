<?php

namespace App\Repository;

use App\Contract\FormatRepositoryInterface;
use PDO;

class FormatRepository extends BaseRepository implements FormatRepositoryInterface
{
    public function __construct(PDO $db)
    {
        parent::__construct($db, 'formats');
    }
    public function get_format_drop_down($category = null): array
    {
        $stmt = $this->execute(
            "CALL sp_get_formats_by_category(?)",
            [$category]
        );

        $format = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $format[$row["category"]][] = $row["format"];
        }

        $stmt->closeCursor();

        return $format;
    }

    public function get_category_drop_down(): array
    {
        $stmt = $this->db->query("SELECT DISTINCT category FROM view_catalog ORDER BY category");

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function get_genres_drop_down($category = null): array
    {
        $stmt = $this->execute(
            "CALL sp_get_genres_by_category(?)",
            [$category]
        );

        $genre = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $genre[$row["category"]][] = $row["genre"];
        }

        $stmt->closeCursor();

        return $genre;
    }
}
