<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Strategy\AllowAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Strategy\DenyAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\Domain\Description\EmptyServiceDescription;
use App\ServiceManager\Domain\Description\ServiceDescription;
use App\ServiceManager\Domain\ServiceTag;
use App\ServiceManager\Domain\ServiceTagList;
use App\ServiceManager\Domain\Url\EmptyServiceUrl;
use App\ServiceManager\Domain\Url\ServiceUrl;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ServiceTest extends TestCase
{
    public function testServiceIsCreatedWithDefaultValues(): void
    {
        $mockUser = $this->createStub(User::class);

        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $authorizationContext = $service->getAuthorizationStrategy();

        $this->assertInstanceOf(AllowAllAuthorizationStrategy::class, $authorizationContext);
        $this->assertEquals(AuthorizationType::ALLOW_ALL, $authorizationContext->getType());

        $this->assertEquals(new EmptyServiceUrl(), $service->getUrl());
        $this->assertEquals(new EmptyServiceDescription(), $service->getDescription());
        $this->assertEquals(new ServiceTagList(), $service->getTags());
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

    public function testFullDescription(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $service->setDescription(new ServiceDescription('Lorem ipsum'));

        self::assertEquals(new ServiceDescription('Lorem ipsum'), $service->getDescription());
    }

    public function testEmptyDescription(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $service->setDescription(new EmptyServiceDescription());

        self::assertEquals(new EmptyServiceDescription(), $service->getDescription());
    }

    public function testFullUrl(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $service->setUrl(new ServiceUrl('https://example.com'));

        self::assertEquals(new ServiceUrl('https://example.com'), $service->getUrl());
    }

    public function testEmptyUrl(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $service->setUrl(new EmptyServiceUrl());

        self::assertEquals(new EmptyServiceUrl(), $service->getUrl());
    }

    public function testFullTagList(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $tagList = new ServiceTagList();
        $tagList->add(new ServiceTag('tag'));
        $tagList->add(new ServiceTag('another-tag'));

        $service->setTags($tagList);

        self::assertEquals($tagList, $service->getTags());
    }

    public function testEmptyTagList(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $service->setTags(new ServiceTagList());

        self::assertEquals(new ServiceTagList(), $service->getTags());
    }

    public function testDefaultRoleAuthenticationIsDisabled(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        self::assertFalse($service->isRoleAuthorizationEnabled());
    }

    public function testRoleAuthenticationCanBeEnabled(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );
        $service->enableRoleAuthorization();

        self::assertTrue($service->isRoleAuthorizationEnabled());
    }

    public function testRoleAuthenticationCanBeDisabled(): void
    {
        $mockUser = $this->createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );
        $service->enableRoleAuthorization();
        $service->disableRoleAuthorization();

        self::assertFalse($service->isRoleAuthorizationEnabled());
    }
}
