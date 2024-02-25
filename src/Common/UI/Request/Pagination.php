<?php

declare(strict_types=1);

namespace App\Common\UI\Request;

use Symfony\Component\HttpFoundation\Request;

final readonly class Pagination
{
    private const DEFAULT_PAGE = 1;
    private const DEFAULT_AMOUNT = 8;

    public int $amount;
    public int $page;
    public int $offset;

    public function __construct(int $amount, int $page)
    {
        $this->amount = $amount;
        $this->page = $page;

        $this->offset = $amount * ($page - 1);
    }

    public static function fromRequest(Request $request): self
    {
        $amount = (int) $request->query->get('amount');
        $page = (int) $request->query->get('page');

        return new self(
            0 !== $amount ? $amount : self::DEFAULT_AMOUNT,
            0 !== $page ? $page : self::DEFAULT_PAGE
        );
    }
}
