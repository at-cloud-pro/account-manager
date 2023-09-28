<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Strategy\AllowAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Strategy\DenyAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ServiceTest extends TestCase
{
    public function testServiceIsCreatedWithDefaultAuthorization(): void
    {
        $mockUser = $this->createStub(User::class);

        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $authorizationContext = $service->getAuthorizationStrategy();

        self::assertInstanceOf(AllowAllAuthorizationStrategy::class, $authorizationContext);
        self::assertEquals(AuthorizationType::ALLOW_ALL, $authorizationContext->getType());
    }

    public function testServiceAuthorizationContextCanBeChanged(): void
    {
        $mockUser = $this->createStub(User::class);

        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $context = new AuthorizationContext();
        $strategy = new DenyAllAuthorizationStrategy($context);
        $service->setAuthorizationStrategy($strategy);

        $authorizationContext = $service->getAuthorizationStrategy();

        self::assertEquals(AuthorizationType::DENY_ALL, $authorizationContext->getType());
        self::assertEquals(['emails' => [], 'emailDomains' => []], $authorizationContext->getContext()->toArray());
    }
}
