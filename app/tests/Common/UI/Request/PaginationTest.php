<?php

declare(strict_types=1);

namespace App\Tests\Common\UI\Request;

use App\Common\UI\Request\Pagination;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class PaginationTest extends TestCase
{
    public function testFromRequest(): void
    {
        $request = Request::create('/endpoint', 'GET', [
            'amount' => 20,
            'page' => 3,
        ]);

        $pagination = Pagination::fromRequest($request);

        self::assertSame(20, $pagination->amount);
        self::assertSame(3, $pagination->page);
        self::assertSame(40, $pagination->offset);
    }

    public function testFromRequestWithDefaultValues(): void
    {
        $request = Request::create('/endpoint');
        $pagination = Pagination::fromRequest($request);

        self::assertSame(8, $pagination->amount);
        self::assertSame(1, $pagination->page);
        self::assertSame(0, $pagination->offset);
    }

    public function testConstructor(): void
    {
        $pagination = new Pagination(15, 2);

        self::assertSame(15, $pagination->amount);
        self::assertSame(2, $pagination->page);
        self::assertSame(15, $pagination->offset);
    }
}
