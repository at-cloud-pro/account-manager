<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Application\Command\Handler;

use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Email;
use App\ServiceManager\Application\Command\CreateProfileCommand;
use App\ServiceManager\Application\Command\Handler\CreateProfileHandler;
use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Domain\Store\ProfileStoreInterface;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class CreateProfileHandlerTest extends TestCase
{
    public function testInvokeWithUniqueIdentifier(): void
    {
        $profileStore = $this->createMock(ProfileStoreInterface::class);
        $serviceStore = $this->createMock(ServiceStoreInterface::class);
        $userStore = $this->createMock(UserStoreInterface::class);

        $serviceMock = $this->createMock(Service::class);
        $userMock = $this->createMock(User::class);

        $serviceStore
            ->method('get')
            ->with(Uuid::fromString('464ca2c7-0cd9-4b6e-9ac1-a79db4bab06f'))
            ->willReturn($serviceMock);

        $serviceMock
            ->method('getDefaultRoles')
            ->willReturn(new ArrayCollection());

        $userStore
            ->method('get')
            ->with(Uuid::fromString('1f837376-21b0-4dd9-9624-728d320c451e'))
            ->willReturn($userMock);

        $profileAcceptanceCallback = function ($profile) use ($serviceMock, $userMock) {
            return $profile instanceof Profile
                && $profile->getId()->equals(Uuid::fromString('be1c61c8-6878-42eb-ba4a-bc78444f6dbf'))
                && $profile->getService() === $serviceMock
                && $profile->getUser() === $userMock
                && 'id' === $profile->getIdentifierType()
                && Uuid::isValid($profile->getIdentifierValue());
        };

        $profileStore
            ->expects(self::once())
            ->method('add')
            ->with(self::callback($profileAcceptanceCallback));

        $command = new CreateProfileCommand(
            Uuid::fromString('be1c61c8-6878-42eb-ba4a-bc78444f6dbf'),
            Uuid::fromString('464ca2c7-0cd9-4b6e-9ac1-a79db4bab06f'),
            Uuid::fromString('1f837376-21b0-4dd9-9624-728d320c451e'),
            'id'
        );
        $handler = new CreateProfileHandler($profileStore, $serviceStore, $userStore);
        $handler($command);
    }

    public function testInvokeWithEmail(): void
    {
        $profileStore = $this->createMock(ProfileStoreInterface::class);
        $serviceStore = $this->createMock(ServiceStoreInterface::class);
        $userStore = $this->createMock(UserStoreInterface::class);

        $serviceMock = $this->createMock(Service::class);
        $userMock = $this->createMock(User::class);
        $userMock
            ->method('getEmail')
            ->willReturn(new Email('test@example.com'));

        $serviceStore
            ->method('get')
            ->with(Uuid::fromString('ae7eea6a-a0c4-4a01-92c7-784deab06b6c'))
            ->willReturn($serviceMock);

        $serviceMock
            ->method('getDefaultRoles')
            ->willReturn(new ArrayCollection());

        $userStore
            ->method('get')
            ->with(Uuid::fromString('4dd07f2f-4fee-457f-bdfe-385eba7754fb'))
            ->willReturn($userMock);

        $profileAcceptanceCallback = function ($profile) use ($serviceMock, $userMock) {
            return $profile instanceof Profile
                && $profile->getId()->equals(Uuid::fromString('fffcbf09-248c-4fd8-a9f0-f8ab195d4f7d'))
                && $profile->getService() === $serviceMock
                && $profile->getUser() === $userMock
                && 'email' === $profile->getIdentifierType()
                && 'test@example.com' === $profile->getIdentifierValue();
        };

        $profileStore
            ->expects(self::once())
            ->method('add')
            ->with(self::callback($profileAcceptanceCallback));

        $command = new CreateProfileCommand(
            Uuid::fromString('fffcbf09-248c-4fd8-a9f0-f8ab195d4f7d'),
            Uuid::fromString('ae7eea6a-a0c4-4a01-92c7-784deab06b6c'),
            Uuid::fromString('4dd07f2f-4fee-457f-bdfe-385eba7754fb'),
            'email'
        );
        $handler = new CreateProfileHandler($profileStore, $serviceStore, $userStore);
        $handler($command);
    }

    public function testInvokeWithEmailAndDefaultRoles(): void
    {
        $profileStore = $this->createMock(ProfileStoreInterface::class);
        $serviceStore = $this->createMock(ServiceStoreInterface::class);
        $userStore = $this->createMock(UserStoreInterface::class);

        $serviceMock = $this->createMock(Service::class);
        $userMock = $this->createMock(User::class);
        $userMock
            ->method('getEmail')
            ->willReturn(new Email('test@example.com'));

        $serviceStore
            ->method('get')
            ->with(Uuid::fromString('ae7eea6a-a0c4-4a01-92c7-784deab06b6c'))
            ->willReturn($serviceMock);

        $serviceMock
            ->method('getDefaultRoles')
            ->willReturn(new ArrayCollection([
                new ServiceRole(
                    new Uuid('72520160-d9e8-4c78-a60b-d5950b4f047b'),
                    new RoleFriendlyName('Default user role'),
                    new RoleApiValue('ROLE_USER'),
                    new RoleDescription('Lorem ipsum'),
                    $serviceMock
                ),
                new ServiceRole(
                    new Uuid('0f1d1996-3023-4136-bbf5-a11ea3d09fd2'),
                    new RoleFriendlyName('Content editor role'),
                    new RoleApiValue('ROLE_CONTENT_EDITOR'),
                    new EmptyRoleDescription(),
                    $serviceMock
                ),
            ]));

        $userStore
            ->method('get')
            ->with(Uuid::fromString('4dd07f2f-4fee-457f-bdfe-385eba7754fb'))
            ->willReturn($userMock);

        $profileAcceptanceCallback = function ($profile) use ($serviceMock, $userMock) {
            /** @var ServiceRole $role */
            $role = $profile->getRoles()->first();

            return $profile instanceof Profile
                && $profile->getId()->equals(Uuid::fromString('fffcbf09-248c-4fd8-a9f0-f8ab195d4f7d'))
                && $profile->getService() === $serviceMock
                && $profile->getUser() === $userMock
                && 'email' === $profile->getIdentifierType()
                && 'test@example.com' === $profile->getIdentifierValue()
                && 2 === $profile->getRoles()->count()
                && $role->getId()->equals(new Uuid('72520160-d9e8-4c78-a60b-d5950b4f047b'))
                && $role->getApiValue()->equals(new RoleApiValue('ROLE_USER'))
                && $role->getFriendlyName()->equals(new RoleFriendlyName('Default user role'));
        };

        $profileStore
            ->expects(self::once())
            ->method('add')
            ->with(self::callback($profileAcceptanceCallback));

        $command = new CreateProfileCommand(
            Uuid::fromString('fffcbf09-248c-4fd8-a9f0-f8ab195d4f7d'),
            Uuid::fromString('ae7eea6a-a0c4-4a01-92c7-784deab06b6c'),
            Uuid::fromString('4dd07f2f-4fee-457f-bdfe-385eba7754fb'),
            'email'
        );
        $handler = new CreateProfileHandler($profileStore, $serviceStore, $userStore);
        $handler($command);
    }
}
