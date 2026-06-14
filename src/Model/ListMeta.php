<?php

declare(strict_types=1);

namespace amcintosh\FreshBooks\Model;

/**
 * List Meta object for pagination details in project-like responses.
 *
 * @package amcintosh\FreshBooks\Model
 */
class ListMeta
{
    public int $page;

    public int $pages;

    public int $perPage;

    public int $total;

    public function __construct(array $data = [])
    {
        $this->page = $data['page'] ?? 0;
        $this->pages = $data['pages'] ?? 0;
        $this->perPage = $data['per_page'] ?? 0;
        $this->total = $data['total'] ?? 0;
    }
}
