<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Infrastructure\Doctrine\Entity;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;
use App\ServiceManager\Domain\Authorization\Strategy\AllowAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Strategy\DenyAllAuthorizationStrategy;
use App\ServiceManager\Domain\Authorization\Type\AuthorizationType;
use App\ServiceManager\Domain\Description\EmptyServiceDescription;
use App\ServiceManager\Domain\Description\ServiceDescription;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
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
        $mockUser = self::createStub(User::class);

        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $authorizationContext = $service->getAuthorizationStrategy();

        self::assertInstanceOf(AllowAllAuthorizationStrategy::class, $authorizationContext);
        self::assertEquals(AuthorizationType::ALLOW_ALL, $authorizationContext->getType());

        self::assertEquals(new EmptyServiceUrl(), $service->getUrl());
        self::assertEquals(new EmptyServiceDescription(), $service->getDescription());
        self::assertEquals(new ServiceTagList(), $service->getTags());
    }

    public function testServiceAuthorizationContextCanBeChanged(): void
    {
        $mockUser = self::createStub(User::class);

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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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
        $mockUser = self::createStub(User::class);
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

    public function testassignRole(): void
    {
        $mockUser = self::createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $service->assignRole(
            Uuid::fromString('008336a9-cb79-41d4-9c96-b2e2a0108219'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new EmptyRoleDescription(),
            true
        );

        $service->assignRole(
            Uuid::fromString('e994ac5f-6653-4287-8810-e04714e45a38'),
            new RoleFriendlyName('Admin user'),
            new RoleApiValue('ROLE_ADMIN'),
            new RoleDescription('Lorem ipsum dolor sit amet'),
            false
        );

        self::assertCount(2, $service->getRoles());
    }

    public function testGetRoles(): void
    {
        $mockUser = self::createStub(User::class);
        $service = new Service(
            Uuid::v4(),
            'Test Service',
            'test_service',
            $mockUser
        );

        $service->assignRole(
            Uuid::fromString('bc403db3-f478-4595-ad97-911947390e14'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new EmptyRoleDescription(),
            false
        );

        $roles = $service->getRoles();

        self::assertCount(1, $roles);
        self::assertNotNull($roles[0]);
        self::assertEquals(Uuid::fromString('bc403db3-f478-4595-ad97-911947390e14'), $roles[0]->getId());
    }
}
