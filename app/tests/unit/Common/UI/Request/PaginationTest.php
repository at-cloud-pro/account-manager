<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\UI\Request;

use App\Common\UI\Request\Pagination;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

/**
 * @internal
 *
 * @covers \App\Common\UI\Request\Pagination
 */
final class PaginationTest extends TestCase
{
    public function testFromRequest(): void
    {
        $request = Request::create('/endpoint', 'GET', [
            'amount' => 20,
            'page' => 3,
        ]);

        $pagination = Pagination::fromRequest($request);

        $this->assertSame(20, $pagination->amount);
        $this->assertSame(3, $pagination->page);
        $this->assertSame(40, $pagination->offset);
    }

    public function testFromRequestWithDefaultValues(): void
    {
        $request = Request::create('/endpoint', 'GET');
        $pagination = Pagination::fromRequest($request);

        $this->assertInstanceOf(Pagination::class, $pagination);
        $this->assertSame(8, $pagination->amount);
        $this->assertSame(1, $pagination->page);
        $this->assertSame(0, $pagination->offset);
    }

    public function testConstructor(): void
    {
        $pagination = new Pagination(15, 2);

        $this->assertInstanceOf(Pagination::class, $pagination);
        $this->assertSame(15, $pagination->amount);
        $this->assertSame(2, $pagination->page);
        $this->assertSame(15, $pagination->offset);
    }
}
