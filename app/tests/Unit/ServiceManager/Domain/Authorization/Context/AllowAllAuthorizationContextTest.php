<?php

declare(strict_types=1);

namespace App\Tests\Unit\ServiceManager\Domain\Authorization\Context;

use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Strategy\AllowAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use PHPUnit\Framework\TestCase;

final class AllowAllAuthorizationContextTest extends TestCase
{
    public function testType(): void
    {
        $context = new AuthorizationContext();
        $sut = new AllowAllAuthorizationStrategy($context);

        self::assertSame(AuthorizationType::ALLOW_ALL, $sut->getType());
    }

    public function testContext(): void
    {
        $context = new AuthorizationContext();
        $sut = new AllowAllAuthorizationStrategy($context);

        self::assertSame([
            'emails' => [],
            'emailDomains' => [],
        ], $sut->getContext()->toArray());
    }
}
