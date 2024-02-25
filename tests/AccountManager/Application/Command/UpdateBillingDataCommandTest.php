<?php

declare(strict_types=1);

namespace App\Tests\AccountManager\Application\Command;

use App\AccountManager\Application\Command\UpdateBillingDataCommand;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\UserBillingData;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class UpdateBillingDataCommandTest extends TestCase
{
    public function testConstructor(): void
    {
        $id = Uuid::fromString('7de8bf64-3932-416d-bc35-56ffdfa89533');

        $command = new UpdateBillingDataCommand($id);

        self::assertEquals($id, $command->userId);
        self::assertNull($command->address);
        self::assertNull($command->companyName);
        self::assertNull($command->taxIdentifier);
        self::assertNull($command->courtRegistryIdentifier);
    }

    public function testCreationFromUser(): void
    {
        $billingData = new UserBillingData(
            'address',
            'company_name',
            'tax_id',
            'court_registry_id'
        );

        $userMock = self::createStub(User::class);
        $userMock
            ->method('getId')
            ->willReturn(Uuid::fromString('7de8bf64-3932-416d-bc35-56ffdfa89533'))
        ;
        $userMock
            ->method('getBillingData')
            ->willReturn($billingData)
        ;

        $command = UpdateBillingDataCommand::fromUser($userMock);

        self::assertEquals(Uuid::fromString('7de8bf64-3932-416d-bc35-56ffdfa89533'), $command->userId);
        self::assertEquals('address', $command->address);
        self::assertEquals('company_name', $command->companyName);
        self::assertEquals('tax_id', $command->taxIdentifier);
        self::assertEquals('court_registry_id', $command->courtRegistryIdentifier);
    }
}
