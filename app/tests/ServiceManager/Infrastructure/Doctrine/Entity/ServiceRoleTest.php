<?php

declare(strict_types=1);

namespace App\Tests\ServiceManager\Infrastructure\Doctrine\Entity;

use App\ServiceManager\Domain\Role\Description\EmptyRoleDescription;
use App\ServiceManager\Domain\Role\Description\RoleDescription;
use App\ServiceManager\Domain\Role\Name\RoleFriendlyName;
use App\ServiceManager\Domain\Role\Value\RoleApiValue;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class ServiceRoleTest extends TestCase
{
    public function testConstructor(): void
    {
        $serviceMock = $this->createStub(Service::class);
        $sut = new ServiceRole(
            Uuid::fromString('d883fc1a-9991-469b-bceb-db94236e75c5'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new RoleDescription('Lorem ipsum dolor sit amet'),
            $serviceMock
        );

        self::assertEquals(Uuid::fromString('d883fc1a-9991-469b-bceb-db94236e75c5'), $sut->getId());
        self::assertEquals(new RoleFriendlyName('Regular user'), $sut->getFriendlyName());
        self::assertEquals(new RoleApiValue('ROLE_USER'), $sut->getApiValue());
        self::assertEquals(new RoleDescription('Lorem ipsum dolor sit amet'), $sut->getDescription());
        self::assertEquals($serviceMock, $sut->getService());
    }

    public function testUpdateDescription(): void
    {
        $serviceMock = $this->createStub(Service::class);
        $sut = new ServiceRole(
            Uuid::fromString('d883fc1a-9991-469b-bceb-db94236e75c5'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new RoleDescription('Lorem ipsum dolor sit amet'),
            $serviceMock
        );

        $sut->updateDescription(new RoleDescription('New description'));
        self::assertEquals(new RoleDescription('New description'), $sut->getDescription());

        $sut->updateDescription(new EmptyRoleDescription());
        self::assertEquals(new EmptyRoleDescription(), $sut->getDescription());
    }

    public function testUpdateApiValue(): void
    {
        $serviceMock = $this->createStub(Service::class);
        $sut = new ServiceRole(
            Uuid::fromString('d883fc1a-9991-469b-bceb-db94236e75c5'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new RoleDescription('Lorem ipsum dolor sit amet'),
            $serviceMock
        );

        $sut->updateApiValue(new RoleApiValue('CHANGED_ROLE_USER'));
        self::assertEquals(new RoleApiValue('CHANGED_ROLE_USER'), $sut->getApiValue());
    }

    public function testUpdateFriendlyName(): void
    {
        $serviceMock = $this->createStub(Service::class);
        $sut = new ServiceRole(
            Uuid::fromString('d883fc1a-9991-469b-bceb-db94236e75c5'),
            new RoleFriendlyName('Regular user'),
            new RoleApiValue('ROLE_USER'),
            new RoleDescription('Lorem ipsum dolor sit amet'),
            $serviceMock
        );

        $sut->updateFriendlyName(new RoleFriendlyName('Changed user'));
        self::assertEquals(new RoleFriendlyName('Changed user'), $sut->getFriendlyName());
    }
}
