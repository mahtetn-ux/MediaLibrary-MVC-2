<?php

namespace App\Service;

use App\Repository\FormatRepository;
use App\DB\Database;

// require_once __DIR__ . '/../../inc/Database.php';
// require_once __DIR__ . '/../Contract/FormatRepositoryInterface.php';
// require_once __DIR__ . '/../Repository/FormatRepository.php';


/**
 * Handles format-related business logic and manages
 * communication between controllers and repositories.
 */

class FormatService extends BaseService
{
    protected function makeDefaultRepository()
    {
        $db = Database::getConnection();
        return new FormatRepository($db);
    }

    // Get format dropdown data
    function format_array($category = null)
    {
        return $this->repo->get_format_drop_down($category);
    }

    // Get category dropdown data
    function category_drop_down()
    {
        return $this->repo->get_category_drop_down();
    }

    // Get genres dropdown data
    function genres_array($category = null)
    {
        return $this->repo->get_genres_drop_down($category);
    }
}
