<?php

namespace App\Service;

abstract class BaseService
{
    protected $repo;

    public function __construct($repo = null)
    {
        $this->repo = $repo ?? $this->makeDefaultRepository();
    }

    // Each service decides its own repository
    abstract protected function makeDefaultRepository();
}
