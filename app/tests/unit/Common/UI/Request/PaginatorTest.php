<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\UI\Request;

use App\Common\UI\Request\Paginator;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\Common\UI\Request\Paginator
 */
final class PaginatorTest extends TestCase
{
    public function testCreateOnStandardData(): void
    {
        $paginator = Paginator::create(3, 50, 10);

        $this->assertSame(3, $paginator->currentPage);
        $this->assertSame(5, $paginator->pageCount);
    }

    public function testCreateOnEdge(): void
    {
        $paginator = Paginator::create(3, 51, 10);

        $this->assertSame(3, $paginator->currentPage);
        $this->assertSame(6, $paginator->pageCount);
    }
}
