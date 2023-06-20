<?php

declare(strict_types=1);

namespace App\Common\UI\Request;

final class Paginator
{
    public int $currentPage;
    public int $pageCount;

    public function __construct(int $currentPage, int $pageCount)
    {
        $this->currentPage = $currentPage;
        $this->pageCount = $pageCount;
    }

    public static function create(int $currentPage, int $total, int $amountPerPage): self
    {
        return new self(
            $currentPage,
            (int) ceil($total / $amountPerPage)
        );
    }
}
