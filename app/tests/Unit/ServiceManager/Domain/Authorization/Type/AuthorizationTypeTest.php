<?php

declare(strict_types=1);

namespace App\Tests\Unit\ServiceManager\Domain\Authorization\Type;

use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use PHPUnit\Framework\TestCase;

final class AuthorizationTypeTest extends TestCase
{
    public function testEnumContainsAllCases(): void
    {
        $exceptedCases = [
            AuthorizationType::ALLOW_ALL,
            AuthorizationType::DENY_ALL,
            AuthorizationType::FOLLOW_PARENT_RULES,
        ];

        self::assertEquals($exceptedCases, AuthorizationType::cases());
    }

    public function testEnumCasesAreBackedByCorrectValue(): void
    {
        self::assertSame('allow_all', AuthorizationType::ALLOW_ALL->value);
        self::assertSame('deny_all', AuthorizationType::DENY_ALL->value);
        self::assertSame('follow_parent_rules', AuthorizationType::FOLLOW_PARENT_RULES->value);
    }
}
