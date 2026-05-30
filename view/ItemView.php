<?php

namespace View;

use App\DTO\CatalogDTO;

class ItemView
{

    public static function render(CatalogDTO $item)
    {

        $id    = htmlspecialchars($item->id, ENT_QUOTES, 'UTF-8'); // or 'id' if DB says so
        $img   = htmlspecialchars($item->img, ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8');

        return "
        <li>
            <a href='" . BASE_URL . "/Public/index.php?page=details&id={$id}'>
                <img src='" . BASE_URL . "/{$img}' alt='{$title}' />
                <p>View Details</p>
            </a>
        </li>";
    }
}
