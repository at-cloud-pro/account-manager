<?php

declare(strict_types=1);

namespace App\Tests\Common\UI\Request;

use App\Common\UI\Request\Paginator;
use PHPUnit\Framework\TestCase;

final class PaginatorTest extends TestCase
{
    public function testCreateOnStandardData(): void
    {
        $paginator = Paginator::create(3, 50, 10);

        self::assertSame(3, $paginator->currentPage);
        self::assertSame(5, $paginator->pageCount);
    }

    public function testCreateOnEdge(): void
    {
        $paginator = Paginator::create(3, 51, 10);

        self::assertSame(3, $paginator->currentPage);
        self::assertSame(6, $paginator->pageCount);
    }
}
